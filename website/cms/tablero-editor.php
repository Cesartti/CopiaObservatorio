<?php
/**
 * CMS · Editor visual de una página del tablero de datos.
 * Vista previa en vivo (mismo motor que el portal) + panel para agregar,
 * configurar y ordenar visuales y filtros. Guarda vía tableros-api.php.
 */
require_once __DIR__ . '/../admin/auth/bootstrap.php';
auth_require_permission('charts', false);
require_once __DIR__ . '/../lib/tableros_admin.php';

$pdo = cms_pdo();
$id = (int) ($_GET['pagina'] ?? 0);
$p = $pdo && td_tablas_listas($pdo) ? td_pagina($pdo, $id) : null;
if (!$p) {
    http_response_code(404);
    exit('Página no encontrada. <a href="tableros-datos.php">Volver</a>');
}
$observatories = (require __DIR__ . '/../config/observatories.php') + (require __DIR__ . '/../config/observatorios_internos.php');
$obs = $observatories[$p['observatorio']] ?? reset($observatories);
if (empty($_SESSION['td_csrf'])) {
    $_SESSION['td_csrf'] = bin2hex(random_bytes(16));
}
$h = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$v = static fn ($f) => @filemtime(__DIR__ . '/../' . $f) ?: 1;
$cmsTitle = 'Diseñar · ' . $p['titulo'];
$cmsNav = 'td_editor';
$puede = auth_can('charts', true);
$cfg = [
    'api' => 'tableros-api.php',
    'pagina' => (int) $p['id'],
    'obs' => $p['observatorio'],
    'csrf' => $_SESSION['td_csrf'],
    'puede' => $puede,
    'base' => '../',
    'publico' => '../tablero.php?obs=' . rawurlencode($p['observatorio']) . '&cat=' . rawurlencode($p['categoria_slug']) . '&pag=' . rawurlencode($p['slug']),
    'nueva' => !empty($_GET['nueva']),
];

require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="../assets/css/tableros.css?v=<?= $v('assets/css/tableros.css') ?>">
<link rel="stylesheet" href="../assets/css/tablero-editor.css?v=<?= $v('assets/css/tablero-editor.css') ?>">
<div class="tde" style="--td-pri: <?= $h($obs['color']) ?>; --td-acc: <?= $h($obs['accent']) ?>;">
    <div class="tde-barra">
        <a class="btn btn-sm btn-light" href="tableros-datos.php?obs=<?= $h($p['observatorio']) ?>" title="Volver a la lista"><i class="fa-solid fa-arrow-left"></i></a>
        <div class="tde-barra__titulo">
            <small class="text-muted"><?= $h($p['categoria']) ?></small>
            <b data-tde="titulo"><?= $h($p['titulo']) ?></b>
            <?php if (!(int) $p['activo']): ?><span class="badge text-bg-warning">Oculta</span><?php endif; ?>
        </div>
        <span class="tde-estado small text-muted" data-tde="estado" aria-live="polite"></span>
        <button class="btn btn-sm btn-light" data-tde="deshacer" title="Deshacer (Ctrl+Z)" disabled><i class="fa-solid fa-rotate-left"></i></button>
        <button class="btn btn-sm btn-light" data-tde="rehacer" title="Rehacer (Ctrl+Y)" disabled><i class="fa-solid fa-rotate-right"></i></button>
        <button class="btn btn-sm btn-light" data-tde="json" title="Definición en JSON (avanzado)"><i class="fa-solid fa-code"></i></button>
        <a class="btn btn-sm btn-light" href="<?= $h($cfg['publico']) ?>" target="_blank" rel="noopener" title="Ver en el portal"><i class="fa-solid fa-eye"></i></a>
        <?php if ($puede): ?><button class="btn btn-sm btn-primary" data-tde="guardar" disabled><i class="fa-solid fa-floppy-disk me-1"></i>Guardar</button><?php endif; ?>
    </div>
    <div class="tde-cuerpo">
        <section class="tde-lienzo td-body" aria-label="Vista previa de la página">
            <div class="tde-lienzo__cab">
                <h2 class="h5 mb-1" data-tde="prev-titulo"><?= $h($p['titulo']) ?></h2>
                <p class="small text-muted mb-0" data-tde="prev-desc"><?= $h($p['descripcion']) ?></p>
            </div>
            <div data-tde="vista" class="tde-vista"><div class="text-center text-muted p-5"><span class="spinner-border spinner-border-sm me-2"></span>Cargando datos…</div></div>
        </section>
        <aside class="tde-panel" aria-label="Configuración">
            <ul class="nav nav-tabs nav-fill tde-panel__tabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-tde-tab="visuales" type="button"><i class="fa-solid fa-chart-column me-1"></i>Visuales</button></li>
                <li class="nav-item"><button class="nav-link" data-tde-tab="filtros" type="button"><i class="fa-solid fa-filter me-1"></i>Filtros</button></li>
                <li class="nav-item"><button class="nav-link" data-tde-tab="pagina" type="button"><i class="fa-solid fa-file-lines me-1"></i>Página</button></li>
            </ul>
            <div class="tde-panel__cuerpo" data-tde="panel"></div>
        </aside>
    </div>
</div>

<div class="modal fade" id="tde-json" tabindex="-1" aria-labelledby="tde-json-t" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title h5" id="tde-json-t">Definición de la página (JSON)</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
        <div class="modal-body">
            <p class="small text-muted">Para cambios avanzados o para copiar una página a otro observatorio. Al aplicar, el servidor valida las columnas al guardar.</p>
            <textarea class="form-control font-monospace small" rows="22" data-tde="json-texto" spellcheck="false"></textarea>
            <div class="text-danger small mt-2" data-tde="json-error"></div>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button><button class="btn btn-primary" data-tde="json-aplicar">Aplicar</button></div>
    </div></div>
</div>

<script>window.TD_EDITOR = <?= json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/echarts@5.5.1/dist/echarts.min.js"></script>
<script src="../assets/js/tableros.js?v=<?= $v('assets/js/tableros.js') ?>"></script>
<script src="../assets/js/tablero-editor.js?v=<?= $v('assets/js/tablero-editor.js') ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
