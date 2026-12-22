<?php

/**
 * Búsqueda local del asistente del portal (BM25 en PHP, sin servicios externos).
 *
 * El índice (website/data/conocimiento/indice.json) lo genera
 * scripts/asistente_indice.php. Este archivo tiene lo que comparten el
 * generador y el endpoint: la normalización del español y el ranking.
 *
 * Normalización: minúsculas, sin tildes, sin signos, sin palabras vacías y una
 * raíz ligera (plural → singular, sin vocal final) para que «prestadores»,
 * «prestador» y «prestadora» caigan en el mismo término.
 */

declare(strict_types=1);

const ASIS_BM25_K1 = 1.2;
const ASIS_BM25_B = 0.75;

/** Palabras vacías del español (más las muletillas típicas de una pregunta). */
function asis_stopwords(): array
{
    static $s = null;
    if ($s === null) {
        $lista = 'a al algo algun alguna algunas alguno algunos ante antes aqui asi aun cada como con contra cual cuales cuando de del desde donde dos e el ella ellas ello ellos en entre era eran es esa esas ese eso esos esta estaba estado estan estar este esto estos fue fueron ha habia han hasta hay la las le les lo los mas me mi mis mucho muy nada ni no nos o otra otras otro otros para pero poco por porque que quien se sea segun ser si sido sin sobre son su sus tambien tan tanto te tiene tienen todo todos tu tus un una unas uno unos y ya yo '
            . 'cuanto cuanta cuantos cuantas cual cuales hubo habra dime digame decir saber quiero quisiera puedo puede podria favor gracias hola buenos buenas dias '
            . 'informacion dato datos cifra cifras numero total actual actualmente ultimo ultima ultimos ultimas tienes tengo esta estan como ver muestra muestrame';
        $s = array_flip(explode(' ', trim($lista)));
    }

    return $s;
}

/** Quita tildes y diéresis; deja la eñe como «n». */
function asis_sin_tildes(string $t): string
{
    return strtr($t, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
        'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
    ]);
}

/** Raíz ligera: plural a singular y sin vocal final (mismo tratamiento para índice y pregunta). */
function asis_raiz(string $w): string
{
    $n = strlen($w);
    if ($n <= 3 || ctype_digit($w)) {
        return $w;
    }
    if ($n > 6 && str_ends_with($w, 'iones')) {
        $w = substr($w, 0, -2);          // estaciones → estacion
    } elseif ($n > 5 && str_ends_with($w, 'ces')) {
        $w = substr($w, 0, -3) . 'z';    // veces → vez
    } elseif ($n > 4 && str_ends_with($w, 'es') && strpbrk(substr($w, -3, 1), 'rlndzjs') !== false) {
        $w = substr($w, 0, -2);          // prestadores → prestador
    } elseif ($n > 4 && str_ends_with($w, 's') && !str_ends_with($w, 'ss')) {
        $w = substr($w, 0, -1);          // focos → foco
    }
    if (strlen($w) > 4 && strpbrk(substr($w, -1), 'aeo') !== false) {
        $w = substr($w, 0, -1);          // foco → foc, monetaria → monetari
    }

    return $w;
}

/**
 * Texto → lista de términos normalizados (con repeticiones, en orden).
 *
 * @return list<string>
 */
function asis_terminos(string $texto): array
{
    $t = mb_strtolower($texto, 'UTF-8');
    $t = asis_sin_tildes($t);
    $t = preg_replace('/[^a-z0-9]+/', ' ', $t) ?? '';
    $stop = asis_stopwords();
    $out = [];
    foreach (explode(' ', $t) as $w) {
        if ($w === '' || isset($stop[$w])) {
            continue;
        }
        if (strlen($w) < 2 && !ctype_digit($w)) {
            continue;
        }
        if (ctype_digit($w) && strlen($w) > 6) {
            continue; // números largos (códigos, teléfonos) no ayudan a buscar
        }
        $out[] = asis_raiz($w);
    }

    return $out;
}

/**
 * Sinónimos de la pregunta: amplían la búsqueda a cómo lo dicen las fichas.
 * Clave y valores en forma natural; se normalizan al usarlos.
 */
function asis_sinonimos(): array
{
    return [
        'internet' => ['conectividad', 'accesos', 'banda ancha', 'brecha digital'],
        'turistas' => ['visitantes', 'turismo'],
        'turistico' => ['turismo'],
        'hoteles' => ['alojamiento', 'ocupacion hotelera', 'habitaciones'],
        'incendios' => ['focos de calor', 'fuego'],
        'quemas' => ['focos de calor'],
        'mujeres' => ['genero', 'mujer'],
        'genero' => ['mujeres'],
        'violencia' => ['violencias'],
        'asesinatos' => ['homicidios'],
        'pobres' => ['pobreza'],
        'colegios' => ['educacion', 'matricula'],
        'universidades' => ['educacion superior', 'programas'],
        'pais' => ['nacional', 'colombia'],
        'nacion' => ['nacional', 'colombia'],
        'empleo' => ['ocupados', 'trabajo'],
        'mineria' => ['titulos mineros', 'minerales'],
        'petroleo' => ['hidrocarburos', 'pozos'],
        'terremotos' => ['amenaza sismica', 'sismos'],
        'parques' => ['areas protegidas', 'runap'],
        'investigacion' => ['investigadores', 'grupos', 'ciencia'],
        'computadores' => ['bienes tic', 'tenencia'],
    ];
}

