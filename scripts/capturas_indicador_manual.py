# -*- coding: utf-8 -*-
"""Capturas del estándar de indicadores manuales para la presentación al secretario.

  manual_1_plantilla_diligenciada.png  la plantilla de 3402 diligenciada (hojas Ficha y Datos)
  manual_2_ficha_md.png                la ficha MD generada (docs/indicadores/ambiental/3402.md)
  manual_3_informe_validacion.png      el informe de validación de una entrega con errores

La plantilla se dibuja como HTML a partir del propio .xlsx (valores y colores de
las reglas de la plantilla), porque Excel no se puede automatizar en este equipo.
Requiere haber corrido scripts/indicador_manual_pruebas.py y el conversor.
"""
import html
import re
import sys
from pathlib import Path

import openpyxl
from playwright.sync_api import sync_playwright

sys.path.insert(0, str(Path(__file__).resolve().parent))
import indicador_manual as im  # noqa: E402

RAIZ = im.RAIZ
OUT = RAIZ / "reportes" / "compromisos_dic2026" / "presentacion_secretario"
CSS = """
body{font-family:'Segoe UI',Calibri,Arial,sans-serif;margin:0;background:#fff;color:#1f2328}
.md{max-width:1060px;margin:28px auto;padding:0 32px;font-size:15px;line-height:1.5}
.md h1{font-size:28px;border-bottom:1px solid #d0d7de;padding-bottom:8px;color:#1F4E79}
.md h2{font-size:20px;border-bottom:1px solid #d0d7de;padding-bottom:4px;margin-top:26px;color:#1F4E79}
.md table{border-collapse:collapse;margin:10px 0;font-size:13.5px}
.md th,.md td{border:1px solid #d0d7de;padding:5px 10px;text-align:left;vertical-align:top}
.md th{background:#f6f8fa}
.md tr:nth-child(2n) td{background:#fbfcfd}
.md blockquote{margin:10px 0;padding:6px 14px;border-left:4px solid #d0d7de;color:#57606a}
.md code{background:#f2f4f7;padding:1px 5px;border-radius:4px;font-size:12.5px}
.ok{color:#1a7f37;font-weight:600}.no{color:#cf222e;font-weight:600}.rev{color:#9a6700;font-weight:600}
.barra{background:#1F4E79;color:#fff;padding:10px 32px;font-size:13px;letter-spacing:.3px}
"""


def inline(t):
    t = html.escape(t)
    t = re.sub(r"`([^`]+)`", r"<code>\1</code>", t)
    t = re.sub(r"\*\*([^*]+)\*\*", r"<strong>\1</strong>", t)
    for pal, cls in (("APROBADO", "ok"), ("RECHAZADO", "no"), ("NO CUMPLE", "no"), ("REVISIÓN HUMANA", "rev"), ("REVISAR", "rev")):
        t = re.sub(rf"(?<![\w>]){pal}", f'<span class="{cls}">{pal}</span>', t)
    t = re.sub(r"\| OK \|", '| <span class="ok">OK</span> |', t)
    return t


