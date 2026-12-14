# Sincronización de indicadores manuales

Versión del 14 de diciembre de 2026. Complementa `docs/fuentes/ruta-actualizacion.md` (de dónde sale cada dato) y el procedimiento de entrega de información de las sectoriales (`reportes/compromisos_dic2026/11_Procedimiento_entrega_informacion_sectoriales_portal_ROB.docx`). Este documento cubre la parte que no se puede automatizar.

## Respuestas cortas

- **¿Cuántos son?** 76 de los 297 indicadores del inventario (`reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx`). De ellos, 48 son de tipo **C** (el dato está en una página web y hay que bajarlo a mano) y 28 de tipo **D** (solo llega por solicitud formal a una entidad). Cinco están retirados porque se fusionaron en otra ficha (3202, 3204, 3306, 3307 y 3512), así que quedan **71 activos**. Por observatorio: Ambiental 20, Social 19, Económico 18, CTeI 12 y Género 7.
- **¿Qué formato usan?** Uno solo: la plantilla `reportes/plantillas_indicadores/Plantilla_indicador_manual.xlsx`, con un archivo por indicador. Tiene la ficha (los 20 campos de la hoja de vida más 11 de control de entrega), los datos en formato largo con 16 columnas fijas, un diccionario con los 123 municipios y las provincias, y una hoja de validación automática.
- **¿Cómo se sincronizan?** La entidad diligencia la plantilla y la deja en SharePoint o la envía a rotpp.planeacion@boyaca.gov.co. Después el conversor `scripts/indicador_manual.py` la valida y, si pasa, genera cuatro salidas: la ficha MD, el conjunto para el tablero, las fichas de conocimiento del asistente y el registro de la carga. Con ese registro, el tablero de sincronización calcula la próxima entrega, avisa 30 días antes y marca el indicador como «desactualizado» si la entrega no llega.

## 1. Los 76 indicadores manuales por entidad o fuente

### Tipo D: por solicitud institucional (28)

| Entidad que entrega | Indicadores | Cuántos | Frecuencia de la fuente | Se pide |
|---|---|---|---|---|
| Secretaría de Educación de Boyacá (SIMAT, PAE, infraestructura) | 2100, 2102, 2104, 2106, 2111, 2305, 2306, 2307 | 8 | Anual | Anual, en febrero (cierre del SIMAT) |
| Secretaría de Educación (SIUCE, convivencia escolar) | 2703, 5302 | 2 | Anual | Anual, en febrero |
| ICBF Regional Boyacá (Sistema de Responsabilidad Penal para Adolescentes) | 2413, 2414, 2415, 2600, 2601, 2602 | 6 | Anual | Anual, en febrero |
| Secretaría de Salud de Boyacá (PAI y RLCPD) | 2201 vacunación; 2302 y 5400 certificados de discapacidad | 3 | Mensual / semanal | 2201 cada trimestre; RLCPD cada semestre |
| Secretaría de Ambiente y Desarrollo Sostenible | 3207 (3306 y 3307 retirados) | 3 | Anual | Anual, en febrero |
| Secretarías de la Mujer y de Participación | 5500, 5600 | 2 | Anual | Anual, en febrero |
| Secretaría de Gobierno (SIEDCO, Policía) | 3304 delitos ambientales | 1 | Mensual | Cada semestre |
| Empresa de Servicios Públicos de Boyacá (Plan Departamental de Aguas) | 3210 | 1 | Anual | Anual, en febrero |
| Indeportes Boyacá | 2301 | 1 | Anual | Anual, en febrero |
| Secretaría de Planeación / DNP (Consejos Territoriales de Planeación) | 5503 | 1 | Cuatrienal | Después de cada cambio de gobierno (2028) |

### Tipo C: descarga manual de una página web (48)

La entidad responsable de la entrega es la línea del observatorio, que baja el dato. La entidad productora figura como «dueño del dato» en la ficha.

