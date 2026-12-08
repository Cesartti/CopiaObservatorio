<?php

/**
 * API v1 · Minería en Boyacá (Agencia Nacional de Minería, vía motor ETL).
 *
 *   GET api/v1/mineria.php                    → resumen e indicadores
 *   GET api/v1/mineria.php?capa=titulos       → GeoJSON (WGS84)
 *       capas: titulos, solicitudes, limite
 *
 * Por privacidad no incluye nombres de personas naturales ni números de
 * identificación. Equivale a api/v1/capas.php?fuente=anm_mineria.
 */

declare(strict_types=1);

require_once __DIR__ . '/_capas.php';

api_v1_capas('anm_mineria', (string) ($_GET['capa'] ?? 'resumen'));
