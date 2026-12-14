# Ruta de actualización de los indicadores por fuente

Revisión del 14 de diciembre de 2026. Cubre los 297 indicadores del portal: 222 de la hoja de vida (tabla `indicators`: Económico 127, Social 69, Género 26), los 33 de CTeI (hoja «INDICADORES» de `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx`) y las 42 fichas 31xx-35xx de Ambiental (`website/indicador/3xxx/indicador.info`; 12 de ellas están retiradas y fusionadas en otras fichas, así que quedan 285 activas).

El detalle por indicador está en `reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx`, que tiene cuatro hojas: «Inventario», «Resumen por fuente», «Desactualizados» e «Inconsistencias hoja de vida». Los anexos pequeños descargados hoy están en `database/seeds/fuentes_2026-12-14/dane/`, carpeta que git no versiona.

## Cómo se hizo

1. **Primero lo que dice la hoja de vida.** Se leyeron `source`, `delivery_form`, `responsible_entity`, `definition`, `calculation_formula` y `source_link` de cada fila de `indicators`. A eso se sumaron las columnas «Fuente» y las notas de cada hoja de la BASE DX correspondiente. Para CTeI se usaron las columnas Entidad y Fuente de la hoja INDICADORES, y para Ambiental, el campo `Fuentes`. Todo eso quedó tal cual en la columna «Fuente declarada en la hoja de vida».
2. **Solo cuando la hoja de vida no decía de dónde bajar el dato se buscó en los catálogos** (datos.gov.co y las páginas de las operaciones del DANE). La hoja de vida casi nunca trae URL: `source_link` tiene el nombre del Excel «BASE DX» en las 222 filas. La columna «Origen de la ruta» indica qué parte se confirmó y qué parte se buscó.
3. **Cada ruta se probó con una petición real** cuando fue posible: consulta SoQL filtrada a Boyacá, HEAD o descarga del anexo del DANE en dos publicaciones consecutivas para confirmar el patrón de la URL, o lectura de la página. La columna «Acceso verificado» distingue cuatro casos: *petición real*, *parcial* (el sitio responde pero no se extrajo el periodo), *falló* e *inferido*.
4. **Último periodo publicado en el portal:** es el año máximo de la hoja BASE DX que alimenta cada indicador, con un tope en 2026 para descartar fechas basura como 9999. En Educación se leyó el libro vigente que fija `database/seeds/LEEME.md`. En CTeI, la hoja de datos y la columna «Años» de INDICADORES. En Ambiental, los `N.csv` de la carpeta.
5. **Regla de desactualización:** un indicador está desactualizado cuando la fuente ya publicó un periodo completo posterior al último que tiene el portal. Para las fuentes mensuales se compara el último año completo (2025). Si el último periodo de la fuente no se pudo verificar con una petición real, la marca es «Probable».

## Resumen

| Tipo de acceso | Indicadores (297) | Activos (285) |
|---|---|---|
| A · API | 91 | 84 |
| B · Archivo con URL estable | 130 | 130 |
| C · Web, descarga manual | 48 | 45 |
| D · Solicitud institucional | 28 | 26 |

- **Actualizables de forma automática (A+B): 221 de 297**, es decir 214 de los 285 activos. **Manuales (C+D): 76**, o 71 activos.
- Hay un matiz importante en el tipo A. En SIVIGILA (21 indicadores), MEN (8) y BDUA (5), la API abierta va **por detrás** del portal, porque el año en curso llega por la Secretaría de Salud o la de Educación. La API sirve para la serie consolidada y para validar, pero el último año sigue llegando por solicitud.
- **Desactualizados: 41.** De ellos, 38 están confirmados con una petición real y 3 son probables. Todos llevan un año de rezago, salvo «Licencias ambientales», que lleva dos (probable), y «TV por suscripción», que lleva un trimestre.

| Fuente | Último en la fuente | Último en el portal | Rezago | Indicadores |
|---|---|---|---|---|
| ICA · Censo pecuario 2025 | 2025 | 2024 | 1 año | 1202-1216 (15) |
| DANE · Pobreza monetaria (pub. 12/08/2026) | 2025 | 2024 | 1 año | 1017-1026, 5001 (11) |
| DANE · IPM (pub. 14/04/2026), libros Género y Familia | 2025 | 2024 | 1 año | 2502, 5002 |
| DANE · ECV y ECV campesina, libro Línea Familia | 2025 | 2024 | 1 año | 2500, 2501 |
| DANE · Comercio exterior | 2025 completo | 2024 | 1 año | 1300, 1301 |
| DANE · ESAG (sacrificio) | 2025 completo (III trim 2026) | 2024 | 1 año | 1201 |
| UPRA · EVA (API) | 2025 | 2024 | 1 año | 1200 |
| ANH · Producción fiscalizada (API) | 2025 completo (mar-2026) | 2024 | 1 año | 1302 |
| ANM · Volumen de explotación (API) | 2025 completo | 2024 | 1 año | 1303 |
| Medicina Legal · muertes, libro Juventud | 2025 (preliminar) | 2024 | 1 año | 2403 |
| MinTIC · TV por suscripción (API) | 2026-T2 | 2026-T1 | 1 trimestre | 4110 (CTeI) |
| MinVivienda · Monitoreo SGP-APSB | 2025 (probable) | 2024 | 1 año | 3206, 3503 |
| CORPOBOYACÁ · licencias ambientales | 2025 (probable) | 2023 | 2 años | 3302 |

Hay un mismo dato con dos fechas dentro del portal. Económico ya tiene la ECV 2025 y el IPM por sexo 2025, pero los libros de Social (Línea Familia) y Género se quedaron en 2024. Basta con propagar lo que ya está cargado en `BASE DX OBS ECONÓMICO.xlsx`.

## Las 10 fuentes que conviene automatizar primero

Se ordenaron por número de indicadores y por facilidad de acceso (API o URL estable verificada).

| # | Fuente | Tipo | Indicadores | Cómo |
|---|---|---|---|---|
| 1 | DANE · ECV (anexo departamental + módulo TIC que republica el ontic) | B | 48 + 9 CTeI | `anex-ECV-{AAAA}.xlsx`, descarga programada en abril |
| 2 | INS · SIVIGILA (`wns8-p38i`) | A | 21 | ETL anual para la serie consolidada; el año corriente llega por la Secretaría |
| 3 | DANE · IPM departamental | B | 19 | `anex-PMultidimensional-Departamental-{AAAA}.xlsx`, abril |
| 4 | DANE · ECV campesina | B | 19 | `anex-Campesinos-ECV-{AAAA}.xlsx`, junio |
| 5 | DANE · Estadísticas vitales | B | 13 | trimestral, leyendo el enlace en la página (la carpeta lleva la fecha) |
| 6 | CORPOBOYACÁ (`wq55-vdbj`, `acrw-g46v`, `uczx-ekks`, `y6sj-pg3y`) | A | 12 | ETL semestral |
| 7 | DANE · Pobreza monetaria | B | 11, todos desactualizados | `anex-PMDepartamental-{AAAA}.xlsx`, agosto |
| 8 | Medicina Legal (definitivo `ers2-kerr`…, preliminar `2kpj-cktv` / `79dd-d24f`) | A | 9 | ETL mensual (preliminar) y anual (definitivo) |
| 9 | MEN · estadísticas por municipio (`nudc-7mev`) | A | 8 | ETL anual |
| 10 | IDEAM · calidad del aire (`kekd-7v7h`) | A | 6 | ETL anual |

