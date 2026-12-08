<?php
/**
 * Definición inicial del tablero del Observatorio Social. Reemplaza el Power BI
 * «Dimensión social» (47 páginas): violencias (páginas 2 a 46) y proyección de
 * población del DANE (página 47). Las 45 páginas de violencia, casi todas con
 * la misma plantilla, quedan en páginas por fuente con filtros: una página por
 * hoja del Excel en lugar de una por categoría.
 *
 * Diferencias de criterio frente al Power BI (ver comparacion.md):
 *   - No se suman registros de fuentes distintas en una misma cifra
 *     (Medicina Legal, SIVIGILA, ICBF, Fiscalía y Policía cuentan cosas distintas
 *     y un mismo hecho puede estar en varias). Cada fuente tiene su propia cifra.
 *   - Los microdatos se publican sin nombres, documentos, fechas exactas,
 *     ocupación ni orientación sexual; las hojas de la Policía, que traen una
 *     columna de cantidad, se agrupan.
 *
 * Se usa con scripts/tableros_semilla.php:
 *   php scripts/tableros_semilla.php --obs=social --instalar
 * Después todo se administra desde el CMS (Tableros de datos).
 */

// ---------------------------------------------------------------- atajos
$F = function (string $col, string $tipo = 'lista', bool $multiple = true, $defecto = 'todos', ?string $etiqueta = null): array {
    return array_filter(['col' => $col, 'etiqueta' => $etiqueta, 'tipo' => $tipo, 'multiple' => $multiple, 'defecto' => $defecto], fn ($v) => $v !== null);
};
$M = function (string $col, string $agg = 'suma', ?string $nombre = null, array $extra = []): array {
    return array_merge(array_filter(['col' => $col, 'agg' => $agg, 'nombre' => $nombre], fn ($v) => $v !== null), $extra);
};
$V = function (string $tipo, string $titulo, string $ds, array $extra = []): array {
    return array_merge(['tipo' => $tipo, 'titulo' => $titulo, 'ds' => $ds], $extra);
};
$ent = ['dec' => 0];
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);
$periodo = ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Mes (número)']];

$excelViolencia = 'database/seeds/BASE DX OBS SOCIAL - VIOLENCIA.xlsx';
$excelDemografia = 'database/seeds/BASE DX OBS SOCIAL - DEMOGRAFÍA.xlsx';

// ---------------------------------------------------------------- valores normalizados
// Los municipios llegan en MAYÚSCULAS, con y sin tilde: se llevan a la forma oficial.
// Las reglas se comparan por el inicio del texto: van primero las más largas (Chitaraque antes que Chita).
$municipiosBoyaca = ['Tunja', 'Almeida', 'Aquitania', 'Arcabuco', 'Belén', 'Berbeo', 'Betéitiva', 'Boavita', 'Boyacá', 'Briceño', 'Buenavista',
    'Busbanzá', 'Caldas', 'Campohermoso', 'Cerinza', 'Chinavita', 'Chiquinquirá', 'Chiscas', 'Chita', 'Chitaraque', 'Chivatá', 'Ciénega',
    'Cómbita', 'Coper', 'Corrales', 'Covarachía', 'Cubará', 'Cucaita', 'Cuítiva', 'Chíquiza', 'Chivor', 'Duitama', 'El Cocuy', 'El Espino',
    'Firavitoba', 'Floresta', 'Gachantivá', 'Gámeza', 'Garagoa', 'Guacamayas', 'Guateque', 'Guayatá', 'Güicán de la Sierra', 'Iza', 'Jenesano',
    'Jericó', 'Labranzagrande', 'La Capilla', 'La Victoria', 'La Uvita', 'Villa de Leyva', 'Macanal', 'Maripí', 'Miraflores', 'Mongua', 'Monguí',
    'Moniquirá', 'Motavita', 'Muzo', 'Nobsa', 'Nuevo Colón', 'Oicatá', 'Otanche', 'Pachavita', 'Páez', 'Paipa', 'Pajarito', 'Panqueba', 'Pauna',
    'Paya', 'Paz de Río', 'Pesca', 'Pisba', 'Puerto Boyacá', 'Quípama', 'Ramiriquí', 'Ráquira', 'Rondón', 'Saboyá', 'Sáchica', 'Samacá',
    'San Eduardo', 'San José de Pare', 'San Luis de Gaceno', 'San Mateo', 'San Miguel de Sema', 'San Pablo de Borbur', 'Santana', 'Santa María',
    'Santa Rosa de Viterbo', 'Santa Sofía', 'Sativanorte', 'Sativasur', 'Siachoque', 'Soatá', 'Socotá', 'Socha', 'Sogamoso', 'Somondoco', 'Sora',
    'Sotaquirá', 'Soracá', 'Susacón', 'Sutamarchán', 'Sutatenza', 'Tasco', 'Tenza', 'Tibaná', 'Tibasosa', 'Tinjacá', 'Tipacoque', 'Toca', 'Togüí',
    'Tópaga', 'Tota', 'Tununguá', 'Turmequé', 'Tuta', 'Tutazá', 'Úmbita', 'Ventaquemada', 'Viracachá', 'Zetaquira'];
$mun = array_combine($municipiosBoyaca, $municipiosBoyaca) + ['Guican' => 'Güicán de la Sierra', 'Güicán' => 'Güicán de la Sierra', 'Sativa Norte' => 'Sativanorte', 'Sativa Sur' => 'Sativasur', 'Villa de Leiva' => 'Villa de Leyva'];
uksort($mun, fn ($a, $b) => strlen($b) <=> strlen($a) ?: strcmp($a, $b));
$provincias = ['MANEJO ESPECIAL' => 'Manejo especial', 'DISTRITO FRONTERIZO' => 'Distrito fronterizo', 'LA LIBERTAD' => 'La Libertad', 'GUTIERREZ' => 'Gutiérrez',
    'LENGUPA' => 'Lengupá', 'MARQUEZ' => 'Márquez', 'VALDERRAMA' => 'Valderrama', 'OCCIDENTE' => 'Occidente', 'SUGAMUXI' => 'Sugamuxi', 'RICAURTE' => 'Ricaurte',
    'TUNDAMA' => 'Tundama', 'ORIENTE' => 'Oriente', 'CENTRO' => 'Centro', 'NORTE' => 'Norte', 'NEIRA' => 'Neira'];
$deptos = ['NORTE DE SANTANDER' => 'Norte de Santander', 'SANTANDER' => 'Santander', 'BOYACA' => 'Boyacá', 'CUNDINAMARCA' => 'Cundinamarca', 'CASANARE' => 'Casanare',
    'BOGOTA' => 'Bogotá D.C.', 'ANTIOQUIA' => 'Antioquia', 'VALLE DEL CAUCA' => 'Valle del Cauca', 'META' => 'Meta', 'CALDAS' => 'Caldas', 'QUINDIO' => 'Quindío',
    'TOLIMA' => 'Tolima', 'HUILA' => 'Huila', 'CESAR' => 'Cesar', 'BOLIVAR' => 'Bolívar', 'CAQUETA' => 'Caquetá', 'GUAVIARE' => 'Guaviare', 'CAUCA' => 'Cauca',
    'CORDOBA' => 'Córdoba', 'ARAUCA' => 'Arauca', 'NARIÑO' => 'Nariño', 'AMAZONAS' => 'Amazonas', 'CHOCO' => 'Chocó', 'PUTUMAYO' => 'Putumayo',
    'RISARALDA' => 'Risaralda', 'SUCRE' => 'Sucre', 'MAGDALENA' => 'Magdalena', 'ATLANTICO' => 'Atlántico', 'LA GUAJIRA' => 'La Guajira', 'VICHADA' => 'Vichada'];
// Ciclo de vida: cada hoja lo escribe distinto («Vejez (> = 60 años)», «Vejez ( > = 60 años)», «Vejez (Mayor = 60 años)», «Entre 60 Y 110»).
$ciclo = ['Primera infancia' => 'Primera infancia (0 a 5 años)', 'Infancia' => 'Infancia (6 a 11 años)', 'Adolescencia' => 'Adolescencia (12 a 17 años)',
    'Juventud' => 'Juventud (18 a 28 años)', 'Adultez' => 'Adultez (29 a 59 años)', 'Vejez' => 'Vejez (60 años o más)',
    'No reg' => 'Sin dato', 'No rep' => 'Sin dato'];
