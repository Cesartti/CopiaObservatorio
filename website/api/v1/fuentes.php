<?php

/**
 * API v1 · Catálogo de fuentes de datos y estado de su última descarga.
 *
 *   GET api/v1/fuentes.php
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';
require_once __DIR__ . '/../../lib/etl.php';

$fuentes = etl_estado_fuentes();
api_ok($fuentes, ['total' => count($fuentes)], 300);
