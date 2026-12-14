<?php
/**
 * Funciones del CMS para administrar los tableros de datos nativos.
 * (La lectura pública vive en lib/tableros.php.)
 */

require_once __DIR__ . '/tableros.php';

const TD_ADM_TIPOS_ARCHIVO = ['xlsx', 'csv', 'json'];
const TD_ADM_MAX_SUBIDA = 40 * 1024 * 1024;

// ---------------------------------------------------------------------------
// Archivos subidos o descargados que esperan el paso de «elegir columnas»
// ---------------------------------------------------------------------------

function td_adm_dir_temporal(): string
{
    $d = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'td_cms';
    if (!is_dir($d)) {
        @mkdir($d, 0700, true);
    }
    // Limpieza: lo que lleve más de 6 horas.
    foreach (glob($d . DIRECTORY_SEPARATOR . 'td_*') ?: [] as $f) {
        if (is_file($f) && filemtime($f) < time() - 6 * 3600) {
            @unlink($f);
        }
    }

    return $d;
}

/**
 * Guarda un archivo subido (campo $_FILES[...]) y devuelve su ficha.
 *
 * @throws RuntimeException
 */
function td_adm_recibir_subida(array $f): array
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException(match ((int) ($f['error'] ?? 4)) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'El archivo supera el tamaño permitido por el servidor.',
            UPLOAD_ERR_NO_FILE => 'No se eligió ningún archivo.',
            default => 'No se pudo recibir el archivo.',
        });
    }
    if ((int) $f['size'] > TD_ADM_MAX_SUBIDA) {
        throw new RuntimeException('El archivo supera 40 MB.');
    }
    $ext = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, TD_ADM_TIPOS_ARCHIVO, true)) {
        throw new RuntimeException('Formato no admitido. Use Excel (.xlsx), CSV o JSON. Los .xls antiguos deben guardarse como .xlsx.');
    }
    $token = bin2hex(random_bytes(12));
    $ruta = td_adm_dir_temporal() . DIRECTORY_SEPARATOR . 'td_' . $token . '.' . $ext;
    if (!move_uploaded_file((string) $f['tmp_name'], $ruta)) {
        throw new RuntimeException('No se pudo guardar el archivo temporal.');
    }

    return ['token' => $token, 'ruta' => $ruta, 'ext' => $ext, 'nombre' => (string) $f['name']];
}

/** Guarda filas ya obtenidas (URL o ETL) para el paso de columnas. */
function td_adm_guardar_filas(array $filas, string $nombre): array
{
    $token = bin2hex(random_bytes(12));
    $ruta = td_adm_dir_temporal() . DIRECTORY_SEPARATOR . 'td_' . $token . '.filas.gz';
    file_put_contents($ruta, gzencode(json_encode($filas, JSON_UNESCAPED_UNICODE), 6));

    return ['token' => $token, 'ruta' => $ruta, 'ext' => 'filas', 'nombre' => $nombre];
}

/** Hojas de un archivo temporal (CSV/JSON/filas tienen una sola). */
function td_adm_hojas(array $sub): array
{
    if ($sub['ext'] !== 'xlsx') {
        return ['Datos'];
    }
    $zip = new ZipArchive();
    if ($zip->open($sub['ruta']) !== true) {
        throw new RuntimeException('No se pudo abrir el Excel.');
    }
    $h = array_keys(td_xlsx_indice($zip));
    $zip->close();

    return $h;
}

/** Filas crudas de una hoja del archivo temporal. */
function td_adm_filas(array $sub, ?string $hoja, int $maxFilas = 0): array
{
    switch ($sub['ext']) {
        case 'xlsx':
            $l = td_xlsx_leer($sub['ruta'], $hoja !== null ? [$hoja] : null, $maxFilas);
            $filas = $hoja !== null ? ($l[$hoja] ?? []) : (reset($l) ?: []);
            break;
        case 'csv':
            $filas = td_csv_filas((string) file_get_contents($sub['ruta']));
            break;
        case 'json':
            $d = json_decode((string) file_get_contents($sub['ruta']), true);
            if (!is_array($d)) {
                throw new RuntimeException('El archivo no es JSON válido.');
            }
            if (isset($d['features'])) {
                $d = array_map(fn ($f) => $f['properties'] ?? [], (array) $d['features']);
            } elseif (isset($d['data']) && is_array($d['data'])) {
                $d = $d['data'];
            }
            $filas = td_objetos_a_filas(array_values($d));
            break;
        case 'filas':
            $filas = json_decode((string) gzdecode((string) file_get_contents($sub['ruta'])), true) ?: [];
            break;
        default:
            throw new RuntimeException('Archivo temporal no reconocido.');
    }
    if ($maxFilas > 0 && count($filas) > $maxFilas) {
        $filas = array_slice($filas, 0, $maxFilas);
    }

    return $filas;
}

