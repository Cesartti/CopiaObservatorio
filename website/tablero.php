<?php
/**
 * Tablero de datos nativo de un observatorio (reemplazo de Power BI).
 *
 *   tablero.php?obs=economico                         → portada con las categorías
 *   tablero.php?obs=economico&cat=pobreza&pag=monetaria → una página del tablero
 *
 * La estructura (categorías y páginas) se pinta en el servidor; los datos
 * de cada página los trae assets/js/tableros.js desde api/v1/tableros.php.
 * Todo se administra en el CMS › Tableros de datos.
 */
header('Content-Type: text/html; charset=UTF-8');
$observatories = require __DIR__ . '/config/observatories.php';
// Observatorios en construcción: solo tablero, sin micrositio ni menú (ver config/observatorios_internos.php).
$internos = require __DIR__ . '/config/observatorios_internos.php';
$slug = preg_replace('/[^a-z0-9_-]/', '', (string) ($_GET['obs'] ?? 'economico')) ?? '';
$interno = !isset($observatories[$slug]) && isset($internos[$slug]);
if (!isset($observatories[$slug]) && !$interno) {
    http_response_code(404);
    exit('Observatorio no encontrado');
}
$obs = $observatories[$slug] ?? $internos[$slug];
$assistant_obs_slug = $slug; // contexto del asistente del portal (sugerencias y prioridad de búsqueda)
require_once __DIR__ . '/lib/tableros.php';

$pdo = cms_pdo();
$est = null;
if ($pdo && td_tablas_listas($pdo)) {
    td_instalar_semilla($pdo, $slug);
    $est = td_estructura($pdo, $slug, false, td_equipo());
}
// Un observatorio interno no existe para el público mientras su tablero no esté publicado.
if ($interno && !$est) {
    http_response_code(404);
    exit('Observatorio no encontrado');
}
$volver = $interno ? 'index.php' : 'observatorio.php?slug=' . $slug;
// Sin publicar: solo lo ve el equipo con sesión en el CMS, y nunca se indexa ni se cachea.
$borrador = $est && !(int) $est['activo'];
if ($borrador) {
    header('Cache-Control: private, no-store');
    header('X-Robots-Tag: noindex, nofollow');
}
$h = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$catSel = (string) ($_GET['cat'] ?? '');
$pagSel = (string) ($_GET['pag'] ?? '');
$catActual = null;
$pagActual = null;
$nPaginas = 0;
$ultima = null;
if ($est) {
    foreach ($est['categorias'] as $c) {
        $nPaginas += count($c['paginas']);
        foreach ($c['paginas'] as $p) {
            if ($p['actualizado'] && ($ultima === null || $p['actualizado'] > $ultima)) {
                $ultima = $p['actualizado'];
            }
        }
        if ($c['slug'] === $catSel) {
            $catActual = $c;
            foreach ($c['paginas'] as $p) {
                if ($p['slug'] === $pagSel) {
                    $pagActual = $p;
                }
            }
            $pagActual = $pagActual ?? ($c['paginas'][0] ?? null);
        }
    }
    $rowDs = $pdo->prepare('SELECT COUNT(*), MAX(actualizado) FROM td_datasets WHERE observatorio = ?');
    $rowDs->execute([$slug]);
    [$nDatasets, $ultimaDatos] = $rowDs->fetch(PDO::FETCH_NUM);
}
$tituloDoc = $est ? $est['titulo'] : 'Tablero de datos · ' . $obs['name'];
$tituloPagina = $pagActual ? $pagActual['titulo'] . ' · ' . $catActual['nombre'] . ' · ' . $tituloDoc : $tituloDoc;
$base = '';
$v = fn ($f) => @filemtime(__DIR__ . '/' . $f) ?: 1;
$estructuraJs = $est ? [
    'categorias' => array_map(fn ($c) => [
        'nombre' => $c['nombre'], 'slug' => $c['slug'],
        'paginas' => array_map(fn ($p) => ['id' => (int) $p['id'], 'titulo' => $p['titulo'], 'slug' => $p['slug'], 'descripcion' => $p['descripcion']], $c['paginas']),
    ], $est['categorias']),
] : null;
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($borrador): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <title><?= $h($tituloPagina) ?> · Red de Observatorios de Boyacá</title>
    <meta name="description" content="<?= $h($est['descripcion'] ?? ('Tablero de datos del ' . $obs['name'])) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/cropped-cropped-cropped-cropped-Logo-red-de-obdervatorios_Sin-fondo-1-32x32.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/tableros.css?v=<?= $v('assets/css/tableros.css') ?>">
    <link rel="stylesheet" href="assets/css/modern/tokens.css?v=<?= @filemtime(__DIR__ . '/assets/css/modern/tokens.css') ?: 1 ?>">
