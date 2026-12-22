<?php
/**
 * Tableros de datos nativos (reemplazo de Power BI).
 *
 * Modelo:
 *   td_tableros (uno por observatorio) → td_categorias → td_paginas.
 *   Cada página guarda en `definicion` (JSON) sus filtros y visuales; los
 *   datos salen de td_datasets, que se llenan:
 *     - origen 'excel': subiendo un libro desde el CMS (una hoja = un conjunto),
 *     - origen 'url'  : CSV o JSON (p. ej. datos.gov.co / Socrata) que el cron refresca,
 *     - origen 'etl'  : una capa del motor ETL (propiedades de sus elementos).
 *
 * Los datos se guardan comprimidos y por columnas: las columnas de texto
 * van como diccionario + índices, así una página trae decenas de miles de
 * filas en pocos cientos de KB y el navegador filtra y agrega al instante.
 *
 * El navegador recibe exactamente este formato (ver assets/js/tableros.js):
 *   {"n": filas, "cols": {"Año": {"t":"numero","v":[...]},
 *                         "Municipio": {"t":"texto","k":["Tunja",...],"v":[0,3,...]}}}
 */

require_once __DIR__ . '/../config/database.php';

const TD_SEMILLA_DIR = __DIR__ . '/../data/tableros/semilla';
const TD_MAX_FILAS = 200000;
const TD_USER_AGENT = 'RedObservatoriosBoyaca-Tableros/1.0 (+https://observatorios.boyaca.gov.co)';

/** Columnas que nunca se guardan por defecto (datos personales o texto libre). */
const TD_COLUMNAS_SENSIBLES = '/(nombre de la persona|nombre del titular|titular|c[eé]dula|documento de identidad|n[uú]mero de documento|tel[eé]fono|celular|correo|e-?mail|direcci[oó]n|descripci[oó]n del accidente|observaciones|medidas tomadas)/iu';

// ---------------------------------------------------------------------------
// Utilidades de texto
// ---------------------------------------------------------------------------

function td_slug(string $s): string
{
    $s = td_sin_tildes(mb_strtolower(trim($s), 'UTF-8'));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';

    return trim($s, '-') ?: 'x';
}

/**
 * Quita tildes con una tabla fija. No usa iconv//TRANSLIT: su resultado depende
 * del sistema (en Windows «Belén» → «Bel'en», «Ñ» → «~N»), y eso hacía que el
 * mismo Excel se agrupara distinto en local y en producción.
 */
function td_sin_tildes(string $s): string
{
    static $mapa = null;
    if ($mapa === null) {
        $mapa = [];
        foreach ([
            'a' => 'àáâãäåā', 'e' => 'èéêëē', 'i' => 'ìíîïī', 'o' => 'òóôõöøō', 'u' => 'ùúûüū',
            'n' => 'ñ', 'c' => 'ç', 'y' => 'ýÿ',
            'A' => 'ÀÁÂÃÄÅĀ', 'E' => 'ÈÉÊËĒ', 'I' => 'ÌÍÎÏĪ', 'O' => 'ÒÓÔÕÖØŌ', 'U' => 'ÙÚÛÜŪ',
            'N' => 'Ñ', 'C' => 'Ç', 'Y' => 'Ý',
        ] as $base => $letras) {
            foreach (mb_str_split($letras, 1, 'UTF-8') as $l) {
                $mapa[$l] = $base;
            }
        }
        $mapa += ['ß' => 'ss', 'æ' => 'ae', 'Æ' => 'AE', 'œ' => 'oe', 'Œ' => 'OE', "\u{301}" => '', "\u{303}" => '', "\u{308}" => ''];
    }
    $t = strtr($s, $mapa);

    return preg_replace('/[^\x20-\x7e]/', '', $t) ?? $t;
}

/** Clave para comparar textos: sin tildes, minúsculas y espacios simples. */
function td_clave(string $s): string
{
    return trim(preg_replace('/\s+/', ' ', strtolower(td_sin_tildes($s))) ?? '');
}

/** Limpia un encabezado de Excel: espacios raros, saltos de línea, dobles espacios. */
function td_limpiar_encabezado(string $h): string
{
    $h = str_replace(["\xc2\xa0", "\r", "\n", "\t"], ' ', $h);

    return trim(preg_replace('/\s+/u', ' ', $h) ?? $h);
}

function td_limpiar_valor($v)
{
    if ($v === null) {
        return null;
    }
    if (is_int($v) || is_float($v)) {
        return $v;
    }
    $v = str_replace("\xc2\xa0", ' ', (string) $v);
    $v = trim(preg_replace('/\s+/u', ' ', $v) ?? $v);
    if ($v === '' || $v === '-' || preg_match('/^#(REF|N\/A|DIV\/0|VALUE|NAME|NUM|NULL)[!?]?$/i', $v)) {
        return null;
    }

    return $v;
}

/** ¿Es número? Acepta "1.234,5", "1,234.5", "12,5", "3.4E-2", "15%". */
function td_numero($v): ?float
{
    if (is_int($v) || is_float($v)) {
        return (float) $v;
    }
    if (!is_string($v)) {
        return null;
    }
    $s = trim($v);
    $s = rtrim($s, '%');
    $s = str_replace([' ', '$'], '', $s);
    if ($s === '' || !preg_match('/^[+-]?[\d.,]+(e[+-]?\d+)?$/i', $s)) {
        return null;
    }
    if (preg_match('/e/i', $s)) {
        return is_numeric($s) ? (float) $s : null;
    }
    $coma = strrpos($s, ',');
    $punto = strrpos($s, '.');
    if ($coma !== false && $punto !== false) {
        // El separador que aparece de último es el decimal.
        if ($coma > $punto) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
        } else {
            $s = str_replace(',', '', $s);
        }
    } elseif ($coma !== false) {
        // "12,5" decimal; "1,234,567" miles.
        $s = substr_count($s, ',') > 1 || preg_match('/,\d{3}$/', $s) && strlen($s) > 5
            ? str_replace(',', '', $s)
            : str_replace(',', '.', $s);
    } elseif ($punto !== false && substr_count($s, '.') > 1) {
        $s = str_replace('.', '', $s);
    }

    return is_numeric($s) ? (float) $s : null;
}

function td_es_columna_anio(string $nombre): bool
{
    return (bool) preg_match('/^(a[ñn]o|anio|vigencia|year)(\s+de\s+fecha)?$/iu', trim($nombre));
}

// ---------------------------------------------------------------------------
// Lector de Excel (.xlsx) por streaming — no carga la hoja completa en memoria
// ---------------------------------------------------------------------------

/**
 * Lee un libro .xlsx. Devuelve ['Hoja' => [[c0, c1, ...], ...]].
 *
 * @param string[]|null $soloHojas  si se indica, solo esas hojas
 * @param int           $maxFilas   límite por hoja (0 = sin límite)
 * @throws RuntimeException
 */
function td_xlsx_leer(string $ruta, ?array $soloHojas = null, int $maxFilas = 0): array
{
    if (!class_exists('ZipArchive') || !class_exists('XMLReader')) {
        throw new RuntimeException('El servidor no tiene las extensiones zip y xmlreader de PHP.');
    }
    $zip = new ZipArchive();
    if ($zip->open($ruta) !== true) {
        throw new RuntimeException('No se pudo abrir el archivo: ¿es un Excel .xlsx válido?');
    }
    $hojas = td_xlsx_indice($zip);
    $compartidos = td_xlsx_compartidos($zip);
    $fechas = td_xlsx_estilos_fecha($zip);
    $salida = [];
    foreach ($hojas as $nombre => $entrada) {
        if ($soloHojas !== null && !in_array($nombre, $soloHojas, true)) {
            continue;
        }
        $salida[$nombre] = td_xlsx_hoja($zip, $entrada, $compartidos, $fechas, $maxFilas);
    }
    $zip->close();

    return $salida;
}

