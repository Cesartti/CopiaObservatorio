"""Presentación para el Secretario de Planeación: del Power BI a los tableros propios,
indicadores alimentados por API, mapas en vivo con histórico y la ruta con IA.

Usa capturas reales en reportes/compromisos_dic2026/presentacion_secretario/ y
reportes/compromisos_dic2026/demo_indicador_api/.
Salida: reportes/compromisos_dic2026/Presentacion_Secretario_datos_API_IA.pptx
"""
import json
from pathlib import Path
from PIL import Image
from pptx import Presentation
from pptx.util import Cm, Pt
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import PP_ALIGN, MSO_ANCHOR

RAIZ = Path(__file__).resolve().parent.parent
BASE = RAIZ / "reportes" / "compromisos_dic2026"
CAP = BASE / "presentacion_secretario"
DEMO = BASE / "demo_indicador_api"
LOGOS = RAIZ / "website" / "assets"
OUT = BASE / "Presentacion_Secretario_datos_API_IA.pptx"
TMP = CAP / "_recortes"
TMP.mkdir(exist_ok=True)

AZUL, AZUL2, CLARO = RGBColor(0x0E, 0x3D, 0x7E), RGBColor(0x17, 0x57, 0xAC), RGBColor(0xE8, 0xF0, 0xFB)
VERDE, GRIS, BLANCO = RGBColor(0x1F, 0x8A, 0x4C), RGBColor(0x45, 0x4B, 0x56), RGBColor(0xFF, 0xFF, 0xFF)
ROJO, NARANJA, MORADO = RGBColor(0xE0, 0x32, 0x2B), RGBColor(0xE0, 0x7B, 0x1A), RGBColor(0x6B, 0x3F, 0xA0)

prs = Presentation()
prs.slide_width, prs.slide_height = Cm(33.867), Cm(19.05)
W, H = prs.slide_width, prs.slide_height
VACIA = prs.slide_layouts[6]
t = json.load(open(DEMO / "tiempos.json", encoding="utf-8"))


def texto(sl, x, y, w, h, t_, tam=16, bold=False, color=GRIS, align=PP_ALIGN.LEFT, anchor=MSO_ANCHOR.TOP):
    tb = sl.shapes.add_textbox(x, y, w, h)
    tf = tb.text_frame
    tf.word_wrap = True
    tf.vertical_anchor = anchor
    for i, l in enumerate(t_ if isinstance(t_, list) else [t_]):
        p = tf.paragraphs[0] if i == 0 else tf.add_paragraph()
        p.alignment = align
        p.space_after = Pt(5)
        r = p.add_run()
        r.text = l
        r.font.size, r.font.bold, r.font.name = Pt(tam), bold, "Arial"
        r.font.color.rgb = color
    return tb


def caja(sl, x, y, w, h, fondo, borde=None, forma=MSO_SHAPE.ROUNDED_RECTANGLE):
    s = sl.shapes.add_shape(forma, x, y, w, h)
    s.fill.solid()
    s.fill.fore_color.rgb = fondo
    if borde is None:
        s.line.fill.background()
    else:
        s.line.color.rgb = borde
        s.line.width = Pt(1.25)
    s.shadow.inherit = False
    return s


def pie(sl, franja=False):
    if franja:
        caja(sl, 0, H - Cm(1.75), W, Cm(1.75), BLANCO, forma=MSO_SHAPE.RECTANGLE)
    sl.shapes.add_picture(str(LOGOS / "svg/logos/gobboy.png"), Cm(0.8), H - Cm(1.45), height=Cm(1.2))
    sl.shapes.add_picture(str(LOGOS / "svg/logos/secplan.png"), Cm(4.3), H - Cm(1.3), height=Cm(0.9))
    sl.shapes.add_picture(str(LOGOS / "favicon/cropped-cropped-cropped-cropped-Logo-red-de-obdervatorios_Sin-fondo-1-192x192.png"), W - Cm(2), H - Cm(1.5), height=Cm(1.3))


def diapo(titulo, sub=None):
    sl = prs.slides.add_slide(VACIA)
    caja(sl, 0, 0, W, Cm(2.3), AZUL, forma=MSO_SHAPE.RECTANGLE)
    texto(sl, Cm(1.2), Cm(0.3), W - Cm(2.4), Cm(1.3), titulo, 24, True, BLANCO)
    if sub:
        texto(sl, Cm(1.2), Cm(1.4), W - Cm(2.4), Cm(0.8), sub, 12, False, RGBColor(0xC9, 0xDA, 0xF5))
    pie(sl)
    return sl


