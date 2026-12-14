# -*- coding: utf-8 -*-
"""
Prueba del estándar de indicadores manuales con tres indicadores reales del
inventario de fuentes (reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx):

  3207 Acueductos rurales ............ tipo D · Secretaría de Ambiente (oficio)
  3402 Accidentes ofídicos ........... tipo C · INS, portal SIVIGILA (Salud)
  2212 Resultados Pruebas Saber 11 ... tipo C · ICFES, DataIcfes (Educación)
       (en el inventario figura como 2101, código anterior a la realineación
        de la hoja de vida; el publicado es 2212)

Llena la plantilla con lo que el portal ya tiene (website/indicador/<id>/ y la
BASE DX vigente) y la hoja de vida de database/seeds/indicators_*_realineado.csv.
No inventa cifras: lo que el portal no tiene (valor nacional, promedio
departamental de Saber) va como «Pendiente». El único dato externo es el total
nacional de accidente ofídico 2022-2024, consultado el 14/12/2026 en la API
abierta del INS (datos.gov.co wns8-p38i, cod_eve 100), la misma fuente del
dato de Boyacá (que coincide con el portal: 77, 85 y 72 casos).

Además arma una copia de 3402 con errores sembrados para mostrar el informe
de validación por fila.

Uso:  python scripts/indicador_manual_pruebas.py
Deja los archivos en reportes/plantillas_indicadores/pruebas/.
"""
import csv
import datetime as dt
import sys
from pathlib import Path

import openpyxl

sys.path.insert(0, str(Path(__file__).resolve().parent))
import indicador_manual as im  # noqa: E402

RAIZ = im.RAIZ
SALIDA = RAIZ / "reportes" / "plantillas_indicadores" / "pruebas"
IND = RAIZ / "website" / "indicador"
SEEDS = RAIZ / "database" / "seeds"


def hoja_vida(archivo, codigo):
    with open(SEEDS / archivo, encoding="utf-8") as fh:
        for r in csv.DictReader(fh):
            if r["id"] == codigo:
                return r
    raise KeyError(codigo)


def leer_csv(ruta):
    with open(ruta, encoding="utf-8") as fh:
        return list(csv.DictReader(fh))


def llenar(codigo, ficha: dict, datos: list[list], nombre: str) -> Path:
    # Se parte de una plantilla recién generada (la versión vigente del estándar).
    import tempfile
    base = Path(tempfile.gettempdir()) / "plantilla_indicador_manual_base.xlsx"
    im.construir_plantilla(base)
    wb = openpyxl.load_workbook(base)
    filas = im.filas_ficha()
    ws = wb["Ficha"]
    for k, v in ficha.items():
        ws.cell(filas[k], 3, v)
    ws = wb["Datos"]
    for i, f in enumerate(datos, 2):
        for j, v in enumerate(f, 1):
            ws.cell(i, j, v)
    SALIDA.mkdir(parents=True, exist_ok=True)
    destino = SALIDA / nombre
    wb.save(destino)
    print("OK", destino.relative_to(RAIZ), f"({len(datos)} filas)")
    return destino


def fila(cod, anio, per, nivel, dane, terr, d1="", v1="", d2="", v2="", valor=None, unidad="", num=None, den=None, estado="Definitivo", nota=""):
    return [cod, anio, per, nivel, dane, terr, d1 or None, v1 or None, d2 or None, v2 or None, valor, unidad, num, den, estado, nota or None]


def hv_campos(hv, **cambios):
    base = {k: hv.get(k, "") for k, *_ in im.HOJA_VIDA}
    base.update(cambios)
    return base


