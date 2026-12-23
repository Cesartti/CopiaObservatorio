# -*- coding: utf-8 -*-
"""
Reconstruye las fichas del Observatorio Social que quedaron mal cargadas.

El generador anterior (regen_social.py) leía la primera hoja con ese nombre
(a menudo la de Juventud), sumaba hojas completas sin filtrar, sumaba tasas y
contaba filas como si fueran cifras. Aquí cada ficha dice de qué libro y hoja
sale, con qué filtro y cómo se calcula. No se adivina: lo que no tiene una
forma clara de calcularse queda «En revisión», sin gráfica.

Solo se reescribe una ficha si la cifra cambia. Los conteos de 1 a 4 casos no
se publican.

Uso:
    python scripts/regen_social_v2.py <carpeta database/seeds> [--aplicar]
Sin --aplicar solo informa qué fichas cambiarían.
"""
import collections
import csv
import glob
import io
import json
import os
import re
import sys
import unicodedata

import openpyxl

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from gen_fichas_439 import clase_js  # noqa: E402

sys.stdout.reconfigure(encoding='utf-8')

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
IND = os.path.join(BASE, 'website', 'indicador')
SEMILLAS = sys.argv[1]
APLICAR = '--aplicar' in sys.argv
ANIOS = range(2020, 2027)

LIBROS = {'V': 'VIOLENCIA', 'S': 'SALUD', 'J': 'LINEA JUVENTUD', 'E': 'EDUCACIÓN',
          'F': 'LINEA FAMILIA', 'D': 'LINEA DISCAPACIDAD', 'R': 'RESPONSABILIDAD PENAL'}


def norma(s):
    s = unicodedata.normalize('NFD', str(s if s is not None else '')).encode('ascii', 'ignore').decode()
    return re.sub(r'\s+', ' ', s).strip().lower()


_libros, _hojas = {}, {}


def hoja(libro, nombre):
    """Filas como dict con los encabezados normalizados."""
    if (libro, nombre) not in _hojas:
        if libro not in _libros:
            rutas = [p for p in glob.glob(os.path.join(SEMILLAS, 'BASE DX OBS SOCIAL*.xlsx'))
                     if norma(LIBROS[libro]) in norma(os.path.basename(p))
                     and 'educacion a' not in norma(os.path.basename(p))]
            if len(rutas) != 1:
                raise SystemExit('No se encontró un único libro %s: %s' % (LIBROS[libro], rutas))
            _libros[libro] = openpyxl.load_workbook(rutas[0], read_only=True, data_only=True)
        it = _libros[libro][nombre].iter_rows(values_only=True)
        cab = [norma(c) for c in next(it)]
        filas = [dict(zip(cab, f)) for f in it if any(v not in (None, '') for v in f)]
        # Algunas cargas traen una fila «TOTAL BOYACÁ» entre los municipios: sumarla duplica la cifra.
        _hojas[(libro, nombre)] = [x for x in filas if not any(
            ('municipio' in k or 'muncipio' in k) and norma(v).startswith('total') for k, v in x.items())]
    return _hojas[(libro, nombre)]


def col(fila, *nombres):
    for n in nombres:
        if norma(n) in fila:
            return fila[norma(n)]
    raise KeyError('Falta la columna %s en %s' % (nombres, list(fila)[:12]))


def anio(fila, columna):
    m = re.match(r'\s*((19|20)\d\d)', str(col(fila, columna) or ''))
    return int(m.group(1)) if m else None


def edad(valor):
    t = norma(valor)
    if t.startswith('<') or t.startswith('menor'):
        return 0
    m = re.match(r'(\d+)', t)
    if not m:
        return None
    return 0 if 'mes' in t or 'dia' in t else int(m.group(1))


def numero(v):
    if isinstance(v, (int, float)):
        return float(v)
    try:
        return float(str(v).replace(',', '.'))
    except ValueError:
        return 0.0


def joven(columna='EDAD'):
    def es(f):
        if 'uni_med' in f and norma(f['uni_med']) not in ('1', ''):
            return False  # edad en meses o días
        e = edad(col(f, columna))
        return e is not None and 14 <= e <= 28
    return es


def igual(columna, *valores):
    v = {norma(x) for x in valores}
    return lambda f: norma(col(f, columna)) in v


def empieza(columna, texto):
    return lambda f: norma(col(f, columna)).startswith(norma(texto))


INDIGENA = lambda f: norma(col(f, 'ETNIA')).startswith('indigena')
DISCAPACIDAD = lambda f: norma(col(f, 'DISCAPACIDAD')) == 'si'


def sexo_de(f):
    for c in ('sexo final', 'sexo f', 'sexo', 'genero'):
        if c in f:
            t = norma(f[c])
            if t in ('f', 'femenino', 'mujer', 'mujeres'):
                return 'Mujeres'
            if t in ('m', 'masculino', 'hombre', 'hombres'):
                return 'Hombres'
    return None


def reservar(v):
    v = int(round(v))
    return '' if 0 < v < 5 else v


# --------------------------------------------------------------------- tipos

class Pagina:
    def __init__(self, definicion, aviso=''):
        self.definicion, self.aviso, self.graficas = definicion, aviso, []

    def grafica(self, clase, titulo, filas, vertical='Casos', horizontal='Año', desc=''):
        self.graficas.append({'clase': clase, 'titulo': titulo, 'filas': filas,
                              'v': vertical, 'h': horizontal, 'desc': desc, 'extra': None})


