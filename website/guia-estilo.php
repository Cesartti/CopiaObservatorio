<?php
/**
 * Guía visual de la Red de Observatorios: colores, contraste, tipografía y reglas.
 * Solo para el equipo (sesión del CMS). Fuente de verdad:
 * design-system/red-de-observatorios-de-boyaca/MASTER.md y assets/css/modern/tokens.css
 */
declare(strict_types=1);
require_once __DIR__ . '/lib/tableros.php';
if (!td_equipo()) {
    http_response_code(404);
    exit('No encontrado');
}
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: private, no-store');

function ge_lum(string $h): float
{
    $c = array_map(static fn ($v) => hexdec($v) / 255, str_split(ltrim($h, '#'), 2));
    $c = array_map(static fn ($v) => $v <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4, $c);
    return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}
function ge_contraste(string $a, string $b = '#ffffff'): float
{
    $x = ge_lum($a);
    $y = ge_lum($b);
    return (max($x, $y) + 0.05) / (min($x, $y) + 0.05);
}
function ge_nivel(float $r): array
{
    if ($r >= 4.5) {
        return ['Texto y botones', 'ok'];
    }
    if ($r >= 3) {
        return ['Solo texto grande o gráficos', 'medio'];
    }
    return ['Solo relleno decorativo', 'no'];
}
$h = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$f = static fn (float $v) => number_format($v, 1, ',', '.');

