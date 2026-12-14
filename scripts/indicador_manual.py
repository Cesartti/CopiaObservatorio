# -*- coding: utf-8 -*-
"""
Indicadores de carga manual · Red de Observatorios de Boyacá.

Un indicador «manual» es el que no se puede bajar solo por API o por un archivo
con dirección estable: o hay que descargarlo a mano de una página web (tipo C)
o solo llega por solicitud formal a la entidad (tipo D). Son 76 de los 297 del
inventario de fuentes (reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx).

Para todos ellos hay un único formato de entrega, la plantilla Excel
reportes/plantillas_indicadores/Plantilla_indicador_manual.xlsx (una por
indicador), y este conversor, que la valida y la convierte en:

  1. la ficha MD del repositorio        docs/indicadores/<observatorio>/<código>.md
  2. el conjunto para el tablero (CMS)  database/seeds/manuales/<código>.xlsx
  3. las fichas de conocimiento del     website/data/conocimiento/indicadores_manuales.jsonl
     asistente de IA                    (las sirve api/v1/conocimiento.php?tipo=indicadores)
  4. el registro de la carga            website/data/indicadores_manuales/registro_cargas.jsonl
                                        y estado.json (lo lee el tablero de sincronización)

y deja el informe de validación en reportes/indicadores_manuales/validacion_<código>.md.

Uso:
    python scripts/indicador_manual.py --plantilla          # regenera la plantilla vacía
    python scripts/indicador_manual.py <archivo.xlsx>       # valida y, si pasa, genera todo
    python scripts/indicador_manual.py <archivo.xlsx> --solo-validar

Sale con código 0 si el archivo pasa, 1 si tiene errores (no genera nada salvo
el informe y la línea del registro con estado RECHAZADO), 2 si no se pudo leer.
"""
from __future__ import annotations

import argparse
import datetime as dt
import hashlib
import json
import math
import re
import statistics
import sys
import unicodedata
from collections import Counter, OrderedDict, defaultdict
from pathlib import Path

import openpyxl
from openpyxl.comments import Comment
from openpyxl.formatting.rule import FormulaRule
from openpyxl.styles import Alignment, Border, Font, PatternFill, Side
from openpyxl.utils import get_column_letter
from openpyxl.workbook.defined_name import DefinedName
from openpyxl.worksheet.datavalidation import DataValidation

RAIZ = Path(__file__).resolve().parents[1]
PLANTILLA = RAIZ / "reportes" / "plantillas_indicadores" / "Plantilla_indicador_manual.xlsx"
DOCS = RAIZ / "docs" / "indicadores"
SEEDS = RAIZ / "database" / "seeds" / "manuales"
CONOCIMIENTO = RAIZ / "website" / "data" / "conocimiento" / "indicadores_manuales.jsonl"
REGISTRO_DIR = RAIZ / "website" / "data" / "indicadores_manuales"
REGISTRO = REGISTRO_DIR / "registro_cargas.jsonl"
ESTADO = REGISTRO_DIR / "estado.json"
REPORTES = RAIZ / "reportes" / "indicadores_manuales"
PROVINCIAS_JSON = RAIZ / "website" / "data" / "fenomenos" / "provincias_boyaca.json"
INDICADOR_DIR = RAIZ / "website" / "indicador"
URL_PORTAL = "https://observatorios.boyaca.gov.co"

FILAS_FORMULAS = 3000  # filas que revisan las fórmulas de la hoja «Validación»

# Regla que acompaña cada ficha de conocimiento y cada ficha MD.
REGLA_IA = (
    "Responde solo con estas cifras, que calculó el código del observatorio a partir del archivo "
    "entregado por la entidad; cita la fuente y la fecha de corte; si el dato que piden no está aquí "
    "(un periodo, un municipio o un valor nacional pendiente), di que el observatorio no tiene ese dato. "
    "No hagas cálculos nuevos, no estimes y no uses datos personales."
)

# ---------------------------------------------------------------------------
# Listas válidas
# ---------------------------------------------------------------------------

OBSERVATORIOS = OrderedDict([
    (1, {"nombre": "Económico", "carpeta": "economico", "dimension": "Económica"}),
    (2, {"nombre": "Social", "carpeta": "social", "dimension": "Social"}),
    (3, {"nombre": "Ambiental", "carpeta": "ambiental", "dimension": "Ambiental"}),
    (4, {"nombre": "CTeI", "carpeta": "ctei", "dimension": "CTeI"}),
    (5, {"nombre": "Asuntos de Género", "carpeta": "genero", "dimension": "Género"}),
    (6, {"nombre": "Seguridad y Convivencia", "carpeta": "seguridad", "dimension": "Seguridad"}),
    (7, {"nombre": "Turismo", "carpeta": "turismo", "dimension": "Turismo"}),
])

LISTAS = OrderedDict([
    ("LISTA_OBSERVATORIO", [f"{k} · {v['nombre']}" for k, v in OBSERVATORIOS.items()]),
    ("LISTA_PERIODICIDAD", ["Mensual", "Trimestral", "Semestral", "Anual", "Bienal", "Cuatrienal", "Irregular"]),
    ("LISTA_DISPONIBILIDAD", ["DISPONIBLE", "EN CONSTRUCCIÓN", "NO DISPONIBLE"]),
    ("LISTA_DESAG_GEO", ["Departamental", "Departamental y provincial", "Departamental y municipal", "Municipal y provincial"]),
    ("LISTA_DESAG_TEMATICA", ["Ninguna", "Sexo", "Grupo de edad", "Ciclo de vida", "Sexo y grupo de edad",
                              "Zona (urbana / rural)", "Etnia", "Discapacidad", "Nivel educativo", "Área evaluada",
                              "Autoridad ambiental", "Tipo o categoría", "Otra (explicar en Observaciones)"]),
    ("LISTA_FORMA_ENTREGA", ["Solicitud institucional (oficio)", "Descarga manual de página web",
                             "Correo electrónico con archivo", "Carpeta compartida (SharePoint)"]),
    ("LISTA_TIPO_ACCESO", ["C · Web, descarga manual", "D · Solicitud institucional"]),
    ("LISTA_SI_NO", ["Sí", "No"]),
    ("LISTA_MEDIDA", ["Participación de Boyacá en el total nacional (%)", "Diferencia en puntos (Boyacá − nacional)",
                      "Razón Boyacá / nacional", "No aplica: no hay dato nacional comparable"]),
    ("LISTA_SENTIDO", ["Es mejor que suba", "Es mejor que baje", "Neutro"]),
    ("LISTA_PERIODO", ["A", "S1", "S2", "T1", "T2", "T3", "T4"] + [f"M{m:02d}" for m in range(1, 13)]),
    ("LISTA_NIVEL", ["Departamento", "Provincia", "Municipio", "Nacional"]),
    ("LISTA_ESTADO", ["Definitivo", "Provisional", "Pendiente"]),
])

SIGNIFICADO_PERIODO = {"A": "Año completo", "S1": "Primer semestre (enero-junio)", "S2": "Segundo semestre (julio-diciembre)",
                       "T1": "Primer trimestre", "T2": "Segundo trimestre", "T3": "Tercer trimestre", "T4": "Cuarto trimestre"}
MESES = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"]
for _m in range(1, 13):
    SIGNIFICADO_PERIODO[f"M{_m:02d}"] = MESES[_m - 1].capitalize()

MESES_PERIODICIDAD = {"Mensual": 1, "Trimestral": 3, "Semestral": 6, "Anual": 12, "Bienal": 24, "Cuatrienal": 48, "Irregular": 12}
PREFIJO_PERIODICIDAD = {"Mensual": "M", "Trimestral": "T", "Semestral": "S", "Anual": "A", "Bienal": "A", "Cuatrienal": "A"}
DIAS_GRACIA = 30  # días después del vencimiento en que el tablero lo marca «desactualizado»

# Nombres oficiales (DIVIPOLA) donde el listado del sitio trae erratas.
NOMBRES_OFICIALES = {
    "15204": "Cómbita", "15218": "Covarachía", "15226": "Cuítiva", "15296": "Gámeza", "15332": "Güicán de la Sierra",
    "15377": "Labranzagrande", "15407": "Villa de Leyva", "15466": "Monguí", "15469": "Moniquirá", "15500": "Oicatá",
    "15537": "Paz de Río", "15664": "San José de Pare", "15667": "San Luis de Gaceno", "15676": "San Miguel de Sema",
    "15681": "San Pablo de Borbur", "15693": "Santa Rosa de Viterbo", "15776": "Sutamarchán", "15804": "Tibaná",
    "15842": "Úmbita", "15897": "Zetaquira",
}
ALIAS_MUNICIPIO = {"guican": "15332", "villadeleiva": "15407", "labranzagrande": "15377", "zetaquira": "15897",
                   "elcocuy": "15244", "cocuy": "15244", "paipa": "15516"}

PROVINCIAS = ["Centro", "Gutiérrez", "La Libertad", "Lengupá", "Márquez", "Neira", "Norte", "Occidente", "Oriente",
              "Ricaurte", "Sugamuxi", "Tundama", "Valderrama", "Magdalena Medio", "Distrito Fronterizo"]
PROVINCIA_DESDE_JSON = {"Zona de Manejo Especial": "Magdalena Medio"}
ALIAS_PROVINCIA = {"manejoespecial": "Magdalena Medio", "zonademanejoespecial": "Magdalena Medio",
                   "zme": "Magdalena Medio", "puertoboyaca": "Magdalena Medio", "distritofronterizo": "Distrito Fronterizo",
                   "fronterizo": "Distrito Fronterizo", "gutierrez": "Gutiérrez", "lengupa": "Lengupá", "marquez": "Márquez"}

COLUMNAS_DATOS = [
    ("Código indicador", "El mismo código de la Ficha en todas las filas. Une los datos con su hoja de vida."),
    ("Año", "Año al que corresponde la cifra (4 dígitos), no el año en que se envía."),
    ("Periodo", "A = año completo; S1 y S2 = semestres; T1 a T4 = trimestres; M01 a M12 = meses. Con el año fija el periodo exacto y evita mezclar cifras parciales con totales."),
    ("Nivel", "Departamento, Provincia, Municipio o Nacional. Dice qué territorio describe la fila y evita sumar Boyacá con sus propios municipios."),
    ("Código DANE", "Municipio: 5 dígitos (15001…). Departamento: 15. Nacional: 00. Provincia: vacío. El código, no el nombre, es lo que pinta el mapa y cruza con otras bases sin errores de escritura."),
    ("Territorio", "Nombre del municipio o de la provincia, «Boyacá» o «Colombia». Debe coincidir con el código (ver Diccionario)."),
    ("Desagregación 1", "Nombre del corte, p. ej. «Sexo». Vacío en la fila del total."),
    ("Valor 1", "Categoría de ese corte, p. ej. «Mujer». Vacío en la fila del total."),
    ("Desagregación 2", "Segundo corte, si lo hay (p. ej. «Grupo de edad»)."),
    ("Valor 2", "Categoría del segundo corte (p. ej. «15 a 19 años»)."),
    ("Valor", "La cifra, como número (sin texto ni símbolo %). Vacía solo cuando el estado es «Pendiente»."),
    ("Unidad", "La misma unidad de la Ficha (casos, %, tasa por 100.000…). Evita sumar cifras que no se pueden sumar."),
    ("Numerador", "Para tasas y porcentajes: la cifra de arriba (p. ej. casos). Permite verificar el cálculo."),
    ("Denominador", "Para tasas y porcentajes: la cifra de abajo (p. ej. población DANE)."),
    ("Estado del dato", "Definitivo; Provisional (puede cambiar); Pendiente (la fuente aún no lo publica: la fila va sin valor). El portal y el asistente avisan cuando una cifra es provisional o falta."),
    ("Nota", "Aclaración de esa fila (p. ej. «preliminar a junio»). Nunca nombres ni documentos de personas."),
]

HOJA_VIDA = [
    ("id", "Código", None, "Cuatro dígitos. El primero dice a qué observatorio pertenece (3 = Ambiental). Es la dirección pública del indicador: una vez publicado no cambia nunca, aunque cambie el nombre."),
    ("observatory_id", "Observatorio", "LISTA_OBSERVATORIO", "Dice en qué micrositio se publica y en qué carpeta del repositorio queda la ficha."),
    ("title", "Nombre del indicador", None, "Es el título que ve la ciudadanía y el que usa el asistente de IA para reconocer la pregunta. Corto y sin siglas sin explicar."),
    ("category_1", "Categoría de 1.er orden (dimensión)", None, "Agrupa el indicador en el menú del observatorio (p. ej. «Salud ambiental»)."),
    ("category_2", "Categoría de 2.º orden (línea temática)", None, "Subgrupo dentro de la dimensión: es la línea temática que se muestra en el micrositio."),
    ("tags", "Etiquetas", None, "Palabras con las que alguien buscaría el dato, separadas por punto y coma. Ayudan al buscador y al asistente."),
    ("unit", "Unidad de medida", None, "Sin unidad un número no dice nada: «76» puede ser casos, por ciento o una tasa. Debe ser la misma de la columna «Unidad» de la hoja Datos."),
    ("thematic_breakdown", "Desagregación temática", "LISTA_DESAG_TEMATICA", "Qué cortes trae el dato (sexo, edad, zona…). Debe coincidir con las columnas «Desagregación 1 y 2» de Datos."),
    ("geographic_breakdown", "Desagregación geográfica", "LISTA_DESAG_GEO", "Hasta qué nivel territorial llega el dato. Si dice municipal, en Datos deben venir los municipios con su código DANE."),
    ("definition", "Definición", None, "Qué mide, en palabras sencillas. Es el texto que lee la ciudadanía y la base de la respuesta del asistente."),
    ("calculation_formula", "Cálculo / fórmula", None, "Cómo se obtiene la cifra (p. ej. casos ÷ población × 100.000). Permite que otra persona llegue al mismo número."),
    ("periodicity", "Periodicidad", "LISTA_PERIODICIDAD", "Cada cuánto hay un dato nuevo. Con ella el portal calcula la próxima entrega y marca el indicador como desactualizado si no llega."),
    ("baseline_date", "Fecha (año) de línea base", None, "Primer año de la serie: el punto de partida para hablar de tendencia."),
    ("delivery_form", "Forma de entrega", "LISTA_FORMA_ENTREGA", "Cómo llega el dato al observatorio. Sirve para saber a quién reclamar si se atrasa."),
    ("source", "Fuentes", None, "Nombre completo de la entidad y del registro u operación de donde sale el dato. Es lo que citan el portal y el asistente."),
    ("source_link", "Enlace de la fuente (URL u oficio)", None, "Dirección web pública o número y fecha del oficio que soporta la cifra. Sin esto el dato no se puede verificar."),
    ("actors", "Actores", None, "Otras entidades que intervienen en el dato o lo usan."),
    ("responsible_entity", "Entidad responsable", None, "Quién responde por el indicador dentro de la Red de Observatorios."),
    ("observations", "Observaciones", None, "Filtros, exclusiones, cambios de metodología o advertencias. Si no hay, escribir «Sin observaciones»."),
    ("availability_status", "Disponibilidad", "LISTA_DISPONIBILIDAD", "DISPONIBLE solo si hay dato definitivo; con cifras provisionales o sin dato, EN CONSTRUCCIÓN."),
]

