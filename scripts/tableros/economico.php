<?php
/**
 * Definición inicial del tablero del Observatorio Económico.
 * Reproduce (y amplía) el Power BI «Dimensión económica»: 27 páginas → 7
 * categorías con 21 páginas, filtros cruzados, mapas municipales y descargas.
 *
 * Se usa con scripts/tableros_semilla.php, que lee las hojas del libro
 * «BASE DX OBS ECONÓMICO.xlsx», arma los conjuntos de datos y escribe la
 * semilla en website/data/tableros/semilla/. Después todo se administra
 * desde el CMS (Tableros de datos); este archivo es solo el punto de partida.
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
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);

$departamentosRegion = ['Boyacá', 'Cundinamarca', 'Santander', 'Norte de Santander'];

// ---------------------------------------------------------------- conjuntos de datos
$datasets = [
    ['slug' => 'pob_monetaria', 'nombre' => 'Pobreza monetaria · región Centro Oriente', 'hoja' => 'Pob Monetaria',
        'fuente' => 'DANE · Gran Encuesta Integrada de Hogares (GEIH), pobreza monetaria departamental',
        'columnas' => [$c('Departamento'), $c('Indicador', 'texto', 'Variable'), $c('Año', 'anio'), $c('Valor', 'numero', 'Total'), $c('Unidad', 'texto', 'Unidad de medida')]],
    ['slug' => 'pob_monetaria_sexo', 'nombre' => 'Pobreza monetaria según sexo', 'hoja' => 'Pob Monetario sexo',
        'fuente' => 'DANE · GEIH, pobreza monetaria según sexo de la persona',
        'columnas' => [$c('Departamento'), $c('Indicador', 'texto', 'Variable', ['valores' => ['Incidencia de la Pobreza Monetaria Extrema' => 'Incidencia de la pobreza monetaria extrema', 'Incidencia de la Pobreza Monetaria Segun' => 'Incidencia de la pobreza monetaria']]), $c('Año', 'anio'), $c('Sexo'), $c('Valor', 'numero', 'Total')]],
    ['slug' => 'pob_multidimensional', 'nombre' => 'Pobreza multidimensional por privación', 'hoja' => 'Pob Multidimensional',
        'fuente' => 'DANE · Índice de Pobreza Multidimensional (IPM) departamental',
        'columnas' => [$c('Departamento'), $c('Privación', 'texto', 'Variable'), $c('Año', 'anio'), $c('Total', 'numero'), $c('Cabeceras', 'numero'), $c('Centros poblados y rural disperso', 'numero')]],
    ['slug' => 'pob_multidimensional_sexo', 'nombre' => 'Pobreza multidimensional según sexo', 'hoja' => 'Pob Multidimensional sexo',
        'fuente' => 'DANE · Índice de Pobreza Multidimensional (IPM) según sexo',
        'columnas' => [$c('Departamento'), $c('Indicador', 'texto', 'Variable', ['valores' => ['Incidencia de Pobreza Multidimensional según sexo de la persona' => 'Según sexo de la persona', 'Incidencia de Pobreza Multidimensional según sexo del jefe' => 'Según sexo del jefe de hogar']]), $c('Año', 'anio'), $c('Sexo'), $c('Valor', 'numero', 'Total')]],
    ['slug' => 'turismo', 'nombre' => 'Encuesta a visitantes · puntos de información turística', 'hoja' => 'TURISMO',
        'fuente' => 'Secretaría de Turismo de Boyacá · encuesta en puntos de información turística',
        'columnas' => [
            $c('Punto de información', 'texto', 'PUNTO DE INFORMACIoN'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'nombre mes'),
            $c('Semestre', 'texto', 'semestre'), $c('Año', 'anio', 'AÑO'), $c('País de procedencia', 'texto', 'PAIS DE PROCEDENCIA'),
            $c('Ciudad de procedencia', 'texto', 'CIUDAD DE PROCEDENCIA'), $c('Destino principal', 'texto', 'CIUDAD DE DESTINO 1'),
            $c('Código DANE destino', 'texto', 'Cod mun des 1'), $c('Sexo', 'texto', 'SEXO'), $c('Motivo del viaje', 'texto', 'Agrupar motivo viaje'),
            $c('Días de permanencia', 'numero', 'TIEMPO DE PERMANENCIA EN DIAS'), $c('Alojamiento', 'texto', 'agrup tipo alojamiento'),
            $c('Transporte', 'texto', 'Agru tipo transporte'), $c('Presupuesto', 'texto', 'PRESUPUESTO'), $c('Orden presupuesto', 'numero', 'AGRUP PRESUPUESTO'),
            $c('Satisfacción', 'texto', 'satisfacción'), $c('Calificación de satisfacción', 'numero', 'RESULTADO SATISFACCIÓN'), $c('Viajeros', 'numero', 'CANTIDAD DE VIAJEROS'),
        ]],
    ['slug' => 'agricola', 'nombre' => 'Evaluaciones agropecuarias municipales · cultivos', 'hoja' => 'Agricola',
        'fuente' => 'UPRA · Evaluaciones Agropecuarias Municipales (EVA)',
        'columnas' => [
            $c('Código DANE municipio', 'texto', 'Código Dane municipio'), $c('Municipio'), $c('Provincia'), $c('Cultivo'),
            $c('Grupo de cultivo', 'texto', 'Grupo cultivo'), $c('Ciclo del cultivo'), $c('Estado físico del cultivo'), $c('Año', 'anio'), $c('Periodo'),
            $c('Área sembrada (ha)', 'numero'), $c('Área cosechada (ha)', 'numero'), $c('Producción (t)', 'numero'),
        ]],
    ['slug' => 'pecuario_inventario', 'nombre' => 'Inventario pecuario municipal', 'hoja' => 'Inventario Pecuario',
        'fuente' => 'ICA · Censo pecuario nacional',
        'columnas' => [$c('Provincia'), $c('Municipio'), $c('Código DANE municipio', 'texto', 'Código Dane municipio'), $c('Año', 'anio'),
            $c('Especie', 'texto', 'Tipo Base Pecuaria', ['valores' => ['Inventario Bovino' => 'Bovinos', 'Inventario Bufalino' => 'Bufalinos, caprinos, ovinos y equinos', 'Inventario Aves' => 'Aves', 'Inventario Porcinos' => 'Porcinos']]),
            $c('Categoría', 'texto', 'Tipo Bovino'), $c('Animales', 'numero', 'Total')]],
    ['slug' => 'pecuario_predios', 'nombre' => 'Predios pecuarios municipales', 'hoja' => 'Predios Pecuario',
        'fuente' => 'ICA · Censo pecuario nacional',
        'columnas' => [$c('Provincia'), $c('Municipio'), $c('Código DANE municipio', 'texto', 'Código Dane municipio'), $c('Año', 'anio'),
            $c('Tipo de predio', 'texto', 'Tipo Predio'), $c('Predios', 'numero', 'Total')]],
    ['slug' => 'sacrificio_bovino', 'nombre' => 'Sacrificio de ganado bovino', 'hoja' => 'Sacrificio Bovino',
        'fuente' => 'DANE · Encuesta de Sacrificio de Ganado (ESAG)',
        'columnas' => [$c('Provincia'), $c('Municipio'), $c('Código DANE municipio', 'texto', 'Código Dane municipio'), $c('Año', 'anio'),
            $c('Mes (número)', 'numero', 'No. Mes'), $c('Mes'), $c('Cabezas', 'numero', 'Total')]],
    ['slug' => 'exportaciones_mineras', 'nombre' => 'Exportaciones mineras de Boyacá', 'hoja' => 'Exportaciones',
        'fuente' => 'DANE · DIAN, exportaciones por subpartida arancelaria',
        'columnas' => [$c('Año', 'anio', 'Año de Fecha'), $c('Subpartida'), $c('País de destino', 'texto', 'País destino'), $c('Producto', 'texto', 'Tipo'),
            $c('Cantidad', 'numero', 'Valor'), $c('Unidad', 'texto', 'Equivalencia'), $c('FOB (USD)', 'numero', 'FOB dólares'), $c('FOB (pesos)', 'numero', 'FOB_Pesos')]],
    ['slug' => 'importaciones_mineras', 'nombre' => 'Importaciones de minerales hacia Boyacá', 'hoja' => 'Importaciones',
        'fuente' => 'DANE · DIAN, importaciones por subpartida arancelaria',
        'columnas' => [$c('Año', 'anio'), $c('Subpartida'), $c('País de origen', 'texto', 'País origen'), $c('Producto', 'texto', 'Tipo Material'),
            $c('CIF (USD)', 'numero', 'CIF dólares'), $c('CIF (pesos)', 'numero', 'CIF pesos'), $c('Kilos netos', 'numero', 'Kilos Netos')]],
    ['slug' => 'balanza_comercial', 'nombre' => 'Balanza comercial de Colombia', 'hoja' => 'BALANZA COMERCIAL',
        'fuente' => 'DANE · DIAN, balanza comercial (millones de dólares FOB)',
        'columnas' => [$c('Año', 'anio'), $c('Exportaciones', 'numero'), $c('Importaciones', 'numero'), $c('Balanza', 'numero'), $c('Unidad', 'texto', 'UNIDAD DE MEDIDA')]],
    ['slug' => 'hidrocarburos_produccion', 'nombre' => 'Producción fiscalizada de hidrocarburos', 'hoja' => 'Producción Hidrocarburo',
        'fuente' => 'Ministerio de Minas y Energía · ANH, producción fiscalizada por campo',
        'columnas' => [
            $c('Producto', 'texto', 'Descripción', ['valores' => ['PRODUCCION FISCALIZADA DE GAS' => 'Gas (millones de pies cúbicos por día)', 'PRODUCCION FISCALIZADA DE PETROLEO' => 'Petróleo (barriles por día)']]),
            $c('Año', 'anio'), $c('Municipio'), $c('Provincia', 'texto', 'PROVINCIA'), $c('Operadora'), $c('Campo'), $c('Contrato'),
            $c('Mes (número)', 'numero', 'Cod mes'), $c('Mes', 'texto', 'mes frac'), $c('Producción', 'numero', 'Valor'),
            ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Mes (número)']],
        ]],
    ['slug' => 'minerales_produccion', 'nombre' => 'Producción de minerales por municipio', 'hoja' => 'Producción Minerales',
        'fuente' => 'Agencia Nacional de Minería · producción y regalías por mineral',
        'columnas' => [$c('Año', 'anio'), $c('Mineral'), $c('Grupo de mineral', 'texto', 'Tipo Mineral'), $c('Unidad'), $c('Municipio'), $c('Provincia'), $c('Producción', 'numero', 'Valor')]],
    ['slug' => 'accidentalidad_minera', 'nombre' => 'Emergencias y accidentes mineros', 'hoja' => 'Accidentalidad Mínera',
        'fuente' => 'Agencia Nacional de Minería · Grupo de Seguridad y Salvamento Minero',
        'columnas' => [
            $c('Año', 'anio'), $c('Mes'), $c('Mes (número)', 'numero', 'Cod mes'), $c('Semestre'), $c('Provincia'), $c('Municipio', 'texto', 'Nombre Municipio'),
            $c('Mineral', 'texto', 'Mineral explotado en la mina del accidente'), $c('Modalidad'), $c('Estado jurídico', 'texto', 'Estado Jurídico de las labores mineras donde se presento el accidente'),
            $c('Método de explotación', 'texto', 'Método de Explotación'), $c('Tipo de accidente', 'texto', 'Agrup Tipo Accidente'), $c('Clase de accidente'),
            $c('Emergencias', 'numero', 'Numero de Emergencias'), $c('Personas involucradas', 'numero', 'Número de personas involucradas en el accidente'),
            $c('Afectados sin lesiones', 'numero', 'Número de afectados sin lesiones físicas'), $c('Heridos', 'numero', 'Número de heridos'), $c('Fallecidos', 'numero', 'Número de fallecidos'),
        ]],
    ['slug' => 'ecv', 'nombre' => 'Encuesta Nacional de Calidad de Vida (ECV)', 'hoja' => 'ECV',
        'fuente' => 'DANE · Encuesta Nacional de Calidad de Vida (ECV)',
        'columnas' => [$c('Categoría'), $c('Pregunta', 'texto', 'Descripción'), $c('Respuesta', 'texto', 'Clasificación'), $c('Departamento'), $c('Área'),
            $c('Valor', 'numero'), $c('Año', 'anio'), $c('Rango de edad', 'texto', 'Rango edad'), $c('Unidad', 'texto', 'Unidad de medida')]],
    ['slug' => 'ecv_campesina', 'nombre' => 'Calidad de vida de la población campesina', 'hoja' => 'ECV HCAMP',
        'fuente' => 'DANE · ECV, módulo de población campesina',
        'columnas' => [$c('Departamento', 'texto', 'DEPARTAMENTO'), $c('Año', 'anio', 'AÑO'), $c('Valor', 'numero', 'VALOR'), $c('Unidad', 'texto', 'UNIDAD'),
            $c('Respuesta', 'texto', 'CATEGORIA'), $c('Pregunta', 'texto', 'INDICADOR'), $c('Sexo', 'texto', 'SEXO'), $c('Orden respuesta', 'numero', 'CONS CAT')]],
    ['slug' => 'desempeno_municipal', 'nombre' => 'Medición de Desempeño Municipal (MDM)', 'hoja' => 'Ind Desempeño Mun',
        'fuente' => 'DNP · Medición de Desempeño Municipal (MDM)',
        'columnas' => [$c('Año', 'anio'), $c('Municipio'), $c('Grupo de capacidades', 'texto', 'Grupo de Capacidades iniciales'),
            $c('Movilización de recursos', 'numero'), $c('Ejecución de recursos', 'numero'), $c('Gobierno abierto', 'numero'), $c('Ordenamiento territorial', 'numero', 'Ordenamiento recursos'),
            $c('Componente de gestión', 'numero'), $c('Educación', 'numero'), $c('Salud', 'numero'), $c('Servicios públicos', 'numero'), $c('Seguridad', 'numero'),
            $c('Componente de resultados', 'numero'), $c('MDM', 'numero', 'Medición de Desempeño Municipal')]],
    ['slug' => 'desempeno_fiscal', 'nombre' => 'Índice de Desempeño Fiscal municipal (IDF)', 'hoja' => 'IDF Municipios',
        'fuente' => 'DNP · Índice de Desempeño Fiscal (nueva metodología)',
        'columnas' => [$c('Año', 'anio'), $c('Código DANE', 'texto', 'Código'), $c('Municipio'), $c('Provincia'), $c('Categoría', 'texto', 'Categorías'),
            $c('IDF', 'numero', 'Nuevo IDF'), $c('IDF sin bonos', 'numero', 'Nuevo IDF (sin bonos)'), $c('Rango'), $c('Orden rango', 'numero', 'Cod Rango'),
            $c('Dependencia de transferencias', 'numero', 'Dependencia de las Transferencias'), $c('Relevancia FBK fijo', 'numero'), $c('Endeudamiento', 'numero', 'Endeudamiento (Total)'),
            $c('Ahorro corriente', 'numero', 'Ahorro Corriente'), $c('Balance primario', 'numero', 'Balance Primario'),
            $c('Capacidad de programación y recaudo', 'numero', 'Capacidad de programación y recaudo de ingresos'),
            $c('Capacidad de ejecución de inversión', 'numero', 'Capacidad de Ejecución de Inversión')]],
    ['slug' => 'ingresos_municipales', 'nombre' => 'Ingresos de los municipios', 'hoja' => 'Ingresos totales Mun',
        'fuente' => 'DNP · Consolidador de Información Fiscal y Financiera Territorial (CIFFIT)',
        'columnas' => [$c('Año', 'anio'), $c('Código DANE', 'texto', 'Código Municipio'), $c('Municipio', 'texto', 'Entidad'), $c('Provincia'),
            $c('Ingresos totales', 'numero', 'Ingresos Totales'), $c('Ingresos corrientes', 'numero', 'Ingresos Corrientes'), $c('Ingresos tributarios', 'numero'),
            $c('Predial', 'numero'), $c('Industria y comercio', 'numero'), $c('Sobretasa a la gasolina', 'numero'), $c('Otros ingresos tributarios', 'numero'),
            $c('Ingresos no tributarios', 'numero', 'Ingresos No Tributarios'), $c('Transferencias corrientes', 'numero'), $c('Ingresos de capital', 'numero', 'Ingresos de Capital'),
            $c('Regalías', 'numero'), $c('Transferencias nacionales', 'numero'), $c('Cofinanciación', 'numero')]],
    ['slug' => 'gastos_municipales', 'nombre' => 'Gastos de los municipios', 'hoja' => 'Gastos Funcionamiento Mun',
        'fuente' => 'DNP · Consolidador de Información Fiscal y Financiera Territorial (CIFFIT)',
        'columnas' => [$c('Año', 'anio'), $c('Código DANE', 'texto', 'Código Municipio'), $c('Municipio', 'texto', 'Entidad'), $c('Provincia', 'texto', 'Provincias'),
            $c('Gastos totales', 'numero', 'GASTOS TOTALES'), $c('Gastos corrientes', 'numero', 'Gastos Corrientes'), $c('Gastos de funcionamiento', 'numero'),
            $c('Servicios personales', 'numero'), $c('Gastos generales', 'numero'), $c('Transferencias pagadas', 'numero'), $c('Intereses de la deuda', 'numero', 'Intereses de la deuda pública')]],
    ['slug' => 'pib_departamental', 'nombre' => 'Producto Interno Bruto departamental', 'hoja' => 'PIB',
        'fuente' => 'DANE · Cuentas nacionales departamentales (base 2015)',
        'columnas' => [
            $c('Medición', 'texto', 'Categoría', ['valores' => ['Producto Interno Bruto - PIB a precios corrientes' => 'PIB a precios corrientes', 'Producto Interno Bruto - PIB a precios constantes' => 'PIB a precios constantes', 'Producto Interno Bruto - PIB por habitante' => 'PIB por habitante']]),
            $c('Unidad', 'texto', 'Subcategoría'), $c('Departamento'), $c('Año', 'anio'), $c('Valor', 'numero', 'PIB')]],
    ['slug' => 'pib_actividad', 'nombre' => 'PIB por actividad económica', 'hoja' => 'PIB POR ACTIVIDAD ECO',
        'fuente' => 'DANE · Cuentas nacionales departamentales, series encadenadas de volumen (año de referencia 2015)',
        'columnas' => [
            $c('Actividad económica', 'texto', 'ACTIVIDADES ECONÓMICAS', ['valores' => [
                'Actividades artísticas' => 'Artes, entretenimiento y otros servicios', 'Actividades financieras' => 'Financieras y de seguros',
                'Actividades inmobiliarias' => 'Inmobiliarias', 'Actividades profesionales' => 'Profesionales, científicas y técnicas',
                'Administración pública' => 'Administración pública, educación y salud', 'Agricultura' => 'Agropecuario, silvicultura y pesca',
                'Comercio al por mayor' => 'Comercio, transporte, alojamiento y comida', 'Explotación de minas' => 'Minas y canteras',
                'Industrias manufactureras' => 'Industria manufacturera', 'PIB DEPARTAMENTAL' => 'PIB departamental',
                'Suministro de electricidad' => 'Electricidad, gas y agua', 'Valor agregado bruto' => 'Valor agregado bruto',
            ]]),
            $c('Departamento'), $c('Año', 'anio'), $c('Valor', 'numero', 'PIB')]],
    ['slug' => 'idc', 'nombre' => 'Índice Departamental de Competitividad (IDC)', 'hoja' => 'IDC- CONSOLIDADO',
        'fuente' => 'Consejo Privado de Competitividad · Universidad del Rosario, IDC',
        'columnas' => [$c('Departamento', 'texto', 'Dpto'), $c('Año', 'anio'), $c('Factor', 'texto', 'Nombre factor'), $c('Pilar'), $c('Subpilar', 'texto', 'Nombre subpilar'),
            $c('Código', 'texto', 'Codigo'), $c('Indicador', 'texto', 'Nombre'), $c('Puntaje', 'numero', 'Valor')]],
];

// ---------------------------------------------------------------- páginas
$kpiDepto = function (string $ds, string $depto, string $col, array $fmt, array $extra = []) use ($V, $M) {
    return $V('kpi', $depto, $ds, array_merge([
        'medidas' => [$M($col, 'suma')],
        'fijos' => [['col' => 'Departamento', 'val' => [$depto]]],
        'ignorar' => ['Departamento'],
        'comparar' => 'Año', 'formato' => $fmt, 'ancho' => 3,
    ], $extra));
};

$categorias = [];

// 1. Pobreza ------------------------------------------------------------
$categorias[] = ['nombre' => 'Pobreza', 'slug' => 'pobreza', 'icono' => 'fa-hand-holding-dollar',
    'descripcion' => 'Pobreza monetaria y multidimensional de Boyacá frente a la región Centro Oriente.',
    'paginas' => [
        ['titulo' => 'Pobreza monetaria', 'slug' => 'monetaria',
            'descripcion' => 'Incidencia, brecha, Gini, ingreso per cápita y líneas de pobreza. Seleccione el indicador para cambiar todas las gráficas.',
            'nota_fuente' => 'DANE · GEIH. Los indicadores en porcentaje se comparan en puntos porcentuales (pp).',
            'filtros' => [$F('Indicador', 'lista', false, 'Incidencia de la Pobreza Monetaria'), $F('Departamento', 'botones', true, 'todos'), $F('Año', 'botones', true, 'todos')],
            'visuales' => [
                $kpiDepto('pob_monetaria', 'Boyacá', 'Valor', ['dec' => 1], ['unidad_col' => 'Unidad', 'mejor' => 'menor']),
                $kpiDepto('pob_monetaria', 'Cundinamarca', 'Valor', ['dec' => 1], ['unidad_col' => 'Unidad', 'mejor' => 'menor']),
                $kpiDepto('pob_monetaria', 'Santander', 'Valor', ['dec' => 1], ['unidad_col' => 'Unidad', 'mejor' => 'menor']),
                $kpiDepto('pob_monetaria', 'Norte de Santander', 'Valor', ['dec' => 1], ['unidad_col' => 'Unidad', 'mejor' => 'menor']),
                $V('lineas', 'Evolución por departamento', 'pob_monetaria', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Valor')], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el último año', 'pob_monetaria', ['x' => 'Departamento', 'medidas' => [$M('Valor')], 'ultimo' => 'Año', 'orden' => 'desc', 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 4, 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('matriz', 'Tabla de valores', 'pob_monetaria', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Valor')], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Pobreza monetaria según sexo', 'slug' => 'monetaria-sexo',
            'descripcion' => 'Incidencia de la pobreza monetaria y la pobreza extrema en hombres y mujeres.',
            'nota_fuente' => 'DANE · GEIH, pobreza monetaria según sexo de la persona.',
            'filtros' => [$F('Indicador', 'botones', false, 'Incidencia de la pobreza monetaria'), $F('Departamento', 'botones', true, 'todos'), $F('Año', 'botones', true, 'todos')],
            'visuales' => [
                $V('kpi', 'Mujeres en Boyacá', 'pob_monetaria_sexo', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Mujer']]], 'ignorar' => ['Departamento'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 3]),
                $V('kpi', 'Hombres en Boyacá', 'pob_monetaria_sexo', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Hombre']]], 'ignorar' => ['Departamento'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 3]),
                $V('lineas', 'Boyacá: mujeres y hombres', 'pob_monetaria_sexo', ['x' => 'Año', 'serie' => 'Sexo', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'formato' => $pct, 'ancho' => 6, 'alto' => 's']),
                $V('columnas', 'Comparación por departamento y sexo', 'pob_monetaria_sexo', ['x' => 'Año', 'serie' => 'Sexo', 'dividir' => 'Departamento', 'medidas' => [$M('Valor')], 'formato' => $pct, 'ancho' => 12]),
            ]],
        ['titulo' => 'Pobreza multidimensional', 'slug' => 'multidimensional',
            'descripcion' => 'Porcentaje de hogares con cada privación del IPM, en cabeceras y en centros poblados y rural disperso.',
            'nota_fuente' => 'DANE · IPM. 2020: operación afectada por la pandemia; 2021: cambio en el marco muestral.',
            'filtros' => [$F('Privación', 'lista', false, 'Trabajo informal'), $F('Departamento', 'botones', true, 'todos'), $F('Año', 'botones', true, 'todos')],
            'visuales' => [
                $V('kpi', 'Boyacá · total', 'pob_multidimensional', ['medidas' => [$M('Total')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 4]),
                $V('kpi', 'Boyacá · cabeceras', 'pob_multidimensional', ['medidas' => [$M('Cabeceras')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 4]),
                $V('kpi', 'Boyacá · rural', 'pob_multidimensional', ['subtitulo' => 'Centros poblados y rural disperso', 'medidas' => [$M('Centros poblados y rural disperso')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 4]),
                $V('columnas', 'Cabeceras frente a zona rural, por departamento', 'pob_multidimensional', ['x' => 'Año', 'dividir' => 'Departamento', 'medidas' => [$M('Cabeceras'), $M('Centros poblados y rural disperso', 'suma', 'Rural')], 'formato' => $pct, 'ancho' => 12]),
                $V('columnas', 'Total por año y departamento', 'pob_multidimensional', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Total')], 'formato' => $pct, 'ancho' => 8]),
                $V('barras', 'Privaciones de Boyacá en el último año', 'pob_multidimensional', ['x' => 'Privación', 'medidas' => [$M('Total')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Privación', 'Departamento'], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'ancho' => 4, 'alto' => 'l', 'nota' => 'Muestra todas las privaciones; el resaltado es la seleccionada.', 'resaltar_filtro' => 'Privación']),
            ]],
        ['titulo' => 'Pobreza multidimensional según sexo', 'slug' => 'multidimensional-sexo',
            'descripcion' => 'Incidencia del IPM según el sexo de la persona y del jefe de hogar.',
            'nota_fuente' => 'DANE · IPM según sexo.',
            'filtros' => [$F('Indicador', 'botones', false, 'primero'), $F('Departamento', 'botones', true, 'todos'), $F('Año', 'botones', true, 'todos'), $F('Sexo', 'botones', true, 'todos')],
            'visuales' => [
                $V('kpi', 'Mujeres en Boyacá', 'pob_multidimensional_sexo', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Mujer']]], 'ignorar' => ['Departamento', 'Sexo'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 3]),
                $V('kpi', 'Hombres en Boyacá', 'pob_multidimensional_sexo', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Sexo', 'val' => ['Hombre']]], 'ignorar' => ['Departamento', 'Sexo'], 'comparar' => 'Año', 'formato' => $pct, 'mejor' => 'menor', 'ancho' => 3]),
                $V('lineas', 'Boyacá: mujeres y hombres', 'pob_multidimensional_sexo', ['x' => 'Año', 'serie' => 'Sexo', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']]], 'ignorar' => ['Departamento'], 'formato' => $pct, 'ancho' => 6, 'alto' => 's']),
                $V('columnas', 'Comparación por departamento y sexo', 'pob_multidimensional_sexo', ['x' => 'Año', 'serie' => 'Sexo', 'dividir' => 'Departamento', 'medidas' => [$M('Valor')], 'formato' => $pct, 'ancho' => 12]),
            ]],
    ]];

// 2. Turismo -------------------------------------------------------------
$filtrosTurismo = [$F('Año', 'botones', true, 'todos'), $F('Mes', 'lista', true, 'todos'), $F('Punto de información', 'lista'), $F('País de procedencia', 'lista'), $F('Destino principal', 'lista')];
$kpisTurismo = [
    $V('kpi', 'Encuestas', 'turismo', ['medidas' => [$M('Año', 'conteo')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-clipboard-list']),
    $V('kpi', 'Viajeros representados', 'turismo', ['medidas' => [$M('Viajeros')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-people-group']),
    $V('kpi', 'Permanencia promedio', 'turismo', ['medidas' => [$M('Días de permanencia', 'promedio')], 'formato' => ['dec' => 1, 'suf' => ' días'], 'ancho' => 3, 'icono' => 'fa-bed']),
    $V('kpi', 'Satisfacción promedio', 'turismo', ['medidas' => [$M('Calificación de satisfacción', 'promedio')], 'formato' => ['dec' => 1, 'suf' => ' / 10'], 'ancho' => 3, 'icono' => 'fa-face-smile']),
];
$categorias[] = ['nombre' => 'Turismo', 'slug' => 'turismo', 'icono' => 'fa-plane-departure',
    'descripcion' => 'Perfil, motivos y satisfacción de los visitantes atendidos en los puntos de información turística.',
    'paginas' => [
        ['titulo' => 'Perfil del visitante', 'slug' => 'perfil',
            'descripcion' => 'Quién nos visita, de dónde viene y a qué municipios llega. Haga clic en una barra para filtrar el resto del tablero.',
            'nota_fuente' => 'Encuesta en puntos de información turística de Boyacá. Una fila = una encuesta; «viajeros» suma el grupo de viaje declarado.',
            'filtros' => $filtrosTurismo,
            'visuales' => array_merge($kpisTurismo, [
                $V('barras', 'Municipio de destino principal', 'turismo', ['x' => 'Destino principal', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Destinos en el mapa de Boyacá', 'turismo', ['x' => 'Código DANE destino', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'País de procedencia', 'turismo', ['x' => 'País de procedencia', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'top' => 10, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Ciudad de procedencia', 'turismo', ['x' => 'Ciudad de procedencia', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'top' => 10, 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Sexo del encuestado', 'turismo', ['x' => 'Sexo', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Encuestas por punto de información', 'turismo', ['x' => 'Punto de información', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ])],
        ['titulo' => 'Viaje y satisfacción', 'slug' => 'viaje',
            'descripcion' => 'Motivo del viaje, alojamiento, transporte, presupuesto y satisfacción.',
            'nota_fuente' => 'Encuesta en puntos de información turística de Boyacá.',
            'filtros' => $filtrosTurismo,
            'visuales' => array_merge($kpisTurismo, [
                $V('barras', 'Motivo del viaje', 'turismo', ['x' => 'Motivo del viaje', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Tipo de alojamiento', 'turismo', ['x' => 'Alojamiento', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Medio de transporte', 'turismo', ['x' => 'Transporte', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Presupuesto del viaje', 'turismo', ['x' => 'Presupuesto', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden_col' => 'Orden presupuesto', 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Calificación de satisfacción', 'turismo', ['x' => 'Satisfacción', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden_col' => 'Calificación de satisfacción', 'formato' => $ent, 'ancho' => 4]),
                $V('lineas', 'Encuestas por mes', 'turismo', ['x' => 'Mes', 'serie' => 'Año', 'medidas' => [$M('Año', 'conteo', 'Encuestas')], 'orden_col' => 'Mes (número)', 'ignorar' => ['Mes'], 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ])],
    ]];

// 3. Agropecuario ------------------------------------------------------------
$categorias[] = ['nombre' => 'Agropecuario', 'slug' => 'agropecuario', 'icono' => 'fa-tractor',
    'descripcion' => 'Producción agrícola por cultivo y municipio, inventario y predios pecuarios y sacrificio de ganado.',
    'paginas' => [
        ['titulo' => 'Producción agrícola', 'slug' => 'agricola',
            'descripcion' => 'Área sembrada, área cosechada y producción por cultivo, municipio y provincia.',
            'nota_fuente' => 'UPRA · Evaluaciones Agropecuarias Municipales. El rendimiento es la producción dividida por el área cosechada.',
            'filtros' => [$F('Año', 'botones', true, 'ultimo'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Grupo de cultivo', 'lista'), $F('Cultivo', 'lista')],
            'visuales' => [
                $V('kpi', 'Producción', 'agricola', ['medidas' => [$M('Producción (t)')], 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 3, 'icono' => 'fa-wheat-awn']),
                $V('kpi', 'Área sembrada', 'agricola', ['medidas' => [$M('Área sembrada (ha)')], 'formato' => ['dec' => 0, 'suf' => ' ha'], 'ancho' => 3, 'icono' => 'fa-seedling']),
                $V('kpi', 'Área cosechada', 'agricola', ['medidas' => [$M('Área cosechada (ha)')], 'formato' => ['dec' => 0, 'suf' => ' ha'], 'ancho' => 3, 'icono' => 'fa-basket-shopping']),
                $V('kpi', 'Rendimiento', 'agricola', ['medidas' => [$M('Producción (t)', 'razon', 'Rendimiento', ['div' => 'Área cosechada (ha)'])], 'formato' => ['dec' => 1, 'suf' => ' t/ha'], 'ancho' => 3, 'icono' => 'fa-gauge-high']),
                $V('mapa', 'Producción por municipio', 'agricola', ['x' => 'Código DANE municipio', 'medidas' => [$M('Producción (t)')], 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Producción por cultivo', 'agricola', ['x' => 'Cultivo', 'medidas' => [$M('Producción (t)')], 'orden' => 'desc', 'top' => 15, 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Área sembrada y cosechada por cultivo', 'agricola', ['x' => 'Cultivo', 'medidas' => [$M('Área sembrada (ha)'), $M('Área cosechada (ha)')], 'orden' => 'desc', 'top' => 12, 'formato' => ['dec' => 0, 'suf' => ' ha'], 'ancho' => 8]),
                $V('dona', 'Producción por ciclo del cultivo', 'agricola', ['x' => 'Ciclo del cultivo', 'medidas' => [$M('Producción (t)')], 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 4]),
                $V('barras', 'Producción por provincia', 'agricola', ['x' => 'Provincia', 'medidas' => [$M('Producción (t)')], 'orden' => 'desc', 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 6]),
                $V('lineas', 'Producción por año', 'agricola', ['x' => 'Año', 'medidas' => [$M('Producción (t)')], 'ignorar' => ['Año'], 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 6]),
            ]],
        ['titulo' => 'Cultivos por municipio', 'slug' => 'cultivos-municipio',
            'descripcion' => 'Tabla detallada: seleccione un municipio para ver todos sus cultivos.',
            'nota_fuente' => 'UPRA · Evaluaciones Agropecuarias Municipales.',
            'filtros' => [$F('Año', 'botones', true, 'ultimo'), $F('Provincia', 'lista'), $F('Municipio', 'lista', false, 'Tunja'), $F('Grupo de cultivo', 'lista')],
            'visuales' => [
                $V('columnas', 'Producción por cultivo en el municipio', 'agricola', ['x' => 'Cultivo', 'medidas' => [$M('Producción (t)')], 'orden' => 'desc', 'top' => 20, 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 12]),
                $V('tabla', 'Detalle por cultivo', 'agricola', ['columnas' => ['Municipio', 'Cultivo', 'Grupo de cultivo'], 'medidas' => [$M('Área sembrada (ha)'), $M('Área cosechada (ha)'), $M('Producción (t)'), $M('Producción (t)', 'razon', 'Rendimiento (t/ha)', ['div' => 'Área cosechada (ha)'])], 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Inventario pecuario', 'slug' => 'inventario-pecuario',
            'descripcion' => 'Número de animales por especie, categoría, municipio y provincia.',
            'nota_fuente' => 'ICA · Censo pecuario nacional.',
            'filtros' => [$F('Año', 'botones', true, 'ultimo'), $F('Especie', 'botones', false, 'Bovinos'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Animales', 'pecuario_inventario', ['medidas' => [$M('Animales')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-cow']),
                $V('kpi', 'Municipios con registro', 'pecuario_inventario', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('kpi', 'Promedio por municipio', 'pecuario_inventario', ['medidas' => [$M('Animales', 'suma_por', null, ['por' => ['Municipio'], 'promediar' => true])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-scale-balanced']),
                $V('mapa', 'Animales por municipio', 'pecuario_inventario', ['x' => 'Código DANE municipio', 'medidas' => [$M('Animales')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más animales', 'pecuario_inventario', ['x' => 'Municipio', 'medidas' => [$M('Animales')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por categoría', 'pecuario_inventario', ['x' => 'Categoría', 'medidas' => [$M('Animales')], 'orden' => 'desc', 'top' => 12, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Por provincia', 'pecuario_inventario', ['x' => 'Provincia', 'medidas' => [$M('Animales')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Evolución anual', 'pecuario_inventario', ['x' => 'Año', 'medidas' => [$M('Animales')], 'ignorar' => ['Año'], 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Predios pecuarios', 'slug' => 'predios-pecuarios',
            'descripcion' => 'Fincas y granjas con producción pecuaria por tipo de predio.',
            'nota_fuente' => 'ICA · Censo pecuario nacional.',
            'filtros' => [$F('Año', 'botones', true, 'ultimo'), $F('Tipo de predio', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Predios', 'pecuario_predios', ['medidas' => [$M('Predios')], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-house-flag']),
                $V('kpi', 'Municipios con predios', 'pecuario_predios', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-map-location-dot']),
                $V('barras', 'Por tipo de predio', 'pecuario_predios', ['x' => 'Tipo de predio', 'medidas' => [$M('Predios')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más predios', 'pecuario_predios', ['x' => 'Municipio', 'medidas' => [$M('Predios')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por provincia', 'pecuario_predios', ['x' => 'Provincia', 'medidas' => [$M('Predios')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Predios por municipio', 'pecuario_predios', ['x' => 'Código DANE municipio', 'medidas' => [$M('Predios')], 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Sacrificio de ganado bovino', 'slug' => 'sacrificio-bovino',
            'descripcion' => 'Cabezas de ganado bovino sacrificadas por mes, municipio y provincia.',
            'nota_fuente' => 'DANE · Encuesta de Sacrificio de Ganado (ESAG).',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Mes', 'lista')],
            'visuales' => [
                $V('kpi', 'Cabezas sacrificadas', 'sacrificio_bovino', ['medidas' => [$M('Cabezas')], 'formato' => $ent, 'comparar' => 'Año', 'ancho' => 4, 'icono' => 'fa-cow']),
                $V('kpi', 'Promedio mensual', 'sacrificio_bovino', ['medidas' => [$M('Cabezas', 'suma_por', null, ['por' => ['Año', 'Mes (número)'], 'promediar' => true])], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-calendar-days']),
                $V('kpi', 'Municipios con plantas', 'sacrificio_bovino', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-industry']),
                $V('lineas', 'Sacrificio por mes', 'sacrificio_bovino', ['x' => 'Mes', 'serie' => 'Año', 'medidas' => [$M('Cabezas')], 'orden_col' => 'Mes (número)', 'ignorar' => ['Mes'], 'formato' => $ent, 'ancho' => 12]),
                $V('barras', 'Por municipio', 'sacrificio_bovino', ['x' => 'Municipio', 'medidas' => [$M('Cabezas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por provincia', 'sacrificio_bovino', ['x' => 'Provincia', 'medidas' => [$M('Cabezas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// 4. Encuesta de calidad de vida -----------------------------------------------
$categorias[] = ['nombre' => 'Encuesta de calidad de vida', 'slug' => 'calidad-de-vida', 'icono' => 'fa-house-user',
    'descripcion' => 'Resultados de la ECV del DANE para Boyacá, la región y el total nacional, incluido el módulo campesino.',
    'paginas' => [
        ['titulo' => 'Calidad de vida', 'slug' => 'ecv',
            'descripcion' => 'Elija una categoría y una pregunta; las gráficas muestran la distribución de respuestas y su evolución.',
            'nota_fuente' => 'DANE · Encuesta Nacional de Calidad de Vida.',
            'filtros' => [$F('Categoría', 'lista', false, 'primero'), $F('Pregunta', 'lista', false, 'primero'), $F('Respuesta', 'lista', false, 'primero'),
                $F('Año', 'botones', false, 'ultimo'), $F('Departamento', 'botones', true, 'todos'), $F('Área', 'botones', false, 'primero'), $F('Rango de edad', 'lista', false, 'primero')],
            'visuales' => [
                $V('barras', 'Distribución de respuestas', 'ecv', ['x' => 'Respuesta', 'serie' => 'Departamento', 'medidas' => [$M('Valor', 'promedio')], 'ignorar' => ['Respuesta'], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 7, 'alto' => 'l']),
                $V('columnas', 'Evolución de la respuesta seleccionada', 'ecv', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Valor', 'promedio')], 'ignorar' => ['Año'], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 5, 'alto' => 'l']),
                $V('columnas', 'Cabecera frente a zona rural', 'ecv', ['x' => 'Departamento', 'serie' => 'Área', 'medidas' => [$M('Valor', 'promedio')], 'ignorar' => ['Área', 'Departamento'], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Población campesina', 'slug' => 'campesina',
            'descripcion' => 'Módulo de hogares y personas que se identifican como campesinas.',
            'nota_fuente' => 'DANE · ECV, módulo de población campesina.',
            'filtros' => [$F('Pregunta', 'lista', false, 'primero'), $F('Respuesta', 'lista', false, 'primero'), $F('Año', 'botones', false, 'ultimo'),
                $F('Departamento', 'botones', true, 'todos'), $F('Sexo', 'botones', false, 'primero')],
            'visuales' => [
                $V('barras', 'Distribución de respuestas', 'ecv_campesina', ['x' => 'Respuesta', 'serie' => 'Departamento', 'medidas' => [$M('Valor', 'promedio')], 'ignorar' => ['Respuesta'], 'orden_col' => 'Orden respuesta', 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 7, 'alto' => 'l']),
                $V('columnas', 'Evolución de la respuesta seleccionada', 'ecv_campesina', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Valor', 'promedio')], 'ignorar' => ['Año'], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 5, 'alto' => 'l']),
                $V('matriz', 'Tabla por departamento y año', 'ecv_campesina', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Valor', 'promedio')], 'ignorar' => ['Año'], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
    ]];

// 5. Variables macroeconómicas ------------------------------------------------
$categorias[] = ['nombre' => 'Variables macroeconómicas', 'slug' => 'macroeconomia', 'icono' => 'fa-chart-line',
    'descripcion' => 'PIB departamental, estructura productiva, competitividad y comercio exterior.',
    'paginas' => [
        ['titulo' => 'PIB departamental', 'slug' => 'pib',
            'descripcion' => 'Producto Interno Bruto a precios corrientes, constantes y por habitante. Elija la medición y la unidad.',
            'nota_fuente' => 'DANE · Cuentas nacionales departamentales. Los últimos años son provisionales o preliminares.',
            'filtros' => [$F('Medición', 'botones', false, 'PIB a precios corrientes'), $F('Unidad', 'lista', false, 'primero'), $F('Departamento', 'lista', true, $departamentosRegion), $F('Año', 'lista', true, 'todos')],
            'visuales' => [
                $kpiDepto('pib_departamental', 'Boyacá', 'Valor', ['dec' => 1], ['unidad_col' => 'Unidad', 'mejor' => 'mayor', 'ancho' => 4]),
                $V('kpi', 'Participación de Boyacá en el PIB nacional', 'pib_departamental', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Medición', 'val' => ['PIB a precios corrientes']], ['col' => 'Unidad', 'val' => ['Participación porcentual del producto interno bruto']]], 'ignorar' => ['Departamento', 'Medición', 'Unidad'], 'comparar' => 'Año', 'formato' => ['dec' => 2, 'suf' => '%'], 'ancho' => 4, 'icono' => 'fa-chart-pie']),
                $V('kpi', 'PIB por habitante en Boyacá', 'pib_departamental', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Medición', 'val' => ['PIB por habitante']]], 'ignorar' => ['Departamento', 'Medición', 'Unidad'], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => '$'], 'ancho' => 4, 'icono' => 'fa-user']),
                $V('lineas', 'Evolución por departamento', 'pib_departamental', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Valor')], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Ranking nacional en el último año', 'pib_departamental', ['x' => 'Departamento', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Departamento', 'excluir' => ['Total Nacional']]], 'ignorar' => ['Departamento'], 'ultimo' => 'Año', 'orden' => 'desc', 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 4, 'alto' => 'xl', 'resaltar' => 'Boyacá']),
                $V('matriz', 'Tabla de valores', 'pib_departamental', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Valor')], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'PIB por actividad económica', 'slug' => 'pib-actividad',
            'descripcion' => 'Qué actividades generan el valor agregado del departamento (miles de millones de pesos, volumen encadenado 2015).',
            'nota_fuente' => 'DANE · Cuentas nacionales departamentales por actividad, series encadenadas de volumen con año de referencia 2015.',
            'filtros' => [$F('Departamento', 'lista', false, 'Boyacá'), $F('Año', 'lista', false, 'ultimo'), $F('Actividad económica', 'lista')],
            'visuales' => [
                $V('kpi', 'PIB departamental', 'pib_actividad', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Actividad económica', 'val' => ['PIB departamental']]], 'ignorar' => ['Actividad económica'], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'suf' => ' mil M'], 'mejor' => 'mayor', 'ancho' => 6, 'icono' => 'fa-sack-dollar']),
                $V('kpi', 'Minas y canteras', 'pib_actividad', ['medidas' => [$M('Valor')], 'fijos' => [['col' => 'Actividad económica', 'val' => ['Minas y canteras']]], 'ignorar' => ['Actividad económica'], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'suf' => ' mil M'], 'mejor' => 'mayor', 'ancho' => 6, 'icono' => 'fa-gem']),
                $V('treemap', 'Composición del valor agregado', 'pib_actividad', ['x' => 'Actividad económica', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Actividad económica', 'excluir' => ['PIB departamental', 'Valor agregado bruto', 'Impuestos']]], 'formato' => ['dec' => 0, 'suf' => ' mil M'], 'ancho' => 7, 'alto' => 'l']),
                $V('barras', 'Valor agregado por actividad', 'pib_actividad', ['x' => 'Actividad económica', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Actividad económica', 'excluir' => ['PIB departamental', 'Valor agregado bruto', 'Impuestos']]], 'orden' => 'desc', 'formato' => ['dec' => 0, 'suf' => ' mil M'], 'ancho' => 5, 'alto' => 'l']),
                $V('lineas', 'Evolución de las principales actividades', 'pib_actividad', ['x' => 'Año', 'serie' => 'Actividad económica', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Actividad económica', 'excluir' => ['PIB departamental', 'Valor agregado bruto', 'Impuestos']]], 'ignorar' => ['Año'], 'top_series' => 6, 'formato' => ['dec' => 0, 'suf' => ' mil M'], 'ancho' => 12]),
            ]],
        ['titulo' => 'Competitividad (IDC)', 'slug' => 'competitividad',
            'descripcion' => 'Puntaje de 0 a 10 del Índice Departamental de Competitividad por pilar, frente a los departamentos vecinos.',
            'nota_fuente' => 'Consejo Privado de Competitividad · Universidad del Rosario. Puntajes de 0 a 10 (mayor es mejor).',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Departamento', 'botones', true, 'todos'), $F('Factor', 'lista')],
            'visuales' => [
                $V('kpi', 'Puntaje general de Boyacá', 'idc', ['medidas' => [$M('Puntaje', 'promedio')], 'fijos' => [['col' => 'Departamento', 'val' => ['Boyacá']], ['col' => 'Código', 'val' => ['IDC']]], 'ignorar' => ['Departamento', 'Factor'], 'comparar' => 'Año', 'formato' => ['dec' => 2, 'suf' => ' / 10'], 'mejor' => 'mayor', 'ancho' => 4, 'icono' => 'fa-trophy']),
                $V('barras', 'Puntaje general por departamento', 'idc', ['x' => 'Departamento', 'medidas' => [$M('Puntaje', 'promedio')], 'fijos' => [['col' => 'Código', 'val' => ['IDC']]], 'ignorar' => ['Factor'], 'orden' => 'desc', 'formato' => ['dec' => 2], 'ancho' => 8, 'alto' => 's', 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('columnas', 'Puntaje por pilar', 'idc', ['x' => 'Indicador', 'serie' => 'Departamento', 'medidas' => [$M('Puntaje', 'promedio')], 'fijos' => [['col' => 'Código', 'val' => ['INS', 'INF', 'TIC', 'AMB', 'SAL', 'EDU', 'EDS', 'NEG', 'LAB', 'FIN', 'TAM', 'SOF', 'INN']]], 'orden_col' => 'Pilar', 'formato' => ['dec' => 2], 'ancho' => 12, 'alto' => 'l']),
                $V('lineas', 'Evolución del puntaje general', 'idc', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Puntaje', 'promedio')], 'fijos' => [['col' => 'Código', 'val' => ['IDC']]], 'ignorar' => ['Año', 'Factor'], 'formato' => ['dec' => 2], 'ancho' => 12, 'resaltar' => 'Boyacá']),
            ]],
        ['titulo' => 'Comercio exterior de Colombia', 'slug' => 'balanza-comercial',
            'descripcion' => 'Exportaciones, importaciones y balanza comercial del país en millones de dólares FOB.',
            'nota_fuente' => 'DANE · DIAN. El último año puede ser parcial (corte del mes más reciente).',
            'filtros' => [$F('Año', 'lista', true, 'todos')],
            'visuales' => [
                $V('kpi', 'Exportaciones', 'balanza_comercial', ['medidas' => [$M('Exportaciones')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => 'US$ ', 'suf' => ' M'], 'mejor' => 'mayor', 'ancho' => 4, 'icono' => 'fa-ship']),
                $V('kpi', 'Importaciones', 'balanza_comercial', ['medidas' => [$M('Importaciones')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => 'US$ ', 'suf' => ' M'], 'ancho' => 4, 'icono' => 'fa-truck-ramp-box']),
                $V('kpi', 'Balanza comercial', 'balanza_comercial', ['medidas' => [$M('Balanza')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => 'US$ ', 'suf' => ' M'], 'mejor' => 'mayor', 'ancho' => 4, 'icono' => 'fa-scale-unbalanced']),
                $V('columnas', 'Exportaciones e importaciones', 'balanza_comercial', ['x' => 'Año', 'medidas' => [$M('Exportaciones'), $M('Importaciones')], 'formato' => ['dec' => 0], 'ancho' => 12]),
                $V('columnas', 'Balanza comercial', 'balanza_comercial', ['x' => 'Año', 'medidas' => [$M('Balanza')], 'formato' => ['dec' => 0], 'ancho' => 12, 'alto' => 's', 'signo' => true]),
            ]],
    ]];

// 6. Minas y energía ---------------------------------------------------------------
$categorias[] = ['nombre' => 'Minas y energía', 'slug' => 'minas', 'icono' => 'fa-helmet-safety',
    'descripcion' => 'Producción de minerales e hidrocarburos, accidentalidad minera y comercio exterior de minerales.',
    'paginas' => [
        ['titulo' => 'Producción de minerales', 'slug' => 'minerales',
            'descripcion' => 'Producción reportada por mineral y municipio. Cada grupo de mineral tiene su propia unidad.',
            'nota_fuente' => 'Agencia Nacional de Minería. Las unidades (toneladas, m³ o quilates) dependen del mineral.',
            'filtros' => [$F('Grupo de mineral', 'lista', false, 'CARBON'), $F('Mineral', 'lista'), $F('Año', 'botones', true, 'ultimo'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Producción', 'minerales_produccion', ['medidas' => [$M('Producción')], 'unidad_col' => 'Unidad', 'comparar' => 'Año', 'formato' => ['dec' => 0], 'ancho' => 4, 'icono' => 'fa-gem']),
                $V('kpi', 'Municipios productores', 'minerales_produccion', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('kpi', 'Minerales reportados', 'minerales_produccion', ['medidas' => [$M('Mineral', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-cubes']),
                $V('mapa', 'Producción por municipio', 'minerales_produccion', ['x' => 'Municipio', 'medidas' => [$M('Producción')], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 0], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con mayor producción', 'minerales_produccion', ['x' => 'Municipio', 'medidas' => [$M('Producción')], 'orden' => 'desc', 'top' => 15, 'unidad_col' => 'Unidad', 'formato' => ['dec' => 0], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Producción por mineral', 'minerales_produccion', ['x' => 'Mineral', 'medidas' => [$M('Producción')], 'orden' => 'desc', 'unidad_col' => 'Unidad', 'formato' => ['dec' => 0], 'ancho' => 6]),
                $V('columnas', 'Producción por año', 'minerales_produccion', ['x' => 'Año', 'medidas' => [$M('Producción')], 'ignorar' => ['Año'], 'unidad_col' => 'Unidad', 'formato' => ['dec' => 0], 'ancho' => 6, 'nota' => 'El último año puede estar incompleto.']),
            ]],
        ['titulo' => 'Producción de hidrocarburos', 'slug' => 'hidrocarburos',
            'descripcion' => 'Producción fiscalizada de petróleo y gas por campo, operadora y municipio (promedio diario del mes).',
            'nota_fuente' => 'ANH · Ministerio de Minas y Energía. Las cifras son promedios diarios: el total departamental del mes es la suma de los campos, y el valor anual es el promedio de los meses.',
            'filtros' => [$F('Producto', 'botones', false, 'Petróleo (barriles por día)'), $F('Año', 'botones', true, 'ultimo'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Operadora', 'lista'), $F('Campo', 'lista')],
            'visuales' => [
                $V('kpi', 'Producción diaria promedio', 'hidrocarburos_produccion', ['medidas' => [$M('Producción', 'suma_por', null, ['por' => ['Periodo'], 'promediar' => true])], 'comparar' => 'Año', 'formato' => ['dec' => 0], 'mejor' => 'mayor', 'ancho' => 4, 'icono' => 'fa-oil-well']),
                $V('kpi', 'Campos en producción', 'hidrocarburos_produccion', ['medidas' => [$M('Campo', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Operadoras', 'hidrocarburos_produccion', ['medidas' => [$M('Operadora', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-building']),
                $V('area', 'Producción mensual', 'hidrocarburos_produccion', ['x' => 'Periodo', 'medidas' => [$M('Producción')], 'ignorar' => ['Año'], 'formato' => ['dec' => 0], 'ancho' => 12]),
                $V('barras', 'Por campo', 'hidrocarburos_produccion', ['x' => 'Campo', 'medidas' => [$M('Producción', 'suma_por', null, ['por' => ['Periodo'], 'promediar' => true])], 'orden' => 'desc', 'formato' => ['dec' => 0], 'ancho' => 6]),
                $V('barras', 'Por operadora', 'hidrocarburos_produccion', ['x' => 'Operadora', 'medidas' => [$M('Producción', 'suma_por', null, ['por' => ['Periodo'], 'promediar' => true])], 'orden' => 'desc', 'formato' => ['dec' => 0], 'ancho' => 6]),
                $V('barras', 'Por municipio', 'hidrocarburos_produccion', ['x' => 'Municipio', 'medidas' => [$M('Producción', 'suma_por', null, ['por' => ['Periodo'], 'promediar' => true])], 'orden' => 'desc', 'formato' => ['dec' => 0], 'ancho' => 6]),
                $V('barras', 'Por contrato', 'hidrocarburos_produccion', ['x' => 'Contrato', 'medidas' => [$M('Producción', 'suma_por', null, ['por' => ['Periodo'], 'promediar' => true])], 'orden' => 'desc', 'formato' => ['dec' => 0], 'ancho' => 6]),
            ]],
        ['titulo' => 'Accidentalidad minera', 'slug' => 'accidentalidad',
            'descripcion' => 'Emergencias mineras atendidas, personas afectadas y tipo de accidente.',
            'nota_fuente' => 'ANM · Grupo de Seguridad y Salvamento Minero. No se publican nombres de personas, minas ni titulares.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Mineral', 'lista'), $F('Tipo de accidente', 'lista'), $F('Método de explotación', 'botones')],
            'visuales' => [
                $V('kpi', 'Emergencias', 'accidentalidad_minera', ['medidas' => [$M('Emergencias')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-triangle-exclamation']),
                $V('kpi', 'Personas involucradas', 'accidentalidad_minera', ['medidas' => [$M('Personas involucradas')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-people-group']),
                $V('kpi', 'Heridos', 'accidentalidad_minera', ['medidas' => [$M('Heridos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-injured']),
                $V('kpi', 'Fallecidos', 'accidentalidad_minera', ['medidas' => [$M('Fallecidos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-ribbon']),
                $V('columnas', 'Emergencias por año y mineral', 'accidentalidad_minera', ['x' => 'Año', 'serie' => 'Mineral', 'medidas' => [$M('Emergencias')], 'ignorar' => ['Año'], 'apilar' => true, 'top_series' => 5, 'formato' => $ent, 'ancho' => 8]),
                $V('dona', 'Clase de accidente', 'accidentalidad_minera', ['x' => 'Clase de accidente', 'medidas' => [$M('Emergencias')], 'formato' => $ent, 'ancho' => 4]),
                $V('mapa', 'Emergencias por municipio', 'accidentalidad_minera', ['x' => 'Municipio', 'medidas' => [$M('Emergencias')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Tipo de accidente', 'accidentalidad_minera', ['x' => 'Tipo de accidente', 'medidas' => [$M('Emergencias')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Método de explotación', 'accidentalidad_minera', ['x' => 'Método de explotación', 'medidas' => [$M('Emergencias')], 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Estado jurídico de la mina', 'accidentalidad_minera', ['x' => 'Estado jurídico', 'medidas' => [$M('Emergencias')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Por provincia', 'accidentalidad_minera', ['x' => 'Provincia', 'medidas' => [$M('Emergencias')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
            ]],
        ['titulo' => 'Exportaciones mineras', 'slug' => 'exportaciones',
            'descripcion' => 'Valor FOB de las exportaciones de esmeraldas, arenas, arcillas y otros minerales de Boyacá.',
            'nota_fuente' => 'DANE · DIAN. FOB: valor de la mercancía puesta a bordo en el puerto de salida.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Producto', 'botones'), $F('País de destino', 'lista')],
            'visuales' => [
                $V('kpi', 'Valor FOB', 'exportaciones_mineras', ['medidas' => [$M('FOB (USD)')], 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 4, 'icono' => 'fa-dollar-sign']),
                $V('kpi', 'Valor FOB en pesos', 'exportaciones_mineras', ['medidas' => [$M('FOB (pesos)')], 'formato' => ['dec' => 0, 'pre' => '$', 'compacto' => true], 'ancho' => 4, 'icono' => 'fa-coins']),
                $V('kpi', 'Países de destino', 'exportaciones_mineras', ['medidas' => [$M('País de destino', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-earth-americas']),
                $V('barras', 'País de destino', 'exportaciones_mineras', ['x' => 'País de destino', 'serie' => 'Producto', 'apilar' => true, 'medidas' => [$M('FOB (USD)')], 'orden' => 'desc', 'top' => 15, 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 7, 'alto' => 'l']),
                $V('dona', 'Por producto', 'exportaciones_mineras', ['x' => 'Producto', 'medidas' => [$M('FOB (USD)')], 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 5, 'alto' => 'l']),
                $V('columnas', 'Exportaciones por año', 'exportaciones_mineras', ['x' => 'Año', 'serie' => 'Producto', 'apilar' => true, 'medidas' => [$M('FOB (USD)')], 'ignorar' => ['Año'], 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Importaciones de minerales', 'slug' => 'importaciones',
            'descripcion' => 'Valor CIF y volumen de minerales importados con destino a Boyacá.',
            'nota_fuente' => 'DANE · DIAN. CIF: valor de la mercancía con costo, seguro y flete.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Producto', 'botones'), $F('País de origen', 'lista')],
            'visuales' => [
                $V('kpi', 'Valor CIF', 'importaciones_mineras', ['medidas' => [$M('CIF (USD)')], 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 4, 'icono' => 'fa-dollar-sign']),
                $V('kpi', 'Valor CIF en pesos', 'importaciones_mineras', ['medidas' => [$M('CIF (pesos)')], 'formato' => ['dec' => 0, 'pre' => '$', 'compacto' => true], 'ancho' => 4, 'icono' => 'fa-coins']),
                $V('kpi', 'Toneladas importadas', 'importaciones_mineras', ['medidas' => [$M('Kilos netos', 'suma', null, ['factor' => 0.001])], 'formato' => ['dec' => 0, 'suf' => ' t'], 'ancho' => 4, 'icono' => 'fa-weight-hanging']),
                $V('barras', 'País de origen', 'importaciones_mineras', ['x' => 'País de origen', 'serie' => 'Producto', 'apilar' => true, 'medidas' => [$M('CIF (USD)')], 'orden' => 'desc', 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 6]),
                $V('columnas', 'Importaciones por año', 'importaciones_mineras', ['x' => 'Año', 'serie' => 'Producto', 'apilar' => true, 'medidas' => [$M('CIF (USD)')], 'ignorar' => ['Año'], 'formato' => ['dec' => 0, 'pre' => 'US$ '], 'ancho' => 6]),
            ]],
    ]];

// 7. Política fiscal --------------------------------------------------------------
$categorias[] = ['nombre' => 'Política fiscal', 'slug' => 'politica-fiscal', 'icono' => 'fa-landmark',
    'descripcion' => 'Desempeño municipal y fiscal de los 123 municipios, y sus ingresos y gastos.',
    'paginas' => [
        ['titulo' => 'Desempeño municipal (MDM)', 'slug' => 'desempeno-municipal',
            'descripcion' => 'Medición de Desempeño Municipal del DNP: gestión (cómo administra) y resultados (qué logra) de cada municipio.',
            'nota_fuente' => 'DNP · Medición de Desempeño Municipal. Puntajes de 0 a 100 (mayor es mejor).',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Grupo de capacidades', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'MDM promedio', 'desempeno_municipal', ['medidas' => [$M('MDM', 'promedio')], 'comparar' => 'Año', 'formato' => ['dec' => 1], 'mejor' => 'mayor', 'ancho' => 3, 'icono' => 'fa-award']),
                $V('kpi', 'Componente de gestión', 'desempeno_municipal', ['medidas' => [$M('Componente de gestión', 'promedio')], 'comparar' => 'Año', 'formato' => ['dec' => 1], 'mejor' => 'mayor', 'ancho' => 3, 'icono' => 'fa-gears']),
                $V('kpi', 'Componente de resultados', 'desempeno_municipal', ['medidas' => [$M('Componente de resultados', 'promedio')], 'comparar' => 'Año', 'formato' => ['dec' => 1], 'mejor' => 'mayor', 'ancho' => 3, 'icono' => 'fa-bullseye']),
                $V('kpi', 'Municipios evaluados', 'desempeno_municipal', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-city']),
                $V('mapa', 'MDM por municipio', 'desempeno_municipal', ['x' => 'Municipio', 'medidas' => [$M('MDM', 'promedio')], 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con mejor desempeño', 'desempeno_municipal', ['x' => 'Municipio', 'medidas' => [$M('MDM', 'promedio')], 'orden' => 'desc', 'top' => 15, 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Promedio por componente', 'desempeno_municipal', ['medidas' => [$M('Movilización de recursos', 'promedio'), $M('Ejecución de recursos', 'promedio'), $M('Gobierno abierto', 'promedio'), $M('Ordenamiento territorial', 'promedio'), $M('Educación', 'promedio'), $M('Salud', 'promedio'), $M('Servicios públicos', 'promedio'), $M('Seguridad', 'promedio')], 'formato' => ['dec' => 1], 'ancho' => 6]),
                $V('columnas', 'MDM promedio por año', 'desempeno_municipal', ['x' => 'Año', 'medidas' => [$M('MDM', 'promedio')], 'ignorar' => ['Año'], 'formato' => ['dec' => 1], 'ancho' => 6, 'etiquetas' => true]),
                $V('tabla', 'Puntajes por municipio', 'desempeno_municipal', ['columnas' => ['Municipio', 'Grupo de capacidades'], 'medidas' => [$M('MDM', 'promedio'), $M('Componente de gestión', 'promedio', 'Gestión'), $M('Componente de resultados', 'promedio', 'Resultados')], 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Desempeño fiscal (IDF)', 'slug' => 'desempeno-fiscal',
            'descripcion' => 'Índice de Desempeño Fiscal: sostenibilidad de las finanzas de cada municipio.',
            'nota_fuente' => 'DNP · IDF, nueva metodología. Rangos: sostenible (≥80), solvente (70–80), vulnerable (60–70), riesgo (40–60), deterioro (<40).',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Provincia', 'lista'), $F('Rango', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'IDF promedio', 'desempeno_fiscal', ['medidas' => [$M('IDF', 'promedio')], 'comparar' => 'Año', 'formato' => ['dec' => 1], 'mejor' => 'mayor', 'ancho' => 4, 'icono' => 'fa-scale-balanced']),
                $V('kpi', 'Municipios en riesgo o deterioro', 'desempeno_fiscal', ['medidas' => [$M('Municipio', 'distintos')], 'fijos' => [['col' => 'Rango', 'val' => ['Riesgo (>=40 y <60)', 'Deterioro (<40)']]], 'comparar' => 'Año', 'formato' => $ent, 'mejor' => 'menor', 'ancho' => 4, 'icono' => 'fa-triangle-exclamation']),
                $V('kpi', 'Municipios solventes o sostenibles', 'desempeno_fiscal', ['medidas' => [$M('Municipio', 'distintos')], 'fijos' => [['col' => 'Rango', 'val' => ['Solvente (>=70 y <80)', 'Sostenible (>=80)']]], 'comparar' => 'Año', 'formato' => $ent, 'mejor' => 'mayor', 'ancho' => 4, 'icono' => 'fa-circle-check']),
                $V('mapa', 'IDF por municipio', 'desempeno_fiscal', ['x' => 'Código DANE', 'medidas' => [$M('IDF', 'promedio')], 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Municipios por rango', 'desempeno_fiscal', ['x' => 'Rango', 'medidas' => [$M('Municipio', 'distintos', 'Municipios')], 'orden_col' => 'Orden rango', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Promedio de los componentes', 'desempeno_fiscal', ['medidas' => [$M('Capacidad de ejecución de inversión', 'promedio'), $M('Capacidad de programación y recaudo', 'promedio')], 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 's', 'nota' => 'Componentes de gestión del IDF, puntaje de 0 a 100.']),
                $V('lineas', 'IDF promedio por año', 'desempeno_fiscal', ['x' => 'Año', 'medidas' => [$M('IDF', 'promedio')], 'ignorar' => ['Año'], 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 's']),
                $V('tabla', 'IDF por municipio', 'desempeno_fiscal', ['columnas' => ['Municipio', 'Provincia', 'Rango'], 'medidas' => [$M('IDF', 'promedio'), $M('Dependencia de transferencias', 'promedio'), $M('Ahorro corriente', 'promedio'), $M('Endeudamiento', 'promedio')], 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Ingresos y gastos municipales', 'slug' => 'ingresos-gastos',
            'descripcion' => 'Cuánto recaudan y cuánto gastan los municipios (millones de pesos corrientes).',
            'nota_fuente' => 'DNP · CIFFIT, operaciones efectivas de caja. Millones de pesos corrientes.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Ingresos totales', 'ingresos_municipales', ['medidas' => [$M('Ingresos totales')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 3, 'icono' => 'fa-arrow-trend-up']),
                $V('kpi', 'Ingresos tributarios', 'ingresos_municipales', ['medidas' => [$M('Ingresos tributarios')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'mejor' => 'mayor', 'ancho' => 3, 'icono' => 'fa-file-invoice-dollar']),
                $V('kpi', 'Gastos totales', 'gastos_municipales', ['medidas' => [$M('Gastos totales')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 3, 'icono' => 'fa-arrow-trend-down']),
                $V('kpi', 'Gastos de funcionamiento', 'gastos_municipales', ['medidas' => [$M('Gastos de funcionamiento')], 'comparar' => 'Año', 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 3, 'icono' => 'fa-building-columns']),
                $V('columnas', 'Ingresos por año', 'ingresos_municipales', ['x' => 'Año', 'medidas' => [$M('Ingresos corrientes'), $M('Ingresos de capital')], 'apilar' => true, 'ignorar' => ['Año'], 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 6]),
                $V('dona', 'Composición de los ingresos tributarios', 'ingresos_municipales', ['medidas' => [$M('Predial'), $M('Industria y comercio'), $M('Sobretasa a la gasolina'), $M('Otros ingresos tributarios')], 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 6]),
                $V('columnas', 'Gastos por año', 'gastos_municipales', ['x' => 'Año', 'medidas' => [$M('Servicios personales'), $M('Gastos generales'), $M('Transferencias pagadas'), $M('Intereses de la deuda')], 'apilar' => true, 'ignorar' => ['Año'], 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 6]),
                $V('mapa', 'Ingresos tributarios por municipio', 'ingresos_municipales', ['x' => 'Código DANE', 'medidas' => [$M('Ingresos tributarios')], 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 6]),
                $V('barras', 'Municipios con mayores ingresos', 'ingresos_municipales', ['x' => 'Municipio', 'medidas' => [$M('Ingresos totales')], 'orden' => 'desc', 'top' => 15, 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Regalías por municipio', 'ingresos_municipales', ['x' => 'Municipio', 'medidas' => [$M('Regalías')], 'orden' => 'desc', 'top' => 15, 'formato' => ['dec' => 0, 'pre' => '$', 'suf' => ' M'], 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio Económico',
        'descripcion' => 'Pobreza, turismo, producción agropecuaria y minera, calidad de vida, macroeconomía y finanzas municipales de Boyacá en un solo lugar. Filtre, compare y descargue los datos.',
        'activo' => 0, // sin publicar: solo lo ve el equipo con sesión en el CMS (se publica en CMS › Tableros de datos › Ajustes)
        'en_micrositio' => 0,
    ],
    'datasets' => $datasets,
    'categorias' => $categorias,
];
