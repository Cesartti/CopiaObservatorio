# Motor ETL · datos descargados de fuentes externas

Carpeta de trabajo del motor ETL (`website/lib/etl.php`).

| Carpeta / archivo | Qué es | ¿Va al repositorio? |
|---|---|---|
| `cache/<fuente>/*.geojson` | Capas descargadas en la última corrida buena | No (`.gitignore`) |
| `cache/<fuente>/resumen.json` | Indicadores listos para la página y fecha de corte | No |
| `cache/<fuente>/recorte.json` | Polígono de Boyacá con el que se recortan las capas | No |
| `cache/<fuente>/limite.geojson` | Contorno de Boyacá para la máscara del mapa | No |
| `cache/<fuente>/.lock`, `.ultimo_intento` | Candado de corrida y marca del último intento | No |
| `cache/etl.log` | Bitácora en texto (respaldo si no hay base de datos) | No |
| `semilla/<fuente>/` | Copia de respaldo versionada: se usa si `cache/` no existe todavía o el servidor no tiene salida a internet | **Sí** |

## Fuentes gestionadas

| Clave | Entidad | Capas | Frecuencia |
|---|---|---|---|
| `anh_geovisor` | Agencia Nacional de Hidrocarburos | `areas`, `pozos`, `sismica2d`, `sismica3d`, `rezumaderos` (+ `limite`) | 24 h |

Las capas se declaran en `etl_fuentes_codigo()` (servicio, campos publicados y su
nombre propio, geometría, simplificación). El estado de cada fuente y la bitácora
de corridas viven en las tablas `etl_fuentes` y `etl_corridas`
(migración `database/migrations/040_etl_catalogo_fuentes.sql`).

## Cómo se ejecuta

```bash
php scripts/etl_runner.php                       # fuentes vencidas
php scripts/etl_runner.php anh_geovisor          # forzar una fuente
php scripts/etl_runner.php anh_geovisor --semilla   # y actualizar la copia del repositorio
php scripts/etl_runner.php --sitio=/var/www/html/observatorioboyaca   # sobre el docroot publicado
```

Además, `api/v1/hidrocarburos.php` refresca la fuente después de responder si el
caché está vencido (solo con php-fpm, que tiene `fastcgi_finish_request`).

## Reglas

- Una capa vacía nunca reemplaza a la anterior.
- Escritura atómica (archivo temporal + `rename`).
- Tres intentos por petición con espera creciente; TLS siempre verificado.
- Si una capa falla, la corrida queda `parcial` y el sitio sigue mostrando la última copia buena.