| Fuente | Indicadores | Cuántos | Frecuencia | Se descarga |
|---|---|---|---|---|
| ICA · censo pecuario | 1202-1216 | 15 | Anual | Agosto (bovinos y bufalinos también por API `cea5-4ctf`) |
| MinVivienda · monitoreo SGP-APSB | 3201-3206, 3501-3503 (3202 y 3204 retirados) | 9 | Anual | Diciembre |
| INS · portal SIVIGILA | 3401, 3402, 3403 | 3 | Anual | Noviembre (la API `wns8-p38i` sirve para validar y da el total nacional) |
| DANE · ENTIC hogares (vía MinTIC) | 4113, 4114, 4115 | 3 | Bienal o irregular | Revisión anual en diciembre |
| DANE · C-600 sedes educativas | 4116, 4117 | 2 | Anual | Diciembre |
| DANE · economía circular | 3512 (retirado) | 1 | Anual | — |
| Registraduría | 5501, 5502 | 2 | Cuatrienal | Después de las elecciones de octubre de 2027 |
| SIC · propiedad industrial | 4000, 4001 | 2 | Anual o trimestral | Diciembre |
| MinTIC · web (Computadores para Educar, Última Milla) | 4118, 4121 | 2 | Irregular | Cada semestre (julio y diciembre) |
| MinTIC · índice de brecha digital | 4100 | 1 | Anual | Diciembre |
| MEN · HECAA (maestrías y doctorados) | 4002 | 1 | Continua | Cada semestre (julio y diciembre) |
| OCyT · proyectos de CTeI | 4004 | 1 | Anual | Diciembre |
| UPME · SIMEC (cobertura de energía) | 3504, 3505 | 2 | Anual | Diciembre |
| ANM · accidentalidad minera | 1304 | 1 | Anual (boletines) | Diciembre (hoy llega por correo de la Secretaría de Agricultura) |
| Consejo Privado de Competitividad · IDC | 1400 | 1 | Anual (≈ junio) | Junio |
| DNP · Medición de Desempeño Municipal | 1506 | 1 | Anual | Diciembre |
| ICFES · Saber 11 (DataIcfes) | 2101, publicado como 2212 | 1 | Semestral o anual | Diciembre |

**Por frecuencia de la fuente:** anual 60 (incluye «anual por boletines» y «anual, junio»), mensual o semanal 4, bienal o irregular 5, anual o trimestral 2, cuatrienal 3, semestral o anual 1 y continua 1.

**Por frecuencia de entrega al observatorio:** anual 63, semestral 6 (2302, 5400, 3304, 4118, 4121 y 4002), trimestral 1 (2201), bienal 3 (ENTIC) y cuatrienal 3 (5501, 5502 y 5503).

El listado completo, con el último periodo publicado y el rezago, está en el anexo al final.

## 2. Formato y canal

1. **Formato.** La plantilla `Plantilla_indicador_manual.xlsx`, una por indicador, nombrada `<código>_<corte>.xlsx` (por ejemplo `3207_2026-08.xlsx`). Se regenera con `python scripts/indicador_manual.py --plantilla`.
   - **Ficha:** los 20 campos de la hoja de vida (tabla `indicators`) y 11 de control de entrega: entidad sectorial responsable, dueño del dato (dependencia y cargo, sin nombres), tipo de acceso C o D, fecha de corte, fecha de entrega, oficio o URL de soporte, si los municipios suman el total, medida de comparación entre Boyacá y el país, valor nacional, fuente del valor nacional y si es deseable que el indicador suba o baje. Los campos con lista desplegable son observatorio, periodicidad, disponibilidad, desagregación temática y geográfica, forma de entrega, tipo de acceso, regla de suma, medida y sentido.
   - **Datos:** formato largo con las columnas Código indicador, Año, Periodo (A, S1, S2, T1-T4, M01-M12), Nivel (Departamento, Provincia, Municipio o Nacional), Código DANE, Territorio, Desagregación 1, Valor 1, Desagregación 2, Valor 2, Valor, Unidad, Numerador, Denominador, Estado del dato (Definitivo, Provisional o Pendiente) y Nota. **Cada periodo lleva siempre la fila de Boyacá (15) y la de Colombia (00).** Si la fuente aún no publica el dato nacional, la fila va con estado «Pendiente» y sin valor. Nunca se estima.
   - **Diccionario:** los 123 municipios con su código DANE y su provincia; las 13 provincias más Magdalena Medio (Puerto Boyacá, zona de manejo especial) y Distrito Fronterizo (Cubará); y las listas válidas.
   - **Validación:** fórmulas que se recalculan mientras se diligencia. Revisan campos vacíos o «ND», el código, las fechas, los periodos y niveles inválidos, los códigos DANE que no existen o no corresponden al nombre, los valores vacíos o escritos como texto, las filas de Boyacá y nacional que faltan, los repetidos y si los municipios suman el total por año. Arriba debe aparecer «LISTO PARA ENVIAR».
