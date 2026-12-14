<?php
/**
 * Prepara los datos del tablero interno «Estado de actualización de indicadores»
 * (tablero.php?obs=red, definición en scripts/tableros/red.php).
 *
 * Lee el inventario de fuentes (reportes/fuentes/Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx,
 * el más reciente si no se indica otro) y la base de datos del portal, y escribe
 * reportes/fuentes/Estado_indicadores_tablero.xlsx con cuatro hojas:
 *
 *   Indicadores           una fila por indicador del inventario, con columnas de conteo (1/0)
 *                         para las tarjetas: automático, manual, desactualizado, al día…
 *   Fuentes               la hoja «Resumen por fuente» sin los totales, con la entidad y la
 *                         fecha límite de carga de las fuentes manuales.
 *   Inconsistencias       la hoja «Inconsistencias hoja de vida» con el número de indicadores.
 *   Conjuntos automáticos estado real de los conjuntos de los tableros que se descargan solos
 *                         (td_datasets con origen URL o ETL): última actualización, error, vencido.
 *
 * El estado del motor ETL (tabla etl_fuentes) no pasa por aquí: el tablero lo lee de la API
 * del portal (api/v1/fuentes.php) y el cron lo refresca cada 6 horas.
 *
 *   php scripts/estado_fuentes_dataset.php                       # solo escribe el Excel
 *   php scripts/estado_fuentes_dataset.php --actualizar          # además recarga los conjuntos red_* en la BD
 *   php scripts/estado_fuentes_dataset.php --inventario=ruta.xlsx
 *   php scripts/estado_fuentes_dataset.php --sitio=/var/www/html/observatorioboyaca --actualizar
 *                                    # en producción: usa la BD del docroot publicado
 *
 * Programación sugerida en producción (después del motor ETL de las 3:15):
 *   40 3 * * * php /opt/observatorios/repo/scripts/estado_fuentes_dataset.php --sitio=/var/www/html/observatorioboyaca --actualizar >> /var/log/observatorios_etl.log 2>&1
 *
 * Cuando se vuelve a correr el inventario de fuentes (nuevo Inventario_fuentes_indicadores_*.xlsx),
 * basta con correr este script con --actualizar (o reinstalar la semilla:
 * php scripts/tableros_semilla.php --obs=red --instalar).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit(1);
}
date_default_timezone_set('America/Bogota');
ini_set('memory_limit', '512M');

$raiz = dirname(__DIR__);
$opts = getopt('', ['inventario:', 'sitio:', 'salida:', 'actualizar']);
$sitio = isset($opts['sitio']) ? rtrim((string) $opts['sitio'], '/\\') : null;
$lib = $sitio ? $sitio . '/lib/tableros.php' : $raiz . '/website/lib/tableros.php';
if (!is_file($lib)) {
    fwrite(STDERR, "No se encontró $lib\n");
    exit(1);
}
require_once $lib;

// ------------------------------------------------------------------ inventario
$inventario = (string) ($opts['inventario'] ?? '');
if ($inventario === '') {
    $cands = glob($raiz . '/reportes/fuentes/Inventario_fuentes_indicadores_*.xlsx') ?: [];
    rsort($cands); // la fecha va en el nombre: el último en orden es el más reciente
    $inventario = $cands[0] ?? '';
}
if ($inventario === '' || !is_file($inventario)) {
    fwrite(STDERR, "No se encuentra el inventario de fuentes (reportes/fuentes/Inventario_fuentes_indicadores_*.xlsx).\n");
    exit(1);
}
$corte = preg_match('/(\d{4}-\d{2}-\d{2})/', basename($inventario), $m) ? $m[1] : date('Y-m-d', filemtime($inventario));
$salida = (string) ($opts['salida'] ?? $raiz . '/reportes/fuentes/Estado_indicadores_tablero.xlsx');

$libro = td_xlsx_leer($inventario, ['Inventario', 'Resumen por fuente', 'Inconsistencias hoja de vida']);
foreach (['Inventario', 'Resumen por fuente', 'Inconsistencias hoja de vida'] as $h) {
    if (empty($libro[$h])) {
        fwrite(STDERR, "El inventario no tiene la hoja «{$h}».\n");
        exit(1);
    }
}

/** Filas de una hoja como arreglos asociativos por encabezado. */
$asociar = function (array $filas): array {
    $enc = array_map(fn ($h) => trim((string) $h), array_shift($filas) ?? []);
    $out = [];
    foreach ($filas as $f) {
        if (td_fila_vacia($f)) {
            continue;
        }
        $r = [];
        foreach ($enc as $i => $h) {
            $r[$h] = isset($f[$i]) && $f[$i] !== '' ? $f[$i] : null;
        }
        $out[] = $r;
    }

    return $out;
};
/** Valor de la primera columna cuyo encabezado empieza por $inicio (los encabezados largos cambian). */
$col = function (array $r, string $inicio) {
    foreach ($r as $k => $v) {
        if (stripos(td_sin_tildes($k), td_sin_tildes($inicio)) === 0) {
            return is_string($v) ? trim($v) : $v;
        }
    }

    return null;
};

