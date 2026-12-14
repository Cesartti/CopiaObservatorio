<?php

/**
 * Indicadores de carga manual (tipos C y D del inventario de fuentes).
 *
 * Los archivos los escribe scripts/indicador_manual.py al validar y convertir
 * la plantilla reportes/plantillas_indicadores/Plantilla_indicador_manual.xlsx:
 *
 *   data/conocimiento/indicadores_manuales.jsonl   fichas de conocimiento para el asistente
 *   data/indicadores_manuales/estado.json          última carga de cada indicador
 *   data/indicadores_manuales/registro_cargas.jsonl  historial de cargas (aceptadas y rechazadas)
 *
 * Este archivo solo los lee: no calcula cifras (las calculó el conversor).
 */

declare(strict_types=1);

const IMN_CONOCIMIENTO = __DIR__ . '/../data/conocimiento/indicadores_manuales.jsonl';
const IMN_ESTADO = __DIR__ . '/../data/indicadores_manuales/estado.json';

/**
 * Fichas de conocimiento de los indicadores manuales, con el mismo formato que
 * etl_conocimiento() (id, dimension, actividad, sector, texto, valor, anio,
 * fuente, url) más tipo, codigo, corte y regla.
 */
function imn_fichas_conocimiento(?string $codigo = null): array
{
    if (!is_file(IMN_CONOCIMIENTO)) {
        return [];
    }
    $fichas = [];
    $fh = fopen(IMN_CONOCIMIENTO, 'rb');
    if ($fh === false) {
        return [];
    }
    while (($ln = fgets($fh)) !== false) {
        $f = json_decode(trim($ln), true);
        if (!is_array($f) || ($codigo !== null && ($f['codigo'] ?? '') !== $codigo)) {
            continue;
        }
        $fichas[] = $f;
    }
    fclose($fh);

    return $fichas;
}

/**
 * Estado de sincronización de cada indicador manual cargado:
 * fecha de corte, de entrega y de carga, próxima entrega esperada y si está
 * desactualizado hoy (pasaron más de 30 días desde la próxima entrega sin una carga nueva).
 *
 * @return array<string, array>  código => registro de la última carga
 */
function imn_estado(?DateTimeInterface $hoy = null): array
{
    if (!is_file(IMN_ESTADO)) {
        return [];
    }
    $e = json_decode((string) file_get_contents(IMN_ESTADO), true);
    $hoy = $hoy ? $hoy->format('Y-m-d') : date('Y-m-d');
    $out = [];
    foreach (($e['indicadores'] ?? []) as $cod => $r) {
        $vence = (string) ($r['proxima_entrega'] ?? '');
        $limite = (string) ($r['desactualizado_desde'] ?? '');
        $aviso = $vence !== '' ? date('Y-m-d', strtotime($vence . ' -30 days')) : '';
        // al día → próxima a vencer (30 días antes: recordatorio a la sectorial) → vencida (30 días de gracia) → desactualizado
        $r['situacion'] = ($r['estado'] ?? '') !== 'CARGADO' ? 'rechazado'
            : ($limite !== '' && $hoy >= $limite ? 'desactualizado'
            : ($vence !== '' && $hoy >= $vence ? 'vencida'
            : ($aviso !== '' && $hoy >= $aviso ? 'próxima a vencer' : 'al día')));
        $out[(string) $cod] = $r;
    }

    return $out;
}
