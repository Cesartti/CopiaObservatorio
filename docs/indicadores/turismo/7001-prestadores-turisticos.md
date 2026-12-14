# Prestadores de servicios turísticos activos

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7001 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | Ministerio de Comercio, Industria y Turismo (MinCIT) |
| Fuente | Registro Nacional de Turismo (RNT) |
| Enlace | https://www.datos.gov.co/Comercio-Industria-y-Turismo/Registro-Nacional-de-Turismo-RNT/thwd-ivmp |
| Frecuencia de la fuente y último dato | Mensual (corte del registro). Último dato al 14-dic-2026: corte de octubre de 2026. |
| Página del tablero | Oferta turística › Boyacá en el país ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=oferta&pag=boyaca-en-el-pais)) |

## Descripción

Número de prestadores de servicios turísticos con inscripción activa en el RNT, por departamento, categoría y subcategoría.

## Cálculo

Conteo de registros con `estado_rnt = 'ACTIVO'`. Tasa = prestadores / población × 10.000. Participación = prestadores de Boyacá / prestadores del país × 100.

## Comparación con el nivel nacional

Boyacá: 4.767 prestadores, 3,7 % del país (128.720). 35,7 por 10.000 habitantes frente a 24,1 en Colombia: puesto 6 de 33 departamentos (8.º en número absoluto). Boyacá tiene el 2,5 % de la población del país.

## Conjuntos de datos y consulta exacta

- `tur_rnt_departamentos` · Prestadores de servicios turísticos activos por departamento y categoría · actualización del tablero: cada 30 días (720 h).

```sql
SELECT departamento, categoria, sub_categoria, case(cod_dpto=15,'Boyacá',true,'Resto del país') AS ambito, count(*) AS prestadores, sum(habitaciones) AS hab, sum(camas) AS cam, sum(num_emp1) AS emp, sum(case(cod_dpto=15,1,true,0)) AS prestadores_boyaca, sum(case(cod_dpto=15,habitaciones,true,0)) AS habitaciones_boyaca, sum(case(cod_dpto=15,camas,true,0)) AS camas_boyaca, sum(case(cod_dpto=15,num_emp1,true,0)) AS empleados_boyaca, max(periodo) AS mes_corte, max(ano) AS anio_corte
WHERE estado_rnt='ACTIVO' AND cod_dpto != 0
GROUP BY departamento, categoria, sub_categoria, ambito
ORDER BY prestadores_boyaca DESC
LIMIT 20000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

- `tur_rnt_densidad` · Prestadores turísticos por 10.000 habitantes, por departamento · actualización del tablero: cada 30 días (720 h).

```sql
SELECT departamento, case(cod_dpto=15,'Boyacá',true,'Resto del país') AS ambito, count(*) AS prestadores, sum(habitaciones) AS habitaciones, sum(camas) AS camas, sum(num_emp1) AS empleados, sum(case(categoria IN ('ESTABLECIMIENTOS DE ALOJAMIENTO TURÍSTICO','VIVIENDAS TURÍSTICAS','OTROS TIPOS DE HOSPEDAJE TURÍSTICOS NO PERMANENTES'),1,true,0)) AS alojamientos, max(case(cod_dpto=<código>,<población DANE 2026>, …,true,0)) AS poblacion
WHERE estado_rnt='ACTIVO' AND cod_dpto != 0
GROUP BY departamento, ambito
ORDER BY departamento
LIMIT 100
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

La población no viene en la API del RNT: se fija en la consulta con la proyección DANE 2026 (CNPV 2018) publicada en la API tvzi-ba2g de MinTIC. Revisarla cada año. Las 11 filas sin departamento («NO DETERMINADO») se excluyen.

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
