<?php
/**
 * Genera la semilla de un tablero nativo a partir de su definición
 * (scripts/tableros/<obs>.php) y del libro de Excel con los datos.
 *
 *   php scripts/tableros_semilla.php --obs=economico --excel="database/seeds/BASE DX OBS ECONÓMICO.xlsx"
 *   php scripts/tableros_semilla.php --obs=economico --excel=... --instalar      (además reinstala en la BD local)
 *
 * Escribe website/data/tableros/semilla/<obs>.json.php (estructura) y
 * website/data/tableros/semilla/datasets/<slug>.json.gz.php (datos por columnas),
 * con una guarda PHP al inicio para que no se puedan descargar por URL.
 * En producción la semilla se instala sola la primera vez que se abre el
 * tablero; desde entonces se administra en el CMS.
 */

if (PHP_SAPI !== 'cli') {
    exit(1);
}
ini_set('memory_limit', '1024M');
$raiz = dirname(__DIR__);
require_once $raiz . '/website/lib/tableros.php';

$opts = getopt('', ['obs:', 'excel:', 'instalar']);
$obs = preg_replace('/[^a-z0-9_-]/', '', (string) ($opts['obs'] ?? ''));
$excel = (string) ($opts['excel'] ?? '');
if ($obs === '' || !is_file(__DIR__ . "/tableros/$obs.php") || ($excel !== '' && !is_file($excel))) {
    fwrite(STDERR, "Uso: php scripts/tableros_semilla.php --obs=economico [--excel=ruta.xlsx] [--instalar]\n");
    exit(1);
}
$def = require __DIR__ . "/tableros/$obs.php";

/*
 * Cada conjunto toma su hoja del libro indicado en 'excel' (ruta relativa a la
 * raíz del repositorio), del 'excel' general de la definición o del --excel.
 * Opciones de preparación para hojas grandes (quedan en origen_cfg y se
 * vuelven a aplicar cuando el CMS actualiza el conjunto):
 *   'filtrar' => ['Columna' => ['valor', ...]]
 *   'agrupar' => true | ['Columna a sumar', ...]
 * Un conjunto con 'url' (CSV o JSON, p. ej. una consulta SoQL de datos.gov.co) no lee
 * Excel: se descarga ahora y queda con origen 'url' y su 'frecuencia_h', para que el
 * cron (td_refrescar_vencidos) lo vuelva a pedir solo. 'formato' y 'ruta' son opcionales.
 */
$rutaLibro = function (array $ds) use ($def, $excel, $raiz): string {
    $r = $ds['excel'] ?? $def['excel'] ?? $excel;
    if ($r !== '' && !is_file($r) && is_file($raiz . '/' . $r)) {
        $r = $raiz . '/' . $r;
    }
    if ($r === '' || !is_file($r)) {
        fwrite(STDERR, "No se encuentra el Excel del conjunto {$ds['slug']} (" . ($r ?: 'sin indicar') . ").\n");
        exit(1);
    }

    return $r;
};