CONTROL = [
    ("entidad_sectorial", "Entidad sectorial responsable de la entrega", None, "La secretaría, instituto o entidad que envía el archivo. A ella le llega el recordatorio antes de cada fecha de entrega."),
    ("dueno_dato", "Dueño del dato (dependencia y cargo del enlace)", None, "La dependencia que produce la cifra y el cargo de quien la valida. Se pide el cargo, no el nombre, para no publicar datos personales."),
    ("tipo_acceso", "Tipo de acceso", "LISTA_TIPO_ACCESO", "C = el dato está en una página web y hay que bajarlo a mano. D = solo llega por solicitud formal (oficio). Define el canal y el calendario."),
    ("fecha_corte", "Fecha de corte del dato", "FECHA", "Hasta qué día cubren las cifras (p. ej. 31/12/2025). El asistente siempre la dice al citar el dato."),
    ("fecha_entrega", "Fecha de entrega al observatorio", "FECHA", "Día en que la entidad envía este archivo. Con ella y la periodicidad se calcula la próxima entrega."),
    ("soporte", "Oficio remisorio o enlace de descarga", None, "Número y fecha del oficio con que se envía, o la URL exacta de donde se bajó el archivo. Es la prueba de origen del dato."),
    ("regla_suma", "¿Los municipios suman el total de Boyacá?", "LISTA_SI_NO", "«Sí» para conteos (casos, personas, toneladas). «No» para tasas, porcentajes, promedios e índices. Con «Sí» la validación revisa que las partes sumen el total."),
    ("medida_comparacion", "Medida de comparación Boyacá vs. nacional", "LISTA_MEDIDA", "Cómo se compara Boyacá con Colombia: para conteos, la participación; para tasas y porcentajes, la diferencia en puntos. La calcula el código, no la persona."),
    ("valor_nacional", "Valor nacional del último periodo", None, "El mismo indicador para todo el país en el último periodo. Si la fuente aún no lo publica, escribir «Pendiente»: nunca estimarlo."),
    ("fuente_nacional", "Fuente del valor nacional", None, "De dónde sale la cifra nacional (puede ser otra entidad). Si está pendiente, decir dónde se publicará."),
    ("sentido", "¿Qué es deseable: que suba o que baje?", "LISTA_SENTIDO", "Permite que el portal y el asistente digan si un cambio es una mejora o una alerta. «Neutro» si no aplica (p. ej. un inventario)."),
]
CAMPOS_FICHA = HOJA_VIDA + CONTROL

# ---------------------------------------------------------------------------
# Utilidades
# ---------------------------------------------------------------------------


def sin_tildes(s: str) -> str:
    return "".join(c for c in unicodedata.normalize("NFD", s) if unicodedata.category(c) != "Mn")


def clave(s) -> str:
    return re.sub(r"[^a-z0-9]", "", sin_tildes(str(s or "")).lower())


def texto(v) -> str:
    if v is None:
        return ""
    if isinstance(v, float) and v.is_integer():
        v = int(v)
    return re.sub(r"\s+", " ", str(v)).strip()


def numero(v):
    """Número desde celda: acepta 1.234,5 · 1,234.5 · 12,5 · 15%. None si no es número."""
    if v is None or isinstance(v, bool):
        return None
    if isinstance(v, (int, float)):
        return None if (isinstance(v, float) and math.isnan(v)) else float(v)
    s = str(v).strip().rstrip("%").replace(" ", "").replace("$", "")
    if not s or not re.fullmatch(r"[+-]?[\d.,]+", s):
        return None
    if "," in s and "." in s:
        s = s.replace(".", "").replace(",", ".") if s.rfind(",") > s.rfind(".") else s.replace(",", "")
    elif "," in s:
        s = s.replace(",", "") if (s.count(",") > 1 or re.search(r",\d{3}$", s) and len(s) > 5) else s.replace(",", ".")
    elif s.count(".") > 1:
        s = s.replace(".", "")
    try:
        return float(s)
    except ValueError:
        return None


def fecha(v):
    if isinstance(v, dt.datetime):
        return v.date()
    if isinstance(v, dt.date):
        return v
    s = texto(v)
    for f in ("%d/%m/%Y", "%Y-%m-%d", "%d-%m-%Y", "%d/%m/%y"):
        try:
            return dt.datetime.strptime(s, f).date()
        except ValueError:
            pass
    return None


def fecha_larga(d) -> str:
    return f"{d.day} de {MESES[d.month - 1]} de {d.year}" if d else "sin fecha"


def fnum(x, dec=None) -> str:
    """Número a la española: 1.234,5."""
    if x is None:
        return "—"
    if dec is None:
        dec = 0 if abs(x - round(x)) < 1e-9 else (1 if abs(x) >= 100 else 2)
    s = f"{x:,.{dec}f}".replace(",", "§").replace(".", ",").replace("§", ".")
    if dec and "," in s:
        s = s.rstrip("0").rstrip(",")
    return s


def es_porcentaje(unidad: str) -> bool:
    return unidad.strip() == "%" or "porcentaje" in clave(unidad)


def fvalor(x, unidad: str) -> str:
    if x is None:
        return "sin dato"
    if es_porcentaje(unidad):
        return f"{fnum(x)} %"
    u = unidad.strip()
    if not u:
        return fnum(x)
    if " " in u or clave(u).startswith(("tasa", "indice", "razon")):
        return f"{fnum(x)} ({u[0].lower() + u[1:]})"
    u = u.lower()
    if abs(x) == 1 and u.endswith("s") and not u.endswith("es"):
        u = u[:-1]
    return f"{fnum(x)} {u}"


def pct(a, b):
    return None if (a is None or b in (None, 0)) else (a - b) / abs(b) * 100


def orden_periodo(anio: int, p: str):
    if p == "A":
        return (anio, 12, 1)
    if p.startswith("S"):
        return (anio, 6 * int(p[1]), 0)
    if p.startswith("T"):
        return (anio, 3 * int(p[1]), 0)
    return (anio, int(p[1:]), 0)


def etiqueta_periodo(anio: int, p: str, larga=True) -> str:
    if p == "A":
        return str(anio)
    if not larga:
        return f"{anio}-{p}"
    ordinal = {"1": "primer", "2": "segundo", "3": "tercer", "4": "cuarto"}
    if p.startswith("S"):
        return f"{ordinal[p[1]]} semestre de {anio}"
    if p.startswith("T"):
        return f"{ordinal[p[1]]} trimestre de {anio}"
    return f"{MESES[int(p[1:]) - 1]} de {anio}"


def fin_periodo(anio: int, p: str) -> str:
    mes = orden_periodo(anio, p)[1]
    ultimo = (dt.date(anio + (mes == 12), mes % 12 + 1, 1) - dt.timedelta(days=1))
    return ultimo.isoformat()


def sumar_meses(d: dt.date, n: int) -> dt.date:
    m = d.month - 1 + n
    y = d.year + m // 12
    m = m % 12 + 1
    dias = [31, 29 if (y % 4 == 0 and (y % 100 or y % 400 == 0)) else 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31]
    return dt.date(y, m, min(d.day, dias[m - 1]))


def cargar_municipios():
    datos = json.loads(PROVINCIAS_JSON.read_text(encoding="utf-8"))["municipios"]
    mun = OrderedDict()
    for cod in sorted(datos):
        v = datos[cod]
        prov = PROVINCIA_DESDE_JSON.get(v["provincia"], v["provincia"])
        mun[cod] = {"nombre": NOMBRES_OFICIALES.get(cod, v["municipio"]), "provincia": prov}
    return mun


MUNICIPIOS = cargar_municipios()
MUN_POR_CLAVE = {clave(v["nombre"]): k for k, v in MUNICIPIOS.items()}
for _k, _v in json.loads(PROVINCIAS_JSON.read_text(encoding="utf-8"))["municipios"].items():
    MUN_POR_CLAVE.setdefault(clave(_v["municipio"]), _k)
MUN_POR_CLAVE.update(ALIAS_MUNICIPIO)
PROV_POR_CLAVE = {clave(p): p for p in PROVINCIAS}
PROV_POR_CLAVE.update(ALIAS_PROVINCIA)

# ---------------------------------------------------------------------------
# 1. Plantilla
# ---------------------------------------------------------------------------

AZUL = "1F4E79"
F_TITULO = Font(name="Calibri", size=16, bold=True, color=AZUL)
F_SUB = Font(name="Calibri", size=10, italic=True, color="595959")
F_ENC = Font(name="Calibri", size=11, bold=True, color="FFFFFF")
R_ENC = PatternFill("solid", fgColor=AZUL)
R_SECCION = PatternFill("solid", fgColor="D9E2F3")
R_ENTRADA = PatternFill("solid", fgColor="FFF9DB")
R_CLAVE = PatternFill("solid", fgColor="F2F2F2")
BORDE = Border(*(Side(style="thin", color="BFBFBF"),) * 4)
AJUSTE = Alignment(wrap_text=True, vertical="top")


def _definir_nombre(wb, nombre, ref):
    dn = DefinedName(nombre, attr_text=ref)
    try:
        wb.defined_names[nombre] = dn
    except TypeError:  # openpyxl < 3.1
        wb.defined_names.append(dn)


def _encabezado(ws, fila, valores, anchos=None):
    for i, v in enumerate(valores, 1):
        c = ws.cell(fila, i, v)
        c.font, c.fill, c.alignment, c.border = F_ENC, R_ENC, Alignment(wrap_text=True, vertical="center"), BORDE
    if anchos:
        for i, w in enumerate(anchos, 1):
            ws.column_dimensions[get_column_letter(i)].width = w


def filas_ficha():
    """Fila de la hoja Ficha donde va cada campo (la usan la plantilla y las fórmulas)."""
    filas, r = {}, 5
    for i, campo in enumerate(CAMPOS_FICHA):
        if i == len(HOJA_VIDA):
            r += 1  # fila del subtítulo «Control de entrega»
        filas[campo[0]] = r
        r += 1
    return filas