// ---------------------------------------------------------------------------
// Importación
// ---------------------------------------------------------------------------

/**
 * Sube un libro completo: cada hoja cuyo nombre coincida con la hoja de
 * origen de un conjunto del observatorio reemplaza los datos de ese conjunto.
 * Devuelve ['actualizados' => [[slug, nombre, filas]], 'errores' => [[hoja, msg]], 'sin_conjunto' => [hojas]].
 */
function td_adm_importar_libro(PDO $pdo, string $observatorio, array $sub): array
{
    $porHoja = [];
    foreach (td_datasets($pdo, $observatorio) as $ds) {
        if ($ds['origen'] === 'excel' && !empty($ds['origen_cfg']['hoja'])) {
            $porHoja[td_clave((string) $ds['origen_cfg']['hoja'])][] = $ds;
        }
    }
    $res = ['actualizados' => [], 'errores' => [], 'sin_conjunto' => []];
    $claveLibro = td_clave(pathinfo((string) ($sub['nombre'] ?? ''), PATHINFO_FILENAME));
    foreach (td_adm_hojas($sub) as $hoja) {
        $lista = $porHoja[td_clave($hoja)] ?? [];
        if (!$lista) {
            $res['sin_conjunto'][] = $hoja;
            continue;
        }
        // La misma hoja puede existir en varios libros (p. ej. «Intento Suicidios»
        // en Salud, Violencia y Juventud): se prefieren los conjuntos que vienen
        // de un libro con el mismo nombre; si no hay forma de saberlo se intenta
        // con todos y solo se reportan errores si ninguno encaja.
        $dudoso = false;
        if (count($lista) > 1) {
            $mismoLibro = array_values(array_filter($lista, function ($ds) use ($claveLibro) {
                $l = td_clave(pathinfo((string) ($ds['origen_cfg']['libro'] ?? ''), PATHINFO_FILENAME));

                return $l !== '' && $claveLibro !== '' && (str_contains($claveLibro, $l) || str_contains($l, $claveLibro));
            }));
            $dudoso = $mismoLibro === [];
            $lista = $mismoLibro ?: $lista;
        }
        $omitidos = [];
        foreach ($lista as $ds) {
            try {
                $n = td_adm_importar($pdo, $ds, $sub, $hoja);
                $res['actualizados'][] = [$ds['slug'], $ds['nombre'], $n];
            } catch (Throwable $e) {
                if ($dudoso) {
                    $omitidos[] = [$hoja . ' → ' . $ds['nombre'], $e->getMessage()];
                    continue;
                }
                td_dataset_error($pdo, $ds['slug'], $e->getMessage());
                $res['errores'][] = [$hoja . ' → ' . $ds['nombre'], $e->getMessage()];
            }
        }
        if ($dudoso && count($omitidos) === count($lista)) {
            array_push($res['errores'], ...$omitidos);
        }
    }
    td_xlsx_libro(null);

    return $res;
}

/**
 * Actualiza un conjunto con una hoja del archivo subido. Los .xlsx se leen por
 * bloques y se les aplican filtrar/agrupar del conjunto. Devuelve las filas.
 *
 * @throws RuntimeException
 */
function td_adm_importar(PDO $pdo, array $ds, array $sub, ?string $hoja): int
{
    if ($sub['ext'] !== 'xlsx') {
        return td_importar_filas($pdo, $ds, td_adm_filas($sub, null));
    }
    $hoja ??= td_adm_hojas($sub)[0];
    $tabla = td_xlsx_tabla($sub['ruta'], $hoja, $ds['columnas'], (array) ($ds['origen_cfg'] ?? []));
    td_dataset_guardar($pdo, $ds, $tabla);

    return $tabla['n'];
}

/** Slug libre para un conjunto nuevo. */
function td_adm_slug_conjunto(PDO $pdo, string $base): string
{
    $base = substr(str_replace('-', '_', td_slug($base)), 0, 60) ?: 'conjunto';
    $s = $base;
    $i = 2;
    while (td_dataset($pdo, $s)) {
        $s = $base . '_' . $i++;
    }

    return $s;
}

