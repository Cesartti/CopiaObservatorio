<?php

/**
 * API v1 · Hidrocarburos en Boyacá (Geovisor de la ANH, vía motor ETL).
 *
 *   GET api/v1/hidrocarburos.php                 → resumen e indicadores
 *   GET api/v1/hidrocarburos.php?capa=pozos      → GeoJSON (WGS84) de la capa
 *       capas: areas, pozos, sismica2d, sismica3d, rezumaderos, limite (contorno de Boyacá)
 *
 * Los datos salen del caché en disco; si está vencido, se responde con la
 * copia vigente y la descarga nueva se hace después de responder.
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';
require_once __DIR__ . '/../../lib/etl.php';

const API_HC_FUENTE = 'anh_geovisor';

$def = etl_fuentes_codigo()[API_HC_FUENTE];
$capa = (string) ($_GET['capa'] ?? 'resumen');
$resumen = etl_resumen(API_HC_FUENTE);

if ($capa === 'resumen') {
    if (!$resumen) {
        api_error(503, 'sin_datos', 'Todavía no hay datos descargados de la ANH.');
    } else {
        api_ok($resumen, ['fuente' => $def['entidad'], 'datos_al' => $resumen['generado'] ?? null], 900);
    }
} elseif ($capa === 'limite') {
    $archivo = etl_archivo(API_HC_FUENTE, 'limite.geojson');
    if (!$archivo) {
        api_error(503, 'sin_datos', 'Todavía no hay contorno descargado.');
    } else {
        api_ok_crudo((string) file_get_contents($archivo), ['fuente' => $def['entidad'], 'capa' => 'Contorno de Boyacá'], 86400);
    }
} elseif (!isset($def['capas'][$capa])) {
    api_error(400, 'capa_invalida', 'La capa solicitada no existe.', ['capas' => array_merge(['resumen', 'limite'], array_keys($def['capas']))]);
} else {
    $archivo = etl_archivo(API_HC_FUENTE, $capa . '.geojson');
    if (!$archivo) {
        api_error(503, 'sin_datos', 'Todavía no hay datos descargados para esta capa.');
    } else {
        api_ok_crudo((string) file_get_contents($archivo), [
            'fuente' => $def['entidad'],
            'capa' => $def['capas'][$capa]['titulo'],
            'servicio' => $def['capas'][$capa]['capa'],
            'datos_al' => $resumen['generado'] ?? date('c', (int) filemtime($archivo)),
            'licencia' => 'Datos abiertos de la ANH. Información de referencia, no oficial para trámites.',
        ], 3600);
    }
}

etl_refrescar_despues_de_responder(API_HC_FUENTE);