$obs = [
    'Económico' => ['#0f3557', '#d8a21d', '#956f14'],
    'Social' => ['#5f2a8a', '#d74fa6', '#ce2f95'],
    'Ambiental' => ['#1f6b45', '#23a9b8', '#1a7e89'],
    'CTeI' => ['#1847b7', '#6d4aff', '#6d4aff'],
    'Asuntos de Género' => ['#7d2d91', '#ef6f8f', '#e4194c'],
    'Turismo (en construcción)' => ['#0b6e69', '#f2a93b', '#a3660b'],
];
$base = [
    ['Azul institucional', '#0e3d7e', 'Títulos, encabezados, botones principales'],
    ['Azul medio', '#1757ac', 'Enlaces, foco del teclado, series principales'],
    ['Verde Red (relleno)', '#1f8a4c', 'Logo y fondos; como texto usar la versión oscura'],
    ['Verde Red (texto)', '#187a42', 'Texto verde sobre blanco'],
    ['Texto', '#1f2a37', 'Texto de párrafo'],
    ['Texto secundario', '#5b6675', 'Notas, fuentes, fechas'],
    ['Éxito', '#15803d', 'Estado bueno (con icono)'],
    ['Alerta', '#b45309', 'Advertencias (con icono)'],
    ['Peligro', '#b91c1c', 'Errores (con icono)'],
    ['Información', '#1d4ed8', 'Mensajes informativos (con icono)'],
];
$graf = ['#1d6fc2', '#f47230', '#00b894', '#d8a21d', '#ee7fac', '#008a17', '#6a4ce2', '#ec4647'];
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Guía visual · Red de Observatorios de Boyacá</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/modern/tokens.css?v=<?= @filemtime(__DIR__ . '/assets/css/modern/tokens.css') ?: 1 ?>">
    <style>
        body { background: var(--c-fondo-suave); }
        .ge-hero { background: var(--rob-azul); color: #fff; padding: 2.2rem 0 1.8rem; }
        .ge-hero p { color: #c9daf5; max-width: 60rem; }
        .ge-card { background: #fff; border: 1px solid var(--c-borde); border-radius: var(--radio-grande); box-shadow: var(--sombra); padding: 1.25rem; margin-bottom: 1.5rem; }
        .ge-sw { display: flex; align-items: center; gap: .75rem; }
        .ge-chip { width: 48px; height: 48px; border-radius: 10px; flex: 0 0 auto; border: 1px solid rgba(0,0,0,.08); }
        .ge-tag { font-size: .8rem; font-weight: 600; border-radius: 999px; padding: .15rem .55rem; white-space: nowrap; }
        .ge-tag.ok { background: #dcfce7; color: #14532d; } .ge-tag.medio { background: #fef3c7; color: #78350f; } .ge-tag.no { background: #fee2e2; color: #7f1d1d; }
        .ge-obs { border-radius: var(--radio); overflow: hidden; border: 1px solid var(--c-borde); background: #fff; height: 100%; }
        .ge-obs__cab { padding: 1rem; color: #fff; font-family: var(--font-titulos); font-weight: 600; }
        .ge-obs__franja { height: 8px; }
        .ge-obs__cuerpo { padding: .9rem 1rem; font-size: .92rem; }
        code { color: var(--c-texto); background: var(--c-fondo-suave); padding: .05rem .3rem; border-radius: 4px; }
        .ge-graf { display: flex; gap: 6px; flex-wrap: wrap; } .ge-graf span { width: 56px; height: 36px; border-radius: 6px; display: inline-block; }
        .ge-regla { padding-left: 1.2rem; } .ge-regla li { margin-bottom: .4rem; }
    </style>
</head>
<body>
<header class="ge-hero">
    <div class="container">
        <div class="small text-uppercase fw-semibold mb-1" style="letter-spacing:.06em;color:#9fc3f2">Red de Observatorios de Boyacá · solo equipo</div>
        <h1 class="h2 mb-2">Guía visual: colores, contraste y tipografía</h1>
        <p class="mb-0">Qué color usar en cada caso y por qué. El contraste se mide contra fondo blanco según WCAG 2.2:
            4,5:1 para texto normal, 3:1 para texto grande y gráficos. Variables en <code style="background:#ffffff22;color:#fff">assets/css/modern/tokens.css</code>.</p>
    </div>
</header>
<main class="container py-4">

    <section class="ge-card">
        <h2 class="h4">Colores por observatorio</h2>
        <p class="text-secondary">El color principal sirve para texto y botones. El acento es solo para rellenos (franjas, fondos, iconos grandes); como texto se usa su versión oscura.</p>
        <div class="row g-3">
            <?php foreach ($obs as $n => [$c, $a, $at]): ?>
            <div class="col-md-6 col-xl-4">
                <article class="ge-obs">
                    <div class="ge-obs__cab" style="background:<?= $h($c) ?>"><?= $h($n) ?></div>
                    <div class="ge-obs__franja" style="background:<?= $h($a) ?>"></div>
                    <div class="ge-obs__cuerpo">
                        <?php foreach ([['Principal', $c], ['Acento (relleno)', $a], ['Acento como texto', $at]] as [$rol, $col]): [$uso, $cl] = ge_nivel(ge_contraste($col)); ?>
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                            <span><span class="d-inline-block align-middle me-2" style="width:18px;height:18px;border-radius:4px;background:<?= $h($col) ?>"></span><?= $h($rol) ?> <code><?= $h($col) ?></code></span>
                            <span class="ge-tag <?= $cl ?>" title="<?= $h($uso) ?>"><?= $f(ge_contraste($col)) ?>:1</span>
                        </div>
                        <?php endforeach; ?>
                        <p class="mb-0 mt-2" style="color:<?= $h($at) ?>;font-weight:600">Así se ve un texto con el acento accesible.</p>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="ge-card" style="border-left:6px solid var(--c-alerta)">
        <h2 class="h4"><i class="fa-solid fa-triangle-exclamation me-2" style="color:var(--c-alerta)" aria-hidden="true"></i>Propuesta para decidir: Social y Género se confunden</h2>
        <p>Los dos usan morado (<code>#5f2a8a</code> y <code>#7d2d91</code>): vistos juntos casi no se distinguen. Género conserva el violeta, el color asociado a la agenda de las mujeres. Para Social se propone un color de otra familia:</p>
        <div class="row g-3">
            <?php foreach ([['Hoy: Social', '#5f2a8a', '#d74fa6'], ['Propuesta: Social terracota', '#b4441c', '#f0a14a'], ['Género (se mantiene)', '#7d2d91', '#ef6f8f']] as [$n, $c, $a]): ?>
            <div class="col-md-4"><article class="ge-obs"><div class="ge-obs__cab" style="background:<?= $h($c) ?>"><?= $h($n) ?></div><div class="ge-obs__franja" style="background:<?= $h($a) ?>"></div>
                <div class="ge-obs__cuerpo"><code><?= $h($c) ?></code> · <?= $f(ge_contraste($c)) ?>:1 sobre blanco</div></article></div>
            <?php endforeach; ?>
        </div>
        <p class="mt-3 mb-0 text-secondary">Si se aprueba, el cambio es de una línea en <code>config/observatories.php</code> (y en esta guía), más revisar los banners del micrositio Social.</p>
    </section>

    <section class="ge-card">
        <h2 class="h4">Colores institucionales y de estado</h2>
        <div class="row g-3">
            <?php foreach ($base as [$n, $c, $uso]): [$nivel, $cl] = ge_nivel(ge_contraste($c)); ?>
            <div class="col-md-6 col-xl-4"><div class="ge-sw">
                <span class="ge-chip" style="background:<?= $h($c) ?>"></span>
                <div><strong><?= $h($n) ?></strong> <code><?= $h($c) ?></code> <span class="ge-tag <?= $cl ?>"><?= $f(ge_contraste($c)) ?>:1</span><br><span class="small text-secondary"><?= $h($uso) ?></span></div>
            </div></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="ge-card">
        <h2 class="h4">Colores de las gráficas de los tableros</h2>
        <div class="ge-graf mb-2" aria-label="Paleta categórica"><?php foreach ($graf as $c): ?><span style="background:<?= $h($c) ?>" title="<?= $h($c) ?>"></span><?php endforeach; ?></div>
        <p class="mb-1">Paleta validada para daltonismo (protanopia, deuteranopia y tritanopia). Los tonos claros (naranja, verde azulado, dorado, rosa) no llegan a 3:1 sobre blanco, por eso cada gráfica lleva etiquetas de valor y vista de tabla.</p>
        <p class="mb-0 text-secondary small">Boyacá siempre se resalta en dorado (<code>#d8a21d</code>); el resto de la serie en azul. Nunca se usa solo el color para transmitir un dato.</p>
    </section>

    <section class="ge-card">
        <h2 class="h4">Tipografía</h2>
        <div class="row g-3">
            <div class="col-md-6"><p class="mb-1 small text-secondary">Títulos · Lexend (diseñada para legibilidad)</p><p class="h3 mb-0" style="font-family:var(--font-titulos)">Boyacá frente al país</p></div>
            <div class="col-md-6"><p class="mb-1 small text-secondary">Texto · Source Sans 3, 16 px, interlineado 1,55</p><p class="mb-0" style="font-family:var(--font-texto)">Boyacá tiene 35,7 prestadores turísticos por cada 10.000 habitantes, frente a 24,1 del país.</p></div>
        </div>
        <p class="mt-3 mb-0 text-secondary small">Reemplaza la mezcla actual de Inter, Roboto, Quicksand, Open Sans y Segoe UI. Mínimo 12 px en notas; nunca texto gris claro sobre gris.</p>
    </section>

    <section class="ge-card">
        <h2 class="h4">Reglas para todo diseño nuevo</h2>
        <ul class="ge-regla mb-0">
            <li>Usar las variables de <code>tokens.css</code>; no escribir colores en hex sueltos.</li>
            <li>Texto: mínimo 4,5:1. Iconos, bordes de controles y gráficos: mínimo 3:1.</li>
            <li>Los estados (bueno, alerta, error) van con icono y palabra, no solo color.</li>
            <li>Foco del teclado siempre visible (anillo azul de 3 px); no quitar <code>outline</code>.</li>
            <li>Botones y enlaces táctiles de al menos 44 × 44 px; separación mínima de 8 px.</li>
            <li>Iconos de Font Awesome o SVG; nunca emojis como iconos.</li>
            <li>Respetar «reducir movimiento» del sistema; animaciones de 150 a 300 ms.</li>
            <li>Cada indicador muestra a Boyacá frente al nivel nacional, con la medida escrita en la nota.</li>
        </ul>
    </section>
</main>
</body>
</html>
