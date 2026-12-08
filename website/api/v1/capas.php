<?php

/**
 * API v1 · Capas de cualquier fuente gestionada por el motor ETL.
 *
 *   GET api/v1/capas.php?fuente=anh_geovisor&capa=pozos
 *   GET api/v1/capas.php?fuente=anm_mineria            (resumen)
 */

declare(strict_types=1);

require_once __DIR__ . '/_capas.php';

api_v1_capas((string) ($_GET['fuente'] ?? ''), (string) ($_GET['capa'] ?? 'resumen'));
