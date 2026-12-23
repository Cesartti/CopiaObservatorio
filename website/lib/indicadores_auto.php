<?php

/**
 * Actualización automática de los indicadores que tienen fuente en línea.
 *
 * Lo que queda en el repositorio (indicador/<id>/N.csv) es la foto base. Las
 * cifras nuevas se escriben aparte, en data/indicadores_auto/<id>/, que el
 * despliegue no toca (rsync sin --delete); indicador.php y descargar-csv.php
 * prefieren ese archivo cuando existe.
 *
 * Solo se publica si la cifra nueva es coherente con la que ya estaba: un año
 * cerrado no puede desaparecer ni cambiar demasiado. Si no, se conserva la
 * anterior y queda el aviso en la bitácora de la tarea programada.
 *
 * Lo corre scripts/etl_runner.php (todos los días), después de refrescar las
 * fuentes, los tableros y los focos de calor.
 */

declare(strict_types=1);

require_once __DIR__ . '/etl.php';

const IA_DIR = __DIR__ . '/../data/indicadores_auto';
const IA_INDICADORES = __DIR__ . '/../indicador';
const IA_RESERVA = 5; // conteos sobre personas: 1 a 4 casos no se publican

/** Ruta del CSV que se debe mostrar: el actualizado si existe, si no el base. */
function ia_csv(string $id, int $n): string
{
    if (ctype_digit($id)) {
        $p = IA_DIR . "/$id/$n.csv";
        if (is_file($p)) {
            return $p;
        }
    }
    return IA_INDICADORES . "/$id/$n.csv";
}

/** ['actualizado' => ..., 'fuente' => ..., 'corte' => ...] o null si no se actualiza solo. */
function ia_estado(string $id): ?array
{
    $p = IA_DIR . "/$id/estado.json";
    if (!ctype_digit($id) || !is_file($p)) {
        return null;
    }
    $e = json_decode((string) file_get_contents($p), true);
    return is_array($e) ? $e : null;
}

/* ------------------------------------------------------------------ definiciones */

