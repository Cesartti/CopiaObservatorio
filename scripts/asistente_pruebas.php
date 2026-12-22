<?php

/**
 * Pruebas del asistente del portal, sin llamar a la API real.
 *
 *   php scripts/asistente_pruebas.php busqueda   10+ preguntas reales contra el índice
 *   php scripts/asistente_pruebas.php simulado   flujo completo con el SDK y respuestas falsas
 *   php scripts/asistente_pruebas.php            las dos
 *
 * «simulado» usa el SDK oficial con un transporte HTTP falso (Guzzle MockHandler):
 * se ejercita el armado de la petición, el análisis de la respuesta, el manejo de
 * stop_reason (end_turn, max_tokens, refusal), los errores tipados (401, 429, 529)
 * y el registro en asistente_consultas, sin gastar un peso.
 */

declare(strict_types=1);

$web = dirname(__DIR__) . '/website';
require_once $web . '/lib/asistente_ia.php';

$que = $argv[1] ?? 'todo';
$fallos = 0;

// --------------------------------------------------------------------- búsqueda
if ($que === 'todo' || $que === 'busqueda') {
    $cfg = asis_config();
    $indice = asis_indice($cfg['indice']);
    if (!$indice) {
        fwrite(STDERR, "No hay índice: php scripts/asistente_indice.php\n");
        exit(1);
    }
    // [pregunta, observatorio de la página, id (o prefijo) que debe salir en los 3 primeros]
    $casos = [
        ['¿cuántos prestadores turísticos tiene Boyacá?', '', 'md:docs/indicadores/turismo/7001'],
        ['¿cómo está Boyacá en internet frente al país?', '', 'md:docs/indicadores/ctei/'],
        ['¿qué fuente tiene el indicador de pobreza monetaria?', '', 'ind:'],
        ['¿cuántos focos de calor hubo en 2024?', '', 'focos:2024'],
        ['¿qué es el índice de brecha digital?', '', 'md:docs/indicadores/ctei/4100'],
        ['¿cuántos feminicidios hubo en Boyacá?', '', 'td:'],
        ['¿cuántas alcaldesas y concejalas hay en Boyacá?', 'genero', 'td:genero/participacion-liderazgo'],
        ['¿cuál es el puntaje de las pruebas Saber 11 en Tunja?', '', 'im:im-2212'],
        ['¿cuántos títulos mineros hay en Boyacá?', '', 'etl:anm-titulos'],
        ['¿qué áreas protegidas hay en Boyacá?', 'ambiente', 'etl:'],
        ['¿cuántos pozos de petróleo hay en Puerto Boyacá?', '', 'etl:anh-pozos'],
        ['¿qué boletines ha publicado el observatorio de violencia?', '', 'bol:'],
        ['¿cuál es la calidad del agua (IRCA) en los municipios?', 'ambiente', ''],
    ];
    echo "== Búsqueda (" . $indice['n'] . " fragmentos) ==\n";
    foreach ($casos as [$preg, $obs, $esperado]) {
        $t0 = microtime(true);
        $res = asis_buscar($indice, $preg, ['observatorio' => $obs, 'max' => 8, 'max_chars' => 24000]);
        $ms = (microtime(true) - $t0) * 1000;
        $top = array_slice($res, 0, 3);
        $ok = $esperado === '' || (bool) array_filter($top, fn ($r) => str_starts_with($r['frag']['id'], $esperado));
        if (!$ok) {
            $fallos++;
        }
        printf("\n%s %s%s  (%.1f ms, %d fragmentos)\n", $ok ? '[OK]  ' : '[FALLA]', $preg, $obs ? " [obs=$obs]" : '', $ms, count($res));
        foreach (array_slice($res, 0, 5) as $i => $r) {
            printf("   %d. %-6s %-58s %s\n", $i + 1, $r['score'], mb_strimwidth($r['frag']['id'], 0, 58, '…'), mb_strimwidth($r['frag']['titulo'], 0, 60, '…'));
        }
    }
}

