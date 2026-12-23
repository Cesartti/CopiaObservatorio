<?php
/**
 * Pestaña «Minería en Boyacá» del Observatorio Económico.
 *
 * Títulos mineros vigentes y solicitudes en trámite de la Agencia Nacional
 * de Minería, descargados por el motor ETL (lib/etl.php, fuente anm_mineria).
 * El resumen se lee del disco; las capas se piden a api/v1/capas.php solo
 * cuando se abre la pestaña.
 *
 * Privacidad: solo se muestran nombres de titulares que son empresas (NIT);
 * nunca nombres de personas naturales ni números de identificación.
 */
require_once __DIR__ . '/../lib/etl.php';

$mnRes = etl_resumen('anm_mineria');
$mnInd = $mnRes['indicadores'] ?? [];
$mnFecha = !empty($mnRes['generado']) ? strtotime((string) $mnRes['generado']) : null;
$mnMeses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$mnFechaTxt = $mnFecha ? (int) date('j', $mnFecha) . ' de ' . $mnMeses[(int) date('n', $mnFecha)] . ' de ' . date('Y', $mnFecha) : 'sin fecha';
$mnNum = static fn ($n) => number_format((float) $n, 0, ',', '.');

/** Colores por familia de mineral (los mismos del mapa). */
$mnFamilias = [
    'Carbón' => '#1f2937',
    'Esmeraldas' => '#059669',
    'Materiales de construcción' => '#d97706',
    'Calizas y calcáreos' => '#64748b',
    'Arcillas especiales y caolín' => '#92400e',
    'Roca fosfórica' => '#7c3aed',
    'Hierro' => '#b91c1c',
    'Metales preciosos y básicos' => '#ca8a04',
    'Yeso' => '#db2777',
    'Otros minerales' => '#94a3b8',
    'Sin dato' => '#cbd5e1',
];
$mnTitulo = static function (string $s): string {
    $s = mb_convert_case(mb_strtolower($s, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    $s = preg_replace_callback('/(?<=\s)(De|Del|La|Las|Los|Y|E|En)(?=\s)/u', static fn ($m) => mb_strtolower($m[0], 'UTF-8'), $s) ?? $s;

    return preg_replace_callback('/\b(S\.a\.s\.?|S\.a\.?|Sas|S A|Ltda|Coop\.)(?=\s|$|,|\))/u', static fn ($m) => mb_strtoupper($m[0], 'UTF-8'), $s) ?? $s;
};
?>
<?php require_once __DIR__ . '/etl-estilos.php'; ?>

<article class="content-card" id="mineria">
    <div class="etl-cab" style="--etl-cab:linear-gradient(135deg,#1c1917,#3f6212)">
        <div>
            <h3><i class="fa-solid fa-gem me-1" aria-hidden="true"></i> Minería en Boyacá</h3>
            <p>Títulos mineros vigentes y solicitudes en trámite que registra la Agencia Nacional de Minería en el territorio de Boyacá, actualizados de forma automática.</p>
        </div>
        <div class="etl-cab__fecha"><span>Datos al</span><b><?= htmlspecialchars($mnFechaTxt) ?></b></div>
    </div>

    <?php if (!$mnRes): ?>
        <div class="alert alert-warning small mb-0">Todavía no hay datos descargados de la ANM. Se cargarán en la próxima actualización automática.</div>
    <?php else: ?>
    <div class="etl-grid">
        <div class="etl-kpi"><b><?= $mnNum($mnInd['titulos'] ?? 0) ?></b><span>títulos mineros vigentes en <?= $mnNum($mnInd['municipios_con_titulos'] ?? 0) ?> municipios</span></div>
        <div class="etl-kpi"><b><?= $mnNum($mnInd['hectareas_tituladas'] ?? 0) ?></b><span>hectáreas tituladas</span></div>
        <div class="etl-kpi"><b><?= $mnNum($mnInd['titulos_carbon'] ?? 0) ?></b><span>títulos que incluyen carbón</span></div>
        <div class="etl-kpi"><b><?= $mnNum($mnInd['titulos_esmeraldas'] ?? 0) ?></b><span>títulos que incluyen esmeraldas</span></div>
        <div class="etl-kpi"><b><?= $mnNum($mnInd['titulos_con_instrumento_ambiental'] ?? 0) ?></b><span>títulos con instrumento ambiental registrado</span></div>
        <div class="etl-kpi"><b><?= $mnNum($mnInd['solicitudes'] ?? 0) ?></b><span>solicitudes en trámite</span></div>
    </div>

    <div class="etl-capas" id="mnCapas" role="group" aria-label="Capas del mapa">
        <strong class="me-1">Capas:</strong>
        <label><input type="checkbox" data-capa="titulos" checked><span><i class="etl-sim etl-sim--area" style="background:#1f2937"></i> Títulos vigentes <small>(<?= $mnNum($mnInd['titulos'] ?? 0) ?>)</small></span></label>
        <label><input type="checkbox" data-capa="solicitudes"><span><i class="etl-sim etl-sim--area" style="background:transparent;border:2px dashed #2563eb"></i> Solicitudes en trámite <small>(<?= $mnNum($mnInd['solicitudes'] ?? 0) ?>)</small></span></label>
    </div>
    <div id="mnMapa" class="etl-mapa" role="region" aria-label="Mapa de minería en Boyacá"></div>
    <div class="etl-leyenda" aria-label="Mineral principal del título">
        <strong>Mineral:</strong>
        <?php foreach ($mnRes['titulos_por_familia'] ?? [] as $fam => $n): ?>
            <span><i style="background:<?= $mnFamilias[$fam] ?? '#94a3b8' ?>"></i><?= htmlspecialchars((string) $fam) ?></span>
        <?php endforeach; ?>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Títulos por mineral</h6>
            <ul class="etl-lista">
                <?php foreach ($mnRes['titulos_por_familia'] ?? [] as $fam => $n): ?>
                    <li><span><i class="etl-sim etl-sim--area me-1" style="background:<?= $mnFamilias[$fam] ?? '#94a3b8' ?>"></i><?= htmlspecialchars((string) $fam) ?></span><b><?= $mnNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
            <p class="etl-nota mt-1 mb-0">Un título con varios minerales cuenta en cada familia.</p>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Municipios con más títulos</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($mnRes['titulos_por_municipio'] ?? [], 0, 10, true) as $m => $n): ?>
                    <li><span><?= htmlspecialchars($mnTitulo((string) $m)) ?></span><b><?= $mnNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="fw-bold mb-1">Etapa de los títulos</h6>
            <ul class="etl-lista">
                <?php foreach ($mnRes['titulos_por_etapa'] ?? [] as $e => $n): ?>
                    <li><span><?= htmlspecialchars((string) $e) ?></span><b><?= $mnNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
            <h6 class="fw-bold mb-1 mt-3">Empresas con más títulos</h6>
            <ul class="etl-lista">
                <?php foreach (array_slice($mnRes['titulares_empresas'] ?? [], 0, 6, true) as $t => $n): ?>
                    <li><span><?= htmlspecialchars($mnTitulo((string) $t)) ?></span><b><?= $mnNum($n) ?></b></li>
                <?php endforeach; ?>
            </ul>
            <p class="etl-nota mt-1 mb-0"><?= $mnNum($mnInd['titulos_persona_natural'] ?? 0) ?> títulos están a nombre de personas naturales.</p>
        </div>
    </div>

    <p class="etl-nota mt-3 mb-1"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i><?= htmlspecialchars((string) ($mnRes['nota'] ?? '')) ?></p>
    <p class="etl-nota mb-0">
        Fuente: <a href="https://geo.anm.gov.co/webgis/rest/services/ANM/ServiciosANM/MapServer" target="_blank" rel="noopener">servicios geográficos de la Agencia Nacional de Minería (ANM)</a>.
        Información de referencia; para trámites consulte AnnA Minería.
        Datos abiertos en <a href="api/v1/mineria.php" target="_blank" rel="noopener">api/v1/mineria.php</a> (resumen) y <code>?capa=titulos</code>, <code>solicitudes</code> (GeoJSON).
    </p>
    <?php endif; ?>
</article>

<?php if ($mnRes): ?>
<?php if (empty($GLOBALS['etl_mapa_js'])): $GLOBALS['etl_mapa_js'] = true; ?>
<script src="assets/js/etl-explorar.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-explorar.js') ?>" defer></script>
<script src="assets/js/etl-mapa.js?v=<?= (int) @filemtime(__DIR__ . '/../assets/js/etl-mapa.js') ?>" defer></script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var FAM = <?= json_encode($mnFamilias, JSON_UNESCAPED_UNICODE) ?>;
    var esc = EtlMapa.esc, titulo = EtlMapa.titulo, fila = EtlMapa.fila;
    function ha(v) { return v ? fila('Hectáreas', Number(v).toLocaleString('es-CO', { maximumFractionDigits: 1 })) : ''; }
    function fecha(v) { return v ? v.split('-').reverse().join('/') : ''; }
    EtlMapa({
        mapa: 'mnMapa', boton: '[data-bs-target="#p-mineria"]', hash: 'mineria',
        fuente: 'anm_mineria', atribucion: 'ANM', interruptores: '#mnCapas',
        explorar: { capas: {
            titulos: {
                titulo: 'Títulos mineros vigentes', uno: 'título vigente', varios: 'títulos vigentes',
                explica: 'Permisos ya otorgados para explorar o explotar un mineral. La fecha es la de inscripción en el Registro Minero y solo aparecen los que siguen vigentes hoy. Las hectáreas son las del título completo, aunque toque varios municipios. Algunos muestran una fecha de vencimiento ya pasada y la ANM aún los lista como vigentes: confírmelo en AnnA Minería.',
                fecha: function (p) { return p.inscripcion; }, ha: function (p) { return p.hectareas; },
                columnas: [['Expediente', 'expediente'], ['Minerales', 'minerales'], ['Etapa', 'etapa'], ['Hectáreas', 'hectareas'], ['Titular', 'titular'],
                    ['Municipios', function (p) { return titulo(p.municipios); }], ['Inscrito', function (p) { return fecha(p.inscripcion); }], ['Vence', function (p) { return fecha(p.terminacion); }]]
            },
            solicitudes: {
                titulo: 'Solicitudes en trámite', uno: 'solicitud en trámite', varios: 'solicitudes en trámite',
                explica: 'Peticiones que la Agencia Nacional de Minería todavía no ha resuelto: no autorizan explorar ni explotar. La fecha es la de radicación.',
                fecha: function (p) { return p.radicada; }, ha: function (p) { return p.hectareas; },
                columnas: [['Expediente', 'expediente'], ['Minerales', 'minerales'], ['Modalidad', 'modalidad'], ['Hectáreas', 'hectareas'], ['Solicitante', 'solicitante'],
                    ['Municipios', function (p) { return titulo(p.municipios); }], ['Radicada', function (p) { return fecha(p.radicada); }]]
            }
        } },
        orden: ['solicitudes', 'titulos'],
        capas: {
            titulos: {
                estilo: function (f) {
                    var c = FAM[f.properties.familia] || '#94a3b8';
                    return { color: c, weight: 1, fillColor: c, fillOpacity: 0.45 };
                },
                popup: function (p) {
                    return '<b>Título ' + esc(p.expediente) + '</b>' + fila('Titular', p.titular) + fila('Minerales', p.minerales) +
                        fila('Modalidad', p.modalidad) + fila('Etapa', p.etapa) + ha(p.hectareas) +
                        fila('Inscrito', fecha(p.inscripcion)) + fila('Termina', fecha(p.terminacion)) +
                        fila('Instrumento ambiental', p.instrumento_ambiental === 'Y' ? 'Sí' : (p.instrumento_ambiental === 'N' ? 'No' : p.instrumento_ambiental)) +
                        fila('Municipios', titulo(p.municipios));
                }
            },
            solicitudes: {
                estilo: function () { return { color: '#2563eb', weight: 1.2, dashArray: '4 3', fillColor: '#2563eb', fillOpacity: 0.06 }; },
                popup: function (p) {
                    return '<b>Solicitud ' + esc(p.expediente) + '</b>' + fila('Solicitante', p.solicitante) + fila('Minerales', p.minerales) +
                        fila('Modalidad', p.modalidad) + ha(p.hectareas) + fila('Radicada', fecha(p.radicada)) + fila('Municipios', titulo(p.municipios));
                }
            }
        }
    });
});
</script>
<?php endif; ?>
