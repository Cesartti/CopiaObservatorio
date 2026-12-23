<?php
/**
 * Pestaña «Áreas protegidas» del Observatorio de Medio Ambiente.
 *
 * Áreas del Registro Único Nacional de Áreas Protegidas (RUNAP, Parques
 * Nacionales Naturales) con territorio en Boyacá, descargadas por el motor
 * ETL (lib/etl.php, fuente pnn_runap), y su superposición aproximada con los
 * títulos mineros (ANM) y los bloques de hidrocarburos (ANH).
 *
 * El resumen se lee del disco; las capas se piden a api/v1/capas.php solo
 * cuando se abre la pestaña.
 */
require_once __DIR__ . '/../lib/etl.php';

$apRes = etl_resumen('pnn_runap');
$apInd = $apRes['indicadores'] ?? [];
$apNum = static fn ($n) => number_format((float) $n, 0, ',', '.');
$apFecha = static fn ($iso) => $iso ? etl_fecha_larga((string) $iso) : 'sin fecha';
$apMun = static fn (string $s) => etl_nombre_propio($s);

/** Colores por categoría (los mismos del mapa). */
$apCategorias = [
    'Parque Nacional Natural' => '#14532d',
    'Santuario de Fauna y Flora' => '#0f766e',
    'Reservas Forestales Protectoras Nacionales' => '#4d7c0f',
    'Parques Naturales Regionales' => '#16a34a',
    'Reservas Forestales Protectoras Regionales' => '#84cc16',
    'Distritos Regionales de Manejo Integrado' => '#0284c7',
    'Reserva Natural de la Sociedad Civil' => '#b45309',
];
$apExcluibles = $apRes['zonas_excluibles'] ?? [];
$apCruceMin = $apRes['cruce_mineria'] ?? [];
$apCruceHc = $apRes['cruce_hidrocarburos'] ?? [];
$apParamos = $apRes['paramos'] ?? [];
$apCruceP = $apRes['cruce_paramos'] ?? [];
?>
<?php require_once __DIR__ . '/etl-estilos.php'; ?>
<style>
    .ap-tabla{width:100%;font-size:.82rem;border-collapse:collapse}
    .ap-tabla th{font-size:.72rem;text-transform:uppercase;letter-spacing:.04em;color:#64748b;border-bottom:2px solid #e6ecf6;padding:.4rem .5rem;text-align:left}
    .ap-tabla td{border-bottom:1px dashed #e6ecf6;padding:.4rem .5rem;vertical-align:top}
    .ap-tabla td.num,.ap-tabla th.num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
    .ap-marca{display:inline-block;font-size:.68rem;font-weight:700;border-radius:999px;padding:.05rem .45rem;background:#fee2e2;color:#991b1b;margin-left:.3rem;white-space:nowrap}
</style>

<article class="content-card" id="areas-protegidas">
    <div class="etl-cab" style="--etl-cab:linear-gradient(135deg,#052e16,#166534 55%,#0369a1)">
        <div>
            <h3><i class="fa-solid fa-tree me-1" aria-hidden="true"></i> Áreas protegidas y páramos de Boyacá</h3>
            <p>Parques, santuarios, reservas y distritos de manejo inscritos en el Registro Único Nacional de Áreas Protegidas (RUNAP) y páramos delimitados por el Ministerio de Ambiente, con los títulos mineros y bloques de hidrocarburos que se superponen con ellos. Se actualiza de forma automática.</p>
        </div>
        <div class="etl-cab__fecha"><span>Datos al</span><b><?= htmlspecialchars($apFecha($apRes['generado'] ?? null)) ?></b></div>
    </div>

    <?php if (!$apRes): ?>
        <div class="alert alert-warning small mb-0">Todavía no hay datos descargados del RUNAP. Se cargarán en la próxima actualización automática.</div>
    <?php else: ?>
    <div class="etl-grid">
        <div class="etl-kpi"><b><?= $apNum($apInd['areas'] ?? 0) ?></b><span>áreas protegidas con territorio en <?= $apNum($apInd['municipios_con_areas'] ?? 0) ?> municipios</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['hectareas_boyaca'] ?? 0) ?></b><span>hectáreas protegidas dentro de Boyacá (aprox.)</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['areas_nacionales'] ?? 0) ?> · <?= $apNum($apInd['areas_regionales'] ?? 0) ?></b><span>áreas nacionales · regionales</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['reservas_sociedad_civil'] ?? 0) ?></b><span>reservas naturales de la sociedad civil</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['titulos_superpuestos'] ?? 0) ?></b><span>títulos mineros se superponen con <?= $apNum($apInd['areas_con_titulos'] ?? 0) ?> áreas</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['titulos_en_zonas_excluibles'] ?? 0) ?></b><span>de ellos en parques, santuarios o reservas forestales protectoras</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['bloques_hidrocarburos_superpuestos'] ?? 0) ?></b><span>bloques de hidrocarburos con contrato se superponen con áreas</span></div>
    </div>
    <?php if ($apParamos): ?>
    <div class="etl-grid">
        <div class="etl-kpi"><b><?= $apNum($apInd['paramos'] ?? 0) ?></b><span>complejos de páramo delimitados con territorio en <?= $apNum($apInd['municipios_con_paramo'] ?? 0) ?> municipios</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['hectareas_paramo_boyaca'] ?? 0) ?></b><span>hectáreas de páramo delimitado en Boyacá (aprox.)</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['titulos_en_paramos'] ?? 0) ?></b><span>títulos mineros vigentes se superponen con páramos (≈ <?= $apNum($apInd['hectareas_mineras_en_paramos'] ?? 0) ?> ha)</span></div>
        <div class="etl-kpi"><b><?= $apNum($apInd['bloques_en_paramos'] ?? 0) ?></b><span>bloques de hidrocarburos con contrato se superponen con páramos</span></div>
    </div>
    <?php endif; ?>

    <div class="etl-capas" id="apCapas" role="group" aria-label="Capas del mapa">
        <strong class="me-1">Capas:</strong>
        <label><input type="checkbox" data-capa="areas" checked><span><i class="etl-sim etl-sim--area" style="background:#16a34a"></i> Áreas protegidas <small>(<?= $apNum($apInd['areas'] ?? 0) ?>)</small></span></label>
        <?php if ($apParamos): ?><label><input type="checkbox" data-capa="paramos" checked><span><i class="etl-sim etl-sim--area" style="background:repeating-linear-gradient(45deg,#7c3aed 0 2px,#ede9fe 2px 4px)"></i> Páramos delimitados <small>(<?= $apNum(count($apParamos)) ?>)</small></span></label><?php endif; ?>
        <label><input type="checkbox" data-capa="titulos"><span><i class="etl-sim etl-sim--area" style="background:#1f2937"></i> Títulos mineros vigentes</span></label>
        <label><input type="checkbox" data-capa="bloques"><span><i class="etl-sim etl-sim--area" style="background:transparent;border:2px dashed #ea580c"></i> Bloques de hidrocarburos</span></label>
    </div>
    <div id="apMapa" class="etl-mapa" role="region" aria-label="Mapa de áreas protegidas en Boyacá"></div>
    <div class="etl-leyenda" aria-label="Categoría del área protegida">
        <strong>Categoría:</strong>
        <?php foreach ($apRes['por_categoria'] ?? [] as $cat => $d): ?>
            <span><i style="background:<?= $apCategorias[$cat] ?? '#94a3b8' ?>"></i><?= htmlspecialchars((string) $cat) ?></span>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-5">
            <h6 class="fw-bold mb-1">Áreas y hectáreas por categoría</h6>
            <ul class="etl-lista">
                <?php foreach ($apRes['por_categoria'] ?? [] as $cat => $d): ?>
                    <li><span><i class="etl-sim etl-sim--area me-1" style="background:<?= $apCategorias[$cat] ?? '#94a3b8' ?>"></i><?= htmlspecialchars((string) $cat) ?> <small class="text-muted">(<?= $apNum($d['areas']) ?>)</small></span><b><?= $apNum($d['hectareas']) ?> ha</b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Áreas más extensas en Boyacá</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($apRes['areas_mayores'] ?? [], 0, 8) as $a): ?>
                    <li><span><?= htmlspecialchars((string) $a['nombre']) ?></span><b><?= $apNum($a['hectareas_boyaca']) ?> ha</b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-3">
            <h6 class="fw-bold mb-1">Municipios con más áreas</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($apRes['por_municipio'] ?? [], 0, 8, true) as $m => $n): ?>
                    <li><span><?= htmlspecialchars($apMun((string) $m)) ?></span><b><?= $apNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <h5 class="fw-bold mt-4 mb-1"><i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i> Superposición con minería e hidrocarburos</h5>
    <p class="etl-nota mb-2">Cruce entre los polígonos del RUNAP y los títulos mineros vigentes de la ANM (corte del <?= htmlspecialchars($apFecha($apCruceMin['corte'] ?? null)) ?>) y los bloques con contrato de la ANH (corte del <?= htmlspecialchars($apFecha($apCruceHc['corte'] ?? null)) ?>). <span class="ap-marca">zona excluible</span> marca las categorías que el Código de Minas señala como excluibles de la minería.</p>
    <div class="row g-3">
        <div class="col-lg-5">
            <h6 class="fw-bold mb-1">Áreas con títulos mineros superpuestos</h6>
            <table class="ap-tabla">
                <thead><tr><th>Área protegida</th><th class="num">Títulos</th><th class="num">Ha aprox.</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($apCruceMin['por_area'] ?? [], 0, 12, true) as $nombre => $d): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $nombre) ?><?= in_array($d['categoria'], $apExcluibles, true) ? '<span class="ap-marca">zona excluible</span>' : '' ?><br><small class="text-muted"><?= htmlspecialchars((string) $d['categoria']) ?></small></td>
                        <td class="num"><?= $apNum($d['titulos']) ?></td>
                        <td class="num"><?= $apNum($d['hectareas']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-7">
            <h6 class="fw-bold mb-1">Títulos con mayor superposición</h6>
            <table class="ap-tabla">
                <thead><tr><th>Título</th><th>Mineral</th><th>Área protegida</th><th class="num">Ha aprox.</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($apCruceMin['titulos'] ?? [], 0, 12) as $t): ?>
                    <tr>
                        <td><b><?= htmlspecialchars((string) $t['expediente']) ?></b><br><small class="text-muted"><?= htmlspecialchars(etl_nombre_propio((string) ($t['titular'] ?? ''))) ?></small></td>
                        <td><?= htmlspecialchars((string) ($t['familia'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) $t['area']) ?><?= in_array($t['categoria'], $apExcluibles, true) ? '<span class="ap-marca">zona excluible</span>' : '' ?></td>
                        <td class="num"><?= $apNum($t['hectareas']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($apParamos): ?>
    <h5 class="fw-bold mt-4 mb-1"><i class="fa-solid fa-mountain-sun me-1" aria-hidden="true"></i> Páramos delimitados</h5>
    <p class="etl-nota mb-2">Complejos de páramo delimitados por resolución del Ministerio de Ambiente. La Ley 1930 de 2018 prohíbe en ellos la exploración y explotación minera y de hidrocarburos. Muchos títulos son anteriores a la delimitación, y una superposición de polígonos no indica por sí sola que haya actividad dentro del páramo.</p>
    <div class="row g-3">
        <div class="col-lg-6">
            <table class="ap-tabla">
                <thead><tr><th>Páramo</th><th class="num">Ha en Boyacá</th><th class="num">Títulos</th></tr></thead>
                <tbody>
                <?php foreach ($apParamos as $pp): ?>
                    <tr>
                        <td><b><?= htmlspecialchars((string) $pp['nombre']) ?></b><br><small class="text-muted"><?= htmlspecialchars((string) ($pp['acto'] ?? '')) ?></small></td>
                        <td class="num"><?= $apNum($pp['hectareas_boyaca'] ?? 0) ?></td>
                        <td class="num"><?= $apNum($pp['titulos_mineros'] ?? 0) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-6">
            <h6 class="fw-bold mb-1">Títulos con mayor superposición con páramos</h6>
            <table class="ap-tabla">
                <thead><tr><th>Título</th><th>Páramo</th><th class="num">Ha aprox.</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($apCruceP['titulos'] ?? [], 0, 10) as $t): ?>
                    <tr>
                        <td><b><?= htmlspecialchars((string) $t['expediente']) ?></b> · <?= htmlspecialchars((string) ($t['familia'] ?? '')) ?><br><small class="text-muted"><?= htmlspecialchars(etl_nombre_propio((string) ($t['titular'] ?? ''))) ?> · inscrito <?= htmlspecialchars((string) ($t['inscripcion'] ?? '')) ?></small></td>
                        <td><?= htmlspecialchars((string) $t['area']) ?></td>
                        <td class="num"><?= $apNum($t['hectareas']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php foreach ($apCruceP['bloques'] ?? [] as $b): ?>
                <p class="etl-nota mt-2 mb-0"><i class="fa-solid fa-oil-well me-1" aria-hidden="true"></i>Bloque <?= htmlspecialchars(etl_nombre_propio((string) $b['contrato'])) ?> (<?= htmlspecialchars(etl_nombre_propio((string) $b['operador'])) ?>, <?= htmlspecialchars(etl_nombre_propio((string) $b['estado'])) ?>): ≈ <?= $apNum($b['hectareas']) ?> ha sobre el páramo <?= htmlspecialchars((string) $b['area']) ?>.</p>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($apCruceHc['bloques'])): ?>
    <h6 class="fw-bold mt-3 mb-1">Bloques de hidrocarburos que se superponen con áreas protegidas</h6>
    <table class="ap-tabla">
        <thead><tr><th>Bloque</th><th>Operador</th><th>Estado</th><th>Área protegida</th><th class="num">Ha aprox.</th></tr></thead>
        <tbody>
        <?php foreach ($apCruceHc['bloques'] as $b): ?>
            <tr>
                <td><b><?= htmlspecialchars(etl_nombre_propio((string) $b['contrato'])) ?></b></td>
                <td><?= htmlspecialchars(etl_nombre_propio((string) $b['operador'])) ?></td>
                <td><?= htmlspecialchars(etl_nombre_propio((string) $b['estado'])) ?></td>
                <td><?= htmlspecialchars((string) $b['area']) ?><?= in_array($b['categoria'], $apExcluibles, true) ? '<span class="ap-marca">zona excluible</span>' : '' ?></td>
                <td class="num"><?= $apNum($b['hectareas']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <p class="etl-nota mt-3 mb-1"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i><?= htmlspecialchars((string) ($apRes['nota'] ?? '')) ?></p>
    <p class="etl-nota mb-0">
        Fuentes: <a href="https://runap.parquesnacionales.gov.co/" target="_blank" rel="noopener">RUNAP · Parques Nacionales Naturales de Colombia</a>, páramos delimitados del Ministerio de Ambiente (datos abiertos),
        Agencia Nacional de Minería y Agencia Nacional de Hidrocarburos. Información de referencia; no reemplaza la consulta oficial ante la autoridad ambiental.
        Datos abiertos en <a href="api/v1/areas-protegidas.php" target="_blank" rel="noopener">api/v1/areas-protegidas.php</a> (resumen y cruces) y <code>?capa=areas</code>, <code>paramos</code> (GeoJSON).
    </p>
    <?php endif; ?>
</article>

<?php if ($apRes): ?>
<?php if (empty($GLOBALS['etl_mapa_js'])): $GLOBALS['etl_mapa_js'] = true; ?>
<script src="assets/js/etl-explorar.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-explorar.js') ?>" defer></script>
<script src="assets/js/etl-mapa.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-mapa.js') ?>" defer></script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var CAT = <?= json_encode($apCategorias, JSON_UNESCAPED_UNICODE) ?>;
    var esc = EtlMapa.esc, titulo = EtlMapa.titulo, fila = EtlMapa.fila, numero = EtlMapa.numero;
    function fecha(v) { return v ? v.split('-').reverse().join('/') : ''; }
    EtlMapa({
        mapa: 'apMapa', boton: '[data-bs-target="#p-areas-protegidas"]', hash: 'areas-protegidas',
        fuente: 'pnn_runap', atribucion: 'RUNAP · PNN, ANM, ANH', interruptores: '#apCapas',
        explorar: { capas: {
            areas: {
                titulo: 'Áreas protegidas', uno: 'área protegida', varios: 'áreas protegidas',
                explica: 'Territorios con protección legal inscritos en el Registro Único Nacional de Áreas Protegidas (RUNAP). La fecha es la de registro y las hectáreas son la parte que queda dentro de Boyacá.',
                fecha: function (p) { return p.inscrita; }, ha: function (p) { return p.hectareas_boyaca; },
                columnas: [['Nombre', 'nombre'], ['Categoría', 'categoria'], ['Autoridad', 'autoridad'], ['Ha en Boyacá', 'hectareas_boyaca'], ['Títulos mineros encima', 'titulos_mineros'], ['Bloques de hidrocarburos', 'bloques_hidrocarburos'], ['Registrada', function (p) { return String(p.inscrita || '').split('-').reverse().join('/'); }]]
            },
            paramos: {
                titulo: 'Páramos delimitados', uno: 'páramo', varios: 'páramos',
                explica: 'Páramos con límites oficiales. Son fábricas de agua y en ellos la ley prohíbe la minería (Ley 1930 de 2018). El año es el de la resolución que los delimitó.',
                fecha: function (p) { var a = String(p.acto).match(/(19|20)\d\d/g); return a ? a[a.length - 1] : null; },
                ha: function (p) { return p.hectareas_boyaca; },
                columnas: [['Páramo', 'nombre'], ['Resolución', 'acto'], ['Ha en Boyacá', 'hectareas_boyaca'], ['Títulos mineros encima', 'titulos_mineros'], ['Municipios', function (p) { return EtlMapa.titulo(p.municipios); }]]
            }
        } },
        orden: ['areas', 'paramos', 'bloques', 'titulos'],
        capas: {
            areas: {
                estilo: function (f) {
                    var c = CAT[f.properties.categoria] || '#94a3b8';
                    return { color: c, weight: 1.2, fillColor: c, fillOpacity: 0.35 };
                },
                popup: function (p) {
                    return '<b>' + esc(p.nombre) + '</b>' + fila('Categoría', p.categoria) + fila('Condición', titulo(p.condicion)) +
                        fila('Autoridad', p.autoridad) + fila('Hectáreas (total)', numero(Math.round(p.hectareas))) +
                        fila('Hectáreas en Boyacá (aprox.)', numero(p.hectareas_boyaca)) + fila('Municipios', titulo(p.municipios)) +
                        fila('Inscrita', fecha(p.inscrita)) +
                        (p.titulos_mineros ? fila('Títulos mineros superpuestos', p.titulos_mineros + ' (≈ ' + numero(p.hectareas_mineras) + ' ha)') : '') +
                        (p.bloques_hidrocarburos ? fila('Bloques de hidrocarburos superpuestos', p.bloques_hidrocarburos) : '');
                }
            },
            paramos: {
                estilo: function () { return { color: '#6d28d9', weight: 1.4, fillColor: '#8b5cf6', fillOpacity: 0.22, dashArray: '2 3' }; },
                popup: function (p) {
                    return '<b>Páramo ' + esc(p.nombre) + '</b>' + fila('Delimitación', p.acto) + fila('Escala', p.escala ? '1:' + p.escala : '') +
                        fila('Hectáreas en Boyacá (aprox.)', numero(p.hectareas_boyaca)) +
                        fila('Municipios', titulo(p.municipios)) +
                        (p.titulos_mineros ? fila('Títulos mineros superpuestos', p.titulos_mineros + ' (≈ ' + numero(p.hectareas_mineras) + ' ha)') : '') +
                        (p.bloques_hidrocarburos ? fila('Bloques de hidrocarburos superpuestos', p.bloques_hidrocarburos) : '');
                }
            },
            titulos: {
                fuente: 'anm_mineria', capa: 'titulos',
                estilo: function () { return { color: '#111827', weight: 1, fillColor: '#1f2937', fillOpacity: 0.55 }; },
                popup: function (p) {
                    return '<b>Título ' + esc(p.expediente) + '</b>' + fila('Titular', p.titular) + fila('Minerales', p.minerales) +
                        fila('Etapa', p.etapa) + fila('Municipios', titulo(p.municipios));
                }
            },
            bloques: {
                fuente: 'anh_geovisor', capa: 'areas',
                estilo: function () { return { color: '#ea580c', weight: 1.6, dashArray: '6 4', fill: false }; },
                popup: function (p) {
                    return '<b>Bloque ' + esc(titulo(p.contrato)) + '</b>' + fila('Operador', p.operador) + fila('Estado', titulo(p.estado));
                }
            }
        }
    });
});
</script>
<?php endif; ?>
