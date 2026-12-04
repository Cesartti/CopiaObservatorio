-- 039_resumen_ejecutivo_violencia_2026.sql
-- Resumen ejecutivo del Boletín de violencia en Boyacá (enero 2025 a junio 2026).
--
-- 1) Boletines: se publica en tres lugares, como se pidió: general, Observatorio
--    Social y Observatorio de Asuntos de Género (una fila por cada uno, con el
--    mismo PDF).
-- 2) Noticia: una sola, general (observatory_id NULL) para que salga en el
--    inicio y en noticias.php, y además en los micrositios Social y Género. Para
--    eso se crea news_observatory_links: una noticia puede mostrarse en otros
--    observatorios además del suyo sin duplicarla.
--
-- Idempotente.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS news_observatory_links (
  news_id BIGINT NOT NULL,
  observatory_id SMALLINT NOT NULL,
  PRIMARY KEY (news_id, observatory_id),
  INDEX idx_nol_obs (observatory_id)
);

-- ── Boletines ──
INSERT INTO cms_bulletins (observatory_id, category, title, description, pdf_url, cover_url, published_at, sort_order)
SELECT NULL, 'Violencia', 'Resumen ejecutivo del Boletín de Violencia Boyacá 2026',
'Los 30 indicadores de violencia de enero de 2025 a junio de 2026 en 19 páginas: alertas, lo que mejora, territorios y perfiles que se repiten.',
'assets/pdf/RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf', 'assets/img/boletines/resumen-ejecutivo-violencia-2026.jpg', '2026-12-04', 0
WHERE NOT EXISTS (SELECT 1 FROM cms_bulletins WHERE pdf_url='assets/pdf/RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf' AND observatory_id IS NULL);

INSERT INTO cms_bulletins (observatory_id, category, title, description, pdf_url, cover_url, published_at, sort_order)
SELECT o.id, 'Violencia', 'Resumen ejecutivo del Boletín de Violencia Boyacá 2026',
'Los 30 indicadores de violencia de enero de 2025 a junio de 2026 en 19 páginas: alertas, lo que mejora, territorios y perfiles que se repiten.',
'assets/pdf/RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf', 'assets/img/boletines/resumen-ejecutivo-violencia-2026.jpg', '2026-12-04', 0
FROM observatories o
WHERE o.slug IN ('social', 'genero')
  AND NOT EXISTS (SELECT 1 FROM cms_bulletins b WHERE b.pdf_url='assets/pdf/RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf' AND b.observatory_id = o.id);

-- ── Noticia ──
INSERT INTO news (observatory_id, title, slug, summary, body, source, image_url, published_at, content_status, created_by)
SELECT NULL,
'Resumen ejecutivo del Boletín de violencia en Boyacá: la mayoría de indicadores baja, pero hay cinco alertas',
'resumen-ejecutivo-boletin-violencia-boyaca-2026',
'Entre enero de 2025 y junio de 2026 la violencia registrada en Boyacá bajó en la mayoría de los 30 indicadores del boletín. Cinco señales piden atención: la mortalidad vial, la violencia en los colegios, el repunte de la violencia de pareja, los suicidios y las victimizaciones de boyacenses fuera del departamento.',
'<p>La <strong>Red de Observatorios de Boyacá</strong> publica el resumen ejecutivo del <strong>Boletín de violencia en Boyacá</strong>, con corte a junio de 2026 y serie histórica desde 2020. En 19 páginas reúne los 30 indicadores del boletín: 9 de violencia no letal, 5 de violencia letal y 16 de víctimas del conflicto armado, con su comparación entre el primer semestre de 2025, el segundo semestre de 2025 y el primer semestre de 2026.</p>
<h3>Las señales que piden atención</h3>
<ul>
<li><strong>Mortalidad vial.</strong> Las muertes en accidente de tránsito pasaron de 106 a 136 entre el primer semestre de 2025 y el de 2026 (+28,3 %), el máximo semestral de la serie. Ya equivalen al 58,6 % de las muertes de todo 2025.</li>
<li><strong>Violencia en los colegios.</strong> Los casos de violencia por convivencia educativa pasaron de 13 a 60, el valor más alto desde 2020.</li>
<li><strong>Violencia de pareja.</strong> Repunta 17,0 % frente al segundo semestre de 2025 (de 459 a 537 casos). Entre el 82 % y el 87 % de las víctimas son mujeres.</li>
<li><strong>Salud mental.</strong> Los suicidios consumados suben de 34 a 37 (+8,8 %) frente al primer semestre de 2025.</li>
<li><strong>Boyacenses víctimas fuera del departamento.</strong> El secuestro (2 a 10), la desaparición forzada (3 a 11) y los delitos sexuales en el conflicto (1 a 7) suben a la vez, aunque con cifras bajas.</li>
</ul>
<h3>Lo que mejora</h3>
<ul>
<li>Atenciones médicas por violencia: −28,9 %, 809 atenciones menos.</li>
<li>Presunto delito sexual: de 351 a 262 valoraciones (−25,4 %).</li>
<li>Violencia al adulto mayor (−29,3 %) y entre otros familiares (−16,5 %).</li>
<li>Intentos de suicidio: de 516 a 432 (−16,3 %).</li>
<li>Declaraciones de desplazamiento, amenazas y homicidio por el conflicto: caídas de entre 48 % y 58 %.</li>
</ul>
<h3>Cómo leer las cifras</h3>
<p>Las cifras del primer semestre de 2026 son preliminares y pueden subir por registro tardío: una baja no prueba que haya menos violencia, también puede reflejar menos consultas o denuncias. En los indicadores con pocos casos, un cambio pequeño produce porcentajes muy grandes. Y las cifras de víctimas del conflicto armado cuentan declaraciones, no hechos del periodo: muchos ocurrieron hace 20 o 30 años.</p>
<p><a class="btn btn-primary" href="assets/pdf/RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf" target="_blank" rel="noopener">Descargar el resumen ejecutivo (PDF)</a> <a class="btn btn-outline-primary" href="assets/pdf/BOLETIN_VIOLENCIAS_2026.pdf" target="_blank" rel="noopener">Ver el boletín completo</a></p>',
'Red de Observatorios de Boyacá',
'uploads/cms/2026/12/resumen-ejecutivo-boletin-violencia-2026.jpg',
'2026-12-04 08:00:00', 'published', NULL
WHERE NOT EXISTS (SELECT 1 FROM news WHERE slug='resumen-ejecutivo-boletin-violencia-boyaca-2026');

INSERT IGNORE INTO news_observatory_links (news_id, observatory_id)
SELECT n.id, o.id FROM news n JOIN observatories o ON o.slug IN ('social', 'genero')
WHERE n.slug = 'resumen-ejecutivo-boletin-violencia-boyaca-2026';
