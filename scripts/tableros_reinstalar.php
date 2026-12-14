<?php
/**
 * Reinstala uno o varios tableros desde su semilla publicada (sin necesitar los Excel).
 *
 * Borra el tablero (categorías y páginas caen en cascada) y sus conjuntos de datos,
 * y lo vuelve a crear desde website/data/tableros/semilla/. Conserva si estaba
 * publicado o no. Pensado para el entorno de pruebas, donde las semillas cambian
 * con cada despliegue de la rama «pruebas».
 *
 *   php scripts/tableros_reinstalar.php --sitio=/var/www/html/observatorioboyaca_pruebas/website --obs=cti,turismo
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
ini_set('memory_limit', '1024M');
$o = getopt('', ['sitio:', 'obs:']);
$sitio = rtrim((string) ($o['sitio'] ?? dirname(__DIR__) . '/website'), '/');
if (!is_file("$sitio/lib/tableros.php") || empty($o['obs'])) {
    fwrite(STDERR, "Uso: php tableros_reinstalar.php --sitio=/ruta/website --obs=a,b\n");
    exit(1);
}
require_once "$sitio/lib/tableros.php";
$pdo = cms_pdo();
if (!$pdo || !td_tablas_listas($pdo)) {
    exit("Sin conexión a la base de datos o sin las tablas de tableros.\n");
}
foreach (array_unique(array_filter(array_map('trim', explode(',', (string) $o['obs'])))) as $obs) {
    if (td_semilla_disponible($obs) === null) {
        echo "  $obs: no hay semilla publicada\n";
        continue;
    }
    $t = td_tablero($pdo, $obs);
    $activo = $t ? (int) $t['activo'] : null;
    $pdo->beginTransaction();
    if ($t) {
        $pdo->prepare('DELETE FROM td_tableros WHERE id = ?')->execute([$t['id']]);
    }
    $pdo->prepare('DELETE FROM td_datasets WHERE observatorio = ?')->execute([$obs]);
    $pdo->commit();
    if (!td_instalar_semilla($pdo, $obs)) {
        echo "  $obs: no se pudo instalar la semilla\n";
        continue;
    }
    $nuevo = td_tablero($pdo, $obs);
    if ($activo !== null && $nuevo) {
        $pdo->prepare('UPDATE td_tableros SET activo = ? WHERE id = ?')->execute([$activo, $nuevo['id']]);
    }
    printf("  %-10s reinstalado%s\n", $obs, $activo === null ? '' : ($activo ? ' (publicado)' : ' (oculto)'));
}
