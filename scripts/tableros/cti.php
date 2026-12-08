<?php
/**
 * Definición inicial del tablero del Observatorio de Ciencia, Tecnología e
 * Innovación (CTeI). Reemplaza el Power BI «Observatorio CTeI» (32 páginas):
 * replica las páginas que tienen hoja en «BASE DX OBS CTI.xlsx» y corrige sus
 * cifras de cabecera, que en el Power BI eran promedios entre departamentos
 * (incluido el total nacional) y no el dato de Boyacá.
 *
 * Se usa con scripts/tableros_semilla.php:
 *   php scripts/tableros_semilla.php --obs=cti --instalar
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
$pct = ['dec' => 1, 'suf' => '%'];
$ent = ['dec' => 0];
$ind = ['dec' => 3];
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);

// Nombres de territorio tal como vienen en el Excel (MAYÚSCULAS, con y sin tilde) → forma de lectura.
// Las reglas se comparan por el inicio del texto, sin tildes: van primero las más largas.
$deptos = [
    'NACIONAL' => 'Total nacional', 'NORTE DE SANTANDER' => 'Norte de Santander', 'SANTANDER' => 'Santander',
    'BOYACA' => 'Boyacá', 'BOYACÁ' => 'Boyacá', 'CUNDINAMARCA' => 'Cundinamarca', 'CASANARE' => 'Casanare', 'BOGOTA' => 'Bogotá D.C.',
    'ATLANTICO' => 'Atlántico', 'ANTIOQUIA' => 'Antioquia', 'SAN ANDRES' => 'San Andrés, Providencia y Santa Catalina',
    'VALLDE DEL CAUCA' => 'Valle del Cauca', 'VALLE DEL CAUCA' => 'Valle del Cauca', 'META' => 'Meta', 'RISARALDA' => 'Risaralda',
    'CALDAS' => 'Caldas', 'QUINDIO' => 'Quindío', 'TOLIMA' => 'Tolima', 'HUILA' => 'Huila', 'CESAR' => 'Cesar', 'BOLIVAR' => 'Bolívar',
    'CAQUETA' => 'Caquetá', 'GUAVIARE' => 'Guaviare', 'MAGDALENA' => 'Magdalena', 'CAUCA' => 'Cauca', 'CORDOBA' => 'Córdoba',
    'SUCRE' => 'Sucre', 'ARAUCA' => 'Arauca', 'NARIÑO' => 'Nariño', 'PUTUMAYO' => 'Putumayo', 'AMAZONAS' => 'Amazonas',
    'LA GUAJIRA' => 'La Guajira', 'CHOCO' => 'Chocó', 'GUAINIA' => 'Guainía', 'VAUPES' => 'Vaupés', 'VICHADA' => 'Vichada',
];
$zonas = ['TOTAL' => 'Total', 'CABECERA' => 'Cabecera', 'CENTRO' => 'Centros poblados y rural disperso'];
$ZONA_RURAL = 'Centros poblados y rural disperso';
$region = ['Total nacional', 'Boyacá', 'Cundinamarca', 'Santander', 'Norte de Santander', 'Casanare'];
$regionIbd = ['Total nacional', 'Boyacá', 'Bogotá D.C.', 'Cundinamarca', 'Santander', 'Norte de Santander', 'Casanare'];

// Municipios en MAYÚSCULAS → «Villa de Leyva».
$municipios = function (array $nombres): array {
    $out = [];
    foreach ($nombres as $n) {
        $t = mb_convert_case(mb_strtolower($n, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        $out[$n] = strtr($t, [' De ' => ' de ', ' La ' => ' la ', ' Del ' => ' del ']);
    }

    return $out;
};
$munDisenos = $municipios(['GACHANTIVÁ', 'PAIPA', 'SOTAQUIRÁ', 'TUNJA', 'TIBASOSA', 'SOGAMOSO', 'PUERTO BOYACÁ', 'DUITAMA', 'TIBANÁ',
    'NUEVO COLÓN', 'GUATEQUE', 'GARAGOA', 'TENZA', 'MACANAL', 'RAMIRIQUÍ', 'CAMPOHERMOSO', 'CHINAVITA', 'ARCABUCO', 'AQUITANIA',
    'JENESANO', 'SAMACÁ', 'CHIQUINQUIRÁ', 'VILLA DE LEYVA', 'IZA', 'MONGUÍ', 'NOBSA']);
$munPatentes = $municipios(['TUNJA', 'SOGAMOSO', 'DUITAMA', 'SAN LUIS DE GACENO', 'CÓMBITA', 'CALDAS', 'CHIQUINQUIRÁ', 'PAIPA', 'SAN JOSÉ DE PARE', 'TOCA']);

$excel = 'database/seeds/BASE DX OBS CTI.xlsx';
$fuenteSic = 'Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial';
$fuenteEcv = 'MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE';

// ---------------------------------------------------------------- conjuntos de datos
$colsPatente = fn () => [
    $c('Año', 'anio'),
    $c('Tipo de solicitud', 'texto', 'Tipo de solicitud', ['valores' => ['Patentes presentadas' => 'Presentadas', 'Patentes concedidas' => 'Concedidas']]),
    $c('Naturaleza'), $c('Sector tecnológico', 'texto', 'Sector'), $c('Mes'),
    $c('Municipio', 'texto', 'Ciudad', ['valores' => $munPatentes]), $c('Provincia'),
];
$datasets = [
    // Gestión de CTeI
    ['slug' => 'cti_disenos_industriales', 'nombre' => 'Diseños industriales de residentes en Boyacá', 'hoja' => 'Diseños industriales',
        'fuente' => $fuenteSic,
        'columnas' => [
            $c('Año', 'anio'),
            $c('Tipo de solicitud', 'texto', 'Tipo de solicitud', ['valores' => ['Diseño industrial presentado' => 'Presentado', 'Diseño industrial concedido' => 'Concedido']]),
            $c('Dimensión'), $c('Mes'), $c('Municipio', 'texto', 'Ciudad', ['valores' => $munDisenos]), $c('Provincia'),
        ]],
    ['slug' => 'cti_patentes_invencion', 'nombre' => 'Patentes de invención de residentes en Boyacá', 'hoja' => 'Títulos de propiedad industrial',
        'fuente' => $fuenteSic, 'columnas' => $colsPatente()],
    ['slug' => 'cti_patentes_modelo', 'nombre' => 'Patentes de modelo de utilidad de residentes en Boyacá', 'hoja' => 'Patentes',
        'fuente' => $fuenteSic, 'columnas' => $colsPatente()],
    ['slug' => 'cti_programas_posgrado', 'nombre' => 'Programas de maestría y doctorado ofrecidos en Boyacá', 'hoja' => 'Maestrías_Doctorados',
        'fuente' => 'Ministerio de Educación Nacional · Sistema Nacional de Información de la Educación Superior (SNIES)',
        'columnas' => [
            $c('Código SNIES', 'texto', 'CÓDIGO_SNIES_DEL_PROGRAMA'), $c('Programa', 'texto', 'NOMBRE_DEL_PROGRAMA'),
            $c('Institución', 'texto', 'NOMBRE_INSTITUCIÓN', ['valores' => [
                'UNIVERSIDAD PEDAGOGICA' => 'Universidad Pedagógica y Tecnológica de Colombia (UPTC)', 'UNIVERSIDAD SANTO TOMAS' => 'Universidad Santo Tomás',
                'UNIVERSIDAD DE BOYACA' => 'Universidad de Boyacá', 'UNIVERSIDAD ANTONIO NARI' => 'Universidad Antonio Nariño',
                'FUNDACION UNIVERSITARIA JUAN' => 'Fundación Universitaria Juan de Castellanos']]),
            $c('Sector', 'texto', 'SECTOR'), $c('Estado del programa', 'texto', 'ESTADO_PROGRAMA'),
            $c('Reconocimiento', 'texto', 'RECONOCIMIENTO_DEL_MINISTERIO'),
            $c('Nivel de formación', 'texto', 'NIVEL_DE_FORMACIÓN'),
            $c('Modalidad', 'texto', 'MODALIDAD', ['valores' => ['Presencial-Virtual' => 'Híbrida (presencial-virtual)', 'Híbrida' => 'Híbrida (presencial-virtual)']]),
            $c('Periodicidad', 'texto', 'PERIODICIDAD'),
            $c('Área de conocimiento', 'texto', 'ÁREA_DE_CONOCIMIENTO'), $c('Campo amplio (CINE)', 'texto', 'CINE_F_2013_AC_CAMPO_AMPLIO'),
            $c('Municipio de oferta', 'texto', 'MUNICIPIO_OFERTA_PROGRAMA'), $c('Provincia', 'texto', 'PROVINCIA'),
            $c('Año de registro en el SNIES', 'anio', 'FECHA_DE_REGISTRO_EN_SNIES'),
        ]],
    ['slug' => 'cti_revistas_indexadas', 'nombre' => 'Revistas científicas de Boyacá indexadas en Publindex', 'hoja' => 'Revistas indexadas',
        'fuente' => 'Minciencias · Índice Bibliográfico Nacional Publindex',
        'columnas' => [
            $c('Convocatoria', 'texto', 'CONVOCATORIA'), $c('Revista', 'texto', 'TÍTULO'),
            $c('Institución editora', 'texto', 'INSTITUCIONES EDITORAS', ['valores' => [
                'UNIVERSIDAD PEDAGÓGICA Y TECNOLÓGICA DE COLOMBIA-INSTITUTO' => 'UPTC e Instituto Geográfico Agustín Codazzi',
                'UNIVERSIDAD PEDAGÓGICA' => 'Universidad Pedagógica y Tecnológica de Colombia (UPTC)',
                'SOCIEDAD COLOMBIANA DE CIENCIAS' => 'Sociedad Colombiana de Ciencias Hortícolas y UPTC',
                'UNIVERSIDAD DE BOYACÁ' => 'Universidad de Boyacá', 'FUNDACIÓN UNIVERSITARIA' => 'Fundación Universitaria Juan de Castellanos']]),
            $c('Categoría', 'texto', 'CATEGORÍA'), $c('Clasificada por', 'texto', 'CLASIFICADO POR:1'),
            $c('Área del conocimiento', 'texto', 'ÁREA DEL CONOCIMIENTO'),
        ]],

    // TIC · acceso y conectividad
    ['slug' => 'cti_gobierno_digital', 'nombre' => 'Índice de Gobierno Digital (mediana departamental)', 'hoja' => 'INDICE DE GOBIERNO DIGITAL',
        'fuente' => 'MinTIC · Función Pública, Índice de Gobierno Digital (FURAG)',
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]), $c('Índice de Gobierno Digital', 'numero', 'MEDIANA INDICE DE GOBIERNO DIGITAL')]],
    ['slug' => 'cti_brecha_digital', 'nombre' => 'Índice de Brecha Digital por departamento', 'hoja' => 'INDICE BRECHA DIGITAL',
        'fuente' => 'MinTIC · Índice de Brecha Digital (IBD)',
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Índice de Brecha Digital', 'numero', 'INDICE'), $c('Acceso material', 'numero', 'ACCESO MATERIAL'), $c('Aprovechamiento', 'numero', 'APROVECHAMIENTO'),
            $c('Habilidades digitales', 'numero', 'HABILIDADES DIGITALES'), $c('Motivación', 'numero', 'MOTIVACIÓN')]],
    ['slug' => 'cti_hogares_internet', 'nombre' => 'Hogares con conexión a Internet', 'hoja' => 'HOGARES CON CONEXION A INTERNET',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Tipo de conexión', 'texto', 'TIPO DE CONEXIÓN', ['valores' => ['HOGARES CON INTERNET' => 'Hogares con Internet', 'FIJO' => 'Fijo', 'MOVIL' => 'Móvil']]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de hogares', 'numero', 'Valor')]],
    ['slug' => 'cti_hogares_campesinos_internet', 'nombre' => 'Hogares campesinos con conexión a Internet', 'hoja' => 'Hogares campesinos con conexión',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Tipo de conexión', 'texto', 'Atributo', ['valores' => ['HOGARES CONECTADOS' => 'Hogares con Internet', 'FIJO' => 'Fijo', 'MOVIL' => 'Móvil']]),
            $c('Porcentaje de hogares', 'numero', 'Valor')]],

    // TIC · apropiación y uso
    ['slug' => 'cti_tenencia_bienes_tic', 'nombre' => 'Hogares con tenencia de bienes TIC', 'hoja' => 'INDICADOR HOGARES CON TENENCIA',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]), $c('Año', 'anio', 'AÑO'),
            $c('Bien TIC', 'texto', 'Bien TIC', ['valores' => [
                'computador de escritorio portatil' => 'Computador de escritorio, portátil o tableta', 'computador de escritorio' => 'Computador de escritorio',
                'computador portatil' => 'Computador portátil', 'tableta' => 'Tableta',
                'tv a color convensional,' => 'Televisor (convencional, LCD, plasma o LED)', 'tv a color convensional' => 'Televisor convencional',
                'tv lcd' => 'Televisor LCD, plasma o LED', 'consolas' => 'Consola de videojuegos',
                'suscripcion' => 'Suscripción a plataformas de video o música']]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de hogares', 'numero', 'Valor (%)')]],
    ['slug' => 'cti_sitios_uso_internet', 'nombre' => 'Sitios de uso de Internet', 'hoja' => 'nnnnn',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Lugar de uso', 'texto', 'LUGARES', ['valores' => [
                'EN EL HOGAR' => 'En el hogar', 'EN EL TRABAJO' => 'En el trabajo', 'EN DESPLAZAMIENTO' => 'En desplazamiento',
                'EN LA VIVIENDA DE OTRA' => 'En la vivienda de otra persona', 'EN LA INSTITUCION' => 'En la institución educativa',
                'EN CENTROS DE ACCESO PUBLICO GRATIS' => 'Centros de acceso público gratuito', 'EN CENTROS DE ACCESO PÚBLICO GRATIS' => 'Centros de acceso público gratuito', 'CENTROS DE ACCESO PUBLICO CON COSTO' => 'Centros de acceso público con costo',
                'EN OTRO SITIO' => 'Otro sitio']]),
            $c('Zona', 'texto', 'AREA', ['valores' => $zonas]),
            $c('Sexo', 'texto', 'Atributo', ['valores' => ['MASCULINO' => 'Hombres', 'FEMENINO' => 'Mujeres', 'TOTAL' => 'Total']]),
            $c('Porcentaje de personas', 'numero', 'Valor')]],
    ['slug' => 'cti_uso_internet', 'nombre' => 'Personas de 5 años o más que usan Internet', 'hoja' => 'Personas de 5 años o más que us',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑOS'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de personas', 'numero', 'Valor')]],
    ['slug' => 'cti_uso_internet_campesinos', 'nombre' => 'Población campesina de 15 años o más que usa Internet', 'hoja' => 'Población campesina de 15 años',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]), $c('Porcentaje de personas', 'numero', 'PORCENTAJE')]],
    ['slug' => 'cti_razones_hogar_sin_internet', 'nombre' => 'Razón principal por la que el hogar no tiene Internet', 'hoja' => 'Razón principal por la que el h',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Razón', 'texto', 'DETALLE', ['valores' => [
                'ES MUY COSTOSO' => 'Es muy costoso', 'NO LO CONSIDERA' => 'No lo considera necesario', 'NO SABE' => 'No sabe usarlo',
                'NO TIENE UN DISPOSITIVO' => 'No tiene un dispositivo para conectarse',
                'PUEDE ACCEDER DESDE' => 'Accede desde el trabajo, el estudio u otra vivienda',
                'AUNQUE EN LA ZONA' => 'Hay cobertura, pero el servicio es deficiente',
                'PUEDE CONECTARSE SIN COSTO' => 'Se conecta gratis en lugares públicos', 'NO HAY COBERTURA' => 'No hay cobertura', 'OTRA' => 'Otra']]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de hogares', 'numero', 'Valor')]],
    ['slug' => 'cti_razones_no_uso_internet', 'nombre' => 'Razón principal por la que las personas no usan Internet', 'hoja' => 'Personas que no usan Internet,',
        'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Departamento', 'texto', 'DEPARTAMENTO', ['valores' => $deptos]),
            $c('Zona', 'texto', 'AREA', ['valores' => $zonas]),
            $c('Razón', 'texto', 'DETALLE', ['valores' => [
                'OTRA' => 'Otra', 'POR RAZONES DE SEGURIDAD' => 'Por seguridad o privacidad', 'NO LE TIENEN PERMITIDO' => 'No le tienen permitido usarlo',
                'NO HAY SERVICIO' => 'No hay cobertura', 'NO SABE' => 'No sabe usarlo', 'NO LO CONSIDERA' => 'No lo considera necesario', 'ES MUY COSTOSO' => 'Es muy costoso']]),
            $c('Hombres', 'numero', 'HOMBRE'), $c('Mujeres', 'numero', 'MUJER'), $c('Total', 'numero', 'TOTAL H/M')]],
];
foreach ($datasets as &$d) {
    $d['excel'] = $excel;
}
unset($d);

// ---------------------------------------------------------------- ayudas para páginas
/** KPI del valor de un territorio en el año elegido (o el último), comparado con el año anterior. */
$kpiTerr = function (string $ds, string $terr, string $col, array $fmt, array $extra = []) use ($V, $M) {
    $fijos = array_merge([['col' => 'Departamento', 'val' => [$terr]]], $extra['fijos'] ?? []);
    $ignorar = array_values(array_unique(array_merge(['Departamento'], $extra['ignorar'] ?? [])));
    unset($extra['fijos'], $extra['ignorar']);

    return $V('kpi', $extra['titulo'] ?? $terr, $ds, array_merge([
        'medidas' => [$M($col)], 'fijos' => $fijos, 'ignorar' => $ignorar,
        'comparar' => 'Año', 'formato' => $fmt, 'ancho' => 6,
        'icono' => $terr === 'Boyacá' ? 'fa-location-dot' : 'fa-flag',
    ], array_diff_key($extra, ['titulo' => 1])));
};
$notaCabecera = 'Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).';

