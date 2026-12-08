-- Tercera fuente gestionada por el motor ETL: Registro Único Nacional de Áreas
-- Protegidas (RUNAP, Parques Nacionales Naturales). Su resumen cruza las áreas
-- con los títulos mineros (ANM) y los bloques de hidrocarburos (ANH).
-- Idempotente.

SET NAMES utf8mb4;

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'pnn_runap',
       'RUNAP · áreas protegidas en Boyacá',
       'Parques Nacionales Naturales de Colombia (RUNAP)',
       'arcgis_rest',
       'https://mapas.parquesnacionales.gov.co/arcgis/rest/services',
       'Áreas protegidas inscritas en el RUNAP con territorio en Boyacá, municipios que abarcan y superposición aproximada con títulos mineros y bloques de hidrocarburos.',
       (SELECT id FROM observatories WHERE slug = 'ambiente' LIMIT 1),
       168, 1, 'lib/etl.php · include/areas-protegidas-tab.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'pnn_runap');