Les siguen CUIPO (`9axr-9gnb` / `4f7r-epif`, 5 fiscales), ADRES BDUA (5), UARIV (`9qih-4vkc`, 3) y los delitos SIEDCO de MinDefensa (`m8fd-ahd9`, `gepp-dxcs`, `bz43-8ahq`, `4v6r-wu98`…). Estos últimos alimentan muchas hojas de la BASE DX de Violencia, aunque en la hoja de vida no son indicadores propios.

## Fuentes que fallaron o piden usuario

| Fuente | Qué pasó el 14-dic-2026 | Alternativa |
|---|---|---|
| SISPRO cubos (`cubos.sispro.gov.co`) | Conexión rechazada; además exige usuario institucional | Solicitud a la Secretaría de Salud; para afiliación, BDUA en datos.gov.co |
| Medicina Legal (web de cifras) | HTTP 403 | API de datos.gov.co (funciona) |
| UARIV (`cifras.unidadvictimas.gov.co`) | HTTP 500 | API `9qih-4vkc` (funciona, corte 31/10/2026) |
| Registraduría | HTTP 403 a la consulta automática | Descarga manual tras las elecciones de oct-2027 |
| SUI (Superservicios) | Tiempo agotado | Informes de MinVivienda |
| UPME SIMEC | El dominio `www1.upme.gov.co` no resolvió | Manual |
| Derecho de Autor | Tiempo agotado | Manual |
| SINIC (museos, enlace de la ficha 4123) | HTTP 404 | MinCulturas `te39-v28f` |
| MinTIC velocidad (`hwrp-3su3`) | La consulta agregada dio 503 o agotó el tiempo; metadatos OK | Filtrar por código de departamento y paginar |
| CUIPO gastos (`4f7r-epif`) | La consulta agotó el tiempo (más de 90 s); ingresos OK | Filtrar por entidad |
| DataIcfes (Saber 11) | Pide registro; la API abierta `kgxf-xxbe` se quedó en 2022 | Descarga manual con usuario |
| ICFES, Minciencias (grupos, investigadores, Publindex), CPE, RLCPD, DNP-MDM en datos.gov.co | Conjuntos congelados entre 2020 y 2022 | Web de cada entidad o solicitud |

## Privacidad

Medicina Legal, SIVIGILA, ARN, Saber 11, RLCPD y SIEDCO publican **microdato por persona** (edad, sexo, municipio, fecha). No se descargó ninguno: solo se registró que existe y las consultas ETL propuestas ya llegan agregadas con `GROUP BY` por municipio, año o mes y sexo. Hay que mantener esa agregación.

Algunas hojas BASE DX ya cargadas también traen datos personales: «Consejalas» (nombres), «Consejo juventudes» (nombres y apellidos), «Mujer visionaria» (nombre del proponente) y «Ejecución Sanciones ICBF» (fecha de nacimiento). Ver la decisión pendiente sobre microdatos en los tableros nativos.

## Calendario propuesto (mes a mes)

Todos los meses, por el motor ETL: SIEDCO/MinDefensa, UARIV, ARN, ADRES BDUA (guardar la foto de diciembre), Medicina Legal preliminar y comercio exterior del DANE.

| Mes | Qué actualizar | Indicadores |
|---|---|---|
| Enero | MinTIC trimestral (accesos fijos, TV, velocidad: T3 del año anterior) | 4109, 4110, 4121 |
| Febrero | ESAG IV trim · CUIPO IV trim (cierre fiscal del año anterior) · **solicitudes anuales D** (SIMAT, PAE, ICBF-SRPA, SIUCE, Secretarías de Mujer, Participación y Ambiente, ESPB, Indeportes, RLCPD) · cobertura móvil | 1201, 1500-1503, 1505, 2100-2111, 2413-2415, 2600-2602, 2703, 5302, 5500, 5600, 3207, 3210, 2301, 2302, 5400, 4120 |
| Marzo | EEVV preliminar del año anterior · ANM regalías · FNG ciclo II | EEVV (13), 1303, 1202 |
| Abril | **DANE IPM (≈14 abr) y ECV (≈20 abr)** · módulo TIC de la ECV · MinTIC T4 | 1000-1016, 2502, 5002, 1119-1165, 2501, 4101-4108, 4111 |
| Mayo | ESAG I trim · revisión del IBD de MinTIC | 1201, 4100 |
| Junio | **ECV campesina (≈18 jun)** · EEVV preliminar I trim · ANH (carga trimestral) · IDC (≈jun) | 1101-1118, 2500, 1302, 1400 |
| Julio | **PIB departamental (≈3 jul)** · MinTIC T1 | 1401-1404 |
| Agosto | **Pobreza monetaria (≈12 ago)** · ESAG II trim · **UPRA EVA (≈28 ago)** · ICA censo pecuario (revisar) | 1017-1026, 5001, 1200, 1202-1216 |
| Septiembre | **EEVV definitivo (≈24 sep)** · **Medicina Legal definitivo (≈19-22 sep)** · FNG ciclo I | EEVV (13), ML (9) |
| Octubre | IDEAM calidad del aire (≈19 oct) · FURAG (≈27 oct) · MinTIC T2 | 3506-3511, 4006, 4109, 4110 |
| Noviembre | INS SIVIGILA anual e IRCA (≈3-4 nov) · MEN estadísticas (≈13 nov) · UNGRD (≈6 nov) · ESAG III trim | 21 SIVIGILA, 3208-3209, 8 MEN, 3305, 3308 |
| Diciembre | DNP IDF (sin fecha fija) · MinVivienda SGP-APSB · CORPOBOYACÁ (semestral) · revisión anual de las fuentes C (SIC, HECAA, OCyT, CPE, Última Milla, UPME, DataIcfes) · versión de las proyecciones DANE | 1504, 1506, 3201-3206, 3501-3503, CORPOBOYACÁ (12), C de CTeI |

Cada cuatro años, en noviembre de 2027, toca Registraduría (5501, 5502) y Consejos Territoriales de Planeación (5503).

## Ruta por grupo de fuente

### A · API (datos.gov.co / Socrata)

