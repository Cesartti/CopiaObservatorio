# Observatorio de Turismo · tablero de datos e indicadores

Tablero nativo del Observatorio de Turismo (carpeta SharePoint «5.2.6 Observatorio Turismo»), construido el
14-dic-2026. **Sin publicar** (`activo = 0`): solo lo ve el equipo con sesión en el CMS.

- Definición: `scripts/tableros/turismo.php` · semilla: `website/data/tableros/semilla/turismo.json.php` y `datasets/tur_*.json.gz.php`.
- Generar e instalar en local: `php scripts/tableros_semilla.php --obs=turismo --instalar`
  (descarga las APIs en ese momento; si datos.gov.co responde 500/503, repetir: el script no escribe nada si falla un conjunto).
- Ver en local (con sesión del CMS): `http://localhost/Observatorio2026/website/tablero.php?obs=turismo`

## Regla del tablero: Boyacá siempre frente al país

Cada página muestra la cifra de Boyacá junto a la nacional: participación en el total del país, tasa por
10.000 habitantes (población DANE 2026) con el puesto entre los 33 departamentos, o la serie nacional/regional
al lado. Las únicas excepciones las impone la fuente: la encuesta PIT no tiene equivalente nacional y la EMA
del DANE no publica Boyacá (se compara la región Central, que lo incluye, con el total nacional).

## Fichas (códigos 7xxx: PROPUESTA)

El código de indicadores usa 4 dígitos con el primero = observatorio (`website/lib/indicator_files.php` →
`inf_observatories()`: 1 Económico … 5 Género). El 6 quedó para Seguridad y Convivencia (alojado aparte, en
`config/observatorios_externos.php`), así que se **propone el 7 (7000–7999) para Turismo**. No se ha agregado a
`inf_observatories()` todavía: hacerlo cuando se lance el observatorio.

| Código | Indicador | Fuente | Frecuencia de la fuente · último dato | Actualización en el tablero |
|---|---|---|---|---|
| [7001](7001-prestadores-turisticos.md) | Prestadores de servicios turísticos activos | MinCIT · RNT (API thwd-ivmp) | Mensual · oct-2026 | API, cada 30 días |
| [7002](7002-habitaciones-camas.md) | Habitaciones y camas por 10.000 hab. | MinCIT · RNT | Mensual · oct-2026 | API, cada 30 días |
| [7003](7003-empleo-prestadores.md) | Empleo declarado por los prestadores | MinCIT · RNT | Mensual · oct-2026 | API, cada 30 días |
| [7004](7004-prestadores-por-municipio.md) | Prestadores por municipio (y por 10.000 hab.) | MinCIT · RNT | Mensual · oct-2026 | API, cada 30 días |
| [7005](7005-extranjeros-no-residentes.md) | Llegadas de extranjeros no residentes | MinCIT/Migración (API 7wm8-w5ad) | Trimestral · sep-2026 | API, cada 90 días |
| [7006](7006-extranjeros-ciudad-pais.md) | Extranjeros por ciudad de destino y país | MinCIT/Migración | Trimestral · sep-2026 | API, cada 90 días |
| [7007](7007-trafico-peajes-ani.md) | Tráfico en los peajes de la ANI en Boyacá | ANI (API 8yi9-t44c) | Semestral · may-2026 | API, cada 90 días |
| [7008](7008-pasajeros-aereos.md) | Pasajeros aéreos nacionales en Boyacá | Aerocivil (API gb6w-ynu4) | Trimestral · sep-2026 | API, cada 90 días |
| [7009](7009-perfil-visitante-pit.md) | Perfil del visitante (encuesta PIT) | Secretaría de Turismo · Excel | Sin periodicidad · 2024 | Manual (Excel) |
| [7010](7010-ocupacion-hotelera.md) | Ocupación hotelera, región Central | DANE · EMA (anexo Excel) | Mensual · sep-2026 | Manual (script + Excel) |

## Categorías y páginas del tablero

| Categoría | Páginas | Conjuntos |
|---|---|---|
| Oferta turística | Boyacá en el país · Alojamiento y empleo · Oferta por municipio | `tur_rnt_departamentos` (1.024 filas), `tur_rnt_densidad` (33), `tur_rnt_municipios` (726), `tur_rnt_municipios_densidad` (112) |
| Visitantes extranjeros | Boyacá frente al país · Ciudades y países de origen | `tur_extranjeros_departamentos` (4.672), `tur_extranjeros_paises` (2.702), `tur_extranjeros_boyaca` (20.644) |
| Conectividad y movilidad | Peajes de la ANI · Vuelos | `tur_peajes_ani` (16.779), `tur_peajes_boyaca` (3.950), `tur_vuelos` (81), `tur_vuelos_boyaca` (222) |
| Perfil del visitante | Quién nos visita · Viaje y satisfacción | `tur_pit_encuesta` (6.376) |
| Ocupación hotelera | Ocupación hotelera | `tur_ema_ocupacion` (1.204) |