/** Páginas (título · categoría) cuyos visuales usan un conjunto. */
function td_adm_paginas_que_usan(PDO $pdo, string $slug): array
{
    $out = [];
    $rows = $pdo->query('SELECT p.id, p.titulo, p.definicion, c.nombre AS categoria, t.observatorio FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $d = json_decode((string) $r['definicion'], true) ?: [];
        foreach ((array) ($d['visuales'] ?? []) as $v) {
            if (($v['ds'] ?? '') === $slug) {
                $out[] = $r;
                break;
            }
        }
    }

    return $out;
}

/** Cuántas páginas usan cada conjunto: [slug => n]. */
function td_adm_uso_conjuntos(PDO $pdo): array
{
    $uso = [];
    foreach ($pdo->query('SELECT definicion FROM td_paginas')->fetchAll(PDO::FETCH_COLUMN) as $def) {
        $d = json_decode((string) $def, true) ?: [];
        $vistos = [];
        foreach ((array) ($d['visuales'] ?? []) as $v) {
            $s = (string) ($v['ds'] ?? '');
            if ($s !== '' && !isset($vistos[$s])) {
                $vistos[$s] = true;
                $uso[$s] = ($uso[$s] ?? 0) + 1;
            }
        }
    }

    return $uso;
}

/** Capas del motor ETL que pueden alimentar un conjunto: [['fuente','archivo','titulo']]. */
function td_adm_opciones_etl(): array
{
    require_once __DIR__ . '/etl.php';
    $out = [];
    foreach (etl_fuentes_codigo() as $clave => $f) {
        foreach ((array) ($f['capas'] ?? []) as $capa => $c) {
            $archivo = $capa . '.geojson';
            if (etl_archivo($clave, $archivo) !== null) {
                $out[] = ['fuente' => $clave, 'archivo' => $archivo, 'titulo' => ($f['nombre'] ?? $clave) . ' · ' . ($c['titulo'] ?? $capa)];
            }
        }
    }

    return $out;
}

// ---------------------------------------------------------------------------
// Orden de categorías y páginas
// ---------------------------------------------------------------------------