#### INS-SIVIGILA — INS · SIVIGILA, casos notificados por evento, semana y municipio

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/wns8-p38i.json`
- **Frecuencia:** Anual · **última publicación:** 03/11/2026 (dato 2024 completo) · **próxima esperada:** ≈ nov-2027 (dato 2025)
- **Alimenta 21 indicador(es):** 2200, 2203, 2204, 2207, 2208, 2210, 2211, 2215, 2216, 2300, 2303, 2304, 2405, 2406, 2409, 2412, 2700, 2701, 5102, 5800, 5801
- **Consulta para el motor ETL:** `$query=SELECT ano, cod_eve, nombre_evento, municipio_ocurrencia, sum(conteo) AS casos WHERE upper(departamento_ocurrencia) like '%BOYAC%' GROUP BY ano, cod_eve, nombre_evento, municipio_ocurrencia`
- **Acción:** Conectar al motor ETL (anual) para la serie consolidada; el año en curso llega de la Secretaría de Salud (microdato SIVIGILA, va_sispro).
- **Nota:** El portal (2025-2026 vía Secretaría) va por delante de la API nacional. Los microdatos traen identificadores: solo agregados.

#### CORPOBOYACA — CORPOBOYACÁ · capas y expedientes (áreas protegidas, concesiones, vertimientos, aprovechamiento forestal)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/wq55-vdbj.json  ·  acrw-g46v aguas subterráneas; uczx-ekks vertimientos; y6sj-pg3y aprovechamiento forestal; ess2-dxwg expedientes misionales`
- **Frecuencia:** Anual/semestral · **última publicación:** 03/06/2026 (SIRAP); 06/05/2026 (aguas subterráneas); 28/04/2026 (vertimientos); 31/03/2026 (forestal) · **próxima esperada:** 2027
- **Alimenta 12 indicador(es):** 3101, 3102, 3103, 3104, 3105, 3106, 3211, 3212, 3213, 3301, 3302, 3303 · **desactualizados: 1**
- **Consulta para el motor ETL:** `Descarga completa del conjunto (sin filtro: ya es de la jurisdicción) y agregación por municipio y año.`
- **Acción:** Conectar al motor ETL (semestral).
- **Nota:** Las capas geográficas (humedales, páramos, rondas) son estáticas: revisar cada 2-3 años.

#### ML-DEF — Medicina Legal · cifras definitivas 2015-2024 (violencia intrafamiliar, homicidios, suicidios, delito sexual, violencia de pareja)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/ers2-kerr.json  ·  vtub-3de2 homicidios; f75u-mirk suicidios; hyqu-diue delito sexual; 9fs6-37ea pareja; preliminar: 2kpj-cktv (fatales) y 79dd-d24f (no fatales) a sep-2026`
- **Frecuencia:** Anual (definitivo) / mensual (preliminar) · **última publicación:** 22/09/2025 (definitivo 2024); 24/11/2026 (preliminar a sep-2026) · **próxima esperada:** ≈ sep-2027 (definitivo 2025 y 2026)
- **Alimenta 9 indicador(es):** 2401, 2403, 2404, 2704, 2705, 2706, 5802, 5803, 5804 · **desactualizados: 1**
- **Consulta para el motor ETL:** `$query=SELECT a_o_del_hecho, mes_del_hecho, municipio_del_hecho_dane, sexo_de_la_victima, ciclo_vital, count(*) AS casos WHERE upper(departamento_del_hecho_dane) like '%BOYAC%' GROUP BY a_o_del_hecho, mes_del_hecho, municipio_del_hecho_dane, sexo_de_la_victima, ciclo_vital`
- **Acción:** Conectar al motor ETL: preliminar mensual (2kpj-cktv / 79dd-d24f) y definitivo anual. Microdato por persona: publicar solo agregados.
- **Nota:** La web de Medicina Legal respondió 403. Boyacá preliminar: 584 fatales 2025 y 457 a sep-2026; 6.059 no fatales 2025 y 4.453 a sep-2026.

#### MEN-EST — MEN · Estadísticas de educación preescolar, básica y media por municipio

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/nudc-7mev.json  ·  departamental: ji8i-4anb`
- **Frecuencia:** Anual · **última publicación:** 13/11/2025 (dato 2024) · **próxima esperada:** ≈ nov/dic-2026 (dato 2025)
- **Alimenta 8 indicador(es):** 2103, 2105, 2107, 2108, 2109, 2110, 5300, 5301
- **Consulta para el motor ETL:** `$query=SELECT a_o, c_digo_municipio, municipio, cobertura_neta, cobertura_bruta, deserci_n, aprobaci_n, reprobaci_n, repitencia WHERE upper(departamento) like '%BOYAC%'`
- **Acción:** Conectar al motor ETL (anual) para la serie nacional comparable; el año corriente sigue llegando por la Secretaría de Educación (SIMAT).
- **Nota:** El portal (libro vigente con Tunja, Duitama y Sogamoso) ya tiene 2025, por delante de la API.

#### IDEAM-AIRE — IDEAM · Calidad del aire en Colombia (promedio anual por estación, SISAIRE)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/kekd-7v7h.json`
- **Frecuencia:** Anual · **última publicación:** 19/10/2026 (dato 2025) · **próxima esperada:** ≈ oct-2027
- **Alimenta 6 indicador(es):** 3506, 3507, 3508, 3509, 3510, 3511
- **Consulta para el motor ETL:** `$query=SELECT a_o, nombre_del_municipio, estaci_n, variable, promedio, excedencias_limite_actual WHERE upper(nombre_del_departamento) like '%BOYAC%'`
- **Acción:** Conectar al motor ETL (anual).
- **Nota:** sisaire.ideam.gov.co responde, pero la API abierta es más simple.

#### CGR-CUIPO — CGR · CUIPO, ejecución de ingresos y gastos de entidades territoriales

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/9axr-9gnb.json  ·  gastos: 4f7r-epif`
- **Frecuencia:** Trimestral · **última publicación:** 23-24/11/2026 (periodo 20260901 = III trim 2026) · **próxima esperada:** feb/mar-2027 (IV trim 2026)
- **Alimenta 5 indicador(es):** 1500, 1501, 1502, 1503, 1505
- **Consulta para el motor ETL:** `$query=SELECT periodo, codigo_entidad, nombre_entidad, cuenta, nombre_cuenta, sum(recaudo_vac_ss + recaudo_vac_cs + recaudo_van_ss + recaudo_van_cs) AS recaudo WHERE periodo='20251201' AND starts_with(codigo_entidad,'215') GROUP BY periodo, codigo_entidad, nombre_entidad, cuenta, nombre_cuenta`
- **Acción:** Conectar al motor ETL (trimestral); el cierre anual es el periodo AAAA1201. Validar el filtro de entidades de Boyacá (código CHIP).
- **Nota:** Es la fuente que hoy alimenta el CIFFIT del DNP. La consulta de gastos (4f7r-epif) tardó más de 90 s: usar $where por entidad y paginar.

#### ADRES-BDUA — ADRES · BDUA régimen subsidiado y contributivo (afiliados)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/d7a5-cnra.json  ·  contributivo: tq4m-hmg2`
- **Frecuencia:** Mensual · **última publicación:** 06/12/2026 (foto del mes; sin columna de fecha) · **próxima esperada:** Mensual
- **Alimenta 5 indicador(es):** 2214, 2217, 2410, 2411, 5103
- **Consulta para el motor ETL:** `$query=SELECT mnc_nombre, tps_gnr_nombre, tps_grp_etr_id, sum(cantidad) AS afiliados WHERE dpr_nombre='BOYACA' GROUP BY mnc_nombre, tps_gnr_nombre, tps_grp_etr_id`
- **Acción:** Conectar al motor ETL (mensual) y guardar la foto de diciembre como cierre anual (la API no trae histórico).
- **Nota:** Boyacá contributivo: 479.352 afiliados en la foto de dic-2026.

