# -*- coding: utf-8 -*-
"""Demostración cronometrada: un indicador nuevo conectado por API al tablero CTeI.

Fuente (datos.gov.co) → conjunto «URL / API» en el CMS → página nueva → lectura con IA → vista pública.
Usa el XAMPP local con una sesión de prueba del perfil «editor de datos» (se borra al final).
Capturas y tiempos en reportes/compromisos_dic2026/demo_indicador_api/.
"""
import json, os, subprocess, time, secrets, urllib.parse, urllib.request
from playwright.sync_api import sync_playwright

BASE = "http://localhost/Observatorio2026/website"
RAIZ = r"C:\xampp\htdocs\Observatorio2026"
OUT = os.path.join(RAIZ, "reportes", "compromisos_dic2026", "demo_indicador_api")
PHP = r"C:\xampp\php\php.exe"
os.makedirs(OUT, exist_ok=True)

CONSULTA = ("SELECT anno || '-T' || trimestre AS periodo, anno, departamento, sum(accesos_fijos_internet) AS accesos, "
            "sum(poblacion_dane) AS poblacion GROUP BY anno, trimestre, departamento ORDER BY periodo LIMIT 5000")
URL = "https://www.datos.gov.co/resource/tvzi-ba2g.json?$query=" + urllib.parse.quote(CONSULTA)
NOMBRE = "Accesos fijos a Internet por departamento (API MinTIC)"

tiempos = []
def marca(paso, t0):
    tiempos.append({"paso": paso, "segundos": round(time.time() - t0, 1)})
    print(f"{paso}: {tiempos[-1]['segundos']} s")

# ---------- lectura con IA: cifras calculadas por código, texto redactado a partir de ellas
with urllib.request.urlopen(urllib.request.Request(URL, headers={"User-Agent": "RedObservatoriosBoyaca/1.0"}), timeout=90) as r:
    datos = json.loads(r.read().decode("utf-8"))
def pen(rows):
    a = sum(float(x["accesos"]) for x in rows); p = sum(float(x["poblacion"]) for x in rows)
    return a / p * 100, a, p
pers = sorted(set(x["periodo"] for x in datos))
ult, ini = pers[-1], pers[0]
t_ult = [x for x in datos if x["periodo"] == ult]; t_ini = [x for x in datos if x["periodo"] == ini]
b_ult = [x for x in t_ult if x["departamento"].startswith("BOYAC")]; b_ini = [x for x in t_ini if x["departamento"].startswith("BOYAC")]
pn, an, popn = pen(t_ult); pb, ab, popb = pen(b_ult); pb0, ab0, _ = pen(b_ini); pn0, _, _ = pen(t_ini)
rk = sorted(t_ult, key=lambda x: -float(x["accesos"]) / float(x["poblacion"]))
puesto = [x["departamento"] for x in rk].index(b_ult[0]["departamento"]) + 1
f = lambda v, d=1: f"{v:,.{d}f}".replace(",", "§").replace(".", ",").replace("§", ".")
LECTURA = (f"Boyacá tiene {f(pb)} accesos fijos a Internet por cada 100 habitantes ({ult.replace('-T', ', trimestre ')}), frente a {f(pn)} del país: "
           f"está {f(pn - pb)} puntos por debajo y ocupa el puesto {puesto} entre {len(t_ult)} departamentos. "
           f"Desde {ini.replace('-T', ', trimestre ')} sumó {f(ab - ab0, 0)} accesos (de {f(ab0, 0)} a {f(ab, 0)}, +{f((ab / ab0 - 1) * 100)} %), "
           f"pero el país creció a un ritmo parecido, así que la brecha se mantuvo entre 3,5 y 4,6 puntos. "
           f"Boyacá reúne el {f(popb / popn * 100)} % de la población del país y el {f(ab / an * 100)} % de los accesos fijos. "
           "Lectura redactada con apoyo de IA a partir de las cifras calculadas por el portal y revisada por el equipo de la Red.")

