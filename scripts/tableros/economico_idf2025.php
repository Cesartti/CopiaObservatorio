<?php
/**
 * Páginas «IDF 2025» del tablero económico: Boyacá frente a Colombia y, por cada
 * indicador, los cinco municipios más altos y los cinco más bajos (como en el
 * informe de la Secretaría de Planeación). Ver docs/fuentes/economico/idf_2025/.
 */
function idf2025_paginas(callable $V, callable $M): array
{
    $solo2025 = [['col' => 'Año', 'val' => ['2025']]];
    $nota = 'DNP · Visor IDF Municipios, vigencia 2025. Boyacá: 123 municipios. Colombia: 1.103. Promedios simples por municipio.';

    $resumen = [
        $V('kpi', 'IDF promedio 2025', 'desempeno_fiscal', ['medidas' => [$M('IDF', 'promedio')], 'fijos' => $solo2025, 'formato' => ['dec' => 2], 'ancho' => 4, 'icono' => 'fa-scale-balanced', 'nota' => 'Colombia: 57,25']),
        $V('kpi', 'Municipios en riesgo', 'desempeno_fiscal', ['medidas' => [$M('Municipio', 'distintos')], 'fijos' => array_merge($solo2025, [['col' => 'Rango', 'val' => ['Riesgo (>=40 y <60)', 'Deterioro (<40)']]]), 'formato' => ['dec' => 0], 'ancho' => 4, 'icono' => 'fa-triangle-exclamation', 'nota' => 'De 123 municipios']),
        $V('kpi', 'Municipios solventes', 'desempeno_fiscal', ['medidas' => [$M('Municipio', 'distintos')], 'fijos' => array_merge($solo2025, [['col' => 'Rango', 'val' => ['Solvente (>=70 y <80)', 'Sostenible (>=80)']]]), 'formato' => ['dec' => 0], 'ancho' => 4, 'icono' => 'fa-circle-check', 'nota' => 'De 123 municipios']),
        $V('barras', 'Los ocho indicadores: Boyacá frente a Colombia', 'idf_comparacion', ['x' => 'Indicador', 'serie' => 'Ámbito', 'medidas' => [$M('Valor', 'promedio')], 'orden_col' => 'Orden', 'formato' => ['dec' => 1, 'suf' => ' %'], 'ancho' => 12, 'alto' => 'l', 'etiquetas' => true]),
        $V('columnas', 'Las dos dimensiones del IDF (0 a 100)', 'idf_dimensiones', ['x' => 'Dimensión', 'serie' => 'Ámbito', 'medidas' => [$M('Valor', 'promedio')], 'orden_col' => 'Orden', 'formato' => ['dec' => 2], 'ancho' => 12, 'etiquetas' => true, 'nota' => 'Resultados fiscales pesa 80 % y gestión financiera 20 %.']),
        $V('barras', 'Municipios por rango (% de cada ámbito)', 'idf_rangos', ['x' => 'Rango', 'serie' => 'Ámbito', 'medidas' => [$M('Porcentaje', 'promedio')], 'orden_col' => 'Orden', 'formato' => ['dec' => 1, 'suf' => ' %'], 'ancho' => 6, 'etiquetas' => true]),
        $V('columnas', 'IDF según la tipología del municipio', 'idf_tipologia', ['x' => 'Tipología', 'serie' => 'Ámbito', 'medidas' => [$M('IDF promedio', 'promedio')], 'formato' => ['dec' => 1], 'ancho' => 6, 'etiquetas' => true]),
        $V('barras', 'Diez municipios con el IDF más alto', 'desempeno_fiscal', ['x' => 'Municipio', 'medidas' => [$M('IDF', 'promedio')], 'fijos' => $solo2025, 'orden' => 'desc', 'top' => 10, 'formato' => ['dec' => 2], 'ancho' => 6, 'alto' => 'l', 'etiquetas' => true]),
        $V('barras', 'Diez municipios con el IDF más bajo', 'desempeno_fiscal', ['x' => 'Municipio', 'medidas' => [$M('IDF', 'promedio')], 'fijos' => $solo2025, 'orden' => 'asc', 'top' => 10, 'formato' => ['dec' => 2], 'ancho' => 6, 'alto' => 'l', 'etiquetas' => true]),
        $V('tabla', 'Los 123 municipios: puesto en el país y dentro de su tipología', 'idf_municipios_2025', ['columnas' => ['Municipio', 'Tipología', 'IDF', 'Puesto nacional', 'Puesto en su tipología', 'Municipios en su tipología', 'Resultados fiscales', 'Gestión financiera', 'Holgura (puntos)'], 'ancho' => 12, 'alto' => 'l']),
    ];

    // columna del conjunto => [título, sufijo, promedio Boyacá, promedio Colombia, lectura]
    $indicadores = [
        'Dependencia de transferencias' => ['Dependencia de las transferencias', ' %', '72,68', '72,66', 'Un valor más bajo es mejor.'],
        'Relevancia FBK fijo' => ['Inversión en capital fijo', ' %', '18,88', '17,87', 'Un valor más alto es mejor.'],
        'Endeudamiento' => ['Endeudamiento', ' %', '14,39', '24,89', 'Un valor más bajo es mejor.'],
        'Ahorro corriente' => ['Ahorro corriente', ' %', '51,86', '42,59', 'Un valor más alto es mejor.'],
        'Balance primario' => ['Balance primario', ' %', '16,49', '8,67', 'Un superávit mayor al 20 % baja la calificación.'],
        'Holgura Ley 617' => ['Holgura frente a la Ley 617', ' pts', '32,24', '29,07', 'Un valor más alto es mejor.'],
        'Capacidad de programación y recaudo' => ['Programación y recaudo', ' %', '143,22', '134,56', 'Lo ideal es estar cerca de 100 %.'],
        'Capacidad de ejecución de inversión' => ['Ejecución de la inversión', ' %', '90,50', '90,13', 'Un valor más alto es mejor.'],
    ];
    $detalle = [];
    foreach ($indicadores as $col => [$titulo, $suf, $boy, $colombia, $lectura]) {
        foreach (['desc' => 'cinco más altos', 'asc' => 'cinco más bajos'] as $orden => $lado) {
            $detalle[] = $V('barras', "$titulo: $lado", 'desempeno_fiscal', [
                'x' => 'Municipio', 'medidas' => [$M($col, 'promedio')], 'fijos' => $solo2025, 'orden' => $orden, 'top' => 5,
                'formato' => ['dec' => 2, 'suf' => $suf], 'ancho' => 6, 'alto' => 's', 'etiquetas' => true,
                'nota' => "Promedio de Boyacá: $boy$suf. Colombia: $colombia$suf. $lectura",
            ]);
        }
        $detalle[] = $V('columnas', "$titulo: municipios por rango (% de cada ámbito)", 'idf_rangos_indicador', [
            'x' => 'Rango', 'serie' => 'Ámbito', 'medidas' => [$M('Porcentaje', 'promedio')], 'fijos' => [['col' => 'Indicador', 'val' => [$titulo]]],
            'orden_col' => 'Orden', 'formato' => ['dec' => 1, 'suf' => ' %'], 'ancho' => 12, 'alto' => 's', 'etiquetas' => true,
        ]);
    }

    return [
        ['titulo' => 'IDF 2025: Boyacá frente a Colombia', 'slug' => 'idf-2025', 'descripcion' => 'Resultados 2025 del Índice de Desempeño Fiscal comparados con el país.',
            'nota_fuente' => $nota, 'filtros' => [], 'visuales' => $resumen],
        ['titulo' => 'IDF 2025: indicador por indicador', 'slug' => 'idf-2025-indicadores', 'descripcion' => 'En cada componente del IDF: los cinco municipios más altos, los cinco más bajos y cuántos hay en cada rango.',
            'nota_fuente' => $nota, 'filtros' => [], 'visuales' => $detalle],
    ];
}
