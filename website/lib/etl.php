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
    $pnn = 'https://mapas.parquesnacionales.gov.co/arcgis/rest/services';
    $sgc = 'https://srvags.sgc.gov.co/arcgis/rest/services';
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
        // Va después de ANH y ANM: su resumen cruza las áreas protegidas con
        // los títulos mineros y los bloques de hidrocarburos ya descargados.
        'pnn_runap' => [
            'nombre' => 'RUNAP y páramos · áreas protegidas en Boyacá',
            'entidad' => 'Parques Nacionales Naturales de Colombia (RUNAP) y Ministerio de Ambiente (páramos)',
            'tipo' => 'arcgis_rest',
            'url' => $pnn,
            'visor' => 'https://runap.parquesnacionales.gov.co/',
            'frecuencia_horas' => 24 * 7,
            'observatorio' => 'ambiente',
            'resumen' => 'etl_runap_resumen',
            'recorte' => $recorte,
            'capas' => [
                'areas' => [
                    'titulo' => 'Áreas protegidas inscritas en el RUNAP',
                    'capa' => $pnn . '/pnn/runap/MapServer/0',
                    'geometria' => 'poligono',
                    'simplificar' => 0.0012,
                    'formato' => 'esri',
                    'campos' => [
                        'ap_nombre' => 'nombre', 'ap_categoria' => 'categoria',
                        'organizacion' => 'autoridad', 'condicion' => 'condicion',
                        'area_ha_total_geografica' => 'hectareas', 'fecha_inscrita' => 'inscrita',
                    ],
                    'fechas' => ['inscrita'],
                    // Municipios y hectáreas dentro de Boyacá; descarta las que
                    // solo rozan el límite departamental.
                    'enriquecer' => 'etl_runap_enriquecer',
                ],
                // Páramos delimitados por resolución del Ministerio de Ambiente
                // (cuenta oficial de datos abiertos del MADS en ArcGIS Online).
                // Ley 1930 de 2018: no se permite minería ni hidrocarburos en ellos.
                'paramos' => [
                    'titulo' => 'Páramos delimitados (Minambiente)',
                    'capa' => 'https://services6.arcgis.com/hxAwRYAu9QHliJ8T/arcgis/rest/services/P%C3%A1ramos_Delimitados/FeatureServer/0',
                    'geometria' => 'poligono',
                    'simplificar' => 0.0012,
                    'campos' => [
                        'id' => 'codigo', 'nombre' => 'nombre', 'acto_admin' => 'acto',
                        'escala' => 'escala', 'area_ha' => 'hectareas',
                    ],
                    'enriquecer' => 'etl_paramos_enriquecer',
                ],
            ],
        ],
        'sgc_amenazas' => [
            'nombre' => 'SGC · amenaza sísmica y fallas en Boyacá',
            'entidad' => 'Servicio Geológico Colombiano (SGC)',
            'tipo' => 'arcgis_rest',
            'url' => $sgc,
            'visor' => 'https://amenazasismica.sgc.gov.co/',
            'frecuencia_horas' => 24 * 30,
            'observatorio' => 'ambiente',
            'resumen' => 'etl_sgc_resumen',
            'recorte' => $recorte,
            'capas' => [
                // Modelo Nacional de Amenaza Sísmica (2018): un punto por cabecera
                // municipal; se publica como polígono del municipio.
                'amenaza' => [
                    'titulo' => 'Amenaza sísmica por municipio (PGA, Modelo Nacional 2018)',
                    'capa' => $sgc . '/Amenaza_Sismica/Mapa_Amenaza_Sismica_Nacional_PGA475/MapServer/0',
                    'geometria' => 'punto',
                    'campos' => [
                        'NOMMUN' => 'nombre_sgc', 'NIVEL' => 'nivel', 'AA' => 'aa', 'AV' => 'av',
                        'PGA75' => 'pga75', 'PGA225' => 'pga225', 'PGA475' => 'pga475',
                        'PGA975' => 'pga975', 'PGA2475' => 'pga2475',
                    ],
                    'municipio' => true,
                    'enriquecer' => 'etl_sgc_municipios',
                ],
                'fallas' => [
                    'titulo' => 'Fallas geológicas (Mapa Geológico de Colombia 2015)',
                    'capa' => $sgc . '/Mapa_Geologico_Colombia_2015/Mapa_Geologico_Colombia_2015/MapServer/18',
                    'geometria' => 'linea',
                    'simplificar' => 0.0008,
                    'campos' => ['TIPO' => 'tipo', 'NOMBREFALLA' => 'nombre'],
                    'enriquecer' => 'etl_sgc_fallas',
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

    // Margen de 30 min: el cron diario corre siempre a la misma hora y el resumen
    // anterior se escribió unos segundos o minutos después de esa hora; sin el
    // margen la fuente diaria se saltaba un día sí y otro no.
    return !is_file($res) || time() - (int) filemtime($res) > $horas * 3600 - 1800;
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
/** «128M» → bytes; -1 (sin límite) se trata como infinito. */
function etl_bytes_ini(string $v): float
{
    $v = trim($v);
    if ($v === '' || $v === '-1') {
        return INF;
    }
    $n = (float) $v;

    return $n * (['k' => 1024, 'm' => 1048576, 'g' => 1073741824][strtolower(substr($v, -1))] ?? 1);
}

function etl_ejecutar(string $fuente, string $disparador = 'cli', bool $forzar = false): array
{
    $def = etl_fuentes_codigo()[$fuente] ?? null;
    if (!$def) {
        return ['estado' => 'error', 'registros' => 0, 'bytes' => 0, 'capas' => [], 'mensaje' => 'Fuente desconocida: ' . $fuente];
    }
    // Las capas poligonales grandes (RUNAP) no caben en 128 MB al decodificarse.
    if (etl_bytes_ini((string) ini_get('memory_limit')) < 512 * 1024 * 1024) {
        @ini_set('memory_limit', '512M');
    }
    $dir = ETL_CACHE_DIR . '/' . etl_nombre_seguro($fuente);
    if ((!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) || !is_writable($dir)) {
        // Sin permiso de escritura (en producción el servidor web no escribe en el
        // docroot): no es una falla de la fuente, así que no se marca como error.
        // Las descargas las hace la tarea programada de root (etl_runner.php).
        return ['estado' => 'sin_permiso', 'registros' => 0, 'bytes' => 0, 'capas' => [],
            'mensaje' => 'El servidor web no puede escribir en data/etl/cache: esta fuente se actualiza con la tarea programada del servidor.'];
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
            // Algunos servidores viejos (10.x) dañan el GeoJSON simplificado: con
            // 'formato' => 'esri' se pide Esri JSON y se convierte aquí.
            'f' => ($capa['formato'] ?? '') === 'esri' ? 'json' : 'geojson',
        ];
        if (!empty($capa['simplificar'])) {
            $params['maxAllowableOffset'] = (string) $capa['simplificar'];
        }
        $d = etl_json(etl_http($capa['capa'] . '/query', $params, 90), 'registros');
        if ($params['f'] === 'json') {
            $d['features'] = etl_esri_a_geojson($d);
        }
        foreach ($d['features'] ?? [] as $f) {
            $features[(string) ($f['id'] ?? count($features))] = $f;
        }
    }

    return array_values($features);
}

/**
 * Esri JSON → GeoJSON. Puntos y polígonos: en Esri los anillos exteriores van
 * en sentido horario y los huecos al revés; cada hueco se asigna al exterior
 * que lo contiene.
 */
function etl_esri_a_geojson(array $d): array
{
    $oid = $d['objectIdFieldName'] ?? null;
    $salida = [];
    foreach ($d['features'] ?? [] as $f) {
        $a = $f['attributes'] ?? [];
        $g = $f['geometry'] ?? null;
        $geo = null;
        if (isset($g['x'], $g['y'])) {
            $geo = ['type' => 'Point', 'coordinates' => [$g['x'], $g['y']]];
        } elseif (!empty($g['rings'])) {
            $ext = [];
            $huecos = [];
            foreach ($g['rings'] as $r) {
                $s = 0.0;
                for ($i = 0, $n = count($r), $j = $n - 1; $i < $n; $j = $i++) {
                    $s += ($r[$i][0] - $r[$j][0]) * ($r[$i][1] + $r[$j][1]);
                }
                if ($s > 0) {
                    $ext[] = [$r];   // horario: exterior
                } else {
                    $huecos[] = $r;
                }
            }
            foreach ($huecos as $h) {
                foreach ($ext as $k => $p) {
                    if (etl_geo_en($h[0][0], $h[0][1], etl_geo_indice([$p], 8))) {
                        $ext[$k][] = $h;
                        break;
                    }
                }
            }
            if ($ext) {
                $geo = count($ext) === 1 ? ['type' => 'Polygon', 'coordinates' => $ext[0]]
                    : ['type' => 'MultiPolygon', 'coordinates' => $ext];
            }
        } elseif (!empty($g['paths'])) {
            $geo = count($g['paths']) === 1 ? ['type' => 'LineString', 'coordinates' => $g['paths'][0]]
                : ['type' => 'MultiLineString', 'coordinates' => $g['paths']];
        }
        $salida[] = ['type' => 'Feature', 'id' => $oid ? ($a[$oid] ?? null) : null, 'properties' => $a, 'geometry' => $geo];
    }

    return $salida;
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
            if (!empty($capa['enriquecer']) && is_callable($capa['enriquecer'])) {
                $feat = ($capa['enriquecer'])($feat);
            }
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
/*  Geometría sencilla (sin librerías): muestreo en rejilla            */
/* ------------------------------------------------------------------ */

/** Polígonos de una geometría GeoJSON: lista de polígonos, cada uno con sus anillos. */
function etl_geo_poligonos(?array $g): array
{
    $t = $g['type'] ?? '';
    if ($t === 'Polygon') {
        return [$g['coordinates']];
    }

    return $t === 'MultiPolygon' ? $g['coordinates'] : [];
}

function etl_geo_caja(array $polis): array
{
    $c = [INF, INF, -INF, -INF];
    foreach ($polis as $p) {
        foreach ($p[0] ?? [] as $pt) {
            $c = [min($c[0], $pt[0]), min($c[1], $pt[1]), max($c[2], $pt[0]), max($c[3], $pt[1])];
        }
    }

    return $c;
}

function etl_geo_cruzan(array $a, array $b): bool
{
    return $a[0] <= $b[2] && $b[0] <= $a[2] && $a[1] <= $b[3] && $b[1] <= $a[3];
}

/**
 * Índice de bordes por franjas horizontales: la prueba punto-en-polígono solo
 * revisa los bordes de la franja del punto. Paridad global de cruces (vale
 * para polígonos con huecos y multipolígonos sin solapes).
 */
function etl_geo_indice(array $polis, int $franjas = 512): array
{
    $c = etl_geo_caja($polis);
    $ix = ['caja' => $c, 'n' => $franjas, 'alto' => max(1e-12, ($c[3] - $c[1]) / $franjas), 'f' => []];
    if (!is_finite($c[0])) {
        return $ix;
    }
    foreach ($polis as $p) {
        foreach ($p as $a) {
            $n = count($a);
            for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
                [$x1, $y1] = $a[$j];
                [$x2, $y2] = $a[$i];
                if ($y1 === $y2) {
                    continue;
                }
                $b0 = max(0, (int) floor((min($y1, $y2) - $c[1]) / $ix['alto']));
                $b1 = min($franjas - 1, (int) floor((max($y1, $y2) - $c[1]) / $ix['alto']));
                for ($b = $b0; $b <= $b1; $b++) {
                    $ix['f'][$b][] = [$x1, $y1, $x2, $y2];
                }
            }
        }
    }

    return $ix;
}

function etl_geo_en(float $x, float $y, array $ix): bool
{
    [$x0, $y0, $x1, $y1] = $ix['caja'];
    if ($x < $x0 || $x > $x1 || $y < $y0 || $y > $y1) {
        return false;
    }
    $dentro = false;
    foreach ($ix['f'][min($ix['n'] - 1, (int) floor(($y - $y0) / $ix['alto']))] ?? [] as [$ax, $ay, $bx, $by]) {
        if (($ay > $y) !== ($by > $y) && $x < ($bx - $ax) * ($y - $ay) / ($by - $ay) + $ax) {
            $dentro = !$dentro;
        }
    }

    return $dentro;
}

/**
 * Puntos de una rejilla regular que caen dentro de los polígonos. El paso se
 * ajusta para no pasar de $max puntos en la caja. Devuelve [puntos, paso].
 */
function etl_geo_rejilla(array $polis, int $max = 4000, float $minimo = 0.0005): array
{
    $ix = etl_geo_indice($polis);
    $c = $ix['caja'];
    if (!is_finite($c[0])) {
        return [[], $minimo];
    }
    $paso = max($minimo, sqrt((($c[2] - $c[0]) * ($c[3] - $c[1])) / $max));
    $pts = [];
    for ($y = $c[1] + $paso / 2; $y < $c[3]; $y += $paso) {
        for ($x = $c[0] + $paso / 2; $x < $c[2]; $x += $paso) {
            if (etl_geo_en($x, $y, $ix)) {
                $pts[] = [$x, $y];
            }
        }
    }

    return [$pts, $paso];
}

/** Hectáreas de una celda de $paso grados a la latitud $lat. */
function etl_geo_ha_celda(float $paso, float $lat): float
{
    return ($paso * 111.32 * cos(deg2rad($lat))) * ($paso * 110.57) * 100;
}

/* ------------------------------------------------------------------ */
/*  RUNAP: áreas protegidas y cruce con minería e hidrocarburos        */
/* ------------------------------------------------------------------ */

/** Categorías que el Código de Minas señala como zonas excluibles de la minería. */
function etl_runap_excluibles(): array
{
    return [
        'Parque Nacional Natural', 'Santuario de Fauna y Flora',
        'Parques Naturales Regionales',
        'Reservas Forestales Protectoras Nacionales', 'Reservas Forestales Protectoras Regionales',
    ];
}

function etl_runap_ambito(string $categoria): string
{
    if (stripos($categoria, 'Sociedad Civil') !== false) {
        return 'privada';
    }

    return preg_match('/Nacional|Santuario/u', $categoria) ? 'nacional' : 'regional';
}

/**
 * Para cada área: municipios de Boyacá que abarca y hectáreas dentro del
 * departamento (proporción de la rejilla × área oficial). Descarta las que
 * apenas rozan el límite, que entran por la consulta espacial.
 */
function etl_runap_enriquecer(array $feat): array
{
    $salida = [];
    foreach ($feat as $f) {
        if ($f = etl_ubicar_en_boyaca($f)) {
            $f['properties']['ambito'] = etl_runap_ambito((string) ($f['properties']['categoria'] ?? ''));
            $salida[] = $f;
        }
    }

    return etl_runap_marcar_cruces($salida, 'etl_runap_cruces');
}

/**
 * Páramos: el servicio trae cada complejo partido en varios polígonos; se unen
 * en un multipolígono por código y se ubican en Boyacá igual que las áreas.
 */
function etl_paramos_enriquecer(array $feat): array
{
    $grupos = [];
    foreach ($feat as $f) {
        $p = $f['properties'];
        $k = (string) ($p['codigo'] ?? $p['nombre'] ?? count($grupos));
        if (!isset($grupos[$k])) {
            $grupos[$k] = ['type' => 'Feature', 'properties' => $p + ['categoria' => 'Páramo delimitado'],
                'geometry' => ['type' => 'MultiPolygon', 'coordinates' => []]];
            $grupos[$k]['properties']['hectareas'] = 0.0;
        }
        $grupos[$k]['properties']['hectareas'] += (float) ($p['hectareas'] ?? 0);
        foreach (etl_geo_poligonos($f['geometry']) as $poli) {
            $grupos[$k]['geometry']['coordinates'][] = $poli;
        }
    }
    $salida = [];
    foreach ($grupos as $g) {
        $g['properties']['hectareas'] = round($g['properties']['hectareas'], 2);
        // La parte en Boyacá se mide sobre el complejo entero.
        if ($g = etl_ubicar_en_boyaca($g)) {
            $salida[] = $g;
        }
    }

    return etl_runap_marcar_cruces($salida, 'etl_paramos_cruces');
}

/**
 * Municipios de Boyacá que abarca un polígono y hectáreas dentro del
 * departamento (proporción de la rejilla × área oficial). Devuelve null si
 * apenas roza el límite (entra por la consulta espacial).
 */
function etl_ubicar_en_boyaca(array $f): ?array
{
    $polis = etl_geo_poligonos($f['geometry'] ?? null);
    $p = $f['properties'];
    $haOficial = (float) ($p['hectareas'] ?? 0);
    [$pts, $paso] = etl_geo_rejilla($polis, 3000, 0.0005);
    $mun = [];
    $enBoyaca = 0;
    foreach ($pts as [$x, $y]) {
        if ($m = etl_municipio_de($x, $y)) {
            $enBoyaca++;
            $mun[$m['nombre']] = ($mun[$m['nombre']] ?? 0) + 1;
        }
    }
    if ($pts === []) {
        // Muy pequeño para la rejilla: se ubica por el promedio de sus vértices.
        $v = $polis[0][0] ?? [];
        if (!$v) {
            return null;
        }
        $m = etl_municipio_de(array_sum(array_column($v, 0)) / count($v), array_sum(array_column($v, 1)) / count($v));
        if (!$m) {
            return null;
        }
        $mun = [$m['nombre'] => 1];
        $frac = 1.0;
    } else {
        $frac = $enBoyaca / count($pts);
    }
    if ($haOficial <= 0 && $pts) {
        $c = etl_geo_caja($polis);
        $haOficial = count($pts) * etl_geo_ha_celda($paso, ($c[1] + $c[3]) / 2);
    }
    $haBoy = $frac >= 0.97 ? $haOficial : $frac * $haOficial;
    if ($mun === [] || ($frac < 0.02 && $haBoy < 100)) {
        return null;
    }
    arsort($mun);
    $p['municipios'] = implode(', ', array_keys($mun));
    $p['hectareas_boyaca'] = round($haBoy);
    $f['properties'] = $p;

    return $f;
}

/** Calcula el cruce, lo guarda para el resumen y anota los conteos en cada polígono. */
function etl_runap_marcar_cruces(array $salida, string $clave): array
{
    $cruces = etl_runap_cruces($salida);
    $GLOBALS[$clave] = $cruces;
    foreach ($salida as $i => &$f) {
        $f['properties']['titulos_mineros'] = $cruces['por_area'][$i]['titulos'] ?? 0;
        $f['properties']['hectareas_mineras'] = round($cruces['por_area'][$i]['hectareas'] ?? 0);
        $f['properties']['bloques_hidrocarburos'] = $cruces['por_area'][$i]['bloques'] ?? 0;
    }
    unset($f);

    return $salida;
}

/**
 * Superposición de cada polígono de $objetos con las áreas protegidas: se
 * muestrea el objeto en rejilla y se cuenta qué parte cae en cada área.
 *
 * @return array<int, array<int, float>> índice del objeto → índice del área → hectáreas
 */
function etl_runap_superponer(array $objetos, array $areas, int $max, float $minimo): array
{
    $idx = [];
    foreach ($areas as $i => $a) {
        $polis = etl_geo_poligonos($a['geometry']);
        $idx[$i] = etl_geo_indice($polis);
    }
    $r = [];
    foreach ($objetos as $k => $o) {
        $polis = etl_geo_poligonos($o['geometry'] ?? null);
        $caja = etl_geo_caja($polis);
        $cand = array_filter($idx, fn ($a) => etl_geo_cruzan($a['caja'], $caja));
        if (!$cand) {
            continue;
        }
        [$pts, $paso] = etl_geo_rejilla($polis, $max, $minimo);
        if (!$pts) {
            continue;
        }
        $ha = (float) ($o['properties']['hectareas'] ?? 0);
        $celda = $ha > 0 ? $ha / count($pts) : etl_geo_ha_celda($paso, ($caja[1] + $caja[3]) / 2);
        foreach ($cand as $i => $a) {
            $n = 0;
            foreach ($pts as [$x, $y]) {
                if (etl_geo_en($x, $y, $a)) {
                    $n++;
                }
            }
            // Dos puntos como mínimo, para no contar el roce de los bordes.
            if ($n >= 2 && $n * $celda >= 1) {
                $r[$k][$i] = $n * $celda;
            }
        }
    }

    return $r;
}

/** Cruza las áreas protegidas con los títulos mineros (ANM) y los bloques de hidrocarburos (ANH). */
function etl_runap_cruces(array $areas): array
{
    $leer = static function (string $fuente, string $capa): array {
        $p = etl_archivo($fuente, $capa . '.geojson');

        return $p ? (json_decode((string) file_get_contents($p), true)['features'] ?? []) : [];
    };
    $corte = static fn (string $f) => etl_resumen($f)['generado'] ?? null;
    $out = ['por_area' => [], 'mineria' => [], 'hidrocarburos' => [],
        'corte_mineria' => $corte('anm_mineria'), 'corte_hidrocarburos' => $corte('anh_geovisor')];

    $titulos = $leer('anm_mineria', 'titulos');
    foreach (etl_runap_superponer($titulos, $areas, 1500, 0.0003) as $k => $porArea) {
        $t = $titulos[$k]['properties'];
        foreach ($porArea as $i => $ha) {
            $a = $areas[$i]['properties'];
            $out['por_area'][$i]['titulos'] = ($out['por_area'][$i]['titulos'] ?? 0) + 1;
            $out['por_area'][$i]['hectareas'] = ($out['por_area'][$i]['hectareas'] ?? 0) + $ha;
            $out['mineria'][] = [
                'expediente' => $t['expediente'] ?? null, 'titular' => $t['titular'] ?? null,
                'minerales' => $t['minerales'] ?? null, 'familia' => $t['familia'] ?? null,
                'etapa' => $t['etapa'] ?? null, 'inscripcion' => $t['inscripcion'] ?? null,
                'area' => $a['nombre'] ?? null, 'categoria' => $a['categoria'] ?? null,
                'area_inscrita' => $a['inscrita'] ?? null, 'hectareas' => round($ha, 1),
            ];
        }
    }
    usort($out['mineria'], fn ($x, $y) => $y['hectareas'] <=> $x['hectareas']);

    // Solo bloques con contrato (exploración, evaluación o producción).
    $bloques = array_values(array_filter($leer('anh_geovisor', 'areas'), fn ($f) => in_array(
        $f['properties']['estado'] ?? '', ['EXPLORACION', 'EVALUACION', 'PRODUCCION'], true)));
    foreach (etl_runap_superponer($bloques, $areas, 3000, 0.002) as $k => $porArea) {
        $b = $bloques[$k]['properties'];
        foreach ($porArea as $i => $ha) {
            $a = $areas[$i]['properties'];
            $out['por_area'][$i]['bloques'] = ($out['por_area'][$i]['bloques'] ?? 0) + 1;
            $out['hidrocarburos'][] = [
                'contrato' => $b['contrato'] ?? null, 'operador' => $b['operador'] ?? null,
                'estado' => $b['estado'] ?? null, 'area' => $a['nombre'] ?? null,
                'categoria' => $a['categoria'] ?? null, 'hectareas' => round($ha),
            ];
        }
    }
    usort($out['hidrocarburos'], fn ($x, $y) => $y['hectareas'] <=> $x['hectareas']);

    return $out;
}

function etl_runap_resumen(array $def, array $datos, array $res): array
{
    $areas = $datos['areas'] ?? [];
    $cruces = $GLOBALS['etl_runap_cruces'] ?? etl_runap_cruces($areas);
    $excluibles = etl_runap_excluibles();

    $porCat = [];
    $porMun = [];
    $haTotal = 0.0;
    foreach ($areas as $f) {
        $p = $f['properties'];
        $cat = (string) ($p['categoria'] ?? 'Sin dato');
        $porCat[$cat]['areas'] = ($porCat[$cat]['areas'] ?? 0) + 1;
        $porCat[$cat]['hectareas'] = ($porCat[$cat]['hectareas'] ?? 0) + (float) ($p['hectareas_boyaca'] ?? 0);
        $haTotal += (float) ($p['hectareas_boyaca'] ?? 0);
        foreach (array_filter(array_map('trim', explode(',', (string) ($p['municipios'] ?? '')))) as $m) {
            $porMun[$m] = ($porMun[$m] ?? 0) + 1;
        }
    }
    uasort($porCat, fn ($a, $b) => $b['hectareas'] <=> $a['hectareas']);
    foreach ($porCat as &$c) {
        $c['hectareas'] = round($c['hectareas']);
    }
    unset($c);
    arsort($porMun);

    $mayores = array_map(fn ($f) => [
        'nombre' => $f['properties']['nombre'] ?? null,
        'categoria' => $f['properties']['categoria'] ?? null,
        'hectareas_boyaca' => $f['properties']['hectareas_boyaca'] ?? 0,
        'municipios' => $f['properties']['municipios'] ?? null,
        'titulos_mineros' => $f['properties']['titulos_mineros'] ?? 0,
    ], $areas);
    usort($mayores, fn ($a, $b) => $b['hectareas_boyaca'] <=> $a['hectareas_boyaca']);

    $min = $cruces['mineria'];
    $minExcl = array_filter($min, fn ($c) => in_array($c['categoria'], $excluibles, true));
    $porAreaMin = [];
    foreach ($min as $c) {
        $k = (string) $c['area'];
        $porAreaMin[$k] = $porAreaMin[$k] ?? ['categoria' => $c['categoria'], 'titulos' => 0, 'hectareas' => 0.0];
        $porAreaMin[$k]['titulos']++;
        $porAreaMin[$k]['hectareas'] += $c['hectareas'];
    }
    uasort($porAreaMin, fn ($a, $b) => $b['titulos'] <=> $a['titulos'] ?: $b['hectareas'] <=> $a['hectareas']);
    foreach ($porAreaMin as &$c) {
        $c['hectareas'] = round($c['hectareas']);
    }
    unset($c);

    $capas = [];
    foreach ($def['capas'] as $clave => $c) {
        $capas[$clave] = [
            'titulo' => $c['titulo'],
            'registros' => count($datos[$clave] ?? []),
            'estado' => $res['capas'][$clave]['estado'] ?? 'ok',
            'servicio' => $c['capa'],
        ];
    }
    $cuenta = fn (string $ambito) => count(array_filter($areas, fn ($f) => ($f['properties']['ambito'] ?? '') === $ambito));

    // Páramos delimitados y su cruce.
    $paramos = $datos['paramos'] ?? [];
    $crP = $GLOBALS['etl_paramos_cruces'] ?? etl_runap_cruces($paramos);
    $listaP = array_map(fn ($f) => array_intersect_key($f['properties'], array_flip([
        'nombre', 'codigo', 'acto', 'escala', 'hectareas', 'hectareas_boyaca', 'municipios',
        'titulos_mineros', 'hectareas_mineras', 'bloques_hidrocarburos',
    ])), $paramos);
    usort($listaP, fn ($a, $b) => ($b['hectareas_boyaca'] ?? 0) <=> ($a['hectareas_boyaca'] ?? 0));
    $munP = [];
    foreach ($paramos as $f) {
        foreach (array_filter(array_map('trim', explode(',', (string) ($f['properties']['municipios'] ?? '')))) as $m) {
            $munP[$m] = true;
        }
    }

    return [
        'fuente' => $def['entidad'],
        'visor' => $def['visor'] ?? $def['url'],
        'generado' => date('c'),
        'estado' => $res['estado'],
        'capas' => $capas,
        'indicadores' => [
            'areas' => count($areas),
            'hectareas_boyaca' => round($haTotal),
            'municipios_con_areas' => count($porMun),
            'areas_nacionales' => $cuenta('nacional'),
            'areas_regionales' => $cuenta('regional'),
            'reservas_sociedad_civil' => $cuenta('privada'),
            'titulos_superpuestos' => count(array_unique(array_column($min, 'expediente'))),
            'hectareas_mineras_superpuestas' => round(array_sum(array_column($min, 'hectareas'))),
            'titulos_en_zonas_excluibles' => count(array_unique(array_column($minExcl, 'expediente'))),
            'areas_con_titulos' => count($porAreaMin),
            'bloques_hidrocarburos_superpuestos' => count(array_unique(array_column($cruces['hidrocarburos'], 'contrato'))),
            'paramos' => count($paramos),
            'hectareas_paramo_boyaca' => round(array_sum(array_column($listaP, 'hectareas_boyaca'))),
            'municipios_con_paramo' => count($munP),
            'titulos_en_paramos' => count(array_unique(array_column($crP['mineria'], 'expediente'))),
            'hectareas_mineras_en_paramos' => round(array_sum(array_column($crP['mineria'], 'hectareas'))),
            'bloques_en_paramos' => count(array_unique(array_column($crP['hidrocarburos'], 'contrato'))),
        ],
        'paramos' => $listaP,
        'cruce_paramos' => [
            'corte_mineria' => $crP['corte_mineria'],
            'corte_hidrocarburos' => $crP['corte_hidrocarburos'],
            'titulos' => array_slice($crP['mineria'], 0, 60),
            'bloques' => $crP['hidrocarburos'],
        ],
        'por_categoria' => $porCat,
        'por_municipio' => array_slice($porMun, 0, 15, true),
        'areas_mayores' => array_slice($mayores, 0, 15),
        'cruce_mineria' => [
            'corte' => $cruces['corte_mineria'],
            'por_area' => $porAreaMin,
            'titulos' => array_slice($min, 0, 60),
        ],
        'cruce_hidrocarburos' => [
            'corte' => $cruces['corte_hidrocarburos'],
            'bloques' => $cruces['hidrocarburos'],
        ],
        'zonas_excluibles' => $excluibles,
        'nota' => 'Áreas del Registro Único Nacional de Áreas Protegidas con territorio en Boyacá. Las hectáreas en Boyacá y las superposiciones son aproximadas: se calculan por muestreo sobre geometrías simplificadas. Una superposición no prueba una infracción: el título puede ser anterior a la declaratoria del área y en los distritos de manejo integrado y las reservas de la sociedad civil los usos dependen de su zonificación. Los páramos son los delimitados por resolución del Ministerio de Ambiente (la Ley 1930 de 2018 prohíbe en ellos la minería y los hidrocarburos); el de Pisba no figura en esa capa oficial.',
    ];
}

/* ------------------------------------------------------------------ */
/*  SGC: amenaza sísmica por municipio y fallas geológicas             */
/* ------------------------------------------------------------------ */

/** Kilómetros de una línea (haversine); con $soloBoyaca, solo los tramos cuyo punto medio cae en Boyacá. */
function etl_geo_km(?array $g, bool $soloBoyaca = false): float
{
    $lineas = ($g['type'] ?? '') === 'LineString' ? [$g['coordinates']] : (($g['type'] ?? '') === 'MultiLineString' ? $g['coordinates'] : []);
    $km = 0.0;
    foreach ($lineas as $l) {
        for ($i = 1, $n = count($l); $i < $n; $i++) {
            [$x1, $y1] = $l[$i - 1];
            [$x2, $y2] = $l[$i];
            if ($soloBoyaca && !etl_municipio_de(($x1 + $x2) / 2, ($y1 + $y2) / 2)) {
                continue;
            }
            $a = sin(deg2rad($y2 - $y1) / 2) ** 2 + cos(deg2rad($y1)) * cos(deg2rad($y2)) * sin(deg2rad($x2 - $x1) / 2) ** 2;
            $km += 6371.0 * 2 * atan2(sqrt($a), sqrt(1 - $a));
        }
    }

    return $km;
}

/** Cada cabecera con su amenaza se convierte en el polígono de su municipio (mapa de coropletas). */
function etl_sgc_municipios(array $feat): array
{
    $mun = [];
    foreach (etl_municipios_boyaca() as $m) {
        $mun[$m['dane']] = $m;
    }
    $salida = [];
    foreach ($feat as $f) {
        $p = $f['properties'];
        $m = $mun[$p['dane'] ?? ''] ?? null;
        if (!$m || isset($salida[$m['dane']])) {
            continue;   // cabecera fuera de Boyacá o repetida
        }
        $p['municipio'] = etl_nombre_propio($m['nombre']);
        unset($p['nombre_sgc']);
        $salida[$m['dane']] = [
            'type' => 'Feature',
            'properties' => $p,
            'geometry' => ['type' => 'MultiPolygon', 'coordinates' => array_map(fn ($a) => [etl_redondear($a)], $m['anillos'])],
        ];
    }

    return array_values($salida);
}

/** Fallas: longitud dentro de Boyacá; se descartan las que quedan por fuera. */
function etl_sgc_fallas(array $feat): array
{
    $salida = [];
    foreach ($feat as $f) {
        $km = etl_geo_km($f['geometry'] ?? null, true);
        if ($km < 0.05) {
            continue;
        }
        $f['properties']['km_boyaca'] = round($km, 1);
        $f['properties']['nombre'] = $f['properties']['nombre'] ?? null;
        $salida[] = $f;
    }

    return $salida;
}

function etl_sgc_resumen(array $def, array $datos, array $res): array
{
    $am = $datos['amenaza'] ?? [];
    $fa = $datos['fallas'] ?? [];
    $mun = array_map(fn ($f) => [
        'municipio' => $f['properties']['municipio'] ?? null, 'dane' => $f['properties']['dane'] ?? null,
        'nivel' => $f['properties']['nivel'] ?? null, 'pga475' => $f['properties']['pga475'] ?? null,
        'aa' => $f['properties']['aa'] ?? null, 'av' => $f['properties']['av'] ?? null,
    ], $am);
    usort($mun, fn ($a, $b) => ($b['pga475'] ?? 0) <=> ($a['pga475'] ?? 0) ?: strcmp((string) $a['municipio'], (string) $b['municipio']));
    $pga = array_filter(array_column($mun, 'pga475'), 'is_numeric');
    $km = 0.0;
    $porNombre = [];
    foreach ($fa as $f) {
        $km += (float) $f['properties']['km_boyaca'];
        $n = trim((string) ($f['properties']['nombre'] ?? ''));
        if ($n !== '') {
            $porNombre[$n] = ($porNombre[$n] ?? 0) + (float) $f['properties']['km_boyaca'];
        }
    }
    arsort($porNombre);
    $capas = [];
    foreach ($def['capas'] as $clave => $c) {
        $capas[$clave] = ['titulo' => $c['titulo'], 'registros' => count($datos[$clave] ?? []),
            'estado' => $res['capas'][$clave]['estado'] ?? 'ok', 'servicio' => $c['capa']];
    }

    return [
        'fuente' => $def['entidad'],
        'visor' => $def['visor'] ?? $def['url'],
        'generado' => date('c'),
        'estado' => $res['estado'],
        'capas' => $capas,
        'indicadores' => [
            'municipios' => count($mun),
            'municipios_amenaza_alta' => count(array_filter($mun, fn ($m) => ($m['nivel'] ?? '') === 'Alta')),
            'municipios_amenaza_intermedia' => count(array_filter($mun, fn ($m) => ($m['nivel'] ?? '') === 'Intermedia')),
            'municipios_amenaza_baja' => count(array_filter($mun, fn ($m) => ($m['nivel'] ?? '') === 'Baja')),
            'pga475_max' => $pga ? max($pga) : null,
            'pga475_min' => $pga ? min($pga) : null,
            'fallas' => count($fa),
            'fallas_km' => round($km),
            'fallas_con_nombre' => count($porNombre),
        ],
        'municipios' => $mun,
        'por_nivel' => etl_contar($am, 'nivel'),
        'fallas_principales' => array_map(fn ($v) => round($v), array_slice($porNombre, 0, 12, true)),
        'nota' => 'Amenaza sísmica del Modelo Nacional de Amenaza Sísmica de Colombia (SGC, 2018): PGA es la aceleración máxima del terreno en roca, en cm/s² (gal), con 10 % de probabilidad de ser excedida en 50 años (periodo de retorno de 475 años), calculada en la cabecera municipal. El nivel de amenaza y los coeficientes Aa y Av son los del reglamento NSR-10. Fallas del Mapa Geológico de Colombia 2015 a escala 1:1.000.000; la longitud cuenta solo los tramos dentro de Boyacá.',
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

/**
 * Avisa por correo cuando aparecen alertas nuevas, cuando se resuelven y, si
 * siguen sin resolverse, como recordatorio cada 7 días. Lo llama el ejecutor
 * del cron. Sin config/correo.local.php no hace nada.
 *
 * @return string qué pasó (para el log)
 */
function etl_avisar_alertas(): string
{
    require_once __DIR__ . '/correo.php';
    if (!correo_config()) {
        return 'correo sin configurar (config/correo.local.php); no se avisa';
    }
    $archivo = ETL_CACHE_DIR . '/alertas_avisadas.json';
    $prev = json_decode((string) @file_get_contents($archivo), true) ?: ['claves' => [], 'enviado' => null];
    $alertas = etl_alertas();
    $actuales = [];
    foreach ($alertas as $a) {
        $actuales[$a['clave'] . ':' . $a['nivel']] = $a;
    }
    $nuevas = array_diff_key($actuales, array_flip($prev['claves'] ?? []));
    $resueltas = array_diff($prev['claves'] ?? [], array_keys($actuales));
    $recordar = $actuales && !$nuevas && $prev['enviado'] && time() - (int) strtotime((string) $prev['enviado']) > 7 * 86400;
    if (!$nuevas && !$resueltas && !$recordar) {
        return $actuales ? 'alertas ya avisadas; sin cambios' : 'sin alertas';
    }

    $sitio = 'https://observatorios.boyaca.gov.co';
    $l = ['Motor de datos de la Red de Observatorios de Boyacá — ' . etl_fecha_larga(date('c')) . '.', ''];
    if ($actuales) {
        $l[] = 'Fuentes que necesitan atención:';
        foreach ($actuales as $k => $a) {
            $l[] = '  • ' . $a['nombre'] . (isset($nuevas[$k]) ? ' (nueva)' : '') . ': ' . $a['motivo'];
        }
        $l[] = '';
    }
    if ($resueltas) {
        $nombres = array_column(etl_estado_fuentes(true), 'nombre', 'clave');
        $l[] = 'Fuentes que volvieron a la normalidad:';
        foreach ($resueltas as $k) {
            $c = explode(':', $k)[0];
            $l[] = '  • ' . ($nombres[$c] ?? $c);
        }
        $l[] = '';
    }
    $l[] = 'Mientras una fuente falla, el sitio sigue mostrando su última copia buena.';
    $l[] = 'Detalle y bitácora: ' . $sitio . '/cms/fuentes-datos.php';
    $l[] = 'Estado público de los datos: ' . $sitio . '/estado-observatorio.php';
    $l[] = '';
    $l[] = 'Mensaje automático; no responda a este correo.';
    $asunto = $actuales
        ? 'Alerta de datos: ' . count($actuales) . ' fuente' . (count($actuales) === 1 ? '' : 's') . ' con problemas' . ($recordar ? ' (recordatorio)' : '')
        : 'Datos: todas las fuentes volvieron a la normalidad';

    $error = correo_enviar($asunto, implode("\n", $l));
    if ($error !== '') {
        etl_log_archivo('correo', 'error', $error);

        return 'no se pudo enviar el aviso: ' . $error;
    }
    etl_escribir($archivo, (string) json_encode(['claves' => array_keys($actuales), 'enviado' => date('c')]));

    return 'aviso enviado a ' . count(correo_config()['destinatarios']) . ' destinatario(s): ' . $asunto;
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

    return preg_replace_callback('/\b(S\.a\.s\.?|S\.a\.?|Sas|S A|Ltda|Ltd|Ag|B\.v\.?|Anh|Vmm|Cor|Lla)(?=\s|$|,|\))/u',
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
    $agregar = static function (string $id, string $actividad, string $sector, string $texto, ?float $valor, string $fuente, string $corte, string $url, string $dimension = 'Económica') use (&$fichas): void {
        $fichas[] = [
            'id' => $id, 'dimension' => $dimension, 'actividad' => $actividad, 'sector' => $sector,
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

    // ── Áreas protegidas (RUNAP) y su cruce con minería e hidrocarburos ──
    if ($r = etl_resumen('pnn_runap')) {
        $i = $r['indicadores'] ?? [];
        $corte = (string) ($r['generado'] ?? '');
        $f = 'Registro Único Nacional de Áreas Protegidas (RUNAP), Parques Nacionales Naturales · corte ' . etl_fecha_larga($corte);
        $url = 'https://observatorios.boyaca.gov.co/observatorio.php?slug=ambiente#areas-protegidas';
        // Lo específico va primero (mejor búsqueda semántica) y la fuente al final.
        $pre = 'Áreas protegidas en Boyacá: ';
        $fin = ' Fuente: ' . $f . '.';
        $amb = 'Ambiental';
        $cats = [];
        foreach ($r['por_categoria'] ?? [] as $c => $d) {
            $cats[] = $c . ' (' . $n($d['areas']) . ', ' . $n($d['hectareas']) . ' ha)';
        }
        $agregar('runap-areas', 'Áreas protegidas', 'Resumen', $pre . 'Boyacá tiene ' . $n($i['areas'] ?? 0)
            . ' áreas protegidas inscritas en el RUNAP con territorio en ' . $n($i['municipios_con_areas'] ?? 0)
            . ' municipios, que suman cerca de ' . $n($i['hectareas_boyaca'] ?? 0) . ' hectáreas dentro del departamento: '
            . $n($i['areas_nacionales'] ?? 0) . ' nacionales, ' . $n($i['areas_regionales'] ?? 0) . ' regionales y '
            . $n($i['reservas_sociedad_civil'] ?? 0) . ' reservas naturales de la sociedad civil. Por categoría: ' . implode('; ', $cats) . '.' . $fin,
            (float) ($i['areas'] ?? 0), $f, $corte, $url, $amb);
        $may = [];
        foreach (array_slice($r['areas_mayores'] ?? [], 0, 8) as $a) {
            $may[] = $a['nombre'] . ' (' . $a['categoria'] . ', ' . $n($a['hectareas_boyaca']) . ' ha)';
        }
        $agregar('runap-mayores', 'Áreas protegidas', 'Áreas más extensas', $pre . 'las áreas protegidas más extensas dentro de Boyacá son '
            . implode('; ', $may) . '.' . $fin, null, $f, $corte, $url, $amb);
        $cm = $r['cruce_mineria'] ?? [];
        $porArea = [];
        foreach (array_slice($cm['por_area'] ?? [], 0, 8, true) as $a => $d) {
            $porArea[] = $a . ' (' . $d['categoria'] . ': ' . $n($d['titulos']) . ' títulos, ≈' . $n($d['hectareas']) . ' ha)';
        }
        $agregar('runap-mineria', 'Áreas protegidas', 'Superposición con minería', $pre . 'según el cruce del observatorio con los títulos mineros vigentes de la ANM (corte '
            . etl_fecha_larga($cm['corte'] ?? null) . '), ' . $n($i['titulos_superpuestos'] ?? 0) . ' títulos se superponen con '
            . $n($i['areas_con_titulos'] ?? 0) . ' áreas protegidas, en cerca de ' . $n($i['hectareas_mineras_superpuestas'] ?? 0) . ' hectáreas; '
            . $n($i['titulos_en_zonas_excluibles'] ?? 0) . ' de ellos tocan parques, santuarios o reservas forestales protectoras, categorías que el Código de Minas señala como excluibles de la minería. '
            . ($porArea ? 'Áreas con más títulos superpuestos: ' . implode('; ', $porArea) . '. ' : '')
            . 'La superposición es aproximada y no prueba una infracción: el título puede ser anterior al área y en los distritos de manejo integrado los usos dependen de la zonificación.' . $fin,
            (float) ($i['titulos_superpuestos'] ?? 0), $f, $corte, $url, $amb);
        $bl = [];
        foreach ($r['cruce_hidrocarburos']['bloques'] ?? [] as $b) {
            $bl[] = 'bloque ' . etl_nombre_propio((string) $b['contrato']) . ' (' . etl_nombre_propio((string) $b['operador']) . ', '
                . etl_nombre_propio((string) $b['estado']) . ') con ' . $b['area'] . ' (≈' . $n($b['hectareas']) . ' ha)';
        }
        if ($bl) {
            $agregar('runap-hidrocarburos', 'Áreas protegidas', 'Superposición con hidrocarburos', $pre . $n($i['bloques_hidrocarburos_superpuestos'] ?? 0)
                . ' bloques de hidrocarburos con contrato de la ANH se superponen con áreas protegidas: ' . implode('; ', $bl)
                . '. La superposición es entre polígonos, es aproximada y no indica que haya actividades dentro del área protegida.' . $fin,
                (float) count($bl), $f, $corte, $url, $amb);
        }
        // Una ficha por área y otra por municipio.
        $p = etl_archivo('pnn_runap', 'areas.geojson');
        $areas = $p ? (json_decode((string) file_get_contents($p), true)['features'] ?? []) : [];
        $porMun = [];
        foreach ($areas as $a) {
            $q = $a['properties'];
            $muns = array_filter(array_map('trim', explode(',', (string) ($q['municipios'] ?? ''))));
            foreach ($muns as $m) {
                $porMun[$m][] = $q['nombre'] . ' (' . $q['categoria'] . ')';
            }
            $agregar('runap-area-' . substr(etl_nombre_seguro(str_replace(' ', '-', etl_norm((string) $q['nombre']))), 0, 60) . '-' . substr(md5((string) $q['nombre'] . $q['categoria'] . ($q['municipios'] ?? '') . ($q['hectareas'] ?? '')), 0, 6),
                'Áreas protegidas', (string) $q['categoria'], $q['nombre'] . ' (' . $q['categoria'] . ', área protegida de Boyacá): es un área inscrita en el RUNAP'
                . (!empty($q['autoridad']) ? ', a cargo de ' . $q['autoridad'] : '') . (!empty($q['condicion']) ? ' (condición en el RUNAP: ' . mb_strtolower((string) $q['condicion'], 'UTF-8') . ')' : '')
                . '. Tiene ' . $n($q['hectareas'] ?? 0) . ' hectáreas en total, cerca de ' . $n($q['hectareas_boyaca'] ?? 0) . ' en Boyacá, en '
                . (count($muns) === 1 ? 'el municipio de ' : 'los municipios de ') . implode(', ', array_map('etl_nombre_propio', $muns)) . '.'
                . (!empty($q['titulos_mineros']) ? ' Se le superponen ' . $n($q['titulos_mineros']) . ' títulos mineros vigentes (≈' . $n($q['hectareas_mineras'] ?? 0) . ' ha).' : '')
                . (!empty($q['bloques_hidrocarburos']) ? ' Se le superponen ' . $n($q['bloques_hidrocarburos']) . ' bloques de hidrocarburos con contrato.' : '') . $fin,
                (float) ($q['hectareas_boyaca'] ?? 0), $f, $corte, $url, $amb);
        }
        ksort($porMun);
        foreach ($porMun as $m => $lista) {
            $agregar('runap-mun-' . etl_nombre_seguro(etl_norm((string) $m)), 'Áreas protegidas', 'Áreas por municipio',
                'Áreas protegidas del municipio de ' . etl_nombre_propio((string) $m) . ' (Boyacá): hay ' . (count($lista) === 1 ? 'un área protegida inscrita' : $n(count($lista)) . ' áreas protegidas inscritas')
                . ' en el RUNAP: ' . implode('; ', $lista) . '.' . $fin, (float) count($lista), $f, $corte, $url, $amb);
        }

        // Páramos delimitados (Minambiente).
        if (!empty($r['paramos'])) {
            $fp = 'Ministerio de Ambiente, páramos delimitados (datos abiertos) · corte ' . etl_fecha_larga($corte);
            $finP = ' Fuente: ' . $fp . '.';
            $nombres = array_map(fn ($p) => $p['nombre'] . ' (≈' . $n($p['hectareas_boyaca']) . ' ha en Boyacá)', $r['paramos']);
            $agregar('paramos-resumen', 'Páramos', 'Resumen', 'Páramos delimitados en Boyacá: ' . $n($i['paramos'] ?? 0)
                . ' complejos de páramo delimitados por el Ministerio de Ambiente tienen territorio en Boyacá, unas '
                . $n($i['hectareas_paramo_boyaca'] ?? 0) . ' hectáreas en ' . $n($i['municipios_con_paramo'] ?? 0) . ' municipios: '
                . implode('; ', $nombres) . '. El páramo de Pisba no figura en la capa oficial de páramos delimitados.' . $finP,
                (float) ($i['paramos'] ?? 0), $fp, $corte, $url, $amb);
            $cp = $r['cruce_paramos'] ?? [];
            $porP = array_map(fn ($p) => $p['nombre'] . ': ' . $n($p['titulos_mineros'] ?? 0) . ' títulos (≈' . $n($p['hectareas_mineras'] ?? 0) . ' ha)',
                array_filter($r['paramos'], fn ($p) => !empty($p['titulos_mineros'])));
            $blP = array_map(fn ($b) => 'bloque ' . etl_nombre_propio((string) $b['contrato']) . ' (' . etl_nombre_propio((string) $b['operador']) . ') sobre ' . $b['area']
                . ' (≈' . $n($b['hectareas']) . ' ha)', $cp['bloques'] ?? []);
            $agregar('paramos-mineria', 'Páramos', 'Superposición con minería e hidrocarburos', 'Minería e hidrocarburos en páramos de Boyacá: '
                . 'según el cruce del observatorio, ' . $n($i['titulos_en_paramos'] ?? 0) . ' títulos mineros vigentes de la ANM se superponen con páramos delimitados, en cerca de '
                . $n($i['hectareas_mineras_en_paramos'] ?? 0) . ' hectáreas. Por páramo: ' . implode('; ', $porP) . '. '
                . ($blP ? 'Bloques de hidrocarburos con contrato superpuestos: ' . implode('; ', $blP) . '. ' : '')
                . 'La Ley 1930 de 2018 prohíbe la minería y los hidrocarburos en los páramos; muchos títulos son anteriores a la delimitación y la superposición de polígonos no indica por sí sola actividad dentro del páramo.' . $finP,
                (float) ($i['titulos_en_paramos'] ?? 0), $fp, $corte, $url, $amb);
            foreach ($r['paramos'] as $p) {
                $muns = array_filter(array_map('trim', explode(',', (string) ($p['municipios'] ?? ''))));
                $agregar('paramo-' . etl_nombre_seguro(str_replace(' ', '-', etl_norm((string) $p['nombre']))), 'Páramos', 'Páramo delimitado',
                    'Páramo ' . $p['nombre'] . ' (páramo delimitado en Boyacá): delimitado por la ' . ($p['acto'] ?? 'resolución del Ministerio de Ambiente')
                    . (!empty($p['escala']) ? ' a escala 1:' . $p['escala'] : '') . '. Tiene cerca de ' . $n($p['hectareas_boyaca'] ?? 0) . ' hectáreas en Boyacá, en los municipios de ' . implode(', ', array_map('etl_nombre_propio', $muns)) . '.'
                    . (!empty($p['titulos_mineros']) ? ' Se le superponen ' . $n($p['titulos_mineros']) . ' títulos mineros vigentes (≈' . $n($p['hectareas_mineras'] ?? 0) . ' ha).' : ' No se le superponen títulos mineros vigentes.')
                    . (!empty($p['bloques_hidrocarburos']) ? ' Se le superponen ' . $n($p['bloques_hidrocarburos']) . ' bloques de hidrocarburos con contrato.' : '') . $finP,
                    (float) ($p['hectareas_boyaca'] ?? 0), $fp, $corte, $url, $amb);
            }
        }
    }

    // ── Amenaza sísmica y fallas (SGC) ──
    if ($r = etl_resumen('sgc_amenazas')) {
        $i = $r['indicadores'] ?? [];
        $corte = (string) ($r['generado'] ?? '');
        $f = 'Servicio Geológico Colombiano, Modelo Nacional de Amenaza Sísmica 2018 y Mapa Geológico de Colombia 2015 · corte ' . etl_fecha_larga($corte);
        $fin = ' Fuente: ' . $f . '.';
        $url = 'https://observatorios.boyaca.gov.co/observatorio.php?slug=ambiente#amenaza-sismica';
        $amb = 'Ambiental';
        $mun = $r['municipios'] ?? [];
        $top = array_map(fn ($m) => $m['municipio'] . ' (' . $n($m['pga475']) . ' gal)', array_slice($mun, 0, 8));
        $bajo = array_map(fn ($m) => $m['municipio'] . ' (' . $n($m['pga475']) . ' gal)', array_slice(array_reverse($mun), 0, 6));
        $agregar('sgc-amenaza', 'Amenaza sísmica', 'Resumen', 'Amenaza sísmica en Boyacá: según el reglamento NSR-10, '
            . $n($i['municipios_amenaza_alta'] ?? 0) . ' de los ' . $n($i['municipios'] ?? 0) . ' municipios de Boyacá están en zona de amenaza sísmica alta y '
            . $n($i['municipios_amenaza_intermedia'] ?? 0) . ' en amenaza intermedia. La aceleración máxima esperada del terreno (PGA, periodo de retorno de 475 años) va de '
            . $n($i['pga475_min'] ?? 0) . ' a ' . $n($i['pga475_max'] ?? 0) . ' gal. Los municipios con mayor aceleración son ' . implode(', ', $top)
            . '; los de menor son ' . implode(', ', $bajo) . '.' . $fin, (float) ($i['municipios_amenaza_alta'] ?? 0), $f, $corte, $url, $amb);
        $fal = [];
        foreach (array_slice($r['fallas_principales'] ?? [], 0, 10, true) as $nom => $km) {
            $fal[] = $nom . ' (' . $n($km) . ' km)';
        }
        $agregar('sgc-fallas', 'Amenaza sísmica', 'Fallas geológicas', 'Fallas geológicas en Boyacá: el Mapa Geológico de Colombia registra '
            . $n($i['fallas'] ?? 0) . ' trazos de falla en el departamento, que suman unos ' . $n($i['fallas_km'] ?? 0) . ' km. Las fallas con más kilómetros en Boyacá son '
            . implode(', ', $fal) . '.' . $fin, (float) ($i['fallas_km'] ?? 0), $f, $corte, $url, $amb);
        foreach ($mun as $m) {
            $agregar('sgc-mun-' . etl_nombre_seguro((string) $m['dane']), 'Amenaza sísmica', 'Amenaza por municipio',
                'Amenaza sísmica del municipio de ' . $m['municipio'] . ' (Boyacá): nivel de amenaza ' . mb_strtolower((string) $m['nivel'], 'UTF-8')
                . ' según el reglamento NSR-10 (Aa = ' . number_format((float) $m['aa'], 2, ',', '') . ', Av = ' . number_format((float) $m['av'], 2, ',', '')
                . '); aceleración máxima esperada del terreno de ' . $n($m['pga475']) . ' gal para un periodo de retorno de 475 años.' . $fin,
                (float) $m['pga475'], $f, $corte, $url, $amb);
        }
    }

    return $fichas;
}
