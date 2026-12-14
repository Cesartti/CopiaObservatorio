<?php

/**
 * Histórico de focos de calor de NASA FIRMS sobre Boyacá.
 *
 * El mapa de la pestaña «Fenómenos en Boyacá» consulta en vivo los focos de
 * los últimos días (lib/fenomenos.php, fen_focos_calor). Este módulo guarda
 * cada detección en la tabla fen_focos_historico (migración 046) para poder
 * mirar cualquier periodo desde 2020:
 *
 *   Carga inicial ... scripts/fenomenos_historico.php (una sola vez, CLI)
 *   Carga diaria .... scripts/etl_runner.php llama a fh_actualizar_diario()
 *   Consulta ........ api/fenomenos.php?recurso=focos_historico
 *
 * Serie principal: VIIRS a bordo del NOAA-20. Tiene archivo procesado
 * (producto «SP», estándar) desde abril de 2018 hasta unos meses atrás y
 * tiempo casi real («NRT») para lo reciente, sin huecos entre los dos. Se usa
 * un solo satélite para que la serie sea comparable año contra año: sumar
 * NOAA-20 y Suomi NPP contaría dos veces el mismo fuego, y Suomi NPP dejó de
 * publicar en noviembre de 2026.
 *
 * Cuando llega el archivo SP de unas fechas que ya estaban cargadas con NRT,
 * las filas NRT de esas fechas se reemplazan: el archivo es la versión
 * definitiva, con las coordenadas y la clasificación revisadas.
 *
 * Detalles del servicio que conviene recordar:
 *   · la API de área acepta de 1 a 5 días por petición; con 6 o más responde
 *     error (antes devolvía vacío sin avisar);
 *   · el límite es de 5.000 transacciones cada 10 minutos por clave;
 *   · data_availability/csv/{clave}/ALL dice qué fechas cubre cada producto.
 *
 * La clave (MAP_KEY) se lee con fen_firms_key() y nunca se imprime, se
 * registra ni se guarda en archivos: los mensajes de error se arman sin la URL.
 */

declare(strict_types=1);

require_once __DIR__ . '/fenomenos.php';

const FH_API = 'https://firms.modaps.eosdis.nasa.gov/api/';
const FH_BBOX = '-74.85,4.35,-71.85,7.25'; // la misma caja de fen_focos_calor()
const FH_TRAMO = 5;                         // días por petición (máximo que acepta la API)
const FH_INICIO = '2020-01-01';             // inicio de la carga histórica
const FH_SATELITE = 'N20';                  // serie principal que se consulta en el mapa
const FH_MAX_PUNTOS = 4000;                 // más que esto se agrega por celdas
const FH_BBOX_COL = '-82.0,-4.3,-66.8,13.6'; // Colombia continental e insular (incluye bordes de los vecinos)
const FH_DPTO_BOYACA = '15';

/** Productos de FIRMS por satélite: archivo estándar (SP) y tiempo casi real (NRT). */
function fh_familias(): array
{
    return [
        'N20' => ['nombre' => 'VIIRS · NOAA-20', 'sp' => 'VIIRS_NOAA20_SP', 'nrt' => 'VIIRS_NOAA20_NRT'],
        'N' => ['nombre' => 'VIIRS · Suomi NPP', 'sp' => 'VIIRS_SNPP_SP', 'nrt' => 'VIIRS_SNPP_NRT'],
        'N21' => ['nombre' => 'VIIRS · NOAA-21', 'sp' => 'VIIRS_NOAA21_SP', 'nrt' => 'VIIRS_NOAA21_NRT'],
    ];
}

/** ¿Ya se aplicó la migración 046? */
function fh_tablas_listas(?PDO $pdo): bool
{
    if (!$pdo) {
        return false;
    }
    try {
        $pdo->query('SELECT 1 FROM fen_focos_historico LIMIT 1');
        $pdo->query('SELECT 1 FROM fen_focos_tramos LIMIT 1');
        $pdo->query('SELECT 1 FROM fen_focos_departamentos LIMIT 1');

        return true;
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * Petición HTTP a FIRMS. Devuelve [código, cuerpo]. Nunca deja la URL (que
 * lleva la clave) en un mensaje ni en un aviso de PHP.
 */
function fh_http(string $url, int $timeout = 120): array
{
    $c = curl_init($url);
    curl_setopt_array($c, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_USERAGENT => 'RedObservatoriosBoyaca/1.0 (observatorios.boyaca.gov.co)',
        CURLOPT_ENCODING => '',
    ]);
    $cuerpo = curl_exec($c);
    $codigo = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
    $error = curl_error($c);
    curl_close($c);
    if (!is_string($cuerpo)) {
        return [0, 'sin respuesta (' . ($error !== '' ? $error : 'conexión') . ')'];
    }

    return [$codigo, $cuerpo];
}

/** Quita la clave de cualquier texto que vaya a mostrarse o registrarse. */
function fh_limpiar(string $texto, string $key): string
{
    $texto = $key !== '' ? str_replace($key, '<clave>', $texto) : $texto;

    return mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($texto)) ?? ''), 0, 200);
}

/**
 * Fechas que cubre cada producto, según el propio FIRMS (caché de 6 horas).
 *
 * @return array<string,array{0:string,1:string}> producto → [mín, máx]
 */
function fh_disponibilidad(string $key, bool $refrescar = false): array
{
    if (!is_dir(FEN_CACHE_DIR)) {
        @mkdir(FEN_CACHE_DIR, 0775, true);
    }
    $archivo = FEN_CACHE_DIR . '/firms_disponibilidad.csv';
    $txt = '';
    if (!$refrescar && is_file($archivo) && time() - (int) filemtime($archivo) < 21600) {
        $txt = (string) @file_get_contents($archivo);
    }
    if ($txt === '' && $key !== '') {
        [$cod, $cuerpo] = fh_http(FH_API . 'data_availability/csv/' . rawurlencode($key) . '/ALL', 60);
        if ($cod === 200 && str_starts_with(ltrim($cuerpo), 'data_id')) {
            $txt = $cuerpo;
            @file_put_contents($archivo, $txt);
        } elseif (is_file($archivo)) {
            $txt = (string) @file_get_contents($archivo); // copia vieja, mejor que nada
        }
    }
    $out = [];
    foreach (preg_split('/\r?\n/', trim($txt)) ?: [] as $l) {
        $c = str_getcsv($l);
        if (count($c) >= 3 && preg_match('/^\d{4}-\d{2}-\d{2}$/', $c[1]) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $c[2])) {
            $out[$c[0]] = [$c[1], $c[2]];
        }
    }

    return $out;
}

