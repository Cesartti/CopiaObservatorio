<?php

/**
 * Asistente del portal · POST JSON.
 *
 * Entrada:
 *   {
 *     "pregunta": "¿cuántos prestadores turísticos tiene Boyacá?",
 *     "historial": [{"rol":"usuario","texto":"…"},{"rol":"asistente","texto":"…"}],   (últimos 4 turnos)
 *     "observatorio": "cti",                                                         (opcional)
 *     "grafica": {"titulo","nota","columnas":[…],"filas":[[…]],"filtros":{col:[…]}}   (opcional)
 *   }
 *
 * Salida:
 *   { "respuesta": "markdown limitado", "fuentes": [{"titulo","enlace",…}],
 *     "modo": "ia" | "sin_ia", "uso": {"tokens", "costo_estimado"} }
 *
 * Sin clave de API responde en «modo sin IA» (fragmentos del índice con enlaces).
 * Lógica en lib/asistente_ia.php · documentación en docs/asistente-ia.md.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');

$salir = static function (int $http, array $cuerpo): void {
    http_response_code($http);
    echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    $salir(405, ['error' => 'Use POST con un cuerpo JSON.']);
}

// Solo desde el propio portal (el navegador manda Origin en los POST con fetch).
$origen = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origen !== '') {
    $hostOrigen = strtolower((string) parse_url($origen, PHP_URL_HOST));
    $hostSitio = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
    if ($hostOrigen === '' || $hostOrigen !== $hostSitio) {
        $salir(403, ['error' => 'Origen no permitido.']);
    }
}

$crudo = file_get_contents('php://input', false, null, 0, 64 * 1024 + 1);
if ($crudo === false || strlen($crudo) > 64 * 1024) {
    $salir(413, ['error' => 'La consulta es demasiado grande.']);
}
$entrada = json_decode($crudo, true, 32, JSON_INVALID_UTF8_SUBSTITUTE);
if (!is_array($entrada)) {
    $salir(400, ['error' => 'JSON inválido.']);
}

require_once __DIR__ . '/../lib/asistente_ia.php';

try {
    $r = asis_responder($entrada);
} catch (Throwable $e) {
    error_log('asistente: fallo del endpoint (' . get_class($e) . ')');
    $salir(500, [
        'respuesta' => 'El asistente tuvo un problema. Intente de nuevo en unos minutos.',
        'fuentes' => [], 'modo' => 'sin_ia', 'uso' => ['tokens' => 0, 'costo_estimado' => '0.000000'],
    ]);
}

$http = (int) ($r['_http'] ?? 200);
unset($r['_http'], $r['_estado']);
$salir($http, $r);