def conteo(libro, nombre, col_anio, filtros=(), suma=None, definicion='', aviso='', unidad='Casos', sexo=True, hasta=2026, con_ceros=True):
    """Casos (o suma de una columna) por año; con desagregación por sexo si la hay."""
    filas = hoja(libro, nombre)
    validos = filas if con_ceros else [f for f in filas if all(x(f) for x in filtros)]
    cubre = sorted({a for a in (anio(f, col_anio) for f in validos) if a in ANIOS and a <= hasta})
    total, por_sexo = collections.Counter(), collections.defaultdict(collections.Counter)
    for f in filas:
        a = anio(f, col_anio)
        if a not in cubre or not all(x(f) for x in filtros):
            continue
        v = numero(col(f, suma)) if suma else 1
        total[a] += v
        s = sexo_de(f)
        if s:
            por_sexo[a][s] += v
    if cubre and cubre[-1] == 2026:
        aviso = (aviso + ' 2026 es parcial.').strip()
    p = Pagina(definicion, aviso)
    serie = {a: total.get(a, 0) for a in cubre}
    reservados = sum(1 for v in serie.values() if 0 < v < 5)
    con_datos = sum(1 for v in serie.values() if v)
    if not con_datos:
        return None
    if reservados * 2 > con_datos:
        t = sum(serie.values())
        p.grafica('Table', 'Total del periodo', [['Territorio', 'Periodo', unidad],
                  ['Boyacá', '%d a %d' % (cubre[0], cubre[-1]), int(round(t)) if t >= 5 else 'Menos de 5']],
                  unidad, desc='Son muy pocos casos al año para publicarlos por separado.')
        return p
    p.grafica('LineChart' if len(serie) >= 4 else 'ColumnChart', 'Boyacá por año',
              [['Año', 'Boyacá']] + [[a, reservar(v)] for a, v in serie.items()], unidad)
    if sexo and por_sexo:
        tabla = [['Año', 'Mujeres', 'Hombres']]
        for a in cubre:
            m, h = reservar(por_sexo[a]['Mujeres']), reservar(por_sexo[a]['Hombres'])
            if m == '' or h == '':
                m = h = ''  # con el total a la vista, ocultar solo uno permitiría deducirlo
            tabla.append([a, m, h])
        if any(f[1] != '' for f in tabla[1:]):
            p.grafica('ColumnChart', 'Por sexo', tabla, unidad)
    return p


def afiliacion(libro, nombre, razon, definicion, filtros=()):
    """Afiliados (suma) o cobertura (afiliados/población) con el último mes de cada año."""
    filas = hoja(libro, nombre)
    mes = collections.defaultdict(set)
    for f in filas:
        mes[anio(f, 'AÑO')].add(norma(col(f, 'MES')))
    usar = {a: ('diciembre' if 'diciembre' in m else sorted(m)[0]) for a, m in mes.items() if a in ANIOS}
    num, den = collections.Counter(), collections.Counter()
    for f in filas:
        a = anio(f, 'AÑO')
        if a not in usar or norma(col(f, 'MES')) != usar[a] or not all(x(f) for x in filtros):
            continue
        s = sexo_de(f)
        for clave in ('Total', s):
            num[(a, clave)] += numero(col(f, 'Pob Salud' if razon else 'POBLACION'))
            if razon:
                den[(a, clave)] += numero(col(f, 'Pob Dane'))
    parcial = ', '.join(str(a) for a, m in sorted(usar.items()) if m != 'diciembre')
    p = Pagina(definicion, ('En %s el corte es de mayo.' % parcial) if parcial else '')
    valor = (lambda a, k: round(100 * num[(a, k)] / den[(a, k)], 1)) if razon else (lambda a, k: int(num[(a, k)]))
    unidad = 'Porcentaje' if razon else 'Personas'
    p.grafica('LineChart', 'Boyacá por año', [['Año', 'Boyacá']] + [[a, valor(a, 'Total')] for a in sorted(usar)], unidad)
    p.grafica('ColumnChart', 'Por sexo', [['Año', 'Mujeres', 'Hombres']]
              + [[a, valor(a, 'Mujeres'), valor(a, 'Hombres')] for a in sorted(usar)], unidad)
    return p


def promedio_municipal(nombre, columna, definicion, filtros=(), niveles='NIVEL'):
    """Tasas: promedio simple de lo que registra cada municipio (no se suman)."""
    acum = collections.defaultdict(list)
    for f in hoja('E', nombre):
        a, v = anio(f, 'AÑO'), col(f, columna)
        if (a in ANIOS and isinstance(v, (int, float))
                and all(x(f) for x in filtros)):
            acum[(a, str(col(f, niveles)).strip().capitalize())].append(float(v))
    anios = sorted({a for a, _ in acum})
    orden = ['Total', 'Preescolar', 'Primaria', 'Secundaria', 'Media']
    niv = [n for n in orden if any(k[1] == n for k in acum)]
    p = Pagina(definicion, 'Es el promedio simple de los municipios, no la tasa departamental oficial.')
    p.grafica('LineChart', 'Promedio de los municipios por nivel', [['Año'] + niv] + [
        [a] + [round(100 * sum(acum[(a, n)]) / len(acum[(a, n)]), 1) for n in niv] for a in anios], 'Porcentaje')
    return p


def sumas(libro, nombre, columnas, definicion, unidad, filtros=()):
    """Suma de una o varias columnas por año (una serie por columna)."""
    acum = collections.Counter()
    for f in hoja(libro, nombre):
        a = anio(f, 'AÑO')
        if a in ANIOS and all(x(f) for x in filtros):
            for c in columnas:
                acum[(a, c)] += numero(col(f, c))
    anios = sorted({a for a, _ in acum})
    p = Pagina(definicion)
    p.grafica('LineChart', 'Boyacá por año', [['Año'] + list(columnas.values())]
              + [[a] + [reservar(acum[(a, c)]) for c in columnas] for a in anios], unidad)
    return p


def suma_por_grupo(libro, nombre, grupo, valor, definicion, unidad, filtros=(), personas=True):
    """Una serie por cada valor de la columna «grupo»."""
    acum = collections.Counter()
    for f in hoja(libro, nombre):
        a = anio(f, 'AÑO')
        if a in ANIOS and all(x(f) for x in filtros):
            acum[(a, str(col(f, grupo)).strip().capitalize())] += numero(col(f, valor))
    anios = sorted({a for a, _ in acum})
    grupos = sorted({g for _, g in acum})
    p = Pagina(definicion)
    p.grafica('ColumnChart', 'Boyacá por año', [['Año'] + grupos]
              + [[a] + [reservar(acum[(a, g)]) if personas else int(acum[(a, g)]) for g in grupos]
                 for a in anios], unidad)
    return p


