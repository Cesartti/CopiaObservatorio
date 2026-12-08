-- Catálogo de fuentes de datos (ETL) y bitácora de corridas.
--
-- Inspirado en el esquema dataset_sources / dataset_download_log de otros
-- observatorios: cada fuente externa queda registrada con su entidad, su
-- frecuencia esperada y el resultado de su última descarga, y cada corrida
-- deja traza (inicio, fin, registros, bytes, error).
--
--  · gestionada = 1 → la descarga la ejecuta el motor ETL del sitio
--    (website/lib/etl.php, scripts/etl_runner.php).
--  · gestionada = 0 → fuente que ya consume un módulo existente (fenómenos,
--    agua, indicadores económicos); se registra para tener el inventario
--    completo en un solo lugar, sin cambiar cómo funciona hoy.
--
-- Idempotente: se puede volver a ejecutar sin duplicar filas.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS etl_fuentes (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    clave            VARCHAR(60)  NOT NULL,
    nombre           VARCHAR(190) NOT NULL,
    entidad          VARCHAR(190) NOT NULL,
    tipo             VARCHAR(40)  NOT NULL COMMENT 'arcgis_rest, csv, api_json, modulo…',
    url              VARCHAR(500) NOT NULL,
    descripcion      TEXT NULL,
    observatorio_id  INT NULL COMMENT 'NULL = transversal a la Red',
    frecuencia_horas INT UNSIGNED NOT NULL DEFAULT 24,
    gestionada       TINYINT(1) NOT NULL DEFAULT 0,
    activa           TINYINT(1) NOT NULL DEFAULT 1,
    modulo           VARCHAR(190) NULL COMMENT 'Archivo del sitio que consume la fuente',
    ultima_ejecucion DATETIME NULL,
    ultimo_exito     DATETIME NULL,
    ultimo_estado    VARCHAR(20) NULL COMMENT 'ok, parcial, error',
    ultimo_mensaje   VARCHAR(500) NULL,
    ultimos_registros INT UNSIGNED NULL,
    creado           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_etl_fuentes_clave (clave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS etl_corridas (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    fuente_id   INT UNSIGNED NOT NULL,
    disparador  VARCHAR(20) NOT NULL DEFAULT 'cli' COMMENT 'cli, web, cms',
    inicio      DATETIME NOT NULL,
    fin         DATETIME NULL,
    estado      VARCHAR(20) NOT NULL DEFAULT 'en_curso' COMMENT 'en_curso, ok, parcial, error',
    registros   INT UNSIGNED NOT NULL DEFAULT 0,
    bytes       INT UNSIGNED NOT NULL DEFAULT 0,
    detalle     TEXT NULL COMMENT 'JSON con el resultado por capa',
    mensaje     VARCHAR(500) NULL,
    PRIMARY KEY (id),
    KEY idx_etl_corridas_fuente (fuente_id, inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fuente nueva gestionada por el motor ETL: Geovisor de la ANH.
INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'anh_geovisor',
       'Geovisor ANH · hidrocarburos en Boyacá',
       'Agencia Nacional de Hidrocarburos (ANH)',
       'arcgis_rest',
       'https://geovisor.anh.gov.co/server/rest/services',
       'Áreas del mapa de tierras, pozos, sísmica 2D y 3D y rezumaderos que intersectan el departamento de Boyacá. Servicio ArcGIS REST público, sin clave.',
       (SELECT id FROM observatories WHERE slug = 'economico' LIMIT 1),
       24, 1, 'lib/etl.php · include/hidrocarburos-tab.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'anh_geovisor');

-- Fuentes que ya consumen módulos existentes (inventario, no cambia su funcionamiento).
INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'noaa_oni', 'Índice ONI (El Niño / La Niña)', 'NOAA · Climate Prediction Center', 'texto',
       'https://www.cpc.ncep.noaa.gov/data/indices/oni.ascii.txt',
       'Estado del ENSO para la pestaña Fenómenos en Boyacá.',
       (SELECT id FROM observatories WHERE slug = 'ambiente' LIMIT 1), 6, 0, 'lib/fenomenos.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'noaa_oni');

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'nasa_firms', 'Focos de calor activos (FIRMS)', 'NASA · FIRMS', 'api_csv',
       'https://firms.modaps.eosdis.nasa.gov/api/',
       'Focos de calor satelitales sobre Boyacá. Requiere clave gratuita guardada fuera del repositorio.',
       (SELECT id FROM observatories WHERE slug = 'ambiente' LIMIT 1), 3, 0, 'lib/fenomenos.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'nasa_firms');

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'nasa_eonet', 'Eventos naturales abiertos (EONET)', 'NASA · EONET', 'api_json',
       'https://eonet.gsfc.nasa.gov/api/v3/events',
       'Respaldo sin clave para incendios y eventos naturales.',
       (SELECT id FROM observatories WHERE slug = 'ambiente' LIMIT 1), 3, 0, 'lib/fenomenos.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'nasa_eonet');

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'ideam_fews', 'Estado del agua (FEWS)', 'IDEAM', 'geojson',
       'https://fews.ideam.gov.co/visorfews/data/',
       'Municipios con riesgo de desabastecimiento e índice de salud de la vegetación.',
       (SELECT id FROM observatories WHERE slug = 'ambiente' LIMIT 1), 24, 0, 'lib/agua.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'ideam_fews');

INSERT INTO etl_fuentes (clave, nombre, entidad, tipo, url, descripcion, observatorio_id, frecuencia_horas, gestionada, modulo)
SELECT 'datos_gov_trm', 'Tasa Representativa del Mercado (TRM)', 'Superintendencia Financiera · datos.gov.co', 'api_json',
       'https://www.datos.gov.co/resource/32sa-8pi3.json',
       'TRM vigente para la franja de indicadores económicos (con respaldo en open.er-api.com).',
       (SELECT id FROM observatories WHERE slug = 'economico' LIMIT 1), 1, 0, 'lib/econ_indicators.php'
WHERE NOT EXISTS (SELECT 1 FROM etl_fuentes WHERE clave = 'datos_gov_trm');
