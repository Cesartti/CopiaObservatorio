<?php
/**
 * Definición inicial del tablero del Observatorio de Asuntos de Género.
 * Reemplaza el Power BI «Indicadores Asuntos de Género» (53 páginas: 8 menús,
 * un resumen de violencias y 44 páginas de indicador). Las 44 páginas quedan en
 * 24 páginas con filtros, agrupadas en las 7 categorías del Power BI.
 *
 * Fuentes: el libro «BASE DX OBS ASUNTOS DE GÉNERO.xlsx» trae la población,
 * la participación, la pobreza y la construcción de paz. Para violencias, salud,
 * educación y discapacidad ese libro es un corte anterior (llega a 2024 o 2025);
 * el Power BI se alimenta de los libros sectoriales del Observatorio Social, que
 * llegan a junio de 2026, y de ellos se toman aquí esas hojas filtradas a mujeres
 * (ver comparacion.md).
 *
 * Diferencias de criterio frente al Power BI:
 *   - No se suman fuentes distintas en una cifra (Medicina Legal, SIVIGILA, ICBF,
 *     Fiscalía) ni tasas distintas (pobreza y pobreza extrema, cobertura bruta y
 *     neta, incidencia por persona y por jefatura de hogar).
 *   - Sin nombres de personas: las tablas de alcaldesas, concejalas, consejeras de
 *     juventud y referentes de planeación del Power BI se reemplazan por conteos.
 *   - La orientación sexual se publica en conjuntos aparte que solo traen año,
 *     tipo de violencia y orientación (sin municipio, edad ni fecha).
 *
 * Se usa con scripts/tableros_semilla.php:
 *   php scripts/tableros_semilla.php --obs=genero --instalar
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
$pct = ['dec' => 1, 'suf' => '%'];
$pct2 = ['dec' => 2, 'suf' => '%'];
$pesos = ['dec' => 0, 'pre' => '$', 'compacto' => false];
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);
$periodo = ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Mes (número)']];

$xGenero = 'database/seeds/BASE DX OBS ASUNTOS DE GÉNERO.xlsx';
$xViolencia = 'database/seeds/BASE DX OBS SOCIAL - VIOLENCIA.xlsx';
$xSalud = 'database/seeds/BASE DX OBS SOCIAL - SALUD.xlsx';
$xEducacion = 'database/seeds/BASE DX OBS SOCIAL - EDUCACION A 2025 CON TUN DUI SOG.xlsx';
$xDiscapacidad = 'database/seeds/BASE DX OBS SOCIAL - LINEA DISCAPACIDAD.xlsx';

// ---------------------------------------------------------------- valores normalizados
// Municipios en MAYÚSCULAS, con y sin tilde → forma oficial. Las reglas se comparan
// por el inicio del texto: van primero las más largas (Chitaraque antes que Chita).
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
$mun = array_combine($municipiosBoyaca, $municipiosBoyaca) + ['Guican' => 'Güicán de la Sierra', 'Sativa Norte' => 'Sativanorte', 'Sativa Sur' => 'Sativasur',
    'Villa de Leiva' => 'Villa de Leyva'];
// td_clave() quita las tildes con iconv, y en algunos servidores (Windows) «Belén» queda «bel'en»:
// así «BELEN» no casaría con la regla «Belén», ni «SORACA» con «Soracá» (y caería en «Sora»).
// Cada regla con tilde lleva también su forma sin tilde.
$sinTilde = fn (string $s) => strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
    'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N']);
$conAlias = function (array $reglas) use ($sinTilde): array {
    foreach ($reglas as $desde => $hacia) {
        $reglas += [$sinTilde((string) $desde) => $hacia];
    }
    uksort($reglas, fn ($a, $b) => strlen((string) $b) <=> strlen((string) $a) ?: strcmp((string) $a, (string) $b));

    return $reglas;
};
$mun = $conAlias($mun);
// Provincias: Cubará y Puerto Boyacá aparecen a veces como provincia o «zona de distrito especial».
$provincias = ['MANEJO ESPECIAL' => 'Manejo especial', 'DISTRITO FRONTERIZO' => 'Distrito fronterizo', 'LA LIBERTAD' => 'La Libertad', 'GUTIERREZ' => 'Gutiérrez',
    'LENGUPA' => 'Lengupá', 'MARQUEZ' => 'Márquez', 'VALDERRAMA' => 'Valderrama', 'OCCIDENTE' => 'Occidente', 'SUGAMUXI' => 'Sugamuxi', 'RICAURTE' => 'Ricaurte',
    'TUNDAMA' => 'Tundama', 'ORIENTE' => 'Oriente', 'CENTRO' => 'Centro', 'NORTE' => 'Norte', 'NEIRA' => 'Neira',
    'ZONA DE DISTRITO ESPECIAL: PUERTO' => 'Manejo especial', 'ZONA DE DISTRITO ESPECIAL: CU' => 'Distrito fronterizo',
    'PUERTO BOYACÁ' => 'Manejo especial', 'CUBARÁ' => 'Distrito fronterizo', 'GUTIÉRREZ' => 'Gutiérrez', 'LENGUPÁ' => 'Lengupá', 'MÁRQUEZ' => 'Márquez'];
$provincias = $conAlias($provincias);
// Ciclo de vida: cada hoja lo escribe distinto («Vejez (> = 60 años)», «Vejez (Mayor = 60 años)»…).
$ciclo = ['Primera infancia' => 'Primera infancia (0 a 5 años)', 'Infancia' => 'Infancia (6 a 11 años)', 'Adolescencia' => 'Adolescencia (12 a 17 años)',
    'Juventud' => 'Juventud (18 a 28 años)', 'Adultez' => 'Adultez (29 a 59 años)', 'Vejez' => 'Vejez (60 años o más)', 'No rep' => 'Sin dato'];
$cicloOrden = ['Primera infancia (0 a 5 años)', 'Infancia (6 a 11 años)', 'Adolescencia (12 a 17 años)', 'Juventud (18 a 28 años)', 'Adultez (29 a 59 años)', 'Vejez (60 años o más)'];
$semestre = ['Primer' => 'Primer semestre', 'Segundo' => 'Segundo semestre'];
$tiposML = ['Violencia de pareja', 'Violencia interpersonal', 'Presunto delito sexual', 'Violencia entre otros familiares',
    'Violencia a niños, niñas y adolescentes', 'Violencia al adulto mayor'];
$manerasML = ['Accidente de transporte', 'Muerte accidental', 'Suicidio', 'Homicidio', 'Muerte sin determinar', 'Muerte indeterminada'];

// ---------------------------------------------------------------- fuentes (texto)
$fML = 'Instituto Nacional de Medicina Legal y Ciencias Forenses · Seccional Boyacá (2020 a 2024) y observatorio de violencia de Medicina Legal (2025 a junio de 2026)';
$fSivigila = 'Secretaría de Salud de Boyacá · SIVIGILA';
$fSalud = 'Secretaría de Salud de Boyacá, con base en estadísticas vitales del DANE y SIVIGILA';
$fEdu = 'Secretaría de Educación de Boyacá y secretarías de educación de Tunja, Duitama y Sogamoso';
$fDane = 'DANE · proyecciones de población municipal por área, sexo y edad 2020-2035 (base Censo 2018)';
$fRegiones = 'Gobernación de Boyacá · Oficina de Regiones';
$fArn = 'Agencia para la Reincorporación y la Normalización (ARN) · estadísticas publicadas en datos.gov.co';

// ---------------------------------------------------------------- conjuntos de datos
$datasets = [];

// 1. Contexto sociodemográfico ----------------------------------------------------
// Demografía: 507 mil filas (una por municipio, año, área y edad simple). Se agrupa
// y se descarta el área «Total», que es la suma de cabecera y resto.
$areas = ['Cabecera' => 'Cabecera municipal', 'Centros' => 'Centros poblados y rural disperso', 'Total' => 'Total'];
$datasets[] = ['slug' => 'gen_poblacion_mujeres', 'nombre' => 'Proyección de población de mujeres por municipio y ciclo de vida', 'hoja' => 'Demografía', 'excel' => $xGenero,
    'fuente' => $fDane, 'agrupar' => ['Mujeres'], 'filtrar' => ['Área' => ['Cabecera municipal', 'Centros poblados y rural disperso']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Código DANE', 'texto', 'MPIO'), $c('Municipio', 'texto', 'DPMP', ['valores' => $mun]),
        $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]), $c('Área', 'texto', 'ÁREA GEOGRÁFICA', ['valores' => $areas]),
        $c('Ciclo de vida', 'texto', 'Ciclo de vida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo'),
        $c('Mujeres', 'numero', 'TOTAL'),
    ]];
$datasets[] = ['slug' => 'gen_poblacion_mujeres_edad', 'nombre' => 'Proyección de población de mujeres por edad simple', 'hoja' => 'Demografía', 'excel' => $xGenero,
    'fuente' => $fDane, 'agrupar' => ['Mujeres'], 'filtrar' => ['Área' => ['Cabecera municipal', 'Centros poblados y rural disperso']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]), $c('Área', 'texto', 'ÁREA GEOGRÁFICA', ['valores' => $areas]),
        $c('Edad', 'numero', 'No. Edad'), $c('Mujeres', 'numero', 'TOTAL'),
    ]];
// Materno-infantil: nacidas vivas, bajo peso al nacer y madres de 10 a 14 años (sexo = femenino).
$datasets[] = ['slug' => 'gen_materno_infantil', 'nombre' => 'Nacimientos de niñas, bajo peso al nacer y niñas de 10 a 14 años embarazadas o madres', 'hoja' => 'Materno inf', 'excel' => $xSalud,
    'fuente' => $fSalud,
    'filtrar' => ['Sexo' => ['Femenino'], 'Tipo' => ['Nacidas vivas', 'Bajo peso al nacer', 'Niñas de 10 a 14 años embarazadas o madres']],
    'columnas' => [
        $c('Tipo', 'texto', 'TIPO', ['valores' => ['NACIDOS VIVOS CON' => 'Nacidos vivos con 4 o más controles', 'NACIDOS VIVOS' => 'Nacidas vivas',
            'BAJO PESO' => 'Bajo peso al nacer', 'MUJERES DE 10 A 14' => 'Niñas de 10 a 14 años embarazadas o madres']]),
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'COD MES'), $c('Mes', 'texto', 'MES'), $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]), $periodo,
        $c('Municipio', 'texto', 'MUNICIPIO RESIDENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'COD MUN'), $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]),
        $c('Sexo', 'texto', 'GENERO'), $c('Etnia', 'texto', 'ETNIA', ['valores' => ['Negro' => 'Negro, mulato o afrocolombiano']]),
        $c('Edad de la madre', 'numero', 'EDAD'),
        $c('Casos', 'numero', 'NUMERO NACIDOS VIVOS'),
    ]];
$datasets[] = ['slug' => 'gen_certificados_discapacidad', 'nombre' => 'Certificados de discapacidad expedidos a mujeres', 'hoja' => 'Certificados Discap', 'excel' => $xDiscapacidad,
    'fuente' => 'Secretaría de Salud de Boyacá · Registro de Localización y Caracterización de Personas con Discapacidad (RLCPD)',
    'filtrar' => ['Sexo' => ['Mujer']],
    'columnas' => [
        $c('Sexo', 'texto', 'Sexo'), $c('Año', 'anio', 'Año'), $c('Mes (número)', 'numero', 'Mes'), $c('Mes', 'texto', 'Nombre Mes'),
        $c('Semestre', 'texto', 'Semestre', ['valores' => $semestre]),
        $c('Municipio', 'texto', 'Municipio Residencia', ['valores' => $mun]), $c('Código DANE', 'texto', 'Cod mun'),
        $c('Ciclo de vida', 'texto', 'MomentoCursoVida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'Cod ciclo vida'),
        $c('Estado del certificado', 'texto', 'EstadoCertificado'),
        $c('Tipo de discapacidad', 'texto', 'Tipo Discapacidad', ['valores' => ['Física -Psicosocial - Múltiple' => 'Física - Psicosocial - Múltiple']]),
        $c('Física', 'texto', 'Física'), $c('Visual', 'texto', 'Visual'), $c('Auditiva', 'texto', 'Auditiva'), $c('Intelectual', 'texto', 'Intelectual'),
        $c('Psicosocial', 'texto', 'Psicosocial'), $c('Sordoceguera', 'texto', 'Sordoceguera'), $c('Múltiple', 'texto', 'Múltiple'),
    ]];

// 2. Participación y liderazgo -----------------------------------------------------
$datasets[] = ['slug' => 'gen_alcaldesas', 'nombre' => 'Municipios con alcaldesa (periodo 2024-2027)', 'hoja' => 'Alcaldía', 'excel' => $xGenero,
    'fuente' => $fRegiones,
    'columnas' => [
        $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]), $c('Municipio', 'texto', 'Municipio', ['valores' => $mun]),
        $c('Año', 'anio', 'Año'), $c('Alcaldesas', 'numero', 'Participación'), $c('Proporción en la provincia', 'numero', '% Part x provincia'),
    ]];
$datasets[] = ['slug' => 'gen_concejalas', 'nombre' => 'Concejalas por municipio (periodo 2024-2027)', 'hoja' => 'Consejalas', 'excel' => $xGenero,
    'fuente' => $fRegiones,
    'columnas' => [
        $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]), $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]),
        $c('Concejalas', 'numero', 'CANTIDAD'), $c('Número de concejalas', 'texto', 'CANTIDAD'),
    ]];
$datasets[] = ['slug' => 'gen_juntas_accion_comunal', 'nombre' => 'Mujeres en las juntas de acción comunal por cargo', 'hoja' => 'Participacion Juntas', 'excel' => $xGenero,
    'fuente' => 'Gobernación de Boyacá · Secretaría de Gobierno y Acción Comunal',
    'columnas' => [
        $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]), $c('Municipio', 'texto', 'Municipio', ['valores' => $mun]), $c('Código DANE', 'texto', 'Cod mun'),
        $c('Cargo', 'texto', 'Cargo'), $c('Mujeres', 'numero', 'Total'),
    ]];
$datasets[] = ['slug' => 'gen_consejos_juventud', 'nombre' => 'Integrantes de los consejos municipales de juventud', 'hoja' => 'Consejo juventudes', 'excel' => $xGenero,
    'fuente' => 'Gobernación de Boyacá · Secretaría de Gobierno (toma de datos del 13 de marzo de 2026)',
    'columnas' => [
        $c('Municipio', 'texto', 'Municipio', ['valores' => $mun]), $c('Provincia', 'texto', 'Provincia:', ['valores' => $provincias]),
        $c('Género', 'texto', 'Género:'), $c('Edad', 'numero', 'Edad:'),
        $c('Grupo poblacional', 'texto', 'Pertenece usted a un grupo poblacional:', ['valores' => ['Victima' => 'Víctima del conflicto armado']]),
        $c('Se identifica como', 'texto', 'Se identifica como:'),
    ]];
$datasets[] = ['slug' => 'gen_consejos_planeacion', 'nombre' => 'Municipios con referente mujer en el Consejo Territorial de Planeación', 'hoja' => 'Concejo Territorial Plan', 'excel' => $xGenero,
    'fuente' => 'Consejos territoriales de planeación de Boyacá, periodo 2025',
    'columnas' => [
        $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]), $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]),
    ]];
$datasets[] = ['slug' => 'gen_mujer_visionaria', 'nombre' => 'Proyectos productivos de la convocatoria «Mujer Visionaria»', 'hoja' => 'Mujer visionaria', 'excel' => $xGenero,
    'fuente' => 'Gobernación de Boyacá · Secretaría de Agricultura',
    'columnas' => [
        $c('Año', 'anio', 'AÑO PROYECTO'), $c('Municipio', 'texto', 'MUNICIPIO DEL PROYECTO', ['valores' => $mun]), $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]),
        $c('Estado del proyecto', 'texto', 'ESTADO PROYECTO', ['valores' => ['EN FORMULACI' => 'En formulación', 'EN PROCESO' => 'En proceso contractual', 'ENTREGADO' => 'Entregado']]),
        $c('Objetivo del proyecto', 'texto', 'OBJETIVO PROYECTO'),
        $c('Valor del proyecto', 'numero', 'VALOR TOTAL DEL PROYECTO PRESENTADO A LA CONVOCATORIA'),
    ]];

// 3. Educación -------------------------------------------------------------------
$nivel = ['PREESCOLAR' => 'Preescolar', 'PRIMARIA' => 'Primaria', 'SECUNDARIA' => 'Secundaria', 'MEDIA' => 'Media', 'ADULTOS' => 'Adultos (ciclos)'];
$datasets[] = ['slug' => 'gen_matricula', 'nombre' => 'Mujeres matriculadas por nivel educativo', 'hoja' => 'MATRICULADOS', 'excel' => $xEducacion,
    'fuente' => $fEdu, 'filtrar' => ['Sexo' => ['FEMENINO']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]), $c('Código DANE', 'texto', 'COD_MUNICIPIO'),
        $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]), $c('Sexo', 'texto', 'SEXO'),
        $c('Nivel', 'texto', 'NIVEL', ['valores' => $nivel]), $c('Orden nivel', 'texto', 'NUMNIVEL'), $c('Matriculadas', 'numero', 'MATRICULADOS'),
    ]];
$datasets[] = ['slug' => 'gen_repitencia', 'nombre' => 'Tasa de repitencia de mujeres por municipio y nivel', 'hoja' => 'REPITENCIA', 'excel' => $xEducacion,
    'fuente' => $fEdu, 'filtrar' => ['Sexo' => ['FEMENINO']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Provincia', 'texto', 'PROVINCIAS', ['valores' => $provincias]), $c('Código DANE', 'texto', 'DANE'),
        $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]), $c('Sexo', 'texto', 'SEXO'),
        $c('Nivel', 'texto', 'NIVEL', ['valores' => $nivel]), $c('Orden nivel', 'texto', 'NUM NIVEL'), $c('Tasa de repitencia', 'numero', 'REPITENCIA'),
    ]];
$datasets[] = ['slug' => 'gen_cobertura_educativa', 'nombre' => 'Cobertura educativa bruta y neta de mujeres por municipio y nivel', 'hoja' => 'COB BRUTANETA', 'excel' => $xEducacion,
    'fuente' => $fEdu, 'filtrar' => ['Sexo' => ['FEMENINO']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Provincia', 'texto', 'PROVINCIAS', ['valores' => $provincias]), $c('Código DANE', 'texto', 'DANE'),
        $c('Municipio', 'texto', 'MUNICIPIO', ['valores' => $mun]), $c('Sexo', 'texto', 'SEXO'),
        $c('Nivel', 'texto', 'NIVEL', ['valores' => $nivel]), $c('Orden nivel', 'texto', 'NUMNIVEL'),
        $c('Tipo de cobertura', 'texto', 'TIPO COBERTURA', ['valores' => ['BRUTA' => 'Bruta', 'NETA' => 'Neta']]),
        $c('Tasa de cobertura', 'numero', 'COBERTURA BRUTA'),
    ]];

// 4. Salud sexual y reproductiva -----------------------------------------------------
$datasets[] = ['slug' => 'gen_fecundidad_15_19', 'nombre' => 'Nacimientos de madres de 15 a 19 años', 'hoja' => 'Fecundidad', 'excel' => $xSalud,
    'fuente' => $fSalud,
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'COD MES'), $c('Mes', 'texto', 'MES'), $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]), $periodo,
        $c('Municipio', 'texto', 'MUNICIPIO RESIDENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'COD MUN'), $c('Provincia', 'texto', 'PROVINCIA', ['valores' => $provincias]),
        $c('Edad de la madre', 'texto', 'EDAD'), $c('Orden edad', 'texto', 'COD EDAD'),
        $c('Etnia', 'texto', 'ETNIA', ['valores' => ['Negro' => 'Negro, mulato o afrocolombiano', 'NEGRO' => 'Negro, mulato o afrocolombiano']]),
        $c('Casos', 'numero', 'CASOS'),
    ]];
$datasets[] = ['slug' => 'gen_mortalidad_perinatal', 'nombre' => 'Mortalidad perinatal y neonatal tardía', 'hoja' => 'Mort Perinatal y Neonatal', 'excel' => $xSalud,
    'fuente' => $fSivigila,
    'columnas' => [
        $c('Tipo de mortalidad', 'texto', 'TIPO MORTALIDAD (Perinatal o Neonatal)', ['valores' => ['Mortalidad Perinatal' => 'Perinatal', 'Mortalidad Neonatal' => 'Neonatal tardía']]),
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'Nombre mes'), $c('Semestre', 'texto', 'semestre', ['valores' => $semestre]), $periodo,
        $c('Municipio de residencia', 'texto', 'MUNICIPIO DE RESIDENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'cod mun residencia'),
        $c('Provincia', 'texto', 'Provincia', ['valores' => $provincias]),
        $c('Municipio de ocurrencia', 'texto', 'MUNICIPIO DE OCURRENCIA', ['valores' => $mun]),
        $c('Semanas de gestación', 'numero', 'SEMANAS DE GESTACIÓN'), $c('Edad neonatal (días)', 'numero', 'EDAD NEONATAL'),
        $c('Etnia', 'texto', 'ETNIA'), $c('Casos', 'numero', 'NUMERO DE CASOS'),
    ]];
$datasets[] = ['slug' => 'gen_mortalidad_vih', 'nombre' => 'Mortalidad por VIH/sida en mujeres', 'hoja' => 'Mortalidad VIH', 'excel' => $xSalud,
    'fuente' => $fSalud, 'filtrar' => ['Sexo' => ['Femenino']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'cod mes'), $c('Mes', 'texto', 'MES'), $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]),
        $c('Municipio', 'texto', 'MUNICIPIO RESIDENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'COD MUNICIPIO'), $c('Sexo', 'texto', 'GENERO'),
        $c('Grupo de edad', 'texto', 'EDAD'), $c('Orden edad', 'texto', 'cod edad'), $c('Casos', 'numero', 'NUMERO DE CASOS MORTALIDAD VIH'),
    ]];
$datasets[] = ['slug' => 'gen_mortalidad_respiratoria', 'nombre' => 'Mortalidad prematura por enfermedades crónicas de las vías respiratorias inferiores en mujeres de 30 a 70 años', 'hoja' => 'Mortalidad Prematura', 'excel' => $xSalud,
    'fuente' => $fSalud, 'filtrar' => ['Sexo' => ['Femenino']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'COD MES'), $c('Mes', 'texto', 'MES'), $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]),
        $c('Municipio', 'texto', 'MUNICIPIO RESIDENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'cod mun residencia'), $c('Sexo', 'texto', 'GENERO'),
        $c('Grupo de edad', 'texto', 'quinquenio'), $c('Orden edad', 'texto', 'No. Quinq'),
        $c('Ciclo de vida', 'texto', 'ciclo de vida', ['valores' => $ciclo]), $c('Etnia', 'texto', 'ETNIA'),
        $c('Casos', 'numero', 'NUMERO DE CASOS MORTALIDAD PREMATURA DE LAS ENFERMEDADES CRÓNICAS DE LAS VÍAS RESPIRATORIAS INFERIORES'),
    ]];

// 5. Empoderamiento económico ----------------------------------------------------
$deptos = ['Boyac' => 'Boyacá', 'Cundinamarca' => 'Cundinamarca', 'Norte de Santander' => 'Norte de Santander', 'Santander' => 'Santander'];
$datasets[] = ['slug' => 'gen_pobreza_monetaria', 'nombre' => 'Incidencia de la pobreza monetaria y extrema en mujeres', 'hoja' => 'Pob Monetario sexo', 'excel' => $xGenero,
    'fuente' => 'DANE · Gran Encuesta Integrada de Hogares (GEIH), pobreza monetaria según sexo de la persona',
    'columnas' => [
        $c('Departamento', 'texto', 'Departamento', ['valores' => $deptos]),
        $c('Medida', 'texto', 'Variable', ['valores' => ['Incidencia de la Pobreza Monetaria Extrema' => 'Pobreza monetaria extrema', 'Incidencia de la Pobreza Monetaria Segun' => 'Pobreza monetaria']]),
        $c('Año', 'anio', 'Año'), $c('Incidencia (%)', 'numero', 'Total'),
    ]];
$datasets[] = ['slug' => 'gen_pobreza_multidimensional', 'nombre' => 'Incidencia de la pobreza multidimensional en mujeres', 'hoja' => 'Pob Multidimensional sexo', 'excel' => $xGenero,
    'fuente' => 'DANE · pobreza multidimensional según sexo de la persona y del jefe de hogar',
    'columnas' => [
        $c('Departamento', 'texto', 'Departamento', ['valores' => $deptos]),
        $c('Medición', 'texto', 'Variable', ['valores' => ['Incidencia de Pobreza Multidimensional según sexo de la persona' => 'Mujeres (sexo de la persona)',
            'Incidencia de Pobreza Multidimensional según sexo del jefe' => 'Hogares con jefatura femenina']]),
        $c('Año', 'anio', 'Año'), $c('Incidencia (%)', 'numero', 'Total'),
    ]];

// 6. Vida libre de violencias (libro de violencias del Observatorio Social, filtrado a mujeres) ---
$datasets[] = ['slug' => 'gen_muertes_violentas', 'nombre' => 'Muertes violentas de mujeres con necropsia de Medicina Legal', 'hoja' => 'MEDICINA LEGAL MUERTES', 'excel' => $xViolencia,
    'fuente' => $fML, 'filtrar' => ['Sexo' => ['Mujer'], 'Manera de muerte' => $manerasML],
    'columnas' => [
        $c('Manera de muerte', 'texto', 'MANERA DE MUERTE DEFINITIVA', ['valores' => ['ACCIDENTE DE TRANSPORTE' => 'Accidente de transporte', 'MUERTE ACCIDENTAL' => 'Muerte accidental',
            'SUICIDIO' => 'Suicidio', 'PRESUNTOS HOMICIDIOS' => 'Homicidio', 'MUERTE SIN DETERMINAR' => 'Muerte sin determinar', 'INDETERMINADA' => 'Muerte indeterminada',
            'PRESUNTOS FEMINICIDIOS' => 'Feminicidio (Policía)']]),
        $c('Año', 'anio', 'AÑO DE RADICADO'), $c('Mes (número)', 'numero', 'MES NECROPSIA'), $c('Mes', 'texto', 'NOMBRE MES NECROPSIA'),
        $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]), $periodo,
        $c('Municipio del hecho', 'texto', 'MUNICIPIO DEL HECHO', ['valores' => $mun]),
        $c('Escenario del hecho', 'texto', 'ESCENARIO DE LOS HECHOS'),
        $c('Causa de muerte', 'texto', 'CAUSA DE MUERTE DEFINITIVA', ['valores' => ['Cortopunzante' => 'Corto Punzante', 'Cortocontundente' => 'Corto Contundente']]),
        $c('Sexo', 'texto', 'SEXO FINAL'),
        $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
        $c('Rango de edad', 'texto', 'RANGO DE EDAD', ['valores' => ['(FETOS)' => '(Fetos)']]), $c('Orden rango', 'texto', 'COD RANGO EDAD'),
        $c('Estado civil', 'texto', 'ESTADO CIVIL', ['valores' => ['Separado(a)' => 'Separado(a), divorciado(a)']]),
        $c('Razón del suicidio', 'texto', 'RAZON DEL SUICIDO'),
    ]];
$datasets[] = ['slug' => 'gen_feminicidios', 'nombre' => 'Feminicidios · Fiscalía General de la Nación', 'hoja' => 'Feminicidios', 'excel' => $xViolencia,
    'fuente' => 'Fiscalía General de la Nación · seccionales Boyacá y Magdalena',
    'columnas' => [
        $c('Municipio', 'texto', 'MUNICIPIO RESIDENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'COD MUN'),
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'NOMBRE DEL MES'), $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]),
        // El lugar exacto (barrios, veredas, establecimientos) se agrupa en tipos de lugar.
        $c('Lugar de ocurrencia', 'texto', 'LUGAR DE OCURRENCIA', ['valores' => ['RESIDENCIA' => 'Residencia', 'EN VIVIENDA' => 'Vivienda rural o finca', 'FINCA' => 'Vivienda rural o finca',
            'VIA PUBLICA' => 'Vía pública', 'CAMPO ABIERTO' => 'Campo abierto', 'VEREDA' => 'Zona rural', 'CORREGIMIENTO' => 'Zona urbana', 'PENITENCIARIA' => 'Centro penitenciario',
            'SECRETARIA' => 'Edificio público', 'EN SU VEHICULO' => 'Vehículo', 'NO REPORTA' => 'Sin dato', 'SIN ESTABLECER' => 'Sin dato']]),
        $c('Ciclo de vida', 'texto', 'CICLO VICTIMA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
        $c('Relación con el victimario', 'texto', 'RELACION CON VICTIMARIO'),
    ]];
$datasets[] = ['slug' => 'gen_violencias_medicina_legal', 'nombre' => 'Valoraciones médico-legales de mujeres por violencia no letal', 'hoja' => 'MEDICINA LEGAL VIOLENCIAS', 'excel' => $xViolencia,
    'fuente' => $fML, 'filtrar' => ['Sexo' => ['Mujer'], 'Tipo de violencia' => $tiposML],
    'columnas' => [
        $c('Tipo de violencia', 'texto', 'Contexto del Hecho (Valoracion)', ['valores' => ['VIOLENCIA INTERPERSONAL' => 'Violencia interpersonal', 'VIOLENCIA DE PAREJA' => 'Violencia de pareja',
            'PRESUNTO DELITO SEXUAL' => 'Presunto delito sexual', 'VIOLENCIA ENTRE OTROS' => 'Violencia entre otros familiares', 'VIOLENCIA A NI' => 'Violencia a niños, niñas y adolescentes',
            'VIOLENCIA AL ADULTO' => 'Violencia al adulto mayor', 'LESIONES POR' => 'Lesiones por eventos de transporte', 'LESIONES ACC' => 'Lesiones accidentales']]),
        $c('Año', 'anio', 'AÑO VALORACION'), $c('Mes (número)', 'numero', 'MES VALORACION'), $c('Mes', 'texto', 'NOMBRE MES VALORACION'),
        $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]), $periodo,
        $c('Municipio del hecho', 'texto', 'Municipio del Hecho', ['valores' => $mun]),
        $c('Circunstancia del hecho', 'texto', 'Circunstancia del Hecho'),
        $c('Presunto agresor', 'texto', 'Presunto Agresor', ['valores' => ['Compañero(a) permanente' => 'Compañero (a) Permanente',
            'Compañero(a) de celda' => 'Compañero (a) de Celda', 'Compañero(a) de estudio' => 'Compañero (a) de Estudio', 'Compañero(a) de trabajo' => 'Compañero (a) de Trabajo']]),
        $c('Presunto agresor (grupo)', 'texto', 'Presunto Agresor Recodificado'),
        $c('Sexo', 'texto', 'SEXO FINAL'), $c('Sexo del agresor', 'texto', 'SEXO AGRESOR'),
        $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo vida'),
        $c('Rango de edad', 'texto', 'Edad en rangos'),
    ]];
$colsAtenciones = [
    $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'NOMBRE MES'), $c('Semestre', 'texto', 'semestre', ['valores' => $semestre]), $periodo,
    $c('Municipio', 'texto', 'MUNCIPIO DE OCURRENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'cod municipio'),
    $c('Ciclo de vida', 'texto', 'CICLO DE VIDA', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo de vida'),
    $c('Lugar de ocurrencia', 'texto', 'LUGAR DE OCURRENCIA'), $c('Sexo', 'texto', 'SEXO VICTIMA'),
    $c('Relación con el victimario', 'texto', 'RELACION CON EL VICTIMARIO'), $c('Sexo del victimario', 'texto', 'SEXO VICTIMARIO'),
    $c('Tipo de violencia', 'texto', 'TIPO DE VIOLENCIA'),
];
$datasets[] = ['slug' => 'gen_atenciones_violencia', 'nombre' => 'Atenciones médicas a mujeres por violencia (SIVIGILA)', 'hoja' => 'ATENCIONES MED VIOL', 'excel' => $xViolencia,
    'fuente' => $fSivigila, 'filtrar' => ['Sexo' => ['Mujer']], 'columnas' => $colsAtenciones];
// Orientación sexual: conjunto aparte, sin municipio, edad ni mes.
$datasets[] = ['slug' => 'gen_atenciones_orientacion', 'nombre' => 'Atenciones médicas a mujeres por violencia según orientación sexual', 'hoja' => 'ATENCIONES MED VIOL', 'excel' => $xViolencia,
    'fuente' => $fSivigila, 'filtrar' => ['Sexo' => ['Mujer']],
    'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Sexo', 'texto', 'SEXO VICTIMA'), $c('Tipo de violencia', 'texto', 'TIPO DE VIOLENCIA'), $c('Orientación sexual', 'texto', 'ORIENTACIÓN SEXUAL')]];
$datasets[] = ['slug' => 'gen_convivencia_escolar', 'nombre' => 'Niñas y adolescentes víctimas de violencia en la convivencia escolar (ICBF)', 'hoja' => 'CONVIVENCIA EDUCATIVA', 'excel' => $xViolencia,
    'fuente' => 'Instituto Colombiano de Bienestar Familiar (ICBF) · Regional Boyacá', 'filtrar' => ['Sexo' => ['Mujer']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES2'), $c('Mes', 'texto', 'NOMBRE MES'), $c('Semestre', 'texto', 'SEMESTRE', ['valores' => $semestre]), $periodo,
        $c('Edad', 'numero', 'EDAD'), $c('Ciclo de vida', 'texto', 'Ciclo de vida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'No. Ciclo de vida'),
        $c('Sexo', 'texto', 'GENERO'), $c('Centro zonal', 'texto', 'CENTRO ZON AGRUPADO', ['valores' => $mun]),
    ]];
$datasets[] = ['slug' => 'gen_intentos_suicidio', 'nombre' => 'Intentos de suicidio de mujeres notificados al SIVIGILA', 'hoja' => 'Intento Suicidios', 'excel' => $xViolencia,
    'fuente' => $fSivigila, 'filtrar' => ['Sexo' => ['Femenino']],
    'columnas' => [
        $c('Año', 'anio', 'AÑO'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'NOMBRE MES'), $c('Semestre', 'texto', 'Período', ['valores' => $semestre]), $periodo,
        $c('Municipio', 'texto', 'MUNCIPIO DE OCURRENCIA', ['valores' => $mun]), $c('Código DANE', 'texto', 'cod mun'),
        $c('Edad', 'numero', 'Valor edad'), $c('Ciclo de vida', 'texto', 'Ciclo de vida', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'cod ciclo'),
        $c('Sexo', 'texto', 'SEXO'), $c('Discapacidad', 'texto', 'DISCAPACIDAD'),
        $c('Etnia', 'texto', 'ETNIA', ['valores' => ['Negro' => 'Negro, mulato o afrocolombiano']]),
    ]];
$datasets[] = ['slug' => 'gen_intentos_suicidio_orientacion', 'nombre' => 'Intentos de suicidio de mujeres según orientación sexual', 'hoja' => 'Intento Suicidios', 'excel' => $xViolencia,
    'fuente' => $fSivigila, 'filtrar' => ['Sexo' => ['Femenino']],
    'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Sexo', 'texto', 'SEXO'), $c('Orientación sexual', 'texto', 'IDENTIDAD DE GENERO')]];
$datasets[] = ['slug' => 'gen_victimas_conflicto', 'nombre' => 'Mujeres y personas OSIGD residentes en Boyacá víctimas del conflicto armado', 'hoja' => 'Vic Conflicto Armado', 'excel' => $xViolencia,
    'fuente' => 'Unidad para la Atención y Reparación Integral a las Víctimas (UARIV) · Seccional Boyacá',
    'filtrar' => ['Género' => ['Mujer', 'OSIGD']],
    'columnas' => [
        $c('Hecho victimizante', 'texto', 'H_V', ['valores' => ['DESAPARICI' => 'Desaparición forzada', 'DELITOS CONTRA' => 'Delitos contra la libertad y la integridad sexual',
            'SECUESTRO' => 'Secuestro', 'MINAS' => 'Minas antipersonal, munición sin explotar y artefactos explosivos']]),
        $c('Género', 'texto', 'GENERO', ['valores' => ['MUJER' => 'Mujer', 'HOMBRE' => 'Hombre', 'OSIGD' => 'OSIGD']]),
        $c('Municipio de residencia', 'texto', 'MUN', ['valores' => $mun]),
        $c('Departamento de ocurrencia', 'texto', 'DEP_OCU', ['valores' => ['NORTE DE SANTANDER' => 'Norte de Santander', 'SANTANDER' => 'Santander', 'BOYACA' => 'Boyacá',
            'ARAUCA' => 'Arauca', 'CAQUETA' => 'Caquetá', 'CASANARE' => 'Casanare', 'BOLIVAR' => 'Bolívar', 'CAUCA' => 'Cauca', 'AMAZONAS' => 'Amazonas', 'CESAR' => 'Cesar',
            'CHOCO' => 'Chocó', 'GUAVIARE' => 'Guaviare', 'HUILA' => 'Huila', 'NARI' => 'Nariño', 'TOLIMA' => 'Tolima', 'ANTIOQUIA' => 'Antioquia', 'META' => 'Meta',
            'VALLE' => 'Valle del Cauca', 'BOGOTA' => 'Bogotá D.C.', 'QUINDIO' => 'Quindío', 'CORDOBA' => 'Córdoba']]),
        $c('Municipio de ocurrencia', 'texto', 'MUN_OCU'),
        $c('Ciclo de vida', 'texto', 'CICLO DE VIDA OCURRIDO EVENTO', ['valores' => $ciclo]), $c('Orden ciclo', 'texto', 'COD CICLO VIDA'),
        $c('Año de ocurrencia', 'anio', 'AÑO_OCU'), $c('Mes de ocurrencia', 'texto', 'NOMBRE MES OCURRENCIA HECHO'),
        $c('Año de declaración', 'anio', 'AÑO DECLARACION'), $c('Mes de declaración', 'texto', 'NOMBRE MES DECLARACION'),
    ]];

// 7. Construcción de paz -----------------------------------------------------------
$datasets[] = ['slug' => 'gen_desmovilizadas', 'nombre' => 'Mujeres desmovilizadas que ingresaron al proceso de reintegración', 'hoja' => 'Desmovilizadas', 'excel' => $xGenero,
    'fuente' => $fArn,
    'columnas' => [
        $c('Grupo al que pertenecía', 'texto', 'Ex Grupo'),
        $c('Grupo de edad', 'texto', 'Grupo Etario'), $c('Municipio de residencia', 'texto', 'Municipio de residencia descripción', ['valores' => $mun]),
        $c('Nivel educativo', 'texto', 'Nivel Educativo'), $c('Ocupación', 'texto', 'OcupacionEconomica'),
        $c('Tiene cónyuge o compañero', 'texto', 'Posee Cónyuge o Compañero(a)?'), $c('Número de hijos', 'texto', 'N° de Hijos'),
        $c('Tipo de servicio social', 'texto', 'Tipo de ASS Vinculada', ['valores' => ['<No Aplica>' => 'No aplica']]),
    ]];
$datasets[] = ['slug' => 'gen_reincorporacion', 'nombre' => 'Mujeres en proceso de reincorporación', 'hoja' => 'Reincorporación', 'excel' => $xGenero,
    'fuente' => $fArn,
    'columnas' => [
        $c('Estado', 'texto', 'Estado_SIRR'), $c('Grupo de edad', 'texto', 'GrupoEtario'),
        $c('Municipio de residencia', 'texto', 'Municipio de Residencia Descr', ['valores' => $mun]), $c('Código DANE', 'texto', 'Municipio de Residencia DANE'),
        $c('Pertenencia étnica', 'texto', 'Etnico'), $c('Nivel educativo', 'texto', 'Nivel Educativo'),
    ]];

// ---------------------------------------------------------------- ayudas para páginas
$porCiclo = ['x' => 'Ciclo de vida', 'orden_col' => 'Orden ciclo'];
$conteo = fn (string $col, string $nombre = 'Casos') => [$M($col, 'conteo', $nombre)];
$casos = [$M('Casos', 'suma', 'Casos')];
$nota2026 = 'El año 2026 llega solo hasta junio: no es una caída, es un año incompleto.';
$fijo = fn (string $col, array $val) => ['col' => $col, 'val' => $val];

$categorias = [];

// 1. Contexto sociodemográfico ------------------------------------------------------
$pob = [$M('Mujeres', 'suma', 'Mujeres')];
$nv = [$M('Casos', 'suma', 'Nacidas vivas')];
$conteoCert = $conteo('Sexo', 'Certificados'); // «Año» viene vacío en 76 certificados sin fecha
$tiposDisc = ['Física', 'Intelectual', 'Psicosocial', 'Visual', 'Auditiva', 'Múltiple', 'Sordoceguera'];
$kpisDisc = [];
foreach ($tiposDisc as $t) {
    $kpisDisc[] = $V('kpi', "Incluyen discapacidad " . mb_strtolower($t), 'gen_certificados_discapacidad', ['medidas' => $conteoCert, 'fijos' => [$fijo($t, ['SI'])], 'formato' => $ent, 'ancho' => $t === 'Sordoceguera' ? 3 : 3, 'icono' => 'fa-wheelchair']);
}
$categorias[] = ['nombre' => 'Contexto sociodemográfico', 'slug' => 'contexto-sociodemografico', 'icono' => 'fa-people-group',
    'descripcion' => 'Cuántas mujeres viven en Boyacá, dónde y en qué etapa de la vida; niñas nacidas vivas y mujeres con certificado de discapacidad.',
    'paginas' => [
        ['titulo' => 'Proyección de población de mujeres', 'slug' => 'poblacion-mujeres',
            'descripcion' => 'Mujeres proyectadas por el DANE en los 123 municipios. Elija el año, la provincia o el municipio, el área y el ciclo de vida.',
            'nota_fuente' => 'DANE · serie municipal de población por área, sexo y edad 2020-2035 (proyecciones con base en el Censo 2018), descargada el 8 de abril de 2025. La gráfica por edad no responde al filtro de municipio.',
            'filtros' => [$F('Año', 'lista', false, '2026'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Área', 'botones'), $F('Ciclo de vida', 'botones')],
            'visuales' => [
                $V('kpi', 'Mujeres', 'gen_poblacion_mujeres', ['medidas' => $pob, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-venus']),
                $V('kpi', 'Mujeres en zona rural', 'gen_poblacion_mujeres', ['medidas' => $pob, 'fijos' => [$fijo('Área', ['Centros poblados y rural disperso'])], 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-tractor', 'subtitulo' => 'Centros poblados y rural disperso']),
                $V('kpi', 'Mujeres de 60 años o más', 'gen_poblacion_mujeres', ['medidas' => $pob, 'fijos' => [$fijo('Ciclo de vida', ['Vejez (60 años o más)'])], 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-person-cane']),
                $V('columnas', 'Mujeres por ciclo de vida', 'gen_poblacion_mujeres', $porCiclo + ['medidas' => $pob, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 8]),
                $V('dona', 'Mujeres por área', 'gen_poblacion_mujeres', ['x' => 'Área', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Mujeres por provincia', 'gen_poblacion_mujeres', ['x' => 'Provincia', 'medidas' => $pob, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más mujeres', 'gen_poblacion_mujeres', ['x' => 'Municipio', 'medidas' => $pob, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Mujeres por municipio', 'gen_poblacion_mujeres', ['x' => 'Código DANE', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('lineas', 'Proyección 2020 a 2035', 'gen_poblacion_mujeres', ['x' => 'Año', 'medidas' => $pob, 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'nota' => 'No depende del año elegido.']),
                $V('columnas', 'Mujeres por edad simple', 'gen_poblacion_mujeres_edad', ['x' => 'Edad', 'medidas' => $pob, 'formato' => $ent, 'ancho' => 12, 'nota' => '85 = 85 años o más.']),
            ]],
        ['titulo' => 'Niñas nacidas vivas', 'slug' => 'nacidas-vivas',
            'descripcion' => 'Nacimientos de niñas de madres residentes en Boyacá, por año, provincia y municipio de residencia.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá con base en estadísticas vitales del DANE, enero de 2020 a junio de 2026. ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Niñas nacidas vivas', 'gen_materno_infantil', ['medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-baby']),
                $V('kpi', 'Municipios de residencia', 'gen_materno_infantil', ['medidas' => [$M('Municipio', 'distintos')], 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-map-location-dot']),
                $V('columnas', 'Nacidas vivas por año', 'gen_materno_infantil', ['x' => 'Año', 'medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Nacidas vivas por año y mes', 'gen_materno_infantil', ['x' => 'Periodo', 'medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Provincia de residencia', 'gen_materno_infantil', ['x' => 'Provincia', 'medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'nota' => 'Suma de nacimientos de cada provincia.']),
                $V('barras', 'Municipios de residencia con más nacimientos', 'gen_materno_infantil', ['x' => 'Municipio', 'medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Nacidas vivas por municipio de residencia', 'gen_materno_infantil', ['x' => 'Código DANE', 'medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'ancho' => 8, 'alto' => 'l']),
                $V('dona', 'Pertenencia étnica', 'gen_materno_infantil', ['x' => 'Etnia', 'medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
            ]],
        ['titulo' => 'Mujeres con certificado de discapacidad', 'slug' => 'certificados-discapacidad',
            'descripcion' => 'Certificados de discapacidad expedidos por la Secretaría de Salud a mujeres del departamento. Un certificado puede incluir varios tipos de discapacidad.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá, 2021 a 2025 (libro de la línea de discapacidad del Observatorio Social). Los 76 certificados sin fecha (sin certificado expedido) no aparecen en las gráficas por año y mes, pero sí en los totales. Variantes de escritura del tipo («Física -Psicosocial») unificadas.',
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Municipio', 'lista'), $F('Tipo de discapacidad', 'lista'), $F('Ciclo de vida', 'lista')],
            'visuales' => array_merge([
                $V('kpi', 'Certificados expedidos a mujeres', 'gen_certificados_discapacidad', ['medidas' => $conteoCert, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-id-card']),
                $V('kpi', 'Vigentes', 'gen_certificados_discapacidad', ['medidas' => $conteoCert, 'fijos' => [$fijo('Estado del certificado', ['Definitivo - Con Certificado - Vigente'])], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-circle-check']),
            ], array_slice($kpisDisc, 0, 4), array_slice($kpisDisc, 4), [
                $V('texto', 'Cómo leer los tipos', 'gen_certificados_discapacidad', ['ancho' => 3, 'texto' => "Cada tarjeta cuenta los certificados que incluyen ese tipo de discapacidad.\n\nLas tarjetas no se suman: un certificado con discapacidad múltiple aparece en varias."]),
                $V('barras', 'Combinación de tipos de discapacidad', 'gen_certificados_discapacidad', ['x' => 'Tipo de discapacidad', 'medidas' => $conteoCert, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 7, 'alto' => 'xl']),
                $V('columnas', 'Curso de vida', 'gen_certificados_discapacidad', $porCiclo + ['medidas' => $conteoCert, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 5]),
                $V('dona', 'Estado del certificado', 'gen_certificados_discapacidad', ['x' => 'Estado del certificado', 'medidas' => $conteoCert, 'formato' => $ent, 'ancho' => 5]),
                $V('columnas', 'Certificados por año', 'gen_certificados_discapacidad', ['x' => 'Año', 'medidas' => $conteoCert, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('mapa', 'Certificados por municipio de residencia', 'gen_certificados_discapacidad', ['x' => 'Código DANE', 'medidas' => $conteoCert, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ])],
    ]];

// 2. Participación y liderazgo -------------------------------------------------------
$notaNombres = 'Por la política de datos personales del observatorio no se publican nombres de personas: el tablero muestra conteos por municipio y provincia.';
$categorias[] = ['nombre' => 'Participación y liderazgo', 'slug' => 'participacion-liderazgo', 'icono' => 'fa-landmark',
    'descripcion' => 'Mujeres en alcaldías, concejos, juntas de acción comunal, consejos de juventud y de planeación, y proyectos productivos de mujeres rurales.',
    'paginas' => [
        ['titulo' => 'Alcaldesas y concejalas', 'slug' => 'alcaldesas-concejalas',
            'descripcion' => 'Municipios gobernados por una mujer y concejalas elegidas para el periodo 2024-2027.',
            'nota_fuente' => 'Gobernación de Boyacá · Oficina de Regiones (información recibida el 22 de agosto de 2025, actualizada el 27 de abril de 2026). Los porcentajes del departamento usan 123 municipios y 1.089 curules de concejo; no cambian con los filtros. ' . $notaNombres,
            'filtros' => [$F('Provincia', 'botones'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Alcaldesas', 'gen_alcaldesas', ['medidas' => [$M('Alcaldesas', 'suma', 'Alcaldesas')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-landmark-flag']),
                $V('kpi', 'Municipios con alcaldesa', 'gen_alcaldesas', ['medidas' => [$M('Alcaldesas', 'suma', 'Porcentaje', ['factor' => 100 / 123])], 'ignorar' => ['Provincia', 'Municipio'], 'formato' => $pct2, 'ancho' => 3, 'icono' => 'fa-percent', 'subtitulo' => 'De los 123 municipios de Boyacá']),
                $V('kpi', 'Concejalas', 'gen_concejalas', ['medidas' => [$M('Concejalas', 'suma', 'Concejalas')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-people-roof']),
                $V('kpi', 'Curules de concejo ocupadas por mujeres', 'gen_concejalas', ['medidas' => [$M('Concejalas', 'suma', 'Porcentaje', ['factor' => 100 / 1089])], 'ignorar' => ['Provincia', 'Municipio'], 'formato' => $pct, 'ancho' => 3, 'icono' => 'fa-percent', 'subtitulo' => 'De 1.089 curules en el departamento']),
                $V('kpi', 'Municipios con al menos una concejala', 'gen_concejalas', ['medidas' => [$M('Municipio', 'distintos', 'Municipios')], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-map-location-dot']),
                $V('kpi', 'Municipios con concejala (porcentaje)', 'gen_concejalas', ['medidas' => [$M('Municipio', 'distintos', 'Porcentaje', ['factor' => 100 / 123])], 'ignorar' => ['Provincia', 'Municipio'], 'formato' => $pct, 'ancho' => 6, 'icono' => 'fa-percent', 'subtitulo' => 'De los 123 municipios de Boyacá']),
                $V('mapa', 'Municipios con alcaldesa', 'gen_alcaldesas', ['x' => 'Municipio', 'medidas' => [$M('Alcaldesas', 'suma', 'Alcaldesas')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Concejalas por municipio', 'gen_concejalas', ['x' => 'Municipio', 'medidas' => [$M('Concejalas', 'suma', 'Concejalas')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Municipios con alcaldesa', 'gen_alcaldesas', ['columnas' => ['Provincia', 'Municipio'], 'ancho' => 4]),
                $V('barras', 'Alcaldesas por provincia: porcentaje de municipios', 'gen_alcaldesas', ['x' => 'Provincia', 'medidas' => [$M('Proporción en la provincia', 'max', 'Porcentaje', ['factor' => 100])], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 4]),
                $V('barras', 'Concejalas por provincia', 'gen_concejalas', ['x' => 'Provincia', 'medidas' => [$M('Concejalas', 'suma', 'Concejalas')], 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Municipios según el número de concejalas', 'gen_concejalas', ['x' => 'Número de concejalas', 'medidas' => $conteo('Municipio', 'Municipios'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Municipios con más concejalas', 'gen_concejalas', ['x' => 'Municipio', 'medidas' => [$M('Concejalas', 'suma', 'Concejalas')], 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Juntas de acción comunal', 'slug' => 'juntas-accion-comunal',
            'descripcion' => 'Mujeres que ocupan dignidades en las juntas de acción comunal, por provincia, municipio y cargo.',
            'nota_fuente' => 'Gobernación de Boyacá · Secretaría de Gobierno (recibida el 6 de agosto de 2025). El Excel solo trae el número de mujeres por cargo: sin el total de dignatarios no se puede calcular el porcentaje de participación.',
            'filtros' => [$F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Cargo', 'lista')],
            'visuales' => [
                $V('kpi', 'Mujeres dignatarias', 'gen_juntas_accion_comunal', ['medidas' => [$M('Mujeres', 'suma', 'Mujeres')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-people-group']),
                $V('kpi', 'Presidentas de junta', 'gen_juntas_accion_comunal', ['medidas' => [$M('Mujeres', 'suma', 'Mujeres')], 'fijos' => [$fijo('Cargo', ['Presidente'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-user-tie']),
                $V('kpi', 'Municipios con información', 'gen_juntas_accion_comunal', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('barras', 'Mujeres por cargo', 'gen_juntas_accion_comunal', ['x' => 'Cargo', 'medidas' => [$M('Mujeres', 'suma', 'Mujeres')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'xl']),
                $V('barras', 'Mujeres por provincia', 'gen_juntas_accion_comunal', ['x' => 'Provincia', 'medidas' => [$M('Mujeres', 'suma', 'Mujeres')], 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('mapa', 'Mujeres dignatarias por municipio', 'gen_juntas_accion_comunal', ['x' => 'Código DANE', 'medidas' => [$M('Mujeres', 'suma', 'Mujeres')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más mujeres dignatarias', 'gen_juntas_accion_comunal', ['x' => 'Municipio', 'medidas' => [$M('Mujeres', 'suma', 'Mujeres')], 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Consejos de juventud y de planeación', 'slug' => 'consejos-juventud-planeacion',
            'descripcion' => 'Mujeres en los consejos municipales de juventud y municipios con una referente mujer en su Consejo Territorial de Planeación.',
            'nota_fuente' => 'Consejos de juventud: Secretaría de Gobierno, toma de datos del 13 de marzo de 2026 (479 curules). Consejos territoriales de planeación: periodo 2025. ' . $notaNombres,
            'filtros' => [$F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Consejeras de juventud', 'gen_consejos_juventud', ['medidas' => $conteo('Género', 'Consejeras'), 'fijos' => [$fijo('Género', ['Femenino'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-venus']),
                $V('kpi', 'Curules en los consejos de juventud', 'gen_consejos_juventud', ['medidas' => $conteo('Género', 'Curules'), 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-chair']),
                $V('kpi', 'Municipios con consejeras', 'gen_consejos_juventud', ['medidas' => [$M('Municipio', 'distintos', 'Municipios')], 'fijos' => [$fijo('Género', ['Femenino'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-map-location-dot']),
                $V('kpi', 'Municipios con referente mujer en el CTP', 'gen_consejos_planeacion', ['medidas' => $conteo('Municipio', 'Municipios'), 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-clipboard-list']),
                $V('dona', 'Consejos de juventud: curules por género', 'gen_consejos_juventud', ['x' => 'Género', 'medidas' => $conteo('Género', 'Integrantes'), 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Consejeras: se identifica como', 'gen_consejos_juventud', ['x' => 'Se identifica como', 'medidas' => $conteo('Género', 'Consejeras'), 'fijos' => [$fijo('Género', ['Femenino'])], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Consejeras: grupo poblacional', 'gen_consejos_juventud', ['x' => 'Grupo poblacional', 'medidas' => $conteo('Género', 'Consejeras'), 'fijos' => [$fijo('Género', ['Femenino'])], 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Consejeras: edad', 'gen_consejos_juventud', ['x' => 'Edad', 'medidas' => $conteo('Género', 'Consejeras'), 'fijos' => [$fijo('Género', ['Femenino'])], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Consejos de juventud por provincia y género', 'gen_consejos_juventud', ['x' => 'Provincia', 'serie' => 'Género', 'medidas' => $conteo('Género', 'Integrantes'), 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Consejeras de juventud por municipio', 'gen_consejos_juventud', ['x' => 'Municipio', 'medidas' => $conteo('Género', 'Consejeras'), 'fijos' => [$fijo('Género', ['Femenino'])], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Municipios con referente mujer en el Consejo Territorial de Planeación', 'gen_consejos_planeacion', ['x' => 'Municipio', 'medidas' => $conteo('Municipio', 'Referentes'), 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Referentes en los consejos de planeación por provincia', 'gen_consejos_planeacion', ['x' => 'Provincia', 'medidas' => $conteo('Municipio', 'Municipios'), 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Proyectos «Mujer Visionaria»', 'slug' => 'mujer-visionaria',
            'descripcion' => 'Proyectos productivos de mujeres y organizaciones de mujeres rurales presentados a la convocatoria «Mujer Visionaria» de la Secretaría de Agricultura.',
            'nota_fuente' => 'Gobernación de Boyacá · Secretaría de Agricultura (recibida el 26 de agosto de 2025, actualizada el 27 de abril de 2026). Valor total presentado a la convocatoria. No se publican los nombres ni los teléfonos de las proponentes.',
            'filtros' => [$F('Año', 'botones'), $F('Estado del proyecto', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Valor de los proyectos', 'gen_mujer_visionaria', ['medidas' => [$M('Valor del proyecto', 'suma', 'Valor')], 'formato' => $pesos, 'ancho' => 4, 'icono' => 'fa-sack-dollar']),
                $V('kpi', 'Proyectos', 'gen_mujer_visionaria', ['medidas' => $conteo('Año', 'Proyectos'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-seedling']),
                $V('kpi', 'Municipios', 'gen_mujer_visionaria', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('columnas', 'Valor por año de la convocatoria', 'gen_mujer_visionaria', ['x' => 'Año', 'serie' => 'Estado del proyecto', 'apilar' => true, 'medidas' => [$M('Valor del proyecto', 'suma', 'Valor')], 'formato' => ['dec' => 0, 'pre' => '$', 'compacto' => true], 'ancho' => 6]),
                $V('mapa', 'Valor por municipio', 'gen_mujer_visionaria', ['x' => 'Municipio', 'medidas' => [$M('Valor del proyecto', 'suma', 'Valor')], 'formato' => $pesos, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Proyectos', 'gen_mujer_visionaria', ['columnas' => ['Año', 'Municipio', 'Estado del proyecto', 'Objetivo del proyecto', 'Valor del proyecto'], 'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

// 3. Educación ---------------------------------------------------------------------
$mat = [$M('Matriculadas', 'suma', 'Matriculadas')];
$porNivel = ['x' => 'Nivel', 'orden_col' => 'Orden nivel'];
$rep = [$M('Tasa de repitencia', 'promedio', 'Repitencia', ['factor' => 100])];
$cob = [$M('Tasa de cobertura', 'promedio', 'Cobertura', ['factor' => 100])];
$notaPromedio = 'El Excel trae la tasa de cada municipio y nivel, no el número de estudiantes: las cifras de Boyacá son el promedio simple de las tasas municipales no una tasa ponderada por matrícula.';
$categorias[] = ['nombre' => 'Educación', 'slug' => 'educacion', 'icono' => 'fa-graduation-cap',
    'descripcion' => 'Mujeres matriculadas en educación preescolar, básica, media y de adultos; repitencia y cobertura bruta y neta.',
    'paginas' => [
        ['titulo' => 'Matrícula de mujeres', 'slug' => 'matricula',
            'descripcion' => 'Mujeres matriculadas por nivel, municipio y provincia. Por defecto se muestra el último año: la matrícula es un número de estudiantes en un año y no se suma entre años.',
            'nota_fuente' => 'Secretaría de Educación de Boyacá y secretarías de educación de Tunja, Duitama y Sogamoso, 2020 a 2025.',
            'filtros' => [$F('Año', 'botones', true, 'ultimo'), $F('Nivel', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Mujeres matriculadas', 'gen_matricula', ['medidas' => $mat, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-user-graduate']),
                $V('kpi', 'En educación básica primaria', 'gen_matricula', ['medidas' => $mat, 'fijos' => [$fijo('Nivel', ['Primaria'])], 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-child']),
                $V('kpi', 'En educación media', 'gen_matricula', ['medidas' => $mat, 'fijos' => [$fijo('Nivel', ['Media'])], 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-school']),
                $V('columnas', 'Matriculadas por nivel', 'gen_matricula', $porNivel + ['medidas' => $mat, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Matrícula por año y nivel', 'gen_matricula', ['x' => 'Año', 'serie' => 'Nivel', 'medidas' => $mat, 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 6, 'nota' => 'No depende del año elegido.']),
                $V('mapa', 'Matriculadas por municipio', 'gen_matricula', ['x' => 'Código DANE', 'medidas' => $mat, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más matriculadas', 'gen_matricula', ['x' => 'Municipio', 'medidas' => $mat, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Matriculadas por provincia', 'gen_matricula', ['x' => 'Provincia', 'medidas' => $mat, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Repitencia y cobertura', 'slug' => 'repitencia-cobertura',
            'descripcion' => 'Tasa de repitencia y tasa de cobertura (bruta o neta) de las mujeres por nivel educativo y municipio. Elija el tipo de cobertura: bruta y neta miden cosas distintas y no se promedian.',
            'nota_fuente' => 'Secretaría de Educación de Boyacá y secretarías de Tunja, Duitama y Sogamoso, 2020 a 2025. ' . $notaPromedio . ' La cobertura bruta puede superar el 100 % (estudiantes de otras edades o de otros municipios).',
            'filtros' => [$F('Tipo de cobertura', 'botones', false, 'Bruta'), $F('Año', 'botones', true, 'ultimo'), $F('Nivel', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Tasa de repitencia (promedio municipal)', 'gen_repitencia', ['medidas' => $rep, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $pct2, 'ancho' => 6, 'icono' => 'fa-rotate-left']),
                $V('kpi', 'Tasa de cobertura (promedio municipal)', 'gen_cobertura_educativa', ['medidas' => $cob, 'comparar' => 'Año', 'mejor' => 'mayor', 'formato' => $pct2, 'ancho' => 6, 'icono' => 'fa-school-circle-check', 'subtitulo' => 'Según el tipo de cobertura elegido']),
                $V('columnas', 'Repitencia por nivel', 'gen_repitencia', $porNivel + ['medidas' => $rep, 'formato' => $pct2, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Cobertura por nivel', 'gen_cobertura_educativa', $porNivel + ['medidas' => $cob, 'formato' => $pct2, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Repitencia por año y nivel', 'gen_repitencia', ['x' => 'Año', 'serie' => 'Nivel', 'medidas' => $rep, 'ignorar' => ['Año'], 'formato' => $pct2, 'ancho' => 6]),
                $V('lineas', 'Cobertura bruta y neta por año', 'gen_cobertura_educativa', ['x' => 'Año', 'serie' => 'Tipo de cobertura', 'medidas' => $cob, 'ignorar' => ['Año', 'Tipo de cobertura'], 'formato' => $pct2, 'ancho' => 6]),
                $V('barras', 'Municipios con mayor repitencia', 'gen_repitencia', ['x' => 'Municipio', 'medidas' => $rep, 'orden' => 'desc', 'top' => 20, 'formato' => $pct2, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con mayor cobertura', 'gen_cobertura_educativa', ['x' => 'Municipio', 'medidas' => $cob, 'orden' => 'desc', 'top' => 20, 'formato' => $pct2, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Repitencia por municipio', 'gen_repitencia', ['x' => 'Código DANE', 'medidas' => $rep, 'formato' => $pct2, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Cobertura por municipio', 'gen_cobertura_educativa', ['x' => 'Código DANE', 'medidas' => $cob, 'formato' => $pct2, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// 4. Salud sexual y reproductiva ----------------------------------------------------
$fSaludFiltros = [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')];
$madres1014 = [$M('Casos', 'suma', 'Niñas embarazadas o madres')];
$f1014 = [$fijo('Tipo', ['Niñas de 10 a 14 años embarazadas o madres'])];
$fBajo = [$fijo('Tipo', ['Bajo peso al nacer'])];
$categorias[] = ['nombre' => 'Salud sexual y reproductiva', 'slug' => 'salud-sexual-reproductiva', 'icono' => 'fa-heart-pulse',
    'descripcion' => 'Embarazo en niñas y adolescentes, bajo peso al nacer, mortalidad perinatal y neonatal, y mortalidad de mujeres por VIH y por enfermedades respiratorias crónicas.',
    'paginas' => [
        ['titulo' => 'Embarazo en niñas y adolescentes', 'slug' => 'embarazo-adolescente',
            'descripcion' => 'Niñas de 10 a 14 años embarazadas o madres y nacimientos de madres de 15 a 19 años, por municipio de residencia de la madre.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá con base en estadísticas vitales del DANE y SIVIGILA, enero de 2020 a junio de 2026. El Excel trae casos (nacimientos), no la tasa específica de fecundidad por cada mil mujeres. ' . $nota2026,
            'filtros' => $fSaludFiltros,
            'visuales' => [
                $V('kpi', 'Niñas de 10 a 14 años embarazadas o madres', 'gen_materno_infantil', ['medidas' => $madres1014, 'fijos' => $f1014, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-child-dress']),
                $V('kpi', 'Nacimientos de madres de 15 a 19 años', 'gen_fecundidad_15_19', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-baby-carriage']),
                $V('columnas', '10 a 14 años: casos por año', 'gen_materno_infantil', ['x' => 'Año', 'medidas' => $madres1014, 'fijos' => $f1014, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', '15 a 19 años: nacimientos por año', 'gen_fecundidad_15_19', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', '10 a 14 años: edad de la madre', 'gen_materno_infantil', ['x' => 'Edad de la madre', 'medidas' => $madres1014, 'fijos' => $f1014, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', '15 a 19 años: edad de la madre', 'gen_fecundidad_15_19', ['x' => 'Edad de la madre', 'orden_col' => 'Orden edad', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', '10 a 14 años: municipios de residencia', 'gen_materno_infantil', ['x' => 'Municipio', 'medidas' => $madres1014, 'fijos' => $f1014, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', '15 a 19 años: municipios de residencia', 'gen_fecundidad_15_19', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', '10 a 14 años: provincia', 'gen_materno_infantil', ['x' => 'Provincia', 'medidas' => $madres1014, 'fijos' => $f1014, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', '15 a 19 años: provincia', 'gen_fecundidad_15_19', ['x' => 'Provincia', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', '10 a 14 años por municipio', 'gen_materno_infantil', ['x' => 'Código DANE', 'medidas' => $madres1014, 'fijos' => $f1014, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', '15 a 19 años por municipio', 'gen_fecundidad_15_19', ['x' => 'Código DANE', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', '10 a 14 años: pertenencia étnica', 'gen_materno_infantil', ['x' => 'Etnia', 'medidas' => $madres1014, 'fijos' => $f1014, 'formato' => $ent, 'ancho' => 6]),
                $V('dona', '15 a 19 años: pertenencia étnica', 'gen_fecundidad_15_19', ['x' => 'Etnia', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Bajo peso al nacer', 'slug' => 'bajo-peso-al-nacer',
            'descripcion' => 'Niñas nacidas con menos de 2.500 gramos, por municipio y provincia de residencia de la madre.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá con base en estadísticas vitales del DANE y SIVIGILA, enero de 2020 a junio de 2026. El Excel trae casos, no el porcentaje sobre los nacimientos; la tarjeta de nacidas vivas sirve de referencia. ' . $nota2026,
            'filtros' => $fSaludFiltros,
            'visuales' => [
                $V('kpi', 'Niñas con bajo peso al nacer', 'gen_materno_infantil', ['medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-weight-scale']),
                $V('kpi', 'Niñas nacidas vivas (referencia)', 'gen_materno_infantil', ['medidas' => $nv, 'fijos' => [$fijo('Tipo', ['Nacidas vivas'])], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-baby']),
                $V('lineas', 'Casos por año y mes', 'gen_materno_infantil', ['x' => 'Periodo', 'medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'formato' => $ent, 'ancho' => 8]),
                $V('columnas', 'Casos por año', 'gen_materno_infantil', ['x' => 'Año', 'medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('barras', 'Provincia de residencia', 'gen_materno_infantil', ['x' => 'Provincia', 'medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más casos', 'gen_materno_infantil', ['x' => 'Municipio', 'medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Casos por municipio de residencia', 'gen_materno_infantil', ['x' => 'Código DANE', 'medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'formato' => $ent, 'ancho' => 8, 'alto' => 'l']),
                $V('dona', 'Pertenencia étnica', 'gen_materno_infantil', ['x' => 'Etnia', 'medidas' => [$M('Casos', 'suma', 'Casos')], 'fijos' => $fBajo, 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
            ]],
        ['titulo' => 'Mortalidad perinatal y neonatal tardía', 'slug' => 'mortalidad-perinatal-neonatal',
            'descripcion' => 'Muertes perinatales (desde la semana 22 de gestación hasta 7 días después del nacimiento) y neonatales tardías (7 a 28 días). Elija el tipo: son momentos distintos.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá · SIVIGILA, enero de 2020 a junio de 2026. El registro no trae el sexo del bebé: estas cifras no son solo de niñas. Las muertes perinatales no tienen edad neonatal y las neonatales no tienen semanas de gestación. ' . $nota2026,
            'filtros' => [$F('Tipo de mortalidad', 'botones'), $F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Provincia', 'lista'), $F('Municipio de residencia', 'lista')],
            'visuales' => [
                $V('kpi', 'Muertes perinatales y neonatales', 'gen_mortalidad_perinatal', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-ribbon']),
                $V('kpi', 'Perinatales', 'gen_mortalidad_perinatal', ['medidas' => $casos, 'fijos' => [$fijo('Tipo de mortalidad', ['Perinatal'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-person-pregnant']),
                $V('kpi', 'Neonatales tardías', 'gen_mortalidad_perinatal', ['medidas' => $casos, 'fijos' => [$fijo('Tipo de mortalidad', ['Neonatal tardía'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-baby']),
                $V('columnas', 'Casos por año y tipo', 'gen_mortalidad_perinatal', ['x' => 'Año', 'serie' => 'Tipo de mortalidad', 'apilar' => true, 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Provincia de residencia', 'gen_mortalidad_perinatal', ['x' => 'Provincia', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Municipio de residencia', 'gen_mortalidad_perinatal', ['x' => 'Municipio de residencia', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipio de ocurrencia', 'gen_mortalidad_perinatal', ['x' => 'Municipio de ocurrencia', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'nota' => 'Donde ocurrió la muerte (incluye Bogotá y Yopal).']),
                $V('columnas', 'Semanas de gestación (perinatales)', 'gen_mortalidad_perinatal', ['x' => 'Semanas de gestación', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Edad al morir en días (neonatales)', 'gen_mortalidad_perinatal', ['x' => 'Edad neonatal (días)', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('mapa', 'Casos por municipio de residencia', 'gen_mortalidad_perinatal', ['x' => 'Código DANE', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 8, 'alto' => 'l']),
                $V('dona', 'Pertenencia étnica', 'gen_mortalidad_perinatal', ['x' => 'Etnia', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
            ]],
        ['titulo' => 'Mortalidad por VIH y por enfermedades respiratorias crónicas', 'slug' => 'mortalidad-mujeres',
            'descripcion' => 'Muertes de mujeres por VIH/sida y muertes prematuras (30 a 70 años) por enfermedades crónicas de las vías respiratorias inferiores.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá con base en estadísticas vitales del DANE. VIH: enero de 2020 a junio de 2026. Enfermedades respiratorias: 2020 a 2025. El Excel trae casos, no tasas. ' . $nota2026,
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Muertes de mujeres por VIH/sida', 'gen_mortalidad_vih', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-ribbon']),
                $V('kpi', 'Muertes prematuras por enfermedad respiratoria crónica', 'gen_mortalidad_respiratoria', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-lungs']),
                $V('columnas', 'VIH: muertes por año', 'gen_mortalidad_vih', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Respiratorias: muertes por año', 'gen_mortalidad_respiratoria', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'VIH: grupo de edad', 'gen_mortalidad_vih', ['x' => 'Grupo de edad', 'orden_col' => 'Orden edad', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Respiratorias: grupo de edad', 'gen_mortalidad_respiratoria', ['x' => 'Grupo de edad', 'orden_col' => 'Orden edad', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'VIH: municipio de residencia', 'gen_mortalidad_vih', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Respiratorias: municipio de residencia', 'gen_mortalidad_respiratoria', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'VIH por municipio', 'gen_mortalidad_vih', ['x' => 'Código DANE', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Respiratorias por municipio', 'gen_mortalidad_respiratoria', ['x' => 'Código DANE', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// 5. Empoderamiento económico ---------------------------------------------------
$inc = [$M('Incidencia (%)', 'suma', 'Incidencia')];
$kpiDepto = fn (string $ds, string $terr, string $nota) => $V('kpi', $terr, $ds, ['medidas' => $inc, 'fijos' => [['col' => 'Departamento', 'val' => [$terr]]], 'ignorar' => ['Departamento'],
    'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $pct, 'ancho' => 6, 'icono' => $terr === 'Boyacá' ? 'fa-location-dot' : 'fa-flag', 'subtitulo' => $nota]);
$categorias[] = ['nombre' => 'Empoderamiento económico', 'slug' => 'empoderamiento-economico', 'icono' => 'fa-coins',
    'descripcion' => 'Pobreza monetaria y multidimensional de las mujeres en Boyacá y los departamentos vecinos.',
    'paginas' => [
        ['titulo' => 'Pobreza monetaria', 'slug' => 'pobreza-monetaria',
            'descripcion' => 'Porcentaje de mujeres en pobreza monetaria o en pobreza monetaria extrema. Elija la medida: la pobreza extrema es parte de la pobreza y no se suman.',
            'nota_fuente' => 'DANE · pobreza monetaria según sexo de la persona, 2021 a 2024 (actualizado el 6 de abril de 2026). La pobreza extrema es parte de la pobreza monetaria: las dos incidencias no se suman.',
            'filtros' => [$F('Medida', 'botones', false, 'Pobreza monetaria'), $F('Año', 'botones', true, 'ultimo'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiDepto('gen_pobreza_monetaria', 'Boyacá', 'Mujeres en la medida elegida'),
                $kpiDepto('gen_pobreza_monetaria', 'Cundinamarca', 'Mujeres en la medida elegida'),
                $V('lineas', 'Evolución por departamento', 'gen_pobreza_monetaria', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => $inc, 'ignorar' => ['Año'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el año elegido', 'gen_pobreza_monetaria', ['x' => 'Departamento', 'medidas' => $inc, 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'etiquetas' => true, 'ancho' => 4, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Boyacá: pobreza y pobreza extrema', 'gen_pobreza_monetaria', ['x' => 'Año', 'serie' => 'Medida', 'medidas' => $inc, 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Medida', 'Año', 'Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6, 'nota' => 'Series separadas: la extrema está contenida en la total.']),
                $V('matriz', 'Tabla de valores', 'gen_pobreza_monetaria', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => $inc, 'ignorar' => ['Año'], 'formato' => $pct, 'ancho' => 6]),
            ]],
        ['titulo' => 'Pobreza multidimensional', 'slug' => 'pobreza-multidimensional',
            'descripcion' => 'Porcentaje de mujeres en pobreza multidimensional y de hogares con jefatura femenina en esa condición. Elija la medición: son dos poblaciones distintas.',
            'nota_fuente' => 'DANE · pobreza multidimensional según sexo de la persona y del jefe de hogar, 2018 a 2024. 2020 y 2021 tienen cambios metodológicos señalados por el DANE. Las dos mediciones no se suman.',
            'filtros' => [$F('Medición', 'botones', false, 'Mujeres (sexo de la persona)'), $F('Año', 'botones', true, 'ultimo'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiDepto('gen_pobreza_multidimensional', 'Boyacá', 'Según la medición elegida'),
                $kpiDepto('gen_pobreza_multidimensional', 'Cundinamarca', 'Según la medición elegida'),
                $V('lineas', 'Evolución por departamento', 'gen_pobreza_multidimensional', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => $inc, 'ignorar' => ['Año'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el año elegido', 'gen_pobreza_multidimensional', ['x' => 'Departamento', 'medidas' => $inc, 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'etiquetas' => true, 'ancho' => 4, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Boyacá: mujeres y hogares con jefatura femenina', 'gen_pobreza_multidimensional', ['x' => 'Año', 'serie' => 'Medición', 'medidas' => $inc, 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Medición', 'Año', 'Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('matriz', 'Tabla de valores', 'gen_pobreza_multidimensional', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => $inc, 'ignorar' => ['Año'], 'formato' => $pct, 'ancho' => 6]),
            ]],
    ]];

// 6. Vida libre de violencias -------------------------------------------------------
$cM = $conteo('Manera de muerte', 'Muertes');
$cML = $conteo('Tipo de violencia', 'Casos');
$cA = $conteo('Año', 'Atenciones');
$cI = $conteo('Año', 'Intentos');
$cE = $conteo('Año', 'Casos');
$cF = $conteo('Año', 'Feminicidios');
$cV = $conteo('Hecho victimizante', 'Víctimas');
$filtrosTiempo = [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista')];
$categorias[] = ['nombre' => 'Vida libre de violencias', 'slug' => 'vida-libre-violencias', 'icono' => 'fa-hand',
    'descripcion' => 'Muertes violentas y feminicidios, violencia no letal contra mujeres según Medicina Legal, el sistema de salud y el ICBF, intentos de suicidio y víctimas del conflicto armado.',
    'paginas' => [
        ['titulo' => 'Resumen por fuente', 'slug' => 'resumen-violencias',
            'descripcion' => 'Cada tarjeta es una fuente distinta y no se suman entre sí: una misma mujer puede quedar registrada en Medicina Legal, en el sistema de salud y en el ICBF.',
            'nota_fuente' => 'Medicina Legal, Fiscalía, Secretaría de Salud de Boyacá (SIVIGILA), ICBF y Unidad para las Víctimas; enero de 2020 a junio de 2026. Solo víctimas mujeres (y personas OSIGD en el conflicto armado). ' . $nota2026,
            'filtros' => [$F('Año', 'botones')],
            'visuales' => [
                $V('kpi', 'Muertes violentas · Medicina Legal', 'gen_muertes_violentas', ['medidas' => $cM, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-cross', 'subtitulo' => 'Necropsias; incluye homicidios']),
                $V('kpi', 'Feminicidios · Fiscalía', 'gen_feminicidios', ['medidas' => $cF, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-scale-balanced', 'subtitulo' => 'Parte de los homicidios de Medicina Legal']),
                $V('kpi', 'Violencia no letal · Medicina Legal', 'gen_violencias_medicina_legal', ['medidas' => $cML, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-doctor', 'subtitulo' => 'Valoraciones médico-legales']),
                $V('kpi', 'Atenciones por violencia · SIVIGILA', 'gen_atenciones_violencia', ['medidas' => $cA, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hospital', 'subtitulo' => 'Atenciones en servicios de salud']),
                $V('kpi', 'Convivencia escolar · ICBF', 'gen_convivencia_escolar', ['medidas' => $cE, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-school']),
                $V('kpi', 'Intentos de suicidio · SIVIGILA', 'gen_intentos_suicidio', ['medidas' => $cI, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand-holding-heart']),
                $V('kpi', 'Víctimas del conflicto armado', 'gen_victimas_conflicto', ['medidas' => $cV, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-dove', 'subtitulo' => 'Por año de declaración ante la UARIV']),
                $V('columnas', 'Muertes violentas por año y manera de muerte', 'gen_muertes_violentas', ['x' => 'Año', 'serie' => 'Manera de muerte', 'apilar' => true, 'medidas' => $cM, 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Violencia no letal por año (Medicina Legal)', 'gen_violencias_medicina_legal', ['x' => 'Año', 'serie' => 'Tipo de violencia', 'apilar' => true, 'medidas' => $cML, 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Atenciones por violencia por año (SIVIGILA)', 'gen_atenciones_violencia', ['x' => 'Año', 'medidas' => $cA, 'ignorar' => ['Año'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Intentos de suicidio por año (SIVIGILA)', 'gen_intentos_suicidio', ['x' => 'Año', 'medidas' => $cI, 'ignorar' => ['Año'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
            ]],
        ['titulo' => 'Muertes violentas de mujeres', 'slug' => 'muertes-violentas',
            'descripcion' => 'Homicidios, suicidios, accidentes de transporte, muertes accidentales, indeterminadas y sin determinar de mujeres con necropsia de Medicina Legal. Elija la manera de muerte para ver su detalle.',
            'nota_fuente' => 'Medicina Legal Seccional Boyacá (2020 a 2024) y descarga del observatorio de Medicina Legal (2025 a junio de 2026). Año = año de radicado. Los feminicidios están dentro de los homicidios: se ven por separado en la página de feminicidios (fuente Fiscalía). Medicina Legal no reporta la edad exacta desde 2025: use el rango de edad o el ciclo de vida. ' . $nota2026,
            'filtros' => array_merge([$F('Manera de muerte', 'botones')], $filtrosTiempo, [$F('Ciclo de vida', 'lista'), $F('Municipio del hecho', 'lista')]),
            'visuales' => [
                $V('kpi', 'Muertes violentas de mujeres', 'gen_muertes_violentas', ['medidas' => $cM, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-cross']),
                $V('kpi', 'Homicidios', 'gen_muertes_violentas', ['medidas' => $cM, 'fijos' => [$fijo('Manera de muerte', ['Homicidio'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-gun']),
                $V('kpi', 'Suicidios', 'gen_muertes_violentas', ['medidas' => $cM, 'fijos' => [$fijo('Manera de muerte', ['Suicidio'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand-holding-heart']),
                $V('barras', 'Manera de muerte', 'gen_muertes_violentas', ['x' => 'Manera de muerte', 'medidas' => $cM, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Muertes por año', 'gen_muertes_violentas', ['x' => 'Año', 'serie' => 'Manera de muerte', 'apilar' => true, 'medidas' => $cM, 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Muertes por año y mes', 'gen_muertes_violentas', ['x' => 'Periodo', 'medidas' => $cM, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('columnas', 'Ciclo de vida de la víctima', 'gen_muertes_violentas', $porCiclo + ['medidas' => $cM, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Rango de edad de la víctima', 'gen_muertes_violentas', ['x' => 'Rango de edad', 'orden_col' => 'Orden rango', 'medidas' => $cM, 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Muertes por municipio del hecho', 'gen_muertes_violentas', ['x' => 'Municipio del hecho', 'medidas' => $cM, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más muertes', 'gen_muertes_violentas', ['x' => 'Municipio del hecho', 'medidas' => $cM, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Escenario del hecho', 'gen_muertes_violentas', ['x' => 'Escenario del hecho', 'medidas' => $cM, 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Causa de muerte', 'gen_muertes_violentas', ['x' => 'Causa de muerte', 'medidas' => $cM, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Estado civil de la víctima', 'gen_muertes_violentas', ['x' => 'Estado civil', 'medidas' => $cM, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Razón del suicidio', 'gen_muertes_violentas', ['x' => 'Razón del suicidio', 'medidas' => [$M('Manera de muerte', 'conteo', 'Suicidios')], 'fijos' => [$fijo('Manera de muerte', ['Suicidio']), ['col' => 'Razón del suicidio', 'excluir' => ['No Aplica']]], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'nota' => 'Solo suicidios.']),
            ]],
        ['titulo' => 'Feminicidios', 'slug' => 'feminicidios',
            'descripcion' => 'Feminicidios registrados por la Fiscalía General de la Nación con víctimas residentes en Boyacá.',
            'nota_fuente' => 'Fiscalía General de la Nación, seccionales Boyacá y Magdalena (enero de 2020 a junio de 2026). Municipio de residencia de la víctima. El lugar exacto del hecho se agrupa por tipo de lugar y no se publica la edad exacta de la víctima ni del victimario, para no identificar a las víctimas.',
            'filtros' => [$F('Año', 'botones'), $F('Semestre', 'botones'), $F('Mes', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Feminicidios', 'gen_feminicidios', ['medidas' => $cF, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-scale-balanced']),
                $V('kpi', 'Por pareja o expareja', 'gen_feminicidios', ['medidas' => $cF, 'fijos' => [$fijo('Relación con el victimario', ['COMPAÑERO SENTIMENTAL', 'EX COMPAÑERO SENTIMENTAL', 'NOVIO', 'EX NOVIO'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-heart-crack']),
                $V('kpi', 'En la residencia', 'gen_feminicidios', ['medidas' => $cF, 'fijos' => [$fijo('Lugar de ocurrencia', ['Residencia'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-house']),
                $V('columnas', 'Feminicidios por año', 'gen_feminicidios', ['x' => 'Año', 'medidas' => $cF, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Relación con el victimario', 'gen_feminicidios', ['x' => 'Relación con el victimario', 'medidas' => $cF, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('mapa', 'Municipio de residencia de la víctima', 'gen_feminicidios', ['x' => 'Código DANE', 'medidas' => $cF, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios de residencia', 'gen_feminicidios', ['x' => 'Municipio', 'medidas' => $cF, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Lugar de ocurrencia', 'gen_feminicidios', ['x' => 'Lugar de ocurrencia', 'medidas' => $cF, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Ciclo de vida de la víctima', 'gen_feminicidios', $porCiclo + ['medidas' => $cF, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
            ]],
        ['titulo' => 'Violencia no letal · Medicina Legal', 'slug' => 'violencia-no-letal',
            'descripcion' => 'Valoraciones médico-legales de mujeres por violencia de pareja, interpersonal, presunto delito sexual, entre otros familiares, contra niñas y adolescentes y contra mujeres mayores. Elija uno o varios tipos.',
            'nota_fuente' => 'Medicina Legal Seccional Boyacá (2020 a 2024) y observatorio de violencia de Medicina Legal (2025 a junio de 2026), por año de valoración. Medicina Legal no tiene la categoría «violencia intrafamiliar»: la «violencia entre otros familiares» cubre a mujeres de 18 a 59 años, y la violencia de pareja, contra niñas y contra mujeres mayores se ven por separado. Desde 2025 la descarga no trae la relación agrupada con el agresor. ' . $nota2026,
            'filtros' => array_merge([$F('Tipo de violencia', 'botones')], $filtrosTiempo, [$F('Municipio del hecho', 'lista'), $F('Ciclo de vida', 'lista')]),
            'visuales' => [
                $V('kpi', 'Mujeres valoradas', 'gen_violencias_medicina_legal', ['medidas' => $cML, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-user-injured']),
                $V('kpi', 'Violencia de pareja', 'gen_violencias_medicina_legal', ['medidas' => $cML, 'fijos' => [$fijo('Tipo de violencia', ['Violencia de pareja'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-heart-crack']),
                $V('kpi', 'Presunto delito sexual', 'gen_violencias_medicina_legal', ['medidas' => $cML, 'fijos' => [$fijo('Tipo de violencia', ['Presunto delito sexual'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand']),
                $V('barras', 'Casos por tipo de violencia', 'gen_violencias_medicina_legal', ['x' => 'Tipo de violencia', 'medidas' => $cML, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Casos por año', 'gen_violencias_medicina_legal', ['x' => 'Año', 'serie' => 'Tipo de violencia', 'apilar' => true, 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Casos por año y mes', 'gen_violencias_medicina_legal', ['x' => 'Periodo', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Casos por municipio del hecho', 'gen_violencias_medicina_legal', ['x' => 'Municipio del hecho', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más casos', 'gen_violencias_medicina_legal', ['x' => 'Municipio del hecho', 'medidas' => $cML, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Circunstancia del hecho', 'gen_violencias_medicina_legal', ['x' => 'Circunstancia del hecho', 'medidas' => $cML, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Relación con el presunto agresor', 'gen_violencias_medicina_legal', ['x' => 'Presunto agresor', 'medidas' => $cML, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Presunto agresor (agrupado)', 'gen_violencias_medicina_legal', ['x' => 'Presunto agresor (grupo)', 'medidas' => $cML, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Sexo del presunto agresor', 'gen_violencias_medicina_legal', ['x' => 'Sexo del agresor', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Ciclo de vida de la víctima', 'gen_violencias_medicina_legal', $porCiclo + ['medidas' => $cML, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Rango de edad de la víctima', 'gen_violencias_medicina_legal', ['x' => 'Rango de edad', 'medidas' => $cML, 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Atenciones médicas por violencia', 'slug' => 'atenciones-violencia',
            'descripcion' => 'Atenciones de mujeres en servicios de salud por violencia física, sexual, psicológica, negligencia y abandono notificadas al SIVIGILA.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá · SIVIGILA, enero de 2020 a junio de 2026, por fecha de notificación. «Hogar» y «Vivienda» son categorías distintas en la fuente. La orientación sexual se publica en un conjunto aparte, sin municipio ni edad. ' . $nota2026,
            'filtros' => array_merge($filtrosTiempo, [$F('Tipo de violencia', 'botones'), $F('Ciclo de vida', 'lista'), $F('Municipio', 'lista')]),
            'visuales' => [
                $V('kpi', 'Atenciones por violencia', 'gen_atenciones_violencia', ['medidas' => $cA, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hospital']),
                $V('kpi', 'Por violencia de la pareja o expareja', 'gen_atenciones_violencia', ['medidas' => $cA, 'fijos' => [$fijo('Relación con el victimario', ['Pareja', 'Expareja'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-heart-crack']),
                $V('kpi', 'Violencia sexual', 'gen_atenciones_violencia', ['medidas' => $cA, 'fijos' => [$fijo('Tipo de violencia', ['Sexual'])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-hand']),
                $V('columnas', 'Atenciones por año', 'gen_atenciones_violencia', ['x' => 'Año', 'serie' => 'Tipo de violencia', 'apilar' => true, 'medidas' => $cA, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Tipo de violencia', 'gen_atenciones_violencia', ['x' => 'Tipo de violencia', 'medidas' => $cA, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Atenciones por año y mes', 'gen_atenciones_violencia', ['x' => 'Periodo', 'medidas' => $cA, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Atenciones por municipio de ocurrencia', 'gen_atenciones_violencia', ['x' => 'Código DANE', 'medidas' => $cA, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más atenciones', 'gen_atenciones_violencia', ['x' => 'Municipio', 'medidas' => $cA, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Lugar de ocurrencia', 'gen_atenciones_violencia', ['x' => 'Lugar de ocurrencia', 'medidas' => $cA, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Relación con el victimario', 'gen_atenciones_violencia', ['x' => 'Relación con el victimario', 'medidas' => $cA, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Ciclo de vida de la víctima', 'gen_atenciones_violencia', $porCiclo + ['medidas' => $cA, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Sexo del victimario', 'gen_atenciones_violencia', ['x' => 'Sexo del victimario', 'medidas' => $cA, 'formato' => $ent, 'ancho' => 3]),
                $V('dona', 'Orientación sexual de la víctima', 'gen_atenciones_orientacion', ['x' => 'Orientación sexual', 'medidas' => $cA, 'formato' => $ent, 'ancho' => 3, 'nota' => 'Responde solo a los filtros de año y tipo de violencia.']),
            ]],
        ['titulo' => 'Violencia en la convivencia escolar', 'slug' => 'convivencia-escolar',
            'descripcion' => 'Niñas y adolescentes víctimas de violencia en la convivencia escolar reportadas a los centros zonales del ICBF en Boyacá.',
            'nota_fuente' => 'ICBF Regional Boyacá, enero de 2020 a junio de 2026. Los centros zonales con dos sedes (Tunja 1 y Tunja 2, por ejemplo) se muestran juntos. ' . $nota2026,
            'filtros' => array_merge($filtrosTiempo, [$F('Ciclo de vida', 'botones'), $F('Edad', 'lista'), $F('Centro zonal', 'lista')]),
            'visuales' => [
                $V('kpi', 'Niñas y adolescentes víctimas', 'gen_convivencia_escolar', ['medidas' => $cE, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-school']),
                $V('kpi', 'Adolescentes (12 a 17 años)', 'gen_convivencia_escolar', ['medidas' => $cE, 'fijos' => [$fijo('Ciclo de vida', ['Adolescencia (12 a 17 años)'])], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-children']),
                $V('columnas', 'Casos por año', 'gen_convivencia_escolar', ['x' => 'Año', 'medidas' => $cE, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Casos por año y mes', 'gen_convivencia_escolar', ['x' => 'Periodo', 'medidas' => $cE, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Centro zonal de reporte', 'gen_convivencia_escolar', ['x' => 'Centro zonal', 'medidas' => $cE, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida', 'gen_convivencia_escolar', $porCiclo + ['medidas' => $cE, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Edad de la víctima', 'gen_convivencia_escolar', ['x' => 'Edad', 'medidas' => $cE, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Intentos de suicidio', 'slug' => 'intentos-suicidio',
            'descripcion' => 'Intentos de suicidio de mujeres notificados al SIVIGILA por municipio de ocurrencia, edad, discapacidad y pertenencia étnica.',
            'nota_fuente' => 'Secretaría de Salud de Boyacá · SIVIGILA, enero de 2020 a junio de 2026, por fecha de notificación. La orientación sexual se publica en un conjunto aparte, sin municipio ni edad. ' . $nota2026,
            'filtros' => array_merge($filtrosTiempo, [$F('Ciclo de vida', 'lista'), $F('Municipio', 'lista')]),
            'visuales' => [
                $V('kpi', 'Intentos de suicidio de mujeres', 'gen_intentos_suicidio', ['medidas' => $cI, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-hand-holding-heart']),
                $V('kpi', 'Niñas y adolescentes (menores de 18)', 'gen_intentos_suicidio', ['medidas' => $cI, 'fijos' => [$fijo('Ciclo de vida', ['Infancia (6 a 11 años)', 'Adolescencia (12 a 17 años)'])], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-child']),
                $V('columnas', 'Intentos por año', 'gen_intentos_suicidio', ['x' => 'Año', 'medidas' => $cI, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Intentos por año y mes', 'gen_intentos_suicidio', ['x' => 'Periodo', 'medidas' => $cI, 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Intentos por municipio de ocurrencia', 'gen_intentos_suicidio', ['x' => 'Código DANE', 'medidas' => $cI, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más intentos', 'gen_intentos_suicidio', ['x' => 'Municipio', 'medidas' => $cI, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida', 'gen_intentos_suicidio', $porCiclo + ['medidas' => $cI, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Edad', 'gen_intentos_suicidio', ['x' => 'Edad', 'medidas' => $cI, 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Discapacidad', 'gen_intentos_suicidio', ['x' => 'Discapacidad', 'medidas' => $cI, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Pertenencia étnica', 'gen_intentos_suicidio', ['x' => 'Etnia', 'medidas' => $cI, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Orientación sexual', 'gen_intentos_suicidio_orientacion', ['x' => 'Orientación sexual', 'medidas' => $cI, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'nota' => 'Responde solo al filtro de año.']),
            ]],
        ['titulo' => 'Víctimas del conflicto armado', 'slug' => 'victimas-conflicto',
            'descripcion' => 'Mujeres y personas con orientación sexual o identidad de género diversa (OSIGD) residentes en Boyacá que declararon ser víctimas de delitos sexuales, desaparición forzada o secuestro en el conflicto armado.',
            'nota_fuente' => 'Unidad para las Víctimas (UARIV) Seccional Boyacá: declaraciones de 2020 a junio de 2026, datos reportados el 24 de febrero de 2026. Los hechos pueden haber ocurrido décadas antes de la declaración y en otros departamentos. Ninguna mujer declaró por minas antipersonal en el periodo.',
            'filtros' => [$F('Hecho victimizante', 'botones'), $F('Año de declaración', 'lista'), $F('Mes de declaración', 'lista'), $F('Año de ocurrencia', 'lista'), $F('Mes de ocurrencia', 'lista'), $F('Género', 'botones')],
            'visuales' => [
                $V('kpi', 'Víctimas', 'gen_victimas_conflicto', ['medidas' => $cV, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-dove']),
                $V('kpi', 'Delitos sexuales', 'gen_victimas_conflicto', ['medidas' => $cV, 'fijos' => [$fijo('Hecho victimizante', ['Delitos contra la libertad y la integridad sexual'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hand']),
                $V('kpi', 'Desaparición forzada', 'gen_victimas_conflicto', ['medidas' => $cV, 'fijos' => [$fijo('Hecho victimizante', ['Desaparición forzada'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-person-circle-question']),
                $V('kpi', 'Secuestro', 'gen_victimas_conflicto', ['medidas' => $cV, 'fijos' => [$fijo('Hecho victimizante', ['Secuestro'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-lock']),
                $V('barras', 'Víctimas por hecho victimizante', 'gen_victimas_conflicto', ['x' => 'Hecho victimizante', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Víctimas por año de declaración', 'gen_victimas_conflicto', ['x' => 'Año de declaración', 'serie' => 'Hecho victimizante', 'apilar' => true, 'medidas' => $cV, 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Víctimas por año de ocurrencia del hecho', 'gen_victimas_conflicto', ['x' => 'Año de ocurrencia', 'medidas' => $cV, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
                $V('barras', 'Municipio de residencia', 'gen_victimas_conflicto', ['x' => 'Municipio de residencia', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('barras', 'Departamento de ocurrencia', 'gen_victimas_conflicto', ['x' => 'Departamento de ocurrencia', 'medidas' => $cV, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('barras', 'Municipio de ocurrencia', 'gen_victimas_conflicto', ['x' => 'Municipio de ocurrencia', 'medidas' => $cV, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('columnas', 'Ciclo de vida al ocurrir el hecho', 'gen_victimas_conflicto', $porCiclo + ['medidas' => $cV, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 8]),
                $V('dona', 'Mujeres y personas OSIGD', 'gen_victimas_conflicto', ['x' => 'Género', 'medidas' => $cV, 'formato' => $ent, 'ancho' => 4]),
            ]],
    ]];

// 7. Construcción de paz -----------------------------------------------------------
$cD = $conteo('Grupo de edad', 'Mujeres');
$categorias[] = ['nombre' => 'Construcción de paz', 'slug' => 'construccion-paz', 'icono' => 'fa-dove',
    'descripcion' => 'Mujeres desmovilizadas en proceso de reintegración y mujeres excombatientes en proceso de reincorporación que residen en Boyacá.',
    'paginas' => [
        ['titulo' => 'Reintegración y reincorporación', 'slug' => 'reintegracion-reincorporacion',
            'descripcion' => 'Mujeres desmovilizadas que ingresaron al proceso de reintegración y mujeres en proceso de reincorporación residentes en Boyacá.',
            'nota_fuente' => 'Agencia para la Reincorporación y la Normalización (ARN), estadísticas publicadas en datos.gov.co (corte de septiembre de 2025 y febrero-marzo de 2026). Son pocas personas: para proteger su identidad la página no tiene filtros y cada gráfica muestra una sola variable.',
            'filtros' => [],
            'visuales' => [
                $V('kpi', 'Mujeres desmovilizadas en reintegración', 'gen_desmovilizadas', ['medidas' => $cD, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-handshake']),
                $V('kpi', 'Mujeres en reincorporación', 'gen_reincorporacion', ['medidas' => $cD, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-dove']),
                $V('dona', 'Reintegración: grupo al que pertenecía', 'gen_desmovilizadas', ['x' => 'Grupo al que pertenecía', 'medidas' => $cD, 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Reintegración: grupo de edad', 'gen_desmovilizadas', ['x' => 'Grupo de edad', 'medidas' => $cD, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Reintegración: nivel educativo', 'gen_desmovilizadas', ['x' => 'Nivel educativo', 'medidas' => $cD, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Reintegración: ocupación', 'gen_desmovilizadas', ['x' => 'Ocupación', 'medidas' => $cD, 'orden' => 'desc', 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('dona', 'Reintegración: tiene cónyuge o compañero', 'gen_desmovilizadas', ['x' => 'Tiene cónyuge o compañero', 'medidas' => $cD, 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Reintegración: número de hijos', 'gen_desmovilizadas', ['x' => 'Número de hijos', 'medidas' => $cD, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('barras', 'Reintegración: servicio social', 'gen_desmovilizadas', ['x' => 'Tipo de servicio social', 'medidas' => $cD, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Reincorporación: municipio de residencia', 'gen_reincorporacion', ['x' => 'Código DANE', 'medidas' => $cD, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Reincorporación: municipio de residencia', 'gen_reincorporacion', ['x' => 'Municipio de residencia', 'medidas' => $cD, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Reincorporación: grupo de edad', 'gen_reincorporacion', ['x' => 'Grupo de edad', 'medidas' => $cD, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Reincorporación: nivel educativo', 'gen_reincorporacion', ['x' => 'Nivel educativo', 'medidas' => $cD, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 4]),
                $V('dona', 'Reincorporación: pertenencia étnica', 'gen_reincorporacion', ['x' => 'Pertenencia étnica', 'medidas' => $cD, 'formato' => $ent, 'ancho' => 4]),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio de Asuntos de Género',
        'descripcion' => 'Población, participación y liderazgo, educación, salud sexual y reproductiva, autonomía económica, violencias y construcción de paz de las mujeres de Boyacá. Filtre, compare y descargue los datos de cada fuente.',
        'activo' => 0, // sin publicar: solo lo ve el equipo con sesión en el CMS (se publica en CMS › Tableros de datos › Ajustes)
        'en_micrositio' => 0,
    ],
    'datasets' => $datasets,
    'categorias' => $categorias,
];
