# -*- coding: utf-8 -*-
"""
Crea las fichas (website/indicador/<código>/) de los indicadores que tienen
cifras en el Excel de conciliación de los 439, y su hoja de vida en una
migración.

No toca carpetas que ya existan.

Uso:
    python scripts/gen_fichas_439.py <Indicadores_Red_conciliacion_439.xlsx> [carpeta database/seeds]

Con la carpeta de semillas se agregan las cifras que el Excel no tiene
(hojas de la Policía, MinDefensa y Sivigila de los libros del equipo).
"""
import collections
import csv
import io
import json
import os
import sys
import unicodedata

import openpyxl

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
INDICADORES = os.path.join(BASE, 'website', 'indicador')
MIGRACION = os.path.join(BASE, 'database', 'migrations', '051_hoja_vida_indicadores_439.sql')
DIMENSION = {'1': 'Económica', '2': 'Social', '3': 'Ambiental', '4': 'CTeI'}

ECOSISTEMAS = 'Ecosistemas estratégicos y biodiversidad'
AGUA = 'Recurso hídrico y saneamiento ambiental'
GOBERNANZA = 'Gobernanza, control y gestión ambiental'
CALIDAD = 'Calidad ambiental y servicios públicos'

CONFLICTO = {
    'Abandono o despojo de tierras': 'abandono o despojo forzado de tierras',
    'Actos terroristas / Atentados / Combates / Enfrentamientos / Hostigamientos':
        'actos terroristas, combates y hostigamientos',
    'Amenazas': 'amenazas',
    'Desplazamiento Forzado': 'desplazamiento forzado',
    'Homicidios a causa del conflicto armado': 'homicidio',
    'Lesiones Personales Físicas': 'lesiones personales físicas',
    'Lesiones personales psicológicas': 'lesiones personales psicológicas',
    'Otros hechos victimizantes': 'otros hechos victimizantes',
    'Pérdida de bienes muebles o inmuebles': 'pérdida de bienes muebles o inmuebles',
    'Tortura': 'tortura',
    'Vinculación niños, niñas y adolescente a actividades relacionadas con grupos armados':
        'vinculación de niñas, niños y adolescentes a grupos armados',
}
POLICIA = {
    'Feminicidios Polnal': ('Feminicidios registrados por la Policía Nacional', 'feminicidios'),
    'Presuntos homicidios reportados a Policía Nacional':
        ('Presuntos homicidios reportados a la Policía Nacional', 'presuntos homicidios'),
    'Presuntos homicidios por accidente de transito reportados a Policía Nacional':
        ('Muertes en accidentes de tránsito reportadas a la Policía Nacional',
         'muertes en accidentes de tránsito'),
    'Violencia intrafamiliar reportados a Policía nacional':
        ('Violencia intrafamiliar reportada a la Policía Nacional', 'casos de violencia intrafamiliar'),
}
# Cifras que están en los libros del equipo y no en el Excel de conciliación.
# código: (libro, hoja, columna de filtro, valor del filtro)
# La extorsión (2097) no entra: el libro del equipo y datos.gov.co no coinciden.
DEL_EQUIPO = {
    '2096': ('BASE DX OBS SOCIAL - VIOLENCIA.xlsx', 'AMENAZAS_POLICIA', None, None),
    '2098': ('BASE DX OBS SOCIAL - VIOLENCIA.xlsx', 'SECUESTRO_MINDEFENSA', None, None),
    '2099': ('BASE DX OBS SOCIAL - VIOLENCIA.xlsx', 'DELITO SEXUAL_POLICIA', None, None),
    '2082': ('BASE DX OBS SOCIAL - LINEA DISCAPACIDAD.xlsx', 'Enf infecciosas', 'Tipo', 'Varicela'),
}
# nombre en la matriz: (título, categoría, subcategoría, fuente, definición)
FICHAS_EQUIPO = {
    'Amenzas Policía Nacional': ('Amenazas reportadas a la Policía Nacional', 'Violencia', 'Registros policiales',
        'Policía Nacional', 'Número de amenazas en Boyacá según los registros de la Policía Nacional. '
        'La base del equipo llega a marzo de 2026.'),
    'Secuestros Policía Nacional': ('Secuestros registrados', 'Violencia', 'Registros policiales',
        'Ministerio de Defensa Nacional', 'Número de secuestros extorsivos y simples en Boyacá según el Ministerio de Defensa.'),
    'Presunto delito sexual reportado a Policía Nacional': (
        'Presuntos delitos sexuales reportados a la Policía Nacional', 'Violencia', 'Registros policiales',
        'Policía Nacional', 'Número de presuntos delitos sexuales en Boyacá según los registros de la Policía Nacional. '
        'No se suma con las cifras de Fiscalía o Medicina Legal. 2026 es parcial.'),
    'Varicela en población con discapacidad': ('Varicela en población con discapacidad', 'Salud', 'Enfermedades infecciosas',
        'Sivigila · Secretaría de Salud de Boyacá', 'Casos de varicela notificados en personas con discapacidad.'),
}