$TIPOS = ['A' => 'A · API', 'B' => 'B · Archivo con URL estable', 'C' => 'C · Web, descarga manual', 'D' => 'D · Solicitud por oficio'];
$OBS = ['Económico' => 'Económico', 'Social' => 'Social', 'Ambiental' => 'Ambiental', 'CTeI' => 'CTeI', 'Género' => 'Género'];

/** Frecuencia agrupada para filtrar (la declarada completa queda en otra columna). */
$frecuencia = function (?string $f): string {
    $k = td_clave((string) $f);
    foreach (['diaria' => 'Diaria', 'continua' => 'Continua', 'mensual' => 'Mensual', 'trimestral' => 'Trimestral', 'semestral' => 'Semestral',
        'anual' => 'Anual', 'bienal' => 'Bienal o irregular', 'por convocatoria' => 'Bienal o irregular', 'irregular' => 'Bienal o irregular',
        'cuatrienal' => 'Cuatrienal'] as $ini => $nom) {
        if (str_starts_with($k, $ini)) {
            return $nom;
        }
    }

    return $f ? 'Otra' : 'Sin dato';
};
/** Entidad: lo que va antes de « · » en el nombre de la fuente, sin paréntesis. */
$entidad = function (string $fuente): string {
    $e = explode(' · ', $fuente)[0];
    $e = trim(preg_replace('/\s*\([^)]*\)/u', '', $e) ?? $e);

    return $e;
};
/** Nombre corto de la fuente para ejes y filtros. */
$corto = function (string $fuente): string {
    $partes = preg_split('/,|;| \(/u', $fuente);
    $s = trim($partes[0]);
    if (mb_strlen($s) < 16 && isset($partes[1])) { // «DANE · ECV» solo no basta: «DANE · ECV, anexo de población campesina»
        $s .= ',' . rtrim($partes[1]);
    }

    return mb_strlen($s) > 60 ? rtrim(mb_substr($s, 0, 58)) . '…' : $s;
};
/** Último año que publica el portal, desde textos como «2020-2024 (máx. año hoja: 2024)». */
$anioPortal = function ($v): ?int {
    $s = (string) $v;
    if (preg_match('/m[aá]x\. a[ñn]o hoja:\s*(\d{4})/u', $s, $m)) {
        return (int) $m[1];
    }
    if (preg_match_all('/(19|20)\d{2}/', $s, $m)) {
        return (int) max($m[0]);
    }

    return null;
};

/*
 * Carga de las fuentes manuales (C y D): mes y fecha límite según el calendario de
 * docs/fuentes/ruta-actualizacion.md («Calendario propuesto» y la acción de cada grupo).
 * Si el inventario trae un grupo nuevo, queda «Sin fecha definida» hasta agregarlo aquí.
 */