def construir_plantilla(destino: Path = PLANTILLA):
    wb = openpyxl.Workbook()
    ins = wb.active
    ins.title = "Instrucciones"
    ficha = wb.create_sheet("Ficha")
    datos = wb.create_sheet("Datos")
    dic = wb.create_sheet("Diccionario")
    val = wb.create_sheet("Validación")

    # --- Diccionario --------------------------------------------------------
    dic["A1"], dic["A2"] = "Diccionario de valores válidos", "No modificar: la hoja Validación y el conversor usan estas listas."
    dic["A1"].font, dic["A2"].font = F_TITULO, F_SUB
    _encabezado(dic, 4, ["Código DANE", "Municipio", "Provincia", "Clave (uso interno)"])
    for i, (cod, m) in enumerate(MUNICIPIOS.items(), 5):
        dic.cell(i, 1, cod).number_format = "@"
        dic.cell(i, 2, m["nombre"])
        dic.cell(i, 3, m["provincia"])
        dic.cell(i, 4, f"{cod}|{m['nombre']}").font = Font(color="808080", size=9)
    fin_mun = 4 + len(MUNICIPIOS)
    _definir_nombre(wb, "MUN_CODIGO", f"Diccionario!$A$5:$A${fin_mun}")
    _definir_nombre(wb, "MUN_CLAVE", f"Diccionario!$D$5:$D${fin_mun}")
    for col, w in zip("ABCD", (13, 24, 20, 30)):
        dic.column_dimensions[col].width = w

    col = 6
    notas_prov = {"Magdalena Medio": "Zona de Manejo Especial: Puerto Boyacá", "Distrito Fronterizo": "Cubará"}
    bloques = [("PROVINCIAS", "Provincia", PROVINCIAS,
                lambda p: notas_prov.get(p, f"{sum(1 for m in MUNICIPIOS.values() if m['provincia'] == p)} municipios"))]
    bloques += [(n, n.replace("LISTA_", "").replace("_", " ").capitalize(), v,
                 (lambda x: SIGNIFICADO_PERIODO.get(x, "")) if n == "LISTA_PERIODO" else
                 (lambda x: {"Departamento": "Código 15 · Territorio «Boyacá»", "Nacional": "Código 00 · Territorio «Colombia»",
                             "Provincia": "Sin código DANE", "Municipio": "Código de 5 dígitos"}.get(x, "")) if n == "LISTA_NIVEL" else
                 (lambda x: {"Definitivo": "Cifra cerrada por la fuente", "Provisional": "Puede cambiar; se reemplaza al cerrarse",
                             "Pendiente": "La fuente aún no la publica: fila sin valor"}.get(x, "")) if n == "LISTA_ESTADO" else None)
                for n, v in LISTAS.items()]
    for nombre, titulo, valores, nota in bloques:
        c = dic.cell(4, col, titulo)
        c.font, c.fill, c.border = F_ENC, R_ENC, BORDE
        dic.column_dimensions[get_column_letter(col)].width = max(14, min(46, max(len(str(x)) for x in valores) + 2))
        if nota:
            c2 = dic.cell(4, col + 1, "Significado")
            c2.font, c2.fill, c2.border = F_ENC, R_ENC, BORDE
            dic.column_dimensions[get_column_letter(col + 1)].width = 34
        for i, v in enumerate(valores, 5):
            dic.cell(i, col, v)
            if nota:
                dic.cell(i, col + 1, nota(v)).font = Font(size=9, color="595959")
        letra = get_column_letter(col)
        _definir_nombre(wb, nombre, f"Diccionario!${letra}$5:${letra}${4 + len(valores)}")
        col += 3 if nota else 2
    dic.freeze_panes = "A5"

    # --- Ficha --------------------------------------------------------------
    ficha["A1"] = "Ficha del indicador (hoja de vida + control de entrega)"
    ficha["A2"] = "Diligencie solo la columna amarilla. La columna A es interna: no la cambie."
    ficha["A1"].font, ficha["A2"].font = F_TITULO, F_SUB
    _encabezado(ficha, 3, ["Clave", "Campo", "Valor (diligenciar)", "Obligatorio", "Para qué sirve"], [16, 40, 52, 11, 70])
    filas = filas_ficha()
    for fila_sec, titulo in ((4, "HOJA DE VIDA · 20 campos de la tabla «indicators»"),
                             (filas[CONTROL[0][0]] - 1, "CONTROL DE ENTREGA · para saber quién, cuándo y contra qué se compara")):
        for c in range(1, 6):
            ficha.cell(fila_sec, c).fill = R_SECCION
        ficha.cell(fila_sec, 2, titulo).font = Font(bold=True, color=AZUL)
    for n, (k, etiqueta, lista, ayuda) in enumerate(CAMPOS_FICHA, 1):
        r = filas[k]
        num = f"{n}. " if n <= 20 else ""
        ficha.cell(r, 1, k).fill = R_CLAVE
        ficha.cell(r, 1).font = Font(size=9, color="808080")
        ficha.cell(r, 2, num + etiqueta).font = Font(bold=True)
        celda = ficha.cell(r, 3)
        celda.fill, celda.border, celda.alignment = R_ENTRADA, BORDE, AJUSTE
        ficha.cell(r, 4, "Sí").alignment = Alignment(horizontal="center", vertical="top")
        ficha.cell(r, 5, ayuda).alignment = AJUSTE
        ficha.cell(r, 5).font = Font(size=9, color="404040")
        ficha.row_dimensions[r].height = 42
        if lista == "FECHA":
            celda.number_format = "DD/MM/YYYY"
            dv = DataValidation(type="date", operator="between", formula1="DATE(2000,1,1)", formula2="DATE(2100,12,31)",
                                showErrorMessage=True, errorTitle="Fecha", error="Escriba una fecha (dd/mm/aaaa).")
            dv.add(celda.coordinate)
            ficha.add_data_validation(dv)
        elif lista:
            abierta = lista == "LISTA_DESAG_TEMATICA"
            dv = DataValidation(type="list", formula1=lista, allow_blank=True, showErrorMessage=True,
                                errorStyle="warning" if abierta else "stop", errorTitle="Valor fuera de la lista",
                                error=("Puede escribir otro valor, pero explíquelo en Observaciones." if abierta
                                       else "Elija un valor de la lista desplegable."))
            dv.add(celda.coordinate)
            ficha.add_data_validation(dv)
        if k == "id":
            celda.number_format = "@"
    ficha.freeze_panes = "C4"

    # --- Datos --------------------------------------------------------------
    _encabezado(datos, 1, [c[0] for c in COLUMNAS_DATOS], [12, 8, 9, 14, 12, 24, 17, 18, 17, 16, 12, 14, 12, 13, 14, 34])
    datos.freeze_panes = "A2"
    datos.auto_filter.ref = f"A1:P{FILAS_FORMULAS}"
    for i, (nombre, ayuda) in enumerate(COLUMNAS_DATOS, 1):
        datos.cell(1, i).comment = Comment(ayuda, "Red de Observatorios", width=260, height=110)
    n = FILAS_FORMULAS
    for rango, fmt in ((f"A2:A{n}", "@"), (f"E2:E{n}", "@"), (f"B2:B{n}", "0")):
        for fila in datos[rango]:
            for c in fila:
                c.number_format = fmt
    reglas_dv = [
        (f"C2:C{n}", DataValidation(type="list", formula1="LISTA_PERIODO", allow_blank=True, error="Use A, S1, S2, T1-T4 o M01-M12.", errorTitle="Periodo", showErrorMessage=True)),
        (f"D2:D{n}", DataValidation(type="list", formula1="LISTA_NIVEL", allow_blank=True, error="Departamento, Provincia, Municipio o Nacional.", errorTitle="Nivel", showErrorMessage=True)),
        (f"O2:O{n}", DataValidation(type="list", formula1="LISTA_ESTADO", allow_blank=True, error="Definitivo, Provisional o Pendiente.", errorTitle="Estado", showErrorMessage=True)),
        (f"B2:B{n}", DataValidation(type="whole", operator="between", formula1="1990", formula2="2100", allow_blank=True, error="Año de 4 dígitos.", errorTitle="Año", showErrorMessage=True)),
        (f"K2:K{n}", DataValidation(type="decimal", operator="between", formula1="-1E+15", formula2="1E+15", allow_blank=True, error="Solo números (sin texto ni %).", errorTitle="Valor", showErrorMessage=True)),
    ]
    for rango, dv in reglas_dv:
        dv.add(rango)
        datos.add_data_validation(dv)
    llena = "COUNTA($A2:$P2)>0"
    rojo = PatternFill("solid", fgColor="F8CBAD")
    naranja = PatternFill("solid", fgColor="FFE699")
    reglas_cf = [
        (f"A2:D{n} F2:F{n} O2:O{n}", f"AND({llena},ISBLANK(A2))", rojo),
        (f"E2:E{n}", f"AND({llena},$D2<>\"Provincia\",ISBLANK($E2))", rojo),
        (f"E2:E{n}", "AND($D2=\"Municipio\",$E2<>\"\",ISNA(MATCH($E2&\"\",MUN_CODIGO,0)))", rojo),
        (f"F2:F{n}", "AND($D2=\"Municipio\",$E2<>\"\",ISNA(MATCH($E2&\"|\"&$F2,MUN_CLAVE,0)))", naranja),
        (f"K2:K{n}", f"AND({llena},ISBLANK($K2),$O2<>\"Pendiente\")", rojo),
        (f"K2:K{n}", "AND($K2<>\"\",NOT(ISNUMBER($K2)))", rojo),
    ]
    for rango, formula, relleno in reglas_cf:
        datos.conditional_formatting.add(rango, FormulaRule(formula=[formula], fill=relleno, stopIfTrue=True))
    datos.conditional_formatting.add(f"A2:P{n}", FormulaRule(formula=["$O2=\"Pendiente\""], font=Font(italic=True, color="808080")))
    datos.conditional_formatting.add(f"A2:P{n}", FormulaRule(formula=["$D2=\"Departamento\""], fill=PatternFill("solid", fgColor="DDEBF7"), font=Font(bold=True)))
    datos.conditional_formatting.add(f"A2:P{n}", FormulaRule(formula=["$D2=\"Nacional\""], fill=PatternFill("solid", fgColor="E2EFDA"), font=Font(bold=True)))

    # --- Validación ---------------------------------------------------------
    construir_validacion(val, filas)

    # --- Instrucciones ------------------------------------------------------
    construir_instrucciones(ins)

    for ws in (ins, ficha, datos, dic, val):
        ws.page_setup.orientation = "landscape"
        ws.page_setup.fitToWidth = 1
        ws.page_setup.fitToHeight = 0
        ws.sheet_properties.pageSetUpPr.fitToPage = True
    ins.sheet_properties.tabColor = AZUL
    ficha.sheet_properties.tabColor = "FFC000"
    datos.sheet_properties.tabColor = "FFC000"
    val.sheet_properties.tabColor = "70AD47"
    dic.sheet_properties.tabColor = "A6A6A6"
    destino.parent.mkdir(parents=True, exist_ok=True)
    try:
        wb.save(destino)
    except PermissionError:  # la plantilla está abierta en Excel
        alterno = destino.with_name(destino.stem + " (nueva).xlsx")
        wb.save(alterno)
        print(f"AVISO: {destino.name} está abierta en otro programa; se guardó como {alterno.name}. Ciérrela y vuelva a correr --plantilla.")
        return alterno
    return destino


def construir_validacion(ws, filas):
    n = FILAS_FORMULAS
    D = lambda c: f"Datos!${c}$2:${c}${n}"  # noqa: E731
    ws["A1"] = "Validación automática"
    ws["A2"] = ("Se recalcula sola mientras diligencia la plantilla. Antes de enviar, el resultado de arriba debe decir "
                "«LISTO PARA ENVIAR». El observatorio vuelve a validar con el conversor, que además revisa lo que una fórmula no puede.")
    ws["A1"].font, ws["A2"].font = F_TITULO, F_SUB
    ws.merge_cells("A2:E2")
    ws["A2"].alignment = AJUSTE
    ws.row_dimensions[2].height = 30
    for col, w in zip("ABCDE", (8, 62, 36, 16, 60)):
        ws.column_dimensions[col].width = w

    r = 6
    ws.cell(r, 1, "1. FICHA").font = Font(bold=True, color=AZUL)
    _encabezado(ws, r + 1, ["N.°", "Campo", "Lo que dice la Ficha", "Estado", "Qué hacer si no está OK"])
    r += 2
    inicio_estados = r
    for i, (k, etiqueta, _, _) in enumerate(CAMPOS_FICHA, 1):
        f = filas[k]
        ws.cell(r, 1, i)
        ws.cell(r, 2, etiqueta)
        ws.cell(r, 3, f'=IF(Ficha!$C${f}="","",Ficha!$C${f})')
        ws.cell(r, 4, f'=IF(LEN(TRIM(Ficha!$C${f}&""))=0,"FALTA",IF(UPPER(TRIM(Ficha!$C${f}&""))="ND","FALTA","OK"))')
        ws.cell(r, 5, "Diligenciar en la Ficha (no se acepta vacío ni «ND»).")
        r += 1
    fid, fobs, fcorte, fentrega = filas["id"], filas["observatory_id"], filas["fecha_corte"], filas["fecha_entrega"]
    extra = [
        ("El código tiene 4 dígitos y empieza por el número del observatorio",
         f'=IF(AND(LEN(Ficha!$C${fid}&"")=4,ISNUMBER(--(Ficha!$C${fid}&"")),LEFT(Ficha!$C${fid}&"",1)=LEFT(Ficha!$C${fobs}&"",1)),"OK","REVISAR")',
         "Ej.: 3207 para un indicador del Observatorio 3 · Ambiental."),
        ("La fecha de corte no es posterior a la de entrega",
         f'=IF(AND(ISNUMBER(Ficha!$C${fcorte}),ISNUMBER(Ficha!$C${fentrega})),IF(Ficha!$C${fcorte}<=Ficha!$C${fentrega},"OK","REVISAR"),"REVISAR")',
         "Escriba ambas como fecha (dd/mm/aaaa)."),
    ]
    for etiqueta, formula, ayuda in extra:
        ws.cell(r, 2, etiqueta)
        ws.cell(r, 4, formula)
        ws.cell(r, 5, ayuda)
        r += 1
    fin_ficha = r - 1

    r += 1
    ws.cell(r, 1, "2. DATOS").font = Font(bold=True, color=AZUL)
    _encabezado(ws, r + 1, ["N.°", "Revisión", "Filas con problema", "Estado", "Qué hacer si no está OK"])
    r += 2
    hay = f"({D('A')}<>\"\")"
    clave_fila = lambda col: f"{D(col)}&\"\""  # noqa: E731
    revisiones = [
        ("Filas con datos (debe ser mayor que 0)", f"=COUNTA({D('A')})", "FILAS", "Copie los datos desde la fila 2 de la hoja Datos."),
        ("Código distinto al de la Ficha", f"=COUNTIFS({D('A')},\"<>\"&Ficha!$C${fid},{D('A')},\"<>\")", None, "Todas las filas llevan el código de la Ficha."),
        ("Año vacío o fuera de rango", f"=SUMPRODUCT({hay}*((({D('B')}<1990)+({D('B')}>2100))>0))", None, "Año de 4 dígitos, como número."),
        ("Periodo inválido", f"=SUMPRODUCT({hay}*ISNA(MATCH({D('C')},LISTA_PERIODO,0)))", None, "A, S1, S2, T1-T4 o M01-M12."),
        ("Nivel inválido", f"=SUMPRODUCT({hay}*ISNA(MATCH({D('D')},LISTA_NIVEL,0)))", None, "Departamento, Provincia, Municipio o Nacional."),
        ("Municipio con código DANE que no existe en Boyacá", f"=SUMPRODUCT(({D('D')}=\"Municipio\")*ISNA(MATCH({clave_fila('E')},MUN_CODIGO,0)))", None, "Código de 5 dígitos del Diccionario."),
        ("Municipio cuyo nombre no coincide con el código", f"=SUMPRODUCT(({D('D')}=\"Municipio\")*ISNA(MATCH({D('E')}&\"|\"&{D('F')},MUN_CLAVE,0)))", "AVISO", "Copie el nombre del Diccionario (el conversor corrige tildes, pero no nombres distintos)."),
        ("Boyacá sin código 15 o nacional sin código 00", f"=SUMPRODUCT(({D('D')}=\"Departamento\")*({clave_fila('E')}<>\"15\"))+SUMPRODUCT(({D('D')}=\"Nacional\")*({clave_fila('E')}<>\"00\"))", None, "Departamento = 15 · Nacional = 00 (como texto)."),
        ("Provincia no reconocida", f"=SUMPRODUCT(({D('D')}=\"Provincia\")*ISNA(MATCH({D('F')},PROVINCIAS,0)))", None, "Use los nombres de la lista de provincias del Diccionario."),
        ("Valor vacío sin estado «Pendiente»", f"=COUNTIFS({D('A')},\"<>\",{D('K')},\"\",{D('O')},\"<>Pendiente\")", None, "Escriba el número o marque la fila como Pendiente."),
        ("Valor escrito como texto", f"=SUMPRODUCT(({D('K')}<>\"\")*NOT(ISNUMBER({D('K')})))", None, "Quite letras, espacios y el símbolo %."),
        ("Estado del dato inválido", f"=SUMPRODUCT({hay}*ISNA(MATCH({D('O')},LISTA_ESTADO,0)))", None, "Definitivo, Provisional o Pendiente."),
        ("Desagregación sin categoría o categoría sin desagregación", f"=SUMPRODUCT({hay}*((({D('G')}=\"\")<>({D('H')}=\"\"))+(({D('I')}=\"\")<>({D('J')}=\"\"))>0))", None, "Si hay corte, van el nombre (Desagregación) y la categoría (Valor)."),
        ("Filas de un periodo sin la fila total de Boyacá", f"=SUMPRODUCT({hay}*(COUNTIFS({D('B')},{clave_fila('B')},{D('C')},{clave_fila('C')},{D('D')},\"Departamento\",{D('G')},\"\")=0))", None, "Cada periodo lleva una fila Departamento · 15 · Boyacá sin desagregación."),
        ("Filas de un periodo sin la fila total nacional", f"=SUMPRODUCT({hay}*(COUNTIFS({D('B')},{clave_fila('B')},{D('C')},{clave_fila('C')},{D('D')},\"Nacional\",{D('G')},\"\")=0))", None, "Cada periodo lleva una fila Nacional · 00 · Colombia (con valor, o Pendiente)."),
        ("Filas repetidas (mismo periodo, territorio y categoría)", f"=SUMPRODUCT({hay}*(COUNTIFS({D('B')},{clave_fila('B')},{D('C')},{clave_fila('C')},{D('D')},{clave_fila('D')},{D('F')},{clave_fila('F')},{D('H')},{clave_fila('H')},{D('J')},{clave_fila('J')})>1))", None, "Deje una sola fila por combinación."),
        ("Filas del total nacional pendientes (informativo)", f"=COUNTIFS({D('D')},\"Nacional\",{D('O')},\"Pendiente\")", "INFO", "Está bien si la fuente aún no publica el dato nacional: no lo estime."),
    ]
    for i, (etiqueta, formula, tipo, ayuda) in enumerate(revisiones, 1):
        ws.cell(r, 1, i)
        ws.cell(r, 2, etiqueta)
        ws.cell(r, 3, formula)
        if tipo == "FILAS":
            ws.cell(r, 4, f'=IF(C{r}>0,"OK","FALTA")')
        elif tipo == "AVISO":
            ws.cell(r, 4, f'=IF(C{r}=0,"OK","AVISO")')
        elif tipo == "INFO":
            ws.cell(r, 4, f'=IF(C{r}=0,"OK","INFO")')
        else:
            ws.cell(r, 4, f'=IF(C{r}=0,"OK","REVISAR")')
        ws.cell(r, 5, ayuda)
        r += 1
    fin_datos = r - 1

    r += 1
    ws.cell(r, 1, "3. SUMAS · solo si la Ficha dice que los municipios suman el total de Boyacá").font = Font(bold=True, color=AZUL)
    _encabezado(ws, r + 1, ["Año", "Total Boyacá (fila sin desagregación)", "Suma de los municipios", "Estado", "Diferencia (municipios − Boyacá)"])
    r += 2
    inicio_sumas = r
    freg = filas["regla_suma"]
    for k in range(9, -1, -1):
        ws.cell(r, 1, f'=IF(COUNT({D("B")})=0,"",MAX({D("B")})-{k})')
        ws.cell(r, 2, f'=IF(A{r}="","",SUMIFS({D("K")},{D("B")},A{r},{D("D")},"Departamento",{D("G")},""))')
        ws.cell(r, 3, f'=IF(A{r}="","",SUMIFS({D("K")},{D("B")},A{r},{D("D")},"Municipio",{D("G")},""))')
        ws.cell(r, 4, f'=IF(A{r}="","",IF(Ficha!$C${freg}<>"Sí","No aplica",IF(COUNTIFS({D("B")},A{r},{D("D")},"Municipio")=0,"Sin municipios",IF(ABS(B{r}-C{r})<=0.5,"OK","NO SUMA"))))')
        ws.cell(r, 5, f'=IF(A{r}="","",C{r}-B{r})')
        for c in (2, 3, 5):
            ws.cell(r, c).number_format = "#,##0.##"
        r += 1
    fin_sumas = r - 1

    rango_estados = [f"D{inicio_estados}:D{fin_ficha}", f"D{fin_ficha + 4}:D{fin_datos}", f"D{inicio_sumas}:D{fin_sumas}"]
    cuenta = "+".join(f'COUNTIF({rg},"FALTA")+COUNTIF({rg},"REVISAR")+COUNTIF({rg},"NO SUMA")' for rg in rango_estados)
    ws["A4"] = "Resultado:"
    ws["A4"].font = Font(bold=True, size=12)
    ws["B4"] = f'=IF(({cuenta})=0,"✔ LISTO PARA ENVIAR","✘ HAY "&({cuenta})&" PUNTO(S) POR REVISAR")'
    ws["B4"].font = Font(bold=True, size=14)
    ws.merge_cells("B4:C4")
    verde, rojo, amarillo, gris = (PatternFill("solid", fgColor=c) for c in ("C6EFCE", "FFC7CE", "FFEB9C", "EDEDED"))
    ws.conditional_formatting.add("B4", FormulaRule(formula=['LEFT($B$4,1)="✔"'], fill=verde, font=Font(bold=True, color="006100")))
    ws.conditional_formatting.add("B4", FormulaRule(formula=['LEFT($B$4,1)="✘"'], fill=rojo, font=Font(bold=True, color="9C0006")))
    rango = f"D{inicio_estados}:D{fin_sumas}"
    for txt, relleno in (("OK", verde), ("FALTA", rojo), ("REVISAR", rojo), ("NO SUMA", rojo), ("AVISO", amarillo), ("INFO", amarillo), ("No aplica", gris), ("Sin municipios", gris)):
        ws.conditional_formatting.add(rango, FormulaRule(formula=[f'D{inicio_estados}="{txt}"'], fill=relleno))
    for fila in ws.iter_rows(min_row=inicio_estados, max_row=fin_sumas):
        for c in fila:
            c.alignment = Alignment(wrap_text=True, vertical="top")
    ws.freeze_panes = "A6"


