<?php
/**
 * Micrositio del Observatorio de Seguridad y Convivencia, con la estructura del HTML que
 * entregó el proveedor (6-oct-2026): presentación y cifras clave; luego, en una sola página,
 * Tablero de datos · Hoja de vida · Categorías · Datos abiertos · Publicaciones.
 * Se incluye desde observatorio.php (ya resolvió el acceso y cargó los indicadores).
 *
 * @var array $obs
 * @var array $imIndicators
 * @var array $obsBulletins
 */
$h = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$raiz = dirname(__DIR__);

/* Categorías M2–M9: «M2 · Protección…» => código, nombre, icono, descripción y conteo. */
$detalle = [
    'M2' => ['fa-heart-pulse', 'Homicidios, lesiones personales, muertes en accidentes de transporte e intento de suicidio.'],
    'M3' => ['fa-person-dress', 'Violencia intrafamiliar, delitos sexuales, feminicidios y violencias contra niñas, niños y adolescentes.'],
    'M4' => ['fa-user-secret', 'Hurtos, extorsión, secuestro, amenazas, economías ilegales y delitos informáticos y ambientales.'],
    'M5' => ['fa-people-arrows', 'Comportamientos contrarios a la convivencia, riñas y llamadas a la línea 123.'],
    'M6' => ['fa-scale-balanced', 'Denuncias, capturas, esclarecimiento, respuesta judicial y situación carcelaria.'],
    'M7' => ['fa-building-shield', 'Oferta institucional en los municipios, fuerza pública y organizaciones comunitarias.'],
    'M8' => ['fa-comments', 'Participación y percepción de seguridad según la encuesta del Plan Decenal.'],
    'M9' => ['fa-list-check', 'Líneas, acciones estratégicas y avance del Plan Decenal 2026-2036.'],
];
$categorias = [];
foreach (($obs['categories'] ?? []) as $nombreCompleto) {
    $codigo = strtok($nombreCompleto, ' ');
    $partes = explode('·', $nombreCompleto, 2);
    $categorias[$codigo] = [
        'nombre' => trim($partes[1] ?? $nombreCompleto),
        'icono' => $detalle[$codigo][0] ?? 'fa-layer-group',
        'descripcion' => $detalle[$codigo][1] ?? '',
        'total' => 0,
        'disponibles' => 0,
    ];
}

$filas = [];
$fuentes = [];
foreach ($imIndicators as $r) {
    $codigo = strtok((string) ($r['category_1'] ?? ''), ' ') ?: '';
    $estado = trim((string) ($r['availability_status'] ?? '')) ?: 'SIN DATO';
    if (isset($categorias[$codigo])) {
        $categorias[$codigo]['total']++;
        $categorias[$codigo]['disponibles'] += strcasecmp($estado, 'DISPONIBLE') === 0 ? 1 : 0;
    }
    $fuente = trim((string) ($r['source'] ?? ''));
    if ($fuente !== '') {
        $fuentes[mb_strtolower($fuente)] = true;
    }
    $filas[] = [
        'codigo' => (int) $r['id'],
        'indicador' => (string) ($r['title'] ?? ''),
        'categoria' => $codigo,
        'unidad' => (string) ($r['unit'] ?? ''),
        'periodicidad' => (string) ($r['periodicity'] ?? ''),
        'fuente' => $fuente,
        'estado' => $estado,
        'definicion' => (string) ($r['definition'] ?? $r['description'] ?? ''),
        'formula' => (string) ($r['calculation_formula'] ?? ''),
        'cobertura' => (string) ($r['geographic_breakdown'] ?? ''),
        'linea_base' => (string) ($r['baseline_date'] ?? ''),
        'goboy' => (string) ($r['codigo_goboy'] ?? ''),
    ];
}
usort($filas, static fn ($a, $b) => $a['codigo'] <=> $b['codigo']);
$estados = array_values(array_unique(array_column($filas, 'estado')));