$CARGA = [
    // C · web, descarga manual
    'ICA-CENSO' => ['Enero (censo 2025 ya publicado)', '2027-01-31'],
    'MINVIVIENDA' => ['Diciembre (revisión anual)', '2026-12-31'],
    'DANE-ENTIC' => ['Diciembre (revisión anual)', '2026-12-31'],
    'INS-PORTAL' => ['Noviembre (con SIVIGILA anual)', '2027-11-30'],
    'REGISTRADURIA' => ['Noviembre de 2027 (tras las elecciones)', '2027-11-30'],
    'SIC-PI' => ['Diciembre (revisión anual)', '2026-12-31'],
    'DANE-C600' => ['Diciembre (revisión anual)', '2026-12-31'],
    'MINTIC-WEB' => ['Diciembre y junio (semestral)', '2026-12-31'],
    'UPME-SIMEC' => ['Diciembre (revisión anual)', '2026-12-31'],
    'ANM-ACC' => ['Febrero (solicitud anual)', '2027-02-28'],
    'CPC-IDC' => ['Junio (publicación del IDC)', '2027-06-30'],
    'DNP-MDM' => ['Diciembre (revisión anual)', '2026-12-31'],
    'ICFES' => ['Diciembre (revisión anual)', '2026-12-31'],
    'MEN-HECAA' => ['Diciembre y junio (semestral)', '2026-12-31'],
    'OCYT' => ['Diciembre (revisión anual)', '2026-12-31'],
    'MINTIC-IBD' => ['Mayo (revisión del IBD)', '2027-05-31'],
    'DANE-ECIRC' => ['Diciembre (revisión anual)', '2026-12-31'],
    // D · solicitud por oficio
    'MEN-SIMAT' => ['Febrero (solicitud anual, cierre SIMAT)', '2027-02-28'],
    'ICBF-SRPA' => ['Febrero (solicitud anual)', '2027-02-28'],
    'SEC-AMB' => ['Febrero (solicitud anual)', '2027-02-28'],
    'RLCPD' => ['Febrero y agosto (semestral)', '2027-02-28'],
    'SIUCE' => ['Febrero (solicitud anual)', '2027-02-28'],
    'SEC-DEPTO' => ['Febrero (solicitud anual)', '2027-02-28'],
    'SEC-SALUD' => ['Enero, abril, julio y octubre (trimestral)', '2027-01-31'],
    'INDEPORTES' => ['Febrero (solicitud anual)', '2027-02-28'],
    'DNP-CTP' => ['Noviembre de 2027 (nuevo periodo de gobierno)', '2027-11-30'],
    'ESPB' => ['Febrero (solicitud anual)', '2027-02-28'],
    'SEC-GOB-SIEDCO' => ['Enero y julio (semestral)', '2027-01-31'],
];
$PLANTILLA = 'Plantilla_indicador_manual.xlsx';

// ------------------------------------------------------------------ hoja Fuentes
$fuentes = [];
foreach ($asociar($libro['Resumen por fuente']) as $r) {
    $grupo = (string) $col($r, 'Grupo');
    $tipo = strtoupper((string) $col($r, 'Tipo'));
    if ($grupo === '' || str_starts_with($grupo, 'Total') || !isset($TIPOS[$tipo])) {
        continue;
    }
    $nombre = (string) $col($r, 'Fuente');
    $manual = in_array($tipo, ['C', 'D'], true);
    $carga = $CARGA[$grupo] ?? null;
    $fuentes[$grupo] = [
        'Código de la fuente' => $grupo,
        'Fuente' => $corto($nombre),
        'Fuente (nombre completo)' => $nombre,
        'Entidad' => $entidad($nombre),
        'Tipo de acceso' => $TIPOS[$tipo],
        'Actualización' => $manual ? 'Manual' : 'Automática',
        'Frecuencia' => $frecuencia($col($r, 'Frecuencia')),
        'Frecuencia declarada' => $col($r, 'Frecuencia') ?? 'Sin dato',
        'Último en la fuente' => $col($r, 'Último en la fuente') ?? 'Sin verificar',
        'Última publicación' => $col($r, 'Última publicación') ?? 'Sin verificar',
        'Próxima publicación esperada' => $col($r, 'Próxima publicación') ?? 'Sin fecha',
        'Indicadores' => (int) $col($r, 'Indicadores'),
        'Desactualizados' => (int) $col($r, 'Desactualizados'),
        'Acceso verificado' => $col($r, 'Acceso verificado') ?? 'Sin dato',
        'Ruta recomendada' => $col($r, 'Ruta recomendada') ?? 'Sin dato',
        'Mes de carga' => $manual ? ($carga[0] ?? 'Sin fecha definida') : 'Automática',
        'Fecha límite de carga' => $manual ? ($carga[1] ?? null) : null,
        'Formato exigido' => $manual ? $PLANTILLA : 'No aplica (descarga automática)',
    ];
}

