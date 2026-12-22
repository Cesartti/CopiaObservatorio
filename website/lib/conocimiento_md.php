<?php

/**
 * Exporta a Markdown lo que el portal tiene PUBLICADO: boletines, noticias,
 * hojas de vida de indicadores, cifras de los tableros y publicaciones.
 *
 * Los observatorios internos (config/observatorios_internos.php) y los tableros
 * sin publicar no salen: el repositorio es público.
 * El contenido no lleva la hora de generación, para que solo cambie cuando
 * cambie la página.
 */

declare(strict_types=1);

require_once __DIR__ . '/conocimiento_vivo.php';

function cv_md_linea(?string $t): string
{
    return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $t), ENT_QUOTES, 'UTF-8')) ?? '');
}

/** @return array<string,string> ruta relativa => contenido */
function cv_exportar(PDO $pdo): array
{
    // Si la lista de internos no está en esta copia del portal, se excluyen estos por defecto.
    $conf = __DIR__ . '/../config/observatorios_internos.php';
    $internos = is_file($conf) ? array_keys((array) (require $conf)) : ['turismo', 'red', 'seguridad'];
    $obs = [];
    foreach ($pdo->query('SELECT id, name, slug FROM observatories ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $o) {
        if (!in_array($o['slug'], $internos, true)) {
            $obs[(int) $o['id']] = $o;
        }
    }
    $arch = [];

    $l = ['# Boletines publicados', '', 'Del más reciente al más antiguo.', ''];
    foreach (cv_boletines($pdo, 200) as $b) {
        $l[] = '## ' . cv_md_linea($b['titulo']);
        $l[] = '';
        $l[] = '- Fecha: ' . $b['fecha'];
        $l[] = '- Categoría: ' . cv_md_linea($b['categoria']);
        $l[] = '- Observatorios: ' . cv_md_linea(implode(', ', $b['observatorios']));
        $l[] = '- Archivo: ' . $b['pdf'];
        if ($b['descripcion'] !== '') {
            $l[] = '';
            $l[] = cv_md_linea($b['descripcion']);
        }
        $l[] = '';
    }
    $arch['boletines.md'] = implode("\n", $l);

    $l = ['# Noticias publicadas', ''];
    try {
        foreach ($pdo->query("SELECT observatory_id, title, summary, source, published_at FROM news
                               WHERE content_status = 'published' ORDER BY published_at DESC, id DESC LIMIT 300")->fetchAll(PDO::FETCH_ASSOC) as $n) {
            if ($n['observatory_id'] !== null && !isset($obs[(int) $n['observatory_id']])) {
                continue;
            }
            $l[] = '## ' . cv_md_linea($n['title']);
            $l[] = '';
            $l[] = '- Fecha: ' . substr((string) $n['published_at'], 0, 10);
            if (cv_md_linea($n['source']) !== '') {
                $l[] = '- Fuente: ' . cv_md_linea($n['source']);
            }
            $l[] = '';
            $l[] = cv_md_linea($n['summary']);
            $l[] = '';
        }
    } catch (Throwable $e) {
        // sin tabla de noticias
    }
    $arch['noticias.md'] = implode("\n", $l);

    foreach ($obs as $id => $o) {
        $st = $pdo->prepare("SELECT id, title, category_1, category_2, definition, description, calculation_formula, unit, source, periodicity, baseline_date
                               FROM indicators WHERE observatory_id = ? ORDER BY id");
        $st->execute([$id]);
        $filas = $st->fetchAll(PDO::FETCH_ASSOC);
        if (!$filas) {
            continue;
        }
        $l = ['# Indicadores · ' . $o['name'], '', 'Hojas de vida: ' . count($filas) . '.', ''];
        foreach ($filas as $r) {
            $l[] = '## ' . (int) $r['id'] . ' · ' . cv_md_linea($r['title']);
            $l[] = '';
            foreach (['Categoría' => trim($r['category_1'] . ($r['category_2'] ? ' / ' . $r['category_2'] : '')),
                'Qué mide' => $r['definition'] ?: $r['description'], 'Fórmula' => $r['calculation_formula'], 'Unidad' => $r['unit'],
                'Fuente' => $r['source'], 'Periodicidad' => $r['periodicity'], 'Periodo con datos' => $r['baseline_date']] as $k => $v) {
                if (cv_md_linea((string) $v) !== '') {
                    $l[] = '- ' . $k . ': ' . cv_md_linea((string) $v);
                }
            }
            $l[] = '';
        }
        $arch['indicadores/' . $o['slug'] . '.md'] = implode("\n", $l);
    }

    try {
        $paginas = $pdo->query('SELECT t.observatorio, t.titulo AS tablero, c.nombre AS categoria, c.slug AS cat, p.slug, p.titulo, p.nota_fuente
                                  FROM td_paginas p JOIN td_categorias c ON c.id = p.categoria_id JOIN td_tableros t ON t.id = c.tablero_id
                                 WHERE p.activo = 1 AND c.activo = 1 AND t.activo = 1 ORDER BY t.observatorio, c.orden, p.orden')->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $paginas = [];
    }
    $porObs = [];
    foreach ($paginas as $p) {
        if (!in_array($p['observatorio'], $internos, true)) {
            $porObs[$p['observatorio']][] = $p;
        }
    }
    foreach ($porObs as $slug => $lista) {
        $l = ['# Tablero de datos · ' . $slug, '', 'Cifras calculadas con las definiciones del tablero publicado.', ''];
        foreach ($lista as $p) {
            $l[] = '## ' . cv_md_linea($p['categoria']) . ' · ' . cv_md_linea($p['titulo']);
            $l[] = '';
            if (cv_md_linea($p['nota_fuente']) !== '') {
                $l[] = 'Fuente: ' . cv_md_linea($p['nota_fuente']);
                $l[] = '';
            }
            $c = cv_cifras_pagina($pdo, $slug, $p['cat'], $p['slug'], 12);
            $l[] = $c ? $c['texto'] : 'Ver las gráficas en el portal.';
            $l[] = '';
        }
        $arch['tableros/' . $slug . '.md'] = implode("\n", $l);
    }

    $pub = @include __DIR__ . '/../config/publicaciones_universidades.php';
    $items = [];
    array_walk_recursive_items($pub, $items);
    if ($items) {
        $l = ['# Publicaciones de universidades aliadas', ''];
        foreach ($items as $i) {
            $l[] = '- ' . cv_md_linea($i['title'] ?? $i['titulo'] ?? '') . (!empty($i['year']) ? ' (' . $i['year'] . ')' : '') . (!empty($i['url']) ? ' — ' . $i['url'] : '');
        }
        $arch['publicaciones.md'] = implode("\n", $l) . "\n";
    }

    $l = ['# Conocimiento de la Red de Observatorios de Boyacá', '',
        'Copia automática de lo publicado en el portal. No editar a mano: se reemplaza cuando cambia la página.', ''];
    foreach (array_keys($arch) as $ruta) {
        $l[] = '- [' . $ruta . '](' . $ruta . ')';
    }
    $arch['README.md'] = implode("\n", $l) . "\n";

    return $arch;
}

/** Registros de publicaciones reales (con título y sin la marca «demo»), a cualquier profundidad. */
function array_walk_recursive_items(mixed $nodo, array &$out): void
{
    if (!is_array($nodo)) {
        return;
    }
    if (isset($nodo['title']) || isset($nodo['titulo'])) {
        if (empty($nodo['demo'])) {
            $out[] = $nodo;
        }

        return;
    }
    foreach ($nodo as $h) {
        array_walk_recursive_items($h, $out);
    }
}
