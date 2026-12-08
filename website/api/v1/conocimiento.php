<?php

/**
 * API v1 · Fichas de conocimiento para asistentes y buscadores.
 *
 *   GET api/v1/conocimiento.php
 *
 * Textos en lenguaje natural generados desde los datos del motor ETL, cada
 * uno con su fuente y fecha de corte. Los consume el asistente del
 * observatorio (AsistenteOllama/ingestar_fuentes_etl.py).
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';
require_once __DIR__ . '/../../lib/etl.php';

$fichas = etl_conocimiento();
api_ok($fichas, ['total' => count($fichas)], 3600);
