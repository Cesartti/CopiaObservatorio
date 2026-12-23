<?php
/**
 * Pestaña "Fenómenos en Boyacá" del Observatorio Ambiental.
 *
 * Subpestañas: El Niño · La Niña · Mapa de novedades (con reporte ciudadano)
 * · Estado del agua · Directorio de bomberos. Los datos vienen de
 * api/fenomenos.php y, para el agua, del visor FEWS del IDEAM.
 *
 * Variables del scope (observatorio.php): $obs, $slug.
 */
require_once __DIR__ . '/../lib/fenomenos.php';
require_once __DIR__ . '/../lib/agua.php';

$fenEnso = fen_estado_enso();
$fenHist = fen_historico();
$fenTot = $fenHist['totales'] ?? [];
$fenMun = $fenHist['municipios'] ?? [];

/** Agrega el histórico por fenómeno para las fichas de cada subpestaña. */
$fenResumen = ['nino' => ['eventos' => 0, 'municipios' => 0, 'top' => [], 'tipos' => []],
               'nina' => ['eventos' => 0, 'municipios' => 0, 'top' => [], 'tipos' => []]];
foreach ($fenMun as $dane => $m) {
    foreach (['nino', 'nina'] as $f) {
        $n = (int) ($m['fenomenos'][$f] ?? 0);
        if ($n > 0) {
            $fenResumen[$f]['eventos'] += $n;
            $fenResumen[$f]['municipios']++;
            $fenResumen[$f]['top'][$m['nombre']] = $n;
        }
    }
}
foreach (['nino', 'nina'] as $f) {
    arsort($fenResumen[$f]['top']);
    $fenResumen[$f]['top'] = array_slice($fenResumen[$f]['top'], 0, 8, true);
}
// Tipos de evento por fenómeno (etiquetas fijas del generador de datos).
$fenTiposPorFen = [
    'nino' => ['Incendio de cobertura vegetal', 'Desabastecimiento de agua', 'Sequía', 'Helada'],
    'nina' => ['Inundación', 'Movimiento en masa', 'Vendaval', 'Creciente súbita o avenida torrencial',
               'Lluvia torrencial o temporal', 'Granizada'],
];
foreach (['nino', 'nina'] as $f) {
    foreach ($fenTiposPorFen[$f] as $t) {
        $n = (int) ($fenTot['tipos'][$t] ?? 0);
        if ($n > 0) {
            $fenResumen[$f]['tipos'][$t] = $n;
        }
    }
}
// Estado del agua: embalse, estaciones hidrológicas y riesgo de
// desabastecimiento. Si las fuentes externas no responden, $agua queda con los
// arreglos vacíos y la subpestaña muestra un aviso en vez de romperse.
$agua = agua_resumen();
$aguaEmbalse = $agua['embalses']['boyaca'][0] ?? null;
$aguaPorEstado = [];
foreach ($agua['estaciones_nivel'] as $e) {
    $aguaPorEstado[$e['estado']] = ($aguaPorEstado[$e['estado']] ?? 0) + 1;
}
$aguaCategorias = [];
foreach ($agua['desabastecimiento'] as $d) {
    $aguaCategorias[$d['categoria']] = ($aguaCategorias[$d['categoria']] ?? 0) + 1;
}
arsort($aguaCategorias);

$fenFaseActual = (string) ($fenEnso['fase'] ?? 'neutral');
$fenAniosFen = $fenTot['anios_fenomeno'] ?? [];
$fenPorFuente = $fenTot['por_fuente'] ?? [];
$fenOniAnual = $fenEnso['anual'] ?? [];

/**
 * Gráfica de barras en SVG: eventos por año, con una franja inferior que
 * indica la fase del ENSO de cada año según el promedio anual del ONI.
 * Se dibuja en el servidor para que no dependa de JavaScript.
 */