/** código => [tipo, fuente que se muestra, parámetros] */
function ia_definiciones(): array
{
    $pn = 'datos.gov.co · Policía Nacional';
    $md = 'datos.gov.co · Ministerio de Defensa';
    $dep = "upper(departamento) in('BOYACÁ','BOYACA')";
    $anm = 'Agencia Nacional de Minería';
    $rnt = 'Registro Nacional de Turismo';
    return [
        2093 => ['soql', $md, ['ds' => 'm8fd-ahd9', 'donde' => "cod_depto='15' AND spoa_caracterizacion='FEMINICIDIO'", 'fecha' => 'ts']],
        2094 => ['soql', $md, ['ds' => 'm8fd-ahd9', 'donde' => "cod_depto='15' AND spoa_caracterizacion='HOMICIDIO INTENCIONAL O CON DOLO'", 'fecha' => 'ts']],
        2095 => ['soql', $pn, ['ds' => 'ha6j-pa2r', 'donde' => $dep, 'fecha' => 'texto']],
        2096 => ['soql', $pn, ['ds' => 'meew-mguv', 'donde' => $dep, 'fecha' => 'texto']],
        2098 => ['soql', $md, ['ds' => 'd7zw-hpf4', 'donde' => "cod_depto='15'", 'fecha' => 'ts']],
        2099 => ['soql', $pn, ['ds' => 'fpe5-yrmw', 'donde' => $dep, 'fecha' => 'texto']],
        2128 => ['soql', $pn, ['ds' => 'vuyt-mqpw', 'donde' => $dep, 'fecha' => 'texto']],

        1184 => ['capa', $anm, ['fuente' => 'anm_mineria', 'capa' => 'titulos', 'nacional' => true]],
        1185 => ['capa', $anm, ['fuente' => 'anm_mineria', 'capa' => 'solicitudes', 'nacional' => true]],
        1186 => ['capa', $anm, ['fuente' => 'anm_mineria', 'capa' => 'titulos', 'suma' => 'hectareas']],
        1187 => ['por_anio', $anm, ['fuente' => 'anm_mineria', 'capa' => 'titulos', 'campo' => 'inscripcion']],
        1188 => ['capa', 'Agencia Nacional de Hidrocarburos', ['fuente' => 'anh_geovisor', 'capa' => 'pozos', 'campo' => 'municipio', 'nacional' => true]],
        3009 => ['capa', 'RUNAP · Parques Nacionales', ['fuente' => 'pnn_runap', 'capa' => 'areas', 'nacional' => true]],
        3010 => ['por_anio', 'RUNAP · Parques Nacionales', ['fuente' => 'pnn_runap', 'capa' => 'areas', 'campo' => 'inscrita', 'suma' => 'hectareas_boyaca']],

        3048 => ['focos', 'NASA FIRMS', []],

        1100 => ['snapshot', $rnt, ['ds' => 'tur_rnt_departamentos', 'columna' => 'Prestadores']],
        1176 => ['snapshot', $rnt, ['ds' => 'tur_rnt_departamentos', 'columna' => 'Habitaciones']],
        1177 => ['snapshot', $rnt, ['ds' => 'tur_rnt_departamentos', 'columna' => 'Camas']],
        1178 => ['snapshot', $rnt, ['ds' => 'tur_rnt_departamentos', 'columna' => 'Empleados']],
        1179 => ['tablero', 'Migración Colombia / MinCIT', ['ds' => 'tur_extranjeros_departamentos', 'boyaca' => 'Extranjeros en Boyacá', 'pais' => 'Extranjeros']],
        1180 => ['tablero', 'Aeronáutica Civil', ['ds' => 'tur_vuelos', 'boyaca' => 'Pasajeros en Boyacá', 'pais' => 'Pasajeros nacionales']],
        1181 => ['tablero', 'Agencia Nacional de Infraestructura', ['ds' => 'tur_peajes_ani', 'boyaca' => 'Vehículos en Boyacá', 'pais' => 'Vehículos']],
    ];
}

/* ------------------------------------------------------------------ utilidades */

function ia_norma(string $s): string
{
    $s = mb_strtolower(trim($s), 'UTF-8');
    // La ANM escribe algunos municipios con tilde invertida (Monguì, Cuìtiva).
    $s = strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
                    'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u']);
    return trim(preg_replace('/[^a-z0-9]+/', ' ', $s));
}

/** [dane => nombre, nombre normalizado => dane] */
function ia_municipios(): array
{
    static $c = null;
    if ($c !== null) {
        return $c;
    }
    $prov = json_decode((string) file_get_contents(__DIR__ . '/../data/fenomenos/provincias_boyaca.json'), true);
    $nombres = [];
    foreach ($prov['municipios'] ?? [] as $dane => $m) {
        $nombres[(string) $dane] = $m['municipio'];
    }
    $js = (string) file_get_contents(__DIR__ . '/../assets/js/boyaca_low.js');
    $ini = strpos($js, '{');
    $geo = json_decode(substr($js, $ini, strrpos($js, '}') - $ini + 1), true);
    $porNombre = [];
    foreach ($geo['features'] ?? [] as $f) {
        $porNombre[ia_norma($f['properties']['name'])] = (string) $f['properties']['id'];
    }
    foreach (['villa de leiva' => 'villa de leyva', 'guican de la sierra' => 'guican',
              'labranzagrande' => 'labranza grande', 'pisva' => 'pisba'] as $alias => $real) {
        if (isset($porNombre[$real])) {
            $porNombre[$alias] = $porNombre[$real];
        }
    }
    if (count($porNombre) < 100 || count($nombres) < 100) {
        throw new RuntimeException('No se pudo leer la lista de municipios');
    }
    return $c = [$nombres, $porNombre];
}

