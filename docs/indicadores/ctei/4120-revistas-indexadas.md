# Revistas Indexadas

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4120 — **código repetido en la hoja; ver README** |
| Categoría | Ciencia, Tecnología e Innovación |
| Subcategoría | Capacidades del Sistema de CTeI |
| Entidad | Ministerio de Ciencia Tecnología e Innovación |
| Fuente | [https://scienti.minciencias.gov.co/publindex/#/revistasPublindex/historico](https://scienti.minciencias.gov.co/publindex/#/revistasPublindex/historico) |
| Hoja de origen | «Revistas Indexadas» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` · 172 filas |
| Periodo | 2004-2022 |
| Conjuntos del tablero | `cti_revistas_indexadas` |
| Página del tablero | Gestión de ciencia, tecnología e innovación › Revistas indexadas en Publindex ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=gestion-ctei&pag=revistas-indexadas)) |

## Descripción



## Desagregaciones que trae la hoja

ISSN, revista, año de vigencia (2004-2022), categoría (A2, B, C), municipio, área y gran área, institución editora y tipo. Una fila = una revista en un año de vigencia.

## Observaciones

Es el histórico de Publindex hasta 2022; no incluye la convocatoria 2026.

## Comparación con el nivel nacional

La hoja solo trae datos de Boyacá: no permite calcular la participación de Boyacá en el total nacional ni su puesto entre departamentos. Para hacerlo habría que agregar a la hoja el total nacional (o los demás departamentos) de la misma fuente. La página lo dice en su nota de fuente.

## Cómo se actualiza

1. Descargar los datos nuevos de: Minciencias · Publindex, revistas indexadas por año de vigencia (datos abiertos). Enlace de la ficha: https://scienti.minciencias.gov.co/publindex/#/revistasPublindex/historico
2. Pegar los datos en la hoja «Revistas Indexadas» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_revistas_indexadas`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 31).