def md_a_html(md: str) -> str:
    """Conversor mínimo para las fichas que genera el conversor (títulos, tablas, listas, citas)."""
    out, lineas, i = [], md.splitlines(), 0
    while i < len(lineas):
        ln = lineas[i]
        if ln.startswith("|"):
            filas = []
            while i < len(lineas) and lineas[i].startswith("|"):
                filas.append([c.strip() for c in lineas[i].strip().strip("|").split("|")])
                i += 1
            out.append("<table>")
            for j, f in enumerate(filas):
                if j == 1 and all(re.fullmatch(r"-+", c or "-") for c in f):
                    continue
                tag = "th" if j == 0 else "td"
                celdas = "".join(f"<{tag}>{inline(c).replace('&lt;br&gt;', '<br>')}</{tag}>" for c in f)
                celdas = celdas.replace("<td>OK</td>", '<td class="ok">OK</td>')
                out.append(f"<tr>{celdas}</tr>")
            out.append("</table>")
            continue
        if ln.startswith("#"):
            n = len(ln) - len(ln.lstrip("#"))
            out.append(f"<h{n}>{inline(ln[n:].strip())}</h{n}>")
        elif ln.startswith("> "):
            out.append(f"<blockquote>{inline(ln[2:])}</blockquote>")
        elif ln.startswith("- "):
            items = []
            while i < len(lineas) and lineas[i].startswith("- "):
                items.append(f"<li>{inline(lineas[i][2:])}</li>")
                i += 1
            out.append("<ul>" + "".join(items) + "</ul>")
            continue
        elif ln.strip() == "---":
            out.append("<hr>")
        elif ln.strip():
            out.append(f"<p>{inline(ln)}</p>")
        i += 1
    return "\n".join(out)


def pagina_md(ruta: Path, barra: str) -> str:
    return (f"<html><head><meta charset='utf-8'><style>{CSS}</style></head><body>"
            f"<div class='barra'>{html.escape(barra)}</div><div class='md'>{md_a_html(ruta.read_text(encoding='utf-8'))}</div></body></html>")