def construir_instrucciones(ws):
    ws.column_dimensions["A"].width = 4
    ws.column_dimensions["B"].width = 30
    ws.column_dimensions["C"].width = 110
    r = 1

    def linea(t, fuente=None, col=2, alto=None, fondo=None):
        nonlocal r
        c = ws.cell(r, col, t)
        if fuente:
            c.font = fuente
        c.alignment = Alignment(wrap_text=True, vertical="top")
        if col == 2:
            ws.merge_cells(start_row=r, start_column=2, end_row=r, end_column=3)
        if fondo:
            c.fill = fondo
        if alto:
            ws.row_dimensions[r].height = alto
        r += 1

    def par(a, b, alto=None, negrita=True):
        nonlocal r
        ws.cell(r, 2, a).font = Font(bold=negrita)
        ws.cell(r, 2).alignment = Alignment(wrap_text=True, vertical="top")
        ws.cell(r, 3, b).alignment = Alignment(wrap_text=True, vertical="top")
        if alto:
            ws.row_dimensions[r].height = alto
        r += 1

    h = Font(bold=True, size=12, color=AZUL)
    linea("Plantilla para entregar un indicador de carga manual", F_TITULO, alto=24)
    linea("Red de Observatorios de Boyacá · Dirección de Seguimiento y Planeación Territorial · versión 1.0 (diciembre de 2026)", F_SUB)
    r += 1
    linea("¿Para qué es esta plantilla?", h)
    linea("Algunos indicadores no se pueden actualizar solos: el dato está en una página web que hay que consultar a mano "
          "o solo lo tiene una entidad que lo envía por oficio. Esta plantilla es la única forma de entregarlos. Con ella el "
          "observatorio, sin volver a digitar nada, publica la cifra en el portal, actualiza el tablero de datos, deja una "
          "ficha en el repositorio y le enseña el dato al asistente de inteligencia artificial que responde a la ciudadanía. "
          "Por eso cada campo importa: lo que se escribe aquí es lo que se publica.", alto=62)
    r += 1
    linea("Pasos", h)
    pasos = [
        ("1. Un archivo por indicador", "Guarde una copia con el código y el corte en el nombre: 3207_2026-08.xlsx. No cambie el nombre de las hojas ni de las columnas."),
        ("2. Ficha", "Llene la columna amarilla. Los campos con lista desplegable solo aceptan esos valores. La columna «Para qué sirve» explica cada uno."),
        ("3. Datos", "Una fila por cifra (formato largo). Pegue como «solo valores». Siempre incluya, para cada periodo, la fila de Boyacá (Departamento · 15) y la fila de Colombia (Nacional · 00). Si el dato nacional aún no existe, deje la fila con Estado «Pendiente» y el Valor vacío."),
        ("4. Validación", "Mire la hoja Validación: arriba debe decir «LISTO PARA ENVIAR». Las celdas en rojo de la hoja Datos señalan el problema."),
        ("5. Envío", "Suba el archivo a la carpeta del observatorio en SharePoint (Archivo de gestión › Página Web) y avise por correo a rotpp.planeacion@boyaca.gov.co con el oficio remisorio. Si el dato es de tipo D (solicitud), el oficio es obligatorio."),
        ("6. Qué pasa después", "El observatorio pasa el archivo por el conversor (scripts/indicador_manual.py), que repite estas revisiones y otras más. Si hay errores le devuelve el informe por fila; si pasa, publica y le avisa con el enlace. Plazos: 10 días hábiles para revisar, 5 para responder observaciones."),
    ]
    for a, b in pasos:
        par(a, b, alto=34)
    r += 1
    linea("Las hojas", h)
    for a, b in [
        ("Ficha", "Hoja de vida del indicador (los 20 campos de la tabla «indicators» del portal) y control de entrega (quién entrega, fecha de corte, fecha de entrega, comparación con el país)."),
        ("Datos", "Las cifras, en 16 columnas fijas. Una fila = un territorio, en un periodo, para una categoría."),
        ("Diccionario", "Valores válidos: los 123 municipios con su código DANE, las 13 provincias más Magdalena Medio (Puerto Boyacá) y Distrito Fronterizo (Cubará), y las listas de periodo, nivel y estado. No se modifica."),
        ("Validación", "Revisiones automáticas con fórmulas: campos vacíos, códigos DANE, filas de Boyacá y nacional, repetidos y sumas. Se recalcula sola."),
    ]:
        par(a, b, alto=32)
    r += 1
    linea("Por qué existe cada columna de «Datos»", h)
    for a, b in COLUMNAS_DATOS:
        par(a, b, alto=30)
    r += 1
    linea("Reglas que no se negocian", h)
    for a, b in [
        ("Boyacá y Colombia, siempre", "Cada periodo lleva la fila de Boyacá y la de Colombia. Así el portal y el asistente pueden decir si Boyacá está por encima o por debajo del país sin que nadie haga cuentas a mano."),
        ("Nada inventado", "Si la fuente aún no publica una cifra (nacional, de un municipio o de un periodo), la fila va con Estado «Pendiente» y sin valor. Nunca se estima ni se copia el año anterior."),
        ("Sin datos personales", "Solo cifras agregadas. Nunca nombres, cédulas, teléfonos, direcciones ni nada que identifique a una persona (Ley 1581 de 2012)."),
        ("El código no cambia", "El código del indicador es su dirección pública. Si cambia el nombre o la metodología, se explica en Observaciones; el código se queda."),
        ("Las partes suman el todo", "En conteos, los municipios y cada desagregación (p. ej. hombres + mujeres) suman el total de Boyacá del mismo periodo. En tasas y promedios no se suma: marque «No» en la Ficha."),
        ("Provisional se avisa", "Si la cifra puede cambiar, márquela «Provisional». Cuando la fuente la cierre, se entrega de nuevo como «Definitivo»."),
    ]:
        par(a, b, alto=32)
    r += 1
    linea("Ejemplo de filas (no copiar: es ilustrativo)", h)
    ejemplo = [
        ["Código indicador", "Año", "Periodo", "Nivel", "Código DANE", "Territorio", "Desagregación 1", "Valor 1", "Valor", "Estado del dato"],
        ["3402", 2025, "A", "Departamento", "15", "Boyacá", "", "", 76, "Definitivo"],
        ["3402", 2025, "A", "Departamento", "15", "Boyacá", "Sexo", "Femenino", 26, "Definitivo"],
        ["3402", 2025, "A", "Departamento", "15", "Boyacá", "Sexo", "Masculino", 50, "Definitivo"],
        ["3402", 2025, "A", "Municipio", "15223", "Cubará", "", "", 21, "Definitivo"],
        ["3402", 2025, "A", "Nacional", "00", "Colombia", "", "", "", "Pendiente"],
    ]
    for i, f in enumerate(ejemplo):
        texto_fila = " | ".join(str(v) for v in f)
        c = ws.cell(r, 3, texto_fila)
        c.font = Font(name="Consolas", size=9, bold=(i == 0), color="404040")
        r += 1
    r += 1
    linea("Qué hace el observatorio con el archivo", h)
    linea("El conversor valida y genera, sin intervención manual: (1) la ficha MD del indicador en el repositorio, con "
          "hoja de vida, fuente, fechas, último dato, Boyacá frente al país, tendencia y un resumen en lenguaje natural; "
          "(2) el conjunto de datos listo para el tablero (CMS › Tableros de datos); (3) las fichas de conocimiento con las "
          "que el asistente de IA responde, siempre citando la fuente y la fecha de corte; y (4) el registro de la carga, "
          "con el que el tablero de sincronización calcula la próxima entrega y marca «desactualizado» si no llega.", alto=62)
    ws.freeze_panes = "A4"


# ---------------------------------------------------------------------------
# 2. Lectura y validación
# ---------------------------------------------------------------------------


class Resultado:
    def __init__(self):
        self.errores: list[tuple[str, str]] = []   # (dónde, mensaje)
        self.avisos: list[tuple[str, str]] = []
        self.pendientes: list[str] = []
        self.correcciones: Counter = Counter()
        self.chequeo: OrderedDict = OrderedDict()

    def error(self, donde, msg):
        self.errores.append((donde, msg))

    def aviso(self, donde, msg):
        self.avisos.append((donde, msg))