# ---------------------------------------------------------------------------
# 3207 · Acueductos rurales (D)
# ---------------------------------------------------------------------------
def prueba_3207():
    cod = "3207"
    hv = hoja_vida("indicators_ambiente_realineado.csv", cod)
    ficha = hv_campos(
        hv,
        observatory_id="3 · Ambiental",
        thematic_breakdown="Autoridad ambiental",
        geographic_breakdown="Municipal y provincial",
        delivery_form="Solicitud institucional (oficio)",
        baseline_date="2026",
        observations="Inventario a la fecha del oficio: no es una serie anual todavía. El portal también publica los suscriptores por municipio (otra unidad, no incluida en este archivo).",
    )
    ficha.update({
        "entidad_sectorial": "Secretaría de Ambiente y Desarrollo Sostenible de Boyacá",
        "dueno_dato": "Dirección de Gestión del Recurso Hídrico y Saneamiento Básico · profesional a cargo del inventario de acueductos rurales",
        "tipo_acceso": "D · Solicitud institucional",
        "fecha_corte": dt.date(2026, 8, 28),
        "fecha_entrega": dt.date(2026, 8, 28),
        "soporte": "Oficio de la Secretaría de Ambiente y Desarrollo Sostenible del 28/08/2026 (inventario de acueductos rurales)",
        "regla_suma": "Sí",
        "medida_comparacion": "No aplica: no hay dato nacional comparable",
        "valor_nacional": "No aplica",
        "fuente_nacional": "No existe un inventario nacional de acueductos rurales comparable con el departamental.",
        "sentido": "Neutro",
    })
    u = "Acueductos"
    mun = leer_csv(IND / cod / "1.csv")
    total = sum(int(r["Acueductos"]) for r in mun)
    D = [fila(cod, 2026, "A", "Departamento", "15", "Boyacá", valor=total, unidad=u)]
    for r in leer_csv(IND / cod / "5.csv"):
        D.append(fila(cod, 2026, "A", "Departamento", "15", "Boyacá", "Autoridad ambiental", r["Corporación"], valor=int(r["Acueductos"]), unidad=u))
    for r in leer_csv(IND / cod / "4.csv"):
        nombre = "Registro en cámara de comercio" if "mara" in r["Condición"] else "Concesión de aguas"
        D.append(fila(cod, 2026, "A", "Departamento", "15", "Boyacá", nombre, "Sí", valor=int(r["Sí"]), unidad=u))
        D.append(fila(cod, 2026, "A", "Departamento", "15", "Boyacá", nombre, "No", valor=int(r["No"]), unidad=u))
    for r in leer_csv(IND / cod / "3.csv"):
        D.append(fila(cod, 2026, "A", "Provincia", "", r["Provincia"].title(), valor=int(r["Acueductos"]), unidad=u))
    for r in mun:
        D.append(fila(cod, 2026, "A", "Municipio", r["geo"], r["Municipio"], valor=int(r["Acueductos"]), unidad=u))
    D.append(fila(cod, 2026, "A", "Nacional", "00", "Colombia", unidad=u, estado="Pendiente", nota="No existe consolidado nacional comparable"))
    return llenar(cod, ficha, D, "3207_2026-08.xlsx")


# ---------------------------------------------------------------------------
# 3402 · Accidentes ofídicos (C, salud)
# ---------------------------------------------------------------------------
NACIONAL_OFIDICO = {2022: 5628, 2023: 6231, 2024: 5787}  # INS · datos.gov.co wns8-p38i, cod_eve 100, consulta 14/12/2026


