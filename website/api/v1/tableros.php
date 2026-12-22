<?php

/**
 * API v1 · Tableros de datos nativos.
 *
 *   GET api/v1/tableros.php                               → tableros y conjuntos de datos publicados
 *   GET api/v1/tableros.php?observatorio=economico        → categorías y páginas del tablero
 *   GET api/v1/tableros.php?pagina=12                     → definición de la página + datos (por columnas)
 *   GET api/v1/tableros.php?dataset=agricola              → filas del conjunto (JSON)
 *   GET api/v1/tableros.php?dataset=agricola&formato=csv  → el mismo conjunto en CSV (UTF-8, separador ;)
 *
 * Los datos son agregados públicos (DANE, DNP, ANM, ICA, UPRA...). Los
 * conjuntos se guardan sin columnas de datos personales.
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';
require_once __DIR__ . '/../../lib/tableros.php';

if (!ini_get('zlib.output_compression') && str_contains((string) ($_SERVER['HTTP_ACCEPT_ENCODING'] ?? ''), 'gzip')) {
    ob_start('ob_gzhandler');
}

$pdo = cms_pdo();
if (!$pdo || !td_tablas_listas($pdo)) {
    api_error(503, 'sin_base_de_datos', 'Los tableros no están disponibles en este momento.');
    exit;
}

/**
 * Conjuntos usados por páginas activas de tableros publicados: solo esos se
 * entregan. El equipo (sesión del CMS) ve también los de tableros sin publicar.
 */
function td_api_datasets_publicos(PDO $pdo, bool $sinPublicar = false): array
{
    $usados = [];
    $rows = $pdo->query(
        'SELECT p.definicion FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id
         WHERE p.activo = 1 AND c.activo = 1' . ($sinPublicar ? '' : ' AND t.activo = 1')
    )->fetchAll(PDO::FETCH_COLUMN);
    foreach ($rows as $json) {
        foreach ((json_decode((string) $json, true)['visuales'] ?? []) as $v) {
            if (!empty($v['ds'])) {
                $usados[(string) $v['ds']] = true;
            }
        }
    }

    return $usados;
}

$obs = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['observatorio'] ?? '')) ?? '';
$pagina = (int) ($_GET['pagina'] ?? 0);
$dataset = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['dataset'] ?? '')) ?? '';

// Lo que el equipo ve de un tablero sin publicar no se cachea en proxies.
$equipo = td_equipo();

if ($pagina > 0) {
    $m = td_modelo_pagina($pdo, $pagina, true, $equipo);
    if (!$m) {
        api_error(404, 'no_encontrada', 'La página no existe o no está publicada.');
        exit;
    }
    // «r1»: cambia si cambia la forma de la respuesta, para no reutilizar copias viejas.
    $etag = '"' . md5(json_encode(['r1', $m['pagina']['actualizado'], array_column($m['datasets'], 'actualizado')])) . '"';
    header('ETag: ' . $etag);
    if (trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
        http_response_code(304);
        exit;
    }
    if ($equipo) {
        header('Vary: Cookie');
    }
    api_ok($m, [], $equipo ? 0 : 300);
    exit;
}

if ($dataset !== '') {
    $publicos = td_api_datasets_publicos($pdo, $equipo);
    $d = isset($publicos[$dataset]) ? td_dataset_datos($pdo, $dataset) : null;
    if (!$d) {
        api_error(404, 'no_encontrado', 'El conjunto de datos no existe o no está publicado.');
        exit;
    }
    $cols = array_map(fn ($c) => $c['n'], $d['meta']['columnas']);
    $filas = td_filas($d['datos'], $cols);
    if (!$equipo && td_es_sensible($d['meta'])) {
        $filas = td_reservar_filas($filas);
    }
    if (($_GET['formato'] ?? '') === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $dataset . '.csv"');
        header('Access-Control-Allow-Origin: *');
        header($equipo ? 'Cache-Control: private, no-store' : 'Cache-Control: public, max-age=600');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $cols, ';', '"', '');
        foreach ($filas as $f) {
            fputcsv($out, array_map(fn ($v) => is_float($v) ? str_replace('.', ',', (string) $v) : $v, array_values($f)), ';', '"', '');
        }
        fclose($out);
        exit;
    }
    api_ok($filas, [
        'conjunto' => $d['meta']['nombre'],
        'fuente' => $d['meta']['fuente'],
        'actualizado' => $d['meta']['actualizado'],
        'filas' => count($filas),
        'columnas' => $d['meta']['columnas'],
    ], $equipo ? 0 : 600);
    exit;
}

if ($obs !== '') {
    td_instalar_semilla($pdo, $obs);
    $e = td_estructura($pdo, $obs, false, $equipo);
    if (!$e) {
        api_error(404, 'no_encontrado', 'Este observatorio no tiene tablero publicado.');
        exit;
    }
    api_ok([
        'observatorio' => $e['observatorio'],
        'titulo' => $e['titulo'],
        'descripcion' => $e['descripcion'],
        'categorias' => array_map(fn ($c) => [
            'nombre' => $c['nombre'], 'slug' => $c['slug'], 'icono' => $c['icono'], 'descripcion' => $c['descripcion'],
            'paginas' => array_map(fn ($p) => ['id' => (int) $p['id'], 'titulo' => $p['titulo'], 'slug' => $p['slug'], 'descripcion' => $p['descripcion']], $c['paginas']),
        ], $e['categorias']),
    ], [], $equipo ? 0 : 300);
    exit;
}

$tableros = $pdo->query('SELECT observatorio, titulo, descripcion FROM td_tableros WHERE activo = 1 ORDER BY observatorio')->fetchAll(PDO::FETCH_ASSOC);
$publicos = td_api_datasets_publicos($pdo);
$ds = array_values(array_filter(td_datasets($pdo), fn ($d) => isset($publicos[$d['slug']])));
api_ok([
    'tableros' => $tableros,
    'conjuntos' => array_map(fn ($d) => [
        'slug' => $d['slug'], 'nombre' => $d['nombre'], 'observatorio' => $d['observatorio'], 'fuente' => $d['fuente'],
        'filas' => (int) $d['n_filas'], 'actualizado' => $d['actualizado'],
        'columnas' => array_map(fn ($c) => ['nombre' => $c['n'], 'tipo' => $c['t']], $d['columnas']),
        'json' => 'api/v1/tableros.php?dataset=' . $d['slug'],
        'csv' => 'api/v1/tableros.php?dataset=' . $d['slug'] . '&formato=csv',
    ], $ds),
], [], 600);