def saber():
    acum = collections.defaultdict(list)
    for f in hoja('E', 'PRUEBAS SABER'):
        a = anio(f, 'AÑO')
        if a in ANIOS:
            acum[(a, str(col(f, 'Clasificación')).strip())].append(numero(col(f, 'Puntaje')))
    anios = sorted({a for a, _ in acum})
    areas = sorted({g for _, g in acum}, key=lambda g: (g != 'Promedio Puntaje Global', g))
    p = Pagina('Puntajes de las pruebas Saber 11 en Boyacá.',
               'Es el promedio simple de los municipios.')
    global_ = areas[0]
    p.grafica('LineChart', 'Puntaje global', [['Año', 'Boyacá']]
              + [[a, round(sum(acum[(a, global_)]) / len(acum[(a, global_)]), 1)] for a in anios], 'Puntos')
    resto = areas[1:]
    p.grafica('LineChart', 'Por área', [['Año'] + resto] + [
        [a] + [round(sum(acum[(a, g)]) / len(acum[(a, g)]), 1) if acum[(a, g)] else '' for g in resto]
        for a in anios], 'Puntos')
    return p


def pae():
    p = suma_por_grupo('E', 'PAE', 'INDICADOR', 'CANTIDAD', 'Programa de Alimentación Escolar en Boyacá.',
                       'Estudiantes', (lambda f: 'raciones' not in norma(col(f, 'INDICADOR')),))
    p.graficas[0]['titulo'] = 'Estudiantes'
    r = suma_por_grupo('E', 'PAE', 'INDICADOR', 'CANTIDAD', '', 'Raciones',
                       (lambda f: 'raciones' in norma(col(f, 'INDICADOR')),))
    r.graficas[0]['titulo'] = 'Raciones entregadas'
    p.graficas += r.graficas
    return p


def pobreza_sexo():
    d = {(anio(f, 'Año'), col(f, 'Sexo')): numero(col(f, 'Total'))
         for f in hoja('F', 'Pob Multidimensional sexo') if norma(col(f, 'Departamento')) == 'boyaca'}
    anios = sorted({a for a, _ in d})
    p = Pagina('Porcentaje de personas en pobreza multidimensional en Boyacá según si quien encabeza el hogar es '
               'hombre o mujer (DANE).')
    p.grafica('ColumnChart', 'Boyacá', [['Año', 'Jefatura femenina', 'Jefatura masculina']]
              + [[a, d.get((a, 'Mujer'), ''), d.get((a, 'Hombre'), '')] for a in anios], 'Porcentaje')
    return p


def pobreza_departamentos():
    d = {(anio(f, 'Año'), str(col(f, 'Departamento')).strip(), col(f, 'Sexo')): numero(col(f, 'Total'))
         for f in hoja('F', 'Pob Multidimensional sexo')}
    anios = sorted({k[0] for k in d})
    deps = sorted({k[1] for k in d}, key=lambda x: (x != 'Boyacá', x))
    p = Pagina('Pobreza multidimensional de Boyacá frente a los departamentos vecinos (DANE).')
    for sexo, titulo in (('Mujer', 'Hogares con jefatura femenina'), ('Hombre', 'Hogares con jefatura masculina')):
        p.grafica('LineChart', titulo, [['Año'] + deps]
                  + [[a] + [d.get((a, x, sexo), '') for x in deps] for a in anios], 'Porcentaje')
    return p


def encuesta(nombre, col_grupo, grupo, col_sub, col_clase, col_area, definicion):
    """Encuesta de calidad de vida: tabla de Boyacá por año y comparación con el país."""
    filas = [f for f in hoja('F', nombre) if norma(col(f, col_grupo)).startswith(norma(grupo))]
    subs = {norma(col(f, col_sub)) for f in filas}
    datos, etiquetas = {}, collections.OrderedDict()
    for f in filas:
        if col_area and norma(col(f, col_area)) != 'total':
            continue
        dep = norma(col(f, 'Departamento'))
        if dep not in ('boyaca', 'total nacional'):
            continue
        unidad = str(col(f, 'Unidad de medida', 'UNIDAD')).strip()
        sub = str(col(f, col_sub)).strip()
        clase = str(col(f, col_clase)).strip() if col_clase else ''
        clave = (norma(sub), norma(clase), norma(unidad))
        texto = clase or sub
        if clase and len(subs) > 1:
            texto = sub + ': ' + clase
        etiquetas[clave] = '%s (%s)' % (texto, unidad.lower())
        datos[(clave, dep, anio(f, 'Año'))] = round(numero(col(f, 'Valor')), 1)
    anios = sorted({k[2] for k in datos})
    ultimo = anios[-1]
    p = Pagina(definicion, 'Encuesta Nacional de Calidad de Vida del DANE.')
    p.grafica('Table', 'Boyacá por año', [['Indicador'] + [str(a) for a in anios]] + [
        [t] + [datos.get((k, 'boyaca', a), '') for a in anios] for k, t in etiquetas.items()], '', 'Indicador')
    p.grafica('Table', 'Boyacá y Colombia en %d' % ultimo, [['Indicador', 'Boyacá', 'Colombia']] + [
        [t, datos.get((k, 'boyaca', ultimo), ''), datos.get((k, 'total nacional', ultimo), '')]
        for k, t in etiquetas.items() if (k, 'boyaca', ultimo) in datos], '', 'Indicador')
    return p


def certificados():
    p = conteo('D', 'Certificados Discap', 'Año', definicion='Certificados de discapacidad expedidos en Boyacá.',
               unidad='Certificados')
    filas = hoja('D', 'Certificados Discap')
    completos = sorted({a for a in (anio(f, 'Año') for f in filas) if a in ANIOS})
    u = completos[-1]
    mun = collections.Counter(str(col(f, 'Municipio Residencia')).strip().title() for f in filas
                              if anio(f, 'Año') == u)
    p.grafica('Table', 'Por municipio en %d' % u, [['Municipio', 'Certificados']]
              + [[m, v] for m, v in mun.most_common() if v >= 5], 'Certificados', 'Municipio',
              'No se listan los municipios con menos de 5.')
    return p


# ------------------------------------------------------------------ las fichas

REPETIDOS = ('La base trae registros idénticos repetidos que el equipo debe confirmar; '
             'se cuentan como vienen.')
CONFLICTO = ('Víctimas registradas en Boyacá según el año en que declararon; el hecho pudo ocurrir '
             'en otro año o departamento.')


