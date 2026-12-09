<?php
/**
 * Publica u oculta tableros nativos desde la consola del servidor (lo mismo que
 * el interruptor «Publicado» de CMS › Tableros de datos › Ajustes).
 *
 *   php scripts/tableros_publicar.php --sitio=/var/www/html/observatorioboyaca --publicar
 *   php scripts/tableros_publicar.php --sitio=/var/www/html/observatorioboyaca --ocultar
 *   ... --obs=economico,cti            (solo esos; por defecto, todos los que tienen semilla)
 *
 * Si un tablero aún no se ha instalado desde su semilla, lo instala primero.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
ini_set('memory_limit', '1024M');
$o = getopt('', ['sitio:', 'obs:', 'publicar', 'ocultar']);
$sitio = rtrim((string) ($o['sitio'] ?? dirname(__DIR__) . '/website'), '/');
if (!is_file("$sitio/lib/tableros.php") || isset($o['publicar']) === isset($o['ocultar'])) {
    fwrite(STDERR, "Uso: php tableros_publicar.php --sitio=/ruta/docroot (--publicar | --ocultar) [--obs=a,b]\n");
    exit(1);
}
require_once "$sitio/lib/tableros.php";
$pdo = cms_pdo();
if (!$pdo || !td_tablas_listas($pdo)) {
    exit("Sin conexión a la base de datos o sin las tablas de tableros.\n");
}
$lista = isset($o['obs']) ? array_filter(array_map('trim', explode(',', (string) $o['obs'])))
    : array_map(fn ($f) => basename(basename($f, '.php'), '.json'), glob(TD_SEMILLA_DIR . '/*.json*') ?: []);
$valor = isset($o['publicar']) ? 1 : 0;
foreach (array_unique($lista) as $obs) {
    td_instalar_semilla($pdo, $obs);
    $t = td_tablero($pdo, $obs);
    if (!$t) {
        echo "  $obs: no tiene tablero ni semilla\n";
        continue;
    }
    $pdo->prepare('UPDATE td_tableros SET activo = ?, actualizado = NOW() WHERE id = ?')->execute([$valor, $t['id']]);
    printf("  %-10s %s\n", $obs, $valor ? 'PUBLICADO (visible para todos)' : 'oculto (solo el equipo con sesión)');
}
