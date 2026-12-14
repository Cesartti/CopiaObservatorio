# Llegadas de extranjeros no residentes

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7005 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | MinCIT con datos de Migración Colombia |
| Fuente | Extranjeros no residentes |
| Enlace | https://www.datos.gov.co/Comercio-Industria-y-Turismo/Extranjeros-No-Residentes/7wm8-w5ad |
| Frecuencia de la fuente y último dato | Mensual, publicada por trimestres. Último dato: septiembre de 2026. Serie desde 2015. |
| Página del tablero | Visitantes extranjeros › Boyacá frente al país ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=extranjeros&pag=boyaca-pais)) |

## Descripción

Extranjeros no residentes que ingresan al país, por departamento y ciudad de hospedaje declarados y mes.

## Cálculo

Suma de `cant_extranjeros_no_residentes`. Participación = Boyacá / total nacional × 100.

## Comparación con el nivel nacional

2025: 10.398 llegadas a Boyacá de 4.677.578 en el país (0,22 %), puesto 17 de 34 (incluye «Sin especificar»). La participación se ha mantenido entre 0,20 % y 0,29 % desde 2015. Septiembre de 2026: 568 (0,18 %).

## Conjuntos de datos y consulta exacta

- `tur_extranjeros_departamentos` · Extranjeros no residentes que llegan a cada departamento, por mes · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT a_o, mes, max(case(mes='Ene',1,mes='Feb',2,mes='Mar',3,mes='Abr',4,mes='May',5,mes='Jun',6,mes='Jul',7,mes='Ago',8,mes='Sep',9,mes='Oct',10,mes='Nov',11,mes='Dic',12)) AS mes_num, departamento, case(starts_with(departamento,'Boyac'),'Boyacá',true,'Resto del país') AS ambito, sum(cant_extranjeros_no_residentes) AS extranjeros, sum(case(starts_with(departamento,'Boyac'),cant_extranjeros_no_residentes,true,0)) AS extranjeros_boyaca
GROUP BY a_o, mes, departamento, ambito
ORDER BY a_o, mes_num
LIMIT 50000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

El año en curso está incompleto. La ciudad y el departamento son los que declara el viajero al entrar.

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