// Dos grupos con el mismo nombre corto se distinguen por su código.
$repetidos = array_filter(array_count_values(array_column($fuentes, 'Fuente')), fn ($n) => $n > 1);
foreach ($fuentes as $g => $f) {
    if (isset($repetidos[$f['Fuente']])) {
        $fuentes[$g]['Fuente'] .= ' (' . $g . ')';
    }
}

// ------------------------------------------------------------------ hoja Indicadores
$SITUACION = ['si' => 'Desactualizado', 'probable' => 'Desactualizado (probable)', 'no' => 'Al día', 'sin dato' => 'Sin verificar', 'revisar' => 'Por revisar'];
$indicadores = [];
foreach ($asociar($libro['Inventario']) as $r) {
    $id = (string) $col($r, 'ID');
    if ($id === '') {
        continue;
    }
    $tipo = strtoupper(substr((string) $col($r, 'Tipo de acceso'), 0, 1));
    $grupo = (string) $col($r, 'Grupo de fuente');
    $f = $fuentes[$grupo] ?? null;
    $des = td_clave((string) $col($r, 'Desactualizado'));
    $situacion = $SITUACION[$des] ?? 'Sin verificar';
    $esDes = in_array($des, ['si', 'probable'], true);
    $alDia = $des === 'no';
    $notas = (string) $col($r, 'Notas');
    $retirado = stripos($notas, 'Retirado') === 0;
    $manual = in_array($tipo, ['C', 'D'], true);
    $verif = (string) $col($r, 'Acceso verificado');
    $rezago = $col($r, 'Rezago');
    $titulo = (string) $col($r, 'Título');
    $indicadores[] = [
        'Observatorio' => $OBS[(string) $col($r, 'Observatorio')] ?? (string) $col($r, 'Observatorio'),
        'ID' => $id,
        'Indicador' => $id . ' · ' . $titulo,
        'Título' => $titulo,
        'Estado de la ficha' => $retirado ? 'Retirada (fusionada en otra ficha)' : 'Activa',
        'Código de la fuente' => $grupo !== '' ? $grupo : 'Sin fuente',
        'Fuente' => $f['Fuente'] ?? ($grupo !== '' ? $grupo : 'Sin fuente'),
        'Entidad' => $f['Entidad'] ?? 'Sin dato',
        'Operación estadística' => $col($r, 'Operación deducida') ?? 'Sin dato',
        'Tipo de acceso' => $TIPOS[$tipo] ?? 'Sin dato',
        'Actualización' => $manual ? 'Manual' : 'Automática',
        'Frecuencia' => $frecuencia($col($r, 'Frecuencia de la fuente')),
        'Frecuencia declarada' => $col($r, 'Frecuencia de la fuente') ?? 'Sin dato',
        'URL o ID de la fuente' => $col($r, 'URL / ID'),
        'Último en la fuente' => $col($r, 'Último en la fuente') ?? 'Sin verificar',
        'Última publicación de la fuente' => $col($r, 'Última publicación') ?? 'Sin verificar',
        'Próxima publicación esperada' => $f['Próxima publicación esperada'] ?? 'Sin fecha',
        'Último en el portal' => $col($r, 'Último en el portal') ?? 'Sin dato',
        'Último año en el portal' => $anioPortal($col($r, 'Último en el portal')),
        'Rezago (periodos)' => is_numeric($rezago) ? (int) $rezago : null,
        'Situación' => $situacion,
        '¿Desactualizado?' => $esDes ? 'Sí' : ($alDia ? 'No' : 'Sin verificar'),
        'Acceso verificado' => str_starts_with(td_clave($verif), 'si') ? 'Sí, con petición real' : (str_starts_with(td_clave($verif), 'parcial') ? 'Parcial' : 'No'),
        'Ruta recomendada' => $col($r, 'Ruta recomendada') ?? 'Sin dato',
        'Mes de carga' => $manual ? ($f['Mes de carga'] ?? 'Sin fecha definida') : 'Automática',
        'Fecha límite de carga' => $manual ? ($f['Fecha límite de carga'] ?? null) : null,
        'Formato exigido' => $manual ? $PLANTILLA : 'No aplica (descarga automática)',
        'Notas' => $notas !== '' ? $notas : null,
        'Corte del inventario' => $corte,
        // Columnas de conteo para tarjetas y porcentajes.
        'Indicadores' => 1,
        'Automáticos' => $manual ? 0 : 1,
        'Manuales' => $manual ? 1 : 0,
        'Desactualizados' => $esDes ? 1 : 0,
        'Al día' => $alDia ? 1 : 0,
        'Verificados' => ($esDes || $alDia) ? 1 : 0,
        'Sin verificar' => ($esDes || $alDia) ? 0 : 1,
        'Activos' => $retirado ? 0 : 1,
    ];
}