def captura(sl, ruta, x, y, max_w, max_h, recorte=None, pie_txt=None):
    ruta = Path(ruta)
    if recorte:
        im = Image.open(ruta)
        w, h = im.size
        dst = TMP / (ruta.stem + "_" + "_".join(str(int(v * 100)) for v in recorte) + ".png")
        im.crop((int(recorte[0] * w), int(recorte[1] * h), int(recorte[2] * w), int(recorte[3] * h))).save(dst)
        ruta = dst
    im = Image.open(ruta)
    r = im.width / im.height
    w, h = max_w, int(max_w / r)
    if h > max_h:
        h, w = max_h, int(max_h * r)
    caja(sl, x - Cm(0.06), y - Cm(0.06), w + Cm(0.12), h + Cm(0.12), RGBColor(0xC8, 0xCF, 0xDA), forma=MSO_SHAPE.RECTANGLE)
    sl.shapes.add_picture(str(ruta), x, y, width=w, height=h)
    if pie_txt:
        texto(sl, x, y + h + Cm(0.15), w, Cm(0.9), pie_txt, 11, True, AZUL, PP_ALIGN.CENTER)
    return w, h


def vinetas(sl, x, y, w, h, items, tam=14):
    tb = sl.shapes.add_textbox(x, y, w, h)
    tf = tb.text_frame
    tf.word_wrap = True
    for i, it in enumerate(items):
        p = tf.paragraphs[0] if i == 0 else tf.add_paragraph()
        p.space_after = Pt(7)
        if isinstance(it, tuple):
            r = p.add_run()
            r.text = "■  " + it[0] + " "
            r.font.bold, r.font.size, r.font.color.rgb, r.font.name = True, Pt(tam), AZUL, "Arial"
            r2 = p.add_run()
            r2.text = it[1]
            r2.font.size, r2.font.color.rgb, r2.font.name = Pt(tam), GRIS, "Arial"
        else:
            r = p.add_run()
            r.text = "■  " + it
            r.font.size, r.font.color.rgb, r.font.name = Pt(tam), GRIS, "Arial"


def tabla(sl, x, y, w, cab, filas, anchos, tam=10.5, alto_fila=Cm(0.95)):
    shp = sl.shapes.add_table(len(filas) + 1, len(cab), x, y, w, alto_fila * (len(filas) + 1))
    tb = shp.table
    for j, a in enumerate(anchos):
        tb.columns[j].width = Cm(a)
    for j, c in enumerate(cab):
        cel = tb.cell(0, j)
        cel.text = c
        cel.fill.solid()
        cel.fill.fore_color.rgb = AZUL
        for p in cel.text_frame.paragraphs:
            for r in p.runs:
                r.font.size, r.font.bold, r.font.color.rgb, r.font.name = Pt(tam), True, BLANCO, "Arial"
    for i, f in enumerate(filas, 1):
        for j, v in enumerate(f):
            cel = tb.cell(i, j)
            cel.text = str(v)
            cel.fill.solid()
            cel.fill.fore_color.rgb = CLARO if i % 2 else BLANCO
            for p in cel.text_frame.paragraphs:
                for r in p.runs:
                    r.font.size, r.font.name = Pt(tam), "Arial"
                    r.font.color.rgb = VERDE if (j == len(f) - 1 and str(v).startswith("Conectado")) else GRIS
                    r.font.bold = j == len(f) - 1
    return tb


# 1. Portada -------------------------------------------------------------------
sl = prs.slides.add_slide(VACIA)
caja(sl, 0, 0, W, H, AZUL, forma=MSO_SHAPE.RECTANGLE)
caja(sl, 0, Cm(12.4), W, Cm(0.25), VERDE, forma=MSO_SHAPE.RECTANGLE)
texto(sl, Cm(2), Cm(2.8), Cm(30), Cm(1.5), "RED DE OBSERVATORIOS DE BOYACÁ", 16, True, RGBColor(0x9F, 0xC3, 0xF2))
texto(sl, Cm(2), Cm(4.2), Cm(30), Cm(5), ["Del Power BI a datos vivos:", "tableros propios, APIs e IA"], 38, True, BLANCO)
texto(sl, Cm(2), Cm(9.4), Cm(30), Cm(2.5), ["Cómo pasamos a tableros propios, qué indicadores se alimentan solos por API,",
                                             "mapas en vivo con histórico y la ruta para cada indicador nuevo"], 17, False, RGBColor(0xC9, 0xDA, 0xF5))
texto(sl, Cm(2), Cm(13.2), Cm(30), Cm(2), ["Secretaría de Planeación · Dirección de Seguimiento y Planeación Territorial", "Diciembre de 2026 · observatorios.boyaca.gov.co"], 13, False, BLANCO)
pie(sl, True)

