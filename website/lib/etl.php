<?php

/**
 * Motor ETL de la Red de Observatorios.
 *
 * Toma la idea de los observatorios montados en la nube (catálogo de fuentes,
 * bitácora de descargas, capas declarativas, reintentos y alertas) pero sin
 * cambiar la infraestructura: corre en el mismo PHP del sitio y guarda los
 * resultados como archivos en disco.
 *
 *   Catálogo ........ tabla etl_fuentes (estado) + etl_fuentes_codigo() (capas)
 *   Bitácora ........ tabla etl_corridas (o data/etl/cache/etl.log sin BD)
 *   Extracción ...... etl_arcgis_*  (servicios ArcGIS REST, p. ej. la ANH)
 *   Transformación .. recorte a Boyacá, campos renombrados, municipio por punto
 *   Carga ........... data/etl/cache/<fuente>/<capa>.geojson + resumen.json
 *   Respaldo ........ data/etl/semilla/<fuente>/  (copia versionada en el repo)
 *
 * Disparadores: scripts/etl_runner.php (cron o manual) y, si el caché está
 * vencido, la propia API después de responder (fastcgi_finish_request).
 *
 * Reglas: nunca se reemplaza una capa buena por una vacía; si una fuente
 * falla, el sitio sigue mostrando la última copia buena con su fecha.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const ETL_DIR = __DIR__ . '/../data/etl';
const ETL_CACHE_DIR = ETL_DIR . '/cache';
const ETL_SEMILLA_DIR = ETL_DIR . '/semilla';
if (!ini_get('date.timezone')) {
    date_default_timezone_set('America/Bogota');
}

const ETL_USER_AGENT = 'RedObservatoriosBoyaca-ETL/1.0 (+https://observatorios.boyaca.gov.co)';

/**
 * Definición declarativa de las fuentes gestionadas. Cada capa dice de qué
 * servicio sale, qué campos se publican (y con qué nombre) y cómo se
 * simplifica. Es código versionado: cualquier cambio queda en el historial.
 */
function etl_fuentes_codigo(): array
{
    $anh = 'https://geovisor.anh.gov.co/server/rest/services';

    return [
        'anh_geovisor' => [
            'nombre' => 'Geovisor ANH · hidrocarburos en Boyacá',
            'entidad' => 'Agencia Nacional de Hidrocarburos (ANH)',
            'tipo' => 'arcgis_rest',
            'url' => $anh,
            'visor' => 'https://geovisor.anh.gov.co/',
            'frecuencia_horas' => 24,
            // Polígono con el que se recortan todas las capas.
            'recorte' => [
                'capa' => $anh . '/GEOVISOR_v32/ANH_ENTIDADES_TERRIT/MapServer/0',
                'where' => "COD_DEPART = '15'",
            ],
            'capas' => [
                'areas' => [
                    'titulo' => 'Áreas del mapa de tierras',
                    // El nombre de la capa cambia con cada corte del mapa de
                    // tierras; el índice 0 se mantiene.
                    'capa' => $anh . '/GEOVISOR_v32/ANH_TIERRAS_EGDB_ATTACH/MapServer/0',
                    'geometria' => 'poligono',
                    'simplificar' => 0.0015,
                    'campos' => [
                        'CONTRATO_N' => 'contrato', 'AREA_NOMBR' => 'area', 'TIPO_CONTR' => 'tipo_contrato',
                        'ESTAD_AREA' => 'estado', 'CLASIFICAC' => 'clasificacion', 'OPERADOR' => 'operador',
                        'AREA_HA' => 'hectareas', 'CUENCA_SED' => 'cuenca',
                    ],
                ],
                'pozos' => [
                    'titulo' => 'Pozos',
                    'capa' => $anh . '/GEOVISOR_v32/ANH_InsGDB/MapServer/1',
                    'geometria' => 'punto',
                    'campos' => ['UWI' => 'uwi', 'WELL_NAME' => 'pozo', 'GEOLOGIC_P' => 'cuenca'],
                    'municipio' => true,
                ],
                'sismica2d' => [
                    'titulo' => 'Sísmica 2D',
                    'capa' => $anh . '/GEOVISOR_v32/ANH_InsGDB/MapServer/2',
                    'geometria' => 'linea',
                    'simplificar' => 0.001,
                    'campos' => [
                        'SURVEY_NAM' => 'programa', 'COMPANY_NA' => 'empresa',
                        'ANO_ADQ' => 'anio', 'LINE_LENGT' => 'longitud_km', 'CUENCA' => 'cuenca',
                    ],
                ],
                'sismica3d' => [
                    'titulo' => 'Sísmica 3D',
                    'capa' => $anh . '/GEOVISOR_v32/ANH_InsGDB/MapServer/3',
                    'geometria' => 'poligono',
                    'simplificar' => 0.001,
                    'campos' => [
                        'NOMBRE' => 'programa', 'CUENCA_GEO' => 'cuenca',
                        'COMP_SERVI' => 'empresa', 'AREA_KM2' => 'area_km2',
                    ],
                ],
                'rezumaderos' => [
                    'titulo' => 'Rezumaderos',
                    'capa' => $anh . '/GEOVISOR_v32/ANH_InsGDB/MapServer/0',
                    'geometria' => 'punto',
                    'campos' => ['NOMBRE' => 'nombre', 'TIPO' => 'tipo', 'Litologia' => 'litologia'],
                    'municipio' => true,
                ],
            ],
        ],
    ];
}