def pagina_plantilla(xlsx: Path) -> str:
    wb = openpyxl.load_workbook(xlsx, data_only=True)
    f, d = wb["Ficha"], wb["Datos"]
    filas = im.filas_ficha()
    css = CSS + """
    .xl{display:flex;gap:18px;padding:16px 20px;background:#f3f3f3;font-family:Calibri,'Segoe UI',sans-serif}
    .hoja{background:#fff;border:1px solid #c8c8c8;box-shadow:0 1px 3px rgba(0,0,0,.08)}
    .hoja h3{margin:0;padding:7px 12px;font-size:13px;color:#fff;background:#217346}
    table.g{border-collapse:collapse;font-size:11.5px}
    table.g td,table.g th{border:1px solid #d4d4d4;padding:3px 6px;white-space:nowrap;max-width:330px;overflow:hidden;text-overflow:ellipsis}
    table.g th{background:#1F4E79;color:#fff;font-weight:600}
    table.g td.n{background:#f0f0f0;color:#666;text-align:center;font-size:10px}
    td.in{background:#FFF9DB}
    tr.dep td:not(.n){background:#DDEBF7;font-weight:600}
    tr.nal td:not(.n){background:#E2EFDA;font-weight:600}
    tr.pen td:not(.n){color:#808080;font-style:italic}
    td.sec{background:#D9E2F3;color:#1F4E79;font-weight:700}
    .tabs{display:flex;gap:2px;padding:0 10px 8px;font-size:12px}
    .tabs span{padding:3px 12px;background:#e6e6e6;border:1px solid #c8c8c8;border-top:none}
    .tabs span.on{background:#fff;font-weight:700;color:#217346}
    .tit{padding:12px 20px 0;font-size:15px;color:#1F4E79;font-weight:700;background:#f3f3f3}
    """
    # Ficha (columna B: campo, C: valor)
    fr = ["<table class='g'><tr><th></th><th>Campo</th><th>Valor (diligenciar)</th></tr>"]
    seccion = {4: "HOJA DE VIDA · 20 campos", filas[im.CONTROL[0][0]] - 1: "CONTROL DE ENTREGA"}
    for r in range(4, max(filas.values()) + 1):
        if r in seccion:
            fr.append(f"<tr><td class='n'>{r}</td><td class='sec' colspan='2'>{seccion[r]}</td></tr>")
            continue
        b, c = f.cell(r, 2).value, f.cell(r, 3).value
        if b is None:
            continue
        if hasattr(c, "strftime"):
            c = c.strftime("%d/%m/%Y")
        fr.append(f"<tr><td class='n'>{r}</td><td>{html.escape(str(b))}</td><td class='in'>{html.escape(str(c or ''))[:70]}</td></tr>")
    fr.append("</table>")
    # Datos: Boyacá y Colombia de cada año, la desagregación y algunos municipios
    enc = [c.value for c in d[1]]
    cols = [0, 1, 2, 3, 4, 5, 6, 7, 10, 11, 14, 15]
    dr = ["<table class='g'><tr><th></th>" + "".join(f"<th>{html.escape(str(enc[j]))}</th>" for j in cols) + "</tr>"]
    mun_por_anio = {}
    for r, fila in enumerate(d.iter_rows(min_row=2, values_only=True), 2):
        if fila[0] is None:
            break
        anio, nivel = fila[1], fila[3]
        if anio < 2024:
            continue
        if nivel == "Municipio":
            mun_por_anio[anio] = mun_por_anio.get(anio, 0) + 1
            if mun_por_anio[anio] > 9:
                if mun_por_anio[anio] == 10:
                    dr.append(f"<tr><td class='n'>…</td><td colspan='{len(cols)}' style='color:#888;font-style:italic'>… más municipios de {anio}</td></tr>")
                continue
        cls = {"Departamento": "dep", "Nacional": "nal"}.get(nivel, "")
        if fila[14] == "Pendiente":
            cls += " pen"
        dr.append(f"<tr class='{cls}'><td class='n'>{r}</td>" + "".join(f"<td>{html.escape(str(fila[j])[:34]) if fila[j] is not None else ''}</td>" for j in cols) + "</tr>")
    dr.append("</table>")
    tabs = lambda on: "<div class='tabs'>" + "".join(f"<span class='{'on' if t == on else ''}'>{t}</span>" for t in ("Instrucciones", "Ficha", "Datos", "Diccionario", "Validación")) + "</div>"  # noqa: E731
    return (f"<html><head><meta charset='utf-8'><style>{css}</style></head><body>"
            f"<div class='tit'>Plantilla_indicador_manual.xlsx diligenciada · 3402 Accidentes ofídicos (archivo {xlsx.name})</div>"
            f"<div class='xl'><div class='hoja'><h3>Hoja «Ficha»</h3>{''.join(fr)}{tabs('Ficha')}</div>"
            f"<div class='hoja'><h3>Hoja «Datos» (formato largo · 2024 y 2025)</h3>{''.join(dr)}{tabs('Datos')}</div></div></body></html>")


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    OUT.mkdir(parents=True, exist_ok=True)
    tmp = RAIZ / "reportes" / "indicadores_manuales"
    paginas = [
        ("manual_1_plantilla_diligenciada", pagina_plantilla(RAIZ / "reportes/plantillas_indicadores/pruebas/3402_2025-12.xlsx"), 1600),
        ("manual_2_ficha_md", pagina_md(RAIZ / "docs/indicadores/ambiental/3402.md", "docs/indicadores/ambiental/3402.md · ficha generada por scripts/indicador_manual.py"), 1200),
        ("manual_3_informe_validacion", pagina_md(tmp / "validacion_3402_con_errores.md", "python scripts/indicador_manual.py 3402_con_errores.xlsx · informe de validación"), 1200),
    ]
    with sync_playwright() as pw:
        b = pw.chromium.launch()
        for nombre, contenido, ancho in paginas:
            pg = b.new_page(viewport={"width": ancho, "height": 900}, device_scale_factor=1.5)
            pg.set_content(contenido, wait_until="load")
            alto = min(pg.evaluate("document.body.scrollHeight"), 2600 if nombre != "manual_1_plantilla_diligenciada" else 1400)
            pg.set_viewport_size({"width": ancho, "height": alto})
            pg.screenshot(path=str(OUT / f"{nombre}.png"), full_page=False)
            print("OK", (OUT / f"{nombre}.png").relative_to(RAIZ))
            pg.close()
        b.close()


if __name__ == "__main__":
    main()