$dirDs = TD_SEMILLA_DIR . '/datasets';
if (!is_dir($dirDs)) {
    mkdir($dirDs, 0775, true);
}
$semilla = ['tablero' => $def['tablero'], 'datasets' => [], 'categorias' => $def['categorias']];
$ahora = date('Y-m-d H:i:s');
$total = 0;
$fallos = 0;
$t0 = microtime(true);
echo 'Leyendo ' . count($def['datasets']) . " conjuntos…\n";
foreach ($def['datasets'] as $ds) {
    // Conjunto compartido con otro tablero: se toma su ficha y no se regeneran los datos.
    if (!empty($ds['reusar'])) {
        $otra = json_decode((string) td_semilla_leer(TD_SEMILLA_DIR . '/' . $ds['reusar'] . '.json'), true);
        $ficha = current(array_filter($otra['datasets'] ?? [], static fn ($x) => $x['slug'] === $ds['slug']));
        if (!$ficha) {
            fwrite(STDERR, "  ! {$ds['slug']}: no está en la semilla de {$ds['reusar']}.\n");
            $fallos++;
            continue;
        }
        $semilla['datasets'][] = $ficha;
        printf("  %-34s compartido con %s\n", $ds['slug'], $ds['reusar']);
        continue;
    }
    $url = isset($ds['url']) ? array_filter(['url' => $ds['url'], 'formato' => $ds['formato'] ?? null, 'ruta' => $ds['ruta'] ?? null]) : null;
    $libro = $url ? '' : $rutaLibro($ds);
    $cfg = array_filter(['filtrar' => $ds['filtrar'] ?? null, 'agrupar' => $ds['agrupar'] ?? null]);
    $t1 = microtime(true);
    try {
        if ($url) {
            $t = td_detectar_tabla(td_filas_origen(['origen' => 'url', 'origen_cfg' => $url]));
            $tabla = td_tabla_tipada($t['encabezados'], $t['filas'], $ds['columnas'], $cfg ? PHP_INT_MAX : TD_MAX_FILAS);
            $tabla = $cfg ? td_preparar_tabla($tabla, $cfg) : $tabla;
            unset($t);
        } else {
            $tabla = td_xlsx_tabla($libro, $ds['hoja'], $ds['columnas'], $cfg);
        }
    } catch (Throwable $e) {
        fwrite(STDERR, "  ! {$ds['slug']} (" . ($ds['hoja'] ?? 'url') . "): {$e->getMessage()}\n");
        $fallos++;
        continue;
    }
    $cod = td_codificar($tabla);
    unset($tabla);
    $gz = gzencode(json_encode($cod, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION), 9);
    td_semilla_escribir("$dirDs/{$ds['slug']}.json.gz", $gz);
    $total += strlen($gz);
    printf("  %-34s %7d filas  %5d KB  %5.1f s\n", $ds['slug'], $cod['n'], strlen($gz) / 1024, microtime(true) - $t1);
    unset($cod, $gz);
    $semilla['datasets'][] = [
        'slug' => $ds['slug'], 'nombre' => $ds['nombre'], 'fuente' => $ds['fuente'],
        'origen' => $url ? 'url' : 'excel', 'origen_cfg' => ($url ?? ['hoja' => $ds['hoja'], 'libro' => basename($libro)]) + $cfg,
        'columnas' => $ds['columnas'], 'actualizado' => $ahora, 'frecuencia_h' => (int) ($ds['frecuencia_h'] ?? 0),
    ];
}
printf("  libros leídos en %.1f s\n", microtime(true) - $t0);
if ($fallos) {
    fwrite(STDERR, "$fallos conjuntos con error: no se escribe la semilla.\n");
    exit(1);
}

td_semilla_escribir(TD_SEMILLA_DIR . "/$obs.json", json_encode($semilla, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
printf("Semilla escrita: %d conjuntos, %d KB comprimidos.\n", count($semilla['datasets']), $total / 1024);

// Validar que cada visual use columnas existentes.
$colsPorDs = [];
foreach ($def['datasets'] as $ds) {
    $colsPorDs[$ds['slug']] = array_map(fn ($c) => $c['n'], $ds['columnas']);
}
$errores = 0;
foreach ($def['categorias'] as $cat) {
    foreach ($cat['paginas'] as $p) {
        foreach ($p['visuales'] as $v) {
            $cols = $colsPorDs[$v['ds']] ?? null;
            if ($cols === null) {
                echo "  ! {$p['titulo']} / {$v['titulo']}: conjunto {$v['ds']} no existe\n";
                $errores++;
                continue;
            }
            $usa = array_filter([$v['x'] ?? null, $v['serie'] ?? null, $v['dividir'] ?? null, $v['unidad_col'] ?? null, $v['filas'] ?? null, $v['columnas_pivot'] ?? null, $v['orden_col'] ?? null, $v['comparar'] ?? null, $v['ultimo'] ?? null]);
            foreach ($v['medidas'] ?? [] as $m) {
                $usa[] = $m['col'];
                if (!empty($m['div'])) {
                    $usa[] = $m['div'];
                }
                foreach ($m['por'] ?? [] as $x) {
                    $usa[] = $x;
                }
            }
            foreach ($v['fijos'] ?? [] as $f) {
                $usa[] = $f['col'];
            }
            foreach ($v['columnas'] ?? [] as $x) {
                $usa[] = $x;
            }
            foreach (array_unique($usa) as $col) {
                if (!in_array($col, $cols, true)) {
                    echo "  ! {$p['titulo']} / {$v['titulo']}: la columna «{$col}» no está en {$v['ds']}\n";
                    $errores++;
                }
            }
        }
    }
}
echo $errores ? "$errores problemas de columnas.\n" : "Todas las columnas de los visuales existen.\n";

if (isset($opts['instalar'])) {
    $pdo = cms_pdo();
    if (!$pdo) {
        fwrite(STDERR, "Sin conexión a la base de datos.\n");
        exit(1);
    }
    $t = td_tablero($pdo, $obs);
    if ($t) {
        $pdo->prepare('DELETE FROM td_tableros WHERE id = ?')->execute([$t['id']]);
    }
    $slugs = array_map(fn ($d) => $d['slug'], $def['datasets']);
    $in = implode(',', array_fill(0, count($slugs), '?'));
    $pdo->prepare("DELETE FROM td_datasets WHERE slug IN ($in)")->execute($slugs);
    echo td_instalar_semilla($pdo, $obs) ? "Instalado en la base de datos local.\n" : "No se pudo instalar.\n";
}
