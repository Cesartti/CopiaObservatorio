<?php
/**
 * CMS › Asistente · uso y costo.
 *
 * Resumen mensual del chat del portal (api/asistente.php): consultas por día,
 * con y sin IA, errores, tokens y costo estimado frente al presupuesto.
 * No muestra preguntas: la tabla asistente_consultas no las guarda.
 * Permiso: módulo «rag» (lectura), el mismo de «Asistente · conocimiento RAG».
 */
require_once __DIR__ . '/../admin/auth/bootstrap.php';
auth_require_permission('rag', false);
require_once __DIR__ . '/../lib/asistente_ia.php';

$cmsTitle = 'Asistente · uso y costo';
$cmsNav = 'asistente_uso';
$cfg = asis_config();
$pdo = asis_pdo();
$h = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$usd = static fn ($v, $dec = 4) => 'US$ ' . number_format((float) $v, $dec, ',', '.');
$n = static fn ($v) => number_format((float) $v, 0, ',', '.');

$mes = preg_match('/^\d{4}-\d{2}$/', (string) ($_GET['mes'] ?? '')) ? (string) $_GET['mes'] : date('Y-m');
$desde = $mes . '-01';
$hasta = date('Y-m-t', strtotime($desde));

$q = static function (string $sql, array $p = []) use ($pdo): array {
    if (!$pdo) {
        return [];
    }
    try {
        $st = $pdo->prepare($sql);
        $st->execute($p);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return [];
    }
};