2. **Canal.** La entidad deja el archivo en la carpeta «Página Web» del observatorio en SharePoint (archivo de gestión) y avisa por correo a **rotpp.planeacion@boyaca.gov.co** con el oficio remisorio. En los indicadores de tipo D el oficio es obligatorio. En los de tipo C, la línea del observatorio diligencia la plantilla con la URL de descarga como soporte.
3. **Validación con el conversor.** `python scripts/indicador_manual.py <archivo.xlsx>` aplica la lista de chequeo de recibo del procedimiento (numeral 6, criterios 1 a 11) y una regla propia del estándar: la fila de Boyacá y la nacional en cada periodo. Además revisa las sumas de municipios, provincias y desagregaciones contra el total de Boyacá, la coherencia de numerador y denominador, los datos personales (correos, cédulas, celulares, desagregaciones como «nombre» o «documento»), los vínculos externos, las hojas ocultas y si el código ya publicado corresponde a otro indicador. El resultado queda en `reportes/indicadores_manuales/validacion_<archivo>.md`, con errores por fila, advertencias, datos pendientes y una muestra de filas para que una persona la coteje con la fuente (criterio 3).
   - **RECHAZADO** (código de salida 1): no se genera nada. Se devuelve el informe a la entidad, que tiene 5 días hábiles para corregir.
   - **APROBADO**: se generan las cuatro salidas y se registra la carga.
4. **Carga en el CMS.** Se sube `database/seeds/manuales/<código>.xlsx` en CMS › Tableros de datos › observatorio › «Nuevo conjunto» (Excel) o con «Reemplazar datos con un archivo» si el conjunto ya existe. El archivo tiene una sola hoja con encabezados en la primera fila y una fila por cifra, que es lo que lee `website/lib/tableros.php`. Se probó con `td_xlsx_leer`, `td_detectar_tabla` y `td_proponer_columnas`: Año se reconoce como año, Fecha como fecha, Valor como número y Código DANE como texto. La desagregación queda como una columna con su nombre (por ejemplo «Sexo») y el valor «Total» en la fila del total, para que los filtros no sumen dos veces. La carpeta `database/seeds/` no se versiona en git: el archivo se sube al CMS, no se despliega con el código.

| Salida | Dónde | Quién la usa |
|---|---|---|
| Ficha MD | `docs/indicadores/<observatorio>/<código>.md` | Repositorio y equipo: hoja de vida, fuente, fechas, último dato, Boyacá frente al país, tendencia y resumen en lenguaje natural |
| Conjunto del tablero | `database/seeds/manuales/<código>.xlsx` | CMS › Tableros de datos |
| Conocimiento del asistente | `website/data/conocimiento/indicadores_manuales.jsonl` | `api/v1/conocimiento.php?tipo=indicadores` → `AsistenteOllama/ingestar_fuentes_etl.py` |
| Registro de cargas | `website/data/indicadores_manuales/registro_cargas.jsonl` y `estado.json` | Tablero de sincronización (`imn_estado()` en `website/lib/indicadores_manuales.php`) |