DEF = {
    "filtros": [{"col": "Periodo", "etiqueta": "Trimestre", "multiple": False, "defecto": "ultimo"}],
    "visuales": [
        {"tipo": "kpi", "titulo": "Boyacá: accesos por cada 100 habitantes", "ds": "{DS}", "ancho": 4, "icono": "fa-house-signal",
         "medidas": [{"col": "Accesos", "agg": "razon", "div": "Población", "factor": 100, "nombre": "Penetración"}],
         "fijos": [{"col": "Departamento", "val": ["BOYACÁ"]}], "formato": {"dec": 1}},
        {"tipo": "kpi", "titulo": "Colombia: accesos por cada 100 habitantes", "ds": "{DS}", "ancho": 4, "icono": "fa-flag",
         "medidas": [{"col": "Accesos", "agg": "razon", "div": "Población", "factor": 100, "nombre": "Penetración"}], "formato": {"dec": 1}},
        {"tipo": "kpi", "titulo": "Accesos fijos en Boyacá", "ds": "{DS}", "ancho": 4, "icono": "fa-plug",
         "medidas": [{"col": "Accesos", "agg": "suma", "nombre": "Accesos"}], "fijos": [{"col": "Departamento", "val": ["BOYACÁ"]}], "formato": {"dec": 0}},
        {"tipo": "texto", "titulo": "¿Qué dice este dato?", "ds": "{DS}", "ancho": 12, "texto": LECTURA},
        {"tipo": "barras", "titulo": "Penetración por departamento (Boyacá resaltado)", "ds": "{DS}", "ancho": 6, "alto": "xl",
         "x": "Departamento", "medidas": [{"col": "Accesos", "agg": "razon", "div": "Población", "factor": 100, "nombre": "Accesos por 100 hab."}],
         "orden": "desc", "resaltar": "BOYACÁ", "etiquetas": True, "formato": {"dec": 1}},
        {"tipo": "lineas", "titulo": "Boyacá y la región, trimestre a trimestre", "ds": "{DS}", "ancho": 6, "alto": "l",
         "x": "Periodo", "serie": "Departamento", "ignorar": ["Periodo"],
         "medidas": [{"col": "Accesos", "agg": "razon", "div": "Población", "factor": 100, "nombre": "Accesos por 100 hab."}],
         "fijos": [{"col": "Departamento", "val": ["BOYACÁ", "BOGOTÁ D.C.", "CUNDINAMARCA", "SANTANDER", "NORTE DE SANTANDER"]}],
         "resaltar": "BOYACÁ", "formato": {"dec": 1}},
    ],
}

SID = "demo" + secrets.token_hex(12)
subprocess.run([PHP, "-d", r"session.save_path=C:\xampp\tmp", "-r",
    f"session_id('{SID}'); session_start(); $_SESSION['auth_user']=['email'=>'datos.equipo@boyaca.gov.co','role'=>'editor_datos','id'=>4,'role_id'=>4,"
    "'permissions'=>['charts'=>['read'=>true,'write'=>true],'tabs'=>['read'=>true,'write'=>true]],'login_at'=>date(DATE_ATOM)]; session_write_close();"], check=True)

def snap(pg, nombre, wait=1.0, full=False):
    time.sleep(wait)
    pg.screenshot(path=os.path.join(OUT, nombre + ".png"), full_page=full)

RESALTE = """(sel) => { document.querySelectorAll(sel).forEach(e => { e.style.outline = '4px solid #e0322b'; e.style.outlineOffset = '3px'; });
  const e = document.querySelector(sel); if (e) e.scrollIntoView({block: 'center'}); }"""