// ------------------------------------------------------------------ hoja Inconsistencias
$inconsistencias = [];
foreach ($asociar($libro['Inconsistencias hoja de vida']) as $r) {
    $ids = (string) $col($r, 'Indicador');
    $n = preg_match_all('/\b\d{4}\b/', $ids);
    $inconsistencias[] = [
        'Indicadores afectados' => $ids,
        'Número de indicadores' => max(1, $n),
        'Campo' => $col($r, 'Campo') ?? 'Sin dato',
        'La hoja de vida dice' => $col($r, 'La hoja de vida dice'),
        'Lo que se encontró' => $col($r, 'Lo que se encontr'),
        'Evidencia' => $col($r, 'Evidencia'),
        'Observatorio' => (function (string $ids) {
            // El primer dígito del código dice el observatorio (1 Económico, 2 Social, 3 Ambiental, 4 CTeI, 5 Género).
            $nombres = ['1' => 'Económico', '2' => 'Social', '3' => 'Ambiental', '4' => 'CTeI', '5' => 'Género'];
            preg_match_all('/\b(\d)\d{3}\b/', $ids, $m);
            $o = array_values(array_unique(array_map(fn ($d) => $nombres[$d] ?? 'Otro', $m[1])));

            return $o ? implode(', ', $o) : 'Sin dato';
        })($ids),
    ];
}

