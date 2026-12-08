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

## Pendiente

1. **Programar la corrida diaria** en el servidor (crontab de root; requiere acceso SSH desde la red interna):
   `15 3 * * * php /opt/observatorios/repo/scripts/etl_runner.php --sitio=/var/www/html/observatorioboyaca >> /var/log/observatorios_etl.log 2>&1`
   Mientras tanto el sitio usa la copia semilla del repositorio; para refrescarla sin cron: `php scripts/etl_runner.php --todas --semilla` en local y commit.
2. Envío de alertas por correo, cuando el sitio tenga un módulo de correo (SMTP institucional).
3. Más capas: área potencial disponible de la ANH, amenaza sísmica y geología del SGC (`srvags.sgc.gov.co`), predios del IGAC.
4. Cruces entre fuentes: títulos mineros y áreas de hidrocarburos frente a páramos y áreas protegidas.
