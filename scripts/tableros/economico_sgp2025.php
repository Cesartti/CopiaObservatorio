<?php
/**
 * Páginas «SGP 2025» del tablero económico (Política fiscal). Cifras del informe de la
 * Secretaría de Planeación: docs/fuentes/economico/sgp_2025/. Los municipios que no
 * reportan y las filas corridas de la tabla 23 no entran en las vistas por municipio.
 */
function sgp2025_paginas(callable $V, callable $M, callable $F): array
{
    $nota = 'Secretaría de Planeación de Boyacá · Informe SGP vigencia 2025, con datos de SICODIS (DNP) y CUIPO.';
    $fijo = fn (string $col, string $val) => ['col' => $col, 'val' => [$val]];
    $resumen = [];
    foreach (['Gastos' => 'Gasto: cuánto se ejecutó de lo asignado (%)', 'Ingresos' => 'Ingresos: cuánto se incorporó al presupuesto (%)'] as $momento => $titulo) {
        $resumen[] = $V('barras', $titulo, 'sgp2025_componentes', ['x' => 'Componente', 'medidas' => [$M('Porcentaje', 'promedio')], 'fijos' => [$fijo('Momento', $momento)],
            'orden' => 'desc', 'formato' => ['dec' => 1, 'suf' => ' %'], 'ancho' => 12, 'alto' => 'l', 'etiquetas' => true]);
    }
    foreach (['Agua potable y saneamiento básico' => 'Agua potable', 'Propósito general · libre inversión' => 'Libre inversión'] as $componente => $corto) {
        $resumen[] = $V('barras', "$corto: diez municipios con menor ejecución del gasto", 'sgp2025_municipios', ['x' => 'Municipio', 'medidas' => [$M('Porcentaje', 'promedio')],
            'fijos' => [$fijo('Componente', $componente), $fijo('Momento', 'Gastos')], 'orden' => 'asc', 'top' => 10, 'formato' => ['dec' => 1, 'suf' => ' %'], 'ancho' => 6, 'alto' => 'l', 'etiquetas' => true]);
    }
    $detalle = [
        $V('tabla', 'Asignado y ejecutado por municipio', 'sgp2025_municipios', ['columnas' => ['Municipio', 'Componente', 'Momento', 'Asignado (millones)', 'Ejecutado (millones)', 'Porcentaje'], 'ancho' => 12, 'alto' => 'l',
            'nota' => 'No incluye los municipios sin reporte ni las 73 filas corridas de salud pública (tabla 23 del informe).']),
    ];

    return [
        ['titulo' => 'SGP 2025: resumen', 'slug' => 'sgp-2025', 'descripcion' => 'Cómo incorporaron y ejecutaron los municipios los recursos del Sistema General de Participaciones en 2025.',
            'nota_fuente' => $nota, 'filtros' => [], 'visuales' => $resumen],
        ['titulo' => 'SGP 2025: por municipio', 'slug' => 'sgp-2025-municipios', 'descripcion' => 'Elija un municipio o un componente para ver sus cifras.',
            'nota_fuente' => $nota, 'filtros' => [$F('Municipio'), $F('Componente'), $F('Momento')], 'visuales' => $detalle],
    ];
}
