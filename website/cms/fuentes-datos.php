<?php
/**
 * CMS · Fuentes de datos automáticas (motor ETL).
 *
 *  - Estado de cada fuente del catálogo (etl_fuentes) y alertas.
 *  - Bitácora de las últimas corridas (etl_corridas) con el detalle por capa.
 *  - Botón para descargar ahora una fuente gestionada (permiso de escritura
 *    en «Tableros y gráficos»).
 */
require_once __DIR__ . '/../admin/auth/bootstrap.php';
auth_require_permission('charts', false);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/etl.php';

$cmsTitle = 'Fuentes de datos automáticas';
$cmsNav = 'fuentes';
$pdo = cms_pdo();
$message = '';
$error = '';
$puedeEjecutar = auth_can('charts', true);

if (empty($_SESSION['etl_csrf'])) {
    $_SESSION['etl_csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['etl_csrf'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tok = (string) ($_POST['csrf'] ?? '');
    $clave = (string) ($_POST['fuente'] ?? '');
    if (!hash_equals($csrf, $tok)) {
        $error = 'Formulario expirado. Recargue la página e intente de nuevo.';
    } elseif (!$puedeEjecutar) {
        $error = 'No tiene permiso para ejecutar descargas.';
    } elseif (!isset(etl_fuentes_codigo()[$clave])) {
        $error = 'Fuente no válida.';
    } else {
        @set_time_limit(300);
        $r = etl_ejecutar($clave, 'cms', true);
        if ($r['estado'] === 'sin_permiso') {
            $error = $r['mensaje'];
        } elseif ($r['estado'] === 'ok') {
            $message = 'Descarga completa: ' . number_format($r['registros'], 0, ',', '.') . ' registros en ' . ($r['segundos'] ?? '?') . ' s.';
        } elseif ($r['estado'] === 'parcial') {
            $message = 'Descarga parcial: ' . $r['mensaje'];
        } else {
            $error = 'La descarga no se completó: ' . $r['mensaje'];
        }
    }
}

$fuentes = etl_estado_fuentes(true);
$alertas = etl_alertas();
$corridas = [];
if ($pdo) {
    try {
        $corridas = $pdo->query(
            'SELECT c.id, f.nombre, f.clave, c.disparador, c.inicio, c.fin, c.estado, c.registros, c.bytes, c.detalle, c.mensaje
             FROM etl_corridas c JOIN etl_fuentes f ON f.id = c.fuente_id
             ORDER BY c.id DESC LIMIT 40'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $error = $error ?: 'Las tablas del motor ETL aún no existen (migración 040).';
    }
}
$log = '';
if (is_readable(ETL_CACHE_DIR . '/etl.log')) {
    $lineas = file(ETL_CACHE_DIR . '/etl.log', FILE_IGNORE_NEW_LINES) ?: [];
    $log = implode("\n", array_slice($lineas, -15));
}
$escribible = is_dir(ETL_CACHE_DIR) ? is_writable(ETL_CACHE_DIR) : is_writable(ETL_DIR);
$obsNombres = ['economico' => 'Económico', 'social' => 'Social', 'ambiente' => 'Ambiental', 'cti' => 'CTeI', 'genero' => 'Género'];
$etiqueta = static fn (?string $e) => match ($e) {
    'ok' => ['Al día', 'success'], 'parcial' => ['Parcial', 'warning'], 'error' => ['Error', 'danger'],
    'en_curso' => ['En curso', 'info'], default => ['Sin registro', 'secondary'],
};
$fecha = static fn ($v) => $v ? date('d/m/Y H:i', (int) strtotime((string) $v)) : '—';

require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-1">Fuentes de datos automáticas</h1>
<p class="text-muted small mb-3">Datos que el portal descarga solo de entidades externas. Las fuentes <b>gestionadas</b> las descarga el motor ETL (catálogo <code>etl_fuentes</code>, bitácora <code>etl_corridas</code>); las demás las consulta cada módulo y aquí se anota si respondieron.</p>

<?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php foreach ($alertas as $a): ?>
    <div class="alert alert-<?= $a['nivel'] ?> py-2 small"><i class="fa-solid fa-triangle-exclamation me-1"></i><b><?= htmlspecialchars($a['nombre']) ?>:</b> <?= htmlspecialchars($a['motivo']) ?></div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../lib/correo.php'; $correoCfg = correo_config(); ?>
<div class="alert alert-<?= $correoCfg ? 'light border' : 'secondary' ?> py-2 small">
    <i class="fa-solid fa-envelope me-1"></i>
    <?php if ($correoCfg): ?>
        Avisos por correo activos: las alertas nuevas, las fuentes recuperadas y un recordatorio semanal se envían a <?= count($correoCfg['destinatarios']) ?> destinatario(s) después de cada corrida programada.
    <?php else: ?>
        Avisos por correo desactivados. Para activarlos, cree <code>config/correo.local.php</code> en el servidor a partir de <code>config/correo.local.php.example</code> (cuenta SMTP con contraseña de aplicación) y pruebe con <code>php scripts/etl_runner.php --probar-correo --sitio=…</code>.
    <?php endif; ?>
</div>

<?php if (!$escribible): ?>
    <div class="alert alert-warning small">
        <b>El servidor web no puede escribir en <code>data/etl/cache</code></b>, así que aquí no hay botón «Descargar ahora»:
        las descargas las hace la tarea programada del servidor (crontab de root, todos los días a las 3:15 a. m.):
        <pre class="mb-0 mt-2 small bg-light p-2 rounded">15 3 * * * php /opt/observatorios/repo/scripts/etl_runner.php --sitio=/var/www/html/observatorioboyaca &gt;&gt; /var/log/observatorios_etl.log 2&gt;&amp;1</pre>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h6 fw-bold">Catálogo</h2>
        <div class="table-responsive">
        <table class="table table-sm align-middle small mb-0">
            <thead><tr><th>Fuente</th><th>Observatorio</th><th>Cada</th><th>Última ejecución</th><th>Último éxito</th><th>Estado</th><th class="text-end">Registros</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($fuentes as $f):
                [$et, $color] = $etiqueta($f['ultimo_estado']); ?>
                <tr>
                    <td>
                        <b><?= htmlspecialchars($f['nombre']) ?></b>
                        <?php if ($f['gestionada']): ?><span class="badge text-bg-primary ms-1">gestionada</span><?php endif; ?>
                        <div class="text-muted"><?= htmlspecialchars($f['entidad']) ?> · <code><?= htmlspecialchars($f['clave']) ?></code></div>
                        <?php if (!empty($f['ultimo_mensaje']) && $f['ultimo_estado'] !== 'ok'): ?><div class="text-danger"><?= htmlspecialchars($f['ultimo_mensaje']) ?></div><?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($obsNombres[$f['observatorio'] ?? ''] ?? 'Red') ?></td>
                    <td><?= (int) $f['frecuencia_horas'] ?> h</td>
                    <td><?= $fecha($f['ultima_ejecucion']) ?></td>
                    <td><?= $fecha($f['gestionada'] ? ($f['datos_al'] ?? $f['ultimo_exito']) : $f['ultimo_exito']) ?></td>
                    <td><span class="badge text-bg-<?= $color ?>"><?= $et ?></span></td>
                    <td class="text-end"><?= $f['ultimos_registros'] !== null ? number_format($f['ultimos_registros'], 0, ',', '.') : '—' ?></td>
                    <td class="text-end">
                        <?php if ($f['gestionada'] && $puedeEjecutar && $escribible): ?>
                        <form method="post" class="d-inline" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='Descargando…';">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="fuente" value="<?= htmlspecialchars($f['clave']) ?>">
                            <button class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-arrows-rotate me-1"></i>Descargar ahora</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h6 fw-bold">Bitácora de corridas</h2>
        <?php if (!$corridas): ?>
            <p class="small text-muted mb-0">Aún no hay corridas registradas.</p>
        <?php else: ?>
        <div class="table-responsive">
        <table class="table table-sm align-middle small mb-0">
            <thead><tr><th>#</th><th>Fuente</th><th>Disparador</th><th>Inicio</th><th>Duración</th><th>Estado</th><th class="text-end">Registros</th><th class="text-end">KB</th><th>Detalle</th></tr></thead>
            <tbody>
            <?php foreach ($corridas as $c):
                [$et, $color] = $etiqueta($c['estado']);
                $det = json_decode((string) $c['detalle'], true) ?: [];
                $dur = $c['fin'] ? max(0, strtotime((string) $c['fin']) - strtotime((string) $c['inicio'])) . ' s' : '—'; ?>
                <tr>
                    <td class="text-muted"><?= (int) $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['nombre']) ?></td>
                    <td><?= htmlspecialchars($c['disparador']) ?></td>
                    <td><?= $fecha($c['inicio']) ?></td>
                    <td><?= $dur ?></td>
                    <td><span class="badge text-bg-<?= $color ?>"><?= $et ?></span></td>
                    <td class="text-end"><?= number_format((int) $c['registros'], 0, ',', '.') ?></td>
                    <td class="text-end"><?= number_format((int) $c['bytes'] / 1024, 0, ',', '.') ?></td>
                    <td>
                        <?php foreach ($det as $capa => $d): ?>
                            <span class="badge text-bg-<?= ($d['estado'] ?? '') === 'ok' ? 'light' : 'danger' ?> border"><?= htmlspecialchars((string) $capa) ?><?= isset($d['registros']) ? ' · ' . number_format((int) $d['registros'], 0, ',', '.') : '' ?></span>
                        <?php endforeach; ?>
                        <?php if ($c['mensaje'] && $c['estado'] !== 'ok'): ?><div class="text-danger"><?= htmlspecialchars($c['mensaje']) ?></div><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($log !== ''): ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h6 fw-bold">Últimas líneas de <code>data/etl/cache/etl.log</code></h2>
        <pre class="small bg-light p-2 rounded mb-0" style="white-space:pre-wrap"><?= htmlspecialchars($log) ?></pre>
    </div>
</div>
<?php endif; ?>

<p class="small text-muted">Datos abiertos: <a href="../api/v1/fuentes.php" target="_blank" rel="noopener">api/v1/fuentes.php</a> · documentación técnica en <code>website/data/etl/LEEME.md</code>.</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