def del_equipo(semillas):
    """Filas por año, de todo el departamento, con las cifras menores de 5 reservadas."""
    salida, libros = {}, {}
    for codigo, (libro, hoja, col, valor) in DEL_EQUIPO.items():
        if libro not in libros:
            libros[libro] = openpyxl.load_workbook(os.path.join(semillas, libro), read_only=True, data_only=True)
        filas = list(libros[libro][hoja].iter_rows(values_only=True))
        cab = [str(x).strip().upper() for x in filas[0]]
        anio = cab.index('AÑO')
        cant = cab.index('CANTIDAD') if 'CANTIDAD' in cab else None
        suma = collections.Counter()
        for f in filas[1:]:
            if not any(f) or not f[anio] or (col and f[cab.index(col.upper())] != valor):
                continue
            suma[int(f[anio])] += int(f[cant] or 0) if cant is not None else 1
        salida[int(codigo)] = [{
            'anio': a, 'nivel': 'Departamento', 'dane': '15', 'territorio': 'Boyacá', 'desag': '', 'vdesag': '',
            'valor': v if v >= 5 else None, 'unidad': 'casos', 'estado': '' if v >= 5 else 'Reservado',
            'nota': 'Año en curso: cifra parcial' if a >= 2026 else ''} for a, v in sorted(suma.items())]
    return salida