def leer_libro(ruta: Path, res: Resultado):
    wb = openpyxl.load_workbook(ruta, data_only=True)
    faltan = [h for h in ("Ficha", "Datos") if h not in wb.sheetnames]
    if faltan:
        raise ValueError(f"El archivo no tiene las hojas {', '.join(faltan)}: ¿es la plantilla de indicador manual?")

    ocultas = [ws.title for ws in wb.worksheets if ws.sheet_state != "visible" and ws.max_row > 1]
    try:
        externos = len(wb._external_links)
    except AttributeError:
        externos = 0

    ficha = {}
    for fila in wb["Ficha"].iter_rows(min_row=1, max_col=3, values_only=True):
        k = texto(fila[0])
        if k in {c[0] for c in CAMPOS_FICHA}:
            ficha[k] = fila[2]

    ws = wb["Datos"]
    filas = list(ws.iter_rows(values_only=True))
    if not filas:
        raise ValueError("La hoja Datos está vacía.")
    enc = [texto(h) for h in filas[0]]
    pos = {}
    for nombre, _ in COLUMNAS_DATOS:
        idx = next((i for i, h in enumerate(enc) if clave(h) == clave(nombre)), None)
        if idx is None:
            res.error("Datos · encabezados", f"Falta la columna «{nombre}». No cambie los encabezados de la plantilla.")
        pos[nombre] = idx
    extras = [h for h in enc if h and clave(h) not in {clave(c[0]) for c in COLUMNAS_DATOS}]
    if extras:
        res.aviso("Datos · encabezados", f"Columnas adicionales ignoradas: {', '.join(extras)}.")
    registros = []
    for n, f in enumerate(filas[1:], 2):
        if all(v is None or texto(v) == "" for v in f):
            continue
        registros.append((n, {k: (f[i] if i is not None and i < len(f) else None) for k, i in pos.items()}))
    return ficha, registros, ocultas, externos


def normalizar_ficha(crudo: dict, res: Resultado) -> dict:
    f = {k: (crudo.get(k)) for k, *_ in CAMPOS_FICHA}
    etiquetas = {c[0]: c[1] for c in CAMPOS_FICHA}
    for k, v in f.items():
        t = texto(v)
        if t == "" or t.upper() in ("ND", "N/D", "N.D."):
            res.error(f"Ficha · {etiquetas[k]}", "vacío o «ND». Es obligatorio.")
    out = {k: texto(v) for k, v in f.items()}
    out["fecha_corte"], out["fecha_entrega"] = fecha(f["fecha_corte"]), fecha(f["fecha_entrega"])
    cod = re.sub(r"\D", "", out["id"])
    out["id"] = cod
    obs = re.match(r"\s*(\d)", out["observatory_id"] or "")
    out["obs"] = int(obs.group(1)) if obs else None
    if not re.fullmatch(r"\d{4}", cod):
        res.error("Ficha · Código", f"«{texto(f['id'])}» no tiene 4 dígitos.")
    elif out["obs"] and int(cod[0]) != out["obs"]:
        res.error("Ficha · Código", f"El código {cod} empieza por {cod[0]} pero el observatorio es {out['obs']}.")
    if out["obs"] not in OBSERVATORIOS:
        res.error("Ficha · Observatorio", f"«{out['observatory_id']}» no está en la lista.")
    for k, lista in (("periodicity", "LISTA_PERIODICIDAD"), ("availability_status", "LISTA_DISPONIBILIDAD"),
                     ("regla_suma", "LISTA_SI_NO"), ("medida_comparacion", "LISTA_MEDIDA"), ("sentido", "LISTA_SENTIDO"),
                     ("tipo_acceso", "LISTA_TIPO_ACCESO"), ("delivery_form", "LISTA_FORMA_ENTREGA"),
                     ("geographic_breakdown", "LISTA_DESAG_GEO")):
        if out[k] and clave(out[k]) not in {clave(x) for x in LISTAS[lista]}:
            res.error(f"Ficha · {etiquetas[k]}", f"«{out[k]}» no es un valor de la lista.")
        else:
            out[k] = next((x for x in LISTAS[lista] if clave(x) == clave(out[k])), out[k])
    for k in ("fecha_corte", "fecha_entrega"):
        if f[k] not in (None, "") and out[k] is None:
            res.error(f"Ficha · {etiquetas[k]}", f"«{texto(f[k])}» no es una fecha (use dd/mm/aaaa).")
    hoy = dt.date.today()
    if out["fecha_corte"] and out["fecha_entrega"] and out["fecha_corte"] > out["fecha_entrega"]:
        res.error("Ficha · Fechas", "La fecha de corte es posterior a la fecha de entrega.")
    if out["fecha_entrega"] and out["fecha_entrega"] > hoy + dt.timedelta(days=1):
        res.error("Ficha · Fecha de entrega", f"{out['fecha_entrega']:%d/%m/%Y} está en el futuro.")
    vn = out["valor_nacional"]
    out["valor_nacional_num"] = numero(crudo.get("valor_nacional"))
    if vn and out["valor_nacional_num"] is None and clave(vn) not in ("pendiente", "noaplica"):
        res.error("Ficha · Valor nacional", f"«{vn}» no es un número ni «Pendiente».")
    out["tipo"] = out["tipo_acceso"][:1] if out["tipo_acceso"] else ""
    return out


def normalizar_filas(registros, ficha, res: Resultado):
    out = []
    unidad_ficha = ficha.get("unit", "")
    for n, r in registros:
        donde = f"Datos fila {n}"
        d = {"fila": n}
        cod = re.sub(r"\D", "", texto(r["Código indicador"]))
        if cod != ficha["id"]:
            res.error(donde, f"Código indicador «{texto(r['Código indicador'])}» distinto al de la Ficha ({ficha['id']}).")
        anio = numero(r["Año"])
        if anio is None or not (1990 <= anio <= 2100) or not float(anio).is_integer():
            res.error(donde, f"Año «{texto(r['Año'])}» inválido.")
            anio = None
        d["anio"] = int(anio) if anio else None
        p = texto(r["Periodo"]).upper().replace(" ", "")
        if re.fullmatch(r"M\d", p):
            p = f"M0{p[1]}"
        if p in ("ANUAL", "AÑO", "ANO", ""):
            if p == "":
                res.error(donde, "Periodo vacío.")
            p = "A" if p else p
        if p and p not in LISTAS["LISTA_PERIODO"]:
            res.error(donde, f"Periodo «{texto(r['Periodo'])}» inválido (A, S1, S2, T1-T4, M01-M12).")
        d["periodo"] = p
        nivel = clave(r["Nivel"])
        nivel = {"departamento": "Departamento", "departamental": "Departamento", "depto": "Departamento",
                 "provincia": "Provincia", "provincial": "Provincia", "municipio": "Municipio", "municipal": "Municipio",
                 "nacional": "Nacional", "nacion": "Nacional", "colombia": "Nacional", "pais": "Nacional"}.get(nivel)
        if not nivel:
            res.error(donde, f"Nivel «{texto(r['Nivel'])}» inválido.")
        d["nivel"] = nivel
        dane = re.sub(r"\D", "", texto(r["Código DANE"]))
        terr = texto(r["Territorio"])
        if nivel == "Municipio":
            if len(dane) == 4 and dane.startswith("5"):
                dane = "1" + dane
            if dane not in MUNICIPIOS:
                res.error(donde, f"Código DANE «{texto(r['Código DANE'])}» no es un municipio de Boyacá.")
            else:
                oficial = MUNICIPIOS[dane]["nombre"]
                if clave(terr) != clave(oficial):
                    if MUN_POR_CLAVE.get(clave(terr)) == dane:
                        res.correcciones["nombre de municipio llevado al oficial"] += 1
                    elif terr:
                        res.error(donde, f"El código {dane} es {oficial}, pero la fila dice «{terr}».")
                elif terr != oficial:
                    res.correcciones["tildes o mayúsculas de municipio"] += 1
                terr = oficial
        elif nivel == "Departamento":
            if dane not in ("15", ""):
                res.error(donde, f"Código DANE de Boyacá debe ser 15, no «{dane}».")
            if dane == "":
                res.correcciones["código 15 agregado a Boyacá"] += 1
            if terr and clave(terr) not in ("boyaca", "departamentodeboyaca"):
                res.error(donde, f"Nivel Departamento con territorio «{terr}»: debe ser Boyacá.")
            dane, terr = "15", "Boyacá"
        elif nivel == "Nacional":
            if dane not in ("00", "0", ""):
                res.error(donde, f"Código del total nacional debe ser 00, no «{dane}».")
            elif dane != "00":
                res.correcciones["código 00 agregado al total nacional"] += 1
            dane, terr = "00", "Colombia"
        elif nivel == "Provincia":
            prov = PROV_POR_CLAVE.get(clave(terr))
            if not prov:
                res.error(donde, f"Provincia «{terr}» no reconocida.")
            elif prov != terr:
                res.correcciones["nombre de provincia llevado al oficial"] += 1
            dane, terr = "", prov or terr
        d["dane"], d["territorio"] = dane, terr
        d["provincia"] = MUNICIPIOS[dane]["provincia"] if nivel == "Municipio" and dane in MUNICIPIOS else (terr if nivel == "Provincia" else "")
        for a, b in (("Desagregación 1", "Valor 1"), ("Desagregación 2", "Valor 2")):
            if bool(texto(r[a])) != bool(texto(r[b])):
                res.error(donde, f"«{a}» y «{b}» van juntos: uno está vacío.")
        d["d1"], d["v1"] = texto(r["Desagregación 1"]), texto(r["Valor 1"])
        d["d2"], d["v2"] = texto(r["Desagregación 2"]), texto(r["Valor 2"])
        if d["d2"] and not d["d1"]:
            res.error(donde, "Hay Desagregación 2 sin Desagregación 1.")
        estado = {"definitivo": "Definitivo", "provisional": "Provisional", "preliminar": "Provisional",
                  "pendiente": "Pendiente"}.get(clave(r["Estado del dato"]))
        if not estado:
            res.error(donde, f"Estado del dato «{texto(r['Estado del dato'])}» inválido (Definitivo, Provisional o Pendiente).")
        d["estado"] = estado
        v = numero(r["Valor"])
        if texto(r["Valor"]) and v is None:
            res.error(donde, f"Valor «{texto(r['Valor'])}» no es un número.")
        if v is None and not texto(r["Valor"]) and estado != "Pendiente":
            res.error(donde, "Valor vacío: escriba la cifra o marque la fila como «Pendiente».")
        if v is not None and estado == "Pendiente":
            res.aviso(donde, "Tiene valor pero está marcada «Pendiente»: se publicará como provisional.")
            d["estado"] = "Provisional"
        d["valor"] = v
        u = texto(r["Unidad"]) or unidad_ficha
        if u and unidad_ficha and clave(u) != clave(unidad_ficha):
            res.aviso(donde, f"Unidad «{u}» distinta a la de la Ficha («{unidad_ficha}»).")
        d["unidad"] = u
        d["num"], d["den"] = numero(r["Numerador"]), numero(r["Denominador"])
        if v is not None and d["num"] is not None and d["den"]:
            razon = d["num"] / d["den"]
            if not any(abs(razon * k - v) <= max(0.051, abs(v) * 0.005) for k in (1, 100, 1000, 10000, 100000)):
                res.aviso(donde, f"Valor {fnum(v)} no corresponde a numerador ÷ denominador ({fnum(d['num'])} ÷ {fnum(d['den'])}).")
        d["nota"] = texto(r["Nota"])
        out.append(d)
    return out


PATRON_PERSONAL = re.compile(r"[\w.+-]+@[\w-]+\.[\w.]+|\b\d{7,10}\b|\b(c\.?c\.?|cédula|cedula|nit|tel\.?|cel\.?)\s*[:#]?\s*\d", re.I)
NOMBRES_SENSIBLES = re.compile(r"nombre|c[eé]dula|documento|tel[eé]fono|celular|correo|direcci[oó]n", re.I)


