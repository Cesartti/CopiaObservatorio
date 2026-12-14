# Tráfico vehicular en los peajes de la ANI en Boyacá

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7007 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | Agencia Nacional de Infraestructura (ANI) |
| Fuente | Tráfico vehicular ANI |
| Enlace | https://www.datos.gov.co/Transporte/Tr-fico-Vehicular-ANI/8yi9-t44c |
| Frecuencia de la fuente y último dato | Datos mensuales publicados por semestre. Último dato: mayo de 2026. Serie desde 2014. |
| Página del tablero | Conectividad y movilidad › Peajes de la ANI ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=conectividad&pag=peajes)) |

## Descripción

Vehículos que pasan por los peajes concesionados de la ANI en Boyacá: Tuta y Albarracín (concesión BTS), San Luis de Gaceno (Transversal del Sisga, desde nov-2023) y Saboyá (hasta jun-2017).

## Cálculo

Suma de `cantidadtrafico`. Participación = tráfico de los peajes de Boyacá / tráfico de los 162 peajes de la ANI × 100.

## Comparación con el nivel nacional

2025: 11,9 millones de vehículos en los peajes de Boyacá, 3,84 % del tráfico de la ANI (310,2 millones). Estable entre 3,7 % y 3,9 % desde 2022. Mayo de 2026: 969.502 (3,77 %).

## Conjuntos de datos y consulta exacta

- `tur_peajes_ani` · Tráfico vehicular en los peajes de la ANI, por peaje y mes · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT peaje, date_extract_y(desde) AS anio, date_extract_m(desde) AS mes_num, case((peaje='TUTA' OR peaje like 'ALBARRAC%' OR peaje='SAN LUIS DE GACENO' OR peaje like 'SABOY%'),'Boyacá',true,'Resto del país') AS ambito, sum(cantidadtrafico) AS vehiculos, sum(case((peaje='TUTA' OR peaje like 'ALBARRAC%' OR peaje='SAN LUIS DE GACENO' OR peaje like 'SABOY%'),cantidadtrafico,true,0)) AS vehiculos_boyaca
GROUP BY peaje, anio, mes_num, ambito
ORDER BY anio, mes_num
LIMIT 100000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

- `tur_peajes_boyaca` · Tráfico en los peajes de la ANI en Boyacá, por categoría de vehículo · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT peaje, date_extract_y(desde) AS anio, date_extract_m(desde) AS mes_num, categoriatarifa, sum(cantidadtrafico) AS vehiculos, sum(cantidadexentos787) AS exentos
WHERE (peaje='TUTA' OR peaje like 'ALBARRAC%' OR peaje='SAN LUIS DE GACENO' OR peaje like 'SABOY%')
GROUP BY peaje, anio, mes_num, categoriatarifa
ORDER BY anio, mes_num
LIMIT 100000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

Los peajes del INVÍAS (no concesionados) no están en esta fuente. El tráfico de peajes es un indicador indirecto de movilidad, no de turistas.

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
