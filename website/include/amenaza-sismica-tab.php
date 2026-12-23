<?php
/**
 * Pestaña «Amenaza sísmica» del Observatorio de Medio Ambiente.
 *
 * Aceleración sísmica (PGA) y nivel de amenaza NSR-10 de cada municipio, del
 * Modelo Nacional de Amenaza Sísmica del Servicio Geológico Colombiano, y
 * fallas geológicas del Mapa Geológico de Colombia 2015. Datos del motor ETL
 * (lib/etl.php, fuente sgc_amenazas).
 */
require_once __DIR__ . '/../lib/etl.php';

$smRes = etl_resumen('sgc_amenazas');
$smInd = $smRes['indicadores'] ?? [];
$smNum = static fn ($n) => number_format((float) $n, 0, ',', '.');
$smDec = static fn ($n) => number_format((float) $n, 2, ',', '.');
/** Rangos de PGA (gal) y sus colores, los mismos del mapa. */
$smRangos = [
    [325, '#991b1b', '325 o más'],
    [275, '#dc2626', '275 a 324'],
    [225, '#f97316', '225 a 274'],
    [175, '#fbbf24', '175 a 224'],
    [0, '#fde68a', 'menos de 175'],
];
$smMun = $smRes['municipios'] ?? [];
?>
<?php require_once __DIR__ . '/etl-estilos.php'; ?>

