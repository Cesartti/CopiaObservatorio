# Investigadores Reconocidos

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4121 — **código repetido en la hoja; ver README** |
| Categoría | Ciencia, Tecnología e Innovación |
| Subcategoría | Capacidades del Sistema de CTeI |
| Entidad | Ministerio de Ciencia Tecnología e Innovación |
| Fuente | [https://minciencias.gov.co/la-ciencia-en-cifras/investigadores](https://minciencias.gov.co/la-ciencia-en-cifras/investigadores) |
| Hoja de origen | «Investigadores Reconocidos» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` · 1.817 filas |
| Periodo | 2013-2021 |
| Conjuntos del tablero | `cti_investigadores` |
| Página del tablero | Gestión de ciencia, tecnología e innovación › Investigadores reconocidos ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=gestion-ctei&pag=investigadores)) |

## Descripción



## Desagregaciones que trae la hoja

Convocatoria (640 de 2013 a 894 de 2021), área y gran área, género, nivel de formación, categoría, edad, municipio de residencia e institución de afiliación. Una fila = un investigador en una convocatoria.

## Observaciones

Datos personales: la hoja trae el identificador del investigador y su edad. El tablero no los publica: deja la edad en grupos de diez años y solo muestra conteos.

## Comparación con el nivel nacional

La hoja solo trae datos de Boyacá: no permite calcular la participación de Boyacá en el total nacional ni su puesto entre departamentos. Para hacerlo habría que agregar a la hoja el total nacional (o los demás departamentos) de la misma fuente. La página lo dice en su nota de fuente.

## Cómo se actualiza

1. Descargar los datos nuevos de: Minciencias · resultados de la convocatoria de reconocimiento de investigadores (ScienTI / datos abiertos). Enlace de la ficha: https://minciencias.gov.co/la-ciencia-en-cifras/investigadores
2. Pegar los datos en la hoja «Investigadores Reconocidos» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_investigadores`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 32).
