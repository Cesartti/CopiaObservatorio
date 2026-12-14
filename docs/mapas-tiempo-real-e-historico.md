# Mapas en tiempo real e histórico de focos de calor

Micrositio del **Observatorio Ambiental** → pestaña **Fenómenos en Boyacá** →
subpestaña **Mapa integrado** (`website/include/fenomenos-tab.php`).

El mapa tiene dos modos, que se eligen con el selector **«¿Qué periodo ver?»**
encima de las capas:

| Modo | Qué muestra | De dónde sale |
|---|---|---|
| **En vivo (últimos días)** | Focos de calor de los últimos 3 días, eventos abiertos de NASA EONET (si no hay clave de FIRMS), reportes ciudadanos de los últimos 120 días, bomberos, estaciones y embalses. Es lo que había antes y no cambió. | Consulta directa a NASA FIRMS con caché de 30 minutos (`fen_focos_calor()` en `lib/fenomenos.php`). |
| **Histórico** | Focos de calor de cualquier periodo desde el 1 de enero de 2020, eventos de NASA EONET de ese periodo y reportes ciudadanos de esas fechas. | Tabla `fen_focos_historico` de la base de datos, llenada por el motor diario. |

## Cómo se usa el modo histórico

- **Año** y **Mes**: eligen un año completo o un mes de ese año.
- **Desde el día / Hasta el día**: cualquier rango de días (incluso uno solo).
- **Municipio**: limita todo (mapa, total y gráfica) a un municipio.
- **Accesos rápidos**: *Último mes* (30 días hasta el último dato), *Temporada
  seca (dic–mar)* (diciembre del año anterior a marzo del año elegido), *Año
  completo* y *Todo el archivo*.
- **Gráfica de barras**: focos por día (rangos de hasta 92 días) o por mes
  (rangos más largos). Cada barra se puede tocar —o recorrer con las flechas y
  Enter— para ver ese mes o ese día en el mapa. El enlace «↑ Ver…» sube de
  nivel: día → mes → año → todo el archivo.
- **Reproducir mes a mes**: el mapa recorre los meses del periodo elegido (si
  el periodo es un solo mes, recorre su año) y la gráfica marca el mes en curso.
- **Incluir fuentes fijas (industria)**: por defecto se excluyen las fuentes
  fijas de calor (hornos de coque, siderúrgicas, cementeras, alfareras): son
  calor permanente, no incendios, y en Boyacá pesan mucho. De las 6.977
  detecciones dentro de Boyacá entre 2020 y 2026, **4.126 son fuentes fijas**
  (Samacá 2.403, Nobsa 1.256, Sogamoso 148, Corrales 138, Ráquira 78, Socha
  65…). Ver «Fuentes fijas» más abajo.
- **Boyacá frente a Colombia**: panel con la comparación del periodo (ver la
  sección «Comparación con Colombia»).
- Los interruptores **Focos** y **Reportes** de la barra de capas pasan a
  manejar los del periodo («Focos del periodo», «Reportes del periodo»). El
  **calor acumulado** se desactiva en histórico porque es otra serie (por
  municipio, últimos dos años, con su propia línea de tiempo).
- Con más de 4.000 focos en el periodo el mapa no dibuja cada punto: los
  agrupa en celdas de 0,05° (unos 5,5 km) con el conteo y la fecha del primero
  y del último.

## Fuentes

| Fuente | Uso | Cobertura |
|---|---|---|
| **NASA FIRMS**, API de área, producto **VIIRS NOAA-20** | Focos de calor (en vivo e histórico) | Archivo estándar `VIIRS_NOAA20_SP` desde 2018-04-01 hasta unos 3 meses atrás; tiempo casi real `VIIRS_NOAA20_NRT` para lo reciente. Hoy (14/12/2026): SP hasta 2026-08-31 y NRT desde 2026-09-01, sin hueco. |
| **NASA EONET** v3 | Eventos naturales (incendios, inundaciones…) | Admite fechas pasadas con `status=all&start=&end=`. Sobre la caja de Boyacá casi no hay eventos (los incendios de EONET vienen sobre todo de EE. UU. y Canadá); salen inundaciones de GDACS. |
| **Reportes ciudadanos** | Tabla `env_reportes_ciudadanos` | Se filtran por `creado_en`. |

Se usa **un solo satélite** (NOAA-20) para que la serie sea comparable año
contra año: sumar NOAA-20 y Suomi NPP contaría dos veces el mismo fuego, y
Suomi NPP dejó de publicar en noviembre de 2026 (`VIIRS_SNPP_NRT` llega hasta
el 2026-11-02). El script admite `--satelite=N` o `--satelite=N21` si algún
día se quiere otra serie; quedan en la misma tabla, separadas por `satelite`.