# 2. Lo que se busca -------------------------------------------------------------
sl = diapo("¿Qué se busca?", "Cuatro resultados que el Observatorio ya puede mostrar")
items = [
    ("Tableros propios", "Reemplazar Power BI por tableros del portal: sin licencias, actualizables desde el CMS y con datos descargables.", AZUL2),
    ("Datos que llegan solos", "Conectar fuentes oficiales por API (MinTIC, MinCIT, NASA, IDEAM, ANI…) para no depender de Excel manuales.", VERDE),
    ("Boyacá frente al país", "Cada indicador, mapa y dato por API muestra dónde está Boyacá frente al nivel nacional.", NARANJA),
    ("Lectura con IA", "Cada indicador con un texto «¿Qué dice este dato?», redactado con apoyo de IA y revisado por el equipo.", MORADO),
]
for i, (tt, d, col) in enumerate(items):
    x = Cm(1.3) + i * Cm(7.9)
    caja(sl, x, Cm(3.8), Cm(7.4), Cm(11.8), CLARO)
    caja(sl, x, Cm(3.8), Cm(7.4), Cm(0.4), col, forma=MSO_SHAPE.RECTANGLE)
    texto(sl, x + Cm(0.5), Cm(4.7), Cm(6.4), Cm(2), tt, 20, True, col)
    texto(sl, x + Cm(0.5), Cm(7.2), Cm(6.4), Cm(8), d, 15, False, GRIS)

# 3. La nueva estructura -----------------------------------------------------------
sl = diapo("La nueva estructura: el camino de cada indicador", "Siete pasos, de la fuente oficial a la página publicada")
pasos = [
    ("1", "Fuente oficial", "datos.gov.co, MinTIC, MinCIT, DANE, NASA, IDEAM"),
    ("2", "Ficha MD", "Hoja de vida del indicador en el repositorio (docs/indicadores)"),
    ("3", "Conexión", "Por API (se actualiza sola) o Excel del equipo"),
    ("4", "Conjunto", "Datos limpios y agregados en el CMS; sin datos personales"),
    ("5", "Página", "Gráficos, filtros y Boyacá frente al país"),
    ("6", "Lectura con IA", "«¿Qué dice este dato?», revisada por el equipo"),
    ("7", "Publicación", "Portal + datos abiertos (API pública del Observatorio)"),
]
ancho, gap = Cm(4.25), Cm(0.35)
for i, (n, tt, d) in enumerate(pasos):
    x = Cm(1.0) + i * (ancho + gap)
    col = MORADO if n == "6" else VERDE if n == "7" else AZUL2
    caja(sl, x, Cm(3.6), ancho, Cm(8.6), CLARO)
    c = caja(sl, x + ancho / 2 - Cm(0.8), Cm(4.0), Cm(1.6), Cm(1.6), col, forma=MSO_SHAPE.OVAL)
    c.text_frame.text = n
    c.text_frame.paragraphs[0].alignment = PP_ALIGN.CENTER
    c.text_frame.paragraphs[0].runs[0].font.size = Pt(20)
    c.text_frame.paragraphs[0].runs[0].font.bold = True
    c.text_frame.paragraphs[0].runs[0].font.color.rgb = BLANCO
    texto(sl, x + Cm(0.2), Cm(5.9), ancho - Cm(0.4), Cm(1.6), tt, 15, True, AZUL, PP_ALIGN.CENTER)
    texto(sl, x + Cm(0.2), Cm(7.7), ancho - Cm(0.4), Cm(4.4), d, 12, False, GRIS, PP_ALIGN.CENTER)
caja(sl, Cm(1.0), Cm(12.8), Cm(31.8), Cm(3.6), BLANCO, borde=NARANJA)
texto(sl, Cm(1.5), Cm(13.0), Cm(30.8), Cm(3.3), [
    "Regla de oro: las cifras las calcula el portal; la IA solo las explica, y nada se publica sin revisión humana.",
    "Regla de comparación: siempre Boyacá frente al nivel nacional, con la medida adecuada (tasa, promedio, participación o puesto) escrita en la nota de cada gráfico.",
], 14, False, RGBColor(0x8A, 0x4B, 0x0F), anchor=MSO_ANCHOR.MIDDLE)

# 4. Antes y después ---------------------------------------------------------------
sl = diapo("Antes y después: Power BI frente al tablero propio", "Observatorio de Ciencia, Tecnología e Innovación · base del equipo con Bogotá en lugar de Casanare")
captura(sl, CAP / "powerbi_ctei.png", Cm(0.9), Cm(3.0), Cm(15.6), Cm(9.5), pie_txt="Antes: Power BI (32 páginas, licencia por usuario)")
captura(sl, CAP / "nativo_ctei_portada.png", Cm(17.3), Cm(3.0), Cm(15.6), Cm(9.5), pie_txt="Ahora: tablero propio en el portal")
vinetas(sl, Cm(1.2), Cm(13.4), Cm(31.5), Cm(3.6), [
    ("30 páginas en 5 categorías", "cubren las 29 de contenido del Power BI, más investigadores, grupos, museos y revistas, que en el Power BI no tenían datos."),
    ("Corrige errores del Power BI:", "televisión sumaba los 3 meses del trimestre (6,98 M en lugar de 2,28 M); Última Milla sumaba años; cobertura móvil marcaba 100 % porque solo contaba cabeceras."),
], tam=13)

