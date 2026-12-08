<?php

/**
 * API v1 · índice de recursos disponibles.
 */

declare(strict_types=1);

require_once __DIR__ . '/_respuesta.php';

api_ok([
    'recursos' => [
        ['ruta' => 'api/v1/fuentes.php', 'descripcion' => 'Catálogo de fuentes de datos y estado de su última descarga'],
        ['ruta' => 'api/v1/hidrocarburos.php', 'descripcion' => 'Resumen de hidrocarburos en Boyacá (ANH)'],
        ['ruta' => 'api/v1/hidrocarburos.php?capa={areas|pozos|sismica2d|sismica3d|rezumaderos}', 'descripcion' => 'Capas GeoJSON WGS84 recortadas a Boyacá'],
        ['ruta' => 'api/v1/mineria.php', 'descripcion' => 'Resumen de minería en Boyacá (ANM)'],
        ['ruta' => 'api/v1/mineria.php?capa={titulos|solicitudes}', 'descripcion' => 'Títulos y solicitudes mineras (GeoJSON WGS84, sin datos personales)'],
        ['ruta' => 'api/v1/areas-protegidas.php', 'descripcion' => 'Áreas protegidas en Boyacá (RUNAP) y su superposición con títulos mineros y bloques de hidrocarburos'],
        ['ruta' => 'api/v1/areas-protegidas.php?capa=areas', 'descripcion' => 'Polígonos de las áreas protegidas (GeoJSON WGS84)'],
        ['ruta' => 'api/v1/areas-protegidas.php?capa=paramos', 'descripcion' => 'Páramos delimitados con territorio en Boyacá (GeoJSON WGS84)'],
        ['ruta' => 'api/v1/amenaza-sismica.php', 'descripcion' => 'Amenaza sísmica por municipio (PGA y nivel NSR-10, SGC) y fallas geológicas'],
        ['ruta' => 'api/v1/amenaza-sismica.php?capa={amenaza|fallas}', 'descripcion' => 'Municipios con su amenaza y fallas geológicas (GeoJSON WGS84)'],
        ['ruta' => 'api/v1/capas.php?fuente={clave}&capa={capa}', 'descripcion' => 'Cualquier capa de las fuentes gestionadas por el motor ETL'],
        ['ruta' => 'api/v1/tableros.php', 'descripcion' => 'Tableros de datos publicados y sus conjuntos de datos (con enlaces JSON y CSV)'],
        ['ruta' => 'api/v1/tableros.php?observatorio={slug}', 'descripcion' => 'Categorías y páginas del tablero de un observatorio'],
        ['ruta' => 'api/v1/tableros.php?dataset={slug}[&formato=csv]', 'descripcion' => 'Filas de un conjunto de datos del tablero (JSON o CSV)'],
    ],
    'contrato' => [
        'exito' => '{"data": ..., "meta": {...}}',
        'error' => '{"error": {"code", "message", "details"}}',
    ],
], [], 3600);
