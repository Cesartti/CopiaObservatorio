<?php

/**
 * Asistente: lo que da continuidad a una conversación.
 *
 *  - Tema y municipio: «¿Y en Tunja?» sigue hablando de lo que se venía hablando.
 *  - Páginas de boletines (data/conocimiento/boletines_paginas.json, que genera
 *    scripts/asistente_boletines.py): para decir en qué página está y abrirla.
 *  - Botones para seguir preguntando. Los arma el código, no la IA: no cuestan.
 */

declare(strict_types=1);

require_once __DIR__ . '/conocimiento_vivo.php';

/** Municipio de Boyacá que nombra el texto (nombre oficial) o null. */
function asis_municipio(string $texto): ?string
{
    static $lista = null;
    if ($lista === null) {
        $lista = [];
        $j = json_decode((string) @file_get_contents(__DIR__ . '/../data/fenomenos/provincias_boyaca.json'), true);
        foreach ((array) ($j['municipios'] ?? []) as $m) {
            $lista[cv_llano((string) $m['municipio'])] = (string) $m['municipio'];
        }
        foreach (['guican' => 'güican', 'leyva' => 'villa de leyva'] as $alias => $de) {
            $k = cv_llano($de);
            foreach ($lista as $llano => $nombre) {
                if (str_starts_with($llano, $k)) {
                    $lista[$alias] = $nombre;
                }
            }
        }
        uksort($lista, static fn ($a, $b) => strlen($b) <=> strlen($a));
    }
    $t = ' ' . cv_llano($texto) . ' ';
    foreach ($lista as $llano => $nombre) {
        // «Boyacá» casi siempre es el departamento; otros nombres son palabras corrientes.
        $antes = match (true) {
            $llano === 'boyaca' => 'municipio de ',
            in_array($llano, ['pesca', 'toca', 'tota', 'sora', 'floresta', 'corrales', 'caldas', 'paya', 'la victoria'], true) => '(?:en|municipio de|municipio) ',
            default => '(?:en|de|para|y|municipio de|municipio) ',
        };
        $q = preg_quote($llano, '/');
        if (preg_match('/ ' . $antes . $q . ' /', $t) || ($llano !== 'boyaca' && trim($t) === $llano)) {
            return $nombre;
        }
    }

    return null;
}

/** Términos que dicen de qué se habla, sin muletillas de seguimiento, lugares ni años. @return list<string> */
function asis_terminos_tema(string $texto): array
{
    static $genericos = null;
    $genericos ??= array_flip(asis_terminos(
        'boletin pagina grafica explicame explica explicar lee leer muestra muestran año años municipio municipios mujer mujeres hombre hombres '
        . 'caso casos donde eso esos esa esas ahi alli aqui cambiado cambio detalle mas fuente dice sale encuentro ver cuadro tabla mismo comparado compara '
        . 'comparacion colombia nacional pais boyaca departamento provincia relacion edad lugar pareja expareja victima agresor arma rural urbana todo toda '
        . 'ahora tambien entonces respecto frente grupo sexo mes semestre periodo cuantas cuantos fueron son va van hay'
    ));
    $m = asis_municipio($texto);
    $t = cv_llano($texto);
    if ($m !== null) {
        $t = str_replace(cv_llano($m), ' ', $t);
    }

    return array_values(array_filter(asis_terminos($t), static fn ($w) => !isset($genericos[$w]) && !ctype_digit($w)));
}

/**
 * Suma una pregunta al estado de la conversación.
 *
 * @param array{q:string,muni:?string} $estado
 * @return array{q:string,muni:?string,sigue:bool}
 */
function asis_avanzar_tema(array $estado, string $pregunta): array
{
    $grafica = preg_match('/^\[Sobre la gráfica «([^»]+)»\]/u', $pregunta, $g) ? $g[1] : null;
    if ($grafica !== null) {
        $pregunta = $grafica;
    }
    $muni = asis_municipio($pregunta);
    $propio = (bool) asis_terminos_tema($pregunta);
    $conY = (bool) preg_match('/^[\s¿¡]*(y|e)\s/iu', $pregunta);
    $todo = (bool) preg_match('/boyac[aá]|departamento|colombia/iu', $pregunta) && $muni === null;
    $sigue = !$propio && $estado['q'] !== '';
    $q = $sigue ? $estado['q'] : ($propio ? $pregunta : $estado['q']);
    if ($muni === null && !$todo && ($sigue || $conY)) {
        $muni = $estado['muni'];
    }

    return ['q' => mb_substr($q, 0, 200), 'muni' => $muni, 'sigue' => $sigue || ($conY && $estado['q'] !== '')];
}

/**
 * Tema vigente: el que devolvió la respuesta anterior o, si no llega, el que
 * sale de repasar las preguntas del historial.
 */
function asis_tema(string $pregunta, mixed $historial, mixed $previo): array
{
    $estado = ['q' => '', 'muni' => null];
    if (is_array($previo) && is_string($previo['q'] ?? null) && trim($previo['q']) !== '') {
        $estado['q'] = asis_enmascarar(asis_txt($previo['q'], 200))[0];
        $estado['muni'] = is_string($previo['muni'] ?? null) ? asis_municipio('en ' . $previo['muni']) : null;
    } else {
        foreach (array_slice(is_array($historial) ? $historial : [], -8) as $h) {
            if (is_array($h) && ($h['rol'] ?? '') === 'usuario') {
                $estado = asis_avanzar_tema($estado, asis_enmascarar(asis_txt($h['texto'] ?? '', 300))[0]);
            }
        }
    }

    return asis_avanzar_tema($estado, $pregunta);
}