/** Filas de una capa descargada por el motor ETL (caché; si no hay, semilla). */
function ia_capa(string $fuente, string $capa): array
{
    foreach ([ETL_CACHE_DIR, ETL_SEMILLA_DIR] as $base) {
        $p = "$base/$fuente/$capa.geojson";
        if (!is_file($p)) {
            continue;
        }
        $d = json_decode((string) file_get_contents($p), true);
        if (!empty($d['features'])) {
            $r = json_decode((string) @file_get_contents("$base/$fuente/resumen.json"), true) ?: [];
            return [array_column($d['features'], 'properties'), $r];
        }
    }
    throw new RuntimeException("No hay datos descargados de $fuente/$capa");
}

function ia_num($v): float
{
    return is_numeric($v) ? (float) $v : 0.0;
}

/* ------------------------------------------------------------------ armado por tipo
   Cada uno devuelve [archivos => [n => filas], corte => 'AAAA-MM-DD',
   control => [año => valor de Boyacá]] con la misma forma que la foto base. */

function ia_tipo_soql(array $p): array
{
    $anio = $p['fecha'] === 'ts' ? 'date_extract_y(fecha_hecho)' : 'substring(fecha_hecho,7,4)';
    $url = 'https://www.datos.gov.co/resource/' . $p['ds'] . '.json?' . http_build_query([
        '$select' => "$anio as a, sum(cantidad::number) as n",
        '$where' => $p['donde'],
        '$group' => 'a',
        '$limit' => 500,
    ]);
    $filas = json_decode(etl_http($url, null, 120), true);
    if (!is_array($filas) || !$filas || !isset($filas[0]['a'])) {
        throw new RuntimeException('respuesta vacía o inesperada de datos.gov.co');
    }
    $serie = [];
    foreach ($filas as $f) {
        $a = (int) ($f['a'] ?? 0);
        if ($a >= 2020 && $a <= (int) date('Y')) {
            $serie[$a] = (int) round((float) $f['n']);
        }
    }
    ksort($serie);
    $csv = [['Año', 'Boyacá']];
    foreach ($serie as $a => $n) {
        $csv[] = [$a, $n > 0 && $n < IA_RESERVA ? '' : $n];
    }
    return ['archivos' => [1 => $csv], 'corte' => date('Y-m-d'), 'control' => $serie];
}

function ia_tipo_capa(array $p): array
{
    [$filas, $resumen] = ia_capa($p['fuente'], $p['capa']);
    [$nombres, $porNombre] = ia_municipios();
    $campo = $p['campo'] ?? 'municipios';
    $suma = $p['suma'] ?? null;
    $porMun = [];
    $total = 0.0;
    foreach ($filas as $f) {
        $valor = $suma ? ia_num($f[$suma] ?? 0) : 1;
        $total += $valor;
        $vistos = [];
        foreach (explode(',', (string) ($f[$campo] ?? '')) as $m) {
            $d = $porNombre[ia_norma($m)] ?? null;
            if ($d !== null && !isset($vistos[$d])) {
                $vistos[$d] = true;
                $porMun[$d][] = $valor;
            }
        }
    }
    if (!$porMun) {
        throw new RuntimeException('ningún registro trae municipio de Boyacá');
    }
    $porMun = array_map(fn ($v) => (int) round(array_sum($v)), $porMun);
    ksort($porMun, SORT_STRING);
    $corte = substr((string) ($resumen['generado'] ?? date('c')), 0, 10);
    $anio = (int) substr($corte, 0, 4);
    return ['porMun' => $porMun, 'total' => (int) round($total), 'corte' => $corte, 'anio' => $anio,
            'nombres' => $nombres, 'servicio' => $resumen['capas'][$p['capa']]['servicio'] ?? null,
            'control' => [0 => (int) round($total)]];
}