// --------------------------------------------------------------------- conversación (sin IA)
if ($que === 'todo' || $que === 'conversacion' || $que === 'simulado') {
    require_once $web . '/lib/asistente_conversacion.php';
    echo "\n== Conversación: municipio, tema, páginas y pocos casos ==\n";
    $ver = static function (string $que_, bool $ok) use (&$fallos) {
        $fallos += $ok ? 0 : 1;
        echo ($ok ? '[OK]    ' : '[FALLA] ') . $que_ . "\n";
    };
    $ver('reconoce «¿Y en Tunja?»', asis_municipio('¿Y en Tunja?') === 'Tunja');
    $ver('«en Boyacá» es el departamento, no el municipio', asis_municipio('feminicidios en Boyacá') === null);
    $ver('«sector de pesca» no es el municipio Pesca', asis_municipio('¿Cómo va el sector de pesca?') === null);
    $t1 = asis_tema('¿Cuántos feminicidios hay en Boyacá?', [], null);
    $t2 = asis_tema('¿Y en Tunja?', [], $t1);
    $t3 = asis_tema('¿En qué página del boletín está?', [], $t2);
    $ver('el seguimiento conserva el tema y el municipio', $t3['q'] === $t1['q'] && $t3['muni'] === 'Tunja' && $t3['sigue']);
    $ver('un tema nuevo reemplaza el anterior', asis_tema('¿Cuál es la pobreza monetaria?', [], $t2) === ['q' => '¿Cuál es la pobreza monetaria?', 'muni' => null, 'sigue' => false]);
    $ver('sin estado del navegador se usa el historial', asis_tema('¿Y en Paipa?', [['rol' => 'usuario', 'texto' => '¿Cuántos feminicidios hay en Boyacá?']], null)['q'] === $t1['q']);
    $pag = array_map(static fn ($r) => $r['frag']['enlace'], asis_paginas_boletin($t1['q'], '¿En qué página está?'));
    $ver('feminicidios sale en las páginas 47 y 48 del boletín', (bool) preg_grep('/VIOLENCIAS_2026\.pdf#page=47$/', $pag) && (bool) preg_grep('/VIOLENCIAS_2026\.pdf#page=48$/', $pag));
    $ver('la pobreza no trae páginas de boletines de violencia', asis_paginas_boletin('¿Cuál es la pobreza monetaria?', '¿Cuál es la pobreza monetaria?') === []);
    $pdo = asis_pdo();
    $c = $pdo ? cv_cifras_pagina($pdo, 'social', 'muertes-violentas', 'feminicidios', 7, 'Ventaquemada') : null;
    if ($c) {
        $ver('con menos de 5 casos no se describe a la víctima', !preg_match('/relaci[oó]n|lugar|ciclo|edad|compa[nñ]ero|residencia|arma|modalidad/iu', $c['texto']) && str_contains($c['texto'], 'menos de 5'));
        $s_ = cv_cifras_pagina($pdo, 'social', 'muertes-violentas', 'feminicidios', 7, 'Sogamoso');
        $ver('si una fuente tiene menos de 5, no se describe con la otra', $s_ && !preg_match('/relaci[oó]n|lugar|ciclo|edad|arma|modalidad/iu', $s_['texto']));
    } else {
        echo "(sin tablero de feminicidios en la base: no se prueba la regla de pocos casos)\n";
    }

    require_once $web . '/lib/tableros.php';
    require_once $web . '/lib/asistente_ia.php';
    $idx = asis_indice($web . '/data/conocimiento/indice.json');
    $internos = $idx ? array_filter(asis_buscar($idx, 'sincronización de indicadores manuales y ruta de actualización', ['max' => 8]),
        static fn ($r) => str_starts_with($r['frag']['id'], 'md:docs/fuentes/')) : [];
    $ver('los documentos de trabajo del equipo no salen en las respuestas', $idx && !$internos);
    $ver('sin tablero publicado, Seguridad no se responde al público', in_array('seguridad', asis_tableros_ocultos(null), true));
    $f = static fn (string $m, int $a, string $e) => ['Municipio' => $m, 'Año' => $a, 'Edad' => $e, 'Casos' => 1];
    $r = td_reservar_filas(array_merge([$f('Uno', 2026, '30')], array_fill(0, 5, $f('Cinco', 2026, '40'))));
    $ver('la descarga reserva la edad donde hay menos de 5 casos', $r[0]['Edad'] === 'Reservado' && $r[1]['Edad'] === '40' && $r[0]['Municipio'] === 'Uno');
    $m2 = td_reservar_filas([['Municipio del hecho' => 'Uno', 'Año' => 2026, 'Razón del suicidio' => 'x', 'Estado civil' => 'y']]);
    $ver('también con «Municipio del hecho», razón y estado civil', $m2[0]['Razón del suicidio'] === 'Reservado' && $m2[0]['Estado civil'] === 'Reservado');
    $o = td_reordenar(['n' => 3, 'cols' => ['Año' => ['t' => 'anio', 'v' => [2026, 2024, 2025]], 'Sexo' => ['t' => 'texto', 'k' => ['M', 'H'], 'v' => [0, 1, 0]]]]);
    $ver('las filas de orientación sexual no conservan el orden original', $o['cols']['Año']['v'] === [2024, 2025, 2026] && $o['cols']['Sexo']['v'] === [1, 0, 0]);
}

