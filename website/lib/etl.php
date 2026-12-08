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
    $anm = 'https://geo.anm.gov.co/webgis/rest/services/ANM';
    // Polígono con el que se recortan todas las capas de todas las fuentes.
    $recorte = [
        'capa' => $anh . '/GEOVISOR_v32/ANH_ENTIDADES_TERRIT/MapServer/0',
        'where' => "COD_DEPART = '15'",
    ];

    return [
        'anh_geovisor' => [
            'nombre' => 'Geovisor ANH · hidrocarburos en Boyacá',
            'entidad' => 'Agencia Nacional de Hidrocarburos (ANH)',
            'tipo' => 'arcgis_rest',
            'url' => $anh,
            'visor' => 'https://geovisor.anh.gov.co/',
            'frecuencia_horas' => 24,
            'observatorio' => 'economico',
            'resumen' => 'etl_anh_resumen',
            'recorte' => $recorte,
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
        'anm_mineria' => [
            'nombre' => 'Geovisor ANM · minería en Boyacá',
            'entidad' => 'Agencia Nacional de Minería (ANM)',
            'tipo' => 'arcgis_rest',
            'url' => $anm,
            'visor' => 'https://www.anm.gov.co/',
            'frecuencia_horas' => 24,
            'observatorio' => 'economico',
            'resumen' => 'etl_anm_resumen',
            'recorte' => $recorte,
            'capas' => [
                'titulos' => [
                    'titulo' => 'Títulos mineros vigentes',
                    'capa' => $anm . '/ServiciosANM/MapServer/4',
                    'geometria' => 'poligono',
                    'simplificar' => 0.0004,
                    'campos' => [
                        'CODIGO_EXPEDIENTE' => 'expediente', 'AREA_HA' => 'hectareas',
                        'FECHA_DE_INSCRIPCION' => 'inscripcion', 'FECHA_TERMINACION' => 'terminacion',
                        'MODALIDAD' => 'modalidad', 'ETAPA' => 'etapa', 'MINERALES' => 'minerales',
                        'INSTRUMENTO_AMBIENTAL' => 'instrumento_ambiental', 'MUNICIPIOS' => 'municipios',
                    ],
                    'fechas' => ['inscripcion', 'terminacion'],
                    'familia' => true,
                    // Privacidad: el nombre solo se publica si el titular es una
                    // empresa (NIT). Nunca se publican números de identificación.
                    'titular' => ['nombre' => 'NOMBRE_DE_TITULAR', 'tipo' => 'TIPO_DE_IDENTIFICACION', 'destino' => 'titular'],
                ],
                'solicitudes' => [
                    'titulo' => 'Solicitudes mineras en trámite',
                    'capa' => $anm . '/ServiciosANM/MapServer/2',
                    'geometria' => 'poligono',
                    'simplificar' => 0.0004,
                    'campos' => [
                        'CODIGO_EXPEDIENTE' => 'expediente', 'AREA_HA' => 'hectareas',
                        'FECHA_DE_SOLICITUD' => 'radicada', 'MODALIDAD' => 'modalidad',
                        'MINERALES' => 'minerales', 'MUNICIPIOS' => 'municipios',
                    ],
                    'fechas' => ['radicada'],
                    'familia' => true,
                    'titular' => ['nombre' => 'NOMBRE_SOLICITANTE', 'tipo' => 'TIPO_DE_IDENTIFICACION', 'destino' => 'solicitante'],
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
    // El polígono de Boyacá es el mismo para todas las fuentes: si otra ya lo
    // descargó, se reutiliza.
    if (!is_file($cache)) {
        foreach (glob(ETL_CACHE_DIR . '/*/recorte.json') ?: [] as $otro) {
            if (time() - (int) filemtime($otro) < 30 * 86400) {
                @copy($otro, $cache);
                break;
            }
        }
    }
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
            'outFields' => implode(',', array_unique(array_merge(
                array_keys($capa['campos']),
                isset($capa['titular']) ? [$capa['titular']['nombre'], $capa['titular']['tipo']] : []
            ))),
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

/**
 * Limpia un texto: espacios, vacíos y la doble codificación UTF-8 que traen
 * algunos servicios («BolÃ­var» → «Bolívar»).
 */
function etl_texto(string $v): ?string
{
    $v = trim(preg_replace('/\s+/u', ' ', $v) ?? $v);
    if ($v === '' || $v === '********') {
        return null;
    }
    if (preg_match('/Ã.|Â./u', $v)) {
        $r = @mb_convert_encoding($v, 'Windows-1252', 'UTF-8');
        if (is_string($r) && mb_check_encoding($r, 'UTF-8')) {
            $v = $r;
        }
    }

    return mb_check_encoding($v, 'UTF-8') ? $v : mb_convert_encoding($v, 'UTF-8', 'UTF-8');
}

/**
 * Algunas personas naturales tienen NIT. Un nombre de tres o más palabras, solo
 * letras y sin ninguna marca de empresa se trata como persona natural.
 */
function etl_parece_persona(string $nombre): bool
{
    $n = etl_norm($nombre);
    // Siglas societarias (palabra completa) y raíces de palabras de empresa
    // (prefijo: «CARBONES», «MINERA», «INDUSTRIAS»…).
    if (preg_match('/\b(S\.?\s?A\.?\s?S?\.?|SAS|LTDA|LIMITADA|LTD|E\.?S\.?P|E\.?U|CIA|S\.?C\.?A|SA|BIC)\b/u', $n)
        || preg_match('/\b(MINER|CARBON|CEMENT|INDUSTR|CONSTRUC|INGENIER|TRANSPORT|AGREGAD|INVERSION|COMERCI|CORPORACI|FUNDACI|CONCESI|GOBERNACI|ALCALD|ASOCIA|COOPERA|COOP|EMPRES|SOCIEDA|COMPANI|CONSORCI|ESMERALD|ARCILL|LADRILL|CALIZ|MATERIAL|ENERG|DESARROLL|PROYECT|SERVICI|EXPLOTA|EXPLORA|EXTRAC|TRITURA|HOLDING|SUCURSAL|NACIONAL|COLOMBIA|MUNICIPIO|DEPARTAMENTO|INSTITUTO|AGENCIA|FONDO|GRUPO|UNION|HERMANOS|HIJOS|MINAS|CANTERA|AUTOPISTA|VIAL|INTERNACIONAL|RESOURCES|MINING|GLOBAL|ANDES|ORIENTE)/u', $n)) {
        return false;
    }
    $palabras = preg_split('/\s+/u', trim($n)) ?: [];

    return count($palabras) >= 3 && !preg_match('/[^A-Z\s]/u', $n);
}

/** ¿El tipo de identificación corresponde a una empresa (NIT)? */
function etl_es_empresa(string $tipo): bool
{
    return (bool) preg_match('/^\s*(N\b|NIT)/iu', $tipo);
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
                $v = etl_texto($v);
            } elseif (is_float($v)) {
                $v = round($v, 2);
            }
            if ($v !== null && in_array($destino, $capa['fechas'] ?? [], true) && is_numeric($v)) {
                $v = gmdate('Y-m-d', (int) floor((float) $v / 1000));
            }
            $p[$destino] = $v;
        }
        if (!empty($capa['familia'])) {
            $p['familia'] = etl_familias_mineral($p['minerales'] ?? null)[0];
        }
        if (isset($capa['titular'])) {
            $t = $capa['titular'];
            $tipo = etl_texto((string) ($f['properties'][$t['tipo']] ?? '')) ?? '';
            $nombre = etl_texto((string) ($f['properties'][$t['nombre']] ?? ''));
            $p[$t['destino']] = (etl_es_empresa($tipo) && $nombre !== null && !etl_parece_persona($nombre))
                ? $nombre : ($nombre ? 'Persona natural' : null);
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
    $fnResumen = $def['resumen'] ?? '';
    if (!is_callable($fnResumen)) {
        throw new RuntimeException('La fuente no declara función de resumen');
    }
    $res['bytes'] += etl_escribir($dir . '/resumen.json', json_encode(
        $fnResumen($def, $datos, $res),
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
function etl_estado_fuentes(bool $interno = false): array
{
    $pdo = cms_pdo();
    if (!$pdo) {
        return [];
    }
    try {
        $filas = $pdo->query(
            'SELECT f.clave, f.nombre, f.entidad, f.tipo, f.frecuencia_horas, f.gestionada, f.activa, f.modulo,
                    f.ultima_ejecucion, f.ultimo_exito, f.ultimo_estado, f.ultimos_registros, f.ultimo_mensaje,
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
        if (!$interno) {
            unset($f['ultimo_mensaje']); // puede traer rutas del servidor: solo para el CMS
        }
    }

    return $filas;
}

/* ------------------------------------------------------------------ */
/*  Resumen de minería (ANM)                                           */
/* ------------------------------------------------------------------ */

/** Mayúsculas sin tildes, para comparar nombres. */
function etl_norm(string $s): string
{
    $s = mb_strtoupper(trim($s), 'UTF-8');

    return strtr($s, ['Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N']);
}

/** Familias de minerales para leer los títulos sin perderse en 200 variantes. */
function etl_familias_mineral(?string $minerales): array
{
    $m = etl_norm((string) $minerales);
    $reglas = [
        'Carbón' => '/CARB/',
        'Esmeraldas' => '/ESMERALD/',
        'Materiales de construcción' => '/ARENA|GRAVA|RECEBO|ARCILLA|CONSTRUCC|GRAVILLA|ROCA O PIEDRA|PIEDRA|AGREGAD|PETREO/',
        'Calizas y calcáreos' => '/CALIZ|CALCAR|MARMOL|DOLOMIT|CAL\b/',
        'Hierro' => '/HIERRO/',
        'Roca fosfórica' => '/FOSF/',
        'Yeso' => '/YESO/',
        'Metales preciosos y básicos' => '/\bORO\b|PLATA|COBRE|ZINC|PLOMO|MOLIBDENO|PLATINO/',
        'Arcillas especiales y caolín' => '/CAOLIN|BENTONIT|FELDESPAT/',
    ];
    $f = [];
    foreach ($reglas as $nombre => $re) {
        if (preg_match($re, $m)) {
            $f[] = $nombre;
        }
    }

    return $f ?: ($m !== '' ? ['Otros minerales'] : ['Sin dato']);
}

/** Conteo por familia de mineral (un título cuenta una vez por familia). */
function etl_por_familia(array $features): array
{
    $c = [];
    foreach ($features as $f) {
        foreach (etl_familias_mineral($f['properties']['minerales'] ?? null) as $fam) {
            $c[$fam] = ($c[$fam] ?? 0) + 1;
        }
    }
    arsort($c);

    return $c;
}

/** Conteo por municipio de Boyacá a partir del campo de texto «municipios». */
function etl_por_municipio_texto(array $features): array
{
    static $nombres = null;
    if ($nombres === null) {
        $nombres = [];
        foreach (etl_municipios_boyaca() as $m) {
            $nombres[etl_norm($m['nombre'])] = $m['nombre'];
        }
    }
    $c = [];
    foreach ($features as $f) {
        $vistos = [];
        foreach (preg_split('/\s*[,;]\s*/u', (string) ($f['properties']['municipios'] ?? '')) ?: [] as $mun) {
            $k = etl_norm(preg_replace('/\s*\(.*\)$/u', '', $mun) ?? $mun);
            if (isset($nombres[$k]) && !isset($vistos[$k])) {
                $vistos[$k] = true;
                $c[$nombres[$k]] = ($c[$nombres[$k]] ?? 0) + 1;
            }
        }
    }
    arsort($c);

    return $c;
}

function etl_anm_resumen(array $def, array $datos, array $res): array
{
    $tit = $datos['titulos'] ?? [];
    $sol = $datos['solicitudes'] ?? [];
    $ha = 0.0;
    foreach ($tit as $f) {
        $ha += (float) ($f['properties']['hectareas'] ?? 0);
    }
    $empresas = etl_contar(array_filter($tit, fn ($f) => ($f['properties']['titular'] ?? 'Persona natural') !== 'Persona natural'
        && !empty($f['properties']['titular'])), 'titular', 10);
    $naturales = count(array_filter($tit, fn ($f) => ($f['properties']['titular'] ?? '') === 'Persona natural'));
    $conInstrumento = count(array_filter($tit, fn ($f) => preg_match('/^(S[IÍ]|Y)/iu', (string) ($f['properties']['instrumento_ambiental'] ?? ''))));
    $porMun = etl_por_municipio_texto($tit);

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
            'titulos' => count($tit),
            'hectareas_tituladas' => round($ha),
            'municipios_con_titulos' => count($porMun),
            'titulos_carbon' => count(array_filter($tit, fn ($f) => in_array('Carbón', etl_familias_mineral($f['properties']['minerales'] ?? null), true))),
            'titulos_esmeraldas' => count(array_filter($tit, fn ($f) => in_array('Esmeraldas', etl_familias_mineral($f['properties']['minerales'] ?? null), true))),
            'titulos_persona_natural' => $naturales,
            'titulos_con_instrumento_ambiental' => $conInstrumento,
            'solicitudes' => count($sol),
        ],
        'titulos_por_familia' => etl_por_familia($tit),
        'solicitudes_por_familia' => etl_por_familia($sol),
        'titulos_por_municipio' => array_slice($porMun, 0, 15, true),
        'titulos_por_modalidad' => etl_contar($tit, 'modalidad', 8),
        'titulos_por_etapa' => etl_contar($tit, 'etapa'),
        'titulares_empresas' => $empresas,
        'nota' => 'Títulos y solicitudes cuyo polígono toca Boyacá. Un título puede abarcar varios municipios y cuenta en cada uno. Por privacidad no se publican nombres de personas naturales ni números de identificación.',
    ];
}

/* ------------------------------------------------------------------ */
/*  Alertas (para el CMS)                                              */
/* ------------------------------------------------------------------ */

/**
 * Fuentes que necesitan atención: con error en la última descarga o con
 * datos más viejos que el doble de su frecuencia esperada.
 *
 * @return list<array{clave:string,nombre:string,motivo:string,nivel:string}>
 */
function etl_alertas(): array
{
    $alertas = [];
    foreach (etl_estado_fuentes(true) as $f) {
        if (!$f['activa']) {
            continue;
        }
        $limite = max(2 * $f['frecuencia_horas'], 6) * 3600;
        $bueno = $f['gestionada'] ? ($f['datos_al'] ?? $f['ultimo_exito']) : $f['ultimo_exito'];
        $edad = $bueno ? time() - (int) strtotime((string) $bueno) : null;
        if (($f['ultimo_estado'] ?? '') === 'error') {
            $alertas[] = ['clave' => $f['clave'], 'nombre' => $f['nombre'], 'nivel' => 'danger',
                'motivo' => 'La última descarga falló' . ($bueno ? '; se muestra la copia del ' . date('d/m/Y', (int) strtotime((string) $bueno)) : '') . '.'];
        } elseif ($f['gestionada'] && $edad !== null && $edad > $limite) {
            $alertas[] = ['clave' => $f['clave'], 'nombre' => $f['nombre'], 'nivel' => 'warning',
                'motivo' => 'Los datos tienen ' . (int) floor($edad / 86400) . ' días; se esperaba actualizar cada ' . $f['frecuencia_horas'] . ' h. ¿Está programado el cron?'];
        }
    }

    return $alertas;
}

/* ------------------------------------------------------------------ */
/*  Conocimiento para el asistente (fichas en lenguaje natural)        */
/* ------------------------------------------------------------------ */

function etl_fecha_larga(?string $iso): string
{
    $t = $iso ? strtotime($iso) : false;
    if (!$t) {
        return 'sin fecha';
    }
    $m = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    return (int) date('j', $t) . ' de ' . $m[(int) date('n', $t)] . ' de ' . date('Y', $t);
}

/** «PUERTO BOYACÁ» → «Puerto Boyacá»; «ECOPETROL S.A.» → «Ecopetrol S.A.»; estados de la ANH con tilde. */
function etl_nombre_propio(string $s): string
{
    $fijos = ['PRODUCCION' => 'producción', 'EXPLORACION' => 'exploración', 'EVALUACION' => 'evaluación',
        'ESTUDIO ANH' => 'estudio ANH', 'SIN ASIGNAR' => 'sin asignar', 'AMBIENTAL' => 'ambiental',
        'BASAMENTO CRISTALINO' => 'basamento cristalino', 'ASIGNADA' => 'asignada', 'RESERVADA' => 'reservada',
        'DISPONIBLE' => 'disponible', 'NO APLICA' => 'no aplica',
        'VMM' => 'Valle Medio del Magdalena', 'COR' => 'Cordillera Oriental', 'LLA' => 'Llanos Orientales'];
    if (isset($fijos[$s])) {
        return $fijos[$s];
    }
    $t = mb_convert_case(mb_strtolower($s, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    $t = preg_replace_callback('/(?<=\s)(De|Del|La|Las|Los|Y|E|En)(?=\s)/u', static fn ($m) => mb_strtolower($m[0], 'UTF-8'), $t) ?? $t;

    return preg_replace_callback('/\b(S\.a\.s\.?|S\.a\.?|Sas|S A|Ltda|Ltd|Ag|Anh|Vmm|Cor|Lla)(?=\s|$|,|\))/u',
        static fn ($m) => mb_strtoupper($m[0], 'UTF-8'), $t) ?? $t;
}

function etl_lista_texto(array $conteos, int $max = 5): string
{
    $partes = [];
    foreach (array_slice($conteos, 0, $max, true) as $k => $v) {
        $partes[] = (preg_match('/[a-z]/', (string) $k) ? (string) $k : etl_nombre_propio((string) $k)) . ' (' . number_format((float) $v, 0, ',', '.') . ')';
    }

    return implode(', ', $partes);
}

/**
 * Fichas de texto, cada una autosuficiente y con su fuente y fecha de corte,
 * para que el asistente pueda responder preguntas sobre los datos del motor
 * ETL citando de dónde salen. Se publican en api/v1/conocimiento.php.
 *
 * @return list<array{id:string,dimension:string,actividad:string,sector:string,texto:string,valor:?float,anio:int,fuente:string,url:string}>
 */
function etl_conocimiento(): array
{
    $n = static fn ($v) => number_format((float) $v, 0, ',', '.');
    $fichas = [];
    $agregar = static function (string $id, string $actividad, string $sector, string $texto, ?float $valor, string $fuente, string $corte, string $url) use (&$fichas): void {
        $fichas[] = [
            'id' => $id, 'dimension' => 'Económica', 'actividad' => $actividad, 'sector' => $sector,
            'texto' => $texto, 'valor' => $valor, 'anio' => (int) substr($corte, 0, 4) ?: (int) date('Y'),
            'fuente' => $fuente, 'url' => $url,
        ];
    };

    // ── Hidrocarburos (ANH) ──
    if ($r = etl_resumen('anh_geovisor')) {
        $i = $r['indicadores'] ?? [];
        $corte = (string) ($r['generado'] ?? '');
        $f = 'Agencia Nacional de Hidrocarburos (ANH), Geovisor · corte ' . etl_fecha_larga($corte);
        $url = 'https://observatorios.boyaca.gov.co/observatorio.php?slug=economico#hidrocarburos';
        $pre = 'Hidrocarburos en Boyacá (' . $f . '): ';
        $agregar('anh-pozos', 'Hidrocarburos', 'Pozos', $pre . 'hay ' . $n($i['pozos'] ?? 0) . ' pozos de hidrocarburos (petróleo y gas) registrados en '
            . $n($i['municipios_con_pozos'] ?? 0) . ' municipios del departamento. Los municipios con más pozos son '
            . etl_lista_texto($r['pozos_por_municipio'] ?? [], 6) . '.', (float) ($i['pozos'] ?? 0), $f, $corte, $url);
        $agregar('anh-areas', 'Hidrocarburos', 'Áreas del mapa de tierras', $pre . $n($i['areas'] ?? 0) . ' áreas del mapa de tierras de la ANH tocan el territorio de Boyacá: '
            . etl_lista_texto($r['areas_por_estado'] ?? [], 8) . ' según su estado. Por clasificación: '
            . etl_lista_texto($r['areas_por_clasificacion'] ?? [], 4) . '. Por cuenca sedimentaria: '
            . etl_lista_texto($r['areas_por_cuenca'] ?? [], 5) . '.', (float) ($i['areas'] ?? 0), $f, $corte, $url);
        $agregar('anh-operadores', 'Hidrocarburos', 'Operadores', $pre . 'los operadores con más áreas de hidrocarburos en Boyacá son '
            . etl_lista_texto($r['operadores'] ?? [], 6) . '.', null, $f, $corte, $url);
        $agregar('anh-sismica', 'Hidrocarburos', 'Exploración sísmica', $pre . 'en Boyacá hay ' . $n($i['sismica2d_lineas'] ?? 0)
            . ' líneas de sísmica 2D que suman ' . $n($i['sismica2d_km'] ?? 0) . ' km y ' . $n($i['sismica3d_programas'] ?? 0)
            . ' programas de sísmica 3D, además de ' . $n($i['rezumaderos'] ?? 0) . ' rezumaderos (afloramientos naturales de hidrocarburos).',
            (float) ($i['sismica2d_km'] ?? 0), $f, $corte, $url);
        foreach ($r['pozos_por_municipio'] ?? [] as $mun => $cant) {
            $agregar('anh-pozos-' . etl_nombre_seguro(etl_norm((string) $mun)), 'Hidrocarburos', 'Pozos por municipio',
                $pre . 'en el municipio de ' . etl_nombre_propio((string) $mun)
                . ' la ANH registra ' . ($cant == 1 ? 'un pozo' : $n($cant) . ' pozos') . ' de hidrocarburos (petróleo y gas).', (float) $cant, $f, $corte, $url);
        }
    }

    // ── Minería (ANM) ──
    if ($r = etl_resumen('anm_mineria')) {
        $i = $r['indicadores'] ?? [];
        $corte = (string) ($r['generado'] ?? '');
        $f = 'Agencia Nacional de Minería (ANM) · corte ' . etl_fecha_larga($corte);
        $url = 'https://observatorios.boyaca.gov.co/observatorio.php?slug=economico#mineria';
        $pre = 'Minería en Boyacá (' . $f . '): ';
        $agregar('anm-titulos', 'Minería', 'Títulos mineros', $pre . 'hay ' . $n($i['titulos'] ?? 0) . ' títulos mineros vigentes que tocan '
            . $n($i['municipios_con_titulos'] ?? 0) . ' municipios de Boyacá y suman ' . $n($i['hectareas_tituladas'] ?? 0) . ' hectáreas. '
            . $n($i['titulos_persona_natural'] ?? 0) . ' están a nombre de personas naturales y ' . $n($i['titulos_con_instrumento_ambiental'] ?? 0)
            . ' tienen instrumento ambiental registrado. Además hay ' . $n($i['solicitudes'] ?? 0) . ' solicitudes mineras en trámite.',
            (float) ($i['titulos'] ?? 0), $f, $corte, $url);
        $agregar('anm-minerales', 'Minería', 'Títulos por mineral', $pre . 'por mineral, los títulos vigentes se reparten así: '
            . etl_lista_texto($r['titulos_por_familia'] ?? [], 10) . '. Un título con varios minerales cuenta en cada grupo. Las solicitudes en trámite por mineral: '
            . etl_lista_texto($r['solicitudes_por_familia'] ?? [], 6) . '.', null, $f, $corte, $url);
        $agregar('anm-etapas', 'Minería', 'Etapa y modalidad', $pre . 'por etapa, los títulos están en ' . etl_lista_texto($r['titulos_por_etapa'] ?? [], 5)
            . '. Por modalidad: ' . etl_lista_texto($r['titulos_por_modalidad'] ?? [], 5) . '.', null, $f, $corte, $url);
        $agregar('anm-empresas', 'Minería', 'Titulares', $pre . 'las empresas con más títulos mineros en Boyacá son '
            . etl_lista_texto($r['titulares_empresas'] ?? [], 6) . '.', null, $f, $corte, $url);

        // Una ficha por municipio, con sus minerales principales.
        $p = etl_archivo('anm_mineria', 'titulos.geojson');
        $tit = $p ? (json_decode((string) file_get_contents($p), true)['features'] ?? []) : [];
        $porMun = [];
        foreach (etl_municipios_boyaca() as $m) {
            $porMun[etl_norm($m['nombre'])] = ['nombre' => $m['nombre'], 'n' => 0, 'fam' => []];
        }
        foreach ($tit as $t) {
            $vistos = [];
            foreach (preg_split('/\s*[,;]\s*/u', (string) ($t['properties']['municipios'] ?? '')) ?: [] as $mun) {
                $k = etl_norm($mun);
                if (!isset($porMun[$k]) || isset($vistos[$k])) {
                    continue;
                }
                $vistos[$k] = true;
                $porMun[$k]['n']++;
                foreach (etl_familias_mineral($t['properties']['minerales'] ?? null) as $fam) {
                    $porMun[$k]['fam'][$fam] = ($porMun[$k]['fam'][$fam] ?? 0) + 1;
                }
            }
        }
        $munPorFam = [];
        foreach ($porMun as $k => $m) {
            if ($m['n'] === 0) {
                continue;
            }
            arsort($m['fam']);
            foreach ($m['fam'] as $fam => $c) {
                $munPorFam[$fam][$m['nombre']] = $c;
            }
            $agregar('anm-mun-' . etl_nombre_seguro($k), 'Minería', 'Títulos por municipio', $pre . 'en el municipio de '
                . etl_nombre_propio($m['nombre']) . ' hay ' . ($m['n'] === 1 ? 'un título minero vigente' : $n($m['n']) . ' títulos mineros vigentes')
                . '; por mineral: ' . etl_lista_texto($m['fam'], 5) . '.', (float) $m['n'], $f, $corte, $url);
        }
        // Una ficha por mineral, con los municipios donde más se titula.
        foreach ($r['titulos_por_familia'] ?? [] as $fam => $c) {
            if (in_array($fam, ['Sin dato', 'Otros minerales'], true)) {
                continue;
            }
            arsort($munPorFam[$fam]);
            $agregar('anm-fam-' . etl_nombre_seguro(etl_norm((string) $fam)), 'Minería', 'Títulos de ' . mb_strtolower((string) $fam, 'UTF-8'),
                $pre . 'hay ' . $n($c) . ' títulos mineros vigentes de ' . mb_strtolower((string) $fam, 'UTF-8') . ' en Boyacá. Los municipios con más títulos de '
                . mb_strtolower((string) $fam, 'UTF-8') . ' son ' . etl_lista_texto($munPorFam[$fam] ?? [], 8) . '. Solicitudes en trámite de '
                . mb_strtolower((string) $fam, 'UTF-8') . ': ' . $n($r['solicitudes_por_familia'][$fam] ?? 0) . '.', (float) $c, $f, $corte, $url);
        }
    }

    return $fichas;
}
