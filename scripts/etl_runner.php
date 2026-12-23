<?php

/**
 * Ejecutor de línea de comandos del motor ETL (website/lib/etl.php).
 *
 *   php scripts/etl_runner.php                 # todas las fuentes vencidas
 *   php scripts/etl_runner.php anh_geovisor    # una fuente, aunque no esté vencida
 *   php scripts/etl_runner.php --todas         # todas, aunque no estén vencidas
 *   php scripts/etl_runner.php --semilla       # además copia el resultado a data/etl/semilla
 *   php scripts/etl_runner.php --sin-correo    # no avisa por correo las alertas
 *   php scripts/etl_runner.php --sin-focos     # no guarda los focos de calor nuevos de FIRMS
 *   php scripts/etl_runner.php --probar-correo # solo manda un correo de prueba y termina
 *   php scripts/etl_runner.php --solo-indicadores # solo actualiza las fichas con fuente en línea
 *
 * En las corridas generales también refresca los conjuntos de los tableros
 * de datos que vienen de una URL o del motor ETL (td_refrescar_vencidos) y
 * guarda los focos de calor nuevos de NASA FIRMS (lib/focos_historico.php).
 *
 *   php scripts/etl_runner.php --sitio=/var/www/html/observatorioboyaca
 *                                              # trabaja sobre el docroot publicado
 *
 * Programación sugerida en el servidor (crontab de root, todos los días 3:15 a. m.):
 *   15 3 * * * php /opt/observatorios/repo/scripts/etl_runner.php --sitio=/var/www/html/observatorioboyaca >> /var/log/observatorios_etl.log 2>&1
 *
 * Código de salida: 0 si todo salió bien, 1 si alguna fuente quedó en error.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// --sitio=/ruta/al/docroot hace que lea y escriba en la copia publicada del
// sitio (en producción el repositorio y el docroot son carpetas distintas).
$sitio = null;
foreach ($argv as $a) {
    if (str_starts_with($a, '--sitio=')) {
        $sitio = rtrim(substr($a, 8), '/\\');
    }
}
$lib = null;
foreach ($sitio ? [$sitio . '/lib/etl.php'] : [__DIR__ . '/../website/lib/etl.php'] as $p) {
    if (is_file($p)) {
        $lib = $p;
        break;
    }
}
if (!$lib) {
    fwrite(STDERR, "No se encontró lib/etl.php\n");
    exit(1);
}
date_default_timezone_set('America/Bogota');
require_once $lib;

$args = array_slice($argv, 1);
if (in_array('--probar-correo', $args, true)) {
    require_once dirname($lib) . '/correo.php';
    $error = correo_enviar('Prueba de correo · Red de Observatorios de Boyacá',
        "Este es un correo de prueba del motor de datos de la Red de Observatorios de Boyacá.\n\n"
        . "Si lo recibe, las alertas de fuentes de datos llegarán a esta dirección.\n\nMensaje automático; no responda.");
    echo $error === '' ? "Correo de prueba enviado.\n" : "No se pudo enviar: {$error}\n";
    exit($error === '' ? 0 : 1);
}
$todas = in_array('--todas', $args, true);
$semilla = in_array('--semilla', $args, true);
$nombres = array_values(array_filter($args, fn ($a) => !str_starts_with($a, '--')));

$fuentes = in_array('--solo-indicadores', $args, true) ? [] : ($nombres ?: array_keys(etl_fuentes_codigo()));
$falla = false;
foreach ($fuentes as $f) {
    $forzar = $todas || $nombres !== [];
    if (!$forzar && !etl_vencida($f)) {
        echo date('c') . "  {$f}: caché vigente, no se descarga\n";
        continue;
    }
    $r = etl_ejecutar($f, 'cli', true);
    printf("%s  %s: %s · %d registros · %s KB · %s s%s\n",
        date('c'), $f, strtoupper($r['estado']), $r['registros'], number_format($r['bytes'] / 1024, 0, ',', '.'),
        $r['segundos'] ?? '?', $r['mensaje'] !== '' ? ' · ' . $r['mensaje'] : '');
    foreach ($r['capas'] as $c => $d) {
        printf("      - %-12s %s%s\n", $c, $d['estado'], isset($d['registros']) ? ' · ' . $d['registros'] : ' · ' . ($d['mensaje'] ?? ''));
    }
    if (in_array($r['estado'], ['error', 'sin_permiso'], true)) {
        $falla = true;
    }
    if ($semilla && !in_array($r['estado'], ['error', 'sin_permiso'], true)) {
        $dest = ETL_SEMILLA_DIR . '/' . etl_nombre_seguro($f);
        if (!is_dir($dest)) {
            mkdir($dest, 0775, true);
        }
        foreach (glob(ETL_CACHE_DIR . '/' . etl_nombre_seguro($f) . '/*.{geojson,json}', GLOB_BRACE) ?: [] as $a) {
            if (basename($a) === 'recorte.json') { // el contorno ya va en limite.geojson
                continue;
            }
            copy($a, $dest . '/' . basename($a));
        }
        echo "      semilla actualizada en data/etl/semilla/{$f}/\n";
    }
}
// Conjuntos de los tableros de datos con origen URL o ETL (solo en corridas
// generales: después de las fuentes, para tomar las capas recién descargadas).
if ($nombres === [] && !in_array('--solo-indicadores', $args, true) && is_file(dirname($lib) . '/tableros.php')) {
    require_once dirname($lib) . '/tableros.php';
    $pdo = cms_pdo();
    if ($pdo && td_tablas_listas($pdo)) {
        foreach (td_refrescar_vencidos($pdo, $todas) as $linea) {
            echo date('c') . '  tablero · ' . $linea . "\n";
        }
    }
}
// Focos de calor de NASA FIRMS: guarda las detecciones nuevas en
// fen_focos_historico (y el archivo SP cuando FIRMS lo publica). Solo en las
// corridas generales; --sin-focos lo omite. La carga histórica completa es
// otro script: scripts/fenomenos_historico.php.
if ($nombres === [] && !in_array('--solo-indicadores', $args, true) && !in_array('--sin-focos', $args, true) && is_file(dirname($lib) . '/focos_historico.php')) {
    require_once dirname($lib) . '/focos_historico.php';
    try {
        $rf = fh_actualizar_diario(cms_pdo());
        echo date('c') . '  focos de calor (FIRMS): ' . strtoupper($rf['estado']) . ' · ' . $rf['mensaje'] . "\n";
        if ($rf['estado'] === 'error') {
            $falla = true;
        }
    } catch (Throwable $e) {
        echo date('c') . '  focos de calor (FIRMS): ERROR · ' . $e->getMessage() . "\n";
        $falla = true;
    }
}
// Fichas de indicadores con fuente en línea (lib/indicadores_auto.php): se
// actualizan al final, con las fuentes, tableros y focos ya refrescados.
$soloIndicadores = in_array('--solo-indicadores', $args, true);
if (($nombres === [] || $soloIndicadores) && is_file(dirname($lib) . '/indicadores_auto.php')) {
    require_once dirname($lib) . '/indicadores_auto.php';
    $ri = ia_actualizar(cms_pdo());
    foreach ($ri['lineas'] as $linea) {
        echo date('c') . '  indicador ' . $linea . "\n";
    }
    if ($ri['errores'] > 0) {
        $falla = true;
    }
}
if (!in_array('--sin-correo', $args, true)) {
    echo date('c') . '  correo: ' . etl_avisar_alertas() . "\n";
}
exit($falla ? 1 : 0);