### Detalles de FIRMS que conviene saber

- La API de área acepta **de 1 a 5 días por petición**; con 6 o más responde
  error. Por eso se carga en tramos de 5 días (≈ 510 peticiones de 2020 a hoy).
- La cuota es de **5.000 transacciones cada 10 minutos** por clave. El script
  hace una pausa de 1 s entre peticiones y cada 40 peticiones mira la cuota
  (`mapserver/mapkey_status`); si va por encima del 80 % espera.
- `api/data_availability/csv/{clave}/ALL` dice qué fechas cubre cada
  producto; el script la consulta para elegir SP o NRT en cada tramo.
- La hora de adquisición viene en **UTC**. VIIRS pasa sobre Boyacá hacia la
  1:30 a. m. y la 1:30 p. m. hora local, así que la fecha UTC coincide con la
  fecha de Colombia. El mapa muestra la hora convertida a hora de Colombia.
- **Fuentes fijas.** El archivo SP trae el campo `type` (0 vegetación, 1
  volcán, 2 fuente fija, 3 mar adentro); el NRT no. La columna `fuente_fija`
  de `fen_focos_historico` vale 1 si la celda de 0,005° (unos 550 m) de la
  detección, o una vecina, (a) tiene alguna detección con `type = 2`, o (b)
  tiene **calor recurrente**: detecciones en 8 o más días distintos repartidos
  en 3 o más años. Un incendio no se repite en el mismo punto día tras día y
  año tras año; un horno sí. La regla (b) recoge hornos que la máscara de FIRMS
  no tiene (Samacá, Socha, Ráquira, Sotaquirá) y vale también para lo NRT. Se
  recalcula en cada carga (`fh_marcar_fuentes_fijas()`); los umbrales son
  `FH_FIJA_DIAS` y `FH_FIJA_ANIOS` en `lib/focos_historico.php`.
- La **clave (MAP_KEY)** se lee con `fen_firms_key()`: primero `app_settings`
  (CMS › Fenómenos › Configuración), luego `website/config/fenomenos.local.php`
  (fuera de git) y luego la variable `OBS_FIRMS_MAP_KEY`. Nunca se imprime ni
  se registra: los errores se arman sin la URL.

## Comparación con Colombia

Todo lo que el mapa muestra de Boyacá se puede poner al lado del país, en vivo
y en histórico.

### Focos de calor (NASA FIRMS)

**Cómo se obtiene el dato nacional.** FIRMS ya no acepta la consulta por país
(`/api/country/…` responde «Invalid API call»), así que se pide la **caja de
Colombia** (`-82.0,-4.3,-66.8,13.6`) con el mismo producto (VIIRS NOAA-20, SP y
NRT, tramos de 5 días) y cada detección se asigna a su **departamento** con
los límites del Marco Geoestadístico Nacional. Lo que cae en Venezuela,
Ecuador, Perú, Brasil, Panamá o el mar se descarta. **No se guardan los puntos
del país** (serían más de un millón): solo el conteo por día y departamento,
en la tabla `fen_focos_departamentos` (`satelite, fecha, dpto, producto, focos,
fijas, frp_total`). La carga es la misma del histórico
(`scripts/fenomenos_historico.php`, ámbito `colombia`) y el cron la mantiene al
día igual que la de Boyacá.

**Límites y áreas.** `website/data/fenomenos/departamentos_colombia.json`
(115 KB, versionado), generado con
`php scripts/fenomenos_historico.php --departamentos`:

- geometría: servicio de datos abiertos «MGN_Departamentos» de Esri Colombia
  (Marco Geoestadístico Nacional del DANE), generalizada a 0,01°;
- nombres y áreas oficiales: DANE, Divipola MGN 2025 (`DPTO_NAREA`, km²). El
  servicio del DANE no entrega la geometría, por eso se combinan los dos.
- Suma de áreas: 1.138.803 km². Boyacá: 23.073 km² (2,03 % del país).

**Medidas (las mismas para Boyacá y para el país):**

| Medida | Cálculo |
|---|---|
| Focos | Detecciones VIIRS NOAA-20 en el departamento o en el país, **menos las fuentes fijas que marca FIRMS** (type 2 del archivo SP; en lo NRT, por ubicación, con las celdas de `fen_focos_celdas_fijas`). |
| Participación de Boyacá | Focos de Boyacá ÷ focos de Colombia × 100. Se compara con el peso de Boyacá en el área del país (2,03 %): por encima, Boyacá tiene más focos de los que le corresponderían por su tamaño. |
| Densidad | Focos por cada 1.000 km² del departamento y del país (áreas del MGN 2025). |
| Puesto | Lugar de Boyacá entre los 33 departamentos (incluido Bogotá D. C.), por número de focos y por densidad. 1 = el que más. |

