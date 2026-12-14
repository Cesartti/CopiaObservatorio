# Fichas de los indicadores del Observatorio CTeI

Una ficha en Markdown por cada fila de la hoja «INDICADORES» de la base del equipo
`database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` (fuera de git). Paso «fuentes → MD → repositorio»:
la ficha dice de dónde sale cada indicador, qué trae la hoja, dónde se ve en el tablero nativo
(`scripts/tableros/cti.php`, `website/tablero.php?obs=cti`), cómo se compara Boyacá con el país y cómo se actualiza.

- La hoja «INDICADORES» tiene **33 indicadores** (34 filas contando el encabezado) y el libro, 34 hojas (33 de datos + INDICADORES).
- Las 33 fichas tienen hoja de datos y página en el tablero.
- Generadas el 14-dic-2026. Si cambia la hoja «INDICADORES», hay que regenerarlas.

## Índice

| Código | Indicador | Subcategoría | Hoja de datos | Periodo | Página del tablero |
|---|---|---|---|---|---|
| 4000 | [Diseños industriales registrados](4000.md) | Investigación, Desarrollo e Innovación (I+D+i) | Diseños industriales | 2020-2025 | Gestión de ciencia, tecnología e innovación › Diseños industriales |
| 4001 | [Patentes Publicadas](4001.md) | Investigación, Desarrollo e Innovación (I+D+i) | Patentes | 2020-2025 | Gestión de ciencia, tecnología e innovación › Patentes |
| 4002 | [Oferta de programas de maestría y doctorado](4002.md) | Formación Capital Humano | Maestrías_Doctorados | 2018-2026 | Gestión de ciencia, tecnología e innovación › Maestrías y doctorados |
| 4004 | [Proyectos de investigación e innovación](4004.md) | Investigación, Desarrollo e Innovación (I+D+i) | Proyectos de investigación e in | 2000-2023 | Gestión de ciencia, tecnología e innovación › Inversión en ACTI |
| 4006 | [Mediana Indice de gobierno digital](4006.md) | Transformación Digital y Gobierno Abierto | Ind Gobierno Digital | 2019-2024 | Acceso y conectividad digital › Índice de Gobierno Digital |
| 4100 | [Índice de brecha digital](4100.md) | Acceso y Conectividad Digital | Ind Brecha Digital | 2020-2025 | Acceso y conectividad digital › Índice de Brecha Digital |
| 4101 | [Hogares con tenencia de bienes TIC](4101.md) | Apropiación y Uso de las TIC | Hogares tenencia bienes | 2020-2025 | Apropiación y uso de las TIC › Bienes TIC en los hogares |
| 4102 | [Hogares con conexión a internet](4102.md) | Acceso y Conectividad Digital | Hog conexion Internet | 2020-2025 | Acceso y conectividad digital › Hogares con Internet |
| 4103 | [Sitios de uso de Internet](4103.md) | Apropiación y Uso de las TIC | Sitios Uso Internet | 2023-2025 | Apropiación y uso de las TIC › Sitios de uso de Internet |
| 4104 | [Razón principal por la que el hogar no tiene conexión a Internet](4104.md) | Apropiación y Uso de las TIC | Razón No Conexión a internet | 2023-2025 | Apropiación y uso de las TIC › Hogares sin Internet: razones |
| 4105 | [Hogares campesinos con conexión a Internet](4105.md) | Acceso y Conectividad Digital | Hog conexión campesinos | 2020-2025 | Acceso y conectividad digital › Hogares campesinos con Internet |
| 4106 | [Uso de Internet por la población de 5 años o más](4106.md) | Apropiación y Uso de las TIC | Uso Internet | 2020-2025 | Apropiación y uso de las TIC › Uso de Internet |
| 4107 | [Personas que no usan Internet, según su razón principal](4107.md) | Apropiación y Uso de las TIC | Personas que no usan Internet | 2023-2025 | Apropiación y uso de las TIC › Personas que no usan Internet: razones |
| 4108 | [Uso de Internet en la población campesina de 15 años o más](4108.md) | Apropiación y Uso de las TIC | Uso Internet | 2021-2025 | Apropiación y uso de las TIC › Uso de Internet |
| 4109 | [Accesos fijos a Internet](4109.md) | Acceso y Conectividad Digital | Accesos Fijos a Internet x Mun | 2023- junio 2026 | Acceso y conectividad digital › Accesos fijos a Internet |
| 4110 | [Conexiones a televisión por suscripción](4110.md) | Infraestructura y Servicios TIC | Conexiones a T V por suscripcio | 2023- marzo 2026 | Infraestructura y servicios TIC › Televisión por suscripción |
| 4111 | [Personas de 5 años o más que escucharon señal de radio dentro del hogar](4111.md) | Apropiación y Uso de las TIC | Escuchan Radio | 2023-2025 | Apropiación y uso de las TIC › Escucha de radio |
| 4112 | [Líneas de telefonía fija](4112.md) | Infraestructura y Servicios TIC | Líneas de telefonía fija | 2023- junio 2026 | Infraestructura y servicios TIC › Telefonía fija |
| 4113 | [Razones por las cuales no se realizan compras de productos o servicios a través de Internet](4113.md) | Apropiación y Uso de las TIC | Razones No compras Internet | 2021 y 2024 | Apropiación y uso de las TIC › Compras por Internet: razones para no comprar |
| 4114 | [Incidentes de seguridad digitales](4114.md) | Seguridad Digital | Incidente seguridad digitales | 2021 y 2024 | Educación digital y seguridad digital › Seguridad digital en los hogares |
| 4115 | [Acciones que ha realizado después de haber sido víctima de algún incidente de seguridad digital](4115.md) | Seguridad Digital | Acciones victima de seguridad | 2021 y 2024 | Educación digital y seguridad digital › Seguridad digital en los hogares |
| 4116 | [Disponibilidad de bienes TIC en las sedes educativas](4116.md) | Educación y Competencias Digitales | Bienes de sedes educativas | 2023-2024 | Educación digital y seguridad digital › Bienes TIC en las sedes educativas |
| 4117 | [Sedes educativas con bienes TIC para uso pedagógico](4117.md) | Educación y Competencias Digitales | Sedes_edu acceso bienes TIC | 2023-2024 | Educación digital y seguridad digital › Bienes TIC en las sedes educativas |
| 4118 | [Equipos entregados por el programa Computadores para Educar](4118.md) | Educación y Competencias Digitales | Computadores Educar | 2020-julio 2026 | Educación digital y seguridad digital › Computadores para Educar |
| 4120 ⚠ | [Cobertura municipal del servicio móvil](4120-cobertura.md) | Acceso y Conectividad Digital | Cobertura | 2023-junio 2026 | Acceso y conectividad digital › Cobertura del servicio móvil |
| 4121 ⚠ | [Velocidad promedio de descarga de Internet fijo](4121-velocidad-internet.md) | Acceso y Conectividad Digital | Velocidad Internet | 2023-2026 | Acceso y conectividad digital › Velocidad de Internet fijo |
| 4121 ⚠ | [Hogares conectados mediante el proyecto Última Milla](4121-ultima-milla.md) | Acceso y Conectividad Digital | Ultima Milla | 2020-2024 | Acceso y conectividad digital › Proyecto Última Milla |
| 4123 ⚠ | [Delitos Informáticos](4123-delitos-informaticos.md) | Seguridad Digital | Delitos Informáticos | 2020-2026 | Educación digital y seguridad digital › Delitos informáticos |
| 4119 | [Telefonía por estrato y proveedor](4119.md) | Infraestructura y Servicios TIC | Telefonia estrato proveedor | 2023- junio 2026 | Infraestructura y servicios TIC › Telefonía fija |
| 4120 ⚠ | [Revistas Indexadas](4120-revistas-indexadas.md) | Capacidades del Sistema de CTeI | Revistas Indexadas | 2004-2022 | Gestión de ciencia, tecnología e innovación › Revistas indexadas en Publindex |
| 4121 ⚠ | [Investigadores Reconocidos](4121-investigadores-reconocidos.md) | Capacidades del Sistema de CTeI | Investigadores Reconocidos | 2013-2021 | Gestión de ciencia, tecnología e innovación › Investigadores reconocidos |
| 4122 | [Grupos de Investigacion Reconocidos](4122.md) | Capacidades del Sistema de CTeI | Grupos de Investigacion | 2013-2021 | Gestión de ciencia, tecnología e innovación › Grupos de investigación |
| 4123 ⚠ | [Museos dentro del departamento](4123-museos.md) | Talento y Apropiación Social | Museos | NN | Gestión de ciencia, tecnología e innovación › Museos y centros de ciencia |