def ficha_3402():
    cod = "3402"
    hv = hoja_vida("indicators_ambiente_realineado.csv", cod)
    ficha = hv_campos(
        hv,
        observatory_id="3 · Ambiental",
        thematic_breakdown="Sexo",
        geographic_breakdown="Municipal y provincial",
        delivery_form="Descarga manual de página web",
        tags="accidente ofídico; mordedura de serpiente; SIVIGILA; salud ambiental; zoonosis",
        observations="2025 es preliminar en el portal del INS hasta el cierre anual de la base. El ciclo de vida y la provincia que publica el portal son acumulados 2020-2025 y no van en este archivo.",
    )
    ficha.update({
        "entidad_sectorial": "Observatorio Ambiental – Red de Observatorios (descarga del portal público del INS)",
        "dueno_dato": "Instituto Nacional de Salud · Dirección de Vigilancia y Análisis del Riesgo en Salud Pública",
        "tipo_acceso": "C · Web, descarga manual",
        "fecha_corte": dt.date(2025, 12, 31),
        "fecha_entrega": dt.date(2026, 9, 10),
        "soporte": "https://portalsivigila.ins.gov.co/ (consulta por evento 100 · accidente ofídico, Boyacá)",
        "regla_suma": "Sí",
        "medida_comparacion": "Participación de Boyacá en el total nacional (%)",
        "valor_nacional": "Pendiente",
        "fuente_nacional": "INS – SIVIGILA, datos.gov.co conjunto wns8-p38i (cod_eve 100), consulta del 14/12/2026: trae 2022 a 2024. 2020-2021 no están en ese conjunto y 2025 se publica con el cierre anual.",
        "sentido": "Es mejor que baje",
    })
    u = "Casos"
    D = []
    totales = {int(r["Año"]): int(r["Casos"]) for r in leer_csv(IND / cod / "1.csv")}
    sexo = leer_csv(IND / cod / "2.csv")
    mun = leer_csv(IND / cod / "3.csv")
    for anio in sorted(totales):
        est = "Provisional" if anio == 2025 else "Definitivo"
        D.append(fila(cod, anio, "A", "Departamento", "15", "Boyacá", valor=totales[anio], unidad=u, estado=est))
        for r in sexo:
            if int(r["Año"]) == anio:
                for s in ("Femenino", "Masculino"):
                    D.append(fila(cod, anio, "A", "Departamento", "15", "Boyacá", "Sexo", s, valor=int(r[s]), unidad=u, estado=est))
        for r in sorted((r for r in mun if int(r["Año"]) == anio), key=lambda r: r["geo"]):
            D.append(fila(cod, anio, "A", "Municipio", r["geo"], r["Municipio"], valor=int(r["Casos"]), unidad=u, estado=est))
        if anio in NACIONAL_OFIDICO:
            D.append(fila(cod, anio, "A", "Nacional", "00", "Colombia", valor=NACIONAL_OFIDICO[anio], unidad=u,
                          nota="INS · datos.gov.co wns8-p38i, consulta 14/12/2026"))
        else:
            D.append(fila(cod, anio, "A", "Nacional", "00", "Colombia", unidad=u, estado="Pendiente",
                          nota="No está en el conjunto abierto wns8-p38i" if anio < 2022 else "Se publica con el cierre anual del INS"))
    return cod, ficha, D


def prueba_3402():
    cod, ficha, D = ficha_3402()
    return llenar(cod, ficha, D, "3402_2025-12.xlsx")


def prueba_3402_con_errores():
    """Misma entrega con errores típicos sembrados, para mostrar el informe de validación."""
    cod, ficha, D = ficha_3402()
    ficha["definition"] = ""                       # campo obligatorio vacío
    ficha["source_link"] = "ND"                    # «ND» no se acepta
    D = [list(f) for f in D]
    for f in D:
        if f[3] == "Municipio" and f[1] == 2025 and f[5] == "Cubará":
            f[4] = "15999"                         # código DANE inexistente
        if f[3] == "Municipio" and f[1] == 2024 and f[5] == "Otanche":
            f[5] = "Muzo"                          # nombre que no corresponde al código
        if f[3] == "Departamento" and f[1] == 2023 and f[7] == "Masculino":
            f[10] = 49                             # la desagregación por sexo ya no suma el total
    D = [f for f in D if not (f[3] == "Nacional" and f[1] == 2024)]   # falta la fila nacional de 2024
    D.append(fila(cod, 2025, "A", "Municipio", "15001", "Tunja", valor=None, unidad="Casos", estado="Definitivo"))  # valor vacío
    for f in D:
        if f[3] == "Departamento" and f[1] == 2025 and f[7] == "Femenino":
            f[15] = "Reportó: Juan Pérez, cel 3101234567"   # dato personal en la nota (ficticio)
    return llenar(cod, ficha, D, "3402_con_errores.xlsx")