/** Nombres de hoja → ruta interna del XML. */
function td_xlsx_indice(ZipArchive $zip): array
{
    $rels = [];
    $xr = (string) $zip->getFromName('xl/_rels/workbook.xml.rels');
    if (preg_match_all('/<Relationship\b[^>]*>/', $xr, $m)) {
        foreach ($m[0] as $tag) {
            if (preg_match('/\bId="([^"]+)"/', $tag, $a) && preg_match('/\bTarget="([^"]+)"/', $tag, $b)) {
                $rels[$a[1]] = $b[1];
            }
        }
    }
    $wb = (string) $zip->getFromName('xl/workbook.xml');
    $hojas = [];
    if (preg_match_all('/<(?:\w+:)?sheet\b[^>]*>/', $wb, $m)) {
        foreach ($m[0] as $tag) {
            if (!preg_match('/\bname="([^"]*)"/', $tag, $n) || !preg_match('/\br:id="([^"]+)"/', $tag, $r)) {
                continue;
            }
            $t = ltrim($rels[$r[1]] ?? '', '/');
            if ($t === '') {
                continue;
            }
            $hojas[html_entity_decode($n[1], ENT_QUOTES | ENT_XML1, 'UTF-8')] = str_starts_with($t, 'xl/') ? $t : 'xl/' . $t;
        }
    }
    if ($hojas === []) {
        throw new RuntimeException('El Excel no tiene hojas legibles.');
    }

    return $hojas;
}

function td_xlsx_compartidos(ZipArchive $zip): array
{
    $raw = $zip->getFromName('xl/sharedStrings.xml');
    if ($raw === false) {
        return [];
    }
    $r = new XMLReader();
    $r->XML($raw, 'UTF-8', LIBXML_NONET | LIBXML_COMPACT | LIBXML_PARSEHUGE);
    $out = [];
    $actual = null;
    $enRph = 0;
    while ($r->read()) {
        if ($r->nodeType === XMLReader::ELEMENT) {
            if ($r->localName === 'si') {
                $actual = '';
            } elseif ($r->localName === 'rPh') {
                $enRph++;
            } elseif ($r->localName === 't' && $actual !== null && $enRph === 0) {
                $actual .= $r->readString();
            }
        } elseif ($r->nodeType === XMLReader::END_ELEMENT) {
            if ($r->localName === 'si') {
                $out[] = $actual ?? '';
                $actual = null;
            } elseif ($r->localName === 'rPh') {
                $enRph--;
            }
        }
    }
    $r->close();

    return $out;
}

/** Índices de estilo (atributo s) cuyo formato numérico es una fecha. */
function td_xlsx_estilos_fecha(ZipArchive $zip): array
{
    $raw = (string) $zip->getFromName('xl/styles.xml');
    if ($raw === '') {
        return [];
    }
    $fmtFecha = array_fill_keys([14, 15, 16, 17, 22, 27, 30, 36, 45, 46, 47, 50, 57], true);
    if (preg_match_all('/<numFmt\b[^>]*numFmtId="(\d+)"[^>]*formatCode="([^"]*)"/', $raw, $m, PREG_SET_ORDER)) {
        foreach ($m as $f) {
            $code = preg_replace('/\[[^\]]*\]|"[^"]*"|\\\\./', '', html_entity_decode($f[2])) ?? '';
            if (preg_match('/[dy]/i', $code) || preg_match('/m.*[dy]|[dy].*m/i', $code)) {
                $fmtFecha[(int) $f[1]] = true;
            }
        }
    }
    $out = [];
    if (preg_match('/<cellXfs\b[^>]*>(.*?)<\/cellXfs>/s', $raw, $cx) && preg_match_all('/<xf\b[^>]*>/', $cx[1], $xfs)) {
        foreach ($xfs[0] as $i => $xf) {
            if (preg_match('/numFmtId="(\d+)"/', $xf, $n) && isset($fmtFecha[(int) $n[1]])) {
                $out[$i] = true;
            }
        }
    }

    return $out;
}

/**
 * Filas de una hoja. Con $porFila cada fila se entrega a la función en vez de
 * guardarse (hojas enormes); si la función devuelve false se deja de leer.
 */
function td_xlsx_hoja(ZipArchive $zip, string $entrada, array $compartidos, array $fechas, int $maxFilas, ?callable $porFila = null): array
{
    $tmp = tempnam(sys_get_temp_dir(), 'tdx');
    $in = $zip->getStream($entrada);
    if (!$in || $tmp === false) {
        return [];
    }
    $out = fopen($tmp, 'wb');
    stream_copy_to_stream($in, $out);
    fclose($in);
    fclose($out);

    $r = new XMLReader();
    if (!$r->open($tmp, 'UTF-8', LIBXML_NONET | LIBXML_COMPACT | LIBXML_PARSEHUGE)) {
        @unlink($tmp);

        return [];
    }
    $filas = [];
    $fila = null;
    $col = 0;
    $tipo = '';
    $estilo = -1;
    $valor = null;
    $ultimaCol = -1;
    while ($r->read()) {
        if ($r->nodeType === XMLReader::ELEMENT) {
            switch ($r->localName) {
                case 'row':
                    $fila = [];
                    $ultimaCol = -1;
                    if ($r->isEmptyElement) {
                        if ($porFila === null) {
                            $filas[] = [];
                        }
                        $fila = null;
                    }
                    break;
                case 'c':
                    $ref = (string) $r->getAttribute('r');
                    $col = $ref !== '' ? td_xlsx_columna($ref) : $ultimaCol + 1;
                    $ultimaCol = $col;
                    $tipo = (string) $r->getAttribute('t');
                    $estilo = (int) ($r->getAttribute('s') ?? -1);
                    $valor = null;
                    if ($r->isEmptyElement && $fila !== null) {
                        $fila[$col] = null;
                    }
                    break;
                case 'v':
                    $valor = $r->readString();
                    break;
                case 'is':
                    $valor = '';
                    break;
                case 't':
                    if ($tipo === 'inlineStr') {
                        $valor .= $r->readString();
                    }
                    break;
            }
        } elseif ($r->nodeType === XMLReader::END_ELEMENT) {
            if ($r->localName === 'c' && $fila !== null) {
                $fila[$col] = td_xlsx_celda($valor, $tipo, $estilo, $compartidos, $fechas);
            } elseif ($r->localName === 'row' && $fila !== null) {
                $linea = [];
                if ($fila !== []) {
                    $max = max(array_keys($fila));
                    for ($i = 0; $i <= $max; $i++) {
                        $linea[] = $fila[$i] ?? null;
                    }
                }
                $fila = null;
                if ($porFila !== null) {
                    if ($porFila($linea) === false) {
                        break;
                    }
                    continue;
                }
                $filas[] = $linea;
                if ($maxFilas > 0 && count($filas) >= $maxFilas) {
                    break;
                }
            }
        }
    }
    $r->close();
    @unlink($tmp);
    while ($filas !== [] && td_fila_vacia(end($filas))) {
        array_pop($filas);
    }

    return $filas;
}

function td_xlsx_columna(string $ref): int
{
    $n = 0;
    for ($i = 0, $l = strlen($ref); $i < $l; $i++) {
        $o = ord($ref[$i]);
        if ($o < 65 || $o > 90) {
            break;
        }
        $n = $n * 26 + ($o - 64);
    }

    return $n - 1;
}

function td_xlsx_celda(?string $v, string $tipo, int $estilo, array $compartidos, array $fechas)
{
    if ($v === null) {
        return null;
    }
    switch ($tipo) {
        case 's':
            return $compartidos[(int) $v] ?? null;
        case 'inlineStr':
        case 'str':
            return $v;
        case 'b':
            return $v === '1' ? 'Sí' : 'No';
        case 'e':
            return null;
    }
    if (!is_numeric($v)) {
        return $v;
    }
    $n = $v + 0;
    if (isset($fechas[$estilo]) && $n > 0 && $n < 2958466) {
        // Serial de Excel (base 1899-12-30) → fecha ISO; 9999-12-31 = "sin dato".
        $ts = (int) round(($n - 25569) * 86400);
        $f = gmdate('Y-m-d', $ts);

        return $f >= '9999-01-01' ? null : $f;
    }

    return $n;
}

function td_fila_vacia(array $fila): bool
{
    foreach ($fila as $v) {
        if ($v !== null && trim((string) $v) !== '') {
            return false;
        }
    }

    return true;
}