// ------------------------------------------------------------------ hoja Conjuntos automáticos (BD)
$conjuntos = [];
$pdo = cms_pdo();
if ($pdo && td_tablas_listas($pdo)) {
    // Mismos nombres cortos que la columna Observatorio del motor ETL, para que un solo filtro sirva a las dos tablas.
    $obsCorto = ['economico' => 'Económico', 'social' => 'Social', 'ambiente' => 'Ambiental', 'cti' => 'CTeI', 'genero' => 'Género',
        'turismo' => 'Turismo', 'red' => 'Red de Observatorios'];
    $publicado = $pdo->query('SELECT observatorio, activo FROM td_tableros')->fetchAll(PDO::FETCH_KEY_PAIR);
    // La edad se mide con el reloj de la base de datos (NOW()), el mismo con que el motor guarda cada refresco.
    $st = $pdo->query("SELECT slug, nombre, observatorio, origen, origen_cfg, fuente, n_filas, frecuencia_h, actualizado, ultimo_error,
                              TIMESTAMPDIFF(MINUTE, actualizado, NOW()) AS minutos, NOW() AS ahora
                       FROM td_datasets WHERE origen <> 'excel' ORDER BY observatorio, slug");
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $d) {
        $cfg = json_decode((string) $d['origen_cfg'], true) ?: [];
        $host = $d['origen'] === 'url' ? (string) parse_url((string) ($cfg['url'] ?? ''), PHP_URL_HOST) : 'motor ETL (' . ($cfg['fuente'] ?? '?') . ')';
        // Las semillas guardan la hora en UTC (cinco horas adelante): una edad negativa cuenta como recién actualizado.
        $edad = $d['minutos'] !== null ? max(0, (int) $d['minutos']) / 60 : null;
        $frec = (int) $d['frecuencia_h'];
        $error = trim((string) $d['ultimo_error']);
        // Vencido: el cron debió refrescarlo y no lo hizo (dos veces su frecuencia, con un día de gracia).
        $vencido = $frec > 0 && $edad !== null && $edad > max(2 * $frec, $frec + 24);
        // Mismos valores que la columna Estado del motor ETL (OK / Error), más «Vencido».
        $estado = $error !== '' ? 'Error' : ($vencido ? 'Vencido' : 'OK');
        $conjuntos[] = [
            'Conjunto' => $d['slug'],
            'Nombre del conjunto' => $d['nombre'],
            'Observatorio' => $obsCorto[$d['observatorio']] ?? ucfirst((string) $d['observatorio']),
            'Tablero publicado' => (int) ($publicado[$d['observatorio']] ?? 0) === 1 ? 'Sí' : 'No (solo equipo)',
            'Origen' => $d['origen'] === 'url' ? 'API o URL' : 'Motor ETL',
            'Servidor de origen' => $host !== '' ? $host : 'Sin dato',
            'Frecuencia (horas)' => $frec,
            'Última actualización' => $d['actualizado'] ? date('Y-m-d H:i', strtotime((string) $d['actualizado'])) : 'Nunca',
            'Horas desde la última actualización' => $edad !== null ? round($edad, 1) : null,
            'Filas' => (int) $d['n_filas'],
            'Estado' => $estado,
            'Último error' => $error !== '' ? mb_substr(preg_replace('#[A-Z]:[\\\\/][^\s]+|/(var|opt|home)/[^\s]+#i', '[ruta]', $error) ?? $error, 0, 200) : null,
            'Conjuntos' => 1,
            'Con error' => $error !== '' ? 1 : 0,
            'Vencidos' => $error === '' && $vencido ? 1 : 0,
            'Revisado el' => substr((string) $d['ahora'], 0, 16),
        ];
    }
} else {
    fwrite(STDERR, "  Aviso: sin conexión a la base de datos; la hoja «Conjuntos automáticos» queda vacía.\n");
}