⚠ = código repetido en la hoja (ver abajo). Las fichas con código repetido se nombran `<código>-<hoja>.md` para que no se pisen.

## Códigos repetidos en la hoja «INDICADORES»

| Código | Filas de la hoja | Indicadores |
|---|---|---|
| 4120 | 26 y 31 | Cobertura municipal del servicio móvil (TIC) · Revistas indexadas (CTeI) |
| 4121 | 27, 28 y 32 | Velocidad promedio de descarga de Internet fijo (TIC) · Hogares conectados Última Milla (TIC) · Investigadores reconocidos (CTeI) |
| 4123 | 29 y 34 | Delitos informáticos (TIC) · Museos dentro del departamento (CTeI) |

Qué pasó: la serie 41xx es la de TIC y los cuatro indicadores nuevos de CTeI (revistas, investigadores,
grupos —4122— y museos) se numeraron siguiendo esa serie, encima de códigos ya usados. Además
«Última Milla» repite el 4121 de «Velocidad».

**Propuesta (para que la decida el equipo; no son códigos definitivos):**

1. Los indicadores TIC conservan su código: 4120 Cobertura, 4121 Velocidad, 4123 Delitos informáticos.
2. «Última Milla» pasa al siguiente código libre de la serie TIC (sería 4124).
3. Los cuatro de CTeI (revistas, investigadores, grupos y museos) salen de la serie 41xx y van a la serie
   40xx de Ciencia, Tecnología e Innovación. **Cuidado:** en la hoja están libres 4003, 4005, 4007 y 4008,
   pero en el portal publicado esos números ya son otros indicadores (carpetas `website/indicador/4003`
   «Modelos de utilidad», 4005 «Patentes de invención», 4007 «Jóvenes investigadores por área OCDE»,
   4008 «Programas de maestría y doctorado»). Para no chocar con ninguna de las dos numeraciones conviene
   tomar códigos que no existan en ninguna, por ejemplo a partir de 4031 (el portal llega a 4030).
