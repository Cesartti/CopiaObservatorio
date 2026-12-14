<?php

/**
 * API pública de la pestaña "Fenómenos en Boyacá".
 *
 *   GET  ?recurso=todo|enso|focos|reportes|bomberos|historico
 *   GET  ?recurso=focos_cobertura|focos_historico|focos_comparacion|eonet_historico (ver más abajo)
 *   POST (JSON o formulario) → registra un reporte ciudadano.
 *
 * Devuelve siempre JSON. Los errores de las fuentes externas viajan en la
 * clave "avisos" para que el mapa cargue igual con los datos locales.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/fenomenos.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$pdo = cms_pdo();

function fen_ip(): string
{
    foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $v = explode(',', (string) $_SERVER[$k])[0];

            return trim($v);
        }
    }

    return '0.0.0.0';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $crudo = file_get_contents('php://input') ?: '';
    $datos = [];
    if ($crudo !== '' && str_starts_with(ltrim($crudo), '{')) {
        $datos = json_decode($crudo, true) ?: [];
    }
    if ($datos === []) {
        $datos = $_POST;
    }
    [$ok, $mensaje] = fen_guardar_reporte($pdo, $datos, fen_ip());
    http_response_code($ok ? 201 : 400);
    echo json_encode(['ok' => $ok, 'mensaje' => $mensaje], JSON_UNESCAPED_UNICODE);
    exit;
}

$recurso = (string) ($_GET['recurso'] ?? 'todo');
$salida = ['ok' => true, 'avisos' => []];

/** Error de parámetros: 400 con mensaje legible. */
function fen_api_error(string $mensaje): never
{
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => $mensaje], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Lee ?desde=&hasta= (AAAA-MM-DD). Sin fechas: los últimos 30 días. Se
 * ordenan si vienen al revés y no pasan de hoy.
 *
 * @return array{0:string,1:string}
 */
function fen_api_rango(string $minimo = '2012-01-01'): array
{
    $hoy = date('Y-m-d');
    $d = $_GET['desde'] ?? null;
    $h = $_GET['hasta'] ?? null;
    $desde = $d === null || $d === '' ? date('Y-m-d', strtotime('-29 days')) : fh_fecha((string) $d);
    $hasta = $h === null || $h === '' ? $hoy : fh_fecha((string) $h);
    if ($desde === null || $hasta === null) {
        fen_api_error('Las fechas deben tener el formato AAAA-MM-DD.');
    }
    if ($desde > $hasta) {
        [$desde, $hasta] = [$hasta, $desde];
    }

    return [max($desde, $minimo), min($hasta, $hoy)];
}

/* ---- Histórico (focos FIRMS guardados, eventos EONET, reportes por fecha) ----
 *   ?recurso=focos_cobertura
 *       fechas cargadas y focos por año y por mes (para los selectores)
 *   ?recurso=focos_historico&desde=AAAA-MM-DD&hasta=AAAA-MM-DD[&municipio=15001][&fijas=1]
 *       total, serie por día (≤ 92 días) o por mes, municipios con más focos y
 *       puntos (hasta 4.000) o celdas de 0,05° con el conteo si son más, y
 *       «comparacion»: Boyacá frente a Colombia en el mismo periodo
 *   ?recurso=focos_comparacion[&dias=7 | &desde=…&hasta=…]
 *       solo la comparación Boyacá / Colombia; sin fechas, los últimos días
 *       cargados (para el modo en vivo)
 *   ?recurso=eonet_historico&desde=…&hasta=…
 *       eventos de NASA EONET (todas las categorías) en Colombia, con cuántos
 *       caen en Boyacá y cuántos en el país
 *   ?recurso=reportes&desde=…&hasta=…
 *       reportes ciudadanos del periodo (sin fechas: los últimos 120 días)
 */