/** Arma mapa, tabla y (si aplica) total frente al país con la etiqueta que ya usa la ficha. */
function ia_archivos_capa(int $id, array $p, array $r): array
{
    $base = array_map('str_getcsv', file(IA_INDICADORES . "/$id/1.csv", FILE_IGNORE_NEW_LINES));
    $etiqueta = $base[0][3];
    $mapa = [['geo', 'Municipio', 'Año', $etiqueta]];
    $tabla = [];
    foreach ($r['porMun'] as $d => $v) {
        $mapa[] = [$d, $r['nombres'][(string) $d] ?? (string) $d, $r['anio'], $v];
        $tabla[] = [$r['nombres'][(string) $d] ?? (string) $d, $v];
    }
    usort($tabla, fn ($a, $b) => [$b[1], $a[0]] <=> [$a[1], $b[0]]);
    $archivos = [1 => $mapa, 2 => array_merge([['Municipio', $etiqueta]], $tabla)];
    if (!empty($p['nacional'])) {
        if (!$r['servicio']) {
            throw new RuntimeException('sin dirección del servicio para el total nacional');
        }
        $j = json_decode(etl_http($r['servicio'] . '/query?where=1%3D1&returnCountOnly=true&f=json', null, 120), true);
        $pais = (int) ($j['count'] ?? 0);
        if ($pais < $r['total']) {
            throw new RuntimeException('el total nacional no llegó o es menor que el de Boyacá');
        }
        $archivos[3] = [['Territorio', 'Año', $etiqueta], ['Boyacá', $r['anio'], $r['total']], ['Colombia', $r['anio'], $pais]];
    }
    return $archivos;
}

function ia_tipo_por_anio(array $p): array
{
    [$filas, $resumen] = ia_capa($p['fuente'], $p['capa']);
    $serie = [];
    foreach ($filas as $f) {
        $a = (int) substr((string) ($f[$p['campo']] ?? ''), 0, 4);
        if ($a > 1900) {
            $serie[$a] = ($serie[$a] ?? 0) + (isset($p['suma']) ? ia_num($f[$p['suma']] ?? 0) : 1);
        }
    }
    ksort($serie);
    $csv = [['Año', 'Boyacá']];
    foreach ($serie as $a => $v) {
        $csv[] = [$a, (int) round($v)];
    }
    return ['archivos' => [1 => $csv], 'corte' => substr((string) ($resumen['generado'] ?? date('c')), 0, 10),
            'control' => [0 => (int) round(array_sum($serie))]];
}

function ia_tipo_focos(PDO $pdo): array
{
    $tot = $pdo->query('SELECT YEAR(fecha) a, SUM(IF(dpto=15, focos-fijas, 0)) b, SUM(focos-fijas) c '
        . 'FROM fen_focos_departamentos GROUP BY 1 ORDER BY 1')->fetchAll(PDO::FETCH_ASSOC);
    $mun = $pdo->query('SELECT YEAR(fecha) a, municipio_dane d, COUNT(*) c FROM fen_focos_historico '
        . 'WHERE en_boyaca=1 AND fuente_fija=0 AND municipio_dane IS NOT NULL GROUP BY 1,2 ORDER BY 1,2')->fetchAll(PDO::FETCH_ASSOC);
    if (!$tot || !$mun) {
        throw new RuntimeException('no hay focos guardados en la base de datos');
    }
    [$nombres] = ia_municipios();
    $anios = $control = [];
    $dep = [['Año', 'Boyacá']];
    $pais = [['Año', 'Colombia']];
    foreach ($tot as $f) {
        $dep[] = [(int) $f['a'], (int) $f['b']];
        $pais[] = [(int) $f['a'], (int) $f['c']];
        $control[(int) $f['a']] = (int) $f['b'];
    }
    $mapa = [['geo', 'Municipio', 'Año', 'Focos']];
    $tabla = [];
    foreach ($mun as $f) {
        $d = (string) $f['d'];
        $a = (int) $f['a'];
        $anios[$a] = true;
        $mapa[] = [$d, $nombres[$d] ?? $d, $a, (int) $f['c']];
        $tabla[$nombres[$d] ?? $d][$a] = (int) $f['c'];
    }
    ksort($anios);
    $ver = array_slice(array_keys($anios), -8);
    $ultimo = end($ver);
    $filas = [];
    foreach ($tabla as $m => $v) {
        $fila = [$m];
        foreach ($ver as $a) {
            $fila[] = $v[$a] ?? '';
        }
        $filas[] = [$v[$ultimo] ?? 0, $m, $fila];
    }
    usort($filas, fn ($a, $b) => [$b[0], $a[1]] <=> [$a[0], $b[1]]);
    return ['archivos' => [1 => $mapa, 2 => array_merge([array_merge(['Municipio'], $ver)], array_column($filas, 2)),
                           3 => $dep, 4 => $pais], 'corte' => date('Y-m-d'), 'control' => $control];
}

