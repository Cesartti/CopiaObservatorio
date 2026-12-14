<?php
/**
 * CMS · Tableros de datos (reemplazo de Power BI).
 *
 *   Pestaña «Estructura»: categorías y páginas del tablero (crear, ordenar,
 *                         activar, duplicar, borrar) y acceso al editor visual.
 *   Pestaña «Datos»:      conjuntos de datos. Se actualizan subiendo el libro
 *                         de Excel completo (cada hoja va a su conjunto), un
 *                         archivo suelto, o solos desde una URL / el motor ETL.
 *   Pestaña «Ajustes»:    título, publicación y si reemplaza al Power BI del micrositio.
 *
 * Lectura: permiso «charts». Cambios: «charts» con escritura.
 */
require_once __DIR__ . '/../admin/auth/bootstrap.php';
auth_require_permission('charts', false);
require_once __DIR__ . '/../lib/tableros_admin.php';

$cmsTitle = 'Tableros de datos';
$cmsNav = 'td';
$observatories = (require __DIR__ . '/../config/observatories.php') + (require __DIR__ . '/../config/observatorios_internos.php');
$pdo = cms_pdo();
$puede = auth_can('charts', true);
$h = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

$obs = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['obs'] ?? $_POST['obs'] ?? 'economico')) ?? '';
if (!isset($observatories[$obs])) {
    $obs = 'economico';
}
$tab = in_array($_GET['tab'] ?? '', ['estructura', 'datos', 'ajustes'], true) ? $_GET['tab'] : 'estructura';