$sexoHM = ['MASCULINO' => 'Hombre', 'FEMENINO' => 'Mujer', 'HOMBRE' => 'Hombre', 'MUJER' => 'Mujer', 'NO REGISTRA' => 'Sin dato', 'NO REPORTA' => 'Sin dato'];
$hechosConflicto = ['Desplazamiento' => 'Desplazamiento forzado', 'Amenaza' => 'Amenazas', 'Homicidio' => 'Homicidio',
    'Desaparici' => 'Desaparición forzada', 'Delitos Contra' => 'Delitos contra la libertad y la integridad sexual',
    'Perdida' => 'Pérdida de bienes muebles o inmuebles', 'Abandono' => 'Abandono o despojo forzado de tierras',
    'Otros' => 'Otros hechos victimizantes', 'Acto' => 'Actos terroristas, atentados, combates y hostigamientos', 'Secuestro' => 'Secuestro',
    'Vinculacion' => 'Vinculación de niños, niñas y adolescentes a grupos armados', 'Lesiones Personales F' => 'Lesiones personales físicas',
    'Lesiones Personales P' => 'Lesiones personales psicológicas', 'Minas' => 'Minas antipersonal, munición sin explotar y artefactos explosivos',
    'Tortura' => 'Tortura'];
$tiposViolencia = [
    'PRESUNTO DELITO SEXUAL REG' => 'Delito sexual (Policía)', 'VIOLENCIA INTRAFAMILIAR POL' => 'Violencia intrafamiliar (Policía)',
    'AMENAZAS' => 'Amenazas (Policía)', 'EXTORSI' => 'Extorsión (Mindefensa)', 'SECUESTRO' => 'Secuestro (Mindefensa)',
    'ATENCIONES' => 'Atenciones médicas por violencia', 'VIOLENCIA CONVIVENCIA' => 'Violencia en la convivencia escolar',
    'VIOLENCIA INTERPERSONAL' => 'Violencia interpersonal', 'VIOLENCIA DE PAREJA' => 'Violencia de pareja', 'PRESUNTO DELITO SEXUAL' => 'Presunto delito sexual',
    'VIOLENCIA ENTRE OTROS' => 'Violencia entre otros familiares', 'VIOLENCIA A NI' => 'Violencia a niños, niñas y adolescentes',
    'VIOLENCIA AL ADULTO' => 'Violencia al adulto mayor', 'LESIONES POR' => 'Lesiones por eventos de transporte', 'LESIONES ACC' => 'Lesiones accidentales',
];
$fuentesViolencia = [
    'PRESUNTO DELITO SEXUAL REG' => 'Policía Nacional', 'VIOLENCIA INTRAFAMILIAR POL' => 'Policía Nacional', 'AMENAZAS' => 'Policía Nacional',
    'EXTORSI' => 'Mindefensa', 'SECUESTRO' => 'Mindefensa', 'ATENCIONES' => 'SIVIGILA (Secretaría de Salud)', 'VIOLENCIA CONVIVENCIA' => 'ICBF',
    'VIOLENCIA' => 'Medicina Legal', 'PRESUNTO DELITO SEXUAL' => 'Medicina Legal',
];
$ML = 'Medicina Legal';
$SIV = 'SIVIGILA (Secretaría de Salud)';
$tiposML = ['Violencia interpersonal', 'Violencia de pareja', 'Presunto delito sexual', 'Violencia entre otros familiares',
    'Violencia a niños, niñas y adolescentes', 'Violencia al adulto mayor'];
$manerasML = ['Accidente de transporte', 'Muerte accidental', 'Suicidio', 'Homicidio', 'Muerte sin determinar', 'Muerte indeterminada'];

// ---------------------------------------------------------------- fuentes (texto)
$fML = 'Instituto Nacional de Medicina Legal y Ciencias Forenses · Seccional Boyacá (2020 a 2024) y observatorio de violencia de Medicina Legal (2025 a junio de 2026)';
$fSiedco = 'Policía Nacional · SIEDCO, base entregada por la Secretaría de Gobierno de Boyacá';
$fSivigila = 'Secretaría de Salud de Boyacá · SIVIGILA';
$fUariv = 'Unidad para la Atención y Reparación Integral a las Víctimas (UARIV) · Seccional Boyacá';
$fDane = 'DANE · proyecciones de población municipal por área, sexo y edad 2018-2042 (base Censo 2018)';