<article class="content-card" id="amenaza-sismica">
    <div class="etl-cab" style="--etl-cab:linear-gradient(135deg,#1c1917,#7f1d1d 60%,#b45309)">
        <div>
            <h3><i class="fa-solid fa-wave-square me-1" aria-hidden="true"></i> Amenaza sísmica en Boyacá</h3>
            <p>Aceleración del terreno que se espera en cada municipio según el Modelo Nacional de Amenaza Sísmica del Servicio Geológico Colombiano, nivel de amenaza del reglamento de construcción NSR-10 y fallas geológicas del departamento.</p>
        </div>
        <div class="etl-cab__fecha"><span>Datos al</span><b><?= htmlspecialchars(etl_fecha_larga($smRes['generado'] ?? null)) ?></b></div>
    </div>

    <?php if (!$smRes): ?>
        <div class="alert alert-warning small mb-0">Todavía no hay datos descargados del Servicio Geológico Colombiano. Se cargarán en la próxima actualización automática.</div>
    <?php else: ?>
    <div class="etl-grid">
        <div class="etl-kpi"><b><?= $smNum($smInd['municipios_amenaza_alta'] ?? 0) ?></b><span>municipios en amenaza sísmica alta (NSR-10)</span></div>
        <div class="etl-kpi"><b><?= $smNum($smInd['municipios_amenaza_intermedia'] ?? 0) ?></b><span>municipios en amenaza intermedia</span></div>
        <div class="etl-kpi"><b><?= $smNum($smInd['pga475_min'] ?? 0) ?>–<?= $smNum($smInd['pga475_max'] ?? 0) ?></b><span>gal: rango de aceleración (PGA, retorno de 475 años)</span></div>
        <div class="etl-kpi"><b><?= $smNum($smInd['fallas_km'] ?? 0) ?></b><span>km de fallas geológicas cartografiadas en Boyacá</span></div>
    </div>

    <div class="etl-capas" id="smCapas" role="group" aria-label="Capas del mapa">
        <strong class="me-1">Capas:</strong>
        <label><input type="checkbox" data-capa="amenaza" checked><span><i class="etl-sim etl-sim--area" style="background:#dc2626"></i> Amenaza por municipio <small>(<?= $smNum($smInd['municipios'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="fallas" checked><span><i class="etl-sim etl-sim--linea" style="background:#111827"></i> Fallas geológicas <small>(<?= $smNum($smInd['fallas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="sismos" checked><span><i class="etl-sim" style="background:#3b82f6"></i> Historial de sismos</span></label>
    </div>
    <div id="smMapa" class="etl-mapa" role="region" aria-label="Mapa de amenaza sísmica en Boyacá"></div>
    <div class="etl-leyenda" aria-label="Aceleración PGA en gal">
        <strong>PGA (gal):</strong>
        <?php foreach ($smRangos as [$min, $color, $txt]): ?>
            <span><i style="background:<?= $color ?>"></i><?= $txt ?></span>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Municipios con mayor aceleración</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($smMun, 0, 10) as $m): ?>
                    <li><span><?= htmlspecialchars((string) $m['municipio']) ?> <small class="text-muted">(<?= htmlspecialchars((string) $m['nivel']) ?>)</small></span><b><?= $smNum($m['pga475']) ?> gal</b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Municipios con menor aceleración</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice(array_reverse($smMun), 0, 10) as $m): ?>
                    <li><span><?= htmlspecialchars((string) $m['municipio']) ?> <small class="text-muted">(<?= htmlspecialchars((string) $m['nivel']) ?>)</small></span><b><?= $smNum($m['pga475']) ?> gal</b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Fallas con más kilómetros en Boyacá</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($smRes['fallas_principales'] ?? [], 0, 10, true) as $n => $km): ?>
                    <li><span><?= htmlspecialchars((string) $n) ?></span><b><?= $smNum($km) ?> km</b></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <details class="mt-3">
        <summary class="fw-bold small">Ver los <?= $smNum(count($smMun)) ?> municipios</summary>
        <div class="table-responsive mt-2">
            <table class="table table-sm small mb-0">
                <thead><tr><th>Municipio</th><th>Nivel NSR-10</th><th class="text-end">PGA 475 años (gal)</th><th class="text-end">Aa</th><th class="text-end">Av</th></tr></thead>
                <tbody>
                <?php $smOrden = $smMun; usort($smOrden, static fn ($a, $b) => strcoll((string) $a['municipio'], (string) $b['municipio'])); ?>
                <?php foreach ($smOrden as $m): ?>
                    <tr><td><?= htmlspecialchars((string) $m['municipio']) ?></td><td><?= htmlspecialchars((string) $m['nivel']) ?></td><td class="text-end"><?= $smNum($m['pga475']) ?></td><td class="text-end"><?= $smDec($m['aa']) ?></td><td class="text-end"><?= $smDec($m['av']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </details>

    <p class="etl-nota mt-3 mb-1"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i><?= htmlspecialchars((string) ($smRes['nota'] ?? '')) ?></p>
    <p class="etl-nota mb-0">
        Fuente: <a href="https://srvags.sgc.gov.co/arcgis/rest/services" target="_blank" rel="noopener">servicios geográficos del Servicio Geológico Colombiano</a>.
        Información de referencia: los diseños estructurales se rigen por el reglamento NSR-10 y los estudios de microzonificación de cada municipio.
        Datos abiertos en <a href="api/v1/amenaza-sismica.php" target="_blank" rel="noopener">api/v1/amenaza-sismica.php</a> y <code>?capa=amenaza</code>, <code>fallas</code> (GeoJSON).
    </p>
    <?php endif; ?>
</article>

<?php if ($smRes): ?>
<?php if (empty($GLOBALS['etl_mapa_js'])): $GLOBALS['etl_mapa_js'] = true; ?>
<script src="assets/js/etl-explorar.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-explorar.js') ?>" defer></script>
<script src="assets/js/etl-mapa.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-mapa.js') ?>" defer></script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var RANGOS = <?= json_encode(array_map(static fn ($r) => [$r[0], $r[1]], $smRangos)) ?>;
    var esc = EtlMapa.esc, fila = EtlMapa.fila;
    function color(v) { for (var i = 0; i < RANGOS.length; i++) { if (v >= RANGOS[i][0]) { return RANGOS[i][1]; } } return '#e5e7eb'; }
    function dec(v) { return v == null ? '' : Number(v).toLocaleString('es-CO', { minimumFractionDigits: 2 }); }
    EtlMapa({
        mapa: 'smMapa', boton: '[data-bs-target="#p-amenaza-sismica"]', hash: 'amenaza-sismica',
        fuente: 'sgc_amenazas', atribucion: 'Servicio Geológico Colombiano', interruptores: '#smCapas',
        explorar: {
            ficha: function (dane, datos) {
                var f = ((datos.amenaza || {}).features || []).filter(function (x) { return x.properties.dane === dane; })[0];
                if (!f) { return 'Sin información de amenaza para este municipio.'; }
                var p = f.properties;
                return '<b>Amenaza sísmica ' + esc(String(p.nivel).toLowerCase()) + '</b> según la norma de construcción NSR-10 (Aa ' + dec(p.aa) + ', Av ' + dec(p.av) + ').<br>'
                    + 'Aceleración del suelo con 10 % de probabilidad de superarse en 50 años: <b>' + esc(p.pga475) + ' gal</b>. Entre más alto, más fuerte puede moverse el terreno.';
            },
            capas: {
                sismos: {
                    titulo: 'Sismos registrados', uno: 'sismo', varios: 'sismos',
                    explica: 'Temblores con epicentro en Boyacá. Hasta 2020 son del catálogo del Servicio Geológico Colombiano (desde 1644, magnitud 3,5 o más; los más antiguos se estimaron por sus daños) y desde 2021 del catálogo del Servicio Geológico de Estados Unidos. La magnitud mide la energía liberada y la profundidad qué tan abajo ocurrió.',
                    fecha: function (p) { return p.fecha; },
                    columnas: [['Fecha', function (p) { return p.fecha.split('-').reverse().join('/'); }], ['Hora', 'hora'], ['Magnitud', 'magnitud'], ['Profundidad km', 'profundidad'], ['Municipio', 'municipio'], ['Fuente', 'fuente']]
                },
                fallas: {
                    titulo: 'Fallas geológicas', uno: 'tramo de falla', varios: 'tramos de falla',
                    explica: 'Fracturas de la corteza por donde el terreno se ha desplazado. No todas están activas.',
                    columnas: [['Nombre', 'nombre'], ['Tipo', 'tipo'], ['Km en Boyacá', 'km_boyaca']]
                },
                amenaza: {
                    titulo: 'Amenaza por municipio', uno: 'municipio', varios: 'municipios',
                    explica: 'Qué tan fuerte se espera que pueda moverse el suelo. PGA es la aceleración en gal con 10 % de probabilidad de superarse en 50 años (475 años) y en 2 % (2.475 años). Aa y Av son los coeficientes que usa la norma NSR-10.',
                    columnas: [['Municipio', 'municipio'], ['Nivel', 'nivel'], ['PGA 475 años', 'pga475'], ['PGA 2.475 años', 'pga2475'], ['Aa', 'aa'], ['Av', 'av']]
                }
            }
        },
        orden: ['amenaza', 'fallas', 'sismos'],
        capas: {
            amenaza: {
                estilo: function (f) { return { color: '#ffffff', weight: 0.8, fillColor: color(f.properties.pga475), fillOpacity: 0.75 }; },
                popup: function (p) {
                    return '<b>' + esc(p.municipio) + '</b>' + fila('Amenaza (NSR-10)', p.nivel) +
                        fila('PGA, retorno de 475 años', p.pga475 + ' gal') + fila('PGA, retorno de 2.475 años', p.pga2475 + ' gal') +
                        fila('Aa', dec(p.aa)) + fila('Av', dec(p.av));
                }
            },
            sismos: {
                url: 'api/agua.php?recurso=sismos',
                punto: function (f, ll) {
                    var m = Number(f.properties.magnitud) || 0;
                    return L.circleMarker(ll, { radius: 3 + m * 1.6, color: '#1e3a8a', weight: 1.2, fillColor: '#3b82f6', fillOpacity: 0.55 });
                },
                popup: function (p) {
                    return '<b>Sismo de magnitud ' + esc(p.magnitud) + '</b>' + fila('Fecha', p.fecha.split('-').reverse().join('/') + ' ' + p.hora) +
                        fila('Municipio del epicentro', p.municipio) + fila('Profundidad', p.profundidad == null ? '' : p.profundidad + ' km') + fila('Fuente', p.fuente);
                }
            },
            fallas: {
                estilo: function () { return { color: '#111827', weight: 1.6, opacity: 0.85 }; },
                popup: function (p) {
                    return '<b>' + esc(p.nombre || 'Falla sin nombre') + '</b>' + fila('Tipo', p.tipo) +
                        fila('Longitud en Boyacá', Number(p.km_boyaca).toLocaleString('es-CO') + ' km');
                }
            }
        }
    });
});
</script>
<?php endif; ?>
