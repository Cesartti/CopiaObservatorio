# Perfil del visitante atendido en los puntos de información turística (PIT)

| Campo | Valor |
|---|---|
| Código (PROPUESTA) | 7009 — rango 7000–7999 propuesto para el Observatorio de Turismo; aún no está en `inf_observatories()` |
| Observatorio | Turismo (interno, sin publicar) |
| Entidad | Secretaría de Turismo de Boyacá |
| Fuente | Encuesta en los puntos de información turística |
| Enlace | https://www.datos.gov.co/d/vaev-r5if (versión API, 2023–2024) |
| Frecuencia de la fuente y último dato | Sin periodicidad fija. La hoja TURISMO de «BASE DX OBS ECONÓMICO.xlsx» trae 2022–2024 (6.376 encuestas); la API vaev-r5if solo 2023–2024 (4.630). |
| Página del tablero | Perfil del visitante › Quién nos visita / Viaje y satisfacción ([abrir en local, con sesión del CMS](http://localhost/Observatorio2026/website/tablero.php?obs=turismo&cat=perfil&pag=quien)) |

## Descripción

Procedencia, destino, motivo, alojamiento, transporte, presupuesto, permanencia y satisfacción de los visitantes encuestados.

## Cálculo

Conteo de encuestas; promedio de días de permanencia y de la calificación de satisfacción; «viajeros» suma el grupo declarado.

## Comparación con el nivel nacional

No existe una encuesta nacional equivalente. La comparación con el país está en 7005 (Migración) y 7010 (DANE). 2022–2024: 6.376 encuestas, 47.625 viajeros, 2,6 días de permanencia, 9,8/10 de satisfacción.

## Conjuntos de datos y consulta exacta

- `tur_pit_encuesta` · Encuesta a visitantes en los puntos de información turística (PIT) · actualización del tablero: manual (subir Excel en el CMS).
  Libro `database/seeds/BASE DX OBS ECONÓMICO.xlsx`, hoja «TURISMO».

## Observaciones

Mismo origen que las dos páginas de Turismo del tablero Económico, en un conjunto propio (`tur_pit_encuesta`) para no depender del otro tablero. Se usa el Excel y no la API porque trae un año más y las agrupaciones del equipo.

## Cómo se actualiza

Manual: preparar el Excel indicado y subirlo en CMS › Tableros de datos › Turismo › Datos («Reemplazar datos con un archivo» en la fila del conjunto).

---
Ficha generada el 14-dic-2026. Cifras calculadas sobre los conjuntos instalados en la base local ese día.