/** Sube o baja un elemento dentro de su grupo y renumera (10, 20, 30...). */
function td_adm_mover(PDO $pdo, string $tabla, string $grupoCol, int $id, int $dir): void
{
    if (!in_array($tabla, ['td_categorias', 'td_paginas'], true) || !in_array($grupoCol, ['tablero_id', 'categoria_id'], true)) {
        return;
    }
    $st = $pdo->prepare("SELECT $grupoCol FROM $tabla WHERE id = ?");
    $st->execute([$id]);
    $grupo = $st->fetchColumn();
    if ($grupo === false) {
        return;
    }
    $st = $pdo->prepare("SELECT id FROM $tabla WHERE $grupoCol = ? ORDER BY orden, id");
    $st->execute([$grupo]);
    $ids = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    $i = array_search($id, $ids, true);
    $j = $i + ($dir < 0 ? -1 : 1);
    if ($i === false || $j < 0 || $j >= count($ids)) {
        return;
    }
    [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
    $up = $pdo->prepare("UPDATE $tabla SET orden = ? WHERE id = ?");
    foreach ($ids as $k => $x) {
        $up->execute([($k + 1) * 10, $x]);
    }
}

function td_adm_siguiente_orden(PDO $pdo, string $tabla, string $grupoCol, int $grupo): int
{
    if (!in_array($tabla, ['td_categorias', 'td_paginas'], true) || !in_array($grupoCol, ['tablero_id', 'categoria_id'], true)) {
        return 10;
    }
    $st = $pdo->prepare("SELECT COALESCE(MAX(orden), 0) + 10 FROM $tabla WHERE $grupoCol = ?");
    $st->execute([$grupo]);

    return (int) $st->fetchColumn();
}

/** Slug único dentro del grupo. */
function td_adm_slug_libre(PDO $pdo, string $tabla, string $grupoCol, int $grupo, string $base, int $excluirId = 0): string
{
    if (!in_array($tabla, ['td_categorias', 'td_paginas'], true) || !in_array($grupoCol, ['tablero_id', 'categoria_id'], true)) {
        return td_slug($base);
    }
    $base = substr(td_slug($base), 0, 70);
    $s = $base;
    $i = 2;
    $st = $pdo->prepare("SELECT COUNT(*) FROM $tabla WHERE $grupoCol = ? AND slug = ? AND id <> ?");
    while (true) {
        $st->execute([$grupo, $s, $excluirId]);
        if (!(int) $st->fetchColumn()) {
            return $s;
        }
        $s = $base . '-' . $i++;
    }
}

// ---------------------------------------------------------------------------
// Validación de la definición de una página (lo que guarda el editor)
// ---------------------------------------------------------------------------

const TD_TIPOS_VISUAL = ['kpi', 'columnas', 'barras', 'lineas', 'area', 'torta', 'dona', 'treemap', 'mapa', 'tabla', 'matriz', 'texto'];
const TD_AGREGACIONES = ['suma', 'promedio', 'conteo', 'distintos', 'min', 'max', 'razon', 'suma_por'];

/**
 * Limpia la definición enviada por el editor: solo claves conocidas, tipos
 * correctos y textos acotados. Devuelve [definicion, avisos[]].
 */
function td_adm_limpiar_definicion(array $d, array $columnasPorDs): array
{
    $avisos = [];
    $txt = static fn ($v, int $max = 300) => mb_substr(trim((string) $v), 0, $max);
    $col = static fn ($v) => mb_substr(trim((string) $v), 0, 120);
    $out = ['filtros' => [], 'visuales' => []];

    foreach (array_slice((array) ($d['filtros'] ?? []), 0, 12) as $f) {
        if (!is_array($f) || trim((string) ($f['col'] ?? '')) === '') {
            continue;
        }
        $x = ['col' => $col($f['col'])];
        if (!empty($f['etiqueta'])) {
            $x['etiqueta'] = $txt($f['etiqueta'], 80);
        }
        if (($f['tipo'] ?? '') === 'botones') {
            $x['tipo'] = 'botones';
        }
        if (isset($f['multiple']) && $f['multiple'] === false) {
            $x['multiple'] = false;
        }
        if (isset($f['defecto']) && $f['defecto'] !== '' && $f['defecto'] !== null) {
            $x['defecto'] = is_array($f['defecto']) ? array_map(fn ($v) => $txt($v, 200), array_slice($f['defecto'], 0, 50)) : $txt($f['defecto'], 200);
        }
        $existe = false;
        foreach ($columnasPorDs as $cols) {
            if (in_array($x['col'], $cols, true)) {
                $existe = true;
                break;
            }
        }
        if (!$existe) {
            $avisos[] = 'El filtro «' . $x['col'] . '» no corresponde a ninguna columna de los conjuntos usados.';
        }
        $out['filtros'][] = $x;
    }

    $ids = [];
    foreach (array_slice((array) ($d['visuales'] ?? []), 0, 60) as $i => $v) {
        if (!is_array($v)) {
            continue;
        }
        $tipo = (string) ($v['tipo'] ?? '');
        if (!in_array($tipo, TD_TIPOS_VISUAL, true)) {
            $avisos[] = 'Se omitió un visual de tipo desconocido.';
            continue;
        }
        $x = ['tipo' => $tipo];
        $id = preg_replace('/[^a-z0-9_-]/i', '', (string) ($v['id'] ?? '')) ?: 'v' . ($i + 1);
        while (isset($ids[$id])) {
            $id .= 'b';
        }
        $ids[$id] = true;
        $x['id'] = $id;
        foreach (['titulo' => 160, 'subtitulo' => 200, 'nota' => 400, 'icono' => 40] as $k => $max) {
            if (isset($v[$k]) && trim((string) $v[$k]) !== '') {
                $x[$k] = $txt($v[$k], $max);
            }
        }
        if ($tipo === 'texto') {
            $x['texto'] = $txt($v['texto'] ?? '', 4000);
        } else {
            $ds = (string) ($v['ds'] ?? '');
            if (!isset($columnasPorDs[$ds])) {
                $avisos[] = 'El visual «' . ($x['titulo'] ?? $id) . '» no tiene un conjunto de datos válido.';
            }
            $x['ds'] = $ds;
            $cols = $columnasPorDs[$ds] ?? [];
            foreach (['x', 'serie', 'dividir', 'unidad_col', 'orden_col', 'ultimo', 'comparar', 'filas', 'columnas_pivot', 'resaltar_filtro'] as $k) {
                if (isset($v[$k]) && trim((string) $v[$k]) !== '') {
                    $x[$k] = $col($v[$k]);
                    if ($k !== 'resaltar_filtro' && $cols && !in_array($x[$k], $cols, true)) {
                        $avisos[] = 'En «' . ($x['titulo'] ?? $id) . '», la columna «' . $x[$k] . '» no existe en el conjunto.';
                    }
                }
            }
            if (!empty($v['columnas']) && is_array($v['columnas'])) {
                $x['columnas'] = array_values(array_map($col, array_slice($v['columnas'], 0, 20)));
            }
            $medidas = [];
            foreach (array_slice((array) ($v['medidas'] ?? []), 0, 12) as $m) {
                if (!is_array($m)) {
                    continue;
                }
                $agg = in_array($m['agg'] ?? '', TD_AGREGACIONES, true) ? $m['agg'] : 'suma';
                $y = ['agg' => $agg];
                if (!empty($m['col'])) {
                    $y['col'] = $col($m['col']);
                    if ($cols && !in_array($y['col'], $cols, true)) {
                        $avisos[] = 'En «' . ($x['titulo'] ?? $id) . '», la medida usa «' . $y['col'] . '», que no existe.';
                    }
                } elseif (!in_array($agg, ['conteo'], true)) {
                    $avisos[] = 'En «' . ($x['titulo'] ?? $id) . '» hay una medida sin columna.';
                }
                foreach (['nombre' => 80, 'div' => 120] as $k => $max) {
                    if (!empty($m[$k])) {
                        $y[$k] = $txt($m[$k], $max);
                    }
                }
                if (!empty($m['por']) && is_array($m['por'])) {
                    $y['por'] = array_values(array_map($col, array_slice($m['por'], 0, 6)));
                }
                if (!empty($m['promediar'])) {
                    $y['promediar'] = true;
                }
                if (isset($m['factor']) && is_numeric($m['factor']) && (float) $m['factor'] != 1.0) {
                    $y['factor'] = (float) $m['factor'];
                }
                $medidas[] = $y;
            }
            if ($medidas) {
                $x['medidas'] = $medidas;
            } elseif ($tipo !== 'tabla') {
                $avisos[] = 'El visual «' . ($x['titulo'] ?? $id) . '» no tiene medidas.';
            }
            $fijos = [];
            foreach (array_slice((array) ($v['fijos'] ?? []), 0, 10) as $f) {
                if (!is_array($f) || empty($f['col'])) {
                    continue;
                }
                $y = ['col' => $col($f['col'])];
                foreach (['val', 'excluir'] as $k) {
                    if (!empty($f[$k])) {
                        $y[$k] = array_values(array_map(fn ($s) => $txt($s, 200), array_slice((array) $f[$k], 0, 100)));
                    }
                }
                if (isset($y['val']) || isset($y['excluir'])) {
                    $fijos[] = $y;
                }
            }
            if ($fijos) {
                $x['fijos'] = $fijos;
            }
            if (!empty($v['ignorar']) && is_array($v['ignorar'])) {
                $x['ignorar'] = array_values(array_map($col, array_slice($v['ignorar'], 0, 12)));
            }
            if (isset($v['orden']) && in_array($v['orden'], ['x', 'desc', 'asc'], true)) {
                $x['orden'] = $v['orden'];
            }
            foreach (['top' => 200, 'top_series' => 30] as $k => $max) {
                if (isset($v[$k]) && (int) $v[$k] > 0) {
                    $x[$k] = min($max, (int) $v[$k]);
                }
            }
            if (isset($v['resaltar']) && trim((string) $v['resaltar']) !== '') {
                $x['resaltar'] = $txt($v['resaltar'], 200);
            }
            if (!empty($v['apilar'])) {
                $x['apilar'] = true;
            }
            if (isset($v['mejor']) && in_array($v['mejor'], ['mayor', 'menor'], true)) {
                $x['mejor'] = $v['mejor'];
            }
            if (isset($v['signo']) && $v['signo'] === true) {
                $x['signo'] = true;
            }
            if (array_key_exists('etiquetas', $v) && is_bool($v['etiquetas'])) {
                $x['etiquetas'] = $v['etiquetas'];
            }
            if (!empty($v['formato']) && is_array($v['formato'])) {
                $fm = [];
                if (isset($v['formato']['dec']) && $v['formato']['dec'] !== '' && $v['formato']['dec'] !== 'auto') {
                    $fm['dec'] = max(0, min(4, (int) $v['formato']['dec']));
                }
                foreach (['pre' => 8, 'suf' => 16] as $k => $max) {
                    if (isset($v['formato'][$k]) && (string) $v['formato'][$k] !== '') {
                        $fm[$k] = mb_substr((string) $v['formato'][$k], 0, $max);
                    }
                }
                if (!empty($v['formato']['compacto'])) {
                    $fm['compacto'] = true;
                }
                if ($fm) {
                    $x['formato'] = $fm;
                }
            }
        }
        $x['ancho'] = max(2, min(12, (int) ($v['ancho'] ?? 6)));
        $x['alto'] = in_array($v['alto'] ?? 'm', ['s', 'm', 'l', 'xl'], true) ? ($v['alto'] ?? 'm') : 'm';
        $out['visuales'][] = $x;
    }

    return [$out, array_values(array_unique($avisos))];
}