/** Lee un CSV (detecta separador , ; o tabulador y la codificación). */
function td_csv_filas(string $texto): array
{
    if (str_starts_with($texto, "\xEF\xBB\xBF")) {
        $texto = substr($texto, 3);
    }
    if (!mb_check_encoding($texto, 'UTF-8')) {
        $texto = mb_convert_encoding($texto, 'UTF-8', 'Windows-1252');
    }
    $primera = strtok($texto, "\n") ?: '';
    $sep = ',';
    $mejor = 0;
    foreach ([',', ';', "\t", '|'] as $s) {
        $c = substr_count($primera, $s);
        if ($c > $mejor) {
            $mejor = $c;
            $sep = $s;
        }
    }
    $h = fopen('php://temp', 'w+');
    fwrite($h, $texto);
    rewind($h);
    $filas = [];
    while (($f = fgetcsv($h, 0, $sep, '"', '')) !== false) {
        if ($f === [null]) {
            continue;
        }
        $filas[] = $f;
        if (count($filas) > TD_MAX_FILAS) {
            break;
        }
    }
    fclose($h);

    return $filas;
}

// ---------------------------------------------------------------------------
// De filas crudas a tabla tipada
// ---------------------------------------------------------------------------

/**
 * Localiza el encabezado (primera fila "de títulos" en las 15 primeras) y
 * devuelve ['encabezados' => [...], 'filas' => [...]] sin filas vacías.
 */
function td_detectar_tabla(array $filas): array
{
    $inicio = 0;
    $mejor = -1;
    foreach (array_slice($filas, 0, 15, true) as $i => $f) {
        $llenas = 0;
        $textos = 0;
        foreach ($f as $v) {
            if ($v !== null && trim((string) $v) !== '') {
                $llenas++;
                if (!is_numeric($v)) {
                    $textos++;
                }
            }
        }
        if ($llenas >= 2 && $textos >= max(2, (int) ceil($llenas * 0.6))) {
            $puntaje = $llenas * 10 + $textos;
            if ($puntaje > $mejor) {
                $mejor = $puntaje;
                $inicio = $i;
            }
            if ($llenas >= 3) {
                break;
            }
        }
    }
    $enc = [];
    $vistos = [];
    foreach ($filas[$inicio] ?? [] as $i => $h) {
        $h = td_limpiar_encabezado((string) ($h ?? ''));
        if ($h === '') {
            $h = 'Columna ' . ($i + 1);
        }
        $base = $h;
        $k = 2;
        while (isset($vistos[td_clave($h)])) {
            $h = $base . ' (' . $k++ . ')';
        }
        $vistos[td_clave($h)] = true;
        $enc[$i] = $h;
    }
    $datos = [];
    foreach (array_slice($filas, $inicio + 1) as $f) {
        if (!td_fila_vacia($f)) {
            $datos[] = $f;
        }
    }

    return ['encabezados' => $enc, 'filas' => $datos];
}

/** Tipo sugerido para una columna a partir de sus valores. */
function td_inferir_tipo(string $nombre, array $valores): string
{
    if (td_es_columna_anio($nombre)) {
        return 'anio';
    }
    $n = 0;
    $num = 0;
    $fechas = 0;
    foreach ($valores as $v) {
        $v = td_limpiar_valor($v);
        if ($v === null) {
            continue;
        }
        $n++;
        if (td_numero($v) !== null) {
            $num++;
        } elseif (is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}/', $v)) {
            $fechas++;
        }
        if ($n >= 3000) {
            break;
        }
    }
    if ($n === 0) {
        return 'texto';
    }
    if ($fechas / $n >= 0.9) {
        return 'fecha';
    }
    // Los códigos (DANE, arancel...) son números pero se tratan como texto.
    if (preg_match('/(c[oó]d(igo)?|dane|nit|id\b|arancel|cons\b)/iu', $nombre)) {
        return 'texto';
    }

    return $num / $n >= 0.95 ? 'numero' : 'texto';
}

/**
 * Convierte encabezados + filas en tabla tipada según una lista de columnas:
 *   [['n' => 'Nombre visible', 'o' => 'Encabezado en Excel', 't' => 'texto|numero|anio|fecha'], ...]
 * Columnas derivadas: ['n' => 'Periodo', 'formula' => 'periodo', 'de' => ['Año', 'Mes']].
 *
 * @throws RuntimeException si falta una columna requerida
 */
function td_tabla_tipada(array $encabezados, array $filas, array $columnas, int $maxFilas = TD_MAX_FILAS): array
{
    $porClave = [];
    foreach ($encabezados as $i => $h) {
        $porClave[td_clave($h)] = $i;
    }
    $mapa = [];
    $faltan = [];
    foreach ($columnas as $c) {
        if (!empty($c['formula'])) {
            continue;
        }
        $origen = $c['o'] ?? $c['n'];
        $idx = $porClave[td_clave($origen)] ?? $porClave[td_clave($c['n'])] ?? null;
        if ($idx === null) {
            $faltan[] = $origen;
            continue;
        }
        $mapa[$c['n']] = $idx;
    }
    if ($faltan !== []) {
        throw new RuntimeException('Faltan columnas en la hoja: ' . implode(', ', $faltan) . '.');
    }

    $cols = [];
    foreach ($columnas as $c) {
        $cols[$c['n']] = [];
    }
    $n = 0;
    foreach ($filas as $f) {
        foreach ($columnas as $c) {
            if (!empty($c['formula'])) {
                continue;
            }
            $cols[$c['n']][] = td_convertir($f[$mapa[$c['n']]] ?? null, $c['t'] ?? 'texto');
        }
        $n++;
        if ($n >= $maxFilas) {
            break;
        }
    }
    // Renombrar valores largos: ['valores' => ['Inicio del texto original' => 'Nombre corto']].
    foreach ($columnas as $c) {
        if (empty($c['valores']) || !is_array($c['valores'])) {
            continue;
        }
        $reglas = [];
        foreach ($c['valores'] as $desde => $hacia) {
            $reglas[td_clave((string) $desde)] = (string) $hacia;
        }
        $cache = [];
        foreach ($cols[$c['n']] as $i => $v) {
            if ($v === null) {
                continue;
            }
            if (!array_key_exists($v, $cache)) {
                $cache[$v] = $v;
                $k = td_clave((string) $v);
                foreach ($reglas as $desde => $hacia) {
                    if ($desde !== '' && str_starts_with($k, $desde)) {
                        $cache[$v] = $hacia;
                        break;
                    }
                }
            }
            $cols[$c['n']][$i] = $cache[$v];
        }
    }
    foreach ($columnas as $c) {
        if (!empty($c['formula'])) {
            $cols[$c['n']] = td_columna_derivada($c, $cols, $n);
        }
    }
    foreach ($columnas as $c) {
        if (($c['t'] ?? 'texto') === 'texto' && empty($c['sin_unificar'])) {
            $cols[$c['n']] = td_unificar_variantes($cols[$c['n']]);
        }
    }

    return ['n' => $n, 'columnas' => $columnas, 'cols' => $cols];
}

function td_convertir($v, string $tipo)
{
    $v = td_limpiar_valor($v);
    if ($v === null) {
        return null;
    }
    switch ($tipo) {
        case 'numero':
            $x = td_numero($v);
            if ($x === null) {
                return null;
            }

            return floor($x) == $x && abs($x) < 1e15 ? (int) $x : $x;
        case 'anio':
            if (is_numeric($v)) {
                return (int) $v;
            }

            return preg_match('/(1[89]\d{2}|20\d{2})/', (string) $v, $m) ? (int) $m[1] : null;
        case 'fecha':
            return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}/', $v) ? substr($v, 0, 10) : (string) $v;
        default:
            if (is_float($v) && floor($v) == $v && abs($v) < 1e15) {
                return (string) (int) $v;
            }

            return (string) $v;
    }
}

function td_columna_derivada(array $c, array $cols, int $n): array
{
    $de = $c['de'] ?? [];
    $out = [];
    for ($i = 0; $i < $n; $i++) {
        $vals = array_map(fn ($k) => $cols[$k][$i] ?? null, $de);
        switch ($c['formula']) {
            case 'periodo': // Año + mes (número) → "2024-03"
                $out[] = $vals[0] !== null && $vals[1] !== null ? sprintf('%04d-%02d', (int) $vals[0], (int) $vals[1]) : null;
                break;
            case 'concatenar':
                $out[] = implode(' · ', array_filter($vals, fn ($x) => $x !== null && $x !== ''));
                break;
            default:
                $out[] = null;
        }
    }

    return $out;
}

