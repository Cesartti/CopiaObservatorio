<?php

/**
 * API v1 · Hidrocarburos en Boyacá (Geovisor de la ANH, vía motor ETL).
 *
 *   GET api/v1/hidrocarburos.php                 → resumen e indicadores
 *   GET api/v1/hidrocarburos.php?capa=pozos      → GeoJSON (WGS84) de la capa
 *       capas: areas, pozos, sismica2d, sismica3d, rezumaderos, limite
 *
 * Equivale a api/v1/capas.php?fuente=anh_geovisor.
 */

declare(strict_types=1);

require_once __DIR__ . '/_capas.php';

api_v1_capas('anh_geovisor', (string) ($_GET['capa'] ?? 'resumen'));
