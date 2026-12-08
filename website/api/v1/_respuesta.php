<?php

/**
 * Contrato común de la API v1 de la Red de Observatorios.
 *
 *   Éxito:  {"data": ..., "meta": {"version": "v1", "generado": "...", ...}}
 *   Error:  {"error": {"code": "...", "message": "...", "details": ...}}
 *
 * Todas las respuestas son JSON UTF-8, de solo lectura y públicas (CORS
 * abierto), igual que los datos abiertos de los que se alimentan.
 */

declare(strict_types=1);

function api_cabeceras(int $cacheSegundos = 0): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Access-Control-Allow-Origin: *');
    header($cacheSegundos > 0 ? 'Cache-Control: public, max-age=' . $cacheSegundos : 'Cache-Control: no-store');
}

function api_meta(array $extra = []): array
{
    return ['version' => 'v1', 'generado' => date('c')] + $extra;
}

/** Responde con datos ya decodificados. */
function api_ok($data, array $meta = [], int $cacheSegundos = 300): void
{
    api_cabeceras($cacheSegundos);
    echo json_encode(['data' => $data, 'meta' => api_meta($meta)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** Responde con un JSON que ya está en disco, sin decodificarlo (archivos grandes). */
function api_ok_crudo(string $jsonData, array $meta = [], int $cacheSegundos = 300): void
{
    api_cabeceras($cacheSegundos);
    echo '{"data":', $jsonData, ',"meta":', json_encode(api_meta($meta), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), '}';
}

function api_error(int $http, string $code, string $message, $details = null): void
{
    http_response_code($http);
    api_cabeceras(0);
    $e = ['code' => $code, 'message' => $message];
    if ($details !== null) {
        $e['details'] = $details;
    }
    echo json_encode(['error' => $e], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
