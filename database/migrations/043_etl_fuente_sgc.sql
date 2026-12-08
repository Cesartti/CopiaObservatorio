-- Cuarta fuente gestionada por el motor ETL: Servicio Geológico Colombiano.
-- Amenaza sísmica por municipio (Modelo Nacional 2018) y fallas geológicas
-- (Mapa Geológico de Colombia 2015). Además, la fuente RUNAP pasa a incluir
-- los páramos delimitados del Ministerio de Ambiente. Idempotente.

SET NAMES utf8mb4;

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'sgc_amenazas',
       'SGC · amenaza sísmica y fallas en Boyacá',
       'Servicio Geológico Colombiano (SGC)',
       'arcgis_rest',
       'https://srvags.sgc.gov.co/arcgis/rest/services',
       'Aceleración sísmica (PGA) y nivel de amenaza NSR-10 de cada municipio de Boyacá y fallas geológicas del Mapa Geológico de Colombia 2015.',
       (SELECT id FROM observatories WHERE slug = 'ambiente' LIMIT 1),
       720, 1, 'lib/etl.php · include/amenaza-sismica-tab.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'sgc_amenazas');

UPDATE etl_fuentes
   SET nombre = 'RUNAP y páramos · áreas protegidas en Boyacá',
       entidad = 'Parques Nacionales Naturales de Colombia (RUNAP) y Ministerio de Ambiente (páramos)',
       descripcion = 'Áreas protegidas del RUNAP y páramos delimitados con territorio en Boyacá, municipios que abarcan y superposición aproximada con títulos mineros y bloques de hidrocarburos.'
 WHERE clave = 'pnn_runap';
