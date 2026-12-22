<?php

/**
 * Genera el índice de conocimiento del asistente del portal:
 *   website/data/conocimiento/indice.json
 *
 * Uso (desde la raíz del repositorio, con la base de datos disponible):
 *   php scripts/asistente_indice.php            genera el índice
 *   php scripts/asistente_indice.php --resumen  además lista cuántos fragmentos salen de cada fuente
 *
 * Fuentes (cada fragmento guarda título, observatorio, fuente, fecha de corte y enlace al portal):
 *   1. Fichas MD de docs/indicadores/** y docs/fuentes/*.md (se omiten las secciones operativas:
 *      consultas SQL y pasos internos de actualización).
 *   2. website/data/conocimiento/indicadores_manuales.jsonl
 *   3. Tarjetas del motor ETL: etl_conocimiento() (ANH, ANM, RUNAP, páramos, SGC).
 *   4. Hoja de vida de los indicadores (tabla indicators).
 *   5. Catálogo de tableros nativos (td_tableros, td_categorias, td_paginas).
 *   6. Boletines publicados (cms_bulletins).
 *   7. Focos de calor por año (NASA FIRMS, tablas fen_focos_*), con la comparación nacional.
 *   8. Descripción de cada observatorio (config/observatories.php).
 *
 * El índice es un dato generado (como las semillas de los tableros): se versiona.
 * Ver docs/asistente-ia.md.
 */

declare(strict_types=1);

$raiz = dirname(__DIR__);
$web = $raiz . '/website';
require_once $web . '/config/database.php';
require_once $web . '/lib/asistente_busqueda.php';
require_once $web . '/lib/etl.php';
require_once $web . '/lib/indicator_files.php';
@include_once $web . '/lib/focos_historico.php';

$resumen = in_array('--resumen', $argv, true);
$pdo = cms_pdo();
if (!$pdo) {
    fwrite(STDERR, "Aviso: sin base de datos; el índice saldrá solo con los archivos.\n");
}

const PORTAL = 'https://observatorios.boyaca.gov.co/';
$frags = [];
$conteo = [];

/** Agrega un fragmento (recorta texto y normaliza espacios). */
$agregar = static function (array $f) use (&$frags, &$conteo): void {
    $f['texto'] = trim(preg_replace('/[ \t]+/u', ' ', preg_replace("/\n{3,}/", "\n\n", (string) $f['texto'])));
    if (mb_strlen($f['texto']) < 30) {
        return;
    }
    $f += ['obs' => '', 'fuente' => '', 'corte' => '', 'enlace' => '', 'tipo' => 'otro', 'peso' => 1.0];
    $f['titulo'] = trim((string) $f['titulo']);
    $f['fuente'] = trim(str_replace('`', '', (string) $f['fuente']));
    $f['enlace'] = asis_enlace_portal((string) $f['enlace']);
    $frags[] = $f;
    $conteo[$f['tipo']] = ($conteo[$f['tipo']] ?? 0) + 1;
};

/** Enlace del portal como ruta relativa (sirve igual en local, pruebas y producción). */
function asis_enlace_portal(string $u): string
{
    $u = trim($u);
    if ($u === '') {
        return '';
    }
    foreach ([PORTAL, 'http://observatorios.boyaca.gov.co/', 'http://localhost/Observatorio2026/website/'] as $pre) {
        if (str_starts_with($u, $pre)) {
            return substr($u, strlen($pre));
        }
    }

    return $u;
}

