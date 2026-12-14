# Empleo declarado por los prestadores turísticos

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7003 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | MinCIT |
| Fuente | Registro Nacional de Turismo (RNT), campo `num_emp1` |
| Enlace | https://www.datos.gov.co/Comercio-Industria-y-Turismo/Registro-Nacional-de-Turismo-RNT/thwd-ivmp |
| Frecuencia de la fuente y último dato | Mensual. Último dato: corte de octubre de 2026. |
| Página del tablero | Oferta turística › Alojamiento y empleo ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=oferta&pag=alojamiento)) |

## Descripción

Empleados que declaran los prestadores de servicios turísticos activos.

## Cálculo

Suma de `num_emp1`. Participación = empleados de Boyacá / empleados del país × 100.

## Comparación con el nivel nacional

Boyacá: 5.733 empleos declarados, 2,6 % del país (222.060), por debajo de su peso en prestadores (3,7 %): la oferta boyacense es de establecimientos más pequeños.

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

## Observaciones

No es una medición del mercado laboral (para eso, GEIH del DANE): es lo que reporta cada prestador.

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