/* ------------------------------------------------------------------ */
/*  Rutas y lectura (lo que usan la API y las páginas)                 */
/* ------------------------------------------------------------------ */

function etl_nombre_seguro(string $s): string
{
    return preg_replace('/[^a-z0-9_-]/i', '', $s) ?? '';
}

/** Archivo vigente de una capa: el caché si existe, si no la semilla del repo. */
function etl_archivo(string $fuente, string $archivo): ?string
{
    $f = etl_nombre_seguro($fuente);
    $a = preg_replace('/[^a-z0-9_.-]/i', '', $archivo) ?? '';
    foreach ([ETL_CACHE_DIR, ETL_SEMILLA_DIR] as $dir) {
        $p = $dir . '/' . $f . '/' . $a;
        if (is_file($p) && filesize($p) > 0) {
            return $p;
        }
    }

    return null;
}

function etl_resumen(string $fuente): ?array
{
    $p = etl_archivo($fuente, 'resumen.json');
    if (!$p) {
        return null;
    }
    $d = json_decode((string) @file_get_contents($p), true);

    return is_array($d) ? $d : null;
}

/** ¿Hay que refrescar? Vencido según la frecuencia y sin intento en la última hora. */
function etl_vencida(string $fuente): bool
{
    $def = etl_fuentes_codigo()[$fuente] ?? null;
    if (!$def) {
        return false;
    }
    $horas = (int) ($def['frecuencia_horas'] ?? 24);
    $intento = ETL_CACHE_DIR . '/' . etl_nombre_seguro($fuente) . '/.ultimo_intento';
    if (is_file($intento) && time() - (int) filemtime($intento) < 3600) {
        return false;
    }
    if (!is_dir(ETL_CACHE_DIR) || !is_writable(ETL_CACHE_DIR)) {
        // Sin carpeta escribible: se reintenta como mucho una vez al día.
        try {
            $pdo = cms_pdo();
            $st = $pdo ? $pdo->prepare('SELECT ultima_ejecucion FROM etl_fuentes WHERE clave = ?') : null;
            if ($st && $st->execute([$fuente]) && ($u = $st->fetchColumn()) && time() - strtotime((string) $u) < 86400) {
                return false;
            }
        } catch (Throwable $e) {
            return false;
        }
    }
    $res = ETL_CACHE_DIR . '/' . etl_nombre_seguro($fuente) . '/resumen.json';

    return !is_file($res) || time() - (int) filemtime($res) > $horas * 3600;
}

/**
 * Refresca en segundo plano después de enviar la respuesta (php-fpm).
 * En servidores sin fastcgi_finish_request no hace nada: queda el cron.
 */
function etl_refrescar_despues_de_responder(string $fuente): void
{
    if (!function_exists('fastcgi_finish_request') || !etl_vencida($fuente)) {
        return;
    }
    fastcgi_finish_request();
    ignore_user_abort(true);
    @set_time_limit(300);
    try {
        etl_ejecutar($fuente, 'web');
    } catch (Throwable $e) {
        etl_log_archivo($fuente, 'error', $e->getMessage());
    }
}

/* ------------------------------------------------------------------ */
/*  Ejecución y bitácora                                               */
/* ------------------------------------------------------------------ */

