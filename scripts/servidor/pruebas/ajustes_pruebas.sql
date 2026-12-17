-- Ajustes que solo aplican al ENTORNO DE PRUEBAS (los corre deploy_pruebas.sh en cada despliegue).
-- No es una migración: no pasa a producción.
-- En pruebas, la pestaña «Tablero de datos» de los micrositios muestra los tableros propios.
UPDATE td_tableros SET en_micrositio = 1, activo = 1
 WHERE observatorio IN ('economico', 'cti', 'social', 'genero');

-- Observatorio de Seguridad y Convivencia (interno): en pruebas su tablero queda activo y en el
-- micrositio. El micrositio sigue exigiendo sesión del CMS (config/observatorios_internos.php).
UPDATE td_tableros SET en_micrositio = 1, activo = 1 WHERE observatorio = 'seguridad';
