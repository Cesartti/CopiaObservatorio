# Pasajeros aéreos nacionales con origen o destino en Boyacá

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7008 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | Aeronáutica Civil (Aerocivil) |
| Fuente | Transporte aéreo comercial – tráfico origen-destino |
| Enlace | https://www.datos.gov.co/Transporte/Transporte-A-reo-Comercial-Tr-fico-Origen-Destino-C/gb6w-ynu4 |
| Frecuencia de la fuente y último dato | Mensual, publicada por trimestres. Último dato: septiembre de 2026. Serie desde 2020. |
| Página del tablero | Conectividad y movilidad › Vuelos ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=conectividad&pag=vuelos)) |

## Descripción

Pasajeros de vuelos nacionales (tráfico «N») con origen o destino en aeropuertos de Boyacá; en la práctica, el Juan José Rondón de Paipa.

## Cálculo

Suma de `pasajeros` de los pares origen-destino que tocan Paipa, Sogamoso o Puerto Boyacá. Participación = esos pasajeros / todos los pasajeros nacionales × 100.

## Comparación con el nivel nacional

2025: 7.932 pasajeros, 0,024 % de los 32,9 millones de pasajeros nacionales. Rutas principales: Medellín (EasyFly y Satena) y Yopal.

## Conjuntos de datos y consulta exacta

- `tur_vuelos` · Pasajeros en vuelos nacionales: total del país y aeropuertos de Boyacá · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT a_o, n_mero_de_mes AS mes_num, sum(pasajeros) AS pas, sum(case((ciudad_origen IN ('PAIPA','PUERTO BOYACA','SOGAMOSO') OR ciudad_destino IN ('PAIPA','PUERTO BOYACA','SOGAMOSO')),pasajeros,true,0)) AS pasajeros_boyaca
WHERE tr_fico_n_i='N'
GROUP BY a_o, mes_num
ORDER BY a_o, mes_num
LIMIT 5000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

- `tur_vuelos_boyaca` · Rutas aéreas de Boyacá (Paipa): pasajeros por ciudad conectada y aerolínea · actualización del tablero: cada 90 días (2160 h).

```sql
SELECT a_o, n_mero_de_mes AS mes_num, case(ciudad_destino IN ('PAIPA','PUERTO BOYACA','SOGAMOSO'),'Llegadas a Boyacá',true,'Salidas desde Boyacá') AS sentido, case(ciudad_destino IN ('PAIPA','PUERTO BOYACA','SOGAMOSO'),ciudad_origen,true,ciudad_destino) AS ciudad, nombre, sum(pasajeros) AS pasajeros
WHERE (ciudad_origen IN ('PAIPA','PUERTO BOYACA','SOGAMOSO') OR ciudad_destino IN ('PAIPA','PUERTO BOYACA','SOGAMOSO'))
GROUP BY a_o, mes_num, sentido, ciudad, nombre
ORDER BY a_o, mes_num
LIMIT 5000
```

URL completa (la que guarda el conjunto en `origen_cfg.url`): ver `scripts/tableros/turismo.php`.

## Observaciones

Sogamoso no tiene vuelos comerciales en la fuente desde 2020; Puerto Boyacá, uno en 2021.

## Cómo se actualiza

Sola. El cron del motor ETL (`scripts/etl_runner.php` → `td_refrescar_vencidos`) vuelve a pedir la consulta cuando vence su frecuencia; si la API falla, el conjunto conserva los datos anteriores y el error queda en CMS › Tableros de datos › Datos. Para forzarla: botón «Descargar ahora» (flechas circulares) en la fila del conjunto, CMS › Tableros de datos › Turismo › Datos.

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
