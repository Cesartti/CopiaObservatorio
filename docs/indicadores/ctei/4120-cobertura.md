# Cobertura municipal del servicio móvil

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4120 — **código repetido en la hoja; ver README** |
| Categoría | Tecnologías de la Información y las Comunicaciones (TIC) |
| Subcategoría | Acceso y Conectividad Digital |
| Entidad | Ministerio de Tecnologías de la Información y las Comunicaciones |
| Fuente | [https://ontic.mintic.gov.co/857/w3-propertyvalue-916082.html#data=%7B%22orfilter%22:%22963690%22,%22page%22:1%7D](https://ontic.mintic.gov.co/857/w3-propertyvalue-916082.html#data=%7B%22orfilter%22:%22963690%22,%22page%22:1%7D) |
| Hoja de origen | «Cobertura» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` · 196.032 filas |
| Periodo | 2023-junio 2026 |
| Conjuntos del tablero | `cti_cobertura_movil` |
| Página del tablero | Acceso y conectividad digital › Cobertura del servicio móvil ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=acceso-conectividad&pag=cobertura-movil)) |

## Descripción

El indicador presenta el porcentaje de cobertura del servicio móvil por tecnología, prestador y municipio.

## Desagregaciones que trae la hoja

Periodo (2023-T4 a 2026-T2), operador (4), departamento, municipio, centro poblado, cabecera sí/no y tecnología (2G, 3G, HSPA+, 4G, LTE, 5G). Valor 1/0 = con o sin cobertura. 196 032 filas.

## Observaciones

LTE viene en cero en todas las filas. El tablero deja 2G, 3G, 4G y 5G (130 688 filas, por el límite de 200 000).

## Comparación con el nivel nacional

La hoja no trae el total nacional. Medida comparable: porcentaje de pares localidad-operador con cobertura (promedio de la columna 0/1 × 100). La tarjeta «Tecnología elegida: Boyacá frente al resto de la región» compara Boyacá con Bogotá, Cundinamarca, Santander y Norte de Santander juntos (diferencia en puntos porcentuales).

## Cómo se actualiza

1. Descargar los datos nuevos de: MinTIC · ColombiaTIC, «Cobertura móvil por tecnología, departamento y municipio por proveedor» (datos abiertos). Enlace de la ficha: https://ontic.mintic.gov.co/857/w3-propertyvalue-916082.html#data=%7B%22orfilter%22:%22963690%22,%22page%22:1%7D
2. Pegar los datos en la hoja «Cobertura» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_cobertura_movil`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 26).