## 3. Responsables, calendario y recordatorios

| Rol | Quién | Qué hace |
|---|---|---|
| Entidad productora (D) | Enlace técnico de la secretaría o entidad | Diligencia la plantilla, la valida (hoja Validación) y la envía con oficio |
| Línea del observatorio (C) | Profesional de cada observatorio | Descarga el dato de la web y diligencia la plantilla con la URL como soporte |
| Red de Observatorios | Dirección de Seguimiento y Planeación Territorial | Corre el conversor, devuelve el informe o da el recibo a satisfacción y revisa la muestra contra la fuente |
| Administrador del portal | Equipo técnico | Sube el conjunto al CMS, reingesta el conocimiento del asistente y revisa el tablero de sincronización |

### Calendario mensual (fecha límite de entrega)

| Mes | Fecha límite | Qué se entrega | Indicadores |
|---|---|---|---|
| Enero | 15 de enero | Recordatorio de las solicitudes anuales de febrero (30 días antes) | — |
| Febrero | 28 de febrero | **Solicitudes anuales D**: Educación (SIMAT, PAE, infraestructura y SIUCE), ICBF-SRPA, Secretaría de Ambiente, ESPB, Indeportes y Secretarías de la Mujer y de Participación. También el 2.º semestre de RLCPD y SIEDCO y el IV trimestre de vacunación | 2100, 2102, 2104, 2106, 2111, 2305-2307, 2703, 5302, 2413-2415, 2600-2602, 3207, 3210, 2301, 5500, 5600, 2302, 5400, 3304, 2201 |
| Marzo | — | Revisión de los informes devueltos en febrero (5 días hábiles para responder) | — |
| Abril | — | Sin entregas manuales: es el mes del DANE automático (IPM y ECV) | — |
| Mayo | 15 de mayo | Vacunación, I trimestre | 2201 |
| Junio | 30 de junio | Índice departamental de competitividad (CPC) | 1400 |
| Julio | 31 de julio | **1.er semestre**: RLCPD, SIEDCO, HECAA y MinTIC web (Computadores para Educar, Última Milla) | 2302, 5400, 3304, 4002, 4118, 4121 |
| Agosto | 15 de agosto | Vacunación, II trimestre · ICA censo pecuario | 2201, 1202-1216 |
| Septiembre | — | Revisión de la ICA (15 indicadores) | — |
| Octubre | — | Sin entregas manuales | — |
| Noviembre | 15 de noviembre | Vacunación, III trimestre · INS portal SIVIGILA (después de la publicación anual de los días 3 y 4). El año vencido de Salud se entrega a más tardar el 30 de noviembre | 2201, 3401-3403 |
| Diciembre | 15 de diciembre | **Revisión anual de las fuentes C**: MinVivienda SGP-APSB, UPME, SIC, MinTIC IBD, OCyT, DANE C-600 y ENTIC, DNP MDM, ICFES, ANM accidentalidad; 2.º semestre de HECAA y MinTIC web | 3201, 3203, 3205, 3206, 3501-3503, 3504, 3505, 4000, 4001, 4100, 4004, 4116, 4117, 4113-4115, 1506, 2101/2212, 1304, 4002, 4118, 4121 |
| Nov. 2027 | 30 de noviembre de 2027 | Registraduría (elecciones de octubre de 2027) | 5501, 5502 |
| Feb. 2028 | 28 de febrero de 2028 | Consejos Territoriales de Planeación (nuevo periodo) | 5503 |

### Recordatorio y vencimiento

