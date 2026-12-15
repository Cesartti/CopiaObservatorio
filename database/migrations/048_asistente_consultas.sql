-- 048: registro de consultas del asistente del portal (website/api/asistente.php).
--
-- Para qué: aplicar los topes de consumo (por persona y hora, por día y el
-- presupuesto del mes) y ver en el CMS cuánto cuesta el chat.
--
-- Privacidad: NO se guarda el texto de la pregunta (podría traer datos
-- personales) ni la IP. Solo un hash de la IP que cambia cada día, el largo de
-- la pregunta, el observatorio y los identificadores de los fragmentos del
-- índice que se usaron (para saber de qué temas se pregunta).
--
-- Idempotente y compatible con MariaDB en modo estricto.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS asistente_consultas (
    id                      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    creado                  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha                   DATE            NOT NULL,
    ip_hash                 CHAR(64)        NOT NULL COMMENT 'HMAC-SHA256 de la IP con sal diaria',
    observatorio            VARCHAR(40)     NULL,
    tipo                    VARCHAR(10)     NOT NULL DEFAULT 'pregunta' COMMENT 'pregunta | grafica',
    modo                    VARCHAR(10)     NOT NULL DEFAULT 'sin_ia' COMMENT 'ia | sin_ia | simulado',
    largo_pregunta          SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    tokens_entrada          INT UNSIGNED    NOT NULL DEFAULT 0,
    tokens_salida           INT UNSIGNED    NOT NULL DEFAULT 0,
    tokens_cache_lectura    INT UNSIGNED    NOT NULL DEFAULT 0,
    tokens_cache_escritura  INT UNSIGNED    NOT NULL DEFAULT 0,
    costo_usd               DECIMAL(10,6)   NOT NULL DEFAULT 0,
    estado                  VARCHAR(12)     NOT NULL DEFAULT 'ok' COMMENT 'ok | error | limite | rechazo | recortada',
    detalle                 VARCHAR(80)     NULL COMMENT 'Tipo de error o de límite; nunca el mensaje de la API',
    fragmentos              VARCHAR(255)    NULL COMMENT 'IDs de fragmentos del índice usados',
    duracion_ms             INT UNSIGNED    NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY ix_asis_fecha (fecha, modo),
    KEY ix_asis_ip (ip_hash, creado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Uso del asistente del portal (sin texto de preguntas)';
