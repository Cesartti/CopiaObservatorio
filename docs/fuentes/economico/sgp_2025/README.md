# SGP · municipios de Boyacá, vigencia 2025

| | |
|---|---|
| Observatorio | Económico · Política fiscal |
| Informe | Secretaría de Planeación de Boyacá, 105 páginas |
| Fuentes del informe | SICODIS (DNP) y ejecución presupuestal CUIPO, enero-diciembre de 2025 |
| Recibido | 22-dic-2026 (PDF y Excel de tablas) |
| Publicado | Página «Publicaciones» del portal (`assets/publicaciones/informe-sgp-2025-boyaca.pdf`) |

## Archivos

- `informe_sgp_2025_boyaca.md`: texto y tablas del informe, por página.
- `sgp_2025_por_municipio.csv`: 2.227 registros (tablas 2 a 14 y 18 a 28): asignado, ejecutado y porcentaje, con código DANE.
- `sgp_2025_departamental.csv`: totales por componente.
- `sgp_2025_gasto_por_sector.csv`: resguardos indígenas y municipio ribereño (tablas 15 a 17).
- `verificacion_tabla23.csv`: ver la advertencia.
- `originales/datos_sgp_2025.xlsx`: el Excel recibido.

## Advertencia: tabla 23 (gasto en salud pública)

La tabla 23 del informe **tiene las filas corridas**. Faltan los valores de La Victoria y Soatá, por lo que
desde La Victoria hasta Ventaquemada (73 municipios) cada fila muestra las cifras de otro municipio, y las de
Viracachá y Zetaquirá aparecen repetidas. Se detecta porque el valor asignado no coincide con el de la tabla 7,
y el total asignado (37.150.588.182) difiere del de ingresos (37.142.006.162).

Afecta lo que el texto dice de dos municipios: el 54,2 % atribuido a Páez corresponde a Paipa, y el 44,9 %
atribuido a Sutatenza, a Tenza. **No usar las cifras municipales de la tabla 23 hasta recibir la corrección.**
Las cifras se conservan como se publicaron; `verificacion_tabla23.csv` muestra cada caso.

## Otras observaciones

- El Excel traía nombres de municipio con letras de más o cortados; en los CSV quedan corregidos.
- Valores atípicos que el informe ya señala o conviene verificar: Soatá en régimen subsidiado (294,2 %),
  Sativanorte en alimentación escolar (357,8 %) y Chiquinquirá en libre inversión (1,4 %).

## Comprobación

Todas las filas del Excel se encontraron en el PDF y las sumas coinciden con las filas de total.
