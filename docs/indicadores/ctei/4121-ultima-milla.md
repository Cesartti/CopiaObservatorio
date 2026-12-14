# Hogares conectados mediante el proyecto Última Milla

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4121 — **código repetido en la hoja; ver README** |
| Categoría | Tecnologías de la Información y las Comunicaciones (TIC) |
| Subcategoría | Acceso y Conectividad Digital |
| Entidad | Ministerio de Tecnologías de la Información y las Comunicaciones |
| Fuente | [https://colombiatic.mintic.gov.co/679/w3-propertyvalue-188411.html](https://colombiatic.mintic.gov.co/679/w3-propertyvalue-188411.html) |
| Hoja de origen | «Ultima Milla» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` (la hoja INDICADORES la llama «Ultima milla») · 30 filas |
| Periodo | 2020-2024 |
| Conjuntos del tablero | `cti_ultima_milla` |
| Página del tablero | Acceso y conectividad digital › Proyecto Última Milla ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=acceso-conectividad&pag=ultima-milla)) |

## Descripción

El indicador Ultima Milla: Hogares Conectados busca conectar con Internet fijo a 500 mil hogares de estratos 1 y 2 quienes podrán acceder a este servicio con tarifas mensuales asequibles.

## Desagregaciones que trae la hoja

Año (2020-2024), fecha de corte y territorio (nacional y 5 departamentos). Valor = inversión del proyecto en millones de pesos.

## Observaciones

El indicador habla de «hogares conectados», pero la hoja solo trae inversión. Los valores se repiten de un año a otro (parecen acumulados): no se suman años.

## Comparación con el nivel nacional

La hoja trae la fila «Nacional». Medida comparable: participación de Boyacá en la inversión nacional (Boyacá / total nacional): 1,6 % en 2020, 4,3 % en 2021 y 3,9 % en 2022 a 2024. Se escribe en la nota de la página porque el tablero no divide filas distintas; ojo: el total nacional baja de 465.348 a 228.268 entre 2020 y 2021.

## Cómo se actualiza

1. Descargar los datos nuevos de: MinTIC · ColombiaTIC, proyecto Última Milla. Enlace de la ficha: https://colombiatic.mintic.gov.co/679/w3-propertyvalue-188411.html
2. Pegar los datos en la hoja «Ultima Milla» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_ultima_milla`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 28).
