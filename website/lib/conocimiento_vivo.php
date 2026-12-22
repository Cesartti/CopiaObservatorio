<?php

/**
 * Conocimiento en vivo: lo que cambia cuando el equipo edita la página.
 *
 * Lo usan el asistente (lib/asistente_ia.php) y la exportación a Markdown
 * (api/conocimiento_md.php). Todo se lee de la base de datos en el momento,
 * así que un boletín nuevo o un tablero actualizado se reflejan de inmediato,
 * sin regenerar ningún índice.
 *
 * Las cifras se calculan con las mismas definiciones que usa el tablero en el
 * navegador (assets/js/tableros.js): filtros por defecto, filtros fijos,
 * «último periodo» y tipo de agregación.
 */

declare(strict_types=1);

require_once __DIR__ . '/tableros.php';

const CV_MAX_FILAS = 150000;
const CV_MINIMO_CASOS = 5; // menos que esto en un municipio no se desagrega (violencias y salud)

// ---------------------------------------------------------------- boletines

/**
 * Boletines publicados, del más reciente al más antiguo. El mismo PDF publicado
 * en varios observatorios sale una sola vez.
 *
 * @return list<array{titulo:string,fecha:string,categoria:string,pdf:string,descripcion:string,observatorios:list<string>}>
 */
function cv_boletines(PDO $pdo, int $max = 30): array
{
    try {
        $obs = $pdo->query('SELECT id, name FROM observatories')->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Throwable $e) {
        $obs = [];
    }
    try {
        $filas = $pdo->query('SELECT observatory_id, category, title, description, pdf_url, published_at
                                FROM cms_bulletins WHERE is_active = 1 ORDER BY published_at DESC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return [];
    }
    $out = [];
    foreach ($filas as $f) {
        $clave = mb_strtolower(trim((string) $f['title'])) . '|' . $f['pdf_url'];
        if (!isset($out[$clave])) {
            $out[$clave] = [
                'titulo' => trim((string) $f['title']),
                'fecha' => substr((string) $f['published_at'], 0, 10),
                'categoria' => trim((string) $f['category']),
                'pdf' => (string) $f['pdf_url'],
                'descripcion' => trim((string) $f['description']),
                'observatorios' => [],
            ];
        }
        $de = $f['observatory_id'] !== null ? (string) ($obs[$f['observatory_id']] ?? '') : 'General';
        if ($de !== '' && !in_array($de, $out[$clave]['observatorios'], true)) {
            $out[$clave]['observatorios'][] = $de;
        }
    }

    return array_slice(array_values($out), 0, $max);
}

function cv_fecha_larga(string $iso): string
{
    $m = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $iso, $p)) {
        return $iso;
    }

    return (int) $p[3] . ' de ' . $m[(int) $p[2] - 1] . ' de ' . $p[1];
}

/** Texto para el asistente: primero cuál es el último, luego la lista por fecha. */
function cv_boletines_texto(array $bol, int $max = 8): string
{
    if (!$bol) {
        return 'No hay boletines publicados.';
    }
    $l = ['El boletín más reciente es «' . $bol[0]['titulo'] . '», publicado el ' . cv_fecha_larga($bol[0]['fecha']) . '.',
        'Boletines publicados, del más reciente al más antiguo:'];
    foreach (array_slice($bol, 0, $max) as $i => $b) {
        $l[] = ($i + 1) . '. ' . $b['titulo'] . ' (' . cv_fecha_larga($b['fecha']) . ')'
            . ($b['descripcion'] !== '' ? ': ' . mb_strimwidth($b['descripcion'], 0, 180, '…') : '');
    }
    $l[] = 'Todos se descargan en la página Boletines del portal (boletines.php).';

    return implode("\n", $l);
}

// ---------------------------------------------------------------- cifras de los tableros

/** Datos de un conjunto, decodificados una sola vez por petición. */
function cv_datos(PDO $pdo, string $slug): ?array
{
    static $cache = [];
    if (!array_key_exists($slug, $cache)) {
        $cache[$slug] = null;
        try {
            $meta = td_dataset($pdo, $slug);
            if ($meta && (int) $meta['n_filas'] <= CV_MAX_FILAS) {
                $d = td_dataset_datos($pdo, $slug);
                $cache[$slug] = $d['datos'] ?? null;
            }
        } catch (Throwable $e) {
            error_log('conocimiento: no se pudo leer ' . $slug . ' (' . get_class($e) . ')');
        }
        if (count($cache) > 6) {
            array_shift($cache); // no acumular memoria al exportar todo
        }
    }

    return $cache[$slug] ?? null;
}