/**
 * Ejecuta una fuente completa. Devuelve el resultado con el detalle por capa.
 *
 * @return array{estado:string,registros:int,bytes:int,capas:array,mensaje:string}
 */
function etl_ejecutar(string $fuente, string $disparador = 'cli', bool $forzar = false): array
{
    $def = etl_fuentes_codigo()[$fuente] ?? null;
    if (!$def) {
        return ['estado' => 'error', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => 'Fuente desconocida: ' . $fuente];
    }
    $dir = ETL_CACHE_DIR . '/' . etl_nombre_seguro($fuente);
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        // Sin permiso de escritura (p. ej. SELinux en el docroot): queda registrado
        // en el catálogo para que se vea en «Estado de datos», sin reintentar cada visita.
        $msg = 'Sin permiso de escritura en data/etl/cache; se sigue usando la copia semilla';
        etl_marcar_fuente(cms_pdo(), $fuente, 'error', $msg, $disparador);

        return ['estado' => 'error', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => $msg];
    }
    if (!$forzar && $disparador === 'web' && !etl_vencida($fuente)) {
        return ['estado' => 'omitida', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => 'Caché vigente'];
    }

    // Candado: una sola corrida por fuente a la vez.
    $lock = @fopen($dir . '/.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        return ['estado' => 'omitida', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => 'Ya hay una corrida en curso'];
    }
    @touch($dir . '/.ultimo_intento');

    $pdo = cms_pdo();
    $fuenteId = etl_fuente_id($pdo, $fuente);
    $corridaId = null;
    if ($pdo && $fuenteId) {
        try {
            $st = $pdo->prepare('INSERT INTO etl_corridas (fuente_id, disparador, inicio, estado) VALUES (?, ?, NOW(), "en_curso")');
            $st->execute([$fuenteId, substr($disparador, 0, 20)]);
            $corridaId = (int) $pdo->lastInsertId();
        } catch (Throwable $e) {
            $corridaId = null;
        }
    }

    $t0 = microtime(true);
    $res = ['estado' => 'ok', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => ''];
    try {
        if (($def['tipo'] ?? '') !== 'arcgis_rest') {
            throw new RuntimeException('Tipo de fuente no soportado: ' . ($def['tipo'] ?? '?'));
        }
        $res = etl_arcgis_ejecutar($fuente, $def, $dir);
    } catch (Throwable $e) {
        $res['estado'] = 'error';
        $res['mensaje'] = $e->getMessage();
    }
    $res['segundos'] = round(microtime(true) - $t0, 1);

    if ($pdo && $fuenteId) {
        try {
            if ($corridaId) {
                $pdo->prepare('UPDATE etl_corridas SET fin = NOW(), estado = ?, registros = ?, bytes = ?, detalle = ?, mensaje = ? WHERE id = ?')
                    ->execute([$res['estado'], $res['registros'], $res['bytes'],
                        json_encode($res['capas'], JSON_UNESCAPED_UNICODE), mb_substr($res['mensaje'], 0, 500), $corridaId]);
            }
            $pdo->prepare('UPDATE etl_fuentes SET ultima_ejecucion = NOW(), ultimo_estado = ?, ultimo_mensaje = ?, ultimos_registros = ?'
                . ($res['estado'] !== 'error' ? ', ultimo_exito = NOW()' : '') . ' WHERE id = ?')
                ->execute([$res['estado'], mb_substr($res['mensaje'], 0, 500), $res['registros'], $fuenteId]);
        } catch (Throwable $e) {
            etl_log_archivo($fuente, 'aviso', 'No se pudo escribir la bitácora en BD: ' . $e->getMessage());
        }
    }
    etl_log_archivo($fuente, $res['estado'], $res['mensaje'] . ' · ' . $res['registros'] . ' registros · ' . $res['segundos'] . ' s');

    flock($lock, LOCK_UN);
    fclose($lock);

    return $res;
}

