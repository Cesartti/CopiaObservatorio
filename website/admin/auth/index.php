<?php
/*
 * Evita que se liste el contenido de admin/auth/ (inicio de sesión del CMS).
 *
 * Aquí estaba el formulario antiguo «Actualización de fuentes» (carga de Excel
 * al flujo de indicadores) y un phpinfo(). Ya no se usan: los indicadores se
 * cargan desde el CMS (cms/indicadores-carga.php).
 *
 * El archivo se conserva vacío a propósito: el despliegue copia con rsync sin
 * --delete, así que borrarlo del repositorio dejaría la versión vieja viva en
 * el servidor. El inicio de sesión del CMS sigue en admin/auth/ y admin/logout.php.
 */
http_response_code(404);
header('Content-Type: text/html; charset=UTF-8');
header('X-Robots-Tag: noindex');
?><!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Página no encontrada</title>
<meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="font-family:system-ui,sans-serif;max-width:560px;margin:4rem auto;padding:0 1rem;color:#1f2937">
<h1 style="font-size:1.4rem">Esta página ya no existe</h1>
<p><a href="/">Ir a la Red de Observatorios de Boyacá</a></p>
</body></html>