# ------------------------------------- confirmadas por el equipo (dic 2026)

def muertes_maternas(anuales, total, definicion):
    """Cifras de Salud entregadas por el equipo, ya con la regla de menos de 5 (el repositorio es público)."""
    p = Pagina(definicion, 'Las cifras de 1 a 4 casos no se publican.')
    p.grafica('Table', 'Boyacá por año', [['Periodo', 'Muertes']]
              + [['Año %d' % (2020 + i), v] for i, v in enumerate(anuales[:-1])]
              + [['Enero a junio de 2026', anuales[-1]], ['Total 2020 a 2025', total]], 'Muertes', 'Periodo')
    return p


def tasa_publicada(nombre, series, definicion):
    """Tasas que publican las secretarías de educación: promedio simple de los municipios.
    No se suman grupos ni se publica por municipio."""
    filas = hoja('E', nombre)
    anios = sorted({a for a in (anio(f, 'AÑO') for f in filas) if a in ANIOS})

    def media(a, columna, tipo):
        v = [float(col(f, columna)) for f in filas if anio(f, 'AÑO') == a
             and (tipo is None or norma(col(f, 'TIPO COBERTURA')) == tipo)
             and isinstance(col(f, columna), (int, float))]
        return round(100 * sum(v) / len(v), 2) if v else ''

    p = Pagina(definicion, 'Cada año es el promedio simple de las tasas municipales; como no se tiene el '
                           'denominador, no es la tasa departamental oficial.')
    p.grafica('LineChart', 'Promedio de los municipios',
              [['Año'] + [t for t, _, _ in series]]
              + [[a] + [media(a, c, tipo) for _, c, tipo in series] for a in anios], 'Porcentaje')
    return p