## Privacidad

El Registro Nacional de Turismo trae razón social, NIT, dirección, teléfonos y correos de cada prestador.
**Ninguna consulta pide esas columnas**: todas llegan ya agrupadas por departamento, municipio, categoría y
subcategoría (`count(*)`, `sum(...)`), de modo que esos datos nunca se descargan ni se guardan. Los guías de
turismo (personas naturales) solo aparecen como conteo por municipio. La encuesta PIT se publica igual que en
el tablero Económico (sin identificadores de las personas encuestadas).

## Población usada en las tasas

Las APIs de turismo no traen población. Las consultas del RNT incluyen la proyección DANE 2026 (CNPV 2018) de
cada departamento y de cada municipio de Boyacá dentro de un `case(...)` de SoQL, tomada de la API de MinTIC
`tvzi-ba2g` (campo `poblacion_dane`, 2026-T2). Revisarla una vez al año en `scripts/tableros/turismo.php`
(`$pobDepto`, `$pobMun`) y regenerar la semilla; en producción, además, editar la URL del conjunto en el CMS o
reinstalar la semilla.

## Fuentes sin API (o con API inutilizable) y cómo se actualizan

| Fuente | Situación | Cómo se actualiza |
|---|---|---|
| DANE · Encuesta Mensual de Alojamiento (EMA) | Sin API. Anexo mensual con dirección estable `https://www.dane.gov.co/files/operaciones/EMA/anex-EMA-<mes><año>.xlsx` (mes en tres letras: `sep2026`). Boyacá va dentro de la región Central. | `python scripts/turismo_ema_ocupacion.py` baja el anexo más reciente (o `--anexo ruta.xlsx`) y escribe `database/seeds/turismo/EMA_ocupacion_regional.xlsx`; subirlo en CMS › Tableros de datos › Turismo › Datos sobre `tur_ema_ocupacion`. Cada mes, unos 45 días después del cierre. |
| Encuesta PIT (Secretaría de Turismo) | La API `vaev-r5if` solo trae 2023–2024 y sin las agrupaciones del equipo; el Excel trae 2022–2024. | Hoja TURISMO de `database/seeds/BASE DX OBS ECONÓMICO.xlsx`; al recibir una encuesta nueva, subir el libro en CMS › Tableros de datos › Turismo › Datos (actualiza `tur_pit_encuesta`; el tablero Económico tiene su propio conjunto `turismo`, que se actualiza aparte). |
| Parques Nacionales Naturales · visitantes | Sin API en datos.gov.co (búsqueda del 14-dic-2026). Boyacá: PNN El Cocuy, SFF Iguaque y PNN Pisba. | Parques Nacionales publica las cifras de visitantes en su sitio en Excel/PDF. Pendiente: pedir la serie mensual por área protegida y agregarla como conjunto Excel. No se incluyó en el tablero. |
| Supertransporte · pasajeros en terminales (`eh75-8ah6`) | La API existe y **sí incluye Boyacá** (terminales de Tunja, Duitama, Sogamoso y Chiquinquirá, dic-2020 a abr-2026), pero las consultas agregadas no responden: más de 5 minutos o error, y el motor corta las descargas a los 120 s. | Fuera del tablero. Opciones: pedir a Supertransporte una vista agregada por terminal y mes, o un script que la descargue de noche con tiempo largo y la suba como Excel. |
| Policía · turistas víctimas de delitos (`p2r3-hbie`) | 0 registros en Boyacá (la base tiene pocos casos, casi todos en Antioquia y Nariño). | No se incluyó: no aporta. |

## Observatorio oculto

`tablero.php` solo acepta observatorios de `config/observatories.php`, que alimenta menú, portada, micrositios,
buscador y numeración de indicadores. Para no exponerlo:

- `website/config/observatorios_internos.php` (nuevo) declara «turismo» y solo lo leen `tablero.php`,
  `cms/tableros-datos.php` y `cms/tablero-editor.php`.
- `tablero.php` responde **404** a quien no tenga sesión del CMS mientras el tablero siga sin publicar, y su enlace
  «volver» lleva a la portada (no hay micrositio).
- No se creó la migración `047_observatorio_turismo.sql`: los tableros no usan la tabla `observatories`, y una fila
  allí saldría en los filtros públicos de noticias (`noticias.php`) y boletines.

Para lanzar el observatorio completo: mover la entrada a `observatories.php`, agregar la fila a `observatories` con una
migración (`047_observatorio_turismo.sql`), sumar `7 => turismo` a `inf_observatories()` y publicar el tablero en
CMS › Tableros de datos › Ajustes.