El conteo de Boyacá en la comparación puede diferir un poco del conteo del
mapa: el mapa usa los límites municipales de `boyaca_low.js` y además aparta
las fuentes fijas recurrentes que FIRMS no marca (hornos de coque de Samacá y
Socha, alfareras de Ráquira…); la comparación no lo hace, porque esa regla
necesita los puntos y del país solo se guarda el conteo. Así la medida es la
misma para todos los departamentos.

**Dónde se ve.**

- *En vivo*: una línea bajo el selector de modo con los últimos 7 días que
  tengan conteo nacional (hasta la madrugada del día, cuando corre el cron):
  focos de Boyacá y del país, participación, densidades y puesto.
- *Histórico*: el panel «Boyacá frente a Colombia en el periodo» con cuatro
  cifras (focos, participación, densidad, puesto), la curva de la
  participación de Boyacá por mes o por día frente a su peso en el área, y los
  cinco departamentos con más focos.
- *API*: `?recurso=focos_historico` trae la clave `comparacion`;
  `?recurso=focos_comparacion[&dias=7 | &desde=&hasta=]` la da sola.

### Eventos de NASA EONET

`?recurso=eonet_historico` consulta EONET para **toda Colombia** (misma caja)
y asigna cada evento a su departamento; devuelve `en_boyaca` y `en_colombia`
(número de eventos). El mapa dibuja solo los de Boyacá y su entorno y el
resumen dice «N eventos en Boyacá y M en Colombia». Medida: número de eventos
(todas las categorías) con fecha en el periodo.

### Estado del agua (IDEAM FEWS)

La capa de estaciones de nivel del IDEAM ya es nacional
(`ReporteTablaEstaciones.json`); `agua_nivel_nacional()` cuenta sus estados y
la ficha del mapa integrado dice, por ejemplo, «0 de 27 estaciones en alerta en
Boyacá (0 %). En Colombia: 3 de 269 (1,1 %)». Medida: porcentaje de
estaciones **con lectura reciente** que están en alerta amarilla, naranja o
roja. El embalse ya se comparaba con el promedio nacional del volumen útil
(fuente XM).

### Próximos pasos de comparación (no hechos)

- **VHI (sequía de la vegetación)**: el mosaico de NOAA STAR es mundial; se
  podría promediar por departamento como se hace por municipio
  (`scripts/gen_vhi_boyaca.py`), con los mismos límites del MGN.
- **Riesgo de desabastecimiento**: el estudio del IDEAM
  (`Desabastecimiento.json`, 19 MB) es nacional y trae el código DANE del
  municipio: se puede calcular el porcentaje de municipios en riesgo por
  departamento y el del país.
- **Reportes ciudadanos**: solo existen para Boyacá; no hay referente nacional.
- **Comparación en vivo «al minuto»**: hoy la línea del modo en vivo usa el
  conteo nacional que carga el cron cada madrugada. Para hacerla en tiempo real
  habría que pedir la caja del país (≈ 1 MB en temporada seca) desde la página,
  lo que en producción no conviene porque php-fpm no puede escribir la caché.

## Tablas (migración `database/migrations/046_focos_calor_historico.sql`)

**`fen_focos_historico`** — una fila por detección.

| Campo | Contenido |
|---|---|
| `adquirido`, `fecha` | Fecha y hora de adquisición (UTC) y su fecha |
| `lat`, `lon` | Coordenadas (5 decimales) |
| `frp` | Potencia radiativa del fuego, MW |
| `brillo` | Temperatura de brillo (`bright_ti4`), K |
| `confianza` | `l` baja, `n` nominal, `h` alta |
| `satelite`, `instrumento`, `producto` | `N20`, `VIIRS`, `VIIRS_NOAA20_SP` o `_NRT` |
| `dia_noche`, `tipo` | `D`/`N`; tipo de FIRMS (2 = fuente fija; vacío en NRT) |
| `fuente_fija` | 1 = industria u otra fuente permanente (ver «Fuentes fijas») |
| `en_boyaca`, `municipio_dane`, `municipio` | Si cae en Boyacá y en qué municipio (límites de `assets/js/boyaca_low.js`) |