/** Corta un texto largo en trozos de ~$max caracteres por párrafos. @return list<string> */
function asis_trocear(string $texto, int $max = 1400): array
{
    $texto = trim($texto);
    if (mb_strlen($texto) <= $max) {
        return [$texto];
    }
    $out = [];
    $actual = '';
    foreach (preg_split("/\n\s*\n/", $texto) as $p) {
        $p = trim($p);
        if ($p === '') {
            continue;
        }
        while (mb_strlen($p) > $max) { // párrafo enorme: por oraciones
            $corte = mb_strrpos(mb_substr($p, 0, $max), '. ');
            $corte = $corte !== false && $corte > $max / 3 ? $corte + 1 : $max;
            $out[] = trim(($actual !== '' ? $actual . "\n\n" : '') . mb_substr($p, 0, $corte));
            $actual = '';
            $p = trim(mb_substr($p, $corte));
        }
        if ($actual !== '' && mb_strlen($actual) + mb_strlen($p) > $max) {
            $out[] = $actual;
            $actual = '';
        }
        $actual = $actual === '' ? $p : $actual . "\n\n" . $p;
    }
    if ($actual !== '') {
        $out[] = $actual;
    }

    return $out;
}

/** Markdown → texto plano legible para el modelo. */
function asis_md_a_texto(string $md): string
{
    $md = preg_replace('/```.*?```/s', '', $md);                          // bloques de código (SQL)
    $md = preg_replace('/\s*\[(?:abrir en local)[^\]]*\]\([^)]*\)/iu', '', $md); // enlaces al equipo local
    $md = preg_replace('/\[([^\]]+)\]\((?:https?:\/\/localhost[^)]*)\)/', '$1', $md); // enlaces locales
    $md = preg_replace('/\[(https?:\/\/[^\]]+)\]\(\1\)/', '$1', $md);     // [url](url) → url
    $md = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '$1 ($2)', $md);
    $md = preg_replace('/`([^`]+)`/', '$1', $md);
    $md = preg_replace('/\s*\(\s*\)/', '', $md);
    $md = preg_replace('/\*\*([^*]+)\*\*/', '$1', $md);
    $lineas = [];
    foreach (preg_split('/\R/', $md) as $l) {
        if (preg_match('/^\s*\|?\s*-{3,}/', $l)) {
            continue; // separador de tabla
        }
        if (preg_match('/^\s*\|(.+)\|\s*$/', $l, $m)) {
            $celdas = array_map('trim', explode('|', $m[1]));
            if (count($celdas) === 2 && strcasecmp($celdas[0], 'Campo') !== 0) {
                // Filas internas que no le sirven al ciudadano.
                if (preg_match('/^(Hoja de origen|Conjuntos del tablero|Código \(PROPUESTA\))/u', $celdas[0])) {
                    continue;
                }
                $lineas[] = $celdas[0] . ': ' . $celdas[1];
            } elseif (count($celdas) > 2) {
                $lineas[] = implode(' · ', $celdas);
            }
            continue;
        }
        if (trim($l) === '---') {
            continue;
        }
        $lineas[] = $l;
    }

    return trim(preg_replace("/\n{3,}/", "\n\n", implode("\n", $lineas)));
}