# nombre en la matriz: (título corregido, categoría, subcategoría, definición)
ECONOMIA = {
    'Índice departamental de competitividad (IDC)': (
        'Puntaje general del Índice Departamental de Competitividad', 'Competitividad', 'IDC',
        'Calificación de 0 a 10 de la competitividad del departamento. Un puntaje más alto es mejor.'),
    'Incidencia de Pobreza Multidimensional según sexo del jefe de hogar': (
        'Pobreza multidimensional según sexo del jefe de hogar', 'Pobreza', 'Pobreza multidimensional',
        'Porcentaje de personas en pobreza multidimensional según si el jefe del hogar es hombre o mujer.'),
    'Incidencia de Pobreza Multidimensional según sexo de la persona': (
        'Pobreza multidimensional según sexo de la persona', 'Pobreza', 'Pobreza multidimensional',
        'Porcentaje de hombres y de mujeres en pobreza multidimensional.'),
    'Línea de Pobreza': (
        'Línea de pobreza monetaria', 'Pobreza', 'Pobreza monetaria',
        'Ingreso mensual por persona que se necesita para cubrir una canasta básica. Quien está por debajo es pobre.'),
    'Líneas de Pobreza Monetaria Extrema': (
        'Línea de pobreza monetaria extrema', 'Pobreza', 'Pobreza monetaria',
        'Ingreso mensual por persona que se necesita para comprar los alimentos básicos.'),
    'Coeficiente de Gini': (
        'Coeficiente de Gini', 'Pobreza', 'Desigualdad',
        'Mide la desigualdad de los ingresos: 0 es igualdad total y 1 desigualdad total.'),
    'Incidencia de la Pobreza Monetaria Segun Sexo De La Persona': (
        'Pobreza monetaria según sexo de la persona', 'Pobreza', 'Pobreza monetaria',
        'Porcentaje de hombres y de mujeres cuyo ingreso está por debajo de la línea de pobreza.'),
    'Incidencia de la Pobreza Monetaria Extrema segun sexo de la persona': (
        'Pobreza monetaria extrema según sexo de la persona', 'Pobreza', 'Pobreza monetaria',
        'Porcentaje de hombres y de mujeres cuyo ingreso no alcanza para los alimentos básicos.'),
    'Promedio del Ingreso per cápita de la unidad de gasto de la población': (
        'Ingreso promedio por persona del hogar', 'Pobreza', 'Pobreza monetaria',
        'Ingreso mensual promedio por persona, en pesos corrientes.'),
    'Brecha de la Pobreza Monetaria': (
        'Brecha de la pobreza monetaria', 'Pobreza', 'Pobreza monetaria',
        'Qué tan lejos, en promedio, está el ingreso de los pobres de la línea de pobreza.'),
    'Brecha de la Pobreza Monetaria Extrema': (
        'Brecha de la pobreza monetaria extrema', 'Pobreza', 'Pobreza monetaria',
        'Qué tan lejos, en promedio, está el ingreso de los pobres extremos de la línea de pobreza extrema.'),
    'Incidencia de la pobreza monetaria': (
        'Incidencia de la pobreza monetaria', 'Pobreza', 'Pobreza monetaria',
        'Porcentaje de personas cuyo ingreso está por debajo de la línea de pobreza.'),
    'Personas en situación de pobreza': (
        'Personas en situación de pobreza monetaria', 'Pobreza', 'Pobreza monetaria',
        'Número de personas, en miles, cuyo ingreso está por debajo de la línea de pobreza.'),
    'Inventario porcino en el departamento': (
        'Inventario porcino del departamento', 'Agropecuario', 'Inventario',
        'Número de cerdos registrados en el departamento cada año.'),
    'Producto Interno Bruto PIB a precios corrientes': (
        'Producto Interno Bruto a precios corrientes', 'Variables macroeconómicas', 'PIB',
        'Valor de los bienes y servicios producidos en el año, a los precios de ese año.'),
}
PREDIOS = {
    'Finca con bovinos': 'Fincas con bovinos',
    'Granjas tecnificadas porcinos': 'Granjas porcinas tecnificadas',
    'Predios búfalos': 'Predios con búfalos',
    'Predios aves carne': 'Predios de aves de carne',
    'Predios aves postura': 'Predios de aves de postura',
    'Predios aver reproductoras': 'Predios de aves reproductoras',
    'Predios aves traspatio': 'Predios con aves de traspatio',
    'Predios porcinos comercial familiar': 'Predios porcinos comerciales familiares',
    'Predios porcinos comercial industrial': 'Predios porcinos comerciales industriales',
    'Predios traspatio porcinos': 'Predios con cerdos de traspatio',
}
# Mapas, turismo y CTeI: (categoría, subcategoría, definición)
OTROS = {
    'Prestadores de servicios turísticos activos': ('Turismo', 'Oferta turística',
        'Empresas y personas inscritas y activas en el Registro Nacional de Turismo.'),
    'Habitaciones de alojamiento turístico': ('Turismo', 'Oferta turística',
        'Habitaciones reportadas por los alojamientos inscritos en el Registro Nacional de Turismo.'),
    'Camas de alojamiento turístico': ('Turismo', 'Oferta turística',
        'Camas reportadas por los alojamientos inscritos en el Registro Nacional de Turismo.'),
    'Empleo reportado por prestadores turísticos': ('Turismo', 'Empleo',
        'Empleados que declaran los prestadores inscritos en el Registro Nacional de Turismo.'),
    'Visitantes extranjeros no residentes con destino Boyacá': ('Turismo', 'Visitantes',
        'Extranjeros que al entrar al país declararon como destino un municipio de Boyacá.'),
    'Pasajeros aéreos nacionales con origen o destino Boyacá': ('Turismo', 'Transporte',
        'Pasajeros de vuelos nacionales que salen de Boyacá o llegan a Boyacá.'),
    'Vehículos que pasan por los peajes ANI de Boyacá': ('Turismo', 'Transporte',
        'Vehículos que cruzan los peajes a cargo de la ANI en el departamento. No todos son turistas.'),
    'Visitantes encuestados en los puntos de información turística': ('Turismo', 'Visitantes',
        'Encuestas hechas en los puntos de información turística. No es el total de visitantes.'),
    'Ocupación hotelera (región Central, que incluye Boyacá, y total nacional)': ('Turismo', 'Ocupación',
        'Porcentaje promedio de habitaciones ocupadas. El DANE no publica el dato solo de Boyacá.'),
    'Títulos mineros vigentes por municipio': ('Minería', 'Títulos',
        'Permisos vigentes para explorar o explotar minerales. Un título que toca varios municipios cuenta en cada uno.'),
    'Solicitudes mineras en trámite por municipio': ('Minería', 'Solicitudes',
        'Solicitudes de título minero que aún no se han resuelto. Cada una cuenta en todos los municipios que toca.'),
    'Área titulada para minería por municipio': ('Minería', 'Títulos',
        'Hectáreas de los títulos vigentes que tocan cada municipio. Es el área completa del título, sin repartir.'),
    'Títulos mineros vigentes según año de inscripción': ('Minería', 'Títulos',
        'Año en que se inscribieron los títulos que hoy siguen vigentes. No es la historia de todos los títulos.'),
    'Pozos de hidrocarburos registrados por municipio': ('Hidrocarburos', 'Pozos',
        'Pozos de petróleo o gas que registra la Agencia Nacional de Hidrocarburos.'),
    'Áreas protegidas inscritas por municipio': (ECOSISTEMAS, 'Áreas protegidas',
        'Áreas del Registro Único de Áreas Protegidas que tocan cada municipio.'),
    'Hectáreas en áreas protegidas según año de registro': (ECOSISTEMAS, 'Áreas protegidas',
        'Hectáreas dentro de Boyacá de las áreas protegidas, según el año en que se registraron. Puede haber traslapes.'),
    'Hectáreas de páramo delimitado en Boyacá, por páramo': (ECOSISTEMAS, 'Páramos',
        'Hectáreas de cada páramo delimitado que quedan dentro del departamento.'),
    'Amenaza sísmica por municipio (PGA, retorno de 475 años)': (GOBERNANZA, 'Gestión del riesgo',
        'Aceleración del suelo que tiene 10 % de probabilidad de superarse en 50 años. Entre más alta, más fuerte puede moverse el terreno.'),
    'Sismos con epicentro en Boyacá por año': (GOBERNANZA, 'Gestión del riesgo',
        'Sismos registrados con epicentro en Boyacá. Hasta 2020, magnitud 3,5 o más (SGC); desde 2021, catálogo del USGS. Los dos tramos no se comparan directamente.'),
    'Municipios según riesgo de desabastecimiento de agua': (AGUA, 'Desabastecimiento',
        'Clasificación del IDEAM, con datos de 1998 a 2021, de los municipios que pueden quedarse sin agua por condición seca, húmeda o ambas.'),
    'Índice de salud de la vegetación (VHI), promedio anual por municipio': (ECOSISTEMAS, 'Sequía',
        'Promedio anual del índice satelital de salud de la vegetación, de 0 a 100. Por debajo de 40 indica estrés.'),
    'Semanas del año con estrés por sequía en la vegetación, por municipio': (ECOSISTEMAS, 'Sequía',
        'Semanas del año en que el índice de salud de la vegetación estuvo por debajo de 40.'),
    'Focos de calor por año y municipio, con comparación nacional': (ECOSISTEMAS, 'Incendios',
        'Puntos calientes que detecta el satélite VIIRS de la NASA. Un foco no es necesariamente un incendio confirmado.'),
    'Emergencias por fenómenos naturales por municipio': (GOBERNANZA, 'Gestión del riesgo',
        'Emergencias por fenómenos naturales que reportan la UNGRD, el CDGRD de Boyacá y CORPOBOYACÁ.'),
    'Museos': ('Apropiación social', 'Museos', 'Museos registrados en el departamento.'),
}
CTEI_DEF = {
    'Índice de brecha digital': 'Índice del MinTIC que resume las diferencias en acceso y uso de las TIC. Más bajo es mejor.',
    'Hogares con tenencia de bienes TIC': 'Porcentaje de hogares que tienen cada bien tecnológico.',
    'Hogares con conexión a internet': 'Porcentaje de hogares con internet, por tipo de conexión.',
    'Sitios de uso de internet': 'Lugares donde las personas usan internet.',
    'Razón principal de los hogares sin conexión a internet': 'Por qué los hogares sin internet no lo tienen.',
    'Hogares campesinos con internet': 'Porcentaje de hogares campesinos con internet, por tipo de conexión.',
    'Uso de internet, personas de 5 años y más': 'Porcentaje de personas de 5 años y más que usan internet.',
    'Personas que no usan internet según razón': 'Por qué las personas no usan internet.',
    'Uso de internet de la población campesina': 'Uso de internet entre la población campesina.',
    'Accesos fijos a internet': 'Conexiones fijas a internet en el último corte de cada año.',
    'Suscriptores de televisión por suscripción': 'Conexiones de televisión por suscripción en el último corte de cada año.',
    'Personas que escuchan radio': 'Porcentaje de personas que escuchan radio, por actividad.',
    'Líneas de telefonía fija': 'Líneas de telefonía fija, en millones, en el último corte de cada año.',
    'Razones para no comprar por internet': 'Por qué las personas no compran por internet.',
    'Incidentes de seguridad digital': 'Porcentaje de usuarios que sufrieron cada tipo de incidente de seguridad digital.',
    'Acciones tras un incidente de seguridad digital': 'Qué hicieron las víctimas de un incidente de seguridad digital.',
    'Disponibilidad de bienes TIC en sedes educativas': 'Equipos tecnológicos en promedio por sede educativa.',
    'Sedes educativas con bienes TIC de uso pedagógico': 'Porcentaje de sedes educativas con bienes o servicios TIC para enseñar.',
    'Equipos entregados por Computadores para Educar': 'Equipos entregados cada año por el programa en Boyacá.',
    'Telefonía fija por estrato y proveedor': 'Líneas de telefonía fija en Boyacá en el último corte de cada año.',
    'Cobertura móvil': 'Municipios de Boyacá con cobertura de cada tecnología móvil.',
    'Velocidad de descarga de internet fijo': 'Accesos fijos a internet según la velocidad de descarga.',
    'Hogares beneficiados por última milla': 'Inversión en proyectos de última milla para llevar internet a los hogares.',
    'Delitos informáticos': 'Delitos informáticos denunciados en Boyacá.',
}
# Cifras que no cuadran en el archivo de origen: se publican tal cual, con aviso.
EN_REVISION = {
    'Razón principal de los hogares sin conexión a internet':
        'Dato en revisión: las razones deberían sumar 100 % y suman 140 % en Boyacá 2025 y 162 % en Colombia 2024.',
}
CUENTAS_MUNICIPIO = {'Títulos mineros vigentes por municipio': 'Títulos', 'Solicitudes mineras en trámite por municipio': 'Solicitudes',
                     'Área titulada para minería por municipio': 'Hectáreas', 'Pozos de hidrocarburos registrados por municipio': 'Pozos',
                     'Áreas protegidas inscritas por municipio': 'Áreas', 'Amenaza sísmica por municipio (PGA, retorno de 475 años)': 'Aceleración (gal)',
                     'Índice de salud de la vegetación (VHI), promedio anual por municipio': 'Índice VHI',
                     'Semanas del año con estrés por sequía en la vegetación, por municipio': 'Semanas',
                     'Focos de calor por año y municipio, con comparación nacional': 'Focos',
                     'Emergencias por fenómenos naturales por municipio': 'Emergencias'}


