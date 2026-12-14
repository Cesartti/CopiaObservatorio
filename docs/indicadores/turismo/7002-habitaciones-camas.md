# Habitaciones y camas turísticas por 10.000 habitantes

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7002 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | MinCIT |
| Fuente | Registro Nacional de Turismo (RNT) |
| Enlace | https://www.datos.gov.co/Comercio-Industria-y-Turismo/Registro-Nacional-de-Turismo-RNT/thwd-ivmp |
| Frecuencia de la fuente y último dato | Mensual. Último dato: corte de octubre de 2026. |
| Página del tablero | Oferta turística › Alojamiento y empleo ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=oferta&pag=alojamiento)) |

## Descripción

Capacidad de alojamiento declarada por los prestadores inscritos (habitaciones y camas) en relación con la población.

## Cálculo

Suma de `habitaciones` y `camas` de los prestadores activos / población × 10.000. Participación de Boyacá = habitaciones de Boyacá / habitaciones del país × 100 (por tipo de alojamiento).

## Comparación con el nivel nacional

Boyacá: 169,9 habitaciones y 392,4 camas por 10.000 habitantes; Colombia: 120,2 y 242,8 (puesto 8 de 33 en ambas). Boyacá tiene 22.689 habitaciones, 3,5 % del país.

## Conjuntos de datos y consulta exacta

- `tur_rnt_densidad` · Prestadores turísticos por 10.000 habitantes, por departamento · actualización del tablero: cada 30 días (720 h).

```sql
SELECT departamento, case(cod_dpto=15,'Boyacá',true,'Resto del país') AS ambito, count(*) AS prestadores, sum(habitaciones) AS habitaciones, sum(camas) AS camas, sum(num_emp1) AS empleados, sum(case(categoria IN ('ESTABLECIMIENTOS DE ALOJAMIENTO TURÍSTICO','VIVIENDAS TURÍSTICAS','OTROS TIPOS DE HOSPEDAJE TURÍSTICOS NO PERMANENTES'),1,true,0)) AS alojamientos, max(case(cod_dpto=<código>,<población DANE 2026>, …,true,0)) AS poblacion
WHERE estado_rnt='ACTIVO' AND cod_dpto != 0
GROUP BY departamento, ambito
ORDER BY departamento
LIMIT 100
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

- `tur_rnt_departamentos` · Prestadores de servicios turísticos activos por departamento y categoría · actualización del tablero: cada 30 días (720 h).

```sql
SELECT departamento, categoria, sub_categoria, case(cod_dpto=15,'Boyacá',true,'Resto del país') AS ambito, count(*) AS prestadores, sum(habitaciones) AS hab, sum(camas) AS cam, sum(num_emp1) AS emp, sum(case(cod_dpto=15,1,true,0)) AS prestadores_boyaca, sum(case(cod_dpto=15,habitaciones,true,0)) AS habitaciones_boyaca, sum(case(cod_dpto=15,camas,true,0)) AS camas_boyaca, sum(case(cod_dpto=15,num_emp1,true,0)) AS empleados_boyaca, max(periodo) AS mes_corte, max(ano) AS anio_corte
WHERE estado_rnt='ACTIVO' AND cod_dpto != 0
GROUP BY departamento, categoria, sub_categoria, ambito
ORDER BY prestadores_boyaca DESC
LIMIT 20000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

Son capacidades declaradas al inscribirse o renovar el RNT, no capacidad verificada.

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
