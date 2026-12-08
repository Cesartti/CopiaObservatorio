<?php

/**
 * API v1 · Áreas protegidas en Boyacá (RUNAP, vía motor ETL).
 *
 *   GET api/v1/areas-protegidas.php              → resumen, indicadores y cruces
 *                                                  con minería e hidrocarburos
 *   GET api/v1/areas-protegidas.php?capa=areas   → GeoJSON (WGS84)
 *       capas: areas, limite
 *
 * Equivale a api/v1/capas.php?fuente=pnn_runap.
 */

declare(strict_types=1);

require_once __DIR__ . '/_capas.php';

api_v1_capas('pnn_runap', (string) ($_GET['capa'] ?? 'resumen'));