/**
 * Une variantes de escritura del mismo valor ("BOYACA" / "Boyacá" /
 * "Inventario bovino" / "Inventario Bovino ") a la forma más frecuente.
 */
function td_unificar_variantes(array $valores): array
{
    $conteo = [];
    foreach ($valores as $v) {
        if ($v !== null) {
            $conteo[$v] = ($conteo[$v] ?? 0) + 1;
        }
    }
    $grupos = [];
    foreach ($conteo as $v => $c) {
        $grupos[td_clave((string) $v)][(string) $v] = $c;
    }
    $reemplazo = [];
    foreach ($grupos as $variantes) {
        if (count($variantes) < 2) {
            continue;
        }
        // Gana la más frecuente; en empate, la que tiene tildes / mayúscula inicial.
        uksort($variantes, function ($a, $b) use ($variantes) {
            $d = $variantes[$b] <=> $variantes[$a];
            if ($d !== 0) {
                return $d;
            }

            return strlen($b) <=> strlen($a) ?: strcmp($a, $b);
        });
        $gana = (string) array_key_first($variantes);
        foreach ($variantes as $v => $_) {
            if ((string) $v !== $gana) {
                $reemplazo[(string) $v] = $gana;
            }
        }
    }
    if ($reemplazo === []) {
        return $valores;
    }
    foreach ($valores as $i => $v) {
        if ($v !== null && isset($reemplazo[$v])) {
            $valores[$i] = $reemplazo[$v];
        }
    }

    return $valores;
}

/** Propuesta de columnas para un conjunto nuevo (las sensibles quedan desmarcadas). */
function td_proponer_columnas(array $encabezados, array $filas): array
{
    $out = [];
    foreach ($encabezados as $i => $h) {
        $muestra = [];
        foreach ($filas as $j => $f) {
            $muestra[] = $f[$i] ?? null;
            if ($j > 3000) {
                break;
            }
        }
        $vacia = true;
        foreach ($muestra as $v) {
            if (td_limpiar_valor($v) !== null) {
                $vacia = false;
                break;
            }
        }
        $out[] = [
            'n' => $h,
            'o' => $h,
            't' => td_inferir_tipo($h, $muestra),
            'incluir' => !$vacia && !preg_match(TD_COLUMNAS_SENSIBLES, $h),
            'sensible' => (bool) preg_match(TD_COLUMNAS_SENSIBLES, $h),
            'ejemplo' => (string) (td_limpiar_valor($muestra[0] ?? null) ?? ''),
        ];
    }

    return $out;
}

// ---------------------------------------------------------------------------
// Codificación por columnas
// ---------------------------------------------------------------------------

/** Tabla tipada → estructura por columnas con diccionario para textos. */
function td_codificar(array $tabla): array
{
    $cols = [];
    foreach ($tabla['columnas'] as $c) {
        $vals = $tabla['cols'][$c['n']] ?? [];
        $t = $c['t'] ?? 'texto';
        if ($t === 'texto' || $t === 'fecha') {
            $dic = [];
            $idx = [];
            foreach ($vals as $v) {
                if ($v === null) {
                    $idx[] = -1;
                    continue;
                }
                if (!isset($dic[$v])) {
                    $dic[$v] = count($dic);
                }
                $idx[] = $dic[$v];
            }
            $cols[$c['n']] = ['t' => $t, 'k' => array_map('strval', array_keys($dic)), 'v' => $idx];
        } else {
            $cols[$c['n']] = ['t' => $t === 'anio' ? 'anio' : 'numero', 'v' => array_values($vals)];
        }
    }

    return ['n' => (int) $tabla['n'], 'cols' => $cols];
}

function td_empacar(array $cod): string
{
    return gzcompress(json_encode($cod, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_INVALID_UTF8_SUBSTITUTE), 6);
}

function td_desempacar(?string $blob): ?array
{
    if ($blob === null || $blob === '') {
        return null;
    }
    $json = @gzuncompress($blob);
    if ($json === false) {
        return null;
    }
    $d = json_decode($json, true);

    return is_array($d) ? $d : null;
}

/** Valor de la fila $i de una columna codificada. */
function td_valor(array $col, int $i)
{
    $v = $col['v'][$i] ?? null;
    if (isset($col['k'])) {
        return $v === null || $v < 0 ? null : ($col['k'][$v] ?? null);
    }

    return $v;
}

// ---------------------------------------------------------------- protección de víctimas
/** Con menos casos que esto en un municipio no se muestra nada que describa a las personas. */
const TD_MINIMO_CASOS = 5;
/** Columnas que describen a la persona o la fecha exacta (mismo criterio en assets/js/tableros.js). */
const TD_COL_PERSONA = '/^(edad|ciclo de vida|orden|grupo|sexo|relaci[oó]n|lugar|arma|modalidad|medio|discapacidad|tipo de discapacidad|etnia|pertenencia|nivel educativo|zona|se identifica|g[eé]nero|semanas|estado|escenario|causa|rango|raz[oó]n|circunstancia|presunto|mes|periodo|desagregaci|categor|f[ií]sica|visual|auditiva|intelectual|psicosocial|sordoceguera|m[uú]ltiple)/iu';

/** ¿El conjunto habla de víctimas o pacientes? (violencias, muertes, salud, delitos) */
function td_es_sensible(array $meta): bool
{
    if (!in_array($meta['observatorio'] ?? '', ['social', 'genero', 'seguridad'], true)) {
        return false;
    }

    return (bool) preg_match('/violencia|feminicid|homicid|suicid|muerte|mortalidad|vih|v[ií]ctima|atenci|discapacidad|reincorpor|desmoviliz|tr[aá]nsito|extorsi|hurto|delito|fecundidad|materno|nacimiento|embaraz|consejos de la juventud|consejos municipales de juventud/iu', (string) ($meta['nombre'] ?? '') . ' ' . (string) ($meta['slug'] ?? ''));
}

/**
 * Reordena las filas por sus propios valores. Los conjuntos «…_orientacion»
 * salen del mismo archivo que otros con municipio y edad; en el orden original
 * se podían cruzar fila a fila.
 */
function td_reordenar(array $cod): array
{
    $claves = [];
    for ($i = 0; $i < $cod['n']; $i++) {
        $k = '';
        foreach ($cod['cols'] as $col) {
            $k .= td_valor($col, $i) . "\x1f";
        }
        $claves[$i] = $k;
    }
    asort($claves, SORT_STRING);
    $orden = array_keys($claves);
    foreach ($cod['cols'] as &$col) {
        $v = $col['v'];
        $col['v'] = array_map(static fn ($i) => $v[$i] ?? null, $orden);
    }
    unset($col);

    return $cod;
}

/**
 * Filas para la descarga pública: donde un municipio tiene menos de
 * TD_MINIMO_CASOS en el año, las características quedan como «Reservado».
 */
function td_reservar_filas(array $filas): array
{
    if (!$filas) {
        return $filas;
    }
    $cols = array_keys($filas[0]);
    $uno = static function (string $patron) use ($cols): ?string {
        $c = array_values(preg_grep($patron, $cols));

        return $c[0] ?? null;
    };
    $muni = $uno('/^(municipio|territorio)/iu');
    if ($muni === null) {
        return $filas;
    }
    $ano = $uno('/^(a[nñ]o|vigencia)$/iu');
    $peso = $uno('/^(casos|v[ií]ctimas|feminicidios)$/iu');
    $persona = array_values(preg_grep(TD_COL_PERSONA, $cols));
    $casos = [];
    foreach ($filas as $f) {
        $k = $f[$muni] . '|' . ($ano !== null ? $f[$ano] : '');
        $casos[$k] = ($casos[$k] ?? 0) + ($peso !== null ? (float) $f[$peso] : 1);
    }
    foreach ($filas as &$f) {
        if ($casos[$f[$muni] . '|' . ($ano !== null ? $f[$ano] : '')] < TD_MINIMO_CASOS) {
            foreach ($persona as $c) {
                $f[$c] = is_string($f[$c]) ? 'Reservado' : null;
            }
        }
    }
    unset($f);

    return $filas;
}