# 5. Boyacá frente al país (tablero) --------------------------------------------------
sl = diapo("Cada indicador muestra a Boyacá frente al país", "Tablero CTeI · tarjetas, series y puesto entre departamentos")
captura(sl, CAP / "nativo_v2_hogares_internet.png", Cm(0.9), Cm(3.0), Cm(19.5), Cm(13.6))
caja(sl, Cm(21.2), Cm(3.0), Cm(11.7), Cm(13.6), CLARO)
texto(sl, Cm(21.7), Cm(3.3), Cm(10.8), Cm(1.2), "Ejemplo: hogares con Internet, 2025", 16, True, AZUL)
vinetas(sl, Cm(21.7), Cm(4.8), Cm(10.8), Cm(11.5), [
    ("Boyacá:", "73,6 %"),
    ("Colombia:", "73,9 %"),
    ("Diferencia:", "−0,3 puntos frente al país; la zona rural de Boyacá supera a la rural nacional (+8,2 pp)."),
    ("Dónde no hay total nacional", "(velocidad, cobertura, televisión), la referencia es el resto de la región o la participación de Boyacá, y se dice en la nota."),
], tam=13)

# 6. Páginas nuevas -----------------------------------------------------------------
sl = diapo("Lo que antes no se podía ver", "Páginas que el Power BI no tenía o no podía alimentar")
captura(sl, CAP / "nativo_v2_velocidad.png", Cm(0.9), Cm(3.0), Cm(15.6), Cm(11), pie_txt="Velocidad de Internet fijo por municipio")
captura(sl, CAP / "nativo_v2_investigadores.png", Cm(17.3), Cm(3.0), Cm(15.6), Cm(11), pie_txt="Investigadores reconocidos (sin datos personales)")
texto(sl, Cm(1.2), Cm(14.6), Cm(31.5), Cm(2.2), "Datos protegidos: los investigadores se publican agregados (sin cédula ni edad exacta), los museos sin contactos y los delitos solo como conteos.", 13, False, GRIS)

# 7. Demostración: indicador nuevo por API -------------------------------------------
sl = diapo("Demostración: un indicador nuevo, conectado por API", "Accesos fijos a Internet por departamento · MinTIC en datos.gov.co · sin descargar Excel")
caps = [("01_fuente_datos_gov.png", "1. Fuente oficial"), ("02_cms_url_api.png", "2. Se pega la API en el CMS"),
        ("03_cms_columnas.png", "3. Columnas y actualización mensual"), ("05_editor_pagina.png", "4. Página en el editor")]