// ---------------------------------------------------------------- conjuntos de datos
$datasets = [
    // Muertes violentas
    ['slug' => 'soc_muertes_ml', 'nombre' => 'Muertes violentas con necropsia de Medicina Legal', 'hoja' => 'MEDICINA LEGAL MUERTES', 'excel' => $excelViolencia,
        'fuente' => $fML, 'filtrar' => ['Manera de muerte' => $manerasML],
        'columnas' => [
            $c('Manera de muerte', 'texto', 'MANERA DE MUERTE DEFINITIVA', ['valores' => ['ACCIDENTE DE TRANSPORTE' => 'Accidente de transporte', 'MUERTE ACCIDENTAL' => 'Muerte accidental',
                'SUICIDIO' => 'Suicidio', 'PRESUNTOS HOMICIDIOS' => 'Homicidio', 'MUERTE SIN DETERMINAR' => 'Muerte sin determinar', 'INDETERMINADA' => 'Muerte indeterminada',
                'PRESUNTOS FEMINICIDIOS' => 'Feminicidio (Policía)']]),
            $c('Año', 'anio', 'AÑO DE RADICADO'), $c('Mes (número)', 'numero', 'MES NECROPSIA'), $c('Mes', 'texto', 'NOMBRE MES NECROPSIA'),
            $c('Semestre', 'texto', 'SEMESTRE'), $periodo,
            $c('Municipio del hecho', 'texto', 'MUNICIPIO DEL HECHO', ['valores' => $mun]),
            $c('Escenario del hecho', 'texto', 'ESCENARIO DE LOS HECHOS'),
            $c('Causa de muerte', 'texto', 'CAUSA DE MUERTE DEFINITIVA', ['valores' => ['Cortopunzante' => 'Corto Punzante', 'Cortocontundente' => 'Corto Contundente']]),
            $c('Sexo', 'texto', 'SEXO FINAL'),
            $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
            $c('Rango de edad', 'texto', 'RANGO DE EDAD', ['valores' => ['(FETOS)' => '(Fetos)']]), $c('Edad', 'numero', 'EDAD CALCULADA EN AÑOS'),
            $c('Estado civil', 'texto', 'ESTADO CIVIL', ['valores' => ['Separado(a)' => 'Separado(a), divorciado(a)']]),
            $c('Nivel educativo', 'texto', 'AGRUP NIVEL EDUCAT'),
            $c('Razón del suicidio', 'texto', 'RAZON DEL SUICIDO'),
        ]],
    ['slug' => 'soc_feminicidios_fiscalia', 'nombre' => 'Feminicidios · Fiscalía General de la Nación', 'hoja' => 'Feminicidios', 'excel' => $excelViolencia,
        'fuente' => 'Fiscalía General de la Nación · seccionales Boyacá y Magdalena',
        'columnas' => [
            $c('Municipio', 'texto', 'MUNICIPIO RESIDENCIA', ['valores' => $mun]), $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'),
            $c('Mes', 'texto', 'NOMBRE DEL MES'), $c('Semestre', 'texto', 'SEMESTRE'), $periodo,
            $c('Lugar de ocurrencia', 'texto', 'LUGAR DE OCURRENCIA'), $c('Edad de la víctima', 'texto', 'EDAD VICTIMA'),
            $c('Ciclo de vida', 'texto', 'CICLO VICTIMA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
            $c('Relación con el victimario', 'texto', 'RELACION CON VICTIMARIO'),
        ]],
    ['slug' => 'soc_feminicidios_policia', 'nombre' => 'Presuntos feminicidios · Policía Nacional (SIEDCO)', 'hoja' => 'SIEDCO PRESUNTOS FEM', 'excel' => $excelViolencia,
        'fuente' => $fSiedco, 'agrupar' => ['Casos'],
        'columnas' => [
            $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]), $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]),
            $c('Zona', 'texto', 'ZONA'), $c('Arma o medio', 'texto', 'ARMA MEDIO'), $c('Modalidad', 'texto', 'MODALIDAD PRESUNTA'),
            $c('Año', 'anio', 'AÑO'), $c('Semestre', 'texto', 'SEMESTRE'), $c('Mes (número)', 'numero', 'NUM MES'), $c('Mes', 'texto', 'NOMBRE MES'), $periodo,
            $c('Casos', 'numero', 'CANTIDAD'),
        ]],
    ['slug' => 'soc_homicidios_policia', 'nombre' => 'Presuntos homicidios · Policía Nacional (SIEDCO)', 'hoja' => 'SIEDCO HOMICIDIOS', 'excel' => $excelViolencia,
        'fuente' => $fSiedco, 'agrupar' => ['Casos'],
        'columnas' => [
            $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]), $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]),
            $c('Zona', 'texto', 'ZONA'), $c('Sexo', 'texto', 'SEXO', ['valores' => $sexoHM]), $c('Arma o medio', 'texto', 'ARMA MEDIO'),
            $c('Modalidad', 'texto', 'MODALIDAD PRESUNTA', ['valores' => ['RIÃ‘AS' => 'RIÑAS', 'ATACADOS POR GAO' => 'ATACADOS POR GRUPOS ORGANIZADOS GAO O GAO-R']]),
            $c('Año', 'anio', 'AÑO'), $c('Semestre', 'texto', 'SEMESTRE'), $c('Mes (número)', 'numero', 'NUM MES'), $c('Mes', 'texto', 'NOMBRE MES'), $periodo,
            $c('Casos', 'numero', 'CANTIDAD'),
        ]],
    ['slug' => 'soc_transito_policia', 'nombre' => 'Homicidios culposos en accidentes de tránsito · Policía Nacional (SIEDCO)', 'hoja' => 'HOM ACCD TRANSP POLICIA', 'excel' => $excelViolencia,
        'fuente' => $fSiedco, 'agrupar' => ['Casos'],
        'columnas' => [
            $c('Municipio', 'texto', 'Municipio', ['valores' => $mun]), $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]),
            $c('Sexo', 'texto', 'Sexo', ['valores' => $sexoHM]), $c('Grupo de edad', 'texto', 'Grupo Etario'), $c('Orden grupo', 'texto', 'Cod Grupo Etario'),
            $c('Medio de transporte', 'texto', 'Arma Medio'),
            $c('Año', 'anio', 'Año'), $c('Semestre', 'texto', 'Semestre'), $c('Mes (número)', 'numero', 'Mes'), $c('Mes', 'texto', 'Nombre Mes'), $periodo,
            $c('Casos', 'numero', 'Cantidad'),
        ]],

    // Violencia no letal
    ['slug' => 'soc_violencia_no_letal', 'nombre' => 'Violencia no letal: consolidado de Medicina Legal, SIVIGILA e ICBF', 'hoja' => 'CONSOLIDADO VIOLENCIAS', 'excel' => $excelViolencia,
        'fuente' => 'Medicina Legal (valoraciones médico-legales), Secretaría de Salud de Boyacá (SIVIGILA) e ICBF Boyacá (convivencia escolar)',
        'filtrar' => ['Fuente' => [$ML, $SIV, 'ICBF']],
        'columnas' => [
            $c('Tipo de violencia', 'texto', 'Contexto del Hecho (Valoracion)', ['valores' => $tiposViolencia]),
            $c('Fuente', 'texto', 'Contexto del Hecho (Valoracion)', ['valores' => $fuentesViolencia]),
            $c('Año', 'anio', 'Año de Radicado'), $c('Mes (número)', 'numero', 'MES VALORACION'), $c('Mes', 'texto', 'NOMBRE MES VALORACION'),
            $c('Semestre', 'texto', 'SEMESTRE'), $periodo,
            $c('Municipio', 'texto', 'Municipio del Hecho', ['valores' => $mun]),
            $c('Sexo de la víctima', 'texto', 'SEXO FINAL'),
            $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
        ]],
    ['slug' => 'soc_violencias_ml', 'nombre' => 'Valoraciones médico-legales por violencia no letal', 'hoja' => 'MEDICINA LEGAL VIOLENCIAS', 'excel' => $excelViolencia,
        'fuente' => $fML,
        'columnas' => [
            $c('Tipo de violencia', 'texto', 'Contexto del Hecho', ['valores' => $tiposViolencia]),
            $c('Año', 'anio', 'AÑO VALORACION'), $c('Mes (número)', 'numero', 'MES VALORACION'), $c('Mes', 'texto', 'NOMBRE MES VALORACION'),
            $c('Semestre', 'texto', 'SEMESTRE'), $periodo,
            $c('Municipio del hecho', 'texto', 'Municipio del Hecho', ['valores' => $mun]),
            $c('Circunstancia del hecho', 'texto', 'Circunstancia del Hecho'),
            $c('Presunto agresor', 'texto', 'Presunto Agresor', ['valores' => ['Compañero(a) permanente' => 'Compañero (a) Permanente',
                'Compañero(a) de celda' => 'Compañero (a) de Celda', 'Compañero(a) de estudio' => 'Compañero (a) de Estudio', 'Compañero(a) de trabajo' => 'Compañero (a) de Trabajo']]),
            $c('Sexo de la víctima', 'texto', 'SEXO FINAL'), $c('Sexo del agresor', 'texto', 'SEXO AGRESOR'),
            $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
            $c('Rango de edad', 'texto', 'Edad en rangos'), $c('Nivel educativo', 'texto', 'Agrup Nivel Académico'),
        ]],
    ['slug' => 'soc_vif_policia', 'nombre' => 'Violencia intrafamiliar denunciada ante la Policía Nacional (SIEDCO)', 'hoja' => 'VIOLENCIA INTRAFAMILIAR_POLICIA', 'excel' => $excelViolencia,
        'fuente' => $fSiedco, 'agrupar' => ['Casos'],
        'columnas' => [
            $c('Municipio', 'texto', 'Municipio', ['valores' => $mun]),
            $c('Sexo de la víctima', 'texto', 'Sexo', ['valores' => $sexoHM]), $c('Grupo de edad', 'texto', 'Grupo Etario'), $c('Orden grupo', 'texto', 'cod grupo etareo'),
            $c('Arma o medio', 'texto', 'Armas Medio'),
            $c('Año', 'anio', 'Año'), $c('Semestre', 'texto', 'Semestre'), $c('Mes (número)', 'numero', 'Mes'), $c('Mes', 'texto', 'Nombre Mes'), $periodo,
            $c('Casos', 'numero', 'CANTIDAD'),
        ]],
    ['slug' => 'soc_atenciones_violencia', 'nombre' => 'Atenciones médicas por violencia (SIVIGILA)', 'hoja' => 'ATENCIONES MED VIOL', 'excel' => $excelViolencia,
        'fuente' => $fSivigila,
        'columnas' => [
            $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'NOMBRE MES'), $c('Semestre', 'texto', 'semestre'), $periodo,
            $c('Municipio', 'texto', 'MUNCIPIO DE OCURRENCIA', ['valores' => $mun]),
            $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo de vida'),
            $c('Lugar de ocurrencia', 'texto', 'LUGAR DE OCURRENCIA'), $c('Sexo de la víctima', 'texto', 'SEXO VICTIMA'),
            $c('Relación con el victimario', 'texto', 'RELACION CON EL VICTIMARIO'), $c('Sexo del victimario', 'texto', 'SEXO VICTIMARIO'),
            $c('Tipo de violencia', 'texto', 'TIPO DE VIOLENCIA'),
        ]],
    ['slug' => 'soc_convivencia_escolar', 'nombre' => 'Violencia en la convivencia escolar reportada al ICBF', 'hoja' => 'CONVIVENCIA EDUCATIVA', 'excel' => $excelViolencia,
        'fuente' => 'Instituto Colombiano de Bienestar Familiar (ICBF) · Regional Boyacá',
        'columnas' => [
            $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES2'), $c('Mes', 'texto', 'NOMBRE MES'), $c('Semestre', 'texto', 'SEMESTRE'), $periodo,
            $c('Edad', 'numero', 'EDAD'), $c('Ciclo de vida', 'texto', 'Ciclo de vida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo de vida'),
            $c('Sexo', 'texto', 'GENERO'), $c('Centro zonal', 'texto', 'CENTRO ZON AGRUPADO', ['valores' => $mun]),
        ]],
    ['slug' => 'soc_intentos_suicidio', 'nombre' => 'Intentos de suicidio notificados al SIVIGILA', 'hoja' => 'Intento Suicidios', 'excel' => $excelViolencia,
        'fuente' => $fSivigila,
        'columnas' => [
            $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'NOMBRE MES'), $c('Semestre', 'texto', 'Período'), $periodo,
            $c('Municipio', 'texto', 'MUNCIPIO DE OCURRENCIA', ['valores' => $mun]),
            $c('Edad', 'numero', 'Valor edad'), $c('Ciclo de vida', 'texto', 'Ciclo de vida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'cod ciclo'),
            $c('Sexo', 'texto', 'SEXO', ['valores' => $sexoHM]), $c('Discapacidad', 'texto', 'DISCAPACIDAD'), $c('Etnia', 'texto', 'ETNIA'),
        ]],

    // Víctimas del conflicto armado
    ['slug' => 'soc_victimas_conflicto_boyaca', 'nombre' => 'Víctimas del conflicto armado por hechos ocurridos en Boyacá', 'hoja' => 'Victimas Conflicto Nuevo', 'excel' => $excelViolencia,
        'fuente' => $fUariv,
        'columnas' => [
            $c('Hecho victimizante', 'texto', 'H_V', ['valores' => $hechosConflicto]),
            $c('Municipio de ocurrencia', 'texto', 'MUN_OCU', ['valores' => $mun]), $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]),
            $c('Departamento de ubicación', 'texto', 'DEP_UBICACION'), $c('Municipio de ubicación', 'texto', 'MUN_UBICACION'),
            $c('Sexo', 'texto', 'GENERO_HOM'), $c('Etnia', 'texto', 'PERT_ETNICA'), $c('Discapacidad', 'texto', 'DISCAP'),
            $c('Ciclo de vida', 'texto', 'CICLO_DE_VIDA_OCURRIDO_EVENTO', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'CODIGO_CICLO_DE _VIDA'),
            $c('Año de ocurrencia', 'anio', 'AÑO_OCU'), $c('Mes de ocurrencia', 'texto', 'NOMBRE MES OCURRENCIA HECHO'),
            $c('Año de declaración', 'anio', 'AÑO_DEC'), $c('Mes de declaración', 'texto', 'NOMBRE MES DE DECLARACIÓN'),
        ]],
    ['slug' => 'soc_victimas_conflicto_boyacenses', 'nombre' => 'Víctimas del conflicto armado residentes en Boyacá por hechos en el territorio nacional', 'hoja' => 'Vic Conflicto Armado', 'excel' => $excelViolencia,
        'fuente' => $fUariv,
        'columnas' => [
            $c('Hecho victimizante', 'texto', 'H_V', ['valores' => ['DESAPARICI' => 'Desaparición forzada', 'DELITOS CONTRA' => 'Delitos contra la libertad y la integridad sexual',
                'SECUESTRO' => 'Secuestro', 'MINAS' => 'Minas antipersonal, munición sin explotar y artefactos explosivos']]),
            $c('Municipio de residencia', 'texto', 'MUN', ['valores' => $mun]),
            $c('Departamento de ocurrencia', 'texto', 'DEP_OCU', ['valores' => $deptos]), $c('Municipio de ocurrencia', 'texto', 'MUN_OCU'),
            $c('Sexo', 'texto', 'GENERO', ['valores' => $sexoHM]), $c('Etnia', 'texto', 'PERT_ETNICA'), $c('Discapacidad', 'texto', 'DISCAP'),
            $c('Ciclo de vida', 'texto', 'CICLO DE VIDA OCURRIDO EVENTO', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'COD CICLO VIDA'),
            $c('Año de ocurrencia', 'anio', 'AÑO_OCU'), $c('Mes de ocurrencia', 'texto', 'NOMBRE MES OCURRENCIA HECHO'),
            $c('Año de declaración', 'anio', 'AÑO DECLARACION'), $c('Mes de declaración', 'texto', 'NOMBRE MES DECLARACION'),
        ]],
];