/** Conjunto codificado → filas asociativas (para CSV y la API). */
function td_filas(array $cod, ?array $soloCols = null): array
{
    $nombres = $soloCols ?? array_keys($cod['cols']);
    $out = [];
    for ($i = 0; $i < $cod['n']; $i++) {
        $f = [];
        foreach ($nombres as $c) {
            $f[$c] = isset($cod['cols'][$c]) ? td_valor($cod['cols'][$c], $i) : null;
        }
        $out[] = $f;
    }

    return $out;
}

// ---------------------------------------------------------------------------
// Persistencia de conjuntos de datos
// ---------------------------------------------------------------------------

function td_dataset(PDO $pdo, string $slug, bool $conDatos = false): ?array
{
    $campos = 'id, slug, nombre, observatorio, origen, origen_cfg, columnas, fuente, n_filas, frecuencia_h, actualizado, ultimo_error'
        . ($conDatos ? ', datos' : '');
    $st = $pdo->prepare("SELECT $campos FROM td_datasets WHERE slug = ?");
    $st->execute([$slug]);
    $r = $st->fetch(PDO::FETCH_ASSOC);

    return $r ? td_dataset_normalizar($r) : null;
}

function td_datasets(PDO $pdo, ?string $observatorio = null): array
{
    $sql = 'SELECT id, slug, nombre, observatorio, origen, origen_cfg, columnas, fuente, n_filas, frecuencia_h, actualizado, ultimo_error FROM td_datasets';
    $args = [];
    if ($observatorio !== null) {
        $sql .= ' WHERE observatorio = ? OR observatorio IS NULL';
        $args[] = $observatorio;
    }
    $sql .= ' ORDER BY nombre';
    $st = $pdo->prepare($sql);
    $st->execute($args);

    return array_map('td_dataset_normalizar', $st->fetchAll(PDO::FETCH_ASSOC));
}

function td_dataset_normalizar(array $r): array
{
    $r['origen_cfg'] = json_decode((string) ($r['origen_cfg'] ?? ''), true) ?: [];
    $r['columnas'] = json_decode((string) ($r['columnas'] ?? ''), true) ?: [];

    return $r;
}

/** Crea o reemplaza los datos de un conjunto. */
function td_dataset_guardar(PDO $pdo, array $meta, array $tabla): void
{
    $cod = td_codificar($tabla);
    $blob = td_empacar($cod);
    $cols = array_map(function ($c) {
        return array_filter([
            'n' => $c['n'],
            'o' => $c['o'] ?? null,
            't' => $c['t'] ?? 'texto',
            'formula' => $c['formula'] ?? null,
            'de' => $c['de'] ?? null,
            'sin_unificar' => $c['sin_unificar'] ?? null,
            'valores' => $c['valores'] ?? null,
        ], fn ($v) => $v !== null);
    }, $tabla['columnas']);
    $st = $pdo->prepare(
        'INSERT INTO td_datasets (slug, nombre, observatorio, origen, origen_cfg, columnas, fuente, n_filas, datos, frecuencia_h, actualizado, ultimo_error)
         VALUES (?,?,?,?,?,?,?,?,?,?,NOW(),NULL)
         ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), observatorio = VALUES(observatorio), origen = VALUES(origen),
           origen_cfg = VALUES(origen_cfg), columnas = VALUES(columnas), fuente = VALUES(fuente), n_filas = VALUES(n_filas),
           datos = VALUES(datos), frecuencia_h = VALUES(frecuencia_h), actualizado = NOW(), ultimo_error = NULL'
    );
    $st->bindValue(1, $meta['slug']);
    $st->bindValue(2, $meta['nombre']);
    $st->bindValue(3, $meta['observatorio'] ?? null);
    $st->bindValue(4, $meta['origen'] ?? 'excel');
    $st->bindValue(5, json_encode($meta['origen_cfg'] ?? new stdClass(), JSON_UNESCAPED_UNICODE));
    $st->bindValue(6, json_encode(array_values($cols), JSON_UNESCAPED_UNICODE));
    $st->bindValue(7, $meta['fuente'] ?? null);
    $st->bindValue(8, (int) $tabla['n'], PDO::PARAM_INT);
    $st->bindValue(9, $blob, PDO::PARAM_LOB);
    $st->bindValue(10, (int) ($meta['frecuencia_h'] ?? 0), PDO::PARAM_INT);
    $st->execute();
}

function td_dataset_error(PDO $pdo, string $slug, string $error): void
{
    $pdo->prepare('UPDATE td_datasets SET ultimo_error = ? WHERE slug = ?')
        ->execute([mb_substr($error, 0, 590), $slug]);
}

/** Datos codificados de un conjunto (solo las columnas pedidas, si se indican). */
function td_dataset_datos(PDO $pdo, string $slug, ?array $soloCols = null): ?array
{
    $ds = td_dataset($pdo, $slug, true);
    if (!$ds) {
        return null;
    }
    $cod = td_desempacar($ds['datos'] ?? null) ?? ['n' => 0, 'cols' => []];
    if ($soloCols !== null) {
        $cod['cols'] = array_intersect_key($cod['cols'], array_flip($soloCols));
    }
    unset($ds['datos']);
    if (str_ends_with($slug, '_orientacion')) {
        $cod = td_reordenar($cod);
    }

    return ['meta' => $ds, 'datos' => $cod];
}

// ---------------------------------------------------------------------------
// Preparación: filtrar filas y agrupar sumando (hojas de cientos de miles de filas)
// ---------------------------------------------------------------------------

/**
 * Aplica las opciones de preparación de un conjunto (guardadas en origen_cfg):
 *   'filtrar' => ['Columna' => ['valor', ...]]   conserva solo esas filas
 *   'agrupar' => true | ['Col a sumar', ...]     una fila por combinación de las
 *                demás columnas, sumando las numéricas (o las indicadas).
 * Las tasas y porcentajes no se suman: no deben ir en un conjunto agrupado.
 */
function td_preparar_tabla(array $tabla, array $cfg): array
{
    $n = $tabla['n'];
    $cols = $tabla['cols'];
    $filtros = [];
    foreach ((array) ($cfg['filtrar'] ?? []) as $col => $vals) {
        if (isset($cols[$col])) {
            $filtros[$col] = array_fill_keys(array_map(fn ($v) => td_clave((string) $v), (array) $vals), true);
        }
    }
    $agrupar = $cfg['agrupar'] ?? false;
    if ($filtros === [] && !$agrupar) {
        return $tabla;
    }
    $sumar = [];
    if ($agrupar) {
        foreach ($tabla['columnas'] as $c) {
            $suma = is_array($agrupar) ? in_array($c['n'], $agrupar, true) : ($c['t'] ?? 'texto') === 'numero';
            if ($suma) {
                $sumar[] = $c['n'];
            }
        }
    }
    $claves = array_values(array_diff(array_keys($cols), $sumar));
    $out = array_fill_keys(array_keys($cols), []);
    $pos = [];
    $m = 0;
    $cacheFiltro = [];
    for ($i = 0; $i < $n; $i++) {
        foreach ($filtros as $col => $ok) {
            $v = (string) ($cols[$col][$i] ?? '');
            $k = $cacheFiltro[$col][$v] ??= isset($ok[td_clave($v)]);
            if (!$k) {
                continue 2;
            }
        }
        if (!$agrupar) {
            foreach ($cols as $col => $vals) {
                $out[$col][] = $vals[$i];
            }
            $m++;
            continue;
        }
        $llave = '';
        foreach ($claves as $col) {
            $llave .= ($cols[$col][$i] ?? "\0") . "\x1f";
        }
        if (!isset($pos[$llave])) {
            $pos[$llave] = $m++;
            foreach ($claves as $col) {
                $out[$col][] = $cols[$col][$i];
            }
            foreach ($sumar as $col) {
                $out[$col][] = $cols[$col][$i];
            }
            continue;
        }
        $j = $pos[$llave];
        foreach ($sumar as $col) {
            $v = $cols[$col][$i];
            if ($v !== null) {
                $out[$col][$j] = ($out[$col][$j] ?? 0) + $v;
            }
        }
    }
    foreach ($sumar as $col) {
        foreach ($out[$col] as $j => $v) {
            if (is_float($v) && floor($v) == $v && abs($v) < 1e15) {
                $out[$col][$j] = (int) $v;
            } elseif (is_float($v)) {
                $out[$col][$j] = round($v, 6);
            }
        }
    }

    return ['n' => $m, 'columnas' => $tabla['columnas'], 'cols' => $out];
}