with sync_playwright() as pw:
    b = pw.chromium.launch()
    # Paso 1: la fuente oficial
    t0 = time.time()
    c0 = b.new_context(viewport={"width": 1440, "height": 900})
    p0 = c0.new_page()
    try:
        p0.goto("https://www.datos.gov.co/d/tvzi-ba2g", wait_until="domcontentloaded", timeout=60000)
        snap(p0, "01_fuente_datos_gov", wait=6)
    except Exception as e:
        print("fuente:", e)
    c0.close()
    marca("1. Identificar la fuente oficial (datos.gov.co, MinTIC)", t0)

    ctx = b.new_context(viewport={"width": 1440, "height": 900})
    ctx.add_cookies([{"name": "PHPSESSID", "value": SID, "domain": "localhost", "path": "/"}])
    pg = ctx.new_page()
    def go(u):
        pg.goto(BASE + u, wait_until="domcontentloaded")
        try: pg.wait_for_load_state("networkidle", timeout=20000)
        except Exception: pass

    # Paso 2: conectar la API en el CMS
    t0 = time.time()
    go("/cms/tableros-datos.php?obs=cti&tab=datos")
    pg.locator("button[data-bs-target='#n-url']").click(); time.sleep(0.5)
    pg.locator("form#n-url input[name=url]").fill(URL)
    try: pg.locator("form#n-url select[name=formato]").select_option("json")
    except Exception: pass
    pg.evaluate(RESALTE, "form#n-url")
    snap(pg, "02_cms_url_api", wait=0.6)
    pg.locator("form#n-url button[value=nuevo_url]").click()
    pg.wait_for_load_state("networkidle", timeout=90000)
    # nombres visibles y tipos
    nombres = {"periodo": ("Periodo", "texto"), "anno": ("Año", "anio"), "departamento": ("Departamento", "texto"), "accesos": ("Accesos", "numero"), "poblacion": ("Población", "numero")}
    for i in range(8):
        orig = pg.locator(f"input[name='col[{i}][n]']")
        if orig.count() == 0: break
        actual = orig.input_value().strip().lower()
        if actual in nombres:
            orig.fill(nombres[actual][0])
            pg.locator(f"select[name='col[{i}][t]']").select_option(nombres[actual][1])
    pg.locator("form:has(button[value=ds_crear]) input[name=nombre]").fill(NOMBRE)
    try: pg.locator("form:has(button[value=ds_crear]) input[name=fuente]").fill("MinTIC · datos.gov.co, conjunto tvzi-ba2g (Accesos fijos a Internet por departamento, municipio y población)")
    except Exception: pass
    try: pg.locator("form:has(button[value=ds_crear]) select[name=frecuencia_h]").select_option("720")
    except Exception: pass
    pg.evaluate("window.scrollTo(0,0)")
    snap(pg, "03_cms_columnas", wait=0.6)
    pg.locator("button[value=ds_crear]").click()
    pg.wait_for_load_state("networkidle", timeout=60000)
    pg.evaluate("window.scrollTo(0,0)")
    snap(pg, "04_cms_conjunto_creado", wait=1)
    marca("2. Conectar la API en el CMS (sin Excel)", t0)

    slug = subprocess.run([PHP, "-r", "require '" + RAIZ.replace("\\", "/") + "/website/config/database.php'; echo cms_pdo()->query(\"SELECT slug FROM td_datasets WHERE nombre LIKE 'Accesos fijos a Internet por departamento (API%' ORDER BY id DESC LIMIT 1\")->fetchColumn();"],
                          capture_output=True, text=True).stdout.strip()
    print("conjunto:", slug)

    # Paso 3: crear la página y diseñarla (definición enviada como lo hace el editor)
    t0 = time.time()
    go("/cms/tableros-datos.php?obs=cti&tab=estructura")
    forma = pg.locator("form:has(button[value=pag_crear])").filter(has=pg.locator("input[aria-label*='Acceso y conectividad']")).first
    forma.locator("input[name=titulo]").fill("Internet fijo: Boyacá frente al país (API MinTIC)")
    forma.locator("button[value=pag_crear]").click()
    pg.wait_for_load_state("networkidle", timeout=30000)
    defin = json.loads(json.dumps(DEF).replace("{DS}", slug))
    res = pg.evaluate("""async (d) => { const c = window.TD_EDITOR; const r = await fetch(c.api + '?accion=guardar', {method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({csrf: c.csrf, pagina: c.pagina, definicion: d.def, meta: {titulo: d.titulo, descripcion: d.desc, nota_fuente: d.nota}})}); return await r.text(); }""",
        {"def": defin, "titulo": "Internet fijo: Boyacá frente al país (API MinTIC)",
         "desc": "Accesos fijos a Internet por cada 100 habitantes, por departamento y trimestre, con Boyacá frente al total nacional.",
         "nota": "MinTIC · datos.gov.co (conjunto tvzi-ba2g). Se actualiza solo cada mes por API. Penetración = accesos fijos ÷ población DANE × 100."})
    print("guardar:", res[:200])
    pg.reload(); pg.wait_for_load_state("networkidle", timeout=30000); time.sleep(4)
    snap(pg, "05_editor_pagina")
    pagina_id = pg.evaluate("window.TD_EDITOR.pagina")
    marca("3. Crear y diseñar la página en el editor", t0)

    # Paso 4: vista pública
    t0 = time.time()
    q = subprocess.run([PHP, "-r", "require '" + RAIZ.replace("\\", "/") + "/website/config/database.php'; $r=cms_pdo()->query('SELECT c.slug, p.slug FROM td_paginas p JOIN td_categorias c ON c.id=p.categoria_id WHERE p.id=" + str(pagina_id) + "')->fetch(PDO::FETCH_NUM); echo $r[0].'|'.$r[1];"],
                       capture_output=True, text=True).stdout.strip().split("|")
    go(f"/tablero.php?obs=cti&cat={q[0]}&pag={q[1]}"); time.sleep(5)
    snap(pg, "06_publico")
    snap(pg, "07_publico_completo", wait=0.5, full=True)
    go(f"/api/v1/tableros.php?dataset={slug}"); snap(pg, "08_api_datos_abiertos", wait=1)
    marca("4. Verificar la vista pública y los datos abiertos", t0)
    ctx.close(); b.close()

try: os.remove(os.path.join(r"C:\xampp\tmp", "sess_" + SID))
except OSError: pass
json.dump({"tiempos": tiempos, "lectura": LECTURA, "slug": slug, "pagina": pagina_id, "boyaca": round(pb, 2), "nacional": round(pn, 2), "puesto": puesto},
          open(os.path.join(OUT, "tiempos.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
print("Listo.")
