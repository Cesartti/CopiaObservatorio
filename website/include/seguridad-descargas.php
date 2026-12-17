<?php
/**
 * Descargas del Observatorio de Seguridad y Convivencia: solo datos agregados.
 * Los CSV se generan con scripts/seguridad_preparar.py (no hay microdatos en el portal).
 */
$segCat = [];
$segCatRuta = __DIR__ . '/../data/seguridad/descargas/catalogo.json';
if (is_file($segCatRuta)) {
    $segCat = json_decode((string) file_get_contents($segCatRuta), true) ?: [];
}
$segFuentes = require __DIR__ . '/../config/seguridad_fuentes.php';
$segH = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?>
<hr>
<h4 class="h5 mt-3">Datos agregados del observatorio (CSV)</h4>
<p class="small text-muted">
    Conteos por año, municipio y las desagregaciones que la fuente permite. Las bases con registros individuales
    (muertes, violencias, intento de suicidio, feminicidios) no se publican: se entregan agregadas y toda celda con
    menos de 5 casos aparece como «&lt;5». Los directorios solo traen datos institucionales.
</p>
<?php if ($segCat): ?>
<div class="table-responsive">
    <table class="table table-sm align-middle">
        <thead class="table-light"><tr><th>Archivo</th><th>Contenido</th><th>Fuente</th><th class="text-end">Filas</th></tr></thead>
        <tbody>
        <?php foreach ($segCat as $c): ?>
            <tr>
                <td><a class="btn btn-sm btn-outline-primary" href="data/seguridad/descargas/<?= $segH($c['archivo']) ?>" download><i class="fa-solid fa-file-csv" aria-hidden="true"></i> <?= $segH($c['archivo']) ?></a></td>
                <td class="small"><?= $segH($c['descripcion']) ?></td>
                <td class="small text-muted"><?= $segH($c['fuente']) ?></td>
                <td class="small text-end"><?= number_format((int) $c['filas'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<h4 class="h5 mt-3">Datos abiertos en datos.gov.co</h4>
<p class="small text-muted">El tablero consulta estas fuentes oficiales de forma automática (agregando en el servidor de datos.gov.co) y compara Boyacá con Colombia cuando el dato lo permite.</p>
<div class="table-responsive">
    <table class="table table-sm align-middle">
        <thead class="table-light"><tr><th>Categoría</th><th>Conjunto de datos</th><th>Entidad</th><th>Estado</th></tr></thead>
        <tbody>
        <?php foreach ($segFuentes as $id => $f): ?>
            <tr>
                <td class="small"><?= $segH($f['cat']) ?></td>
                <td class="small"><a href="https://www.datos.gov.co/d/<?= $segH($id) ?>" target="_blank" rel="noopener"><?= $segH($f['nombre']) ?></a> <code class="small"><?= $segH($id) ?></code></td>
                <td class="small"><?= $segH($f['entidad']) ?></td>
                <td class="small"><?php if (!empty($f['congelado'])): ?><span class="badge text-bg-warning"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Fuente sin actualizar desde <?= $segH(date('d/m/Y', strtotime($f['congelado']))) ?></span><?php else: ?><span class="badge text-bg-success"><i class="fa-solid fa-rotate" aria-hidden="true"></i> Se actualiza en origen</span><?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
