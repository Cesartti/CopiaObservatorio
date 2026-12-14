<?php
/**
 * Tablero interno «Estado de actualización de indicadores» de la Red de Observatorios
 * (tablero.php?obs=red). No es de un observatorio: lo usa el equipo para saber qué
 * indicadores se actualizan solos, cuáles hay que pedir o descargar a mano, cuáles están
 * desactualizados y si el motor de descargas del portal está funcionando.
 *
 * Nunca se publica ('activo' => 0): sin sesión en el CMS, tablero.php responde 404.
 *
 * Datos:
 *  - red_indicadores, red_fuentes, red_inconsistencias: el inventario de fuentes
 *    (reportes/fuentes/Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx), preparado por
 *    scripts/estado_fuentes_dataset.php en reportes/fuentes/Estado_indicadores_tablero.xlsx.
 *  - red_conjuntos_api: estado de los conjuntos de los tableros que vienen de una API
 *    (td_datasets con origen URL o ETL), leído de la base de datos por el mismo script.
 *  - red_motor_etl: estado del motor ETL (tabla etl_fuentes) desde la API del portal
 *    (api/v1/fuentes.php); el cron lo vuelve a pedir cada 6 horas.
 *
 *   php scripts/estado_fuentes_dataset.php
 *   php scripts/tableros_semilla.php --obs=red --instalar
 * Para refrescar sin reinstalar: php scripts/estado_fuentes_dataset.php --actualizar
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
$fijo = fn (string $col, array $val) => ['col' => $col, 'val' => $val];
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);
$ent = ['dec' => 0];
$pct = ['dec' => 1, 'suf' => '%'];

$excel = 'reportes/fuentes/Estado_indicadores_tablero.xlsx';
$API_FUENTES = 'https://observatorios.boyaca.gov.co/api/v1/fuentes.php';
$PLANTILLA = 'reportes/plantillas_indicadores/Plantilla_indicador_manual.xlsx';

// ---------------------------------------------------------------- textos
$fInv = 'Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; '
    . 'ruta por fuente en docs/fuentes/ruta-actualizacion.md.';
$comoInv = 'Cómo se actualiza: el inventario se regenera corriendo otra vez el inventario de fuentes (nuevo Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx en reportes/fuentes) '
    . 'y luego «php scripts/estado_fuentes_dataset.php --actualizar», que rehace la hoja preparada y recarga estos conjuntos. No se actualiza solo.';
$reglaDes = 'Desactualizado: la fuente ya publicó un periodo completo posterior al último que tiene el portal (para fuentes mensuales se compara el último año completo). '
    . '«Probable» cuando el último periodo de la fuente no se pudo confirmar con una petición real.';
$tiposTxt = 'Tipos de acceso: A = API (datos.gov.co u otra), B = archivo con URL estable (DANE, DNP), C = solo página web (descarga manual), D = solicitud por oficio. '
    . 'Automáticos = A + B; manuales = C + D.';

// ---------------------------------------------------------------- conjuntos
$colsIndicadores = [
    $c('Observatorio'), $c('ID'), $c('Indicador'), $c('Título'), $c('Estado de la ficha'), $c('Código de la fuente'), $c('Fuente'), $c('Entidad'),
    $c('Operación estadística'), $c('Tipo de acceso'), $c('Actualización'), $c('Frecuencia'), $c('Frecuencia declarada'), $c('URL o ID de la fuente'),
    $c('Último en la fuente'), $c('Última publicación de la fuente'), $c('Próxima publicación esperada'), $c('Último en el portal'),
    $c('Último año en el portal', 'anio'), $c('Rezago (periodos)', 'numero'), $c('Situación'), $c('¿Desactualizado?'), $c('Acceso verificado'),
    $c('Ruta recomendada'), $c('Mes de carga'), $c('Fecha límite de carga', 'fecha'), $c('Formato exigido'), $c('Notas'), $c('Corte del inventario'),
    $c('Indicadores', 'numero'), $c('Automáticos', 'numero'), $c('Manuales', 'numero'), $c('Desactualizados', 'numero'), $c('Al día', 'numero'),
    $c('Verificados', 'numero'), $c('Sin verificar', 'numero'), $c('Activos', 'numero'),
];
$datasets = [
    ['slug' => 'red_indicadores', 'nombre' => 'Indicadores de la Red: fuente, tipo de acceso y estado de actualización', 'fuente' => $fInv,
        'hoja' => 'Indicadores', 'columnas' => $colsIndicadores],
    ['slug' => 'red_fuentes', 'nombre' => 'Fuentes y operaciones estadísticas que alimentan los indicadores', 'fuente' => $fInv,
        'hoja' => 'Fuentes', 'columnas' => [
            $c('Código de la fuente'), $c('Fuente'), $c('Fuente (nombre completo)'), $c('Entidad'), $c('Tipo de acceso'), $c('Actualización'),
            $c('Frecuencia'), $c('Frecuencia declarada'), $c('Último en la fuente'), $c('Última publicación'), $c('Próxima publicación esperada'),
            $c('Indicadores', 'numero'), $c('Desactualizados', 'numero'), $c('Acceso verificado'), $c('Ruta recomendada'), $c('Mes de carga'),
            $c('Fecha límite de carga', 'fecha'), $c('Formato exigido'),
        ]],
    ['slug' => 'red_inconsistencias', 'nombre' => 'Inconsistencias encontradas en la hoja de vida de los indicadores', 'fuente' => $fInv,
        'hoja' => 'Inconsistencias', 'columnas' => [
            $c('Indicadores afectados'), $c('Número de indicadores', 'numero'), $c('Campo'), $c('La hoja de vida dice'), $c('Lo que se encontró'),
            $c('Evidencia'), $c('Observatorio'),
        ]],
    ['slug' => 'red_conjuntos_api', 'nombre' => 'Conjuntos de los tableros que se descargan solos de una API (estado en la base de datos)',
        'fuente' => 'Base de datos del portal (td_datasets con origen URL o ETL), leída por scripts/estado_fuentes_dataset.php.',
        'hoja' => 'Conjuntos automáticos', 'columnas' => [
            $c('Conjunto'), $c('Nombre del conjunto'), $c('Observatorio'), $c('Tablero publicado'), $c('Origen'), $c('Servidor de origen'),
            $c('Frecuencia (horas)', 'numero'), $c('Última actualización'), $c('Horas desde la última actualización', 'numero'), $c('Filas', 'numero'),
            $c('Estado'), $c('Último error'), $c('Conjuntos', 'numero'), $c('Con error', 'numero'), $c('Vencidos', 'numero'), $c('Revisado el'),
        ]],
    ['slug' => 'red_motor_etl', 'nombre' => 'Fuentes del motor ETL del portal y su última ejecución',
        'fuente' => 'API del portal: api/v1/fuentes.php (tabla etl_fuentes del motor ETL).',
        'url' => $API_FUENTES, 'formato' => 'json', 'ruta' => 'data', 'frecuencia_h' => 6,
        'columnas' => [
            $c('Clave', 'texto', 'clave'), $c('Fuente', 'texto', 'nombre'), $c('Entidad', 'texto', 'entidad'),
            $c('Tipo de conexión', 'texto', 'tipo', ['valores' => ['arcgis_rest' => 'ArcGIS REST', 'api_json' => 'API JSON', 'api_csv' => 'API CSV', 'geojson' => 'GeoJSON', 'texto' => 'Texto plano']]),
            $c('Frecuencia (horas)', 'numero', 'frecuencia_horas'),
            $c('Última ejecución', 'texto', 'ultima_ejecucion'), $c('Último éxito', 'texto', 'ultimo_exito'),
            $c('Estado', 'texto', 'ultimo_estado', ['valores' => ['ok' => 'OK', 'error' => 'Error', 'ejecutando' => 'En ejecución']]),
            $c('Registros', 'numero', 'ultimos_registros'),
            $c('Observatorio', 'texto', 'observatorio', ['valores' => ['economico' => 'Económico', 'social' => 'Social', 'ambiente' => 'Ambiental', 'cti' => 'CTeI', 'genero' => 'Género']]),
        ]],
];
foreach ($datasets as &$d) {
    if (!isset($d['url'])) {
        $d['excel'] = $excel;
    }
}
unset($d);

// ---------------------------------------------------------------- filtros comunes
$filtrosRed = [$F('Observatorio', 'botones'), $F('Tipo de acceso', 'lista'), $F('Fuente', 'lista'), $F('¿Desactualizado?', 'botones', true, 'todos', 'Desactualizado')];
$manual = [$fijo('Actualización', ['Manual'])];
$desact = [$fijo('¿Desactualizado?', ['Sí'])];

$categorias = [];

// 1. Estado de los indicadores ------------------------------------------------------
$categorias[] = ['nombre' => 'Estado de los indicadores', 'slug' => 'indicadores', 'icono' => 'fa-gauge-high',
    'descripcion' => 'Cuántos indicadores se actualizan solos y cuántos a mano, cuáles están desactualizados y qué hay que pedir a las entidades.',
    'paginas' => [
        ['titulo' => 'Resumen', 'slug' => 'resumen',
            'descripcion' => 'Los 297 indicadores de la Red según cómo llega su dato: por API o archivo estable (automáticos) o por descarga web o solicitud (manuales), y si están al día.',
            'nota_fuente' => $fInv . ' ' . $tiposTxt . ' ' . $reglaDes . ' «Al día» se calcula sobre los indicadores con periodo verificado; los «sin verificar» no tienen periodo comparable. '
                . 'El total incluye 12 fichas ambientales retiradas (fusionadas en otras). ' . $comoInv,
            'filtros' => $filtrosRed,
            'visuales' => [
                $V('kpi', 'Indicadores', 'red_indicadores', ['medidas' => [$M('Indicadores')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-list-check', 'subtitulo' => 'En el inventario']),
                $V('kpi', 'Automáticos (A + B)', 'red_indicadores', ['medidas' => [$M('Automáticos')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-robot', 'subtitulo' => 'API o archivo estable']),
                $V('kpi', 'Manuales (C + D)', 'red_indicadores', ['medidas' => [$M('Manuales')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-hand', 'subtitulo' => 'Web u oficio']),
                $V('kpi', 'Desactualizados', 'red_indicadores', ['medidas' => [$M('Desactualizados')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-triangle-exclamation', 'subtitulo' => 'Confirmados y probables']),
                $V('kpi', 'Al día', 'red_indicadores', ['medidas' => [$M('Al día', 'razon', 'Al día', ['div' => 'Verificados', 'factor' => 100])], 'formato' => $pct, 'ancho' => 2, 'icono' => 'fa-circle-check', 'subtitulo' => 'De los que tienen periodo verificado']),
                $V('kpi', 'Sin verificar', 'red_indicadores', ['medidas' => [$M('Sin verificar')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-circle-question', 'subtitulo' => 'Sin periodo comparable']),
                $V('barras', 'Indicadores por tipo de acceso y situación', 'red_indicadores', ['x' => 'Tipo de acceso', 'serie' => 'Situación', 'medidas' => [$M('Indicadores')], 'apilar' => true, 'orden' => 'x', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Indicadores por observatorio: automáticos y manuales', 'red_indicadores', ['x' => 'Observatorio', 'serie' => 'Actualización', 'medidas' => [$M('Indicadores')], 'apilar' => true, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'etiquetas' => true]),
                $V('dona', 'Automáticos frente a manuales', 'red_indicadores', ['x' => 'Actualización', 'medidas' => [$M('Indicadores')], 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Situación de actualización', 'red_indicadores', ['x' => 'Situación', 'medidas' => [$M('Indicadores')], 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Frecuencia con que publica la fuente', 'red_indicadores', ['x' => 'Frecuencia', 'medidas' => [$M('Indicadores')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'etiquetas' => true]),
                $V('matriz', 'Indicadores por observatorio y tipo de acceso', 'red_indicadores', ['filas' => 'Observatorio', 'columnas_pivot' => 'Tipo de acceso', 'medidas' => [$M('Indicadores')], 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('matriz', 'Desactualizados por observatorio y tipo de acceso', 'red_indicadores', ['filas' => 'Observatorio', 'columnas_pivot' => 'Tipo de acceso', 'medidas' => [$M('Desactualizados')], 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Desactualizados', 'slug' => 'desactualizados',
            'descripcion' => 'Indicadores cuya fuente ya publicó un periodo más reciente que el del portal: cuánto rezago llevan, de qué fuente vienen y cómo ponerlos al día.',
            'nota_fuente' => $fInv . ' ' . $reglaDes . ' Rezago en periodos de la fuente (años, salvo «TV por suscripción», que va por trimestres). ' . $comoInv,
            'filtros' => [$F('Observatorio', 'botones'), $F('Fuente', 'lista'), $F('Tipo de acceso', 'lista'), $F('Situación', 'botones', true, 'todos', 'Confirmación')],
            'visuales' => [
                $V('kpi', 'Desactualizados', 'red_indicadores', ['medidas' => [$M('Desactualizados')], 'fijos' => $desact, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-triangle-exclamation']),
                $V('kpi', 'Confirmados con petición real', 'red_indicadores', ['medidas' => [$M('Desactualizados')], 'fijos' => [$fijo('Situación', ['Desactualizado'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-circle-check']),
                $V('kpi', 'Fuentes con indicadores rezagados', 'red_indicadores', ['medidas' => [$M('Fuente', 'distintos', 'Fuentes')], 'fijos' => $desact, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-database']),
                $V('kpi', 'Rezago máximo (periodos)', 'red_indicadores', ['medidas' => [$M('Rezago (periodos)', 'max', 'Rezago máximo')], 'fijos' => $desact, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hourglass-half']),
                $V('barras', 'Desactualizados por fuente', 'red_indicadores', ['x' => 'Fuente', 'serie' => 'Situación', 'medidas' => [$M('Desactualizados')], 'fijos' => $desact, 'apilar' => true, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 7, 'alto' => 'l', 'etiquetas' => true]),
                $V('barras', 'Desactualizados por observatorio', 'red_indicadores', ['x' => 'Observatorio', 'serie' => 'Tipo de acceso', 'medidas' => [$M('Desactualizados')], 'fijos' => $desact, 'apilar' => true, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 5, 'alto' => 'l', 'etiquetas' => true]),
                $V('tabla', 'Indicadores desactualizados', 'red_indicadores', ['columnas' => ['Observatorio', 'Indicador', 'Fuente', 'Tipo de acceso', 'Último en la fuente', 'Último en el portal', 'Situación', 'Ruta recomendada'],
                    'medidas' => [$M('Rezago (periodos)', 'max', 'Rezago (periodos)')], 'fijos' => $desact, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 12, 'alto' => 'xl']),
            ]],
        ['titulo' => 'Indicadores manuales', 'slug' => 'manuales',
            'descripcion' => 'Los indicadores que no se pueden descargar solos (C: solo página web; D: solicitud por oficio): a qué entidad se piden, cada cuánto, en qué formato y hasta cuándo.',
            'nota_fuente' => $fInv . ' Mes y fecha límite de carga según el calendario de docs/fuentes/ruta-actualizacion.md (solicitudes anuales por oficio en febrero, revisión anual de las fuentes web en diciembre, '
                . 'y las fechas de publicación de cada entidad). Formato exigido: la plantilla de indicador manual ' . $PLANTILLA . '. ' . $comoInv,
            'filtros' => [$F('Observatorio', 'botones'), $F('Entidad', 'lista'), $F('Frecuencia', 'lista'), $F('Mes de carga', 'lista')],
            'visuales' => [
                $V('kpi', 'Indicadores manuales', 'red_indicadores', ['medidas' => [$M('Manuales')], 'fijos' => $manual, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hand']),
                $V('kpi', 'C · Descarga manual de la web', 'red_indicadores', ['medidas' => [$M('Manuales')], 'fijos' => [$fijo('Tipo de acceso', ['C · Web, descarga manual'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-globe']),
                $V('kpi', 'D · Solicitud por oficio', 'red_indicadores', ['medidas' => [$M('Manuales')], 'fijos' => [$fijo('Tipo de acceso', ['D · Solicitud por oficio'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-envelope-open-text']),
                $V('kpi', 'Entidades a las que se piden datos', 'red_indicadores', ['medidas' => [$M('Entidad', 'distintos', 'Entidades')], 'fijos' => $manual, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-building-columns']),
                $V('texto', 'Formato exigido para los indicadores manuales', 'red_indicadores', ['ancho' => 12, 'texto' =>
                    "Toda entidad que entregue datos de un indicador manual, y todo integrante del equipo que los descargue de una página web, usa la **plantilla de indicador manual** "
                    . "({$PLANTILLA}): una fila por territorio, periodo y desagregación, con la hoja de vida del indicador. El conversor la transforma en los archivos del portal.\n\n"
                    . "Las solicitudes por oficio (tipo D) se envían en febrero con la plantilla adjunta; las fuentes web (tipo C) se revisan cada diciembre o cuando la entidad publica. "
                    . "La fecha límite de cada indicador está en la tabla de abajo."]),
                $V('barras', 'Indicadores manuales por entidad', 'red_indicadores', ['x' => 'Entidad', 'serie' => 'Tipo de acceso', 'medidas' => [$M('Manuales')], 'fijos' => $manual, 'apilar' => true, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'xl']),
                $V('columnas', 'Por fecha límite de carga', 'red_indicadores', ['x' => 'Fecha límite de carga', 'serie' => 'Tipo de acceso', 'medidas' => [$M('Manuales')], 'fijos' => $manual, 'apilar' => true, 'formato' => $ent, 'ancho' => 6, 'alto' => 'xl', 'etiquetas' => true,
                    'nota' => 'De la fecha más próxima a la más lejana. El mes de carga de cada fuente está en la tabla.']),
                $V('dona', 'Por frecuencia de la fuente', 'red_indicadores', ['x' => 'Frecuencia', 'medidas' => [$M('Manuales')], 'fijos' => $manual, 'formato' => $ent, 'ancho' => 4, 'alto' => 'm']),
                $V('barras', 'Por observatorio', 'red_indicadores', ['x' => 'Observatorio', 'serie' => 'Tipo de acceso', 'medidas' => [$M('Manuales')], 'fijos' => $manual, 'apilar' => true, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'alto' => 'm', 'etiquetas' => true]),
                $V('dona', 'Situación de los indicadores manuales', 'red_indicadores', ['x' => 'Situación', 'medidas' => [$M('Manuales')], 'fijos' => $manual, 'formato' => $ent, 'ancho' => 4, 'alto' => 'm']),
                $V('tabla', 'Indicadores manuales: entidad, frecuencia, formato y fecha límite', 'red_indicadores', ['columnas' => ['Fecha límite de carga', 'Indicador', 'Observatorio', 'Entidad', 'Fuente', 'Tipo de acceso', 'Frecuencia declarada', 'Mes de carga', 'Formato exigido', 'Situación'],
                    'fijos' => $manual, 'ancho' => 12, 'alto' => 'xl']),
            ]],
    ]];

// 2. Fuentes -------------------------------------------------------------------------
$categorias[] = ['nombre' => 'Fuentes', 'slug' => 'fuentes', 'icono' => 'fa-database',
    'descripcion' => 'Las fuentes y operaciones estadísticas que alimentan los indicadores, y el estado de las descargas automáticas del portal.',
    'paginas' => [
        ['titulo' => 'Por fuente', 'slug' => 'por-fuente',
            'descripcion' => 'Cada fuente u operación estadística: cada cuánto publica, cuál es su último periodo, cuándo se espera el siguiente y cuántos indicadores alimenta.',
            'nota_fuente' => $fInv . ' ' . $tiposTxt . ' La tabla de fuentes no tiene la columna Observatorio: ese filtro solo afecta a las gráficas. ' . $comoInv,
            'filtros' => $filtrosRed,
            'visuales' => [
                $V('kpi', 'Fuentes', 'red_indicadores', ['medidas' => [$M('Código de la fuente', 'distintos', 'Fuentes')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-database', 'subtitulo' => 'Grupos de fuente del inventario']),
                $V('kpi', 'Fuentes automáticas', 'red_indicadores', ['medidas' => [$M('Código de la fuente', 'distintos', 'Fuentes')], 'fijos' => [$fijo('Actualización', ['Automática'])], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-robot']),
                $V('kpi', 'Fuentes manuales', 'red_indicadores', ['medidas' => [$M('Código de la fuente', 'distintos', 'Fuentes')], 'fijos' => $manual, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hand']),
                $V('kpi', 'Entidades', 'red_indicadores', ['medidas' => [$M('Entidad', 'distintos', 'Entidades')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-building-columns']),
                $V('barras', 'Indicadores que alimenta cada fuente', 'red_indicadores', ['x' => 'Fuente', 'serie' => '¿Desactualizado?', 'medidas' => [$M('Indicadores')], 'apilar' => true, 'orden' => 'desc', 'top' => 25, 'formato' => $ent, 'ancho' => 7, 'alto' => 'xl',
                    'nota' => 'Las 25 fuentes con más indicadores. Color: si el indicador está desactualizado.']),
                $V('barras', 'Indicadores por entidad', 'red_indicadores', ['x' => 'Entidad', 'serie' => 'Actualización', 'medidas' => [$M('Indicadores')], 'apilar' => true, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 5, 'alto' => 'xl']),
                $V('tabla', 'Fuentes: frecuencia, último periodo y próxima publicación', 'red_fuentes', ['columnas' => ['Fuente', 'Entidad', 'Tipo de acceso', 'Frecuencia declarada', 'Último en la fuente', 'Última publicación', 'Próxima publicación esperada'],
                    'medidas' => [$M('Indicadores'), $M('Desactualizados')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 12, 'alto' => 'xl']),
                $V('tabla', 'Ruta de actualización recomendada por fuente', 'red_fuentes', ['columnas' => ['Código de la fuente', 'Fuente (nombre completo)', 'Tipo de acceso', 'Acceso verificado', 'Ruta recomendada'],
                    'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Fuentes automáticas del portal', 'slug' => 'automaticas',
            'descripcion' => 'Lo que el portal ya descarga solo: las fuentes del motor ETL y los conjuntos de los tableros que vienen de una API. Última ejecución, estado y errores.',
            'nota_fuente' => 'Motor ETL: API del portal api/v1/fuentes.php (tabla etl_fuentes, del servidor de producción); este tablero la vuelve a consultar cada 6 horas con el cron del motor (etl_runner.php). '
                . 'Conjuntos de tableros: tabla td_datasets con origen URL o ETL, leída por scripts/estado_fuentes_dataset.php; se refresca al correr ese script con --actualizar '
                . '(programarlo en el cron después del motor ETL). «Vencido»: sin refrescar en más del doble de su frecuencia (con un día de gracia).',
            'filtros' => [$F('Observatorio', 'botones'), $F('Estado', 'botones')],
            'visuales' => [
                $V('kpi', 'Fuentes del motor ETL', 'red_motor_etl', ['medidas' => [$M('Clave', 'conteo', 'Fuentes')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-gears']),
                $V('kpi', 'Motor ETL · última ejecución OK', 'red_motor_etl', ['medidas' => [$M('Clave', 'conteo', 'Fuentes')], 'fijos' => [$fijo('Estado', ['OK'])], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-circle-check']),
                $V('kpi', 'Motor ETL · con error o sin ejecutar', 'red_motor_etl', ['medidas' => [$M('Clave', 'conteo', 'Fuentes')], 'fijos' => [['col' => 'Estado', 'excluir' => ['OK']]], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-circle-xmark']),
                $V('kpi', 'Conjuntos de tableros con API', 'red_conjuntos_api', ['medidas' => [$M('Conjuntos')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-table']),
                $V('kpi', 'Conjuntos con error', 'red_conjuntos_api', ['medidas' => [$M('Con error')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-circle-xmark']),
                $V('kpi', 'Conjuntos vencidos', 'red_conjuntos_api', ['medidas' => [$M('Vencidos')], 'formato' => $ent, 'ancho' => 2, 'icono' => 'fa-clock']),
                $V('tabla', 'Motor ETL: última ejecución de cada fuente', 'red_motor_etl', ['columnas' => ['Última ejecución', 'Fuente', 'Entidad', 'Observatorio', 'Tipo de conexión', 'Frecuencia (horas)', 'Último éxito', 'Estado', 'Registros'],
                    'ancho' => 12, 'alto' => 'l',
                    'nota' => 'Ordenada de la ejecución más antigua a la más reciente: una fuente cuya última ejecución es más vieja que su frecuencia no se está refrescando (revise el cron). Sin fecha = nunca se ha ejecutado.']),
                $V('barras', 'Conjuntos de tableros con API, por observatorio y estado', 'red_conjuntos_api', ['x' => 'Observatorio', 'serie' => 'Estado', 'medidas' => [$M('Conjuntos')], 'apilar' => true, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4, 'alto' => 'm', 'etiquetas' => true]),
                $V('barras', 'Filas que trae cada conjunto en su última descarga', 'red_conjuntos_api', ['x' => 'Nombre del conjunto', 'medidas' => [$M('Filas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 8, 'alto' => 'm',
                    'nota' => 'Un conjunto que de pronto trae 0 filas o muchas menos que antes indica un cambio en la API de origen.']),
                $V('tabla', 'Conjuntos de tableros que se descargan de una API', 'red_conjuntos_api', ['columnas' => ['Última actualización', 'Nombre del conjunto', 'Observatorio', 'Tablero publicado', 'Servidor de origen', 'Frecuencia (horas)', 'Horas desde la última actualización', 'Filas', 'Estado', 'Último error', 'Revisado el'],
                    'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

// 3. Hoja de vida ---------------------------------------------------------------------
$categorias[] = ['nombre' => 'Hoja de vida', 'slug' => 'hoja-de-vida', 'icono' => 'fa-file-circle-exclamation',
    'descripcion' => 'Diferencias entre lo que dice la hoja de vida de los indicadores y lo que se encontró en los datos y en las fuentes.',
    'paginas' => [
        ['titulo' => 'Inconsistencias de la hoja de vida', 'slug' => 'inconsistencias',
            'descripcion' => 'Campos de la hoja de vida (fuente, entidad, forma de entrega…) que no coinciden con la fuente real del dato. Hay que corregirlos en la ficha, no en el indicador.',
            'nota_fuente' => $fInv . ' Hoja «Inconsistencias hoja de vida». El observatorio sale del primer dígito del código del indicador. ' . $comoInv,
            'filtros' => [$F('Campo', 'botones'), $F('Observatorio', 'lista')],
            'visuales' => [
                $V('kpi', 'Inconsistencias', 'red_inconsistencias', ['medidas' => [$M('Campo', 'conteo', 'Inconsistencias')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-file-circle-exclamation']),
                $V('kpi', 'Indicadores afectados', 'red_inconsistencias', ['medidas' => [$M('Número de indicadores')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-list-check', 'subtitulo' => 'Un indicador puede tener más de una']),
                $V('kpi', 'Campos de la ficha con errores', 'red_inconsistencias', ['medidas' => [$M('Campo', 'distintos', 'Campos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-table-columns']),
                $V('barras', 'Indicadores afectados por campo de la hoja de vida', 'red_inconsistencias', ['x' => 'Campo', 'medidas' => [$M('Número de indicadores', 'suma', 'Indicadores')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'etiquetas' => true]),
                $V('barras', 'Indicadores afectados por observatorio', 'red_inconsistencias', ['x' => 'Observatorio', 'medidas' => [$M('Número de indicadores', 'suma', 'Indicadores')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'etiquetas' => true]),
                $V('tabla', 'Inconsistencias encontradas', 'red_inconsistencias', ['columnas' => ['Indicadores afectados', 'Campo', 'La hoja de vida dice', 'Lo que se encontró', 'Evidencia'],
                    'ancho' => 12, 'alto' => 'xl']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Estado de actualización de indicadores',
        'descripcion' => 'Tablero interno de la Red de Observatorios: qué indicadores se actualizan solos y cuáles a mano, con qué fuente y formato, cuándo se actualizaron y cuáles están desactualizados.',
        'activo' => 0, // interno: nunca se publica; solo lo ve el equipo con sesión en el CMS
        'en_micrositio' => 0,
    ],
    'datasets' => $datasets,
    'categorias' => $categorias,
];