def fichas():
    f = {}
    m5 = 'Menos de 5'
    f[2136] = lambda: muertes_maternas(['5 casos', m5, '6 casos', m5, m5, m5, m5], '24 casos',
                                       'Muertes maternas en Boyacá según la Secretaría de Salud.')
    f[2530] = lambda: muertes_maternas([m5, m5, m5, m5, m5, m5, '0 casos'], '12 casos',
                                       'Muertes maternas de mujeres de 14 a 28 años según la Secretaría de Salud.')
    cet, ret = 'COBERTURA ETNIA DISCAP', 'REPITENCIA DISC ETN'
    for cod, tipo in ((2203, 'neta'), (2204, 'bruta')):
        f[cod] = lambda t=tipo: tasa_publicada(cet, [('Con discapacidad', 'DISCAPACIDAD', t), ('Grupos étnicos', 'ETNIA', t)],
                                               'Tasa de cobertura %s publicada por las secretarías de educación, por discapacidad y grupo étnico.' % t)
    f[2602] = lambda: tasa_publicada(cet, [('Cobertura neta', 'DISCAPACIDAD', 'neta'), ('Cobertura bruta', 'DISCAPACIDAD', 'bruta')],
                                     'Tasa de cobertura de la población con discapacidad publicada por las secretarías de educación.')
    f[2210] = lambda: tasa_publicada(ret, [('Con discapacidad', 'DISCAPACIDAD', None), ('Grupos étnicos', 'ETNIA', None)],
                                     'Tasa de repitencia publicada por las secretarías de educación, por discapacidad y grupo étnico.')
    f[2603] = lambda: tasa_publicada(ret, [('Con discapacidad', 'DISCAPACIDAD', None)],
                                     'Tasa de repitencia de la población con discapacidad publicada por las secretarías de educación.')
    ml = 'MEDICINA LEGAL MUERTES'
    muertes = [(2002, 2503, 'ACCIDENTE DE TRANSPORTE', 'ACCIDENTE DE TRANSPORTE', 'Muertes por accidente de transporte'),
               (2003, 2502, 'PRESUNTOS HOMICIDIOS', 'HOMICIDIO', 'Presuntos homicidios'),
               (2004, 2505, 'MUERTE ACCIDENTAL', 'MUERTE ACCIDENTAL', 'Muertes violentas accidentales'),
               (2005, 2507, 'SUICIDIO', 'SUICIDIO', 'Suicidios'),
               (2006, 2506, 'MUERTE SIN DETERMINAR', 'MUERTE SIN DETERMINAR', 'Muertes violentas sin determinar'),
               (2007, 2504, 'INDETERMINADA', 'INDETERMINADA', 'Muertes violentas indeterminadas')]
    for total, jov, manera, manera_j, que in muertes:
        f[total] = lambda m=manera, q=que: conteo('V', ml, 'AÑO DE RADICADO', (igual('MANERA DE MUERTE DEFINITIVA', m),),
                                                  definicion=q + ' en Boyacá según Medicina Legal.')
        f[jov] = lambda m=manera_j, q=que: conteo('J', ml, 'AÑO DE RADICADO', (
            igual('MANERA DE MUERTE DEFINITIVA', m), joven('EDAD CALCULADA EN AÑOS')),
            definicion=q + ' de personas de 14 a 28 años según Medicina Legal.')
    f[2802] = lambda: conteo('S', ml, 'AÑO DE RADICADO', definicion='Suicidios en Boyacá según Medicina Legal.')

    f[2001] = lambda: conteo('V', 'Feminicidios', 'AÑO', definicion='Feminicidios registrados en Boyacá.', sexo=False)
    f[2501] = lambda: conteo('J', 'Feminicidios', 'AÑO', definicion='Feminicidios de mujeres de 14 a 28 años.', sexo=False)

    f[2016] = lambda: conteo('V', 'Intento Suicidios', 'AÑO', definicion='Intentos de suicidio notificados en Boyacá.')
    f[2801] = lambda: conteo('S', 'Intento Suicidios SM', 'AÑO NOTIFICACIÓN',
                             definicion='Intentos de suicidio notificados en Boyacá (salud mental).')
    f[2513] = lambda: conteo('J', 'Intento Suicidios', 'AÑO NOTIFICACIÓN', (joven('EDAD_'),),
                             definicion='Intentos de suicidio de personas de 14 a 28 años.')
    f[2608] = lambda: conteo('D', 'Intento Suicidios', 'AÑO NOTIFICACIÓN',
                             definicion='Intentos de suicidio de personas con discapacidad.')
    f[2916] = lambda: conteo('V', 'Intento Suicidios', 'AÑO', (INDIGENA,),
                             definicion='Intentos de suicidio de población indígena.')

    conflicto = [(2017, 2514, 'DELITOS CONTRA', 'Delitos contra la libertad e integridad sexual'),
                 (2018, 2515, 'DESAPARICION', 'Desaparición forzada'),
                 (2019, 2517, 'MINAS', 'Minas antipersonal y artefactos explosivos'),
                 (2020, 2516, 'SECUESTRO', 'Secuestro')]
    for total, jov, hv, que in conflicto:
        f[total] = lambda h=hv, q=que: conteo('V', 'Vic Conflicto Armado', 'AÑO DECLARACION', (empieza('H_V', h),),
                                              definicion=q + ' en el conflicto armado. ' + CONFLICTO, sexo=False)
        f[jov] = lambda h=hv, q=que: conteo('J', 'Vic Conflicto Armado', 'AÑO DECLARACION', (empieza('H_V', h),),
                                            definicion=q + ' en el conflicto armado, población joven. ' + CONFLICTO,
                                            sexo=False)

    f[2100] = lambda: afiliacion('S', 'Cobertura Af', True, 'Porcentaje de la población afiliada al sistema de salud.')
    f[2101] = lambda: afiliacion('S', 'Afiliados Edad', False, 'Personas afiliadas al sistema de salud (SGSSS).')
    f[2519] = lambda: afiliacion('J', 'Cobertura Af', True,
                                 'Porcentaje de la población de 14 a 28 años afiliada a salud.', (joven(),))
    f[2520] = lambda: afiliacion('J', 'Afiliados Edad', False,
                                 'Personas de 14 a 28 años afiliadas a salud.', (joven(),))

    f[2102] = lambda: conteo('S', 'MME', 'AÑO', definicion='Casos de morbilidad materna extrema.', aviso=REPETIDOS,
                             sexo=False)
    f[2529] = lambda: conteo('J', 'MME', 'AÑO', (joven(),), aviso=REPETIDOS, sexo=False,
                             definicion='Morbilidad materna extrema en mujeres de 14 a 28 años.')
    f[2907] = lambda: conteo('S', 'MME', 'AÑO', (INDIGENA,), sexo=False,
                             definicion='Morbilidad materna extrema en población indígena.')

    materno = [(2103, 2900, 2605, 'DESNUTRICION AGUDA', 'Casos de desnutrición aguda en menores de 5 años', True),
               (2117, 2906, None, 'MUJERES DE 10 A 14', 'Niñas de 10 a 14 años embarazadas o que han sido madres', False),
               (2119, 2910, None, 'NACIDOS VIVOS', 'Nacidos vivos', True),
               (2120, 2909, None, 'BAJO PESO AL NACER', 'Niñas y niños con bajo peso al nacer', True),
               (2122, 2911, None, 'NACIDOS VIVOS CON 4', 'Nacidos vivos con 4 o más controles prenatales', True)]
    for total, ind, disc, tipo, que, sx in materno:
        sel = igual('TIPO', tipo) if tipo == 'NACIDOS VIVOS' else empieza('TIPO', tipo)
        args = dict(suma='NUMERO NACIDOS VIVOS', sexo=sx)
        f[total] = lambda s=sel, q=que, a=args: conteo('S', 'Materno inf', 'AÑO', (s,), definicion=q + ' en Boyacá.', **a)
        f[ind] = lambda s=sel, q=que, a=args: conteo('S', 'Materno inf', 'AÑO', (s, INDIGENA),
                                                     definicion=q + ' en población indígena.', **a)
        if disc:
            f[disc] = lambda s=sel, q=que, a=args: conteo('S', 'Materno inf', 'AÑO', (s, DISCAPACIDAD),
                                                          definicion=q + ' con discapacidad.', **a)

    f[2104] = lambda: conteo('S', 'Cancer Infantil', 'AÑO', suma='NUMERO DE CASOS POR CANCER INFANTIL',
                             definicion='Casos de cáncer infantil notificados.')
    for cod, tipo in ((2105, 'Leucemia linfoide aguda'), (2106, 'Leucemia mieloide aguda')):
        f[cod] = lambda t=tipo: conteo('S', 'Leucemia', 'AÑO', (
            igual('TIPO LEUCEMIA PEDIATRICA (Linfoide o Mieloide)', t),), suma='NUMERO DE CASOS',
            definicion=t + ' en menores de 18 años.')

    vectores = {2107: (2521, 2901, ['Chagas'], 'Enfermedad de Chagas'),
                2108: (None, None, ['Chikunguña'], 'Chikunguña'),
                2109: (2522, 2902, ['Dengue'], 'Dengue'),
                2110: (None, None, ['MALARIA ASOCIADA (FORMAS MIXTAS)'], 'Malaria asociada (formas mixtas)'),
                2111: (None, None, ['MALARIA COMPLICADA'], 'Malaria complicada'),
                2112: (None, None, ['MALARIA FALCIPARUM'], 'Malaria falciparum'),
                2113: (None, None, ['MALARIA VIVAX'], 'Malaria vivax')}
    malaria = ['MALARIA VIVAX', 'MALARIA COMPLICADA', 'MALARIA FALCIPARUM', 'MALARIA ASOCIADA (FORMAS MIXTAS)']

    def vector(libro, tipos, que, extra=(), d=''):
        return lambda: conteo(libro, 'Trasmitido x vec', 'AÑO', (igual('Tipo enfermedad', *tipos),) + extra,
                              definicion=que + d + '.', aviso=REPETIDOS)

    for total, (jov, ind, tipos, que) in vectores.items():
        f[total] = vector('S', tipos, 'Casos de ' + que)
        if jov and que != 'Chikunguña':
            f[jov] = vector('S', tipos, que, (joven(),), ' en población de 14 a 28 años')
            f[ind] = vector('S', tipos, que, (INDIGENA,), ' en población indígena')
    f[2523] = vector('S', malaria, 'Malaria', (joven(),), ' en población de 14 a 28 años')
    f[2903] = vector('S', malaria, 'Malaria', (INDIGENA,), ' en población indígena')
    f[2604] = vector('D', ['Dengue'], 'Dengue', (), ' en población con discapacidad')

    def infecciosa(libro, sel, que, extra=()):
        return lambda: conteo(libro, 'Enf infecciosas', 'AÑO', (sel,) + extra, definicion=que + '.', aviso=REPETIDOS)

    pulmonar = igual('Tipo', 'Pulmonar')
    extrap = igual('Tipo', 'Extra Pulmonar')
    varicela = igual('Tipo', 'Varicela')
    tb = igual('Tipo', 'Pulmonar', 'Extra Pulmonar')
    f[2114] = infecciosa('S', extrap, 'Casos de tuberculosis extrapulmonar')
    f[2115] = infecciosa('S', pulmonar, 'Casos de tuberculosis pulmonar')
    f[2116] = infecciosa('S', varicela, 'Casos de varicela')
    f[2524] = infecciosa('S', extrap, 'Tuberculosis extrapulmonar en población de 14 a 28 años', (joven(),))
    f[2525] = infecciosa('S', pulmonar, 'Tuberculosis pulmonar en población de 14 a 28 años', (joven(),))
    f[2526] = infecciosa('S', varicela, 'Varicela en población de 14 a 28 años', (joven(),))
    f[2904] = infecciosa('S', tb, 'Tuberculosis en población indígena', (INDIGENA,))
    f[2905] = infecciosa('S', varicela, 'Varicela en población indígena', (INDIGENA,))
    f[2606] = infecciosa('D', tb, 'Tuberculosis en población con discapacidad')

    f[2118] = lambda: conteo('S', 'Fecundidad', 'AÑO', suma='CASOS', sexo=False,
                             definicion='Nacidos vivos de mujeres de 15 a 19 años.')
    f[2528] = lambda: conteo('J', 'Fecundidad 14 A 19', 'AÑO', suma='CASOS', sexo=False,
                             definicion='Nacidos vivos de mujeres de 14 a 19 años.')
    f[2121] = lambda: conteo('S', 'Partos atend perso calif', 'AÑO', suma='CASOS', sexo=False,
                             definicion='Partos atendidos por personal calificado.')
    f[2908] = lambda: conteo('S', 'Partos atend perso calif', 'AÑO', (INDIGENA,), suma='CASOS', sexo=False,
                             definicion='Partos de población indígena atendidos por personal calificado.')

    vacunas = {2123: ('ANTIPOLIO', 'antipolio, tercera dosis'), 2124: ('BCG', 'BCG en nacidos vivos'),
               2126: ('NEUMOCOCO', 'neumococo, dos dosis'), 2127: ('PENTAVALENTE', 'pentavalente, tres dosis'),
               2129: ('TRIPLE VIRAL', 'triple viral'), 2130: ('GESTANTES CON DPT', 'DPT acelular en gestantes')}
    for cod, (tipo, que) in vacunas.items():
        f[cod] = lambda t=tipo, q=que: conteo('S', 'Vacunación', 'AÑO', (empieza('TIPO VACUNA', t),), suma='Total', con_ceros=False,
                                              unidad='Dosis', sexo=False, definicion='Vacunados con ' + q + '.')
    f[2125] = fiebre_amarilla

    casos_desn = 'NUMERO DE CASOS MORTALIDAD POR DESNUTRICIÓN'
    casos_5 = 'NUMERO DE CASOS MORTALIDAD MENORES 5 AÑOS'
    f[2131] = lambda: conteo('S', 'Mortalidad x Desnut', 'AÑO', suma=casos_desn,
                             definicion='Muertes por desnutrición en menores de 5 años.')
    f[2912] = lambda: conteo('S', 'Mortalidad x Desnut', 'AÑO', (INDIGENA,), suma=casos_desn,
                             definicion='Muertes por desnutrición en menores de 5 años indígenas.')
    f[2132] = lambda: conteo('S', 'Mortalidad <5', 'AÑO', suma=casos_5, aviso='La carga de 2026 es distinta a las anteriores y está por confirmar; no se grafica.', hasta=2025, definicion='Muertes de menores de 5 años.')
    f[2133] = lambda: conteo('S', 'Mortalidad <5', 'AÑO', (empieza('EDAD', 'Menor a 1'),), suma=casos_5,
                             aviso='La carga de 2026 es distinta a las anteriores y está por confirmar; no se grafica.', hasta=2025, definicion='Muertes de menores de 1 año.')
    f[2913] = lambda: conteo('S', 'Mortalidad <5', 'AÑO', (INDIGENA,), suma=casos_5,
                             aviso='La carga de 2026 es distinta a las anteriores y está por confirmar; no se grafica.', hasta=2025, definicion='Muertes de menores de 5 años indígenas.')
    tm = 'TIPO MORTALIDAD (Perinatal o Neonatal)'
    f[2134] = lambda: conteo('S', 'Mort Perinatal y Neonatal', 'AÑO', (igual(tm, 'Mortalidad Neonatal'),),
                             suma='NUMERO DE CASOS', definicion='Muertes neonatales.', sexo=False)
    f[2135] = lambda: conteo('S', 'Mort Perinatal y Neonatal', 'AÑO', (igual(tm, 'Mortalidad Perinatal'),),
                             suma='NUMERO DE CASOS', definicion='Muertes perinatales.', sexo=False)
    f[2914] = lambda: conteo('S', 'Mort Perinatal y Neonatal', 'AÑO', (INDIGENA,), suma='NUMERO DE CASOS',
                             definicion='Muertes perinatales y neonatales en población indígena.', sexo=False)
    ira = 'NUMERO DE CASOS MORTALIDAD POR IRA MENORES DE 5 AÑOS'
    f[2137] = lambda: conteo('S', 'Mortalidad ERA', 'AÑO', suma=ira,
                             definicion='Muertes por infección respiratoria aguda en menores de 5 años.')
    f[2915] = lambda: conteo('S', 'Mortalidad ERA', 'AÑO', (INDIGENA,), suma=ira,
                             definicion='Muertes por infección respiratoria en menores de 5 años indígenas.')
    f[2138] = lambda: conteo('S', 'Mortalidad SIVIGILA', 'año', (empieza('Mortalidad', 'Mortalidad por EDA'),),
                             definicion='Muertes por enfermedad diarreica aguda en menores de 5 años.')
    f[2139] = lambda: conteo('S', 'Mortalidad VIH', 'AÑO', definicion='Muertes por VIH.')
    f[2527] = lambda: conteo('J', 'Mortalidad VIH', 'AÑO', (joven(),), definicion='Muertes por VIH de 14 a 28 años.')
    f[2140] = lambda: conteo('S', 'Mortalidad Prematura', 'AÑO', suma=(
        'NUMERO DE CASOS MORTALIDAD PREMATURA DE LAS ENFERMEDADES CRÓNICAS DE LAS VÍAS RESPIRATORIAS INFERIORES'),
        definicion='Muertes prematuras por enfermedades crónicas de las vías respiratorias inferiores.')

    bruta, neta = igual('TIPO COBERTURA', 'BRUTA'), igual('TIPO COBERTURA', 'NETA')
    f[2201] = lambda: promedio_municipal('COBERTURA', 'TASA', 'Cobertura escolar bruta por nivel.', (bruta,))
    f[2202] = lambda: promedio_municipal('COBERTURA', 'TASA', 'Cobertura escolar neta por nivel.', (neta,))
    f[2207] = lambda: promedio_municipal('D APROBACIÓN', 'APROBACIÓN', 'Tasa de aprobación escolar por nivel.')
    f[2208] = lambda: promedio_municipal('REPROBACION', 'REPROBACIÓN', 'Tasa de reprobación escolar por nivel.')
    f[2209] = lambda: promedio_municipal('REPITENCIA', 'TASA', 'Tasa de repitencia escolar por nivel.')
    f[2211] = lambda: promedio_municipal('DESERCIÓN', 'TASA', 'Tasa de deserción intra-anual por nivel.')
    f[2205] = lambda: suma_por_grupo('E', 'MATRICULADOS NIVEL', 'NIVEL', 'MATRICULADOS',
                                     'Estudiantes matriculados por nivel.', 'Estudiantes')
    f[2206] = lambda: sumas('E', 'MATRICULADOS DISC ETNIA', {'DISCAPACIDAD': 'Con discapacidad', 'ETNIA': 'De grupos étnicos'},
                            'Estudiantes matriculados con discapacidad y de grupos étnicos.', 'Estudiantes')
    f[2601] = lambda: sumas('E', 'MATRICULADOS DISC ETNIA', {'DISCAPACIDAD': 'Con discapacidad'},
                            'Estudiantes matriculados con discapacidad.', 'Estudiantes')
    f[2212] = saber
    f[2213] = lambda: suma_por_grupo('E', 'INFRAESTRUCTURA', 'INDICADOR', 'AULAS NUEVAS',
                                     'Aulas y laboratorios intervenidos en instituciones educativas.', 'Espacios',
                                     personas=False)
    f[2215] = pae

    f[2701] = pobreza_sexo
    f[2712] = pobreza_departamentos
    for cod, grupo, que in ((2702, 'Conformación de hogares', 'Cómo están conformados los hogares.'),
                            (2703, 'Servicios del hogar', 'Servicios y prácticas de los hogares.'),
                            (2704, 'Tenencia de bienes y servicios', 'Bienes, servicios y tenencia de vivienda.'),
                            (2705, 'Déficit habitacional', 'Hogares en déficit habitacional.'),
                            (2706, 'Percepción', 'Cómo perciben los hogares su situación económica.')):
        f[cod] = lambda g=grupo, q=que: encuesta('ECV', 'Categoría', g, 'Descripción', 'Clasificación', 'Área', q)
    for cod, grupo, que in ((2708, 'Viviendas, hogares campesinos', 'Viviendas y hogares campesinos.'),
                            (2709, 'Hogares por tenencia de vivienda', 'Tenencia de vivienda de los hogares campesinos.'),
                            (2710, 'Hogares por tipo de servicio sanitario', 'Servicio sanitario de los hogares campesinos.'),
                            (2711, 'Hogares por acceso a servicios', 'Servicios públicos en hogares campesinos.')):
        f[cod] = lambda g=grupo, q=que: encuesta('ECV HCAMP', 'INDICADOR', g, 'CATEGORIA', None, None, q)

    f[2300] = lambda: conteo('R', 'Adolescentes Aprendidos', 'AÑO HECHO', definicion='Adolescentes aprehendidos en Boyacá.',
                             sexo=False) if False else aprehendidos()
    f[2301] = lambda: conteo('R', 'Consejo Adolescentes', 'año', sexo=False, unidad='Casos',
                             definicion='Casos de adolescentes en juzgados según el Consejo Superior de la Judicatura.')
    f[2607] = certificados
    return f