/** Valores distintos de una columna en las filas dadas, en orden natural. */
function cv_opciones(array $d, string $col, array $idx): array
{
    $v = [];
    foreach ($idx as $i) {
        $x = td_valor($d['cols'][$col], $i);
        if ($x !== null) {
            $v[(string) $x] = true;
        }
    }
    $o = array_map('strval', array_keys($v));
    usort($o, 'strnatcasecmp');

    return $o;
}

function cv_filtrar(array $d, array $idx, string $col, array $valores, bool $excluir = false): array
{
    if (!isset($d['cols'][$col])) {
        return $idx;
    }
    $set = array_flip(array_map('strval', $valores));

    return array_values(array_filter($idx, static function ($i) use ($d, $col, $set, $excluir) {
        $x = td_valor($d['cols'][$col], $i);

        return $excluir ? !isset($set[(string) $x]) : ($x !== null && isset($set[(string) $x]));
    }));
}

/** Selección por defecto de los filtros de la página para este conjunto. */
function cv_filtros(array $d, array $filtros): array
{
    $sel = [];
    $idx = $d['n'] > 0 ? range(0, $d['n'] - 1) : [];
    foreach ($filtros as $f) {
        $col = (string) ($f['col'] ?? '');
        if ($col === '' || !isset($d['cols'][$col])) {
            continue;
        }
        $def = $f['defecto'] ?? null;
        $unico = ($f['multiple'] ?? null) === false;
        if (!$unico && ($def === null || $def === 'todos')) {
            continue;
        }
        $ops = cv_opciones($d, $col, $idx);
        if (!$ops) {
            continue;
        }
        if ($def === 'ultimo') {
            $s = [$ops[count($ops) - 1]];
        } elseif ($def === 'primero') {
            $s = [$ops[0]];
        } else {
            $hay = $def !== null && $def !== 'todos' ? array_values(array_intersect($ops, array_map('strval', (array) $def))) : [];
            $s = $hay ? ($unico ? [$hay[0]] : $hay) : ($unico ? [$ops[0]] : null);
        }
        if ($s !== null) {
            $sel[$col] = $s;
            $idx = cv_filtrar($d, $idx, $col, $s);
        }
    }

    return $sel;
}

/** Filas que usa un visual: filtros de página (menos los ignorados), fijos y último periodo. */
function cv_filas(array $d, array $v, array $sel, array $ignorarExtra = []): array
{
    $ignorar = array_flip(array_merge((array) ($v['ignorar'] ?? []), $ignorarExtra));
    $idx = $d['n'] > 0 ? range(0, $d['n'] - 1) : [];
    foreach ($sel as $col => $vals) {
        if (!isset($ignorar[$col])) {
            $idx = cv_filtrar($d, $idx, $col, $vals);
        }
    }
    foreach ((array) ($v['fijos'] ?? []) as $f) {
        $col = (string) ($f['col'] ?? '');
        if (!empty($f['val'])) {
            $idx = cv_filtrar($d, $idx, $col, (array) $f['val']);
        }
        if (!empty($f['excluir'])) {
            $idx = cv_filtrar($d, $idx, $col, (array) $f['excluir'], true);
        }
    }
    $ult = null;
    $col = (string) ($v['ultimo'] ?? '');
    if ($col !== '' && isset($d['cols'][$col]) && $idx) {
        $ops = cv_opciones($d, $col, $idx);
        if ($ops) {
            $ult = $ops[count($ops) - 1];
            $idx = cv_filtrar($d, $idx, $col, [$ult]);
        }
    }

    return [$idx, $ult];
}

