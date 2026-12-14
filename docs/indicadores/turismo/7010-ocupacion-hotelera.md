# Porcentaje de ocupación hotelera (región Central)

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7010 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | DANE |
| Fuente | Encuesta Mensual de Alojamiento (EMA), anexo, cuadro 4.2 |
| Enlace | https://www.dane.gov.co/index.php/estadisticas-por-tema/servicios/encuesta-mensual-de-alojamiento-ema |
| Frecuencia de la fuente y último dato | Mensual (unos 45 días después del mes). Último dato al 14-dic-2026: septiembre de 2026 (preliminar). Serie desde enero de 2019. |
| Página del tablero | Ocupación hotelera ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=ocupacion&pag=ocupacion-hotelera)) |

## Descripción

Porcentaje de habitaciones ocupadas en los establecimientos de alojamiento, por región y total nacional.

## Cálculo

Tal como lo publica el DANE. Promedios anuales del tablero: promedio simple de los meses.

## Comparación con el nivel nacional

Septiembre de 2026: región Central 33,2 % frente a 48,4 % nacional. Promedio 2025: 36,9 % frente a 50,4 %. Boyacá no se publica por separado: la región Central agrupa Boyacá, Cundinamarca, Huila y Tolima.

## Conjuntos de datos y consulta exacta

- `tur_ema_ocupacion` · Ocupación hotelera mensual por región (EMA) · actualización del tablero: manual (subir Excel en el CMS).
  Libro `database/seeds/turismo/EMA_ocupacion_regional.xlsx`, hoja «Ocupacion EMA».

## Observaciones

Sin API. Dirección estable del anexo: `https://www.dane.gov.co/files/operaciones/EMA/anex-EMA-<mes><año>.xlsx` (mes en tres letras: ene…dic). `python scripts/turismo_ema_ocupacion.py` baja el más reciente y escribe `database/seeds/turismo/EMA_ocupacion_regional.xlsx` (hoja «Ocupacion EMA») en formato largo.

## Cómo se actualiza

Manual: preparar el Excel indicado y subirlo en CMS › Tableros de datos › Turismo › Datos («Reemplazar datos con un archivo» en la fila del conjunto).

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