// --------------------------------------------------------------------- flujo simulado con el SDK
if ($que === 'todo' || $que === 'simulado') {
    echo "\n== Flujo simulado (SDK oficial + transporte falso) ==\n";
    if (!asis_sdk_disponible()) {
        fwrite(STDERR, "Falta el SDK en website/lib/vendor (ver docs/asistente-ia.md).\n");
        exit(1);
    }
    $mensaje = static fn (array $content, string $stop, int $in = 2400, int $out = 180, int $cw = 900, int $cr = 0) => new GuzzleHttp\Psr7\Response(200, ['Content-Type' => 'application/json'], json_encode([
        'id' => 'msg_simulado', 'type' => 'message', 'role' => 'assistant', 'model' => 'claude-haiku-5-5',
        'content' => $content, 'stop_reason' => $stop, 'stop_sequence' => null,
        'stop_details' => $stop === 'refusal' ? ['type' => 'refusal', 'category' => 'general_harms', 'explanation' => null] : null,
        'usage' => ['input_tokens' => $in, 'output_tokens' => $out, 'cache_creation_input_tokens' => $cw, 'cache_read_input_tokens' => $cr],
    ]));
    $error = static fn (int $status, string $tipo) => new GuzzleHttp\Psr7\Response($status, ['Content-Type' => 'application/json'], json_encode([
        'type' => 'error', 'error' => ['type' => $tipo, 'message' => 'simulado'],
    ]));
    $texto = [['type' => 'thinking', 'thinking' => '', 'signature' => 'firma'],
              ['type' => 'text', 'text' => "Boyacá tiene **4.767 prestadores turísticos activos**, el 3,7 % del país [1].\n\n- 35,7 por 10.000 habitantes frente a 24,1 en Colombia [1].\n\nFuente: RNT, MinCIT, corte de octubre de 2026."]];
    $casos = [
        ['respuesta normal', [$mensaje($texto, 'end_turn')], ['pregunta' => '¿cuántos prestadores turísticos tiene Boyacá?'], 'ok'],
        ['caché leída', [$mensaje($texto, 'end_turn', 1500, 150, 0, 900)], ['pregunta' => '¿y por habitante?', 'historial' => [['rol' => 'usuario', 'texto' => '¿cuántos prestadores turísticos tiene Boyacá?'], ['rol' => 'asistente', 'texto' => 'Boyacá tiene 4.767 prestadores.']]], 'ok'],
        ['recortada (max_tokens)', [$mensaje([['type' => 'text', 'text' => 'Boyacá tiene 4.767 prest']], 'max_tokens', 2400, 2048)], ['pregunta' => 'prestadores turísticos'], 'recortada'],
        ['max_tokens sin texto', [$mensaje([['type' => 'thinking', 'thinking' => '', 'signature' => 'x']], 'max_tokens', 2400, 2048)], ['pregunta' => 'prestadores turísticos'], 'error'],
        ['rechazo (refusal)', [$mensaje([], 'refusal', 2400, 5)], ['pregunta' => 'prestadores turísticos'], 'rechazo'],
        ['clave inválida (401)', [$error(401, 'authentication_error')], ['pregunta' => 'prestadores turísticos'], 'error'],
        ['límite de la API (429)', [$error(429, 'rate_limit_error'), $error(429, 'rate_limit_error')], ['pregunta' => 'prestadores turísticos'], 'error'],
        ['API saturada (529)', [$error(529, 'overloaded_error'), $error(529, 'overloaded_error')], ['pregunta' => 'prestadores turísticos'], 'error'],
        ['gráfica', [$mensaje([['type' => 'text', 'text' => 'La gráfica muestra que Boyacá pasó de 0,45 en 2020 a 0,38 en 2025 [Gráfica]; el país, de 0,41 a 0,35.']], 'end_turn')],
            ['pregunta' => '¿Qué dice esta gráfica?', 'observatorio' => 'cti', 'grafica' => [
                'titulo' => 'Índice de brecha digital', 'nota' => 'Menor es mejor. Fuente: MinTIC.', 'columnas' => ['Año', 'Boyacá', 'Nacional'],
                'filas' => [[2020, 0.45, 0.41], [2021, 0.43, 0.40], [2022, 0.41, 0.38], [2023, 0.40, 0.37], [2024, 0.39, 0.36], [2025, 0.38, 0.35]],
                'filtros' => ['Componente' => ['Índice total']]]], 'ok'],
        ['datos personales enmascarados', [$mensaje($texto, 'end_turn')], ['pregunta' => 'soy juan@correo.com cédula 1049612345, ¿cuántos prestadores turísticos hay?'], 'ok'],
    ];
    $cfgBase = ['anthropic_api_key' => 'sk-ant-simulada-no-real', 'limite_por_ip_hora' => 1000, 'incluir_observatorios_internos' => true];
    $pdoPrueba = cms_pdo();
    $idAntes = $pdoPrueba ? (int) $pdoPrueba->query('SELECT COALESCE(MAX(id), 0) FROM asistente_consultas')->fetchColumn() : 0;
    foreach ($casos as [$nombre, $respuestas, $entrada, $estadoEsperado]) {
        $peticiones = [];
        $mock = new GuzzleHttp\Handler\MockHandler($respuestas);
        $pila = GuzzleHttp\HandlerStack::create($mock);
        $pila->push(GuzzleHttp\Middleware::history($peticiones));
        $r = asis_responder($entrada, [
            'cfg' => $cfgBase,
            'transporte' => new GuzzleHttp\Client(['handler' => $pila]),
            'ip' => '203.0.113.7',
            'modo_registro' => 'simulado',
        ]);
        $ok = ($r['_estado'] ?? '') === $estadoEsperado;
        if (!$ok) {
            $fallos++;
        }
        printf("\n%s %-30s estado=%s modo=%s tokens=%d costo=US$%s fuentes=%d\n", $ok ? '[OK]  ' : '[FALLA]', $nombre,
            $r['_estado'] ?? '?', $r['modo'], $r['uso']['tokens'] ?? 0, $r['uso']['costo_estimado'] ?? '0', count($r['fuentes']));
        echo '   → ', mb_strimwidth(str_replace("\n", ' ', $r['respuesta']), 0, 150, '…'), "\n";
        if ($peticiones) {
            $cuerpo = json_decode((string) $peticiones[0]['request']->getBody(), true);
            printf("   petición: model=%s max_tokens=%d effort=%s thinking=%s system_cache=%s mensajes=%d último_rol=%s\n",
                $cuerpo['model'], $cuerpo['max_tokens'], $cuerpo['output_config']['effort'] ?? '-',
                isset($cuerpo['thinking']) ? json_encode($cuerpo['thinking']) : '(omitido=adaptativo)',
                isset($cuerpo['system'][0]['cache_control']) ? 'sí' : 'no', count($cuerpo['messages']), end($cuerpo['messages'])['role']);
            $u = end($cuerpo['messages'])['content'];
            $u = is_array($u) ? json_encode($u, JSON_UNESCAPED_UNICODE) : $u;
            if (str_contains($u, 'juan@correo.com') || str_contains($u, '1049612345')) {
                echo "   [FALLA] el dato personal llegó a la API\n";
                $fallos++;
            }
            $sys = json_encode($cuerpo['system'], JSON_UNESCAPED_UNICODE);
            if (str_contains($sys, 'sk-ant') || str_contains($u, 'sk-ant')) {
                echo "   [FALLA] la clave aparece en el cuerpo\n";
                $fallos++;
            }
        }
    }
    // Gemini: misma lógica con un transporte falso.
    echo "\n== Proveedor Gemini (transporte falso) ==\n";
    $gCfg = ['anthropic_api_key' => '', 'gemini_api_key' => 'clave-gemini-simulada', 'proveedor' => '', 'reintentos' => 0] + $cfgBase;
    $gOk = static fn (string $fin, string $txt) => [200, json_encode([
        'candidates' => [['content' => ['parts' => [['text' => 'razonando', 'thought' => true], ['text' => $txt]]], 'finishReason' => $fin]],
        'usageMetadata' => ['promptTokenCount' => 2000, 'candidatesTokenCount' => 120, 'thoughtsTokenCount' => 30],
    ]), ''];
    foreach ([
        ['respuesta normal', $gOk('STOP', 'Boyacá tiene 4.767 prestadores [1].'), 'ok', 'ia'],
        ['recortada', $gOk('MAX_TOKENS', 'Boyacá tiene'), 'recortada', 'ia'],
        ['bloqueada por seguridad', $gOk('SAFETY', ''), 'rechazo', 'ia'],
        ['clave inválida', [400, '{"error":{"message":"API key not valid.","status":"INVALID_ARGUMENT"}}', ''], 'error', 'sin_ia'],
        ['límite gratuito (429)', [429, '{"error":{"status":"RESOURCE_EXHAUSTED"}}', ''], 'error', 'sin_ia'],
        ['sin conexión', [0, '', 'sin_conexion'], 'error', 'sin_ia'],
    ] as [$nombre, $respuesta, $estadoEsperado, $modoEsperado]) {
        $visto = null;
        $r = asis_responder(['pregunta' => 'soy juan@correo.com, ¿cuántos prestadores turísticos hay?'], [
            'cfg' => $gCfg, 'ip' => '203.0.113.7', 'modo_registro' => 'simulado',
            'transporte' => static function (string $url, array $cab, string $cuerpo) use ($respuesta, &$visto) {
                $visto = [$url, $cuerpo];

                return $respuesta;
            },
        ]);
        $ok = $r['_estado'] === $estadoEsperado && $r['modo'] === $modoEsperado && $visto !== null
            && str_contains($visto[0], 'gemini-3.5-flash-lite:generateContent')
            && !str_contains($visto[0] . $visto[1], 'clave-gemini-simulada') && !str_contains($visto[1], 'juan@correo.com')
            && !str_contains($r['respuesta'], 'razonando');
        $fallos += $ok ? 0 : 1;
        printf("%s %-28s estado=%s modo=%s tokens=%d costo=US$%s\n", $ok ? '[OK]  ' : '[FALLA]', $nombre,
            $r['_estado'], $r['modo'], $r['uso']['tokens'], $r['uso']['costo_estimado']);
    }

    // Topes y gráficas grandes (sin transporte: no debe intentar llamar a la API).
    $topes = [
        ['tope por persona y hora', ['limite_por_ip_hora' => 0], 'limite', null],
        ['presupuesto agotado', ['presupuesto_mensual_usd' => 0], 'ok', 'presupuesto_mensual'],
        ['tope diario agotado', ['limite_diario_consultas' => 0], 'ok', 'limite_diario'],
    ];
    foreach ($topes as [$nombre, $ajuste, $estadoEsperado, $avisoEsperado]) {
        $r = asis_responder(['pregunta' => 'prestadores turísticos'], ['cfg' => $ajuste + $cfgBase, 'ip' => '203.0.113.7', 'modo_registro' => 'simulado']);
        $ok = ($r['_estado'] ?? '') === $estadoEsperado && ($avisoEsperado === null || ($r['aviso'] ?? '') === $avisoEsperado) && $r['modo'] === 'sin_ia';
        $fallos += $ok ? 0 : 1;
        printf("\n%s %-30s estado=%s http=%d modo=%s aviso=%s\n", $ok ? '[OK]  ' : '[FALLA]', $nombre, $r['_estado'], $r['_http'], $r['modo'], $r['aviso'] ?? '-');
    }
    $filas = [];
    for ($i = 1; $i <= 350; $i++) {
        $filas[] = ['Municipio ' . $i, $i * 2];
    }
    $g = asis_grafica(['titulo' => 'Prueba grande', 'columnas' => ['Municipio', 'Valor'], 'filas' => $filas]);
    $txt = asis_grafica_texto($g);
    $ok = count($g['filas']) === 200 && $g['filas_totales'] === 350 && str_contains($txt, 'tiene 350 filas');
    $fallos += $ok ? 0 : 1;
    printf("\n%s gráfica de 350 filas → %d enviadas, %d declaradas\n", $ok ? '[OK]  ' : '[FALLA]', count($g['filas']), $g['filas_totales']);

    // El texto de la pregunta no debe quedar en la base.
    $pdo = cms_pdo();
    if ($pdo) {
        $n = (int) $pdo->query("SELECT COUNT(*) FROM asistente_consultas WHERE modo = 'simulado'")->fetchColumn();
        echo "\nFilas simuladas registradas en asistente_consultas: $n (sin texto de pregunta; columnas: ",
            implode(', ', array_column($pdo->query('SHOW COLUMNS FROM asistente_consultas')->fetchAll(PDO::FETCH_ASSOC), 'Field')), ")\n";
        // Las filas de esta prueba se borran para no ensuciar el resumen del CMS.
        $st = $pdo->prepare("DELETE FROM asistente_consultas WHERE id > ? AND ip_hash = ?");
        $st->execute([$idAntes, asis_ip_hash('203.0.113.7', asis_config($cfgBase))]);
        echo 'Filas de prueba borradas: ', $st->rowCount(), "\n";
    }
}

echo $fallos ? "\n$fallos prueba(s) fallaron.\n" : "\nTodas las pruebas pasaron.\n";
exit($fallos ? 1 : 0);