/** Términos de la pregunta, con sinónimos (peso menor) y sin repetir. @return array<string, float> */
function asis_terminos_pregunta(string $pregunta): array
{
    $pesos = [];
    foreach (asis_terminos($pregunta) as $t) {
        $pesos[$t] = 1.0;
    }
    $norm = ' ' . preg_replace('/[^a-z0-9]+/', ' ', asis_sin_tildes(mb_strtolower($pregunta, 'UTF-8'))) . ' ';
    foreach (asis_sinonimos() as $clave => $extra) {
        if (str_contains($norm, ' ' . $clave . ' ') || str_contains($norm, ' ' . $clave . 's ')) {
            foreach ($extra as $frase) {
                foreach (asis_terminos($frase) as $t) {
                    $pesos[$t] = max($pesos[$t] ?? 0.0, 0.5);
                }
            }
        }
    }

    return $pesos;
}

/** Carga el índice (con caché en memoria por proceso). */
function asis_indice(string $ruta): ?array
{
    static $cache = [];
    if (isset($cache[$ruta])) {
        return $cache[$ruta];
    }
    if (!is_readable($ruta)) {
        return null;
    }
    $j = json_decode((string) file_get_contents($ruta), true);
    if (!is_array($j) || empty($j['fragmentos']) || empty($j['postings'])) {
        return null;
    }

    return $cache[$ruta] = $j;
}

/**
 * Busca en el índice.
 *
 * $op:
 *   observatorio   slug para dar prioridad (×1,35) a sus fragmentos
 *   solo_observatorio  true = filtra en vez de priorizar
 *   max            fragmentos a devolver (por defecto 8)
 *   max_chars      tope total de texto (≈ 4 caracteres por token)
 *   excluir_tableros  lista de slugs de tablero sin publicar (sus fragmentos no salen)
 *   excluir_obs    observatorios que no se muestran al público (internos sin publicar)
 *
 * @return list<array{frag: array, score: float}>
 */
function asis_buscar(array $indice, string $pregunta, array $op = []): array
{
    $max = (int) ($op['max'] ?? 8);
    $maxChars = (int) ($op['max_chars'] ?? 24000);
    $obs = (string) ($op['observatorio'] ?? '');
    $solo = !empty($op['solo_observatorio']);
    $excluir = array_flip($op['excluir_tableros'] ?? []);
    $excluirObs = array_flip($op['excluir_obs'] ?? []);

    $q = asis_terminos_pregunta($pregunta);
    if (!$q) {
        return [];
    }
    $N = (int) $indice['n'];
    $avgdl = (float) $indice['avgdl'] ?: 1.0;
    $dl = $indice['dl'];
    $scores = [];
    $hits = [];
    foreach ($q as $term => $peso) {
        $post = $indice['postings'][$term] ?? null;
        if (!$post) {
            continue;
        }
        $df = count($post);
        $idf = log(1 + ($N - $df + 0.5) / ($df + 0.5));
        foreach ($post as [$doc, $tf]) {
            $den = $tf + ASIS_BM25_K1 * (1 - ASIS_BM25_B + ASIS_BM25_B * $dl[$doc] / $avgdl);
            $scores[$doc] = ($scores[$doc] ?? 0.0) + $peso * $idf * ($tf * (ASIS_BM25_K1 + 1)) / $den;
            $hits[$doc] = ($hits[$doc] ?? 0) + 1;
        }
    }
    if (!$scores) {
        return [];
    }
    $nq = count(array_filter($q, fn ($p) => $p >= 1.0)) ?: 1;
    foreach ($scores as $doc => $s) {
        $f = $indice['fragmentos'][$doc];
        // Los documentos de trabajo del equipo (rutas de actualización, índices de carpeta) no se ofrecen al público.
        if (isset($excluir[$f['tablero'] ?? '']) || isset($excluirObs[$f['obs'] ?? ''])
            || preg_match('~^md:(docs/fuentes/|.*/README\.md)~', (string) ($f['id'] ?? ''))) {
            unset($scores[$doc]);
            continue;
        }
        if ($obs !== '') {
            if ($solo && ($f['obs'] ?? '') !== $obs) {
                unset($scores[$doc]);
                continue;
            }
            if (($f['obs'] ?? '') === $obs) {
                $s *= 1.35;
            }
        }
        // Premia cubrir más términos distintos de la pregunta.
        $s *= 1 + 0.25 * min(1.0, $hits[$doc] / $nq);
        $s *= (float) ($f['peso'] ?? 1.0);
        $scores[$doc] = $s;
    }
    arsort($scores);

    $out = [];
    $chars = 0;
    $porDoc = [];
    $mejor = null;
    foreach ($scores as $doc => $s) {
        $mejor ??= $s;
        if ($s < $mejor * 0.18) {
            break; // lo demás es ruido
        }
        $f = $indice['fragmentos'][$doc];
        // Variedad: no más de 3 fragmentos del mismo documento de origen.
        $grupo = $f['grupo'] ?? $f['id'];
        if (($porDoc[$grupo] ?? 0) >= 3) {
            continue;
        }
        $len = strlen($f['texto']);
        if ($out && $chars + $len > $maxChars) {
            continue;
        }
        $porDoc[$grupo] = ($porDoc[$grupo] ?? 0) + 1;
        $chars += $len;
        $out[] = ['frag' => $f, 'score' => round($s, 3)];
        if (count($out) >= $max) {
            break;
        }
    }

    return $out;
}