# ---------------------------------------------------------------------------
# 2212 · Resultados Pruebas Saber 11 (C, educación)
# ---------------------------------------------------------------------------
def prueba_2212():
    cod = "2212"
    hv = hoja_vida("indicators_social_realineado.csv", cod)
    ficha = hv_campos(
        hv,
        observatory_id="2 · Social",
        unit="Puntos",
        tags="Saber 11; ICFES; calidad educativa; puntaje global; educación media",
        category_2="Calidad educativa",
        thematic_breakdown="Ninguna",
        geographic_breakdown="Departamental y municipal",
        definition="Promedio del puntaje global de la prueba Saber 11 (escala de 0 a 500) de los estudiantes evaluados, por municipio.",
        calculation_formula="Promedio aritmético del puntaje global de los estudiantes evaluados en el municipio, tal como lo publica el ICFES. El promedio departamental no se obtiene promediando los municipios: requiere el número de evaluados.",
        baseline_date="2020",
        delivery_form="Descarga manual de página web",
        source="Instituto Colombiano para la Evaluación de la Educación (ICFES) – resultados Saber 11 (DataIcfes); libro «BASE DX OBS SOCIAL - EDUCACION A 2025 CON TUN DUI SOG.xlsx», hoja «PRUEBA SABER»",
        source_link="https://www.icfes.gov.co/investigaciones/data-icfes/",
        observations="En el inventario de fuentes y en la hoja de vida anterior figuraba con el código 2101; el código publicado es 2212 (website/indicador/2212). Este archivo trae solo el puntaje global; las áreas (matemáticas, inglés, etc.) se pueden agregar como «Desagregación 1 = Área evaluada».",
        availability_status="DISPONIBLE",
    )
    ficha.update({
        "entidad_sectorial": "Observatorio Social – Línea Educación (descarga de DataIcfes)",
        "dueno_dato": "ICFES · resultados agregados de Saber 11; validación con la Secretaría de Educación de Boyacá",
        "tipo_acceso": "C · Web, descarga manual",
        "fecha_corte": dt.date(2024, 12, 31),
        "fecha_entrega": dt.date(2026, 6, 22),
        "soporte": "https://www.icfes.gov.co/investigaciones/data-icfes/ (requiere registro gratuito)",
        "regla_suma": "No",
        "medida_comparacion": "Diferencia en puntos (Boyacá − nacional)",
        "valor_nacional": "Pendiente",
        "fuente_nacional": "ICFES – resultados agregados nacionales de Saber 11 (DataIcfes). No están en la base del portal.",
        "sentido": "Es mejor que suba",
    })
    wb = openpyxl.load_workbook(SEEDS / "BASE DX OBS SOCIAL - EDUCACION A 2025 CON TUN DUI SOG.xlsx", read_only=True, data_only=True)
    filas = [r for r in list(wb["PRUEBA SABER"].iter_rows(values_only=True))[1:] if r[3] == "Promedio Puntaje Global"]
    u = "Puntos"
    D = []
    for anio in sorted({r[1] for r in filas}):
        D.append(fila(cod, anio, "A", "Departamento", "15", "Boyacá", unidad=u, estado="Pendiente",
                      nota="Falta el promedio departamental del ICFES (no se calcula con los promedios municipales)"))
        D.append(fila(cod, anio, "A", "Nacional", "00", "Colombia", unidad=u, estado="Pendiente", nota="Falta el promedio nacional del ICFES"))
        for r in sorted((r for r in filas if r[1] == anio), key=lambda r: r[0]):
            dane = im.MUN_POR_CLAVE.get(im.clave(r[0]))
            if isinstance(r[2], (int, float)):
                D.append(fila(cod, anio, "A", "Municipio", dane, r[0], valor=r[2], unidad=u))
            else:  # la BASE DX trae «N.D.»: la primera validación lo rechazó; va como pendiente
                D.append(fila(cod, anio, "A", "Municipio", dane, r[0], unidad=u, estado="Pendiente", nota=f"La fuente reporta «{r[2]}»"))
    return llenar(cod, ficha, D, "2212_2024-12.xlsx")


if __name__ == "__main__":
    sys.stdout.reconfigure(encoding="utf-8")
    prueba_3207()
    prueba_3402()
    prueba_2212()
    prueba_3402_con_errores()