def ficha_de(nombre, grupo):
    """(título, categoría, subcategoría, definición)"""
    if nombre in CONFLICTO:
        h = CONFLICTO[nombre]
        return ('Víctimas del conflicto armado: %s' % h, 'Violencia', 'Conflicto armado',
                'Víctimas de %s por hechos ocurridos en Boyacá, según el año en que se declaró el hecho. '
                'Solo incluye declaraciones de 2020 a junio de 2026 (Registro Único de Víctimas).' % h)
    if nombre in POLICIA:
        titulo, que = POLICIA[nombre]
        return (titulo, 'Violencia', 'Registros policiales',
                'Número de %s en Boyacá según los registros de la Policía Nacional. '
                'No se suma con las cifras de Fiscalía o Medicina Legal.' % que)
    if nombre in ECONOMIA:
        return ECONOMIA[nombre]
    if nombre in PREDIOS:
        t = PREDIOS[nombre]
        return (t, 'Agropecuario', 'Predios', '%s registrados en el censo pecuario del departamento.' % t)
    if nombre in OTROS:
        cat, sub, d = OTROS[nombre]
        return (nombre, cat, sub, d)
    if grupo == 'CTeI':
        return (nombre, 'TIC', 'Conectividad y uso', CTEI_DEF[nombre])
    raise KeyError(nombre)