/* Cifras clave: el último año de la serie de cada indicador (sin serie, la tarjeta no sale). */
$ultimo = static function (int $id) use ($raiz): ?array {
    $ruta = $raiz . '/indicador/' . $id . '/1.csv';
    if (!is_file($ruta)) {
        return null;
    }
    $lineas = array_values(array_filter(array_map('trim', (array) file($ruta))));
    return count($lineas) > 1 ? str_getcsv($lineas[count($lineas) - 1], ',', '"', '\\') : null;
};
$num = static fn (float $v, int $dec = 0): string => number_format($v, $dec, ',', '.');
$anioParcial = static fn ($anio): string => (int) $anio >= (int) date('Y') ? $anio . ' (año en curso)' : (string) $anio;
$cifras = [];
if (($f = $ultimo(6002)) && (float) ($f[2] ?? 0) > 0) {
    $cifras[] = [6002, $num($f[1] / $f[2] * 100000, 1), 'Tasa de homicidios por 100.000 habitantes', $anioParcial($f[0]) . ' · Medicina Legal'];
}
if ($f = $ultimo(6016)) {
    $cifras[] = [6016, $num((float) $f[1], 1), 'Hurto a personas por 100.000 habitantes', $anioParcial($f[0]) . ' · MinDefensa'];
}
if ($f = $ultimo(6010)) {
    $cifras[] = [6010, $num((float) $f[1]), 'Casos de violencia intrafamiliar', $anioParcial($f[0]) . ' · Medicina Legal'];
}
if ($f = $ultimo(6084)) {
    $cifras[] = [6084, $num((float) $f[1], 2), 'Percepción de seguridad nocturna de las mujeres (1 a 5)', $f[0] . ' · Encuesta del Plan Decenal'];
}

/* Series descargables por indicador. */
$series = [];
foreach ($filas as $fila) {
    if (is_file($raiz . '/indicador/' . $fila['codigo'] . '/1.csv')) {
        $series[] = $fila;
    }
}
$publicaciones = [
    ['M2', 'Boletín 01 · Violencia letal', 'Comportamiento de los homicidios en Boyacá y comparación entre provincias.'],
    ['M3', 'Boletín 02 · Violencia contra la mujer', 'Violencia intrafamiliar y delitos sexuales: magnitud y rutas de atención.'],
    ['M8', 'Boletín 03 · Percepción ciudadana', 'Resultados de la encuesta ciudadana del Plan Decenal.'],
];
$tbExternos = $obs['tableros_externos'] ?? [];
$secciones = [
    'tablero' => ['Tablero de datos', 'fa-chart-pie'],
    'hojavida' => ['Hoja de vida', 'fa-clipboard-list'],
    'categorias' => ['Categorías', 'fa-layer-group'],
    'datos' => ['Datos abiertos', 'fa-download'],
    'publicaciones' => ['Publicaciones', 'fa-newspaper'],
];
$descripcionPagina = 'Indicadores de seguridad, convivencia y acceso a la justicia en Boyacá para el seguimiento del Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036.';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $h($obs['name']) ?> · Red de Observatorios de Boyacá</title>
    <meta name="description" content="<?= $h($descripcionPagina) ?>">
    <?php if ($obsInterno): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/cropped-cropped-cropped-cropped-Logo-red-de-obdervatorios_Sin-fondo-1-32x32.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/modern/microsite-pro.css?v=<?= @filemtime($raiz . '/assets/css/modern/microsite-pro.css') ?: 1 ?>">
    <link rel="stylesheet" href="assets/css/modern/tokens.css?v=<?= @filemtime($raiz . '/assets/css/modern/tokens.css') ?: 1 ?>">
    <link rel="stylesheet" href="assets/css/modern/seguridad.css?v=<?= @filemtime($raiz . '/assets/css/modern/seguridad.css') ?: 1 ?>">
</head>
<body class="observatorio-page sg" style="--obs-color: <?= $h($obs['color']) ?>; --obs-accent: <?= $h($obs['accent']) ?>; --obs-color-rgb: <?= $h(obs_hex_to_rgb($obs['color'])) ?>; --obs-accent-rgb: <?= $h(obs_hex_to_rgb($obs['accent'])) ?>;">