- **30 días antes** de la fecha límite, el tablero de sincronización pasa el indicador a «próxima a vencer» y se envía el recordatorio a la entidad sectorial que figura en la ficha. Por ahora el correo lo envía el equipo. El motor ETL ya tiene avisos por correo, pero falta configurar el SMTP. **5 días hábiles antes** se envía un segundo recordatorio, con copia a la jefatura de la entidad, solo para los de tipo D.
- La próxima entrega la calcula el conversor como la **fecha de entrega más la periodicidad**: un mes, tres, seis, doce, 24 o 48 meses. Queda en `proxima_entrega` dentro de `estado.json`.
- **Si la entidad no entrega:** el día del vencimiento el indicador pasa a «vencida», con 30 días de gracia. Al día 31 pasa a **«desactualizado»** (`desactualizado_desde` en `estado.json`). El tablero lo marca así y el portal sigue mostrando el último dato con su fecha de corte, sin ocultarlo ni extrapolarlo. Si sigue vencido, el caso se informa en el comité de la Red y se envía oficio de la Dirección a la entidad.
- Si la entidad entrega y el archivo se rechaza, la última carga válida se conserva y el intento queda anotado en `ultimo_rechazo`. El indicador no se da por actualizado hasta que el archivo pase la validación.

Los estados los calcula `imn_estado()` en `website/lib/indicadores_manuales.php`, en este orden: al día → próxima a vencer → vencida → desactualizado (y «rechazado» si nunca hubo una carga válida).

## 4. Cómo usa la IA la ficha MD

El conversor escribe, con las mismas cifras de la ficha MD, varias fichas de conocimiento por indicador en `website/data/conocimiento/indicadores_manuales.jsonl`:

- resumen del último periodo;
- qué mide;
- serie de Boyacá;
- comparación con Colombia, incluidos los periodos pendientes;
- una ficha por cada desagregación;
- ranking de municipios;
- una ficha por municipio con su serie.

Cada ficha trae `fuente`, `corte` y `regla`. La API `api/v1/conocimiento.php?tipo=indicadores` las sirve. Sin parámetro devuelve también las del motor ETL. `AsistenteOllama/ingestar_fuentes_etl.py` las carga en la base vectorial local y reemplaza solo las que cargó antes (marca `manual` para estas y `etl` para las del motor).

Prueba del 14/12/2026: 308 fichas de los 3 indicadores de prueba (Social 127, Ambiental 181).

### Para qué se usa

1. **Responder preguntas de la ciudadanía** en el chat del observatorio: «¿cuántos accidentes ofídicos hubo en Boyacá en 2025?», «¿cuántos acueductos rurales tiene Belén?».
2. **Redactar la lectura «¿Qué dice este dato?»** de la página del indicador. El borrador parte del resumen en lenguaje natural de la ficha MD y **siempre lo revisa y aprueba una persona del observatorio antes de publicarlo**. Ningún texto de IA se publica sin esa aprobación.
3. **Opinar o alertar sobre cambios.** La alerta no la decide el modelo: el conversor marca una **mejora** o una **alerta** cuando la variación frente al periodo anterior es de 10 % o más, según el campo «¿qué es deseable: que suba o que baje?» de la ficha. El asistente solo la comunica y explica.

### Reglas exactas para el asistente

Van en el campo `regla` de cada ficha, en la ficha MD y en el prompt de `AsistenteOllama/rag_motor.py`:

1. **Solo estas cifras.** Responde únicamente con las cifras de las fichas de conocimiento. No usa conocimiento propio, no busca en otras fuentes y no completa con datos de otros años.
2. **Las cifras las calcula el código, no la IA.** Totales, variaciones, participación en el total nacional, diferencias en puntos, tendencia y alertas vienen calculados por `scripts/indicador_manual.py`. El asistente los repite tal cual: no suma, no promedia, no recalcula porcentajes ni extrapola. Si una pregunta exige un cálculo que no está en la ficha, dice que ese dato no está disponible.
3. **Cita siempre la fuente y la fecha de corte**, y aclara si la cifra es provisional.
4. **Dice cuándo no hay dato.** Si el periodo, el municipio o el valor nacional están pendientes, o no existen, responde que el observatorio aún no tiene ese dato. Nunca lo estima ni lo reemplaza por un valor cercano.
5. **Sin datos personales.** Las fichas solo tienen agregados (el conversor rechaza archivos con correos, cédulas, celulares o desagregaciones por persona). El asistente no responde sobre personas identificables ni intenta deducirlas de cifras pequeñas por municipio.
6. **Revisión humana** de todo texto que se publique en el portal («¿Qué dice este dato?», boletines). Las respuestas del chat no se publican y llevan la cita de la fuente.

