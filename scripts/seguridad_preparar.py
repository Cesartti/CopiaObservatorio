#!/usr/bin/env python3
"""
Prepara los datos del Observatorio de Seguridad y Convivencia Ciudadana de Boyacá
(indicadores 6000-6109) a partir de lo que publicó el proveedor del micrositio
anterior (encuestas.planseguridadboyaca.co): las 110 hojas de vida en Excel y los
archivos estáticos datos.csv.

Las descargas crudas NUNCA entran al repositorio (traen microdatos: un caso por
fila con edad, relación con el agresor, etnia, discapacidad...). Este script las lee
desde una carpeta externa y escribe SOLO agregados:

  database/seeds/seguridad/seguridad_agregados.xlsx   libro para el tablero nativo
                                                        (database/seeds está en .gitignore)
  website/data/seguridad/descargas/*.csv               descargas públicas (agregadas)
  website/indicador/6000 … 6109/                       carpetas de indicadores (N.csv, N.info, display.js)
  database/migrations/049_observatorio_seguridad.sql   observatorio + 110 hojas de vida

Reglas de protección de datos:
  * Fuentes con microdatos (muertes, violencias, intento de suicidio, homicidios de
    mujeres): solo conteos por año × (sexo | ciclo de vida | mecanismo | municipio).
    Toda celda de 1 a 4 casos se reserva («<5» en las descargas, vacía en gráficas),
    más una supresión complementaria cuando en un grupo queda una sola celda reservada.
  * Encuesta: resultados municipales con menos de 5 respuestas se reservan.
  * Directorios: solo datos institucionales (sede, dirección, teléfono y correo
    institucionales). No hay nombres de personas naturales ni cédulas.

Uso:
  python scripts/seguridad_preparar.py --crudos "C:/ruta/seguridad_crudos"
  (la carpeta debe tener hv/6000.xlsx … hv/6109.xlsx y estaticos/<carpeta>.csv)
"""
import argparse
import collections
import csv
import json
import os
import re
import shutil
import sys
import unicodedata

import openpyxl

RAIZ = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
RESERVA = 5          # celdas con 1..RESERVA-1 casos se reservan
TXT_RESERVA = '<5'

CATEGORIAS = {
    'M2': 'M2 · Protección de la vida e integridad personal',
    'M3': 'M3 · Protección de la mujer, la familia y la niñez',
    'M4': 'M4 · Seguridad ciudadana y economías criminales',
    'M5': 'M5 · Convivencia ciudadana',
    'M6': 'M6 · Respuesta institucional y acceso a la justicia',
    'M7': 'M7 · Capacidad institucional y territorio',
    'M8': 'M8 · Participación ciudadana y percepción',
    'M9': 'M9 · Acciones estratégicas y avance del Plan 2036',
}

# Indicadores cuyas hojas vienen de microdatos sensibles entregados por oficio.
SENSIBLES = {6002, 6003, 6005, 6006, 6007, 6009, 6010, 6011, 6012, 6013}
# En esas fichas solo se publican estas desagregaciones.
HOJAS_PERMITIDAS_SENSIBLES = ('serie anual', 'por sexo', 'por ciclo', 'por municipio', 'por provincia', 'por mecanismo')

# Fuente estática (2.º elemento de «DATASET ESTATICO, X, datos.csv») → entidad, forma de entrega y CSV agregado propio.
ESTATICOS = {
    'muertes': ('Instituto Nacional de Medicina Legal y Ciencias Forenses (INMLCF)', 'seguridad_muertes_violentas.csv'),
    'intento de suicidio': ('Secretaría de Salud de Boyacá · SIVIGILA (evento 356, intento de suicidio)', 'seguridad_intento_suicidio.csv'),
    'violencias': ('Instituto Nacional de Medicina Legal y Ciencias Forenses (INMLCF)', 'seguridad_violencias.csv'),
    'feminicidios': ('Instituto Nacional de Medicina Legal y Ciencias Forenses (INMLCF)', 'seguridad_feminicidios.csv'),
    'llamadas 123': ('Policía Nacional · Sistema Integrado de Emergencias y Seguridad 123 (SIES 123 / SECAD Boyacá)', 'seguridad_llamadas_123_municipio.csv'),
    'rnmc': ('Policía Nacional · Registro Nacional de Medidas Correctivas (RNMC, Ley 1801 de 2016)', 'seguridad_indicadores_municipio.csv'),
    'sat': ('Defensoría del Pueblo · Sistema de Alertas Tempranas (SAT)', 'seguridad_alertas_tempranas.csv'),
    'migracion': ('Migración Colombia', 'seguridad_migracion.csv'),
    'estacionespolicia': ('Policía Nacional · Departamento de Policía Boyacá (DEBOY) y Policía Metropolitana de Tunja', 'seguridad_oferta_institucional.csv'),
    'comisariasfamilia': ('Alcaldías municipales · comisarías de familia', 'seguridad_oferta_institucional.csv'),
    'estacionesbomberos': ('Cuerpos de bomberos de Boyacá', 'seguridad_oferta_institucional.csv'),
    'centrosconciliacion': ('Ministerio de Justicia y del Derecho · centros de conciliación avalados', 'seguridad_oferta_institucional.csv'),
    'coberturaejercito': ('Ejército Nacional · Primera Brigada y unidades con jurisdicción en Boyacá', 'seguridad_oferta_institucional.csv'),
    'centrosicbf': ('Instituto Colombiano de Bienestar Familiar (ICBF) · Regional Boyacá', 'seguridad_oferta_institucional.csv'),
    'despachosramajudicial': ('Rama Judicial · Dirección Seccional de Administración Judicial de Tunja', 'seguridad_oferta_institucional.csv'),
    'fiscalias': ('Fiscalía General de la Nación · Seccional Boyacá', 'seguridad_oferta_institucional.csv'),
    'fiscaliasuri': ('Fiscalía General de la Nación · Unidades de Reacción Inmediata (URI)', 'seguridad_oferta_institucional.csv'),
    'centrosinmlcf': ('Instituto Nacional de Medicina Legal y Ciencias Forenses · Seccional Boyacá', 'seguridad_oferta_institucional.csv'),
    'centroscarcelarios': ('Instituto Nacional Penitenciario y Carcelario (INPEC)', 'seguridad_oferta_institucional.csv'),
    'cruzroja': ('Cruz Roja Colombiana · Seccional Boyacá', 'seguridad_oferta_institucional.csv'),
    'defensacivil': ('Defensa Civil Colombiana · Seccional Boyacá', 'seguridad_oferta_institucional.csv'),
    'registrorespuestasencuestas': ('Encuesta ciudadana del Plan Decenal de Seguridad y Convivencia (levantamiento propio, 2026)', 'seguridad_indicadores_municipio.csv'),
    'dimensiones': ('Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036', 'seguridad_plan_decenal.csv'),
    'factorescambio': ('Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036', 'seguridad_plan_decenal.csv'),
    'arbolproblemas': ('Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036', 'seguridad_plan_decenal.csv'),
    'lineasestrategicas': ('Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036', 'seguridad_plan_decenal.csv'),
    'banco de acciones': ('Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036', 'seguridad_plan_acciones.csv'),
    'accionesep': ('Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036', 'seguridad_plan_acciones.csv'),
}


# --------------------------------------------------------------------------- utilidades
def sin_tildes(s):
    return ''.join(c for c in unicodedata.normalize('NFD', str(s)) if unicodedata.category(c) != 'Mn')