#### UARIV — UARIV · Cifras de víctimas por hecho victimizante, municipal

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/9qih-4vkc.json`
- **Frecuencia:** Mensual · **última publicación:** 12/11/2026 (corte 31/10/2026) · **próxima esperada:** Mensual
- **Alimenta 3 indicador(es):** 2402, 2702, 5702
- **Consulta para el motor ETL:** `$query=SELECT fecha_corte, ciudad_municipio, hecho, sexo, ciclo_vital, sum(per_ocu) AS personas WHERE upper(estado_depto) like '%BOYAC%' AND fecha_corte='31/10/2026' GROUP BY fecha_corte, ciudad_municipio, hecho, sexo, ciclo_vital`
- **Acción:** Conectar al motor ETL (mensual).
- **Nota:** cifras.unidadvictimas.gov.co respondió 500; la API sí funciona. fecha_corte es texto dd/mm/aaaa: filtrar por igualdad.

#### MINCIENCIAS — Minciencias · grupos e investigadores reconocidos; Publindex

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/hrhc-c4wu.json  ·  investigadores: bqtm-4y2h; Publindex: mwmn-inyg`
- **Frecuencia:** Por convocatoria (≈ bienal) · **última publicación:** 25/09/2022 (convocatoria 2021); Publindex 2022 · **próxima esperada:** Sin carga nueva en datos.gov.co
- **Alimenta 3 indicador(es):** 4120, 4121, 4122
- **Consulta para el motor ETL:** `$query=SELECT ano_convo, nme_clasificacion_gr, count(*) AS grupos WHERE upper(nme_departamento_gr) like '%BOYAC%' GROUP BY ano_convo, nme_clasificacion_gr`
- **Acción:** La API está congelada en la convocatoria 2021: pedir a Minciencias los resultados de la última convocatoria o descargarlos de la web.
- **Nota:** No se verificó si ya hay una convocatoria posterior publicada en la web de Minciencias.

#### ARN — ARN · Población en reincorporación y desmovilizados

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/jenm-aku6.json  ·  desmovilizados: uea5-is6n`
- **Frecuencia:** Mensual · **última publicación:** 30/11/2026 (corte 31/10/2026) · **próxima esperada:** Mensual
- **Alimenta 2 indicador(es):** 5700, 5701
- **Consulta para el motor ETL:** `$query=SELECT fechacorte, municipio_de_residencia, sexo, grupoetario, count(*) AS personas WHERE upper(departamento_de_residencia) like '%BOYAC%' GROUP BY fechacorte, municipio_de_residencia, sexo, grupoetario`
- **Acción:** Conectar al motor ETL (mensual).
- **Nota:** Microdato por persona: solo agregados.

#### CRC-POSTDATA — CRC · Postdata (telefonía fija por segmento y proveedor)

- **Acceso:** A · inferido
- **URL / consulta:** `https://www.datos.gov.co/d/a56w-kxax (federado a postdata.gov.co)`
- **Frecuencia:** Trimestral · **última publicación:** Federado (24/07/2026); no probado · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 4112, 4119
- **Acción:** Probar la API de Postdata y conectar.

#### INS-IRCA — INS · Calidad del agua para consumo humano (IRCA municipal)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/nxt2-39c3.json`
- **Frecuencia:** Anual · **última publicación:** 03/11/2026 (dato 2025) · **próxima esperada:** ≈ nov-2027
- **Alimenta 2 indicador(es):** 3208, 3209
- **Consulta para el motor ETL:** `$query=SELECT a_o, municipio, irca, ircaurbano, ircarural, nivel_de_riesgo WHERE upper(departamento) like '%BOYAC%'`
- **Acción:** Conectar al motor ETL (anual).

#### UNGRD — UNGRD · Emergencias reportadas (V2)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/2343-nuqp.json`
- **Frecuencia:** Anual (declarada) · **última publicación:** 06/11/2026 (Boyacá: último evento 25/12/2025) · **próxima esperada:** ≈ nov-2027
- **Alimenta 2 indicador(es):** 3305, 3308
- **Consulta para el motor ETL:** `$query=SELECT date_extract_y(fecha) AS ano, municipio, evento, count(*) AS eventos, sum(familias) AS familias WHERE upper(departamento) like '%BOYAC%' GROUP BY ano, municipio, evento`
- **Acción:** Conectar al motor ETL (anual).

#### UPRA-EVA — UPRA · Evaluaciones Agropecuarias Municipales (EVA) 2019-2025, base agrícola

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/uejq-wxrr.json`
- **Frecuencia:** Anual · **última publicación:** 28/08/2026 (rowsUpdatedAt) · **próxima esperada:** ago-2027 (dato 2026)
- **Alimenta 1 indicador(es):** 1200 · **desactualizados: 1**
- **Consulta para el motor ETL:** `$query=SELECT a_o, periodo, municipio, cultivo, sum(rea_sembrada) AS sembrada, sum(rea_cosechada) AS cosechada, sum(producci_n) AS produccion WHERE upper(departamento) like '%BOYAC%' GROUP BY a_o, periodo, municipio, cultivo`
- **Acción:** Conectar al motor ETL (anual, septiembre).
- **Nota:** Boyacá: 2025 con 2.709 filas (periodos 2025, 2025A, 2025B).

#### ANH-PROD — ANH · Producción fiscalizada de crudo y gas (consolidada)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/fdvb-hsrf.json  ·  gas: 5dux-bfvx`
- **Frecuencia:** Mensual (carga trimestral) · **última publicación:** 02/06/2026 (Boyacá hasta mar-2026) · **próxima esperada:** Carga trimestral
- **Alimenta 1 indicador(es):** 1302 · **desactualizados: 1**
- **Consulta para el motor ETL:** `$query=SELECT vigencia, mes, municipio, campo, sum(produccion_bls) AS barriles WHERE upper(departamento) like '%BOYAC%' GROUP BY vigencia, mes, municipio, campo  (gas: 5dux-bfvx, sum(produccionkpc))`
- **Acción:** Conectar al motor ETL (trimestral).