Clave única `(satelite, adquirido, lat, lon)`: volver a cargar un tramo no
duplica. Cuando llega el archivo SP de fechas que estaban con NRT, las filas
NRT de esas fechas se borran y entran las del archivo (versión definitiva).
La caja consultada incluye los departamentos vecinos (`en_boyaca = 0`); el
mapa y la API solo muestran los de Boyacá.

**`fen_focos_tramos`** — cada tramo de días ya pedido a FIRMS (producto,
desde, hasta, filas, cuántas en Boyacá, cuándo). Sirve para **reanudar** la
carga sin repetir peticiones y para saber qué días están cubiertos (un día
sin focos también es un dato).

**`fen_focos_departamentos`** — conteo diario de focos por departamento de
Colombia (todas las detecciones y, aparte, las fijas). Ver «Comparación con
Colombia».

**`fen_focos_celdas_fijas`** — celdas de 0,005° donde el archivo de FIRMS
marcó una fuente fija en el país; sirven para reconocerlas en lo NRT del
conteo nacional.

En `fen_focos_tramos` los tramos del conteo nacional llevan el producto con el
sufijo `@COL` (por ejemplo `VIIRS_NOAA20_SP@COL`).

La migración también actualiza la ficha `nasa_firms` del catálogo
`etl_fuentes` (módulo y descripción). Es idempotente.

## Carga y actualización

| Qué | Comando | Cuándo |
|---|---|---|
| Carga histórica (una vez) | `php scripts/fenomenos_historico.php` (2020-01-01 a hoy, Boyacá y Colombia) | Al instalar. Tarda unos 50 minutos (≈ 22 de Boyacá y ≈ 28 del conteo nacional, unas 1.020 peticiones). Es reanudable: si se corta, se vuelve a ejecutar igual. `--ambito=boyaca` o `--ambito=colombia` hace solo una parte. |
| Rango a la medida | `php scripts/fenomenos_historico.php --desde=2023-01-01 --hasta=2023-12-31` | Si se quiere recargar algo. `--sin-reanudar` vuelve a pedir aunque ya esté. |
| Carga diaria | Dentro de `scripts/etl_runner.php` (cron 3:15 a. m.) | Automática. También `php scripts/fenomenos_historico.php --diario`. |
| Ver lo cargado | `php scripts/fenomenos_historico.php --resumen` | Focos por año, meses y municipios con más focos. |

La carga diaria (`fh_actualizar_diario()` en `website/lib/focos_historico.php`):

Para Boyacá (detalle) y para Colombia (conteo por departamento):

1. Si FIRMS publicó más archivo SP del que hay cargado, lo trae y reemplaza
   las filas NRT de esas fechas.
2. Vuelve a pedir el NRT de los últimos 5 días (el día anterior suele estar
   incompleto a la hora del cron) y, si el cron estuvo parado, rellena desde
   el último día cargado.
3. Recalcula las fuentes fijas de Boyacá (`fh_marcar_fuentes_fijas()`).
4. Deja la corrida en la bitácora `etl_corridas` (fuente `nasa_firms`), que se
   ve en CMS › Fuentes de datos.

`etl_runner.php --sin-focos` la omite. Si falla, el runner sale con código 1
como con cualquier otra fuente.

## API (`website/api/fenomenos.php`)

Todas responden JSON y `Cache-Control: max-age=900`. Fechas `AAAA-MM-DD`; sin
fechas se toman los últimos 30 días; se recortan a hoy y se ordenan si llegan
al revés.

| Recurso | Devuelve |
|---|---|
| `?recurso=focos_cobertura` | `desde`, `hasta` cargados; focos en Boyacá por año (`anios`) y por mes (`meses`), sin fuentes fijas. |
| `?recurso=focos_historico&desde=…&hasta=…[&municipio=15001][&fijas=1]` | `total`, `dias_con_focos`, `frp_total`, `frp_max`; `serie` por día (≤ 92 días) o por mes, con ceros; `municipios` ordenados por focos; `modo` = `puntos` (hasta 4.000, campos en `puntos_campos`) o `celdas` (0,05°, campos en `celdas_campos`); `avisos` si el rango se sale de lo cargado. |
| `?recurso=focos_historico…` (clave `comparacion`) | Boyacá frente a Colombia en el mismo periodo: focos, `participacion_pct`, `participacion_area_pct`, densidades por 1.000 km², `puesto_focos`, `puesto_densidad`, `primeros` (5 departamentos) y `serie` `{periodo: [boyacá, colombia]}`. `null` si el periodo no tiene conteo nacional. |
| `?recurso=focos_comparacion[&dias=7 \| &desde=…&hasta=…]` | Solo la comparación. Sin fechas, los últimos `dias` con conteo nacional (modo en vivo). |
| `?recurso=eonet_historico&desde=…&hasta=…` | Eventos de NASA EONET (todas las categorías) en Colombia, con departamento, `en_boyaca` y `en_colombia`. Caché de 6 h en disco. |
| `?recurso=reportes&desde=…&hasta=…` | Reportes ciudadanos publicables del periodo (sin fechas sigue igual: últimos 120 días). |