// ------------------------------------------------------------------ 1. Fichas MD
$obsCarpeta = ['ctei' => 'cti', 'turismo' => 'turismo', 'ambiental' => 'ambiente', 'social' => 'social', 'api' => 'cti'];
$archivos = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz . '/docs/indicadores', FilesystemIterator::SKIP_DOTS));
foreach ($it as $a) {
    if ($a->getExtension() === 'md') {
        $archivos[] = $a->getPathname();
    }
}
foreach (glob($raiz . '/docs/fuentes/*.md') as $a) {
    $archivos[] = $a;
}
sort($archivos);
$secOmitir = '/^(c[oó]mo se actualiza|c[oó]mo se hizo|conjuntos de datos|consulta exacta|calendario propuesto|fuentes que fallaron|las 10 fuentes)/iu';
foreach ($archivos as $ruta) {
    $rel = str_replace('\\', '/', substr($ruta, strlen($raiz) + 1));
    $md = (string) file_get_contents($ruta);
    $carpeta = basename(dirname($ruta));
    $obs = $obsCarpeta[$carpeta] ?? '';
    $tituloDoc = preg_match('/^#\s+(.+)$/m', $md, $m) ? trim($m[1]) : basename($ruta, '.md');
    $tituloDoc = preg_replace('/\s*—.*$/u', '', $tituloDoc);

    // Enlace: página del tablero si la ficha la nombra; si no, el indicador o el micrositio.
    $enlace = '';
    $tablero = null;
    if (preg_match('/\((?:https?:\/\/localhost\/Observatorio2026\/website\/)?(tablero\.php\?obs=([a-z0-9_-]+)[^)\s]*)\)/', $md, $m)) {
        $enlace = $m[1];
        $tablero = $m[2];
    } elseif (preg_match('/^(\d{4})/', basename($ruta), $m) && is_dir($raiz . '/website/indicador/' . $m[1])) {
        $enlace = 'indicador.php?id=' . $m[1];
    } elseif ($obs !== '' && $obs !== 'turismo') {
        $enlace = 'observatorio.php?slug=' . $obs;
    }
    // Fuente y corte desde la tabla de la ficha.
    $fuente = '';
    foreach (['Entidad', 'Fuente'] as $campo) {
        if (preg_match('/^\|\s*' . $campo . '\s*\|\s*(.+?)\s*\|\s*$/mu', $md, $m)) {
            $v = trim(preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $m[1]));
            $fuente = $fuente === '' ? $v : (str_contains($fuente, $v) ? $fuente : $fuente . ' · ' . $v);
        }
    }
    $corte = '';
    if (preg_match('/(?:Último dato[^.|]*?:\s*|Periodo\s*\|\s*)([^|\n]+)/u', $md, $m)) {
        $corte = preg_replace('/^corte (de |del )?/u', '', trim($m[1], " .|"));
    } elseif (preg_match('/Ficha generada el ([0-9a-z-]+)/u', $md, $m)) {
        $corte = 'ficha del ' . $m[1];
    }

    // Secciones por encabezado (##, ###, ####).
    $partes = preg_split('/^(#{2,4})\s+(.+)$/m', $md, -1, PREG_SPLIT_DELIM_CAPTURE);
    $secciones = [['', $partes[0]]];
    for ($i = 1; $i + 2 < count($partes) + 1; $i += 3) {
        $secciones[] = [trim($partes[$i + 1]), $partes[$i + 2] ?? ''];
    }
    // Las secciones cortas se juntan (hasta ~1.000 caracteres) para que cada
    // fragmento tenga contexto: qué mide, cómo se calcula y la comparación.
    $bloques = [];
    $buf = ['tit' => [], 'txt' => ''];
    foreach ($secciones as [$titSec, $cuerpo]) {
        if ($titSec !== '' && preg_match($secOmitir, $titSec)) {
            continue;
        }
        $texto = asis_md_a_texto(preg_replace('/^#\s+.+$/m', '', $cuerpo));
        if ($texto === '') {
            continue;
        }
        $texto = ($titSec !== '' ? $titSec . ":\n" : '') . $texto;
        if ($buf['txt'] !== '' && mb_strlen($buf['txt']) + mb_strlen($texto) > 1000) {
            $bloques[] = $buf;
            $buf = ['tit' => [], 'txt' => ''];
        }
        if ($titSec !== '') {
            $buf['tit'][] = $titSec;
        }
        $buf['txt'] = $buf['txt'] === '' ? $texto : $buf['txt'] . "\n\n" . $texto;
    }
    if ($buf['txt'] !== '') {
        $bloques[] = $buf;
    }
    $n = 0;
    foreach ($bloques as $b) {
        foreach (asis_trocear($b['txt']) as $trozo) {
            $n++;
            // El título visible es el de la ficha; en documentos largos (rutas, README) se suma la sección.
            $titSec = count($bloques) > 4 && $b['tit'] ? ' · ' . $b['tit'][0] : '';
            $agregar([
                'id' => 'md:' . $rel . '#' . $n,
                'grupo' => 'md:' . $rel,
                'tipo' => 'ficha',
                'titulo' => $tituloDoc . $titSec,
                'obs' => $obs,
                'fuente' => $fuente,
                'corte' => $corte,
                'enlace' => $enlace,
                'tablero' => $tablero,
                'texto' => $tituloDoc . ":\n" . $trozo,
                'peso' => str_starts_with($rel, 'docs/fuentes/') ? 0.65 : 1.0, // rutas internas: pesan menos
            ]);
        }
    }
}