$categorias = [];

// 1. Gestión de CTeI ------------------------------------------------------------
$conteoDis = [$M('Año', 'conteo', 'Diseños')];
$categorias[] = ['nombre' => 'Gestión de ciencia, tecnología e innovación', 'slug' => 'gestion-ctei', 'icono' => 'fa-flask',
    'descripcion' => 'Propiedad industrial (diseños y patentes), oferta de maestrías y doctorados y revistas científicas indexadas de Boyacá.',
    'paginas' => [
        ['titulo' => 'Diseños industriales', 'slug' => 'disenos-industriales',
            'descripcion' => 'Solicitudes presentadas y diseños concedidos a residentes en Boyacá. Elija el tipo de solicitud: presentar y conceder son etapas distintas del mismo trámite y no se suman.',
            'nota_fuente' => 'SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. Una fila = un diseño.',
            'filtros' => [$F('Tipo de solicitud', 'botones', false, 'Presentado'), $F('Año', 'botones'), $F('Dimensión', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Mes', 'lista')],
            'visuales' => [
                $V('kpi', 'Diseños presentados', 'cti_disenos_industriales', ['medidas' => $conteoDis, 'fijos' => [['col' => 'Tipo de solicitud', 'val' => ['Presentado']]], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-file-import']),
                $V('kpi', 'Diseños concedidos', 'cti_disenos_industriales', ['medidas' => $conteoDis, 'fijos' => [['col' => 'Tipo de solicitud', 'val' => ['Concedido']]], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-award']),
                $V('kpi', 'Municipios con diseños', 'cti_disenos_industriales', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot', 'subtitulo' => 'Según el tipo de solicitud elegido']),
                $V('columnas', 'Diseños por año y tipo de solicitud', 'cti_disenos_industriales', ['x' => 'Año', 'serie' => 'Tipo de solicitud', 'medidas' => $conteoDis, 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 8]),
                $V('dona', 'Por dimensión', 'cti_disenos_industriales', ['x' => 'Dimensión', 'medidas' => $conteoDis, 'formato' => $ent, 'ancho' => 4]),
                $V('mapa', 'Diseños por municipio', 'cti_disenos_industriales', ['x' => 'Municipio', 'medidas' => $conteoDis, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más diseños', 'cti_disenos_industriales', ['x' => 'Municipio', 'medidas' => $conteoDis, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Presentados y concedidos por provincia', 'cti_disenos_industriales', ['x' => 'Provincia', 'serie' => 'Tipo de solicitud', 'medidas' => $conteoDis, 'ignorar' => ['Tipo de solicitud'], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Patentes', 'slug' => 'patentes',
            'descripcion' => 'Patentes de invención y de modelo de utilidad presentadas y concedidas a residentes en Boyacá. Elija el tipo de solicitud para las gráficas.',
            'nota_fuente' => 'SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. El Excel trae las patentes presentadas y concedidas; no trae las publicadas.',
            'filtros' => [$F('Tipo de solicitud', 'botones', false, 'Presentadas'), $F('Año', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Invención · presentadas', 'cti_patentes_invencion', ['medidas' => [$M('Año', 'conteo', 'Patentes')], 'fijos' => [['col' => 'Tipo de solicitud', 'val' => ['Presentadas']]], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-lightbulb']),
                $V('kpi', 'Invención · concedidas', 'cti_patentes_invencion', ['medidas' => [$M('Año', 'conteo', 'Patentes')], 'fijos' => [['col' => 'Tipo de solicitud', 'val' => ['Concedidas']]], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-award']),
                $V('kpi', 'Modelo de utilidad · presentadas', 'cti_patentes_modelo', ['medidas' => [$M('Año', 'conteo', 'Patentes')], 'fijos' => [['col' => 'Tipo de solicitud', 'val' => ['Presentadas']]], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-screwdriver-wrench']),
                $V('kpi', 'Modelo de utilidad · concedidas', 'cti_patentes_modelo', ['medidas' => [$M('Año', 'conteo', 'Patentes')], 'fijos' => [['col' => 'Tipo de solicitud', 'val' => ['Concedidas']]], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-award']),
                $V('columnas', 'Patentes de invención por año', 'cti_patentes_invencion', ['x' => 'Año', 'serie' => 'Tipo de solicitud', 'medidas' => [$M('Año', 'conteo', 'Patentes')], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Modelos de utilidad por año', 'cti_patentes_modelo', ['x' => 'Año', 'serie' => 'Tipo de solicitud', 'medidas' => [$M('Año', 'conteo', 'Patentes')], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Invención por municipio', 'cti_patentes_invencion', ['x' => 'Municipio', 'medidas' => [$M('Año', 'conteo', 'Patentes')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Modelos de utilidad por municipio', 'cti_patentes_modelo', ['x' => 'Municipio', 'medidas' => [$M('Año', 'conteo', 'Patentes')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Invención por sector tecnológico', 'cti_patentes_invencion', ['x' => 'Sector tecnológico', 'medidas' => [$M('Año', 'conteo', 'Patentes')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 's']),
                $V('barras', 'Modelos de utilidad por sector tecnológico', 'cti_patentes_modelo', ['x' => 'Sector tecnológico', 'medidas' => [$M('Año', 'conteo', 'Patentes')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 's']),
            ]],
        ['titulo' => 'Maestrías y doctorados', 'slug' => 'maestrias-doctorados',
            'descripcion' => 'Oferta de programas de maestría y doctorado en Boyacá por institución, modalidad y área de conocimiento.',
            'nota_fuente' => 'Ministerio de Educación · SNIES (consulta pública de programas). Por defecto se muestran los programas activos.',
            'filtros' => [$F('Estado del programa', 'botones', false, 'Activo'), $F('Nivel de formación', 'botones'), $F('Sector', 'botones'), $F('Modalidad', 'lista'),
                $F('Institución', 'lista'), $F('Municipio de oferta', 'lista'), $F('Área de conocimiento', 'lista'), $F('Año de registro en el SNIES', 'lista')],
            'visuales' => [
                $V('kpi', 'Programas', 'cti_programas_posgrado', ['medidas' => [$M('Código SNIES', 'distintos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-graduation-cap']),
                $V('kpi', 'Maestrías', 'cti_programas_posgrado', ['medidas' => [$M('Código SNIES', 'distintos')], 'fijos' => [['col' => 'Nivel de formación', 'val' => ['Maestría']]], 'ignorar' => ['Nivel de formación'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-graduate']),
                $V('kpi', 'Doctorados', 'cti_programas_posgrado', ['medidas' => [$M('Código SNIES', 'distintos')], 'fijos' => [['col' => 'Nivel de formación', 'val' => ['Doctorado']]], 'ignorar' => ['Nivel de formación'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-scroll']),
                $V('kpi', 'Instituciones', 'cti_programas_posgrado', ['medidas' => [$M('Institución', 'distintos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-building-columns']),
                $V('dona', 'Nivel de formación', 'cti_programas_posgrado', ['x' => 'Nivel de formación', 'medidas' => [$M('Código SNIES', 'distintos', 'Programas')], 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Sector', 'cti_programas_posgrado', ['x' => 'Sector', 'medidas' => [$M('Código SNIES', 'distintos', 'Programas')], 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Modalidad por nivel de formación', 'cti_programas_posgrado', ['x' => 'Modalidad', 'serie' => 'Nivel de formación', 'medidas' => [$M('Código SNIES', 'distintos', 'Programas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Instituciones por nivel de formación', 'cti_programas_posgrado', ['x' => 'Institución', 'serie' => 'Nivel de formación', 'medidas' => [$M('Código SNIES', 'distintos', 'Programas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Área de conocimiento por nivel de formación', 'cti_programas_posgrado', ['x' => 'Área de conocimiento', 'serie' => 'Nivel de formación', 'medidas' => [$M('Código SNIES', 'distintos', 'Programas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Programas por año de registro en el SNIES', 'cti_programas_posgrado', ['x' => 'Año de registro en el SNIES', 'medidas' => [$M('Código SNIES', 'distintos', 'Programas')], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
                $V('tabla', 'Programas ofrecidos', 'cti_programas_posgrado', ['columnas' => ['Programa', 'Institución', 'Nivel de formación', 'Modalidad', 'Municipio de oferta', 'Año de registro en el SNIES'], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Revistas indexadas en Publindex', 'slug' => 'revistas-indexadas',
            'descripcion' => 'Revistas científicas editadas en Boyacá que clasificaron en el Índice Bibliográfico Nacional Publindex.',
            'nota_fuente' => 'Minciencias · Publindex, convocatoria 2026. Categorías de mayor a menor: A1, A2, B, C; «Reconocida» no tiene categoría.',
            'filtros' => [$F('Categoría', 'botones'), $F('Institución editora', 'lista'), $F('Área del conocimiento', 'lista')],
            'visuales' => [
                $V('kpi', 'Revistas indexadas', 'cti_revistas_indexadas', ['medidas' => [$M('Revista', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-book-open']),
                $V('kpi', 'En categoría A o B', 'cti_revistas_indexadas', ['medidas' => [$M('Revista', 'distintos')], 'fijos' => [['col' => 'Categoría', 'val' => ['A1', 'A2', 'B']]], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-star']),
                $V('kpi', 'Instituciones editoras', 'cti_revistas_indexadas', ['medidas' => [$M('Institución editora', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-building-columns']),
                $V('dona', 'Revistas por categoría', 'cti_revistas_indexadas', ['x' => 'Categoría', 'medidas' => [$M('Revista', 'distintos', 'Revistas')], 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Revistas por institución editora', 'cti_revistas_indexadas', ['x' => 'Institución editora', 'serie' => 'Categoría', 'apilar' => true, 'medidas' => [$M('Revista', 'distintos', 'Revistas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 8]),
                $V('tabla', 'Revistas', 'cti_revistas_indexadas', ['columnas' => ['Revista', 'Institución editora', 'Categoría', 'Área del conocimiento'], 'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

// 2. Acceso y conectividad digital ---------------------------------------------------
$categorias[] = ['nombre' => 'Acceso y conectividad digital', 'slug' => 'acceso-conectividad', 'icono' => 'fa-wifi',
    'descripcion' => 'Gobierno digital, brecha digital y conexión de los hogares a Internet en Boyacá frente al país y a la región.',
    'paginas' => [
        ['titulo' => 'Índice de Gobierno Digital', 'slug' => 'gobierno-digital',
            'descripcion' => 'Mediana del Índice de Gobierno Digital de las entidades públicas de cada departamento (0 a 100; mayor es mejor).',
            'nota_fuente' => 'MinTIC · Índice de Gobierno Digital (medición del FURAG). ' . $notaCabecera,
            'filtros' => [$F('Año', 'botones'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiTerr('cti_gobierno_digital', 'Boyacá', 'Índice de Gobierno Digital', ['dec' => 1], ['mejor' => 'mayor']),
                $kpiTerr('cti_gobierno_digital', 'Total nacional', 'Índice de Gobierno Digital', ['dec' => 1], ['mejor' => 'mayor']),
                $V('lineas', 'Evolución por departamento', 'cti_gobierno_digital', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Índice de Gobierno Digital')], 'formato' => ['dec' => 1], 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el último año', 'cti_gobierno_digital', ['x' => 'Departamento', 'medidas' => [$M('Índice de Gobierno Digital')], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 4, 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('matriz', 'Tabla de valores', 'cti_gobierno_digital', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Índice de Gobierno Digital')], 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Índice de Brecha Digital', 'slug' => 'brecha-digital',
            'descripcion' => 'Distancia de la población frente al aprovechamiento pleno de las TIC (0 a 1; menor es mejor) y sus cuatro dimensiones.',
            'nota_fuente' => 'MinTIC · Índice de Brecha Digital. ' . $notaCabecera . ' En 2025 el Excel solo trae seis territorios; elija 2024 para comparar todos los departamentos.',
            'filtros' => [$F('Departamento', 'lista', true, $regionIbd), $F('Año', 'botones')],
            'visuales' => [
                $kpiTerr('cti_brecha_digital', 'Boyacá', 'Índice de Brecha Digital', $ind, ['mejor' => 'menor']),
                $kpiTerr('cti_brecha_digital', 'Total nacional', 'Índice de Brecha Digital', $ind, ['mejor' => 'menor']),
                $V('lineas', 'Boyacá y total nacional', 'cti_brecha_digital', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Índice de Brecha Digital')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá', 'Total nacional']]], 'ignorar' => ['Departamento'], 'formato' => $ind, 'ancho' => 6]),
                $V('lineas', 'Departamentos seleccionados', 'cti_brecha_digital', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Índice de Brecha Digital')], 'formato' => $ind, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Dimensiones por departamento en el último año', 'cti_brecha_digital', ['x' => 'Departamento', 'medidas' => [$M('Acceso material'), $M('Aprovechamiento'), $M('Habilidades digitales'), $M('Motivación')], 'ultimo' => 'Año', 'formato' => $ind, 'ancho' => 12]),
                $V('barras', 'Todos los departamentos en el último año', 'cti_brecha_digital', ['x' => 'Departamento', 'medidas' => [$M('Índice de Brecha Digital')], 'ignorar' => ['Departamento'], 'ultimo' => 'Año', 'orden' => 'asc', 'formato' => $ind, 'ancho' => 5, 'alto' => 'xl', 'resaltar' => 'Boyacá', 'nota' => 'Ordenado de menor a mayor brecha.']),
                $V('matriz', 'Tabla de valores', 'cti_brecha_digital', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Índice de Brecha Digital')], 'formato' => $ind, 'ancho' => 7, 'alto' => 'l']),
            ]],
        ['titulo' => 'Hogares con Internet', 'slug' => 'hogares-internet',
            'descripcion' => 'Porcentaje de hogares con conexión a Internet, por tipo de conexión (fija o móvil) y zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE. ' . $notaCabecera . ' Un hogar puede tener conexión fija y móvil a la vez.',
            'filtros' => [$F('Tipo de conexión', 'botones', false, 'Hogares con Internet'), $F('Zona', 'botones', false, 'Total'), $F('Año', 'botones'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiTerr('cti_hogares_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_hogares_internet', 'Total nacional', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_hogares_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · zona rural', 'subtitulo' => $ZONA_RURAL, 'fijos' => [['col' => 'Zona', 'val' => [$ZONA_RURAL]]], 'ignorar' => ['Zona'], 'mejor' => 'mayor', 'ancho' => 4]),
                $V('columnas', 'Boyacá y total nacional por año', 'cti_hogares_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá', 'Total nacional']]], 'ignorar' => ['Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Boyacá: conexión fija y móvil', 'cti_hogares_internet', ['x' => 'Año', 'serie' => 'Tipo de conexión', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Tipo de conexión', 'val' => ['Fijo', 'Móvil']]], 'ignorar' => ['Departamento', 'Tipo de conexión'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Cabecera y zona rural por departamento', 'cti_hogares_internet', ['x' => 'Año', 'serie' => 'Zona', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Zona'], 'formato' => $pct, 'ancho' => 12]),
                $V('matriz', 'Tabla de valores', 'cti_hogares_internet', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Hogares campesinos con Internet', 'slug' => 'hogares-campesinos-internet',
            'descripcion' => 'Porcentaje de hogares campesinos con conexión a Internet, en total y por tipo de conexión.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina). ' . $notaCabecera,
            'filtros' => [$F('Tipo de conexión', 'botones', false, 'Hogares con Internet'), $F('Año', 'botones'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiTerr('cti_hogares_campesinos_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor']),
                $kpiTerr('cti_hogares_campesinos_internet', 'Total nacional', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor']),
                $V('columnas', 'Boyacá y total nacional por año', 'cti_hogares_campesinos_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá', 'Total nacional']]], 'ignorar' => ['Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Evolución por departamento', 'cti_hogares_campesinos_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Conexión fija y móvil por departamento', 'cti_hogares_campesinos_internet', ['x' => 'Año', 'serie' => 'Tipo de conexión', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Tipo de conexión', 'val' => ['Fijo', 'Móvil']]], 'ignorar' => ['Tipo de conexión'], 'formato' => $pct, 'ancho' => 12]),
                $V('matriz', 'Tabla de valores', 'cti_hogares_campesinos_internet', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
    ]];

// 3. Apropiación y uso de las TIC ------------------------------------------------------
$categorias[] = ['nombre' => 'Apropiación y uso de las TIC', 'slug' => 'apropiacion-uso', 'icono' => 'fa-laptop',
    'descripcion' => 'Bienes TIC en los hogares, uso de Internet, lugares desde donde se conectan y razones para no conectarse.',
    'paginas' => [
        ['titulo' => 'Bienes TIC en los hogares', 'slug' => 'tenencia-bienes-tic',
            'descripcion' => 'Porcentaje de hogares que tienen computador, tableta, televisor, consola o suscripción a plataformas. Elija el bien y la zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE. ' . $notaCabecera . ' La suscripción a plataformas se mide desde 2023.',
            'filtros' => [$F('Bien TIC', 'lista', false, 'Computador de escritorio, portátil o tableta'), $F('Zona', 'botones', false, 'Total'), $F('Año', 'botones'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiTerr('cti_tenencia_bienes_tic', 'Boyacá', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor']),
                $kpiTerr('cti_tenencia_bienes_tic', 'Total nacional', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor']),
                $V('barras', 'Boyacá: hogares con cada bien en el último año', 'cti_tenencia_bienes_tic', ['x' => 'Bien TIC', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Bien TIC', 'Departamento'], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l', 'resaltar_filtro' => 'Bien TIC']),
                $V('lineas', 'Evolución del bien elegido por departamento', 'cti_tenencia_bienes_tic', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 6, 'alto' => 'l', 'resaltar' => 'Boyacá']),
                $V('columnas', 'Todos los bienes por año y departamento', 'cti_tenencia_bienes_tic', ['x' => 'Año', 'serie' => 'Bien TIC', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'ignorar' => ['Bien TIC'], 'top_series' => 9, 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
                $V('matriz', 'Tabla del bien elegido', 'cti_tenencia_bienes_tic', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Uso de Internet', 'slug' => 'uso-internet',
            'descripcion' => 'Porcentaje de personas de 5 años o más que usaron Internet, por zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE. ' . $notaCabecera,
            'filtros' => [$F('Zona', 'botones', false, 'Total'), $F('Año', 'botones'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiTerr('cti_uso_internet', 'Boyacá', 'Porcentaje de personas', $pct, ['mejor' => 'mayor']),
                $kpiTerr('cti_uso_internet', 'Total nacional', 'Porcentaje de personas', $pct, ['mejor' => 'mayor']),
                $V('columnas', 'Boyacá y total nacional por año', 'cti_uso_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá', 'Total nacional']]], 'ignorar' => ['Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Evolución por departamento', 'cti_uso_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'formato' => $pct, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Cabecera y zona rural por departamento', 'cti_uso_internet', ['x' => 'Año', 'serie' => 'Zona', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Zona'], 'formato' => $pct, 'ancho' => 12]),
                $V('matriz', 'Tabla de valores', 'cti_uso_internet', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de personas')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Población campesina que usa Internet', 'slug' => 'campesinos-uso-internet',
            'descripcion' => 'Porcentaje de la población campesina de 15 años o más que usó Internet.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina). ' . $notaCabecera . ' El Excel no trae la frecuencia de uso.',
            'filtros' => [$F('Año', 'botones'), $F('Departamento', 'botones')],
            'visuales' => [
                $kpiTerr('cti_uso_internet_campesinos', 'Boyacá', 'Porcentaje de personas', $pct, ['mejor' => 'mayor']),
                $kpiTerr('cti_uso_internet_campesinos', 'Total nacional', 'Porcentaje de personas', $pct, ['mejor' => 'mayor']),
                $V('lineas', 'Evolución por departamento', 'cti_uso_internet_campesinos', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'formato' => $pct, 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el último año', 'cti_uso_internet_campesinos', ['x' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'ancho' => 4, 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('matriz', 'Tabla de valores', 'cti_uso_internet_campesinos', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de personas')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Sitios de uso de Internet', 'slug' => 'sitios-uso-internet',
            'descripcion' => 'Dónde usan Internet las personas que se conectan: hogar, trabajo, institución educativa y otros lugares. Una persona puede usarlo en varios sitios.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE. Respuesta múltiple: los porcentajes no suman 100.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $F('Departamento', 'botones'), $F('Lugar de uso', 'lista')],
            'visuales' => [
                $kpiTerr('cti_sitios_uso_internet', 'Boyacá', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · en el hogar', 'fijos' => [['col' => 'Lugar de uso', 'val' => ['En el hogar']], ['col' => 'Sexo', 'val' => ['Total']]], 'ignorar' => ['Lugar de uso'], 'mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_sitios_uso_internet', 'Boyacá', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · en el trabajo', 'fijos' => [['col' => 'Lugar de uso', 'val' => ['En el trabajo']], ['col' => 'Sexo', 'val' => ['Total']]], 'ignorar' => ['Lugar de uso'], 'ancho' => 4]),
                $kpiTerr('cti_sitios_uso_internet', 'Boyacá', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · en la institución educativa', 'fijos' => [['col' => 'Lugar de uso', 'val' => ['En la institución educativa']], ['col' => 'Sexo', 'val' => ['Total']]], 'ignorar' => ['Lugar de uso'], 'ancho' => 4]),
                $V('barras', 'Boyacá: lugar de uso de Internet', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Total']]], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: hombres y mujeres', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'serie' => 'Sexo', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Hombres', 'Mujeres']]], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('columnas', 'Lugar de uso por departamento', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Sexo', 'val' => ['Total']]], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12]),
                $V('columnas', 'Boyacá: evolución por lugar', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'serie' => 'Año', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Total']]], 'ignorar' => ['Departamento', 'Año'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Hogares sin Internet: razones', 'slug' => 'razones-hogar-sin-internet',
            'descripcion' => 'Razón principal por la que los hogares no tienen conexión a Internet.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE. Porcentaje de los hogares sin Internet; cada hogar da una sola razón principal.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $F('Departamento', 'botones'), $F('Razón', 'lista')],
            'visuales' => [
                $kpiTerr('cti_razones_hogar_sin_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · es muy costoso', 'fijos' => [['col' => 'Razón', 'val' => ['Es muy costoso']]], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiTerr('cti_razones_hogar_sin_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · no lo considera necesario', 'fijos' => [['col' => 'Razón', 'val' => ['No lo considera necesario']]], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiTerr('cti_razones_hogar_sin_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · no sabe usarlo', 'fijos' => [['col' => 'Razón', 'val' => ['No sabe usarlo']]], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $V('barras', 'Boyacá: razón principal', 'cti_razones_hogar_sin_internet', ['x' => 'Razón', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: cabecera y zona rural', 'cti_razones_hogar_sin_internet', ['x' => 'Razón', 'serie' => 'Zona', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Departamento', 'Zona'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Razón principal por departamento', 'cti_razones_hogar_sin_internet', ['x' => 'Razón', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
                $V('lineas', 'Evolución de la razón principal en Boyacá', 'cti_razones_hogar_sin_internet', ['x' => 'Año', 'serie' => 'Razón', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento', 'Año'], 'top_series' => 5, 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Personas que no usan Internet: razones', 'slug' => 'razones-no-uso-internet',
            'descripcion' => 'Razón principal por la que las personas de 5 años o más no usaron Internet, por sexo y zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE. Porcentaje de las personas que no usaron Internet; cada persona da una sola razón principal.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $F('Departamento', 'botones'), $F('Razón', 'lista')],
            'visuales' => [
                $kpiTerr('cti_razones_no_uso_internet', 'Boyacá', 'Total', $pct, ['titulo' => 'Boyacá · no sabe usarlo', 'fijos' => [['col' => 'Razón', 'val' => ['No sabe usarlo']]], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiTerr('cti_razones_no_uso_internet', 'Boyacá', 'Total', $pct, ['titulo' => 'Boyacá · no lo considera necesario', 'fijos' => [['col' => 'Razón', 'val' => ['No lo considera necesario']]], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiTerr('cti_razones_no_uso_internet', 'Boyacá', 'Total', $pct, ['titulo' => 'Boyacá · es muy costoso', 'fijos' => [['col' => 'Razón', 'val' => ['Es muy costoso']]], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $V('barras', 'Boyacá: razón principal', 'cti_razones_no_uso_internet', ['x' => 'Razón', 'medidas' => [$M('Total')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: hombres y mujeres', 'cti_razones_no_uso_internet', ['x' => 'Razón', 'medidas' => [$M('Hombres'), $M('Mujeres')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Hombres y mujeres por departamento', 'cti_razones_no_uso_internet', ['x' => 'Razón', 'dividir' => 'Departamento', 'medidas' => [$M('Hombres'), $M('Mujeres')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio de Ciencia, Tecnología e Innovación',
        'descripcion' => 'Propiedad industrial, posgrados y revistas científicas de Boyacá, y el acceso, la conectividad y el uso de las TIC frente al país y la región. Filtre, compare y descargue los datos.',
        'activo' => 0, // sin publicar: solo lo ve el equipo con sesión en el CMS (se publica en CMS › Tableros de datos › Ajustes)
        'en_micrositio' => 0,
    ],
    'excel' => $excel,
    'datasets' => $datasets,
    'categorias' => $categorias,
];
