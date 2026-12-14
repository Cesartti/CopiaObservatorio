-- Histórico de focos de calor de NASA FIRMS sobre Boyacá y su comparación con Colombia.
--
-- Hasta ahora el mapa de fenómenos solo mostraba los focos de los últimos
-- días (consulta en vivo con caché de 30 minutos). Esta tabla guarda cada
-- detección satelital para poder consultar cualquier periodo desde 2020:
--
--  · fen_focos_historico  una fila por detección (satélite + instante +
--                         coordenadas). La carga inicial la hace
--                         scripts/fenomenos_historico.php y el motor diario
--                         (scripts/etl_runner.php, 3:15 a. m.) agrega las nuevas.
--  · fen_focos_tramos     bitácora de los tramos de días ya consultados a la
--                         API, para reanudar la carga sin repetir peticiones y
--                         para saber qué días están cubiertos (un día sin
--                         focos también es un dato).
--
-- La caja consultada es la de Boyacá con margen, así que también quedan los
-- focos de los departamentos vecinos (en_boyaca = 0). El municipio se calcula
-- con los límites municipales del sitio (assets/js/boyaca_low.js).
--
-- Idempotente: se puede volver a ejecutar sin perder ni duplicar datos.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS fen_focos_historico (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    adquirido       DATETIME      NOT NULL COMMENT 'Fecha y hora de adquisición en UTC, como la publica FIRMS',
    fecha           DATE          NOT NULL COMMENT 'Fecha de adquisición (UTC; para VIIRS coincide con la fecha local)',
    lat             DECIMAL(8,5)  NOT NULL,
    lon             DECIMAL(8,5)  NOT NULL,
    frp             DECIMAL(9,2)  NULL     COMMENT 'Potencia radiativa del fuego, MW',
    brillo          DECIMAL(6,2)  NULL     COMMENT 'Temperatura de brillo (bright_ti4 en VIIRS, brightness en MODIS), K',
    confianza       VARCHAR(10)   NULL     COMMENT 'VIIRS: l, n, h · MODIS: 0-100',
    satelite        VARCHAR(10)   NOT NULL COMMENT 'N20 (NOAA-20), N (Suomi NPP), N21, Terra, Aqua',
    instrumento     VARCHAR(10)   NOT NULL DEFAULT 'VIIRS',
    producto        VARCHAR(30)   NOT NULL COMMENT 'Fuente de FIRMS: VIIRS_NOAA20_SP, VIIRS_NOAA20_NRT…',
    dia_noche       CHAR(1)       NULL     COMMENT 'D = día, N = noche',
    tipo            TINYINT       NULL     COMMENT 'Solo archivo SP: 0 vegetación, 1 volcán, 2 fuente fija en tierra, 3 mar adentro',
    fuente_fija     TINYINT(1)    NOT NULL DEFAULT 0 COMMENT '1 = industria u otra fuente permanente (type 2 de FIRMS o calor recurrente en el mismo punto)',
    en_boyaca       TINYINT(1)    NOT NULL DEFAULT 0,
    municipio_dane  CHAR(5)       NULL,
    municipio       VARCHAR(80)   NULL,
    cargado_en      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_fen_focos_deteccion (satelite, adquirido, lat, lon),
    KEY ix_fen_focos_fecha (en_boyaca, fecha, fuente_fija),
    KEY ix_fen_focos_municipio (municipio_dane, fecha),
    KEY ix_fen_focos_producto (producto, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Detecciones de focos de calor de NASA FIRMS sobre Boyacá y su entorno';

CREATE TABLE IF NOT EXISTS fen_focos_tramos (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    producto    VARCHAR(30)  NOT NULL,
    desde       DATE         NOT NULL,
    hasta       DATE         NOT NULL,
    registros   INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Filas que devolvió FIRMS para la caja',
    en_boyaca   INT UNSIGNED NOT NULL DEFAULT 0,
    consultado  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_fen_focos_tramo (producto, desde)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Tramos de días ya consultados a la API de área de FIRMS';

-- Comparación con el país: conteo diario de focos por departamento de
-- Colombia (misma fuente y producto que el detalle de Boyacá). No se guardan
-- los puntos del país: solo el agregado, que es lo que se compara.
CREATE TABLE IF NOT EXISTS fen_focos_departamentos (
    satelite    VARCHAR(10)  NOT NULL,
    fecha       DATE         NOT NULL,
    dpto        CHAR(2)      NOT NULL COMMENT 'Código DANE del departamento',
    producto    VARCHAR(30)  NOT NULL,
    focos       INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Todas las detecciones del día en el departamento',
    fijas       INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'De ellas, fuentes fijas (type 2 de FIRMS; en NRT, por ubicación)',
    frp_total   DECIMAL(12,1) NOT NULL DEFAULT 0,
    PRIMARY KEY (satelite, fecha, dpto),
    KEY ix_fen_focos_dpto (dpto, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Focos de calor de NASA FIRMS por día y departamento de Colombia';

-- Celdas de 0,005° (unos 550 m) donde el archivo de FIRMS marcó una fuente
-- fija (type 2) en cualquier parte del país: sirven para reconocer las mismas
-- fuentes en el tiempo casi real, que no trae ese campo.
CREATE TABLE IF NOT EXISTS fen_focos_celdas_fijas (
    a INT NOT NULL COMMENT 'ROUND(lat * 200)',
    b INT NOT NULL COMMENT 'ROUND(lon * 200)',
    PRIMARY KEY (a, b)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Fuentes fijas de calor del archivo de FIRMS (Colombia)';

-- La ficha de FIRMS en el catálogo de fuentes anota el nuevo módulo. Sigue
-- con gestionada = 0 porque no es una fuente declarativa de lib/etl.php (el
-- botón «descargar ahora» del CMS no sabría ejecutarla); cada carga diaria
-- queda igual en la bitácora etl_corridas.
UPDATE etl_fuentes
   SET modulo = 'lib/fenomenos.php · lib/focos_historico.php',
       descripcion = 'Focos de calor satelitales VIIRS (NOAA-20) sobre Boyacá. La página consulta los últimos días en vivo; el motor ETL guarda cada detección en fen_focos_historico (archivo desde 2020, carga diaria con scripts/etl_runner.php).'
 WHERE clave = 'nasa_firms';