// ------------------------------------------------------------------ 2. Indicadores manuales (JSONL)
$obsNombre = ['social' => 'social', 'ambiental' => 'ambiente', 'ambiente' => 'ambiente', 'economico' => 'economico',
    'económico' => 'economico', 'genero' => 'genero', 'género' => 'genero', 'cti' => 'cti', 'ctei' => 'cti'];
$jsonl = $web . '/data/conocimiento/indicadores_manuales.jsonl';
if (is_readable($jsonl)) {
    foreach (file($jsonl, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
        $r = json_decode($l, true);
        if (!is_array($r) || empty($r['texto'])) {
            continue;
        }
        $obs = $obsNombre[mb_strtolower((string) ($r['observatorio'] ?? ''))] ?? '';
        $agregar([
            'id' => 'im:' . $r['id'],
            'grupo' => 'im:' . ($r['codigo'] ?? $r['id']),
            'tipo' => 'indicador_manual',
            'titulo' => ($r['actividad'] ?? 'Indicador') . ' · ' . ($r['sector'] ?? ''),
            'obs' => $obs,
            'fuente' => (string) ($r['fuente'] ?? ''),
            'corte' => (string) ($r['corte'] ?? ''),
            'enlace' => (string) ($r['url'] ?? ''),
            'texto' => (string) $r['texto'],
            // Las fichas por municipio son muchas: pesan algo menos que las de departamento.
            'peso' => ($r['sector'] ?? '') === 'Por municipio' ? 0.85 : 1.1,
        ]);
    }
}

// ------------------------------------------------------------------ 3. Tarjetas del motor ETL
try {
    foreach (etl_conocimiento() as $r) {
        $obs = ($r['dimension'] ?? '') === 'Ambiental' ? 'ambiente' : 'economico';
        $corte = preg_match('/corte ([^)]+?)\)/u', (string) $r['texto'], $m) ? $m[1] : (string) ($r['anio'] ?? '');
        $porMunicipio = str_contains((string) ($r['sector'] ?? ''), 'municipio');
        $agregar([
            'id' => 'etl:' . $r['id'],
            'grupo' => 'etl:' . ($r['actividad'] ?? '') . ($porMunicipio ? ':mun' : ''),
            'tipo' => 'etl',
            'titulo' => ($r['actividad'] ?? '') . ' · ' . ($r['sector'] ?? ''),
            'obs' => $obs,
            'fuente' => (string) ($r['fuente'] ?? ''),
            'corte' => $corte,
            'enlace' => (string) ($r['url'] ?? ''),
            'texto' => (string) $r['texto'],
            'peso' => $porMunicipio ? 0.85 : 1.0,
        ]);
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Aviso: etl_conocimiento() falló: ' . $e->getMessage() . "\n");
}

// ------------------------------------------------------------------ 4. Hoja de vida (indicators)
$obsIds = inf_observatories();
if ($pdo) {
    $st = $pdo->query('SELECT * FROM indicators ORDER BY id');
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $id = (int) $r['id'];
        // Observatorios internos sin lanzar: sus fichas no entran al índice público.
        if (!isset($obsIds[(int) $r['observatory_id']])) {
            continue;
        }
        $obs = $obsIds[(int) $r['observatory_id']]['slug'] ?? '';
        $obsTxt = $obsIds[(int) $r['observatory_id']]['name'] ?? '';
        $campos = [
            'Categoría' => trim(($r['category_1'] ?? '') . (($r['category_2'] ?? '') ? ' / ' . $r['category_2'] : '')),
            'Qué mide' => $r['definition'] ?: $r['description'],
            'Objetivo' => $r['objective'],
            'Fórmula' => $r['calculation_formula'] ?: $r['formula_text'],
            'Unidad' => $r['unit'],
            'Fuente' => $r['source'],
            'Entidad responsable' => $r['responsible_entity'],
            'Periodicidad' => $r['periodicity'],
            'Cobertura geográfica' => $r['geographic_coverage'],
            'Desagregación' => trim(($r['thematic_breakdown'] ?? '') . ' ' . ($r['geographic_breakdown'] ?? '')),
            'Periodo con datos' => $r['baseline_date'],
            'Observaciones' => $r['observations'],
        ];
        $lineas = [];
        foreach ($campos as $k => $v) {
            $v = trim((string) $v);
            if ($v !== '' && $v !== '-') {
                $lineas[] = $k . ': ' . $v;
            }
        }
        $agregar([
            'id' => 'ind:' . $id,
            'grupo' => 'ind:' . $id,
            'tipo' => 'hoja_vida',
            'titulo' => 'Hoja de vida · ' . $r['title'],
            'obs' => $obs,
            'fuente' => trim((string) ($r['source'] ?? '')),
            'corte' => trim((string) ($r['baseline_date'] ?? '')),
            'enlace' => is_dir($web . '/indicador/' . $id) ? 'indicador.php?id=' . $id : ($obs ? 'observatorio.php?slug=' . $obs : ''),
            'texto' => 'Hoja de vida del indicador «' . $r['title'] . '» (código ' . $id . ', ' . $obsTxt . ").\n" . implode("\n", $lineas),
            'peso' => 0.95,
        ]);
    }
}

// ------------------------------------------------------------------ 5. Tableros nativos
$observatorios = require $web . '/config/observatories.php';
$internos = require $web . '/config/observatorios_internos.php';
$nombreObs = static fn (string $s) => $observatorios[$s]['name'] ?? $internos[$s]['name'] ?? $s;
if ($pdo) {
    $sql = 'SELECT t.observatorio, t.titulo AS tablero, c.nombre AS categoria, c.slug AS cat, c.descripcion AS cat_desc,
                   p.titulo, p.slug, p.descripcion, p.nota_fuente, p.definicion, p.actualizado
              FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id
             WHERE p.activo = 1 AND c.activo = 1 ORDER BY t.observatorio, c.orden, p.orden';
    try {
        foreach ($pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $def = json_decode((string) $r['definicion'], true) ?: [];
            $visuales = [];
            foreach ($def['visuales'] ?? [] as $v) {
                if (!empty($v['titulo']) && ($v['tipo'] ?? '') !== 'texto') {
                    $visuales[] = $v['titulo'];
                }
            }
            $obs = (string) $r['observatorio'];
            $texto = 'Página del tablero de datos «' . $r['titulo'] . '» (' . $r['tablero'] . ' › ' . $r['categoria'] . ').';
            if ($r['descripcion']) {
                $texto .= "\n" . $r['descripcion'];
            }
            if ($visuales) {
                $texto .= "\nGráficas de la página: " . implode('; ', array_slice(array_unique($visuales), 0, 14)) . '.';
            }
            if ($r['nota_fuente']) {
                $texto .= "\nNota de fuente: " . $r['nota_fuente'];
            }
            $texto .= "\nEn el tablero se puede filtrar, ver los datos en tabla, descargarlos en CSV y preguntarle a la IA por cada gráfica.";
            $agregar([
                'id' => 'td:' . $obs . '/' . $r['cat'] . '/' . $r['slug'],
                'grupo' => 'td:' . $obs . '/' . $r['cat'],
                'tipo' => 'tablero',
                'titulo' => 'Tablero ' . $nombreObs($obs) . ' · ' . $r['titulo'],
                'obs' => $obs,
                'fuente' => (string) ($r['nota_fuente'] ?? ''),
                'corte' => $r['actualizado'] ? substr((string) $r['actualizado'], 0, 10) : '',
                'enlace' => 'tablero.php?obs=' . rawurlencode($obs) . '&cat=' . rawurlencode($r['cat']) . '&pag=' . rawurlencode($r['slug']),
                'tablero' => $obs,
                'texto' => $texto,
                'peso' => 0.9,
            ]);
        }
    } catch (Throwable $e) {
        fwrite(STDERR, 'Aviso: sin tableros nativos: ' . $e->getMessage() . "\n");
    }
}

// ------------------------------------------------------------------ 6. Boletines
if ($pdo) {
    try {
        $st = $pdo->query('SELECT id, observatory_id, category, title, description, pdf_url, published_at FROM cms_bulletins WHERE is_active = 1 ORDER BY published_at DESC, id DESC');
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $obs = $r['observatory_id'] !== null ? ($obsIds[(int) $r['observatory_id']]['slug'] ?? '') : '';
            $de = $obs !== '' ? $nombreObs($obs) : 'Red de Observatorios (general)';
            $agregar([
                'id' => 'bol:' . $r['id'],
                'grupo' => 'bol',
                'tipo' => 'boletin',
                'titulo' => 'Boletín · ' . $r['title'],
                'obs' => $obs,
                'fuente' => $de,
                'corte' => (string) ($r['published_at'] ?? ''),
                'enlace' => (string) $r['pdf_url'],
                'texto' => 'Boletín «' . $r['title'] . '» publicado por ' . $de
                    . ($r['published_at'] ? ' el ' . $r['published_at'] : '') . '. '
                    . trim((string) $r['description']) . ' Todos los boletines están en la página Boletines del portal (boletines.php).',
                'peso' => 0.9,
            ]);
        }
    } catch (Throwable $e) {
        fwrite(STDERR, 'Aviso: sin boletines: ' . $e->getMessage() . "\n");
    }
}

