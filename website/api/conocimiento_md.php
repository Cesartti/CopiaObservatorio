<?php

/**
 * Lo publicado en el portal, en Markdown (JSON {archivos: {ruta: contenido}}).
 * Lo lee la tarea de GitHub que actualiza la copia en el repositorio.
 * Solo lectura y solo contenido público; se recalcula como máximo cada hora.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/conocimiento_md.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

$cache = sys_get_temp_dir() . '/obs_conocimiento_' . md5(__DIR__) . '.json';
if (is_readable($cache) && time() - filemtime($cache) < 3600) {
    readfile($cache);
    exit;
}
$pdo = cms_pdo();
if (!$pdo) {
    http_response_code(503);
    echo json_encode(['error' => 'sin_base_de_datos']);
    exit;
}
try {
    $json = json_encode(['archivos' => cv_exportar($pdo)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $e) {
    error_log('conocimiento_md: ' . get_class($e) . ' ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'no_se_pudo_generar']);
    exit;
}
@file_put_contents($cache, $json, LOCK_EX);
echo $json;