function fen_grafica(array $serie, string $color, array $oniAnual, string $titulo): string
{
    $serie = array_filter($serie, static fn ($v) => $v > 0);
    if ($serie === []) {
        return '';
    }
    $anios = array_keys($serie);
    $max = max($serie);
    $n = count($serie);
    $w = 640; $h = 240; $pl = 46; $pr = 12; $pt = 18; $pb = 54;
    $gw = $w - $pl - $pr; $gh = $h - $pt - $pb;
    $bw = min(58, ($gw / $n) * 0.62);
    $paso = $gw / $n;

    $svg = '<svg viewBox="0 0 ' . $w . ' ' . $h . '" role="img" class="fen-svg" '
         . 'aria-label="' . htmlspecialchars($titulo) . '">';
    // rejilla y eje Y
    for ($i = 0; $i <= 4; $i++) {
        $v = $max * $i / 4;
        $y = $pt + $gh - ($gh * $i / 4);
        $svg .= '<line x1="' . $pl . '" y1="' . round($y, 1) . '" x2="' . ($w - $pr) . '" y2="' . round($y, 1)
              . '" stroke="#e6ecf6" stroke-width="1"/>'
              . '<text x="' . ($pl - 8) . '" y="' . round($y + 4, 1) . '" text-anchor="end" font-size="11" fill="#6b7280">'
              . number_format($v, 0, ',', '.') . '</text>';
    }
    $i = 0;
    foreach ($serie as $anio => $val) {
        $x = $pl + $paso * $i + ($paso - $bw) / 2;
        $bh = $max > 0 ? ($gh * $val / $max) : 0;
        $y = $pt + $gh - $bh;
        $svg .= '<rect x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="' . round($bw, 1)
              . '" height="' . round($bh, 1) . '" rx="4" fill="' . $color . '">'
              . '<title>' . htmlspecialchars((string) $anio) . ': ' . number_format($val, 0, ',', '.') . ' eventos</title></rect>'
              . '<text x="' . round($x + $bw / 2, 1) . '" y="' . round($y - 5, 1) . '" text-anchor="middle" '
              . 'font-size="11" font-weight="700" fill="#374151">' . number_format($val, 0, ',', '.') . '</text>'
              . '<text x="' . round($x + $bw / 2, 1) . '" y="' . ($pt + $gh + 16) . '" text-anchor="middle" '
              . 'font-size="11" fill="#4b5768">' . htmlspecialchars((string) $anio) . '</text>';
        // franja del ENSO
        $oni = $oniAnual[(int) $anio] ?? null;
        if ($oni !== null) {
            $c = $oni >= 0.5 ? '#ea580c' : ($oni <= -0.5 ? '#0891b2' : '#cbd5e1');
            $et = $oni >= 0.5 ? 'Niño' : ($oni <= -0.5 ? 'Niña' : 'neutral');
            $svg .= '<rect x="' . round($pl + $paso * $i + 3, 1) . '" y="' . ($pt + $gh + 24) . '" '
                  . 'width="' . round($paso - 6, 1) . '" height="9" rx="4" fill="' . $c . '">'
                  . '<title>ONI ' . number_format($oni, 2, ',', '.') . ' · ' . $et . '</title></rect>'
                  . '<text x="' . round($pl + $paso * $i + $paso / 2, 1) . '" y="' . ($pt + $gh + 46) . '" '
                  . 'text-anchor="middle" font-size="10" fill="#6b7280">' . $et . '</text>';
        }
        $i++;
    }
    $svg .= '</svg>';

    return $svg;
}
?>
<style>
    .fen-estado{border-radius:16px;padding:1.1rem 1.25rem;color:#fff;display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between;margin-bottom:1rem}
    .fen-estado--nino{background:linear-gradient(135deg,#9a3412,#ea580c)}
    .fen-estado--nina{background:linear-gradient(135deg,#1e3a8a,#0891b2)}
    .fen-estado--neutral{background:linear-gradient(135deg,#334155,#64748b)}
    .fen-estado h3{font-size:1.15rem;font-weight:800;margin:0 0 .2rem}
    .fen-estado small{opacity:.9;font-size:.82rem}
    .fen-estado__oni{background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);border-radius:14px;padding:.6rem 1rem;text-align:center;min-width:132px}
    .fen-estado__oni b{display:block;font-size:1.75rem;line-height:1.1;font-weight:800}
    .fen-estado__oni span{font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;opacity:.9}
    .fen-subnav{display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1rem}
    .fen-subnav button{border:1px solid #dce4f2;background:#fff;color:#2f3b50;padding:.5rem .95rem;border-radius:10px;font-size:.85rem;font-weight:600;cursor:pointer;transition:all .18s}
    .fen-subnav button:hover{border-color:var(--obs-color,#1f6b45);color:var(--obs-color,#1f6b45)}
    .fen-subnav button.active{background:var(--obs-color,#1f6b45);border-color:var(--obs-color,#1f6b45);color:#fff}
    .fen-pane{display:none}
    .fen-pane.active{display:block}
    .fen-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:.75rem;margin:.9rem 0}
    .fen-kpi{background:#f8fafc;border:1px solid #e6ecf6;border-radius:12px;padding:.85rem .95rem}
    .fen-kpi b{display:block;font-size:1.5rem;font-weight:800;color:var(--obs-color,#1f6b45);line-height:1.1}
    .fen-kpi span{font-size:.78rem;color:#5d6b80}
    .fen-lista{list-style:none;padding:0;margin:.4rem 0 0}
    .fen-lista li{display:flex;justify-content:space-between;gap:.75rem;padding:.35rem 0;border-bottom:1px dashed #e6ecf6;font-size:.87rem}
    .fen-lista li:last-child{border-bottom:none}
    .fen-lista li b{color:var(--obs-color,#1f6b45)}
    #fenMapaAgua{width:100%;height:540px;border-radius:14px;border:1px solid #e6ecf6;background:#eef2f7;z-index:0}
    .fen-map-tools{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:.6rem}
    .fen-map-tools select,.fen-map-tools input{font-size:.85rem;padding:.35rem .55rem;border:1px solid #dce4f2;border-radius:9px}
    /* Barra de capas: cada interruptor lleva el color con el que se dibuja esa
       capa en el mapa, para poder relacionarlos sin leer la leyenda. */
    .fen-capas{background:#f6f9ff;border:1px solid #e3ebfa;border-radius:12px;padding:.5rem .7rem;gap:.75rem}
    .fen-capas .form-check{padding-left:2.4rem}
    .fen-capas .form-check-input{margin-left:-2.4rem;cursor:pointer}
    .fen-capas .form-check-label{cursor:pointer;white-space:nowrap}
    .fen-capa-punto{display:inline-block;width:.6rem;height:.6rem;border-radius:50%;
        margin-right:.3rem;vertical-align:middle;border:1px solid rgba(0,0,0,.25)}
    .fen-capa-cuenta{color:#64748b;font-variant-numeric:tabular-nums}
    .fen-capas .form-check-input:not(:checked)+.form-check-label{opacity:.55}
    /* En pantallas angostas los seis interruptores apilados ocupaban 340 px de
       alto y empujaban el mapa fuera de la vista: van de a dos por fila. */
    @media (max-width:575.98px){
        .fen-capas{display:grid;grid-template-columns:repeat(2,1fr);gap:.4rem .5rem}
        .fen-capas>span:first-child{grid-column:1 / -1}
        .fen-capas .form-check-label{white-space:normal}
        .fen-capas .btn{grid-column:span 1;margin-left:0 !important}
    }
    .fen-leyenda{display:flex;flex-wrap:wrap;gap:.9rem;margin-top:.6rem;font-size:.8rem;color:#4b5768}
    .fen-leyenda i{width:12px;height:12px;border-radius:50%;display:inline-block;margin-right:.3rem;vertical-align:-1px}
    .fen-form{background:#f8fafc;border:1px solid #e6ecf6;border-radius:14px;padding:1rem}
    .fen-form label{font-size:.8rem;font-weight:600;color:#3b4759;margin-bottom:.2rem;display:block}
    .fen-form .form-control,.fen-form .form-select{font-size:.88rem}
    .fen-dir-tools{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:.5rem}
    .fen-dir-busca{position:relative;flex:1 1 320px;max-width:440px}
    .fen-dir-busca i{position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:.85rem}
    .fen-dir-busca input{padding-left:2.1rem;font-size:.9rem}
    .fen-dir-tools .form-select{width:auto;min-width:190px;font-size:.88rem}
    .fen-dir-lista{display:grid;grid-template-columns:repeat(auto-fill,minmax(330px,1fr));gap:.75rem}
    .fen-dir-card{background:#fff;border:1px solid #e6ecf6;border-radius:14px;padding:.9rem 1rem;box-shadow:0 3px 12px rgba(2,6,23,.05)}
    .fen-dir-card h6{font-size:1rem;font-weight:800;color:#132033;margin:0 0 .15rem;display:flex;align-items:center;gap:.45rem;flex-wrap:wrap}
    .fen-dir-prov{font-size:.76rem;color:#5d6b80;margin-bottom:.6rem}
    .fen-badge{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;border-radius:999px;padding:.15rem .5rem}
    .fen-badge--propia{background:#dcfce7;color:#166534}
    .fen-badge--apoyo{background:#fef3c7;color:#92400e}
    .fen-op{display:flex;gap:.6rem;align-items:flex-start;padding:.45rem 0;border-top:1px dashed #eef2f7}
    .fen-op:first-of-type{border-top:none}
    .fen-op__n{width:22px;height:22px;border-radius:50%;background:rgba(220,38,38,.12);color:#b91c1c;font-size:.72rem;font-weight:800;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;margin-top:.1rem}
    .fen-op__cuerpo{font-weight:600;font-size:.88rem;color:#1f2937;line-height:1.25}
    .fen-op__sede{font-size:.76rem;color:#6b7280}
    .fen-op__tel{display:inline-flex;flex-wrap:wrap;gap:.35rem;margin-top:.15rem}
    .fen-op__tel a{font-size:.82rem;font-weight:700;color:#b91c1c;text-decoration:none;background:rgba(220,38,38,.08);border-radius:8px;padding:.1rem .45rem}
    .fen-op__tel a:hover{background:rgba(220,38,38,.16)}
    .fen-bomberos-item{display:flex;gap:.75rem;align-items:flex-start;padding:.7rem .2rem;border-bottom:1px solid #eef2f7}
    .fen-bomberos-item:last-child{border-bottom:none}
    .fen-bomberos-item .fb-ico{width:38px;height:38px;border-radius:10px;background:rgba(220,38,38,.1);color:#dc2626;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto}
    .fen-figura{margin:1.1rem 0 0;background:#fff;border:1px solid #e6ecf6;border-radius:14px;padding:.9rem 1rem}
    .fen-figura figcaption{margin-bottom:.5rem}
    .fen-figura figcaption strong{display:block;font-size:.9rem;color:#1f2937}
    .fen-figura figcaption span{font-size:.78rem;color:#6b7280}
    .fen-svg{width:100%;height:auto;display:block}
    .fen-fuente{margin-top:1.1rem;background:#f8fafc;border:1px solid #e6ecf6;border-left:4px solid var(--obs-color,#1f6b45);border-radius:12px;padding:.9rem 1.05rem}
    .fen-fuente h5{font-size:.85rem;font-weight:700;color:#1f2937;margin:0 0 .5rem}
    .fen-fuente p{font-size:.82rem;color:#4b5768;margin-bottom:.5rem}
    .fen-fuente ul{margin:0 0 .6rem;padding-left:1.1rem}
    .fen-fuente li{font-size:.82rem;color:#4b5768;margin-bottom:.3rem}
    .fen-sin-focos{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:10px;padding:.55rem .8rem;font-size:.84rem;margin-bottom:.6rem}
    .fen-aviso{background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;border-radius:12px;padding:.7rem .9rem;font-size:.84rem}
    @media (max-width:575.98px){#fenMapaAgua{height:420px}}
    /* Modo del mapa: en vivo (últimos días) o histórico (cualquier periodo desde 2020). */
    .fen-rec__resumen{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:.6rem;align-items:stretch}
    .fen-rec__fechas[hidden]{display:none!important}
    .fen-rec .form-select{min-width:8rem;padding-right:2rem}
    .fen-rec .form-range{flex:1 1 220px;width:auto;min-width:200px}
    .fen-rec__periodo{display:flex;align-items:center;font-weight:800;font-size:1.05rem;color:#132033;min-width:13rem}
    .fen-rec__dato{background:#f6f9ff;border:1px solid #e3ebfa;border-radius:10px;padding:.35rem .7rem;min-width:8rem}
    .fen-rec__dato b{display:block;font-size:1.25rem;font-weight:800;color:#9a3412;line-height:1.2}
    .fen-rec__dato span{font-size:.75rem;color:#4b5768}
    .fen-rec__fig{margin:.6rem 0 0}
    .fen-rec__fig figcaption{font-size:.78rem;font-weight:700;color:#374151;margin-bottom:.15rem}
    .fen-rec__fig svg{width:100%;height:72px;display:block;background:#fff;border:1px solid #e6ecf6;border-radius:8px;cursor:pointer}
    .fen-rec__eje{display:flex;justify-content:space-between;gap:.5rem;flex-wrap:wrap;font-size:.72rem;color:#6b7280;margin-top:.15rem}
    .fen-rec__ficha{border:1px solid #cfe3d6;background:#f7fbf8;border-radius:12px;padding:.8rem .9rem;margin-top:.8rem}
    .fen-rec__cab{display:flex;justify-content:space-between;gap:.6rem;flex-wrap:wrap;align-items:flex-start}
    .fen-rec__cab h5{font-weight:800;margin:0;color:#132033}
    .fen-rec__cab span{font-size:.8rem;color:#5d6b80}
    .fen-rec__bloques{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:.7rem;margin-top:.6rem}
    .fen-rec__bloques>div{background:#fff;border:1px solid #e6ecf6;border-radius:10px;padding:.55rem .7rem;font-size:.83rem}
    .fen-rec__bloques h6{font-size:.72rem;font-weight:800;text-transform:uppercase;color:#5d6b80;margin-bottom:.3rem}
    .fen-rec__bloques ul{margin:.3rem 0;padding-left:1.1rem}
    .fen-cat{border:1px solid #e6ecf6;border-radius:10px;padding:.5rem .75rem;margin-bottom:.4rem;background:#fff}
    .fen-cat summary{cursor:pointer;display:flex;justify-content:space-between;gap:.75rem;font-size:.9rem}
    .fen-cat summary::before{content:'▸';color:#5d6b80}
    .fen-cat[open] summary::before{content:'▾'}
    .fen-cat summary span{flex:1}
    .fen-cat p{margin-top:.4rem;color:#4b5768}
    .fen-cat__prov{display:flex;flex-wrap:wrap;gap:.3rem;align-items:center;padding:.3rem 0;border-top:1px dashed #eef2f7}
    .fen-cat__prov span{font-size:.72rem;font-weight:800;text-transform:uppercase;color:#5d6b80;min-width:8rem}
    .fen-cat__prov button{border:1px solid #cfe3d6;background:#f7fbf8;border-radius:999px;font-size:.78rem;padding:.1rem .6rem;cursor:pointer;color:#14532d}
    .fen-cat__prov button:hover,.fen-cat__prov button:focus-visible{background:#dcfce7}
    .fen-modo{display:flex;flex-wrap:wrap;gap:.5rem .75rem;align-items:center;margin-bottom:.6rem}
    .fen-modo .btn-group .btn{font-weight:600}
    .fen-modo .btn-check:checked+.btn{background:var(--obs-color,#1f6b45);border-color:var(--obs-color,#1f6b45);color:#fff}
    .fen-modo .btn-outline-secondary{color:#2f3b50;border-color:#cfd8e6}
    .fen-modo__nota{font-size:.8rem;color:#5d6b80}
    .fen-hist{background:#fffaf5;border:1px solid #fde3c8;border-radius:12px;padding:.7rem .8rem;margin-bottom:.6rem}
    .fen-hist__fila{display:flex;flex-wrap:wrap;gap:.45rem .7rem;align-items:flex-end}
    .fen-hist__fila+.fen-hist__fila{margin-top:.55rem}
    .fen-hist__campo label{display:block;font-size:.72rem;font-weight:700;color:#5d6b80;text-transform:uppercase;letter-spacing:.03em;margin-bottom:.1rem}
    .fen-hist__campo select,.fen-hist__campo input{font-size:.85rem;padding:.3rem .5rem;border:1px solid #dce4f2;border-radius:9px;background:#fff;min-height:34px}
    .fen-hist__rapidos .btn{font-size:.8rem;border-radius:999px}
    .fen-hist__resumen{font-size:.86rem;color:#1f2937;margin:.55rem 0 .3rem}
    .fen-hist__resumen b{color:#b91c1c}
    .fen-hist__top{display:inline-flex;flex-wrap:wrap;gap:.3rem;margin-left:.2rem}
    .fen-hist__top button{border:1px solid #fecaca;background:#fff;color:#7f1d1d;border-radius:999px;font-size:.76rem;padding:.08rem .5rem;cursor:pointer}
    .fen-hist__top button:hover,.fen-hist__top button:focus-visible{background:#fee2e2}
    .fen-hist__graf{position:relative;background:#fff;border:1px solid #f1e4d6;border-radius:10px;padding:.35rem .4rem .1rem}
    .fen-hist__graf svg{width:100%;height:auto;display:block}
    .fen-hist__graf .barra{cursor:pointer;outline:none}
    .fen-hist__graf .barra rect.fondo{fill:transparent}
    .fen-hist__graf .barra:hover rect.valor,.fen-hist__graf .barra:focus-visible rect.valor{fill:#7f1d1d}
    .fen-hist__graf .barra:focus-visible rect.fondo{fill:#fee2e2}
    .fen-hist__graf-pie{display:flex;flex-wrap:wrap;justify-content:space-between;gap:.4rem;font-size:.75rem;color:#6b7280;margin-top:.2rem}
    .fen-comp-vivo{font-size:.82rem;color:#374151;background:#f6f9ff;border:1px solid #e3ebfa;border-radius:10px;padding:.45rem .7rem;margin:-.2rem 0 .6rem}
    .fen-comp{margin-top:.6rem;background:#fff;border:1px solid #f1e4d6;border-radius:10px;padding:.6rem .7rem}
    .fen-comp h5{font-size:.86rem;font-weight:800;color:#1f2937;margin:0 0 .45rem}
    .fen-comp__kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.45rem}
    .fen-comp__kpi{background:#fffaf5;border:1px solid #fde3c8;border-radius:9px;padding:.4rem .55rem}
    .fen-comp__kpi b{display:block;font-size:1.05rem;font-weight:800;color:#9a3412;line-height:1.15}
    .fen-comp__kpi span{font-size:.74rem;color:#5d6b80}
    .fen-comp__nota{font-size:.75rem;color:#6b7280;margin:.45rem 0 .2rem}
    .fen-comp svg{width:100%;height:auto;display:block}
    .fen-hist__leyenda{display:flex;flex-wrap:wrap;gap:.8rem;font-size:.76rem;color:#4b5768;margin-top:.35rem}
    .fen-hist__leyenda i{width:11px;height:11px;border-radius:50%;display:inline-block;margin-right:.3rem;vertical-align:-1px}
    @media (max-width:575.98px){
        .fen-modo .btn-group{width:100%}
        .fen-modo .btn-group .btn{flex:1 1 50%;font-size:.8rem}
        .fen-hist__campo{flex:1 1 45%}
        .fen-hist__campo select,.fen-hist__campo input{width:100%}
    }
</style>

<article class="content-card">
    <h3>Fenómenos en Boyacá</h3>
    <p class="small text-muted mb-3">
        Seguimiento a la variabilidad climática de El Niño y La Niña, y a las novedades
        que estos fenómenos dejan en el territorio. Incluye un mapa de calor con las
        emergencias registradas, el reporte ciudadano de alertas y el directorio de
        bomberos por municipio.
    </p>

    <div class="fen-estado fen-estado--<?= htmlspecialchars($fenFaseActual) ?>">
        <div>
            <h3><?= htmlspecialchars((string) $fenEnso['estado']) ?></h3>
            <small>
                <?php if ($fenEnso['periodo']): ?>
                    Último trimestre calculado: <strong><?= htmlspecialchars((string) $fenEnso['periodo']) ?></strong> ·
                <?php endif; ?>
                <?= htmlspecialchars((string) $fenEnso['fuente']) ?>
            </small>
        </div>
        <div class="fen-estado__oni">
            <b><?= $fenEnso['oni'] !== null ? number_format((float) $fenEnso['oni'], 2, ',', '.') : '—' ?></b>
            <span>Índice ONI (°C)</span>
        </div>
    </div>
    <p class="small text-muted">
        El índice ONI mide la diferencia de temperatura del océano Pacífico frente a su promedio.
        Por encima de <strong>+0,5&nbsp;°C</strong> se declara El Niño y por debajo de <strong>−0,5&nbsp;°C</strong>, La Niña.
        <a href="<?= htmlspecialchars((string) $fenEnso['url']) ?>" target="_blank" rel="noopener">Ver la fuente oficial</a>.
    </p>

    <div class="fen-subnav" role="tablist">
        <button type="button" class="active" data-fen="nino"><i class="fa-solid fa-sun me-1" aria-hidden="true"></i> Fenómeno de El Niño</button>
        <button type="button" data-fen="nina"><i class="fa-solid fa-cloud-showers-heavy me-1" aria-hidden="true"></i> Fenómeno de La Niña</button>
        <button type="button" data-fen="agua"><i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i> Mapa integrado</button>
        <button type="button" data-fen="bomberos"><i class="fa-solid fa-truck-medical me-1" aria-hidden="true"></i> Directorio de bomberos</button>
    </div>

    <?php
    /* ---------------------------------------------------------------- El Niño */
    $r = $fenResumen['nino'];
    ?>
    <section class="fen-pane active" id="fen-nino">
        <h4 class="h6 fw-bold">¿Qué es el fenómeno de El Niño?</h4>
        <p class="small">
            El Niño es la fase cálida de la variabilidad climática del océano Pacífico tropical.
            Cuando ocurre, en la mayor parte del territorio colombiano <strong>llueve menos de lo
            normal y sube la temperatura</strong>. En Boyacá eso se traduce en temporadas secas más
            largas e intensas, con mayor riesgo de incendios de la cobertura vegetal, disminución
            de los caudales, desabastecimiento de agua en acueductos rurales y afectación de
            cultivos y pastos. Las heladas de la madrugada también se hacen más frecuentes en el
            altiplano, porque los cielos despejados dejan escapar el calor del suelo.
        </p>
        <div class="fen-grid">
            <div class="fen-kpi"><b><?= number_format($r['eventos'], 0, ',', '.') ?></b><span>Emergencias registradas asociadas a condiciones secas</span></div>
            <div class="fen-kpi"><b><?= (int) $r['municipios'] ?></b><span>Municipios con al menos un evento</span></div>
            <div class="fen-kpi"><b><?= number_format((int) ($fenTot['tipos']['Incendio de cobertura vegetal'] ?? 0), 0, ',', '.') ?></b><span>Incendios de la cobertura vegetal</span></div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <h5 class="h6 fw-bold">Municipios con más eventos</h5>
                <ul class="fen-lista">
                    <?php foreach ($r['top'] as $mun => $n): ?>
                        <li><span><?= htmlspecialchars((string) $mun) ?></span> <b><?= (int) $n ?></b></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-6">
                <h5 class="h6 fw-bold">Tipo de novedad</h5>
                <ul class="fen-lista">
                    <?php foreach ($r['tipos'] as $t => $n): ?>
                        <li><span><?= htmlspecialchars((string) $t) ?></span> <b><?= number_format((int) $n, 0, ',', '.') ?></b></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php $g = fen_grafica($fenAniosFen['nino'] ?? [], '#ea580c', $fenOniAnual, 'Emergencias asociadas a condiciones secas por año'); ?>
        <?php if ($g !== ''): ?>
        <figure class="fen-figura">
            <figcaption>
                <strong>Emergencias asociadas a condiciones secas, por año</strong>
                <span>La franja inferior indica la fase del ENSO de cada año, según el promedio anual del índice ONI.</span>
            </figcaption>
            <?= $g ?>
        </figure>
        <?php endif; ?>
        <div class="fen-fuente">
            <h5><i class="fa-solid fa-database me-1" aria-hidden="true"></i> De dónde salen estos datos</h5>
            <p>
                Las cifras de esta sección no son estimaciones: son el conteo de los eventos
                efectivamente registrados por las entidades oficiales entre 2019 y 2025, descargados
                de sus portales de datos abiertos y clasificados por tipo de evento.
            </p>
            <ul>
                <?php foreach (($fenHist['fuentes'] ?? []) as $fu):
                    $clave = strpos($fu['nombre'], 'UNGRD') !== false ? 'UNGRD'
                           : (strpos($fu['nombre'], 'CORPOBOYAC') !== false ? 'CORPOBOYACÁ' : 'CDGRD Boyacá');
                    $n = (int) ($fenPorFuente[$clave] ?? 0);
                ?>
                    <li>
                        <a href="<?= htmlspecialchars((string) $fu['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars((string) $fu['nombre']) ?></a>
                        — <?= htmlspecialchars((string) $fu['detalle']) ?><?php if ($n > 0): ?>
                            · <strong><?= number_format($n, 0, ',', '.') ?></strong> eventos<?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <li>
                    <a href="<?= htmlspecialchars((string) $fenEnso['url']) ?>" target="_blank" rel="noopener">NOAA · Climate Prediction Center</a>
                    — índice ONI, usado para clasificar la fase del ENSO de cada año.
                </li>
            </ul>
            <p class="mb-0">
                La asignación de cada evento a El Niño o a La Niña se hace por el <em>tipo</em> de evento
                (los incendios, la sequía, el desabastecimiento y las heladas se asocian a condiciones secas;
                las inundaciones, los movimientos en masa, los vendavales y las crecientes, al exceso de lluvia),
                no por la fecha. Es una clasificación temática, no una atribución causal:
                un incendio puede ocurrir en un año de La Niña.
                <?php if (!empty($fenHist['generado'])): ?>
                    Datos descargados el <?= htmlspecialchars((string) $fenHist['generado']) ?>.
                <?php endif; ?>
            </p>
        </div>
        <p class="small text-muted mt-3 mb-0">
            <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>
            Qué hacer: evitar quemas abiertas, reportar cualquier conato en el mapa de novedades o
            a la línea <strong>119</strong>, y seguir las recomendaciones de ahorro de agua del
            prestador del servicio en su municipio.
        </p>
    </section>

    <?php
    /* ---------------------------------------------------------------- La Niña */
    $r = $fenResumen['nina'];
    ?>
    <section class="fen-pane" id="fen-nina">
        <h4 class="h6 fw-bold">¿Qué es el fenómeno de La Niña?</h4>
        <p class="small">
            La Niña es la fase fría del mismo ciclo y produce el efecto contrario:
            <strong>lluvias por encima de lo normal</strong> durante varios meses. En Boyacá aumentan
            las inundaciones en las zonas bajas y riberas, los movimientos en masa y deslizamientos
            en las vías de montaña, las crecientes súbitas de quebradas y los vendavales que
            destechan viviendas. El suelo saturado sostiene el riesgo durante semanas, incluso
            después de que cesan las lluvias fuertes.
        </p>
        <div class="fen-grid">
            <div class="fen-kpi"><b><?= number_format($r['eventos'], 0, ',', '.') ?></b><span>Emergencias registradas asociadas a exceso de lluvia</span></div>
            <div class="fen-kpi"><b><?= (int) $r['municipios'] ?></b><span>Municipios con al menos un evento</span></div>
            <div class="fen-kpi"><b><?= number_format((int) ($fenTot['tipos']['Movimiento en masa'] ?? 0), 0, ',', '.') ?></b><span>Movimientos en masa y deslizamientos</span></div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <h5 class="h6 fw-bold">Municipios con más eventos</h5>
                <ul class="fen-lista">
                    <?php foreach ($r['top'] as $mun => $n): ?>
                        <li><span><?= htmlspecialchars((string) $mun) ?></span> <b><?= (int) $n ?></b></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-6">
                <h5 class="h6 fw-bold">Tipo de novedad</h5>
                <ul class="fen-lista">
                    <?php foreach ($r['tipos'] as $t => $n): ?>
                        <li><span><?= htmlspecialchars((string) $t) ?></span> <b><?= number_format((int) $n, 0, ',', '.') ?></b></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php $g = fen_grafica($fenAniosFen['nina'] ?? [], '#0891b2', $fenOniAnual, 'Emergencias asociadas a lluvias por año'); ?>
        <?php if ($g !== ''): ?>
        <figure class="fen-figura">
            <figcaption>
                <strong>Emergencias asociadas a exceso de lluvias, por año</strong>
                <span>La franja inferior indica la fase del ENSO de cada año, según el promedio anual del índice ONI.</span>
            </figcaption>
            <?= $g ?>
        </figure>
        <?php endif; ?>
        <div class="fen-fuente">
            <h5><i class="fa-solid fa-database me-1" aria-hidden="true"></i> De dónde salen estos datos</h5>
            <p>
                Las cifras de esta sección no son estimaciones: son el conteo de los eventos
                efectivamente registrados por las entidades oficiales entre 2019 y 2025, descargados
                de sus portales de datos abiertos y clasificados por tipo de evento.
            </p>
            <ul>
                <?php foreach (($fenHist['fuentes'] ?? []) as $fu):
                    $clave = strpos($fu['nombre'], 'UNGRD') !== false ? 'UNGRD'
                           : (strpos($fu['nombre'], 'CORPOBOYAC') !== false ? 'CORPOBOYACÁ' : 'CDGRD Boyacá');
                    $n = (int) ($fenPorFuente[$clave] ?? 0);
                ?>
                    <li>
                        <a href="<?= htmlspecialchars((string) $fu['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars((string) $fu['nombre']) ?></a>
                        — <?= htmlspecialchars((string) $fu['detalle']) ?><?php if ($n > 0): ?>
                            · <strong><?= number_format($n, 0, ',', '.') ?></strong> eventos<?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <li>
                    <a href="<?= htmlspecialchars((string) $fenEnso['url']) ?>" target="_blank" rel="noopener">NOAA · Climate Prediction Center</a>
                    — índice ONI, usado para clasificar la fase del ENSO de cada año.
                </li>
            </ul>
            <p class="mb-0">
                La asignación de cada evento a El Niño o a La Niña se hace por el <em>tipo</em> de evento
                (los incendios, la sequía, el desabastecimiento y las heladas se asocian a condiciones secas;
                las inundaciones, los movimientos en masa, los vendavales y las crecientes, al exceso de lluvia),
                no por la fecha. Es una clasificación temática, no una atribución causal:
                un incendio puede ocurrir en un año de La Niña.
                <?php if (!empty($fenHist['generado'])): ?>
                    Datos descargados el <?= htmlspecialchars((string) $fenHist['generado']) ?>.
                <?php endif; ?>
            </p>
        </div>
        <p class="small text-muted mt-3 mb-0">
            <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>
            Qué hacer: no cruzar corrientes crecidas, atender los cierres viales, reportar
            deslizamientos en el mapa de novedades y llamar a la línea <strong>123</strong> ante
            una emergencia en curso.
        </p>
    </section>

    <?php /* ------------------------------------------------------ Mapa de calor */ ?>
    <?php /* ----------------------------------------------------- Estado del agua */ ?>
    <section class="fen-pane" id="fen-agua">
        <h4 class="h6 fw-bold">¿Cuánta agua tiene hoy Boyacá?</h4>
        <p class="small">
            El agua es el termómetro de El Niño y de La Niña: cuando el fenómeno cálido se
            instala bajan los caudales y los acueductos rurales empiezan a racionar, y cuando
            llega La Niña los ríos suben y se desbordan. Esta sección toma en tiempo real el
            <strong>volumen del embalse</strong>, el <strong>nivel de los ríos</strong> y el
            <strong>riesgo de desabastecimiento de cada municipio</strong>, para saber dónde hay
            capacidad de agua y dónde conviene anticipar medidas.
        </p>

        <?php if (!$agua['hay_datos']): ?>
            <div class="fen-aviso mb-3">
                <strong>Las fuentes del IDEAM no respondieron.</strong>
                La sección vuelve a mostrar los datos apenas se restablezca la conexión con el
                visor FEWS. Consulte mientras tanto
                <a href="<?= htmlspecialchars(AGUA_VISOR) ?>" target="_blank" rel="noopener">el visor oficial</a>.
            </div>
        <?php else: ?>

        <div class="fen-grid">
            <?php if ($aguaEmbalse !== null && $aguaEmbalse['pct'] !== null): ?>
                <div class="fen-kpi">
                    <b><?= number_format((float) $aguaEmbalse['pct'], 1, ',', '.') ?>&nbsp;%</b>
                    <span>Volumen útil del embalse La Esmeralda (Chivor), el único de Boyacá
                        en el sistema nacional<?= $agua['embalses']['promedio_pais'] !== null
                            ? '. El promedio del país está en ' . number_format((float) $agua['embalses']['promedio_pais'], 1, ',', '.') . ' %'
                            : '' ?></span>
                </div>
            <?php endif; ?>
            <div class="fen-kpi">
                <b><?= (int) $agua['estaciones_alerta'] ?></b>
                <span>Estaciones de nivel en alerta, de
                    <?= (int) $agua['estaciones_con_dato'] ?> con lectura reciente en Boyacá<?php
                    $aguaNac = $agua['nivel_nacional'] ?? null;
                    if ($aguaNac && $aguaNac['con_dato'] > 0 && $agua['estaciones_con_dato'] > 0): ?>
                        (<?= number_format((float) $agua['estaciones_pct_alerta'], 1, ',', '.') ?>&nbsp;%).
                        En Colombia: <?= (int) $aguaNac['en_alerta'] ?> de <?= (int) $aguaNac['con_dato'] ?>
                        (<?= number_format((float) $aguaNac['pct_alerta'], 1, ',', '.') ?>&nbsp;%)<?php endif; ?></span>
            </div>
            <div class="fen-kpi">
                <b><?= (int) $agua['municipios_seco'] ?></b>
                <span>Municipios con riesgo de desabastecimiento en temporada seca,
                    de <?= (int) $agua['municipios_total'] ?></span>
            </div>
            <?php if ($agua['vhi']['municipios']): ?>
                <div class="fen-kpi">
                    <b><?= (int) $agua['vhi_estres'] ?></b>
                    <span>Municipios con estrés de la vegetación por sequía (índice VHI
                        de la NOAA, semana del <?= htmlspecialchars($agua['vhi']['corte']) ?>)</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="fen-map-tools">
            <label class="mb-0 small fw-semibold" for="aguaCapa">Ver en el mapa</label>
            <select id="aguaCapa" class="form-select form-select-sm" style="width:auto">
                <option value="desabastecimiento">Riesgo de desabastecimiento de agua</option>
                <?php if ($agua['vhi']['municipios']): ?>
                    <option value="vhi">Sequía agrícola · índice VHI (satélite)</option>
                <?php endif; ?>
                <option value="emergencias">Emergencias registradas 2019-2025</option>
            </select>

            <label class="mb-0 small fw-semibold" for="aguaProvincia">Provincia</label>
            <select id="aguaProvincia" class="form-select form-select-sm" style="width:auto">
                <option value="">Todas</option>
            </select>

            <label class="mb-0 small fw-semibold" for="aguaMunicipio">Municipio</label>
            <select id="aguaMunicipio" class="form-select form-select-sm" style="width:auto">
                <option value="">Todos (123)</option>
            </select>

            <label class="mb-0 small fw-semibold" for="aguaSeveridad">Mostrar</label>
            <select id="aguaSeveridad" class="form-select form-select-sm" style="width:auto">
                <option value="">Todos los municipios</option>
                <option value="alerta">Solo los que están en alerta</option>
            </select>

            <button type="button" class="btn btn-sm btn-danger ms-auto" id="fenBtnReportar">
                <i class="fa-solid fa-triangle-exclamation me-1" aria-hidden="true"></i> Reportar una alerta
            </button>
        </div>

        <?php
        /* Modo del mapa. «En vivo» es lo de siempre: los focos de los últimos
           días que se consultan a NASA FIRMS en el momento. «Histórico» lee
           los focos guardados en la base de datos (tabla fen_focos_historico,
           desde 2020) y deja elegir año, mes o un rango de días. */
        ?>
        <div class="fen-modo">
            <span class="small fw-semibold" id="fenModoTitulo">¿Qué periodo ver?</span>
            <div class="btn-group btn-group-sm" role="radiogroup" aria-labelledby="fenModoTitulo">
                <input type="radio" class="btn-check" name="fenModo" id="fenModoVivo" value="vivo" checked autocomplete="off">
                <label class="btn btn-outline-secondary" for="fenModoVivo">
                    <i class="fa-solid fa-satellite-dish me-1" aria-hidden="true"></i> En vivo (últimos días)
                </label>
                <input type="radio" class="btn-check" name="fenModo" id="fenModoHist" value="historico" autocomplete="off">
                <label class="btn btn-outline-secondary" for="fenModoHist">
                    <i class="fa-solid fa-clock-rotate-left me-1" aria-hidden="true"></i> Histórico
                </label>
            </div>
            <span class="fen-modo__nota" id="fenModoNota">Focos de calor de los últimos 3 días, consultados a NASA FIRMS cada 30 minutos.</span>
        </div>
        <p class="fen-comp-vivo" id="fenCompVivo" hidden aria-live="polite"></p>

        <div class="fen-hist" id="fenHist" hidden>
            <div class="fen-hist__fila">
                <div class="fen-hist__campo">
                    <label for="fenHistAnio">Año</label>
                    <select id="fenHistAnio"></select>
                </div>
                <div class="fen-hist__campo">
                    <label for="fenHistMes">Mes</label>
                    <select id="fenHistMes">
                        <option value="">Todo el año</option>
                        <?php foreach (['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto',
                                        'septiembre', 'octubre', 'noviembre', 'diciembre'] as $i => $mes): ?>
                            <option value="<?= $i + 1 ?>"><?= ucfirst($mes) ?></option>
                        <?php endforeach; ?>
                        <option value="otro" hidden>Rango a la medida</option>
                    </select>
                </div>
                <div class="fen-hist__campo">
                    <label for="fenHistDesde">Desde el día</label>
                    <input type="date" id="fenHistDesde">
                </div>
                <div class="fen-hist__campo">
                    <label for="fenHistHasta">Hasta el día</label>
                    <input type="date" id="fenHistHasta">
                </div>
                <div class="fen-hist__campo">
                    <label for="fenHistMun">Municipio</label>
                    <select id="fenHistMun"><option value="">Todo Boyacá</option></select>
                </div>
            </div>
            <div class="fen-hist__fila fen-hist__rapidos" role="group" aria-label="Accesos rápidos al periodo">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-rapido="mes">Último mes</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-rapido="seca"
                        title="De diciembre del año anterior a marzo del año elegido">Temporada seca (dic–mar)</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-rapido="anio">Año completo</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-rapido="todo">Todo el archivo</button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="fenHistPlay"
                        aria-pressed="false" title="Recorre el periodo elegido mes a mes en el mapa">
                    <i class="fa-solid fa-play me-1" aria-hidden="true"></i> <span>Reproducir mes a mes</span>
                </button>
                <div class="form-check form-switch mb-0 ms-sm-auto">
                    <input class="form-check-input" type="checkbox" id="fenHistFijas">
                    <label class="form-check-label small" for="fenHistFijas"
                           title="Hornos de coque, siderúrgicas, cementeras y otras fuentes de calor permanentes que el satélite también detecta">
                        Incluir fuentes fijas (industria)
                    </label>
                </div>
            </div>
            <p class="fen-hist__resumen" id="fenHistResumen" aria-live="polite">Cargando el histórico…</p>
            <figure class="fen-hist__graf mb-0">
                <figcaption class="visually-hidden" id="fenHistGrafTitulo">Focos de calor por periodo</figcaption>
                <div id="fenHistGraf"></div>
                <div class="fen-hist__graf-pie">
                    <span id="fenHistGrafAyuda">Toque una barra para ver ese periodo en el mapa.</span>
                    <button type="button" class="btn btn-link btn-sm p-0" id="fenHistSubir" hidden></button>
                </div>
            </figure>
            <section class="fen-comp" id="fenComp" hidden aria-labelledby="fenCompTitulo">
                <h5 id="fenCompTitulo"><i class="fa-solid fa-scale-balanced me-1" aria-hidden="true"></i> Boyacá frente a Colombia en el periodo</h5>
                <div class="fen-comp__kpis" id="fenCompKpis"></div>
                <figure class="mb-0">
                    <figcaption class="fen-comp__nota" id="fenCompGrafTitulo"></figcaption>
                    <div id="fenCompGraf"></div>
                </figure>
                <p class="fen-comp__nota mb-0" id="fenCompNota"></p>
            </section>
            <div class="fen-hist__leyenda">
                <span><i style="background:#dc2626"></i> Foco de calor (el tamaño indica la potencia)</span>
                <span><i style="background:#ea580c;opacity:.6"></i> Varios focos agrupados en ~5 km (periodos largos)</span>
                <span><i style="background:#78716c"></i> Fuente fija</span>
                <span><i style="background:#2563eb"></i> Evento de NASA EONET</span>
                <span><i style="background:#7c3aed"></i> Reporte ciudadano</span>
            </div>
        </div>

        <?php
        /* Todo lo que se dibuja encima del mapa se enciende y se apaga desde
           aquí. Antes la mitad de los interruptores vivía dentro del mapa, en
           un control de Leaflet plegado que casi nadie abría, y los embalses no
           tenían ninguno: con 123 municipios, 36 estaciones, 47 focos activos y
           hasta 123 círculos de calor encima, el mapa se volvía ilegible y no
           había forma cómoda de quitar nada.

           Arrancan apagadas las capas que más tapan —el calor acumulado, los
           reportes y los bomberos— y encendidas las tres que explican el estado
           del agua, que es de lo que trata el panel. */
        $fenCapas = [
            ['id' => 'aguaVerEmbalses',   'nombre' => 'Embalses',         'color' => '#0ea5e9', 'inicial' => true],
            ['id' => 'aguaVerEstaciones', 'nombre' => 'Estaciones',       'color' => '#16a34a', 'inicial' => true],
            ['id' => 'aguaVerFocos',      'nombre' => 'Focos activos', 'color' => '#dc2626', 'inicial' => true],
            ['id' => 'aguaVerCalor',      'nombre' => 'Calor acumulado',  'color' => '#ea580c', 'inicial' => false],
            ['id' => 'aguaVerReportes',   'nombre' => 'Reportes', 'color' => '#7c3aed', 'inicial' => false],
            ['id' => 'aguaVerBomberos',   'nombre' => 'Bomberos', 'color' => '#0ea5e9', 'inicial' => false],
        ];
        ?>
        <div class="fen-map-tools fen-capas" role="group" aria-label="Capas que se ven en el mapa">
            <span class="small fw-semibold">Capas del mapa</span>
            <?php foreach ($fenCapas as $c): ?>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input fen-capa-check" type="checkbox"
                           id="<?= $c['id'] ?>" <?= $c['inicial'] ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="<?= $c['id'] ?>">
                        <i class="fen-capa-punto" style="background:<?= $c['color'] ?>"></i>
                        <span id="<?= $c['id'] ?>Nombre"><?= htmlspecialchars($c['nombre']) ?></span>
                        <span class="fen-capa-cuenta" id="<?= $c['id'] ?>Cuenta"></span>
                    </label>
                </div>
            <?php endforeach; ?>
            <button type="button" class="btn btn-sm btn-outline-secondary ms-auto" id="aguaCapasNinguna">
                Solo el mapa base
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="aguaCapasTodas">
                Mostrar todas
            </button>
        </div>

        <div class="fen-map-tools" id="aguaFiltrosEmergencia" hidden>
            <label class="mb-0 small fw-semibold" for="fenFiltroFen">Fenómeno</label>
            <select id="fenFiltroFen" class="form-select form-select-sm" style="width:auto">
                <option value="todos">Todos</option>
                <option value="nino">El Niño (sequía e incendios)</option>
                <option value="nina">La Niña (lluvias e inundaciones)</option>
            </select>
            <label class="mb-0 small fw-semibold" for="fenFiltroAnio">Año</label>
            <select id="fenFiltroAnio" class="form-select form-select-sm" style="width:auto">
                <option value="todos">Todos</option>
            </select>
        </div>

        <p class="fen-sin-focos" id="fenSinFocos" style="display:none">
            <i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i>
            Hoy el satélite no detecta focos de calor activos dentro de Boyacá.
            El mapa sigue mostrando el resto de capas y, en gris, los focos
            detectados en departamentos vecinos.
        </p>

        <div class="fen-rec" id="aguaTiempoWrap" hidden>
            <div class="fen-map-tools">
                <label class="mb-0 small fw-semibold" for="aguaPaso">Avanzar por</label>
                <select id="aguaPaso" class="form-select form-select-sm" style="width:auto">
                    <option value="dia">Día</option>
                    <option value="semana" selected>Semana</option>
                    <option value="mes">Mes</option>
                </select>
                <label class="mb-0 small fw-semibold" for="aguaRango">Periodo</label>
                <select id="aguaRango" class="form-select form-select-sm" style="width:auto">
                    <option value="30">Último mes</option>
                    <option value="91">Últimos 3 meses</option>
                    <option value="182">Últimos 6 meses</option>
                    <option value="365">Último año</option>
                    <option value="730" selected>Últimos 2 años</option>
                    <option value="1826">Últimos 5 años</option>
                    <option value="3652">Últimos 10 años</option>
                    <option value="todo">Todo el histórico (desde 2012)</option>
                    <option value="fechas">Elegir fechas…</option>
                </select>
                <span id="aguaFechas" class="d-inline-flex flex-wrap gap-2 align-items-center fen-rec__fechas" hidden>
                    <label class="mb-0 small" for="aguaDesde">Desde</label>
                    <input type="date" id="aguaDesde" class="form-control form-control-sm" style="width:auto">
                    <label class="mb-0 small" for="aguaHasta">Hasta</label>
                    <input type="date" id="aguaHasta" class="form-control form-control-sm" style="width:auto">
                </span>
                <label class="mb-0 small fw-semibold" for="aguaVel">Velocidad</label>
                <select id="aguaVel" class="form-select form-select-sm" style="width:auto">
                    <option value="900">Lenta</option>
                    <option value="450" selected>Normal</option>
                    <option value="180">Rápida</option>
                </select>
            </div>
            <div class="fen-map-tools">
                <button type="button" class="btn btn-sm btn-success" id="aguaPlay">
                    <i class="fa-solid fa-play me-1" aria-hidden="true"></i> Reproducir
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="aguaAntes" aria-label="Periodo anterior">
                    <i class="fa-solid fa-backward-step" aria-hidden="true"></i>
                </button>
                <input type="range" class="form-range flex-grow-1" id="aguaTiempo"
                       min="0" max="0" value="0"
                       aria-label="Periodo que se muestra en el mapa">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="aguaDespues" aria-label="Periodo siguiente">
                    <i class="fa-solid fa-forward-step" aria-hidden="true"></i>
                </button>
                <span class="visually-hidden" id="aguaFecha" aria-live="off"></span>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="aguaHoy">Último dato</button>
            </div>
            <p class="small text-muted mb-2" id="aguaAviso" hidden></p>
            <div class="fen-rec__resumen" id="aguaResumen"></div>
        </div>
        <p class="small text-muted mb-2" id="aguaCargando" hidden>
            <i class="fa-solid fa-circle-notch fa-spin me-1" aria-hidden="true"></i>
            Cargando el histórico…
        </p>

        <div id="fenMapaAgua" role="application"
             aria-label="Mapa del estado del agua en Boyacá"
             data-agua="<?= htmlspecialchars(json_encode([
                 'estaciones' => $agua['estaciones_nivel'],
                 'embalses' => $agua['embalses']['boyaca'],
                 'municipios' => $agua['desabastecimiento'],
                 'vhi' => $agua['vhi']['municipios'],
                 'provincias' => agua_provincias(),
             ], JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>"></div>

        <div class="fen-leyenda" id="aguaLeyDes">
            <span><i style="background:#b45309"></i> Riesgo en temporada seca y húmeda</span>
            <span><i style="background:#f59e0b"></i> Riesgo en temporada seca</span>
            <span><i style="background:#60a5fa"></i> Riesgo en temporada húmeda</span>
            <span><i style="background:#d1fae5"></i> Sin afectación</span>
            <span><i style="background:#16a34a;border-radius:50%"></i> Estación con nivel normal</span>
            <span><i style="background:#dc2626;border-radius:50%"></i> Estación en alerta</span>
            <span><i style="background:#0ea5e9;border-radius:50%"></i> Embalse</span>
            <span><i style="background:#ea580c;border-radius:50%"></i> Focos de calor</span>
        </div>
        <div class="fen-leyenda" id="aguaLeyVhi" style="display:none">
            <span><i style="background:#b91c1c"></i> VHI menor que 20 · sequía severa</span>
            <span><i style="background:#f59e0b"></i> 20 a 40 · estrés moderado</span>
            <span><i style="background:#86efac"></i> 40 a 60 · condición favorable</span>
            <span><i style="background:#15803d"></i> Mayor que 60 · vegetación vigorosa</span>
            <span><i style="background:#ea580c;border-radius:50%"></i> Focos de calor</span>
        </div>
        <div class="fen-leyenda" id="aguaLeyEmerg" style="display:none">
            <span><i style="background:linear-gradient(90deg,#22c55e,#eab308,#ef4444)"></i> Intensidad de emergencias registradas</span>
            <span><i style="background:#dc2626;border-radius:50%"></i> Foco de calor activo hoy</span>
            <span><i style="background:#d1d5db;border-radius:50%"></i> Foco en departamento vecino</span>
            <span><i style="background:#7c3aed;border-radius:50%"></i> Reporte ciudadano</span>
            <span><i style="background:#0ea5e9;border-radius:50%"></i> Cuerpo de bomberos</span>
        </div>
        <p class="small fw-semibold mb-0 mt-1" id="aguaCalorTotal"></p>
        <div class="fen-rec__graf" id="aguaGraf"></div>
        <div class="fen-rec__ficha" id="aguaDetalle" hidden></div>
        <p class="small text-muted mt-2 mb-0" id="fenFuentes"></p>

        <div class="mt-3" id="fenFormWrap" hidden>
            <div class="fen-form">
                <h5 class="h6 fw-bold mb-2"><i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i> Reportar una alerta ambiental</h5>
                <p class="small text-muted">
                    Marque el punto en el mapa o use su ubicación. El reporte llega al equipo de
                    gestión del riesgo para verificación; <strong>no reemplaza la llamada a la línea
                    de emergencias</strong>. Si hay riesgo para la vida llame al <strong>123</strong>
                    o al <strong>119</strong>.
                </p>
                <form id="fenForm" class="row g-2">
                    <div class="col-md-4">
                        <label for="fenTipo">Tipo de alerta</label>
                        <select id="fenTipo" name="tipo" class="form-select form-select-sm" required>
                            <option value="incendio">Incendio de cobertura vegetal</option>
                            <option value="inundacion">Inundación</option>
                            <option value="deslizamiento">Deslizamiento o movimiento en masa</option>
                            <option value="vendaval">Vendaval</option>
                            <option value="desabastecimiento">Desabastecimiento de agua</option>
                            <option value="otro">Otra novedad ambiental</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="fenMunicipio">Municipio</label>
                        <input type="text" id="fenMunicipio" name="municipio" class="form-control form-control-sm" placeholder="Se completa al marcar el punto" readonly>
                        <input type="hidden" id="fenDane" name="municipio_dane">
                        <input type="hidden" id="fenLat" name="lat">
                        <input type="hidden" id="fenLon" name="lon">
                    </div>
                    <div class="col-md-4">
                        <label for="fenReferencia">Vereda o punto de referencia</label>
                        <input type="text" id="fenReferencia" name="referencia" class="form-control form-control-sm" maxlength="200" placeholder="Ej: vereda El Salitre, km 3 vía Tunja">
                    </div>
                    <div class="col-md-8">
                        <label for="fenDescripcion">¿Qué está ocurriendo?</label>
                        <textarea id="fenDescripcion" name="descripcion" class="form-control form-control-sm" rows="2" maxlength="800" required placeholder="Describa lo que observa: extensión aproximada, si hay viviendas cerca, hace cuánto empezó…"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label for="fenContacto">Contacto (opcional)</label>
                        <input type="text" id="fenContacto" name="contacto" class="form-control form-control-sm" maxlength="120" placeholder="Teléfono o correo">
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="fenBtnUbicacion">
                            <i class="fa-solid fa-crosshairs me-1" aria-hidden="true"></i> Usar mi ubicación
                        </button>
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Enviar reporte
                        </button>
                        <span class="small text-muted" id="fenFormMsg"></span>
                    </div>
                </form>
            </div>
        </div>
        <p class="small text-muted mt-2" id="aguaPie">
            El color del municipio indica en qué temporada el IDEAM identificó riesgo de
            desabastecimiento; los puntos son estaciones hidrológicas con su última lectura.
        </p>

        <?php
        // Evolución del embalse: se dibuja en el servidor, como las demás
        // gráficas de la pestaña, para que no dependa de JavaScript.
        $aguaSerie = agua_serie_embalse();
        if (count($aguaSerie['valores']) > 30):
            $sv = $aguaSerie['valores'];
            $sf = $aguaSerie['fechas'];
            $n = count($sv);
            $w = 720;
            $h = 170;
            $mi = max(0.0, floor(((float) $aguaSerie['min'] - 5) / 10) * 10);
            $ma = min(100.0, ceil(((float) $aguaSerie['max'] + 5) / 10) * 10);
            $rango = max($ma - $mi, 1);
            $x = static fn ($i) => round(40 + ($i / max($n - 1, 1)) * ($w - 55), 1);
            $y = static fn ($val) => round($h - 26 - (($val - $mi) / $rango) * ($h - 46), 1);
            $linea = '';
            foreach ($sv as $i => $val) {
                $linea .= ($i ? ' L' : 'M') . $x($i) . ' ' . $y((float) $val);
            }
        ?>
            <figure class="fen-figura mt-4">
                <figcaption class="h6 fw-bold">
                    Cómo ha cambiado el embalse La Esmeralda
                    <span class="text-muted fw-normal small">
                        (<?= htmlspecialchars($sf[0]) ?> a <?= htmlspecialchars($sf[$n - 1]) ?>)
                    </span>
                </figcaption>
                <svg viewBox="0 0 <?= $w ?> <?= $h ?>" class="fen-svg" role="img"
                     aria-label="Volumen útil diario del embalse La Esmeralda entre <?= htmlspecialchars($sf[0]) ?> y <?= htmlspecialchars($sf[$n - 1]) ?>">
                    <?php for ($g = 0; $g <= 4; $g++):
                        $val = $mi + $rango * $g / 4; ?>
                        <line x1="40" x2="<?= $w - 15 ?>" y1="<?= $y($val) ?>" y2="<?= $y($val) ?>"
                              stroke="#e6ecf6" stroke-width="1"/>
                        <text x="34" y="<?= $y($val) + 4 ?>" text-anchor="end"
                              font-size="10" fill="#6b7280"><?= (int) round($val) ?>%</text>
                    <?php endfor; ?>
                    <path d="<?= $linea ?>" fill="none" stroke="#0ea5e9" stroke-width="2"
                          stroke-linejoin="round"/>
                    <circle cx="<?= $x($n - 1) ?>" cy="<?= $y((float) $sv[$n - 1]) ?>" r="4" fill="#0ea5e9"/>
                    <?php foreach ([0, intdiv($n - 1, 2), $n - 1] as $i): ?>
                        <text x="<?= $x($i) ?>" y="<?= $h - 6 ?>"
                              text-anchor="<?= $i === 0 ? 'start' : ($i === $n - 1 ? 'end' : 'middle') ?>"
                              font-size="10" fill="#6b7280"><?= htmlspecialchars(substr($sf[$i], 0, 7)) ?></text>
                    <?php endforeach; ?>
                </svg>
                <p class="small text-muted mb-0">
                    Volumen útil diario. En el periodo el embalse se movió entre
                    <strong><?= number_format((float) $aguaSerie['min'], 1, ',', '.') ?>&nbsp;%</strong> y
                    <strong><?= number_format((float) $aguaSerie['max'], 1, ',', '.') ?>&nbsp;%</strong>.
                    Fuente: XM.
                </p>
            </figure>
        <?php endif; ?>

        <?php
        $aguaAlertas = array_values(array_filter(
            $agua['estaciones_nivel'],
            static fn ($e) => in_array($e['estado'], ['roja', 'naranja', 'amarilla'], true)
        ));
        ?>
        <?php if ($aguaAlertas): ?>
            <h5 class="h6 fw-bold mt-4">Estaciones con alerta hoy</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Estación</th>
                            <th scope="col">Municipio</th>
                            <th scope="col">Corriente</th>
                            <th scope="col" class="text-end">Último nivel</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aguaAlertas as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['nombre']) ?></td>
                                <td><?= htmlspecialchars($e['municipio']) ?></td>
                                <td><?= htmlspecialchars($e['corriente']) ?></td>
                                <td class="text-end">
                                    <?= $e['valor'] === null ? '—'
                                        : number_format((float) $e['valor'], 2, ',', '.') . ' ' . $e['unidad'] ?>
                                </td>
                                <td><?= htmlspecialchars(agua_etiqueta_estado($e['estado'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="small mt-3">
                <i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i>
                Ninguna estación de Boyacá reporta alerta en este momento.
            </p>
        <?php endif; ?>

        <?php if ($aguaCategorias): ?>
            <h5 class="h6 fw-bold mt-4">Municipios según el riesgo de desabastecimiento</h5>
            <p class="small text-muted mb-2">
                Toque una categoría para ver cuáles son los municipios, y un municipio para ver su ficha en el mapa.
                Es un estudio del IDEAM con registros de 1998 a 2021: no cambia día a día.
            </p>
            <?php
            $aguaNombres = agua_provincias();
            $aguaExplica = [
                'Cond Seca - Húmeda' => 'Puede faltar agua tanto en temporada seca como en temporada de lluvias.',
                'Condición Seca'     => 'El riesgo de que falte agua aparece en la temporada seca.',
                'Condición Húmeda'   => 'El riesgo de que falte agua aparece en la temporada de lluvias.',
                'Sin afectación'     => 'El estudio no registra afectación por desabastecimiento.',
            ];
            foreach ($aguaCategorias as $cat => $n):
                $porProv = [];
                foreach ($agua['desabastecimiento'] as $dane => $d) {
                    if ($d['categoria'] !== $cat) { continue; }
                    $prov = $aguaNombres[$dane]['provincia'] ?? 'Sin provincia';
                    $porProv[$prov][(string) $dane] = $aguaNombres[$dane]['municipio'] ?? $d['nombre'];
                }
                ksort($porProv, SORT_LOCALE_STRING);
            ?>
                <details class="fen-cat">
                    <summary><span><?= htmlspecialchars($cat) ?></span><b><?= (int) $n ?> municipios</b></summary>
                    <p class="small mb-2"><?= htmlspecialchars($aguaExplica[$cat] ?? '') ?></p>
                    <?php foreach ($porProv as $prov => $lista): asort($lista, SORT_LOCALE_STRING); ?>
                        <div class="fen-cat__prov">
                            <span><?= htmlspecialchars($prov) ?></span>
                            <?php foreach ($lista as $dane => $nombre): ?>
                                <button type="button" data-ver-municipio="<?= htmlspecialchars((string) $dane) ?>"><?= htmlspecialchars($nombre) ?></button>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </details>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php endif; ?>

        <div class="fen-fuente">
            <h5><i class="fa-solid fa-database me-1" aria-hidden="true"></i> De dónde salen estos datos</h5>
            <p>
                Esta sección no calcula nada por su cuenta: consulta directamente las capas que
                el IDEAM publica en su visor FEWS y las presenta recortadas a Boyacá.
                <?php if ($aguaEmbalse !== null && $aguaEmbalse['fecha'] !== ''): ?>
                    Último corte del embalse: <strong><?= htmlspecialchars($aguaEmbalse['fecha']) ?></strong>.
                <?php endif; ?>
            </p>
            <ul>
                <?php foreach (agua_fuentes() as $fu): ?>
                    <li>
                        <a href="<?= htmlspecialchars($fu['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($fu['nombre']) ?></a>
                        — <?= htmlspecialchars($fu['detalle']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="small mb-0">
                Boyacá tiene un solo embalse dentro del sistema eléctrico nacional, que es el que
                se reporta a diario. Los embalses administrados por CORPOBOYACÁ —La Copa, Sochagota,
                Teatinos y Gachaneca, entre otros— no se publican por API todavía, así que no
                aparecen aquí.
            </p>
        </div>
    </section>

    <?php /* ------------------------------------------------- Directorio bomberos */ ?>
    <section class="fen-pane" id="fen-bomberos">
        <div class="fen-aviso mb-3">
            <strong>Ante una emergencia en curso, llame primero.</strong>
            Línea única de emergencias <a href="tel:123">123</a> ·
            Línea nacional de bomberos <a href="tel:119">119</a>.
            Busque abajo el cuerpo de bomberos que atiende su municipio.
        </div>

        <div class="fen-dir-tools">
            <div class="fen-dir-busca">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" id="fenBuscaBomberos" class="form-control"
                       placeholder="Escriba su municipio (por ejemplo: Almeida, Tunja, Chiquinquirá)"
                       aria-label="Buscar municipio o cuerpo de bomberos" autocomplete="off">
            </div>
            <select id="fenFiltroProv" class="form-select" aria-label="Filtrar por provincia">
                <option value="">Todas las provincias</option>
            </select>
            <select id="fenFiltroPropia" class="form-select" aria-label="Filtrar por estación propia">
                <option value="">Con y sin estación propia</option>
                <option value="si">Solo con estación propia</option>
                <option value="no">Solo sin estación propia</option>
            </select>
            <button type="button" id="fenLimpiaDir" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i> Limpiar
            </button>
        </div>
        <p class="small text-muted mb-2" id="fenDirResumen" aria-live="polite"></p>

        <div id="fenBomberosLista" class="fen-dir-lista"><p class="text-muted small">Cargando directorio…</p></div>

        <div class="fen-fuente mt-3">
            <h5><i class="fa-solid fa-database me-1" aria-hidden="true"></i> Sobre este directorio</h5>
            <p class="mb-0">
                Boyacá tiene <strong>51 cuerpos de bomberos</strong> que cubren los <strong>123 municipios</strong>:
                50 cuentan con estación propia y los 73 restantes son atendidos por el cuerpo más
                cercano, en el orden de respuesta definido por la Secretaría de Planeación.
                Fuente: <a href="https://dnbc.gov.co/directorio-nacional-de-bomberos/" target="_blank" rel="noopener">Directorio Nacional de Bomberos</a>
                y <a href="https://bomberos.boyaca.gov.co/estaciones/" target="_blank" rel="noopener">Cuerpos de Bomberos de Boyacá</a>.
                Si detecta un dato desactualizado, escríbanos para corregirlo.
            </p>
        </div>
    </section>
</article>

<script src="assets/js/fen-recorrido.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/fen-recorrido.js') ?>"></script>
<script>
(function () {
    var API = 'api/fenomenos.php';
    var estado = { mapa: null, capaCalor: null, capaFocos: null, capaReportes: null,
                   capaBomberos: null, marcadorReporte: null, historico: null, bomberos: [],
                   cobertura: [], porCuerpo: {} };

    /* ---- subpestañas ---- */
    document.querySelectorAll('.fen-subnav button').forEach(function (b) {
        b.addEventListener('click', function () {
            document.querySelectorAll('.fen-subnav button').forEach(function (x) { x.classList.remove('active'); });
            document.querySelectorAll('.fen-pane').forEach(function (p) { p.classList.remove('active'); });
            b.classList.add('active');
            var pane = document.getElementById('fen-' + b.dataset.fen);
            if (pane) { pane.classList.add('active'); }
            if (b.dataset.fen === 'agua') {
                // Un solo mapa: al terminar de construirse encadena las capas
                // de novedades sobre el mismo lienzo.
                iniciarMapaAgua();
            }
            if (b.dataset.fen === 'bomberos') { cargarBomberos(); }
        });
    });

    function cargarScript(src, cb) {
        var s = document.createElement('script'); s.src = src; s.onload = cb; document.head.appendChild(s);
    }

    /* ---- mapa del estado del agua ---- */
    var agua = { mapa: null };
    // Modo histórico del mapa (ver «modo histórico» más abajo).
    var hist = { activo: false, cob: null, datos: null, cache: {}, capa: null, capaReportes: null,
                 timer: null, pedido: 0 };

    // Color del municipio según la temporada en que el IDEAM identificó riesgo.
    function aguaColor(categoria) {
        if (/seca\s*-\s*h/i.test(categoria)) { return '#b45309'; }
        if (/seca/i.test(categoria)) { return '#f59e0b'; }
        if (/h[uú]meda/i.test(categoria)) { return '#60a5fa'; }
        return '#d1fae5';
    }

    // Escala del índice VHI, con los mismos cortes que usa la NOAA.
    function aguaColorVhi(v) {
        if (v === null || v === undefined) { return '#e5e7eb'; }
        if (v < 20) { return '#b91c1c'; }
        if (v < 40) { return '#f59e0b'; }
        if (v < 60) { return '#86efac'; }
        return '#15803d';
    }

    function iniciarMapaAgua() {
        if (agua.mapa) { setTimeout(function () { agua.mapa.invalidateSize(); }, 60); return; }
        if (typeof L === 'undefined') {
            var css = document.createElement('link');
            css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
            cargarScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', cargarLimites);
        } else {
            cargarLimites();
        }
    }

    // Los límites municipales ya existen en el sitio: se cargan solo cuando
    // se abre esta subpestaña, porque pesan medio mega.
    function cargarLimites() {
        if (typeof boyacaData !== 'undefined') { construirMapaAgua(); return; }
        cargarScript('assets/js/boyaca_low.js', construirMapaAgua);
    }

    function construirMapaAgua(intento) {
        var cont = document.getElementById('fenMapaAgua');
        if (!cont) { return; }
        // Leaflet necesita que el contenedor ya tenga ancho.
        if (cont.clientWidth === 0) {
            intento = (intento || 0) + 1;
            if (intento <= 20) { setTimeout(function () { construirMapaAgua(intento); }, 120); }
            return;
        }
        if (agua.mapa) { agua.mapa.invalidateSize(); return; }

        var datos;
        try { datos = JSON.parse(cont.dataset.agua || '{}'); } catch (e) { datos = {}; }
        var municipios = datos.municipios || {};

        agua.mapa = L.map('fenMapaAgua', { scrollWheelZoom: false }).setView([5.62, -73.35], 8);
        var ESRI = 'https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/';
        var fondo = L.tileLayer(ESRI + 'World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 16, attribution: 'Esri, HERE, Garmin, &copy; OpenStreetMap'
        });
        var respaldo = false;
        fondo.on('tileerror', function () {
            if (respaldo) { return; }
            respaldo = true;
            agua.mapa.removeLayer(fondo);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18, attribution: '&copy; OpenStreetMap'
            }).addTo(agua.mapa);
        });
        fondo.addTo(agua.mapa);

        var vhi = datos.vhi || {};
        var provincias = datos.provincias || {};
        agua.vista = 'desabastecimiento';
        agua.provincia = '';
        agua.soloAlerta = false;
        agua.paso = null;     // índice del periodo elegido; null = el último dato

        // Valor del VHI que debe pintarse: el de hoy o el del periodo elegido.
        function vhiDe(dane) {
            if (agua.paso !== null && agua.hist && agua.pasos && agua.pasos[agua.paso]) {
                return FenRecorrido.vhi(agua.pasos[agua.paso], dane);
            }
            var v = vhi[dane];
            return v ? v.vhi : null;
        }

        function visible(dane) {
            if (agua.municipio) { return dane === agua.municipio; }
            if (agua.provincia) {
                var p = provincias[dane];
                if (!p || p.provincia !== agua.provincia) { return false; }
            }
            if (agua.soloAlerta) {
                if (agua.vista === 'vhi') {
                    var v = vhiDe(dane);
                    if (v === null || v >= 40) { return false; }
                } else {
                    var m = municipios[dane];
                    if (!m || !m.seco) { return false; }
                }
            }
            return true;
        }

        function estiloMunicipio(f) {
            var dane = f.properties.id;
            if (!visible(dane)) {
                // Se atenúa en vez de ocultarse, para no perder la silueta del mapa.
                return { fillColor: '#f1f5f9', fillOpacity: 0.35, color: '#ffffff', weight: 0.6 };
            }
            if (agua.vista === 'emergencias') {
                // Fondo neutro: la mancha de emergencias necesita el mapa limpio.
                return { fillColor: '#e2e8f0', fillOpacity: 0.45, color: '#ffffff', weight: 0.8 };
            }
            var color;
            if (agua.vista === 'vhi') {
                color = aguaColorVhi(vhiDe(dane));
            } else {
                var m = municipios[dane];
                color = aguaColor(m ? m.categoria : '');
            }
            var elegido = (dane === agua.municipio);
            return { fillColor: color, fillOpacity: 0.78,
                     color: elegido ? '#111827' : '#ffffff', weight: elegido ? 3 : 1 };
        }

        if (typeof boyacaData !== 'undefined') {
            agua.capaMun = L.geoJSON(boyacaData, {
                style: estiloMunicipio,
                onEachFeature: function (f, capa) {
                    capa.on('popupopen', function () { capa.setPopupContent(ficha(f)); });
                    capa.bindPopup(ficha(f));
                }
            }).addTo(agua.mapa);
        }

        function ficha(f) {
            var m = municipios[f.properties.id];
            var v = vhiDe(f.properties.id);
            var p = provincias[f.properties.id];
            // La ficha muestra siempre las dos lecturas: sirve para cruzar
            // sequía con disponibilidad de agua sin cambiar de capa.
            var html = '<strong>' + f.properties.name + '</strong>';
            if (p) { html += '<br><span class="text-muted">Provincia de ' + p.provincia + '</span>'; }
            html += '<br>Agua: ' + (m ? m.categoria : 'sin información');
            if (v !== null && v !== undefined) {
                html += '<br>Vegetación: VHI ' + v
                    + (v < 20 ? ' · sequía severa' : (v < 40 ? ' · estrés moderado' : ' · favorable'));
                if (agua.paso !== null && agua.pasos && agua.pasos[agua.paso]) {
                    html += '<br><span class="text-muted">' + agua.pasos[agua.paso].etiqueta + '</span>';
                }
            }
            html += '<br><button type="button" class="btn btn-sm btn-success mt-1" data-ver-municipio="'
                + f.properties.id + '">Ver todo sobre este municipio</button>';
            return html;
        }

        // Centro aproximado de cada municipio, para ubicar los focos agregados.
        var centros = {};
        if (typeof boyacaData !== 'undefined') {
            boyacaData.features.forEach(function (f) {
                var g = f.geometry;
                var partes = (g.type === 'MultiPolygon') ? g.coordinates : [g.coordinates];
                var sx = 0, sy = 0, n = 0;
                partes.forEach(function (p) {
                    (p[0] || []).forEach(function (c) { sx += c[0]; sy += c[1]; n++; });
                });
                if (n) { centros[f.properties.id] = [sy / n, sx / n]; }
            });
        }

        // Focos de calor del periodo elegido, sumados por municipio. Cuando no
        // hay periodo (vista de hoy) se usan los últimos siete días.
        function focosDelPeriodo() {
            if (!agua.calor || !agua.calor.dias) { return {}; }
            var dias;
            if (agua.paso !== null && agua.pasos && agua.pasos[agua.paso]) {
                dias = agua.pasos[agua.paso].dias;
            } else {
                dias = Object.keys(agua.calor.dias).sort().slice(-7);
            }
            var suma = {};
            dias.forEach(function (d) {
                var m = agua.calor.dias[d];
                if (!m) { return; }
                Object.keys(m).forEach(function (dane) {
                    suma[dane] = (suma[dane] || 0) + m[dane];
                });
            });
            return suma;
        }

        function pintarCalorAgua() {
            if (!agua.capaCalor) { return; }
            agua.capaCalor.clearLayers();
            if (!document.getElementById('aguaVerCalor').checked) {
                // Apagada no es lo mismo que vacía: sin esto el pie decía «Sin
                // focos de calor en el periodo» cuando solo estaba oculta.
                var apag = document.getElementById('aguaCalorTotal');
                if (apag) { apag.textContent = 'Capa de calor acumulado apagada'; }
                return;
            }
            var suma = focosDelPeriodo();
            var total = 0;
            Object.keys(suma).forEach(function (dane) {
                if (agua.municipio && dane !== agua.municipio) { return; }
                if (agua.provincia) {
                    var p = provincias[dane];
                    if (!p || p.provincia !== agua.provincia) { return; }
                }
                var c = centros[dane];
                if (!c) { return; }
                var n = suma[dane];
                total += n;
                L.circleMarker(c, {
                    radius: Math.min(6 + Math.sqrt(n) * 2.6, 22),
                    fillColor: '#ea580c', color: '#7c2d12', weight: 1, fillOpacity: 0.55
                }).bindPopup('<strong>' + (provincias[dane] ? provincias[dane].municipio : dane)
                    + '</strong><br>' + n + (n === 1 ? ' foco de calor' : ' focos de calor')
                    + '<br><span class="text-muted">'
                    + (agua.paso !== null && agua.pasos[agua.paso]
                        ? agua.pasos[agua.paso].etiqueta : 'últimos 7 días')
                    + '</span>').addTo(agua.capaCalor);
            });
            var pie = document.getElementById('aguaCalorTotal');
            if (pie) {
                pie.textContent = total
                    ? (total + (total === 1 ? ' foco de calor detectado' : ' focos de calor detectados'))
                    : 'Sin focos de calor en el periodo';
            }
        }

        function repintar() {
            if (agua.capaMun) { agua.capaMun.setStyle(estiloMunicipio); }
            if (agua.capaEst) {
                agua.capaEst.eachLayer(function (c) {
                    var dentro = (!agua.provincia || c.options.provincia === agua.provincia);
                    c.setStyle({ opacity: dentro ? 1 : 0.15, fillOpacity: dentro ? 0.95 : 0.15 });
                });
            }
            pintarCalorAgua();
        }

        /* ---- filtros ---- */
        var listaProv = [];
        Object.keys(provincias).forEach(function (d) {
            if (listaProv.indexOf(provincias[d].provincia) === -1) {
                listaProv.push(provincias[d].provincia);
            }
        });
        var selProv = document.getElementById('aguaProvincia');
        listaProv.sort().forEach(function (p) {
            var o = document.createElement('option');
            o.value = p; o.textContent = p;
            selProv.appendChild(o);
        });
        selProv.addEventListener('change', function () {
            agua.provincia = selProv.value;
            agua.municipio = '';
            document.getElementById('aguaMunicipio').value = '';
            document.getElementById('aguaDetalle').hidden = true;
            repintar();
            FenRecorrido.filtrosCambiaron();
            if (typeof pintarCalor === 'function' && estado.historico) { pintarCalor(); }
        });

        document.getElementById('aguaSeveridad').addEventListener('change', function () {
            agua.soloAlerta = (this.value === 'alerta');
            repintar();
        });

        /* ---- capas del mapa ----
           Un solo sitio decide qué se ve encima del mapa. Los grupos no existen
           todos al mismo tiempo —los de novedades llegan con la consulta al
           API—, así que se piden por función y se vuelve a aplicar cuando se
           crean. */
        agua.capas = [
            { id: 'aguaVerEmbalses',   grupo: function () { return agua.capaEmbalses; } },
            { id: 'aguaVerEstaciones', grupo: function () { return agua.capaEst; } },
            // En modo histórico los focos y los reportes son los del periodo
            // elegido: el interruptor es el mismo, cambia el grupo que maneja.
            { id: 'aguaVerFocos',      grupo: function () { return hist.activo ? hist.capa : estado.capaFocos; },
              contar: function () { return hist.activo ? (hist.datos ? hist.datos.total : null) : null; } },
            { id: 'aguaVerCalor',      grupo: function () { return hist.activo ? null : agua.capaCalor; },
              vaciaSiApagada: true, despues: function () { pintarCalorAgua(); } },
            { id: 'aguaVerReportes',   grupo: function () { return hist.activo ? hist.capaReportes : estado.capaReportes; } },
            { id: 'aguaVerBomberos',   grupo: function () { return estado.capaBomberos; } }
        ];

        function aplicarCapa(c) {
            var casilla = document.getElementById(c.id);
            var grupo = c.grupo();
            if (casilla && grupo && agua.mapa) {
                if (casilla.checked) {
                    if (!agua.mapa.hasLayer(grupo)) { grupo.addTo(agua.mapa); }
                } else if (agua.mapa.hasLayer(grupo)) {
                    agua.mapa.removeLayer(grupo);
                }
            }
            // El conteo se lee después de `despues`, no antes: el calor
            // acumulado se dibuja ahí mismo y leyéndolo antes el número iba
            // siempre un clic por detrás.
            if (c.despues) { c.despues(); }
            var cuenta = document.getElementById(c.id + 'Cuenta');
            if (cuenta) {
                var n = grupo ? grupo.getLayers().length : null;
                // Con celdas agregadas las marcas no son focos: se cuenta el total.
                var propio = c.contar ? c.contar() : null;
                if (propio !== null) { n = propio; }
                // El calor acumulado se vacía al apagarse —se vuelve a calcular
                // al encenderlo—, así que apagado no se sabe cuántos son y es
                // mejor no decir «(0)», que se leería como «no hay focos».
                var incierto = (c.vaciaSiApagada && casilla && !casilla.checked);
                cuenta.textContent = (n === null || incierto) ? '' : '(' + n + ')';
                cuenta.title = (n === 0 && !incierto)
                    ? (hist.activo ? 'Sin datos en el periodo elegido' : 'Hoy no hay datos en esta capa') : '';
            }
        }

        // Pública dentro del módulo: las capas de novedades la llaman al
        // terminar de cargarse para que el interruptor y el conteo cuadren.
        agua.aplicarCapas = function () { agua.capas.forEach(aplicarCapa); };

        agua.capas.forEach(function (c) {
            var casilla = document.getElementById(c.id);
            if (casilla) {
                casilla.addEventListener('change', function () { aplicarCapa(c); });
            }
        });

        function marcarTodas(valor) {
            agua.capas.forEach(function (c) {
                var casilla = document.getElementById(c.id);
                if (casilla && !casilla.disabled) { casilla.checked = valor; }
            });
            agua.aplicarCapas();
        }
        document.getElementById('aguaCapasNinguna')
            .addEventListener('click', function () { marcarTodas(false); });
        document.getElementById('aguaCapasTodas')
            .addEventListener('click', function () { marcarTodas(true); });

        var sel = document.getElementById('aguaCapa');
        if (sel) {
            sel.addEventListener('change', function () {
                agua.vista = sel.value;
                var esVhi = (agua.vista === 'vhi');
                var esEmerg = (agua.vista === 'emergencias');
                document.getElementById('aguaLeyDes').style.display =
                    (esVhi || esEmerg) ? 'none' : '';
                document.getElementById('aguaLeyVhi').style.display = esVhi ? '' : 'none';
                document.getElementById('aguaLeyEmerg').style.display = esEmerg ? '' : 'none';
                document.getElementById('aguaFiltrosEmergencia').hidden = !esEmerg;
                document.getElementById('aguaPie').textContent = esEmerg
                    ? 'La mancha de color muestra dónde se concentran las emergencias registradas por la UNGRD, CORPOBOYACÁ y el CDGRD entre 2019 y 2025. Los puntos son los focos, reportes y cuerpos de bomberos.'
                    : (esVhi
                        ? 'El índice VHI combina el estrés hídrico y el térmico de la vegetación frente a su serie histórica: por debajo de 40 el cultivo está sufriendo. Se calcula con el producto satelital semanal de la NOAA.'
                        : 'El color del municipio indica en qué temporada el IDEAM identificó riesgo de desabastecimiento; los puntos son estaciones hidrológicas con su última lectura.');
                // La línea de tiempo sirve en todas las capas: mueve el VHI y
                // también los focos de calor, que son diarios.
                cargarHistorico();
                repintar();
                if (typeof pintarCalor === 'function' && estado.historico) { pintarCalor(); }
            });
        }

        /* ---- línea de tiempo (assets/js/fen-recorrido.js) ---- */
        function cargarHistorico() {
            if (agua.hist || agua.cargando) { return; }
            agua.cargando = true;
            document.getElementById('aguaCargando').hidden = false;
            // Las dos series viajan aparte: el agua es semanal y el calor diario.
            Promise.all([
                fetch('api/agua.php?recurso=historico').then(function (r) { return r.json(); }),
                fetch('api/agua.php?recurso=calor').then(function (r) { return r.json(); })
                    .catch(function () { return null; })
            ]).then(function (res) {
                var h = res[0];
                agua.hist = (h && h.vhi && h.vhi.fechas && h.vhi.fechas.length) ? h : null;
                agua.calor = (res[1] && res[1].dias) ? res[1] : null;
                FenRecorrido.preparar();
            }).catch(function () {
                agua.hist = null;
            }).finally(function () {
                agua.cargando = false;
                document.getElementById('aguaCargando').hidden = true;
            });
        }

        FenRecorrido.init({
            agua: agua,
            provincias: provincias,
            municipios: municipios,
            repintar: repintar,
            enHistorico: function () { return !!hist.activo; },
            enfocar: function (dane) {
                if (!agua.capaMun) { return; }
                if (!dane) { agua.mapa.setView([5.62, -73.35], 8); return; }
                agua.capaMun.eachLayer(function (c) {
                    if (c.feature.properties.id === dane) {
                        agua.mapa.fitBounds(c.getBounds(), { maxZoom: 11, padding: [20, 20] });
                        c.bringToFront();
                    }
                });
            }
        });

        // Las estaciones van en su propia capa para poder filtrarlas y ocultarlas.
        agua.capaEst = L.layerGroup();
        (datos.estaciones || []).forEach(function (e) {
            var alerta = (e.estado === 'roja' || e.estado === 'naranja' || e.estado === 'amarilla');
            // El nombre del municipio viene del IDEAM, así que se busca la
            // provincia por coincidencia de nombre, no por código.
            var prov = '';
            Object.keys(provincias).forEach(function (d) {
                if (!prov && provincias[d].municipio
                    && provincias[d].municipio.toUpperCase() === (e.municipio || '').toUpperCase()) {
                    prov = provincias[d].provincia;
                }
            });
            L.circleMarker([e.lat, e.lon], {
                radius: alerta ? 7 : 5,
                fillColor: alerta ? '#dc2626' : (e.estado === 'sin_dato' ? '#9ca3af' : '#16a34a'),
                color: '#ffffff', weight: 1.5, fillOpacity: 0.95, provincia: prov
            }).bindPopup('<strong>' + e.nombre + '</strong><br>'
                + (e.municipio || '') + (e.corriente ? ' · río ' + e.corriente : '') + '<br>'
                + (e.valor === null ? 'Sin lectura reciente'
                    : 'Nivel ' + e.valor + ' ' + e.unidad)).addTo(agua.capaEst);
        });
        agua.capaCalor = L.layerGroup();

        // Los embalses también van en su propia capa: eran los únicos puntos
        // que no se podían apagar porque se añadían sueltos al mapa.
        agua.capaEmbalses = L.layerGroup();
        (datos.embalses || []).forEach(function (b) {
            L.circleMarker([b.lat, b.lon], {
                radius: 11, fillColor: '#0ea5e9', color: '#ffffff', weight: 2, fillOpacity: 0.95
            }).bindPopup('<strong>' + b.nombre + '</strong><br>Volumen útil: '
                + (b.pct === null ? 'sin dato' : b.pct + ' %')
                + (b.fecha ? '<br>Corte: ' + b.fecha : '')).addTo(agua.capaEmbalses);
        });

        agua.aplicarCapas();

        // El histórico del calor se necesita en cualquier capa, no solo en la
        // de sequía, así que se pide apenas se abre el mapa.
        cargarHistorico();

        // Con el lienzo ya construido se montan encima las capas de novedades.
        // Se encadena aquí en vez de esperar por reintentos: así no depende de
        // cuánto tarden Leaflet y los límites municipales en llegar.
        iniciarMapa();
    }

    /* ---- mapa ---- */
    function iniciarMapa() {
        if (estado.mapa) { setTimeout(function () { estado.mapa.invalidateSize(); }, 60); return; }
        if (typeof L === 'undefined') {
            var css = document.createElement('link');
            css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
            cargarScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', function () {
                cargarScript('https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js', construirMapa);
            });
        } else if (typeof L.heatLayer === 'undefined') {
            cargarScript('https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js', construirMapa);
        } else {
            construirMapa();
        }
    }

    function construirMapa(intento) {
        // Ya no hay dos mapas: las capas de novedades se montan sobre el mismo
        // lienzo del panel integrado, así que se espera a que esté listo.
        if (!agua.mapa) {
            intento = (intento || 0) + 1;
            if (intento <= 60) { setTimeout(function () { construirMapa(intento); }, 150); }
            return;
        }
        if (estado.mapa) { return; }
        estado.mapa = agua.mapa;

        // Estas tres capas tenían su propio control de Leaflet, plegado en una
        // esquina del mapa. Ahora sus interruptores están arriba, junto a los
        // demás, así que el control sobraba: dos sitios distintos para apagar
        // cosas del mismo mapa.
        estado.capaFocos = L.layerGroup();
        estado.capaReportes = L.layerGroup();
        estado.capaBomberos = L.layerGroup();
        if (agua.aplicarCapas) { agua.aplicarCapas(); }

        estado.mapa.on('click', function (e) {
            // Solo se fija un punto cuando el formulario de reporte está abierto.
            if (!document.getElementById('fenFormWrap').hidden) {
                fijarPunto(e.latlng.lat, e.latlng.lng);
            }
        });

        cargarDatosNovedades();
    }

    // Datos de emergencias, focos activos, reportes y bomberos. Se separa en
    // su propia funcion para poder reintentarla si la red falla.
    function cargarDatosNovedades() {
        if (!estado.mapa) { return; }
        fetch(API + '?recurso=todo').then(function (r) {
            if (!r.ok) { throw new Error('HTTP ' + r.status); }
            return r.json();
        }).then(function (d) {
            estado.historico = d.historico || {};
            llenarAnios();

            var CONF = { h: 'alta', n: 'nominal', l: 'baja' };
            (d.focos || []).forEach(function (f) {
                var propio = f.en_boyaca !== false;
                L.circleMarker([f.lat, f.lon], {
                    radius: propio ? 8 : 5,
                    color: propio ? '#7f1d1d' : '#9ca3af',
                    weight: 1,
                    fillColor: propio ? '#dc2626' : '#d1d5db',
                    fillOpacity: propio ? .9 : .5
                }).bindPopup('<strong>Foco de calor' + (propio ? '' : ' (fuera de Boyacá)') + '</strong><br>' +
                    (f.fecha || '') +
                    (f.confianza ? '<br>Confianza de la detección: ' + (CONF[f.confianza] || f.confianza) : '') +
                    (f.potencia ? '<br>Potencia radiativa: ' + f.potencia + ' MW' : '') +
                    '<br><em class="text-muted">Detección térmica satelital, no es un incendio confirmado.</em>'
                ).addTo(estado.capaFocos);
            });
            (d.reportes || []).forEach(function (r) {
                L.circleMarker([r.lat, r.lon], {
                    radius: 7, color: '#4c1d95', weight: 1, fillColor: '#7c3aed', fillOpacity: .85
                }).bindPopup('<strong>Reporte ciudadano</strong><br>' + (r.tipo || '') +
                    '<br>' + (r.municipio || '') + '<br><em>' + (r.estado || '') + '</em>'
                ).addTo(estado.capaReportes);
            });
            estado.bomberos = d.bomberos || [];
            estado.bomberos.forEach(function (b) {
                if (!b.lat || !b.lon) { return; }
                L.circleMarker([b.lat, b.lon], {
                    radius: 7, color: '#075985', weight: 1, fillColor: '#0ea5e9', fillOpacity: .85
                }).bindPopup('<strong>' + (b.nombre || '') + '</strong><br>' + (b.municipio || '') +
                    (b.telefono ? '<br>Tel: ' + b.telefono : '')
                ).addTo(estado.capaBomberos);
            });

            var f = document.getElementById('fenFuentes');
            var fuentes = ((estado.historico.fuentes) || []).map(function (x) { return x.nombre; }).join(' · ');
            var resumen = 'Focos activos: ' + (d.focos_fuente || '—');
            if (typeof d.focos_en_boyaca === 'number') {
                resumen += d.focos_en_boyaca === 0
                    ? ' — hoy el satélite no detecta focos dentro de Boyacá' +
                      (d.focos_vecinos ? ', y sí ' + d.focos_vecinos + ' en el área circundante (en gris)' : '') +
                      '. El número cambia cada día.'
                    : ' — ' + d.focos_en_boyaca + ' en Boyacá y ' + (d.focos_vecinos || 0) +
                      ' en el área circundante (en gris).';
                resumen += ' Un foco es una detección térmica del satélite, no un incendio confirmado.';
            }
            estado.focosEnBoyaca = d.focos_en_boyaca;
            var avSin = document.getElementById('fenSinFocos');
            if (avSin) { avSin.style.display = (d.focos_en_boyaca === 0 && !hist.activo) ? '' : 'none'; }
            f.textContent = resumen + ' Histórico: ' + fuentes + '.' +
                ((d.avisos && d.avisos.length) ? ' ' + d.avisos.join(' ') : '');

            // Las capas ya tienen contenido: se vuelve a aplicar el estado de
            // los interruptores para que se dibujen las encendidas y el conteo
            // de cada una deje de estar vacío.
            if (agua.aplicarCapas) { agua.aplicarCapas(); }

            // El mapa de calor va al final: si el lienzo aún no está listo no debe
            // impedir que se vean los focos, los reportes ni los bomberos.
            pintarCalor();
        }).catch(function (err) {
            // Si la consulta falla, la capa de emergencias quedaría muda para
            // siempre: se reintenta un par de veces antes de darse por vencido.
            estado.intentosDatos = (estado.intentosDatos || 0) + 1;
            if (window.console) { console.warn('Fenómenos, intento ' + estado.intentosDatos + ':', err); }
            if (estado.intentosDatos <= 3) {
                setTimeout(cargarDatosNovedades, 1200 * estado.intentosDatos);
                return;
            }
            var f = document.getElementById('fenFuentes');
            if (f) {
                f.textContent = 'No fue posible cargar las emergencias registradas. '
                    + 'El resto del mapa funciona; recargue la página para reintentar.';
            }
        });
    }

    function llenarAnios() {
        var sel = document.getElementById('fenFiltroAnio');
        var anios = Object.keys((estado.historico.totales || {}).anios || {}).sort();
        anios.forEach(function (a) {
            var o = document.createElement('option'); o.value = a; o.textContent = a; sel.appendChild(o);
        });
        sel.addEventListener('change', pintarCalor);
        document.getElementById('fenFiltroFen').addEventListener('change', pintarCalor);
    }

    // Municipio → provincia: se reutiliza el mismo listado que alimenta los
    // filtros del mapa del agua, que ya viaja en la página.
    function provinciasDeLaPagina() {
        if (estado.provincias) { return estado.provincias; }
        estado.provincias = {};
        var cont = document.getElementById('fenMapaAgua');
        if (cont && cont.dataset.agua) {
            try { estado.provincias = JSON.parse(cont.dataset.agua).provincias || {}; }
            catch (e) { estado.provincias = {}; }
        }
        return estado.provincias;
    }

    /* ---- modo histórico ----
       Lee los focos guardados en fen_focos_historico (api ?recurso=focos_historico)
       para el periodo elegido. Reutiliza el mismo mapa y los mismos
       interruptores: «Focos» y «Reportes» pasan a mostrar los del periodo. */
    var MESES_H = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                   'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    var CONF_H = { h: 'alta', n: 'nominal', l: 'baja' };

    function hIso(d) {
        var m = d.getMonth() + 1, dd = d.getDate();
        return d.getFullYear() + '-' + (m < 10 ? '0' : '') + m + '-' + (dd < 10 ? '0' : '') + dd;
    }
    function hFecha(iso) { return new Date(iso + 'T12:00:00'); }
    function hSumar(iso, n) { var d = hFecha(iso); d.setDate(d.getDate() + n); return hIso(d); }
    function hFinMes(y, m) { return hIso(new Date(y, m, 0, 12)); }   // m de 1 a 12
    function hCorta(iso) {
        var d = hFecha(iso);
        return d.getDate() + ' ' + MESES_H[d.getMonth()].slice(0, 3) + ' ' + d.getFullYear();
    }
    function hNum(n) { return Number(n || 0).toLocaleString('es-CO'); }
    function hEsc(t) {
        return String(t === null || t === undefined ? '' : t).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function hEtiquetaPeriodo(p) {   // 'AAAA-MM' o 'AAAA-MM-DD'
        if (p.length === 7) { return MESES_H[parseInt(p.slice(5), 10) - 1] + ' de ' + p.slice(0, 4); }
        return hCorta(p);
    }
    // FIRMS entrega la hora en UTC; Colombia está en UTC-5 todo el año.
    function hHoraLocal(t) {
        var d = new Date(t.replace(' ', 'T') + ':00Z');
        d = new Date(d.getTime() - 5 * 3600000);
        var h = d.getUTCHours(), mi = d.getUTCMinutes();
        return d.getUTCDate() + ' ' + MESES_H[d.getUTCMonth()].slice(0, 3) + ' ' + d.getUTCFullYear() + ', '
            + ((h % 12) || 12) + ':' + (mi < 10 ? '0' : '') + mi + (h < 12 ? ' a. m.' : ' p. m.');
    }

    /* ---- Boyacá frente a Colombia ----
       Misma medida para los dos: detecciones VIIRS NOAA-20 sin fuentes fijas,
       contadas por departamento con los límites del MGN (DANE). Densidad =
       focos por cada 1.000 km². */
    function hPct(v, dec) { return Number(v || 0).toLocaleString('es-CO', { maximumFractionDigits: dec === undefined ? 1 : dec }); }

    function pintarComparacion(c) {
        var caja = document.getElementById('fenComp');
        if (!c) { caja.hidden = true; return; }
        caja.hidden = false;
        var b = c.boyaca, co = c.colombia;
        var veces = co.densidad > 0 ? b.densidad / co.densidad : null;
        var kpi = function (valor, texto) {
            return '<div class="fen-comp__kpi"><b>' + valor + '</b><span>' + texto + '</span></div>';
        };
        document.getElementById('fenCompKpis').innerHTML =
            kpi(hNum(b.focos) + ' de ' + hNum(co.focos), 'focos de calor de Boyacá frente al total de Colombia')
            + kpi(c.participacion_pct === null ? '—' : hPct(c.participacion_pct, 2) + ' %',
                  'participación de Boyacá en los focos del país (Boyacá es el ' + hPct(c.participacion_area_pct) + ' % del área)')
            + kpi(hPct(b.densidad, 2) + ' / ' + hPct(co.densidad, 2),
                  'focos por cada 1.000 km²: Boyacá / promedio de Colombia'
                  + (veces !== null && co.focos ? ' (' + hPct(veces, 2) + ' veces)' : ''))
            + kpi(co.focos ? 'Puesto ' + c.puesto_focos + ' de ' + c.departamentos_total : '—',
                  'entre los departamentos por número de focos; puesto ' + c.puesto_densidad + ' por densidad');

        // Participación de Boyacá en cada periodo frente a su peso en el área del país.
        var cont = document.getElementById('fenCompGraf');
        var claves = Object.keys(c.serie || {});
        var tit = document.getElementById('fenCompGrafTitulo');
        if (claves.length < 2) { cont.innerHTML = ''; tit.textContent = ''; }
        else {
            var W = Math.max(300, Math.min(1100, cont.clientWidth || 700)), H = 120, pl = 34, pr = 8, pt = 8, pb = 20;
            var gw = W - pl - pr, gh = H - pt - pb, n = claves.length, paso = gw / Math.max(1, n - 1);
            var vals = claves.map(function (k) { var v = c.serie[k]; return v[1] > 0 ? v[0] / v[1] * 100 : null; });
            var max = Math.max(c.participacion_area_pct * 1.5, 1);
            vals.forEach(function (v) { if (v !== null && v > max) { max = v; } });
            max = Math.ceil(max);
            var y = function (v) { return pt + gh - gh * v / max; };
            var svg = '<svg viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Participación de Boyacá en los focos de Colombia por '
                + (claves[0].length === 7 ? 'mes' : 'día') + '">';
            [0, max / 2, max].forEach(function (v) {
                svg += '<line x1="' + pl + '" x2="' + (W - pr) + '" y1="' + y(v).toFixed(1) + '" y2="' + y(v).toFixed(1) + '" stroke="#eef2f7"/>'
                    + '<text x="' + (pl - 4) + '" y="' + (y(v) + 3.5).toFixed(1) + '" text-anchor="end" font-size="10" fill="#6b7280">' + hPct(v) + '%</text>';
            });
            var ya = y(c.participacion_area_pct).toFixed(1);
            svg += '<line x1="' + pl + '" x2="' + (W - pr) + '" y1="' + ya + '" y2="' + ya + '" stroke="#2563eb" stroke-dasharray="4 3"/>'
                + '<text x="' + (W - pr) + '" y="' + (ya - 4) + '" text-anchor="end" font-size="10" fill="#2563eb">peso de Boyacá en el área del país</text>';
            var ruta = '';
            vals.forEach(function (v, i) {
                if (v === null) { return; }
                ruta += (ruta ? ' L' : 'M') + (pl + paso * i).toFixed(1) + ' ' + y(v).toFixed(1);
            });
            svg += '<path d="' + ruta + '" fill="none" stroke="#ea580c" stroke-width="2" stroke-linejoin="round"/>';
            vals.forEach(function (v, i) {
                if (v === null) { return; }
                var k = claves[i];
                svg += '<circle cx="' + (pl + paso * i).toFixed(1) + '" cy="' + y(v).toFixed(1) + '" r="' + (n > 60 ? 1.6 : 2.6)
                    + '" fill="#ea580c"><title>' + hEtiquetaPeriodo(k) + ': ' + hPct(v, 2) + ' % (' + hNum(c.serie[k][0])
                    + ' de ' + hNum(c.serie[k][1]) + ')</title></circle>';
            });
            svg += '<text x="' + pl + '" y="' + (H - 4) + '" font-size="10" fill="#4b5768">' + hEtiquetaPeriodo(claves[0]) + '</text>'
                + '<text x="' + (W - pr) + '" y="' + (H - 4) + '" text-anchor="end" font-size="10" fill="#4b5768">'
                + hEtiquetaPeriodo(claves[n - 1]) + '</text></svg>';
            cont.innerHTML = svg;
            tit.textContent = 'Participación de Boyacá en los focos del país, por ' + (claves[0].length === 7 ? 'mes' : 'día')
                + ' (línea naranja). Por encima de la línea azul, Boyacá tiene más focos de lo que le correspondería por su área.';
        }
        document.getElementById('fenCompNota').textContent =
            'Departamentos con más focos en el periodo: '
            + (c.primeros || []).map(function (x) { return x.nombre + ' (' + hNum(x.focos) + ')'; }).join(', ') + '. '
            + 'Medida: detecciones del satélite VIIRS NOAA-20 (NASA FIRMS) sin las fuentes fijas que marca FIRMS, '
            + 'contadas por departamento con los límites del Marco Geoestadístico Nacional del DANE; áreas del MGN 2025. '
            + 'El conteo de Boyacá aquí puede diferir en unos pocos focos del de arriba, que usa los límites municipales '
            + 'y aparta también otras fuentes fijas. Conteo nacional cargado del ' + hCorta(c.cobertura.desde)
            + ' al ' + hCorta(c.cobertura.hasta) + '.';
    }

    // Modo en vivo: una línea con la comparación de los últimos 7 días cargados.
    function cargarComparacionVivo() {
        fetch(API + '?recurso=focos_comparacion&dias=7').then(function (r) { return r.json(); }).then(function (r) {
            var el = document.getElementById('fenCompVivo');
            if (!r || !r.ok || !r.comparacion) { return; }
            var c = r.comparacion;
            el.innerHTML = '<i class="fa-solid fa-scale-balanced me-1" aria-hidden="true"></i>'
                + '<strong>Boyacá frente a Colombia</strong>, ' + hCorta(r.desde) + ' a ' + hCorta(r.hasta) + ': '
                + hNum(c.boyaca.focos) + ' de ' + hNum(c.colombia.focos) + ' focos del país ('
                + (c.participacion_pct === null ? '—' : hPct(c.participacion_pct, 2)) + ' %; Boyacá es el '
                + hPct(c.participacion_area_pct) + ' % del área). Densidad: ' + hPct(c.boyaca.densidad, 2)
                + ' focos por 1.000 km² frente a ' + hPct(c.colombia.densidad, 2) + ' del promedio nacional'
                + (c.colombia.focos ? '; puesto ' + c.puesto_focos + ' de ' + c.departamentos_total + ' departamentos' : '') + '.'
                + ' <span class="text-muted">Conteo diario por departamento (NASA FIRMS, VIIRS NOAA-20, sin fuentes fijas), cargado cada madrugada.</span>';
            hist.compVivo = true;
            el.hidden = hist.activo;
        }).catch(function () { /* sin comparación: el mapa sigue igual */ });
    }
    cargarComparacionVivo();

    function cambiarModo(modo) {
        var esHist = (modo === 'historico');
        if (esHist === hist.activo) { return; }
        detenerPlayHist();
        hist.activo = esHist;
        document.getElementById('fenHist').hidden = !esHist;
        document.getElementById('fenCompVivo').hidden = esHist || !hist.compVivo;
        document.getElementById('fenModoNota').textContent = esHist
            ? 'Detecciones guardadas desde 2020 (NASA FIRMS, satélite NOAA-20). Elija el periodo abajo.'
            : 'Focos de calor de los últimos 3 días, consultados a NASA FIRMS cada 30 minutos.';
        // Se quitan del mapa las capas del otro modo; aplicarCapas pone las de este.
        if (agua.mapa) {
            [estado.capaFocos, estado.capaReportes, agua.capaCalor, hist.capa, hist.capaReportes]
                .forEach(function (g) { if (g && agua.mapa.hasLayer(g)) { agua.mapa.removeLayer(g); } });
        }
        // El calor acumulado por municipio sale de otra serie (últimos 2 años
        // con su propia línea de tiempo): en histórico se apaga para no
        // mostrar dos periodos distintos a la vez.
        var calor = document.getElementById('aguaVerCalor');
        if (calor) {
            if (esHist) { hist.calorAntes = calor.checked; calor.checked = false; calor.disabled = true; }
            else { calor.disabled = false; calor.checked = !!hist.calorAntes; }
        }
        var nom = document.getElementById('aguaVerFocosNombre');
        if (nom) { nom.textContent = esHist ? 'Focos del periodo' : 'Focos activos'; }
        var nomR = document.getElementById('aguaVerReportesNombre');
        if (nomR) { nomR.textContent = esHist ? 'Reportes del periodo' : 'Reportes'; }
        document.getElementById('aguaTiempoWrap').hidden = esHist || !agua.hist;
        document.getElementById('aguaGraf').hidden = esHist;
        document.getElementById('aguaCalorTotal').hidden = esHist;
        var avSin = document.getElementById('fenSinFocos');
        if (avSin) { avSin.style.display = (!esHist && estado.focosEnBoyaca === 0) ? '' : 'none'; }
        if (esHist) {
            iniciarHist();
        } else if (agua.aplicarCapas) {
            agua.aplicarCapas();
        }
    }

    document.querySelectorAll('input[name="fenModo"]').forEach(function (r) {
        r.addEventListener('change', function () { if (r.checked) { cambiarModo(r.value); } });
    });

    function iniciarHist() {
        if (typeof L === 'undefined' || !agua.mapa) {
            // El mapa todavía se está armando: se reintenta en un momento.
            setTimeout(function () { if (hist.activo) { iniciarHist(); } }, 250);
            return;
        }
        if (!hist.capa) {
            // Panel propio por encima de los polígonos municipales (si no, el
            // relleno de la coropleta tapa los puntos) y canvas, no SVG: pueden
            // ser miles.
            if (!agua.mapa.getPane('fenHistPuntos')) {
                agua.mapa.createPane('fenHistPuntos').style.zIndex = 450;
            }
            hist.lienzo = L.canvas({ padding: 0.5, pane: 'fenHistPuntos' });
            hist.capa = L.layerGroup();
            hist.capaReportes = L.layerGroup();
        }
        if (hist.cob) { agua.aplicarCapas(); consultarHist(); return; }
        var res = document.getElementById('fenHistResumen');
        res.textContent = 'Cargando el histórico…';
        fetch(API + '?recurso=focos_cobertura').then(function (r) { return r.json(); }).then(function (c) {
            if (!c.ok || !c.desde) {
                res.textContent = c.error || 'El histórico de focos todavía no tiene datos cargados.';
                return;
            }
            hist.cob = c;
            var selA = document.getElementById('fenHistAnio');
            for (var y = parseInt(c.hasta.slice(0, 4), 10); y >= parseInt(c.desde.slice(0, 4), 10); y--) {
                var o = document.createElement('option');
                o.value = String(y);
                o.textContent = y + (c.anios && c.anios[y] !== undefined ? ' · ' + hNum(c.anios[y]) + ' focos' : '');
                selA.appendChild(o);
            }
            var selM = document.getElementById('fenHistMun');
            var tabla = provinciasDeLaPagina();
            Object.keys(tabla).map(function (d) { return { dane: d, nombre: tabla[d].municipio }; })
                .sort(function (a, b) { return a.nombre.localeCompare(b.nombre, 'es'); })
                .forEach(function (m) {
                    var o = document.createElement('option'); o.value = m.dane; o.textContent = m.nombre;
                    selM.appendChild(o);
                });
            ['fenHistDesde', 'fenHistHasta'].forEach(function (id) {
                var el = document.getElementById(id); el.min = c.desde; el.max = c.hasta;
            });
            // Arranca en el año en curso, hasta el último día cargado.
            var y0 = parseInt(c.hasta.slice(0, 4), 10);
            elegirPeriodo(y0 + '-01-01', y0 + '-12-31');
        }).catch(function () {
            res.textContent = 'No fue posible cargar el histórico. Intente de nuevo en un momento.';
        });
    }

    /** Fija el periodo (recortado a lo cargado), sincroniza los controles y consulta. */
    function elegirPeriodo(desde, hasta) {
        if (!hist.cob) { return; }
        detenerPlayHist();
        if (desde > hasta) { var t = desde; desde = hasta; hasta = t; }
        if (desde < hist.cob.desde) { desde = hist.cob.desde; }
        if (hasta > hist.cob.hasta) { hasta = hist.cob.hasta; }
        if (desde > hasta) { desde = hasta; }
        hist.desde = desde; hist.hasta = hasta;
        document.getElementById('fenHistDesde').value = desde;
        document.getElementById('fenHistHasta').value = hasta;
        var selA = document.getElementById('fenHistAnio');
        var selMes = document.getElementById('fenHistMes');
        var y = desde.slice(0, 4), m = parseInt(desde.slice(5, 7), 10);
        selA.value = hasta.slice(0, 4);
        var finMes = hFinMes(parseInt(y, 10), m);
        if (y === hasta.slice(0, 4) && desde.slice(5) === '01-01'
            && (hasta.slice(5) === '12-31' || hasta === hist.cob.hasta)) {
            selMes.value = '';
        } else if (desde.slice(0, 7) === hasta.slice(0, 7) && desde.slice(8) === '01'
                   && (hasta === finMes || hasta === hist.cob.hasta)) {
            selMes.value = String(m);
        } else {
            selMes.value = 'otro';
        }
        consultarHist();
    }

    function claveHist(desde, hasta) {
        return [desde, hasta, document.getElementById('fenHistMun').value,
                document.getElementById('fenHistFijas').checked ? 1 : 0].join('|');
    }

    function pedirHist(desde, hasta) {
        var k = claveHist(desde, hasta);
        if (hist.cache[k]) { return Promise.resolve(hist.cache[k]); }
        var mun = document.getElementById('fenHistMun').value;
        var url = API + '?recurso=focos_historico&desde=' + desde + '&hasta=' + hasta
            + (mun ? '&municipio=' + mun : '')
            + (document.getElementById('fenHistFijas').checked ? '&fijas=1' : '');
        return fetch(url).then(function (r) { return r.json(); }).then(function (d) {
            if (d && d.ok) { hist.cache[k] = d; }
            return d;
        });
    }

    function consultarHist() {
        if (!hist.cob || !hist.desde) { return; }
        var n = ++hist.pedido;
        var desde = hist.desde, hasta = hist.hasta;
        document.getElementById('fenHistResumen').textContent = 'Consultando ' + hCorta(desde)
            + (desde === hasta ? '' : ' a ' + hCorta(hasta)) + '…';
        // Los focos se dibujan apenas llegan; los eventos de EONET (servicio
        // externo, puede tardar) y los reportes se suman cuando respondan.
        var extras = Promise.all([
            fetch(API + '?recurso=eonet_historico&desde=' + desde + '&hasta=' + hasta)
                .then(function (r) { return r.json(); }).catch(function () { return null; }),
            fetch(API + '?recurso=reportes&desde=' + desde + '&hasta=' + hasta)
                .then(function (r) { return r.json(); }).catch(function () { return null; })
        ]);
        pedirHist(desde, hasta).then(function (d) {
            if (n !== hist.pedido) { return; }       // llegó tarde: ya se pidió otro periodo
            if (!d || !d.ok) {
                document.getElementById('fenHistResumen').textContent =
                    (d && d.error) ? d.error : 'No fue posible consultar el histórico.';
                return;
            }
            hist.datos = d;
            hist.base = d;
            hist.eventos = [];
            hist.reportes = [];
            hist.resaltado = null;
            pintarMapaHist(d);
            pintarResumenHist(d);
            pintarGraficaHist(d);
            pintarComparacion(d.comparacion);
            extras.then(function (res) {
                if (n !== hist.pedido
                    || document.getElementById('fenHistPlay').getAttribute('aria-pressed') === 'true') { return; }
                hist.eventos = (res[0] && res[0].eventos) ? res[0].eventos : [];
                hist.eonet = res[0] && res[0].ok ? { boy: res[0].en_boyaca, col: res[0].en_colombia } : null;
                hist.reportes = (res[1] && res[1].reportes) ? res[1].reportes : [];
                if (hist.eventos.length || hist.reportes.length || hist.eonet) {
                    pintarMapaHist(d);
                    pintarResumenHist(d);
                }
            });
        }).catch(function (e) {
            if (window.console) { console.warn('Histórico de focos:', e); }
            document.getElementById('fenHistResumen').textContent = 'No fue posible consultar el histórico.';
        });
    }

    function pintarMapaHist(d) {
        if (!hist.capa) { return; }
        hist.capa.clearLayers();
        hist.capaReportes.clearLayers();
        if (d.modo === 'puntos') {
            d.puntos.forEach(function (p) {
                var fija = (p[7] === 1), frp = p[2] || 0;
                L.circleMarker([p[0], p[1]], {
                    renderer: hist.lienzo,
                    radius: 3 + Math.min(7, Math.sqrt(frp) * 0.9),
                    fillColor: fija ? '#78716c' : '#dc2626', color: fija ? '#44403c' : '#7f1d1d',
                    weight: 0.6, fillOpacity: 0.8
                }).bindPopup('<strong>' + (fija ? 'Fuente fija de calor' : 'Foco de calor') + '</strong>'
                    + (p[6] ? ' · ' + hEsc(p[6]) : '')
                    + '<br>' + hHoraLocal(p[3]) + ' (hora de Colombia)'
                    + (p[4] ? '<br>Confianza de la detección: ' + hEsc(CONF_H[p[4]] || p[4]) : '')
                    + (p[2] !== null ? '<br>Potencia radiativa: ' + hNum(p[2]) + ' MW' : '')
                    + '<br><span class="text-muted">NASA FIRMS · VIIRS NOAA-20, '
                    + (p[8] === 'nrt' ? 'tiempo casi real' : 'archivo estándar') + '</span>'
                    + (fija ? '<br><em class="text-muted">Industria u otra fuente permanente, no un incendio.</em>'
                            : '<br><em class="text-muted">Detección térmica satelital, no es un incendio confirmado.</em>')
                ).addTo(hist.capa);
            });
        } else {
            d.celdas.forEach(function (c) {
                L.circleMarker([c[0], c[1]], {
                    renderer: hist.lienzo,
                    radius: 4 + Math.min(14, Math.sqrt(c[2]) * 1.8),
                    fillColor: '#ea580c', color: '#9a3412', weight: 0.8, fillOpacity: 0.55
                }).bindPopup('<strong>' + hNum(c[2]) + (c[2] === 1 ? ' foco de calor' : ' focos de calor') + '</strong>'
                    + ' en esta zona (unos 5 km)'
                    + '<br>Entre el ' + hCorta(c[4]) + ' y el ' + hCorta(c[5])
                    + '<br>Potencia máxima: ' + hNum(c[3]) + ' MW'
                    + '<br><span class="text-muted">Acérquese a un periodo más corto para ver cada foco.</span>'
                ).addTo(hist.capa);
            });
        }
        (hist.eventos || []).forEach(function (e) {
            // EONET se consulta para todo el país (para contar); en el mapa van
            // solo los de Boyacá y su entorno.
            if (e.lat < 4.2 || e.lat > 7.4 || e.lon < -75.1 || e.lon > -71.6) { return; }
            L.circleMarker([e.lat, e.lon], {
                radius: 8, fillColor: '#2563eb', color: '#1e3a8a', weight: 1.5, fillOpacity: 0.85
            }).bindPopup('<strong>' + hEsc(e.titulo) + '</strong><br>' + hEsc(e.categoria) + ' · ' + hCorta(e.fecha)
                + (e.en_boyaca ? '' : '<br><span class="text-muted">Fuera de Boyacá</span>')
                + (e.url ? '<br><a href="' + hEsc(e.url) + '" target="_blank" rel="noopener">Fuente del evento</a>' : '')
                + '<br><span class="text-muted">NASA EONET</span>'
            ).addTo(hist.capa);
        });
        (hist.reportes || []).forEach(function (r) {
            L.circleMarker([r.lat, r.lon], {
                radius: 7, color: '#4c1d95', weight: 1, fillColor: '#7c3aed', fillOpacity: .85
            }).bindPopup('<strong>Reporte ciudadano</strong><br>' + hEsc(r.tipo) + '<br>' + hEsc(r.municipio)
                + '<br>' + hEsc(String(r.creado_en || '').slice(0, 10)) + ' · <em>' + hEsc(r.estado) + '</em>'
            ).addTo(hist.capaReportes);
        });
        if (agua.aplicarCapas) { agua.aplicarCapas(); }
    }

    function pintarResumenHist(d, reproduciendo) {
        var el = document.getElementById('fenHistResumen');
        var selM = document.getElementById('fenHistMun');
        var donde = selM.value ? 'en ' + selM.options[selM.selectedIndex].textContent : 'en Boyacá';
        var periodo = d.desde === d.hasta ? 'el ' + hCorta(d.desde)
            : 'entre el ' + hCorta(d.desde) + ' y el ' + hCorta(d.hasta);
        var html = (reproduciendo ? '<i class="fa-solid fa-play me-1" aria-hidden="true"></i>' : '')
            + (d.total
                ? '<b>' + hNum(d.total) + (d.total === 1 ? ' foco de calor' : ' focos de calor') + '</b> ' + donde + ' '
                  + periodo + (d.dias > 1 ? ' (con focos en ' + hNum(d.dias_con_focos) + ' de ' + hNum(d.dias) + ' días)' : '') + '.'
                : 'Sin focos de calor detectados ' + donde + ' ' + periodo + '.');
        if (!reproduciendo && d.municipios && d.municipios.length && !selM.value) {
            html += ' Municipios con más focos:<span class="fen-hist__top">'
                + d.municipios.slice(0, 5).map(function (m) {
                    return '<button type="button" data-dane="' + hEsc(m.dane) + '" title="Ver solo ' + hEsc(m.nombre) + '">'
                        + hEsc(m.nombre) + ' · ' + hNum(m.focos) + '</button>';
                }).join('') + '</span>';
        }
        var extra = [];
        if (d.modo === 'celdas') { extra.push('Son muchos puntos: el mapa los agrupa en zonas de unos 5 km.'); }
        if (!reproduciendo) {
            var ev = (hist.eventos || []).length, rp = (hist.reportes || []).length;
            if (hist.eonet) {
                extra.push('NASA EONET: ' + hist.eonet.boy + (hist.eonet.boy === 1 ? ' evento' : ' eventos') + ' en Boyacá y '
                    + hist.eonet.col + ' en Colombia.');
            }
            if (rp) { extra.push(rp + (rp === 1 ? ' reporte ciudadano.' : ' reportes ciudadanos.')); }
        }
        (d.avisos || []).forEach(function (a) { extra.push(a); });
        if (extra.length) { html += ' <span class="text-muted">' + hEsc(extra.join(' ')) + '</span>'; }
        el.innerHTML = html;
        el.querySelectorAll('.fen-hist__top button').forEach(function (b) {
            b.addEventListener('click', function () {
                selM.value = b.dataset.dane;
                consultarHist();
            });
        });
    }

    /** Barras de focos por día o por mes; cada barra elige ese periodo. */
    function pintarGraficaHist(d) {
        var cont = document.getElementById('fenHistGraf');
        var serie = d.serie.datos, claves = Object.keys(serie), gran = d.serie.granularidad;
        var n = claves.length;
        if (!n) { cont.innerHTML = ''; return; }
        // El ancho del dibujo es el de la pantalla: así los rótulos se leen igual
        // en un celular que en un computador (con viewBox fijo se encogían).
        var W = Math.max(300, Math.min(1100, cont.clientWidth || 720));
        var H = W < 500 ? 140 : 160, pl = 34, pr = 6, pt = 10, pb = 28;
        var gw = W - pl - pr, gh = H - pt - pb, paso = gw / n, bw = Math.max(1, paso * 0.74);
        var max = 1;
        claves.forEach(function (k) { if (serie[k] > max) { max = serie[k]; } });
        // Escala «redonda» para la rejilla.
        var exp = Math.pow(10, Math.floor(Math.log10(max))), tope = Math.ceil(max / exp) * exp;
        if (tope / 4 < 1) { tope = 4; }
        var svg = '<svg viewBox="0 0 ' + W + ' ' + H + '" role="group" aria-labelledby="fenHistGrafTitulo">';
        for (var g = 0; g <= 4; g++) {
            var v = tope * g / 4, yg = pt + gh - gh * g / 4;
            svg += '<line x1="' + pl + '" x2="' + (W - pr) + '" y1="' + yg.toFixed(1) + '" y2="' + yg.toFixed(1)
                + '" stroke="#eef2f7"/><text x="' + (pl - 5) + '" y="' + (yg + 3.5).toFixed(1)
                + '" text-anchor="end" font-size="10" fill="#6b7280">' + hNum(Math.round(v)) + '</text>';
        }
        claves.forEach(function (k, i) {
            var val = serie[k], x = pl + paso * i, bh = gh * val / tope;
            var res = hist.resaltado && (k === hist.resaltado || k.slice(0, 7) === hist.resaltado);
            var color = res ? '#7f1d1d' : (hist.resaltado ? '#fdba74' : '#f97316');
            var etiqueta = hEtiquetaPeriodo(k) + ': ' + hNum(val) + (val === 1 ? ' foco' : ' focos');
            svg += '<g class="barra" role="button" tabindex="' + (i === n - 1 ? 0 : -1) + '" data-k="' + k + '" aria-label="'
                + etiqueta + '. Ver este periodo en el mapa"><title>' + etiqueta + '</title>'
                + '<rect class="fondo" x="' + x.toFixed(1) + '" y="' + pt + '" width="' + paso.toFixed(2) + '" height="' + gh + '"/>'
                + '<rect class="valor" x="' + (x + (paso - bw) / 2).toFixed(2) + '" y="' + (pt + gh - bh).toFixed(1)
                + '" width="' + bw.toFixed(2) + '" height="' + Math.max(val ? 1 : 0, bh).toFixed(1) + '" rx="' + Math.min(2, bw / 3).toFixed(1)
                + '" fill="' + color + '"/></g>';
            // Rótulos del eje X sin amontonarse.
            var rot = '';
            if (gran === 'mes') {
                var mm = parseInt(k.slice(5), 10);
                if (mm === 1 || i === 0) { rot = k.slice(0, 4); }
                else if (n <= 24) { rot = MESES_H[mm - 1].slice(0, 1).toUpperCase(); }
            } else {
                var dd = parseInt(k.slice(8), 10);
                if (dd === 1 || i === 0) { rot = dd + ' ' + MESES_H[parseInt(k.slice(5, 7), 10) - 1].slice(0, 3); }
                else if (n <= 16 || (dd % 5 === 0 && dd < 30)) { rot = String(dd); }
            }
            if (rot) {
                svg += '<text x="' + (x + paso / 2).toFixed(1) + '" y="' + (H - 12) + '" text-anchor="middle" font-size="10" fill="#4b5768">'
                    + rot + '</text>';
            }
        });
        svg += '</svg>';
        cont.innerHTML = svg;
        document.getElementById('fenHistGrafTitulo').textContent = 'Focos de calor por ' + (gran === 'mes' ? 'mes' : 'día')
            + ', ' + hCorta(d.desde) + ' a ' + hCorta(d.hasta);
        document.getElementById('fenHistGrafAyuda').textContent = 'Focos por ' + (gran === 'mes' ? 'mes' : 'día')
            + '. Toque una barra (o use las flechas y Enter) para ver ese ' + (gran === 'mes' ? 'mes' : 'día') + ' en el mapa.';

        var barras = cont.querySelectorAll('.barra');
        function elegirBarra(b) {
            var k = b.dataset.k;
            if (k.length === 7) {
                elegirPeriodo(k + '-01', hFinMes(parseInt(k.slice(0, 4), 10), parseInt(k.slice(5), 10)));
            } else {
                elegirPeriodo(k, k);
            }
        }
        barras.forEach(function (b, i) {
            b.addEventListener('click', function () { elegirBarra(b); });
            b.addEventListener('keydown', function (e) {
                var j = null;
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); elegirBarra(b); return; }
                if (e.key === 'ArrowRight') { j = Math.min(i + 1, barras.length - 1); }
                if (e.key === 'ArrowLeft') { j = Math.max(i - 1, 0); }
                if (e.key === 'Home') { j = 0; }
                if (e.key === 'End') { j = barras.length - 1; }
                if (j !== null) {
                    e.preventDefault();
                    b.setAttribute('tabindex', '-1');
                    barras[j].setAttribute('tabindex', '0');
                    barras[j].focus();
                }
            });
        });

        // «Subir» un nivel: día → mes → año → todo el archivo.
        var sub = document.getElementById('fenHistSubir');
        var y = parseInt(d.desde.slice(0, 4), 10), m = parseInt(d.desde.slice(5, 7), 10);
        var mismoMes = d.desde.slice(0, 7) === d.hasta.slice(0, 7);
        var mesEntero = mismoMes && d.desde.slice(8) === '01'
            && (d.hasta === hFinMes(y, m) || d.hasta === hist.cob.hasta);
        sub.hidden = false;
        if (mismoMes && !mesEntero) {
            sub.textContent = '↑ Ver todo ' + MESES_H[m - 1] + ' de ' + y;
            sub.onclick = function () { elegirPeriodo(d.desde.slice(0, 7) + '-01', hFinMes(y, m)); };
        } else if (mesEntero) {
            sub.textContent = '↑ Ver todo el año ' + y;
            sub.onclick = function () { elegirPeriodo(y + '-01-01', y + '-12-31'); };
        } else if (d.desde.slice(0, 4) === d.hasta.slice(0, 4)) {
            sub.textContent = '↑ Ver todo el archivo, desde ' + hist.cob.desde.slice(0, 4);
            sub.onclick = function () { elegirPeriodo(hist.cob.desde, hist.cob.hasta); };
        } else {
            sub.hidden = true;
        }
    }

    /* Reproducir mes a mes: el mapa recorre los meses del periodo elegido (o
       del año, si el periodo cabe en un mes) y la gráfica marca el mes en curso. */
    function detenerPlayHist() {
        if (hist.timer) { clearTimeout(hist.timer); hist.timer = null; }
        var b = document.getElementById('fenHistPlay');
        if (b && b.getAttribute('aria-pressed') === 'true') {
            b.setAttribute('aria-pressed', 'false');
            b.innerHTML = '<i class="fa-solid fa-play me-1" aria-hidden="true"></i> <span>Reproducir mes a mes</span>';
            if (hist.base) {
                hist.resaltado = null;
                pintarMapaHist(hist.base);
                pintarResumenHist(hist.base);
                pintarGraficaHist(hist.base);
            }
        }
    }

    document.getElementById('fenHistPlay').addEventListener('click', function () {
        var b = this;
        if (b.getAttribute('aria-pressed') === 'true') { detenerPlayHist(); return; }
        if (!hist.base) { return; }
        var ini = hist.desde, fin = hist.hasta;
        if (ini.slice(0, 7) === fin.slice(0, 7)) {      // un solo mes: se recorre su año
            ini = ini.slice(0, 4) + '-01-01'; fin = ini.slice(0, 4) + '-12-31';
            if (fin > hist.cob.hasta) { fin = hist.cob.hasta; }
            if (ini < hist.cob.desde) { ini = hist.cob.desde; }
        }
        var meses = [], y = parseInt(ini.slice(0, 4), 10), m = parseInt(ini.slice(5, 7), 10);
        while ((y + '-' + (m < 10 ? '0' : '') + m) <= fin.slice(0, 7)) {
            meses.push(y + '-' + (m < 10 ? '0' : '') + m);
            m++; if (m > 12) { m = 1; y++; }
        }
        if (meses.length < 2) { return; }
        b.setAttribute('aria-pressed', 'true');
        b.innerHTML = '<i class="fa-solid fa-pause me-1" aria-hidden="true"></i> <span>Detener</span>';
        var i = 0;
        (function paso() {
            if (b.getAttribute('aria-pressed') !== 'true') { return; }
            if (i >= meses.length) { detenerPlayHist(); return; }
            var k = meses[i++];
            var d0 = k + '-01', d1 = hFinMes(parseInt(k.slice(0, 4), 10), parseInt(k.slice(5), 10));
            if (d0 < hist.cob.desde) { d0 = hist.cob.desde; }
            if (d1 > hist.cob.hasta) { d1 = hist.cob.hasta; }
            pedirHist(d0, d1).then(function (d) {
                if (b.getAttribute('aria-pressed') !== 'true' || !d || !d.ok) { return; }
                hist.datos = d;
                hist.resaltado = k;
                hist.eventos = []; hist.reportes = [];
                pintarMapaHist(d);
                pintarResumenHist(d, true);
                // La gráfica sigue siendo la del periodo completo, con el mes marcado.
                if (hist.base.serie.granularidad === 'mes') { pintarGraficaHist(hist.base); }
                hist.timer = setTimeout(paso, 1400);
            }).catch(function () { detenerPlayHist(); });
        })();
    });

    // La gráfica se dibuja al ancho real: se rehace si cambia el tamaño (girar el celular).
    var hRedim = null;
    window.addEventListener('resize', function () {
        clearTimeout(hRedim);
        hRedim = setTimeout(function () {
            if (hist.activo && hist.base) { pintarGraficaHist(hist.base); pintarComparacion(hist.base.comparacion); }
        }, 250);
    });

    document.getElementById('fenHistAnio').addEventListener('change', function () {
        var y = parseInt(this.value, 10), mes = document.getElementById('fenHistMes').value;
        if (mes && mes !== 'otro') {
            elegirPeriodo(y + '-' + (mes < 10 ? '0' : '') + mes + '-01', hFinMes(y, parseInt(mes, 10)));
        } else {
            elegirPeriodo(y + '-01-01', y + '-12-31');
        }
    });
    document.getElementById('fenHistMes').addEventListener('change', function () {
        var y = parseInt(document.getElementById('fenHistAnio').value, 10), mes = this.value;
        if (!mes || mes === 'otro') { elegirPeriodo(y + '-01-01', y + '-12-31'); return; }
        var mm = parseInt(mes, 10);
        elegirPeriodo(y + '-' + (mm < 10 ? '0' : '') + mm + '-01', hFinMes(y, mm));
    });
    ['fenHistDesde', 'fenHistHasta'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', function () {
            var a = document.getElementById('fenHistDesde').value, b = document.getElementById('fenHistHasta').value;
            if (/^\d{4}-\d{2}-\d{2}$/.test(a) && /^\d{4}-\d{2}-\d{2}$/.test(b)) { elegirPeriodo(a, b); }
        });
    });
    document.getElementById('fenHistMun').addEventListener('change', consultarHist);
    document.getElementById('fenHistFijas').addEventListener('change', consultarHist);
    document.querySelectorAll('[data-rapido]').forEach(function (b) {
        b.addEventListener('click', function () {
            if (!hist.cob) { return; }
            var y = parseInt(document.getElementById('fenHistAnio').value, 10);
            switch (b.dataset.rapido) {
                case 'mes': elegirPeriodo(hSumar(hist.cob.hasta, -29), hist.cob.hasta); break;
                case 'seca': elegirPeriodo((y - 1) + '-12-01', y + '-03-31'); break;
                case 'anio': elegirPeriodo(y + '-01-01', y + '-12-31'); break;
                default: elegirPeriodo(hist.cob.desde, hist.cob.hasta);
            }
        });
    });

    function pintarCalor() {
        if (!estado.mapa) { return; }
        var fen = document.getElementById('fenFiltroFen').value;
        var anio = document.getElementById('fenFiltroAnio').value;
        // El filtro de provincia es uno solo para todo el mapa integrado.
        var selP = document.getElementById('aguaProvincia');
        var prov = selP ? selP.value : '';
        var tablaProv = provinciasDeLaPagina();
        var puntos = [], max = 1;
        var municipios = estado.historico.municipios || {};
        Object.keys(municipios).forEach(function (dane) {
            if (prov) {
                var p = tablaProv[dane];
                if (!p || p.provincia !== prov) { return; }
            }
            var m = municipios[dane], peso;
            if (anio !== 'todos') {
                peso = (m.anios && m.anios[anio]) ? m.anios[anio] : 0;
                if (fen !== 'todos' && peso > 0) {
                    // Sin desglose año×fenómeno: se pondera por la participación del fenómeno.
                    var tot = m.total || 1;
                    peso = peso * ((m.fenomenos && m.fenomenos[fen]) ? m.fenomenos[fen] / tot : 0);
                }
            } else {
                peso = (fen === 'todos') ? (m.total || 0) : ((m.fenomenos && m.fenomenos[fen]) || 0);
            }
            if (peso > 0) { puntos.push([m.lat, m.lon, peso]); if (peso > max) { max = peso; } }
        });
        var datos = puntos.map(function (p) { return [p[0], p[1], Math.min(1, p[2] / max)]; });
        if (estado.capaCalor) { estado.mapa.removeLayer(estado.capaCalor); estado.capaCalor = null; }
        // La mancha de emergencias solo se dibuja cuando es la capa elegida:
        // encima de la coropleta del agua taparía los colores.
        var selCapa = document.getElementById('aguaCapa');
        if (selCapa && selCapa.value !== 'emergencias') { return; }
        var cont = document.getElementById('fenMapaAgua');
        if (!cont || cont.clientWidth === 0) {
            // Lienzo sin tamaño (subpestaña oculta): se reintenta al mostrarse.
            setTimeout(pintarCalor, 200);
            return;
        }
        try {
            estado.capaCalor = L.heatLayer(datos, {
                radius: 28, blur: 22, maxZoom: 11,
                gradient: { 0.2: '#22c55e', 0.5: '#eab308', 0.8: '#f97316', 1: '#ef4444' }
            }).addTo(estado.mapa);
        } catch (e) {
            if (window.console) { console.warn('Capa de calor no disponible:', e); }
        }
    }

    /* ---- reporte ciudadano ---- */
    var wrap = document.getElementById('fenFormWrap');
    document.getElementById('fenBtnReportar').addEventListener('click', function () {
        wrap.hidden = !wrap.hidden;
        if (!wrap.hidden) { wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }
    });

    function municipioMasCercano(lat, lon) {
        var municipios = (estado.historico || {}).municipios || {}, mejor = null, dm = 1e9;
        Object.keys(municipios).forEach(function (dane) {
            var m = municipios[dane];
            var d = Math.pow(m.lat - lat, 2) + Math.pow(m.lon - lon, 2);
            if (d < dm) { dm = d; mejor = { dane: dane, nombre: m.nombre }; }
        });
        return mejor;
    }

    /**
     * ¿El punto cae dentro de algún municipio de Boyacá? Se comprueba contra
     * los polígonos reales, que el mapa ya tiene cargados. Antes se asignaba
     * siempre el municipio más cercano, así que un clic en un departamento
     * vecino quedaba registrado como si fuera de Boyacá.
     */
    function dentroDeBoyaca(lat, lon) {
        if (typeof boyacaData === 'undefined') { return true; }
        for (var k = 0; k < boyacaData.features.length; k++) {
            var g = boyacaData.features[k].geometry;
            var partes = (g.type === 'MultiPolygon') ? g.coordinates : [g.coordinates];
            for (var q = 0; q < partes.length; q++) {
                var anillo = partes[q][0] || [];
                var dentro = false;
                for (var i = 0, j = anillo.length - 1; i < anillo.length; j = i++) {
                    var xi = anillo[i][0], yi = anillo[i][1];
                    var xj = anillo[j][0], yj = anillo[j][1];
                    if (((yi > lat) !== (yj > lat))
                        && (lon < (xj - xi) * (lat - yi) / ((yj - yi) || 1e-12) + xi)) {
                        dentro = !dentro;
                    }
                }
                if (dentro) { return true; }
            }
        }
        return false;
    }

    function fijarPunto(lat, lon) {
        if (!estado.mapa) { return; }
        var aviso = document.getElementById('fenFormMsg');
        if (!dentroDeBoyaca(lat, lon)) {
            if (aviso) {
                aviso.textContent = 'Ese punto está fuera de Boyacá. '
                    + 'Marque un lugar dentro del departamento.';
            }
            return;
        }
        if (aviso && /fuera de Boyacá/.test(aviso.textContent)) { aviso.textContent = ''; }
        document.getElementById('fenLat').value = lat.toFixed(6);
        document.getElementById('fenLon').value = lon.toFixed(6);
        var mun = municipioMasCercano(lat, lon);
        if (mun) {
            document.getElementById('fenMunicipio').value = mun.nombre;
            document.getElementById('fenDane').value = mun.dane;
        }
        if (estado.marcadorReporte) { estado.mapa.removeLayer(estado.marcadorReporte); }
        estado.marcadorReporte = L.marker([lat, lon]).addTo(estado.mapa)
            .bindPopup('Punto del reporte').openPopup();
        if (wrap.hidden) { wrap.hidden = false; }
    }

    document.getElementById('fenBtnUbicacion').addEventListener('click', function () {
        var msg = document.getElementById('fenFormMsg');
        if (!navigator.geolocation) { msg.textContent = 'Su navegador no permite compartir la ubicación.'; return; }
        msg.textContent = 'Obteniendo su ubicación…';
        navigator.geolocation.getCurrentPosition(function (pos) {
            msg.textContent = '';
            iniciarMapa();
            var espera = setInterval(function () {
                if (estado.mapa) {
                    clearInterval(espera);
                    estado.mapa.setView([pos.coords.latitude, pos.coords.longitude], 13);
                    fijarPunto(pos.coords.latitude, pos.coords.longitude);
                }
            }, 200);
        }, function () { msg.textContent = 'No fue posible obtener su ubicación; marque el punto en el mapa.'; });
    });

    document.getElementById('fenForm').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var msg = document.getElementById('fenFormMsg');
        var lat = document.getElementById('fenLat').value;
        if (!lat) { msg.textContent = 'Marque primero el punto en el mapa.'; return; }
        var datos = {
            tipo: document.getElementById('fenTipo').value,
            municipio: document.getElementById('fenMunicipio').value,
            municipio_dane: document.getElementById('fenDane').value,
            lat: parseFloat(lat), lon: parseFloat(document.getElementById('fenLon').value),
            descripcion: document.getElementById('fenDescripcion').value,
            referencia: document.getElementById('fenReferencia').value,
            contacto: document.getElementById('fenContacto').value
        };
        msg.textContent = 'Enviando…';
        fetch(API, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(datos) })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                msg.textContent = d.mensaje || '';
                if (d.ok) {
                    document.getElementById('fenForm').reset();
                    if (estado.marcadorReporte) {
                        estado.marcadorReporte.bindPopup('Reporte enviado. Gracias.').openPopup();
                    }
                }
            })
            .catch(function () { msg.textContent = 'No fue posible enviar el reporte.'; });
    });

    /* ---- directorio de bomberos ---- */
    var bomberosCargados = false;
    function cargarBomberos() {
        if (bomberosCargados) { return; }
        bomberosCargados = true;
        fetch(API + '?recurso=bomberos').then(function (r) { return r.json(); }).then(function (d) {
            estado.bomberos = d.bomberos || [];
            estado.cobertura = d.cobertura || [];
            // Índice de estaciones por nombre del cuerpo, para mostrar sede y dirección.
            estado.porCuerpo = {};
            estado.bomberos.forEach(function (b) {
                estado.porCuerpo[clave(b.nombre.replace(/^Cuerpo de Bomberos de\s*/i, ''))] = b;
            });
            llenarProvincias();
            pintarBomberos();
        }).catch(function () {
            document.getElementById('fenBomberosLista').innerHTML =
                '<p class="text-muted small mb-0">No fue posible cargar el directorio. ' +
                'Use las líneas <a href="tel:123">123</a> y <a href="tel:119">119</a>.</p>';
        });
    }

    function clave(t) {
        return (t || '').toString().toLowerCase()
            .normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]/g, '');
    }

    function llenarProvincias() {
        var sel = document.getElementById('fenFiltroProv');
        var provs = {};
        estado.cobertura.forEach(function (m) { if (m.provincia) { provs[m.provincia] = 1; } });
        Object.keys(provs).sort().forEach(function (p) {
            var o = document.createElement('option'); o.value = p; o.textContent = p; sel.appendChild(o);
        });
    }

    function telefonosHtml(tel) {
        if (!tel) { return ''; }
        return '<span class="fen-op__tel">' + tel.split('/').map(function (t) {
            var n = t.trim(); if (!n) { return ''; }
            return '<a href="tel:' + n.replace(/\s/g, '') + '"><i class="fa-solid fa-phone me-1"></i>' + n + '</a>';
        }).join('') + '</span>';
    }

    function pintarBomberos() {
        var cont = document.getElementById('fenBomberosLista');
        var resumen = document.getElementById('fenDirResumen');
        var q = clave(document.getElementById('fenBuscaBomberos').value);
        var prov = document.getElementById('fenFiltroProv').value;
        var propia = document.getElementById('fenFiltroPropia').value;

        var lista = estado.cobertura.filter(function (m) {
            if (prov && m.provincia !== prov) { return false; }
            if (propia === 'si' && !m.propia) { return false; }
            if (propia === 'no' && m.propia) { return false; }
            if (!q) { return true; }
            if (clave(m.municipio).indexOf(q) >= 0) { return true; }
            // también encuentra por el nombre del cuerpo que lo atiende
            return (m.opciones || []).some(function (o) { return clave(o.cuerpo).indexOf(q) >= 0; });
        });

        resumen.textContent = lista.length === 0
            ? 'Sin resultados. Pruebe con otro nombre o quite los filtros.'
            : lista.length + (lista.length === 1 ? ' municipio' : ' municipios') +
              ' · ' + lista.filter(function (m) { return m.propia; }).length + ' con estación propia';

        if (!lista.length) {
            cont.innerHTML = '<p class="text-muted small mb-0">' +
                (estado.cobertura.length ? 'No hay resultados para esa búsqueda.' :
                 'El directorio aún no ha sido cargado. Use las líneas <a href="tel:123">123</a> y <a href="tel:119">119</a>.') +
                '</p>';
            return;
        }

        cont.innerHTML = lista.map(function (m) {
            var ops = (m.opciones || []).map(function (o) {
                var est = estado.porCuerpo[clave(o.cuerpo)];
                var sede = [];
                // «en X» solo aporta cuando el cuerpo no se llama igual que su municipio sede.
                if (est && est.municipio && clave(est.municipio) !== clave(m.municipio)
                    && clave(est.municipio) !== clave(o.cuerpo)) {
                    sede.push('en ' + est.municipio);
                }
                if (est && est.direccion) { sede.push(est.direccion); }
                return '<div class="fen-op">' +
                    '<span class="fen-op__n">' + o.orden + '</span>' +
                    '<div><span class="fen-op__cuerpo">' + o.cuerpo + '</span>' +
                    (sede.length ? '<div class="fen-op__sede">' + sede.join(' · ') + '</div>' : '') +
                    telefonosHtml(o.telefono) + '</div></div>';
            }).join('');
            return '<article class="fen-dir-card">' +
                '<h6>' + m.municipio +
                '<span class="fen-badge ' + (m.propia ? 'fen-badge--propia">Estación propia' : 'fen-badge--apoyo">Acude a otro municipio') +
                '</span></h6>' +
                '<div class="fen-dir-prov">Provincia de ' + (m.provincia || '—') + '</div>' +
                ops + '</article>';
        }).join('');
    }

    ['fenBuscaBomberos', 'fenFiltroProv', 'fenFiltroPropia'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', pintarBomberos);
    });
    document.getElementById('fenLimpiaDir').addEventListener('click', function () {
        document.getElementById('fenBuscaBomberos').value = '';
        document.getElementById('fenFiltroProv').value = '';
        document.getElementById('fenFiltroPropia').value = '';
        pintarBomberos();
    });
})();
</script>