// ------------------------------------------------------------------ escribir el Excel
/** Excel mínimo (texto en línea, sin estilos) que lee td_xlsx_tabla y abre Excel. */
function red_xlsx_escribir(string $ruta, array $hojas): void
{
    $x = fn ($s) => htmlspecialchars((string) $s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $colLetra = function (int $i): string {
        $s = '';
        for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
            $s = chr(65 + ($i - 1) % 26) . $s;
        }

        return $s;
    };
    $tmp = $ruta . '.tmp';
    @unlink($tmp);
    $zip = new ZipArchive();
    if ($zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException("No se pudo escribir $ruta");
    }
    $ct = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
    $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>';
    $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
    $i = 0;
    foreach ($hojas as $nombre => $filas) {
        $i++;
        $enc = $filas ? array_keys($filas[0]) : ['Sin datos'];
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><sheetData>';
        $todas = array_merge([array_combine($enc, $enc)], $filas);
        foreach ($todas as $ri => $f) {
            $xml .= '<row r="' . ($ri + 1) . '">';
            foreach ($enc as $ci => $h) {
                $v = $f[$h] ?? null;
                if ($v === null || $v === '') {
                    continue;
                }
                $ref = $colLetra($ci) . ($ri + 1);
                $estilo = $ri === 0 ? ' s="1"' : '';
                $xml .= is_int($v) || is_float($v)
                    ? '<c r="' . $ref . '"' . $estilo . '><v>' . $v . '</v></c>'
                    : '<c r="' . $ref . '"' . $estilo . ' t="inlineStr"><is><t xml:space="preserve">' . $x($v) . '</t></is></c>';
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData><autoFilter ref="A1:' . $colLetra(count($enc) - 1) . max(1, count($todas)) . '"/></worksheet>';
        $zip->addFromString("xl/worksheets/sheet$i.xml", $xml);
        $ct .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        $wb .= '<sheet name="' . $x($nombre) . '" sheetId="' . $i . '" r:id="rId' . $i . '"/>';
        $rels .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $i . '.xml"/>';
    }
    $rels .= '<Relationship Id="rId' . ($i + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>';
    $zip->addFromString('[Content_Types].xml', $ct . '</Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
    $zip->addFromString('xl/workbook.xml', $wb . '</sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', $rels);
    $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
        . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
        . '<borders count="1"><border/></borders><cellStyleXfs count="1"><xf/></cellStyleXfs>'
        . '<cellXfs count="2"><xf numFmtId="0" fontId="0"/><xf numFmtId="0" fontId="1" applyFont="1"/></cellXfs></styleSheet>');
    $zip->close();
    if (!@rename($tmp, $ruta)) {
        @unlink($ruta);
        rename($tmp, $ruta);
    }
}

if (!is_dir(dirname($salida))) {
    mkdir(dirname($salida), 0775, true);
}
red_xlsx_escribir($salida, [
    'Indicadores' => $indicadores,
    'Fuentes' => array_values($fuentes),
    'Inconsistencias' => $inconsistencias,
    'Conjuntos automáticos' => $conjuntos,
]);
$sumar = fn (array $filas, string $c) => array_sum(array_column($filas, $c));
printf("Inventario %s (corte %s)\n", basename($inventario), $corte);
printf("  Indicadores: %d (automáticos %d, manuales %d, desactualizados %d, al día %d de %d verificados)\n",
    count($indicadores), $sumar($indicadores, 'Automáticos'), $sumar($indicadores, 'Manuales'), $sumar($indicadores, 'Desactualizados'),
    $sumar($indicadores, 'Al día'), $sumar($indicadores, 'Verificados'));
printf("  Fuentes: %d · Inconsistencias: %d · Conjuntos automáticos: %d (con error %d, vencidos %d)\n",
    count($fuentes), count($inconsistencias), count($conjuntos), $sumar($conjuntos, 'Con error'), $sumar($conjuntos, 'Vencidos'));
$sinCarga = array_keys(array_filter($fuentes, fn ($f) => $f['Actualización'] === 'Manual' && $f['Fecha límite de carga'] === null));
if ($sinCarga) {
    echo '  Fuentes manuales sin fecha de carga en $CARGA: ' . implode(', ', $sinCarga) . "\n";
}
echo "Escrito: $salida\n";

// ------------------------------------------------------------------ recargar los conjuntos en la BD
if (isset($opts['actualizar'])) {
    if (!$pdo) {
        fwrite(STDERR, "Sin conexión a la base de datos: no se actualizó nada.\n");
        exit(1);
    }
    $def = require __DIR__ . '/tableros/red.php';
    $n = 0;
    foreach ($def['datasets'] as $ds) {
        if (isset($ds['url'])) {
            continue; // el motor ETL lo refresca el cron (td_refrescar_vencidos)
        }
        if (!td_dataset($pdo, $ds['slug'])) {
            echo "  {$ds['slug']}: no está instalado (instale la semilla: php scripts/tableros_semilla.php --obs=red --instalar)\n";
            continue;
        }
        $tabla = td_xlsx_tabla($salida, $ds['hoja'], $ds['columnas']);
        td_dataset_guardar($pdo, [
            'slug' => $ds['slug'], 'nombre' => $ds['nombre'], 'observatorio' => 'red', 'origen' => 'excel',
            'origen_cfg' => ['hoja' => $ds['hoja'], 'libro' => basename($salida)], 'fuente' => $ds['fuente'], 'frecuencia_h' => 0,
        ], $tabla);
        printf("  %-28s %5d filas actualizadas\n", $ds['slug'], $tabla['n']);
        $n++;
    }
    echo "$n conjuntos recargados en la base de datos.\n";
}