#### ANM-REG — ANM · Volumen de explotación de minerales asociados a pagos de regalías

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/r85m-vv6c.json`
- **Frecuencia:** Trimestral · **última publicación:** 07/12/2026 · **próxima esperada:** mar-2027
- **Alimenta 1 indicador(es):** 1303 · **desactualizados: 1**
- **Consulta para el motor ETL:** `$query=SELECT a_o_liquidado, trimestre, nombre_municipio, recurso_natural, unidad_medida, sum(volumenes_de_explotacion) AS volumen WHERE upper(nombre_departamento) like '%BOYAC%' GROUP BY a_o_liquidado, trimestre, nombre_municipio, recurso_natural, unidad_medida`
- **Acción:** Conectar al motor ETL (trimestral).
- **Nota:** 2026 parcial.

#### GOB-PITS — Gobernación de Boyacá · Visitas a Puntos de Información Turística (PITs)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/vaev-r5if.json`
- **Frecuencia:** Semestral (declarada) · **última publicación:** 15/11/2024 (último dato 2024) · **próxima esperada:** Sin carga desde nov-2024
- **Alimenta 1 indicador(es):** 1601
- **Consulta para el motor ETL:** `$query=SELECT ano, mes, punto_de_informacion, pais_de_procedencia, motivo_del_viaje, sum(cantidad_de_viajeros) AS viajeros GROUP BY ano, mes, punto_de_informacion, pais_de_procedencia, motivo_del_viaje`
- **Acción:** Conectar al motor ETL y pedir a la Secretaría de Turismo que mantenga la carga en datos.gov.co.
- **Nota:** La fuente está detenida: el portal está al día con lo publicado.

#### FURAG — Función Pública · FURAG (Índice de Gobierno Digital por entidad)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/daed-z4fw.json`
- **Frecuencia:** Anual · **última publicación:** 27/10/2026 (vigencia 2025) · **próxima esperada:** ≈ oct-2027 (vigencia 2026)
- **Alimenta 1 indicador(es):** 4006
- **Consulta para el motor ETL:** `$query=SELECT vigencia, entidad, indice, puntaje_entidad WHERE upper(indice) like '%GOBIERNO DIGITAL%' AND upper(entidad) like '%BOYAC%'`
- **Acción:** Conectar al motor ETL (anual) y calcular la mediana departamental.
- **Nota:** La ficha enlaza la Cuenta Satélite TIC, pero el dato es FURAG.

#### MINTIC-ACC — MinTIC · Accesos fijos a Internet por municipio y población

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/tvzi-ba2g.json`
- **Frecuencia:** Trimestral · **última publicación:** 27/10/2026 (2026-T2) · **próxima esperada:** ≈ ene-2027 (2026-T3)
- **Alimenta 1 indicador(es):** 4109
- **Consulta para el motor ETL:** `$query=SELECT anno, trimestre, municipio, sum(accesos_fijos_internet) AS accesos, sum(poblacion_dane) AS poblacion WHERE upper(departamento) like '%BOYAC%' GROUP BY anno, trimestre, municipio`
- **Acción:** Ya documentado en docs/indicadores/ctei/api/: conectar al motor ETL (trimestral).

#### MINTIC-TV — MinTIC · Conexiones a televisión por suscripción y comunitaria

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/ffkc-t46b.json`
- **Frecuencia:** Trimestral · **última publicación:** 26/10/2026 (2026-T2) · **próxima esperada:** ≈ ene-2027
- **Alimenta 1 indicador(es):** 4110 · **desactualizados: 1**
- **Consulta para el motor ETL:** `$query=SELECT anno, trimestre, municipio, modalidad, sum(numero_total_conexiones) AS conexiones WHERE upper(departamento) like '%BOYAC%' GROUP BY anno, trimestre, municipio, modalidad`
- **Acción:** Conectar al motor ETL (trimestral).

#### MINTIC-MOV — MinTIC · Cobertura municipal del servicio móvil

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/n7id-jqee.json`
- **Frecuencia:** Trimestral · **última publicación:** 17/11/2026 (2026-T2) · **próxima esperada:** ≈ feb-2027
- **Alimenta 1 indicador(es):** 4120
- **Consulta para el motor ETL:** `$query=SELECT anno, trimestre, municipio, proveedor, cobertura_4g, cobertura_5g WHERE upper(departamento) like '%BOYAC%'`
- **Acción:** Conectar al motor ETL (trimestral).

#### MINTIC-VEL — MinTIC · Accesos fijos por proveedor, tecnología y velocidad

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/hwrp-3su3.json`
- **Frecuencia:** Trimestral · **última publicación:** 26/10/2026 (rowsUpdatedAt; la consulta de periodo agotó tiempo / 503) · **próxima esperada:** ≈ ene-2027
- **Alimenta 1 indicador(es):** 4121
- **Consulta para el motor ETL:** `$query=SELECT anno, trimestre, municipio, avg(velocidad_bajada) AS vel_bajada, sum(accesos_fijos_internet) AS accesos WHERE codigo_dane_departamento='15' GROUP BY anno, trimestre, municipio`
- **Acción:** Conectar al motor ETL (trimestral) con filtro por código y paginado.
- **Nota:** Conjunto grande: la consulta agregada respondió 503/timeout el 14-dic.

#### MINDEF-INF — MinDefensa · Delitos informáticos (SIEDCO)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/4v6r-wu98.json`
- **Frecuencia:** Mensual · **última publicación:** 17/11/2026 (Boyacá hasta oct-2026) · **próxima esperada:** Mensual
- **Alimenta 1 indicador(es):** 4123
- **Consulta para el motor ETL:** `$query=SELECT date_trunc_ym(fecha_hecho) AS mes, municipio, descripcion_conducta, sum(cantidad) AS casos WHERE upper(departamento) like '%BOYAC%' GROUP BY mes, municipio, descripcion_conducta`
- **Acción:** Conectar al motor ETL (mensual); reemplaza la base entregada por la Secretaría de Gobierno.

#### MINCULT — MinCulturas · Espacios de las artes, las culturas y los saberes (incluye museos)

- **Acceso:** A · verificado (petición real)
- **URL / consulta:** `https://www.datos.gov.co/resource/te39-v28f.json`
- **Frecuencia:** Diaria · **última publicación:** 14/12/2026 · **próxima esperada:** Diaria
- **Alimenta 1 indicador(es):** 4123
- **Consulta para el motor ETL:** `$query=SELECT municipio, nombre_del_lugar, tipo_lugar, latitud, longitud WHERE upper(departamento) like '%BOYAC%' AND tipo_lugar='Museo / Entidad Museal'`
- **Acción:** Conectar al motor ETL (mensual). Reemplaza el enlace de SINIC (404).
- **Nota:** Boyacá: 61 museos / entidades museales.


### B · Archivo con URL estable (DANE y DNP)