for i, (f, p) in enumerate(caps):
    x = Cm(0.9) + (i % 2) * Cm(16.3)
    y = Cm(2.9) + (i // 2) * Cm(7.6)
    captura(sl, DEMO / f, x, y, Cm(15.6), Cm(6.4), pie_txt=p)

# 8. Resultado de la demostración -----------------------------------------------------
sl = diapo("Resultado: la página publicada, con lectura de IA", "Se actualiza sola cada mes; la cifra nacional y el puesto se recalculan con cada carga")
captura(sl, DEMO / "07_publico_completo.png", Cm(0.9), Cm(2.9), Cm(19.5), Cm(13.9), recorte=(0, 0.11, 1, 0.83))
caja(sl, Cm(21.0), Cm(2.9), Cm(11.9), Cm(13.9), CLARO)
texto(sl, Cm(21.5), Cm(3.2), Cm(11), Cm(1), "Tiempos de la demostración", 16, True, AZUL)
filas = [[x["paso"].split(". ", 1)[1].split(" (")[0], f"{x['segundos']:.0f} s".replace(".", ",")] for x in t["tiempos"]]
tabla(sl, Cm(21.5), Cm(4.4), Cm(10.9), ["Paso", "Tiempo"], filas, [8.4, 2.5], tam=10.5)
texto(sl, Cm(21.5), Cm(10.0), Cm(11), Cm(6.6), [
    f"Boyacá: {str(t['boyaca']).replace('.', ',')} accesos por 100 hab. · Colombia: {str(t['nacional']).replace('.', ',')} · puesto {t['puesto']} de 33.",
    "Tiempos medidos con el recorrido automatizado en el portal de pruebas; una persona en el CMS lo hace en unos 15 minutos.",
    "Antes: descargar, limpiar y subir un Excel cada trimestre.",
], 12.5, False, GRIS)

# 9. Mapas en vivo e histórico ----------------------------------------------------------
sl = diapo("Mapas en tiempo real… y lo que pasó antes", "Observatorio Ambiental · focos de calor (NASA), eventos, agua (IDEAM) y reportes ciudadanos")
captura(sl, CAP / "01_historico_2024_boyaca_vs_colombia.png", Cm(0.9), Cm(2.9), Cm(10.6), Cm(14), recorte=(0, 0, 1, 0.55))
captura(sl, CAP / "01_historico_2024_boyaca_vs_colombia.png", Cm(12.0), Cm(2.9), Cm(9.5), Cm(14), recorte=(0, 0.6, 1, 1))
caja(sl, Cm(22.2), Cm(2.9), Cm(10.7), Cm(14), CLARO)
vinetas(sl, Cm(22.6), Cm(3.2), Cm(10), Cm(13.5), [
    ("En vivo o histórico:", "año, mes, rango de días, municipio, temporada seca y reproducción mes a mes."),
    ("Archivo desde 2020:", "6.977 detecciones en Boyacá; las chimeneas de industria se separan."),
    ("Boyacá frente a Colombia (2024):", "714 de 100.563 focos (0,71 %), densidad 31 frente a 88 por 1.000 km², puesto 22 de 33."),
    ("Agua hoy:", "0 de 27 estaciones de Boyacá en alerta; 3 de 269 en el país."),
    ("Se actualiza solo", "cada madrugada."),
], tam=12.5)

# 9b. Turismo ---------------------------------------------------------------------------------
sl = diapo("Observatorio de Turismo: alimentado solo por APIs", "MinCIT (RNT y extranjeros), ANI, Aerocivil y DANE · se actualiza solo cada mes o trimestre")
captura(sl, CAP / "turismo_1_oferta_boyaca_vs_pais.png", Cm(0.9), Cm(2.9), Cm(19.5), Cm(13.9), recorte=(0, 0, 1, 0.62))
caja(sl, Cm(21.0), Cm(2.9), Cm(11.9), Cm(13.9), CLARO)
texto(sl, Cm(21.5), Cm(3.2), Cm(11), Cm(1), "Boyacá frente al país", 16, True, AZUL)
tabla(sl, Cm(21.5), Cm(4.4), Cm(10.9), ["Indicador", "Boyacá", "País"], [
    ["Prestadores por 10.000 hab.", "35,7 (6.º)", "24,1"],
    ["Habitaciones por 10.000 hab.", "169,9 (8.º)", "120,2"],
    ["Prestadores activos", "4.767 (3,7 %)", "128.720"],
    ["Extranjeros 2025", "10.398 (0,22 %)", "4,68 M"],
    ["Vehículos en peajes 2025", "11,9 M (3,8 %)", "310 M"],
    ["Ocupación hotelera sep-2026", "33,2 %*", "48,4 %"],
], [5.0, 3.3, 2.6], tam=10)
texto(sl, Cm(21.5), Cm(12.4), Cm(11), Cm(4.3), [
    "Más oferta por habitante que el país, pero poco turismo extranjero y ocupación baja.",
    "* Región Central (Boyacá, Cundinamarca, Huila y Tolima): el DANE no publica Boyacá sola.",
], 11.5, False, GRIS)

sl = diapo("Turismo: municipios, visitantes y ocupación", "10 páginas · 13 conjuntos de datos (11 por API) · sin nombres, NIT ni teléfonos de los prestadores")
for i, (f, p_, rc) in enumerate([("turismo_2_oferta_municipios.png", "Oferta por municipio (Villa de Leyva: 1.026 prestadores)", (0, 0.2, 1, 0.82)),
                                   ("turismo_3_extranjeros.png", "Extranjeros: Boyacá frente al país", (0, 0.27, 1, 0.75)),
                                   ("turismo_4_ocupacion_hotelera.png", "Ocupación hotelera (DANE, EMA)", (0, 0.27, 1, 0.9))]):
    captura(sl, CAP / f, Cm(0.9) + i * Cm(10.8), Cm(3.0), Cm(10.3), Cm(12.6), recorte=rc, pie_txt=p_)

# 9c. Inventario de fuentes -----------------------------------------------------------------------
sl = diapo("Los 297 indicadores del portal: de dónde salen y cómo se actualizan", "Inventario del 14-dic-2026 · se partió de la hoja de vida y se probó cada fuente con una consulta real")
tipos = [("91", "API", "Se conectan al motor y se actualizan solos (datos.gov.co, SIVIGILA, Medicina Legal…)", VERDE),
         ("130", "Archivo DANE con dirección fija", "Descarga programada: ECV, pobreza, IPM, estadísticas vitales", AZUL2),
         ("48", "Solo página web", "Manual: plantilla estándar de la Red", NARANJA),
         ("28", "Solicitud por oficio", "Manual: plantilla y calendario con la sectorial", ROJO)]
for i, (n, tt, d, col) in enumerate(tipos):
    x = Cm(1.0) + i * Cm(8.0)
    caja(sl, x, Cm(3.0), Cm(7.5), Cm(5.4), CLARO)
    texto(sl, x + Cm(0.4), Cm(3.2), Cm(6.7), Cm(1.8), n, 34, True, col)
    texto(sl, x + Cm(0.4), Cm(5.0), Cm(6.7), Cm(1), tt, 13, True, AZUL)
    texto(sl, x + Cm(0.4), Cm(6.1), Cm(6.7), Cm(2.3), d, 11, False, GRIS)
texto(sl, Cm(1.0), Cm(8.7), Cm(31.8), Cm(1), "221 de 297 (74 %) se pueden actualizar automáticamente · 76 son manuales · 41 están desactualizados frente a la fuente", 15, True, AZUL)
tabla(sl, Cm(1.0), Cm(9.9), Cm(16.3), ["Desactualizados (ejemplos)", "Fuente", "Portal"], [
    ["Pobreza monetaria (11 indicadores)", "2025", "2024"],
    ["Censo pecuario ICA (15)", "2025", "2024"],
    ["Exportaciones e importaciones", "2025", "2024"],
    ["Hidrocarburos y minerales (API)", "2025", "2024"],
    ["Licencias ambientales Corpoboyacá", "2025", "2023"],
], [10.3, 3.0, 3.0], tam=10.5, alto_fila=Cm(0.95))
tabla(sl, Cm(18.0), Cm(9.9), Cm(14.8), ["Automatizar primero", "Indicadores"], [
    ["ECV del DANE", "57"], ["SIVIGILA (API)", "21"], ["IPM del DANE", "19"], ["ECV campesina", "19"], ["Estadísticas vitales", "13"],
], [11.3, 3.5], tam=10.5, alto_fila=Cm(0.95))
texto(sl, Cm(1.0), Cm(16.0), Cm(31.8), Cm(1), "Además: 22 inconsistencias en la hoja de vida (p. ej. 10 indicadores atribuidos a MinSalud que son Estadísticas Vitales del DANE).", 11, False, GRIS)

# 9e. Indicadores manuales ------------------------------------------------------------------------
sl = diapo("Los 76 indicadores manuales: un solo formato, cuatro salidas", "Plantilla Excel estándar → conversor → ficha MD, datos para el tablero, conocimiento para la IA y registro de carga")
captura(sl, CAP / "manual_1_plantilla_diligenciada.png", Cm(0.9), Cm(2.9), Cm(19.8), Cm(11.4), pie_txt="Plantilla diligenciada: hojas Ficha y Datos (ej. 3402 Accidentes ofídicos)")
caja(sl, Cm(21.3), Cm(2.9), Cm(11.6), Cm(13.9), CLARO)
texto(sl, Cm(21.7), Cm(3.1), Cm(10.8), Cm(1), "La plantilla (5 hojas)", 15, True, AZUL)
vinetas(sl, Cm(21.7), Cm(4.3), Cm(10.8), Cm(12.4), [
    ("Ficha:", "20 campos de la hoja de vida + 11 de control de entrega (responsable, corte, oficio o URL, valor nacional)."),
    ("Datos:", "16 columnas fijas; cada periodo trae Boyacá y Colombia; lo que falta va «Pendiente», nunca se estima."),
    ("Diccionario:", "123 municipios con código DANE y provincias."),
    ("Validación:", "48 revisiones automáticas → «LISTO PARA ENVIAR»."),
    ("Calendario:", "aviso 30 días antes; 30 días de gracia; luego «desactualizado» en el tablero de estado."),
], tam=11.5)
texto(sl, Cm(0.9), Cm(15.3), Cm(19.8), Cm(1.5), "76 manuales: 48 por página web (ICA 15, MinVivienda 9, DANE 6…) y 28 por oficio (Educación 10, ICBF 6, Salud 3…).", 12, True, AZUL)

sl = diapo("Validación automática, ficha MD y conocimiento para la IA", "Probado con 3 indicadores reales: acueductos rurales (oficio), accidentes ofídicos y Saber 11 (web)")
captura(sl, CAP / "manual_3_informe_validacion.png", Cm(0.9), Cm(2.9), Cm(10.6), Cm(13.3), recorte=(0, 0, 1, 0.62), pie_txt="El conversor rechaza errores fila por fila")
captura(sl, CAP / "manual_2_ficha_md.png", Cm(12.0), Cm(2.9), Cm(10.2), Cm(13.3), recorte=(0, 0, 1, 0.42), pie_txt="Ficha MD generada: resumen, Boyacá frente al país")
caja(sl, Cm(22.8), Cm(2.9), Cm(10.1), Cm(13.9), CLARO)
texto(sl, Cm(23.2), Cm(3.1), Cm(9.4), Cm(1), "Cómo la usa la IA", 15, True, MORADO)
vinetas(sl, Cm(23.2), Cm(4.3), Cm(9.4), Cm(12.4), [
    ("Responde a la gente", "solo con las cifras de la ficha, citando la fuente y la fecha de corte."),
    ("Dice cuando no hay dato", "(valores «Pendiente»)."),
    ("Redacta", "«¿Qué dice este dato?» y alerta cambios; siempre con revisión humana."),
    ("Ya cargadas:", "308 fichas en la base de conocimiento del asistente, más 428 de las fuentes automáticas."),
], tam=11.5)

# 9d. Tablero interno de estado -------------------------------------------------------------------
sl = diapo("Tablero interno: estado de actualización de los indicadores", "Solo para el equipo · qué es automático, qué es manual, qué está desactualizado y cómo va el motor de datos")
captura(sl, CAP / "estado_resumen.png", Cm(0.9), Cm(2.9), Cm(15.8), Cm(13.9), recorte=(0, 0.11, 1, 0.66))
captura(sl, CAP / "estado_manuales.png", Cm(17.2), Cm(2.9), Cm(9.6), Cm(13.9), recorte=(0, 0.1, 1, 0.45))
caja(sl, Cm(27.3), Cm(2.9), Cm(5.6), Cm(13.9), CLARO)
vinetas(sl, Cm(27.6), Cm(3.2), Cm(5.1), Cm(13.5), [
    ("83 %", "al día (de los verificados)."),
    ("41", "desactualizados, con su rezago."),
    ("76 manuales", "por entidad y con fecha límite."),
    ("Motor:", "estado de cada fuente automática."),
    ("21", "inconsistencias de hoja de vida."),
], tam=11.5)

# 10. Inventario de indicadores por API -----------------------------------------------------
sl = diapo("¿Qué indicadores se pueden alimentar por API?", "Fuentes oficiales probadas en vivo el 14 de diciembre de 2026, con Boyacá frente al país")
inv = [
    ["Accesos fijos a Internet por 100 hab.", "MinTIC · datos.gov.co", "CTeI", "15,9 vs 20,2 · puesto 13/33", "Conectado (demostración)"],
    ["Delitos informáticos", "MinDefensa · datos.gov.co", "CTeI / Seguridad", "2025: 1.454 de 69.328 (2,1 %)", "Listo: reemplaza hoja del Excel"],
    ["Prestadores turísticos (RNT)", "MinCIT · datos.gov.co", "Turismo", "35,7 vs 24,1 por 10.000 hab.", "Conectado (tablero Turismo)"],
    ["Extranjeros no residentes", "MinCIT / Migración", "Turismo", "10.398 en 2025 (0,22 %)", "Conectado (tablero Turismo)"],
    ["Tráfico en peajes (Tuta, Albarracín)", "ANI · datos.gov.co", "Turismo", "11,9 M vehículos (3,8 %)", "Conectado (tablero Turismo)"],
    ["Pasajeros aéreos (Paipa)", "Aerocivil", "Turismo", "7.932 en 2025 (0,02 %)", "Conectado (tablero Turismo)"],
    ["Focos de calor", "NASA FIRMS", "Ambiental", "0,71 % del país · puesto 22/33", "Conectado (con histórico)"],
    ["Estaciones de nivel en alerta", "IDEAM FEWS", "Ambiental", "0/27 vs 3/269", "Conectado"],
    ["Minería, hidrocarburos, áreas protegidas, amenaza sísmica", "ANM · ANH · RUNAP · SGC", "Ambiental", "Comparación nacional: siguiente paso", "Conectado (motor diario)"],
    ["Tasa de cambio (TRM)", "Banco de la República · datos.gov.co", "Económico", "—", "Conectado"],
]
tabla(sl, Cm(0.9), Cm(2.9), Cm(32), ["Indicador", "Fuente", "Observatorio", "Boyacá frente al país", "Estado"], inv, [8.4, 6.2, 3.6, 7.0, 6.8], tam=10, alto_fila=Cm(1.18))
texto(sl, Cm(0.9), Cm(16.0), Cm(32), Cm(0.9), "Por evaluar: Zonas Wi-Fi de MinTIC (solo trae coordenadas) y matrícula de educación superior por municipio (MEN).", 11, False, GRIS)

# 11. Cómo se actualiza (CMS) -------------------------------------------------------------
sl = diapo("Cómo se actualiza: desde el CMS, sin programar", "Para datos por API no hay que hacer nada; para Excel basta con subir el libro")
captura(sl, DEMO / "04_cms_conjunto_creado.png", Cm(0.9), Cm(2.9), Cm(19.5), Cm(13.6))
caja(sl, Cm(21.2), Cm(2.9), Cm(11.7), Cm(13.6), CLARO)
vinetas(sl, Cm(21.7), Cm(3.3), Cm(10.8), Cm(13), [
    ("API:", "el conjunto queda marcado «URL automática» y se refresca solo con la frecuencia elegida."),
    ("Excel del equipo:", "se sube el libro completo y cada hoja actualiza su conjunto (24 conjuntos en segundos)."),
    ("Ficha MD:", "cada indicador queda documentado en el repositorio: fuente, fórmula, comparación nacional."),
    ("Guía paso a paso:", "«Guía para cargar y actualizar los tableros de datos» (20 diapositivas, con capturas)."),
], tam=13)

# 12. Tiempos y resultados -----------------------------------------------------------------
sl = diapo("Tiempos reales del proceso", "Lo que se hizo esta semana y cuánto tomó")
filas = [
    ["Tablero CTeI completo con la base nueva (30 páginas, 33 fichas MD)", "43 min", "Power BI: diseño manual en el programa de escritorio"],
    ["Mapas con histórico desde 2020 y comparación con Colombia", "1 h 10 min", "Antes: solo los últimos días"],
    ["Indicador nuevo por API, de la fuente a la página", "≈ 15 min (36 s automatizado)", "Antes: Excel manual cada trimestre"],
    ["Carga mensual de un Excel completo en el CMS", "Segundos", "Power BI: republicar el informe"],
    ["Tablero de Turismo con 11 conjuntos por API (10 páginas)", "1 h 45 min", "Antes: 2 páginas con una encuesta"],
    ["Inventario y ruta de los 297 indicadores", "1 h 35 min", "Antes: no existía"],
    ["Formato estándar, conversor y conexión con la IA (3 indicadores probados)", "27 min", "Antes: cada sectorial enviaba a su manera"],
]
tabla(sl, Cm(1.5), Cm(3.1), Cm(30.8), ["Tarea", "Tiempo", "Comparación"], filas, [16, 6.4, 8.4], tam=12, alto_fila=Cm(1.3))
texto(sl, Cm(1.5), Cm(14.9), Cm(30.8), Cm(3.5), [
    "Los tiempos incluyen verificación página por página y la comparación con el Power BI.",
    "Todo queda en el repositorio del portal: se puede repetir, auditar y transferir a otro equipo.",
], 14, False, GRIS)

# 13. Lo que sigue --------------------------------------------------------------------------
sl = diapo("Lo que podemos ir implementando", "Por fases, sin licencias nuevas")
fases = [
    ("Fase 1 · diciembre–enero", ["Revisar todo en el entorno de pruebas /pruebas/", "Publicar CTeI nuevo, mapas con histórico y Turismo", "Actualizar los 41 indicadores desactualizados"], AZUL2),
    ("Fase 2 · febrero–marzo", ["Automatizar ECV, SIVIGILA, IPM y estadísticas vitales", "Aplicar la plantilla estándar con las sectoriales (76 manuales)", "Comparación nacional en minería e hidrocarburos"], VERDE),
    ("Fase 3 · abril en adelante", ["Lectura con IA en todos los indicadores (revisada)", "Alertas cuando un indicador se sale de lo esperado", "Pasarela de IA del plan (Claude + Gemini)"], MORADO),
]
for i, (tt, its, col) in enumerate(fases):
    x = Cm(1.3) + i * Cm(10.6)
    caja(sl, x, Cm(3.6), Cm(10.0), Cm(12.4), CLARO)
    caja(sl, x, Cm(3.6), Cm(10.0), Cm(1.6), col)
    texto(sl, x, Cm(3.6), Cm(10.0), Cm(1.6), tt, 16, True, BLANCO, PP_ALIGN.CENTER, MSO_ANCHOR.MIDDLE)
    vinetas(sl, x + Cm(0.5), Cm(5.8), Cm(9.0), Cm(10), its, tam=14)

# 14. Decisiones ------------------------------------------------------------------------------
sl = prs.slides.add_slide(VACIA)
caja(sl, 0, 0, W, H, AZUL, forma=MSO_SHAPE.RECTANGLE)
texto(sl, Cm(2), Cm(2.4), Cm(30), Cm(1.6), "Decisiones que se solicitan", 32, True, BLANCO)
texto(sl, Cm(2), Cm(4.8), Cm(30), Cm(9), [
    "1.  Revisar en el entorno de pruebas y publicar CTeI, mapas con histórico y el Observatorio de Turismo.",
    "2.  Adoptar la ruta «fuente → ficha MD → API o Excel → tablero → lectura con IA» para todo indicador nuevo.",
    "3.  Pedir a las sectoriales y aliados que prefieran fuentes con API o archivos con formato fijo.",
    "4.  Aprobar la fase 1 y la cotización de equipos y licencias del plan de IA.",
], 19, False, BLANCO)
pie(sl, True)

prs.save(OUT)
print("OK", OUT, len(prs.slides), "diapositivas")