// ---------------------------------------------------------------- boletines por página

/** @return list<array<string,mixed>> */
function asis_boletines_paginas(): array
{
    static $p = null;
    if ($p === null) {
        $j = json_decode((string) @file_get_contents(__DIR__ . '/../data/conocimiento/boletines_paginas.json'), true);
        $p = (array) ($j['paginas'] ?? []);
    }

    return $p;
}

function asis_fragmento_pagina(array $p, float $peso = 1.0): array
{
    return [
        'id' => 'bolpag:' . $p['archivo'] . '#' . $p['pagina'], 'grupo' => 'bolpag:' . $p['archivo'], 'tipo' => 'boletin_pagina',
        'obs' => (string) $p['obs'], 'peso' => $peso, 'tablero' => null,
        'titulo' => $p['titulo'] . ', página ' . $p['pagina'],
        'fuente' => $p['titulo'] . ', p. ' . $p['pagina'], 'corte' => '',
        'enlace' => $p['archivo'] . '#page=' . $p['pagina'],
        'texto' => 'Texto de la página ' . $p['pagina'] . ' del documento «' . $p['titulo'] . '»: ' . $p['texto'],
    ];
}

/**
 * Páginas de boletín que tratan el tema. Prefiere el boletín más reciente.
 *
 * @return list<array{frag:array,score:float}>
 */
function asis_paginas_boletin(string $tema, string $pregunta, int $max = 3): array
{
    $paginas = asis_boletines_paginas();
    // Solo cuando se habla de lo que tratan los boletines o se pide la página.
    if (!$paginas || !preg_match('/violenc|feminicid|homicid|suicid|sexual|intrafamiliar|maltrato|lesion|pareja|delito|abuso|bolet|p[aá]gina/iu', $tema . ' ' . $pregunta)) {
        return [];
    }
    $peso = static fn (array $p) => str_contains($p['archivo'], 'RESUMEN') ? 1.0 : ((int) $p['anio'] >= 2026 ? 1.15 : 0.55);

    // «…la página 48»: esa página del boletín completo más reciente.
    $out = [];
    if (preg_match('/p[aá]gina\s+(\d{1,3})\b/iu', $pregunta, $m)) {
        foreach ($paginas as $p) {
            if ((int) $p['pagina'] === (int) $m[1] && str_ends_with($p['archivo'], '/BOLETIN_VIOLENCIAS_2026.pdf')) {
                $out[] = ['frag' => asis_fragmento_pagina($p), 'score' => 90.0];
            }
        }
    }

    static $indice = null;
    if ($indice === null) {
        $indice = ['n' => count($paginas), 'avgdl' => 1.0, 'dl' => [], 'postings' => [], 'fragmentos' => []];
        foreach ($paginas as $i => $p) {
            $t = asis_terminos($p['texto']);
            $indice['dl'][$i] = count($t);
            foreach (array_count_values($t) as $term => $tf) {
                $indice['postings'][$term][] = [$i, $tf];
            }
            $indice['fragmentos'][$i] = asis_fragmento_pagina($p, $peso($p));
        }
        $indice['avgdl'] = array_sum($indice['dl']) / max(1, count($indice['dl']));
    }
    $claves = implode(' ', asis_terminos_tema($tema));
    foreach ($claves !== '' ? asis_buscar($indice, $claves, ['max' => $max, 'max_chars' => 9000]) : [] as $r) {
        if (count($out) >= $max) {
            break;
        }
        if (!$out || $r['frag']['id'] !== $out[0]['frag']['id']) {
            $out[] = $r;
        }
    }

    return $out;
}

// ---------------------------------------------------------------- botones para seguir

/** @return list<array{texto:string,pregunta:string,completar?:bool}> */
function asis_seguir(string $pregunta, array $tema, array $resultados, string $respuesta): array
{
    if ($tema['q'] === '' || str_starts_with(ltrim($respuesta, " *_"), 'No tengo')) {
        return [];
    }
    $tipos = array_map(static fn ($r) => $r['frag']['tipo'] ?? '', array_slice($resultados, 0, 5));
    $pagina = null;
    foreach ($resultados as $r) {
        if (($r['frag']['tipo'] ?? '') === 'boletin_pagina') {
            $pagina = (int) substr((string) strrchr((string) $r['frag']['id'], '#'), 1);
            break;
        }
    }
    $b = [];
    if (in_array('tablero', $tipos, true)) {
        if ($tema['muni'] === null) {
            $b[] = ['texto' => 'Ver un municipio', 'pregunta' => '¿Y en ', 'completar' => true];
        } else {
            $b[] = ['texto' => 'Todo Boyacá', 'pregunta' => '¿Y en todo Boyacá?'];
        }
        if (!preg_match('/\baño/iu', $pregunta)) {
            $b[] = ['texto' => 'Por año', 'pregunta' => '¿Cómo ha cambiado por año?'];
        }
    }
    if ($pagina !== null) {
        $b[] = preg_match('/p[aá]gina|bolet/iu', $pregunta)
            ? ['texto' => 'Explícame esa página', 'pregunta' => 'Explícame la página ' . $pagina . ' del boletín y cómo se lee su gráfica']
            : ['texto' => '¿Dónde está en el boletín?', 'pregunta' => '¿En qué página del boletín está?'];
    }

    return array_slice($b, 0, 3);
}