if (in_array($recurso, ['focos_cobertura', 'focos_historico', 'focos_comparacion', 'eonet_historico'], true)) {
    require_once __DIR__ . '/../lib/focos_historico.php';
    date_default_timezone_set('America/Bogota'); // «hoy» es el de Colombia
    if ($recurso !== 'eonet_historico' && !fh_tablas_listas($pdo)) {
        echo json_encode(['ok' => false, 'error' => 'El histórico de focos todavía no está disponible.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    // Lo histórico cambia una vez al día (cron de las 3:15 a. m.).
    header('Cache-Control: public, max-age=900');

    if ($recurso === 'focos_cobertura') {
        $c = fh_cobertura($pdo);
        echo json_encode(['ok' => true, 'fuente' => 'NASA FIRMS · ' . $c['satelite'] . ' (archivo estándar y tiempo casi real)']
            + $c, JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($recurso === 'focos_comparacion' && !isset($_GET['desde']) && !isset($_GET['hasta'])) {
        // En vivo: los últimos N días con conteo nacional cargado (lo carga el cron cada madrugada).
        $cmp = fh_comparacion($pdo, date('Y-m-d'), date('Y-m-d'));
        $hasta = $cmp['cobertura']['hasta'] ?? date('Y-m-d');
        $desde = date('Y-m-d', strtotime($hasta . ' -' . (max(1, min(31, (int) ($_GET['dias'] ?? 7))) - 1) . ' days'));
    } else {
        [$desde, $hasta] = fen_api_rango();
    }
    if ($recurso === 'focos_comparacion') {
        $cmp = fh_comparacion($pdo, $desde, $hasta);
        echo json_encode(['ok' => $cmp !== null, 'desde' => $desde, 'hasta' => $hasta, 'comparacion' => $cmp]
            + ($cmp === null ? ['error' => 'Todavía no hay conteo nacional de focos cargado.'] : []), JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($recurso === 'eonet_historico') {
        $e = fh_eonet_periodo($desde, $hasta);
        echo json_encode(['ok' => true, 'desde' => $desde, 'hasta' => $hasta, 'fuente' => 'NASA EONET',
            'en_boyaca' => $e['en_boyaca'], 'en_colombia' => $e['en_colombia'],
            'eventos' => $e['eventos'], 'avisos' => $e['consultado'] ? [] : ['NASA EONET no respondió.']],
            JSON_UNESCAPED_UNICODE);
        exit;
    }
    $dane = trim((string) ($_GET['municipio'] ?? ''));
    if ($dane !== '' && !preg_match('/^15\d{3}$/', $dane)) {
        fen_api_error('El municipio va con su código DANE de cinco cifras (por ejemplo 15001).');
    }
    $r = fh_consultar($pdo, $desde, $hasta, $dane !== '' ? $dane : null, ($_GET['fijas'] ?? '') === '1');
    $r['comparacion'] = fh_comparacion($pdo, $desde, $hasta);
    $c = fh_cobertura($pdo);
    $avisos = [];
    if ($c['desde'] && ($desde < $c['desde'] || $hasta > $c['hasta'])) {
        $avisos[] = 'El histórico cargado va del ' . $c['desde'] . ' al ' . $c['hasta'] . '; fuera de ese rango no hay datos.';
    }
    echo json_encode(['ok' => true, 'fuente' => 'NASA FIRMS · ' . $c['satelite'],
        'cobertura' => ['desde' => $c['desde'], 'hasta' => $c['hasta']], 'avisos' => $avisos] + $r,
        JSON_UNESCAPED_UNICODE);
    exit;
}
if ($recurso === 'reportes' && (isset($_GET['desde']) || isset($_GET['hasta']))) {
    require_once __DIR__ . '/../lib/focos_historico.php';
    date_default_timezone_set('America/Bogota');
    [$desde, $hasta] = fen_api_rango('2020-01-01');
    echo json_encode(['ok' => true, 'desde' => $desde, 'hasta' => $hasta,
        'reportes' => fen_reportes_periodo($pdo, $desde, $hasta)], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($recurso === 'enso' || $recurso === 'todo') {
    $salida['enso'] = fen_estado_enso();
    if (($salida['enso']['oni'] ?? null) === null) {
        $salida['avisos'][] = 'No fue posible consultar el índice ONI de la NOAA.';
    }
}
if ($recurso === 'focos' || $recurso === 'todo') {
    $f = fen_focos_calor((int) ($_GET['dias'] ?? 3));
    $salida['focos'] = $f['focos'];
    $salida['focos_fuente'] = $f['fuente'];
    $salida['focos_en_boyaca'] = $f['en_boyaca'] ?? null;
    $salida['focos_vecinos'] = $f['vecinos'] ?? null;
    if ($f['aviso'] !== '') {
        $salida['avisos'][] = $f['aviso'];
    }
}
if ($recurso === 'reportes' || $recurso === 'todo') {
    $salida['reportes'] = fen_reportes($pdo);
}
if ($recurso === 'bomberos' || $recurso === 'todo') {
    $salida['bomberos'] = fen_bomberos($pdo);
    $salida['cobertura'] = fen_bomberos_cobertura($pdo);
}
if ($recurso === 'historico' || $recurso === 'todo') {
    $salida['historico'] = fen_historico();
}

echo json_encode($salida, JSON_UNESCAPED_UNICODE);
