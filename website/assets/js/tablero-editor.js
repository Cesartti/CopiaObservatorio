/**
 * Editor visual de páginas del tablero (CMS).
 * Usa TD.Pagina (assets/js/tableros.js) en modo editable para la vista previa:
 * lo que se ve aquí es exactamente lo que verá el público.
 */
(function () {
    'use strict';

    const CFG = window.TD_EDITOR;
    const $ = (s, r) => (r || document).querySelector(s);

    // ------------------------------------------------------------ catálogo de tipos
    const TIPOS = {
        kpi: { n: 'Cifra (KPI)', i: 'fa-hashtag', ancho: 3, alto: 's' },
        columnas: { n: 'Columnas', i: 'fa-chart-column', ancho: 6 },
        barras: { n: 'Barras', i: 'fa-chart-bar', ancho: 6 },
        lineas: { n: 'Líneas', i: 'fa-chart-line', ancho: 6 },
        area: { n: 'Área', i: 'fa-chart-area', ancho: 6 },
        torta: { n: 'Torta', i: 'fa-chart-pie', ancho: 4 },
        dona: { n: 'Dona', i: 'fa-circle-notch', ancho: 4 },
        treemap: { n: 'Mosaico', i: 'fa-table-cells-large', ancho: 6 },
        mapa: { n: 'Mapa', i: 'fa-map-location-dot', ancho: 6, alto: 'l' },
        tabla: { n: 'Tabla', i: 'fa-table', ancho: 12 },
        matriz: { n: 'Matriz', i: 'fa-table-cells', ancho: 12 },
        texto: { n: 'Texto', i: 'fa-paragraph', ancho: 12, alto: 's' },
    };
    const GRAFICAS = ['columnas', 'barras', 'lineas', 'area'];
    // Qué opciones muestra el formulario para cada tipo.
    const CAMPOS = {
        kpi: ['ds', 'medida1', 'fijos', 'ignorar', 'ultimo', 'comparar', 'formato', 'unidad', 'icono'],
        columnas: ['ds', 'x', 'serie', 'dividir', 'medidas', 'fijos', 'ignorar', 'ultimo', 'orden', 'top', 'grafica', 'formato', 'unidad'],
        torta: ['ds', 'x', 'medida1', 'fijos', 'ignorar', 'ultimo', 'orden', 'top', 'formato', 'unidad'],
        treemap: ['ds', 'x', 'medida1', 'fijos', 'ignorar', 'ultimo', 'top', 'formato', 'unidad'],
        mapa: ['ds', 'x', 'medida1', 'fijos', 'ignorar', 'ultimo', 'formato', 'unidad'],
        tabla: ['ds', 'columnas', 'medidas', 'fijos', 'ignorar', 'ultimo', 'orden', 'top', 'formato'],
        matriz: ['ds', 'matriz', 'medida1', 'fijos', 'ignorar', 'ultimo', 'formato'],
        texto: ['texto'],
    };
    CAMPOS.barras = CAMPOS.lineas = CAMPOS.area = CAMPOS.columnas;
    CAMPOS.dona = CAMPOS.torta;
    const AGG = { suma: 'Suma', promedio: 'Promedio', conteo: 'Conteo de filas', distintos: 'Valores distintos', min: 'Mínimo', max: 'Máximo', razon: 'Razón (suma ÷ suma)', suma_por: 'Suma por grupo (avanzado)' };
    const ANCHOS = { 3: '¼', 4: '⅓', 6: '½', 8: '⅔', 9: '¾', 12: 'Completo' };
    const ALTOS = { s: 'Bajo', m: 'Medio', l: 'Alto', xl: 'Muy alto' };

    // ------------------------------------------------------------ estado
    const E = {
        modelo: null, def: { filtros: [], visuales: [] }, meta: {}, conjuntos: [],
        sel: null, tab: 'visuales', hist: [], fut: [], sucio: false, ultimaFoto: 0, pagina: null,
    };

    // ------------------------------------------------------------ utilidades DOM
    function el(tag, attrs, ...hijos) {
        const n = document.createElement(tag);
        if (attrs) {
            Object.entries(attrs).forEach(([k, v]) => {
                if (v === null || v === undefined || v === false) return;
                if (k === 'class') n.className = v;
                else if (k === 'text') n.textContent = v;
                else if (k === 'html') n.innerHTML = v;
                else if (k.startsWith('on')) n.addEventListener(k.slice(2), v);
                else if (k === 'value') n.value = v;
                else if (k === 'checked' || k === 'selected' || k === 'disabled' || k === 'multiple') n[k] = !!v;
                else n.setAttribute(k, v === true ? '' : v);
            });
        }
        hijos.flat(3).forEach((h) => { if (h !== null && h !== undefined && h !== false) n.appendChild(typeof h === 'string' ? document.createTextNode(h) : h); });
        return n;
    }
    const ico = (c) => el('i', { class: 'fa-solid ' + c, 'aria-hidden': 'true' });
    const clon = (x) => JSON.parse(JSON.stringify(x));
    let idSeq = 0;
    const uid = () => 'tde' + (++idSeq);

    function campo(etiqueta, control, ayuda) {
        const id = control.id || (control.id = uid());
        return el('div', { class: 'mb-2' }, el('label', { class: 'form-label', for: id, text: etiqueta }), control, ayuda ? el('div', { class: 'form-text', text: ayuda }) : null);
    }
    function entrada(valor, alCambiar, attrs) {
        // Cada tecla actualiza la vista; al salir del campo se cierra el grupo de deshacer.
        return el('input', Object.assign({ class: 'form-control form-control-sm', value: valor ?? '', oninput: (e) => alCambiar(e.target.value, false), onchange: () => { E.ultimaFoto = 0; } }, attrs || {}));
    }
    function selector(opciones, valor, alCambiar, attrs) {
        const s = el('select', Object.assign({ class: 'form-select form-select-sm', onchange: (e) => alCambiar(e.target.value) }, attrs || {}));
        opciones.forEach((o) => {
            const [v, t] = Array.isArray(o) ? o : [o, o];
            s.appendChild(el('option', { value: v, text: t, selected: String(v) === String(valor ?? '') }));
        });
        return s;
    }
    function casilla(texto, marcado, alCambiar) {
        const id = uid();
        return el('div', { class: 'form-check' }, el('input', { class: 'form-check-input', type: 'checkbox', id, checked: marcado, onchange: (e) => alCambiar(e.target.checked) }), el('label', { class: 'form-check-label small', for: id, text: texto }));
    }
    function grupo(titulo, ...hijos) {
        return el('fieldset', { class: 'tde-grupo' }, el('legend', { text: titulo }), ...hijos);
    }

    // ------------------------------------------------------------ datos
    const conjunto = (slug) => E.conjuntos.find((c) => c.slug === slug) || null;
    const columnas = (slug, tipos) => ((conjunto(slug) || {}).columnas || []).filter((c) => !tipos || tipos.includes(c.t)).map((c) => c.n);
    const colsCategoria = (slug) => columnas(slug, ['texto', 'anio', 'fecha']);
    const colsNumero = (slug) => columnas(slug, ['numero']);
    function valores(slug, col) {
        const d = E.modelo.datasets[slug];
        const c = d && d.datos && d.datos.cols[col];
        if (!c) return [];
        const vs = c.k ? c.k.slice() : Array.from(new Set(c.v.filter((x) => x !== null)));
        return vs.sort(TD.cmpNatural);
    }
    async function asegurarConjunto(slug) {
        if (!slug || E.modelo.datasets[slug]) return;
        estado('Cargando «' + ((conjunto(slug) || {}).nombre || slug) + '»…');
        const r = await fetch(CFG.api + '?accion=dataset&slug=' + encodeURIComponent(slug), { credentials: 'same-origin' });
        const d = await r.json();
        if (!r.ok) throw new Error(d.error || 'No se pudo cargar el conjunto.');
        E.modelo.datasets[slug] = d;
        estado();
    }
    function columnasFiltro() {
        const usados = Array.from(new Set(E.def.visuales.map((v) => v.ds).filter(Boolean)));
        const out = [];
        usados.forEach((s) => colsCategoria(s).forEach((c) => { if (!out.includes(c)) out.push(c); }));
        return out;
    }

    // ------------------------------------------------------------ historial y estado
    function foto(agrupar) {
        const ahora = Date.now();
        if (agrupar && ahora - E.ultimaFoto < 900) return;
        E.ultimaFoto = ahora;
        E.hist.push(JSON.stringify({ def: E.def, meta: E.meta }));
        if (E.hist.length > 60) E.hist.shift();
        E.fut = [];
        botonesHistorial();
    }
    function restaurar(json) {
        const s = JSON.parse(json);
        E.def = s.def;
        E.meta = s.meta;
        if (E.sel !== null && E.sel >= E.def.visuales.length) E.sel = null;
        marcarSucio();
        pintarTodo();
    }
    function deshacer() {
        if (!E.hist.length) return;
        E.fut.push(JSON.stringify({ def: E.def, meta: E.meta }));
        restaurar(E.hist.pop());
        botonesHistorial();
    }
    function rehacer() {
        if (!E.fut.length) return;
        E.hist.push(JSON.stringify({ def: E.def, meta: E.meta }));
        restaurar(E.fut.pop());
        botonesHistorial();
    }
    function botonesHistorial() {
        $('[data-tde="deshacer"]').disabled = !E.hist.length;
        $('[data-tde="rehacer"]').disabled = !E.fut.length;
    }
    function estado(txt, clase) {
        const s = $('[data-tde="estado"]');
        s.textContent = txt || (E.sucio ? 'Cambios sin guardar' : '');
        s.className = 'tde-estado small ' + (clase || (E.sucio ? 'is-sucio' : 'text-muted'));
    }
    function marcarSucio() {
        E.sucio = true;
        const g = $('[data-tde="guardar"]');
        if (g) g.disabled = false;
        estado();
    }

    /** Aplica un cambio: guarda foto, marca sucio y redibuja. */
    function cambiar(fn, opciones) {
        const o = Object.assign({ panel: false, agrupar: false }, opciones || {});
        foto(o.agrupar);
        fn();
        marcarSucio();
        programarVista();
        if (o.panel) pintarPanel();
    }

    // ------------------------------------------------------------ vista previa
    let tVista = 0;
    function programarVista() {
        clearTimeout(tVista);
        tVista = setTimeout(pintarVista, 220);
    }
    function pintarVista() {
        const pag = E.pagina;
        // Conjuntos usados que aún no se han descargado (visual nuevo, JSON pegado...).
        const faltan = Array.from(new Set(E.def.visuales.map((v) => v.ds).filter((s) => s && conjunto(s) && !E.modelo.datasets[s])));
        if (faltan.length) {
            Promise.all(faltan.map(asegurarConjunto)).then(pintarTodo, (e) => { estado(e.message, 'text-danger'); });
            return;
        }
        const estadoFiltros = pag.p ? pag.estadoSimple() : {};
        const m = {
            pagina: Object.assign({}, E.modelo.pagina, { filtros: clon(E.def.filtros), visuales: clon(E.def.visuales) }),
            datasets: E.modelo.datasets,
        };
        pag.seleccionado = E.sel;
        pag.mostrar(m, estadoFiltros);
        $('[data-tde="prev-titulo"]').textContent = E.meta.titulo || '';
        $('[data-tde="prev-desc"]').textContent = E.meta.descripcion || '';
        $('[data-tde="titulo"]').textContent = E.meta.titulo || '';
    }
    function pintarTodo() {
        pintarVista();
        pintarPanel();
    }

    // ------------------------------------------------------------ panel
    function pintarPanel() {
        document.querySelectorAll('[data-tde-tab]').forEach((b) => b.classList.toggle('active', b.dataset.tdeTab === E.tab));
        const p = $('[data-tde="panel"]');
        const scroll = p.scrollTop;
        p.innerHTML = '';
        if (E.tab === 'filtros') p.appendChild(panelFiltros());
        else if (E.tab === 'pagina') p.appendChild(panelPagina());
        else if (E.sel !== null && E.def.visuales[E.sel]) p.appendChild(panelVisual(E.sel));
        else p.appendChild(panelListaVisuales());
        p.scrollTop = scroll;
    }

    function seleccionar(i) {
        E.sel = i;
        E.tab = 'visuales';
        $('[data-tde="panel"]').scrollTop = 0;
        pintarPanel();
        E.pagina.seleccionado = i;
        E.pagina.raiz.querySelectorAll('.td-tarjeta').forEach((t, k) => t.classList.toggle('is-sel', k === i));
    }
    function deseleccionar() {
        E.sel = null;
        E.pagina.seleccionado = null;
        E.pagina.raiz.querySelectorAll('.td-tarjeta.is-sel').forEach((t) => t.classList.remove('is-sel'));
        pintarPanel();
    }

    // --- galería para agregar
    function galeria(alElegir, actual) {
        return el('div', { class: 'tde-tipos' }, Object.entries(TIPOS).map(([k, t]) => el('button', {
            type: 'button', class: 'tde-tipo' + (actual === k ? ' is-on' : ''), onclick: () => alElegir(k), title: t.n,
        }, ico(t.i), t.n)));
    }

    function nuevoVisual(tipo) {
        const previo = E.def.visuales.slice().reverse().find((v) => v.ds);
        const ds = previo ? previo.ds : (E.conjuntos[0] || {}).slug;
        const t = TIPOS[tipo];
        const v = { id: 'v' + Date.now().toString(36), tipo, titulo: t.n === 'Texto' ? '' : 'Nuevo visual', ancho: t.ancho, alto: t.alto || 'm' };
        if (tipo === 'texto') {
            v.texto = 'Escriba aquí un texto explicativo.';
        } else if (ds) {
            v.ds = ds;
            prepararDefecto(v);
        }
        return v;
    }
    function prepararDefecto(v) {
        const cats = colsCategoria(v.ds);
        const nums = colsNumero(v.ds);
        const anio = cats.find((c) => /^(a[ñn]o|vigencia|periodo)$/i.test(c));
        if (v.tipo !== 'kpi' && v.tipo !== 'texto' && v.tipo !== 'tabla' && v.tipo !== 'matriz' && !v.x) {
            v.x = v.tipo === 'lineas' || v.tipo === 'area' ? (anio || cats[0]) : (cats.find((c) => c !== anio) || cats[0]);
            if (v.tipo === 'mapa') v.x = cats.find((c) => /municipio|c[oó]digo dane|divipola/i.test(c)) || v.x;
        }
        if (v.tipo === 'tabla' && !v.columnas) v.columnas = cats.slice(0, 2);
        if (v.tipo === 'matriz') {
            v.filas = v.filas || cats.find((c) => c !== anio) || cats[0];
            v.columnas_pivot = v.columnas_pivot || anio || cats[1];
        }
        if (v.tipo !== 'texto' && (!v.medidas || !v.medidas.length)) v.medidas = nums.length ? [{ col: nums[0], agg: 'suma' }] : [{ agg: 'conteo' }];
        if (v.tipo === 'kpi' && anio && !v.ultimo) v.ultimo = anio;
    }

    function agregar(tipo) {
        cambiar(() => {
            const pos = E.sel !== null ? E.sel + 1 : E.def.visuales.length;
            E.def.visuales.splice(pos, 0, nuevoVisual(tipo));
            E.sel = pos;
        }, { panel: true });
        setTimeout(() => {
            const t = E.pagina.raiz.querySelectorAll('.td-tarjeta')[E.sel];
            if (t) t.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 400);
    }
    function mover(i, d) {
        const j = i + d;
        if (j < 0 || j >= E.def.visuales.length) return;
        cambiar(() => {
            const vs = E.def.visuales;
            [vs[i], vs[j]] = [vs[j], vs[i]];
            if (E.sel === i) E.sel = j;
        }, { panel: true });
    }
    function duplicar(i) {
        cambiar(() => {
            const c = clon(E.def.visuales[i]);
            c.id = 'v' + Date.now().toString(36);
            c.titulo = (c.titulo || '') + (c.titulo ? ' (copia)' : '');
            E.def.visuales.splice(i + 1, 0, c);
            E.sel = i + 1;
        }, { panel: true });
    }
    function eliminar(i) {
        const v = E.def.visuales[i];
        if (!confirm('¿Quitar «' + (v.titulo || TIPOS[v.tipo].n) + '» de la página?')) return;
        cambiar(() => { E.def.visuales.splice(i, 1); E.sel = null; }, { panel: true });
    }

    function panelListaVisuales() {
        const caja = el('div');
        caja.appendChild(el('div', { class: 'tde-grupo__t', text: 'Agregar un visual' }));
        caja.appendChild(galeria(agregar));
        caja.appendChild(el('div', { class: 'form-text mb-3', text: 'Se agrega al final. Haga clic en cualquier visual de la vista previa para configurarlo.' }));
        caja.appendChild(el('div', { class: 'tde-grupo__t', text: 'Visuales de la página (' + E.def.visuales.length + ')' }));
        if (!E.def.visuales.length) {
            caja.appendChild(el('div', { class: 'tde-vacio' }, ico('fa-chart-simple'), el('p', { class: 'mb-0', text: 'Aún no hay visuales. Elija un tipo arriba.' })));
            return caja;
        }
        const ul = el('ul', { class: 'tde-lista' });
        E.def.visuales.forEach((v, i) => {
            const t = TIPOS[v.tipo] || { n: v.tipo, i: 'fa-square' };
            ul.appendChild(el('li', null,
                el('span', { class: 'tde-ico', title: t.n }, ico(t.i)),
                el('div', { class: 'tde-lista__t', role: 'button', tabindex: '0', onclick: () => seleccionar(i), onkeydown: (e) => { if (e.key === 'Enter') seleccionar(i); } },
                    el('b', { text: v.titulo || (v.tipo === 'texto' ? (v.texto || '').slice(0, 40) : t.n) }),
                    el('small', { text: t.n + (v.ds ? ' · ' + ((conjunto(v.ds) || {}).nombre || v.ds) : '') + ' · ' + (ANCHOS[v.ancho] || v.ancho + '/12') })),
                el('button', { class: 'btn btn-xs btn-light', title: 'Subir', disabled: i === 0, onclick: () => mover(i, -1) }, ico('fa-arrow-up')),
                el('button', { class: 'btn btn-xs btn-light', title: 'Bajar', disabled: i === E.def.visuales.length - 1, onclick: () => mover(i, 1) }, ico('fa-arrow-down')),
                el('button', { class: 'btn btn-xs btn-light', title: 'Duplicar', onclick: () => duplicar(i) }, ico('fa-copy')),
                el('button', { class: 'btn btn-xs btn-light text-danger', title: 'Quitar', onclick: () => eliminar(i) }, ico('fa-trash'))));
        });
        caja.appendChild(ul);
        return caja;
    }

    // --- formulario de un visual
    function panelVisual(i) {
        const v = E.def.visuales[i];
        const campos = CAMPOS[v.tipo] || [];
        const set = (k, val, opciones) => cambiar(() => {
            if (val === '' || val === null || val === undefined || (Array.isArray(val) && !val.length)) delete v[k];
            else v[k] = val;
        }, opciones);
        const caja = el('div');

        caja.appendChild(el('div', { class: 'd-flex align-items-center gap-1 mb-2' },
            el('button', { class: 'btn btn-sm btn-light', onclick: deseleccionar, title: 'Volver a la lista' }, ico('fa-arrow-left'), ' Todos'),
            el('span', { class: 'ms-auto' }),
            el('button', { class: 'btn btn-sm btn-light', title: 'Mover antes', disabled: i === 0, onclick: () => mover(i, -1) }, ico('fa-arrow-up')),
            el('button', { class: 'btn btn-sm btn-light', title: 'Mover después', disabled: i === E.def.visuales.length - 1, onclick: () => mover(i, 1) }, ico('fa-arrow-down')),
            el('button', { class: 'btn btn-sm btn-light', title: 'Duplicar', onclick: () => duplicar(i) }, ico('fa-copy')),
            el('button', { class: 'btn btn-sm btn-light text-danger', title: 'Quitar', onclick: () => eliminar(i) }, ico('fa-trash'))));

        // Tipo
        caja.appendChild(grupo('Tipo de visual', galeria((t) => cambiar(() => {
            const antes = v.tipo;
            v.tipo = t;
            if (t === 'texto') { v.texto = v.texto || ''; } else if (!v.ds && E.conjuntos[0]) { v.ds = E.conjuntos[0].slug; }
            if (antes === 'kpi' && t !== 'kpi' && (v.ancho || 0) < 4) v.ancho = TIPOS[t].ancho;
            if (t === 'kpi') { v.ancho = 3; v.alto = 's'; }
            if (v.ds) prepararDefecto(v);
        }, { panel: true }), v.tipo)));

        // Títulos
        const tit = grupo('Textos',
            campo('Título', entrada(v.titulo, (x, fin) => set('titulo', x, { agrupar: !fin }))),
            v.tipo !== 'texto' ? campo('Subtítulo (opcional)', entrada(v.subtitulo, (x, fin) => set('subtitulo', x, { agrupar: !fin }))) : null,
            v.tipo !== 'texto' ? campo('Nota al pie (opcional)', entrada(v.nota, (x, fin) => set('nota', x, { agrupar: !fin })), 'Aclaraciones sobre el dato: metodología, cobertura, cambios de serie.') : null);
        caja.appendChild(tit);

        if (campos.includes('texto')) {
            const ta = el('textarea', { class: 'form-control form-control-sm', rows: '6', oninput: (e) => set('texto', e.target.value, { agrupar: true }) });
            ta.value = v.texto || '';
            caja.appendChild(grupo('Contenido', campo('Texto', ta, 'Texto plano. Deje una línea en blanco para separar párrafos.')));
        }

        // Datos
        if (campos.includes('ds')) {
            const gd = grupo('Datos');
            gd.appendChild(campo('Conjunto de datos', selector([['', '— Elija —']].concat(E.conjuntos.map((c) => [c.slug, c.nombre + ' (' + c.n_filas.toLocaleString('es-CO') + ' filas)'])), v.ds, async (s) => {
                try { await asegurarConjunto(s); } catch (e) { alert(e.message); return; }
                cambiar(() => {
                    v.ds = s;
                    ['x', 'serie', 'dividir', 'unidad_col', 'ultimo', 'comparar', 'fijos', 'ignorar', 'columnas', 'filas', 'columnas_pivot', 'orden_col', 'resaltar'].forEach((k) => delete v[k]);
                    delete v.medidas;
                    prepararDefecto(v);
                }, { panel: true });
            })));
            const cats = [['', '— Ninguna —']].concat(colsCategoria(v.ds));
            if (campos.includes('x')) {
                gd.appendChild(campo(v.tipo === 'mapa' ? 'Columna de municipio' : v.tipo === 'torta' || v.tipo === 'dona' || v.tipo === 'treemap' ? 'Categorías (porciones)' : 'Eje horizontal / categorías', selector(colsCategoria(v.ds), v.x, (x) => set('x', x, { panel: true })),
                    v.tipo === 'mapa' ? 'Nombre del municipio o código DANE de 5 dígitos.' : null));
            }
            if (campos.includes('serie')) {
                gd.appendChild(campo('Series (una línea/color por valor)', selector(cats, v.serie, (x) => set('serie', x, { panel: true })), 'Por ejemplo, Departamento o Sexo. Con muchas series, use «Máx. series».'));
                gd.appendChild(campo('Pequeños múltiplos (un mini-gráfico por valor)', selector(cats, v.dividir, (x) => set('dividir', x, { panel: true })), 'Comparte la escala entre los mini-gráficos.'));
            }
            if (campos.includes('columnas')) {
                const elegidas = v.columnas || [];
                gd.appendChild(el('div', { class: 'mb-2' }, el('div', { class: 'form-label', text: 'Columnas de la tabla (en orden)' }),
                    el('div', { class: 'tde-chk' }, colsCategoria(v.ds).map((c) => {
                        const id = uid();
                        return el('label', { for: id }, el('input', { type: 'checkbox', class: 'form-check-input', id, checked: elegidas.includes(c), onchange: (e) => set('columnas', e.target.checked ? elegidas.concat([c]) : elegidas.filter((x) => x !== c), { panel: true }) }), c);
                    })), el('div', { class: 'form-text', text: 'Con medidas, la tabla agrupa por estas columnas; sin medidas, muestra las filas tal cual.' })));
            }
            if (campos.includes('matriz')) {
                gd.appendChild(campo('Filas', selector(colsCategoria(v.ds), v.filas, (x) => set('filas', x))));
                gd.appendChild(campo('Columnas', selector(colsCategoria(v.ds), v.columnas_pivot, (x) => set('columnas_pivot', x))));
            }
            caja.appendChild(gd);

            caja.appendChild(grupoMedidas(v, campos.includes('medida1'), set));
            caja.appendChild(grupoFiltrosVisual(v, campos, set));
            if (campos.includes('comparar') || campos.includes('orden') || campos.includes('grafica')) caja.appendChild(grupoPresentacion(v, campos, set));
            caja.appendChild(grupoFormato(v, campos, set));
        }

        // Tamaño
        caja.appendChild(grupo('Tamaño en la página',
            el('div', { class: 'row g-2' },
                el('div', { class: 'col-7' }, campo('Ancho', selector(Object.entries(ANCHOS).concat(ANCHOS[v.ancho] ? [] : [[v.ancho, v.ancho + '/12']]), v.ancho, (x) => set('ancho', parseInt(x, 10))))),
                el('div', { class: 'col-5' }, campo('Alto', selector(Object.entries(ALTOS), v.alto || 'm', (x) => set('alto', x))))),
            el('div', { class: 'form-text', text: 'En celulares todos los visuales ocupan el ancho completo.' })));

        return caja;
    }

    function grupoMedidas(v, unaSola, set) {
        const g = grupo(unaSola ? 'Valor' : 'Valores (medidas)');
        const meds = v.medidas || [];
        const nums = colsNumero(v.ds);
        const cats = colsCategoria(v.ds);
        const actualizar = (fn, panel) => cambiar(() => { v.medidas = v.medidas || []; fn(v.medidas); }, { panel: !!panel, agrupar: !panel });
        (unaSola ? meds.slice(0, 1) : meds).forEach((m, k) => {
            const fila = el('div', { class: 'tde-fila tde-fila--medida mb-1' },
                selector([['', m.agg === 'conteo' ? '(filas)' : '— Columna —']].concat(nums), m.col, (x) => actualizar((ms) => { if (x) ms[k].col = x; else delete ms[k].col; }, true), { 'aria-label': 'Columna de la medida ' + (k + 1) }),
                selector(Object.entries(AGG), m.agg || 'suma', (x) => actualizar((ms) => { ms[k].agg = x; }, true), { 'aria-label': 'Cálculo' }),
                unaSola ? el('span') : el('button', { class: 'btn btn-light tde-btn-x', title: 'Quitar medida', onclick: () => actualizar((ms) => ms.splice(k, 1), true) }, ico('fa-xmark')));
            g.appendChild(fila);
            const extra = el('div', { class: 'ps-2 mb-2 border-start' });
            if (!unaSola || meds.length) {
                extra.appendChild(entrada(m.nombre, (x, fin) => actualizar((ms) => { if (x) ms[k].nombre = x; else delete ms[k].nombre; }, false), { placeholder: 'Nombre visible (opcional)', 'aria-label': 'Nombre de la medida', class: 'form-control form-control-sm mb-1' }));
            }
            if (m.agg === 'razon') {
                extra.appendChild(campo('Dividir por (suma de)', selector([['', '—']].concat(nums), m.div, (x) => actualizar((ms) => { ms[k].div = x; }, true))));
                extra.appendChild(campo('Multiplicar por', entrada(m.factor ?? '', (x) => actualizar((ms) => { const f = parseFloat(String(x).replace(',', '.')); if (f && f !== 1) ms[k].factor = f; else delete ms[k].factor; }, false), { type: 'number', step: 'any', placeholder: '1 (100 para porcentaje)' })));
            }
            if (m.agg === 'suma_por') {
                const por = m.por || [];
                extra.appendChild(el('div', { class: 'form-label', text: 'Sumar primero por' }));
                extra.appendChild(el('div', { class: 'tde-chk mb-1' }, cats.map((c) => {
                    const id = uid();
                    return el('label', { for: id }, el('input', { type: 'checkbox', class: 'form-check-input', id, checked: por.includes(c), onchange: (e) => actualizar((ms) => { ms[k].por = e.target.checked ? por.concat([c]) : por.filter((x) => x !== c); }, true) }), c);
                })));
                extra.appendChild(casilla('Luego promediar los grupos (si no, se suman)', !!m.promediar, (c) => actualizar((ms) => { if (c) ms[k].promediar = true; else delete ms[k].promediar; }, true)));
            }
            if (extra.childNodes.length) g.appendChild(extra);
        });
        if (!unaSola || !meds.length) {
            g.appendChild(el('button', { class: 'btn btn-sm btn-outline-secondary', onclick: () => actualizar((ms) => ms.push(nums.length ? { col: nums[0], agg: 'suma' } : { agg: 'conteo' }), true) }, ico('fa-plus'), ' Agregar medida'));
        }
        if (!unaSola && meds.length > 1) g.appendChild(el('div', { class: 'form-text', text: 'Con varias medidas, cada una es una serie (no combine con «Series»).' }));
        return g;
    }

    function grupoFiltrosVisual(v, campos, set) {
        const g = grupo('Qué datos usa este visual');
        const cats = colsCategoria(v.ds);
        // Filtros fijos
        (v.fijos || []).forEach((f, k) => {
            const vals = valores(v.ds, f.col);
            const modo = f.excluir ? 'excluir' : 'val';
            const elegidos = (f[modo] || []).map(String);
            const sel = el('select', { class: 'form-select form-select-sm', multiple: true, size: String(Math.min(6, Math.max(3, vals.length))), 'aria-label': 'Valores de ' + f.col, onchange: (e) => cambiar(() => { f[modo] = Array.from(e.target.selectedOptions).map((o) => o.value); }) });
            vals.forEach((x) => sel.appendChild(el('option', { value: String(x), text: String(x), selected: elegidos.includes(String(x)) })));
            g.appendChild(el('div', { class: 'border rounded p-2 mb-2' },
                el('div', { class: 'd-flex gap-1 mb-1' },
                    selector(cats, f.col, (x) => cambiar(() => { f.col = x; delete f.val; delete f.excluir; }, { panel: true }), { 'aria-label': 'Columna del filtro fijo' }),
                    selector([['val', 'solo'], ['excluir', 'excepto']], modo, (x) => cambiar(() => { const vs = f[modo]; delete f.val; delete f.excluir; f[x] = vs || []; }, { panel: true }), { style: 'max-width: 105px', 'aria-label': 'Modo' }),
                    el('button', { class: 'btn btn-light tde-btn-x', title: 'Quitar', onclick: () => cambiar(() => { v.fijos.splice(k, 1); if (!v.fijos.length) delete v.fijos; }, { panel: true }) }, ico('fa-xmark'))),
                sel, el('div', { class: 'form-text', text: 'Ctrl/Cmd + clic para elegir varios.' })));
        });
        g.appendChild(el('button', { class: 'btn btn-sm btn-outline-secondary mb-2', disabled: !cats.length, onclick: () => cambiar(() => { v.fijos = (v.fijos || []).concat([{ col: cats[0], val: [] }]); }, { panel: true }) }, ico('fa-plus'), ' Filtro fijo'));
        g.appendChild(el('div', { class: 'form-text mb-2', text: 'Un filtro fijo deja siempre por fuera (o solo) ciertos valores, p. ej. «Indicador = Incidencia».' }));

        // Filtros de la página que este visual ignora
        const fp = E.def.filtros.map((f) => f.col).filter((c) => columnas(v.ds).includes(c));
        if (fp.length) {
            const ign = v.ignorar || [];
            g.appendChild(el('div', { class: 'form-label', text: 'No responder a estos filtros de la página' }));
            g.appendChild(el('div', { class: 'tde-chk mb-2' }, fp.map((c) => {
                const id = uid();
                return el('label', { for: id }, el('input', { type: 'checkbox', class: 'form-check-input', id, checked: ign.includes(c), onchange: (e) => set('ignorar', e.target.checked ? ign.concat([c]) : ign.filter((x) => x !== c)) }), c);
            })));
        }
        if (campos.includes('ultimo')) {
            g.appendChild(campo('Mostrar solo el último valor de', selector([['', '— Todos los valores —']].concat(cats), v.ultimo, (x) => set('ultimo', x)), 'Útil para cifras «al último año disponible» con el año como filtro libre.'));
        }
        return g;
    }

    function grupoPresentacion(v, campos, set) {
        const g = grupo('Presentación');
        const cats = colsCategoria(v.ds);
        if (campos.includes('comparar')) {
            g.appendChild(campo('Comparar con el periodo anterior de', selector([['', '— No comparar —']].concat(cats), v.comparar, (x) => set('comparar', x, { panel: true })), 'Muestra «Sube/Baja X frente a …». Los porcentajes se comparan en puntos porcentuales.'));
            if (v.comparar) g.appendChild(campo('Es mejor que el valor', selector([['', 'Neutro (sin color)'], ['mayor', 'Suba (verde al subir)'], ['menor', 'Baje (verde al bajar)']], v.mejor, (x) => set('mejor', x))));
            g.appendChild(campo('Ícono (Font Awesome, opcional)', entrada(v.icono, (x, fin) => set('icono', x, { agrupar: !fin }), { placeholder: 'fa-users' })));
        }
        if (campos.includes('orden')) {
            const ops = [['', 'Automático'], ['x', 'Por categoría (A→Z, años en orden)'], ['desc', 'Mayor a menor'], ['asc', 'Menor a mayor']];
            g.appendChild(el('div', { class: 'row g-2' },
                el('div', { class: 'col-7' }, campo('Orden', selector(ops, v.orden, (x) => set('orden', x)))),
                el('div', { class: 'col-5' }, campo('Mostrar los primeros', entrada(v.top ?? '', (x) => set('top', parseInt(x, 10) > 0 ? parseInt(x, 10) : ''), { type: 'number', min: '1', max: '200', placeholder: 'Todos' })))));
        }
        if (campos.includes('grafica')) {
            if (v.serie) g.appendChild(campo('Máx. series (el resto va a «Otros»)', entrada(v.top_series ?? '', (x) => set('top_series', parseInt(x, 10) > 0 ? parseInt(x, 10) : ''), { type: 'number', min: '1', max: '30', placeholder: 'Todas' }), 'Más de 8 colores no se distinguen bien.'));
            if (v.tipo !== 'lineas') g.appendChild(casilla(v.tipo === 'area' ? 'Apilar áreas' : 'Apilar series', !!v.apilar, (c) => set('apilar', c || '')));
            g.appendChild(campo('Etiquetas de valor', selector([['', 'Automático'], ['si', 'Mostrar'], ['no', 'Ocultar']], v.etiquetas === true ? 'si' : v.etiquetas === false ? 'no' : '', (x) => cambiar(() => { if (x === 'si') v.etiquetas = true; else if (x === 'no') v.etiquetas = false; else delete v.etiquetas; }))));
            g.appendChild(casilla('Valores negativos en rojo', !!v.signo, (c) => set('signo', c || '')));
            const filtrosX = E.def.filtros.map((f) => f.col).filter((c) => c === v.x || c === v.serie);
            g.appendChild(campo('Resaltar un valor', entrada(v.resaltar, (x, fin) => set('resaltar', x, { agrupar: !fin }), { list: 'tde-dl-res', placeholder: 'p. ej. Boyacá' })));
            const dl = el('datalist', { id: 'tde-dl-res' });
            valores(v.ds, v.serie || v.x).slice(0, 300).forEach((x) => dl.appendChild(el('option', { value: String(x) })));
            g.appendChild(dl);
            if (filtrosX.length) g.appendChild(campo('…o resaltar lo elegido en el filtro', selector([['', '—']].concat(filtrosX), v.resaltar_filtro, (x) => set('resaltar_filtro', x))));
        }
        return g;
    }

    function grupoFormato(v, campos, set) {
        const f = v.formato || {};
        const setF = (k, x, agrupar) => cambiar(() => {
            const n = Object.assign({}, v.formato || {});
            if (x === '' || x === null || x === false) delete n[k]; else n[k] = x;
            if (Object.keys(n).length) v.formato = n; else delete v.formato;
        }, { agrupar });
        const g = grupo('Formato de los números',
            el('div', { class: 'row g-2' },
                el('div', { class: 'col-4' }, campo('Decimales', selector([['', 'Auto'], [0, '0'], [1, '1'], [2, '2'], [3, '3']], f.dec ?? '', (x) => setF('dec', x === '' ? '' : parseInt(x, 10))))),
                el('div', { class: 'col-4' }, campo('Antes', entrada(f.pre, (x, fin) => setF('pre', x, !fin), { placeholder: '$' }))),
                el('div', { class: 'col-4' }, campo('Después', entrada(f.suf, (x, fin) => setF('suf', x, !fin), { placeholder: ' %' })))),
            casilla('Abreviar cifras grandes (mil, M, mil M)', !!f.compacto, (c) => setF('compacto', c)));
        if (campos.includes('unidad')) {
            g.appendChild(campo('Columna con la unidad de medida', selector([['', '— Ninguna —']].concat(colsCategoria(v.ds)), v.unidad_col, (x) => set('unidad_col', x)), 'Si el conjunto mezcla unidades (toneladas, cabezas...), se muestra la unidad y se avisa al mezclar.'));
        }
        return g;
    }

    // --- filtros de la página
    function panelFiltros() {
        const caja = el('div');
        const cols = columnasFiltro();
        caja.appendChild(el('p', { class: 'small text-muted', text: 'Los filtros aparecen arriba de la página y afectan a todos los visuales cuyo conjunto tenga esa columna. Funcionan en cascada: las opciones de cada filtro dependen de los anteriores.' }));
        E.def.filtros.forEach((f, k) => {
            const set = (key, x, o) => cambiar(() => { if (x === '' || x === null || x === undefined) delete f[key]; else f[key] = x; }, o);
            const dsCon = Array.from(new Set(E.def.visuales.map((v) => v.ds).filter((s) => s && columnas(s).includes(f.col))));
            const vals = dsCon.length ? Array.from(new Set(dsCon.flatMap((s) => valores(s, f.col)))).sort(TD.cmpNatural) : [];
            const defOps = [['todos', 'Todos'], ['ultimo', 'El último (p. ej. el año más reciente)'], ['primero', 'El primero']].concat(vals.slice(0, 400).map((x) => [String(x), String(x)]));
            const defActual = Array.isArray(f.defecto) ? String(f.defecto[0]) : (f.defecto ?? 'todos');
            caja.appendChild(el('fieldset', { class: 'tde-grupo' },
                el('legend', null, 'Filtro ' + (k + 1)),
                el('div', { class: 'd-flex gap-1 mb-2' },
                    selector(cols.includes(f.col) ? cols : [f.col].concat(cols), f.col, (x) => cambiar(() => { f.col = x; delete f.defecto; delete f.etiqueta; }, { panel: true }), { 'aria-label': 'Columna' }),
                    el('button', { class: 'btn btn-light tde-btn-x', title: 'Subir', disabled: k === 0, onclick: () => cambiar(() => { const a = E.def.filtros; [a[k - 1], a[k]] = [a[k], a[k - 1]]; }, { panel: true }) }, ico('fa-arrow-up')),
                    el('button', { class: 'btn btn-light tde-btn-x text-danger', title: 'Quitar', onclick: () => cambiar(() => E.def.filtros.splice(k, 1), { panel: true }) }, ico('fa-xmark'))),
                campo('Etiqueta', entrada(f.etiqueta, (x, fin) => set('etiqueta', x, { agrupar: !fin }), { placeholder: f.col })),
                el('div', { class: 'row g-2' },
                    el('div', { class: 'col-6' }, campo('Aspecto', selector([['', 'Lista desplegable'], ['botones', 'Botones']], f.tipo === 'botones' ? 'botones' : '', (x) => set('tipo', x)))),
                    el('div', { class: 'col-6' }, campo('Selección', selector([['', 'Varios valores'], ['uno', 'Un solo valor']], f.multiple === false ? 'uno' : '', (x) => cambiar(() => { if (x === 'uno') f.multiple = false; else delete f.multiple; }, { panel: true }))))),
                campo('Valor inicial', selector(defOps, defActual, (x) => set('defecto', x === 'todos' && f.multiple !== false ? '' : x)),
                    f.multiple === false ? 'Con «un solo valor» siempre hay algo elegido.' : (f.tipo === 'botones' && vals.length > 8 ? 'Tiene más de 8 opciones: se mostrará como lista.' : null)),
                !dsCon.length ? el('div', { class: 'text-warning small', text: 'Ningún visual usa un conjunto con esta columna.' }) : el('div', { class: 'form-text', text: 'Afecta a: ' + dsCon.map((s) => (conjunto(s) || {}).nombre || s).join(', ') })));
        });
        caja.appendChild(el('button', {
            class: 'btn btn-sm btn-outline-primary', disabled: !cols.length,
            onclick: () => cambiar(() => { const libre = cols.find((c) => !E.def.filtros.some((f) => f.col === c)) || cols[0]; E.def.filtros.push({ col: libre }); }, { panel: true }),
        }, ico('fa-plus'), ' Agregar filtro'));
        if (!cols.length) caja.appendChild(el('div', { class: 'form-text', text: 'Agregue primero un visual con datos.' }));
        return caja;
    }

    // --- datos de la página
    function panelPagina() {
        const set = (k, x, fin) => cambiar(() => { E.meta[k] = x; }, { agrupar: !fin });
        const ta = (k, filas) => {
            const t = el('textarea', { class: 'form-control form-control-sm', rows: String(filas), oninput: (e) => set(k, e.target.value, false), onchange: (e) => set(k, e.target.value, true) });
            t.value = E.meta[k] || '';
            return t;
        };
        return el('div', null,
            campo('Título', entrada(E.meta.titulo, (x, fin) => set('titulo', x, fin), { maxlength: '160' })),
            campo('Descripción', ta('descripcion', 3), 'Una o dos frases: qué responde esta página.'),
            campo('Nota de fuente', ta('nota_fuente', 3), 'Se muestra con el ícono de información. Ej.: «DANE · GEIH. Los porcentajes se comparan en puntos porcentuales».'),
            el('p', { class: 'small text-muted mt-3' }, 'La dirección, la categoría y si la página está publicada se cambian en la lista de ', el('a', { href: 'tableros-datos.php?obs=' + encodeURIComponent(CFG.obs), text: 'Tableros de datos' }), '.'));
    }

    // ------------------------------------------------------------ guardar
    async function guardar() {
        if (!CFG.puede) return;
        const b = $('[data-tde="guardar"]');
        b.disabled = true;
        estado('Guardando…', 'text-muted');
        try {
            const r = await fetch(CFG.api + '?accion=guardar', {
                method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ csrf: CFG.csrf, pagina: CFG.pagina, definicion: E.def, meta: E.meta }),
            });
            const d = await r.json();
            if (!r.ok) throw new Error(d.error || 'No se pudo guardar.');
            E.def = d.definicion;
            E.sucio = false;
            estado('Guardado a las ' + d.guardado, 'text-success');
            if (d.avisos && d.avisos.length) mostrarAvisos(d.avisos);
            pintarTodo();
        } catch (e) {
            b.disabled = false;
            estado('Error al guardar', 'text-danger');
            alert(e.message);
        }
    }
    function mostrarAvisos(avisos) {
        const p = $('[data-tde="panel"]');
        const a = el('div', { class: 'alert alert-warning tde-avisos py-2' }, el('b', { text: 'Revise:' }), el('ul', { class: 'mb-0 ps-3' }, avisos.map((x) => el('li', { text: x }))));
        p.prepend(a);
    }

    // ------------------------------------------------------------ JSON avanzado
    function abrirJson() {
        $('[data-tde="json-texto"]').value = JSON.stringify(E.def, null, 2);
        $('[data-tde="json-error"]').textContent = '';
        bootstrap.Modal.getOrCreateInstance('#tde-json').show();
    }
    async function aplicarJson() {
        let d;
        try {
            d = JSON.parse($('[data-tde="json-texto"]').value);
            if (!d || !Array.isArray(d.visuales)) throw new Error('Debe tener la forma {"filtros": [...], "visuales": [...]}.');
            for (const v of d.visuales) if (v.ds && conjunto(v.ds)) await asegurarConjunto(v.ds);
        } catch (e) {
            $('[data-tde="json-error"]').textContent = e.message;
            return;
        }
        cambiar(() => { E.def = { filtros: Array.isArray(d.filtros) ? d.filtros : [], visuales: d.visuales }; E.sel = null; }, { panel: true });
        bootstrap.Modal.getOrCreateInstance('#tde-json').hide();
    }

    // ------------------------------------------------------------ arranque
    async function iniciar() {
        try {
            const [rm, rc] = await Promise.all([
                fetch(CFG.api + '?accion=modelo&pagina=' + CFG.pagina, { credentials: 'same-origin' }),
                fetch(CFG.api + '?accion=conjuntos&obs=' + encodeURIComponent(CFG.obs), { credentials: 'same-origin' }),
            ]);
            const m = await rm.json();
            const c = await rc.json();
            if (!rm.ok) throw new Error(m.error || 'No se pudo cargar la página.');
            if (!rc.ok) throw new Error(c.error || 'No se pudo cargar la lista de conjuntos.');
            E.modelo = m;
            E.conjuntos = c.conjuntos;
            E.def = { filtros: clon(m.pagina.filtros || []), visuales: clon(m.pagina.visuales || []) };
            E.def.visuales.forEach((v, i) => { v.id = v.id || 'v' + (i + 1); });
            E.meta = { titulo: m.pagina.titulo || '', descripcion: m.pagina.descripcion || '', nota_fuente: m.pagina.nota_fuente || '' };
        } catch (e) {
            $('[data-tde="vista"]').innerHTML = '';
            $('[data-tde="vista"]').appendChild(el('div', { class: 'alert alert-danger' }, e.message));
            return;
        }
        E.pagina = new TD.Pagina($('[data-tde="vista"]'), { base: CFG.base, editable: true, onSeleccion: seleccionar });
        pintarTodo();
        botonesHistorial();

        document.querySelectorAll('[data-tde-tab]').forEach((b) => b.addEventListener('click', () => { E.tab = b.dataset.tdeTab; pintarPanel(); }));
        $('[data-tde="deshacer"]').addEventListener('click', deshacer);
        $('[data-tde="rehacer"]').addEventListener('click', rehacer);
        $('[data-tde="json"]').addEventListener('click', abrirJson);
        $('[data-tde="json-aplicar"]').addEventListener('click', aplicarJson);
        const g = $('[data-tde="guardar"]');
        if (g) g.addEventListener('click', guardar);
        document.addEventListener('keydown', (e) => {
            const mod = e.ctrlKey || e.metaKey;
            if (!mod) return;
            const enCampo = /INPUT|TEXTAREA|SELECT/.test((e.target || {}).tagName || '');
            if (e.key.toLowerCase() === 's') { e.preventDefault(); if (E.sucio) guardar(); }
            else if (!enCampo && e.key.toLowerCase() === 'z' && !e.shiftKey) { e.preventDefault(); deshacer(); }
            else if (!enCampo && (e.key.toLowerCase() === 'y' || (e.key.toLowerCase() === 'z' && e.shiftKey))) { e.preventDefault(); rehacer(); }
        });
        window.addEventListener('beforeunload', (e) => { if (E.sucio) { e.preventDefault(); e.returnValue = ''; } });
        if (CFG.nueva && !E.def.visuales.length) estado('Página nueva: agregue visuales desde el panel.', 'text-muted');
    }
    iniciar();
})();