4. De paso, conviene alinear la numeración de la hoja con la del portal: hoy no coinciden
   (en la hoja 4002 es «Oferta de maestrías y doctorados»; en el portal 4002 es «Diseños industriales»,
   y los indicadores del portal 4027 «Grupos» y 4029 «Investigadores» son los mismos temas que los nuevos
   4122 y 4121 de la hoja). Según la decisión del 01-oct-2026, se mueve la ficha y no la carpeta publicada.

## Nombres de hoja que no coinciden

La columna «Nombre hoja» de «INDICADORES» no siempre es el nombre real de la hoja:

| Código | Dice «INDICADORES» | Hoja real |
|---|---|---|
| 4102 | «Hog conexión internet» | «Hog conexion Internet» |
| 4108 | «Uso Internet Campesina» | «Uso Internet» |
| 4110 | «Conexiones a T.V por suscripcio» | «Conexiones a T V por suscripcio» |
| 4111 | «Escuchan radio» | «Escuchan Radio» |
| 4121 | «Ultima milla» | «Ultima Milla» |
| 4122 | «Grupos de Investigacion Reconocidos» | «Grupos de Investigacion» |

El CMS reemplaza los datos de cada conjunto por **nombre de hoja**: si se renombra una hoja, hay que
actualizar también el conjunto (o volver a generar la semilla con `scripts/tableros_semilla.php --obs=cti`).

## Otros problemas de la hoja «INDICADORES»

- 4001 se llama «Patentes Publicadas», pero la hoja trae presentadas, publicadas y concedidas, de invención y de modelo de utilidad.
- 4004 se llama «Proyectos de investigación e innovación» y su descripción habla de «cantidad de proyectos financiados por Minciencias», pero la hoja trae la inversión en ACTI de Boyacá 2000-2023.
- 4100 tiene una diéresis por tilde: «ïndice de brecha digital».
- 4006 dice 2019-2024, pero la hoja ya trae 2025; 4110 dice «2023-marzo 2026» y la hoja va de 2021 a junio de 2026.
- 4111 promete el porcentaje de personas que escuchan radio, pero la hoja solo trae la actividad de escucha.
- 4121 (Última Milla) promete hogares conectados, pero la hoja solo trae inversión.
- 4123 (Museos) no tiene periodo («NN»).
- Varias filas tienen la entidad escrita de dos maneras («Ministerio de Ciencia, Tecnología e Innovación» y «Ministerio de Ciencia Tecnología e Innovación»; MinTIC con y sin punto final).