/** Suma por año (o total) de columnas de un conjunto de los tableros de datos. */
function ia_tipo_tablero(PDO $pdo, array $p, bool $soloTotal): array
{
    require_once __DIR__ . '/tableros.php';
    $ds = td_dataset_datos($pdo, $p['ds']);
    if (!$ds || empty($ds['datos']['n'])) {
        throw new RuntimeException('no está el conjunto ' . $p['ds'] . ' o está vacío');
    }
    $filas = td_filas($ds['datos']);
    $corte = substr((string) ($ds['meta']['actualizado'] ?? date('Y-m-d')), 0, 10);
    $boy = $pais = [];
    if ($soloTotal) {
        $b = $t = 0.0;
        foreach ($filas as $f) {
            $v = ia_num($f[$p['columna']] ?? 0);
            $t += $v;
            if (($f['Departamento'] ?? '') === 'Boyacá') {
                $b += $v;
            }
        }
        $anio = (int) substr($corte, 0, 4);
        return ['b' => (int) round($b), 't' => (int) round($t), 'anio' => $anio, 'corte' => $corte,
                'control' => [0 => (int) round($b)]];
    }
    foreach ($filas as $f) {
        $a = (int) ($f['Año'] ?? 0);
        if ($a > 1900) {
            $boy[$a] = ($boy[$a] ?? 0) + ia_num($f[$p['boyaca']] ?? 0);
            $pais[$a] = ($pais[$a] ?? 0) + ia_num($f[$p['pais']] ?? 0);
        }
    }
    ksort($boy);
    $dep = [['Año', 'Boyacá']];
    $nac = [['Año', 'Colombia']];
    $control = [];
    foreach ($boy as $a => $v) {
        $dep[] = [$a, (int) round($v)];
        $nac[] = [$a, (int) round($pais[$a])];
        $control[$a] = (int) round($v);
    }
    return ['archivos' => [1 => $dep, 2 => $nac], 'corte' => $corte, 'control' => $control];
}

/* ------------------------------------------------------------------ control y publicación */

/**
 * Compara lo nuevo con la foto base del repositorio. Devuelve el motivo para no
 * publicar, o null si es coherente. La clave 0 significa «total del corte».
 */
function ia_incoherencia(int $id, string $tipo, array $nuevo): ?string
{
    $leer = static function (int $n) use ($id): array {
        $p = IA_INDICADORES . "/$id/$n.csv";
        return is_file($p) ? array_map('str_getcsv', file($p, FILE_IGNORE_NEW_LINES)) : [];
    };
    $antes = [];
    if ($tipo === 'capa') {
        foreach (array_slice($leer(1), 1) as $f) {
            $antes[0] = ($antes[0] ?? 0) + (float) $f[3];
        }
        $ahora = 0;
        foreach (array_slice($nuevo['archivos'][1], 1) as $f) {
            $ahora += $f[3];
        }
        return $ahora < 0.6 * $antes[0] || $ahora > 1.8 * $antes[0]
            ? "la suma por municipios pasa de {$antes[0]} a $ahora" : null;
    }
    if ($tipo === 'snapshot') {
        $f = $leer(1)[1] ?? null;
        $ahora = $nuevo['control'][0];
        return $f && ($ahora < 0.6 * $f[2] || $ahora > 1.8 * $f[2]) ? "el total pasa de {$f[2]} a $ahora" : null;
    }
    $n = $tipo === 'focos' ? 3 : 1;
    foreach (array_slice($leer($n), 1) as $f) {
        if (($f[1] ?? '') !== '') {
            $antes[(int) $f[0]] = (float) $f[1];
        }
    }
    if ($tipo === 'por_anio') {
        $t = array_sum($antes);
        $ahora = $nuevo['control'][0];
        return $ahora < 0.6 * $t || $ahora > 1.8 * $t ? "el total pasa de $t a $ahora" : null;
    }
    foreach ($antes as $a => $v) {
        if ($a >= (int) date('Y') - 1) {
            continue; // el año en curso y el anterior todavía se completan
        }
        $x = $nuevo['control'][$a] ?? null;
        if ($x === null) {
            return "desaparece el año $a";
        }
        if (abs($x - $v) > max(10, 0.3 * $v)) {
            return "el año $a pasa de $v a $x";
        }
    }
    return null;
}