/** Agrupa por una columna (o total si es null) y aplica la medida. @return array<string,?float> */
function cv_medir(array $d, array $idx, ?string $grupo, array $m): array
{
    $agg = (string) ($m['agg'] ?? 'suma');
    $col = (string) ($m['col'] ?? '');
    $ac = [];
    foreach ($idx as $i) {
        $g = '';
        if ($grupo !== null) {
            $g = td_valor($d['cols'][$grupo], $i);
            if ($g === null) {
                continue;
            }
            $g = (string) $g;
        }
        $ac[$g] ??= ['s' => 0.0, 'n' => 0, 'b' => 0.0, 'set' => [], 'mapa' => [], 'x' => null];
        $v = $col !== '' && isset($d['cols'][$col]) ? td_valor($d['cols'][$col], $i) : ($col === '' ? 1 : null);
        $num = is_int($v) || is_float($v);
        if ($agg === 'conteo') {
            $ac[$g]['n'] += $v !== null ? 1 : 0;
        } elseif ($agg === 'distintos') {
            if ($v !== null) {
                $ac[$g]['set'][(string) $v] = true;
            }
        } elseif (!$num) {
            continue;
        } elseif ($agg === 'razon') {
            $b = isset($d['cols'][$m['div'] ?? '']) ? td_valor($d['cols'][$m['div']], $i) : null;
            if (is_int($b) || is_float($b)) {
                $ac[$g]['s'] += $v;
                $ac[$g]['b'] += $b;
                $ac[$g]['n']++;
            }
        } elseif ($agg === 'suma_por') {
            $k = implode("\1", array_map(fn ($c) => isset($d['cols'][$c]) ? (string) td_valor($d['cols'][$c], $i) : '', (array) ($m['por'] ?? [])));
            $ac[$g]['mapa'][$k] = ($ac[$g]['mapa'][$k] ?? 0) + $v;
            $ac[$g]['n']++;
        } else {
            $ac[$g]['s'] += $v;
            $ac[$g]['n']++;
            $x = $ac[$g]['x'];
            $ac[$g]['x'] = $x === null ? $v : ($agg === 'min' ? min($x, $v) : max($x, $v));
        }
    }
    $out = [];
    foreach ($ac as $g => $a) {
        $r = match ($agg) {
            'conteo' => $a['n'],
            'distintos' => count($a['set']),
            'min', 'max' => $a['x'],
            'razon' => $a['n'] && $a['b'] != 0.0 ? $a['s'] / $a['b'] : null,
            'promedio' => $a['n'] ? $a['s'] / $a['n'] : null,
            'suma_por' => $a['n'] ? array_sum($a['mapa']) / (!empty($m['promediar']) ? count($a['mapa']) : 1) : null,
            default => $a['n'] ? $a['s'] : null,
        };
        if ($r !== null && !empty($m['factor'])) {
            $r *= $m['factor'];
        }
        $out[(string) $g] = $r === null ? null : (float) $r;
    }

    return $out;
}

/** Número en formato colombiano, con la unidad si es clara. */
function cv_num(float $v, ?string $unidad = null): string
{
    $dec = abs($v - round($v)) < 1e-9 ? 0 : (abs($v) < 1 ? 3 : (abs($v) < 100 ? 1 : (abs($v) < 1000 ? 1 : 0)));
    $t = number_format($v, $dec, ',', '.');
    if ($unidad === null) {
        return $t;
    }

    return $t . (preg_match('/^(porcentaje|%)/i', $unidad) ? ' %' : ' ' . $unidad);
}

function cv_unidad(array $d, array $idx, array $v): ?string
{
    $col = (string) ($v['unidad_col'] ?? '');
    if ($col === '' || !isset($d['cols'][$col])) {
        // Sin columna de unidad: si el nombre de la medida dice «%», es porcentaje.
        return str_contains((string) ($v['medidas'][0]['col'] ?? ''), '%') ? 'Porcentaje' : null;
    }
    $o = cv_opciones($d, $col, $idx);

    return count($o) === 1 ? $o[0] : null;
}

/** La unidad del visual: su columna de unidad o, si no, lo que dice su formato (igual que en pantalla). */
function cv_unidad_visual(array $d, array $idx, array $v): ?string
{
    $u = cv_unidad($d, $idx, $v);
    if ($u !== null) {
        return $u;
    }
    $suf = trim((string) ($v['formato']['suf'] ?? ''));

    return $suf === '' ? null : ($suf === '%' ? 'Porcentaje' : $suf);
}