# ------------------------------------------------------------------ gráficas
def linea(n):
    return int(round(n)) if isinstance(n, float) and n == int(n) else n


def limpio(v):
    return '' if v is None else linea(v)


class Ficha:
    def __init__(self, unidad, fuente, aviso):
        self.unidad, self.fuente, self.aviso = unidad, fuente, aviso
        self.graficas = []

    def grafica(self, clase, titulo, filas, desc='', horizontal='Año', vertical=None, extra=None):
        self.graficas.append({'clase': clase, 'titulo': titulo, 'filas': filas, 'extra': extra,
                              'desc': (desc + ' ' + self.aviso).strip(), 'h': horizontal,
                              'v': vertical if vertical is not None else self.unidad.capitalize()})

    def escribir(self, carpeta, meta):
        os.makedirs(carpeta)
        with io.open(os.path.join(carpeta, 'indicador.info'), 'w', encoding='utf-8', newline='\n') as f:
            for k in ('Categoría', 'Subcategoría', 'Titulo', 'Descripción', 'Etiquetas', 'Fuentes'):
                f.write('%s:%s\n' % (k, meta[k]))
        clases = []
        for n, g in enumerate(self.graficas, 1):
            with io.open(os.path.join(carpeta, '%d.csv' % n), 'w', encoding='utf-8', newline='') as f:
                csv.writer(f, lineterminator='\n').writerows(g['filas'])
            with io.open(os.path.join(carpeta, '%d.info' % n), 'w', encoding='utf-8', newline='\n') as f:
                if g['clase'] == 'Mapa':
                    f.write('Tipo:Mapa\n')
                f.write('Titulo:%s\nDescripción:%s\nVertical:%s\nHorizontal:%s\nFuentes:%s\n'
                        % (g['titulo'], g['desc'], g['v'], g['h'], self.fuente))
            clases.append(clase_js(n, g))
        nombres = ','.join('Chart%d' % i for i in range(1, len(clases) + 1))
        with io.open(os.path.join(carpeta, 'display.js'), 'w', encoding='utf-8', newline='\n') as f:
            f.write('\n\n'.join(clases) + "\n\nclass Display extends AbstractDisplay{\n"
                    "\tconstructor(){ super(['corechart','table'],[%s]); }\n}\n" % nombres)


