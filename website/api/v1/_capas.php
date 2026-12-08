<?php

/**
 * Servicio común de capas del motor ETL para la API v1.
 *
 *   capa=resumen (por defecto) → indicadores de la fuente
 *   capa=limite                → contorno de Boyacá (GeoJSON)
 *   capa=<clave>               → GeoJSON WGS84 de la capa declarada
 *
 * Responde desde el disco y, si el caché está vencido, refresca la fuente
 * después de responder (solo con php-fpm).
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';
require_once __DIR__ . '/../../lib/etl.php';

function api_v1_capas(string $fuente, string $capa): void
{
    $def = etl_fuentes_codigo()[$fuente] ?? null;
    if (!$def) {
        api_error(404, 'fuente_invalida', 'La fuente solicitada no existe.', ['fuentes' => array_keys(etl_fuentes_codigo())]);

        return;
    }
    $resumen = etl_resumen($fuente);

    if ($capa === 'resumen') {
        if (!$resumen) {
            api_error(503, 'sin_datos', 'Todavía no hay datos descargados de esta fuente.');
        } else {
            api_ok($resumen, ['fuente' => $def['entidad'], 'datos_al' => $resumen['generado'] ?? null], 900);
        }
    } elseif ($capa === 'limite') {
        $archivo = etl_archivo($fuente, 'limite.geojson');
        if (!$archivo) {
            api_error(503, 'sin_datos', 'Todavía no hay contorno descargado.');
        } else {
            api_ok_crudo((string) file_get_contents($archivo), ['fuente' => $def['entidad'], 'capa' => 'Contorno de Boyacá'], 86400);
        }
    } elseif (!isset($def['capas'][$capa])) {
        api_error(400, 'capa_invalida', 'La capa solicitada no existe.', ['capas' => array_merge(['resumen', 'limite'], array_keys($def['capas']))]);
    } else {
        $archivo = etl_archivo($fuente, $capa . '.geojson');
        if (!$archivo) {
            api_error(503, 'sin_datos', 'Todavía no hay datos descargados para esta capa.');
        } else {
            api_ok_crudo((string) file_get_contents($archivo), [
                'fuente' => $def['entidad'],
                'capa' => $def['capas'][$capa]['titulo'],
                'servicio' => $def['capas'][$capa]['capa'],
                'datos_al' => $resumen['generado'] ?? date('c', (int) filemtime($archivo)),
                'licencia' => 'Datos abiertos de la entidad fuente. Información de referencia, no oficial para trámites.',
            ], 3600);
        }
    }

    etl_refrescar_despues_de_responder($fuente);
}