/** Deja una corrida fallida en la bitácora y el estado en el catálogo. */
function etl_marcar_fuente(?PDO $pdo, string $clave, string $estado, string $mensaje, string $disparador): void
{
    $id = etl_fuente_id($pdo, $clave);
    if (!$pdo || !$id) {
        return;
    }
    try {
        $pdo->prepare('INSERT INTO etl_corridas (fuente_id, disparador, inicio, fin, estado, mensaje) VALUES (?, ?, NOW(), NOW(), ?, ?)')
            ->execute([$id, substr($disparador, 0, 20), $estado, mb_substr($mensaje, 0, 500)]);
        $pdo->prepare('UPDATE etl_fuentes SET ultima_ejecucion = NOW(), ultimo_estado = ?, ultimo_mensaje = ? WHERE id = ?')
            ->execute([$estado, mb_substr($mensaje, 0, 500), $id]);
    } catch (Throwable $e) {
        // la migración aún no se aplicó
    }
}

function etl_fuente_id(?PDO $pdo, string $clave): ?int
{
    if (!$pdo) {
        return null;
    }
    try {
        $st = $pdo->prepare('SELECT id FROM etl_fuentes WHERE clave = ?');
        $st->execute([$clave]);
        $id = $st->fetchColumn();

        return $id ? (int) $id : null;
    } catch (Throwable $e) {
        return null; // la migración aún no se aplicó
    }
}

function etl_log_archivo(string $fuente, string $estado, string $mensaje): void
{
    if (!is_dir(ETL_CACHE_DIR)) {
        @mkdir(ETL_CACHE_DIR, 0775, true);
    }
    $linea = date('c') . "\t" . $fuente . "\t" . $estado . "\t" . str_replace(["\r", "\n"], ' ', $mensaje) . "\n";
    @file_put_contents(ETL_CACHE_DIR . '/etl.log', $linea, FILE_APPEND | LOCK_EX);
}

/** Escritura atómica: nunca queda un archivo a medio escribir para la web. */
function etl_escribir(string $ruta, string $contenido): int
{
    $tmp = $ruta . '.tmp' . getmypid();
    if (@file_put_contents($tmp, $contenido, LOCK_EX) === false || !@rename($tmp, $ruta)) {
        @unlink($tmp);
        throw new RuntimeException('No se pudo escribir ' . basename($ruta));
    }

    return strlen($contenido);
}

/* ------------------------------------------------------------------ */
/*  Extractor ArcGIS REST                                              */
/* ------------------------------------------------------------------ */

/** POST/GET con reintentos (3 intentos, espera creciente). TLS siempre verificado. */
function etl_http(string $url, ?array $post = null, int $timeout = 60): string
{
    $ultimo = '';
    for ($i = 1; $i <= 3; $i++) {
        $c = curl_init($url);
        $opt = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_USERAGENT => ETL_USER_AGENT,
            CURLOPT_ENCODING => '',
        ];
        if ($post !== null) {
            $opt[CURLOPT_POST] = true;
            $opt[CURLOPT_POSTFIELDS] = http_build_query($post);
        }
        curl_setopt_array($c, $opt);
        $cuerpo = curl_exec($c);
        $codigo = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
        $err = curl_error($c);
        curl_close($c);
        if (is_string($cuerpo) && $cuerpo !== '' && $codigo >= 200 && $codigo < 300) {
            return $cuerpo;
        }
        $ultimo = $err !== '' ? $err : 'HTTP ' . $codigo;
        if ($i < 3) {
            sleep($i * 2);
        }
    }
    throw new RuntimeException('Sin respuesta de ' . parse_url($url, PHP_URL_HOST) . ': ' . $ultimo);
}

function etl_json(string $cuerpo, string $contexto): array
{
    $d = json_decode($cuerpo, true);
    if (!is_array($d)) {
        throw new RuntimeException('Respuesta no válida en ' . $contexto);
    }
    if (isset($d['error'])) {
        throw new RuntimeException($contexto . ': ' . ($d['error']['message'] ?? 'error del servicio'));
    }

    return $d;
}

/** Polígono de recorte (Boyacá) en WGS84, como geometría Esri JSON. */
function etl_arcgis_recorte(array $def, string $dir): array
{
    $cache = $dir . '/recorte.json';
    if (is_file($cache) && time() - (int) filemtime($cache) < 30 * 86400) {
        $g = json_decode((string) file_get_contents($cache), true);
        if (is_array($g) && !empty($g['rings'])) {
            if (!is_file($dir . '/limite.geojson')) {
                etl_escribir_limite($dir, $g);
            }

            return $g;
        }
    }
    $d = etl_json(etl_http($def['recorte']['capa'] . '/query', [
        'where' => $def['recorte']['where'],
        'outFields' => 'OBJECTID',
        'returnGeometry' => 'true',
        'outSR' => '4326',
        'maxAllowableOffset' => '0.002',
        'f' => 'json',
    ]), 'polígono de recorte');
    $g = $d['features'][0]['geometry'] ?? null;
    if (!is_array($g) || empty($g['rings'])) {
        throw new RuntimeException('El servicio no devolvió el polígono de Boyacá');
    }
    $g = ['rings' => $g['rings'], 'spatialReference' => ['wkid' => 4326]];
    etl_escribir($cache, json_encode($g));
    etl_escribir_limite($dir, $g);

    return $g;
}