def clase_js(n, g):
    if g['clase'] == 'Mapa':
        return ("class Chart%d extends AbstractMap{\n\tconstructor(info,csv,chart){\n"
                "\t\tsuper(info,csv,chart,%s,'Año');\n\t}\n}" % (n, json.dumps(g['extra'], ensure_ascii=False)))
    anio = ("\tformat(){\n\t\tif(this._data.getColumnType(0)=='number'){\n"
            "\t\t\tnew google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);\n\t\t}\n\t}\n")
    if g['clase'] == 'Table':
        opciones = "{width: '100%', height: '430px'}"
    else:
        ejes = {'LineChart': "hAxis: {title: info['horizontal'], format: Patterns.year}, vAxis: {title: info['vertical']}, pointSize: 6,",
                'ColumnChart': "hAxis: {title: info['horizontal'], format: Patterns.year}, vAxis: {title: info['vertical'], minValue: 0},",
                'BarChart': "hAxis: {title: info['vertical'], minValue: 0},"}[g['clase']]
        area = "{left: 260, right: 30, top: 50, bottom: 50}" if g['clase'] == 'BarChart' else "{left: 90, right: 30, top: 60, bottom: 50}"
        opciones = "{%s chartArea: %s}" % (ejes, area)
    return ("class Chart%d extends AbstractChart{\n%s\tgetOptions(info){\n\t\treturn %s;\n\t}\n"
            "\tgetType(div){ return new google.visualization.%s(div); }\n}" % (n, anio, opciones, g['clase']))


def tipo_serie(anios):
    return 'LineChart' if len(anios) >= 4 else 'ColumnChart'


def por_municipio(ficha, nombre, filas, dep, nac):
    mun = [r for r in filas if r['nivel'] == 'Municipio']
    etiqueta = CUENTAS_MUNICIPIO[nombre]
    anios = sorted({r['anio'] for r in mun})
    ultimo = anios[-1]
    ficha.grafica('Mapa', 'Mapa por municipio',
                  [['geo', 'Municipio', 'Año', etiqueta]] +
                  [[r['dane'], r['territorio'], r['anio'], limpio(r['valor'])] for r in mun],
                  'Toque un municipio para ver su cifra.', vertical=etiqueta, extra=etiqueta)
    tabla = collections.defaultdict(dict)
    nivel = {}
    for r in mun:
        tabla[r['territorio']][r['anio']] = r['valor']
        nivel[r['territorio']] = r['vdesag']
    ver = anios[-8:]
    con_nivel = nombre.startswith('Amenaza')
    cab = ['Municipio'] + ([str(a) for a in ver] if len(anios) > 1 else [etiqueta]) + (['Nivel NSR-10'] if con_nivel else [])
    orden = sorted(tabla, key=lambda m: (-(tabla[m].get(ultimo) or 0), m))
    ficha.grafica('Table', 'Todos los municipios',
                  [cab] + [[m] + [limpio(tabla[m].get(a)) for a in ver] + ([nivel[m]] if con_nivel else []) for m in orden],
                  '%d municipios con cifra. Toque un encabezado para ordenar.' % len(tabla), horizontal='Municipio')
    if len({r['anio'] for r in dep}) > 1:
        series(ficha, dep, nac, 'Boyacá por año')
    elif dep and nac:
        ficha.grafica('Table', 'Boyacá y Colombia',
                      [['Territorio', 'Año', etiqueta]] + [[r['territorio'], str(r['anio']), limpio(r['valor'])] for r in dep + nac],
                      'Total del departamento frente al país.', horizontal='Territorio')