def validar(ficha, filas, ocultas, externos, archivo: Path, res: Resultado):
    cod = ficha["id"]
    # Datos personales
    personales = 0
    for d in filas:
        for campo in ("territorio", "d1", "v1", "d2", "v2", "nota"):
            if PATRON_PERSONAL.search(d[campo] or ""):
                personales += 1
                res.error(f"Datos fila {d['fila']}", f"Posible dato personal en «{campo}»: «{d[campo][:40]}».")
        for campo in ("d1", "d2"):
            if d[campo] and NOMBRES_SENSIBLES.search(d[campo]):
                personales += 1
                res.error(f"Datos fila {d['fila']}", f"La desagregación «{d[campo]}» sugiere datos personales.")
    for k in ("dueno_dato", "observations", "soporte"):
        if re.search(r"[\w.+-]+@[\w-]+\.[\w.]+|\b3\d{9}\b", ficha.get(k, "")):
            res.aviso(f"Ficha · {k}", "Contiene un correo o un celular: se publica en la ficha. Mejor el cargo o el correo institucional del área.")

    # Duplicados
    vistos = {}
    for d in filas:
        k = (d["anio"], d["periodo"], d["nivel"], d["dane"], clave(d["territorio"]), clave(d["d1"]), clave(d["v1"]), clave(d["d2"]), clave(d["v2"]))
        if k in vistos:
            res.error(f"Datos fila {d['fila']}", f"Repite la fila {vistos[k]} (mismo periodo, territorio y categoría).")
        else:
            vistos[k] = d["fila"]

    periodos = sorted({(d["anio"], d["periodo"]) for d in filas if d["anio"] and d["periodo"] in LISTAS["LISTA_PERIODO"]},
                      key=lambda x: orden_periodo(*x))
    total = lambda nivel, a, p: next((d for d in filas if d["nivel"] == nivel and d["anio"] == a and d["periodo"] == p and not d["d1"]), None)  # noqa: E731
    sin_boy, sin_nal = [], []
    for a, p in periodos:
        et = etiqueta_periodo(a, p, larga=False)
        b = total("Departamento", a, p)
        nal = total("Nacional", a, p)
        if not b:
            sin_boy.append(et)
            res.error(f"Periodo {et}", "Falta la fila total de Boyacá (Departamento · 15, sin desagregación).")
        elif b["valor"] is None:
            res.pendientes.append(f"Boyacá {et}: pendiente")
        if not nal:
            sin_nal.append(et)
            res.error(f"Periodo {et}", "Falta la fila total nacional (Nacional · 00). Si no hay dato, va con Estado «Pendiente».")
        elif nal["valor"] is None:
            res.pendientes.append(f"Nacional {et}: pendiente" + (" (la Ficha dice que no hay dato nacional comparable)" if ficha["medida_comparacion"].startswith("No aplica") else ""))

    pend_terr = [d for d in filas if d["nivel"] in ("Municipio", "Provincia") and d["valor"] is None and d["estado"] == "Pendiente"]
    for d in pend_terr[:20]:
        res.pendientes.append(f"{d['territorio']} {etiqueta_periodo(d['anio'], d['periodo'], False)}: pendiente" + (f" ({d['nota']})" if d["nota"] else ""))
    if len(pend_terr) > 20:
        res.pendientes.append(f"… y {len(pend_terr) - 20} filas territoriales pendientes más")

    # Sumas
    errores_suma = 0
    incompletos = []
    if ficha["regla_suma"] == "Sí":
        if es_porcentaje(ficha["unit"]) or re.search(r"tasa|promedio|[ií]ndice|porcentaje|raz[oó]n", ficha["unit"], re.I):
            res.aviso("Ficha · Regla de suma", f"Dice que los municipios suman, pero la unidad es «{ficha['unit']}». Revise.")
        for a, p in periodos:
            et = etiqueta_periodo(a, p, larga=False)
            b = total("Departamento", a, p)
            if not b or b["valor"] is None:
                continue
            for nivel in ("Municipio", "Provincia"):
                partes = [d for d in filas if d["nivel"] == nivel and d["anio"] == a and d["periodo"] == p and not d["d1"] and d["valor"] is not None]
                if partes:
                    s = sum(d["valor"] for d in partes)
                    if abs(s - b["valor"]) > max(0.5, abs(b["valor"]) * 0.0005):
                        errores_suma += 1
                        res.error(f"Periodo {et}", f"Los {nivel.lower()}s suman {fnum(s)} y el total de Boyacá es {fnum(b['valor'])} (diferencia {fnum(s - b['valor'])}).")
                    if nivel == "Municipio" and len(partes) < 123:
                        incompletos.append(len(partes))
            for nivel in ("Departamento",):
                por_desag = defaultdict(list)
                for d in filas:
                    if d["nivel"] == nivel and d["anio"] == a and d["periodo"] == p and d["d1"] and not d["d2"] and d["valor"] is not None:
                        por_desag[d["d1"]].append(d["valor"])
                for nombre, vals in por_desag.items():
                    if abs(sum(vals) - b["valor"]) > max(0.5, abs(b["valor"]) * 0.0005):
                        errores_suma += 1
                        res.error(f"Periodo {et}", f"La desagregación «{nombre}» de Boyacá suma {fnum(sum(vals))} y el total es {fnum(b['valor'])}.")

    if incompletos:
        res.aviso("Datos · Municipios", f"En {len(incompletos)} periodo(s) vienen menos de 123 municipios ({min(incompletos)} a {max(incompletos)}); "
                  "los que faltan se entienden sin casos o sin reporte. Si un municipio reportó cero, mejor escribir 0.")

    # Periodicidad frente a periodos
    pref = PREFIJO_PERIODICIDAD.get(ficha["periodicity"])
    if pref:
        malos = sorted({p for _, p in periodos if p[0] != pref})
        if malos:
            res.aviso("Datos · Periodo", f"La Ficha dice «{ficha['periodicity']}» pero hay periodos {', '.join(malos)}.")

    # Disponibilidad coherente
    con_valor = [d for d in filas if d["valor"] is not None]
    if not con_valor:
        res.error("Datos", "No hay ninguna cifra con valor.")
    ultimo = periodos[-1] if periodos else None
    ub = total("Departamento", *ultimo) if ultimo else None
    disp_ok = True
    if ficha["availability_status"] == "DISPONIBLE" and ub and ub["estado"] != "Definitivo":
        disp_ok = False
        res.aviso("Ficha · Disponibilidad", f"Dice DISPONIBLE pero el último dato de Boyacá es {(ub['estado'] or '').lower()}.")
    if ficha["availability_status"] == "DISPONIBLE" and not con_valor:
        disp_ok = False

    # Valor nacional de la ficha frente a Datos
    if ultimo:
        nal = total("Nacional", *ultimo)
        vn = ficha["valor_nacional_num"]
        if nal and nal["valor"] is not None and vn is not None and abs(nal["valor"] - vn) > 1e-6:
            res.aviso("Ficha · Valor nacional", f"La Ficha dice {fnum(vn)} y la fila nacional de {etiqueta_periodo(*ultimo)} dice {fnum(nal['valor'])}.")
        if nal and nal["valor"] is not None and vn is None:
            res.aviso("Ficha · Valor nacional", f"La Ficha dice «{ficha['valor_nacional']}» pero la fila nacional de {etiqueta_periodo(*ultimo)} trae {fnum(nal['valor'])}.")

    # Correspondencia código-archivo y código ya publicado
    if cod and cod not in archivo.stem:
        res.aviso("Archivo", f"El nombre «{archivo.name}» no contiene el código {cod}. Conviene «{cod}_<corte>.xlsx».")
    info = INDICADOR_DIR / cod / "indicador.info"
    publicado = None
    if info.exists():
        for ln in info.read_text(encoding="utf-8", errors="replace").splitlines():
            if ln.startswith("Titulo:"):
                publicado = ln.split(":", 1)[1].strip()
        if publicado:
            a, b = set(clave_palabras(publicado)), set(clave_palabras(ficha["title"]))
            if a and b and len(a & b) / min(len(a), len(b)) < 0.5:
                res.aviso("Ficha · Código", f"La carpeta publicada website/indicador/{cod} es «{publicado}», no «{ficha['title']}». Confirme el código antes de publicar.")
    codigo_cambio = False
    for previo in leer_jsonl(REGISTRO):
        if previo.get("codigo") == cod and previo.get("estado") == "CARGADO" and clave(previo.get("titulo")) != clave(ficha["title"]):
            a, b = set(clave_palabras(previo.get("titulo", ""))), set(clave_palabras(ficha["title"]))
            if a and b and len(a & b) / min(len(a), len(b)) < 0.5:
                codigo_cambio = True
                res.error("Ficha · Código", f"El código {cod} ya se cargó como «{previo.get('titulo')}». Un código publicado no cambia de indicador.")
            break
    if ocultas:
        res.aviso("Archivo", f"Hojas ocultas con contenido: {', '.join(ocultas)}.")
    if externos:
        res.error("Archivo", f"Tiene {externos} vínculo(s) a otros libros. Pegue como valores.")

    # Lista de chequeo del procedimiento de entrega (documento 11, numeral 6)
    err = lambda pref: [e for e in res.errores if e[0].startswith(pref)]  # noqa: E731
    vacios = [e for e in res.errores if e[0].startswith("Ficha") and "vacío" in e[1]]
    datos_err = [e for e in res.errores if e[0].startswith("Datos fila")]
    res.chequeo["1. La hoja de vida trae los 20 campos (y los 11 de control) sin vacíos ni «ND»"] = "OK" if not vacios else f"NO CUMPLE ({len(vacios)} campo(s))"
    res.chequeo["2. Correspondencia uno a uno entre código, ficha y archivo de datos"] = "OK" if not [e for e in res.errores if "Código" in e[0] or "Código indicador" in e[1]] else "NO CUMPLE"
    res.chequeo["3. Las cifras coinciden con la base de origen"] = "REVISIÓN HUMANA (ver muestra abajo)"
    res.chequeo["4. La serie y los desgloses suman lo mismo, periodo por periodo"] = ("OK" if errores_suma == 0 else f"NO CUMPLE ({errores_suma})") if ficha["regla_suma"] == "Sí" else "NO APLICA (tasa, promedio o índice)"
    mun_err = [e for e in datos_err if "municipio" in e[1].lower() or "Código DANE" in e[1] or "Provincia" in e[1] or e[1].startswith("El código")]
    res.chequeo["5. Municipios con código DANE válido y provincias reconocidas"] = "OK" if not mun_err else f"NO CUMPLE ({len(mun_err)} fila(s))"
    per_err = [e for e in datos_err if "Año" in e[1] or "Periodo" in e[1]]
    res.chequeo["6. Cada fila declara su año y periodo"] = "OK" if not per_err else f"NO CUMPLE ({len(per_err)} fila(s))"
    res.chequeo["7. Enlace público de la fuente o número del oficio"] = "OK" if not [e for e in res.errores if e[0] in ("Ficha · Enlace de la fuente (URL u oficio)", "Ficha · Oficio remisorio o enlace de descarga")] else "NO CUMPLE"
    res.chequeo["8. Disponibilidad coherente con el estado del dato"] = "OK" if disp_ok else "REVISAR"
    res.chequeo["9. Sin datos personales ni microdatos identificables"] = "OK" if not personales else f"NO CUMPLE ({personales})"
    res.chequeo["10. Sin vínculos externos ni hojas ocultas con datos"] = "OK" if not externos and not ocultas else "REVISAR"
    res.chequeo["11. El código del indicador no cambió"] = "OK" if not codigo_cambio else "NO CUMPLE"
    res.chequeo["12. Cada periodo trae la fila de Boyacá y la nacional (estándar de la plantilla)"] = "OK" if not sin_boy and not sin_nal else f"NO CUMPLE ({len(sin_boy) + len(sin_nal)})"
    return periodos


def clave_palabras(s):
    vacias = {"de", "del", "la", "las", "el", "los", "y", "en", "por", "a", "con", "resultados"}
    return [w for w in re.split(r"[^a-z0-9]+", sin_tildes((s or "").lower())) if w and w not in vacias]


def leer_jsonl(ruta: Path):
    if not ruta.exists():
        return []
    out = []
    for ln in ruta.read_text(encoding="utf-8").splitlines():
        ln = ln.strip()
        if ln:
            try:
                out.append(json.loads(ln))
            except json.JSONDecodeError:
                pass
    return out


# ---------------------------------------------------------------------------
# 3. Análisis (todas las cifras derivadas se calculan aquí, nunca a mano ni en la IA)
# ---------------------------------------------------------------------------


def analizar(ficha, filas, periodos):
    def tot(nivel, a, p):
        return next((d for d in filas if d["nivel"] == nivel and d["anio"] == a and d["periodo"] == p and not d["d1"]), None)

    serie = []
    for a, p in periodos:
        b, n = tot("Departamento", a, p), tot("Nacional", a, p)
        serie.append({"anio": a, "periodo": p, "etiqueta": etiqueta_periodo(a, p), "corta": etiqueta_periodo(a, p, False),
                      "boyaca": b["valor"] if b else None, "estado": b["estado"] if b else None,
                      "nacional": n["valor"] if n else None, "estado_nal": n["estado"] if n else None})
    medida = ficha["medida_comparacion"]
    for s in serie:
        s["comparacion"] = comparar(s["boyaca"], s["nacional"], medida)
    con_dato = [s for s in serie if s["boyaca"] is not None]
    ultimo = con_dato[-1] if con_dato else None
    previo = con_dato[-2] if len(con_dato) > 1 else None
    # Tendencia: pendiente de mínimos cuadrados sobre la serie de Boyacá, relativa a la media.
    tendencia = None
    if len(con_dato) >= 3:
        ys = [s["boyaca"] for s in con_dato]
        xs = list(range(len(ys)))
        mx, my = statistics.mean(xs), statistics.mean(ys)
        den = sum((x - mx) ** 2 for x in xs)
        pend = sum((x - mx) * (y - my) for x, y in zip(xs, ys)) / den if den else 0
        rel = pend / abs(my) * 100 if my else 0
        direccion = "estable" if abs(rel) < 2 else ("al alza" if rel > 0 else "a la baja")
        tendencia = {"direccion": direccion, "cambio_medio_pct": rel, "minimo": min(ys), "maximo": max(ys),
                     "desde": con_dato[0]["etiqueta"], "hasta": con_dato[-1]["etiqueta"], "n": len(ys),
                     "var_total_pct": pct(ys[-1], ys[0])}
    variacion = None
    if ultimo and previo:
        variacion = {"abs": ultimo["boyaca"] - previo["boyaca"], "pct": pct(ultimo["boyaca"], previo["boyaca"]), "contra": previo["etiqueta"]}
    # Desagregaciones de Boyacá en el último periodo
    desag = OrderedDict()
    mun, prov = [], []
    ultimo_comp = next((s for s in reversed(serie) if s["comparacion"]), None)
    # Periodo de referencia: el último con dato de Boyacá o, si Boyacá está pendiente, el último con cualquier cifra.
    ref = ultimo or next((s for s in reversed(serie) if any(d["valor"] is not None and d["anio"] == s["anio"] and d["periodo"] == s["periodo"] for d in filas)), None)
    if ref:
        a, p = ref["anio"], ref["periodo"]
        for d in filas:
            if d["anio"] == a and d["periodo"] == p and d["valor"] is not None:
                if d["nivel"] == "Departamento" and d["d1"] and not d["d2"]:
                    desag.setdefault(d["d1"], []).append((d["v1"], d["valor"], d["estado"]))
                elif d["nivel"] == "Municipio" and not d["d1"]:
                    mun.append(d)
                elif d["nivel"] == "Provincia" and not d["d1"]:
                    prov.append(d)
    mun.sort(key=lambda d: -d["valor"])
    prov.sort(key=lambda d: -d["valor"])
    # Serie por municipio (para las fichas del asistente)
    por_mun = defaultdict(list)
    for d in filas:
        if d["nivel"] == "Municipio" and not d["d1"] and d["valor"] is not None:
            por_mun[d["dane"]].append(d)
    for k in por_mun:
        por_mun[k].sort(key=lambda d: orden_periodo(d["anio"], d["periodo"]))
    pendientes_nal = [s["etiqueta"] for s in serie if s["nacional"] is None]
    alerta = None
    if variacion and variacion["pct"] is not None and ficha["sentido"] != "Neutro":
        mejora = (variacion["abs"] > 0) == (ficha["sentido"] == "Es mejor que suba")
        if abs(variacion["pct"]) >= 10:
            alerta = ("mejora" if mejora else "alerta", variacion["pct"])
    return {"serie": serie, "ultimo": ultimo, "ref": ref, "previo": previo, "variacion": variacion, "tendencia": tendencia,
            "desag": desag, "municipios": mun, "provincias": prov, "por_mun": por_mun, "pendientes_nal": pendientes_nal,
            "ultimo_comp": ultimo_comp, "alerta": alerta}