// ------------------------------------------------------------------ 7. Focos de calor por año
if ($pdo && function_exists('fh_cobertura') && fh_tablas_listas($pdo)) {
    $cob = fh_cobertura($pdo);
    $fuenteF = 'NASA FIRMS, satélite VIIRS NOAA-20 (detecciones sin fuentes fijas como industrias y hornos)';
    $hasta = (string) ($cob['hasta'] ?? '');
    $stMun = $pdo->prepare('SELECT municipio, COUNT(*) n FROM fen_focos_historico
                             WHERE en_boyaca = 1 AND fuente_fija = 0 AND satelite = ? AND fecha BETWEEN ? AND ? AND municipio IS NOT NULL
                             GROUP BY municipio ORDER BY n DESC LIMIT 6');
    $fmt = static fn ($x) => number_format((float) $x, 0, ',', '.');
    $serie = [];
    foreach ($cob['anios'] ?? [] as $anio => $n) {
        $desde = $anio . '-01-01';
        $fin = min($anio . '-12-31', $hasta ?: $anio . '-12-31');
        $parcial = $fin < $anio . '-12-31';
        $texto = 'Focos de calor en Boyacá en ' . $anio . ($parcial ? ' (año en curso, hasta el ' . $fin . ')' : '') . ': '
            . $fmt($n) . ' focos detectados por satélite (' . $fuenteF . ').';
        $stMun->execute([FH_SATELITE, $desde, $fin]);
        $mun = array_map(fn ($r) => $r['municipio'] . ' (' . $fmt($r['n']) . ')', $stMun->fetchAll(PDO::FETCH_ASSOC));
        if ($mun) {
            $texto .= ' Municipios con más focos: ' . implode(', ', $mun) . '.';
        }
        try {
            $c = fh_comparacion($pdo, $desde, $fin);
        } catch (Throwable $e) {
            $c = null;
        }
        if ($c) {
            $texto .= ' Comparación con Colombia: el país tuvo ' . $fmt($c['colombia']['focos']) . ' focos; Boyacá aportó el '
                . number_format((float) $c['participacion_pct'], 2, ',', '.') . ' % (y ocupa el '
                . number_format((float) $c['participacion_area_pct'], 2, ',', '.') . ' % del área del país). Boyacá fue el puesto '
                . $c['puesto_focos'] . ' de ' . $c['departamentos_total'] . ' departamentos por número de focos y el '
                . $c['puesto_densidad'] . ' por densidad (' . number_format((float) $c['boyaca']['densidad'], 2, ',', '.')
                . ' focos por 1.000 km² frente a ' . number_format((float) $c['colombia']['densidad'], 2, ',', '.') . ' del país).';
        }
        $texto .= ' Un foco de calor es una anomalía térmica detectada por satélite; no todo foco es un incendio forestal.';
        $serie[] = $anio . ': ' . $fmt($n) . ($parcial ? ' (parcial)' : '');
        $agregar([
            'id' => 'focos:' . $anio,
            'grupo' => 'focos',
            'tipo' => 'focos',
            'titulo' => 'Focos de calor en Boyacá · ' . $anio,
            'obs' => 'ambiente',
            'fuente' => $fuenteF,
            'corte' => $fin,
            'enlace' => 'observatorio.php?slug=ambiente',
            'texto' => $texto,
            'peso' => 1.1,
        ]);
    }
    if ($serie) {
        $agregar([
            'id' => 'focos:serie',
            'grupo' => 'focos:serie',
            'tipo' => 'focos',
            'titulo' => 'Focos de calor en Boyacá · serie anual',
            'obs' => 'ambiente',
            'fuente' => $fuenteF,
            'corte' => $hasta,
            'enlace' => 'observatorio.php?slug=ambiente',
            'texto' => 'Serie anual de focos de calor en Boyacá desde ' . ($cob['desde'] ?? '2020') . ' (' . $fuenteF . '): '
                . implode('; ', $serie) . '. El mapa de fenómenos del Observatorio de Medio Ambiente permite consultar cualquier periodo y compararlo con Colombia.',
            'peso' => 1.0,
        ]);
    }
}

// ------------------------------------------------------------------ 8. Observatorios
foreach ($observatorios as $slug => $o) {
    $cats = [];
    foreach ((array) ($o['categories'] ?? []) as $c) {
        $cats[] = is_array($c) ? ($c['name'] ?? $c['title'] ?? '') : (string) $c;
    }
    $agregar([
        'id' => 'obs:' . $slug,
        'grupo' => 'obs',
        'tipo' => 'observatorio',
        'titulo' => $o['name'],
        'obs' => $slug,
        'fuente' => 'Red de Observatorios de Boyacá',
        'enlace' => 'observatorio.php?slug=' . $slug,
        'texto' => $o['name'] . ' (Red de Observatorios de Boyacá, Gobernación de Boyacá · Secretaría de Planeación). '
            . trim((string) ($o['description'] ?? '')) . ($cats ? ' Temas: ' . implode(', ', array_filter($cats)) . '.' : ''),
        'peso' => 0.8,
    ]);
}

// ------------------------------------------------------------------ Índice invertido
$postings = [];
$dl = [];
foreach ($frags as $i => $f) {
    // El título cuenta doble: es lo que mejor dice de qué trata el fragmento.
    $terms = array_merge(asis_terminos($f['titulo']), asis_terminos($f['titulo']), asis_terminos($f['texto']));
    $dl[$i] = count($terms);
    foreach (array_count_values($terms) as $t => $tf) {
        $postings[$t][] = [$i, $tf];
    }
}
ksort($postings);
$indice = [
    'version' => 1,
    'generado' => date('c'),
    'n' => count($frags),
    'avgdl' => $dl ? round(array_sum($dl) / count($dl), 2) : 1,
    'fuentes' => $conteo,
    'dl' => $dl,
    'fragmentos' => $frags,
    'postings' => $postings,
];
$destino = $web . '/data/conocimiento/indice.json';
$json = json_encode($indice, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($json === false || file_put_contents($destino, $json) === false) {
    fwrite(STDERR, "No se pudo escribir $destino\n");
    exit(1);
}
printf("Índice: %d fragmentos, %d términos, %.1f KB → %s\n", count($frags), count($postings), strlen($json) / 1024, $destino);
if ($resumen) {
    foreach ($conteo as $k => $v) {
        printf("  %-18s %5d\n", $k, $v);
    }
}