def series(ficha, dep, nac, titulo):
    """Serie anual sin desagregación."""
    anios = sorted({r['anio'] for r in dep})
    a = {r['anio']: r['valor'] for r in dep}
    b = {r['anio']: r['valor'] for r in nac}
    nombre_dep = dep[0]['territorio']
    if len(anios) == 1:
        ficha.grafica('Table', 'Cifra del último corte',
                      [['Territorio', 'Año', ficha.unidad.capitalize()]] +
                      [[r['territorio'], str(r['anio']), limpio(r['valor'])] for r in dep + nac], horizontal='Territorio')
        return
    comparables = nac and ficha.unidad in ('porcentaje', 'índice')
    if comparables:
        ficha.grafica(tipo_serie(anios), titulo if titulo != 'Boyacá por año' else 'Boyacá frente a Colombia',
                      [['Año', nombre_dep, 'Colombia']] + [[x, limpio(a.get(x)), limpio(b.get(x))] for x in anios])
        return
    ficha.grafica(tipo_serie(anios), titulo, [['Año', nombre_dep]] + [[x, limpio(a[x])] for x in anios])
    if nac:
        ficha.grafica(tipo_serie(anios), 'Colombia por año',
                      [['Año', 'Colombia']] + [[x, limpio(b.get(x))] for x in anios],
                      'Total nacional, en gráfica aparte porque la escala es muy distinta.')


def desagregado(ficha, dep, nac):
    anios = sorted({r['anio'] for r in dep})
    cats = list(collections.OrderedDict((r['vdesag'], 1) for r in dep))
    a = {(r['anio'], r['vdesag']): r['valor'] for r in dep}
    b = {(r['anio'], r['vdesag']): r['valor'] for r in nac}
    rotulo = dep[0]['desag']
    ultimo = anios[-1]
    if len(anios) > 1 and len(cats) <= 8:
        ficha.grafica(tipo_serie(anios), 'Boyacá por año',
                      [['Año'] + cats] + [[x] + [limpio(a.get((x, c))) for c in cats] for x in anios])
    if len(anios) == 1 or len(cats) > 8 or (nac and ficha.unidad in ('porcentaje', 'índice')):
        cab = [rotulo, 'Boyacá'] + (['Colombia'] if nac else [])
        filas = [[c, limpio(a.get((ultimo, c)))] + ([limpio(b.get((ultimo, c)))] if nac else [])
                 for c in sorted(cats, key=lambda c: -(a.get((ultimo, c)) or 0))]
        ficha.grafica('BarChart', ('Boyacá y Colombia' if nac else 'Boyacá') + ' en %d' % ultimo, [cab] + filas,
                      horizontal=rotulo)
    if len(anios) > 1:
        cab = ['Año', rotulo, 'Boyacá'] + (['Colombia'] if nac else [])
        filas = [[str(x), c, limpio(a.get((x, c)))] + ([limpio(b.get((x, c)))] if nac else [])
                 for x in reversed(anios) for c in cats if (x, c) in a]
        ficha.grafica('Table', 'Todos los datos', [cab] + filas, horizontal='Año')


def armar(ficha, nombre, filas):
    niv = collections.defaultdict(list)
    for r in filas:
        niv[r['nivel']].append(r)
    dep = niv['Departamento'] or niv['Región']
    nac = niv['Nacional']
    if nombre.startswith('Municipios según riesgo'):
        cuenta = [r for r in dep]
        ficha.grafica('ColumnChart', 'Municipios por categoría',
                      [['Categoría', 'Municipios']] + [[r['vdesag'], limpio(r['valor'])] for r in cuenta],
                      horizontal='Categoría', vertical='Municipios')
        ficha.grafica('Table', 'Qué municipios hay en cada categoría',
                      [['Municipio', 'Categoría']] +
                      sorted([[r['territorio'], r['vdesag']] for r in niv['Municipio']], key=lambda x: (x[1], x[0])),
                      horizontal='Municipio')
    elif niv['Municipio']:
        por_municipio(ficha, nombre, filas, dep, nac)
    elif dep and dep[0]['desag']:
        desagregado(ficha, dep, nac)
    else:
        series(ficha, dep, nac, 'Boyacá por año' if niv['Departamento'] else 'Región Central y total nacional')


def sql(v):
    return 'NULL' if v is None else "'" + str(v).replace('\\', '\\\\').replace("'", "''") + "'"


def sin_tildes(s):
    return unicodedata.normalize('NFD', s).encode('ascii', 'ignore').decode()


