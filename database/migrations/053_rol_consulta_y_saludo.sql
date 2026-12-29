-- 053: rol «consulta» (entra y ve, no edita nada) y saludo personalizado del asistente.
INSERT INTO roles (code, name) VALUES ('consulta', 'Consulta (solo ver)')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Las filas en 0 son obligatorias: un rol sin ninguna fila recibe permisos de edición por defecto.
INSERT INTO role_permissions (role_id, module, can_read, can_write)
SELECT r.id, m.module, 0, 0
FROM roles r
CROSS JOIN (
  SELECT 'banners' AS module UNION ALL SELECT 'social' UNION ALL SELECT 'contact' UNION ALL SELECT 'news'
  UNION ALL SELECT 'charts' UNION ALL SELECT 'tabs' UNION ALL SELECT 'rag' UNION ALL SELECT 'users'
) m
WHERE r.code = 'consulta'
ON DUPLICATE KEY UPDATE can_read = 0, can_write = 0;

ALTER TABLE users ADD COLUMN IF NOT EXISTS saludo VARCHAR(60) NULL;