</head>
<body class="td-body" style="--td-pri: <?= $h($obs['color']) ?>; --td-acc: <?= $h($obs['accent']) ?>;">
<a class="visually-hidden-focusable td-saltar" href="#td-contenido">Saltar al contenido</a>
<header class="td-top">
    <div class="td-contenedor td-top__fila">
        <a class="td-top__marca" href="index.php"><img src="assets/svg/logo.svg" alt="" width="38" height="38"> <span>Red de Observatorios<br><small>de Boyacá</small></span></a>
        <nav class="td-top__nav" aria-label="Navegación del portal">
            <a href="<?= $h($volver) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> <?= $h($obs['name']) ?></a>
            <a href="api/v1/tableros.php" title="Datos abiertos en JSON y CSV"><i class="fa-solid fa-code" aria-hidden="true"></i> API de datos</a>
        </nav>
    </div>
</header>

<main id="td-contenido" class="td-app<?= $pagActual ? '' : ' td-en-inicio' ?>" data-td-app>
<?php if (!$est): ?>
    <section class="td-contenedor td-vacio-grande">
        <i class="fa-solid fa-chart-simple" aria-hidden="true"></i>
        <h1>El tablero de datos de este observatorio estará disponible próximamente</h1>
        <p><a href="<?= $h($volver) ?>">Volver al <?= $h($obs['name']) ?></a></p>
    </section>