// Demografía: el libro trae una hoja por sexo (931 mil filas cada una, una por edad simple).
// Se agrupa por año, municipio, área y ciclo de vida; el área «Total» se descarta porque es
// la suma de cabecera y resto (si se dejara, la población se contaría dos veces).
$colsPoblacion = fn () => [
    $c('Año', 'anio', 'AÑO'), $c('Código DANE', 'texto', 'MPIO'), $c('Municipio', 'texto', 'DPMP', ['valores' => $mun]), $c('Provincia', 'texto', 'Provincia'),
    $c('Área', 'texto', 'ÁREA GEOGRÁFICA', ['valores' => ['Cabecera' => 'Cabecera municipal', 'Centros' => 'Centros poblados y rural disperso', 'Total' => 'Total']]),
    $c('Sexo', 'texto', 'SEXO', ['valores' => ['Masculino' => 'Hombres', 'Femenino' => 'Mujeres']]),
    $c('Ciclo de vida', 'texto', 'Ciclo de vida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo'),
    $c('Población', 'numero', 'TOTAL'),
];
$filtrarArea = ['Área' => ['Cabecera municipal', 'Centros poblados y rural disperso']];
$datasets[] = ['slug' => 'soc_poblacion_hombres', 'nombre' => 'Proyección de población DANE · hombres', 'hoja' => 'Masculino', 'excel' => $excelDemografia,
    'fuente' => $fDane, 'agrupar' => ['Población'], 'filtrar' => $filtrarArea, 'columnas' => $colsPoblacion()];
$datasets[] = ['slug' => 'soc_poblacion_mujeres', 'nombre' => 'Proyección de población DANE · mujeres', 'hoja' => 'Femenino', 'excel' => $excelDemografia,
    'fuente' => $fDane, 'agrupar' => ['Población'], 'filtrar' => $filtrarArea, 'columnas' => $colsPoblacion()];

// ---------------------------------------------------------------- ayudas para páginas
$porCiclo = ['x' => 'Ciclo de vida', 'orden_col' => 'Orden ciclo'];
$conteo = fn (string $col, string $nombre = 'Casos') => [$M($col, 'conteo', $nombre)];
$casos = [$M('Casos', 'suma', 'Casos')];
$nota2026 = 'El año 2026 llega solo hasta junio: no es una caída, es un año incompleto.';

$categorias = [];

