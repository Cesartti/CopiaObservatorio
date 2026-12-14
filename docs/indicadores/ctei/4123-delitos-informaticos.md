# Delitos Informáticos

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4123 — **código repetido en la hoja; ver README** |
| Categoría | Tecnologías de la Información y las Comunicaciones (TIC) |
| Subcategoría | Seguridad Digital |
| Entidad | Secretaría de Gobierno (Base de datos SIEDCO Policia Nacional) |
| Fuente | [SIEDCO](SIEDCO) |
| Hoja de origen | «Delitos Informáticos» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` · 8.577 filas |
| Periodo | 2020-2026 |
| Conjuntos del tablero | `cti_delitos_informaticos` |
| Página del tablero | Educación digital y seguridad digital › Delitos informáticos ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=educacion-seguridad-digital&pag=delitos-informaticos)) |

## Descripción

El indicador número de delitos informáticos registrados por la Policía Nacional, corresponden a las conductas tipificadas en el Título VII Bis del Código Penal Colombiano relacionadas con la protección de la información, los datos y los sistemas informáticos.

## Desagregaciones que trae la hoja

Fecha del hecho, mes, año (2020 a junio de 2026), municipio, provincia, conducta y artículo del Código Penal, cantidad.

## Observaciones

Solo se publican conteos por mes, municipio y conducta (sin fecha exacta). La columna «Cod mes» mezcla números y textos.

## Comparación con el nivel nacional

La hoja solo trae datos de Boyacá: no permite calcular la participación de Boyacá en el total nacional ni su puesto entre departamentos. Para hacerlo habría que agregar a la hoja el total nacional (o los demás departamentos) de la misma fuente. La página lo dice en su nota de fuente.

## Cómo se actualiza

1. Descargar los datos nuevos de: Policía Nacional · SIEDCO (delitos informáticos, Ley 1273 de 2009), consolidado por la Secretaría de Gobierno. Enlace de la ficha: SIEDCO
2. Pegar los datos en la hoja «Delitos Informáticos» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_delitos_informaticos`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 29).