/** true si aquí se sumarían varios porcentajes en una misma barra (una cifra sin sentido). */
function cv_suma_de_porcentajes(array $d, array $idx, ?string $grupo, array $m, ?string $unidad): bool
{
    if (($m['agg'] ?? 'suma') !== 'suma' || !preg_match('/^(porcentaje|%)/i', (string) $unidad)) {
        return false;
    }
    $vistos = [];
    foreach ($idx as $i) {
        $g = $grupo !== null ? (string) td_valor($d['cols'][$grupo], $i) : '';
        if (isset($vistos[$g])) {
            return true;
        }
        $vistos[$g] = true;
    }

    return false;
}

function cv_es_clave(string $x): bool
{
    return (bool) preg_match('/^(boyac[aá]|nacional|total nacional|colombia|pa[ií]s)$/iu', trim($x));
}

/** Una línea de texto con las cifras de un visual, o null si no aplica. */
function cv_visual(array $d, array $v, array $sel, bool $sensible = false): ?string
{
    $tipo = (string) ($v['tipo'] ?? '');
    $m = $v['medidas'][0] ?? ['agg' => 'conteo'];
    $titulo = trim((string) ($v['titulo'] ?? ($m['nombre'] ?? $m['col'] ?? 'Valor')));
    $eje = isset($v['x'], $d['cols'][$v['x']]) ? (string) $v['x'] : null;
    $serie = isset($v['serie'], $d['cols'][$v['serie']]) ? (string) $v['serie'] : null;

    if ($tipo === 'kpi') {
        $comp = isset($v['comparar'], $d['cols'][$v['comparar']]) ? (string) $v['comparar'] : null;
        [$idx, $ult] = cv_filas($d, $v, $sel, $comp ? [$comp] : []);
        if (!$idx) {
            return null;
        }
        $un = cv_unidad_visual($d, $idx, $v);
        if (cv_suma_de_porcentajes($d, $idx, $comp, $m, $un)) {
            return null;
        }
        if ($comp) {
            $g = array_filter(cv_medir($d, $idx, $comp, $m), static fn ($x) => $x !== null);
            uksort($g, 'strnatcasecmp');
            if (!$g) {
                return null;
            }
            // Solo hay «antes» cuando se compara entre periodos; entre lugares o grupos se listan.
            if (!preg_match('/^(a[nñ]o|periodo|fecha|mes|vigencia)/iu', $comp)) {
                $l = [];
                foreach ($g as $k => $x) {
                    $l[] = $k . ': ' . cv_num($x, $un);
                }

                return $titulo . ($ult !== null ? ' (' . $ult . ')' : '') . ' — ' . implode('; ', $l);
            }
            $per = array_keys($g);
            $p = (string) end($per);
            $t = $titulo . ': ' . cv_num($g[$p], $un) . ' en ' . $p;
            if (count($per) > 1) {
                $a = (string) $per[count($per) - 2];
                $t .= ' (antes ' . cv_num($g[$a], $un) . ' en ' . $a . ')';
            }

            return $t;
        }
        $r = cv_medir($d, $idx, null, $m)[''] ?? null;

        return $r === null ? null : $titulo . ': ' . cv_num($r, $un) . ($ult !== null ? ' (' . $ult . ')' : '');
    }

    if (!in_array($tipo, ['barras', 'lineas', 'columnas', 'area', 'barras_apiladas', 'dona', 'torta'], true) || $eje === null) {
        return null;
    }
    $temporal = (bool) preg_match('/^(a[nñ]o|periodo|fecha|mes|vigencia)/iu', $eje);
    [$idx] = cv_filas($d, $v, $sel);
    // Gráficas repetidas por departamento: se cuenta la de Boyacá.
    $dividir = (string) ($v['dividir'] ?? '');
    if ($dividir !== '' && isset($d['cols'][$dividir])) {
        $boy = array_values(array_filter(cv_opciones($d, $dividir, $idx), static fn ($o) => (bool) preg_match('/boyac/iu', (string) $o)));
        if (!$boy) {
            return null;
        }
        $idx = cv_filtrar($d, $idx, $dividir, [$boy[0]]);
        $titulo .= ' (' . $boy[0] . ')';
    }
    if (!$idx) {
        return null;
    }
    $un = cv_unidad_visual($d, $idx, $v);

    if ($temporal) {
        $series = ['' => $idx];
        if ($serie) {
            $ops = cv_opciones($d, $serie, $idx);
            $clave = array_values(array_filter($ops, 'cv_es_clave'));
            $series = [];
            foreach (array_slice($clave ?: $ops, 0, 4) as $s) {
                $series[$s] = cv_filtrar($d, $idx, $serie, [$s]);
            }
        }
        $partes = [];
        foreach ($series as $nombre => $filas) {
            if (cv_suma_de_porcentajes($d, $filas, $eje, $m, $un)) {
                return null;
            }
            $g = array_filter(cv_medir($d, $filas, $eje, $m), static fn ($x) => $x !== null);
            uksort($g, 'strnatcasecmp');
            // Hasta 8 valores; si se recorta se dice, para que no parezcan el total.
            $ultimos = array_slice($g, -8, null, true);
            if ($ultimos) {
                $p = [];
                foreach ($ultimos as $k => $x) {
                    $p[] = $k . ': ' . cv_num($x, $un);
                }
                $partes[] = ($nombre !== '' ? $nombre . ' → ' : '') . implode(', ', $p)
                    . (count($g) > count($ultimos) ? ' (solo los últimos ' . count($ultimos) . ')' : '');
            }
        }

        return $partes ? $titulo . ': ' . implode(' | ', $partes) : null;
    }

    // Categorías: si hay columna de año y el visual no fija el periodo, se usa el último.
    $periodo = null;
    foreach (['Año', 'Anio', 'Vigencia'] as $c) {
        if (isset($d['cols'][$c]) && empty($v['ultimo']) && $c !== $eje) {
            $ops = cv_opciones($d, $c, $idx);
            if (count($ops) > 1) {
                $recorte = cv_filtrar($d, $idx, $c, [$ops[count($ops) - 1]]);
                // En temas sensibles, un año con muy pocos casos identifica personas: se usa todo el periodo.
                if (!$sensible || cv_casos($d, $recorte, $m) >= CV_MINIMO_CASOS) {
                    $periodo = $ops[count($ops) - 1];
                    $idx = $recorte;
                }
            }
            break;
        }
    }
    $series = ['' => $idx];
    if ($serie && $serie !== $eje) {
        $ops = cv_opciones($d, $serie, $idx);
        if (count($ops) <= 3) {
            $series = [];
            foreach ($ops as $o) {
                $series[$o] = cv_filtrar($d, $idx, $serie, [$o]);
            }
        }
    }
    $partes = [];
    $total = 0;
    foreach ($series as $nombre => $filas) {
        if (cv_suma_de_porcentajes($d, $filas, $eje, $m, $un)) {
            return null;
        }
        $g = array_filter(cv_medir($d, $filas, $eje, $m), static fn ($x) => $x !== null);
        arsort($g);
        $p = [];
        $n = 0;
        foreach ($g as $k => $x) {
            if ($n < (count($series) > 1 ? 4 : 6) || cv_es_clave((string) $k)) {
                $p[] = $k . ': ' . cv_num($x, $un);
            }
            $n++;
        }
        if ($p) {
            $partes[] = ($nombre !== '' ? $nombre . ' → ' : '') . implode('; ', $p);
            $total = max($total, count($g));
        }
    }

    return $partes ? $titulo . ($periodo !== null ? ' (' . $periodo . ')' : '') . ' — de mayor a menor (' . $total . ' en total): ' . implode(' | ', $partes) : null;
}