/** Une dos tablas tipadas con las mismas columnas. */
function td_tabla_unir(?array $a, array $b): array
{
    if ($a === null) {
        return $b;
    }
    foreach ($b['cols'] as $col => $vals) {
        array_push($a['cols'][$col], ...$vals);
    }
    $a['n'] += $b['n'];

    return $a;
}

/**
 * Libro abierto con su índice y textos compartidos, reutilizado entre hojas
 * del mismo archivo. td_xlsx_libro(null) lo cierra (antes de borrar el archivo).
 */
function td_xlsx_libro(?string $ruta): ?array
{
    static $ctx = null;
    $id = $ruta !== null ? realpath($ruta) . '|' . filemtime($ruta) : null;
    if ($ctx !== null && ($id === null || $ctx['id'] !== $id)) {
        $ctx['zip']->close();
        $ctx = null;
    }
    if ($id === null || $ctx !== null) {
        return $ctx;
    }
    $zip = new ZipArchive();
    if ($zip->open($ruta) !== true) {
        throw new RuntimeException('No se pudo abrir el archivo: ¿es un Excel .xlsx válido?');
    }
    $ctx = ['id' => $id, 'zip' => $zip, 'indice' => td_xlsx_indice($zip), 'compartidos' => td_xlsx_compartidos($zip), 'fechas' => td_xlsx_estilos_fecha($zip)];

    return $ctx;
}

/**
 * Lee una hoja de un .xlsx directamente a tabla tipada, por bloques, aplicando
 * filtrar/agrupar en el camino: así una hoja de un millón de filas cabe en
 * memoria si el resultado agrupado es pequeño.
 *
 * @throws RuntimeException
 */
function td_xlsx_tabla(string $ruta, string $hoja, array $columnas, array $cfg = []): array
{
    $c = td_xlsx_libro($ruta);
    $entrada = null;
    foreach ($c['indice'] as $nombre => $e) {
        if (td_clave($nombre) === td_clave($hoja)) {
            $entrada = $e;
            break;
        }
    }
    if ($entrada === null) {
        throw new RuntimeException("No existe la hoja «{$hoja}» en el libro.");
    }
    $preparar = !empty($cfg['agrupar']) || !empty($cfg['filtrar']);
    $bloque = $preparar ? 40000 : PHP_INT_MAX;
    $enc = null;
    $buf = [];
    $tabla = null;
    $excede = false;
    $vaciar = function () use (&$buf, &$enc, &$tabla, &$excede, $columnas, $cfg, $preparar) {
        if ($buf === []) {
            return;
        }
        $t = td_tabla_tipada($enc, $buf, $columnas, PHP_INT_MAX);
        $buf = [];
        $tabla = td_tabla_unir($tabla, $preparar ? td_preparar_tabla($t, $cfg) : $t);
        if ($preparar && $tabla['n'] > 4 * TD_MAX_FILAS) {
            $tabla = td_preparar_tabla($tabla, $cfg);
        }
        if ($tabla['n'] > 4 * TD_MAX_FILAS) {
            $excede = true;
        }
    };
    td_xlsx_hoja($c['zip'], $entrada, $c['compartidos'], $c['fechas'], 0, function (array $f) use (&$buf, &$enc, &$excede, $vaciar, $bloque) {
        if ($enc === null) {
            $buf[] = $f;
            if (count($buf) >= 15) {
                $t = td_detectar_tabla($buf);
                $enc = $t['encabezados'];
                $buf = $t['filas'];
            }

            return true;
        }
        if (!td_fila_vacia($f)) {
            $buf[] = $f;
        }
        if (count($buf) >= $bloque) {
            $vaciar();
        }

        return !$excede;
    });
    if ($enc === null) {
        $t = td_detectar_tabla($buf);
        $enc = $t['encabezados'];
        $buf = $t['filas'];
    }
    $vaciar();
    if ($tabla === null || $tabla['n'] === 0) {
        throw new RuntimeException('La hoja no tiene filas de datos.');
    }
    if ($preparar) {
        // Las variantes de escritura se unifican sobre el total y se vuelve a agrupar.
        foreach ($columnas as $col) {
            if (($col['t'] ?? 'texto') === 'texto' && empty($col['sin_unificar'])) {
                $tabla['cols'][$col['n']] = td_unificar_variantes($tabla['cols'][$col['n']]);
            }
        }
        $tabla = td_preparar_tabla($tabla, $cfg);
    }
    if ($excede || $tabla['n'] > TD_MAX_FILAS) {
        throw new RuntimeException(sprintf('La hoja «%s» da %s filas (máximo %s): agrupe por menos columnas o filtre.', $hoja, number_format($tabla['n'], 0, ',', '.'), number_format(TD_MAX_FILAS, 0, ',', '.')));
    }

    return $tabla;
}

/**
 * Importa una hoja de Excel (o filas CSV) a un conjunto existente,
 * respetando sus columnas. Devuelve el número de filas.
 *
 * @throws RuntimeException
 */
function td_importar_filas(PDO $pdo, array $ds, array $filasCrudas): int
{
    $t = td_detectar_tabla($filasCrudas);
    if ($t['filas'] === []) {
        throw new RuntimeException('La hoja no tiene filas de datos.');
    }
    $cfg = (array) ($ds['origen_cfg'] ?? []);
    $preparar = !empty($cfg['agrupar']) || !empty($cfg['filtrar']);
    $tabla = td_tabla_tipada($t['encabezados'], $t['filas'], $ds['columnas'], $preparar ? PHP_INT_MAX : TD_MAX_FILAS);
    unset($t);
    if ($preparar) {
        $tabla = td_preparar_tabla($tabla, $cfg);
        if ($tabla['n'] > TD_MAX_FILAS) {
            throw new RuntimeException('Aun agrupada, la hoja supera el máximo de filas.');
        }
    }
    td_dataset_guardar($pdo, $ds, $tabla);

    return $tabla['n'];
}

// ---------------------------------------------------------------------------
// Orígenes automáticos: URL (CSV/JSON) y capas del motor ETL
// ---------------------------------------------------------------------------

/** @throws RuntimeException */
function td_descargar(string $url): string
{
    if (!preg_match('#^https://#i', $url)) {
        throw new RuntimeException('Solo se aceptan direcciones https://');
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 4,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_USERAGENT => TD_USER_AGENT,
        CURLOPT_ENCODING => '',
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
    ]);
    $cuerpo = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($cuerpo === false || $code >= 400) {
        throw new RuntimeException('No se pudo descargar (' . ($err ?: 'HTTP ' . $code) . ').');
    }
    if (strlen($cuerpo) > 80 * 1024 * 1024) {
        throw new RuntimeException('El archivo descargado supera 80 MB.');
    }

    return $cuerpo;
}

/** Filas crudas (encabezado + datos) desde un origen URL o ETL. */
function td_filas_origen(array $ds): array
{
    $cfg = $ds['origen_cfg'];
    if ($ds['origen'] === 'url') {
        $cuerpo = td_descargar((string) ($cfg['url'] ?? ''));
        $formato = $cfg['formato'] ?? (preg_match('/^\s*[\[{]/', $cuerpo) ? 'json' : 'csv');
        if ($formato === 'csv') {
            return td_csv_filas($cuerpo);
        }
        $d = json_decode($cuerpo, true);
        if (!is_array($d)) {
            throw new RuntimeException('La respuesta no es JSON válido.');
        }
        foreach (array_filter(explode('.', (string) ($cfg['ruta'] ?? ''))) as $k) {
            $d = $d[$k] ?? [];
        }
        if (isset($d['features']) && is_array($d['features'])) {
            $d = array_map(fn ($f) => $f['properties'] ?? [], $d['features']);
        }

        return td_objetos_a_filas(is_array($d) ? $d : []);
    }
    if ($ds['origen'] === 'etl') {
        require_once __DIR__ . '/etl.php';
        $ruta = etl_archivo((string) ($cfg['fuente'] ?? ''), (string) ($cfg['archivo'] ?? ''));
        if ($ruta === null) {
            throw new RuntimeException('La capa del motor ETL todavía no existe.');
        }
        $d = json_decode((string) file_get_contents($ruta), true);
        $objs = isset($d['features']) ? array_map(fn ($f) => $f['properties'] ?? [], $d['features']) : (array) $d;

        return td_objetos_a_filas($objs);
    }
    throw new RuntimeException('Este conjunto se actualiza subiendo un Excel.');
}

