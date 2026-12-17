<?php
/**
 * Información estructurada por línea/categoría de cada observatorio.
 *
 * Estructura: [slug_observatorio => [categoria_2_orden => { intro, consulta[], fuentes[], periodicidad, image }]]
 *
 * Estas tarjetas se muestran al inicio del micrositio (debajo del hero) y al
 * hacer click se abre un modal con la información detallada.
 *
 * Si una categoría está en la BD pero no aquí, se usan defaults derivados
 * del catálogo de indicadores.
 */
return [
    'economico' => [
        'Pobreza' => [
            'intro' => 'Mide y monitorea la incidencia de la pobreza multidimensional y monetaria en el departamento, así como las brechas entre cabeceras urbanas y zonas rurales.',
            'consulta' => [
                'Tasa de analfabetismo, bajo logro educativo, inasistencia escolar, rezago escolar',
                'Acceso a servicios de salud, aseguramiento, primera infancia',
                'Condiciones de vivienda, materiales, hacinamiento, servicios públicos',
                'Trabajo informal, trabajo infantil, desempleo de larga duración',
                'Línea de pobreza monetaria, brecha y coeficiente de Gini',
            ],
            'fuentes' => ['DANE — IPM', 'DANE — Pobreza monetaria', 'GEIH'],
            'periodicidad' => 'Anual',
        ],
        'Calidad de vida' => [
            'intro' => 'Caracterización de hogares, viviendas y personas a partir de la Encuesta de Calidad de Vida (ECV) del DANE, con foco en bienestar y condiciones del entorno.',
            'consulta' => [
                'Tipología de hogares y tenencia de vivienda',
                'Acceso a servicios públicos, internet y bienes del hogar',
                'Percepción de pobreza, situación económica y satisfacción con la vida',
                'Salud, educación, nutrición y cuidado de la primera infancia',
            ],
            'fuentes' => ['DANE — Encuesta de Calidad de Vida (ECV)'],
            'periodicidad' => 'Anual',
        ],
        'Calidad de vida campesina' => [
            'intro' => 'Indicadores específicos de hogares y personas que se autorreconocen como campesinos, derivados del módulo especial de la ECV.',
            'consulta' => [
                'Caracterización de hogares campesinos y personas que se identifican como tales',
                'Acceso a servicios públicos, agua y saneamiento básico',
                'Educación, salud y seguridad social en el ámbito rural',
                'Conectividad, satisfacción y autopercepción de pobreza',
            ],
            'fuentes' => ['DANE — ECV módulo hogares campesinos'],
            'periodicidad' => 'Anual',
        ],
        'Agropecuario' => [
            'intro' => 'Monitorea el desempeño del sector agropecuario del departamento: producción, áreas sembradas y cosechadas, inventario pecuario y sacrificio.',
            'consulta' => [
                'Volumen y áreas de producción agrícola por cultivo y municipio',
                'Inventario bovino, bufalino, avícola, porcino, caprino y ovino',
                'Predios pecuarios, granjas tecnificadas y traspatio',
                'Sacrificio bovino y porcino',
            ],
            'fuentes' => ['UPRA — EVA', 'ICA — Censo pecuario', 'FEDEGAN', 'Federación Nacional de Cafeteros'],
            'periodicidad' => 'Anual',
        ],
        'Minería' => [
            'intro' => 'Indicadores de producción, comercio exterior y seguridad del sector minero-energético del departamento.',
            'consulta' => [
                'Producción de hidrocarburos (petróleo y gas) por campo y operador',
                'Producción de minerales (carbón, esmeralda, materiales de construcción)',
                'Exportaciones e importaciones del sector',
                'Accidentalidad minera (eventos, afectados, modalidad)',
            ],
            'fuentes' => ['UPME — SIMCO', 'Agencia Nacional de Hidrocarburos (ANH)', 'Secretaría de Minas de Boyacá'],
            'periodicidad' => 'Mensual / Anual',
        ],
        'Política Fiscal' => [
            'intro' => 'Seguimiento a las finanzas territoriales municipales y departamentales: ingresos, gastos, desempeño fiscal y racionalidad del gasto.',
            'consulta' => [
                'Ingresos totales municipales (corrientes, tributarios, de capital)',
                'Gastos de funcionamiento e inversión',
                'Recursos de capital y regalías',
                'Índice de Desempeño Fiscal (IDF) y Medición de Desempeño Municipal (MDM)',
                'Cuentas por pagar y reservas presupuestales',
            ],
            'fuentes' => ['DNP — CIFFIT', 'DNP — Dirección de Descentralización y Fortalecimiento Fiscal'],
            'periodicidad' => 'Anual',
        ],
        'Turismo' => [
            'intro' => 'Caracterización de los viajeros que visitan el departamento a partir de la Encuesta de Turismo (SITUR) de la Secretaría sectorial.',
            'consulta' => [
                'Origen y destino de los viajeros',
                'Motivo del viaje, tiempo de permanencia y tipo de alojamiento',
                'Presupuesto y nivel de satisfacción',
                'Comportamiento estacional y por provincia',
            ],
            'fuentes' => ['Secretaría de Turismo de Boyacá — SITUR'],
            'periodicidad' => 'Mensual',
        ],
        'Variables macroeconómicas' => [
            'intro' => 'Indicadores macroeconómicos territoriales como Producto Interno Bruto y el Índice Departamental de Competitividad (IDC).',
            'consulta' => [
                'PIB departamental a precios corrientes y constantes',
                'PIB por habitante (per cápita)',
                'PIB por actividad económica',
                'Índice Departamental de Competitividad (IDC) por factor y pilar',
            ],
            'fuentes' => ['DANE — Cuentas Nacionales Departamentales', 'Consejo Privado de Competitividad — Compite'],
            'periodicidad' => 'Anual',
        ],
    ],

    'social' => [
        'Demografía' => [
            'intro' => 'Proyecciones y estructura de la población del departamento por sexo, edad, área geográfica y ciclo de vida.',
            'consulta' => ['Población total y proyecciones', 'Distribución por sexo y edad', 'Área urbana y rural', 'Ciclo de vida'],
            'fuentes' => ['DANE — Proyecciones de Población'],
            'periodicidad' => 'Anual',
        ],
        'Discapacidad' => [
            'intro' => 'Caracterización de las personas con discapacidad del departamento: registros, deportistas y atención educativa.',
            'consulta' => ['Certificados de discapacidad emitidos', 'Personas con discapacidad por tipo', 'Deportistas con discapacidad', 'Cobertura educativa por etnia y discapacidad'],
            'fuentes' => ['RLCPD — MinSalud', 'Indeportes Boyacá', 'Ministerio de Educación — SIMAT'],
            'periodicidad' => 'Anual',
        ],
        'Educación' => [
            'intro' => 'Indicadores del sistema educativo: cobertura, matrícula, deserción, repitencia, aprobación y resultados de pruebas estandarizadas.',
            'consulta' => ['Cobertura por nivel', 'Matriculados por nivel y por etnia/discapacidad', 'Deserción, repitencia, aprobación y reprobación', 'Resultados Pruebas Saber', 'Infraestructura educativa', 'Programa de Alimentación Escolar (PAE)'],
            'fuentes' => ['Ministerio de Educación Nacional — SIMAT', 'Secretaría de Educación de Boyacá', 'ICFES'],
            'periodicidad' => 'Anual',
        ],
        'Familia' => [
            'intro' => 'Condiciones de vida y bienestar de los hogares boyacenses con énfasis en la familia y pobreza multidimensional por sexo.',
            'consulta' => ['ECV — Encuesta de Calidad de Vida', 'ECV HCAMP — Hogares campesinos', 'Pobreza multidimensional según sexo'],
            'fuentes' => ['DANE — ECV', 'DANE — Censo'],
            'periodicidad' => 'Anual',
        ],
        'Juventud' => [
            'intro' => 'Indicadores de la población joven del departamento que abarcan salud, educación, violencia, derechos humanos y participación.',
            'consulta' => ['Fecundidad en adolescentes', 'Violencias y muertes (Medicina Legal)', 'Mortalidad VIH, materno-infantil', 'Cobertura de afiliación al SGSSS', 'Adolescentes aprehendidos y Consejo de adolescentes'],
            'fuentes' => ['DANE', 'Medicina Legal', 'SIVIGILA', 'ICBF', 'UARIV'],
            'periodicidad' => 'Trimestral / Anual',
        ],
        'Responsabilidad Penal' => [
            'intro' => 'Sistema de Responsabilidad Penal para Adolescentes (SRPA): aprehensiones, sanciones y participación en consejos.',
            'consulta' => ['Adolescentes aprehendidos', 'Ejecución de sanciones ICBF', 'Consejo de adolescentes'],
            'fuentes' => ['ICBF — SRPA', 'Policía Nacional'],
            'periodicidad' => 'Anual',
        ],
        'Salud' => [
            'intro' => 'Indicadores del sistema de salud: mortalidad, morbilidad, cobertura, vacunación, atención materno-infantil y enfermedades transmisibles.',
            'consulta' => ['Mortalidad por causa (VIH, ERA, desnutrición, perinatal, prematura, <5 años)', 'Morbilidad materna extrema (MME)', 'Vacunación y partos atendidos', 'Cobertura SGSSS por edad', 'Enfermedades infecciosas y transmitidas por vector', 'Cáncer infantil y leucemia'],
            'fuentes' => ['MinSalud — SISPRO', 'SIVIGILA', 'Secretaría de Salud de Boyacá'],
            'periodicidad' => 'Mensual / Anual',
        ],
        'Pueblos indígenas' => [
            'intro' => 'Situación de las comunidades indígenas del departamento: población, salud, educación, vivienda y acceso a servicios, con enfoque diferencial.',
            'consulta' => ['Población indígena por municipio y resguardo', 'Salud y aseguramiento', 'Educación y permanencia escolar', 'Vivienda y servicios públicos'],
            'fuentes' => ['DANE — Censo Nacional de Población y Vivienda', 'Ministerio del Interior — Dirección de Asuntos Indígenas', 'Secretaría de Salud de Boyacá'],
            'periodicidad' => 'Anual',
        ],
        'Violencia' => [
            'intro' => 'Hechos victimizantes, violencia intrafamiliar, sexual, conflicto armado, feminicidio, suicidio y atenciones médicas asociadas.',
            'consulta' => ['Atenciones médicas por tipo de violencia', 'Intentos de suicidio', 'Víctimas del conflicto armado', 'Feminicidios', 'Violencias y muertes — Medicina Legal', 'Convivencia escolar'],
            'fuentes' => ['Medicina Legal — Forensis', 'UARIV', 'Policía Nacional', 'Sistema de Convivencia Escolar (SIUCE)'],
            'periodicidad' => 'Mensual / Anual',
        ],
    ],

    'ambiente' => [
        'Ecosistemas estratégicos y biodiversidad' => [
            'intro' => 'Delimitación y estado de los ecosistemas que sostienen la oferta hídrica y la biodiversidad del departamento: páramos, humedales, bosques, rondas hídricas, acuíferos y áreas forestales.',
            'consulta' => [
                'Área de páramos por municipio y complejo de páramos',
                'Área de humedales y de rondas hídricas acotadas',
                'Área de acuíferos (sistema acuífero de Tunja)',
                'Cobertura de bosque estable y su participación en el área municipal',
                'Áreas forestales de protección y de producción',
            ],
            'fuentes' => ['CORPOBOYACÁ — Sistema de Información Geográfica', 'Secretaría de Ambiente y Desarrollo Sostenible'],
            'periodicidad' => 'Anual',
        ],
        'Recurso hídrico y saneamiento ambiental' => [
            'intro' => 'Acceso, calidad y continuidad del agua para consumo humano, saneamiento de aguas residuales y trámites de uso del recurso hídrico en el departamento.',
            'consulta' => [
                'Cobertura de acueducto y alcantarillado (urbana y rural)',
                'Continuidad del servicio de acueducto (horas/día)',
                'Índice de Riesgo de la Calidad del Agua (IRCA) urbano y rural nucleado',
                'Municipios con sistema de tratamiento de aguas residuales y vinculados al PDA',
                'Acueductos rurales, concesiones de agua y permisos de vertimiento',
            ],
            'fuentes' => ['Ministerio de Vivienda, Ciudad y Territorio — Monitoreo SGP-APSB', 'CORPOBOYACÁ', 'Empresa de Servicios Públicos de Boyacá', 'Secretaría de Ambiente y Desarrollo Sostenible'],
            'periodicidad' => 'Anual',
        ],
        'Gobernanza, control y gestión ambiental' => [
            'intro' => 'Autoridad ambiental, control al uso de los recursos naturales, atención de emergencias y procesos de educación y cultura ambiental.',
            'consulta' => [
                'Permisos de aprovechamiento forestal, licencias ambientales y registro de plantaciones',
                'Delitos contra los recursos naturales y el medio ambiente',
                'Emergencias ambientales atendidas y hectáreas afectadas por incendios',
                'Campañas de recolección de envases de agroquímicos (posconsumo)',
                'PRAES, PROCEDAS y CIDEAS acompañados',
            ],
            'fuentes' => ['CORPOBOYACÁ', 'Policía Nacional — SIEDCO', 'UNGRD', 'Secretaría de Ambiente y Desarrollo Sostenible'],
            'periodicidad' => 'Anual',
        ],
        'Salud ambiental' => [
            'intro' => 'Eventos de interés en salud pública asociados a la interacción entre las personas, los animales y el ambiente, notificados al SIVIGILA.',
            'consulta' => [
                'Agresiones por animales potencialmente transmisores de rabia',
                'Accidente ofídico (mordedura de serpiente)',
                'Accidentes por otros animales venenosos',
                'Desagregación por sexo, ciclo de vida, provincia y municipio de ocurrencia',
            ],
            'fuentes' => ['Instituto Nacional de Salud — SIVIGILA', 'Secretaría de Salud de Boyacá'],
            'periodicidad' => 'Semanal / Anual',
        ],
        'Calidad ambiental y servicios públicos' => [
            'intro' => 'Calidad del aire, manejo de residuos sólidos y cobertura de los servicios públicos domiciliarios asociados al desempeño ambiental del territorio.',
            'consulta' => [
                'Calidad del aire: PM10, PM2.5, SO₂, NO₂, CO y ozono por estación de monitoreo',
                'Disposición final de residuos sólidos (toneladas/día y tipo de sitio)',
                'Cobertura del servicio de aseo y municipios prestadores directos',
                'Índice de Cobertura de Energía Eléctrica (ICEE) y viviendas sin servicio',
                'Prácticas de ahorro de energía y agua en edificaciones',
            ],
            'fuentes' => ['CORPOBOYACÁ — Red de monitoreo de calidad del aire', 'Ministerio de Vivienda, Ciudad y Territorio', 'UPME — SIMEC', 'DANE — Economía circular'],
            'periodicidad' => 'Anual',
        ],
    ],

    'genero' => [
        'Contexto Socio demográfico' => [
            'intro' => 'Caracterización demográfica de la población femenina del departamento.',
            'consulta' => ['Población femenina total y proyecciones', 'Nacidas vivas', 'Mujeres con certificado de discapacidad'],
            'fuentes' => ['DANE, Proyecciones de Población', 'DANE, Estadísticas Vitales', 'RLCPD, MinSalud'],
            'periodicidad' => 'Anual',
        ],
        'Salud Sexual y Reproductiva' => [
            'intro' => 'Salud sexual y reproductiva y mortalidad de la población femenina del departamento.',
            'consulta' => ['Embarazo en niñas y adolescentes', 'Mortalidad perinatal y neonatal', 'Bajo peso al nacer', 'Mortalidad por VIH/SIDA', 'Mortalidad prematura por enfermedades crónicas'],
            'fuentes' => ['MinSalud, SISPRO', 'SIVIGILA', 'Secretaría de Salud de Boyacá'],
            'periodicidad' => 'Mensual / Anual',
        ],
        'Educación y TIC' => [
            'intro' => 'Indicadores educativos con desagregación por sexo y nivel.',
            'consulta' => ['Mujeres matriculadas por nivel', 'Tasa de repitencia', 'Tasa de cobertura neta y bruta'],
            'fuentes' => ['Ministerio de Educación Nacional (SIMAT)'],
            'periodicidad' => 'Anual',
        ],
        'Participación y Liderazgo' => [
            'intro' => 'Participación política y comunitaria de las mujeres del departamento.',
            'consulta' => ['Mujeres en juntas de acción comunal', 'Mujeres concejalas y alcaldesas electas', 'Mujeres en consejos territoriales de planeación', 'Mujeres en consejos de juventud', 'Programa Mujer Visionaria'],
            'fuentes' => ['Registraduría Nacional', 'Secretaría de la Mujer y Equidad de Género', 'DNP, Consejos Territoriales de Planeación'],
            'periodicidad' => 'Cuatrienal',
        ],
        'Empoderamiento económico' => [
            'intro' => 'Autonomía económica de las mujeres del departamento.',
            'consulta' => ['Pobreza monetaria por sexo', 'Pobreza multidimensional por sexo'],
            'fuentes' => ['DANE, GEIH', 'DANE, ECV'],
            'periodicidad' => 'Anual',
        ],
        'Construcción de paz' => [
            'intro' => 'Mujeres en procesos de desmovilización y reincorporación.',
            'consulta' => ['Mujeres desmovilizadas que ingresaron al proceso de reintegración', 'Mujeres con proceso de reincorporación activo'],
            'fuentes' => ['Agencia para la Reincorporación y la Normalización (ARN)'],
            'periodicidad' => 'Anual',
        ],
        'Vida libre de Violencias' => [
            'intro' => 'Hechos victimizantes contra las mujeres del departamento: atenciones médicas, feminicidios, intentos de suicidio, lesiones no fatales y muertes violentas.',
            'consulta' => ['Atenciones médicas por violencia', 'Feminicidios', 'Violencia de pareja, interpersonal y entre otros familiares', 'Presunto delito sexual', 'Intentos de suicidio', 'Muertes violentas', 'Desaparición forzada y secuestro'],
            'fuentes' => ['Medicina Legal, Forensis', 'SIVIGILA, violencias', 'ICBF', 'Unidad para las Víctimas'],
            'periodicidad' => 'Mensual / Anual',
        ],
    ],
    'seguridad' => [
        "M2 · Protección de la vida e integridad personal" => [
            'intro' => "Homicidios, lesiones personales, muertes en accidentes de transporte e intento de suicidio en Boyacá frente al país.",
            'consulta' => ["Homicidios por año, sexo, arma y municipio", "Presuntos homicidios y lesiones no fatales (Medicina Legal)", "Muertes en accidentes de transporte", "Intento de suicidio por sexo y ciclo de vida"],
            'fuentes' => ["MinDefensa", "Medicina Legal", "SIVIGILA"],
            'periodicidad' => "Mensual a anual",
        ],
        "M3 · Protección de la mujer, la familia y la niñez" => [
            'intro' => "Violencia intrafamiliar, violencias sexuales y feminicidios, con enfoque en mujeres, niñas, niños y adolescentes.",
            'consulta' => ["Violencia intrafamiliar por sexo y ciclo de vida", "Presuntos delitos sexuales, incluidos contra NNA", "Feminicidios (agregado, con reserva estadística)"],
            'fuentes' => ["Medicina Legal"],
            'periodicidad' => "Anual",
        ],
        "M4 · Seguridad ciudadana y economías criminales" => [
            'intro' => "Delitos contra el patrimonio y la libertad, delitos informáticos y ambientales, víctimas del conflicto y presencia de economías ilegales.",
            'consulta' => ["Hurto a personas, residencias, vehículos y motos", "Extorsión, secuestro y amenazas", "Delitos informáticos y ambientales", "Víctimas del conflicto y minería en formalización"],
            'fuentes' => ["MinDefensa", "Policía Nacional", "Unidad para las Víctimas", "ANM"],
            'periodicidad' => "Mensual",
        ],
        "M5 · Convivencia ciudadana" => [
            'intro' => "Llamadas a la línea 123 y comportamientos contrarios a la convivencia (Ley 1801) por municipio, hora y tipo.",
            'consulta' => ["Conflictividad de convivencia por 100.000 habitantes", "Riñas, ruido y violencia intrafamiliar reportados al 123", "Medidas correctivas del RNMC"],
            'fuentes' => ["Policía Nacional · SIES 123", "RNMC"],
            'periodicidad' => "Anual",
        ],
        "M6 · Respuesta institucional y acceso a la justicia" => [
            'intro' => "Denuncias y avance de los procesos penales, capturas, conciliación, población privada de la libertad, emergencias y alertas tempranas.",
            'consulta' => ["Procesos de la Fiscalía por etapa", "Capturas", "Solicitudes de conciliación", "Población privada de la libertad", "Alertas tempranas de la Defensoría"],
            'fuentes' => ["Fiscalía", "Policía Nacional", "MinJusticia", "INPEC", "Defensoría del Pueblo"],
            'periodicidad' => "Mensual a anual",
        ],
        "M7 · Capacidad institucional y territorio" => [
            'intro' => "Dónde están las estaciones de policía, comisarías, despachos judiciales, fiscalías, bomberos y demás sedes, y cómo se compara la cobertura con la carga delictiva.",
            'consulta' => ["Oferta institucional por municipio", "Frentes de seguridad y organizaciones comunitarias", "Flujos migratorios"],
            'fuentes' => ["Directorios oficiales", "Policía Nacional", "Migración Colombia"],
            'periodicidad' => "Anual",
        ],
        "M8 · Participación ciudadana y percepción" => [
            'intro' => "Resultados de la encuesta ciudadana del Plan Decenal (2026): percepción de seguridad, victimización, confianza institucional y situación de jóvenes, mujeres y grupos étnicos.",
            'consulta' => ["Percepción de seguridad de día y de noche", "Victimización y denuncia", "Confianza en la fuerza pública y en las instituciones"],
            'fuentes' => ["Encuesta ciudadana del Plan Decenal"],
            'periodicidad' => "Única medición (2026)",
        ],
        "M9 · Acciones estratégicas y avance del Plan 2036" => [
            'intro' => "Dimensiones, problemas, factores de cambio, líneas y acciones estratégicas priorizadas del Plan Decenal de Seguridad y Convivencia 2026-2036.",
            'consulta' => ["Dimensiones y enfoques del Plan", "Árbol de problemas y factores de cambio", "Banco de acciones e iniciativas priorizadas"],
            'fuentes' => ["Gobernación de Boyacá"],
            'periodicidad' => "Anual",
        ],
    ],
];
