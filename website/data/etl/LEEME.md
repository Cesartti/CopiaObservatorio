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
| `anm_mineria` | Agencia Nacional de Minería | `titulos`, `solicitudes` (+ `limite`) | 24 h |
| `pnn_runap` | Parques Nacionales Naturales (RUNAP) y Minambiente (páramos) | `areas`, `paramos` (+ `limite`); el resumen cruza con `anm_mineria` y `anh_geovisor` | 7 días |
| `sgc_amenazas` | Servicio Geológico Colombiano | `amenaza` (municipios), `fallas` (+ `limite`) | 30 días |

Privacidad (ANM): el nombre del titular o solicitante solo se publica si es una
empresa (NIT); las personas naturales aparecen como «Persona natural» y nunca se
descargan ni publican números de identificación. Las solicitudes de áreas de
reserva especial (puntos por beneficiario) no se descargan.

Las fuentes que ya consultaban los módulos (NOAA, NASA FIRMS y EONET, IDEAM FEWS,
TRM) no pasan por el motor: anotan su estado en `etl_fuentes` mediante
`lib/etl_registro.php` cada vez que hacen una descarga real.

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

Además, la API (`api/v1/capas.php`, `hidrocarburos.php`, `mineria.php`) refresca la
fuente después de responder si el caché está vencido (solo con php-fpm, que tiene
`fastcgi_finish_request`), y el CMS tiene el botón «Descargar ahora» en
**Fuentes de datos automáticas** (`cms/fuentes-datos.php`).

## Agregar una fuente nueva (ArcGIS REST)

1. Declararla en `etl_fuentes_codigo()` con sus capas (`capa`, `geometria`,
   `campos` origen → destino, y opcionalmente `simplificar`, `municipio`,
   `fechas`, `titular`, `familia`) y una función de `resumen`.
2. Registrarla en `etl_fuentes` con una migración idempotente.
3. Correr `php scripts/etl_runner.php <clave> --semilla` y versionar la semilla.
4. Para mostrarla: una pestaña en `include/` que use `assets/js/etl-mapa.js`
   (ver `hidrocarburos-tab.php` o `mineria-tab.php`) y los estilos `include/etl-estilos.php`.
5. Si debe llegar al asistente, sumar sus fichas en `etl_conocimiento()`.

## Asistente

`api/v1/conocimiento.php` publica fichas en lenguaje natural (con fuente y fecha
de corte) generadas desde los resúmenes. El asistente local las carga con
`AsistenteOllama/ingestar_fuentes_etl.py` (idempotente: solo reemplaza sus propias
filas, marcadas `tipo_precio = 'etl'`).

## Reglas

- Una capa vacía nunca reemplaza a la anterior.
- Escritura atómica (archivo temporal + `rename`).
- Tres intentos por petición con espera creciente; TLS siempre verificado.
- Si una capa falla, la corrida queda `parcial` y el sitio sigue mostrando la última copia buena.

## Avisos por correo

Después de cada corrida, `scripts/etl_runner.php` llama a `etl_avisar_alertas()`. Solo
envía si existe `config/correo.local.php` (no versionado; ver la plantilla `.example`).
El estado de lo ya avisado queda en `cache/alertas_avisadas.json`. `--sin-correo` lo
omite y `--probar-correo` manda un correo de prueba.
