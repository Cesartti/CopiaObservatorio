/*
 * Asistente del portal: chat flotante que consulta api/asistente.php.
 *
 * API pública (la usa el botón «Pregúntale a la IA» de los tableros):
 *   ObsAsistente.abrir()
 *   ObsAsistente.preguntar('texto')
 *   ObsAsistente.preguntarGrafica({titulo, nota, columnas, filas, filtros, ...})
 *
 * La conversación se guarda solo en este navegador (sessionStorage) y se borra
 * al cerrar la pestaña. El servidor no guarda el texto de las preguntas.
 */
(function () {
    'use strict';
    const cfg = window.OBS_ASISTENTE || {};
    const raiz = document.getElementById('obsChat');
    if (!raiz) return;
    const $ = (id) => document.getElementById(id);
    const panel = $('obsChatPanel');
    const fab = $('obsChatFab');
    const log = $('obsChatLog');
    const form = $('obsChatForm');
    const entrada = $('obsChatEntrada');
    const enviar = $('obsChatEnviar');
    const sugerencias = $('obsChatSugerencias');
    const cta = $('obsChatCta');
    const CLAVE_HIST = 'obs_asistente_hist_v1';
    const CLAVE_CTA = 'obs_assistant_cta_dismissed_v2';
    const MAX_GUARDADOS = 14;
    let historial = [];
    let ocupado = false;

    // ------------------------------------------------------------------ utilidades
    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    /** Markdown limitado y seguro: se escapa todo y luego se permiten negrita, cursiva, listas y citas [n]. */
    function md(texto) {
        const inline = (s) => esc(s)
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
            .replace(/(^|[\s(])_([^_]+)_(?=[\s).,;:!?]|$)/g, '$1<em>$2</em>')
            .replace(/(^|[\s(])\*([^*\s][^*]*)\*(?=[\s).,;:!?]|$)/g, '$1<em>$2</em>')
            .replace(/\[(\d{1,2}|Gráfica)\]/g, '<span class="obs-chat__cita" aria-label="fuente $1">[$1]</span>');
        const bloques = String(texto || '').replace(/\r/g, '').split(/\n{2,}/);
        return bloques.map((b) => {
            const lineas = b.split('\n');
            if (lineas.every((l) => /^\s*[-•*]\s+/.test(l) || !l.trim())) {
                return '<ul>' + lineas.filter((l) => l.trim()).map((l) => '<li>' + inline(l.replace(/^\s*[-•*]\s+/, '')) + '</li>').join('') + '</ul>';
            }
            // Párrafo con una lista adentro (intro + guiones).
            let html = '';
            let enLista = false;
            lineas.forEach((l) => {
                if (/^\s*[-•*]\s+/.test(l)) {
                    if (!enLista) { html += '<ul>'; enLista = true; }
                    html += '<li>' + inline(l.replace(/^\s*[-•*]\s+/, '')) + '</li>';
                } else if (l.trim()) {
                    if (enLista) { html += '</ul>'; enLista = false; }
                    html += '<p>' + inline(l) + '</p>';
                }
            });
            return html + (enLista ? '</ul>' : '');
        }).join('');
    }
    function enlaceSeguro(u) {
        u = String(u || '').trim();
        if (/^https:\/\//i.test(u)) return u;
        if (/^[a-z0-9_-]+\.php(\?[^\s"'<>]*)?(#[\w-]*)?$/i.test(u)) return u;
        if (/^assets\/[^\s"'<>]+$/i.test(u)) return encodeURI(decodeURI(u));
        return '';
    }
    function guardar() {
        try { sessionStorage.setItem(CLAVE_HIST, JSON.stringify(historial.slice(-MAX_GUARDADOS))); } catch (e) { /* sin almacenamiento */ }
    }
    function bajar() { log.scrollTop = log.scrollHeight; }

    // ------------------------------------------------------------------ pintar mensajes
    function pintarUsuario(m) {
        const div = document.createElement('div');
        div.className = 'obs-chat__msg obs-chat__msg--usuario';
        div.innerHTML = '<p>' + esc(m.texto) + '</p>' + (m.grafica ? '<span class="obs-chat__grafica">Sobre la gráfica: ' + esc(m.grafica) + '</span>' : '');
        log.appendChild(div);
        return div;
    }
    function pintarAsistente(m) {
        const div = document.createElement('div');
        div.className = 'obs-chat__msg obs-chat__msg--asis' + (m.error ? ' obs-chat__msg--error' : '');
        let html = '';
        if (m.modo === 'sin_ia') {
            html += '<span class="obs-chat__modo">Modo buscador · respuesta sin IA</span>';
        }
        html += md(m.texto);
        const fuentes = (m.fuentes || []).filter((f) => f && f.titulo);
        if (fuentes.length) {
            html += '<p class="obs-chat__fuentes-titulo">Fuentes</p><ul class="obs-chat__fuentes">';
            fuentes.forEach((f) => {
                const u = enlaceSeguro(f.enlace);
                const meta = [f.fuente ? String(f.fuente).slice(0, 110) : '', f.corte ? 'corte ' + f.corte : ''].filter(Boolean).join(' · ');
                html += '<li>' + (f.n ? '<span class="obs-chat__cita">[' + esc(f.n) + ']</span> ' : '')
                    + (u ? '<a href="' + esc(u) + '"' + (/^https:/.test(u) || /^assets\//.test(u) ? ' target="_blank" rel="noopener"' : '') + '>' + esc(f.titulo) + '</a>' : esc(f.titulo))
                    + (meta ? '<small>' + esc(meta) + '</small>' : '') + '</li>';
            });
            html += '</ul>';
        }
        div.innerHTML = html;
        log.appendChild(div);
        return div;
    }
    /** Botones para seguir preguntando: solo debajo de la última respuesta. */
    function pintarSeguir(nodo, m) {
        log.querySelectorAll('.obs-chat__seguir').forEach((n) => n.remove());
        const botones = (m.seguir || []).filter((b) => b && b.texto && b.pregunta);
        if (!nodo || !botones.length) return;
        const caja = document.createElement('div');
        caja.className = 'obs-chat__seguir';
        botones.forEach((b) => {
            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'obs-chat__sug';
            boton.textContent = b.texto;
            boton.addEventListener('click', () => {
                if (!b.completar) { preguntar(b.pregunta); return; }
                entrada.value = b.pregunta; // la persona termina la frase (p. ej. el municipio)
                ajustarAlto();
                entrada.focus();
                entrada.setSelectionRange(entrada.value.length, entrada.value.length);
            });
            caja.appendChild(boton);
        });
        nodo.insertBefore(caja, nodo.querySelector('.obs-chat__fuentes-titulo')); // antes de las fuentes, a la vista
    }
    function pintarTodo() {
        log.querySelectorAll('.obs-chat__msg:not(.obs-chat__msg--bienvenida)').forEach((n) => n.remove());
        historial.forEach((m, i) => {
            const nodo = m.rol === 'usuario' ? pintarUsuario(m) : pintarAsistente(m);
            if (m.rol !== 'usuario' && i === historial.length - 1) pintarSeguir(nodo, m);
        });
        if (sugerencias) sugerencias.hidden = historial.length > 0;
        bajar();
    }

    // ------------------------------------------------------------------ abrir / cerrar
    // Si quien abre el chat inició sesión y tiene saludo, se le saluda por ese nombre.
    let saludado = false;
    async function saludar() {
        if (saludado) return;
        saludado = true;
        try {
            const r = await fetch((cfg.api || 'api/asistente.php').replace('asistente.php', 'asistente-saludo.php'), { credentials: 'same-origin' });
            const { saludo } = await r.json();
            const p = log.querySelector('.obs-chat__msg--bienvenida p');
            if (saludo && p) p.textContent = p.textContent.replace('¡Hola!', () => '¡Hola, ' + saludo + '!');
        } catch (e) { /* queda el saludo general */ }
    }

    function abrir() {
        saludar();
        panel.hidden = false;
        raiz.classList.add('obs-chat--abierto');
        fab.setAttribute('aria-expanded', 'true');
        if (cta) cta.hidden = true;
        bajar();
        setTimeout(() => entrada.focus(), 30);
    }
    function cerrar() {
        panel.hidden = true;
        raiz.classList.remove('obs-chat--abierto');
        fab.setAttribute('aria-expanded', 'false');
        fab.focus();
    }
    fab.addEventListener('click', () => (panel.hidden ? abrir() : cerrar()));
    $('obsChatCerrar').addEventListener('click', cerrar);
    $('obsChatLimpiar').addEventListener('click', () => {
        historial = [];
        guardar();
        pintarTodo();
        entrada.focus();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.hidden && (panel.contains(document.activeElement) || document.activeElement === document.body)) {
            cerrar();
        }
    });
    if (cta) {
        try { if (sessionStorage.getItem(CLAVE_CTA) === '1') cta.hidden = true; } catch (e) { /* nada */ }
        $('obsChatCtaAbrir').addEventListener('click', abrir);
        $('obsChatCtaCerrar').addEventListener('click', () => {
            cta.hidden = true;
            try { sessionStorage.setItem(CLAVE_CTA, '1'); } catch (e) { /* nada */ }
        });
    }

    // ------------------------------------------------------------------ enviar
    function historialParaApi() {
        return historial.filter((m) => !m.error).slice(-4).map((m) => ({
            rol: m.rol,
            texto: (m.grafica ? '[Sobre la gráfica «' + m.grafica + '»] ' : '') + String(m.texto).slice(0, 1500),
        }));
    }
    async function preguntar(texto, grafica) {
        texto = String(texto || '').trim();
        if ((!texto && !grafica) || ocupado) return;
        if (!texto) texto = '¿Qué dice esta gráfica?';
        abrir();
        ocupado = true;
        enviar.disabled = true;
        const previo = historialParaApi();
        const ultimo = historial.filter((x) => x.rol === 'asistente' && x.tema).pop();
        log.querySelectorAll('.obs-chat__seguir').forEach((n) => n.remove());
        const mUsuario = { rol: 'usuario', texto: texto.slice(0, 600), grafica: grafica ? grafica.titulo || 'sin título' : null };
        historial.push(mUsuario);
        pintarUsuario(mUsuario);
        if (sugerencias) sugerencias.hidden = true;
        const espera = document.createElement('div');
        espera.className = 'obs-chat__msg obs-chat__msg--asis';
        espera.setAttribute('role', 'status');
        espera.innerHTML = '<span class="obs-chat__pensando">Buscando en los observatorios <span class="obs-chat__puntos" aria-hidden="true"><i></i><i></i><i></i></span></span>';
        log.appendChild(espera);
        log.setAttribute('aria-busy', 'true');
        bajar();

        const ctrl = typeof AbortController !== 'undefined' ? new AbortController() : null;
        const reloj = ctrl ? setTimeout(() => ctrl.abort(), 60000) : null;
        let m;
        try {
            const r = await fetch(cfg.api || 'api/asistente.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ pregunta: texto, historial: previo, tema: ultimo ? ultimo.tema : undefined, observatorio: cfg.obs || '', grafica: grafica || undefined }),
                signal: ctrl ? ctrl.signal : undefined,
                credentials: 'same-origin',
            });
            let j = null;
            try { j = await r.json(); } catch (e) { j = null; }
            if (j && j.respuesta) {
                m = { rol: 'asistente', texto: j.respuesta, fuentes: j.fuentes || [], modo: j.modo, seguir: j.seguir || [], tema: j.tema || null, error: !r.ok };
            } else {
                m = { rol: 'asistente', texto: 'No pude responder en este momento. Intente de nuevo en unos minutos.', error: true };
            }
        } catch (e) {
            m = { rol: 'asistente', texto: 'No hubo respuesta del servidor. Revise su conexión e intente de nuevo.', error: true };
        } finally {
            if (reloj) clearTimeout(reloj);
        }
        espera.remove();
        log.removeAttribute('aria-busy');
        historial.push(m);
        guardar();
        const nodo = pintarAsistente(m);
        pintarSeguir(nodo, m);
        // Mostrar el comienzo de la respuesta (no el final de la lista de fuentes).
        log.scrollTop = Math.max(0, nodo.offsetTop - 8); // .obs-chat__log es position: relative
        ocupado = false;
        enviar.disabled = false;
        entrada.focus();
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const t = entrada.value;
        entrada.value = '';
        ajustarAlto();
        preguntar(t);
    });
    entrada.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
            e.preventDefault();
            form.requestSubmit ? form.requestSubmit() : form.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    });
    function ajustarAlto() {
        entrada.style.height = 'auto';
        entrada.style.height = Math.min(140, entrada.scrollHeight + 2) + 'px';
    }
    entrada.addEventListener('input', ajustarAlto);
    if (sugerencias) {
        sugerencias.addEventListener('click', (e) => {
            const b = e.target.closest('.obs-chat__sug');
            if (b) preguntar(b.textContent);
        });
    }

    // ------------------------------------------------------------------ arranque
    try { historial = JSON.parse(sessionStorage.getItem(CLAVE_HIST) || '[]') || []; } catch (e) { historial = []; }
    if (!Array.isArray(historial)) historial = [];
    pintarTodo();

    window.ObsAsistente = {
        abrir,
        preguntar: (t) => preguntar(t, null),
        preguntarGrafica: (g, texto) => preguntar(texto || '¿Qué dice esta gráfica?', g),
    };
})();