<?php else: ?>
    <?php if ($borrador): ?>
    <div class="td-borrador" role="status"><div class="td-contenedor"><i class="fa-solid fa-eye-slash" aria-hidden="true"></i> <b>Vista del equipo.</b> Este tablero no está publicado: solo lo ven las personas con sesión en el CMS. Se publica en CMS › Tableros de datos › Ajustes.</div></div>
    <?php endif; ?>
    <section class="td-hero" aria-labelledby="td-titulo">
        <div class="td-contenedor">
            <p class="td-hero__pre"><i class="fa-solid <?= $h($obs['icon']) ?>" aria-hidden="true"></i> <?= $h($obs['name']) ?></p>
            <h1 id="td-titulo" class="td-hero__titulo"><?= $h($est['titulo']) ?></h1>
            <?php if (!empty($est['descripcion'])): ?><p class="td-hero__desc"><?= $h($est['descripcion']) ?></p><?php endif; ?>
            <ul class="td-hero__cifras" aria-label="El tablero en cifras">
                <li><b><?= count($est['categorias']) ?></b> categorías</li>
                <li><b><?= $nPaginas ?></b> páginas de análisis</li>
                <li><b><?= (int) ($nDatasets ?? 0) ?></b> conjuntos de datos abiertos</li>
                <?php if (!empty($ultimaDatos)): ?><li>Actualizado el <b><?= $h(td_fecha($ultimaDatos)) ?></b></li><?php endif; ?>
            </ul>
        </div>
    </section>

    <nav class="td-cats" aria-label="Categorías del tablero">
        <div class="td-contenedor td-cats__fila">
            <?php foreach ($est['categorias'] as $c): $p0 = $c['paginas'][0]; $on = $catActual && $catActual['slug'] === $c['slug']; ?>
                <a class="td-cat<?= $on ? ' is-on' : '' ?>" data-td-cat="<?= $h($c['slug']) ?>" data-td-ir="<?= $h($c['slug'] . '/' . $p0['slug']) ?>"
                   href="?obs=<?= $h($slug) ?>&amp;cat=<?= $h($c['slug']) ?>&amp;pag=<?= $h($p0['slug']) ?>"<?= $on ? ' aria-current="page"' : '' ?>>
                    <i class="fa-solid <?= $h($c['icono']) ?>" aria-hidden="true"></i><span><?= $h($c['nombre']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>

    <section class="td-contenedor td-portada" aria-label="Categorías">
        <h2 class="td-portada__titulo">Elija una categoría</h2>
        <div class="td-mosaico">
            <?php foreach ($est['categorias'] as $c): $p0 = $c['paginas'][0]; ?>
                <a class="td-mosaico__item" data-td-ir="<?= $h($c['slug'] . '/' . $p0['slug']) ?>" href="?obs=<?= $h($slug) ?>&amp;cat=<?= $h($c['slug']) ?>&amp;pag=<?= $h($p0['slug']) ?>">
                    <span class="td-mosaico__icono"><i class="fa-solid <?= $h($c['icono']) ?>" aria-hidden="true"></i></span>
                    <span class="td-mosaico__texto">
                        <strong><?= $h($c['nombre']) ?></strong>
                        <?php if ($c['descripcion']): ?><span><?= $h($c['descripcion']) ?></span><?php endif; ?>
                        <small><?= count($c['paginas']) ?> página<?= count($c['paginas']) === 1 ? '' : 's' ?>: <?= $h(implode(' · ', array_map(fn ($p) => $p['titulo'], $c['paginas']))) ?></small>
                    </span>
                    <i class="fa-solid fa-arrow-right td-mosaico__ir" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
        <p class="td-portada__ayuda"><i class="fa-solid fa-hand-pointer" aria-hidden="true"></i> En cada página puede filtrar, hacer clic sobre una barra o un municipio para filtrar las demás gráficas, ver los datos en tabla y descargarlos.</p>
    </section>

    <section class="td-contenedor td-vista" aria-live="polite">
        <div data-td-cabecera><?php if ($pagActual): ?>
            <div class="td-cab"><p class="td-cab__miga">Tablero / <?= $h($catActual['nombre']) ?></p><h2 class="td-cab__titulo"><?= $h($pagActual['titulo']) ?></h2>
            <?php if ($pagActual['descripcion']): ?><p class="td-cab__desc"><?= $h($pagActual['descripcion']) ?></p><?php endif; ?></div>
        <?php endif; ?></div>
        <div data-td-pagina class="td-pagina">
            <noscript><p class="td-aviso">Para usar el tablero interactivo active JavaScript. Los datos también están disponibles en <a href="api/v1/tableros.php">la API de datos abiertos</a>.</p></noscript>
        </div>
    </section>
<?php endif; ?>
</main>

<?php require __DIR__ . '/include/site-footer.php'; ?>

<?php if ($est): ?>
<script src="https://cdn.jsdelivr.net/npm/echarts@5.5.1/dist/echarts.min.js"></script>
<script src="assets/js/tableros.js?v=<?= $v('assets/js/tableros.js') ?>"></script>
<script>
window.OBS_SLUG = <?= json_encode($slug) ?>;
new TD.Tablero(document.querySelector('[data-td-app]'), {
    api: 'api/v1/tableros.php',
    base: '',
    observatorio: <?= json_encode($slug) ?>,
    tituloDoc: <?= json_encode($tituloDoc . ' · Red de Observatorios de Boyacá', JSON_UNESCAPED_UNICODE) ?>,
    estructura: <?= json_encode($estructuraJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>
});
</script>
<?php endif; ?>
<script src="assets/js/track.js?v=<?= $v('assets/js/track.js') ?>" defer></script>
</body>
</html>
