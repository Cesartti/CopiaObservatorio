-- 045_resumen_violencia_2026_v2.sql
-- Resumen ejecutivo del Boletín de violencia 2026: se reemplaza el PDF por la
-- versión con diseño (V-2, 21 páginas). Las cifras no cambian; solo se ajusta
-- el número de páginas en la descripción del boletín y en la noticia. El PDF y
-- la portada conservan su nombre de archivo, así que los enlaces no cambian.
-- Idempotente.
SET NAMES utf8mb4;

UPDATE cms_bulletins
   SET description = REPLACE(description, 'en 19 páginas', 'en 21 páginas')
 WHERE pdf_url = 'assets/pdf/RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf';

UPDATE news
   SET body = REPLACE(body, 'En 19 páginas reúne', 'En 21 páginas reúne')
 WHERE slug = 'resumen-ejecutivo-boletin-violencia-boyaca-2026';