/**
 * Descarga una capa completa que intersecta el recorte. Primero se piden solo
 * los identificadores y luego los registros por lotes: así no depende de la
 * paginación del servicio (que no es estable con filtro espacial) ni del
 * nombre del campo de identificador, que cambia entre capas.
 */
function etl_arcgis_capa(array $capa, array $recorte): array
{
    $ids = etl_json(etl_http($capa['capa'] . '/query', [
        'where' => '1=1',
        'geometry' => json_encode($recorte),
        'geometryType' => 'esriGeometryPolygon',
        'inSR' => '4326',
        'spatialRel' => 'esriSpatialRelIntersects',
        'returnIdsOnly' => 'true',
        'f' => 'json',
    ], 90), 'identificadores');
    $lista = array_values(array_unique(array_map('intval', $ids['objectIds'] ?? [])));
    sort($lista);
    $features = [];
    foreach (array_chunk($lista, 400) as $lote) {
        $params = [
            'objectIds' => implode(',', $lote),
            'outFields' => implode(',', array_keys($capa['campos'])),
            'returnGeometry' => 'true',
            'outSR' => '4326',
            'f' => 'geojson',
        ];
        if (!empty($capa['simplificar'])) {
            $params['maxAllowableOffset'] = (string) $capa['simplificar'];
        }
        $d = etl_json(etl_http($capa['capa'] . '/query', $params, 90), 'registros');
        foreach ($d['features'] ?? [] as $f) {
            $features[(string) ($f['id'] ?? count($features))] = $f;
        }
    }

    return array_values($features);
}

/** Límite del departamento para el mapa (máscara que atenúa lo de fuera). */
function etl_escribir_limite(string $dir, array $g): void
{
    etl_escribir($dir . '/limite.geojson', json_encode([
        'type' => 'Feature',
        'properties' => ['nombre' => 'Boyacá'],
        'geometry' => ['type' => 'Polygon', 'coordinates' => etl_redondear($g['rings'])],
    ]));
}

/** Redondea coordenadas a 5 decimales (~1 m) para aligerar el archivo. */
function etl_redondear($c)
{
    if (is_array($c)) {
        return array_map('etl_redondear', $c);
    }

    return is_float($c) || is_int($c) ? round((float) $c, 5) : $c;
}

/** Municipios de Boyacá (nombre, código DANE, anillos y caja) desde el mapa del sitio. */
function etl_municipios_boyaca(): array
{
    static $mun = null;
    if ($mun !== null) {
        return $mun;
    }
    $mun = [];
    $js = (string) @file_get_contents(__DIR__ . '/../assets/js/boyaca_low.js');
    $ini = strpos($js, '{');
    $fin = strrpos($js, '}');
    if ($ini === false || $fin === false) {
        return $mun;
    }
    $geo = json_decode(substr($js, $ini, $fin - $ini + 1), true);
    foreach ($geo['features'] ?? [] as $f) {
        $g = $f['geometry'] ?? [];
        $polis = ($g['type'] ?? '') === 'Polygon' ? [$g['coordinates']] : ($g['coordinates'] ?? []);
        $anillos = [];
        $caja = [INF, INF, -INF, -INF];
        foreach ($polis as $p) {
            $anillos[] = $p[0];
            foreach ($p[0] as $pt) {
                $caja = [min($caja[0], $pt[0]), min($caja[1], $pt[1]), max($caja[2], $pt[0]), max($caja[3], $pt[1])];
            }
        }
        $mun[] = [
            'dane' => (string) ($f['properties']['id'] ?? ''),
            'nombre' => (string) ($f['properties']['name'] ?? ''),
            'anillos' => $anillos,
            'caja' => $caja,
        ];
    }

    return $mun;
}