def fiebre_amarilla():
    def parte(edades):
        return conteo('S', 'Vacunación', 'AÑO', (lambda x: norma(col(x, 'TIPO VACUNA')).startswith('fiebre amarilla')
                      and edades in norma(col(x, 'TIPO VACUNA')),), suma='Total', unidad='Dosis', sexo=False,
                      con_ceros=False, definicion='Niñas y niños vacunados contra la fiebre amarilla. En los años '
                      'recientes la vacuna se aplica de los 9 a los 23 meses y se registra aparte.')
    p, r = parte('< 1'), parte('9 a 23')
    p.graficas[0]['titulo'] = 'Menores de 1 año'
    r.graficas[0]['titulo'] = 'De 9 a 23 meses'
    p.graficas += r.graficas
    return p


def aprehendidos():
    total = collections.Counter(anio(x, 'Calend.FECHA_HECHO') for x in hoja('R', 'Adolescentes Aprendidos'))
    p = Pagina('Adolescentes aprehendidos en Boyacá según la Policía Nacional.',
               'El último año puede estar incompleto.')
    anios = sorted(a for a in total if a and a >= 2015)
    p.grafica('LineChart', 'Boyacá por año', [['Año', 'Boyacá']] + [[a, reservar(total[a])] for a in anios], 'Personas')
    return p