## 5. Prueba con tres indicadores reales (14/12/2026)

| Indicador | Tipo | Entidad | Resultado | Notas |
|---|---|---|---|---|
| 3207 Acueductos rurales | D | Secretaría de Ambiente (oficio del 28/08/2026) | APROBADO, sin advertencias | 1.984 acueductos. Los 123 municipios, las 13 provincias, las cuatro corporaciones y las dos condiciones de formalización suman el total. No existe un dato nacional comparable: la fila nacional va «Pendiente» y la medida dice «No aplica» |
| 3402 Accidentes ofídicos | C | INS, portal SIVIGILA (salud) | APROBADO, 2 advertencias | 2025 es provisional y la ficha dice DISPONIBLE. Los municipios vienen solo donde hubo casos. El total nacional 2022-2024 se tomó de la API del INS (Boyacá aportó 1,37 %, 1,36 % y 1,24 %). 2020, 2021 y 2025 nacional quedan pendientes |
| 2212 Saber 11, puntaje global | C | ICFES (educación) | Primera pasada **RECHAZADA**; segunda **APROBADA** | La BASE DX trae «N.D.» en Tununguá 2021: se corrigió a «Pendiente». El promedio departamental y el nacional no están en el portal y quedan pendientes (no se calculan promediando municipios). En el inventario figura con el código 2101, anterior a la realineación; el publicado es 2212 |

Archivos de prueba: `reportes/plantillas_indicadores/pruebas/` (incluye `3402_con_errores.xlsx`, con errores sembrados para mostrar el informe). Para regenerarlos: `python scripts/indicador_manual_pruebas.py`. Capturas: `reportes/compromisos_dic2026/presentacion_secretario/manual_*.png` (`scripts/capturas_indicador_manual.py`).

Para la sugerencia original de usar 3302 (Licencias ambientales, CORPOBOYACÁ), el inventario lo clasifica como tipo A (API de datos.gov.co), así que no es manual. Por eso se probó con 3207, que sí es D.

## Anexo · los 76 indicadores