def main():
    libro = openpyxl.load_workbook(sys.argv[1], read_only=True)
    datos = collections.defaultdict(list)
    for r in list(libro['Datos nuevos'].iter_rows(values_only=True))[1:]:
        datos[r[0]].append({'anio': r[1], 'nivel': r[3], 'dane': r[4], 'territorio': r[5], 'desag': r[6] or '',
                            'vdesag': r[7] or '', 'valor': r[10], 'unidad': r[11], 'estado': r[14], 'nota': r[15] or ''})
    if len(sys.argv) > 2:
        datos.update(del_equipo(sys.argv[2]))
    creadas, saltadas, hoja = [], [], []
    for r in list(libro['Por crear'].iter_rows(values_only=True))[1:]:
        codigo, obs, nombre, grupo, fuente = r[:5]
        filas = datos.get(codigo, [])
        if not any(f['valor'] is not None for f in filas):
            saltadas.append((codigo, nombre, 'sin cifras' if not filas else 'todas las cifras reservadas'))
            continue
        carpeta = os.path.join(INDICADORES, str(codigo))
        if os.path.exists(carpeta):
            saltadas.append((codigo, nombre, 'la carpeta ya existe'))
            continue
        if nombre in FICHAS_EQUIPO:
            titulo, categoria, sub, fuente, definicion = FICHAS_EQUIPO[nombre]
        else:
            titulo, categoria, sub, definicion = ficha_de(nombre, grupo)
        unidad = filas[0]['unidad']
        avisos = []
        if any(f['estado'] == 'Reservado' for f in filas):
            avisos.append('Los años con menos de 5 casos no se publican.')
        if any(f['nota'].startswith('Año en curso') for f in filas) or (titulo.startswith('Víctimas') and any(f['anio'] >= 2026 for f in filas)):
            avisos.append('El año en curso es parcial.')
        if nombre in EN_REVISION:
            avisos.append(EN_REVISION[nombre])
            definicion += ' ' + EN_REVISION[nombre]
        ficha = Ficha(unidad, fuente, ' '.join(avisos))
        armar(ficha, nombre, filas)
        anios = sorted({f['anio'] for f in filas if f['valor'] is not None})
        periodo = str(anios[0]) if len(anios) == 1 else '%d-%d' % (anios[0], anios[-1])
        ficha.escribir(carpeta, {'Categoría': categoria, 'Subcategoría': sub, 'Titulo': titulo,
                                 'Descripción': definicion, 'Etiquetas': '%s | %s' % (categoria, sub), 'Fuentes': fuente})
        dims = ['Año']
        if any(f['nivel'] == 'Municipio' for f in filas):
            dims.append('Municipio')
        dims += sorted({f['desag'] for f in filas if f['desag']})
        geo = ' / '.join(x for x in ('Municipio', 'Departamento', 'Región', 'Nacional')
                         if any(f['nivel'] == x for f in filas))
        hoja.append((codigo, int(str(codigo)[0]), titulo, DIMENSION[str(codigo)[0]], categoria,
                     '%s, %s' % (categoria, sub), unidad.capitalize(), ', '.join(dims), geo, definicion,
                     None, 'Anual', periodo, 'Página web', fuente, None, None,
                     'Secretaría de Planeación de Boyacá · Dirección de Seguimiento y Planeación Territorial',
                     ' '.join(avisos) or None, 'DISPONIBLE', 'published'))
        creadas.append((codigo, obs, titulo, len(ficha.graficas)))

    columnas = ('id, observatory_id, title, category_1, category_2, tags, unit, thematic_breakdown, '
                'geographic_breakdown, definition, calculation_formula, periodicity, baseline_date, delivery_form, '
                'source, source_link, actors, responsible_entity, observations, availability_status, content_status')
    if hoja:
        # una migración ya publicada no se reescribe
        destino, n = MIGRACION, 51
        while os.path.exists(destino):
            n += 1
            destino = MIGRACION.replace('051_', '%03d_' % n)
        with io.open(destino, 'w', encoding='utf-8', newline='\n') as f:
            f.write('-- %03d: hoja de vida de los indicadores creados para completar la lista de 439.\n'
                    '-- INSERT IGNORE: no pisa lo que se edite después en el CMS.\n\nSET NAMES utf8mb4;\n\n' % n)
            for h in hoja:
                f.write('INSERT IGNORE INTO indicators (%s) VALUES (%s);\n'
                        % (columnas, ', '.join(str(v) if isinstance(v, int) else sql(v) for v in h)))
    print('creadas', len(creadas), collections.Counter(c[1] for c in creadas))
    print('gráficas', sum(c[3] for c in creadas))
    print('saltadas', saltadas)


if __name__ == '__main__':
    main()
