<?php

/**
 * Asistente del portal: botón flotante con el robot + chat.
 *
 * Se incluye desde include/site-footer.php (todas las páginas públicas) y desde
 * algunas páginas sueltas; la guarda de abajo evita pintarlo dos veces.
 * Opcional: defina $assistant_obs_slug (string) antes del include para dar
 * contexto (sugerencias y prioridad de búsqueda del observatorio).
 *
 * Modos (config/asistente_ia.php → 'modo'):
 *   api        chat propio (api/asistente.php). Con clave usa Claude Haiku 5.5;
 *              sin clave funciona como buscador («modo sin IA»).
 *   streamlit  iframe al AsistenteOllama local (include/assistant-widget-streamlit.php).
 *   apagado    no se muestra nada.
 */

if (defined('OBS_ASISTENTE_INCLUIDO')) {
    return;
}
define('OBS_ASISTENTE_INCLUIDO', true);

$asisCfg = require __DIR__ . '/../config/asistente_ia.php';
$asisModo = (string) ($asisCfg['modo'] ?? 'api');
if ($asisModo === 'apagado') {
    return;
}
if ($asisModo === 'streamlit') {
    require __DIR__ . '/assistant-widget-streamlit.php';
    return;
}

$asisObs = isset($assistant_obs_slug) ? (string) $assistant_obs_slug : '';
if (!preg_match('/^[a-z0-9_-]{1,40}$/', $asisObs)) {
    $asisObs = '';
}
$asisSugerencias = [
    '' => ['¿Cómo está Boyacá en internet frente al país?', '¿Cuántos focos de calor hubo en 2024?', '¿Qué fuente tiene el indicador de pobreza monetaria?'],
    'economico' => ['¿Qué fuente tiene el indicador de pobreza monetaria?', '¿Cuántos títulos mineros hay en Boyacá?', '¿Cuántos pozos de hidrocarburos hay en Boyacá?'],
    'social' => ['¿Cuál es el puntaje Saber 11 en Tunja?', '¿Qué datos de feminicidios tiene el observatorio?', '¿Qué boletines de violencia hay?'],
    'ambiente' => ['¿Cuántos focos de calor hubo en 2024?', '¿Qué áreas protegidas hay en Boyacá?', '¿Qué municipios tienen amenaza sísmica alta?'],
    'cti' => ['¿Qué es el índice de brecha digital?', '¿Cómo está Boyacá en internet frente al país?', '¿Cuántos hogares tienen computador?'],
    'genero' => ['¿Cuántas alcaldesas y concejalas hay en Boyacá?', '¿Cómo es la pobreza monetaria de las mujeres?', '¿Qué datos hay de embarazo adolescente?'],
    'turismo' => ['¿Cuántos prestadores turísticos tiene Boyacá?', '¿Cómo va la ocupación hotelera?', '¿Cuántos pasajeros aéreos llegan a Boyacá?'],
];
$asisSug = $asisSugerencias[$asisObs] ?? $asisSugerencias[''];
$asisCssV = @filemtime(__DIR__ . '/../assets/css/modern/asistente-chat.css') ?: 1;
$asisJsV = @filemtime(__DIR__ . '/../assets/js/modern/asistente-chat.js') ?: 1;
$asisH = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<link rel="stylesheet" href="assets/css/modern/asistente-chat.css?v=<?= $asisCssV ?>">
<script>window.OBS_ASISTENTE = <?= json_encode(['api' => 'api/asistente.php', 'obs' => $asisObs, 'sugerencias' => $asisSug], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<div class="obs-chat" id="obsChat">
    <section class="obs-chat__panel" id="obsChatPanel" role="dialog" aria-modal="false" aria-labelledby="obsChatTitulo" aria-describedby="obsChatNota" hidden>
        <header class="obs-chat__cab">
            <img src="assets/img/robot-asistente.png" alt="" class="obs-chat__avatar" width="28" height="40">
            <div class="obs-chat__titulos">
                <h2 class="obs-chat__titulo" id="obsChatTitulo">Asistente de la Red de Observatorios</h2>
                <p class="obs-chat__nota" id="obsChatNota">Responde con la información de la Red de Observatorios · no escriba datos personales</p>
            </div>
            <button type="button" class="obs-chat__icono" id="obsChatLimpiar" title="Nueva conversación" aria-label="Empezar una conversación nueva">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M12 5V2L8 6l4 4V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6H4c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/></svg>
            </button>
            <button type="button" class="obs-chat__icono" id="obsChatCerrar" title="Cerrar" aria-label="Cerrar el asistente">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </header>
        <div class="obs-chat__log" id="obsChatLog" role="log" aria-live="polite" aria-relevant="additions" aria-label="Conversación con el asistente" tabindex="0">
            <div class="obs-chat__msg obs-chat__msg--asis obs-chat__msg--bienvenida">
                <p>¡Hola! Puedo buscar cifras, fuentes y fechas de corte en los observatorios de Boyacá y ayudarle a leer las gráficas de los tableros.</p>
            </div>
        </div>
        <div class="obs-chat__sugerencias" id="obsChatSugerencias" role="group" aria-label="Preguntas sugeridas">
            <?php foreach ($asisSug as $s): ?>
                <button type="button" class="obs-chat__sug"><?= $asisH($s) ?></button>
            <?php endforeach; ?>
        </div>
        <form class="obs-chat__form" id="obsChatForm" autocomplete="off">
            <label for="obsChatEntrada" class="obs-chat__sr">Escriba su pregunta</label>
            <textarea id="obsChatEntrada" class="obs-chat__entrada" rows="1" maxlength="600" placeholder="Escriba su pregunta…" aria-describedby="obsChatAyuda"></textarea>
            <button type="submit" class="obs-chat__enviar" id="obsChatEnviar" aria-label="Enviar pregunta">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M2.01 21 23 12 2.01 3 2 10l15 2-15 2z"/></svg>
            </button>
            <p class="obs-chat__sr" id="obsChatAyuda">Enter envía, Mayús + Enter hace un salto de línea.</p>
        </form>
    </section>
    <div class="obs-chat__cta" id="obsChatCta">
        <button type="button" class="obs-chat__cta-texto" id="obsChatCtaAbrir">¿Tiene dudas? Pregunte a nuestro <strong>asistente virtual</strong></button>
        <button type="button" class="obs-chat__cta-cerrar" id="obsChatCtaCerrar" aria-label="Ocultar este mensaje">&times;</button>
    </div>
    <button type="button" class="obs-chat__fab" id="obsChatFab" aria-expanded="false" aria-controls="obsChatPanel">
        <img src="assets/img/robot-asistente.png" alt="" class="obs-chat__robot" width="50" height="72">
        <span class="obs-chat__sr">Abrir el asistente de la Red de Observatorios</span>
    </button>
</div>
<script src="assets/js/modern/asistente-chat.js?v=<?= $asisJsV ?>" defer></script>
