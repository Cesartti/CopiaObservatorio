# -*- coding: utf-8 -*-
"""
Historial de sismos con epicentro en Boyacá.

Dos fuentes públicas sin clave, cada una para un tramo de fechas:

  · Servicio Geológico Colombiano (SGC), catálogo de su servicio de mapas:
    desde 1644 hasta 2020, magnitud 3,5 o más, con el código del municipio.
  · Servicio Geológico de Estados Unidos (USGS), desde 2021: se piden los del
    rectángulo que contiene al departamento y se dejan los que caen dentro de
    algún municipio.

Salida: website/data/fenomenos/sismos_boyaca.geojson

Uso:  python scripts/gen_sismos_boyaca.py
"""
import io
import json
import os
import ssl
import urllib.parse
import urllib.request
from datetime import datetime, timedelta, timezone

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
GEOJS = os.path.join(BASE, 'website', 'assets', 'js', 'boyaca_low.js')
DST = os.path.join(BASE, 'website', 'data', 'fenomenos', 'sismos_boyaca.geojson')
API = 'https://earthquake.usgs.gov/fdsnws/event/1/query'
SGC = ('https://srvags.sgc.gov.co/arcgis/rest/services/catalogo_sismos/'
       'catalogo_de_sismos_2/MapServer/0/query')
DESDE_USGS = '2021-01-01'
CAB = {'User-Agent': 'RedObservatoriosBoyaca/1.0 (observatorios.boyaca.gov.co)'}
HORA_CO = timezone(timedelta(hours=-5))


def municipios():
    txt = io.open(GEOJS, encoding='utf-8').read()
    geo = json.loads(txt[txt.index('{'):txt.rindex('}') + 1])
    out = []
    for f in geo['features']:
        g = f['geometry']
        partes = g['coordinates'] if g['type'] == 'MultiPolygon' else [g['coordinates']]
        out.append((f['properties']['id'], f['properties']['name'], [p[0] for p in partes if p]))
    return out


def dentro(anillo, x, y):
    c, j = False, len(anillo) - 1
    for i in range(len(anillo)):
        ax, ay = anillo[i][0], anillo[i][1]
        bx, by = anillo[j][0], anillo[j][1]
        if (ay > y) != (by > y) and x < (bx - ax) * (y - ay) / (by - ay) + ax:
            c = not c
        j = i
    return c


def punto(lon, lat, props):
    return {'type': 'Feature', 'properties': props,
            'geometry': {'type': 'Point', 'coordinates': [round(lon, 4), round(lat, 4)]}}


def del_sgc(nombres):
    q = urllib.parse.urlencode({'f': 'json', 'where': "DEPT_CODIGO='15'", 'outFields': '*',
                                'returnGeometry': 'false'}).encode()
    req = urllib.request.Request(SGC, data=q, headers=CAB)
    datos = json.load(urllib.request.urlopen(req, timeout=180, context=ssl.create_default_context()))
    if datos.get('error') or datos.get('exceededTransferLimit'):
        raise SystemExit('El SGC no entregó la lista completa: no se toca el archivo.')
    epoca, out = datetime(1970, 1, 1, tzinfo=timezone.utc), []
    for f in datos['features']:
        v = f['attributes']
        if v.get('ESP_FECHA_LONG') is None or v.get('ESP_MAGNITUD') is None:
            continue
        cuando = (epoca + timedelta(milliseconds=v['ESP_FECHA_LONG'])).astimezone(HORA_CO)
        if cuando.strftime('%Y-%m-%d') >= DESDE_USGS:
            continue
        dane = v.get('MUN_CODIGO') or ''
        out.append(punto(v['ESP_LONGITUD'], v['ESP_LATITUD'], {
            'fecha': cuando.strftime('%Y-%m-%d'), 'hora': cuando.strftime('%H:%M'),
            'magnitud': round(v['ESP_MAGNITUD'], 1), 'profundidad': v.get('ESP_PROFUNDIDAD'),
            'municipio': nombres.get(dane, 'Sin dato'), 'dane': dane, 'fuente': 'SGC',
        }))
    return out


def main():
    q = urllib.parse.urlencode({
        'format': 'geojson', 'starttime': DESDE_USGS, 'orderby': 'time-asc', 'limit': 20000,
        'minlatitude': 4.4, 'maxlatitude': 7.2, 'minlongitude': -74.9, 'maxlongitude': -71.8,
    })
    req = urllib.request.Request(API + '?' + q, headers=CAB)
    datos = json.load(urllib.request.urlopen(req, timeout=180, context=ssl.create_default_context()))

    muni = municipios()
    salida = del_sgc({d: n for d, n, _ in muni})
    del_catalogo_sgc = len(salida)
    for f in datos['features']:
        p, c = f['properties'], f['geometry']['coordinates']
        lon, lat = c[0], c[1]
        lugar = next(((d, n) for d, n, anillos in muni if any(dentro(a, lon, lat) for a in anillos)), None)
        if not lugar or p.get('mag') is None:
            continue
        cuando = datetime.fromtimestamp(p['time'] / 1000, tz=timezone.utc).astimezone(HORA_CO)
        salida.append({
            'type': 'Feature',
            'geometry': {'type': 'Point', 'coordinates': [round(lon, 4), round(lat, 4)]},
            'properties': {
                'fecha': cuando.strftime('%Y-%m-%d'), 'hora': cuando.strftime('%H:%M'),
                'magnitud': round(p['mag'], 1),
                'profundidad': round(c[2], 1) if c[2] is not None else None,
                'municipio': lugar[1], 'dane': lugar[0], 'fuente': 'USGS',
            },
        })

    if not salida:
        raise SystemExit('El catálogo no devolvió sismos: no se toca el archivo.')
    salida.sort(key=lambda f: (f['properties']['fecha'], f['properties']['hora']))
    json.dump({'type': 'FeatureCollection', 'fuente': 'SGC (hasta 2020) y USGS (desde 2021)',
               'url': 'https://srvags.sgc.gov.co/arcgis/rest/services/catalogo_sismos',
               'generado': datetime.now(HORA_CO).isoformat(timespec='seconds'),
               'features': salida},
              io.open(DST, 'w', encoding='utf-8'), ensure_ascii=False, separators=(',', ':'))
    mags = [f['properties']['magnitud'] for f in salida]
    print('%d sismos en Boyacá (%d del SGC, %d del USGS), %s a %s, magnitud %.1f a %.1f' % (
        len(salida), del_catalogo_sgc, len(salida) - del_catalogo_sgc, salida[0]['properties']['fecha'],
        salida[-1]['properties']['fecha'], min(mags), max(mags)))


if __name__ == '__main__':
    main()
