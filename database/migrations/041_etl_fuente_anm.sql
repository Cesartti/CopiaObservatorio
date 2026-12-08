-- Segunda fuente gestionada por el motor ETL: Agencia Nacional de Minería.
-- Títulos mineros vigentes y solicitudes en trámite que tocan Boyacá.
-- Idempotente.

SET NAMES utf8mb4;

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'anm_mineria',
       'Geovisor ANM · minería en Boyacá',
       'Agencia Nacional de Minería (ANM)',
       'arcgis_rest',
       'https://geo.anm.gov.co/webgis/rest/services/ANM',
       'Títulos mineros vigentes y solicitudes en trámite cuyo polígono toca Boyacá. Sin nombres de personas naturales ni números de identificación.',
       (SELECT id FROM observatories WHERE slug = 'economico' LIMIT 1),
       24, 1, 'lib/etl.php · include/mineria-tab.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'anm_mineria');
