"""
Ocupación hotelera mensual (DANE · Encuesta Mensual de Alojamiento, EMA) para el
tablero del Observatorio de Turismo.

El DANE no publica la EMA por API: cada mes deja un anexo en Excel con una
dirección estable

    https://www.dane.gov.co/files/operaciones/EMA/anex-EMA-<mes><año>.xlsx
    (mes en tres letras minúsculas: ene, feb, mar, abr, may, jun, jul, ago, sep, oct, nov, dic)

La hoja «4.2 Porc Mens Ocupación.reg» trae el porcentaje de ocupación mensual del
total nacional y de 12 regiones desde enero de 2019, en formato ancho (una columna
por región, el año solo en la primera fila de cada año). Boyacá no se publica por
separado: está dentro de la región «Central» (Boyacá, Cundinamarca, Huila y Tolima).

Este script busca el anexo más reciente (del mes actual hacia atrás), lo baja y
escribe una tabla larga lista para el tablero:

    database/seeds/turismo/EMA_ocupacion_regional.xlsx  (hoja «Ocupacion EMA»)
    columnas: Año · Mes · Mes (número) · Región · Ocupación (%) · Anexo

Uso:
    python scripts/turismo_ema_ocupacion.py            # el anexo más reciente
    python scripts/turismo_ema_ocupacion.py --anexo ruta/anex-EMA-sep2026.xlsx

Después: CMS › Tableros de datos › Turismo › Datos › «Ocupación hotelera (EMA)» →
subir el .xlsx generado (o regenerar la semilla con
`php scripts/tableros_semilla.php --obs=turismo --instalar`).
"""
import argparse
import datetime as dt
import os
import sys
import tempfile
import urllib.request

import openpyxl

RAIZ = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SALIDA = os.path.join(RAIZ, 'database', 'seeds', 'turismo', 'EMA_ocupacion_regional.xlsx')
BASE = 'https://www.dane.gov.co/files/operaciones/EMA/anex-EMA-{mes}{anio}.xlsx'
MESES3 = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic']
MESES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
UA = 'RedObservatoriosBoyaca-Tableros/1.0 (+https://observatorios.boyaca.gov.co)'


def descargar_ultimo(destino_dir):
    hoy = dt.date.today()
    a, m = hoy.year, hoy.month
    for _ in range(8):
        url = BASE.format(mes=MESES3[m - 1], anio=a)
        try:
            req = urllib.request.Request(url, headers={'User-Agent': UA})
            with urllib.request.urlopen(req, timeout=90) as r:
                datos = r.read()
            if datos[:2] == b'PK':
                ruta = os.path.join(destino_dir, os.path.basename(url))
                with open(ruta, 'wb') as f:
                    f.write(datos)
                print('Anexo:', url)
                return ruta, os.path.basename(url)
        except Exception:
            pass
        m -= 1
        if m == 0:
            a, m = a - 1, 12
    sys.exit('No se encontró ningún anexo de la EMA en los últimos 8 meses.')


def limpiar(s):
    return ' '.join(str(s or '').replace('ᵖ', '').split())


def convertir(ruta, nombre):
    wb = openpyxl.load_workbook(ruta, read_only=True, data_only=True)
    hoja = next((wb[n] for n in wb.sheetnames if n.strip().startswith('4.2')), None)
    if hoja is None:
        sys.exit('El anexo no trae la hoja 4.2 (porcentaje de ocupación mensual por región).')
    filas = list(hoja.iter_rows(values_only=True))
    i_enc = next(i for i, f in enumerate(filas) if f and limpiar(f[0]) == 'Año' and limpiar(f[1]) == 'Meses')
    regiones = [limpiar(x) for x in filas[i_enc]]
    out = []
    anio = None
    for f in filas[i_enc + 1:]:
        if not f or all(v is None for v in f):
            if out:
                break
            continue
        if f[0] is not None and str(f[0]).strip()[:4].isdigit():
            anio = int(str(f[0]).strip()[:4])
        mes = limpiar(f[1]).capitalize()
        if anio is None or mes not in MESES:
            continue
        for j in range(2, len(regiones)):
            if not regiones[j]:
                continue
            v = f[j] if j < len(f) else None
            if not isinstance(v, (int, float)):
                continue
            out.append([anio, mes, MESES.index(mes) + 1, regiones[j], round(float(v), 2), nombre])
    if not out:
        sys.exit('La hoja 4.2 no trajo datos.')
    os.makedirs(os.path.dirname(SALIDA), exist_ok=True)
    wb2 = openpyxl.Workbook()
    ws = wb2.active
    ws.title = 'Ocupacion EMA'
    ws.append(['Año', 'Mes', 'Mes (número)', 'Región', 'Ocupación (%)', 'Anexo'])
    for r in out:
        ws.append(r)
    wb2.save(SALIDA)
    ult = out[-1]
    print(f'{len(out)} filas · último dato {ult[1]} {ult[0]} · {SALIDA}')


if __name__ == '__main__':
    ap = argparse.ArgumentParser()
    ap.add_argument('--anexo', help='anexo ya descargado (si no, se baja el más reciente)')
    a = ap.parse_args()
    if a.anexo:
        convertir(a.anexo, os.path.basename(a.anexo))
    else:
        with tempfile.TemporaryDirectory() as d:
            ruta, nombre = descargar_ultimo(d)
            convertir(ruta, nombre)