/** Transacciones usadas de la clave en la ventana de 10 minutos. */
function fh_cuota(string $key): ?array
{
    [$cod, $cuerpo] = fh_http('https://firms.modaps.eosdis.nasa.gov/mapserver/mapkey_status/?MAP_KEY=' . rawurlencode($key), 30);
    $d = $cod === 200 ? json_decode($cuerpo, true) : null;
    if (!is_array($d) || !isset($d['transaction_limit'])) {
        return null;
    }

    return ['usadas' => (int) ($d['current_transactions'] ?? 0), 'limite' => (int) $d['transaction_limit']];
}

/** Si la clave va por encima del 80 % de la cuota, espera a que se libere. */
function fh_esperar_cuota(string $key, callable $log): void
{
    for ($i = 0; $i < 12; $i++) {
        $q = fh_cuota($key);
        if ($q === null || $q['usadas'] < $q['limite'] * 0.8) {
            return;
        }
        $log(sprintf('   cuota de FIRMS en %d de %d transacciones: se espera un minuto…', $q['usadas'], $q['limite']));
        sleep(60);
    }
}

/**
 * Pide a la API de área de FIRMS los focos de $dias días desde $desde.
 *
 * @return array{ok:bool, filas:array<int,array<string,string>>, error:string}
 */
function fh_descargar(string $key, string $producto, string $desde, int $dias, string $caja = FH_BBOX): array
{
    $dias = max(1, min(FH_TRAMO, $dias));
    $url = FH_API . 'area/csv/' . rawurlencode($key) . '/' . $producto . '/' . $caja . '/' . $dias . '/' . $desde;
    $ultimo = '';
    for ($intento = 1; $intento <= 4; $intento++) {
        [$cod, $cuerpo] = fh_http($url);
        $inicio = ltrim($cuerpo);
        if ($cod === 200 && ($inicio === '' || str_starts_with($inicio, 'latitude'))) {
            $lineas = preg_split('/\r?\n/', trim($cuerpo)) ?: [];
            $cab = str_getcsv((string) array_shift($lineas));
            $filas = [];
            foreach ($lineas as $l) {
                if (trim($l) === '') {
                    continue;
                }
                $v = str_getcsv($l);
                if (count($v) === count($cab)) {
                    $filas[] = array_combine($cab, $v);
                }
            }

            return ['ok' => true, 'filas' => $filas, 'error' => ''];
        }
        $ultimo = ($cod ? 'HTTP ' . $cod . ': ' : '') . fh_limpiar($cuerpo, $key);
        // Un 400 por parámetros no se arregla reintentando.
        if ($cod === 400 && stripos($cuerpo, 'invalid') !== false) {
            break;
        }
        sleep([5, 15, 30, 60][$intento - 1]);
    }

    return ['ok' => false, 'filas' => [], 'error' => $ultimo];
}

/** Nombres de municipio con tilde, del listado de provincias del sitio. */
function fh_nombres_municipio(): array
{
    static $n = null;
    if ($n !== null) {
        return $n;
    }
    $n = [];
    $p = __DIR__ . '/../data/fenomenos/provincias_boyaca.json';
    $d = is_file($p) ? json_decode((string) @file_get_contents($p), true) : null;
    foreach (($d['municipios'] ?? []) as $dane => $m) {
        // El listado trae «Cuìtiva» con tilde grave: en español solo va la aguda.
        $n[(string) $dane] = strtr((string) ($m['municipio'] ?? ''), ['à' => 'á', 'è' => 'é', 'ì' => 'í', 'ò' => 'ó', 'ù' => 'ú']);
    }

    return $n;
}

/** Municipio de Boyacá donde cae el punto (o null si está fuera). */
function fh_municipio(float $lon, float $lat): ?array
{
    require_once __DIR__ . '/etl.php'; // etl_municipio_de: límites de assets/js/boyaca_low.js
    $m = etl_municipio_de($lon, $lat);
    if (!$m) {
        return null;
    }
    $nombres = fh_nombres_municipio();
    $nombre = $nombres[$m['dane']] ?? '';
    if ($nombre === '') {
        $nombre = mb_convert_case(mb_strtolower($m['nombre']), MB_CASE_TITLE);
    }

    return ['dane' => $m['dane'], 'nombre' => $nombre];
}

/**
 * Guarda las filas de FIRMS. Si el producto es archivo (SP), antes borra las
 * filas NRT del mismo satélite en esas fechas, porque el archivo las reemplaza.
 *
 * @return array{filas:int, en_boyaca:int}
 */