def clave(s):
    s = sin_tildes(s or '').upper()
    s = re.sub(r'\(CT\)|\(.*?\)', ' ', s)
    s = re.sub(r'[^A-Z0-9 ]', ' ', s)
    return re.sub(r'\s+', ' ', s).strip()


def una_linea(s):
    s = re.sub(r'\s+', ' ', str(s or '')).strip()
    return re.sub(r'\s+,', ',', s)


class Municipios:
    ALIAS = {
        'VILLA DE LEIVA': 'VILLA DE LEYVA', 'GUICAN': 'GUICAN DE LA SIERRA', 'GUICAN DE LA SIERRA': 'GUICAN DE LA SIERRA',
        'SAN PEDRO DE IGUAQUE': 'CHIQUIZA', 'CHIQUIZA SAN PEDRO DE IGUAQUE': 'CHIQUIZA', 'SAN PABLO BORBUR': 'SAN PABLO DE BORBUR',
        'SANTA ROSA VITERBO': 'SANTA ROSA DE VITERBO', 'TOGUI': 'TOGUI', 'UMBITA': 'UMBITA', 'PAZ DEL RIO': 'PAZ DE RIO',
        'GUATEQUE': 'GUATEQUE', 'CIENAGA': 'CIENEGA', 'SANTAMARIA': 'SANTA MARIA', 'PANTANO DE VARGAS': 'PAIPA',
        'PUENTE DE BOYACA': 'VENTAQUEMADA', 'SANTA TEREZA': 'SAN LUIS DE GACENO', 'SANTA TERESA': 'SAN LUIS DE GACENO', 'SAN JOSE DE LA PARE': 'SAN JOSE DE PARE', 'BETEITIVA': 'BETEITIVA', 'TUTASA': 'TUTAZA',
    }

    def __init__(self, ruta):
        d = json.load(open(ruta, encoding='utf-8'))
        self.lista = d['municipios']
        self.pob_deptos = d['poblacion_departamentos_2026']
        self.por_codigo = {m['codigo']: m for m in self.lista}
        self.por_nombre = {clave(m['nombre']): m for m in self.lista}

    def buscar(self, nombre=None, codigo=None):
        if codigo:
            c = re.sub(r'\D', '', str(codigo))[:5]
            if c in self.por_codigo:
                return self.por_codigo[c]
        if nombre:
            k = clave(nombre)
            k = self.ALIAS.get(k, k)
            return self.por_nombre.get(k)
        return None


def leer_csv(ruta):
    with open(ruta, encoding='utf-8-sig', errors='replace', newline='') as h:
        filas = list(csv.reader(h))
    enc = [una_linea(x) for x in filas[0]]
    return enc, [f for f in filas[1:] if any(x.strip() for x in f)]


def dict_filas(ruta):
    enc, filas = leer_csv(ruta)
    return [{enc[i]: (f[i].strip() if i < len(f) else '') for i in range(len(enc)) if enc[i]} for f in filas]


def reservar(valores_por_grupo):
    """valores_por_grupo: {grupo: {celda: n}} → {grupo: {celda: (n_publicable|None)}}.
    Reserva 1..4 y, si en un grupo queda una sola celda reservada, reserva también la
    menor celda positiva restante (supresión complementaria)."""
    salida = {}
    for g, celdas in valores_por_grupo.items():
        out = {k: (None if 0 < v < RESERVA else v) for k, v in celdas.items()}
        reservadas = [k for k, v in out.items() if v is None]
        if len(reservadas) == 1:
            positivas = sorted((v, k) for k, v in out.items() if v is not None and v > 0)
            if positivas:
                out[positivas[0][1]] = None
        salida[g] = out
    return salida