#### DANE-ECV — DANE · Encuesta Nacional de Calidad de Vida (ECV), anexo departamental

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/ECV/anex-ECV-{AAAA}.xlsx (y anex-ECV-Sexo-{AAAA}.xlsx)`
- **Frecuencia:** Anual · **última publicación:** 20/04/2026 (dato 2025) · **próxima esperada:** abr-2027 (dato 2026)
- **Alimenta 48 indicador(es):** 1119, 1120, 1121, 1122, 1123, 1124, 1125, 1126, 1127, 1128, 1129, 1130, 1131, 1132, 1133, 1134, 1135, 1136, 1137, 1138, 1139, 1140, 1141, 1142, 1143, 1144, 1145, 1146, 1147, 1148, 1149, 1150, 1151, 1152, 1153, 1154, 1155, 1156, 1157, 1158, 1159, 1160, 1161, 1162, 1163, 1164, 1165, 2501 · **desactualizados: 1**
- **Acción:** Descarga programada anual (abril).
- **Nota:** Patrón verificado con 2024 (23/04/2025) y 2025 (20/04/2026).

#### DANE-IPM — DANE · Pobreza multidimensional departamental (IPM, base ECV)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/PM/anex-PMultidimensional-Departamental-{AAAA}.xlsx`
- **Frecuencia:** Anual · **última publicación:** 14/04/2026 (dato 2025) · **próxima esperada:** abr-2027 (dato 2026)
- **Alimenta 19 indicador(es):** 1000, 1001, 1002, 1003, 1004, 1005, 1006, 1007, 1008, 1009, 1010, 1011, 1012, 1013, 1014, 1015, 1016, 2502, 5002 · **desactualizados: 2**
- **Acción:** Descarga programada anual (abril) y transformación de la hoja departamental; sin API.
- **Nota:** Patrón estable verificado con 2024 (22/04/2025) y 2025 (14/04/2026). El IPM por sexo del jefe de hogar sale del anexo nacional anex-PMultidimensional-{AAAA}.xlsx.

#### DANE-ECVC — DANE · ECV, anexo de población campesina

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/ECV/anex-Campesinos-ECV-{AAAA}.xlsx`
- **Frecuencia:** Anual · **última publicación:** 18/06/2026 (dato 2025) · **próxima esperada:** jun-2027 (dato 2026)
- **Alimenta 19 indicador(es):** 1101, 1102, 1103, 1104, 1105, 1106, 1107, 1108, 1109, 1110, 1111, 1112, 1113, 1114, 1115, 1116, 1117, 1118, 2500 · **desactualizados: 1**
- **Acción:** Descarga programada anual (junio).
- **Nota:** Patrón verificado con 2024 (19/06/2025) y 2025 (18/06/2026).

#### DANE-EEVV — DANE · Estadísticas vitales (nacimientos y defunciones)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/index.php/estadisticas-por-tema/salud/nacimientos-y-defunciones/nacimientos/nacimientos-{AAAA} → /files/operaciones/EEVV/{AAAA}/{dd-mmm-AAAA}/anex-EEVV-NacimientosCuadroAcumulado-{AAAA}.xlsx; microdatos en microdatos.dane.gov.co`
- **Frecuencia:** Trimestral (preliminar) / anual (definitivo) · **última publicación:** 24/09/2026 (definitivo 2025; preliminar I-II trim 2026) · **próxima esperada:** dic-2026 (preliminar III trim 2026); sep-2027 (definitivo 2026)
- **Alimenta 13 indicador(es):** 2202, 2205, 2206, 2209, 2212, 2213, 2400, 2407, 2408, 5100, 5101, 5200, 5201
- **Acción:** Descarga programada trimestral con lectura de la página (scraping del enlace).
- **Nota:** La carpeta del anexo lleva la fecha de publicación: hay que leer la página para obtener el enlace (no es URL fija).

#### DANE-PM — DANE · Pobreza monetaria departamental (GEIH)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/PM/anex-PMDepartamental-{AAAA}.xlsx (por sexo: anex-PMEnfoqueDiferencial-{AAAA}.xlsx)`
- **Frecuencia:** Anual · **última publicación:** 12/08/2026, corregido 13/08/2026 (dato 2025) · **próxima esperada:** ago-2027 (dato 2026)
- **Alimenta 11 indicador(es):** 1017, 1018, 1019, 1020, 1021, 1022, 1023, 1024, 1025, 1026, 5001 · **desactualizados: 11**
- **Acción:** Descarga programada anual (agosto-septiembre).
- **Nota:** Patrón verificado con 2024 (01/09/2025) y 2025 (13/08/2026).

#### MINTIC-ECV — MinTIC ontic sobre DANE ECV (indicadores TIC de hogares)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `Origen: https://www.dane.gov.co/files/operaciones/ECV/anex-ECV-{AAAA}.xlsx (cuadros TIC) y anex-Campesinos-ECV-{AAAA}.xlsx; ontic los republica`
- **Frecuencia:** Anual · **última publicación:** 20/04/2026 (ECV 2025); 18/06/2026 (campesinos 2025) · **próxima esperada:** abr-2027
- **Alimenta 9 indicador(es):** 4101, 4102, 4103, 4104, 4105, 4106, 4107, 4108, 4111
- **Acción:** Tomar directo del anexo DANE (descarga programada) en vez del ontic.

#### DANE-PIB — DANE · Cuentas departamentales (PIB departamental)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/PIB/anex-PIBDep-departamento-{AAAA}pr.xlsx; anex-PIBDep-Activecono-{AAAA}pr.xlsx; anex-PIBDep-ValorAgreMuni-2011-{AAAA-1}p.xlsx`
- **Frecuencia:** Anual · **última publicación:** 03/07/2026 (dato 2025pr) · **próxima esperada:** jun/jul-2027 (dato 2026pr)
- **Alimenta 4 indicador(es):** 1401, 1402, 1403, 1404
- **Acción:** Descarga programada anual (julio).
- **Nota:** Patrón verificado con 2024pr (30/05/2025) y 2025pr (03/07/2026). Valor agregado municipal llega a 2024p.

#### DANE-PROY — DANE · Proyecciones de población municipales por área, sexo y edad (CNPV 2018)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/censo2018/proyecciones-de-poblacion/Municipal/PPED-AreaSexoEdadMun-2018-2042_VP.xlsx (131,6 MB; no se descargó)`
- **Frecuencia:** Irregular (versiones) · **última publicación:** 08/08/2025 (versión VP 2018-2042) · **próxima esperada:** Sin fecha (nueva versión con próximo censo / ajustes)
- **Alimenta 3 indicador(es):** 2000, 2416, 5000
- **Acción:** Revisar versión una vez al año; descarga manual (131 MB).
- **Nota:** Archivo pesado: solo se registró URL y tamaño (HEAD). La serie del portal llega a 2031; no se pudo confirmar si usa la versión VP de agosto 2025.

#### DANE-COMEX — DANE · Comercio exterior (exportaciones e importaciones)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/EXPORTACIONES/anex-EXPORTACIONES-{mes}{AAAA}.xlsx; /files/operaciones/IMP/anex-IMP-OrigenImpo-{mes}{AAAA}.xlsx`
- **Frecuencia:** Mensual · **última publicación:** 03/12/2026 (exportaciones oct-2026); 18/11/2026 (importaciones sep-2026) · **próxima esperada:** ene-2027 (exportaciones nov-2026)
- **Alimenta 2 indicador(es):** 1300, 1301 · **desactualizados: 2**
- **Acción:** Descarga programada mensual; para minería filtrar capítulos 25-27 y 71.
- **Nota:** Se reemplaza el anexo del mes anterior (404 para sep-2026). El detalle por departamento de origen y subpartida requiere los cuadros de salida o microdatos.

