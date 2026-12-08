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
| Manuales | `scripts/gen_manual_evolucion.py` (sección 5 del manual del portal y sección de hidrocarburos del Económico) |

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
| SNS (alertas) | Pendiente: aviso por correo cuando una fuente quede en error |

## Pendiente (fases siguientes)

1. **Programar la corrida diaria** en el servidor (crontab de root):
   `15 3 * * * php /opt/observatorios/repo/scripts/etl_runner.php --sitio=/var/www/html/observatorioboyaca >> /var/log/observatorios_etl.log 2>&1`
   Mientras tanto el sitio usa la copia semilla del repositorio y, con php-fpm, la API intenta refrescar después de responder.
2. Pasar por el motor las fuentes que hoy descarga cada módulo (TRM, NOAA, NASA, IDEAM).
3. Sumar otras capas de la ANH (área potencial disponible, estudios, indicador de hidrocarburos) y de otras entidades (SGC, ANM, IGAC).
4. Pantalla del CMS para ver la bitácora y forzar una corrida.
5. Alertas por correo ante errores repetidos.
6. Consultas en lenguaje natural sobre el catálogo con el asistente, citando fuente y fecha de corte.