/** Cuántos casos suman las filas, o un número grande si la medida no cuenta casos. */
function cv_casos(array $d, array $idx, array $m): float
{
    $agg = (string) ($m['agg'] ?? 'suma');
    if ($agg === 'conteo') {
        return (float) count($idx);
    }
    if ($agg !== 'suma' || !preg_match('/casos|feminicid|homicid|v[ií]ctimas|muertes|delitos/iu', (string) ($m['col'] ?? ''))) {
        return 1.0e9;
    }

    return (float) (cv_medir($d, $idx, null, $m)[''] ?? 0);
}

/** Columna de municipio del conjunto y el valor que corresponde al pedido. @return array{0:?string,1:?string} */
function cv_municipio_en(array $d, string $municipio): array
{
    foreach (array_keys($d['cols']) as $col) {
        if (preg_match('/^(municipio|municipio del hecho|municipio de residencia|territorio)$/iu', (string) $col)) {
            foreach (cv_opciones($d, (string) $col, $d['n'] > 0 ? range(0, $d['n'] - 1) : []) as $o) {
                if (cv_llano($o) === cv_llano($municipio)) {
                    return [(string) $col, $o];
                }
            }

            return [(string) $col, null];
        }
    }

    return [null, null];
}

/**
 * Cifras de una página de tablero.
 *
 * @return array{texto:string,titulo:string,fuente:string,actualizado:string}|null
 */
