# Fase 4 · Motor ETL, catálogo de fuentes y API abierta v1

*Diciembre de 2026.*

## Origen

La Red recibió una capacitación de otro observatorio que funciona en AWS
(CloudFront + S3, API Gateway + Lambda en Python, Aurora PostgreSQL con PostGIS,
ETL con despachador → SQS → descargador → procesador, colas de mensajes fallidos y
alertas por SNS). Su valor no está en los servicios de AWS sino en el **método**:

1. Un catálogo único de fuentes (`dataset_sources`) y una bitácora de descargas (`dataset_download_log`).
2. Capas de mapa declarativas con reglas de integridad (`map_layers`).
3. Un contrato de API uniforme: `{data, meta}` / `{error: {code, message, details}}`.
4. Reintentos, alertas y separación entre extraer, transformar y cargar.

Se adoptó ese método **sin cambiar de infraestructura** (AlmaLinux + Apache +
PHP 8.2 + MariaDB) y sin tocar lo que ya funcionaba.

## Qué se construyó

| Pieza | Archivo |
|---|---|
| Catálogo y bitácora | `database/migrations/040_etl_catalogo_fuentes.sql` → tablas `etl_fuentes`, `etl_corridas` |
| Motor ETL | `website/lib/etl.php` |
| Ejecutor para cron | `scripts/etl_runner.php` |
| Datos | `website/data/etl/` (ver `LEEME.md`) |
| API v1 | `website/api/v1/_respuesta.php`, `index.php`, `fuentes.php`, `hidrocarburos.php` |
| Mapa | `website/include/hidrocarburos-tab.php` → pestaña «Hidrocarburos en Boyacá» del Observatorio Económico |
| Estado | Bloque «Fuentes que se actualizan solas» en `website/estado-observatorio.php` |
| Manuales | `scripts/gen_manual_evolucion.py` (sección 5 del manual del portal y secciones de hidrocarburos y minería del Económico) |

### Primera fuente: Geovisor de la ANH

Servicio ArcGIS REST público (`https://geovisor.anh.gov.co/server/rest/services`).
Se descargan solo los elementos que intersectan el polígono de Boyacá (capa
`ANH_ENTIDADES_TERRIT/MapServer/0`, `COD_DEPART = '15'`):

| Capa | Servicio | Registros (8-dic-2026) |
|---|---|---|
| Áreas del mapa de tierras | `ANH_TIERRAS_EGDB_ATTACH/MapServer/0` | 29 |
| Pozos | `ANH_InsGDB/MapServer/1` | 2.717 (25 municipios) |
| Sísmica 2D | `ANH_InsGDB/MapServer/2` | 406 líneas · 6.818 km |
| Sísmica 3D | `ANH_InsGDB/MapServer/3` | 19 programas |
| Rezumaderos | `ANH_InsGDB/MapServer/0` | 93 |

Notas técnicas:

- La paginación del servicio no es estable con filtro espacial (repetía registros):
  se piden primero los identificadores (`returnIdsOnly`) y luego los registros por
  lotes de 400 con `objectIds`. Tampoco todas las capas tienen el campo `OBJECTID`.
- El nombre de la capa de tierras cambia con cada corte; el índice `0` se mantiene.
- `Cruces_Socioambientales` exige token: no se usa.

## Equivalencias

| AWS (otro observatorio) | Red de Observatorios |
|---|---|
| EventBridge + Lambda despachador | cron + `scripts/etl_runner.php` |
| SQS + reintentos + DLQ | 3 intentos con espera creciente; corrida `parcial`/`error` en `etl_corridas` |
| S3 (crudos) + PostGIS | GeoJSON en `data/etl/cache` + semilla versionada |
| `map_layers` | `etl_fuentes_codigo()` |
| API Gateway `/v1` | `website/api/v1/` |
| SNS (alertas) | Alertas en el CMS (resumen y pantalla de fuentes): error en la última descarga o datos más viejos que el doble de su frecuencia |

## Segunda entrega (8-dic-2026)

