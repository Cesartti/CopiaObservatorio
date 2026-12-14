# Extranjeros no residentes por ciudad de destino y país de residencia

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7006 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | MinCIT con datos de Migración Colombia |
| Fuente | Extranjeros no residentes |
| Enlace | https://www.datos.gov.co/Comercio-Industria-y-Turismo/Extranjeros-No-Residentes/7wm8-w5ad |
| Frecuencia de la fuente y último dato | Mensual, publicada por trimestres. Último dato: septiembre de 2026. |
| Página del tablero | Visitantes extranjeros › Ciudades y países de origen ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=extranjeros&pag=ciudades-paises)) |

## Descripción

Llegadas a las ciudades de Boyacá y mezcla de países de residencia de los visitantes, frente a la del país.

## Cálculo

Sumas por ciudad y país. Participación de Boyacá en los visitantes de cada país = llegadas a Boyacá desde ese país / llegadas al país desde ese país × 100.

## Comparación con el nivel nacional

2015–sep. 2026: Tunja (21.000), Villa de Leyva (15.281), Duitama (9.200), Paipa (8.839) y Sogamoso (8.518) reciben el 82 % de las llegadas (76.405). Las donas comparan la mezcla de países de Boyacá con la nacional.

## Conjuntos de datos y consulta exacta

- `tur_extranjeros_boyaca` · Extranjeros no residentes en Boyacá por ciudad de destino y país · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT a_o, mes, max(case(mes='Ene',1,mes='Feb',2,mes='Mar',3,mes='Abr',4,mes='May',5,mes='Jun',6,mes='Jul',7,mes='Ago',8,mes='Sep',9,mes='Oct',10,mes='Nov',11,mes='Dic',12)) AS mes_num, ciudad, paisoeeresidencia, sum(cant_extranjeros_no_residentes) AS extranjeros
WHERE starts_with(departamento,'Boyac')
GROUP BY a_o, mes, ciudad, paisoeeresidencia
ORDER BY a_o, mes_num
LIMIT 100000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

- `tur_extranjeros_paises` · Extranjeros no residentes por país de residencia: Colombia y Boyacá · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT a_o, paisoeeresidencia, sum(cant_extranjeros_no_residentes) AS extranjeros, sum(case(starts_with(departamento,'Boyac'),cant_extranjeros_no_residentes,true,0)) AS extranjeros_boyaca
GROUP BY a_o, paisoeeresidencia
ORDER BY a_o
LIMIT 50000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

La fuente trae dos ciudades de Santander (Bolívar, Güepsa) dentro de Boyacá (6 personas): el mapa las deja como «sin municipio reconocible».

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
