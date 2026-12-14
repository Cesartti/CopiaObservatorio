# Accesos fijos a Internet por departamento · conectado por API

**Observatorio:** Ciencia, Tecnología e Innovación · **Tablero:** Acceso y conectividad digital
**Estado:** demostración del flujo «fuente → ficha → API → tablero → lectura con IA» (14 de diciembre de 2026)

## Qué mide
Accesos fijos a Internet por cada 100 habitantes (penetración), por departamento y trimestre.
Penetración = accesos fijos ÷ población DANE × 100.

## Fuente
- **Entidad:** Ministerio de Tecnologías de la Información y las Comunicaciones (MinTIC).
- **Conjunto:** «Accesos Fijos a Internet por Departamento, Municipio y población», datos.gov.co, código `tvzi-ba2g`.
- **Enlace:** https://www.datos.gov.co/d/tvzi-ba2g
- **Periodicidad de la fuente:** trimestral (última carga: 27-oct-2026, dato al 2.º trimestre de 2026).

## Cómo se obtiene (API)
Consulta que el portal hace solo, ya agregada por departamento (una fila por departamento y trimestre):

```
https://www.datos.gov.co/resource/tvzi-ba2g.json?$query=SELECT anno || '-T' || trimestre AS periodo, anno, departamento,
  sum(accesos_fijos_internet) AS accesos, sum(poblacion_dane) AS poblacion
  GROUP BY anno, trimestre, departamento ORDER BY periodo LIMIT 5000
```

En el CMS: Tableros de datos › CTeI › Conjuntos de datos › Nuevo conjunto › «URL / API», con actualización mensual.
No hay que descargar ni subir Excel: el motor lo refresca solo.

## Comparación con el nivel nacional
La consulta trae los 33 departamentos, así que el tablero compara Boyacá con el total nacional
(suma de accesos ÷ suma de población de todo el país) y muestra su puesto entre los departamentos.

## Desagregación
Departamento y trimestre. La misma fuente trae municipio: se puede agregar una página municipal de Boyacá con mapa.

## Relación con el indicador 4109
Reemplaza la hoja «Accesos Fijos a Internet x Mun» del Excel del equipo (indicador 4109) cuando se apruebe:
el dato llega directo de MinTIC, con todos los departamentos y sin actualización manual.