# Fichas sin una forma clara de calcularlas con lo que hay en los libros.
EN_REVISION = {}


# ------------------------------------------------------------------ escritura

def leer_info(cod):
    d = collections.OrderedDict()
    for linea in io.open(os.path.join(IND, str(cod), 'indicador.info'), encoding='utf-8-sig'):
        k, sep, v = linea.rstrip('\r\n').partition(':')
        if sep:
            d[k] = v
    return d


def actual(cod):
    p = os.path.join(IND, str(cod), '1.csv')
    if not os.path.isfile(p):
        return []
    return [f for f in csv.reader(io.open(p, encoding='utf-8-sig')) if f]


def como_texto(filas):
    def t(v):
        if isinstance(v, float) and v == int(v):
            v = int(v)
        return str(v)
    return [[t(c) for c in f] for f in filas]


def borrar_graficas(carpeta):
    """Quita las gráficas anteriores y devuelve cuántas había."""
    antes = 0
    for n in os.listdir(carpeta):
        m = re.fullmatch(r'(\d+)\.csv', n)
        if m:
            antes = max(antes, int(m.group(1)))
        if re.fullmatch(r'\d+\.(csv|info)|display\.js', n):
            os.remove(os.path.join(carpeta, n))
    return antes


def tapar(carpeta, desde, hasta):
    """El despliegue no borra archivos: un CSV que sobra se sobrescribe vacío."""
    for n in range(desde, hasta + 1):
        with io.open(os.path.join(carpeta, '%d.csv' % n), 'w', encoding='utf-8', newline='\n') as f:
            f.write('Año,Valor\n')


