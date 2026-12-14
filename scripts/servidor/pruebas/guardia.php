<?php
/**
 * Guardia del ENTORNO DE PRUEBAS (https://observatorios.boyaca.gov.co/pruebas/).
 *
 * La carga PHP-FPM antes de cada página (auto_prepend_file del grupo «pruebas»),
 * así que no toca el código del sitio ni afecta a producción:
 *  - solo entra quien tenga sesión del CMS en el entorno de pruebas;
 *  - ningún buscador lo indexa;
 *  - cada página lleva una franja visible «Entorno de pruebas».
 */
if (PHP_SAPI === 'cli') {
    return;
}
header('X-Robots-Tag: noindex, nofollow', true);
$uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
if (!preg_match('#^/pruebas/website/admin/auth/#', $uri)) {
    $equipo = false;
    if (!empty($_COOKIE[session_name()]) && session_status() === PHP_SESSION_NONE) {
        session_start(['read_and_close' => true]);
        $equipo = !empty($_SESSION['auth_user']);
    }
    if (!$equipo) {
        header('Cache-Control: no-store');
        header('Location: /pruebas/website/admin/auth/login.php', true, 302);
        exit;
    }
}
ob_start(static function (string $html): string {
    if (stripos($html, '</body>') === false) {
        return $html;
    }
    $franja = '<div role="note" style="position:fixed;left:0;right:0;bottom:0;z-index:2147483000;background:#b45309;color:#fff;'
        . 'text-align:center;font:600 13px/1.5 Arial,sans-serif;padding:5px 8px">ENTORNO DE PRUEBAS · solo para el equipo · '
        . 'lo que se ve aquí todavía no está en observatorios.boyaca.gov.co</div>';
    $pos = strripos($html, '</body>');
    return substr($html, 0, $pos) . $franja . substr($html, $pos);
});
