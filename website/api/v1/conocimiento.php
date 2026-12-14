<?php

/**
 * API v1 · Fichas de conocimiento para asistentes y buscadores.
 *
 *   GET api/v1/conocimiento.php                     todas
 *   GET api/v1/conocimiento.php?tipo=etl            solo las del motor ETL (ANH, ANM, …)
 *   GET api/v1/conocimiento.php?tipo=indicadores    solo las de indicadores de carga manual
 *   GET api/v1/conocimiento.php?tipo=indicadores&codigo=3402
 *
 * Textos en lenguaje natural, cada uno con su fuente y fecha de corte. Las de
 * indicadores manuales las genera scripts/indicador_manual.py desde la plantilla
 * validada y traen además `regla` (responder solo con esas cifras, citar la
 * fuente y decir cuándo no hay dato). Los consume el asistente del observatorio
 * (AsistenteOllama/ingestar_fuentes_etl.py).
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';
require_once __DIR__ . '/../../lib/etl.php';
require_once __DIR__ . '/../../lib/indicadores_manuales.php';

$tipo = (string) ($_GET['tipo'] ?? 'todos');
$codigo = isset($_GET['codigo']) ? preg_replace('/\D/', '', (string) $_GET['codigo']) : null;
if (!in_array($tipo, ['todos', 'etl', 'indicadores'], true)) {
    api_error(400, 'tipo_invalido', 'tipo debe ser todos, etl o indicadores');
    exit;
}

$fichas = [];
if ($tipo !== 'indicadores' && $codigo === null) {
    $fichas = etl_conocimiento();
}
if ($tipo !== 'etl') {
    $fichas = array_merge($fichas, imn_fichas_conocimiento($codigo ?: null));
}
api_ok($fichas, ['total' => count($fichas), 'tipo' => $tipo], 3600);