function td_objetos_a_filas(array $objs): array
{
    $enc = [];
    foreach (array_slice($objs, 0, 500) as $o) {
        foreach ((array) $o as $k => $_) {
            $enc[$k] = true;
        }
    }
    $enc = array_keys($enc);
    $filas = [$enc];
    foreach ($objs as $i => $o) {
        $f = [];
        foreach ($enc as $k) {
            $v = $o[$k] ?? null;
            $f[] = is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v;
        }
        $filas[] = $f;
        if ($i >= TD_MAX_FILAS) {
            break;
        }
    }

    return $filas;
}

/** Refresca un conjunto con origen URL/ETL. Devuelve '' o el error. */
function td_refrescar(PDO $pdo, array $ds): string
{
    try {
        $filas = td_filas_origen($ds);
        if ($ds['columnas'] === []) {
            $t = td_detectar_tabla($filas);
            $ds['columnas'] = array_values(array_filter(td_proponer_columnas($t['encabezados'], $t['filas']), fn ($c) => $c['incluir']));
            $ds['columnas'] = array_map(fn ($c) => ['n' => $c['n'], 'o' => $c['o'], 't' => $c['t']], $ds['columnas']);
        }
        td_importar_filas($pdo, $ds, $filas);

        return '';
    } catch (Throwable $e) {
        td_dataset_error($pdo, $ds['slug'], $e->getMessage());

        return $e->getMessage();
    }
}

/** Para el cron: refresca los conjuntos automáticos vencidos. Devuelve líneas de registro. */
function td_refrescar_vencidos(PDO $pdo, bool $forzar = false): array
{
    $log = [];
    foreach (td_datasets($pdo) as $ds) {
        if ($ds['origen'] === 'excel' || (int) $ds['frecuencia_h'] <= 0) {
            continue;
        }
        $edad = $ds['actualizado'] ? (time() - strtotime((string) $ds['actualizado'])) / 3600 : INF;
        if (!$forzar && $edad < (int) $ds['frecuencia_h'] - 0.5) {
            continue;
        }
        $err = td_refrescar($pdo, $ds);
        $log[] = $ds['slug'] . ': ' . ($err === '' ? 'actualizado' : 'error — ' . $err);
    }

    return $log;
}

// ---------------------------------------------------------------------------
// Tableros, categorías y páginas
// ---------------------------------------------------------------------------

function td_tablero(PDO $pdo, string $observatorio): ?array
{
    $st = $pdo->prepare('SELECT * FROM td_tableros WHERE observatorio = ?');
    $st->execute([$observatorio]);
    $t = $st->fetch(PDO::FETCH_ASSOC);

    return $t ?: null;
}

/**
 * ¿Quien consulta tiene sesión abierta en el CMS? Los tableros sin publicar
 * (td_tableros.activo = 0) se ven completos en su enlace normal, pero solo
 * para el equipo: para cualquier otra persona no existen.
 */
function td_equipo(): bool
{
    static $r = null;
    if ($r !== null) {
        return $r;
    }
    if (session_status() !== PHP_SESSION_ACTIVE) {
        if (PHP_SAPI === 'cli' || empty($_COOKIE[session_name()]) || headers_sent()) {
            return $r = false;
        }
        session_start(['read_and_close' => true]);
    }

    return $r = !empty($_SESSION['auth_user']);
}

/**
 * Tablero con categorías y páginas (solo activas, salvo $todo).
 * Con $sinPublicar también lo devuelve si el tablero está apagado (vista del equipo).
 */
function td_estructura(PDO $pdo, string $observatorio, bool $todo = false, bool $sinPublicar = false): ?array
{
    $t = td_tablero($pdo, $observatorio);
    if (!$t || (!$todo && !$sinPublicar && !(int) $t['activo'])) {
        return null;
    }
    $st = $pdo->prepare('SELECT * FROM td_categorias WHERE tablero_id = ?' . ($todo ? '' : ' AND activo = 1') . ' ORDER BY orden, id');
    $st->execute([$t['id']]);
    $cats = $st->fetchAll(PDO::FETCH_ASSOC);
    $ids = array_column($cats, 'id');
    $pags = [];
    if ($ids) {
        $in = implode(',', array_map('intval', $ids));
        $rows = $pdo->query("SELECT id, categoria_id, titulo, slug, descripcion, nota_fuente, orden, activo, actualizado FROM td_paginas WHERE categoria_id IN ($in)" . ($todo ? '' : ' AND activo = 1') . ' ORDER BY orden, id')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $p) {
            $pags[(int) $p['categoria_id']][] = $p;
        }
    }
    foreach ($cats as &$c) {
        $c['paginas'] = $pags[(int) $c['id']] ?? [];
    }
    unset($c);
    if (!$todo) {
        $cats = array_values(array_filter($cats, fn ($c) => $c['paginas'] !== []));
    }
    $t['categorias'] = $cats;

    return $t;
}

function td_pagina(PDO $pdo, int $id): ?array
{
    $st = $pdo->prepare(
        'SELECT p.*, c.nombre AS categoria, c.slug AS categoria_slug, c.activo AS categoria_activa, t.observatorio, t.activo AS tablero_activo
         FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id WHERE p.id = ?'
    );
    $st->execute([$id]);
    $p = $st->fetch(PDO::FETCH_ASSOC);
    if (!$p) {
        return null;
    }
    $p['definicion'] = td_definicion_normalizar(json_decode((string) $p['definicion'], true) ?: []);

    return $p;
}

function td_definicion_normalizar(array $d): array
{
    $d['filtros'] = array_values(array_filter((array) ($d['filtros'] ?? []), 'is_array'));
    $d['visuales'] = array_values(array_filter((array) ($d['visuales'] ?? []), 'is_array'));

    return $d;
}

/** Columnas que una página necesita de cada conjunto. */
function td_columnas_necesarias(array $def, array $columnasPorDs): array
{
    $necesita = [];
    $filtroCols = array_map(fn ($f) => (string) ($f['col'] ?? ''), $def['filtros']);
    foreach ($def['visuales'] as $v) {
        $ds = (string) ($v['ds'] ?? '');
        if ($ds === '' || !isset($columnasPorDs[$ds])) {
            continue;
        }
        $cols = [];
        foreach (['x', 'serie', 'dividir', 'unidad_col', 'filas', 'columnas_pivot', 'orden_col', 'resaltar_col'] as $k) {
            if (!empty($v[$k]) && is_string($v[$k])) {
                $cols[] = $v[$k];
            }
        }
        foreach ((array) ($v['columnas'] ?? []) as $c) {
            $cols[] = (string) $c;
        }
        foreach ((array) ($v['medidas'] ?? []) as $m) {
            foreach (['col', 'div'] as $k) {
                if (!empty($m[$k])) {
                    $cols[] = (string) $m[$k];
                }
            }
            foreach ((array) ($m['por'] ?? []) as $c) {
                $cols[] = (string) $c;
            }
        }
        foreach ((array) ($v['fijos'] ?? []) as $f) {
            $cols[] = (string) ($f['col'] ?? '');
        }
        if (!empty($v['comparar'])) {
            $cols[] = (string) $v['comparar'];
        }
        if (!empty($v['ultimo'])) {
            $cols[] = (string) $v['ultimo'];
        }
        $cols = array_merge($cols, $filtroCols);
        foreach ($cols as $c) {
            if ($c !== '' && in_array($c, $columnasPorDs[$ds], true)) {
                $necesita[$ds][$c] = true;
            }
        }
    }
    // Un filtro de la página aplica a los conjuntos que tengan esa columna.
    return array_map('array_keys', $necesita);
}

/**
 * Modelo completo de una página para el navegador: definición + datos de
 * las columnas usadas. $publico = true exige que todo esté activo; con
 * $sinPublicar se admite que el tablero entero esté apagado (vista del equipo).
 */