def escribir(cod, pagina, motivo=None):
    carpeta = os.path.join(IND, str(cod))
    info = leer_info(cod)
    if cod in (2136, 2530):
        info['Fuentes'] = 'Secretaría de Salud Departamental'
    if motivo:
        info['Descripción'] = 'En revisión: la cifra publicada antes estaba mal calculada. ' + motivo
    else:
        info['Descripción'] = (pagina.definicion + ' ' + pagina.aviso).strip()
    with io.open(os.path.join(carpeta, 'indicador.info'), 'w', encoding='utf-8', newline='\n') as f:
        f.write(''.join('%s:%s\n' % kv for kv in info.items()))
    antes = borrar_graficas(carpeta)
    if motivo:
        tapar(carpeta, 1, antes)
        with io.open(os.path.join(carpeta, 'display.js'), 'w', encoding='utf-8', newline='\n') as f:
            f.write('// sin-graficas\n')
        return
    tapar(carpeta, len(pagina.graficas) + 1, antes)
    clases = []
    for n, g in enumerate(pagina.graficas, 1):
        with io.open(os.path.join(carpeta, '%d.csv' % n), 'w', encoding='utf-8', newline='') as f:
            csv.writer(f, lineterminator='\n').writerows(g['filas'])
        with io.open(os.path.join(carpeta, '%d.info' % n), 'w', encoding='utf-8', newline='\n') as f:
            f.write('Titulo:%s\nDescripción:%s\nVertical:%s\nHorizontal:%s\nFuentes:%s\n'
                    % (g['titulo'], g['desc'], g['v'], g['h'], info.get('Fuentes', '')))
        clases.append(clase_js(n, g))
    nombres = ','.join('Chart%d' % i for i in range(1, len(clases) + 1))
    with io.open(os.path.join(carpeta, 'display.js'), 'w', encoding='utf-8', newline='\n') as f:
        f.write('\n\n'.join(clases) + "\n\nclass Display extends AbstractDisplay{\n"
                "\tconstructor(){ super(['corechart','table'],[%s]); }\n}\n" % nombres)


NOTAS = {
    2204: 'En 2022 la base repite el mismo valor para mujeres y hombres; está por confirmar.',
    2602: 'En la cobertura bruta de 2022 la base repite el mismo valor para mujeres y hombres; está por confirmar.',
    2109: 'La base trae muy pocos registros de 2022: ese año parece incompleto.',
    2522: 'La base trae muy pocos registros de 2022: ese año parece incompleto.',
    2902: 'La base trae muy pocos registros de 2022: ese año parece incompleto.',
    2910: 'En 2024 Tunja aparece con 636 nacidos vivos indígenas, un valor atípico por confirmar.',
    2006: 'En 2025 y 2026 la base no registra casos en esta clasificación.',
    2007: 'En 2025 y 2026 la base no registra casos en esta clasificación.',
}


def main():
    informe = []
    for cod, armar in sorted(fichas().items()):
        if not os.path.isfile(os.path.join(IND, str(cod), 'indicador.info')):
            continue
        antes = actual(cod)
        try:
            p = armar()
        except KeyError as e:
            informe.append((cod, 'ERROR', str(e), '', ''))
            continue
        if p is None:
            motivo = 'Los libros del equipo no traen registros para este grupo.'
            if antes:
                informe.append((cod, 'sin registros', '', antes[1:4], ''))
                if APLICAR:
                    escribir(cod, None, motivo)
            continue
        p.aviso = (p.aviso + ' ' + NOTAS.get(cod, '')).strip()
        nuevo = como_texto(p.graficas[0]['filas'])
        if antes[1:] == nuevo[1:]:
            informe.append((cod, 'igual', '', '', ''))
            continue
        informe.append((cod, 'cambia', p.graficas[0]['titulo'], antes[1:], nuevo[1:]))
        if APLICAR:
            escribir(cod, p)
    for cod, motivo in sorted(EN_REVISION.items()):
        if os.path.isfile(os.path.join(IND, str(cod), 'indicador.info')):
            informe.append((cod, 'en revisión', motivo, actual(cod)[1:4], ''))
            if APLICAR:
                escribir(cod, None, motivo)

    cuenta = collections.Counter(i[1] for i in informe)
    print(dict(cuenta))
    for cod, estado, extra, antes, nuevo in informe:
        if estado == 'igual':
            continue
        corto = lambda v: ' '.join(','.join(x[:2]) for x in v[:7]) if v else ''
        print('%s %-13s ANTES %s | AHORA %s %s' % (cod, estado, corto(antes)[:75], corto(nuevo)[:90],
                                                   extra if estado == 'ERROR' else ''))
    print('igual:', ' '.join(str(i[0]) for i in informe if i[1] == 'igual'))


main()
