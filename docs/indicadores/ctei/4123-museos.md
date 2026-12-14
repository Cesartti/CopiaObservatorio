# Museos dentro del departamento

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4123 — **código repetido en la hoja; ver README** |
| Categoría | Ciencia, Tecnología e Innovación |
| Subcategoría | Talento y Apropiación Social |
| Entidad | Ministerio de las Culturas |
| Fuente | [https://www.sinic.gov.co/tableros/entidades_museales](https://www.sinic.gov.co/tableros/entidades_museales) |
| Hoja de origen | «Museos» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` · 78 filas |
| Periodo | NN |
| Conjuntos del tablero | `cti_museos` |
| Página del tablero | Gestión de ciencia, tecnología e innovación › Museos y centros de ciencia ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=gestion-ctei&pag=museos-centros-ciencia)) |

## Descripción



## Desagregaciones que trae la hoja

Nombre, clasificación, categoría temática, municipio, provincia, dirección, contacto y fuente. Una fila = un museo o centro.

## Observaciones

La hoja trae contactos (correos y teléfonos): el tablero no los publica, ni la dirección. No tiene periodo («NN»).

## Comparación con el nivel nacional

La hoja solo trae datos de Boyacá: no permite calcular la participación de Boyacá en el total nacional ni su puesto entre departamentos. Para hacerlo habría que agregar a la hoja el total nacional (o los demás departamentos) de la misma fuente. La página lo dice en su nota de fuente.

## Cómo se actualiza

1. Descargar los datos nuevos de: Ministerio de las Culturas · SIMCO y páginas de cada museo. Enlace de la ficha: https://www.sinic.gov.co/tableros/entidades_museales
2. Pegar los datos en la hoja «Museos» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_museos`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 34).
