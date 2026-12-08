<?php

/**
 * API v1 · Amenaza sísmica y fallas geológicas en Boyacá (SGC, vía motor ETL).
 *
 *   GET api/v1/amenaza-sismica.php               → resumen: nivel y PGA por municipio
 *   GET api/v1/amenaza-sismica.php?capa=amenaza  → municipios con su amenaza (GeoJSON)
 *   GET api/v1/amenaza-sismica.php?capa=fallas   → fallas geológicas (GeoJSON)
 *
 * Equivale a api/v1/capas.php?fuente=sgc_amenazas.
 */

declare(strict_types=1);

require_once __DIR__ . '/_capas.php';

api_v1_capas('sgc_amenazas', (string) ($_GET['capa'] ?? 'resumen'));
