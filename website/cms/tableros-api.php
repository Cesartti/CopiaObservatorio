<?php
/**
 * CMS · API interna del editor de tableros (requiere sesión).
 *
 *   GET  ?accion=modelo&pagina=ID     → página (aunque esté oculta) + datos completos de sus conjuntos
 *   GET  ?accion=dataset&slug=X       → datos completos de un conjunto (para un visual nuevo)
 *   GET  ?accion=conjuntos&obs=X      → lista de conjuntos con sus columnas
 *   GET  ?accion=csv&slug=X           → descarga CSV de un conjunto (también los no publicados)
 *   POST accion=guardar (JSON)        → guarda filtros y visuales de una página  {csrf, pagina, definicion, meta?}
 */
require_once __DIR__ . '/../admin/auth/bootstrap.php';
require_once __DIR__ . '/../lib/tableros_admin.php';

header('X-Content-Type-Options: nosniff');

function td_api_json($data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (!auth_can('charts', false)) {
    td_api_json(['error' => 'Sesión vencida o sin permiso. Vuelva a ingresar al CMS.'], 403);
}
$pdo = cms_pdo();
if (!$pdo || !td_tablas_listas($pdo)) {
    td_api_json(['error' => 'Base de datos no disponible.'], 503);
}

$accion = (string) ($_GET['accion'] ?? '');
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET' && $accion === 'modelo') {
    $p = td_pagina($pdo, (int) ($_GET['pagina'] ?? 0));
    if (!$p) {
        td_api_json(['error' => 'Página no encontrada.'], 404);
    }
    $m = td_modelo_pagina($pdo, (int) $p['id'], false);
    // En el editor se envían todas las columnas de cada conjunto usado.
    foreach (array_keys($m['datasets']) as $s) {
        $d = td_dataset_datos($pdo, $s);
        if ($d) {
            $m['datasets'][$s]['datos'] = $d['datos'];
        }
    }
    td_api_json($m);
}

if ($metodo === 'GET' && $accion === 'dataset') {
    $slug = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['slug'] ?? '')) ?? '';
    $d = td_dataset_datos($pdo, $slug);
    if (!$d) {
        td_api_json(['error' => 'Conjunto no encontrado.'], 404);
    }
    td_api_json(['slug' => $slug, 'nombre' => $d['meta']['nombre'], 'fuente' => $d['meta']['fuente'], 'actualizado' => $d['meta']['actualizado'], 'origen' => $d['meta']['origen'], 'datos' => $d['datos']]);
}

if ($metodo === 'GET' && $accion === 'conjuntos') {
    $obs = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['obs'] ?? '')) ?? '';
    $out = [];
    $lista = td_datasets($pdo, $obs !== '' ? $obs : null);
    if ($obs !== '') {
        // Más los conjuntos de otro observatorio que alguna página de este tablero ya usa.
        $st = $pdo->prepare('SELECT p.definicion FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id WHERE t.observatorio = ?');
        $st->execute([$obs]);
        $usados = [];
        foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $def) {
            foreach (json_decode((string) $def, true)['visuales'] ?? [] as $v) {
                $usados[$v['ds'] ?? ''] = true;
            }
        }
        $propios = array_column($lista, 'slug');
        foreach (td_datasets($pdo) as $d) {
            if (isset($usados[$d['slug']]) && !in_array($d['slug'], $propios, true)) {
                $lista[] = $d;
            }
        }
    }
    foreach ($lista as $d) {
        $out[] = ['slug' => $d['slug'], 'nombre' => $d['nombre'], 'n_filas' => (int) $d['n_filas'], 'columnas' => array_map(fn ($c) => ['n' => $c['n'], 't' => $c['t'] ?? 'texto'], $d['columnas'])];
    }
    td_api_json(['conjuntos' => $out]);
}

if ($metodo === 'GET' && $accion === 'csv') {
    $slug = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['slug'] ?? '')) ?? '';
    $d = td_dataset_datos($pdo, $slug);
    if (!$d) {
        http_response_code(404);
        exit('Conjunto no encontrado.');
    }
    $cols = array_map(fn ($c) => $c['n'], $d['meta']['columnas']);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $slug . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $cols, ';');
    foreach (td_filas($d['datos'], $cols) as $f) {
        fputcsv($out, array_map(fn ($v) => is_float($v) ? str_replace('.', ',', (string) $v) : $v, array_values($f)), ';');
    }
    fclose($out);
    exit;
}

if ($metodo === 'POST' && $accion === 'guardar') {
    if (!auth_can('charts', true)) {
        td_api_json(['error' => 'Su usuario solo tiene permiso de lectura.'], 403);
    }
    $in = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($in) || !hash_equals((string) ($_SESSION['td_csrf'] ?? ''), (string) ($in['csrf'] ?? ''))) {
        td_api_json(['error' => 'La sesión del editor expiró. Recargue la página (sus cambios siguen en pantalla: copie el JSON avanzado si los necesita).'], 400);
    }
    $p = td_pagina($pdo, (int) ($in['pagina'] ?? 0));
    if (!$p) {
        td_api_json(['error' => 'Página no encontrada.'], 404);
    }
    $def = is_array($in['definicion'] ?? null) ? $in['definicion'] : [];
    $slugs = array_unique(array_filter(array_map(fn ($v) => is_array($v) ? (string) ($v['ds'] ?? '') : '', (array) ($def['visuales'] ?? []))));
    $colsPorDs = [];
    foreach ($slugs as $s) {
        $m = td_dataset($pdo, $s);
        if ($m) {
            $colsPorDs[$s] = array_map(fn ($c) => $c['n'], $m['columnas']);
        }
    }
    [$limpia, $avisos] = td_adm_limpiar_definicion($def, $colsPorDs);
    $meta = is_array($in['meta'] ?? null) ? $in['meta'] : [];
    $titulo = mb_substr(trim((string) ($meta['titulo'] ?? $p['titulo'])), 0, 160) ?: $p['titulo'];
    $st = $pdo->prepare('UPDATE td_paginas SET titulo = ?, descripcion = ?, nota_fuente = ?, definicion = ?, actualizado = NOW() WHERE id = ?');
    $st->execute([
        $titulo,
        array_key_exists('descripcion', $meta) ? (mb_substr(trim((string) $meta['descripcion']), 0, 1000) ?: null) : $p['descripcion'],
        array_key_exists('nota_fuente', $meta) ? (mb_substr(trim((string) $meta['nota_fuente']), 0, 600) ?: null) : $p['nota_fuente'],
        json_encode($limpia, JSON_UNESCAPED_UNICODE),
        $p['id'],
    ]);
    td_api_json(['ok' => true, 'definicion' => $limpia, 'avisos' => $avisos, 'guardado' => date('H:i')]);
}

td_api_json(['error' => 'Acción no reconocida.'], 400);