| Fase | Qué quedó |
|---|---|
| Monitoreo de las fuentes existentes | `lib/etl_registro.php`: NOAA, NASA FIRMS/EONET, IDEAM FEWS y TRM anotan su estado en `etl_fuentes` en cada descarga real, sin cambiar cómo descargan. |
| Nueva fuente: ANM | `anm_mineria`: 1.114 títulos mineros vigentes (173.069 ha, 104 municipios; 418 de carbón y 273 de esmeraldas) y 810 solicitudes. Migración 041. Pestaña «Minería en Boyacá» en el Económico. Sin datos personales de personas naturales. |
| Mapa declarativo | `assets/js/etl-mapa.js` + `include/etl-estilos.php`: cada pestaña solo declara estilos y ventanas de sus capas. API genérica `api/v1/capas.php?fuente=&capa=`. |
| CMS | `cms/fuentes-datos.php` (menú «Fuentes de datos automáticas»): catálogo, alertas, bitácora con detalle por capa, últimas líneas del log y botón «Descargar ahora». Aviso en el resumen del CMS. |
| Alertas | `etl_alertas()`; visibles en el CMS. No se envían correos: el sitio todavía no tiene un módulo de envío de correo. |
| Asistente | `api/v1/conocimiento.php` (136 fichas con fuente y fecha de corte) + `AsistenteOllama/ingestar_fuentes_etl.py`. Probado: «¿cuántos títulos de esmeraldas hay?» recupera la ficha correcta. |

Hallazgos técnicos de la ANM (`geo.anm.gov.co/webgis/rest/services/ANM/ServiciosANM/MapServer`):
el filtro `DEPARTAMENTOS LIKE` distingue mayúsculas (`'%Boyac%'`), algunos textos
llegan con doble codificación UTF-8 (se reparan en `etl_texto()`), y la etapa
viene en minúsculas mientras la modalidad viene en mayúsculas.

## Tercera entrega (8-dic-2026): áreas protegidas y cruces

| Pieza | Qué quedó |
|---|---|
| Nueva fuente: RUNAP | `pnn_runap` (Parques Nacionales, `mapas.parquesnacionales.gov.co/arcgis/rest/services/pnn/runap/MapServer/0`), semanal. Migración 042. 85 áreas con territorio en Boyacá (≈401.500 ha, 69 municipios): 2 PNN, 1 santuario, 4 reservas forestales protectoras nacionales, 7 parques regionales, 3 reservas forestales protectoras regionales, 14 DRMI y 54 reservas de la sociedad civil. |
| Cruce con minería e hidrocarburos | En el resumen de `pnn_runap`: 70 títulos mineros vigentes se superponen con 18 áreas (≈8.139 ha); 23 tocan categorías excluibles de la minería según el Código de Minas (PNN, santuarios, parques regionales, reservas forestales protectoras). 3 bloques con contrato de la ANH (Muisca, Mundo Nuevo, Catleya) se superponen con áreas. |
| Pestaña | «Áreas protegidas» en el micrositio de Medio Ambiente (`include/areas-protegidas-tab.php`): mapa con las áreas por categoría y, opcionales, los títulos (ANM) y bloques (ANH); tablas de superposición con la marca «zona excluible». |
| API | `api/v1/areas-protegidas.php` (resumen + cruces) y `?capa=areas` (GeoJSON). `etl-mapa.js` admite capas de otra fuente (`fuente`, `capa` por capa). |
| Asistente | 158 fichas nuevas en `api/v1/conocimiento.php` con dimensión «Ambiental»: resumen, áreas más extensas, cruce con minería, cruce con hidrocarburos, una por área y una por municipio (294 en total). |

Cómo se calcula, sin librerías geográficas (`lib/etl.php`):
- Cada área se muestrea con una rejilla regular (hasta 3.000 puntos); la parte en Boyacá es la proporción de puntos que caen en
  algún municipio × el área oficial. Se descartan las que solo rozan el límite (menos del 2 % y menos de 100 ha).
- La superposición de un título o bloque con un área es la proporción de su rejilla que cae dentro del área × sus hectáreas;
  se exige un mínimo de dos puntos para no contar el roce de bordes.