function fh_guardar(PDO $pdo, string $familia, string $producto, string $desde, string $hasta, array $filas): array
{
    $fam = fh_familias()[$familia] ?? null;
    $valores = [];
    $enBoyaca = 0;
    foreach ($filas as $r) {
        $lat = (float) ($r['latitude'] ?? 0);
        $lon = (float) ($r['longitude'] ?? 0);
        $fecha = (string) ($r['acq_date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) || $lat === 0.0) {
            continue;
        }
        $hhmm = str_pad(preg_replace('/\D/', '', (string) ($r['acq_time'] ?? '0')), 4, '0', STR_PAD_LEFT);
        $adq = $fecha . ' ' . substr($hhmm, 0, 2) . ':' . substr($hhmm, 2, 2) . ':00';
        $mun = fh_municipio($lon, $lat);
        $dentro = $mun !== null || fen_en_boyaca($lon, $lat);
        $enBoyaca += $dentro ? 1 : 0;
        $tipo = (string) ($r['type'] ?? '');
        // Fuente fija: así la marca el archivo (type 2) o está en un sitio ya
        // conocido como fuente fija (ver fh_es_fuente_fija).
        $fija = $tipo === '2' || fh_es_fuente_fija($pdo, $lat, $lon);
        $valores[] = [
            $adq, $fecha, round($lat, 5), round($lon, 5),
            is_numeric($r['frp'] ?? null) ? (float) $r['frp'] : null,
            is_numeric($r['bright_ti4'] ?? ($r['brightness'] ?? null)) ? (float) ($r['bright_ti4'] ?? $r['brightness']) : null,
            substr((string) ($r['confidence'] ?? ''), 0, 10) ?: null,
            substr((string) ($r['satellite'] ?? $familia), 0, 10),
            substr((string) ($r['instrument'] ?? 'VIIRS'), 0, 10),
            $producto,
            substr((string) ($r['daynight'] ?? ''), 0, 1) ?: null,
            $tipo !== '' && is_numeric($tipo) ? (int) $tipo : null,
            $fija ? 1 : 0,
            $dentro ? 1 : 0,
            $mun['dane'] ?? null,
            $mun['nombre'] ?? null,
        ];
    }

    $pdo->beginTransaction();
    try {
        if ($fam && $producto === $fam['sp']) {
            $pdo->prepare('DELETE FROM fen_focos_historico WHERE producto = ? AND fecha BETWEEN ? AND ?')
                ->execute([$fam['nrt'], $desde, $hasta]);
        }
        foreach (array_chunk($valores, 400) as $lote) {
            $marcas = implode(',', array_fill(0, count($lote), '(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'));
            $pdo->prepare(
                'INSERT INTO fen_focos_historico
                    (adquirido, fecha, lat, lon, frp, brillo, confianza, satelite, instrumento,
                     producto, dia_noche, tipo, fuente_fija, en_boyaca, municipio_dane, municipio)
                 VALUES ' . $marcas . '
                 ON DUPLICATE KEY UPDATE frp = VALUES(frp), brillo = VALUES(brillo),
                    confianza = VALUES(confianza), producto = VALUES(producto),
                    dia_noche = VALUES(dia_noche), tipo = VALUES(tipo), fuente_fija = VALUES(fuente_fija),
                    en_boyaca = VALUES(en_boyaca),
                    municipio_dane = VALUES(municipio_dane), municipio = VALUES(municipio)'
            )->execute(array_merge(...$lote));
        }
        $pdo->prepare(
            'INSERT INTO fen_focos_tramos (producto, desde, hasta, registros, en_boyaca) VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE hasta = VALUES(hasta), registros = VALUES(registros),
                en_boyaca = VALUES(en_boyaca), consultado = NOW()'
        )->execute([$producto, $desde, $hasta, count($valores), $enBoyaca]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return ['filas' => count($valores), 'en_boyaca' => $enBoyaca];
}

/**
 * Fuentes fijas de calor: hornos de coque (Samacá, Tópaga…), siderúrgicas y
 * cementeras (Nobsa, Sogamoso), ladrilleras, teas. No son incendios y en
 * Boyacá pesan mucho, así que la serie las aparta (columna fuente_fija).
 *
 * Una detección es fuente fija si su celda de 0,005° (unos 550 m) o una vecina:
 *   · tiene alguna detección que el archivo SP marca con type = 2 (la máscara
 *     de fuentes fijas de FIRMS), o
 *   · tiene calor recurrente: detecciones en al menos FH_FIJA_DIAS días
 *     distintos repartidos en FH_FIJA_ANIOS años o más. Un incendio forestal
 *     no se repite en el mismo punto día tras día y año tras año; un horno sí.
 *     Esto recoge los hornos que la máscara de FIRMS no tiene y le pone tipo a
 *     lo NRT, que no lo trae.
 */
const FH_FIJA_DIAS = 8;
const FH_FIJA_ANIOS = 3;

function fh_celdas_fijas(PDO $pdo, bool $recalcular = false): array
{
    static $celdas = null;
    if ($celdas !== null && !$recalcular) {
        return $celdas;
    }
    $celdas = [];
    $st = $pdo->query(
        'SELECT ROUND(lat * 200) AS a, ROUND(lon * 200) AS b
           FROM fen_focos_historico
          GROUP BY a, b
         HAVING SUM(tipo = 2) > 0
             OR (COUNT(DISTINCT fecha) >= ' . FH_FIJA_DIAS . ' AND COUNT(DISTINCT YEAR(fecha)) >= ' . FH_FIJA_ANIOS . ')'
    );
    foreach ($st->fetchAll(PDO::FETCH_NUM) as [$a, $b]) {
        $celdas[(int) $a . ':' . (int) $b] = true;
    }

    return $celdas;
}

function fh_es_fuente_fija(PDO $pdo, float $lat, float $lon): bool
{
    $celdas = fh_celdas_fijas($pdo);
    $a = (int) round($lat * 200);
    $b = (int) round($lon * 200);
    for ($i = -1; $i <= 1; $i++) {
        for ($j = -1; $j <= 1; $j++) {
            if (isset($celdas[($a + $i) . ':' . ($b + $j)])) {
                return true;
            }
        }
    }

    return false;
}

/**
 * Recalcula fuente_fija en toda la tabla (las celdas recurrentes cambian a
 * medida que entra historia). Devuelve cuántas filas quedaron como fijas.
 */
function fh_marcar_fuentes_fijas(PDO $pdo): int
{
    fh_celdas_fijas($pdo, true);
    $si = [];
    $no = [];
    $st = $pdo->query('SELECT id, lat, lon, fuente_fija FROM fen_focos_historico');
    while ($fila = $st->fetch(PDO::FETCH_NUM)) {
        [$id, $lat, $lon, $actual] = $fila;
        $fija = fh_es_fuente_fija($pdo, (float) $lat, (float) $lon);
        if ($fija && !(int) $actual) {
            $si[] = (int) $id;
        } elseif (!$fija && (int) $actual) {
            $no[] = (int) $id;
        }
    }
    foreach ([1 => $si, 0 => $no] as $valor => $ids) {
        foreach (array_chunk($ids, 1000) as $lote) {
            $pdo->exec('UPDATE fen_focos_historico SET fuente_fija = ' . $valor . ' WHERE id IN (' . implode(',', $lote) . ')');
        }
    }

    return (int) $pdo->query('SELECT COUNT(*) FROM fen_focos_historico WHERE fuente_fija = 1')->fetchColumn();
}

/** Tramo ya consultado y definitivo (no hay que volver a pedirlo). */
function fh_tramo_listo(PDO $pdo, string $producto, string $desde, string $hasta, bool $esArchivo): bool
{
    $st = $pdo->prepare('SELECT hasta, consultado FROM fen_focos_tramos WHERE producto = ? AND desde = ?');
    $st->execute([$producto, $desde]);
    $t = $st->fetch(PDO::FETCH_ASSOC);
    if (!$t || $t['hasta'] < $hasta) {
        return false;
    }
    if ($esArchivo) {
        return true;
    }
    // NRT: se da por completo si se consultó al menos dos días después del cierre.
    return strtotime((string) $t['consultado']) > strtotime($hasta . ' +2 days');
}

/**
 * Carga un rango de fechas de un satélite, en tramos de 5 días, eligiendo
 * para cada fecha el archivo (SP) si ya existe y si no el tiempo casi real.
 *
 * Opciones: pausa (segundos entre peticiones, 1), reanudar (true: salta los
 * tramos ya cargados), log (callable que recibe una línea de texto).
 *
 * @return array{peticiones:int, filas:int, en_boyaca:int, errores:int, saltados:int, mensajes:string[]}
 */
function fh_cargar_rango(PDO $pdo, string $key, string $familia, string $desde, string $hasta, array $op = []): array
{
    $log = $op['log'] ?? static function (string $l): void {};
    $pausa = (float) ($op['pausa'] ?? 1.0);
    $reanudar = (bool) ($op['reanudar'] ?? true);
    $fam = fh_familias()[$familia] ?? null;
    // Ámbito: 'boyaca' guarda cada detección de la caja de Boyacá; 'colombia'
    // pide la caja del país y guarda solo el conteo diario por departamento.
    $nacional = ($op['ambito'] ?? 'boyaca') === 'colombia';
    $res = ['peticiones' => 0, 'filas' => 0, 'en_boyaca' => 0, 'errores' => 0, 'saltados' => 0, 'mensajes' => []];
    if (!$fam) {
        $res['mensajes'][] = 'Satélite desconocido: ' . $familia;

        return $res;
    }
    $disp = fh_disponibilidad($key);
    $sp = $disp[$fam['sp']] ?? null;
    $nrt = $disp[$fam['nrt']] ?? null;
    if (!$sp && !$nrt) {
        $res['mensajes'][] = 'FIRMS no informó la disponibilidad de ' . $fam['nombre'] . '.';
        $res['errores']++;

        return $res;
    }

    $t = strtotime($desde . ' 12:00');
    $fin = strtotime($hasta . ' 12:00');
    while ($t <= $fin) {
        $dia = date('Y-m-d', $t);
        if ($sp && $dia >= $sp[0] && $dia <= $sp[1]) {
            $producto = $fam['sp'];
            $tope = min($fin, strtotime($sp[1] . ' 12:00'));
        } elseif ($nrt && $dia >= $nrt[0] && $dia <= $nrt[1]) {
            $producto = $fam['nrt'];
            $tope = min($fin, strtotime($nrt[1] . ' 12:00'));
        } else {
            // Hueco sin cobertura (antes del archivo o después del NRT): se salta.
            $siguiente = null;
            foreach ([$sp, $nrt] as $r) {
                if ($r && $r[0] > $dia) {
                    $siguiente = $siguiente === null ? $r[0] : min($siguiente, $r[0]);
                }
            }
            if ($siguiente === null) {
                $res['mensajes'][] = "Sin datos de {$fam['nombre']} desde {$dia}.";
                break;
            }
            $res['mensajes'][] = "Sin datos de {$fam['nombre']} entre {$dia} y " . date('Y-m-d', strtotime($siguiente . ' -1 day')) . '.';
            $t = strtotime($siguiente . ' 12:00');
            continue;
        }
        $dias = (int) min(FH_TRAMO, round(($tope - $t) / 86400) + 1);
        $hastaTramo = date('Y-m-d', strtotime($dia . ' +' . ($dias - 1) . ' days'));
        $esArchivo = $producto === $fam['sp'];
        $clave = $nacional ? $producto . FH_SUFIJO_COL : $producto;

        if ($reanudar && fh_tramo_listo($pdo, $clave, $dia, $hastaTramo, $esArchivo)) {
            $res['saltados']++;
            $t = strtotime($hastaTramo . ' 12:00 +1 day');
            continue;
        }
        if ($res['peticiones'] > 0 && $res['peticiones'] % 40 === 0) {
            fh_esperar_cuota($key, $log);
        }
        $r = fh_descargar($key, $producto, $dia, $dias, $nacional ? FH_BBOX_COL : FH_BBOX);
        $res['peticiones']++;
        if (!$r['ok']) {
            $res['errores']++;
            $log(sprintf('   %s a %s  %-17s ERROR %s', $dia, $hastaTramo, $producto, $r['error']));
        } else {
            $g = $nacional
                ? fh_guardar_nacional($pdo, $familia, $producto, $dia, $hastaTramo, $r['filas'])
                : fh_guardar($pdo, $familia, $producto, $dia, $hastaTramo, $r['filas']);
            $res['filas'] += $g['filas'];
            $res['en_boyaca'] += $g['en_boyaca'];
            $log(sprintf('   %s a %s  %-17s %6d detecciones · %5d %s', $dia, $hastaTramo, $producto,
                $g['filas'], $g['en_boyaca'], $nacional ? 'en Colombia' : 'en Boyacá'));
        }
        $t = strtotime($hastaTramo . ' 12:00 +1 day');
        if ($pausa > 0 && $t <= $fin) {
            usleep((int) ($pausa * 1e6));
        }
    }

    return $res;
}

/**
 * Carga diaria (la llama scripts/etl_runner.php):
 *   1. si FIRMS publicó más archivo SP del que hay cargado, lo trae y
 *      reemplaza las filas NRT de esas fechas;
 *   2. vuelve a pedir el NRT de los últimos días (el día anterior suele
 *      llegar incompleto a la hora del cron) y rellena si el cron estuvo
 *      parado.
 * No hace la carga histórica completa: eso es scripts/fenomenos_historico.php.
 *
 * @return array{estado:string, mensaje:string, filas:int}
 */
function fh_actualizar_diario(?PDO $pdo, ?callable $log = null, string $familia = FH_SATELITE): array
{
    $log = $log ?? static function (string $l): void {};
    if (!fh_tablas_listas($pdo)) {
        return ['estado' => 'error', 'mensaje' => 'Falta la migración 046 (tablas fen_focos_*).', 'filas' => 0];
    }
    $key = fen_firms_key();
    if ($key === '') {
        return ['estado' => 'error', 'mensaje' => 'Sin clave de NASA FIRMS (CMS › Fenómenos › Configuración).', 'filas' => 0];
    }
    $fam = fh_familias()[$familia];
    $disp = fh_disponibilidad($key, true);
    $hoy = date('Y-m-d');
    $total = ['peticiones' => 0, 'filas' => 0, 'en_boyaca' => 0, 'errores' => 0];
    $sumar = static function (array $r) use (&$total): void {
        foreach (array_keys($total) as $k) {
            $total[$k] += $r[$k];
        }
    };

    $sp = $disp[$fam['sp']] ?? null;
    $nrt = $disp[$fam['nrt']] ?? null;
    $st = $pdo->prepare('SELECT MAX(hasta) FROM fen_focos_tramos WHERE producto = ?');
    // Boyacá (detalle) y Colombia (conteo por departamento), con la misma regla.
    foreach (['boyaca' => '', 'colombia' => FH_SUFIJO_COL] as $ambito => $suf) {
    if ($ambito === 'colombia' && !fh_departamentos()) {
        $log('   sin límites departamentales (data/fenomenos/departamentos_colombia.json): no se carga el conteo nacional');
        continue;
    }
    // 1. Archivo SP nuevo.
    $st->execute([$fam['sp'] . $suf]);
    $spCargado = (string) ($st->fetchColumn() ?: '');
    if ($sp && $spCargado !== '' && $sp[1] > $spCargado) {
        $desde = date('Y-m-d', strtotime($spCargado . ' +1 day'));
        $log("   archivo SP nuevo de {$fam['nombre']} ({$ambito}): {$desde} a {$sp[1]}");
        $sumar(fh_cargar_rango($pdo, $key, $familia, $desde, $sp[1], ['log' => $log, 'pausa' => 0.5, 'ambito' => $ambito]));
    }

    // 2. Tiempo casi real.
    if ($nrt) {
        $st->execute([$fam['nrt'] . $suf]);
        $nrtCargado = (string) ($st->fetchColumn() ?: '');
        $desde = date('Y-m-d', strtotime($hoy . ' -4 days'));
        if ($nrtCargado !== '' && $nrtCargado < $desde) {
            $desde = date('Y-m-d', strtotime($nrtCargado . ' -2 days')); // el cron estuvo parado
        } elseif ($nrtCargado === '') {
            $desde = date('Y-m-d', strtotime($hoy . ' -9 days'));
        }
        $desde = max($desde, $nrt[0], $sp ? date('Y-m-d', strtotime($sp[1] . ' +1 day')) : $desde);
        $sumar(fh_cargar_rango($pdo, $key, $familia, $desde, min($hoy, $nrt[1]),
            ['log' => $log, 'pausa' => 0.5, 'reanudar' => false, 'ambito' => $ambito]));
    }
    }

    fh_marcar_fuentes_fijas($pdo);
    $estado = $total['errores'] === 0 ? 'ok' : ($total['peticiones'] > $total['errores'] ? 'parcial' : 'error');
    $mensaje = sprintf('%d peticiones · %d detecciones guardadas o contadas%s', $total['peticiones'], $total['filas'], $total['errores'] ? ' · ' . $total['errores'] . ' con error' : '');
    fh_registrar_corrida($pdo, $estado, $mensaje, $total['filas']);

    return ['estado' => $estado, 'mensaje' => $mensaje, 'filas' => $total['filas']];
}

/** Anota la carga en la bitácora del motor ETL (fuente nasa_firms). */
function fh_registrar_corrida(?PDO $pdo, string $estado, string $mensaje, int $registros): void
{
    if (!$pdo) {
        return;
    }
    try {
        $st = $pdo->prepare('SELECT id FROM etl_fuentes WHERE clave = ?');
        $st->execute(['nasa_firms']);
        $id = (int) ($st->fetchColumn() ?: 0);
        if (!$id) {
            return;
        }
        $pdo->prepare('INSERT INTO etl_corridas (fuente_id, disparador, inicio, fin, estado, registros, mensaje)
                       VALUES (?, ?, NOW(), NOW(), ?, ?, ?)')
            ->execute([$id, 'cli', $estado, $registros, mb_substr('Histórico de focos: ' . $mensaje, 0, 500)]);
        $pdo->prepare('UPDATE etl_fuentes SET ultima_ejecucion = NOW(), ultimo_estado = ?, ultimo_mensaje = ?,
                              ultimos_registros = ?' . ($estado !== 'error' ? ', ultimo_exito = NOW()' : '') . '
                        WHERE id = ?')
            ->execute([$estado, mb_substr('Histórico de focos: ' . $mensaje, 0, 500), $registros, $id]);
    } catch (Throwable $e) {
        // sin la migración 040 no hay bitácora: no pasa nada
    }
}

/* ------------------------------------------------- Comparación con Colombia */

/*
 * Para comparar Boyacá con el país no se guardan los puntos de toda Colombia
 * (serían más de un millón): se pide a FIRMS la caja del país con el mismo
 * producto y se guarda el conteo diario por departamento en
 * fen_focos_departamentos. El departamento sale de los límites del MGN del
 * DANE (data/fenomenos/departamentos_colombia.json, generado con
 * scripts/fenomenos_historico.php --departamentos).
 *
 * Medida común para Boyacá y Colombia: detecciones VIIRS NOAA-20 menos las
 * fuentes fijas que marca FIRMS (type 2 del archivo SP; en lo NRT se heredan
 * por ubicación de la tabla fen_focos_celdas_fijas). Densidad = focos por
 * cada 1.000 km² de superficie del departamento o del país (áreas oficiales
 * del MGN 2025 del DANE).
 */
const FH_SUFIJO_COL = '@COL';
const FH_DEPTOS_ARCHIVO = __DIR__ . '/../data/fenomenos/departamentos_colombia.json';

/** Departamentos de Colombia: código, nombre, área (km²), anillos y caja. */
function fh_departamentos(): array
{
    static $d = null;
    if ($d !== null) {
        return $d;
    }
    $j = is_file(FH_DEPTOS_ARCHIVO) ? json_decode((string) @file_get_contents(FH_DEPTOS_ARCHIVO), true) : null;
    $d = [];
    foreach (($j['departamentos'] ?? []) as $x) {
        $d[(string) $x['codigo']] = $x;
    }

    return $d;
}

/** Código DANE del departamento donde cae el punto (null si está fuera de Colombia). */
function fh_departamento_de(float $lon, float $lat): ?string
{
    static $ix = null;
    if ($ix === null) {
        require_once __DIR__ . '/etl.php'; // etl_geo_indice / etl_geo_en
        $ix = [];
        foreach (fh_departamentos() as $cod => $x) {
            $ix[$cod] = etl_geo_indice([$x['anillos']], 256);
        }
    }
    foreach ($ix as $cod => $i) {
        if (etl_geo_en($lon, $lat, $i)) {
            return (string) $cod;
        }
    }

    return null;
}

/** ¿La celda de 0,005° (o una vecina) es fuente fija según el archivo nacional? */
function fh_es_fija_nacional(PDO $pdo, float $lat, float $lon): bool
{
    static $celdas = null;
    if ($celdas === null) {
        $celdas = [];
        foreach ($pdo->query('SELECT a, b FROM fen_focos_celdas_fijas')->fetchAll(PDO::FETCH_NUM) as [$a, $b]) {
            $celdas[$a . ':' . $b] = true;
        }
    }
    $a = (int) round($lat * 200);
    $b = (int) round($lon * 200);
    for ($i = -1; $i <= 1; $i++) {
        for ($j = -1; $j <= 1; $j++) {
            if (isset($celdas[($a + $i) . ':' . ($b + $j)])) {
                return true;
            }
        }
    }

    return false;
}

/**
 * Cuenta por día y departamento las filas de un tramo de la caja de Colombia.
 * Reemplaza lo que hubiera de esos días (el tramo trae el país completo).
 *
 * @return array{filas:int, en_boyaca:int} en_boyaca = detecciones dentro de Colombia
 */
function fh_guardar_nacional(PDO $pdo, string $familia, string $producto, string $desde, string $hasta, array $filas): array
{
    $fam = fh_familias()[$familia];
    $esArchivo = $producto === $fam['sp'];
    $agg = [];
    $fijasNuevas = [];
    $enCol = 0;
    foreach ($filas as $r) {
        $lat = (float) ($r['latitude'] ?? 0);
        $lon = (float) ($r['longitude'] ?? 0);
        $fecha = (string) ($r['acq_date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            continue;
        }
        $dpto = fh_departamento_de($lon, $lat);
        if ($dpto === null) {
            continue; // Venezuela, Ecuador, Perú, Brasil, Panamá o mar
        }
        $enCol++;
        if ($esArchivo) {
            $fija = (string) ($r['type'] ?? '') === '2';
            if ($fija) {
                $fijasNuevas[(int) round($lat * 200) . ':' . (int) round($lon * 200)] = true;
            }
        } else {
            $fija = fh_es_fija_nacional($pdo, $lat, $lon);
        }
        $k = $fecha . '|' . $dpto;
        $agg[$k] ??= [0, 0, 0.0];
        $agg[$k][0]++;
        $agg[$k][1] += $fija ? 1 : 0;
        $agg[$k][2] += is_numeric($r['frp'] ?? null) ? (float) $r['frp'] : 0.0;
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare('DELETE FROM fen_focos_departamentos WHERE satelite = ? AND fecha BETWEEN ? AND ?')
            ->execute([$familia, $desde, $hasta]);
        $ins = $pdo->prepare('INSERT INTO fen_focos_departamentos (satelite, producto, fecha, dpto, focos, fijas, frp_total)
                              VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($agg as $k => [$n, $nf, $frp]) {
            [$fecha, $dpto] = explode('|', $k);
            $ins->execute([$familia, $producto, $fecha, $dpto, $n, $nf, round($frp, 1)]);
        }
        if ($fijasNuevas) {
            $ins = $pdo->prepare('INSERT IGNORE INTO fen_focos_celdas_fijas (a, b) VALUES (?, ?)');
            foreach (array_keys($fijasNuevas) as $c) {
                $ins->execute(array_map('intval', explode(':', $c)));
            }
        }
        $pdo->prepare(
            'INSERT INTO fen_focos_tramos (producto, desde, hasta, registros, en_boyaca) VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE hasta = VALUES(hasta), registros = VALUES(registros),
                en_boyaca = VALUES(en_boyaca), consultado = NOW()'
        )->execute([$producto . FH_SUFIJO_COL, $desde, $hasta, count($filas), $enCol]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    return ['filas' => count($filas), 'en_boyaca' => $enCol];
}

/**
 * Descarga los límites departamentales y las áreas oficiales y los guarda en
 * data/fenomenos/departamentos_colombia.json. Se corre una vez (o si cambia el
 * MGN): php scripts/fenomenos_historico.php --departamentos
 *
 *  · Geometría: servicio «MGN_Departamentos» de Esri Colombia (datos abiertos
 *    del Marco Geoestadístico Nacional), generalizada a ~1 km.
 *  · Nombre y área: DANE, Divipola MGN 2025 (DPTO_NAREA en km²). El servicio
 *    del DANE no entrega la geometría, por eso se combinan los dos.
 */
function fh_generar_departamentos(callable $log): bool
{
    $geo = 'https://ags.esri.co/arcgis/rest/services/DatosAbiertos/MGN_Departamentos/MapServer/0/query?'
         . http_build_query(['where' => '1=1', 'outFields' => 'DPTO_CCDGO', 'returnGeometry' => 'true',
                             'maxAllowableOffset' => '0.01', 'geometryPrecision' => '4', 'outSR' => '4326', 'f' => 'json']);
    $dane = 'https://geoportal.dane.gov.co/mparcgis/rest/services/Divipola/Serv_DIVIPOLA_MGN_2025/MapServer/319/query?'
          . http_build_query(['where' => "DPTO_CCDGO>'00'", 'outFields' => 'DPTO_CCDGO,DPTO_CNMBRE,DPTO_NAREA',
                              'returnGeometry' => 'false', 'f' => 'json']);
    [$c1, $b1] = fh_http($geo, 180);
    [$c2, $b2] = fh_http($dane, 60);
    $g = $c1 === 200 ? json_decode($b1, true) : null;
    $a = $c2 === 200 ? json_decode($b2, true) : null;
    if (empty($g['features']) || empty($a['features'])) {
        $log("No se pudieron leer los departamentos (geometría HTTP {$c1}, áreas HTTP {$c2}).");

        return false;
    }
    $areas = [];
    foreach ($a['features'] as $f) {
        $p = $f['attributes'];
        $areas[(string) $p['DPTO_CCDGO']] = [
            'nombre' => mb_convert_case(mb_strtolower((string) $p['DPTO_CNMBRE']), MB_CASE_TITLE),
            'area' => round((float) $p['DPTO_NAREA'], 1),
        ];
    }
    $out = [];
    foreach ($g['features'] as $f) {
        $cod = (string) ($f['attributes']['DPTO_CCDGO'] ?? '');
        $anillos = $f['geometry']['rings'] ?? [];
        if ($cod === '' || !$anillos || !isset($areas[$cod])) {
            continue;
        }
        $out[] = ['codigo' => $cod, 'nombre' => strtr($areas[$cod]['nombre'], [' De ' => ' de ', ' Del ' => ' del ', ' Y ' => ' y ', 'D.c.' => 'D. C.']),
                  'area_km2' => $areas[$cod]['area'], 'anillos' => $anillos];
    }
    usort($out, static fn ($x, $y) => strcmp($x['codigo'], $y['codigo']));
    $json = json_encode([
        'fuente' => 'Geometría: Esri Colombia, Datos Abiertos «MGN_Departamentos» (Marco Geoestadístico Nacional), generalizada a 0,01°. '
                  . 'Nombres y áreas: DANE, Divipola MGN 2025 (DPTO_NAREA, km²).',
        'generado' => date('Y-m-d'),
        'departamentos' => $out,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    file_put_contents(FH_DEPTOS_ARCHIVO, $json);
    $log(sprintf('%d departamentos · %s km² en total · %d KB', count($out),
        number_format(array_sum(array_column($out, 'area_km2')), 0, ',', '.'), strlen($json) / 1024));

    return true;
}

/**
 * Boyacá frente a Colombia en un periodo: focos, participación, densidad por
 * 1.000 km², puesto entre los departamentos y la serie de los dos.
 * Devuelve null si todavía no hay conteo nacional cargado.
 */
function fh_comparacion(PDO $pdo, string $desde, string $hasta, string $familia = FH_SATELITE): ?array
{
    $deptos = fh_departamentos();
    if (!$deptos) {
        return null;
    }
    $fam = fh_familias()[$familia];
    $st = $pdo->prepare('SELECT MIN(desde), MAX(hasta) FROM fen_focos_tramos WHERE producto IN (?, ?)');
    $st->execute([$fam['sp'] . FH_SUFIJO_COL, $fam['nrt'] . FH_SUFIJO_COL]);
    [$cobD, $cobH] = $st->fetch(PDO::FETCH_NUM) ?: [null, null];
    if ($cobD === null || $hasta < $cobD || $desde > $cobH) {
        return null; // sin conteo nacional para ese periodo
    }
    $st = $pdo->prepare('SELECT dpto, SUM(focos - fijas) AS n FROM fen_focos_departamentos
                          WHERE satelite = ? AND fecha BETWEEN ? AND ? GROUP BY dpto');
    $st->execute([$familia, $desde, $hasta]);
    $por = array_map('intval', $st->fetchAll(PDO::FETCH_KEY_PAIR) ?: []);

    $areaPais = array_sum(array_column($deptos, 'area_km2'));
    $tabla = [];
    foreach ($deptos as $cod => $d) {
        $n = $por[$cod] ?? 0;
        // (string): PHP convierte la clave '15' del arreglo en entero.
        $tabla[] = ['codigo' => (string) $cod, 'nombre' => $d['nombre'], 'focos' => $n,
                    'densidad' => round($n / max(1.0, (float) $d['area_km2']) * 1000, 2)];
    }
    $puesto = static function (array $t, string $campo): int {
        usort($t, static fn ($a, $b) => $b[$campo] <=> $a[$campo]);
        foreach ($t as $i => $r) {
            if ($r['codigo'] === FH_DPTO_BOYACA) {
                return $i + 1;
            }
        }

        return 0;
    };
    $col = array_sum($por);
    $boy = $por[FH_DPTO_BOYACA] ?? 0;
    $areaBoy = (float) ($deptos[FH_DPTO_BOYACA]['area_km2'] ?? 0);

    // Serie con la misma granularidad que la de Boyacá en fh_consultar.
    $nDias = (int) round((strtotime($hasta) - strtotime($desde)) / 86400) + 1;
    $fmt = $nDias <= 92 ? '%Y-%m-%d' : '%Y-%m';
    $st = $pdo->prepare("SELECT DATE_FORMAT(fecha, '{$fmt}') AS p, SUM(focos - fijas) AS col,
                                SUM(CASE WHEN dpto = ? THEN focos - fijas ELSE 0 END) AS boy
                           FROM fen_focos_departamentos WHERE satelite = ? AND fecha BETWEEN ? AND ? GROUP BY p ORDER BY p");
    $st->execute([FH_DPTO_BOYACA, $familia, $desde, $hasta]);
    $serie = [];
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $serie[$r['p']] = [(int) $r['boy'], (int) $r['col']];
    }
    usort($tabla, static fn ($a, $b) => $b['focos'] <=> $a['focos']);

    return [
        'medida' => 'Detecciones VIIRS NOAA-20 sin fuentes fijas (type 2 de FIRMS). Densidad: focos por 1.000 km².',
        'cobertura' => ['desde' => $cobD, 'hasta' => min((string) $cobH, date('Y-m-d'))],
        'boyaca' => ['focos' => $boy, 'area_km2' => $areaBoy, 'densidad' => round($boy / max(1.0, $areaBoy) * 1000, 2)],
        'colombia' => ['focos' => $col, 'area_km2' => round($areaPais, 1), 'densidad' => round($col / max(1.0, $areaPais) * 1000, 2)],
        'participacion_pct' => $col > 0 ? round($boy / $col * 100, 2) : null,
        'participacion_area_pct' => round($areaBoy / max(1.0, $areaPais) * 100, 2),
        'puesto_focos' => $puesto($tabla, 'focos'),
        'puesto_densidad' => $puesto($tabla, 'densidad'),
        'departamentos_total' => count($tabla),
        'primeros' => array_slice($tabla, 0, 5),
        'serie' => $serie,
    ];
}

/* ------------------------------------------------------------------ Consulta */

/** Valida una fecha AAAA-MM-DD; devuelve null si no lo es. */
function fh_fecha(?string $v): ?string
{
    $v = trim((string) $v);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) {
        return null;
    }
    [$a, $m, $d] = array_map('intval', explode('-', $v));

    return checkdate($m, $d, $a) ? $v : null;
}

/** Qué fechas cubre lo cargado y cuántos focos hay por año y por mes. */
function fh_cobertura(?PDO $pdo, string $familia = FH_SATELITE): array
{
    $fam = fh_familias()[$familia];
    $out = ['desde' => null, 'hasta' => null, 'satelite' => $fam['nombre'], 'anios' => [], 'meses' => []];
    if (!fh_tablas_listas($pdo)) {
        return $out;
    }
    $st = $pdo->prepare('SELECT MIN(desde), MAX(hasta) FROM fen_focos_tramos WHERE producto IN (?, ?)');
    $st->execute([$fam['sp'], $fam['nrt']]);
    [$out['desde'], $out['hasta']] = $st->fetch(PDO::FETCH_NUM) ?: [null, null];
    if ($out['hasta'] !== null && $out['hasta'] > date('Y-m-d')) {
        $out['hasta'] = date('Y-m-d');
    }
    $st = $pdo->prepare(
        "SELECT DATE_FORMAT(fecha, '%Y-%m') AS mes, COUNT(*) AS n
           FROM fen_focos_historico
          WHERE en_boyaca = 1 AND satelite = ? AND fuente_fija = 0
          GROUP BY mes ORDER BY mes"
    );
    $st->execute([$familia]);
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $out['meses'][$r['mes']] = (int) $r['n'];
        $a = substr($r['mes'], 0, 4);
        $out['anios'][$a] = ($out['anios'][$a] ?? 0) + (int) $r['n'];
    }

    return $out;
}

/**
 * Focos dentro de Boyacá entre dos fechas (incluidas), opcionalmente de un
 * municipio. Devuelve el total, la serie por día (rangos de hasta 92 días) o
 * por mes, los municipios con más focos y, para dibujar, los puntos o —si
 * pasan de FH_MAX_PUNTOS— celdas de 0,05° (unos 5,5 km) con su conteo.
 */
function fh_consultar(PDO $pdo, string $desde, string $hasta, ?string $dane = null, bool $fijas = false,
                      string $familia = FH_SATELITE): array
{
    $donde = 'en_boyaca = 1 AND satelite = ? AND fecha BETWEEN ? AND ?' . ($fijas ? '' : ' AND fuente_fija = 0');
    $param = [$familia, $desde, $hasta];
    if ($dane !== null) {
        $donde .= ' AND municipio_dane = ?';
        $param[] = $dane;
    }

    $st = $pdo->prepare("SELECT COUNT(*), COUNT(DISTINCT fecha), ROUND(SUM(frp), 1), ROUND(MAX(frp), 1)
                           FROM fen_focos_historico WHERE {$donde}");
    $st->execute($param);
    [$total, $diasCon, $frpTotal, $frpMax] = $st->fetch(PDO::FETCH_NUM);
    $total = (int) $total;

    // Serie: por día si el rango es corto, por mes si es largo. Se rellenan
    // los periodos sin focos con cero (un día sin focos también es un dato).
    $nDias = (int) round((strtotime($hasta) - strtotime($desde)) / 86400) + 1;
    $porDia = $nDias <= 92;
    $fmt = $porDia ? '%Y-%m-%d' : '%Y-%m';
    $st = $pdo->prepare("SELECT DATE_FORMAT(fecha, '{$fmt}') AS p, COUNT(*) AS n
                           FROM fen_focos_historico WHERE {$donde} GROUP BY p");
    $st->execute($param);
    $conteo = $st->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
    $serie = [];
    $t = strtotime($desde . ' 12:00');
    $tFin = strtotime($hasta . ' 12:00');
    while ($t <= $tFin) {
        $p = $porDia ? date('Y-m-d', $t) : date('Y-m', $t);
        if (!isset($serie[$p])) {
            $serie[$p] = (int) ($conteo[$p] ?? 0);
        }
        // Por calendario y no sumando 86.400 s: con horario de verano un día no mide eso.
        $t = strtotime(date($porDia ? 'Y-m-d' : 'Y-m-01', $t) . ($porDia ? ' 12:00 +1 day' : ' 12:00 +1 month'));
    }

    $st = $pdo->prepare("SELECT municipio_dane AS dane, municipio AS nombre, COUNT(*) AS focos, ROUND(MAX(frp), 1) AS frp_max
                           FROM fen_focos_historico WHERE {$donde} AND municipio_dane IS NOT NULL
                          GROUP BY municipio_dane, municipio ORDER BY focos DESC, nombre ASC");
    $st->execute($param);
    $municipios = array_map(static fn ($r) => [
        'dane' => $r['dane'], 'nombre' => $r['nombre'], 'focos' => (int) $r['focos'], 'frp_max' => (float) $r['frp_max'],
    ], $st->fetchAll(PDO::FETCH_ASSOC));

    $modo = $total <= FH_MAX_PUNTOS ? 'puntos' : 'celdas';
    $puntos = [];
    $celdas = [];
    if ($modo === 'puntos') {
        $st = $pdo->prepare("SELECT lat, lon, frp, DATE_FORMAT(adquirido, '%Y-%m-%d %H:%i') AS t, confianza, dia_noche,
                                    municipio, fuente_fija, producto
                               FROM fen_focos_historico WHERE {$donde} ORDER BY adquirido");
        $st->execute($param);
        foreach ($st->fetchAll(PDO::FETCH_NUM) as $r) {
            $puntos[] = [(float) $r[0], (float) $r[1], $r[2] === null ? null : (float) $r[2], $r[3], $r[4], $r[5],
                         $r[6], (int) $r[7], str_ends_with((string) $r[8], '_NRT') ? 'nrt' : 'sp'];
        }
    } else {
        $st = $pdo->prepare("SELECT ROUND(lat / 0.05) * 0.05 AS la, ROUND(lon / 0.05) * 0.05 AS lo, COUNT(*) AS n,
                                    ROUND(MAX(frp), 1) AS fx, MIN(fecha) AS f0, MAX(fecha) AS f1
                               FROM fen_focos_historico WHERE {$donde} GROUP BY la, lo ORDER BY n DESC");
        $st->execute($param);
        foreach ($st->fetchAll(PDO::FETCH_NUM) as $r) {
            $celdas[] = [round((float) $r[0], 3), round((float) $r[1], 3), (int) $r[2], (float) $r[3], $r[4], $r[5]];
        }
    }

    return [
        'desde' => $desde,
        'hasta' => $hasta,
        'municipio' => $dane,
        'fuentes_fijas' => $fijas,
        'total' => $total,
        'dias_con_focos' => (int) $diasCon,
        'dias' => $nDias,
        'frp_total' => (float) $frpTotal,
        'frp_max' => (float) $frpMax,
        'serie' => ['granularidad' => $porDia ? 'dia' : 'mes', 'datos' => $serie],
        'municipios' => $municipios,
        'modo' => $modo,
        'puntos' => $puntos,
        'puntos_campos' => ['lat', 'lon', 'frp', 'fecha_hora_utc', 'confianza', 'dia_noche', 'municipio', 'fuente_fija', 'version'],
        'celdas' => $celdas,
        'celdas_campos' => ['lat', 'lon', 'focos', 'frp_max', 'primera_fecha', 'ultima_fecha'],
        'celda_grados' => 0.05,
    ];
}

/**
 * Eventos de NASA EONET (todas las categorías) en Colombia en un periodo, con
 * el departamento de cada uno para contar cuántos caen en Boyacá y cuántos en
 * el país. EONET sí admite fechas pasadas con start/end y status=all (la caja
 * va de oeste-norte a este-sur). Caché de 6 horas.
 */
function fh_eonet_periodo(string $desde, string $hasta): array
{
    $url = 'https://eonet.gsfc.nasa.gov/api/v3/events?status=all&start=' . $desde . '&end=' . $hasta
         . '&bbox=-82.0,13.6,-66.8,-4.3';
    $json = fen_http_cache($url, 'eonet_col_' . $desde . '_' . $hasta . '.json', 21600, 25);
    $d = $json ? json_decode($json, true) : null;
    $out = [];
    foreach (($d['events'] ?? []) as $e) {
        foreach (($e['geometry'] ?? []) as $g) {
            $c = $g['coordinates'] ?? null;
            if (($g['type'] ?? '') !== 'Point' || !is_array($c) || count($c) < 2) {
                continue;
            }
            $dpto = fh_departamentos() ? fh_departamento_de((float) $c[0], (float) $c[1]) : null;
            if (fh_departamentos() && $dpto === null) {
                break; // evento en un país vecino
            }
            $out[] = [
                'titulo' => (string) ($e['title'] ?? ''),
                'categoria' => (string) ($e['categories'][0]['title'] ?? ''),
                'fecha' => substr((string) ($g['date'] ?? ''), 0, 10),
                'lat' => (float) $c[1],
                'lon' => (float) $c[0],
                'en_boyaca' => fen_en_boyaca((float) $c[0], (float) $c[1]),
                'dpto' => $dpto,
                'departamento' => $dpto !== null ? (fh_departamentos()[$dpto]['nombre'] ?? null) : null,
                'url' => (string) ($e['sources'][0]['url'] ?? ''),
            ];
            break; // un punto por evento: el primero
        }
    }

    return ['eventos' => $out, 'consultado' => $d !== null,
            'en_boyaca' => count(array_filter($out, static fn ($x) => $x['en_boyaca'])),
            'en_colombia' => count($out)];
}