function cv_cifras_pagina(PDO $pdo, string $obs, string $cat, string $pag, int $maxLineas = 7, ?string $municipio = null): ?array
{
    static $cache = [];
    $k = "$obs/$cat/$pag/$maxLineas/$municipio";
    if (array_key_exists($k, $cache)) {
        return $cache[$k];
    }
    try {
        $st = $pdo->prepare('SELECT p.titulo, p.nota_fuente, p.definicion, p.actualizado
                               FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id
                              WHERE t.observatorio = ? AND c.slug = ? AND p.slug = ? AND p.activo = 1 AND c.activo = 1 AND t.activo = 1 LIMIT 1');
        $st->execute([$obs, $cat, $pag]);
        $p = $st->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return $cache[$k] = null;
    }
    if (!$p) {
        return $cache[$k] = null;
    }
    $def = json_decode((string) $p['definicion'], true) ?: [];
    $lineas = [];
    $conjuntos = [];
    $visuales = (array) ($def['visuales'] ?? []);
    usort($visuales, static fn ($a, $b) => (($a['tipo'] ?? '') === 'kpi' ? 0 : 1) <=> (($b['tipo'] ?? '') === 'kpi' ? 0 : 1));
    $sensible = (bool) preg_match('/violenc|feminicid|homicid|suicid|sexual|lesion|maltrato|muerte|intento|trata de|desaparec|delito|agresi|embarazo|aborto|vih/iu', $p['titulo'] . ' ' . $obs . ' ' . $pag);
    $avisos = [];
    $pocos = false;
    $hayMunicipio = false;
    $descriptivas = []; // líneas que dicen algo de las víctimas
    foreach ($visuales as $v) {
        if (count($lineas) >= $maxLineas) {
            break;
        }
        $slug = (string) ($v['ds'] ?? $def['ds'] ?? '');
        $d = $slug !== '' ? cv_datos($pdo, $slug) : null;
        if (!$d) {
            continue;
        }
        try {
            $sel = cv_filtros($d, (array) ($def['filtros'] ?? []));
            if ($municipio !== null) {
                [$colM, $valM] = cv_municipio_en($d, $municipio);
                $m = $v['medidas'][0] ?? ['agg' => 'conteo'];
                if ($colM === null || ($v['x'] ?? '') === $colM || ($v['tipo'] ?? '') === 'mapa' || !empty($v['dividir'])) {
                    continue;
                }
                $hayMunicipio = true;
                $filas = $valM === null ? [] : cv_filtrar($d, cv_filas($d, ['fijos' => $v['fijos'] ?? []], $sel)[0], $colM, [$valM]);
                if (!$filas) {
                    if (empty($v['fijos']) && in_array((string) ($m['agg'] ?? ''), ['conteo', 'suma'], true)) {
                        $avisos[$slug] = (string) (td_dataset($pdo, $slug)['nombre'] ?? $slug) . ': no registra casos ni datos de ' . $municipio . '.';
                    }
                    continue;
                }
                $pocos = $pocos || ($sensible && empty($v['fijos']) && cv_casos($d, $filas, $m) < CV_MINIMO_CASOS);
                $sel[$colM] = [$valM];
                $v['ignorar'] = array_values(array_diff((array) ($v['ignorar'] ?? []), [$colM]));
            }
            $linea = cv_visual($d, $v, $sel, $sensible);
        } catch (Throwable $e) {
            error_log('conocimiento: visual con error en ' . $k . ' (' . get_class($e) . ')');
            continue;
        }
        if ($linea !== null) {
            // El nombre del conjunto dice a quién se refiere la cifra (p. ej. «… en mujeres»).
            $conjuntos[$slug] ??= (string) (td_dataset($pdo, $slug)['nombre'] ?? '');
            $fijos = [];
            foreach ((array) ($def['filtros'] ?? []) as $f) {
                $c = (string) ($f['col'] ?? '');
                if (($f['multiple'] ?? null) === false && isset($sel[$c]) && !in_array($c, (array) ($v['ignorar'] ?? []), true)) {
                    $fijos[] = $sel[$c][0];
                }
            }
            $lineas[] = '- ' . ($fijos ? '[' . implode(', ', $fijos) . '] ' : '') . $linea . '.';
            $porAno = preg_match('/^(a[nñ]o|anio|periodo|vigencia)$/iu', (string) ($v['x'] ?? '')) && empty($v['serie']);
            if (!empty($v['fijos']) || (($v['tipo'] ?? '') !== 'kpi' && !$porAno)) {
                $descriptivas[count($lineas) - 1] = true;
            }
        }
    }

    $encabezado = '';
    if ($municipio !== null) {
        $encabezado = $hayMunicipio
            ? 'Cifras SOLO del municipio de ' . $municipio . ".\n"
            : 'Esta página no tiene cifras por municipio: las siguientes son de todo Boyacá, no de ' . $municipio . ".\n";
        if (!$hayMunicipio) {
            $general = cv_cifras_pagina($pdo, $obs, $cat, $pag, $maxLineas);

            return $cache[$k] = $general ? ['texto' => $encabezado . $general['texto']] + $general : null;
        }
        if ($pocos) {
            // Basta que una fuente tenga menos casos: las dos hablan de las mismas personas.
            $lineas = array_values(array_diff_key($lineas, $descriptivas));
            $avisos['pocos'] = 'Hay menos de ' . CV_MINIMO_CASOS . ' casos: no se dan características de las víctimas, para que nadie pueda ser identificado.';
        }
        if ($avisos) {
            $lineas = array_merge($lineas, array_map(static fn ($a) => '- ' . $a, array_values($avisos)));
        }
    }

    return $cache[$k] = $lineas ? [
        'titulo' => (string) $p['titulo'],
        'texto' => $encabezado . 'Datos: ' . implode('; ', array_filter(array_unique($conjuntos))) . ".\n" . implode("\n", array_unique($lineas)),
        'fuente' => (string) $p['nota_fuente'],
        'actualizado' => substr((string) $p['actualizado'], 0, 10),
    ] : null;
}

// ---------------------------------------------------------------- para el asistente

function cv_llano(string $t): string
{
    return trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower(td_sin_tildes($t))) ?? '');
}