#### DANE-ESAG — DANE · Encuesta de Sacrificio de Ganado (ESAG)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://www.dane.gov.co/files/operaciones/ESAG/anex-ESAG-{I|II|III|IV}trim{AAAA}.xlsx`
- **Frecuencia:** Trimestral · **última publicación:** 10/11/2026 (III trim 2026) · **próxima esperada:** feb-2027 (IV trim 2026)
- **Alimenta 1 indicador(es):** 1201 · **desactualizados: 1**
- **Acción:** Descarga programada trimestral (feb, may, ago, nov).
- **Nota:** El anexo del trimestre anterior se retira (404 para IItrim2026): solo vive el último.

#### DNP-IDF — DNP · Índice de Desempeño Fiscal (nueva metodología)

- **Acceso:** B · verificado (petición real)
- **URL / consulta:** `https://colaboracion.dnp.gov.co/CDT/Desarrollo%20Territorial/Desempeno_Fiscal/ (enlazado desde dnp.gov.co › información fiscal y financiera)`
- **Frecuencia:** Anual · **última publicación:** IDF municipios y departamentos 2024 (presentaciones publicadas) · **próxima esperada:** ≈ nov/dic-2026 o 1er trim 2027 (IDF 2025)
- **Alimenta 1 indicador(es):** 1504
- **Acción:** Descarga manual anual.
- **Nota:** Los nombres de archivo no siguen un patrón fijo (ResultadosIDF_Nueva_MetodologIa_2023_Act.xlsx, …). Revisar la página.


### C · Página web, descarga manual

#### ICA-CENSO — ICA · Censo pecuario nacional (inventario y predios por especie)

- **Acceso:** C · verificado (petición real)
- **URL / canal:** https://www.ica.gov.co/areas/pecuaria/servicios/epidemiologia-veterinaria/censos-2016/censo-2018 (páginas por especie y año, p. ej. …/boletines-seccionales/censos-porcinos-2025.aspx)
- **Frecuencia:** Anual · **última publicación:** Censo pecuario 2025 publicado (página lista «CENSO PECUARIO AÑO 2025») · **próxima esperada:** 2027 (censo 2026)
- **Alimenta 15 indicador(es):** 1202, 1203, 1204, 1205, 1206, 1207, 1208, 1209, 1210, 1211, 1212, 1213, 1214, 1215, 1216 · **desactualizados: 15**
- **Acción:** Descarga manual anual; bovinos/bufalinos por API (cea5-4ctf).
- **Nota:** La URL cambia cada año y por especie. Para bovinos hay alternativa por API: FNG cea5-4ctf (vacunación, semestral, Boyacá 2026 ciclo I).

#### MINVIVIENDA — MinVivienda · Monitoreo SGP-APSB (cobertura, continuidad, tratamiento, IRCA, disposición final)

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://www.minvivienda.gov.co/ (informes de monitoreo SGP-APSB por municipio)
- **Frecuencia:** Anual · **última publicación:** Sitio responde (200); informes 2020-2025 ya cargados · **próxima esperada:** sin fecha
- **Alimenta 9 indicador(es):** 3201, 3202, 3203, 3204, 3205, 3206, 3501, 3502, 3503 · **desactualizados: 2**
- **Acción:** Descarga manual anual (informes de monitoreo); IRCA por API alterna nxt2-39c3.

#### DANE-ENTIC — DANE · ENTIC Hogares (vía ontic)

- **Acceso:** C · inferido
- **URL / canal:** https://ontic.mintic.gov.co/ (ENTIC Hogares)
- **Frecuencia:** Bienal/irregular · **última publicación:** No verificado · **próxima esperada:** sin fecha
- **Alimenta 3 indicador(es):** 4113, 4114, 4115
- **Acción:** Revisión manual anual.

#### INS-PORTAL — INS · Portal SIVIGILA (microdatos por evento)

- **Acceso:** C · verificado (petición real)
- **URL / canal:** https://portalsivigila.ins.gov.co/ · consolidado abierto: wns8-p38i (2024)
- **Frecuencia:** Anual · **última publicación:** Portal responde (200); API abierta llega a 2024 · **próxima esperada:** sin fecha
- **Alimenta 3 indicador(es):** 3401, 3402, 3403
- **Acción:** Descarga manual anual; API para validar.

#### REGISTRADURIA — Registraduría · resultados electorales (alcaldías y concejos)

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://www.registraduria.gov.co/ (respondió 403 a la consulta automática)
- **Frecuencia:** Cuatrienal · **última publicación:** Elecciones territoriales oct-2023 · **próxima esperada:** Elecciones territoriales oct-2027
- **Alimenta 2 indicador(es):** 5501, 5502
- **Acción:** Actualización manual tras cada elección (nov-2027).

#### SIC-PI — SIC · CIGEPI, estadísticas de propiedad industrial

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://sedeelectronica.sic.gov.co/temas/propiedad-industrial/cigepi/estadisticas-propiedad-industrial
- **Frecuencia:** Anual/trimestral · **última publicación:** Página responde (200) sin anexos descargables enlazados · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 4000, 4001
- **Acción:** Descarga manual anual (tablero CIGEPI).

#### DANE-C600 — DANE · Educación formal (C-600), bienes TIC de sedes (vía ontic)

- **Acceso:** C · inferido
- **URL / canal:** https://ontic.mintic.gov.co/portal/Secciones/Indicadores/Educacion-digital/
- **Frecuencia:** Anual · **última publicación:** No verificado · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 4116, 4117
- **Acción:** Revisión manual anual.

#### MINTIC-WEB — MinTIC · ColombiaTIC (Computadores para Educar, Última Milla)

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://colombiatic.mintic.gov.co/679/w3-propertyvalue-36665.html · …-188411.html
- **Frecuencia:** Irregular · **última publicación:** Página responde (200); datos.gov.co pyqj-s96k (CPE) congelado en 2022 · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 4118, 4121
- **Acción:** Solicitud/descarga manual semestral.

#### UPME-SIMEC — UPME · SIMEC, Índice de Cobertura de Energía Eléctrica (ICEE)

- **Acceso:** C · falló
- **URL / canal:** https://www1.upme.gov.co/simec/ (no resolvió el 14-dic)
- **Frecuencia:** Anual · **última publicación:** Sitio no disponible · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 3504, 3505
- **Acción:** Descarga manual anual.

#### ANM-ACC — ANM · Emergencias / accidentalidad minera

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://www.anm.gov.co/ (estadísticas de emergencias mineras)
- **Frecuencia:** Anual (boletines) · **última publicación:** Sitio responde; no se ubicó anexo descargable · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 1304
- **Acción:** Solicitud o descarga manual anual; hoy llega por correo de la Secretaría.

#### CPC-IDC — Consejo Privado de Competitividad · Índice Departamental de Competitividad

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://compite.com.co/indice-departamental-de-competitividad/
- **Frecuencia:** Anual (≈ junio) · **última publicación:** Edición 2025 (no se encontró enlace de descarga en la página) · **próxima esperada:** ≈ jun-2027
- **Alimenta 1 indicador(es):** 1400
- **Acción:** Descarga manual anual.