# --------------------------------------------------------------------------- libro y descargas
class Salida:
    def __init__(self, raiz):
        self.raiz = raiz
        self.libro = openpyxl.Workbook()
        self.libro.remove(self.libro.active)
        self.dir_csv = os.path.join(raiz, 'website', 'data', 'seguridad', 'descargas')
        os.makedirs(self.dir_csv, exist_ok=True)
        self.catalogo = []

    def hoja(self, nombre, encabezados, filas, csv_nombre=None, descripcion='', fuente='', col_reserva=None):
        ws = self.libro.create_sheet(nombre[:31])
        ws.append(encabezados)
        for f in filas:
            ws.append([None if v == '' else v for v in f])
        if csv_nombre:
            ruta = os.path.join(self.dir_csv, csv_nombre)
            nuevo = not any(c['archivo'] == csv_nombre for c in self.catalogo)
            with open(ruta, 'w' if nuevo else 'a', encoding='utf-8-sig' if nuevo else 'utf-8', newline='') as h:
                w = csv.writer(h)
                if nuevo:
                    w.writerow(encabezados)
                for f in filas:
                    fila = list(f)
                    if col_reserva is not None:
                        for ci in ([col_reserva] if isinstance(col_reserva, int) else col_reserva):
                            if fila[ci] is None:
                                fila[ci] = TXT_RESERVA
                    w.writerow(['' if v is None else v for v in fila])
            if nuevo:
                self.catalogo.append({'archivo': csv_nombre, 'descripcion': descripcion, 'fuente': fuente, 'filas': len(filas)})
            else:
                for c in self.catalogo:
                    if c['archivo'] == csv_nombre:
                        c['filas'] += len(filas)

    def guardar(self):
        d = os.path.join(self.raiz, 'database', 'seeds', 'seguridad')
        os.makedirs(d, exist_ok=True)
        self.libro.save(os.path.join(d, 'seguridad_agregados.xlsx'))
        json.dump(self.catalogo, open(os.path.join(self.dir_csv, 'catalogo.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)


# --------------------------------------------------------------------------- fuentes con microdatos
def cubo_sensible(sal, mun, evento_filas, nombre_hoja, csv_nombre, descripcion, fuente):
    """evento_filas: lista de dicts {anio, evento, sexo, ciclo, mecanismo, codigo}. Publica un cubo largo
    Año | Evento | Desagregación | Categoría | Código DANE | Municipio | Provincia | Casos."""
    grupos = collections.defaultdict(lambda: collections.defaultdict(int))
    for r in evento_filas:
        a, e = r['anio'], r['evento']
        grupos[(a, e, 'Total')][('Total', '')] += 1
        for dim, campo in (('Sexo', 'sexo'), ('Ciclo de vida', 'ciclo'), ('Mecanismo causal', 'mecanismo')):
            if r.get(campo):
                grupos[(a, e, dim)][(r[campo], '')] += 1
        if r.get('codigo'):
            grupos[(a, e, 'Municipio')][('Municipio', r['codigo'])] += 1
    pub = reservar(grupos)
    filas = []
    for (a, e, dim), celdas in sorted(pub.items(), key=lambda x: (x[0][0], x[0][1], x[0][2])):
        if dim == 'Municipio':
            # todos los municipios, con 0 explícito donde no hubo casos
            for m in mun.lista:
                v = celdas.get(('Municipio', m['codigo']), 0)
                filas.append([a, e, dim, m['nombre'], m['codigo'], m['nombre'], m['provincia'], v])
        else:
            for (cat, _), v in sorted(celdas.items()):
                filas.append([a, e, dim, cat, '', '', '', v])
    enc = ['Año', 'Evento', 'Desagregación', 'Categoría', 'Código DANE', 'Municipio', 'Provincia', 'Casos']
    sal.hoja(nombre_hoja, enc, filas, csv_nombre, descripcion, fuente, col_reserva=7)
    return filas


def ciclo_normal(s):
    s = sin_tildes(s or '').lower()
    for k, v in (('primera infancia', 'Primera infancia (0 a 5)'), ('infancia', 'Infancia (6 a 11)'), ('adolesc', 'Adolescencia (12 a 17)'),
                 ('juventud', 'Juventud (18 a 28)'), ('adultez', 'Adultez (29 a 59)'), ('vejez', 'Vejez (60 y más)')):
        if k in s:
            return v
    return ''


def sexo_normal(s):
    s = sin_tildes(s or '').lower()
    if s.startswith('fem') or s.startswith('muj'):
        return 'Mujer'
    if s.startswith('mas') or s.startswith('hom'):
        return 'Hombre'
    return ''


def mecanismo_muerte(causa):
    c = sin_tildes(causa or '').lower()
    if 'fuego' in c or 'proyectil' in c:
        return 'Arma de fuego'
    if 'corto' in c or 'punzante' in c or 'cortante' in c:
        return 'Arma cortopunzante o cortante'
    if 'contundente' in c:
        return 'Contundente'
    return 'Otros mecanismos'


def procesar_sensibles(sal, mun, est):
    resumen = {}
    # Muertes violentas (homicidio y accidente de transporte) — solo hechos ocurridos en Boyacá
    filas = []
    descartadas = 0
    for r in dict_filas(os.path.join(est, 'muertes.csv')):
        if clave(r.get('DEPARTAMENTO DEL HECHO')) != 'BOYACA':
            descartadas += 1
            continue
        fh = (r.get('FECHA DE LOS HECHOS') or '')[:4]
        anio = fh if fh.isdigit() else (r.get('AÑO NECROPSIA') or r.get('AÑO DE RADICADO'))
        m = mun.buscar(r.get('MUNICIPIO DEL HECHO'))
        man = clave(r.get('MANERA DE MUERTE DEFINITIVA'))
        evento = 'Homicidio' if man == 'HOMICIDIO' else 'Muerte en accidente de transporte'
        filas.append({'anio': int(anio), 'evento': evento, 'sexo': sexo_normal(r.get('SEXO')), 'ciclo': ciclo_normal(r.get('CICLO DE VIDA')),
                      'mecanismo': mecanismo_muerte(r.get('CAUSA DE MUERTE DEFINITIVA')), 'codigo': m['codigo'] if m else ''})
    cubo_sensible(sal, mun, filas, 'muertes_violentas', 'seguridad_muertes_violentas.csv',
                  'Homicidios y muertes en accidentes de transporte ocurridos en Boyacá (INMLCF), por año y sexo, ciclo de vida, mecanismo o municipio.',
                  ESTATICOS['muertes'][0] + ' · base entregada por solicitud institucional (oficio)')
    resumen['muertes'] = {'casos_boyaca': len(filas), 'descartados_fuera_de_boyaca': descartadas}

    # Intento de suicidio
    filas = []
    for r in dict_filas(os.path.join(est, 'i06_intento_suicidio.csv')):
        m = mun.buscar(r.get('MUNCIPIO DE OCURRENCIA') or r.get('MUNCIPIO DE OCURRENCIA '))
        filas.append({'anio': int(r['AÑO']), 'evento': 'Intento de suicidio', 'sexo': sexo_normal(r.get('SEXO')),
                      'ciclo': ciclo_normal(r.get('Ciclo de vida')), 'codigo': m['codigo'] if m else ''})
    cubo_sensible(sal, mun, filas, 'intento_suicidio', 'seguridad_intento_suicidio.csv',
                  'Casos notificados de intento de suicidio en Boyacá, por año y sexo, ciclo de vida o municipio.',
                  ESTATICOS['intento de suicidio'][0] + ' · base entregada por solicitud institucional (oficio)')
    resumen['intento_suicidio'] = len(filas)

    # Violencias (valoraciones de Medicina Legal)
    contexto = {'VIOLENCIA INTERPERSONAL': 'Violencia interpersonal', 'PRESUNTO DELITO SEXUAL': 'Presunto delito sexual',
                'VIOLENCIA ENTRE OTROS FAMILIARES': 'Violencia entre otros familiares'}
    filas = []
    for r in dict_filas(os.path.join(est, 'violencias.csv')):
        dep = clave(r.get('Departamento del Hecho'))
        if dep and dep != 'BOYACA':
            continue
        m = mun.buscar(r.get('Municipio del Hecho')) if dep else None
        if m is None and not dep:
            m = mun.buscar(r.get('Municipio de Atencion'))  # 2025 llega sin lugar del hecho
        filas.append({'anio': int(r['AÑO VALORACION']), 'evento': contexto.get(clave(r.get('Contexto del Hecho')), una_linea(r.get('Contexto del Hecho')).capitalize()),
                      'sexo': sexo_normal(r.get('Sexo')), 'ciclo': ciclo_normal(r.get('CICLO DE VIDA')), 'codigo': m['codigo'] if m else ''})
    cubo_sensible(sal, mun, filas, 'violencias', 'seguridad_violencias.csv',
                  'Valoraciones de Medicina Legal por violencia interpersonal, presunto delito sexual y violencia entre otros familiares en Boyacá.',
                  ESTATICOS['violencias'][0] + ' · base entregada por solicitud institucional (oficio)')
    resumen['violencias'] = len(filas)

    # Feminicidios (archivo i08 del proveedor): solo totales por año y por municipio en el periodo
    filas = []
    for r in dict_filas(os.path.join(est, 'i08_feminicidios.csv')):
        m = mun.buscar(r.get('MUNICIPIO RESIDENCIA'))
        filas.append({'anio': int(r['AÑO']), 'codigo': m['codigo'] if m else ''})
    anual = reservar({'anual': collections.Counter(f['anio'] for f in filas)})['anual']
    periodo = f"{min(f['anio'] for f in filas)}-{max(f['anio'] for f in filas)}"
    pm = reservar({'mun': collections.Counter(f['codigo'] for f in filas if f['codigo'])})['mun']
    salida = [[a, 'Boyacá', '', '', v] for a, v in sorted(anual.items())]
    salida.append([periodo, 'Boyacá', '', '', len(filas)])
    for m in mun.lista:
        salida.append([periodo, m['nombre'], m['codigo'], m['provincia'], pm.get(m['codigo'], 0)])
    sal.hoja('feminicidios', ['Periodo', 'Territorio', 'Código DANE', 'Provincia', 'Feminicidios'], salida,
             'seguridad_feminicidios.csv',
             'Feminicidios en Boyacá por año y por municipio de residencia de la víctima en el periodo (pendiente confirmar con la fuente si es tipificación penal u homicidios de mujeres).',
             ESTATICOS['feminicidios'][0] + ' · base entregada por solicitud institucional (oficio)', col_reserva=4)
    resumen['feminicidios'] = len(filas)
    return resumen


# --------------------------------------------------------------------------- llamadas 123
GRUPOS_123 = [
    ('Violencia intrafamiliar', ('intrafam', 'violencia de genero', 'violencia contra la mujer', 'maltrato')),
    ('Riñas', ('rina', 'pelea')),
    ('Ruido y alteración de la tranquilidad', ('ruido', 'sonido', 'alto vol', 'tranquilidad', 'perturb', 'escandalo')),
    ('Comportamientos contrarios a la convivencia (Ley 1801)', ('cnpc', 'comportamiento', 'consumo', 'embriag', 'alcohol', 'espacio publico', 'porte', 'convivencia')),
    ('Hurto', ('hurto', 'robo', 'atraco', 'raponazo')),
    ('Persona o vehículo sospechoso', ('sospech',)),
    ('Accidente de tránsito', ('accidente', 'transito', 'choque')),
    ('Atención en salud o ambulancia', ('ambulancia', 'salud', 'herido', 'enfermo', 'lesionad')),
    ('Capturas e incautaciones', ('captura', 'incauta')),
    ('Menores de edad', ('menor',)),
    ('Quejas por verificar', ('queja',)),
    ('Patrullaje, vigilancia y prevención', ('patrul', 'vigilancia', 'prevenc')),
    ('Caso negativo, duplicado o sin recurso', ('negativo', 'sin recurso', 'duplicad', 'falsa', 'broma', 'equivocad')),
]


def grupo_123(desc):
    d = sin_tildes(desc or '').lower()
    for g, claves in GRUPOS_123:
        if any(k in d for k in claves):
            return g
    return 'Otros incidentes'


def procesar_llamadas(sal, mun, est):
    ruta = os.path.join(est, 'llamadas_123.csv')
    dias = {'LUNES': 'Lunes', 'MARTES': 'Martes', 'MIERCOLES': 'Miércoles', 'JUEVES': 'Jueves', 'VIERNES': 'Viernes', 'SABADO': 'Sábado', 'DOMINGO': 'Domingo'}
    por_mun = collections.Counter()
    por_tiempo = collections.Counter()
    sin_mun = 0
    with open(ruta, encoding='utf-8-sig', errors='replace', newline='') as h:
        r = csv.reader(h)
        enc = next(r)
        ix = {una_linea(c): i for i, c in enumerate(enc)}
        for f in r:
            try:
                fecha = f[ix['FECHA']]
                anio = 2000 + int(fecha[-2:])
                mes = int(fecha.split('/')[1])
                hora = int(float(f[ix['HORA_24']] or 0))
            except (ValueError, IndexError):
                continue
            m = mun.buscar(f[ix['CIUDAD']], f[ix['CODIGO_DANE']])
            g = grupo_123(f[ix['DESC FINAL']] or f[ix['DESC REPORTE']])
            franja = 'Noche (18:00 a 5:59)' if (hora >= 18 or hora < 6) else 'Día (6:00 a 17:59)'
            cierre = una_linea(f[ix['CLASIFICACION CIERRECTA']]) if ix.get('CLASIFICACION CIERRECTA') is not None else ''
            cierre = cierre if cierre in ('Caso Positivo', 'Caso Negativo', 'Atendido Sin Recurso', 'Caso Duplicado', 'Conciliación', 'No Competencia') else 'Por clasificar'
            if m:
                por_mun[(anio, m['codigo'], g, franja, cierre)] += 1
            else:
                sin_mun += 1
            dia = dias.get(clave(f[ix['DIA_SEMANA']]), 'Sin dato')
            por_tiempo[(anio, mes, g, dia, f'{(hora // 4) * 4:02d}:00 a {(hora // 4) * 4 + 3:02d}:59')] += 1
    filas = []
    for (a, cod, g, fr, ci), n in sorted(por_mun.items()):
        m = mun.por_codigo[cod]
        filas.append([a, cod, m['nombre'], m['provincia'], m['poblacion_2026'], g, fr, ci, n])
    sal.hoja('llamadas_123_municipio', ['Año', 'Código DANE', 'Municipio', 'Provincia', 'Población 2026', 'Tipo de incidente', 'Franja horaria', 'Cierre', 'Llamadas'],
             filas, 'seguridad_llamadas_123_municipio.csv',
             'Llamadas a la línea 123 en Boyacá por año, municipio, tipo de incidente (agrupado), franja horaria y clasificación del cierre.',
             ESTATICOS['llamadas 123'][0] + ' · base entregada por solicitud institucional (oficio)')
    filas_t = [[a, ms, g, d, fr, n] for (a, ms, g, d, fr), n in sorted(por_tiempo.items())]
    sal.hoja('llamadas_123_tiempo', ['Año', 'Mes (número)', 'Tipo de incidente', 'Día de la semana', 'Hora', 'Llamadas'], filas_t,
             'seguridad_llamadas_123_tiempo.csv', 'Llamadas a la línea 123 en Boyacá por año, mes, tipo de incidente, día de la semana y franja de 4 horas.',
             ESTATICOS['llamadas 123'][0])
    return {'llamadas': sum(por_mun.values()) + sin_mun, 'sin_municipio': sin_mun, 'filas_municipio': len(filas)}


# --------------------------------------------------------------------------- directorios institucionales
def procesar_directorios(sal, mun, est):
    reg = []  # Tipo, Sede, Municipio(texto), Código, Provincia, Dirección, Teléfono, Correo, Lat, Lon, Fuente

    def add(tipo, sede, municipio, direccion='', tel='', correo='', lat='', lon='', fuente='', cobertura=''):
        m = mun.buscar(municipio)
        reg.append([tipo, una_linea(sede), m['nombre'] if m else una_linea(municipio).title(), m['codigo'] if m else '',
                    m['provincia'] if m else '', una_linea(direccion), una_linea(tel), una_linea(correo).lower(),
                    lat or '', lon or '', una_linea(cobertura), fuente])

    for r in dict_filas(os.path.join(est, 't-10_estacionespol.csv')):
        add('Estación de policía', f"{r.get('UNIDAD', 'Estación de Policía')} {r.get('NOMBRE', '')}", r.get('NOMBRE'),
            fuente=ESTATICOS['estacionespolicia'][0], cobertura=r.get('NOMBRE SIGLA', ''))
    for r in dict_filas(os.path.join(est, 't-11_comisariasf.csv')):
        n = int(re.sub(r'\D', '', r.get('N.  Comisarías') or r.get('N. Comisarías') or '0') or 0)
        for i in range(n):
            add('Comisaría de familia', f"Comisaría de familia de {r.get('Municipio')}" + (f' ({i + 1})' if n > 1 else ''), r.get('Municipio'),
                fuente=r.get('Entidad responsable') or ESTATICOS['comisariasfamilia'][0])
    for r in dict_filas(os.path.join(est, 't-12_bomberos.csv')):
        if clave(r.get('Tiene Cuerpo de Bomberos')) != 'SI':
            continue
        add('Estación de bomberos', r.get('Estación / Cuerpo de Bomberos'), r.get('Municipio'), r.get('Dirección'), r.get('Teléfono'),
            lat=r.get('Latitud'), lon=r.get('Longitud'), fuente=ESTATICOS['estacionesbomberos'][0], cobertura=r.get('Tipo', ''))
    vistos = set()
    for r in dict_filas(os.path.join(est, 't-13_cconciliacion.csv')):
        k = (clave(r.get('Organización')), clave(r.get('Ciudad')))
        if k in vistos:
            continue
        vistos.add(k)
        add('Centro de conciliación', r.get('Organización') or r.get('Entidad Avalada'), r.get('Ciudad'), fuente=ESTATICOS['centrosconciliacion'][0])
    vistos = set()
    for r in dict_filas(os.path.join(est, 't-14_ejercito.csv')):
        k = clave(r.get('NOMBRE BATALLÓN'))
        if k in vistos:
            continue
        vistos.add(k)
        add('Unidad del Ejército', r.get('NOMBRE BATALLÓN'), r.get('MUNICIPIO DE UBICACIÓN'), fuente=ESTATICOS['coberturaejercito'][0],
            cobertura=f"{r.get('UNIDAD MADRE', '')} · {r.get('TIPO', '')}")
    for r in dict_filas(os.path.join(est, 't-15_centros_icbf.csv')):
        add('Centro del ICBF', f"ICBF {r.get('Unidad')}", r.get('Municipio'), r.get('Dirección'), r.get('Conmutador'),
            lat=r.get('Latitud'), lon=r.get('Longitud'), fuente=ESTATICOS['centrosicbf'][0], cobertura=r.get('Tipo', ''))
    for r in dict_filas(os.path.join(est, 't-16_despachosrj.csv')):
        if not r.get('Nombre del despacho'):
            continue
        add('Despacho judicial', r.get('Nombre del despacho'), r.get('Municipio'), r.get('Dirección'), correo=r.get('Correo'),
            lat=r.get('Latitud'), lon=r.get('Longitud'), fuente=ESTATICOS['despachosramajudicial'][0],
            cobertura=f"Distrito {r.get('Distrito', '')} · Circuito {r.get('Circuito', '')}")
    for archivo, tipo, col_sede in (('t-17_fiscalias_sede_seccional.csv', 'Fiscalía (sede seccional)', 'SEDE UNIDAD SECCIONAL'),
                                    ('t-17_fiscalias_sede_local.csv', 'Fiscalía (sede local)', 'SEDE UNIDAD LOCAL')):
        sedes = collections.defaultdict(list)
        for r in dict_filas(os.path.join(est, archivo)):
            sedes[una_linea(r.get(col_sede))].append(una_linea(list(r.values())[1]))
        for sede, munis in sedes.items():
            add(tipo, f'{tipo.split(" (")[0]} {sede}', sede, fuente=ESTATICOS['fiscalias'][0], cobertura=f'{len(munis)} municipios a cargo')
    sedes = collections.defaultdict(set)
    for r in dict_filas(os.path.join(est, 't-18_fiscalias_uri.csv')):
        sedes[una_linea(r.get('Sede de la URI'))].add(una_linea(r.get('Municipios de la provincia')))
    for sede, munis in sedes.items():
        add('Fiscalía URI', f'Unidad de Reacción Inmediata de {sede}', sede, fuente=ESTATICOS['fiscaliasuri'][0], cobertura=f'{len(munis)} municipios a cargo')
    for r in dict_filas(os.path.join(est, 't-19_inmlcf.csv')):
        add('Sede de Medicina Legal', r.get('Sede / Dependencia'), r.get('Municipio'), r.get('Dirección'), r.get('Teléfono'),
            lat=r.get('Latitud'), lon=r.get('Longitud'), fuente=ESTATICOS['centrosinmlcf'][0], cobertura=r.get('Cobertura (provincias / municipios)', ''))
    for r in dict_filas(os.path.join(est, 't-20_ccarcelarios.csv')):
        add('Establecimiento penitenciario', r.get('Nombre oficial del establecimiento'), r.get('Municipio'), r.get('Dirección'), r.get('Teléfono'),
            r.get('Correo electrónico'), r.get('Latitud'), r.get('Longitud'), ESTATICOS['centroscarcelarios'][0],
            f"Capacidad informada: {r.get('Capacidad informada por el usuario (cupos)', '')} cupos")
    for r in dict_filas(os.path.join(est, 't-21_cruzroja.csv')):
        tel = ' · '.join(x for x in (r.get('Telefono_1'), r.get('Telefono_2')) if x)
        correo = r.get('Email') if re.search(r'@[a-z0-9-]+\.[a-z]', (r.get('Email') or '').lower()) else ''
        add('Sede de la Cruz Roja', r.get('Sede'), r.get('Municipio'), r.get('Direccion'), tel, correo, fuente=ESTATICOS['cruzroja'][0],
            cobertura=r.get('Categoria', ''))
    # Defensa Civil: el archivo del proveedor trae los datos corridos una columna respecto al encabezado
    enc, filas = leer_csv(os.path.join(est, 't-22_dcivil.csv'))
    for f in filas:
        f = (f + [''] * 9)[:9]
        _, unidad, tipo, municipio, _prov, direccion, tel, correo, _url = f
        nd = lambda x: '' if clave(x).startswith('NO PUBLICAD') else x
        add('Unidad de la Defensa Civil', unidad, municipio, nd(direccion), nd(tel), nd(correo) if '@' in nd(correo) else '',
            fuente=ESTATICOS['defensacivil'][0], cobertura=tipo)

    enc = ['Tipo de entidad', 'Sede', 'Municipio', 'Código DANE', 'Provincia', 'Dirección', 'Teléfono', 'Correo institucional', 'Latitud', 'Longitud', 'Cobertura o detalle', 'Fuente']
    sal.hoja('oferta_institucional', enc, reg, 'seguridad_oferta_institucional.csv',
             'Directorio institucional de seguridad, justicia y emergencias en Boyacá (solo datos institucionales).',
             'Directorios oficiales de cada entidad, compilados para el Plan Decenal de Seguridad y Convivencia')
    # Conteo por municipio y tipo (incluye ceros para el mapa)
    cnt = collections.Counter((r[3], r[0]) for r in reg if r[3])
    tipos = sorted({r[0] for r in reg})
    filas = []
    for m in mun.lista:
        for t in tipos:
            filas.append([m['codigo'], m['nombre'], m['provincia'], m['poblacion_2026'], t, cnt.get((m['codigo'], t), 0)])
    sal.hoja('oferta_por_municipio', ['Código DANE', 'Municipio', 'Provincia', 'Población 2026', 'Tipo de entidad', 'Sedes'], filas,
             'seguridad_oferta_por_municipio.csv', 'Número de sedes institucionales ubicadas en cada municipio, por tipo de entidad.',
             'Directorios oficiales de cada entidad')
    return {'sedes': len(reg), 'sin_municipio': sum(1 for r in reg if not r[3]), 'tipos': len(tipos)}


# --------------------------------------------------------------------------- otros estáticos
def num_miles(s):
    """«33.861» → 33861; «1.05» (cero final perdido por Excel) → 1050; «760» → 760."""
    s = (s or '').strip()
    if not s:
        return None
    if '.' in s:
        ent, dec = s.split('.', 1)
        return int(ent) * 1000 + int(dec.ljust(3, '0')[:3])
    return int(float(s.replace(',', '.')))


def procesar_otros(sal, mun, est):
    # Migración Colombia: corrige los totales que el proveedor publicó con el separador de miles roto
    filas = []
    for r in dict_filas(os.path.join(est, 't-23_migracion.csv')):
        filas.append([una_linea(r.get('Categoria')), una_linea(r.get('Nivel_1')), una_linea(r.get('Nivel_2')), una_linea(r.get('Nivel_3')),
                      una_linea(r.get('Periodo')), num_miles(r.get('Total'))])
    tot = {(f[4]): f[5] for f in filas if f[0] == 'Total extranjeros'}
    filas = [f + [round(f[5] / tot[f[4]] * 100, 2) if tot.get(f[4]) and f[5] is not None else None] for f in filas]
    sal.hoja('migracion', ['Categoría', 'Nivel 1', 'Nivel 2', 'Nivel 3', 'Periodo', 'Extranjeros', 'Participación (%)'], filas,
             'seguridad_migracion.csv', 'Extranjeros registrados en Boyacá por categoría (actividad autorizada, nacionalidad…) en 2015-2019 y 2020-2025.',
             ESTATICOS['migracion'][0] + ' · información entregada por solicitud institucional')
    # Alertas tempranas
    filas = [[una_linea(r.get('ID AT')), una_linea(r.get('Tipo')), (r.get('Fecha emisión') or '')[:10], una_linea(r.get('Departamentos cubiertos')),
              una_linea(r.get('Municipios Boyacá')), una_linea(r.get('Riesgos principales')), una_linea(r.get('URL FUENTE/FICHA'))]
             for r in dict_filas(os.path.join(est, 't-9_sat.csv'))]
    sal.hoja('alertas_tempranas', ['Alerta temprana', 'Tipo', 'Fecha de emisión', 'Departamentos cubiertos', 'Municipios de Boyacá', 'Riesgos principales', 'Enlace'],
             filas, 'seguridad_alertas_tempranas.csv', 'Alertas tempranas de la Defensoría del Pueblo que cubren municipios de Boyacá.', ESTATICOS['sat'][0])
    filas = []
    for r in dict_filas(os.path.join(est, 't-9_sat_2.csv')):
        nombre = una_linea(r.get('Municipio prioritario'))
        m = mun.buscar(re.sub(r'\(.*', '', nombre))
        filas.append([m['codigo'] if m else '', m['nombre'] if m else nombre, m['provincia'] if m else '', una_linea(r.get('Cubierto por AT')),
                      una_linea(r.get('Riesgo dominante')), 1])
    sal.hoja('alertas_municipios', ['Código DANE', 'Municipio', 'Provincia', 'Alertas que lo cubren', 'Riesgo dominante', 'Municipio priorizado'], filas,
             'seguridad_alertas_tempranas_municipios.csv', 'Municipios de Boyacá priorizados por las alertas tempranas y su riesgo dominante.', ESTATICOS['sat'][0])
    # Plan Decenal
    plan = []
    for archivo, parte, ccampo in (('t-1_dimensiones_plan_decenal.csv', 'Dimensiones del Plan', None), ('t-5_linease.csv', 'Líneas estratégicas', None),
                                   ('t-4_arbolprob.csv', 'Árbol de problemas', None), ('t-3_factoresc.csv', 'Factores de cambio', None)):
        enc, fs = leer_csv(os.path.join(est, archivo))
        for f in fs:
            f = [una_linea(x) for x in f]
            plan.append([parte, f[0], ' · '.join(f'{enc[i]}: {f[i]}' for i in range(1, min(len(enc), len(f))) if enc[i] and f[i])])
    sal.hoja('plan_decenal', ['Componente', 'Elemento', 'Detalle'], plan, 'seguridad_plan_decenal.csv',
             'Dimensiones, líneas estratégicas, árbol de problemas y factores de cambio del Plan Decenal de Seguridad y Convivencia.', ESTATICOS['dimensiones'][0])
    acciones = []
    banco = {}
    for r in dict_filas(os.path.join(est, 't-6_bancoae.csv')):
        banco[clave(r.get('Acción estratégica'))] = r.get('Nº iniciativas') or r.get('N° iniciativas') or ''
    for r in dict_filas(os.path.join(est, 't-8_acciones_estr_priorizadas.csv')):
        vals = list(r.values())
        acciones.append([una_linea(r.get('Estrategia (tema)')), una_linea(r.get('Acción estratégica')), una_linea(r.get('Objetivo')),
                         una_linea(r.get('Iniciativa') or (vals[4] if len(vals) > 4 else '')), 1])
    sal.hoja('plan_acciones', ['Estrategia', 'Acción estratégica', 'Objetivo', 'Iniciativa priorizada', 'Iniciativas'], acciones,
             'seguridad_plan_acciones.csv', 'Banco de acciones estratégicas e iniciativas priorizadas del Plan Decenal (2026-2036).', ESTATICOS['accionesep'][0])
    return {'migracion': len(filas), 'plan': len(plan), 'acciones': len(acciones)}


# --------------------------------------------------------------------------- hojas de vida e indicadores
def es_num(v):
    return isinstance(v, (int, float)) and not isinstance(v, bool)


def leer_hv(ruta):
    wb = openpyxl.load_workbook(ruta, data_only=True)
    meta, hojas = {}, []
    for ws in wb.worksheets:
        filas = [list(r) for r in ws.iter_rows(values_only=True)]
        filas = [f for f in filas if any(v not in (None, '') for v in f)]
        if ws.title.strip().lower() == 'metadata':
            for f in filas:
                if f and f[0]:
                    meta[str(f[0]).strip()] = '' if len(f) < 2 or f[1] is None else str(f[1]).strip()
        elif filas:
            enc = [una_linea(x) for x in filas[0]]
            while enc and enc[-1] == '':
                enc.pop()
            hojas.append((ws.title.strip(), enc, [f[:len(enc)] for f in filas[1:]]))
    return meta, hojas


def categoria_m(meta):
    m = re.match(r'\s*(M\d)', meta.get('category_1', ''))
    return m.group(1) if m else ''


def es_razon(h):
    h = sin_tildes(h).lower()
    return any(k in h for k in ('%', '(1-5)', 'tasa', 'promedio', 'indice', 'razon', 'por 100', 'brecha'))


def csv_escribir(ruta, enc, filas):
    with open(ruta, 'w', encoding='utf-8', newline='') as h:
        w = csv.writer(h)
        w.writerow(enc)
        for f in filas:
            w.writerow(['' if v is None or v == TXT_RESERVA else (round(v, 4) if isinstance(v, float) else v) for v in f])


def generar_indicadores(sal, mun, hvdir, raiz):
    base = os.path.join(raiz, 'website', 'indicador')
    fichas = []
    serie_larga, mun_larga = [], []
    for n in range(6000, 6110):
        meta, hojas = leer_hv(os.path.join(hvdir, f'{n}.xlsx'))
        cm = categoria_m(meta)
        sensible = n in SENSIBLES
        titulo = una_linea(meta.get('title'))
        dirn = os.path.join(base, str(n))
        if os.path.isdir(dirn):
            shutil.rmtree(dirn)
        os.makedirs(dirn)
        graficas = []  # (tipo_js, info, enc, filas)
        for nombre, enc, filas in hojas:
            nl = sin_tildes(nombre).lower()
            if sensible and not nl.startswith(HOJAS_PERMITIDAS_SENSIBLES):
                continue  # relación con el agresor, estado del proceso, escenario…: no se publican
            if sensible:
                # solo conteos, con reserva estadística
                keep = [i for i, h in enumerate(enc) if i == 0 or not es_razon(h) and any(es_num(f[i]) for f in filas if i < len(f))]
                if enc and enc[0] == 'Código DANE':
                    keep = [0, 1, 2] + [i for i in keep if i > 2]
                enc = [enc[i] for i in keep]
                filas = [[f[i] if i < len(f) else None for i in keep] for f in filas]
                for f in filas:
                    for j in range(1, len(f)):
                        if es_num(f[j]) and 0 < f[j] < RESERVA:
                            f[j] = TXT_RESERVA
            if not enc or not filas:
                continue
            # Encuesta: reservar municipios con menos de 5 respuestas
            if enc[0] == 'Código DANE' and cm == 'M8':
                ir = next((i for i, h in enumerate(enc) if sin_tildes(h).lower().startswith(('respuestas', 'encuestados'))), None)
                if ir is not None:
                    for f in filas:
                        if es_num(f[ir]) and f[ir] < RESERVA:
                            for j in range(3, len(f)):
                                f[j] = TXT_RESERVA if f[j] is not None else None
            if enc[0] == 'Provincia':
                continue  # el proveedor usa provincias no oficiales; el mapa municipal ya cubre el territorio
            if enc[0] == 'Código DANE':
                cols = [i for i in range(3, len(enc)) if any(es_num(f[i]) for f in filas if i < len(f))]
                if not cols:
                    continue
                vi = next((i for i in cols if es_razon(enc[i])), cols[0])
                for f in filas:
                    m = mun.buscar(codigo=f[0])
                    if m and (es_num(f[vi]) or f[vi] is None or f[vi] == TXT_RESERVA):
                        mun_larga.append([n, titulo, CATEGORIAS.get(cm, cm), m['codigo'], m['nombre'], m['provincia'], enc[vi], f[vi]])
                fm = [[str(f[0])[:5], mun.por_codigo.get(str(f[0])[:5], {}).get('nombre', f[1]), f[vi]] for f in filas if mun.buscar(codigo=f[0])]
                graficas.append(('mapa', {'Tipo': 'Mapa', 'Titulo': f'{titulo} por municipio', 'Descripción': f'{enc[vi]} en cada municipio de Boyacá.'
                                          + (' Las celdas con menos de 5 casos se reservan (sin dato).' if sensible else '')
                                          + (' Municipios con menos de 5 respuestas: sin dato.' if cm == 'M8' else ''),
                                          'Vertical': enc[vi]}, ['geo', 'Municipio', enc[vi]], fm))
                continue
            texto_cols = [i for i in range(len(enc)) if not any(es_num(f[i]) for f in filas if i < len(f)) and any(f[i] not in (None, '') for f in filas if i < len(f))]
            if len(texto_cols) > 1 or len(enc) == 1 or (len(texto_cols) == 1 and len(enc) - 1 == 0):
                graficas.append(('tabla', {'Tipo': 'Tabla', 'Titulo': f'{titulo}: {nombre.lower()}', 'Descripción': nombre}, enc,
                                 [[una_linea(v) if isinstance(v, str) else v for v in f] for f in filas]))
                continue
            num_cols = [i for i in range(1, len(enc)) if i not in texto_cols]
            razones = [i for i in num_cols if es_razon(enc[i])]
            usar = razones if razones and len(razones) < len(num_cols) else num_cols
            if not usar:
                continue
            ff = [[(str(f[0]) if f[0] is not None else '')] + [f[i] if i < len(f) else None for i in usar] for f in filas]
            if not any(any(es_num(x) for x in f[1:]) for f in ff):
                continue
            es_anio = sin_tildes(enc[0]).lower() in ('ano', 'anio', 'periodo')
            tipo = 'linea' if es_anio and len(ff) >= 3 else ('columnas' if es_anio or len(ff) <= 8 else 'barras')
            unidad = enc[usar[0]] if len(usar) == 1 else (meta.get('unit') or 'Valor')
            graficas.append((tipo, {'Tipo': 'Gráfico', 'Titulo': f'{titulo}: {nombre.lower()}', 'Descripción': nombre
                                    + ('. Celdas con menos de 5 casos reservadas (sin dato).' if sensible else ''),
                                    'Vertical': unidad, 'Horizontal': enc[0]}, [enc[0]] + [enc[i] for i in usar], ff))
            if es_anio and nl.startswith('serie'):
                for f in ff:
                    for j, i in enumerate(usar):
                        serie_larga.append([n, titulo, CATEGORIAS.get(cm, cm), f[0], enc[i], f[j + 1]])
        # escribir carpeta
        clases, usa_tabla = [], False
        for k, (tipo, info, enc, filas) in enumerate(graficas, 1):
            csv_escribir(os.path.join(dirn, f'{k}.csv'), enc, filas)
            with open(os.path.join(dirn, f'{k}.info'), 'w', encoding='utf-8') as h:
                h.write('\n'.join(f'{a}:{una_linea(b)}' for a, b in info.items()))
            if tipo == 'mapa':
                clases.append(f'class Chart{k} extends AbstractMap{{\n  constructor(info,csv,chart){{ super(info,csv,chart,{json.dumps(enc[2], ensure_ascii=False)},null,null,\'geo\',false); }}\n}}')
            elif tipo == 'tabla':
                usa_tabla = True
                clases.append(f'class Chart{k} extends AbstractChart{{\n  getOptions(info){{ return {{ width: \'100%\', allowHtml: false, page: \'enable\', pageSize: 25 }}; }}\n  getType(div){{ return new google.visualization.Table(div); }}\n}}')
            else:
                gv = {'linea': 'LineChart', 'columnas': 'ColumnChart', 'barras': 'BarChart'}[tipo]
                extra = "curveType:'none', pointSize:5" if tipo == 'linea' else "bar:{groupWidth:'70%'}"
                clases.append(f"class Chart{k} extends AbstractChart{{\n  getOptions(info){{ return {{ hAxis:{{title:info['horizontal']}}, vAxis:{{title:info['vertical']}}, {extra} }}; }}\n  getType(div){{ return new google.visualization.{gv}(div); }}\n}}")
        paquetes = "['corechart','table']" if usa_tabla else "['corechart']"
        lista = ','.join(f'Chart{k}' for k in range(1, len(graficas) + 1))
        with open(os.path.join(dirn, 'display.js'), 'w', encoding='utf-8') as h:
            h.write('\n\n'.join(clases) + f'\n\nclass Display extends AbstractDisplay{{\n  constructor(){{ super({paquetes},[{lista}]); }}\n}}\n')
        fuente_ent, csv_prop = fuente_y_csv(meta)
        definicion = una_linea(meta.get('definition'))
        with open(os.path.join(dirn, 'indicador.info'), 'w', encoding='utf-8') as h:
            h.write('\n'.join([
                f"Categoría:{CATEGORIAS.get(cm, cm)}",
                f"Descripción:{definicion}",
                f"Titulo:{titulo}",
                f"Subcategoría:{una_linea(meta.get('category_2')) or CATEGORIAS.get(cm, cm)}",
                f"Etiquetas:{una_linea(meta.get('tags')) or 'ND'}",
                f"Fuentes:{fuente_ent}",
            ]))
        fichas.append(ficha_corregida(n, meta, titulo, cm, fuente_ent, csv_prop, sensible, len(graficas)))
    sal.hoja('indicadores_serie', ['Código', 'Indicador', 'Categoría', 'Año', 'Variable', 'Valor'], serie_larga, 'seguridad_indicadores_serie.csv',
             'Serie anual de los indicadores del observatorio (formato largo). Celdas con menos de 5 casos reservadas en las fuentes sensibles.',
             'Hojas de vida de los indicadores 6000-6109')
    sal.hoja('indicadores_municipio', ['Código', 'Indicador', 'Categoría', 'Código DANE', 'Municipio', 'Provincia', 'Variable', 'Valor'], mun_larga,
             'seguridad_indicadores_municipio.csv',
             'Valor de cada indicador por municipio (formato largo). Celdas con menos de 5 casos o 5 respuestas reservadas.',
             'Hojas de vida de los indicadores 6000-6109')
    return fichas


def fuente_y_csv(meta):
    link = meta.get('source_link', '')
    if link.upper().startswith('DATASET ESTATICO'):
        partes = [p.strip() for p in link.split(',')]
        k = clave(partes[1] if len(partes) > 1 else '').lower()
        k = {'arbolproblemas': 'arbolproblemas', 'lineasestrategicas': 'lineasestrategicas'}.get(k.replace(' ', ''), k)
        for cand in (k, k.replace(' ', '')):
            if cand in ESTATICOS:
                return ESTATICOS[cand]
        return (una_linea(meta.get('source')), 'seguridad_indicadores_municipio.csv')
    return (una_linea(meta.get('source')), None)


def ficha_corregida(n, meta, titulo, cm, fuente_ent, csv_prop, sensible, n_graf):
    f = {k: una_linea(meta.get(k, '')) for k in ('tags', 'unit', 'thematic_breakdown', 'geographic_breakdown', 'definition', 'calculation_formula',
                                                 'periodicity', 'baseline_date', 'delivery_form', 'source', 'source_link', 'actors',
                                                 'responsible_entity', 'observations', 'availability_status', 'category_2')}
    f['id'] = n
    f['title'] = titulo
    f['category_1'] = CATEGORIAS.get(cm, cm)
    f['responsible_entity'] = 'Observatorio de Seguridad y Convivencia Ciudadana de Boyacá · Secretaría de Gobierno y Acción Comunal'
    obs = [f['observations']] if f['observations'] else []
    if csv_prop:
        es_encuesta = 'encuesta' in fuente_ent.lower()
        f['source'] = fuente_ent
        f['delivery_form'] = 'Levantamiento propio (encuesta ciudadana)' if es_encuesta else (
            'Publicación institucional (directorio o documento oficial)' if 'Plan Decenal' in fuente_ent or 'Directorio' in fuente_ent or 'Defensoría' in fuente_ent
            else 'Solicitud institucional (oficio)')
        f['source_link'] = 'data/seguridad/descargas/' + csv_prop
        obs.append('Datos publicados solo como agregados del observatorio (descarga en CSV). La base original no se publica porque contiene registros individuales.'
                   if sensible else 'Datos publicados como agregados del observatorio (descarga en CSV).')
    if sensible:
        obs.append('Protección de datos: se publican conteos por año, sexo, ciclo de vida, mecanismo o municipio; las celdas con menos de 5 casos se reservan (<5).')
    if n == 6011:
        obs.append('Pendiente confirmar con la fuente si corresponde a la tipificación penal de feminicidio (Ley 1761 de 2015) '
                   'o a homicidios de mujeres de Medicina Legal; la definición del proveedor dice lo segundo.')
    f['observations'] = ' '.join(obs)
    if not f['availability_status']:
        f['availability_status'] = 'DISPONIBLE'
    if n_graf == 0:
        f['availability_status'] = 'EN CONSTRUCCIÓN'
    return f


LIMITES = {'title': 255, 'category_1': 160, 'category_2': 160, 'tags': 255, 'unit': 80, 'geographic_breakdown': 160, 'periodicity': 80,
           'baseline_date': 80, 'delivery_form': 255, 'source_link': 512, 'responsible_entity': 255, 'availability_status': 40}


def sql_txt(v, col):
    if v is None or v == '':
        return 'NULL'
    s = str(v)
    if col in LIMITES and len(s) > LIMITES[col]:
        s = s[:LIMITES[col] - 1] + '…'
    return "'" + s.replace('\\', '\\\\').replace("'", "''") + "'"


def escribir_migracion(fichas, raiz):
    cols = ['id', 'observatory_id', 'title', 'category_1', 'category_2', 'tags', 'unit', 'thematic_breakdown', 'geographic_breakdown', 'definition',
            'description', 'calculation_formula', 'periodicity', 'baseline_date', 'delivery_form', 'source', 'source_link', 'actors',
            'responsible_entity', 'observations', 'availability_status', 'content_status']
    lineas = [
        '-- 049_observatorio_seguridad.sql',
        '-- Observatorio de Seguridad y Convivencia Ciudadana de Boyacá (código 6, indicadores 6000-6109).',
        '-- Se crea OCULTO: estado «interno» en observatories (no sale en filtros públicos) y, en el portal,',
        '-- el micrositio responde 404 a quien no tenga sesión en el CMS (config/observatorios_internos.php).',
        '-- Las 110 hojas de vida vienen de las fichas publicadas por el proveedor del micrositio anterior,',
        '-- corregidas (fuente, forma de entrega, enlace a nuestro CSV agregado; 6011 con observación pendiente).',
        '-- Generado por scripts/seguridad_preparar.py. Idempotente: INSERT IGNORE no pisa lo editado en el CMS.',
        '',
        "SET NAMES utf8mb4;",
        "",
        "INSERT INTO observatories (id, slug, name, theme_color, accent_color, status)",
        "SELECT 6, 'seguridad', 'Observatorio de Seguridad y Convivencia Ciudadana de Boyacá', '#2b3a55', '#f97316', 'interno' FROM DUAL",
        "WHERE NOT EXISTS (SELECT 1 FROM observatories WHERE id = 6 OR slug = 'seguridad');",
        '',
        '-- Código con el que la Policía (GOBOY) o el tablero anterior identifica el indicador; queda listo para llenarse desde el CMS.',
        'ALTER TABLE indicators ADD COLUMN IF NOT EXISTS codigo_goboy VARCHAR(40) NULL AFTER title;',
        '',
    ]
    for f in fichas:
        f = dict(f, observatory_id=6, description=f['definition'], content_status='published')
        vals = [str(f['id']), '6'] + [sql_txt(f.get(c), c) for c in cols[2:]]
        lineas.append(f"INSERT IGNORE INTO indicators ({', '.join(cols)}) VALUES ({', '.join(vals)});")
    ruta = os.path.join(raiz, 'database', 'migrations', '049_observatorio_seguridad.sql')
    with open(ruta, 'w', encoding='utf-8', newline='\n') as h:
        h.write('\n'.join(lineas) + '\n')
    return ruta


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--crudos', required=True)
    ap.add_argument('--raiz', default=RAIZ)
    a = ap.parse_args()
    mun = Municipios(os.path.join(a.raiz, 'scripts', 'seguridad_municipios.json'))
    sal = Salida(a.raiz)
    for f in os.listdir(sal.dir_csv):
        os.remove(os.path.join(sal.dir_csv, f))
    est = os.path.join(a.crudos, 'estaticos')
    rep = {}
    rep['sensibles'] = procesar_sensibles(sal, mun, est)
    rep['llamadas'] = procesar_llamadas(sal, mun, est)
    rep['directorios'] = procesar_directorios(sal, mun, est)
    rep['otros'] = procesar_otros(sal, mun, est)
    fichas = generar_indicadores(sal, mun, os.path.join(a.crudos, 'hv'), a.raiz)
    rep['fichas'] = len(fichas)
    rep['migracion'] = escribir_migracion(fichas, a.raiz)
    sal.guardar()
    rep['csv'] = [(c['archivo'], c['filas']) for c in sal.catalogo]
    print(json.dumps(rep, ensure_ascii=False, indent=1))


if __name__ == '__main__':
    sys.exit(main())
