<?php

/**
 * Limpia website/lib/vendor después de `composer install` / `composer update`.
 *
 * Por qué: el SDK de Anthropic y sus dependencias viajan dentro de website/
 * (el despliegue solo sincroniza esa carpeta) y el servidor no permite
 * .htaccess (AllowOverride None), así que todo lo que quede en vendor es
 * alcanzable por URL. Las clases de las librerías no hacen nada si se piden
 * directamente, pero los ejemplos del SDK sí: crean un cliente y llaman a la
 * API (gastarían saldo si la clave estuviera en el entorno). Este script
 * borra ejemplos, pruebas, documentación y las versiones de otros lenguajes,
 * y deja un index.html vacío para que no se listen las carpetas.
 *
 * Se ejecuta solo desde composer.json (post-install-cmd / post-update-cmd), o a mano:
 *   php scripts/asistente_vendor_limpiar.php
 */

declare(strict_types=1);

$vendor = dirname(__DIR__) . '/website/lib/vendor';
if (!is_dir($vendor)) {
    fwrite(STDERR, "No existe $vendor\n");
    exit(1);
}

$borrar = [
    'anthropic-ai/sdk/examples',
    'anthropic-ai/sdk/fixtures',
    'anthropic-ai/sdk/.github',
    'psr/http-message/docs',
    'php-http/discovery/.php-cs-fixer.php',
    'standard-webhooks/standard-webhooks/.github',
    'standard-webhooks/standard-webhooks/assets',
    'standard-webhooks/standard-webhooks/scripts',
    'standard-webhooks/standard-webhooks/skills',
    'standard-webhooks/standard-webhooks/spec',
    'standard-webhooks/standard-webhooks/libraries/php/tests',
];
foreach (['csharp', 'elixir', 'go', 'java', 'javascript', 'python', 'ruby', 'rust'] as $lang) {
    $borrar[] = 'standard-webhooks/standard-webhooks/libraries/' . $lang;
}

function asis_rm(string $ruta): int
{
    if (is_file($ruta) || is_link($ruta)) {
        return unlink($ruta) ? 1 : 0;
    }
    if (!is_dir($ruta)) {
        return 0;
    }
    $n = 0;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($ruta, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : ($n += unlink($f->getPathname()) ? 1 : 0);
    }
    rmdir($ruta);

    return $n;
}

$total = 0;
foreach ($borrar as $rel) {
    $total += asis_rm($vendor . '/' . $rel);
}

// Archivos sueltos que no son código: documentación, configuraciones de CI, etc. (se conservan las licencias).
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($vendor, FilesystemIterator::SKIP_DOTS));
$sueltos = [];
foreach ($it as $f) {
    $nombre = $f->getFilename();
    $ext = strtolower($f->getExtension());
    if (in_array($ext, ['md', 'yml', 'yaml', 'dist', 'toml', 'neon'], true) && stripos($nombre, 'license') === false) {
        $sueltos[] = $f->getPathname();
    } elseif (in_array($nombre, ['phpunit.xml', '.gitignore', '.gitattributes', '.editorconfig', 'Makefile', 'go.mod'], true)) {
        $sueltos[] = $f->getPathname();
    }
}
foreach ($sueltos as $s) {
    $total += asis_rm($s);
}

// index.html vacío en vendor/ y en la raíz de cada paquete: si el servidor tuviera
// «Options Indexes», no se listaría el contenido (lo de más adentro es código abierto).
$dirs = array_merge([$vendor], glob($vendor . '/*', GLOB_ONLYDIR) ?: [], glob($vendor . '/*/*', GLOB_ONLYDIR) ?: []);
$indices = 0;
foreach ($dirs as $d) {
    if (!file_exists($d . '/index.html') && !file_exists($d . '/index.php')) {
        file_put_contents($d . '/index.html', '');
        $indices++;
    }
}

printf("vendor limpio: %d archivos borrados, %d index.html creados.\n", $total, $indices);
