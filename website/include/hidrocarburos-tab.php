<?php
/**
 * Pestaña «Hidrocarburos en Boyacá» del Observatorio Económico.
 *
 * Los datos salen del Geovisor de la ANH a través del motor ETL
 * (lib/etl.php): el resumen se lee del disco al pintar la página y las capas
 * del mapa se piden a api/v1/hidrocarburos.php solo cuando se abre la pestaña.
 *
 * Variables del scope (observatorio.php): $obs, $slug.
 */
require_once __DIR__ . '/../lib/etl.php';

$hcRes = etl_resumen('anh_geovisor');
$hcInd = $hcRes['indicadores'] ?? [];
$hcFecha = !empty($hcRes['generado']) ? strtotime((string) $hcRes['generado']) : null;
$hcMeses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$hcFechaTxt = $hcFecha ? (int) date('j', $hcFecha) . ' de ' . $hcMeses[(int) date('n', $hcFecha)] . ' de ' . date('Y', $hcFecha) : 'sin fecha';

/** Etiquetas legibles para los estados del mapa de tierras. */
$hcEstados = [
    'PRODUCCION' => ['Producción', '#b45309'],
    'EXPLORACION' => ['Exploración', '#2563eb'],
    'EVALUACION' => ['Evaluación', '#7c3aed'],
    'ESTUDIO ANH' => ['Estudio ANH', '#0d9488'],
    'SIN ASIGNAR' => ['Sin asignar', '#94a3b8'],
    'BASAMENTO CRISTALINO' => ['Basamento cristalino', '#a8a29e'],
    'AMBIENTAL' => ['Ambiental', '#16a34a'],
];
$hcNum = static fn ($n) => number_format((float) $n, 0, ',', '.');
$hcTitulo = static function (string $s): string {
    $s = mb_convert_case(mb_strtolower($s, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    $s = preg_replace_callback('/(?<=\s)(De|Del|La|Las|Los|Y|E)(?=\s)/u', static fn ($m) => mb_strtolower($m[0], 'UTF-8'), $s) ?? $s;

    return preg_replace_callback('/\b(S\.a\.|Sa|S A|Ltd|Ag|B\.v\.|Anh|Ecp)(?=\s|$|\))/u', static fn ($m) => mb_strtoupper($m[0], 'UTF-8'), $s) ?? $s;
};
$hcOperadorTop = $hcRes['operadores'] ?? [];
$hcOpNombre = $hcOperadorTop ? (string) array_key_first($hcOperadorTop) : '';
?>
<style>
    .hc-cab{border-radius:16px;padding:1.1rem 1.25rem;color:#fff;background:linear-gradient(135deg,#1f2937,#78350f);display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between;margin-bottom:1rem}
    .hc-cab h3{font-size:1.15rem;font-weight:800;margin:0 0 .25rem}
    .hc-cab p{margin:0;font-size:.86rem;opacity:.92;max-width:760px}
    .hc-cab__fecha{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.28);border-radius:12px;padding:.5rem .85rem;font-size:.78rem;text-align:center}
    .hc-cab__fecha b{display:block;font-size:.95rem}
    .hc-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:.75rem;margin:0 0 1rem}
    .hc-kpi{background:#f8fafc;border:1px solid #e6ecf6;border-radius:12px;padding:.8rem .9rem}
    .hc-kpi b{display:block;font-size:1.5rem;font-weight:800;color:var(--obs-color,#0d6efd);line-height:1.1}
    .hc-kpi span{font-size:.78rem;color:#5d6b80;line-height:1.25;display:block}
    #hcMapa{width:100%;height:560px;border-radius:14px;border:1px solid #e6ecf6;background:#eef2f7;z-index:0}
    @media (max-width:575.98px){#hcMapa{height:440px}}
    .hc-capas{display:flex;flex-wrap:wrap;gap:.4rem 1rem;align-items:center;background:#f6f9ff;border:1px solid #e3ebfa;border-radius:12px;padding:.5rem .75rem;margin-bottom:.6rem;font-size:.85rem}
    .hc-capas label{cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:.35rem}
    .hc-capas input{cursor:pointer}
    .hc-capas input:not(:checked)+span{opacity:.5}
    .hc-capas small{color:#64748b;font-variant-numeric:tabular-nums}
    .hc-sim{display:inline-block;width:.7rem;height:.7rem;border-radius:50%;border:1px solid rgba(0,0,0,.25);vertical-align:middle}
    .hc-sim--linea{border-radius:0;height:3px;width:1rem;border:none}
    .hc-sim--area{border-radius:3px}
    .hc-leyenda{display:flex;flex-wrap:wrap;gap:.5rem 1rem;margin-top:.6rem;font-size:.8rem;color:#4b5768}
    .hc-leyenda i{width:12px;height:12px;border-radius:3px;display:inline-block;margin-right:.3rem;vertical-align:-1px;opacity:.85}
    .hc-lista{list-style:none;padding:0;margin:.4rem 0 0}
    .hc-lista li{display:flex;justify-content:space-between;gap:.75rem;padding:.35rem 0;border-bottom:1px dashed #e6ecf6;font-size:.86rem}
    .hc-lista li:last-child{border-bottom:none}
    .hc-lista li b{color:var(--obs-color,#0d6efd);font-variant-numeric:tabular-nums}
    .hc-nota{font-size:.78rem;color:#5d6b80}
    .hc-pop{font-size:.82rem;line-height:1.35}
    .hc-pop b{display:block;font-size:.9rem;margin-bottom:.15rem}
</style>

<article class="content-card" id="hidrocarburos">
    <div class="hc-cab">
        <div>
            <h3><i class="fa-solid fa-oil-well me-1" aria-hidden="true"></i> Hidrocarburos en Boyacá</h3>
            <p>Áreas del mapa de tierras, pozos, sísmica y rezumaderos que la Agencia Nacional de Hidrocarburos publica en su geovisor, recortados al territorio de Boyacá y actualizados de forma automática.</p>
        </div>
        <div class="hc-cab__fecha"><span>Datos al</span><b><?= htmlspecialchars($hcFechaTxt) ?></b></div>
    </div>

    <?php if (!$hcRes): ?>
        <div class="alert alert-warning small mb-0">Todavía no hay datos descargados de la ANH. Se cargarán en la próxima actualización automática.</div>
    <?php else: ?>
    <div class="hc-grid">
        <div class="hc-kpi"><b><?= $hcNum($hcInd['pozos'] ?? 0) ?></b><span>pozos registrados en <?= $hcNum($hcInd['municipios_con_pozos'] ?? 0) ?> municipios</span></div>
        <div class="hc-kpi"><b><?= $hcNum($hcInd['areas_produccion'] ?? 0) ?></b><span>áreas en producción</span></div>
        <div class="hc-kpi"><b><?= $hcNum($hcInd['areas_exploracion'] ?? 0) ?></b><span>áreas en exploración</span></div>
        <div class="hc-kpi"><b><?= $hcNum($hcInd['sismica2d_km'] ?? 0) ?> km</b><span><?= $hcNum($hcInd['sismica2d_lineas'] ?? 0) ?> líneas de sísmica 2D</span></div>
        <div class="hc-kpi"><b><?= $hcNum($hcInd['rezumaderos'] ?? 0) ?></b><span>rezumaderos (afloramientos naturales)</span></div>
        <?php if ($hcOpNombre !== ''): ?>
        <div class="hc-kpi"><b><?= $hcNum($hcOperadorTop[$hcOpNombre]) ?></b><span>áreas operadas por <?= htmlspecialchars($hcTitulo($hcOpNombre)) ?>, el operador con más áreas</span></div>
        <?php endif; ?>
    </div>

    <div class="hc-capas" id="hcCapas" role="group" aria-label="Capas del mapa">
        <strong class="me-1">Capas:</strong>
        <label><input type="checkbox" data-capa="areas" checked><span><i class="hc-sim hc-sim--area" style="background:#b45309"></i> Áreas <small>(<?= $hcNum($hcInd['areas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="pozos" checked><span><i class="hc-sim" style="background:#111827"></i> Pozos <small>(<?= $hcNum($hcInd['pozos'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="sismica3d" checked><span><i class="hc-sim hc-sim--area" style="background:#db2777"></i> Sísmica 3D <small>(<?= $hcNum($hcInd['sismica3d_programas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="sismica2d"><span><i class="hc-sim hc-sim--linea" style="background:#475569"></i> Sísmica 2D <small>(<?= $hcNum($hcInd['sismica2d_lineas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="rezumaderos" checked><span><i class="hc-sim" style="background:#16a34a"></i> Rezumaderos <small>(<?= $hcNum($hcInd['rezumaderos'] ?? 0) ?>)</small></span></label>
    </div>
    <div id="hcMapa" role="region" aria-label="Mapa de hidrocarburos en Boyacá"></div>
    <div class="hc-leyenda" aria-label="Estado de las áreas">
        <strong>Estado del área:</strong>
        <?php foreach ($hcRes['areas_por_estado'] ?? [] as $e => $n):
            $et = $hcEstados[$e] ?? [$hcTitulo((string) $e), '#94a3b8']; ?>
            <span><i style="background:<?= $et[1] ?>"></i><?= htmlspecialchars($et[0]) ?> (<?= (int) $n ?>)</span>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Pozos por municipio</h6>
            <ul class="hc-lista">
                <?php foreach (array_slice($hcRes['pozos_por_municipio'] ?? [], 0, 10, true) as $m => $n): ?>
                    <li><span><?= htmlspecialchars($hcTitulo((string) $m)) ?></span><b><?= $hcNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Áreas por estado</h6>
            <ul class="hc-lista">
                <?php foreach ($hcRes['areas_por_estado'] ?? [] as $e => $n): ?>
                    <li><span><i class="hc-sim hc-sim--area me-1" style="background:<?= $hcEstados[$e][1] ?? '#94a3b8' ?>"></i><?= htmlspecialchars(($hcEstados[$e][0] ?? $hcTitulo((string) $e))) ?></span><b><?= (int) $n ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Operadores con más áreas</h6>
            <ul class="hc-lista">
                <?php foreach (array_slice($hcOperadorTop, 0, 8, true) as $o => $n): ?>
                    <li><span><?= htmlspecialchars($hcTitulo((string) $o)) ?></span><b><?= (int) $n ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <p class="hc-nota mt-3 mb-1"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>Se cuentan las áreas, líneas sísmicas y programas 3D que tocan el territorio de Boyacá, aunque una parte quede en departamentos vecinos; en el mapa esa parte se ve atenuada. Pozos y rezumaderos se asignan al municipio donde cae el punto.</p>
    <p class="hc-nota mb-0">
        Fuente: <a href="<?= htmlspecialchars((string) ($hcRes['visor'] ?? 'https://geovisor.anh.gov.co/')) ?>" target="_blank" rel="noopener">Geovisor de la Agencia Nacional de Hidrocarburos (ANH)</a>.
        Información de referencia; para trámites consulte la fuente oficial.
        Datos abiertos en <a href="api/v1/hidrocarburos.php" target="_blank" rel="noopener">api/v1/hidrocarburos.php</a> (resumen) y <code>?capa=pozos</code>, <code>areas</code>, <code>sismica2d</code>, <code>sismica3d</code>, <code>rezumaderos</code> (GeoJSON).
    </p>
    <?php endif; ?>
</article>

<?php if ($hcRes): ?>
<script>
(function () {
    var ESTADOS = <?= json_encode(array_map(static fn ($e) => ['n' => $e[0], 'c' => $e[1]], $hcEstados), JSON_UNESCAPED_UNICODE) ?>;
    var hc = { mapa: null, capas: {}, cargando: {} };

    function cargarScript(src, cb) {
        var s = document.createElement('script'); s.src = src; s.onload = cb; document.head.appendChild(s);
    }
    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function titulo(s) {
        return String(s || '').toLowerCase().replace(/(^|\s|\()([a-záéíóúñ])/g, function (m, a, b) { return a + b.toUpperCase(); });
    }
    function fila(etq, v) { return v == null || v === '' ? '' : '<div>' + etq + ': ' + esc(v) + '</div>'; }

    var ESTILO = {
        areas: function (f) {
            var e = ESTADOS[f.properties.estado] || { c: '#94a3b8' };
            // Las zonas de referencia (ambiental, basamento, sin asignar, estudio)
            // cubren casi todo el departamento: van con poco o ningún relleno
            // para que no tapen los bloques en producción o exploración.
            var tenue = { 'AMBIENTAL': 0, 'BASAMENTO CRISTALINO': 0, 'SIN ASIGNAR': 0, 'ESTUDIO ANH': 0.08 }[f.properties.estado];
            return { color: e.c, weight: tenue === undefined ? 1.5 : 1, dashArray: tenue === 0 ? '5 4' : null,
                     fillColor: e.c, fillOpacity: tenue === undefined ? 0.28 : tenue };
        },
        sismica3d: function () { return { color: '#db2777', weight: 1.5, dashArray: '4 3', fillColor: '#db2777', fillOpacity: 0.08 }; },
        sismica2d: function () { return { color: '#475569', weight: 1, opacity: 0.7 }; }
    };
    var POPUP = {
        areas: function (p) {
            var e = ESTADOS[p.estado];
            return '<b>' + esc(p.area || p.contrato) + '</b>' + fila('Estado', e ? e.n : titulo(p.estado)) +
                fila('Clasificación', titulo(p.clasificacion)) + fila('Contrato', p.contrato) + fila('Tipo', p.tipo_contrato) +
                fila('Operador', p.operador) + fila('Cuenca', p.cuenca) +
                (p.hectareas ? fila('Hectáreas', Math.round(p.hectareas).toLocaleString('es-CO')) : '');
        },
        pozos: function (p) { return '<b>' + esc(p.pozo) + '</b>' + fila('Código UWI', p.uwi) + fila('Municipio', titulo(p.municipio)) + fila('Cuenca', titulo(p.cuenca)); },
        sismica3d: function (p) { return '<b>' + esc(p.programa) + '</b>' + fila('Empresa', p.empresa) + fila('Cuenca', titulo(p.cuenca)) + (p.area_km2 ? fila('Área', p.area_km2.toLocaleString('es-CO') + ' km²') : ''); },
        sismica2d: function (p) { return '<b>' + esc(p.programa) + '</b>' + fila('Empresa', p.empresa) + fila('Año', p.anio) + (p.longitud_km ? fila('Longitud', p.longitud_km.toLocaleString('es-CO') + ' km') : ''); },
        rezumaderos: function (p) { return '<b>Rezumadero ' + esc(p.nombre || '') + '</b>' + fila('Tipo', titulo(p.tipo)) + fila('Litología', p.litologia) + fila('Municipio', titulo(p.municipio)); }
    };
    // Orden de dibujo: áreas al fondo, puntos encima.
    var ORDEN = ['areas', 'sismica3d', 'sismica2d', 'pozos', 'rezumaderos'];

    function capaLeaflet(nombre, geo) {
        var opciones = {
            onEachFeature: function (f, l) { l.bindPopup('<div class="hc-pop">' + POPUP[nombre](f.properties) + '</div>'); }
        };
        if (ESTILO[nombre]) { opciones.style = ESTILO[nombre]; }
        if (nombre === 'pozos') {
            opciones.pointToLayer = function (f, ll) {
                return L.circleMarker(ll, { radius: 3, color: '#fff', weight: 0.6, fillColor: '#111827', fillOpacity: 0.85 });
            };
        }
        if (nombre === 'rezumaderos') {
            opciones.pointToLayer = function (f, ll) {
                return L.circleMarker(ll, { radius: 5, color: '#fff', weight: 1, fillColor: '#16a34a', fillOpacity: 0.95 });
            };
        }
        return L.geoJSON(geo, opciones);
    }

    function mostrar(nombre, visible) {
        if (!hc.mapa) { return; }
        if (!visible) {
            if (hc.capas[nombre]) { hc.mapa.removeLayer(hc.capas[nombre]); }
            return;
        }
        if (hc.capas[nombre]) { hc.capas[nombre].addTo(hc.mapa); reordenar(); return; }
        if (hc.cargando[nombre]) { return; }
        hc.cargando[nombre] = true;
        fetch('api/v1/hidrocarburos.php?capa=' + encodeURIComponent(nombre))
            .then(function (r) { return r.json(); })
            .then(function (j) {
                hc.cargando[nombre] = false;
                if (!j.data) { return; }
                hc.capas[nombre] = capaLeaflet(nombre, j.data);
                var chk = document.querySelector('#hcCapas input[data-capa="' + nombre + '"]');
                if (!chk || chk.checked) { hc.capas[nombre].addTo(hc.mapa); reordenar(); }
            })
            .catch(function () { hc.cargando[nombre] = false; });
    }
    function reordenar() {
        ORDEN.forEach(function (n) {
            if (hc.capas[n] && hc.mapa.hasLayer(hc.capas[n]) && hc.capas[n].bringToFront) { hc.capas[n].bringToFront(); }
        });
    }

    function construir() {
        if (hc.mapa) { return; }
        hc.mapa = L.map('hcMapa', { scrollWheelZoom: false, preferCanvas: true }).setView([5.75, -73.4], 8);
        // Mismo fondo que los demás mapas del sitio, con OpenStreetMap de respaldo.
        var fondo = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 16, attribution: 'Esri, HERE, Garmin, &copy; OpenStreetMap · Datos: ANH'
        });
        var respaldo = false;
        fondo.on('tileerror', function () {
            if (respaldo) { return; }
            respaldo = true;
            hc.mapa.removeLayer(fondo);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18, attribution: '&copy; OpenStreetMap · Datos: ANH'
            }).addTo(hc.mapa);
        });
        fondo.addTo(hc.mapa);
        // Máscara: atenúa lo que queda fuera de Boyacá.
        hc.mapa.createPane('hcMascara');
        hc.mapa.getPane('hcMascara').style.zIndex = 450;
        hc.mapa.getPane('hcMascara').style.pointerEvents = 'none';
        fetch('api/v1/hidrocarburos.php?capa=limite').then(function (r) { return r.json(); }).then(function (j) {
            var anillos = j.data && j.data.geometry ? j.data.geometry.coordinates : null;
            if (!anillos) { return; }
            var mundo = [[-90, -180], [-90, 180], [90, 180], [90, -180]];
            var huecos = anillos.map(function (a) { return a.map(function (c) { return [c[1], c[0]]; }); });
            L.polygon([mundo].concat(huecos), {
                pane: 'hcMascara', renderer: L.svg({ pane: 'hcMascara' }), interactive: false,
                stroke: false, fillColor: '#f8fafc', fillOpacity: 0.62
            }).addTo(hc.mapa);
            L.polygon(huecos, {
                pane: 'hcMascara', renderer: L.svg({ pane: 'hcMascara' }), interactive: false,
                color: '#0f172a', weight: 2, fill: false
            }).addTo(hc.mapa);
        }).catch(function () {});
        if (typeof boyacaData !== 'undefined') {
            var lim = L.geoJSON(boyacaData, {
                style: { color: '#334155', weight: 0.7, fill: false, opacity: 0.6 },
                interactive: false
            }).addTo(hc.mapa);
            hc.mapa.fitBounds(lim.getBounds(), { padding: [10, 10] });
        }
        document.querySelectorAll('#hcCapas input[data-capa]').forEach(function (chk) {
            chk.addEventListener('change', function () { mostrar(chk.dataset.capa, chk.checked); });
            if (chk.checked) { mostrar(chk.dataset.capa, true); }
        });
    }

    function iniciar() {
        if (hc.mapa) { setTimeout(function () { hc.mapa.invalidateSize(); }, 60); return; }
        var conLimites = function () {
            if (typeof boyacaData !== 'undefined') { construir(); return; }
            cargarScript('assets/js/boyaca_low.js', construir);
        };
        if (typeof L === 'undefined') {
            var css = document.createElement('link');
            css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
            cargarScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', conLimites);
        } else {
            conLimites();
        }
    }

    // El mapa se arma solo cuando se abre la pestaña (o si se llega con #hidrocarburos).
    var boton = document.querySelector('[data-bs-target="#p-hidrocarburos"]');
    if (boton) { boton.addEventListener('shown.bs.tab', iniciar); }
    window.addEventListener('load', function () {
        if (location.hash === '#hidrocarburos' && boton && window.bootstrap) {
            bootstrap.Tab.getOrCreateInstance(boton).show();
        }
    });
})();
</script>
<?php endif; ?>
