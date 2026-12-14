# Velocidad promedio de descarga de Internet fijo

| Campo | Valor |
|---|---|
| Código (hoja INDICADORES) | 4121 — **código repetido en la hoja; ver README** |
| Categoría | Tecnologías de la Información y las Comunicaciones (TIC) |
| Subcategoría | Acceso y Conectividad Digital |
| Entidad | Ministerio de Tecnologías de la Información y las Comunicaciones |
| Fuente | [https://colombiatic.mintic.gov.co/679/w3-propertyvalue-754338.html](https://colombiatic.mintic.gov.co/679/w3-propertyvalue-754338.html) |
| Hoja de origen | «Velocidad Internet» en `database/seeds/BASE DATOS CTeI 2026-12-14.xlsx` · 646.679 filas |
| Periodo | 2023-2026 |
| Conjuntos del tablero | `cti_velocidad_deptos`, `cti_velocidad_boyaca` |
| Página del tablero | Acceso y conectividad digital › Velocidad de Internet fijo ([abrir en local](http://localhost/Observatorio2026/website/tablero.php?obs=cti&cat=acceso-conectividad&pag=velocidad-internet-fijo)) |

## Descripción

El indicador presenta la velocidad promedio de descarga de Internet fijo por municipio, proveedor, tecnología, información de proveedores de internet, entre otros.

## Desagregaciones que trae la hoja

Periodo (2023-T4 a 2026-T2), proveedor, departamento, municipio, segmento, categoría y tecnología de acceso, velocidad de bajada y de subida del plan, accesos. 646 679 filas.

## Observaciones

La velocidad promedio oficial está ponderada por accesos (Σ velocidad × accesos / Σ accesos): el tablero no puede multiplicar columnas, así que muestra los accesos por rango de velocidad. Se recomienda agregar al Excel una columna «VELOCIDAD BAJADA x ACCESOS».

## Comparación con el nivel nacional

La hoja no trae el total nacional. La velocidad promedio ponderada (Σ velocidad × accesos / Σ accesos) no se puede calcular en el tablero porque el motor no multiplica columnas; la comparación se hace con la distribución de los accesos por rango de velocidad: dona de Boyacá frente a dona del resto de la región (Bogotá, Cundinamarca, Santander y Norte de Santander). Las velocidades ponderadas calculadas fuera del tablero están en la comparación con el Power BI (2026-T2: Boyacá 353,9 Mbps; cinco departamentos 868,3 Mbps).

## Cómo se actualiza

1. Descargar los datos nuevos de: MinTIC · ColombiaTIC, «Internet fijo: velocidad y accesos por proveedor» (datos abiertos). Enlace de la ficha: https://colombiatic.mintic.gov.co/679/w3-propertyvalue-754338.html
2. Pegar los datos en la hoja «Velocidad Internet» del libro de la base (mismos encabezados, una fila de encabezado y sin filas de totales).
3. En el CMS: **Tableros de datos**, observatorio CTeI, pestaña de datos, recuadro «Actualizar con el libro de Excel»: subir el libro completo; cada hoja reemplaza los datos de los conjuntos que la usan (aquí `cti_velocidad_deptos`, `cti_velocidad_boyaca`). Para actualizar solo esta hoja, usar el botón «Reemplazar datos con un archivo» en la fila del conjunto. Las opciones de preparación (filtrar / agrupar) se vuelven a aplicar solas.
4. Revisar la página del tablero: que el último periodo aparezca y que las cifras de cabecera de Boyacá cambien como se espera.
5. Actualizar en esta ficha el periodo y la fecha.

---
Ficha generada el 14-dic-2026 a partir de la hoja «INDICADORES» (fila 27).