function etl_municipio_de(float $lon, float $lat): ?array
{
    foreach (etl_municipios_boyaca() as $m) {
        [$x0, $y0, $x1, $y1] = $m['caja'];
        if ($lon < $x0 || $lon > $x1 || $lat < $y0 || $lat > $y1) {
            continue;
        }
        foreach ($m['anillos'] as $a) {
            $dentro = false;
            $n = count($a);
            for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
                [$xi, $yi] = $a[$i];
                [$xj, $yj] = $a[$j];
                if ((($yi > $lat) !== ($yj > $lat))
                    && ($lon < ($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12) + $xi)) {
                    $dentro = !$dentro;
                }
            }
            if ($dentro) {
                return $m;
            }
        }
    }

    return null;
}

/** Normaliza los atributos: nombres propios, textos limpios, municipio. */
function etl_transformar(array $features, array $capa): array
{
    $salida = [];
    foreach ($features as $f) {
        $p = [];
        foreach ($capa['campos'] as $origen => $destino) {
            $v = $f['properties'][$origen] ?? null;
            if (is_string($v)) {
                $v = trim(preg_replace('/\s+/u', ' ', $v) ?? $v);
                if ($v === '') {
                    $v = null;
                }
            } elseif (is_float($v)) {
                $v = round($v, 2);
            }
            $p[$destino] = $v;
        }
        $geom = $f['geometry'] ?? null;
        if (!is_array($geom)) {
            continue;
        }
        if (!empty($capa['municipio']) && ($geom['type'] ?? '') === 'Point') {
            $m = etl_municipio_de((float) $geom['coordinates'][0], (float) $geom['coordinates'][1]);
            $p['municipio'] = $m['nombre'] ?? null;
            $p['dane'] = $m['dane'] ?? null;
        }
        $geom['coordinates'] = etl_redondear($geom['coordinates']);
        $salida[] = ['type' => 'Feature', 'properties' => $p, 'geometry' => $geom];
    }

    return $salida;
}

