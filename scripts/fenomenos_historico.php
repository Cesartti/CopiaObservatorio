<?php

/**
 * Carga el histórico de focos de calor de NASA FIRMS sobre Boyacá en la
 * tabla fen_focos_historico y el conteo diario por departamento de Colombia
 * en fen_focos_departamentos, para comparar (migración 046). Solo CLI.
 *
 *   php scripts/fenomenos_historico.php                  # 2020-01-01 hasta hoy
 *   php scripts/fenomenos_historico.php --desde=2023-01-01 --hasta=2023-12-31
 *   php scripts/fenomenos_historico.php --diario         # lo mismo que hace el cron
 *   php scripts/fenomenos_historico.php --resumen        # solo muestra lo cargado
 *   php scripts/fenomenos_historico.php --departamentos  # regenera data/fenomenos/departamentos_colombia.json
 *
 * Opciones:
 *   --satelite=N20       N20 (NOAA-20, por defecto), N (Suomi NPP) o N21 (NOAA-21)
 *   --pausa=1            segundos entre peticiones (la cuota es 5.000 cada 10 min)
 *   --ambito=ambos       boyaca (detalle), colombia (conteo por departamento) o ambos
 *   --sin-reanudar       vuelve a pedir también los tramos que ya estaban cargados
 *   --sitio=/ruta        trabaja sobre el docroot publicado (producción)
 *
 * Es reanudable: cada tramo de 5 días queda anotado en fen_focos_tramos, así
 * que si se corta (red, cuota) basta con volver a ejecutarlo.
 *
 * En producción (una sola vez, como root):
 *   php /opt/observatorios/repo/scripts/fenomenos_historico.php --sitio=/var/www/html/observatorioboyaca
 *
 * La clave de FIRMS se lee del CMS (app_settings) o de config/fenomenos.local.php
 * y nunca se imprime.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$op = ['satelite' => 'N20', 'pausa' => '1', 'desde' => null, 'hasta' => null, 'sitio' => null];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([a-z-]+)=(.*)$/', $a, $m)) {
        $op[$m[1]] = $m[2];
    } elseif (str_starts_with($a, '--')) {
        $op[substr($a, 2)] = true;
    }
}
if (isset($op['ayuda']) || isset($op['help'])) {
    echo preg_replace('/^ \* ?/m', '', explode('*/', explode('/**', (string) file_get_contents(__FILE__), 2)[1])[0]);
    exit(0);
}

$base = $op['sitio'] ? rtrim((string) $op['sitio'], '/\\') : __DIR__ . '/../website';
if (!is_file($base . '/lib/focos_historico.php')) {
    fwrite(STDERR, "No se encontró lib/focos_historico.php en {$base}\n");
    exit(1);
}
date_default_timezone_set('America/Bogota');
require_once $base . '/lib/focos_historico.php';

$pdo = cms_pdo();
if (!fh_tablas_listas($pdo)) {
    fwrite(STDERR, "Faltan las tablas fen_focos_historico / fen_focos_tramos: aplique database/migrations/046_focos_calor_historico.sql\n");
    exit(1);
}
$log = static function (string $l): void {
    echo $l, "\n";
};

function fh_imprimir_resumen(PDO $pdo, string $sat): void
{
    $c = fh_cobertura($pdo, $sat);
    $st = $pdo->prepare('SELECT COUNT(*) FROM fen_focos_historico WHERE en_boyaca = 1 AND satelite = ? AND fuente_fija = 1');
    $st->execute([$sat]);
    $fijas = (int) $st->fetchColumn();
    echo "\nCobertura cargada ({$c['satelite']}): " . ($c['desde'] ?? '—') . ' a ' . ($c['hasta'] ?? '—') . "\n";
    echo "Focos dentro de Boyacá por año (sin " . number_format($fijas, 0, ',', '.') . " detecciones de fuentes fijas industriales):\n";
    foreach ($c['anios'] as $a => $n) {
        printf("   %s  %7s\n", $a, number_format($n, 0, ',', '.'));
    }
    if ($c['meses']) {
        arsort($c['meses']);
        echo "Meses con más focos:\n";
        foreach (array_slice($c['meses'], 0, 5, true) as $m => $n) {
            printf("   %s  %7s\n", $m, number_format($n, 0, ',', '.'));
        }
    }
    $st = $pdo->prepare('SELECT municipio, COUNT(*) n FROM fen_focos_historico WHERE en_boyaca = 1 AND satelite = ?
                          AND fuente_fija = 0 AND municipio IS NOT NULL GROUP BY municipio ORDER BY n DESC LIMIT 10');
    $st->execute([$sat]);
    echo "Municipios con más focos:\n";
    foreach ($st->fetchAll(PDO::FETCH_NUM) as [$m, $n]) {
        printf("   %-28s %7s\n", $m, number_format((int) $n, 0, ',', '.'));
    }
}

$sat = strtoupper((string) $op['satelite']);
if (!isset(fh_familias()[$sat])) {
    fwrite(STDERR, "Satélite no reconocido: {$sat} (use N20, N o N21)\n");
    exit(1);
}

if (isset($op['departamentos'])) {
    exit(fh_generar_departamentos($log) ? 0 : 1);
}

if (isset($op['resumen'])) {
    fh_imprimir_resumen($pdo, $sat);
    exit(0);
}

if (fen_firms_key() === '') {
    fwrite(STDERR, "Falta la clave de NASA FIRMS (CMS › Fenómenos › Configuración o config/fenomenos.local.php).\n");
    exit(1);
}

$t0 = microtime(true);
if (isset($op['diario'])) {
    $r = fh_actualizar_diario($pdo, $log, $sat);
    echo date('c') . "  focos de calor: " . strtoupper($r['estado']) . ' · ' . $r['mensaje'] . "\n";
    exit($r['estado'] === 'error' ? 1 : 0);
}

$desde = fh_fecha((string) ($op['desde'] ?? '')) ?? FH_INICIO;
$hasta = fh_fecha((string) ($op['hasta'] ?? '')) ?? date('Y-m-d');
if ($hasta > date('Y-m-d')) {
    $hasta = date('Y-m-d');
}
$fam = fh_familias()[$sat];
$ambitos = match ((string) ($op['ambito'] ?? 'ambos')) {
    'boyaca' => ['boyaca'],
    'colombia' => ['colombia'],
    default => ['boyaca', 'colombia'],
};
if (in_array('colombia', $ambitos, true) && !fh_departamentos()) {
    echo "Faltan los límites departamentales: se generan primero (--departamentos)…\n";
    if (!fh_generar_departamentos($log)) {
        $ambitos = array_values(array_diff($ambitos, ['colombia']));
    }
}
echo "Histórico de focos de calor · {$fam['nombre']} · {$desde} a {$hasta} · " . implode(' + ', $ambitos) . "\n";
foreach (fh_disponibilidad(fen_firms_key(), true) as $p => [$a, $b]) {
    if ($p === $fam['sp'] || $p === $fam['nrt']) {
        echo "   FIRMS publica {$p} de {$a} a {$b}\n";
    }
}

$errores = 0;
foreach ($ambitos as $ambito) {
    echo "\n" . ($ambito === 'boyaca' ? 'Boyacá: cada detección (caja de Boyacá con margen)' : 'Colombia: conteo diario por departamento (caja del país)') . "\n";
    $r = fh_cargar_rango($pdo, fen_firms_key(), $sat, $desde, $hasta, [
        'log' => $log,
        'pausa' => max(0.0, (float) $op['pausa']),
        'reanudar' => !isset($op['sin-reanudar']),
        'ambito' => $ambito,
    ]);
    if ($ambito === 'boyaca') {
        $fijas = fh_marcar_fuentes_fijas($pdo);
        echo "   {$fijas} detecciones marcadas como fuente fija (industria; ver fh_celdas_fijas)\n";
    }
    foreach ($r['mensajes'] as $m) {
        echo "   aviso: {$m}\n";
    }
    $mensaje = sprintf('carga histórica (%s) %s a %s: %d peticiones, %d tramos ya cargados, %d detecciones (%d en %s)%s',
        $ambito, $desde, $hasta, $r['peticiones'], $r['saltados'], $r['filas'], $r['en_boyaca'],
        $ambito === 'boyaca' ? 'Boyacá' : 'Colombia', $r['errores'] ? ', ' . $r['errores'] . ' con error' : '');
    echo ucfirst($mensaje) . sprintf(' · %.0f s', microtime(true) - $t0) . "\n";
    fh_registrar_corrida($pdo, $r['errores'] === 0 ? 'ok' : 'parcial', $mensaje, $r['filas']);
    $errores += $r['errores'];
}
fh_imprimir_resumen($pdo, $sat);
if ($errores) {
    echo "\nHubo tramos con error: vuelva a ejecutar el mismo comando para completarlos.\n";
}
exit($errores ? 1 : 0);