#### DNP-MDM — DNP · Medición del Desempeño Municipal (MDM)

- **Acceso:** C · verificado (petición real)
- **URL / canal:** https://www.datos.gov.co/resource/nkjx-rsq7.json (solo hasta 2020) · portal DNP/TerriData para años recientes
- **Frecuencia:** Anual · **última publicación:** datos.gov.co congelado en 2020 (rowsUpdatedAt 21/02/2022) · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 1506
- **Acción:** Descarga manual anual desde DNP/TerriData.
- **Nota:** TerriData (terridata.dnp.gov.co) responde 200 pero no tiene API documentada; descarga masiva manual por dimensión.

#### ICFES — ICFES · Resultados Saber 11 (agregados por establecimiento/municipio)

- **Acceso:** C · verificado (petición real)
- **URL / canal:** https://www.icfes.gov.co/investigaciones/data-icfes/ (DataIcfes) · datos.gov.co kgxf-xxbe llega solo a 2022-4
- **Frecuencia:** Semestral/anual · **última publicación:** datos.gov.co: periodo 20224 (rowsUpdatedAt 23/08/2023) · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 2101
- **Acción:** Descarga manual anual desde DataIcfes.
- **Nota:** La API abierta está congelada en 2022; los años recientes se bajan de DataIcfes (registro gratuito).

#### MEN-HECAA — MEN · HECAA/SNIES, programas de educación superior

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://hecaa.mineducacion.gov.co/consultaspublicas/programas
- **Frecuencia:** Continua · **última publicación:** Consulta pública responde (200) · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 4002
- **Acción:** Exportación manual semestral desde la consulta pública.
- **Nota:** datos.gov.co 5wck-szir (matrícula) solo llega a 2021 para Boyacá.

#### OCYT — Minciencias / OCyT · inversión en ACTI e I+D

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://minciencias.gov.co/la-ciencia-en-cifras/proyectos-idi-informacion · https://portal.ocyt.org.co/
- **Frecuencia:** Anual · **última publicación:** No verificado (portal OCyT responde 462 bytes, aplicación JS) · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 4004
- **Acción:** Descarga manual anual del informe de indicadores de CTeI.

#### MINTIC-IBD — MinTIC · Índice de Brecha Digital

- **Acceso:** C · parcial (sitio responde, periodo no extraído)
- **URL / canal:** https://ontic.mintic.gov.co/portal/Secciones/Temas-Macro/Indice-de-Brecha-Digital/384050:Indice-de-Brecha-Digital
- **Frecuencia:** Anual · **última publicación:** Página responde; menciona 2025 · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 4100
- **Acción:** Descarga manual anual (PDF/Excel del ontic).

#### DANE-ECIRC — DANE · Reportes de economía circular

- **Acceso:** C · verificado (petición real)
- **URL / canal:** https://www.dane.gov.co/index.php/estadisticas-por-tema/ambientales/economia-circular
- **Frecuencia:** Anual · **última publicación:** Página sin anexos enlazados · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 3512
- **Acción:** Manual: revisar reporte anual.


### D · Solicitud institucional

#### MEN-SIMAT — Secretaría de Educación de Boyacá · SIMAT / PAE / infraestructura

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional (Secretaría de Educación Departamental y SED certificadas)
- **Frecuencia:** Anual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 8 indicador(es):** 2100, 2102, 2104, 2106, 2111, 2305, 2306, 2307
- **Acción:** Solicitud anual a la Secretaría (febrero, cierre SIMAT).

#### ICBF-SRPA — ICBF / Rama Judicial / Policía · Sistema de Responsabilidad Penal para Adolescentes

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional (ICBF Regional Boyacá, Consejo Seccional de la Judicatura, Policía)
- **Frecuencia:** Anual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 6 indicador(es):** 2413, 2414, 2415, 2600, 2601, 2602
- **Acción:** Solicitud anual (febrero).
- **Nota:** No hay conjunto abierto en datos.gov.co.

#### SEC-AMB — Secretaría de Ambiente y Desarrollo Sostenible de Boyacá

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional (oficio)
- **Frecuencia:** Anual · **última publicación:** Oficio 28/08/2026 · **próxima esperada:** sin fecha
- **Alimenta 3 indicador(es):** 3207, 3306, 3307
- **Acción:** Solicitud anual.

#### RLCPD — MinSalud · RLCPD y certificación de discapacidad

- **Acceso:** D · verificado (petición real)
- **URL / canal:** SISPRO (cubo RLCPD, requiere usuario) · datos.gov.co kjje-h58h congelado en 2020
- **Frecuencia:** Mensual · **última publicación:** datos.gov.co: último registro 05/08/2020 · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 2302, 5400
- **Acción:** Solicitud semestral a la Secretaría de Salud.

#### SIUCE — MEN · SIUCE (convivencia escolar)

- **Acceso:** D · inferido
- **URL / canal:** Solicitud a la Secretaría de Educación (SIUCE es de acceso restringido)
- **Frecuencia:** Anual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 2703, 5302
- **Acción:** Solicitud anual.

#### SEC-DEPTO — Secretarías de la Gobernación (Mujer, Participación, Agricultura, Ambiente, Turismo) y otras entidades por solicitud

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional / correo
- **Frecuencia:** Anual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 2 indicador(es):** 5500, 5600
- **Acción:** Solicitud anual con formato estándar.

#### SEC-SALUD — Secretaría de Salud de Boyacá · SIVIGILA/RUAF/PAI/RIPS (bases entregadas)

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional (Secretaría de Salud de Boyacá); SISPRO cubos requieren usuario
- **Frecuencia:** Mensual/semanal · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 2201
- **Acción:** Solicitud trimestral a la Secretaría de Salud; agregar antes de publicar (microdatos).
- **Nota:** cubos.sispro.gov.co no respondió (conexión rechazada); los cubos SISPRO exigen usuario institucional.

#### INDEPORTES — Indeportes Boyacá

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional
- **Frecuencia:** Anual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 2301
- **Acción:** Solicitud anual.

#### DNP-CTP — DNP / Secretaría de Planeación · Consejos Territoriales de Planeación

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional
- **Frecuencia:** Cuatrienal · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 5503
- **Acción:** Solicitud tras cada periodo de gobierno.

#### ESPB — Empresa de Servicios Públicos de Boyacá (PDA)

- **Acceso:** D · inferido
- **URL / canal:** Solicitud institucional
- **Frecuencia:** Anual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 3210
- **Acción:** Solicitud anual.

#### SEC-GOB-SIEDCO — Policía · delitos ambientales (SIEDCO, base de la Secretaría de Gobierno)

- **Acceso:** D · inferido
- **URL / canal:** Base entregada por la Secretaría de Gobierno; no se halló conjunto abierto específico
- **Frecuencia:** Mensual · **última publicación:** — · **próxima esperada:** sin fecha
- **Alimenta 1 indicador(es):** 3304
- **Acción:** Solicitud semestral; buscar conjunto MinDefensa equivalente.