def comparar(b, n, medida):
    if b is None or n is None or medida.startswith("No aplica"):
        return None
    if medida.startswith("Participación"):
        return {"tipo": "participacion", "valor": b / n * 100 if n else None,
                "texto": f"Boyacá aporta el {fnum(b / n * 100, 2)} % del total nacional" if n else None}
    if medida.startswith("Diferencia"):
        dif = b - n
        return {"tipo": "diferencia", "valor": dif,
                "texto": f"Boyacá está {fnum(abs(dif), 2)} puntos {'por encima' if dif > 0 else 'por debajo'} del promedio nacional" if dif else "Boyacá iguala el valor nacional"}
    if medida.startswith("Razón"):
        return {"tipo": "razon", "valor": b / n if n else None, "texto": f"el valor de Boyacá equivale a {fnum(b / n, 2)} veces el nacional" if n else None}
    return None


def resumen_natural(ficha, an) -> str:
    u = ficha["unit"]
    t = ficha["title"]
    ul = an["ultimo"]
    if not ul:
        ref = an["ref"]
        if not ref:
            return f"Para «{t}» todavía no hay cifras: el dato está pendiente en la fuente."
        txt = (f"Para «{t}» no hay todavía una cifra departamental de Boyacá ni nacional: están pendientes en la fuente "
               f"(corte {fecha_larga(ficha['fecha_corte'])}).")
        m = an["municipios"]
        if m:
            txt += (f" En {ref['etiqueta']} hay {len(m)} municipios con dato, entre {fvalor(m[-1]['valor'], u)} ({m[-1]['territorio']}) "
                    f"y {fvalor(m[0]['valor'], u)} ({m[0]['territorio']}). Los más altos: "
                    + ", ".join(f"{d['territorio']} ({fvalor(d['valor'], u)})" for d in m[:3])
                    + "; los más bajos: " + ", ".join(f"{d['territorio']} ({fvalor(d['valor'], u)})" for d in m[-3:]) + ".")
            if ficha["regla_suma"] == "No":
                txt += " El promedio de Boyacá no se obtiene promediando estos valores municipales."
        return txt
    partes = [f"En {ul['etiqueta']}, «{t}» en Boyacá fue de {fvalor(ul['boyaca'], u)} (dato {ul['estado'].lower()}, corte {fecha_larga(ficha['fecha_corte'])})."]
    v = an["variacion"]
    if v and v["pct"] is not None:
        if abs(v["abs"]) < 1e-9:
            partes.append(f"Es el mismo valor de {v['contra']}.")
        else:
            partes.append(f"Frente a {v['contra']} {'subió' if v['abs'] > 0 else 'bajó'} {fvalor(abs(v['abs']), u)} ({'+' if v['pct'] > 0 else '−'}{fnum(abs(v['pct']), 1)} %).")
    if ul["comparacion"]:
        partes.append(f"Comparado con el país, {ul['comparacion']['texto']} ({fvalor(ul['boyaca'], u)} frente a {fvalor(ul['nacional'], u)}).")
    elif ficha["medida_comparacion"].startswith("No aplica"):
        partes.append("No hay un dato nacional comparable para este indicador.")
    else:
        uc = an["ultimo_comp"]
        partes.append("El dato nacional de ese periodo está pendiente en la fuente"
                      + (f"; en {uc['etiqueta']}, {uc['comparacion']['texto']}." if uc else "."))
    td = an["tendencia"]
    if td:
        if td["direccion"] == "estable":
            partes.append(f"Entre {td['desde']} y {td['hasta']} la serie se mantiene estable, entre {fvalor(td['minimo'], u)} y {fvalor(td['maximo'], u)}.")
        else:
            partes.append(f"Entre {td['desde']} y {td['hasta']} la tendencia va {td['direccion']} (en promedio {fnum(abs(td['cambio_medio_pct']), 1)} % por periodo).")
    for nombre, cats in list(an["desag"].items())[:2]:
        cats = sorted(cats, key=lambda c: -c[1])
        partes.append(f"Por {nombre.lower()}: " + "; ".join(f"{c[0]} {fvalor(c[1], u)}" for c in cats[:6]) + ".")
    if an["municipios"]:
        top = an["municipios"][:3]
        partes.append(f"Los municipios con el valor más alto son " + ", ".join(f"{d['territorio']} ({fvalor(d['valor'], u)})" for d in top) + ".")
    if an["alerta"]:
        tipo, p = an["alerta"]
        partes.append(("Es una mejora" if tipo == "mejora" else "Es una señal de alerta") + f": el cambio de {fnum(abs(p), 1)} % va en el sentido {'deseado' if tipo == 'mejora' else 'contrario al deseado'}.")
    return " ".join(partes)


# ---------------------------------------------------------------------------
# 4. Salidas
# ---------------------------------------------------------------------------


def proximas_fechas(ficha):
    meses = MESES_PERIODICIDAD.get(ficha["periodicity"], 12)
    base = ficha["fecha_entrega"] or dt.date.today()
    vence = sumar_meses(base, meses)
    return vence, vence + dt.timedelta(days=DIAS_GRACIA)


def escribir_md(ficha, filas, an, archivo: Path, sha: str, fecha_carga: dt.date) -> Path:
    obs = OBSERVATORIOS[ficha["obs"]]
    destino = DOCS / obs["carpeta"] / f"{ficha['id']}.md"
    destino.parent.mkdir(parents=True, exist_ok=True)
    u = ficha["unit"]
    vence, desact = proximas_fechas(ficha)
    L = [f"# {ficha['title']}", "",
         f"**Observatorio:** {obs['nombre']} · **Código:** {ficha['id']} · **Tipo de acceso:** {ficha['tipo_acceso']} · "
         f"**Estado:** {ficha['availability_status']}", "",
         "> Indicador de carga manual. Esta ficha la genera `scripts/indicador_manual.py` a partir de la plantilla "
         "entregada por la entidad; no se edita a mano (se sobrescribe en la próxima carga).", "",
         "## Resumen del último periodo", "", resumen_natural(ficha, an), ""]
    L += ["## Último dato", "", "| | Valor | Estado |", "|---|---|---|"]
    ul = an["ultimo"]
    if ul:
        L.append(f"| Boyacá · {ul['etiqueta']} | {fvalor(ul['boyaca'], u)} | {ul['estado']} |")
        sin_nal = "No aplica" if ficha["medida_comparacion"].startswith("No aplica") else "Pendiente"
        L.append(f"| Colombia · {ul['etiqueta']} | {fvalor(ul['nacional'], u) if ul['nacional'] is not None else sin_nal} | {ul['estado_nal'] if ul['nacional'] is not None else sin_nal} |")
        if ul["comparacion"]:
            L.append(f"| Comparación ({ficha['medida_comparacion']}) | {ul['comparacion']['texto']} | calculado |")
    L += ["", "## Boyacá frente al nivel nacional", "",
          f"Medida: **{ficha['medida_comparacion']}**. Fuente del valor nacional: {ficha['fuente_nacional'].rstrip('.')}.", "",
          "| Periodo | Boyacá | Colombia | Comparación |", "|---|---|---|---|"]
    for s in an["serie"][-8:]:
        L.append(f"| {s['etiqueta']} | {fvalor(s['boyaca'], u) if s['boyaca'] is not None else 'Pendiente'} | "
                 f"{fvalor(s['nacional'], u) if s['nacional'] is not None else 'Pendiente'} | "
                 f"{s['comparacion']['texto'] if s['comparacion'] else '—'} |")
    if an["pendientes_nal"] and not ficha["medida_comparacion"].startswith("No aplica"):
        L += ["", f"Valor nacional pendiente en: {', '.join(an['pendientes_nal'])}. No se estima: se completa cuando la fuente lo publique."]
    L += ["", "## Tendencia", ""]
    td = an["tendencia"]
    if td:
        L.append(f"Serie de Boyacá {td['desde']}–{td['hasta']} ({td['n']} periodos): **{td['direccion']}**. "
                 f"Mínimo {fvalor(td['minimo'], u)}, máximo {fvalor(td['maximo'], u)}; variación entre el primer y el último periodo: "
                 f"{('+' if (td['var_total_pct'] or 0) > 0 else '') + fnum(td['var_total_pct'], 1) + ' %' if td['var_total_pct'] is not None else '—'}.")
    else:
        L.append("Hay menos de tres periodos con dato: todavía no se puede hablar de tendencia.")
    L += ["", "| Periodo | Boyacá | Variación frente al anterior |", "|---|---|---|"]
    prev = None
    for s in an["serie"]:
        var = "—"
        if prev is not None and s["boyaca"] is not None:
            p = pct(s["boyaca"], prev)
            var = f"{'+' if (p or 0) > 0 else ''}{fnum(p, 1)} %" if p is not None else "—"
        L.append(f"| {s['etiqueta']} | {fvalor(s['boyaca'], u) if s['boyaca'] is not None else 'Pendiente'} | {var} |")
        if s["boyaca"] is not None:
            prev = s["boyaca"]
    ref = an["ref"]
    if an["desag"]:
        L += ["", f"## Desagregación de Boyacá en {ref['etiqueta']}", ""]
        for nombre, cats in an["desag"].items():
            L += [f"**{nombre}**", "", f"| {nombre} | Valor |", "|---|---|"]
            L += [f"| {c[0]} | {fvalor(c[1], u)} |" for c in sorted(cats, key=lambda c: -c[1])]
            L.append("")
    if an["municipios"]:
        m = an["municipios"]
        L += ["", f"## Municipios en {ref['etiqueta']}", "",
              f"{len(m)} municipios con dato. Los diez más altos:", "", "| Municipio | Provincia | Valor |", "|---|---|---|"]
        L += [f"| {d['territorio']} | {d['provincia']} | {fvalor(d['valor'], u)} |" for d in m[:10]]
        if len(m) > 10:
            L += ["", f"Los más bajos: " + ", ".join(f"{d['territorio']} ({fvalor(d['valor'], u)})" for d in m[-3:]) + "."]
    if an["provincias"]:
        L += ["", f"## Provincias en {ref['etiqueta']}", "", "| Provincia | Valor |", "|---|---|"]
        L += [f"| {d['territorio']} | {fvalor(d['valor'], u)} |" for d in an["provincias"]]
    L += ["", "## Hoja de vida", "", "| # | Campo | Valor |", "|---|---|---|"]
    for i, (k, etiqueta, *_) in enumerate(HOJA_VIDA, 1):
        L.append(f"| {i} | {etiqueta} | {ficha[k].replace('|', '/') if ficha[k] else '—'} |")
    L += ["", "## Fuente y fechas de actualización", "", "| | |", "|---|---|",
          f"| Fuente | {ficha['source']} |",
          f"| Enlace u oficio | {ficha['source_link']} |",
          f"| Soporte de esta entrega | {ficha['soporte']} |",
          f"| Entidad sectorial que entrega | {ficha['entidad_sectorial']} |",
          f"| Dueño del dato | {ficha['dueno_dato']} |",
          f"| Fecha de corte | {fecha_larga(ficha['fecha_corte'])} |",
          f"| Fecha de entrega | {fecha_larga(ficha['fecha_entrega'])} |",
          f"| Fecha de carga en el portal | {fecha_larga(fecha_carga)} |",
          f"| Periodicidad | {ficha['periodicity']} |",
          f"| Próxima entrega esperada | {fecha_larga(vence)} (se marca «desactualizado» desde el {fecha_larga(desact)}) |",
          f"| Archivo entregado | `{archivo.name}` · SHA-256 `{sha[:16]}…` |", ""]
    L += ["## Salidas de esta carga", "",
          f"- Conjunto para el tablero: `database/seeds/manuales/{ficha['id']}.xlsx` (CMS › Tableros de datos › {obs['nombre']} › "
          "Nuevo conjunto › Excel, o «Reemplazar datos con un archivo» si ya existe).",
          f"- Conocimiento del asistente: `website/data/conocimiento/indicadores_manuales.jsonl` (lo sirve `api/v1/conocimiento.php?tipo=indicadores`).",
          f"- Registro de la carga: `website/data/indicadores_manuales/registro_cargas.jsonl`.", f"- En el portal: {URL_PORTAL}/indicador.php?id={ficha['id']}", "",
          "## Reglas para el asistente de IA", "", REGLA_IA, "",
          "- Las cifras, variaciones, comparaciones y tendencias de esta ficha las calculó el código; el asistente las repite, no las recalcula.",
          "- La lectura «¿Qué dice este dato?» que redacte el asistente es un borrador: la revisa y aprueba una persona del observatorio antes de publicarse.", "",
          "---", f"Ficha generada el {fecha_larga(fecha_carga)} por `scripts/indicador_manual.py` desde `{archivo.name}` "
          f"({len(filas)} filas, {len(an['serie'])} periodos)."]
    destino.write_text("\n".join(L) + "\n", encoding="utf-8")
    return destino