- Punto en polígono con índice de bordes por franjas horizontales (`etl_geo_indice`): el cruce pasó de 92 s a 0,6 s.
- La nota de la página advierte que la superposición es aproximada y no prueba una infracción (el título puede ser anterior
  al área; en DRMI y reservas de la sociedad civil los usos dependen de la zonificación). Los páramos delimitados no están en
  el RUNAP y no se incluyen.

Hallazgos técnicos del RUNAP: el servidor (ArcGIS 10.51) responde 403 a clientes sin agente de usuario y, con
`maxAllowableOffset`, el GeoJSON sale con coordenadas redondeadas a grados enteros. Por eso la capa usa `'formato' => 'esri'`:
se pide Esri JSON y `etl_esri_a_geojson()` lo convierte (anillos horarios = exteriores, huecos al exterior que los contiene).
El motor sube `memory_limit` a 512 MB durante la corrida.

## Cuarta entrega (8-dic-2026): páramos, amenaza sísmica y avisos por correo

| Pieza | Qué quedó |
|---|---|
| Páramos delimitados | Nueva capa `paramos` de `pnn_runap`, desde la cuenta oficial de datos abiertos del Ministerio de Ambiente en ArcGIS Online (`services6.arcgis.com/hxAwRYAu9QHliJ8T/.../Páramos_Delimitados/FeatureServer/0`; el servidor propio `sig.minambiente.gov.co` respondía 503). Las partes de cada complejo se unen por código. 7 complejos con territorio en Boyacá (≈453.000 ha, 76 municipios); 44 títulos mineros vigentes (≈6.341 ha) y 1 bloque de hidrocarburos (Muisca) se superponen con ellos. El páramo de Pisba no figura en la capa oficial. Se ven en la pestaña, ahora «Áreas protegidas y páramos». |
| Amenaza sísmica y fallas (SGC) | Fuente `sgc_amenazas` (mensual, migración 043): PGA y nivel NSR-10 por municipio del Modelo Nacional de Amenaza Sísmica (un punto por cabecera, publicado como polígono del municipio) y 319 fallas del Mapa Geológico de Colombia 2015 (≈2.493 km dentro de Boyacá). 82 municipios en amenaza alta y 41 intermedia; PGA de 150 a 370 gal. Pestaña «Amenaza sísmica» en Medio Ambiente y `api/v1/amenaza-sismica.php`. |
| Avisos por correo | `lib/correo.php` (SMTP sin dependencias, TLS implícito o STARTTLS, certificado verificado) y `etl_avisar_alertas()`: después de cada corrida del cron avisa las alertas nuevas, las fuentes recuperadas y un recordatorio semanal si siguen sin resolverse. Configuración privada en `config/correo.local.php` (no se versiona; plantilla `config/correo.local.php.example`). Probado contra un servidor SMTP falso local; **en producción falta crear el archivo con una cuenta**. Prueba: `php scripts/etl_runner.php --probar-correo --sitio=…`. |
| Asistente | 428 fichas en `api/v1/conocimiento.php` (antes 294): 9 de páramos y 125 de amenaza sísmica (resumen, fallas y una por municipio). |
| Descartado | Área potencial disponible de la ANH (`GDB_Area_Potencial_Disponible`): son polígonos de cuenca para CO₂ y geotermia más círculos sin atributos; no aporta a escala departamental. |

## Pendiente

1. ~~Programar la corrida diaria~~ hecho el 8-dic-2026 (crontab de root, 3:15 a. m.).
2. ~~Avisos por correo~~ módulo listo; falta crear `config/correo.local.php` en el servidor con una cuenta SMTP (contraseña de aplicación) y correr `--probar-correo`.
3. ~~Más capas~~ páramos y amenaza sísmica hechos; quedan predios del IGAC y geología por unidades si se necesitan.
4. ~~Cruces con áreas protegidas y páramos~~ hechos.
5. Asistente: el modelo de búsqueda (all-MiniLM-L6-v2, inglés) recupera mal preguntas generales en español; conviene uno multilingüe.