/** Palabras importantes de un texto, sin la terminación de plural. @return list<string> */
function cv_palabras(string $t): array
{
    static $vacias = ['de', 'del', 'la', 'las', 'los', 'el', 'en', 'con', 'y', 'a', 'al', 'por', 'para', 'que', 'un', 'una', 'segun', 'boyaca', 'frente', 'pais'];
    $out = [];
    foreach (explode(' ', cv_llano($t)) as $w) {
        if ($w !== '' && !in_array($w, $vacias, true)) {
            $out[] = strlen($w) > 4 ? preg_replace('/(es|s)$/', '', $w) : $w;
        }
    }

    return array_values(array_unique($out));
}

/** Páginas de tablero que la pregunta nombra. @return list<array<string,mixed>> */
function cv_paginas_por_titulo(PDO $pdo, string $pregunta, array $excluirObs, int $max = 2): array
{
    try {
        $filas = $pdo->query('SELECT t.observatorio, t.titulo AS tablero, c.slug AS cat, p.slug, p.titulo, p.nota_fuente, p.actualizado
                                FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id
                               WHERE p.activo = 1 AND c.activo = 1 AND t.activo = 1 ORDER BY t.observatorio, c.orden, p.orden')->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return [];
    }
    $q = ' ' . cv_llano($pregunta) . ' ';
    $enPregunta = cv_palabras($q);
    $hay = [];
    foreach ($filas as $f) {
        if (in_array($f['observatorio'], $excluirObs, true)) {
            continue;
        }
        $t = cv_llano((string) $f['titulo']);
        $claves = cv_palabras($t);
        // El título entero dentro de la pregunta, o todas sus palabras importantes (mínimo dos).
        $entero = strlen($t) >= 6 && str_contains($q, ' ' . $t . ' ');
        $todas = count($claves) >= 2 && !array_diff($claves, $enPregunta);
        if ($entero || $todas) {
            $hay[] = [count($claves) * 100 + strlen($t), $f];
        }
    }
    usort($hay, static fn ($a, $b) => $b[0] <=> $a[0]);

    return array_slice(array_column($hay, 1), 0, $max);
}

/** Agrega a los resultados de la búsqueda lo que está vivo en la base. */
function cv_enriquecer(?PDO $pdo, array $resultados, string $pregunta, array $excluirObs = [], int $maxTableros = 3, ?string $municipio = null): array
{
    if (!$pdo) {
        return $resultados;
    }
    foreach (array_reverse(cv_paginas_por_titulo($pdo, $pregunta, $excluirObs)) as $p) {
        $id = 'td:' . $p['observatorio'] . '/' . $p['cat'] . '/' . $p['slug'];
        $resultados = array_values(array_filter($resultados, static fn ($r) => $r['frag']['id'] !== $id));
        array_unshift($resultados, ['score' => 50.0, 'frag' => [
            'id' => $id, 'grupo' => 'td:' . $p['observatorio'] . '/' . $p['cat'], 'tipo' => 'tablero', 'obs' => (string) $p['observatorio'], 'peso' => 1.0,
            'titulo' => $p['tablero'] . ' · ' . $p['titulo'],
            'fuente' => (string) $p['nota_fuente'],
            'corte' => substr((string) $p['actualizado'], 0, 10),
            'enlace' => 'tablero.php?obs=' . rawurlencode((string) $p['observatorio']) . '&cat=' . rawurlencode((string) $p['cat']) . '&pag=' . rawurlencode((string) $p['slug']),
            'tablero' => (string) $p['observatorio'],
            'texto' => 'Página del tablero «' . $p['titulo'] . '» (' . $p['tablero'] . ').',
        ]]);
    }
    $hechos = 0;
    foreach ($resultados as &$r) {
        $f = &$r['frag'];
        if (($f['tipo'] ?? '') === 'tablero' && $hechos < $maxTableros && preg_match('#^td:([^/]+)/([^/]+)/(.+)$#', (string) $f['id'], $m)) {
            $c = cv_cifras_pagina($pdo, $m[1], $m[2], $m[3], 7, $municipio);
            if ($c) {
                $f['texto'] .= "\nCifras del tablero:\n" . $c['texto'];
                $hechos++;
            }
        }
        unset($f);
    }
    unset($r);

    if (preg_match('/noticia/iu', $pregunta)) {
        try {
            $n = $pdo->query("SELECT title, published_at FROM news WHERE content_status = 'published' ORDER BY published_at DESC, id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            $n = [];
        }
        if ($n) {
            $l = ['La noticia más reciente es «' . trim((string) $n[0]['title']) . '», del ' . cv_fecha_larga((string) $n[0]['published_at']) . '.', 'Noticias, de la más reciente a la más antigua:'];
            foreach ($n as $i => $x) {
                $l[] = ($i + 1) . '. ' . trim((string) $x['title']) . ' (' . cv_fecha_larga((string) $x['published_at']) . ')';
            }
            array_unshift($resultados, ['score' => 100.0, 'frag' => [
                'id' => 'vivo:noticias', 'grupo' => 'noticias', 'tipo' => 'noticia', 'obs' => '', 'peso' => 1.0, 'titulo' => 'Noticias publicadas, por fecha',
                'fuente' => 'Red de Observatorios de Boyacá', 'corte' => substr((string) $n[0]['published_at'], 0, 10), 'enlace' => 'noticias.php', 'texto' => implode("\n", $l),
            ]]);
        }
    }

    if (preg_match('/bolet[ií]n|informe|publicaci/iu', $pregunta) && ($bol = cv_boletines($pdo))) {
        $resultados = array_values(array_filter($resultados, static fn ($r) => ($r['frag']['tipo'] ?? '') !== 'boletin'));
        array_unshift($resultados, ['score' => 100.0, 'frag' => [
            'id' => 'vivo:boletines', 'grupo' => 'bol', 'tipo' => 'boletin', 'obs' => '', 'peso' => 1.0,
            'titulo' => 'Boletines publicados, por fecha',
            'fuente' => 'Red de Observatorios de Boyacá',
            'corte' => $bol[0]['fecha'],
            'enlace' => 'boletines.php',
            'texto' => cv_boletines_texto($bol),
        ]]);
    }

    return $resultados;
}