def escribir_dataset(ficha, filas) -> Path:
    SEEDS.mkdir(parents=True, exist_ok=True)
    destino = SEEDS / f"{ficha['id']}.xlsx"
    nombres1 = sorted({d["d1"] for d in filas if d["d1"]})
    nombres2 = sorted({d["d2"] for d in filas if d["d2"]})
    col1 = nombres1[0] if len(nombres1) == 1 else "Desagregación"
    col2 = nombres2[0] if len(nombres2) == 1 else "Desagregación 2"
    con_valor = [d for d in filas if d["valor"] is not None]
    usar_num = any(d["num"] is not None for d in con_valor)
    usar_den = any(d["den"] is not None for d in con_valor)
    usar_nota = any(d["nota"] for d in con_valor)
    enc = ["Código indicador", "Indicador", "Año", "Periodo", "Fecha", "Nivel", "Código DANE", "Territorio", "Provincia"]
    if nombres1:
        enc += ([col1] if len(nombres1) == 1 else ["Desagregación", "Categoría"])
    if nombres2:
        enc += ([col2] if len(nombres2) == 1 else ["Desagregación 2", "Categoría 2"])
    enc += ["Valor", "Unidad"] + (["Numerador"] if usar_num else []) + (["Denominador"] if usar_den else [])
    enc += ["Estado del dato", "Fecha de corte", "Fuente"] + (["Nota"] if usar_nota else [])
    wb = openpyxl.Workbook()
    ws = wb.active
    ws.title = f"Indicador {ficha['id']}"
    ws.append(enc)
    for d in sorted(con_valor, key=lambda d: (orden_periodo(d["anio"], d["periodo"]), ["Nacional", "Departamento", "Provincia", "Municipio"].index(d["nivel"]), d["dane"], d["territorio"], d["d1"], d["v1"])):
        fila = [ficha["id"], ficha["title"], d["anio"], d["periodo"], fin_periodo(d["anio"], d["periodo"]), d["nivel"], d["dane"], d["territorio"], d["provincia"]]
        if nombres1:
            fila += ([d["v1"] or "Total"] if len(nombres1) == 1 else [d["d1"] or "Total", d["v1"] or "Total"])
        if nombres2:
            fila += ([d["v2"] or "Total"] if len(nombres2) == 1 else [d["d2"] or "Total", d["v2"] or "Total"])
        fila += [d["valor"], d["unidad"]] + ([d["num"]] if usar_num else []) + ([d["den"]] if usar_den else [])
        fila += [d["estado"], ficha["fecha_corte"].isoformat() if ficha["fecha_corte"] else "", ficha["source"]] + ([d["nota"]] if usar_nota else [])
        ws.append(fila)
    for i, h in enumerate(enc, 1):
        ws.cell(1, i).font = Font(bold=True)
        ws.column_dimensions[get_column_letter(i)].width = max(10, min(40, len(h) + 4))
    ws.freeze_panes = "A2"
    wb.save(destino)
    return destino


def fichas_conocimiento(ficha, an) -> list[dict]:
    obs = OBSERVATORIOS[ficha["obs"]]
    u, t, cod = ficha["unit"], ficha["title"], ficha["id"]
    corte = ficha["fecha_corte"]
    fuente = f"{ficha['source']} · corte {fecha_larga(corte)}"
    pre = f"{t} en Boyacá (indicador {cod}, {fuente}): "
    url = f"{URL_PORTAL}/indicador.php?id={cod}"
    anio_ult = an["ultimo"]["anio"] if an["ultimo"] else (corte.year if corte else None)
    cards = []

    def agregar(sufijo, sector, txt, valor=None, anio=None):
        cards.append({"id": f"im-{cod}-{sufijo}", "tipo": "indicador_manual", "codigo": cod, "dimension": obs["dimension"],
                      "observatorio": obs["nombre"], "actividad": t, "sector": sector, "texto": txt, "valor": valor,
                      "anio": anio or anio_ult, "fuente": fuente, "corte": corte.isoformat() if corte else None,
                      "url": url, "regla": REGLA_IA})

    agregar("resumen", "Último periodo", pre + resumen_natural(ficha, an), an["ultimo"]["boyaca"] if an["ultimo"] else None)
    agregar("ficha", "Qué mide", pre + f"qué mide: {ficha['definition'].rstrip('.')}. Cálculo: {ficha['calculation_formula'].rstrip('.')}. "
            f"Unidad: {u}. Periodicidad: {ficha['periodicity'].lower()}. Entidad que entrega el dato: {ficha['entidad_sectorial']}. "
            f"Observaciones: {ficha['observations'].rstrip('.')}.")
    serie = [s for s in an["serie"] if s["boyaca"] is not None]
    if serie:
        agregar("serie", "Serie de Boyacá", pre + "serie de Boyacá: " + "; ".join(
            f"{s['etiqueta']}: {fvalor(s['boyaca'], u)}{' (provisional)' if s['estado'] == 'Provisional' else ''}" for s in serie) + "."
            + (f" Tendencia {an['tendencia']['direccion']}." if an["tendencia"] else ""))
    comp = [s for s in an["serie"] if s["comparacion"]]
    if ficha["medida_comparacion"].startswith("No aplica"):
        agregar("nacional", "Comparación con Colombia", pre + "no existe un dato nacional comparable para este indicador; si preguntan por Colombia, el observatorio no tiene ese dato.")
    else:
        txt = pre + "comparación con Colombia: " + ("; ".join(
            f"{s['etiqueta']}: Boyacá {fvalor(s['boyaca'], u)} y Colombia {fvalor(s['nacional'], u)}, {s['comparacion']['texto']}" for s in comp) + "." if comp else "sin datos nacionales cargados.")
        if an["pendientes_nal"]:
            txt += f" El valor nacional está pendiente para {', '.join(an['pendientes_nal'])}: el observatorio no tiene ese dato."
        agregar("nacional", "Comparación con Colombia", txt)
    for nombre, cats in an["desag"].items():
        agregar(f"desag-{clave(nombre)}", f"Por {nombre.lower()}", pre + f"en {an['ref']['etiqueta']}, por {nombre.lower()}: "
                + "; ".join(f"{c[0]}: {fvalor(c[1], u)}" for c in sorted(cats, key=lambda c: -c[1])) + ".")
    if an["municipios"]:
        m = an["municipios"]
        agregar("municipios", "Municipios", pre + f"en {an['ref']['etiqueta']} hay {len(m)} municipios con dato. Los más altos: "
                + ", ".join(f"{d['territorio']} ({fvalor(d['valor'], u)})" for d in m[:8]) + ".")
    for dane, regs in sorted(an["por_mun"].items()):
        nombre = MUNICIPIOS[dane]["nombre"]
        agregar(f"mun-{dane}", "Por municipio", pre + f"en el municipio de {nombre} (provincia {MUNICIPIOS[dane]['provincia']}): "
                + "; ".join(f"{etiqueta_periodo(d['anio'], d['periodo'])}: {fvalor(d['valor'], u)}" for d in regs) + ".",
                regs[-1]["valor"], regs[-1]["anio"])
    return cards


def escribir_conocimiento(ficha, cards) -> Path:
    CONOCIMIENTO.parent.mkdir(parents=True, exist_ok=True)
    otras = [c for c in leer_jsonl(CONOCIMIENTO) if c.get("codigo") != ficha["id"]]
    todas = sorted(otras + cards, key=lambda c: (c["codigo"], c["id"]))
    CONOCIMIENTO.write_text("".join(json.dumps(c, ensure_ascii=False) + "\n" for c in todas), encoding="utf-8")
    return CONOCIMIENTO


def registrar(entrada: dict):
    REGISTRO_DIR.mkdir(parents=True, exist_ok=True)
    with REGISTRO.open("a", encoding="utf-8") as fh:
        fh.write(json.dumps(entrada, ensure_ascii=False) + "\n")
    # estado.json: la última carga aceptada de cada indicador (lo lee el tablero de sincronización).
    estado = {}
    for e in leer_jsonl(REGISTRO):
        previo = estado.get(e["codigo"])
        if e.get("estado") == "CARGADO" or not previo or previo.get("estado") != "CARGADO":
            estado[e["codigo"]] = e
        else:  # rechazo posterior a una carga aceptada: se conserva la carga y se anota el intento
            previo["ultimo_rechazo"] = {"fecha": e["fecha_carga"], "archivo": e["archivo"], "errores": e["errores"], "informe": e["informe"]}
    ESTADO.write_text(json.dumps({"generado": dt.datetime.now().isoformat(timespec="seconds"),
                                  "regla_desactualizado": f"hoy > próxima entrega + {DIAS_GRACIA} días",
                                  "indicadores": dict(sorted(estado.items()))}, ensure_ascii=False, indent=1), encoding="utf-8")


def informe(res: Resultado, ficha, filas, periodos, archivo: Path, cuando: dt.datetime) -> str:
    ok = not res.errores
    L = [f"# Validación · indicador {ficha.get('id') or '¿?'} · {ficha.get('title') or ''}", "",
         f"Archivo: `{archivo.name}` · validado el {cuando:%d/%m/%Y %H:%M} con `scripts/indicador_manual.py`", "",
         f"**Resultado: {'APROBADO' if ok else 'RECHAZADO'}** · {len(res.errores)} error(es) · {len(res.avisos)} advertencia(s) · {len(res.pendientes)} dato(s) pendiente(s)", ""]
    L += ["## Lista de chequeo de recibo", "", "| Criterio | Resultado |", "|---|---|"]
    L += [f"| {k} | {v} |" for k, v in res.chequeo.items()]
    if res.errores:
        L += ["", "## Errores (hay que corregirlos y volver a enviar)", "", "| Dónde | Qué pasa |", "|---|---|"]
        L += [f"| {d} | {m} |" for d, m in res.errores[:300]]
        if len(res.errores) > 300:
            L.append(f"| … | {len(res.errores) - 300} errores más |")
    if res.avisos:
        L += ["", "## Advertencias (no impiden la carga)", "", "| Dónde | Qué pasa |", "|---|---|"]
        L += [f"| {d} | {m} |" for d, m in res.avisos[:100]]
    if res.pendientes:
        L += ["", "## Datos pendientes en la fuente", ""] + [f"- {p}" for p in res.pendientes]
    if res.correcciones:
        L += ["", "## Correcciones automáticas", ""] + [f"- {k}: {v}" for k, v in res.correcciones.items()]
    if filas:
        niveles = Counter(d["nivel"] for d in filas)
        L += ["", "## Lo que se leyó", "",
              f"- {len(filas)} filas · periodos {etiqueta_periodo(*periodos[0], False) if periodos else '—'} a {etiqueta_periodo(*periodos[-1], False) if periodos else '—'} ({len(periodos)})",
              "- Por nivel: " + ", ".join(f"{k} {v}" for k, v in niveles.items() if k),
              f"- Desagregaciones: {', '.join(sorted({d['d1'] for d in filas if d['d1']} | {d['d2'] for d in filas if d['d2']})) or 'ninguna'}"]
        muestra = [d for d in filas if d["valor"] is not None]
        if muestra:
            idx = sorted({0, len(muestra) // 2, len(muestra) - 1})
            L += ["", "**Muestra para verificar contra la fuente (criterio 3):**", "", "| Fila | Periodo | Territorio | Categoría | Valor |", "|---|---|---|---|---|"]
            L += [f"| {muestra[i]['fila']} | {etiqueta_periodo(muestra[i]['anio'], muestra[i]['periodo'], False)} | {muestra[i]['territorio']} | {muestra[i]['v1'] or 'Total'} | {fnum(muestra[i]['valor'])} |" for i in idx]
    return "\n".join(L) + "\n"


# ---------------------------------------------------------------------------
# main
# ---------------------------------------------------------------------------


def procesar(archivo: Path, solo_validar=False, fecha_carga: dt.date | None = None) -> int:
    cuando = dt.datetime.now()
    fecha_carga = fecha_carga or cuando.date()
    res = Resultado()
    try:
        crudo, registros, ocultas, externos = leer_libro(archivo, res)
    except Exception as e:  # noqa: BLE001
        print(f"No se pudo leer {archivo}: {e}")
        return 2
    ficha = normalizar_ficha(crudo, res)
    filas = normalizar_filas(registros, ficha, res)
    periodos = validar(ficha, filas, ocultas, externos, archivo, res)
    rep = informe(res, ficha, filas, periodos, archivo, cuando)
    REPORTES.mkdir(parents=True, exist_ok=True)
    ruta_rep = REPORTES / f"validacion_{archivo.stem}.md"
    ruta_rep.write_text(rep, encoding="utf-8")
    print(rep)
    print(f"Informe: {ruta_rep.relative_to(RAIZ)}")
    sha = hashlib.sha256(archivo.read_bytes()).hexdigest()
    ok = not res.errores
    if solo_validar:
        return 0 if ok else 1
    entrada = {"codigo": ficha["id"], "titulo": ficha["title"], "observatorio": OBSERVATORIOS.get(ficha["obs"], {}).get("nombre"),
               "tipo_acceso": ficha["tipo"], "entidad": ficha["entidad_sectorial"], "periodicidad": ficha["periodicity"],
               "archivo": archivo.name, "sha256": sha, "fecha_carga": cuando.isoformat(timespec="seconds"),
               "fecha_corte": ficha["fecha_corte"].isoformat() if ficha["fecha_corte"] else None,
               "fecha_entrega": ficha["fecha_entrega"].isoformat() if ficha["fecha_entrega"] else None,
               "estado": "CARGADO" if ok else "RECHAZADO", "errores": len(res.errores), "advertencias": len(res.avisos),
               "pendientes": res.pendientes, "informe": str(ruta_rep.relative_to(RAIZ)).replace("\\", "/")}
    if not ok:
        registrar(entrada)
        print(f"\nRECHAZADO: {len(res.errores)} error(es). No se generó nada; devuelva el informe a la entidad.")
        return 1
    an = analizar(ficha, filas, periodos)
    vence, desact = proximas_fechas(ficha)
    md = escribir_md(ficha, filas, an, archivo, sha, fecha_carga)
    ds = escribir_dataset(ficha, filas)
    cards = fichas_conocimiento(ficha, an)
    kb = escribir_conocimiento(ficha, cards)
    ul = an["ultimo"]
    entrada.update({"ultimo_periodo": (ul or an["ref"] or {}).get("corta"), "ultimo_valor_boyaca": ul["boyaca"] if ul else None,
                    "proxima_entrega": vence.isoformat(), "desactualizado_desde": desact.isoformat(),
                    "salidas": {"md": str(md.relative_to(RAIZ)).replace("\\", "/"), "dataset": str(ds.relative_to(RAIZ)).replace("\\", "/"),
                                "conocimiento": str(kb.relative_to(RAIZ)).replace("\\", "/"), "fichas_conocimiento": len(cards)}})
    registrar(entrada)
    print("\nCARGADO. Salidas:")
    for k, v in entrada["salidas"].items():
        print(f"  {k}: {v}")
    print(f"  registro: {REGISTRO.relative_to(RAIZ)} · próxima entrega {vence:%d/%m/%Y}")
    return 0


def main():
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("archivo", nargs="?", help="plantilla diligenciada (.xlsx)")
    ap.add_argument("--plantilla", action="store_true", help="regenera la plantilla vacía")
    ap.add_argument("--solo-validar", action="store_true", help="solo valida; no genera salidas ni registra")
    a = ap.parse_args()
    if a.plantilla:
        print("Plantilla:", construir_plantilla().relative_to(RAIZ))
        return 0
    if not a.archivo:
        ap.print_help()
        return 2
    return procesar(Path(a.archivo).resolve(), a.solo_validar)


if __name__ == "__main__":
    sys.exit(main())