<header class="obs-header">
    <div class="container d-flex justify-content-between align-items-center py-3 gap-3 flex-wrap">
        <a href="index.php" class="back-link d-flex align-items-center gap-2"><img src="assets/svg/logo.svg" alt="Logo Red de Observatorios" class="brand-logo"> <span>Inicio Red</span></a>
        <div class="d-flex flex-wrap align-items-center gap-3 ms-md-auto">
            <span class="obs-visit-pill" title="Visitantes únicos en este micrositio">
                <i class="fa-solid fa-chart-simple" aria-hidden="true"></i>
                <?= number_format((int) $micrositeVisitCount, 0, ',', '.') ?> visitantes únicos
            </span>
            <nav class="d-flex gap-2 flex-wrap">
                <a href="index.php">Red de observatorios</a>
                <a href="noticias.php?obs=seguridad">Noticias</a>
                <a href="#" role="button" data-bs-toggle="modal" data-bs-target="#portalSurveyModal">Encuesta opcional</a>
            </nav>
        </div>
    </div>
</header>

<main id="inicio">
    <div class="sg-banner">
        <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="sg-escudo"><i class="fa-solid <?= $h($obs['icon']) ?>" aria-hidden="true"></i></span>
                <span class="sg-red">Red de Observatorios<br>de Boyacá</span>
            </div>
            <h1>Observatorio <small>de seguridad y convivencia</small></h1>
        </div>
    </div>

    <div class="container pt-3">
        <nav aria-label="Ruta de navegación">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                <li class="breadcrumb-item"><a href="index.php#observatorios">Red de Observatorios</a></li>
                <li class="breadcrumb-item active" aria-current="page">Seguridad y Convivencia</li>
            </ol>
        </nav>
        <p class="sg-lead">Sexta dimensión de la Red de Observatorios de Boyacá. Integra los indicadores de seguridad, convivencia y acceso a la justicia que soportan el seguimiento al Plan Decenal de Seguridad y Convivencia Ciudadana 2026–2036.</p>
        <ul class="sg-chips">
            <li><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> <?= count($filas) ?> indicadores</li>
            <li><i class="fa-solid fa-layer-group" aria-hidden="true"></i> <?= count($categorias) ?> categorías (M2–M9)</li>
            <li><i class="fa-solid fa-shield" aria-hidden="true"></i> <?= count($fuentes) ?> fuentes</li>
            <li><i class="fa-solid fa-map" aria-hidden="true"></i> 123 municipios</li>
        </ul>
    </div>

    <nav class="sg-nav" aria-label="Secciones del observatorio">
        <div class="container">
            <?php foreach ($secciones as $id => [$titulo, $icono]): ?>
                <a href="#<?= $id ?>"><i class="fa-solid <?= $icono ?>" aria-hidden="true"></i> <?= $h($titulo) ?></a>
            <?php endforeach; ?>
        </div>
    </nav>

    <div class="container py-3">
        <div class="row g-3">
            <?php foreach ($cifras as [$id, $valor, $rotulo, $nota]): ?>
                <div class="col-6 col-lg-3">
                    <a class="sg-cifra" href="indicador.php?id=<?= $id ?>">
                        <b><?= $h($valor) ?></b>
                        <span><?= $h($rotulo) ?></span>
                        <small><?= $h($nota) ?></small>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <section class="sg-sec" id="tablero" aria-labelledby="t-tablero">
        <div class="container">
            <h2 id="t-tablero">Tablero de datos</h2>
            <p class="sg-intro">Tablero interactivo de indicadores y atlas geográfico del Plan Decenal. Seleccione cuál desea consultar.</p>
            <div class="nav nav-pills gap-2 mb-3" role="tablist">
                <?php foreach ($tbExternos as $k => $tb): ?>
                    <button type="button" role="tab" class="nav-link border<?= $k === 0 ? ' active' : '' ?>" data-bs-toggle="pill" data-bs-target="#tb-<?= $h($tb['id']) ?>"><i class="fa-solid <?= $h($tb['icono']) ?> me-1" aria-hidden="true"></i><?= $h($tb['titulo']) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="tab-content">
                <?php foreach ($tbExternos as $k => $tb): ?>
                    <div class="tab-pane fade<?= $k === 0 ? ' show active' : '' ?>" id="tb-<?= $h($tb['id']) ?>" role="tabpanel">
                        <div class="sg-card">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <h3><i class="fa-solid <?= $h($tb['icono']) ?>" aria-hidden="true"></i> <?= $h($tb['titulo']) ?></h3>
                                <a class="btn btn-outline-secondary btn-sm" href="<?= $h($tb['url']) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> Abrir en una pestaña</a>
                            </div>
                            <iframe title="<?= $h($tb['titulo']) ?>" <?= $k === 0 ? 'src' : 'data-src' ?>="<?= $h($tb['url']) ?>" allowfullscreen></iframe>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($tdMicrositio)): ?>
                <p class="small mt-2 mb-0"><a href="tablero.php?obs=seguridad">Ver también el tablero propio de la Red (en construcción)</a></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="sg-sec sg-sec--blanca" id="hojavida" aria-labelledby="t-hojavida">
        <div class="container">
            <h2 id="t-hojavida">Hoja de vida de indicadores</h2>
            <p class="sg-intro">Ficha técnica de los <?= count($filas) ?> indicadores: definición, fórmula de cálculo, unidad, periodicidad, fuente oficial y estado de disponibilidad.</p>
            <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                <input type="search" id="sgBuscar" class="form-control sg-buscar" placeholder="Buscar por nombre, código o fuente…" aria-label="Buscar indicadores">
                <select id="sgEstado" class="form-select w-auto" aria-label="Filtrar por estado">
                    <option value="">Todos los estados</option>
                    <?php foreach ($estados as $e): ?><option><?= $h($e) ?></option><?php endforeach; ?>
                </select>
                <span class="small text-muted" id="sgConteo" aria-live="polite"><?= count($filas) ?> indicadores</span>
            </div>
            <div class="sg-tabla" tabindex="0">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Código</th><th>Indicador</th><th>Categoría</th><th>Unidad</th><th>Periodicidad</th><th>Fuente</th><th>Estado</th><th><span class="visually-hidden">Ficha</span></th></tr></thead>
                    <tbody>
                    <?php foreach ($filas as $fila): ?>
                        <tr data-cat="<?= $h($fila['categoria']) ?>" data-estado="<?= $h($fila['estado']) ?>" data-texto="<?= $h(obs_texto_busqueda($fila['codigo'] . ' ' . $fila['indicador'] . ' ' . $fila['fuente'] . ' ' . $fila['goboy'])) ?>">
                            <td class="fw-semibold"><?= $fila['codigo'] ?></td>
                            <td><?= $h($fila['indicador']) ?></td>
                            <td><span class="badge text-bg-light border"><?= $h($fila['categoria']) ?></span></td>
                            <td class="small"><?= $h($fila['unidad']) ?></td>
                            <td class="small"><?= $h($fila['periodicidad']) ?></td>
                            <td class="small"><?= $h($fila['fuente']) ?></td>
                            <td><span class="badge <?= strcasecmp($fila['estado'], 'DISPONIBLE') === 0 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $h($fila['estado']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-secondary" href="indicador.php?id=<?= $fila['codigo'] ?>" aria-label="Ficha del indicador <?= $fila['codigo'] ?>"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="sg-sec" id="categorias" aria-labelledby="t-categorias">
        <div class="container">
            <h2 id="t-categorias">Categorías</h2>
            <p class="sg-intro">Las ocho categorías del Plan Decenal de Seguridad y Convivencia Ciudadana. Seleccione una para filtrar la hoja de vida.</p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button type="button" class="sg-filtro active" data-filtro="">Todas</button>
                <?php foreach ($categorias as $codigo => $c): ?>
                    <button type="button" class="sg-filtro" data-filtro="<?= $h($codigo) ?>"><?= $h($codigo . ' · ' . $c['nombre']) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="row g-3">
                <?php foreach ($categorias as $codigo => $c): ?>
                    <div class="col-sm-6 col-lg-3">
                        <button type="button" class="sg-cat" data-filtro="<?= $h($codigo) ?>" data-ir="1">
                            <i class="fa-solid <?= $h($c['icono']) ?>" aria-hidden="true"></i>
                            <small><?= $h($codigo) ?></small>
                            <b><?= $h($c['nombre']) ?></b>
                            <span><?= $h($c['descripcion']) ?></span>
                            <em><?= $c['total'] ?> indicadores · <?= $c['disponibles'] ?> disponibles</em>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="sg-sec sg-sec--blanca" id="datos" aria-labelledby="t-datos">
        <div class="container">
            <h2 id="t-datos">Datos abiertos</h2>
            <p class="sg-intro">Los conjuntos del observatorio en formato reutilizable. Solo datos agregados: no se publican registros individuales.</p>
            <div class="row g-3">
                <div class="col-md-4"><div class="sg-card h-100">
                    <h3><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Hoja de vida completa</h3>
                    <p class="small">Los <?= count($filas) ?> indicadores con sus campos de metadatos.</p>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-hoja="csv"><i class="fa-solid fa-file-csv" aria-hidden="true"></i> CSV</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-hoja="json"><i class="fa-solid fa-code" aria-hidden="true"></i> JSON</button>
                </div></div>
                <div class="col-md-4"><div class="sg-card h-100">
                    <h3><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Series por indicador</h3>
                    <p class="small">Valores de cada indicador, con su desagregación disponible.</p>
                    <select id="sgSerie" class="form-select form-select-sm mb-2" aria-label="Indicador">
                        <?php foreach ($series as $s): ?><option value="<?= $s['codigo'] ?>"><?= $h($s['codigo'] . ' · ' . $s['indicador']) ?></option><?php endforeach; ?>
                    </select>
                    <a class="btn btn-outline-secondary btn-sm" id="sgSerieCsv" download><i class="fa-solid fa-file-csv" aria-hidden="true"></i> CSV</a>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="sgSerieJson"><i class="fa-solid fa-code" aria-hidden="true"></i> JSON</button>
                </div></div>
                <div class="col-md-4"><div class="sg-card h-100">
                    <h3><i class="fa-solid fa-map" aria-hidden="true"></i> Divisiones territoriales</h3>
                    <p class="small">Código DIVIPOLA, municipio y provincia de los 123 municipios.</p>
                    <a class="btn btn-outline-secondary btn-sm" href="data/seguridad/descargas/boyaca_divisiones_territoriales.csv" download><i class="fa-solid fa-file-csv" aria-hidden="true"></i> CSV</a>
                    <a class="btn btn-outline-secondary btn-sm" href="data/seguridad/descargas/boyaca_divisiones_territoriales.json" download><i class="fa-solid fa-code" aria-hidden="true"></i> JSON</a>
                </div></div>
            </div>
            <details class="mt-3">
                <summary class="fw-semibold">Datos agregados por tema (todos los archivos)</summary>
                <?php require __DIR__ . '/seguridad-descargas.php'; ?>
            </details>
            <p class="small text-muted mt-3 mb-0">Cite como: Gobernación de Boyacá, Observatorio de Seguridad y Convivencia, Red de Observatorios de Boyacá. Indique la fecha de consulta.</p>
        </div>
    </section>

    <section class="sg-sec" id="publicaciones" aria-labelledby="t-publicaciones">
        <div class="container">
            <h2 id="t-publicaciones">Publicaciones</h2>
            <p class="sg-intro">Boletines y piezas de divulgación del observatorio.</p>
            <div class="row g-3">
                <?php if (!empty($obsBulletins)): foreach (array_slice($obsBulletins, 0, 6) as $b): ?>
                    <div class="col-md-4"><a class="sg-pub" href="boletines.php?obs=seguridad">
                        <span class="sg-pub__portada"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
                        <b><?= $h($b['title'] ?? 'Boletín') ?></b>
                    </a></div>
                <?php endforeach; else: foreach ($publicaciones as [$codigo, $titulo, $texto]): ?>
                    <div class="col-md-4"><div class="sg-pub">
                        <span class="sg-pub__portada"><i class="fa-regular fa-image" aria-hidden="true"></i></span>
                        <small><?= $h($codigo) ?></small>
                        <b><?= $h($titulo) ?></b>
                        <span><?= $h($texto) ?></span>
                        <em>Pieza en preparación</em>
                    </div></div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/site-footer.php'; ?>
<?php $surveyContext = $micrositeVisitKey; require __DIR__ . '/survey-modal.php'; ?>

<script type="application/json" id="sgHoja"><?= json_encode($filas, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.OBS_SLUG = "seguridad";</script>
<script src="assets/js/modern/seguridad.js?v=<?= @filemtime($raiz . '/assets/js/modern/seguridad.js') ?: 1 ?>" defer></script>
<script src="assets/js/survey-widget.js" defer></script>
<?php require __DIR__ . '/assistant-widget.php'; ?>
</body>
</html>
