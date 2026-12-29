<?php

/**
 * Nombre con el que el asistente saluda a quien inició sesión. GET → {"saludo": "…"}.
 * Visitante anónimo o usuario sin saludo: cadena vacía (queda el saludo general).
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');

// Solo se abre la sesión si el navegador ya trae la cookie: al visitante anónimo no se le crea ninguna.
if (empty($_SESSION['auth_user']) && !empty($_COOKIE[session_name()]) && session_status() === PHP_SESSION_NONE) {
    session_start(['read_and_close' => true]);
}

$saludo = '';
$id = (int) ($_SESSION['auth_user']['id'] ?? 0);
if ($id > 0) {
    require_once __DIR__ . '/../config/database.php';
    try {
        $pdo = cms_pdo();
        if ($pdo) {
            $st = $pdo->prepare('SELECT saludo FROM users WHERE id = ? AND is_active = 1');
            $st->execute([$id]);
            $saludo = trim((string) $st->fetchColumn());
        }
    } catch (Throwable $e) {
        error_log('asistente-saludo: ' . get_class($e));
    }
}

echo json_encode(['saludo' => $saludo], JSON_UNESCAPED_UNICODE);