function td_modelo_pagina(PDO $pdo, int $id, bool $publico = true, bool $sinPublicar = false): ?array
{
    $p = td_pagina($pdo, $id);
    if (!$p) {
        return null;
    }
    if ($publico && (!(int) $p['activo'] || !(int) $p['categoria_activa'] || (!$sinPublicar && !(int) $p['tablero_activo']))) {
        return null;
    }
    $def = $p['definicion'];
    $slugs = array_values(array_unique(array_filter(array_map(fn ($v) => (string) ($v['ds'] ?? ''), $def['visuales']))));
    $metas = [];
    $colsPorDs = [];
    foreach ($slugs as $s) {
        $m = td_dataset($pdo, $s);
        if ($m) {
            $metas[$s] = $m;
            $colsPorDs[$s] = array_map(fn ($c) => $c['n'], $m['columnas']);
        }
    }
    $necesita = td_columnas_necesarias($def, $colsPorDs);
    $datasets = [];
    foreach ($metas as $s => $m) {
        $d = td_dataset_datos($pdo, $s, $necesita[$s] ?? []);
        $datasets[$s] = [
            'nombre' => $m['nombre'],
            'fuente' => $m['fuente'],
            'actualizado' => $m['actualizado'],
            'origen' => $m['origen'],
            'sensible' => td_es_sensible($m),
            'datos' => $d ? $d['datos'] : ['n' => 0, 'cols' => []],
        ];
    }

    return [
        'pagina' => [
            'id' => (int) $p['id'],
            'titulo' => $p['titulo'],
            'slug' => $p['slug'],
            'descripcion' => $p['descripcion'],
            'nota_fuente' => $p['nota_fuente'],
            'categoria' => $p['categoria'],
            'actualizado' => $p['actualizado'],
            'filtros' => $def['filtros'],
            'visuales' => $def['visuales'],
        ],
        'datasets' => $datasets,
    ];
}

// ---------------------------------------------------------------------------
// Semilla: crea un tablero completo desde data/tableros/semilla/<obs>.json
// ---------------------------------------------------------------------------

/*
 * Las semillas viven dentro del docroot (el despliegue solo copia website/) y
 * el servidor tiene AllowOverride None, así que un .htaccess no las protege.
 * Por eso se guardan como .php que empiezan con una guarda: pedidas por URL,
 * PHP responde 404 y nunca entrega los datos; la librería las lee quitando la
 * guarda. Así un tablero sin publicar no se puede descargar por la puerta de atrás.
 */
const TD_GUARDA = "<?php http_response_code(404); exit; __halt_compiler();\n";

function td_semilla_escribir(string $ruta, string $bytes): void
{
    file_put_contents($ruta . '.php', TD_GUARDA . $bytes);
    if (is_file($ruta)) {
        @unlink($ruta); // formato anterior, sin guarda
    }
}

/** Contenido de una semilla (con o sin guarda), o null si no existe. */
function td_semilla_leer(string $ruta): ?string
{
    if (is_file($ruta . '.php')) {
        $s = (string) file_get_contents($ruta . '.php');
        // Tolera que la guarda haya llegado con CRLF (copias en Windows).
        $p = strpos(substr($s, 0, 120), '__halt_compiler();');
        if ($p === false) {
            return null;
        }
        $p += strlen('__halt_compiler();');
        if (substr($s, $p, 2) === "\r\n") {
            $p += 2;
        } elseif (($s[$p] ?? '') === "\n") {
            $p += 1;
        }

        return substr($s, $p);
    }

    return is_file($ruta) ? (string) file_get_contents($ruta) : null;
}

function td_semilla_disponible(string $observatorio): ?string
{
    $f = TD_SEMILLA_DIR . '/' . preg_replace('/[^a-z0-9_-]/', '', $observatorio) . '.json';

    return is_file($f . '.php') || is_file($f) ? $f : null;
}

/**
 * Instala la semilla si el observatorio aún no tiene tablero. Los conjuntos
 * que ya existan no se tocan (pudieron actualizarse desde el CMS).
 */
function td_instalar_semilla(PDO $pdo, string $observatorio): bool
{
    $archivo = td_semilla_disponible($observatorio);
    if ($archivo === null || td_tablero($pdo, $observatorio)) {
        return false;
    }
    $s = json_decode((string) td_semilla_leer($archivo), true);
    if (!is_array($s) || empty($s['tablero'])) {
        return false;
    }
    $pdo->beginTransaction();
    try {
        foreach ($s['datasets'] ?? [] as $ds) {
            if (td_dataset($pdo, $ds['slug'])) {
                continue;
            }
            $gz = td_semilla_leer(TD_SEMILLA_DIR . '/datasets/' . $ds['slug'] . '.json.gz');
            $cod = $gz !== null ? json_decode((string) gzdecode($gz), true) : null;
            $st = $pdo->prepare('INSERT INTO td_datasets (slug, nombre, observatorio, origen, origen_cfg, columnas, fuente, n_filas, datos, frecuencia_h, actualizado) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $st->bindValue(1, $ds['slug']);
            $st->bindValue(2, $ds['nombre']);
            $st->bindValue(3, $observatorio);
            $st->bindValue(4, $ds['origen'] ?? 'excel');
            $st->bindValue(5, json_encode($ds['origen_cfg'] ?? new stdClass(), JSON_UNESCAPED_UNICODE));
            $st->bindValue(6, json_encode($ds['columnas'], JSON_UNESCAPED_UNICODE));
            $st->bindValue(7, $ds['fuente'] ?? null);
            $st->bindValue(8, (int) ($cod['n'] ?? 0), PDO::PARAM_INT);
            $st->bindValue(9, $cod ? td_empacar($cod) : null, $cod ? PDO::PARAM_LOB : PDO::PARAM_NULL);
            $st->bindValue(10, (int) ($ds['frecuencia_h'] ?? 0), PDO::PARAM_INT);
            $st->bindValue(11, $ds['actualizado'] ?? date('Y-m-d H:i:s'));
            $st->execute();
        }
        $t = $s['tablero'];
        $pdo->prepare('INSERT INTO td_tableros (observatorio, titulo, descripcion, activo, en_micrositio, actualizado) VALUES (?,?,?,?,?,NOW())')
            ->execute([$observatorio, $t['titulo'], $t['descripcion'] ?? null, (int) ($t['activo'] ?? 1), (int) ($t['en_micrositio'] ?? 0)]);
        $tid = (int) $pdo->lastInsertId();
        foreach ($s['categorias'] as $ci => $c) {
            $pdo->prepare('INSERT INTO td_categorias (tablero_id, nombre, slug, icono, descripcion, orden, activo) VALUES (?,?,?,?,?,?,1)')
                ->execute([$tid, $c['nombre'], $c['slug'] ?? td_slug($c['nombre']), $c['icono'] ?? 'fa-chart-column', $c['descripcion'] ?? null, ($ci + 1) * 10]);
            $cid = (int) $pdo->lastInsertId();
            foreach ($c['paginas'] as $pi => $p) {
                $def = ['filtros' => $p['filtros'] ?? [], 'visuales' => $p['visuales'] ?? []];
                $pdo->prepare('INSERT INTO td_paginas (categoria_id, titulo, slug, descripcion, nota_fuente, definicion, orden, activo, actualizado) VALUES (?,?,?,?,?,?,?,1,NOW())')
                    ->execute([$cid, $p['titulo'], $p['slug'] ?? td_slug($p['titulo']), $p['descripcion'] ?? null, $p['nota_fuente'] ?? null, json_encode($def, JSON_UNESCAPED_UNICODE), ($pi + 1) * 10]);
            }
        }
        $pdo->commit();

        return true;
    } catch (Throwable $e) {
        $pdo->rollBack();
        error_log('tableros semilla: ' . $e->getMessage());

        return false;
    }
}

/** ¿Existen las tablas? (la migración 044 puede no haberse aplicado aún). */
function td_tablas_listas(PDO $pdo): bool
{
    static $ok = null;
    if ($ok !== null) {
        return $ok;
    }
    try {
        $pdo->query('SELECT 1 FROM td_paginas LIMIT 1');
        $ok = true;
    } catch (Throwable $e) {
        $ok = false;
    }

    return $ok;
}

/** Fecha legible: "8 de diciembre de 2026". */
function td_fecha(?string $f): string
{
    if (!$f) {
        return '';
    }
    $ts = strtotime($f);
    if (!$ts) {
        return '';
    }
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    return (int) date('j', $ts) . ' de ' . $meses[(int) date('n', $ts) - 1] . ' de ' . date('Y', $ts);
}