// 1. Panorama --------------------------------------------------------------------
$categorias[] = ['nombre' => 'Panorama de violencias', 'slug' => 'panorama', 'icono' => 'fa-chart-pie',
    'descripcion' => 'Las cifras de cabecera de cada fuente: muertes violentas, violencia no letal y víctimas del conflicto armado.',
    'paginas' => [
        ['titulo' => 'Resumen por fuente', 'slug' => 'resumen',
            'descripcion' => 'Cada tarjeta es una fuente distinta. No se suman entre sí: un mismo hecho puede quedar registrado en Medicina Legal, en el sistema de salud y en la Policía.',
            'nota_fuente' => 'Medicina Legal, Secretaría de Salud de Boyacá (SIVIGILA), ICBF y Unidad para las Víctimas. 2020 a junio de 2026. ' . $nota2026,
            'filtros' => [],
            'visuales' => [
                $V('kpi', 'Muertes violentas · Medicina Legal', 'soc_muertes_ml', ['medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-cross', 'subtitulo' => 'Necropsias 2020 a junio de 2026']),
                $V('kpi', 'Violencia no letal · Medicina Legal', 'soc_violencias_ml', ['medidas' => $conteo('Tipo de violencia', 'Valoraciones'), 'fijos' => [['col' => 'Tipo de violencia', 'val' => $tiposML]], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-injured', 'subtitulo' => 'Valoraciones médico-legales (6 tipos de violencia)']),
                $V('kpi', 'Víctimas del conflicto · hechos en Boyacá', 'soc_victimas_conflicto_boyaca', ['medidas' => $conteo('Hecho victimizante', 'Víctimas'), 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-dove', 'subtitulo' => 'Declaradas 2020 a junio de 2026']),
                $V('kpi', 'Víctimas boyacenses · hechos en el país', 'soc_victimas_conflicto_boyacenses', ['medidas' => $conteo('Hecho victimizante', 'Víctimas'), 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-people-arrows', 'subtitulo' => 'Residentes en Boyacá; 4 hechos victimizantes']),
                $V('columnas', 'Muertes violentas por año (Medicina Legal)', 'soc_muertes_ml', ['x' => 'Año', 'serie' => 'Manera de muerte', 'apilar' => true, 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 6, 'nota' => 'Año de radicado de la necropsia.']),
                $V('columnas', 'Violencia no letal por año y fuente', 'soc_violencia_no_letal', ['x' => 'Año', 'serie' => 'Fuente', 'medidas' => $conteo('Tipo de violencia'), 'formato' => $ent, 'ancho' => 6, 'nota' => 'Series separadas: las fuentes no se suman.']),
                $V('columnas', 'Víctimas por hechos en Boyacá, por año de declaración', 'soc_victimas_conflicto_boyaca', ['x' => 'Año de declaración', 'medidas' => $conteo('Hecho victimizante', 'Víctimas'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Víctimas boyacenses por año de declaración', 'soc_victimas_conflicto_boyacenses', ['x' => 'Año de declaración', 'medidas' => $conteo('Hecho victimizante', 'Víctimas'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('kpi', 'Atenciones médicas por violencia · SIVIGILA', 'soc_atenciones_violencia', ['medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hospital']),
                $V('kpi', 'Intentos de suicidio · SIVIGILA', 'soc_intentos_suicidio', ['medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand-holding-heart']),
                $V('kpi', 'Violencia en la convivencia escolar · ICBF', 'soc_convivencia_escolar', ['medidas' => $conteo('Año', 'Casos'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-school']),
            ]],
    ]];

// 2. Muertes violentas -----------------------------------------------------------
$categorias[] = ['nombre' => 'Muertes violentas', 'slug' => 'muertes-violentas', 'icono' => 'fa-cross',
    'descripcion' => 'Muertes violentas con necropsia de Medicina Legal, feminicidios y presuntos homicidios y muertes en vía registrados por la Policía.',
    'paginas' => [
        ['titulo' => 'Muertes violentas · Medicina Legal', 'slug' => 'muertes-medicina-legal',
            'descripcion' => 'Homicidios, suicidios, accidentes de transporte, muertes accidentales, indeterminadas y sin determinar con necropsia en Boyacá. Elija la manera de muerte para ver su detalle.',
            'nota_fuente' => 'Medicina Legal Seccional Boyacá (2020 a 2024) y descarga del observatorio de Medicina Legal (2025 a junio de 2026). Año = año de radicado; mes = mes de la necropsia. Algunos hechos ocurrieron en municipios vecinos de Casanare o Santander y se atendieron en Boyacá. ' . $nota2026,
            'filtros' => [$F('Manera de muerte', 'botones'), $F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Sexo', 'botones'),
                $F('Ciclo de vida', 'lista'), $F('Rango de edad', 'lista'), $F('Municipio del hecho', 'lista')],
            'visuales' => [
                $V('kpi', 'Muertes violentas', 'soc_muertes_ml', ['medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-cross']),
                $V('kpi', 'Hombres', 'soc_muertes_ml', ['medidas' => $conteo('Manera de muerte', 'Muertes'), 'fijos' => [['col' => 'Sexo', 'val' => ['Hombre']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-mars']),
                $V('kpi', 'Mujeres', 'soc_muertes_ml', ['medidas' => $conteo('Manera de muerte', 'Muertes'), 'fijos' => [['col' => 'Sexo', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('barras', 'Manera de muerte', 'soc_muertes_ml', ['x' => 'Manera de muerte', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Muertes por año', 'soc_muertes_ml', ['x' => 'Año', 'serie' => 'Manera de muerte', 'apilar' => true, 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Muertes por año y mes', 'soc_muertes_ml', ['x' => 'Periodo', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('columnas', 'Ciclo de vida de la víctima', 'soc_muertes_ml', $porCiclo + ['medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 8]),
                $V('dona', 'Sexo de la víctima', 'soc_muertes_ml', ['x' => 'Sexo', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 4]),
                $V('mapa', 'Muertes por municipio del hecho', 'soc_muertes_ml', ['x' => 'Municipio del hecho', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más muertes', 'soc_muertes_ml', ['x' => 'Municipio del hecho', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Escenario del hecho', 'soc_muertes_ml', ['x' => 'Escenario del hecho', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Causa de muerte', 'soc_muertes_ml', ['x' => 'Causa de muerte', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Rango de edad de la víctima', 'soc_muertes_ml', ['x' => 'Rango de edad', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('barras', 'Estado civil de la víctima', 'soc_muertes_ml', ['x' => 'Estado civil', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Nivel educativo de la víctima', 'soc_muertes_ml', ['x' => 'Nivel educativo', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Razón del suicidio', 'soc_muertes_ml', ['x' => 'Razón del suicidio', 'medidas' => $conteo('Manera de muerte', 'Suicidios'), 'fijos' => [['col' => 'Manera de muerte', 'val' => ['Suicidio']], ['col' => 'Razón del suicidio', 'excluir' => ['No Aplica']]], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'nota' => 'Solo suicidios.']),
                $V('columnas', 'Edad de la víctima (años cumplidos)', 'soc_muertes_ml', ['x' => 'Edad', 'medidas' => $conteo('Manera de muerte', 'Muertes'), 'formato' => $ent, 'ancho' => 6, 'nota' => 'Sin dato de edad en la mayoría de los registros de 2025 y 2026; use el rango de edad o el ciclo de vida.']),
            ]],
        ['titulo' => 'Feminicidios', 'slug' => 'feminicidios',
            'descripcion' => 'Feminicidios según la Fiscalía y presuntos feminicidios según la Policía. Son dos registros distintos del mismo fenómeno: compárelos, no los sume.',
            'nota_fuente' => 'Fiscalía General de la Nación, seccionales Boyacá y Magdalena (enero de 2020 a junio de 2026); el segundo semestre de 2025 y 2026 no incluye Puerto Boyacá ni Cubará. Policía Nacional, SIEDCO, entregada por la Secretaría de Gobierno (2020 a junio de 2026). Municipio de residencia de la víctima.',
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Feminicidios · Fiscalía', 'soc_feminicidios_fiscalia', ['medidas' => $conteo('Año', 'Feminicidios'), 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-scale-balanced']),
                $V('kpi', 'Presuntos feminicidios · Policía', 'soc_feminicidios_policia', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-shield-halved']),
                $V('columnas', 'Fiscalía: feminicidios por año', 'soc_feminicidios_fiscalia', ['x' => 'Año', 'medidas' => $conteo('Año', 'Feminicidios'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Policía: presuntos feminicidios por año', 'soc_feminicidios_policia', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Fiscalía: municipio de residencia', 'soc_feminicidios_fiscalia', ['x' => 'Municipio', 'medidas' => $conteo('Año', 'Feminicidios'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Policía: municipio', 'soc_feminicidios_policia', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Fiscalía: relación con el victimario', 'soc_feminicidios_fiscalia', ['x' => 'Relación con el victimario', 'medidas' => $conteo('Año', 'Feminicidios'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Policía: provincia', 'soc_feminicidios_policia', ['x' => 'Provincia', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Fiscalía: lugar de ocurrencia', 'soc_feminicidios_fiscalia', ['x' => 'Lugar de ocurrencia', 'medidas' => $conteo('Año', 'Feminicidios'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Policía: arma o medio', 'soc_feminicidios_policia', ['x' => 'Arma o medio', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Fiscalía: ciclo de vida de la víctima', 'soc_feminicidios_fiscalia', $porCiclo + ['medidas' => $conteo('Año', 'Feminicidios'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Policía: presunta modalidad', 'soc_feminicidios_policia', ['x' => 'Modalidad', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Fiscalía: edad de la víctima', 'soc_feminicidios_fiscalia', ['x' => 'Edad de la víctima', 'medidas' => $conteo('Año', 'Feminicidios'), 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Presuntos homicidios · Policía', 'slug' => 'homicidios-policia',
            'descripcion' => 'Homicidios intencionales registrados por la Policía Nacional en Boyacá. No coinciden con los de Medicina Legal: la Policía cuenta por denuncia y lugar del hecho; Medicina Legal, por necropsia.',
            'nota_fuente' => 'Policía Nacional · SIEDCO, entregada por la Secretaría de Gobierno de Boyacá. 2020 a julio de 2026. La modalidad «RIÃ‘AS», un error de codificación del Excel, se cuenta como «RIÑAS».',
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Sexo', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Presuntos homicidios', 'soc_homicidios_policia', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-gun']),
                $V('kpi', 'Víctimas hombres', 'soc_homicidios_policia', ['medidas' => $casos, 'fijos' => [['col' => 'Sexo', 'val' => ['Hombre']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-mars']),
                $V('kpi', 'Víctimas mujeres', 'soc_homicidios_policia', ['medidas' => $casos, 'fijos' => [['col' => 'Sexo', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('columnas', 'Homicidios por año', 'soc_homicidios_policia', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Homicidios por año y mes', 'soc_homicidios_policia', ['x' => 'Periodo', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Provincia del hecho', 'soc_homicidios_policia', ['x' => 'Provincia', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Homicidios por municipio', 'soc_homicidios_policia', ['x' => 'Municipio', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más homicidios', 'soc_homicidios_policia', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Presunta modalidad', 'soc_homicidios_policia', ['x' => 'Modalidad', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Arma o medio', 'soc_homicidios_policia', ['x' => 'Arma o medio', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('dona', 'Sexo de la víctima', 'soc_homicidios_policia', ['x' => 'Sexo', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Zona del hecho', 'soc_homicidios_policia', ['x' => 'Zona', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 4]),
            ]],
        ['titulo' => 'Muertes en accidentes de tránsito · Policía', 'slug' => 'transito-policia',
            'descripcion' => 'Homicidios culposos en accidentes de tránsito registrados por la Policía Nacional. Medicina Legal registra más muertes en accidentes de transporte porque incluye a quienes fallecen después en un hospital.',
            'nota_fuente' => 'Policía Nacional · SIEDCO, entregada por la Secretaría de Gobierno de Boyacá. 2020 a junio de 2026. ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Sexo', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Muertes en accidentes de tránsito', 'soc_transito_policia', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-car-burst']),
                $V('kpi', 'En motocicleta', 'soc_transito_policia', ['medidas' => $casos, 'fijos' => [['col' => 'Medio de transporte', 'val' => ['Moto']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-motorcycle']),
                $V('kpi', 'Menores y adolescentes', 'soc_transito_policia', ['medidas' => $casos, 'fijos' => [['col' => 'Grupo de edad', 'val' => ['Menores', 'Adolescentes']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-child']),
                $V('columnas', 'Muertes por año', 'soc_transito_policia', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Muertes por año y mes', 'soc_transito_policia', ['x' => 'Periodo', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Provincia del hecho', 'soc_transito_policia', ['x' => 'Provincia', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Muertes por municipio', 'soc_transito_policia', ['x' => 'Municipio', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más muertes', 'soc_transito_policia', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Medio de transporte', 'soc_transito_policia', ['x' => 'Medio de transporte', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'nota' => 'Columna «Arma Medio» del SIEDCO.']),
                $V('columnas', 'Grupo de edad', 'soc_transito_policia', ['x' => 'Grupo de edad', 'orden_col' => 'Orden grupo', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Sexo de la víctima', 'soc_transito_policia', ['x' => 'Sexo', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6]),
            ]],
    ]];

// 3. Violencia no letal ----------------------------------------------------------
$filtrosML = [$F('Tipo de violencia', 'botones', true, $tiposML), $F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'),
    $F('Municipio del hecho', 'lista'), $F('Sexo de la víctima', 'botones'), $F('Presunto agresor', 'lista'), $F('Ciclo de vida', 'lista')];
$cML = $conteo('Tipo de violencia', 'Casos');
$categorias[] = ['nombre' => 'Violencia no letal', 'slug' => 'violencia-no-letal', 'icono' => 'fa-user-injured',
    'descripcion' => 'Valoraciones médico-legales, violencia intrafamiliar denunciada ante la Policía, atenciones en salud por violencia, convivencia escolar e intentos de suicidio.',
    'paginas' => [
        ['titulo' => 'Resumen de violencia no letal', 'slug' => 'resumen-no-letal',
            'descripcion' => 'Registros de violencia no letal de tres fuentes. Por defecto se muestra Medicina Legal; puede elegir otras fuentes, pero tenga presente que una misma víctima puede estar en varias.',
            'nota_fuente' => 'Medicina Legal (valoraciones médico-legales), Secretaría de Salud de Boyacá (SIVIGILA: atenciones médicas por violencia e intentos de suicidio) e ICBF (convivencia escolar). 2020 a junio de 2026. ' . $nota2026,
            'filtros' => [$F('Fuente', 'botones', true, $ML), $F('Tipo de violencia', 'lista'), $F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'),
                $F('Ciclo de vida', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Medicina Legal · valoraciones', 'soc_violencia_no_letal', ['medidas' => $cML, 'fijos' => [['col' => 'Fuente', 'val' => [$ML]]], 'ignorar' => ['Fuente'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-doctor']),
                $V('kpi', 'SIVIGILA · atenciones por violencia', 'soc_violencia_no_letal', ['medidas' => $cML, 'fijos' => [['col' => 'Fuente', 'val' => [$SIV]]], 'ignorar' => ['Fuente'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hospital']),
                $V('kpi', 'SIVIGILA · intentos de suicidio', 'soc_intentos_suicidio', ['medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hand-holding-heart', 'subtitulo' => 'No dependen de los filtros de fuente y tipo']),
                $V('kpi', 'ICBF · convivencia escolar', 'soc_violencia_no_letal', ['medidas' => $cML, 'fijos' => [['col' => 'Fuente', 'val' => ['ICBF']]], 'ignorar' => ['Fuente'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-school']),
                $V('barras', 'Casos por tipo de violencia', 'soc_violencia_no_letal', ['x' => 'Tipo de violencia', 'serie' => 'Fuente', 'apilar' => true, 'medidas' => $cML, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Casos por año y fuente', 'soc_violencia_no_letal', ['x' => 'Año', 'serie' => 'Fuente', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Casos por año y mes', 'soc_violencia_no_letal', ['x' => 'Periodo', 'serie' => 'Fuente', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('columnas', 'Ciclo de vida de la víctima', 'soc_violencia_no_letal', $porCiclo + ['serie' => 'Fuente', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Intentos de suicidio por ciclo de vida', 'soc_intentos_suicidio', $porCiclo + ['medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('mapa', 'Casos por municipio del hecho', 'soc_violencia_no_letal', ['x' => 'Municipio', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más casos', 'soc_violencia_no_letal', ['x' => 'Municipio', 'medidas' => $cML, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Valoraciones médico-legales', 'slug' => 'valoraciones-medicina-legal',
            'descripcion' => 'Violencia de pareja, interpersonal, presunto delito sexual, entre otros familiares, contra niños, niñas y adolescentes y contra el adulto mayor. Elija uno o varios tipos.',
            'nota_fuente' => 'Medicina Legal Seccional Boyacá (2020 a 2024) y observatorio de violencia de Medicina Legal, descargado el 20 de agosto de 2026 (2025 a junio de 2026). Medicina Legal no usa la categoría «violencia intrafamiliar»: el ámbito familiar se reparte entre pareja, otros familiares, niños, niñas y adolescentes y adulto mayor. Las lesiones por transporte y accidentales no son violencia y quedan fuera por defecto. ' . $nota2026,
            'filtros' => $filtrosML,
            'visuales' => [
                $V('kpi', 'Casos valorados', 'soc_violencias_ml', ['medidas' => $cML, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-user-injured']),
                $V('kpi', 'Víctimas mujeres', 'soc_violencias_ml', ['medidas' => $cML, 'fijos' => [['col' => 'Sexo de la víctima', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('kpi', 'Víctimas menores de 18 años', 'soc_violencias_ml', ['medidas' => $cML, 'fijos' => [['col' => 'Ciclo de vida', 'val' => ['Primera infancia (0 a 5 años)', 'Infancia (6 a 11 años)', 'Adolescencia (12 a 17 años)']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-child']),
                $V('barras', 'Casos por tipo de violencia', 'soc_violencias_ml', ['x' => 'Tipo de violencia', 'medidas' => $cML, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Casos por año', 'soc_violencias_ml', ['x' => 'Año', 'serie' => 'Tipo de violencia', 'apilar' => true, 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Casos por año y mes', 'soc_violencias_ml', ['x' => 'Periodo', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Casos por municipio del hecho', 'soc_violencias_ml', ['x' => 'Municipio del hecho', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más casos', 'soc_violencias_ml', ['x' => 'Municipio del hecho', 'medidas' => $cML, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Circunstancia del hecho', 'soc_violencias_ml', ['x' => 'Circunstancia del hecho', 'medidas' => $cML, 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Relación con el presunto agresor', 'soc_violencias_ml', ['x' => 'Presunto agresor', 'medidas' => $cML, 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Sexo de la víctima', 'soc_violencias_ml', ['x' => 'Sexo de la víctima', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Sexo del presunto agresor', 'soc_violencias_ml', ['x' => 'Sexo del agresor', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Ciclo de vida de la víctima', 'soc_violencias_ml', $porCiclo + ['medidas' => $cML, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('barras', 'Nivel educativo de la víctima', 'soc_violencias_ml', ['x' => 'Nivel educativo', 'medidas' => $cML, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Rango de edad de la víctima', 'soc_violencias_ml', ['x' => 'Rango de edad', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Violencia intrafamiliar · Policía', 'slug' => 'violencia-intrafamiliar-policia',
            'descripcion' => 'Casos de violencia intrafamiliar denunciados ante la Policía Nacional. Es una definición más amplia que la de Medicina Legal y no se compara con ella.',
            'nota_fuente' => 'Policía Nacional · SIEDCO, entregada por la Secretaría de Gobierno de Boyacá. 2020 a junio de 2026. Cada registro trae una cantidad de víctimas; aquí se suman. No se muestra la provincia: en el Excel Tunja figura en Sugamuxi. ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Sexo de la víctima', 'botones'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Casos de violencia intrafamiliar', 'soc_vif_policia', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-house-crack']),
                $V('kpi', 'Víctimas mujeres', 'soc_vif_policia', ['medidas' => $casos, 'fijos' => [['col' => 'Sexo de la víctima', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('kpi', 'Víctimas menores y adolescentes', 'soc_vif_policia', ['medidas' => $casos, 'fijos' => [['col' => 'Grupo de edad', 'val' => ['Menores', 'Adolescentes']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-child']),
                $V('columnas', 'Casos por año', 'soc_vif_policia', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Casos por año y mes', 'soc_vif_policia', ['x' => 'Periodo', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Casos por municipio', 'soc_vif_policia', ['x' => 'Municipio', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más casos', 'soc_vif_policia', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Arma o medio utilizado', 'soc_vif_policia', ['x' => 'Arma o medio', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Sexo de la víctima', 'soc_vif_policia', ['x' => 'Sexo de la víctima', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Grupo de edad de la víctima', 'soc_vif_policia', ['x' => 'Grupo de edad', 'orden_col' => 'Orden grupo', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
            ]],
        ['titulo' => 'Atenciones médicas por violencia', 'slug' => 'atenciones-violencia',
            'descripcion' => 'Atenciones en servicios de salud por violencia física, sexual, psicológica, negligencia y abandono notificadas al SIVIGILA.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá · SIVIGILA, 2020 a junio de 2026, por fecha de notificación. Lugar de ocurrencia según el registro: «Hogar» y «Vivienda» son categorías distintas en la fuente. ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Tipo de violencia', 'botones'), $F('Sexo de la víctima', 'botones'),
                $F('Ciclo de vida', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Atenciones por violencia', 'soc_atenciones_violencia', ['medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hospital']),
                $V('kpi', 'Víctimas mujeres', 'soc_atenciones_violencia', ['medidas' => $conteo('Año', 'Atenciones'), 'fijos' => [['col' => 'Sexo de la víctima', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('kpi', 'Violencia sexual', 'soc_atenciones_violencia', ['medidas' => $conteo('Año', 'Atenciones'), 'fijos' => [['col' => 'Tipo de violencia', 'val' => ['Sexual']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand']),
                $V('columnas', 'Atenciones por año', 'soc_atenciones_violencia', ['x' => 'Año', 'serie' => 'Tipo de violencia', 'apilar' => true, 'medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Tipo de violencia', 'soc_atenciones_violencia', ['x' => 'Tipo de violencia', 'medidas' => $conteo('Año', 'Atenciones'), 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Atenciones por año y mes', 'soc_atenciones_violencia', ['x' => 'Periodo', 'medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Atenciones por municipio de ocurrencia', 'soc_atenciones_violencia', ['x' => 'Municipio', 'medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más atenciones', 'soc_atenciones_violencia', ['x' => 'Municipio', 'medidas' => $conteo('Año', 'Atenciones'), 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Lugar de ocurrencia', 'soc_atenciones_violencia', ['x' => 'Lugar de ocurrencia', 'medidas' => $conteo('Año', 'Atenciones'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Relación con el victimario', 'soc_atenciones_violencia', ['x' => 'Relación con el victimario', 'medidas' => $conteo('Año', 'Atenciones'), 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Ciclo de vida de la víctima', 'soc_atenciones_violencia', $porCiclo + ['medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Sexo de la víctima', 'soc_atenciones_violencia', ['x' => 'Sexo de la víctima', 'medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 3]),
                $V('dona', 'Sexo del victimario', 'soc_atenciones_violencia', ['x' => 'Sexo del victimario', 'medidas' => $conteo('Año', 'Atenciones'), 'formato' => $ent, 'ancho' => 3]),
            ]],
        ['titulo' => 'Convivencia escolar', 'slug' => 'convivencia-escolar',
            'descripcion' => 'Casos de violencia en la convivencia escolar reportados a los centros zonales del ICBF en Boyacá.',
            'nota_fuente' => 'ICBF Regional Boyacá, enero de 2020 a junio de 2026. Los centros zonales con dos sedes (Tunja 1 y Tunja 2, por ejemplo) se muestran juntos. ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Sexo', 'botones'), $F('Ciclo de vida', 'botones'), $F('Edad', 'lista'), $F('Centro zonal', 'lista')],
            'visuales' => [
                $V('kpi', 'Casos reportados', 'soc_convivencia_escolar', ['medidas' => $conteo('Año'), 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-school']),
                $V('kpi', 'Adolescentes (12 a 17 años)', 'soc_convivencia_escolar', ['medidas' => $conteo('Año'), 'fijos' => [['col' => 'Ciclo de vida', 'val' => ['Adolescencia (12 a 17 años)']]], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-children']),
                $V('columnas', 'Casos por año', 'soc_convivencia_escolar', ['x' => 'Año', 'medidas' => $conteo('Año'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Casos por año y mes', 'soc_convivencia_escolar', ['x' => 'Periodo', 'medidas' => $conteo('Año'), 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Centro zonal de reporte', 'soc_convivencia_escolar', ['x' => 'Centro zonal', 'medidas' => $conteo('Año'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida', 'soc_convivencia_escolar', $porCiclo + ['medidas' => $conteo('Año'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 3]),
                $V('dona', 'Sexo', 'soc_convivencia_escolar', ['x' => 'Sexo', 'medidas' => $conteo('Año'), 'formato' => $ent, 'ancho' => 3]),
                $V('columnas', 'Edad de la víctima', 'soc_convivencia_escolar', ['x' => 'Edad', 'medidas' => $conteo('Año'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Intentos de suicidio', 'slug' => 'intentos-suicidio',
            'descripcion' => 'Intentos de suicidio notificados al SIVIGILA por municipio de ocurrencia, edad y sexo.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá · SIVIGILA, 2020 a junio de 2026, por fecha de notificación. Por privacidad no se publica la orientación sexual de los casos (en el Power BI aparecía como «identidad de género»). ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Sexo', 'botones'), $F('Ciclo de vida', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Intentos de suicidio', 'soc_intentos_suicidio', ['medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand-holding-heart']),
                $V('kpi', 'Mujeres', 'soc_intentos_suicidio', ['medidas' => $conteo('Año', 'Intentos'), 'fijos' => [['col' => 'Sexo', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('kpi', 'Menores de 18 años', 'soc_intentos_suicidio', ['medidas' => $conteo('Año', 'Intentos'), 'fijos' => [['col' => 'Ciclo de vida', 'val' => ['Infancia (6 a 11 años)', 'Adolescencia (12 a 17 años)']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-child']),
                $V('columnas', 'Intentos por año', 'soc_intentos_suicidio', ['x' => 'Año', 'serie' => 'Sexo', 'medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Intentos por año y mes', 'soc_intentos_suicidio', ['x' => 'Periodo', 'medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Intentos por municipio de ocurrencia', 'soc_intentos_suicidio', ['x' => 'Municipio', 'medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más intentos', 'soc_intentos_suicidio', ['x' => 'Municipio', 'medidas' => $conteo('Año', 'Intentos'), 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida', 'soc_intentos_suicidio', $porCiclo + ['medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Sexo', 'soc_intentos_suicidio', ['x' => 'Sexo', 'medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 3]),
                $V('dona', 'Discapacidad', 'soc_intentos_suicidio', ['x' => 'Discapacidad', 'medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 3]),
                $V('columnas', 'Edad', 'soc_intentos_suicidio', ['x' => 'Edad', 'medidas' => $conteo('Año', 'Intentos'), 'formato' => $ent, 'ancho' => 8, 'alto' => 's']),
                $V('barras', 'Pertenencia étnica', 'soc_intentos_suicidio', ['x' => 'Etnia', 'medidas' => $conteo('Año', 'Intentos'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'alto' => 's']),
            ]],
    ]];

// 4. Víctimas del conflicto armado ------------------------------------------------
$cV = $conteo('Hecho victimizante', 'Víctimas');
$filtrosConflicto = [$F('Año de declaración', 'lista'), $F('Mes de declaración', 'lista'), $F('Año de ocurrencia', 'lista'), $F('Mes de ocurrencia', 'lista')];
$categorias[] = ['nombre' => 'Víctimas del conflicto armado', 'slug' => 'victimas-conflicto', 'icono' => 'fa-dove',
    'descripcion' => 'Víctimas declaradas ante la Unidad para las Víctimas entre 2020 y junio de 2026: por hechos ocurridos en Boyacá y residentes en Boyacá victimizados en otros lugares del país.',
    'paginas' => [
        ['titulo' => 'Hechos ocurridos en Boyacá', 'slug' => 'hechos-en-boyaca',
            'descripcion' => 'Víctimas del conflicto armado por hechos ocurridos en territorio boyacense, según el hecho victimizante. Elija uno o varios hechos.',
            'nota_fuente' => 'Unidad para las Víctimas (UARIV) Seccional Boyacá: declaraciones de 2020 a junio de 2026. Los hechos pueden haber ocurrido décadas antes de la declaración. Se cuentan víctimas registradas, incluidas las indirectas (familiares): por eso hay mujeres y personas mayores entre las víctimas de homicidio.',
            'filtros' => array_merge([$F('Hecho victimizante', 'lista')], $filtrosConflicto, [$F('Sexo', 'botones'), $F('Provincia', 'lista'), $F('Municipio de ocurrencia', 'lista')]),
            'visuales' => [
                $V('kpi', 'Víctimas', 'soc_victimas_conflicto_boyaca', ['medidas' => $cV, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-dove']),
                $V('kpi', 'Desplazamiento forzado', 'soc_victimas_conflicto_boyaca', ['medidas' => $cV, 'fijos' => [['col' => 'Hecho victimizante', 'val' => ['Desplazamiento forzado']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-person-walking-luggage']),
                $V('kpi', 'Municipios de ocurrencia', 'soc_victimas_conflicto_boyaca', ['medidas' => [$M('Municipio de ocurrencia', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('barras', 'Víctimas por hecho victimizante', 'soc_victimas_conflicto_boyaca', ['x' => 'Hecho victimizante', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 7, 'alto' => 'l']),
                $V('columnas', 'Víctimas por año de declaración', 'soc_victimas_conflicto_boyaca', ['x' => 'Año de declaración', 'medidas' => $cV, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 5, 'alto' => 'l']),
                $V('lineas', 'Víctimas por año de ocurrencia del hecho', 'soc_victimas_conflicto_boyaca', ['x' => 'Año de ocurrencia', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Víctimas por municipio de ocurrencia', 'soc_victimas_conflicto_boyaca', ['x' => 'Municipio de ocurrencia', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipio de ocurrencia', 'soc_victimas_conflicto_boyaca', ['x' => 'Municipio de ocurrencia', 'medidas' => $cV, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipio donde vive hoy la víctima', 'soc_victimas_conflicto_boyaca', ['x' => 'Municipio de ubicación', 'medidas' => $cV, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida al ocurrir el hecho', 'soc_victimas_conflicto_boyaca', $porCiclo + ['medidas' => $cV, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Sexo', 'soc_victimas_conflicto_boyaca', ['x' => 'Sexo', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Discapacidad', 'soc_victimas_conflicto_boyaca', ['x' => 'Discapacidad', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Pertenencia étnica', 'soc_victimas_conflicto_boyaca', ['x' => 'Etnia', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
            ]],
        ['titulo' => 'Población boyacense víctima en el país', 'slug' => 'poblacion-boyacense',
            'descripcion' => 'Personas residentes en Boyacá que declararon ser víctimas de desaparición forzada, delitos sexuales, secuestro o minas antipersonal ocurridos en cualquier lugar del país.',
            'nota_fuente' => 'Unidad para las Víctimas (UARIV) Seccional Boyacá: declaraciones de 2020 a junio de 2026. El Excel solo trae estos cuatro hechos victimizantes. Los datos cambian según la fecha de declaración y el lugar de residencia de la víctima.',
            'filtros' => array_merge([$F('Hecho victimizante', 'botones')], $filtrosConflicto, [$F('Municipio de residencia', 'lista')]),
            'visuales' => [
                $V('kpi', 'Víctimas', 'soc_victimas_conflicto_boyacenses', ['medidas' => $cV, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-people-arrows']),
                $V('kpi', 'Hechos ocurridos fuera de Boyacá', 'soc_victimas_conflicto_boyacenses', ['medidas' => $cV, 'fijos' => [['col' => 'Departamento de ocurrencia', 'excluir' => ['Boyacá']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-route']),
                $V('kpi', 'Víctimas mujeres', 'soc_victimas_conflicto_boyacenses', ['medidas' => $cV, 'fijos' => [['col' => 'Sexo', 'val' => ['Mujer']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('barras', 'Víctimas por hecho victimizante', 'soc_victimas_conflicto_boyacenses', ['x' => 'Hecho victimizante', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Víctimas por año de declaración', 'soc_victimas_conflicto_boyacenses', ['x' => 'Año de declaración', 'serie' => 'Hecho victimizante', 'apilar' => true, 'medidas' => $cV, 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Víctimas por año de ocurrencia del hecho', 'soc_victimas_conflicto_boyacenses', ['x' => 'Año de ocurrencia', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('barras', 'Municipio de residencia', 'soc_victimas_conflicto_boyacenses', ['x' => 'Municipio de residencia', 'medidas' => $cV, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('barras', 'Departamento de ocurrencia', 'soc_victimas_conflicto_boyacenses', ['x' => 'Departamento de ocurrencia', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('barras', 'Municipio de ocurrencia', 'soc_victimas_conflicto_boyacenses', ['x' => 'Municipio de ocurrencia', 'medidas' => $cV, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida al ocurrir el hecho', 'soc_victimas_conflicto_boyacenses', $porCiclo + ['medidas' => $cV, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Sexo', 'soc_victimas_conflicto_boyacenses', ['x' => 'Sexo', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 3]),
                $V('dona', 'Discapacidad', 'soc_victimas_conflicto_boyacenses', ['x' => 'Discapacidad', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 3]),
            ]],
    ]];

// 5. Demografía ------------------------------------------------------------------
$pob = [$M('Población', 'suma', 'Personas')];
$categorias[] = ['nombre' => 'Demografía', 'slug' => 'demografia', 'icono' => 'fa-people-group',
    'descripcion' => 'Proyección de población del DANE para los 123 municipios de Boyacá, 2018 a 2042, por sexo, área y ciclo de vida.',
    'paginas' => [
        ['titulo' => 'Proyección de población DANE', 'slug' => 'proyeccion-poblacion',
            'descripcion' => 'Población proyectada por el DANE. Elija el año, el municipio o la provincia, el área y el ciclo de vida. Hombres y mujeres vienen de dos hojas del Excel y se muestran en tarjetas y gráficas paralelas.',
            'nota_fuente' => 'DANE · serie municipal de población por área, sexo y edad (proyecciones con base en el Censo 2018), descargada el 4 de agosto de 2026. La población total es la suma de las tarjetas de hombres y mujeres.',
            'filtros' => [$F('Año', 'lista', false, '2026'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Área', 'botones'), $F('Ciclo de vida', 'lista')],
            'visuales' => [
                $V('kpi', 'Hombres', 'soc_poblacion_hombres', ['medidas' => $pob, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-mars']),
                $V('kpi', 'Mujeres', 'soc_poblacion_mujeres', ['medidas' => $pob, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('texto', 'Población total', 'soc_poblacion_hombres', ['ancho' => 4, 'texto' => "La población total es la suma de hombres y mujeres.\n\nEl DANE publica una hoja por sexo; el tablero las muestra lado a lado para que se puedan comparar en cada gráfica."]),
                $V('columnas', 'Hombres por ciclo de vida', 'soc_poblacion_hombres', $porCiclo + ['medidas' => $pob, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Mujeres por ciclo de vida', 'soc_poblacion_mujeres', $porCiclo + ['medidas' => $pob, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Hombres por área', 'soc_poblacion_hombres', ['x' => 'Área', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Mujeres por área', 'soc_poblacion_mujeres', ['x' => 'Área', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Hombres por provincia', 'soc_poblacion_hombres', ['x' => 'Provincia', 'medidas' => $pob, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Mujeres por provincia', 'soc_poblacion_mujeres', ['x' => 'Provincia', 'medidas' => $pob, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Hombres: proyección 2018 a 2042', 'soc_poblacion_hombres', ['x' => 'Año', 'medidas' => $pob, 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 6, 'nota' => 'No depende del año elegido.']),
                $V('lineas', 'Mujeres: proyección 2018 a 2042', 'soc_poblacion_mujeres', ['x' => 'Año', 'medidas' => $pob, 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 6, 'nota' => 'No depende del año elegido.']),
                $V('mapa', 'Hombres por municipio', 'soc_poblacion_hombres', ['x' => 'Código DANE', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Mujeres por municipio', 'soc_poblacion_mujeres', ['x' => 'Código DANE', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio Social',
        'descripcion' => 'Violencias (muertes violentas, violencia no letal y víctimas del conflicto armado) y proyección de población de Boyacá. Filtre, compare y descargue los datos de cada fuente.',
        'activo' => 0, // sin publicar: solo lo ve el equipo con sesión en el CMS (se publica en CMS › Tableros de datos › Ajustes)
        'en_micrositio' => 0,
    ],
    'datasets' => $datasets,
    'categorias' => $categorias,
];
