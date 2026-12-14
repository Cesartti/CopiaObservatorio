# Prestadores turísticos por municipio de Boyacá

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7004 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | MinCIT |
| Fuente | Registro Nacional de Turismo (RNT) |
| Enlace | https://www.datos.gov.co/Comercio-Industria-y-Turismo/Registro-Nacional-de-Turismo-RNT/thwd-ivmp |
| Frecuencia de la fuente y último dato | Mensual. Último dato: corte de octubre de 2026. |
| Página del tablero | Oferta turística › Oferta por municipio ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=oferta&pag=municipios)) |

## Descripción

Prestadores, habitaciones, camas y empleos por municipio, categoría y subcategoría, y prestadores por 10.000 habitantes de cada municipio.

## Cálculo

Conteo y sumas por `cod_mun` (código DANE). Tasa municipal = prestadores / población DANE 2026 del municipio × 10.000.

## Comparación con el nivel nacional

112 de 123 municipios tienen al menos un prestador. Villa de Leyva concentra 1.026 (572 por 10.000 hab.), seguido de Paipa (515), Tunja (457), Duitama (291) y Sogamoso (254). Referencia nacional: 24,1 por 10.000 hab.

## Conjuntos de datos y consulta exacta

- `tur_rnt_municipios` · Prestadores turísticos activos en los municipios de Boyacá · actualización del tablero: cada 30 días (720 h).

```sql
SELECT cod_mun, categoria, sub_categoria, count(*) AS prestadores, sum(habitaciones) AS habitaciones, sum(camas) AS camas, sum(num_emp1) AS empleados
WHERE estado_rnt='ACTIVO' AND cod_dpto=15
GROUP BY cod_mun, categoria, sub_categoria
ORDER BY cod_mun
LIMIT 20000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

- `tur_rnt_municipios_densidad` · Prestadores turísticos por 10.000 habitantes en los municipios de Boyacá · actualización del tablero: cada 30 días (720 h).

```sql
SELECT cod_mun, count(*) AS prestadores, sum(habitaciones) AS habitaciones, sum(camas) AS camas, max(case(cod_mun=<código>,<población DANE 2026>, …,true,0)) AS poblacion
WHERE estado_rnt='ACTIVO' AND cod_dpto=15
GROUP BY cod_mun
ORDER BY cod_mun
LIMIT 500
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

Mapa por código DANE. La población municipal está fija en la consulta (DANE 2026).

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