if (empty($_SESSION['td_csrf'])) {
    $_SESSION['td_csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['td_csrf'];
$_SESSION['td_subidas'] = $_SESSION['td_subidas'] ?? [];

$url = static function (array $q = []) use ($obs) {
    return 'tableros-datos.php?' . http_build_query(array_merge(['obs' => $obs], $q));
};
$volver = static function (string $tab, array $extra = [], ?string $ok = null, ?string $error = null, array $detalle = []) use ($url) {
    $_SESSION['td_flash'] = array_filter(['ok' => $ok, 'error' => $error, 'detalle' => $detalle]);
    header('Location: ' . $url(array_merge(['tab' => $tab], $extra)));
    exit;
};

// ---------------------------------------------------------------------------
// Acciones
// ---------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $acc = (string) ($_POST['accion'] ?? '');
    $tabPost = in_array($_POST['tab'] ?? '', ['estructura', 'datos', 'ajustes'], true) ? $_POST['tab'] : $tab;
    if (!hash_equals($csrf, (string) ($_POST['csrf'] ?? ''))) {
        $volver($tabPost, [], null, 'El formulario expiró. Recargue la página e intente de nuevo.');
    }
    if (!$puede) {
        $volver($tabPost, [], null, 'Su usuario solo tiene permiso de lectura en esta sección.');
    }
    @set_time_limit(300);
    @ini_set('memory_limit', '768M');
    $tablero = td_tablero($pdo, $obs);
    $tid = $tablero ? (int) $tablero['id'] : 0;
    $int = static fn ($k) => (int) ($_POST[$k] ?? 0);
    $txt = static fn ($k, $max = 400) => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max);
    // La categoría/página/conjunto debe pertenecer a este tablero.
    $catDe = static function (int $id) use ($pdo, $tid) {
        $st = $pdo->prepare('SELECT * FROM td_categorias WHERE id = ? AND tablero_id = ?');
        $st->execute([$id, $tid]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    };
    $pagDe = static function (int $id) use ($pdo, $tid) {
        $st = $pdo->prepare('SELECT p.* FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id WHERE p.id = ? AND c.tablero_id = ?');
        $st->execute([$id, $tid]);

        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    };
    $dsDe = static function (string $slug) use ($pdo, $obs) {
        $d = td_dataset($pdo, $slug);

        return $d && ($d['observatorio'] === $obs || $d['observatorio'] === null) ? $d : null;
    };

    try {
        switch ($acc) {
            // ----------------------------------------------------------- tablero
            case 'tablero_crear':
                if (!$tablero) {
                    $pdo->prepare('INSERT INTO td_tableros (observatorio, titulo, activo, en_micrositio, actualizado) VALUES (?,?,0,0,NOW())')
                        ->execute([$obs, 'Tablero de datos del ' . $observatories[$obs]['name']]);
                }
                $volver('estructura', [], 'Tablero creado. Queda sin publicar hasta que lo active en «Ajustes».');
                // no break
            case 'tablero_semilla':
                $ok = td_instalar_semilla($pdo, $obs);
                $volver('estructura', [], $ok ? 'Plantilla instalada.' : null, $ok ? null : 'No se pudo instalar la plantilla (¿ya existe un tablero?).');
                // no break
            case 'tablero_guardar':
                if (!$tablero) {
                    throw new RuntimeException('Este observatorio aún no tiene tablero.');
                }
                $titulo = $txt('titulo', 160);
                if ($titulo === '') {
                    throw new RuntimeException('El título es obligatorio.');
                }
                $pdo->prepare('UPDATE td_tableros SET titulo = ?, descripcion = ?, activo = ?, en_micrositio = ?, actualizado = NOW() WHERE id = ?')
                    ->execute([$titulo, $txt('descripcion', 1000) ?: null, $int('activo') ? 1 : 0, $int('en_micrositio') ? 1 : 0, $tid]);
                $volver('ajustes', [], 'Ajustes guardados.');
                // no break

            // ----------------------------------------------------------- categorías
            case 'cat_guardar':
                $nombre = $txt('nombre', 120);
                if ($nombre === '') {
                    throw new RuntimeException('La categoría necesita un nombre.');
                }
                $icono = preg_replace('/[^a-z0-9-]/', '', $txt('icono', 60)) ?: 'fa-chart-column';
                $id = $int('id');
                if ($id) {
                    $c = $catDe($id) ?? throw new RuntimeException('Categoría no encontrada.');
                    $slug = td_adm_slug_libre($pdo, 'td_categorias', 'tablero_id', $tid, $txt('slug', 80) ?: $nombre, $id);
                    $pdo->prepare('UPDATE td_categorias SET nombre = ?, slug = ?, icono = ?, descripcion = ?, activo = ? WHERE id = ?')
                        ->execute([$nombre, $slug, $icono, $txt('descripcion', 400) ?: null, $int('activo') ? 1 : 0, $id]);
                    $volver('estructura', [], 'Categoría «' . $nombre . '» guardada.');
                }
                if (!$tid) {
                    throw new RuntimeException('Primero cree el tablero.');
                }
                $slug = td_adm_slug_libre($pdo, 'td_categorias', 'tablero_id', $tid, $nombre);
                $pdo->prepare('INSERT INTO td_categorias (tablero_id, nombre, slug, icono, descripcion, orden, activo) VALUES (?,?,?,?,?,?,1)')
                    ->execute([$tid, $nombre, $slug, $icono, $txt('descripcion', 400) ?: null, td_adm_siguiente_orden($pdo, 'td_categorias', 'tablero_id', $tid)]);
                $volver('estructura', [], 'Categoría «' . $nombre . '» creada. Agréguele páginas.');
                // no break
            case 'cat_mover':
                if ($catDe($int('id'))) {
                    td_adm_mover($pdo, 'td_categorias', 'tablero_id', $int('id'), $int('dir'));
                }
                $volver('estructura');
                // no break
            case 'cat_borrar':
                $c = $catDe($int('id')) ?? throw new RuntimeException('Categoría no encontrada.');
                $st = $pdo->prepare('SELECT COUNT(*) FROM td_paginas WHERE categoria_id = ?');
                $st->execute([$c['id']]);
                if ((int) $st->fetchColumn() > 0) {
                    throw new RuntimeException('La categoría tiene páginas: muévalas o bórrelas primero.');
                }
                $pdo->prepare('DELETE FROM td_categorias WHERE id = ?')->execute([$c['id']]);
                $volver('estructura', [], 'Categoría eliminada.');
                // no break

            // ----------------------------------------------------------- páginas
            case 'pag_crear':
                $c = $catDe($int('categoria_id')) ?? throw new RuntimeException('Elija una categoría.');
                $titulo = $txt('titulo', 160);
                if ($titulo === '') {
                    throw new RuntimeException('La página necesita un título.');
                }
                $slug = td_adm_slug_libre($pdo, 'td_paginas', 'categoria_id', (int) $c['id'], $titulo);
                $pdo->prepare('INSERT INTO td_paginas (categoria_id, titulo, slug, descripcion, definicion, orden, activo, actualizado) VALUES (?,?,?,?,?,?,0,NOW())')
                    ->execute([$c['id'], $titulo, $slug, $txt('descripcion', 1000) ?: null, json_encode(['filtros' => [], 'visuales' => []]), td_adm_siguiente_orden($pdo, 'td_paginas', 'categoria_id', (int) $c['id'])]);
                header('Location: tablero-editor.php?pagina=' . (int) $pdo->lastInsertId() . '&nueva=1');
                exit;
            case 'pag_guardar':
                $p = $pagDe($int('id')) ?? throw new RuntimeException('Página no encontrada.');
                $titulo = $txt('titulo', 160);
                if ($titulo === '') {
                    throw new RuntimeException('El título es obligatorio.');
                }
                $catId = $int('categoria_id') ?: (int) $p['categoria_id'];
                if (!$catDe($catId)) {
                    throw new RuntimeException('Categoría no válida.');
                }
                $slug = td_adm_slug_libre($pdo, 'td_paginas', 'categoria_id', $catId, $txt('slug', 80) ?: $titulo, (int) $p['id']);
                $orden = $catId === (int) $p['categoria_id'] ? (int) $p['orden'] : td_adm_siguiente_orden($pdo, 'td_paginas', 'categoria_id', $catId);
                $pdo->prepare('UPDATE td_paginas SET categoria_id = ?, titulo = ?, slug = ?, descripcion = ?, nota_fuente = ?, orden = ?, activo = ?, actualizado = NOW() WHERE id = ?')
                    ->execute([$catId, $titulo, $slug, $txt('descripcion', 1000) ?: null, $txt('nota_fuente', 600) ?: null, $orden, $int('activo') ? 1 : 0, $p['id']]);
                $volver('estructura', [], 'Página «' . $titulo . '» guardada.');
                // no break
            case 'pag_activar':
                $p = $pagDe($int('id')) ?? throw new RuntimeException('Página no encontrada.');
                $pdo->prepare('UPDATE td_paginas SET activo = ?, actualizado = NOW() WHERE id = ?')->execute([$int('activo') ? 1 : 0, $p['id']]);
                $volver('estructura', [], $int('activo') ? 'Página «' . $p['titulo'] . '» publicada.' : 'Página «' . $p['titulo'] . '» oculta.');
                // no break
            case 'pag_mover':
                if ($pagDe($int('id'))) {
                    td_adm_mover($pdo, 'td_paginas', 'categoria_id', $int('id'), $int('dir'));
                }
                $volver('estructura');
                // no break
            case 'pag_duplicar':
                $p = $pagDe($int('id')) ?? throw new RuntimeException('Página no encontrada.');
                $titulo = mb_substr($p['titulo'] . ' (copia)', 0, 160);
                $slug = td_adm_slug_libre($pdo, 'td_paginas', 'categoria_id', (int) $p['categoria_id'], $titulo);
                $pdo->prepare('INSERT INTO td_paginas (categoria_id, titulo, slug, descripcion, nota_fuente, definicion, orden, activo, actualizado) VALUES (?,?,?,?,?,?,?,0,NOW())')
                    ->execute([$p['categoria_id'], $titulo, $slug, $p['descripcion'], $p['nota_fuente'], $p['definicion'], td_adm_siguiente_orden($pdo, 'td_paginas', 'categoria_id', (int) $p['categoria_id'])]);
                $volver('estructura', [], 'Se creó «' . $titulo . '» (oculta hasta que la publique).');
                // no break
            case 'pag_borrar':
                $p = $pagDe($int('id')) ?? throw new RuntimeException('Página no encontrada.');
                $pdo->prepare('DELETE FROM td_paginas WHERE id = ?')->execute([$p['id']]);
                $volver('estructura', [], 'Página «' . $p['titulo'] . '» eliminada.');
                // no break

            // ----------------------------------------------------------- datos
            case 'libro_subir':
                $sub = td_adm_recibir_subida($_FILES['archivo'] ?? []);
                if ($sub['ext'] !== 'xlsx') {
                    @unlink($sub['ruta']);
                    throw new RuntimeException('Para actualizar varios conjuntos a la vez suba el libro de Excel (.xlsx).');
                }
                $r = td_adm_importar_libro($pdo, $obs, $sub);
                @unlink($sub['ruta']);
                $det = [];
                foreach ($r['actualizados'] as [$s, $n, $f]) {
                    $det[] = '✔ ' . $n . ': ' . number_format($f, 0, ',', '.') . ' filas';
                }
                foreach ($r['errores'] as [$hoja, $m]) {
                    $det[] = '✖ ' . $hoja . ': ' . $m;
                }
                if ($r['sin_conjunto']) {
                    $det[] = 'Hojas sin conjunto asociado (no se importaron): ' . implode(', ', $r['sin_conjunto']) . '. Puede crearlas como conjuntos nuevos.';
                }
                $n = count($r['actualizados']);
                $volver('datos', [], $n ? "Se actualizaron $n conjuntos de datos." : null, $n ? ($r['errores'] ? 'Algunas hojas tuvieron problemas.' : null) : 'Ninguna hoja coincidió con un conjunto de este observatorio.', $det);
                // no break
            case 'ds_reemplazar':
                $ds = $dsDe($txt('slug', 80)) ?? throw new RuntimeException('Conjunto no encontrado.');
                $sub = td_adm_recibir_subida($_FILES['archivo'] ?? []);
                $hojas = td_adm_hojas($sub);
                $hoja = null;
                if (count($hojas) === 1) {
                    $hoja = $hojas[0];
                } else {
                    foreach ($hojas as $x) {
                        if (td_clave($x) === td_clave((string) ($ds['origen_cfg']['hoja'] ?? ''))) {
                            $hoja = $x;
                        }
                    }
                }
                if ($hoja === null) {
                    $_SESSION['td_subidas'][$sub['token']] = $sub + ['modo' => 'reemplazar', 'slug' => $ds['slug']];
                    $volver('datos', ['reemplazar' => $sub['token']]);
                }
                $n = td_adm_importar($pdo, $ds, $sub, $hoja);
                td_xlsx_libro(null);
                @unlink($sub['ruta']);
                $volver('datos', [], '«' . $ds['nombre'] . '» actualizado: ' . number_format($n, 0, ',', '.') . ' filas.');
                // no break
            case 'ds_reemplazar_hoja':
                $tok = $txt('token', 40);
                $sub = $_SESSION['td_subidas'][$tok] ?? throw new RuntimeException('El archivo temporal expiró. Súbalo de nuevo.');
                $ds = $dsDe((string) $sub['slug']) ?? throw new RuntimeException('Conjunto no encontrado.');
                $hoja = $txt('hoja', 120);
                $n = td_adm_importar($pdo, $ds, $sub, $hoja);
                td_xlsx_libro(null);
                if ($int('recordar') && $ds['origen'] === 'excel') {
                    $ds['origen_cfg']['hoja'] = $hoja;
                    $pdo->prepare('UPDATE td_datasets SET origen_cfg = ? WHERE slug = ?')->execute([json_encode($ds['origen_cfg'], JSON_UNESCAPED_UNICODE), $ds['slug']]);
                }
                @unlink($sub['ruta']);
                unset($_SESSION['td_subidas'][$tok]);
                $volver('datos', [], '«' . $ds['nombre'] . '» actualizado: ' . number_format($n, 0, ',', '.') . ' filas.');
                // no break
            case 'nuevo_archivo':
                $sub = td_adm_recibir_subida($_FILES['archivo'] ?? []);
                $_SESSION['td_subidas'][$sub['token']] = $sub + ['modo' => 'nuevo', 'origen' => 'excel', 'origen_cfg' => []];
                $volver('datos', ['nuevo' => $sub['token']]);
                // no break
            case 'nuevo_url':
                $cfg = ['url' => $txt('url', 600)];
                if (!preg_match('#^https://#i', $cfg['url'])) {
                    throw new RuntimeException('La dirección debe empezar por https://');
                }
                if (in_array($_POST['formato'] ?? '', ['csv', 'json'], true)) {
                    $cfg['formato'] = $_POST['formato'];
                }
                if ($txt('ruta', 120) !== '') {
                    $cfg['ruta'] = $txt('ruta', 120);
                }
                $filas = td_filas_origen(['origen' => 'url', 'origen_cfg' => $cfg]);
                if (count($filas) < 2) {
                    throw new RuntimeException('La dirección respondió, pero sin filas de datos.');
                }
                $sub = td_adm_guardar_filas($filas, parse_url($cfg['url'], PHP_URL_HOST) ?: 'URL');
                $_SESSION['td_subidas'][$sub['token']] = $sub + ['modo' => 'nuevo', 'origen' => 'url', 'origen_cfg' => $cfg];
                $volver('datos', ['nuevo' => $sub['token']]);
                // no break
            case 'nuevo_etl':
                [$fuente, $archivo] = array_pad(explode('|', $txt('capa', 120), 2), 2, '');
                $valida = false;
                foreach (td_adm_opciones_etl() as $o) {
                    if ($o['fuente'] === $fuente && $o['archivo'] === $archivo) {
                        $valida = $o;
                    }
                }
                if (!$valida) {
                    throw new RuntimeException('Capa del motor ETL no válida.');
                }
                $cfg = ['fuente' => $fuente, 'archivo' => $archivo];
                $filas = td_filas_origen(['origen' => 'etl', 'origen_cfg' => $cfg]);
                $sub = td_adm_guardar_filas($filas, $valida['titulo']);
                $_SESSION['td_subidas'][$sub['token']] = $sub + ['modo' => 'nuevo', 'origen' => 'etl', 'origen_cfg' => $cfg];
                $volver('datos', ['nuevo' => $sub['token']]);
                // no break
            case 'ds_crear':
                $tok = $txt('token', 40);
                $sub = $_SESSION['td_subidas'][$tok] ?? throw new RuntimeException('El archivo temporal expiró. Súbalo de nuevo.');
                $nombre = $txt('nombre', 160);
                if ($nombre === '') {
                    throw new RuntimeException('Escriba un nombre para el conjunto de datos.');
                }
                $hoja = $sub['ext'] === 'xlsx' ? $txt('hoja', 120) : null;
                $t = td_detectar_tabla(td_adm_filas($sub, $hoja));
                $columnas = [];
                $nombres = [];
                foreach ((array) ($_POST['col'] ?? []) as $i => $c) {
                    if (empty($c['incluir']) || !isset($t['encabezados'][(int) $i])) {
                        continue;
                    }
                    $n = mb_substr(trim((string) ($c['n'] ?? '')), 0, 120) ?: $t['encabezados'][(int) $i];
                    if (isset($nombres[td_clave($n)])) {
                        throw new RuntimeException('Hay dos columnas con el nombre «' . $n . '».');
                    }
                    $nombres[td_clave($n)] = true;
                    $tipo = in_array($c['t'] ?? '', ['texto', 'numero', 'anio', 'fecha'], true) ? $c['t'] : 'texto';
                    $columnas[] = ['n' => $n, 'o' => $t['encabezados'][(int) $i], 't' => $tipo];
                }
                if (!$columnas) {
                    throw new RuntimeException('Marque al menos una columna.');
                }
                $tabla = td_tabla_tipada($t['encabezados'], $t['filas'], $columnas);
                $cfg = $sub['origen_cfg'] ?? [];
                if ($sub['origen'] === 'excel' && $hoja !== null) {
                    $cfg['hoja'] = $hoja;
                }
                $slug = td_adm_slug_conjunto($pdo, $txt('slug', 60) ?: $nombre);
                td_dataset_guardar($pdo, [
                    'slug' => $slug, 'nombre' => $nombre, 'observatorio' => $obs, 'origen' => $sub['origen'],
                    'origen_cfg' => $cfg, 'fuente' => $txt('fuente', 400) ?: null,
                    'frecuencia_h' => $sub['origen'] === 'excel' ? 0 : max(0, min(8760, $int('frecuencia_h'))),
                ], $tabla);
                @unlink($sub['ruta']);
                unset($_SESSION['td_subidas'][$tok]);
                $volver('datos', [], 'Conjunto «' . $nombre . '» creado con ' . number_format($tabla['n'], 0, ',', '.') . ' filas. Ya puede usarlo en el editor de páginas.');
                // no break
            case 'ds_editar':
                $ds = $dsDe($txt('slug', 80)) ?? throw new RuntimeException('Conjunto no encontrado.');
                $cfg = $ds['origen_cfg'];
                if ($ds['origen'] === 'excel') {
                    $cfg['hoja'] = $txt('hoja', 120);
                } elseif ($ds['origen'] === 'url') {
                    $u = $txt('url', 600);
                    if ($u !== '' && !preg_match('#^https://#i', $u)) {
                        throw new RuntimeException('La dirección debe empezar por https://');
                    }
                    $cfg['url'] = $u ?: ($cfg['url'] ?? '');
                }
                $nombre = $txt('nombre', 160) ?: $ds['nombre'];
                $pdo->prepare('UPDATE td_datasets SET nombre = ?, fuente = ?, frecuencia_h = ?, origen_cfg = ? WHERE slug = ?')
                    ->execute([$nombre, $txt('fuente', 400) ?: null, $ds['origen'] === 'excel' ? 0 : max(0, min(8760, $int('frecuencia_h'))), json_encode($cfg, JSON_UNESCAPED_UNICODE), $ds['slug']]);
                $volver('datos', [], 'Conjunto «' . $nombre . '» guardado.');
                // no break
            case 'ds_refrescar':
                $ds = $dsDe($txt('slug', 80)) ?? throw new RuntimeException('Conjunto no encontrado.');
                $err = td_refrescar($pdo, $ds);
                $volver('datos', [], $err === '' ? '«' . $ds['nombre'] . '» actualizado desde su origen.' : null, $err === '' ? null : 'No se pudo actualizar «' . $ds['nombre'] . '»: ' . $err);
                // no break
            case 'ds_borrar':
                $ds = $dsDe($txt('slug', 80)) ?? throw new RuntimeException('Conjunto no encontrado.');
                $usan = td_adm_paginas_que_usan($pdo, $ds['slug']);
                if ($usan) {
                    throw new RuntimeException('No se puede borrar: lo usan ' . count($usan) . ' página(s): ' . implode(', ', array_column($usan, 'titulo')) . '.');
                }
                $pdo->prepare('DELETE FROM td_datasets WHERE slug = ?')->execute([$ds['slug']]);
                $volver('datos', [], 'Conjunto «' . $ds['nombre'] . '» eliminado.');
                // no break
            case 'subida_cancelar':
                $tok = $txt('token', 40);
                if (isset($_SESSION['td_subidas'][$tok])) {
                    @unlink($_SESSION['td_subidas'][$tok]['ruta']);
                    unset($_SESSION['td_subidas'][$tok]);
                }
                $volver('datos');
                // no break
            default:
                $volver($tabPost, [], null, 'Acción no reconocida.');
        }
    } catch (Throwable $e) {
        $extra = [];
        if (in_array($acc, ['ds_crear'], true) && !empty($_POST['token'])) {
            $extra = ['nuevo' => (string) $_POST['token'], 'hoja' => (string) ($_POST['hoja'] ?? '')];
        }
        $volver($tabPost, $extra, null, $e->getMessage());
    }
}

// ---------------------------------------------------------------------------
// Datos para la vista
// ---------------------------------------------------------------------------
$flash = $_SESSION['td_flash'] ?? [];
unset($_SESSION['td_flash']);
$listo = $pdo && td_tablas_listas($pdo);
$est = $listo ? td_estructura($pdo, $obs, true) : null;
$datasets = $listo ? td_datasets($pdo, $obs) : [];
$uso = $listo ? td_adm_uso_conjuntos($pdo) : [];
$semilla = td_semilla_disponible($obs) !== null;
$nVisuales = [];
if ($est) {
    foreach ($est['categorias'] as $c) {
        foreach ($c['paginas'] as $p) {
            $st = $pdo->prepare('SELECT definicion FROM td_paginas WHERE id = ?');
            $st->execute([$p['id']]);
            $d = json_decode((string) $st->fetchColumn(), true) ?: [];
            $nVisuales[(int) $p['id']] = count((array) ($d['visuales'] ?? []));
        }
    }
}

// Paso 2 de un conjunto nuevo / elegir hoja al reemplazar.
$pendiente = null;
$pendienteErr = '';
$tokNuevo = (string) ($_GET['nuevo'] ?? $_GET['reemplazar'] ?? '');
if ($tokNuevo !== '' && isset($_SESSION['td_subidas'][$tokNuevo]) && is_file($_SESSION['td_subidas'][$tokNuevo]['ruta'])) {
    $tab = 'datos';
    $pendiente = $_SESSION['td_subidas'][$tokNuevo];
    try {
        $pendiente['hojas'] = td_adm_hojas($pendiente);
        if ($pendiente['modo'] === 'nuevo') {
            $hojaSel = (string) ($_GET['hoja'] ?? '');
            if (!in_array($hojaSel, $pendiente['hojas'], true)) {
                $hojaSel = $pendiente['hojas'][0];
            }
            $pendiente['hoja'] = $hojaSel;
            $muestra = td_adm_filas($pendiente, $pendiente['ext'] === 'xlsx' ? $hojaSel : null, 3000);
            $t = td_detectar_tabla($muestra);
            $pendiente['propuesta'] = td_proponer_columnas($t['encabezados'], $t['filas']);
            $pendiente['vista'] = array_slice($t['filas'], 0, 6);
            $pendiente['encabezados'] = $t['encabezados'];
        }
    } catch (Throwable $e) {
        $pendienteErr = $e->getMessage();
    }
}

$iconos = ['fa-chart-column', 'fa-chart-line', 'fa-chart-pie', 'fa-hand-holding-dollar', 'fa-sack-dollar', 'fa-plane-departure', 'fa-tractor', 'fa-cow', 'fa-house-chimney-user', 'fa-landmark', 'fa-industry', 'fa-gem', 'fa-oil-well', 'fa-bolt', 'fa-scale-balanced', 'fa-people-group', 'fa-person-dress', 'fa-graduation-cap', 'fa-heart-pulse', 'fa-shield-halved', 'fa-leaf', 'fa-droplet', 'fa-tree', 'fa-flask', 'fa-microchip', 'fa-map-location-dot', 'fa-briefcase', 'fa-coins', 'fa-handshake', 'fa-city'];
$origenes = ['excel' => ['Archivo', 'secondary', 'fa-file-excel'], 'url' => ['URL automática', 'info', 'fa-link'], 'etl' => ['Motor ETL', 'primary', 'fa-gears']];
$fechaCorta = static fn ($v) => $v ? date('d/m/Y H:i', (int) strtotime((string) $v)) : '—';
$o = $observatories[$obs];

require __DIR__ . '/includes/header.php';
?>
<style>
    .td-adm-cat { border-left: 4px solid var(--td-pri, #0f3557); }
    .td-adm-pag { border-top: 1px solid #eef1f5; }
    .td-adm-pag:hover { background: #f8fafc; }
    .td-adm-col td { vertical-align: middle; }
    .td-adm-col input[type=text] { min-width: 180px; }
    .td-adm-sens { background: #fff7e6; }
    .td-adm-vista { font-size: .78rem; max-height: 260px; overflow: auto; }
    .td-adm-vista td, .td-adm-vista th { white-space: nowrap; max-width: 220px; overflow: hidden; text-overflow: ellipsis; }
    .btn-xs { padding: .1rem .4rem; font-size: .75rem; }
</style>
<div style="--td-pri: <?= $h($o['color']) ?>">
<div class="d-flex flex-wrap align-items-center gap-2 mb-1">
    <h1 class="h3 mb-0 me-auto">Tableros de datos</h1>
    <form method="get" class="d-flex align-items-center gap-2">
        <input type="hidden" name="tab" value="<?= $h($tab) ?>">
        <label class="small text-muted" for="obs">Observatorio</label>
        <select id="obs" name="obs" class="form-select form-select-sm" onchange="this.form.submit()">
            <?php foreach ($observatories as $k => $x): ?>
                <option value="<?= $h($k) ?>" <?= $k === $obs ? 'selected' : '' ?>><?= $h($x['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php if ($est): ?>
        <a class="btn btn-sm btn-outline-primary" href="../tablero.php?obs=<?= $h($obs) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Ver tablero público</a>
    <?php endif; ?>
</div>
<p class="text-muted small mb-3">Tablero interactivo propio del portal (reemplaza a Power BI). Los datos se cargan una vez por conjunto y el navegador filtra y grafica al instante. <?= $puede ? '' : '<b>Su usuario tiene solo lectura.</b>' ?></p>

<?php if (!empty($flash['ok'])): ?><div class="alert alert-success py-2"><?= $h($flash['ok']) ?></div><?php endif; ?>
<?php if (!empty($flash['error'])): ?><div class="alert alert-danger py-2"><?= $h($flash['error']) ?></div><?php endif; ?>
<?php if (!empty($flash['detalle'])): ?>
    <div class="alert alert-light border small py-2"><ul class="mb-0 ps-3"><?php foreach ($flash['detalle'] as $d): ?><li><?= $h($d) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<?php if (!$listo): ?>
    <div class="alert alert-warning">Las tablas de tableros aún no existen. Aplique la migración <code>database/migrations/044_tableros_nativos.sql</code>.</div>
<?php elseif (!$est): ?>
    <div class="card border-0 shadow-sm"><div class="card-body p-4 text-center">
        <i class="fa-solid fa-chart-simple fa-2x text-muted mb-2"></i>
        <h2 class="h5"><?= $h($o['name']) ?> todavía no tiene tablero</h2>
        <p class="text-muted small">Puede empezar vacío o, si existe, instalar la plantilla preparada a partir de su Power BI.</p>
        <?php if ($puede): ?>
            <form method="post" class="d-inline">
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>">
                <?php if ($semilla): ?><button class="btn btn-primary me-2" name="accion" value="tablero_semilla"><i class="fa-solid fa-wand-magic-sparkles me-1"></i>Instalar plantilla</button><?php endif; ?>
                <button class="btn btn-outline-secondary" name="accion" value="tablero_crear"><i class="fa-solid fa-plus me-1"></i>Crear tablero vacío</button>
            </form>
        <?php endif; ?>
    </div></div>
<?php else: ?>

<ul class="nav nav-tabs mb-3">
    <?php foreach (['estructura' => ['Categorías y páginas', 'fa-sitemap'], 'datos' => ['Conjuntos de datos', 'fa-database'], 'ajustes' => ['Ajustes y publicación', 'fa-sliders']] as $k => [$t, $i]): ?>
        <li class="nav-item"><a class="nav-link <?= $tab === $k ? 'active' : '' ?>" href="<?= $h($url(['tab' => $k])) ?>"><i class="fa-solid <?= $i ?> me-1"></i><?= $t ?></a></li>
    <?php endforeach; ?>
</ul>

<?php if (!(int) $est['activo']): ?>
    <div class="alert alert-warning py-2 small"><i class="fa-solid fa-eye-slash me-1"></i>El tablero no está publicado: solo lo ve el equipo con sesión iniciada, en <a href="<?= $h('../tablero.php?obs=' . $obs) ?>" target="_blank" rel="noopener">su enlace</a>. Para el público no existe. Se publica en «Ajustes y publicación».</div>
<?php endif; ?>

<?php // =================================================================== ESTRUCTURA
if ($tab === 'estructura'): ?>
    <?php foreach ($est['categorias'] as $ci => $c): $cid = (int) $c['id']; ?>
        <div class="card border-0 shadow-sm mb-3 td-adm-cat">
            <div class="card-body pb-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <i class="fa-solid <?= $h($c['icono']) ?> text-secondary"></i>
                    <h2 class="h6 mb-0"><?= $h($c['nombre']) ?></h2>
                    <?php if (!(int) $c['activo']): ?><span class="badge text-bg-secondary">Oculta</span><?php endif; ?>
                    <span class="text-muted small"><?= count($c['paginas']) ?> página(s)</span>
                    <?php if ($puede): ?>
                    <div class="ms-auto d-flex gap-1">
                        <form method="post" class="d-inline"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $cid ?>">
                            <button class="btn btn-xs btn-outline-secondary" name="accion" value="cat_mover" onclick="this.form.dir.value=-1" title="Subir" <?= $ci === 0 ? 'disabled' : '' ?>><i class="fa-solid fa-arrow-up"></i></button>
                            <button class="btn btn-xs btn-outline-secondary" name="accion" value="cat_mover" onclick="this.form.dir.value=1" title="Bajar" <?= $ci === count($est['categorias']) - 1 ? 'disabled' : '' ?>><i class="fa-solid fa-arrow-down"></i></button>
                            <input type="hidden" name="dir" value="1">
                        </form>
                        <button class="btn btn-xs btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#cat-<?= $cid ?>"><i class="fa-solid fa-pen me-1"></i>Editar</button>
                        <?php if (!$c['paginas']): ?>
                            <form method="post" class="d-inline" onsubmit="return confirm('¿Eliminar la categoría «<?= $h(addslashes($c['nombre'])) ?>»?')"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $cid ?>">
                                <button class="btn btn-xs btn-outline-danger" name="accion" value="cat_borrar"><i class="fa-solid fa-trash"></i></button></form>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if ($puede): ?>
                <div class="collapse mt-2" id="cat-<?= $cid ?>">
                    <form method="post" class="row g-2 bg-light rounded p-2">
                        <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $cid ?>">
                        <div class="col-md-4"><label class="form-label small mb-0">Nombre</label><input class="form-control form-control-sm" name="nombre" value="<?= $h($c['nombre']) ?>" required maxlength="120"></div>
                        <div class="col-md-3"><label class="form-label small mb-0">Dirección (slug)</label><input class="form-control form-control-sm" name="slug" value="<?= $h($c['slug']) ?>" maxlength="80"></div>
                        <div class="col-md-3"><label class="form-label small mb-0">Ícono</label>
                            <select class="form-select form-select-sm" name="icono"><?php foreach (array_unique(array_merge([$c['icono']], $iconos)) as $ic): ?><option value="<?= $h($ic) ?>" <?= $ic === $c['icono'] ? 'selected' : '' ?>><?= $h($ic) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-2 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="activo" value="1" id="ca<?= $cid ?>" <?= (int) $c['activo'] ? 'checked' : '' ?>><label class="form-check-label small" for="ca<?= $cid ?>">Visible</label></div></div>
                        <div class="col-12"><label class="form-label small mb-0">Descripción (opcional)</label><input class="form-control form-control-sm" name="descripcion" value="<?= $h($c['descripcion']) ?>" maxlength="400"></div>
                        <div class="col-12"><button class="btn btn-sm btn-primary" name="accion" value="cat_guardar">Guardar categoría</button></div>
                    </form>
                </div>
                <?php endif; ?>
            </div>
            <div>
                <?php foreach ($c['paginas'] as $pi => $p): $pid = (int) $p['id']; ?>
                    <div class="td-adm-pag px-3 py-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="me-auto">
                                <a class="fw-semibold text-decoration-none" href="tablero-editor.php?pagina=<?= $pid ?>"><?= $h($p['titulo']) ?></a>
                                <?php if (!(int) $p['activo']): ?><span class="badge text-bg-warning ms-1">Oculta</span><?php endif; ?>
                                <div class="small text-muted"><?= (int) ($nVisuales[$pid] ?? 0) ?> visuales · /<?= $h($c['slug'] . '/' . $p['slug']) ?> · modificada <?= $h($fechaCorta($p['actualizado'])) ?></div>
                            </div>
                            <a class="btn btn-sm btn-primary" href="tablero-editor.php?pagina=<?= $pid ?>"><i class="fa-solid fa-pen-ruler me-1"></i>Diseñar</a>
                            <a class="btn btn-sm btn-outline-secondary" href="../tablero.php?obs=<?= $h($obs) ?>&amp;cat=<?= $h($c['slug']) ?>&amp;pag=<?= $h($p['slug']) ?>" target="_blank" rel="noopener" title="Ver en el portal"><i class="fa-solid fa-eye"></i></a>
                            <?php if ($puede): ?>
                                <form method="post" class="d-inline"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $pid ?>"><input type="hidden" name="dir" value="1">
                                    <button class="btn btn-sm btn-outline-secondary" name="accion" value="pag_mover" onclick="this.form.dir.value=-1" title="Subir" <?= $pi === 0 ? 'disabled' : '' ?>><i class="fa-solid fa-arrow-up"></i></button>
                                    <button class="btn btn-sm btn-outline-secondary" name="accion" value="pag_mover" onclick="this.form.dir.value=1" title="Bajar" <?= $pi === count($c['paginas']) - 1 ? 'disabled' : '' ?>><i class="fa-solid fa-arrow-down"></i></button>
                                </form>
                                <form method="post" class="d-inline"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $pid ?>"><input type="hidden" name="activo" value="<?= (int) $p['activo'] ? 0 : 1 ?>">
                                    <button class="btn btn-sm <?= (int) $p['activo'] ? 'btn-outline-warning' : 'btn-outline-success' ?>" name="accion" value="pag_activar" title="<?= (int) $p['activo'] ? 'Ocultar del portal' : 'Publicar en el portal' ?>"><i class="fa-solid <?= (int) $p['activo'] ? 'fa-eye-slash' : 'fa-globe' ?>"></i></button>
                                </form>
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-label="Más acciones"><i class="fa-solid fa-ellipsis"></i></button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button class="dropdown-item" data-bs-toggle="collapse" data-bs-target="#pag-<?= $pid ?>"><i class="fa-solid fa-gear me-2"></i>Título, descripción y categoría</button>
                                        <form method="post"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $pid ?>">
                                            <button class="dropdown-item" name="accion" value="pag_duplicar"><i class="fa-solid fa-copy me-2"></i>Duplicar</button></form>
                                        <form method="post" onsubmit="return confirm('¿Eliminar la página «<?= $h(addslashes($p['titulo'])) ?>» y su diseño? Los datos no se borran.')"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $pid ?>">
                                            <button class="dropdown-item text-danger" name="accion" value="pag_borrar"><i class="fa-solid fa-trash me-2"></i>Eliminar</button></form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($puede): ?>
                        <div class="collapse mt-2" id="pag-<?= $pid ?>">
                            <form method="post" class="row g-2 bg-light rounded p-2">
                                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="id" value="<?= $pid ?>">
                                <div class="col-md-5"><label class="form-label small mb-0">Título</label><input class="form-control form-control-sm" name="titulo" value="<?= $h($p['titulo']) ?>" required maxlength="160"></div>
                                <div class="col-md-3"><label class="form-label small mb-0">Dirección (slug)</label><input class="form-control form-control-sm" name="slug" value="<?= $h($p['slug']) ?>" maxlength="80"></div>
                                <div class="col-md-3"><label class="form-label small mb-0">Categoría</label>
                                    <select class="form-select form-select-sm" name="categoria_id"><?php foreach ($est['categorias'] as $c2): ?><option value="<?= (int) $c2['id'] ?>" <?= (int) $c2['id'] === $cid ? 'selected' : '' ?>><?= $h($c2['nombre']) ?></option><?php endforeach; ?></select></div>
                                <div class="col-md-1 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="activo" value="1" id="pa<?= $pid ?>" <?= (int) $p['activo'] ? 'checked' : '' ?>><label class="form-check-label small" for="pa<?= $pid ?>">Visible</label></div></div>
                                <div class="col-md-6"><label class="form-label small mb-0">Descripción (se ve bajo el título)</label><textarea class="form-control form-control-sm" name="descripcion" rows="2" maxlength="1000"><?= $h($p['descripcion']) ?></textarea></div>
                                <div class="col-md-6"><label class="form-label small mb-0">Nota de fuente</label><textarea class="form-control form-control-sm" name="nota_fuente" rows="2" maxlength="600"><?= $h($p['nota_fuente']) ?></textarea></div>
                                <div class="col-12"><button class="btn btn-sm btn-primary" name="accion" value="pag_guardar">Guardar</button></div>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if ($puede): ?>
                    <form method="post" class="px-3 py-2 td-adm-pag d-flex gap-2 align-items-center">
                        <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="categoria_id" value="<?= $cid ?>">
                        <input class="form-control form-control-sm" style="max-width: 360px" name="titulo" placeholder="Título de una página nueva" maxlength="160" required aria-label="Título de la página nueva en <?= $h($c['nombre']) ?>">
                        <button class="btn btn-sm btn-outline-primary" name="accion" value="pag_crear"><i class="fa-solid fa-plus me-1"></i>Crear y diseñar</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if ($puede): ?>
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h6"><i class="fa-solid fa-folder-plus me-1"></i>Nueva categoría</h2>
            <form method="post" class="row g-2 align-items-end">
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>">
                <div class="col-md-5"><label class="form-label small mb-0">Nombre</label><input class="form-control form-control-sm" name="nombre" required maxlength="120"></div>
                <div class="col-md-3"><label class="form-label small mb-0">Ícono</label><select class="form-select form-select-sm" name="icono"><?php foreach ($iconos as $ic): ?><option><?= $h($ic) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><button class="btn btn-sm btn-primary" name="accion" value="cat_guardar"><i class="fa-solid fa-plus me-1"></i>Agregar categoría</button></div>
            </form>
        </div></div>
    <?php endif; ?>

<?php // =================================================================== DATOS
elseif ($tab === 'datos'): ?>

    <?php if ($pendienteErr): ?>
        <div class="alert alert-danger"><?= $h($pendienteErr) ?></div>
    <?php elseif ($pendiente && $pendiente['modo'] === 'reemplazar'): ?>
        <div class="card border-primary shadow-sm mb-3"><div class="card-body">
            <h2 class="h6">¿Qué hoja de «<?= $h($pendiente['nombre']) ?>» tiene los datos?</h2>
            <form method="post" class="row g-2 align-items-end">
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos"><input type="hidden" name="token" value="<?= $h($tokNuevo) ?>">
                <div class="col-md-5"><select class="form-select form-select-sm" name="hoja"><?php foreach ($pendiente['hojas'] as $x): ?><option><?= $h($x) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="recordar" value="1" id="rec" checked><label class="form-check-label small" for="rec">Recordar esta hoja para el libro completo</label></div></div>
                <div class="col-md-3"><button class="btn btn-sm btn-primary" name="accion" value="ds_reemplazar_hoja">Importar</button>
                    <button class="btn btn-sm btn-link" name="accion" value="subida_cancelar" formnovalidate>Cancelar</button></div>
            </form>
        </div></div>
    <?php elseif ($pendiente && $pendiente['modo'] === 'nuevo'): ?>
        <div class="card border-primary shadow-sm mb-3"><div class="card-body">
            <h2 class="h5 mb-1">Nuevo conjunto de datos</h2>
            <p class="small text-muted">Origen: <b><?= $h($origenes[$pendiente['origen']][0]) ?></b> · <?= $h($pendiente['nombre']) ?>. Revise las columnas: el nombre visible es el que verá el público en filtros y tablas. <span class="td-adm-sens px-1">Las resaltadas</span> parecen datos personales y quedan desmarcadas.</p>
            <?php if (count($pendiente['hojas']) > 1): ?>
                <form method="get" class="d-flex gap-2 align-items-center mb-2">
                    <input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos"><input type="hidden" name="nuevo" value="<?= $h($tokNuevo) ?>">
                    <label class="small" for="hojaSel">Hoja</label>
                    <select id="hojaSel" class="form-select form-select-sm w-auto" name="hoja" onchange="this.form.submit()"><?php foreach ($pendiente['hojas'] as $x): ?><option <?= $x === $pendiente['hoja'] ? 'selected' : '' ?>><?= $h($x) ?></option><?php endforeach; ?></select>
                </form>
            <?php endif; ?>
            <div class="td-adm-vista border rounded mb-3"><table class="table table-sm table-striped mb-0">
                <thead><tr><?php foreach ($pendiente['encabezados'] as $e): ?><th><?= $h($e) ?></th><?php endforeach; ?></tr></thead>
                <tbody><?php foreach ($pendiente['vista'] as $f): ?><tr><?php foreach (array_keys($pendiente['encabezados']) as $i): ?><td><?= $h(is_scalar($f[$i] ?? null) ? $f[$i] : '') ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
            </table></div>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos">
                <input type="hidden" name="token" value="<?= $h($tokNuevo) ?>"><input type="hidden" name="hoja" value="<?= $h($pendiente['hoja']) ?>">
                <div class="row g-2 mb-3">
                    <div class="col-md-4"><label class="form-label small mb-0">Nombre del conjunto</label><input class="form-control form-control-sm" name="nombre" required maxlength="160" value="<?= $h($pendiente['ext'] === 'xlsx' ? $pendiente['hoja'] : pathinfo($pendiente['nombre'], PATHINFO_FILENAME)) ?>"></div>
                    <div class="col-md-5"><label class="form-label small mb-0">Fuente (entidad y operación estadística)</label><input class="form-control form-control-sm" name="fuente" maxlength="400" placeholder="DANE · Gran Encuesta Integrada de Hogares"></div>
                    <?php if ($pendiente['origen'] !== 'excel'): ?>
                        <div class="col-md-3"><label class="form-label small mb-0">Actualizar cada</label>
                            <select class="form-select form-select-sm" name="frecuencia_h"><option value="0">Solo manual</option><option value="24" selected>Día</option><option value="168">Semana</option><option value="720">Mes</option></select></div>
                    <?php endif; ?>
                </div>
                <div class="table-responsive"><table class="table table-sm td-adm-col">
                    <thead><tr><th>Usar</th><th>Columna en el archivo</th><th>Nombre visible</th><th>Tipo</th><th>Ejemplo</th></tr></thead>
                    <tbody>
                    <?php foreach ($pendiente['propuesta'] as $i => $c): ?>
                        <tr class="<?= $c['sensible'] ? 'td-adm-sens' : '' ?>">
                            <td><input class="form-check-input" type="checkbox" name="col[<?= $i ?>][incluir]" value="1" <?= $c['incluir'] ? 'checked' : '' ?> aria-label="Usar <?= $h($c['o']) ?>"></td>
                            <td class="small"><?= $h($c['o']) ?><?= $c['sensible'] ? ' <span class="badge text-bg-warning">posible dato personal</span>' : '' ?></td>
                            <td><input type="text" class="form-control form-control-sm" name="col[<?= $i ?>][n]" value="<?= $h($c['n']) ?>" maxlength="120"></td>
                            <td><select class="form-select form-select-sm" name="col[<?= $i ?>][t]">
                                <?php foreach (['texto' => 'Texto / categoría', 'numero' => 'Número', 'anio' => 'Año', 'fecha' => 'Fecha'] as $tv => $tl): ?><option value="<?= $tv ?>" <?= $c['t'] === $tv ? 'selected' : '' ?>><?= $tl ?></option><?php endforeach; ?>
                            </select></td>
                            <td class="small text-muted text-truncate" style="max-width: 220px"><?= $h($c['ejemplo']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
                <button class="btn btn-primary" name="accion" value="ds_crear"><i class="fa-solid fa-check me-1"></i>Crear conjunto</button>
                <button class="btn btn-link" name="accion" value="subida_cancelar" formnovalidate>Cancelar</button>
            </form>
        </div></div>
    <?php endif; ?>

    <?php if ($puede && !$pendiente): ?>
    <div class="row g-3 mb-3">
        <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h2 class="h6"><i class="fa-solid fa-file-excel text-success me-1"></i>Actualizar con el libro de Excel</h2>
            <p class="small text-muted mb-2">Suba el libro completo (por ejemplo, la «BASE DX»). Cada hoja reemplaza los datos del conjunto que tiene ese mismo nombre de hoja; las páginas se actualizan solas. Las columnas deben conservar sus encabezados.</p>
            <form method="post" enctype="multipart/form-data" class="d-flex gap-2">
                <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos">
                <input class="form-control form-control-sm" type="file" name="archivo" accept=".xlsx" required aria-label="Libro de Excel">
                <button class="btn btn-sm btn-success text-nowrap" name="accion" value="libro_subir" onclick="this.innerHTML='Procesando…'"><i class="fa-solid fa-upload me-1"></i>Subir</button>
            </form>
        </div></div></div>
        <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h2 class="h6"><i class="fa-solid fa-plus me-1"></i>Nuevo conjunto de datos</h2>
            <ul class="nav nav-pills nav-sm small mb-2" role="tablist">
                <li class="nav-item"><button class="nav-link active py-1" data-bs-toggle="pill" data-bs-target="#n-arch" type="button">Archivo</button></li>
                <li class="nav-item"><button class="nav-link py-1" data-bs-toggle="pill" data-bs-target="#n-url" type="button">URL / API</button></li>
                <li class="nav-item"><button class="nav-link py-1" data-bs-toggle="pill" data-bs-target="#n-etl" type="button">Motor ETL</button></li>
            </ul>
            <div class="tab-content">
                <form class="tab-pane fade show active" id="n-arch" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos">
                    <div class="d-flex gap-2"><input class="form-control form-control-sm" type="file" name="archivo" accept=".xlsx,.csv,.json" required aria-label="Archivo">
                        <button class="btn btn-sm btn-primary text-nowrap" name="accion" value="nuevo_archivo">Continuar</button></div>
                    <div class="form-text">Excel (.xlsx), CSV o JSON. En el siguiente paso elige hoja y columnas.</div>
                </form>
                <form class="tab-pane fade" id="n-url" method="post">
                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos">
                    <input class="form-control form-control-sm mb-2" type="url" name="url" placeholder="https://www.datos.gov.co/resource/xxxx-xxxx.json?$limit=50000" required pattern="https://.*">
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm w-auto" name="formato"><option value="">Detectar formato</option><option value="csv">CSV</option><option value="json">JSON</option></select>
                        <input class="form-control form-control-sm" name="ruta" placeholder="Ruta en el JSON (opcional, p. ej. data.items)">
                        <button class="btn btn-sm btn-primary text-nowrap" name="accion" value="nuevo_url">Probar</button>
                    </div>
                    <div class="form-text">Datos abiertos (Socrata/datos.gov.co), CSV publicados o APIs JSON. Se vuelve a descargar sola con la frecuencia que elija.</div>
                </form>
                <form class="tab-pane fade" id="n-etl" method="post">
                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos">
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" name="capa" required><?php foreach (td_adm_opciones_etl() as $op): ?><option value="<?= $h($op['fuente'] . '|' . $op['archivo']) ?>"><?= $h($op['titulo']) ?></option><?php endforeach; ?></select>
                        <button class="btn btn-sm btn-primary text-nowrap" name="accion" value="nuevo_etl">Continuar</button>
                    </div>
                    <div class="form-text">Capas que ya descarga el motor ETL (ANH, ANM, RUNAP, SGC). Cada elemento del mapa es una fila.</div>
                </form>
            </div>
        </div></div></div>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Conjunto</th><th>Origen</th><th class="text-end">Filas</th><th>Actualizado</th><th class="text-center">Páginas</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($datasets as $d): $og = $origenes[$d['origen']] ?? $origenes['excel']; $sid = 'ds-' . $h($d['slug']); ?>
                <tr>
                    <td><b><?= $h($d['nombre']) ?></b><div class="small text-muted"><code><?= $h($d['slug']) ?></code><?= !empty($d['origen_cfg']['hoja']) ? ' · hoja «' . $h($d['origen_cfg']['hoja']) . '»' . (!empty($d['origen_cfg']['libro']) ? ' de «' . $h($d['origen_cfg']['libro']) . '»' : '') : '' ?><?= !empty($d['origen_cfg']['agrupar']) ? ' · <span title="Al actualizarlo, las filas se agrupan y se suman las cifras">agrupado</span>' : '' ?><?= $d['fuente'] ? ' · ' . $h($d['fuente']) : '' ?></div>
                        <?php if ($d['ultimo_error']): ?><div class="small text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i><?= $h($d['ultimo_error']) ?></div><?php endif; ?></td>
                    <td><span class="badge text-bg-<?= $og[1] ?>"><i class="fa-solid <?= $og[2] ?> me-1"></i><?= $og[0] ?></span><?php if ((int) $d['frecuencia_h']): ?><div class="small text-muted">cada <?= (int) $d['frecuencia_h'] ?> h</div><?php endif; ?></td>
                    <td class="text-end"><?= number_format((int) $d['n_filas'], 0, ',', '.') ?></td>
                    <td class="small"><?= $h($fechaCorta($d['actualizado'])) ?></td>
                    <td class="text-center"><?= (int) ($uso[$d['slug']] ?? 0) ?></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-xs btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#<?= $sid ?>" title="Columnas y ajustes"><i class="fa-solid fa-table-columns"></i></button>
                        <a class="btn btn-xs btn-outline-secondary" href="tableros-api.php?accion=csv&amp;slug=<?= $h($d['slug']) ?>" title="Descargar CSV"><i class="fa-solid fa-download"></i></a>
                        <?php if ($puede): ?>
                            <?php if ($d['origen'] === 'excel'): ?>
                                <form method="post" enctype="multipart/form-data" class="d-inline">
                                    <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos"><input type="hidden" name="slug" value="<?= $h($d['slug']) ?>"><input type="hidden" name="accion" value="ds_reemplazar">
                                    <label class="btn btn-xs btn-outline-primary mb-0" title="Reemplazar datos con un archivo"><i class="fa-solid fa-upload"></i><input type="file" name="archivo" accept=".xlsx,.csv,.json" hidden onchange="this.form.submit()"></label>
                                </form>
                            <?php else: ?>
                                <form method="post" class="d-inline"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos"><input type="hidden" name="slug" value="<?= $h($d['slug']) ?>">
                                    <button class="btn btn-xs btn-outline-primary" name="accion" value="ds_refrescar" title="Descargar ahora"><i class="fa-solid fa-arrows-rotate"></i></button></form>
                            <?php endif; ?>
                            <?php if (!($uso[$d['slug']] ?? 0)): ?>
                                <form method="post" class="d-inline" onsubmit="return confirm('¿Eliminar el conjunto «<?= $h(addslashes($d['nombre'])) ?>»? No lo usa ninguna página.')"><input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos"><input type="hidden" name="slug" value="<?= $h($d['slug']) ?>">
                                    <button class="btn btn-xs btn-outline-danger" name="accion" value="ds_borrar" title="Eliminar"><i class="fa-solid fa-trash"></i></button></form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr class="collapse" id="<?= $sid ?>"><td colspan="6" class="bg-light">
                    <div class="row g-3 p-2">
                        <div class="col-lg-5">
                            <div class="small fw-semibold mb-1">Columnas (<?= count($d['columnas']) ?>)</div>
                            <div class="d-flex flex-wrap gap-1"><?php foreach ($d['columnas'] as $c): ?><span class="badge text-bg-light border" title="<?= $h(($c['o'] ?? $c['n']) . ' · ' . ($c['t'] ?? 'texto')) ?>"><?= $h($c['n']) ?> <span class="text-muted"><?= $h(['texto' => 'abc', 'numero' => '123', 'anio' => 'año', 'fecha' => 'fecha'][$c['t'] ?? 'texto'] ?? '') ?></span></span><?php endforeach; ?></div>
                        </div>
                        <?php if ($puede): ?>
                        <form method="post" class="col-lg-7 row g-2">
                            <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="datos"><input type="hidden" name="slug" value="<?= $h($d['slug']) ?>">
                            <div class="col-md-6"><label class="form-label small mb-0">Nombre</label><input class="form-control form-control-sm" name="nombre" value="<?= $h($d['nombre']) ?>" maxlength="160"></div>
                            <div class="col-md-6"><label class="form-label small mb-0">Fuente</label><input class="form-control form-control-sm" name="fuente" value="<?= $h($d['fuente']) ?>" maxlength="400"></div>
                            <?php if ($d['origen'] === 'excel'): ?>
                                <div class="col-md-6"><label class="form-label small mb-0">Hoja del libro de Excel</label><input class="form-control form-control-sm" name="hoja" value="<?= $h($d['origen_cfg']['hoja'] ?? '') ?>" maxlength="120"></div>
                            <?php else: ?>
                                <?php if ($d['origen'] === 'url'): ?><div class="col-md-8"><label class="form-label small mb-0">URL</label><input class="form-control form-control-sm" type="url" name="url" value="<?= $h($d['origen_cfg']['url'] ?? '') ?>"></div><?php endif; ?>
                                <div class="col-md-4"><label class="form-label small mb-0">Actualizar cada (horas, 0 = manual)</label><input class="form-control form-control-sm" type="number" min="0" max="8760" name="frecuencia_h" value="<?= (int) $d['frecuencia_h'] ?>"></div>
                            <?php endif; ?>
                            <div class="col-12"><button class="btn btn-sm btn-primary" name="accion" value="ds_editar">Guardar</button></div>
                        </form>
                        <?php endif; ?>
                    </div>
                </td></tr>
            <?php endforeach; ?>
            <?php if (!$datasets): ?><tr><td colspan="6" class="text-center text-muted py-4">Aún no hay conjuntos de datos.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div></div>

<?php // =================================================================== AJUSTES
else: ?>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="post" class="row g-3">
            <input type="hidden" name="csrf" value="<?= $h($csrf) ?>"><input type="hidden" name="obs" value="<?= $h($obs) ?>"><input type="hidden" name="tab" value="ajustes">
            <div class="col-md-8"><label class="form-label">Título del tablero</label><input class="form-control" name="titulo" value="<?= $h($est['titulo']) ?>" required maxlength="160" <?= $puede ? '' : 'disabled' ?>></div>
            <div class="col-12"><label class="form-label">Descripción (aparece en la portada del tablero)</label><textarea class="form-control" name="descripcion" rows="2" maxlength="1000" <?= $puede ? '' : 'disabled' ?>><?= $h($est['descripcion']) ?></textarea></div>
            <div class="col-md-6">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="activo" value="1" id="aj-act" <?= (int) $est['activo'] ? 'checked' : '' ?> <?= $puede ? '' : 'disabled' ?>>
                    <label class="form-check-label" for="aj-act"><b>Publicado</b><br><span class="small text-muted">Visible en <code>tablero.php?obs=<?= $h($obs) ?></code>. Si se apaga, el enlace solo funciona para quien tenga sesión iniciada en el CMS (vista del equipo); para el público no existe y la API no entrega sus datos.</span></label></div>
            </div>
            <div class="col-md-6">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="en_micrositio" value="1" id="aj-mic" <?= (int) $est['en_micrositio'] ? 'checked' : '' ?> <?= $puede ? '' : 'disabled' ?>>
                    <label class="form-check-label" for="aj-mic"><b>Reemplazar el Power BI del micrositio</b><br><span class="small text-muted">La pestaña «Tablero de datos» de <?= $h($o['name']) ?> mostrará las categorías de este tablero en lugar del Power BI incrustado.</span></label></div>
            </div>
            <?php if ($puede): ?><div class="col-12"><button class="btn btn-primary" name="accion" value="tablero_guardar">Guardar ajustes</button></div><?php endif; ?>
        </form>
    </div></div>
<?php endif; ?>
<?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