function etl_arcgis_ejecutar(string $fuente, array $def, string $dir): array
{
    $res = ['estado' => 'ok', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => ''];
    $recorte = etl_arcgis_recorte($def, $dir);
    $errores = [];
    $datos = [];
    foreach ($def['capas'] as $clave => $capa) {
        try {
            $feat = etl_transformar(etl_arcgis_capa($capa, $recorte), $capa);
            // Regla de integridad: una capa vacía no reemplaza la anterior.
            if ($feat === []) {
                throw new RuntimeException('la capa llegó vacía; se conserva la copia anterior');
            }
            $json = json_encode([
                'type' => 'FeatureCollection',
                'name' => $clave,
                'features' => $feat,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $bytes = etl_escribir($dir . '/' . $clave . '.geojson', $json);
            $datos[$clave] = $feat;
            $res['registros'] += count($feat);
            $res['bytes'] += $bytes;
            $res['capas'][$clave] = ['estado' => 'ok', 'registros' => count($feat), 'bytes' => $bytes];
        } catch (Throwable $e) {
            $errores[] = $capa['titulo'] . ': ' . $e->getMessage();
            $res['capas'][$clave] = ['estado' => 'error', 'mensaje' => $e->getMessage()];
        }
    }
    if ($datos === []) {
        $res['estado'] = 'error';
        $res['mensaje'] = implode(' | ', $errores);

        return $res;
    }
    if ($errores) {
        $res['estado'] = 'parcial';
        $res['mensaje'] = implode(' | ', $errores);
    } else {
        $res['mensaje'] = count($datos) . ' capas actualizadas';
    }
    // Las capas que fallaron se resumen desde su última copia buena.
    foreach (array_keys($def['capas']) as $clave) {
        if (!isset($datos[$clave]) && ($p = etl_archivo($fuente, $clave . '.geojson'))) {
            $datos[$clave] = json_decode((string) file_get_contents($p), true)['features'] ?? [];
        }
    }
    $res['bytes'] += etl_escribir($dir . '/resumen.json', json_encode(
        etl_anh_resumen($def, $datos, $res),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
    ));

    return $res;
}

/* ------------------------------------------------------------------ */
/*  Resumen (indicadores listos para la página)                        */
/* ------------------------------------------------------------------ */

function etl_contar(array $features, string $campo, int $max = 0): array
{
    $c = [];
    foreach ($features as $f) {
        $v = $f['properties'][$campo] ?? null;
        $v = ($v === null || $v === '') ? 'Sin dato' : (string) $v;
        $c[$v] = ($c[$v] ?? 0) + 1;
    }
    arsort($c);

    return $max > 0 ? array_slice($c, 0, $max, true) : $c;
}

function etl_anh_resumen(array $def, array $datos, array $res): array
{
    $areas = $datos['areas'] ?? [];
    $pozos = $datos['pozos'] ?? [];
    $s2d = $datos['sismica2d'] ?? [];
    $km2d = 0.0;
    foreach ($s2d as $f) {
        $km2d += (float) ($f['properties']['longitud_km'] ?? 0);
    }
    $pozosMun = $pozos ? etl_contar(array_filter($pozos, fn ($f) => !empty($f['properties']['municipio'])), 'municipio', 15) : [];
    $operadores = etl_contar(array_filter($areas, fn ($f) => !empty($f['properties']['operador'])), 'operador', 10);

    $capas = [];
    foreach ($def['capas'] as $clave => $c) {
        $capas[$clave] = [
            'titulo' => $c['titulo'],
            'registros' => count($datos[$clave] ?? []),
            'estado' => $res['capas'][$clave]['estado'] ?? 'ok',
            'servicio' => $c['capa'],
        ];
    }

    return [
        'fuente' => $def['entidad'],
        'visor' => $def['visor'] ?? $def['url'],
        'generado' => date('c'),
        'estado' => $res['estado'],
        'capas' => $capas,
        'indicadores' => [
            'pozos' => count($pozos),
            'municipios_con_pozos' => count(array_unique(array_filter(array_map(fn ($f) => $f['properties']['municipio'] ?? null, $pozos)))),
            'areas' => count($areas),
            'areas_produccion' => count(array_filter($areas, fn ($f) => ($f['properties']['estado'] ?? '') === 'PRODUCCION')),
            'areas_exploracion' => count(array_filter($areas, fn ($f) => ($f['properties']['estado'] ?? '') === 'EXPLORACION')),
            'areas_disponibles' => count(array_filter($areas, fn ($f) => ($f['properties']['clasificacion'] ?? '') === 'DISPONIBLE')),
            'sismica2d_lineas' => count($s2d),
            'sismica2d_km' => round($km2d),
            'sismica3d_programas' => count($datos['sismica3d'] ?? []),
            'rezumaderos' => count($datos['rezumaderos'] ?? []),
        ],
        'areas_por_estado' => etl_contar($areas, 'estado'),
        'areas_por_clasificacion' => etl_contar($areas, 'clasificacion'),
        'areas_por_cuenca' => etl_contar($areas, 'cuenca'),
        'operadores' => $operadores,
        'pozos_por_municipio' => $pozosMun,
        'pozos_por_cuenca' => etl_contar($pozos, 'cuenca'),
        'nota' => 'Áreas, líneas sísmicas y programas 3D que tocan el territorio de Boyacá, aunque parte de ellos esté en departamentos vecinos. Pozos y rezumaderos se asignan al municipio donde cae el punto.',
    ];
}

/** Estado público de las fuentes del catálogo (sin URLs privadas ni claves). */
function etl_estado_fuentes(): array
{
    $pdo = cms_pdo();
    if (!$pdo) {
        return [];
    }
    try {
        $filas = $pdo->query(
            'SELECT f.clave, f.nombre, f.entidad, f.tipo, f.frecuencia_horas, f.gestionada, f.activa, f.modulo,
                    f.ultima_ejecucion, f.ultimo_exito, f.ultimo_estado, f.ultimos_registros,
                    o.slug AS observatorio
             FROM etl_fuentes f LEFT JOIN observatories o ON o.id = f.observatorio_id
             ORDER BY f.gestionada DESC, f.nombre'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return [];
    }
    foreach ($filas as &$f) {
        // Para las gestionadas, la fecha real de los datos sale del resumen en disco.
        if ((int) $f['gestionada'] === 1 && ($r = etl_resumen($f['clave']))) {
            $f['datos_al'] = $r['generado'] ?? null;
        }
        $f['gestionada'] = (bool) $f['gestionada'];
        $f['activa'] = (bool) $f['activa'];
        $f['frecuencia_horas'] = (int) $f['frecuencia_horas'];
        $f['ultimos_registros'] = $f['ultimos_registros'] !== null ? (int) $f['ultimos_registros'] : null;
    }

    return $filas;
}