function ia_publicar(int $id, array $archivos, string $fuente, string $corte): void
{
    $dir = IA_DIR . "/$id";
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException("no se pudo crear $dir");
    }
    foreach ($archivos as $n => $filas) {
        $tmp = "$dir/$n.csv.tmp";
        $h = fopen($tmp, 'wb');
        if (!$h) {
            throw new RuntimeException("no se puede escribir en $dir");
        }
        foreach ($filas as $f) {
            fputcsv($h, $f, ',', '"', '');
        }
        fclose($h);
        rename($tmp, "$dir/$n.csv");
    }
    file_put_contents("$dir/estado.json", json_encode(
        ['actualizado' => date('c'), 'fuente' => $fuente, 'corte' => $corte],
        JSON_UNESCAPED_UNICODE
    ));
}

/**
 * Actualiza los indicadores (todos, o los pedidos).
 * @return array{lineas: string[], errores: int}
 */
function ia_actualizar(?PDO $pdo, array $ids = []): array
{
    $lineas = [];
    $errores = 0;
    foreach (ia_definiciones() as $id => [$tipo, $fuente, $p]) {
        if ($ids && !in_array($id, $ids, true)) {
            continue;
        }
        if (!is_file(IA_INDICADORES . "/$id/indicador.info")) {
            continue;
        }
        try {
            if (in_array($tipo, ['focos', 'snapshot', 'tablero'], true) && !$pdo) {
                throw new RuntimeException('sin conexión a la base de datos');
            }
            if ($tipo === 'soql') {
                $r = ia_tipo_soql($p);
            } elseif ($tipo === 'capa') {
                $c = ia_tipo_capa($p);
                $r = ['archivos' => ia_archivos_capa($id, $p, $c), 'corte' => $c['corte'], 'control' => $c['control']];
            } elseif ($tipo === 'por_anio') {
                $r = ia_tipo_por_anio($p);
            } elseif ($tipo === 'focos') {
                $r = ia_tipo_focos($pdo);
            } elseif ($tipo === 'snapshot') {
                $s = ia_tipo_tablero($pdo, $p, true);
                $base = array_map('str_getcsv', file(IA_INDICADORES . "/$id/1.csv", FILE_IGNORE_NEW_LINES));
                $r = ['archivos' => [1 => [$base[0], ['Boyacá', $s['anio'], $s['b']], ['Colombia', $s['anio'], $s['t']]]],
                      'corte' => $s['corte'], 'control' => $s['control']];
            } else {
                $r = ia_tipo_tablero($pdo, $p, false);
            }
            $motivo = ia_incoherencia($id, $tipo, $r);
            if ($motivo !== null) {
                $errores++;
                $lineas[] = "$id: NO SE PUBLICA, revisar ($motivo)";
                continue;
            }
            ia_publicar($id, $r['archivos'], $fuente, $r['corte']);
            $lineas[] = "$id: actualizado (corte {$r['corte']})";
        } catch (Throwable $e) {
            $errores++;
            $lineas[] = "$id: ERROR · " . $e->getMessage();
        }
    }
    return ['lineas' => $lineas, 'errores' => $errores];
}
