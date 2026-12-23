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
<?php require_once __DIR__ . '/etl-estilos.php'; ?>

<article class="content-card" id="hidrocarburos">
    <div class="etl-cab">
        <div>
            <h3><i class="fa-solid fa-oil-well me-1" aria-hidden="true"></i> Hidrocarburos en Boyacá</h3>
            <p>Áreas del mapa de tierras, pozos, sísmica y rezumaderos que la Agencia Nacional de Hidrocarburos publica en su geovisor, recortados al territorio de Boyacá y actualizados de forma automática.</p>
        </div>
        <div class="etl-cab__fecha"><span>Datos al</span><b><?= htmlspecialchars($hcFechaTxt) ?></b></div>
    </div>

    <?php if (!$hcRes): ?>
        <div class="alert alert-warning small mb-0">Todavía no hay datos descargados de la ANH. Se cargarán en la próxima actualización automática.</div>
    <?php else: ?>
    <div class="etl-grid">
        <div class="etl-kpi"><b><?= $hcNum($hcInd['pozos'] ?? 0) ?></b><span>pozos registrados en <?= $hcNum($hcInd['municipios_con_pozos'] ?? 0) ?> municipios</span></div>
        <div class="etl-kpi"><b><?= $hcNum($hcInd['areas_produccion'] ?? 0) ?></b><span>áreas en producción</span></div>
        <div class="etl-kpi"><b><?= $hcNum($hcInd['areas_exploracion'] ?? 0) ?></b><span>áreas en exploración</span></div>
        <div class="etl-kpi"><b><?= $hcNum($hcInd['sismica2d_km'] ?? 0) ?> km</b><span><?= $hcNum($hcInd['sismica2d_lineas'] ?? 0) ?> líneas de sísmica 2D</span></div>
        <div class="etl-kpi"><b><?= $hcNum($hcInd['rezumaderos'] ?? 0) ?></b><span>rezumaderos (afloramientos naturales)</span></div>
        <?php if ($hcOpNombre !== ''): ?>
        <div class="etl-kpi"><b><?= $hcNum($hcOperadorTop[$hcOpNombre]) ?></b><span>áreas operadas por <?= htmlspecialchars($hcTitulo($hcOpNombre)) ?>, el operador con más áreas</span></div>
        <?php endif; ?>
    </div>

    <div class="etl-capas" id="hcCapas" role="group" aria-label="Capas del mapa">
        <strong class="me-1">Capas:</strong>
        <label><input type="checkbox" data-capa="areas" checked><span><i class="etl-sim etl-sim--area" style="background:#b45309"></i> Áreas <small>(<?= $hcNum($hcInd['areas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="pozos" checked><span><i class="etl-sim" style="background:#111827"></i> Pozos <small>(<?= $hcNum($hcInd['pozos'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="sismica3d" checked><span><i class="etl-sim etl-sim--area" style="background:#db2777"></i> Sísmica 3D <small>(<?= $hcNum($hcInd['sismica3d_programas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="sismica2d"><span><i class="etl-sim etl-sim--linea" style="background:#475569"></i> Sísmica 2D <small>(<?= $hcNum($hcInd['sismica2d_lineas'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="rezumaderos" checked><span><i class="etl-sim" style="background:#16a34a"></i> Rezumaderos <small>(<?= $hcNum($hcInd['rezumaderos'] ?? 0) ?>)</small></span></label>
    </div>
    <div id="hcMapa" class="etl-mapa" role="region" aria-label="Mapa de hidrocarburos en Boyacá"></div>
    <div class="etl-leyenda" aria-label="Estado de las áreas">
        <strong>Estado del área:</strong>
        <?php foreach ($hcRes['areas_por_estado'] ?? [] as $e => $n):
            $et = $hcEstados[$e] ?? [$hcTitulo((string) $e), '#94a3b8']; ?>
            <span><i style="background:<?= $et[1] ?>"></i><?= htmlspecialchars($et[0]) ?> (<?= (int) $n ?>)</span>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Pozos por municipio</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($hcRes['pozos_por_municipio'] ?? [], 0, 10, true) as $m => $n): ?>
                    <li><span><?= htmlspecialchars($hcTitulo((string) $m)) ?></span><b><?= $hcNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Áreas por estado</h6>
            <ul class="etl-lista">
                <?php foreach ($hcRes['areas_por_estado'] ?? [] as $e => $n): ?>
                    <li><span><i class="etl-sim etl-sim--area me-1" style="background:<?= $hcEstados[$e][1] ?? '#94a3b8' ?>"></i><?= htmlspecialchars(($hcEstados[$e][0] ?? $hcTitulo((string) $e))) ?></span><b><?= (int) $n ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Operadores con más áreas</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($hcOperadorTop, 0, 8, true) as $o => $n): ?>
                    <li><span><?= htmlspecialchars($hcTitulo((string) $o)) ?></span><b><?= (int) $n ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <p class="etl-nota mt-3 mb-1"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i>Se cuentan las áreas, líneas sísmicas y programas 3D que tocan el territorio de Boyacá, aunque una parte quede en departamentos vecinos; en el mapa esa parte se ve atenuada. Pozos y rezumaderos se asignan al municipio donde cae el punto.</p>
    <p class="etl-nota mb-0">
        Fuente: <a href="<?= htmlspecialchars((string) ($hcRes['visor'] ?? 'https://geovisor.anh.gov.co/')) ?>" target="_blank" rel="noopener">Geovisor de la Agencia Nacional de Hidrocarburos (ANH)</a>.
        Información de referencia; para trámites consulte la fuente oficial.
        Datos abiertos en <a href="api/v1/hidrocarburos.php" target="_blank" rel="noopener">api/v1/hidrocarburos.php</a> (resumen) y <code>?capa=pozos</code>, <code>areas</code>, <code>sismica2d</code>, <code>sismica3d</code>, <code>rezumaderos</code> (GeoJSON).
    </p>
    <?php endif; ?>
</article>

<?php if ($hcRes): ?>
<?php if (empty($GLOBALS['etl_mapa_js'])): $GLOBALS['etl_mapa_js'] = true; ?>
<script src="assets/js/etl-explorar.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-explorar.js') ?>" defer></script>
<script src="assets/js/etl-mapa.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-mapa.js') ?>" defer></script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ESTADOS = <?= json_encode(array_map(static fn ($e) => ['n' => $e[0], 'c' => $e[1]], $hcEstados), JSON_UNESCAPED_UNICODE) ?>;
    var esc = EtlMapa.esc, titulo = EtlMapa.titulo, fila = EtlMapa.fila;
    // Las zonas de referencia (ambiental, basamento, sin asignar, estudio)
    // cubren casi todo el departamento: van con poco o ningún relleno para
    // que no tapen los bloques en producción o exploración.
    var TENUE = { 'AMBIENTAL': 0, 'BASAMENTO CRISTALINO': 0, 'SIN ASIGNAR': 0, 'ESTUDIO ANH': 0.08 };
    EtlMapa({
        mapa: 'hcMapa', boton: '[data-bs-target="#p-hidrocarburos"]', hash: 'hidrocarburos',
        fuente: 'anh_geovisor', atribucion: 'ANH', interruptores: '#hcCapas',
        explorar: { capas: {
            pozos: {
                titulo: 'Pozos', uno: 'pozo', varios: 'pozos',
                explica: 'Pozos de petróleo o gas que registra la ANH, con el municipio donde están. La fuente no publica la fecha de perforación.',
                columnas: [['Pozo', 'pozo'], ['Municipio', function (p) { return titulo(p.municipio); }], ['Cuenca', function (p) { return titulo(p.cuenca); }], ['Identificador', 'uwi']]
            },
            areas: {
                titulo: 'Bloques y áreas', uno: 'área o bloque', varios: 'áreas o bloques',
                explica: 'Porciones del territorio que la ANH delimita para administrar el petróleo y el gas. Que exista un bloque no quiere decir que se esté perforando: mire su estado. Las hectáreas son las del bloque completo, que puede salirse del municipio o del departamento.',
                columnas: [['Contrato', 'contrato'], ['Estado', function (p) { return (ESTADOS[p.estado] || {}).n || titulo(p.estado); }], ['Tipo de contrato', function (p) { return titulo(p.tipo_contrato); }], ['Operador', function (p) { return titulo(p.operador); }], ['Cuenca', 'cuenca'], ['Hectáreas', 'hectareas']]
            },
            sismica3d: {
                titulo: 'Sísmica 3D', uno: 'programa 3D', varios: 'programas 3D',
                explica: 'Estudios que usan ondas para dibujar el subsuelo en tres dimensiones. El año es el que trae el nombre del programa.',
                fecha: function (p) { return (String(p.programa).match(/(19|20)\d\d/) || [null])[0]; },
                columnas: [['Programa', 'programa'], ['Empresa', function (p) { return titulo(p.empresa); }], ['Cuenca', function (p) { return titulo(p.cuenca); }], ['Área km²', 'area_km2']]
            },
            sismica2d: {
                titulo: 'Sísmica 2D', uno: 'línea 2D', varios: 'líneas 2D',
                explica: 'Líneas sobre las que se estudió el subsuelo con ondas. Cada fila es una línea de un programa; el año es el del estudio.',
                fecha: function (p) { return (String(p.anio).match(/(19|20)\d\d/) || [null])[0]; },
                columnas: [['Programa', 'programa'], ['Empresa', function (p) { return titulo(p.empresa); }], ['Cuenca', function (p) { return titulo(p.cuenca); }], ['Longitud km', 'longitud_km'], ['Año', function (p) { return (String(p.anio).match(/(19|20)\d\d/) || ['—'])[0]; }]]
            },
            rezumaderos: {
                titulo: 'Rezumaderos', uno: 'rezumadero', varios: 'rezumaderos',
                explica: 'Sitios donde el petróleo o el gas brotan solos a la superficie. Para los geólogos son una pista de lo que hay abajo.',
                columnas: [['Nombre', function (p) { return titulo(p.nombre); }], ['Tipo', 'tipo'], ['Litología', 'litologia'], ['Municipio', function (p) { return titulo(p.municipio); }]]
            }
        } },
        orden: ['areas', 'sismica3d', 'sismica2d', 'pozos', 'rezumaderos'],
        capas: {
            areas: {
                estilo: function (f) {
                    var e = ESTADOS[f.properties.estado] || { c: '#94a3b8' };
                    var t = TENUE[f.properties.estado];
                    return { color: e.c, weight: t === undefined ? 1.5 : 1, dashArray: t === 0 ? '5 4' : null,
                             fillColor: e.c, fillOpacity: t === undefined ? 0.28 : t };
                },
                popup: function (p) {
                    var e = ESTADOS[p.estado];
                    return '<b>' + esc(p.area || p.contrato) + '</b>' + fila('Estado', e ? e.n : titulo(p.estado)) +
                        fila('Clasificación', titulo(p.clasificacion)) + fila('Contrato', p.contrato) + fila('Tipo', p.tipo_contrato) +
                        fila('Operador', p.operador) + fila('Cuenca', p.cuenca) +
                        (p.hectareas ? fila('Hectáreas', Math.round(p.hectareas).toLocaleString('es-CO')) : '');
                }
            },
            pozos: {
                punto: function (f, ll) { return L.circleMarker(ll, { radius: 3, color: '#fff', weight: 0.6, fillColor: '#111827', fillOpacity: 0.85 }); },
                popup: function (p) { return '<b>' + esc(p.pozo) + '</b>' + fila('Código UWI', p.uwi) + fila('Municipio', titulo(p.municipio)) + fila('Cuenca', titulo(p.cuenca)); }
            },
            sismica3d: {
                estilo: function () { return { color: '#db2777', weight: 1.5, dashArray: '4 3', fillColor: '#db2777', fillOpacity: 0.08 }; },
                popup: function (p) { return '<b>' + esc(p.programa) + '</b>' + fila('Empresa', p.empresa) + fila('Cuenca', titulo(p.cuenca)) + (p.area_km2 ? fila('Área', p.area_km2.toLocaleString('es-CO') + ' km²') : ''); }
            },
            sismica2d: {
                estilo: function () { return { color: '#475569', weight: 1, opacity: 0.7 }; },
                popup: function (p) { return '<b>' + esc(p.programa) + '</b>' + fila('Empresa', p.empresa) + fila('Año', p.anio) + (p.longitud_km ? fila('Longitud', p.longitud_km.toLocaleString('es-CO') + ' km') : ''); }
            },
            rezumaderos: {
                punto: function (f, ll) { return L.circleMarker(ll, { radius: 5, color: '#fff', weight: 1, fillColor: '#16a34a', fillOpacity: 0.95 }); },
                popup: function (p) { return '<b>Rezumadero ' + esc(p.nombre || '') + '</b>' + fila('Tipo', titulo(p.tipo)) + fila('Litología', p.litologia) + fila('Municipio', titulo(p.municipio)); }
            }
        }
    });
});
</script>
<?php endif; ?>