$tot = $q("SELECT COUNT(*) consultas,
                  SUM(modo = 'ia') ia, SUM(modo = 'sin_ia') sin_ia, SUM(tipo = 'grafica') graficas,
                  SUM(estado = 'error') errores, SUM(estado = 'limite') limites, SUM(estado = 'rechazo') rechazos,
                  SUM(tokens_entrada + tokens_salida + tokens_cache_lectura + tokens_cache_escritura) tokens,
                  SUM(CASE WHEN modo = 'ia' THEN costo_usd ELSE 0 END) costo,
                  ROUND(AVG(NULLIF(duracion_ms, 0))) ms
             FROM asistente_consultas WHERE fecha BETWEEN ? AND ?", [$desde, $hasta])[0] ?? [];
$dias = $q("SELECT fecha, COUNT(*) consultas, SUM(modo = 'ia') ia, SUM(modo = 'sin_ia') sin_ia, SUM(modo = 'simulado') simulado,
                   SUM(tipo = 'grafica') graficas, SUM(estado = 'error') errores, SUM(estado = 'limite') limites,
                   SUM(tokens_entrada + tokens_salida + tokens_cache_lectura + tokens_cache_escritura) tokens,
                   SUM(CASE WHEN modo = 'ia' THEN costo_usd ELSE 0 END) costo
              FROM asistente_consultas WHERE fecha BETWEEN ? AND ? GROUP BY fecha ORDER BY fecha DESC", [$desde, $hasta]);
$errores = $q("SELECT COALESCE(detalle, '(sin detalle)') detalle, estado, COUNT(*) n FROM asistente_consultas
                WHERE fecha BETWEEN ? AND ? AND estado <> 'ok' GROUP BY detalle, estado ORDER BY n DESC LIMIT 15", [$desde, $hasta]);
$porObs = $q("SELECT COALESCE(NULLIF(observatorio, ''), 'portal') obs, COUNT(*) n FROM asistente_consultas
               WHERE fecha BETWEEN ? AND ? GROUP BY obs ORDER BY n DESC", [$desde, $hasta]);
// Temas: fragmentos del índice más usados (la tabla guarda sus IDs, no las preguntas).
$temas = [];
foreach ($q('SELECT fragmentos FROM asistente_consultas WHERE fecha BETWEEN ? AND ? AND fragmentos IS NOT NULL ORDER BY id DESC LIMIT 2000', [$desde, $hasta]) as $r) {
    foreach (array_slice(explode(',', (string) $r['fragmentos']), 0, 3) as $id) {
        $grupo = preg_replace('/(#\d+|-mun-.*)$/', '', $id);
        $temas[$grupo] = ($temas[$grupo] ?? 0) + 1;
    }
}
arsort($temas);
$temas = array_slice($temas, 0, 12, true);
$meses = array_column($q("SELECT DISTINCT DATE_FORMAT(fecha, '%Y-%m') m FROM asistente_consultas ORDER BY m DESC LIMIT 24"), 'm');
if (!in_array($mes, $meses, true)) {
    array_unshift($meses, $mes);
}

$indice = asis_indice((string) $cfg['indice']);
$proveedor = asis_proveedor($cfg);
$hayClave = $proveedor !== '';
$modelo = $proveedor === 'gemini' ? $cfg['modelo_gemini'] : $cfg['modelo'];
$costoMes = (float) ($tot['costo'] ?? 0);
$presu = (float) $cfg['presupuesto_mensual_usd'];
$pct = $presu > 0 ? min(100, $costoMes / $presu * 100) : 0;

require __DIR__ . '/includes/header.php';
?>
<h1 class="h4 mb-1"><i class="fa-solid fa-robot me-2" aria-hidden="true"></i>Asistente · uso y costo</h1>
<p class="small text-muted mb-3">Consultas al chat del portal. No se guardan las preguntas ni las IP (solo un código que cambia cada día). Los costos son estimados con los precios de <?= $h($modelo) ?>; la cifra oficial está en <?= $proveedor === 'gemini' ? 'Google AI Studio' : 'Claude Console › Usage' ?>.</p>

<?php if (!$pdo): ?>
    <div class="alert alert-warning">No existe la tabla <code>asistente_consultas</code> y no se pudo crear. Ejecute <code>database/migrations/048_asistente_consultas.sql</code>. Mientras tanto la IA queda apagada (modo sin IA).</div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body small d-flex flex-wrap gap-4">
        <div><strong>Estado:</strong>
            <?php if (($cfg['modo'] ?? 'api') !== 'api'): ?>
                <span class="badge text-bg-secondary">modo <?= $h($cfg['modo']) ?></span>
            <?php elseif ($proveedor === 'gemini' || ($hayClave && asis_sdk_disponible())): ?>
                <span class="badge text-bg-success"><i class="fa-solid fa-circle-check me-1"></i>IA activa</span>
            <?php elseif (!$hayClave): ?>
                <span class="badge text-bg-warning"><i class="fa-solid fa-key me-1"></i>Sin clave · modo sin IA (buscador)</span>
            <?php else: ?>
                <span class="badge text-bg-danger">Falta el SDK en lib/vendor</span>
            <?php endif; ?>
        </div>
        <div><strong>Modelo:</strong> <?= $h($modelo) ?> · esfuerzo <?= $h($cfg['esfuerzo']) ?></div>
        <div><strong>Topes:</strong> <?= $n($cfg['limite_diario_consultas']) ?> consultas con IA por día · <?= $n($cfg['limite_por_ip_hora']) ?> por persona y hora · presupuesto <?= $usd($presu, 2) ?>/mes</div>
        <div><strong>Índice:</strong> <?= $indice ? $n($indice['n']) . ' fragmentos · generado ' . $h(substr((string) $indice['generado'], 0, 10)) : '<span class="text-danger">no encontrado</span>' ?></div>
    </div>
</div>

<form method="get" class="d-flex align-items-center gap-2 mb-3">
    <label for="mes" class="small fw-semibold">Mes</label>
    <select id="mes" name="mes" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
        <?php foreach ($meses as $m): ?>
            <option value="<?= $h($m) ?>" <?= $m === $mes ? 'selected' : '' ?>><?= $h($m) ?></option>
        <?php endforeach; ?>
    </select>
    <noscript><button class="btn btn-sm btn-primary">Ver</button></noscript>
</form>

<div class="row g-3 mb-3">
    <?php
    $kpis = [
        ['Consultas', $n($tot['consultas'] ?? 0), 'fa-comments'],
        ['Con IA', $n($tot['ia'] ?? 0), 'fa-wand-magic-sparkles'],
        ['Sin IA (buscador)', $n($tot['sin_ia'] ?? 0), 'fa-magnifying-glass'],
        ['Sobre gráficas', $n($tot['graficas'] ?? 0), 'fa-chart-column'],
        ['Errores', $n($tot['errores'] ?? 0), 'fa-triangle-exclamation'],
        ['Tokens', $n($tot['tokens'] ?? 0), 'fa-coins'],
    ];
    foreach ($kpis as [$et, $val, $ic]): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100"><div class="card-body py-2">
                <div class="small text-muted"><i class="fa-solid <?= $ic ?> me-1" aria-hidden="true"></i><?= $h($et) ?></div>
                <div class="fs-4 fw-semibold"><?= $val ?></div>
            </div></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between small mb-1">
            <span><strong>Costo estimado del mes:</strong> <?= $usd($costoMes) ?></span>
            <span>Presupuesto: <?= $usd($presu, 2) ?> (<?= number_format($pct, 1, ',', '.') ?> %)</span>
        </div>
        <div class="progress" role="progressbar" aria-label="Presupuesto usado" aria-valuenow="<?= round($pct) ?>" aria-valuemin="0" aria-valuemax="100" style="height:10px">
            <div class="progress-bar <?= $pct >= 90 ? 'bg-danger' : ($pct >= 70 ? 'bg-warning' : 'bg-success') ?>" style="width: <?= round($pct, 1) ?>%"></div>
        </div>
        <p class="small text-muted mb-0 mt-2">Al llegar al presupuesto, el chat sigue funcionando en modo sin IA hasta el mes siguiente. Tiempo medio de respuesta: <?= $n($tot['ms'] ?? 0) ?> ms.</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Consultas por día</div>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0 small align-middle">
                    <thead><tr><th>Fecha</th><th class="text-end">Consultas</th><th class="text-end">Con IA</th><th class="text-end">Sin IA</th><th class="text-end">Gráficas</th><th class="text-end">Errores</th><th class="text-end">Límites</th><th class="text-end">Tokens</th><th class="text-end">Costo</th></tr></thead>
                    <tbody>
                    <?php if (!$dias): ?>
                        <tr><td colspan="9" class="text-muted">Sin consultas en este mes.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($dias as $d): ?>
                        <tr>
                            <td><?= $h($d['fecha']) ?></td>
                            <td class="text-end"><?= $n($d['consultas']) ?></td>
                            <td class="text-end"><?= $n($d['ia']) ?><?= (int) $d['simulado'] ? ' <span class="text-muted" title="pruebas simuladas">+' . $n($d['simulado']) . '</span>' : '' ?></td>
                            <td class="text-end"><?= $n($d['sin_ia']) ?></td>
                            <td class="text-end"><?= $n($d['graficas']) ?></td>
                            <td class="text-end<?= (int) $d['errores'] ? ' text-danger fw-semibold' : '' ?>"><?= $n($d['errores']) ?></td>
                            <td class="text-end"><?= $n($d['limites']) ?></td>
                            <td class="text-end"><?= $n($d['tokens']) ?></td>
                            <td class="text-end"><?= $usd($d['costo']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Errores y límites</div>
            <ul class="list-group list-group-flush small">
                <?php if (!$errores): ?><li class="list-group-item text-muted">Ninguno.</li><?php endif; ?>
                <?php foreach ($errores as $e): ?>
                    <li class="list-group-item d-flex justify-content-between"><span><span class="badge text-bg-light border me-1"><?= $h($e['estado']) ?></span><?= $h($e['detalle']) ?></span><strong><?= $n($e['n']) ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Por observatorio (página de origen)</div>
            <ul class="list-group list-group-flush small">
                <?php if (!$porObs): ?><li class="list-group-item text-muted">Sin datos.</li><?php endif; ?>
                <?php foreach ($porObs as $o): ?>
                    <li class="list-group-item d-flex justify-content-between"><span><?= $h($o['obs']) ?></span><strong><?= $n($o['n']) ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Temas más consultados</div>
            <ul class="list-group list-group-flush small">
                <?php if (!$temas): ?><li class="list-group-item text-muted">Sin datos.</li><?php endif; ?>
                <?php foreach ($temas as $t => $c): ?>
                    <li class="list-group-item d-flex justify-content-between"><code class="text-truncate me-2"><?= $h($t) ?></code><strong><?= $n($c) ?></strong></li>
                <?php endforeach; ?>
            </ul>
            <div class="card-footer bg-white small text-muted">Fragmento del índice que encabezó la búsqueda (no la pregunta).</div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