El resto (`todo`, `enso`, `focos`, `reportes`, `bomberos`, `historico`) no
cambió.

## Puesta en producción

1. **Código y migración**: se publican con el despliegue normal (`git push` a
   `main`). El `deploy.sh` del servidor aplica sola la migración nueva
   `046_focos_calor_historico.sql` y copia `website/` al docroot. No hay que
   tocar el crontab: el cron de las 3:15 a. m. ya corre `etl_runner.php`, que
   ahora también guarda los focos nuevos.
2. **Carga histórica (una sola vez, como root)**, después de que el despliegue
   haya aplicado la migración:

   ```bash
   nohup php /opt/observatorios/repo/scripts/fenomenos_historico.php \
       --sitio=/var/www/html/observatorioboyaca \
       >> /var/log/observatorios_focos_historico.log 2>&1 &
   tail -f /var/log/observatorios_focos_historico.log
   ```

   Usa la clave de FIRMS guardada en el CMS (`app_settings`) y la base de datos
   de `config/database.local.php` del docroot. Carga Boyacá y el conteo
   nacional; tarda unos 50 minutos; si se
   interrumpe, se vuelve a ejecutar el mismo comando y sigue donde iba. Al
   final imprime los focos por año y los municipios con más focos.
3. Comprobar: `php /opt/observatorios/repo/scripts/fenomenos_historico.php --sitio=/var/www/html/observatorioboyaca --resumen`
   y abrir el micrositio Ambiental › Fenómenos en Boyacá › Mapa integrado ›
   Histórico.

Mientras no se haga el paso 2 el modo histórico dice que todavía no hay datos
cargados; el modo en vivo sigue funcionando igual.

## Archivos

- `database/migrations/046_focos_calor_historico.sql` — tablas.
- `website/lib/focos_historico.php` — descarga, carga, consulta.
- `scripts/fenomenos_historico.php` — carga histórica y modo diario (CLI).
- `scripts/etl_runner.php` — llama a la carga diaria.
- `website/api/fenomenos.php` — recursos `focos_cobertura`, `focos_historico`,
  `eonet_historico` y `reportes` con fechas.
- `website/lib/fenomenos.php` — `fen_reportes_periodo()`; el modo en vivo
  pide a FIRMS como máximo 5 días (con más, la API responde error).
- `website/lib/agua.php` — `agua_nivel_nacional()` (estaciones en alerta del país).
- `website/data/fenomenos/departamentos_colombia.json` — límites y áreas de
  los departamentos (generado).
- `website/include/fenomenos-tab.php` — selector de modo, panel histórico,
  gráfica y reproducción.

## Limitaciones

- El archivo de VIIRS NOAA-20 empieza en **abril de 2018**; la carga arranca
  en 2020. Para años anteriores habría que usar Suomi NPP (desde 2012) o
  MODIS (desde 2000), que son series distintas y no deben sumarse.
- El archivo SP va unos 3 meses atrás; lo más reciente es NRT, que FIRMS
  reprocesa después (coordenadas y clasificación pueden cambiar un poco). La
  carga diaria lo reemplaza sola cuando sale el archivo.
- Un foco es una **detección térmica** de un píxel de 375 m, no un incendio
  confirmado; un mismo incendio grande da varios focos y uno bajo nubes, ninguno.
- La inferencia de fuentes fijas en lo NRT depende de que el archivo ya las
  haya visto; una industria nueva aparecerá como foco hasta que salga el SP.
- El histórico de EONET sobre Boyacá es casi vacío: sirve de complemento, no
  de fuente principal.
- El filtro de provincia del mapa no se aplica al modo histórico; para eso
  está el selector de municipio.
- La comparación nacional usa límites departamentales generalizados (≈ 1 km):
  un foco a pocos cientos de metros de un límite puede quedar en el
  departamento vecino.
- La regla de calor recurrente puede marcar como fija una quema agrícola que
  se repite en el mismo predio muchos años; con 8 días en 3 años el caso es
  raro, y el interruptor «Incluir fuentes fijas» deja verlas.