| Código | Indicador | Observatorio | Tipo | Grupo de fuente | Frecuencia | Último en el portal | Desactualizado |
|---|---|---|---|---|---|---|---|
| 1304 | Accidentalidad minera | Económico | C | ANM-ACC | Anual (boletines) | 2026 | Sin dato |
| 1400 | Índice departamental de competitividad (IDC) | Económico | C | CPC-IDC | Anual (≈ junio) | 2025 | No |
| 4116 | Disponibilidad de bienes TIC en las sedes educativas | CTeI | C | DANE-C600 | Anual | 2023-2024 (máx. año hoja: 2024) | Sin dato |
| 4117 | Sedes educativas con bienes TIC para uso pedagógico | CTeI | C | DANE-C600 | Anual | 2023-2024 (máx. año hoja: 2024) | Sin dato |
| 3512 | Prácticas de ahorro de energía y agua en edificaciones culminadas (retirado) | Ambiental | C | DANE-ECIRC | Anual | — | Sin dato |
| 4113 | Razones por las cuales no se realizan compras de productos o servicios a través de Internet | CTeI | C | DANE-ENTIC | Bienal/irregular | 2021 y 2024 (máx. año hoja: 2024) | Sin dato |
| 4114 | Incidentes de seguridad digitales | CTeI | C | DANE-ENTIC | Bienal/irregular | 2021 y 2024 (máx. año hoja: 2024) | Sin dato |
| 4115 | Acciones que ha realizado después de haber sido víctima de algún incidente de seguridad digital | CTeI | C | DANE-ENTIC | Bienal/irregular | 2021 y 2024 (máx. año hoja: 2024) | Sin dato |
| 5503 | Referente mujer en Consejos Territoriales de Planeación | Género | D | DNP-CTP | Cuatrienal | — | Sin dato |
| 1506 | Medición de Desempeño Municipal (MDM) | Económico | C | DNP-MDM | Anual | 2024 | Sin dato |
| 3210 | Municipio vinculado al Plan Departamental de Aguas | Ambiental | D | ESPB | Anual | 2025 | Sin dato |
| 1202 | Inventario bovino en el departamento | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1203 | Inventario bufalino en el departamento | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1204 | Inventario avicola en el departamento | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1205 | Inventario caprino, ovino y equino del departamento | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1206 | Inventario porcino en el departamento | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1207 | Finca con bovinos | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1208 | Granjas tecnificadas porcinos | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1209 | Predios búfalos | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1210 | Predios aves carne | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1211 | Predios aves postura | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1212 | Predios aver reproductoras | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1213 | Predios aves traspatio | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1214 | Predios porcinos comercial familiar | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1215 | Predios porcinos comercial industrial | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 1216 | Predios traspatio porcinos | Económico | C | ICA-CENSO | Anual | 2024 | Sí |
| 2413 | Adolescentes aprehendidos | Social | D | ICBF-SRPA | Anual | 2025 | Sin dato |
| 2414 | Consejo de adolescentes | Social | D | ICBF-SRPA | Anual | 2024 | Sin dato |
| 2415 | Ejecución de sanciones ICBF | Social | D | ICBF-SRPA | Anual | 2024 | Sin dato |
| 2600 | Ejecución de sanciones ICBF | Social | D | ICBF-SRPA | Anual | 2025 | Sin dato |
| 2601 | Consejo de adolescentes | Social | D | ICBF-SRPA | Anual | 2025 | Sin dato |
| 2602 | Adolescentes aprehendidos | Social | D | ICBF-SRPA | Anual | 2025 | Sin dato |
| 2101 | Resultados Pruebas Saber | Social | C | ICFES | Semestral/anual | 2024 | Sin dato |
| 2301 | Deportistas con discapacidad | Social | D | INDEPORTES | Anual | — | Sin dato |
| 3401 | Agresiones por animales potencialmente transmisores de rabia | Ambiental | C | INS-PORTAL | Anual | 2025 | No |
| 3402 | Accidentes ofídicos | Ambiental | C | INS-PORTAL | Anual | 2025 | No |
| 3403 | Accidentes por otros animales venenosos | Ambiental | C | INS-PORTAL | Anual | 2025 | No |
| 4002 | Oferta de programas de maestría y doctorado | CTeI | C | MEN-HECAA | Continua | 2018-2026 (máx. año hoja: 2026) | No |
| 2100 | Cobertura del Programa de Alimentación Escolar (PAE) | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 2102 | Infraestructura educativa | Social | D | MEN-SIMAT | Anual | 2025 | Sin dato |
| 2104 | Matriculados por discapacidad y etnia | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 2106 | Repitencia por discapacidad y etnia | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 2111 | Cobertura educativa por etnia y discapacidad | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 2305 | Repitencia por discapacidad y etnia | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 2306 | Cobertura educativa por etnia y discapacidad | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 2307 | Matriculados por discapacidad y etnia | Social | D | MEN-SIMAT | Anual | 2024 | Sin dato |
| 4100 | ïndice de brecha digital | CTeI | C | MINTIC-IBD | Anual | 2020-2025 (máx. año hoja: 2025) | No |
| 4118 | Equipos entregados por el programa Computadores para Educar | CTeI | C | MINTIC-WEB | Irregular | 2020-julio 2026 (máx. año hoja: 2026) | Sin dato |
| 4121 | Hogares conectados mediante el proyecto Última Milla | CTeI | C | MINTIC-WEB | Irregular | 2020-2024 (máx. año hoja: 2024) | Sin dato |
| 3201 | Porcentaje de cobertura de acueducto | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3202 | Porcentaje de cobertura de acueducto – zona rural (retirado) | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3203 | Porcentaje de cobertura de alcantarillado | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3204 | Porcentaje de cobertura de alcantarillado – zona rural (retirado) | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3205 | Continuidad del servicio de acueducto urbano (promedio horas/día) | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3206 | Municipios con tratamiento de aguas residuales en zona urbana | Ambiental | C | MINVIVIENDA | Anual | 2024 | Probable |
| 3501 | Porcentaje de cobertura de aseo – zona urbana | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3502 | Municipios que cuentan con prestador directo de aseo, alcantarillado y acueducto | Ambiental | C | MINVIVIENDA | Anual | 2025 | No |
| 3503 | Disposición final adecuada de residuos (toneladas/día) | Ambiental | C | MINVIVIENDA | Anual | 2024 | Probable |
| 4004 | Proyectos de investigación e innovación | CTeI | C | OCYT | Anual | 2000-2023 (máx. año hoja: 2023) | Sin dato |
| 5501 | Mujeres concejalas electas | Género | C | REGISTRADURIA | Cuatrienal | 2023 | No |
| 5502 | Mujeres alcaldesas electas | Género | C | REGISTRADURIA | Cuatrienal | 2025 | No |
| 2302 | Certificados de discapacidad emitidos | Social | D | RLCPD | Mensual | 2025 | Sin dato |
| 5400 | Certificados de discapacidad emitidos por sexo | Género | D | RLCPD | Mensual | 2025 | Sin dato |
| 3207 | Acueductos rurales | Ambiental | D | SEC-AMB | Anual | — | Sin dato |
| 3306 | Campañas de recolección de envases de agroquímicos (posconsumo) (retirado) | Ambiental | D | SEC-AMB | Anual | — | Sin dato |
| 3307 | Educación ambiental: PRAES, PROCEDAS y CIDEAS acompañados (retirado) | Ambiental | D | SEC-AMB | Anual | — | Sin dato |
| 5500 | Participación de mujeres en juntas de acción comunal | Género | D | SEC-DEPTO | Anual | — | Sin dato |
| 5600 | Programa Mujer Visionaria – proyectos productivos financiados | Género | D | SEC-DEPTO | Anual | 2025 | Sin dato |
| 3304 | Delitos ambientales reportados a Policía Nacional | Ambiental | D | SEC-GOB-SIEDCO | Mensual | 2026 | Sin dato |
| 2201 | Cobertura de vacunación | Social | D | SEC-SALUD | Mensual/semanal | 2026 | Sin dato |
| 4000 | Diseños industriales registrados | CTeI | C | SIC-PI | Anual/trimestral | 2020-2025 (máx. año hoja: 2025) | Sin dato |
| 4001 | Patentes Publicadas | CTeI | C | SIC-PI | Anual/trimestral | 2020-2025 (máx. año hoja: 2025) | Sin dato |
| 2703 | Convivencia escolar | Social | D | SIUCE | Anual | 2026 | Sin dato |
| 5302 | Convivencia escolar por sexo y ciclo de vida | Género | D | SIUCE | Anual | 2025 | Sin dato |
| 3504 | Índice de cobertura de energía eléctrica | Ambiental | C | UPME-SIMEC | Anual | 2024 | Sin dato |
| 3505 | Porcentaje de viviendas con energía eléctrica | Ambiental | C | UPME-SIMEC | Anual | 2024 | Sin dato |

Fuente: hoja «Inventario» de `reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx`, tipos de acceso C y D.
