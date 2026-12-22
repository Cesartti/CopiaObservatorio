/*
 * Tableros de datos nativos · motor de visualización.
 *
 * Recibe el modelo de una página (definición + datos por columnas, ver
 * lib/tableros.php) y dibuja filtros y visuales con ECharts. Todo el
 * filtrado y la agregación ocurren en el navegador: cambiar un filtro o
 * hacer clic en una barra actualiza la página al instante, sin volver al
 * servidor (como el modo «importación» de Power BI).
 *
 * Uso:
 *   const t = new TD.Pagina(contenedor, { onCambio, editable, onSeleccion });
 *   t.mostrar(modelo, estadoInicial);
 */
(function (global) {
    'use strict';

    // Paleta categórica validada (orden fijo, apta para daltonismo; ver dataviz/validate_palette).
    const PALETA = ['#1d6fc2', '#f47230', '#00b894', '#d8a21d', '#ee7fac', '#008a17', '#6a4ce2', '#ec4647'];
    const OTROS = '#9aa6b5';
    const SECUENCIAL = ['#e3effc', '#b6d5f8', '#84b9f3', '#519ced', '#2370cd', '#1757ac', '#0e3d7e'];
    const RESALTE = '#d8a21d';
    const TENUE = '#a9c9ee';
    const TEXTO = '#1f2a37';
    const TEXTO2 = '#5b6675';
    const REJILLA = '#e6ebf1';
    const ALTOS = { s: 250, m: 340, l: 450, xl: 680 };
    const MESES = {
        enero: 1, febrero: 2, marzo: 3, abril: 4, mayo: 5, junio: 6, julio: 7, agosto: 8, septiembre: 9, setiembre: 9, octubre: 10, noviembre: 11, diciembre: 12,
        ene: 1, feb: 2, mar: 3, abr: 4, may: 5, jun: 6, jul: 7, ago: 8, sep: 9, sept: 9, oct: 10, nov: 11, dic: 12,
    };
    const TIPOS_CLIC = { columnas: 1, barras: 1, torta: 1, dona: 1, treemap: 1, mapa: 1, lineas: 1, area: 1 };

    // ------------------------------------------------------------------ utilidades
    const sinTildes = (s) => String(s).normalize('NFD').replace(/[̀-ͯ]/g, '');
    const clave = (s) => sinTildes(s).toLowerCase().replace(/\s+/g, ' ').trim();

    function el(tag, attrs, ...hijos) {
        const e = document.createElement(tag);
        if (attrs) {
            for (const [k, v] of Object.entries(attrs)) {
                if (v === null || v === undefined || v === false) continue;
                if (k === 'class') e.className = v;
                else if (k === 'text') e.textContent = v;
                else if (k.startsWith('on') && typeof v === 'function') e.addEventListener(k.slice(2), v);
                else e.setAttribute(k, v === true ? '' : v);
            }
        }
        for (const h of hijos.flat()) {
            if (h === null || h === undefined || h === false) continue;
            e.appendChild(typeof h === 'string' || typeof h === 'number' ? document.createTextNode(String(h)) : h);
        }
        return e;
    }
    const icono = (fa) => el('i', { class: 'fa-solid ' + fa, 'aria-hidden': 'true' });

    function ordenMes(v) {
        if (typeof v !== 'string') return null;
        const m = MESES[clave(v)];
        return m || null;
    }

    /** Comparación natural: números, meses en español y texto con números («Pilar 2» < «Pilar 10»). */
    function cmpNatural(a, b) {
        if (a === b) return 0;
        if (a === null || a === undefined) return 1;
        if (b === null || b === undefined) return -1;
        if (typeof a === 'number' && typeof b === 'number') return a - b;
        const ma = ordenMes(a), mb = ordenMes(b);
        if (ma && mb) return ma - mb;
        return String(a).localeCompare(String(b), 'es', { numeric: true, sensitivity: 'base' });
    }

    const nf = {};
    // Abreviatura en español: 12,5 mil · 3,4 M · 1,2 mil M (no «k» ni «B»).
    function compactoEs(v) {
        const a = Math.abs(v);
        let div = 1, suf = '';
        if (a >= 1e9) { div = 1e9; suf = ' mil M'; }
        else if (a >= 1e6) { div = 1e6; suf = ' M'; }
        else if (a >= 1e3) { div = 1e3; suf = ' mil'; }
        const x = v / div;
        const dec = Math.abs(x) >= 100 ? 0 : 1;
        const k = 'cmp' + dec;
        nf[k] = nf[k] || new Intl.NumberFormat('es-CO', { maximumFractionDigits: dec });
        return nf[k].format(x) + suf;
    }
    function fmtNum(v, f) {
        if (v === null || v === undefined || Number.isNaN(v) || !Number.isFinite(v)) return '–';
        f = f || {};
        let dec = f.dec;
        if (dec === undefined || dec === 'auto') dec = Math.abs(v) >= 100 ? 0 : Math.abs(v) >= 10 ? 1 : 2;
        let txt;
        if (f.compacto && Math.abs(v) >= 1e4) {
            txt = compactoEs(v);
        } else {
            const k = 'd' + dec;
            nf[k] = nf[k] || new Intl.NumberFormat('es-CO', { minimumFractionDigits: dec, maximumFractionDigits: dec });
            txt = nf[k].format(v);
        }
        return (f.pre || '') + txt + (f.suf || '');
    }
    function fmtCorto(v, f) {
        if (v === null || v === undefined || !Number.isFinite(v)) return '';
        const a = Math.abs(v);
        if (a >= 1e4) return (f && f.pre ? f.pre : '') + compactoEs(v) + (f && f.suf ? f.suf : '');
        return fmtNum(v, Object.assign({}, f, { dec: a >= 100 || Number.isInteger(v) ? 0 : Math.min(f && f.dec !== undefined ? f.dec : 1, 2) }));
    }

    // Hasta 5 clases con cortes en los quintiles (sin repetir cortes).
    const CLASES_MAPA = ['#b6d5f8', '#84b9f3', '#519ced', '#1757ac', '#0e3d7e'];
    function clasesCuantiles(vals, f) {
        const xs = vals.filter((x) => Number.isFinite(x)).sort((a, b) => a - b);
        if (!xs.length) return [{ min: 0, max: 1, color: CLASES_MAPA[0], label: 'Sin datos' }];
        const min = xs[0], max = xs[xs.length - 1];
        if (min === max) return [{ min: min, max: max, color: CLASES_MAPA[2], label: fmtCorto(min, f) }];
        const cortes = [];
        for (let q = 1; q < 5; q++) {
            const c = xs[Math.floor(q * xs.length / 5)];
            if (c > min && c < max && cortes.indexOf(c) < 0) cortes.push(c);
        }
        const lim = [min].concat(cortes, [max]);
        const n = lim.length - 1;
        const colores = [];
        for (let i = 0; i < n; i++) colores.push(CLASES_MAPA[n === 1 ? 4 : Math.round(i * 4 / (n - 1))]);
        const piezas = [];
        for (let i = 0; i < n; i++) {
            const p = { gte: lim[i], color: colores[i] || CLASES_MAPA[4] };
            if (i === n - 1) p.lte = lim[i + 1]; else p.lt = lim[i + 1];
            p.label = fmtCorto(lim[i], f) + ' – ' + fmtCorto(lim[i + 1], f);
            piezas.push(p);
        }
        return piezas.reverse();
    }

    function fechaLarga(f) {
        if (!f) return '';
        const d = new Date(String(f).replace(' ', 'T'));
        if (Number.isNaN(d.getTime())) return '';
        return d.toLocaleDateString('es-CO', { day: 'numeric', month: 'long', year: 'numeric' });
    }

    function descargar(nombre, contenido, tipo) {
        const blob = contenido instanceof Blob ? contenido : new Blob([contenido], { type: tipo || 'text/csv;charset=utf-8' });
        const a = el('a', { href: URL.createObjectURL(blob), download: nombre });
        document.body.appendChild(a);
        a.click();
        setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 500);
    }
    function aCSV(filas) {
        const esc = (v) => {
            if (v === null || v === undefined) return '';
            if (typeof v === 'number') return String(v).replace('.', ',');
            const s = String(v);
            return /[";\n]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
        };
        return '﻿' + filas.map((f) => f.map(esc).join(';')).join('\r\n');
    }
    const slugArchivo = (s) => clave(s).replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'datos';

    // Protección de víctimas (mismo criterio que lib/tableros.php).
    const MINIMO_CASOS = 5;
    const COL_GEO = /^(municipio|territorio|c[oó]digo dane)/i;
    const COL_PERSONA = /^(edad|ciclo de vida|orden|grupo|sexo|relaci[oó]n|lugar|arma|modalidad|medio|discapacidad|tipo de discapacidad|etnia|pertenencia|nivel educativo|zona|se identifica|g[eé]nero|semanas|estado|escenario|causa|rango|raz[oó]n|circunstancia|presunto|mes|periodo|desagregaci|categor|f[ií]sica|visual|auditiva|intelectual|psicosocial|sordoceguera|m[uú]ltiple)/i;
    const AVISO_RESERVA = 'Reservado: hay menos de ' + MINIMO_CASOS + ' casos. No se muestran características para que ninguna persona pueda ser identificada.';

    // ------------------------------------------------------------------ conjuntos de datos
    function crearConjunto(slug, d) {
        const datos = d.datos || { n: 0, cols: {} };
        const cols = datos.cols || {};
        return {
            slug,
            nombre: d.nombre,
            fuente: d.fuente,
            actualizado: d.actualizado,
            sensible: !!d.sensible,
            n: datos.n || 0,
            cols,
            tiene(c) { return Object.prototype.hasOwnProperty.call(cols, c); },
            valor(c, i) {
                const col = cols[c];
                if (!col) return null;
                const v = col.v[i];
                if (col.k) return v === null || v === undefined || v < 0 ? null : col.k[v];
                return v === undefined ? null : v;
            },
            /** Dominio completo de una columna (para colores estables). */
            dominio(c) {
                const col = cols[c];
                if (!col) return [];
                if (col.k) return col.k.slice().sort(cmpNatural);
                return Array.from(new Set(col.v.filter((x) => x !== null))).sort(cmpNatural);
            },
        };
    }

    /** Predicado rápido para «columna ∈ conjunto de valores». */
    function predicado(ds, col, valores, negar) {
        const c = ds.cols[col];
        if (!c) return null;
        const set = new Set(Array.from(valores, String));
        if (c.k) {
            const ok = new Uint8Array(c.k.length);
            c.k.forEach((k, j) => { ok[j] = set.has(String(k)) ? 1 : 0; });
            const v = c.v;
            return negar ? (i) => !(v[i] >= 0 && ok[v[i]]) : (i) => v[i] >= 0 && ok[v[i]] === 1;
        }
        const v = c.v;
        return negar ? (i) => !set.has(String(v[i])) : (i) => v[i] !== null && set.has(String(v[i]));
    }

    // ------------------------------------------------------------------ agregación
    function nuevoAcc(m) {
        switch (m.agg) {
            case 'distintos': return { set: new Set() };
            case 'min': return { x: Infinity, n: 0 };
            case 'max': return { x: -Infinity, n: 0 };
            case 'razon': return { a: 0, b: 0, n: 0 };
            case 'suma_por': return { mapa: new Map(), n: 0 };
            default: return { s: 0, n: 0 };
        }
    }
    function acumular(acc, m, ds, i) {
        const v = m.col ? ds.valor(m.col, i) : 1;
        switch (m.agg) {
            case 'conteo':
                if (v !== null) acc.n++;
                return;
            case 'distintos':
                if (v !== null) acc.set.add(v);
                return;
            case 'min':
                if (typeof v === 'number') { acc.x = Math.min(acc.x, v); acc.n++; }
                return;
            case 'max':
                if (typeof v === 'number') { acc.x = Math.max(acc.x, v); acc.n++; }
                return;
            case 'razon': {
                const b = ds.valor(m.div, i);
                if (typeof v === 'number' && typeof b === 'number') { acc.a += v; acc.b += b; acc.n++; }
                return;
            }
            case 'suma_por': {
                if (typeof v !== 'number') return;
                const k = (m.por || []).map((c) => ds.valor(c, i)).join('\u0001');
                acc.mapa.set(k, (acc.mapa.get(k) || 0) + v);
                acc.n++;
                return;
            }
            default:
                if (typeof v === 'number') { acc.s += v; acc.n++; }
        }
    }
    function resultado(acc, m) {
        let r;
        switch (m.agg) {
            case 'conteo': r = acc.n; break;
            case 'distintos': r = acc.set.size; break;
            case 'min': case 'max': r = acc.n ? acc.x : null; break;
            case 'razon': r = acc.n && acc.b ? acc.a / acc.b : null; break;
            case 'promedio': r = acc.n ? acc.s / acc.n : null; break;
            case 'suma_por': {
                if (!acc.n) { r = null; break; }
                let s = 0;
                acc.mapa.forEach((x) => { s += x; });
                r = m.promediar ? s / acc.mapa.size : s;
                break;
            }
            default: r = acc.n ? acc.s : null;
        }
        if (r !== null && m.factor) r *= m.factor;
        return r;
    }

    /** Agrupa las filas por las columnas $claves y calcula las medidas. */
    function agregar(ds, idx, claves, medidas) {
        const grupos = new Map();
        for (let j = 0; j < idx.length; j++) {
            const i = idx[j];
            const vals = claves.map((c) => ds.valor(c, i));
            if (vals.some((v) => v === null)) continue;
            const k = vals.join('\u0001');
            let g = grupos.get(k);
            if (!g) {
                g = { vals, acc: medidas.map(nuevoAcc) };
                grupos.set(k, g);
            }
            for (let q = 0; q < medidas.length; q++) acumular(g.acc[q], medidas[q], ds, i);
        }
        const out = [];
        grupos.forEach((g) => out.push({ vals: g.vals, res: g.acc.map((a, q) => resultado(a, medidas[q])) }));
        return out;
    }
    function agregarTotal(ds, idx, medidas) {
        const acc = medidas.map(nuevoAcc);
        for (let j = 0; j < idx.length; j++) for (let q = 0; q < medidas.length; q++) acumular(acc[q], medidas[q], ds, idx[j]);
        return acc.map((a, q) => resultado(a, medidas[q]));
    }
    const nombreMedida = (m) => m.nombre || (m.agg === 'conteo' ? 'Registros' : m.agg === 'distintos' ? m.col : m.col);

    /** Orden de categorías: por valor, natural o según otra columna. */
    function ordenarCategorias(cats, totales, v, ds, idx) {
        if (v.orden_col && ds.tiene(v.orden_col)) {
            const minimo = new Map();
            for (let j = 0; j < idx.length; j++) {
                const i = idx[j];
                const x = ds.valor(v.x, i);
                const o = ds.valor(v.orden_col, i);
                if (x === null || o === null) continue;
                const prev = minimo.get(x);
                if (prev === undefined || cmpNatural(o, prev) < 0) minimo.set(x, o);
            }
            return cats.sort((a, b) => cmpNatural(minimo.get(a), minimo.get(b)) || cmpNatural(a, b));
        }
        if (v.orden === 'desc') return cats.sort((a, b) => (totales.get(b) || 0) - (totales.get(a) || 0) || cmpNatural(a, b));
        if (v.orden === 'asc') return cats.sort((a, b) => (totales.get(a) || 0) - (totales.get(b) || 0) || cmpNatural(a, b));
        return cats.sort(cmpNatural);
    }

    // ------------------------------------------------------------------ unidades
    function unidadDe(ds, idx, v) {
        if (!v.unidad_col || !ds.tiene(v.unidad_col)) return null;
        const set = new Set();
        for (let j = 0; j < idx.length && set.size < 3; j++) {
            const u = ds.valor(v.unidad_col, idx[j]);
            if (u !== null) set.add(u);
        }
        if (set.size === 1) return Array.from(set)[0];
        return set.size > 1 ? '__varias__' : null;
    }
    function formatoCon(v, unidad) {
        const f = Object.assign({}, v.formato || {});
        if (unidad && unidad !== '__varias__') {
            if (/porcentaje|%/i.test(unidad) && !f.suf) f.suf = '%';
            else if (/pesos/i.test(unidad) && !f.pre && !/miles|millones/i.test(unidad)) f.pre = '$';
        }
        return f;
    }

    // ------------------------------------------------------------------ mapa de Boyacá
    let promesaMapa = null;
    let indiceMapa = null;
    function cargarMapa(base) {
        if (promesaMapa) return promesaMapa;
        promesaMapa = new Promise((ok, mal) => {
            const listo = () => {
                const geo = global.boyacaData;
                if (!geo) return mal(new Error('sin mapa'));
                global.echarts.registerMap('boyaca', geo);
                indiceMapa = { porCodigo: new Map(), porNombre: new Map() };
                geo.features.forEach((f) => {
                    const n = f.properties.name;
                    indiceMapa.porCodigo.set(String(f.properties.id), n);
                    indiceMapa.porNombre.set(clave(n).replace(/[^a-z ]/g, ''), n);
                });
                ok(indiceMapa);
            };
            if (global.boyacaData) return listo();
            const s = el('script', { src: base + 'assets/js/boyaca_low.js' });
            s.onload = listo;
            s.onerror = () => mal(new Error('No se pudo cargar el mapa'));
            document.head.appendChild(s);
        });
        return promesaMapa;
    }
    const ALIAS_MUNICIPIOS = { 'guican de la sierra': 'guican', 'villa de san diego de ubate': 'ubate', 'sativa norte': 'sativanorte', 'sativa sur': 'sativasur', 'labranzagrande': 'labranza grande', 'chivata': 'chivata', 'tota': 'tota', 'puerto boyaca': 'puerto boyaca' };
    function nombreEnMapa(v) {
        if (!indiceMapa || v === null) return null;
        const s = String(v).trim();
        if (/^\d{5}$/.test(s)) return indiceMapa.porCodigo.get(s) || null;
        let k = clave(s).replace(/[^a-z ]/g, '').replace(/\s+/g, ' ').trim();
        k = ALIAS_MUNICIPIOS[k] || k;
        return indiceMapa.porNombre.get(k) || indiceMapa.porNombre.get(k.replace(/ de la sierra$/, '')) || null;
    }

    // ================================================================== Página
    class Pagina {
        constructor(raiz, opciones) {
            this.raiz = raiz;
            this.op = Object.assign({ base: '', editable: false }, opciones || {});
            this.graficas = [];
            this.estado = { filtros: {}, cruzado: null };
            this.seleccionado = null;
            this.vistaTabla = {};
            this._ro = typeof ResizeObserver !== 'undefined' ? new ResizeObserver((es) => es.forEach((e) => { const c = e.target.__td; if (c) c.resize(); })) : null;
        }

        /** Muestra un modelo {pagina, datasets}. $estado: filtros iniciales {col: [valores]}. */
        mostrar(modelo, estado) {
            this.modelo = modelo;
            this.p = modelo.pagina;
            this.ds = {};
            Object.entries(modelo.datasets || {}).forEach(([s, d]) => { this.ds[s] = crearConjunto(s, d); });
            this.estado = { filtros: {}, cruzado: null };
            this.vistaTabla = {};
            this._iniciarFiltros(estado || {});
            const necesitaMapa = (this.p.visuales || []).some((v) => v.tipo === 'mapa');
            const dibujar = () => this.dibujar();
            if (necesitaMapa) cargarMapa(this.op.base).then(dibujar, dibujar);
            else dibujar();
        }

        destruir() {
            this.graficas.forEach((g) => { try { g.dispose(); } catch (e) { /* nada */ } });
            this.graficas = [];
            if (this._ro) this._ro.disconnect();
        }

        // -------------------------------------------------------------- filtros
        _conjuntosCon(col) {
            return Object.values(this.ds).filter((d) => d.tiene(col));
        }

        /** Valores posibles de un filtro, dado lo elegido en los filtros anteriores (cascada). */
        _opciones(posicion) {
            const f = this.p.filtros[posicion];
            const vistos = new Set();
            const out = [];
            this._conjuntosCon(f.col).forEach((ds) => {
                const preds = [];
                for (let q = 0; q < posicion; q++) {
                    const g = this.p.filtros[q];
                    const sel = this.estado.filtros[g.col];
                    if (sel && ds.tiene(g.col)) preds.push(predicado(ds, g.col, sel));
                }
                const c = ds.cols[f.col];
                if (c.k && preds.length === 0) {
                    c.k.forEach((k) => { if (!vistos.has(k)) { vistos.add(k); out.push(k); } });
                    return;
                }
                for (let i = 0; i < ds.n; i++) {
                    if (preds.length && !preds.every((p) => p(i))) continue;
                    const v = ds.valor(f.col, i);
                    if (v !== null && !vistos.has(v)) { vistos.add(v); out.push(v); }
                }
            });
            return out.sort(cmpNatural);
        }

        _valorDefecto(f, opciones) {
            const d = f.defecto;
            if (!opciones.length) return null;
            if (d === 'ultimo') return new Set([opciones[opciones.length - 1]]);
            if (d === 'primero') return new Set([opciones[0]]);
            if (d && d !== 'todos') {
                const lista = (Array.isArray(d) ? d : [d]).map(String);
                const hay = opciones.filter((o) => lista.includes(String(o)));
                if (hay.length) return new Set(f.multiple === false ? [hay[0]] : hay);
            }
            return f.multiple === false ? new Set([opciones[0]]) : null;
        }

        _iniciarFiltros(inicial) {
            (this.p.filtros || []).forEach((f, i) => {
                const ops = this._opciones(i);
                let sel = null;
                if (inicial[f.col] !== undefined) {
                    const pedidos = (Array.isArray(inicial[f.col]) ? inicial[f.col] : [inicial[f.col]]).map(String);
                    const hay = ops.filter((o) => pedidos.includes(String(o)));
                    if (hay.length) sel = new Set(f.multiple === false ? [hay[0]] : hay);
                }
                this.estado.filtros[f.col] = sel || this._valorDefecto(f, ops);
            });
        }

        /** Tras un cambio: los filtros de selección única siempre conservan un valor válido. */
        _validarFiltros(desde) {
            (this.p.filtros || []).forEach((f, i) => {
                if (i <= desde) return;
                const ops = this._opciones(i);
                const sel = this.estado.filtros[f.col];
                if (sel) {
                    const quedan = Array.from(sel).filter((v) => ops.some((o) => String(o) === String(v)));
                    if (quedan.length) {
                        this.estado.filtros[f.col] = new Set(quedan);
                        return;
                    }
                    this.estado.filtros[f.col] = f.multiple === false ? this._valorDefecto(f, ops) : null;
                } else if (f.multiple === false) {
                    this.estado.filtros[f.col] = this._valorDefecto(f, ops);
                }
            });
        }

        cambiarFiltro(col, valores) {
            const pos = this.p.filtros.findIndex((f) => f.col === col);
            this.estado.filtros[col] = valores && valores.size ? valores : null;
            if (pos >= 0 && this.p.filtros[pos].multiple === false && !this.estado.filtros[col]) {
                this.estado.filtros[col] = this._valorDefecto(this.p.filtros[pos], this._opciones(pos));
            }
            this._validarFiltros(pos);
            this.dibujar();
            this._avisar();
        }

        restablecer() {
            this.estado.cruzado = null;
            this._iniciarFiltros({});
            this.dibujar();
            this._avisar();
        }

        /** Filtros elegidos como objeto simple (para la URL). */
        estadoSimple() {
            const out = {};
            Object.entries(this.estado.filtros).forEach(([c, s]) => { if (s) out[c] = Array.from(s); });
            return out;
        }
        _avisar() {
            if (typeof this.op.onCambio === 'function') this.op.onCambio(this.estadoSimple());
        }

        /** Columnas con una selección activa (filtros de la página y clic sobre una gráfica). */
        _seleccionadas(v) {
            const cols = (this.p.filtros || []).map((f) => f.col).filter((c) => this.estado.filtros[c] && !(v.ignorar || []).includes(c));
            const cz = this.estado.cruzado;
            if (cz && cz.origen !== v.id) cols.push(cz.col);
            return cols;
        }

        _casos(ds, i) {
            const peso = ['Casos', 'Víctimas', 'Feminicidios'].find((c) => ds.tiene(c));
            return peso ? Number(ds.valor(peso, i)) || 0 : 1;
        }

        /** El menor número de casos entre las fuentes sensibles de la página para el lugar y periodo elegidos. */
        _casosDelLugar() {
            let menor = Infinity;
            Object.values(this.ds).forEach((ds) => {
                if (!ds.sensible) return;
                const preds = [];
                const agregar = (col, vals) => { if (ds.tiene(col)) preds.push(predicado(ds, col, vals)); };
                (this.p.filtros || []).forEach((f) => { if (this.estado.filtros[f.col]) agregar(f.col, this.estado.filtros[f.col]); });
                if (this.estado.cruzado) agregar(this.estado.cruzado.col, [this.estado.cruzado.val]);
                let n = 0;
                for (let i = 0; i < ds.n; i++) if (preds.every((p) => p(i))) n += this._casos(ds, i);
                if (n > 0) menor = Math.min(menor, n);
            });
            return menor;
        }

        /**
         * Regla de pocos casos. Devuelve las filas que se pueden mostrar:
         *  - con un municipio elegido y menos de 5 casos, nada que describa a las personas;
         *  - en gráficas y mapas por municipio que además describan, se omiten los municipios con menos de 5.
         */
        _proteger(ds, v, idx) {
            if (!ds.sensible || this.op.editable) return { idx };
            const usa = [v.x, v.serie, v.dividir, ...(v.columnas || []), ...(v.medidas || []).map((m) => m.col), ...(v.fijos || []).map((f) => f.col)].filter(Boolean);
            const elegidas = this._seleccionadas(v);
            const describe = usa.some((c) => COL_PERSONA.test(c)) || elegidas.some((c) => COL_PERSONA.test(c));
            if (!describe) return { idx };
            const colGeo = usa.find((c) => COL_GEO.test(c));
            if (elegidas.some((c) => COL_GEO.test(c))) {
                const aqui = idx.reduce((n, i) => n + this._casos(ds, i), 0);
                if (this._casosDelLugar() < MINIMO_CASOS || (aqui > 0 && aqui < MINIMO_CASOS)) return { idx: [], reservado: true };
            }
            if (!colGeo) return { idx };
            const porLugar = new Map();
            idx.forEach((i) => porLugar.set(ds.valor(colGeo, i), (porLugar.get(ds.valor(colGeo, i)) || 0) + this._casos(ds, i)));
            const visibles = idx.filter((i) => porLugar.get(ds.valor(colGeo, i)) >= MINIMO_CASOS);
            return { idx: visibles, reservado: idx.length > 0 && !visibles.length, omitidos: idx.length > visibles.length };
        }

        /** Índices de filas de un conjunto tras aplicar filtros de página, cruzado y fijos del visual. */
        filas(ds, v, sinCruzado) {
            const ignorar = new Set(v.ignorar || []);
            const preds = [];
            (this.p.filtros || []).forEach((f) => {
                const sel = this.estado.filtros[f.col];
                if (sel && ds.tiene(f.col) && !ignorar.has(f.col)) preds.push(predicado(ds, f.col, sel));
            });
            const cz = this.estado.cruzado;
            if (cz && !sinCruzado && cz.origen !== v.id && ds.tiene(cz.col) && !ignorar.has(cz.col)) preds.push(predicado(ds, cz.col, [cz.val]));
            (v.fijos || []).forEach((f) => {
                if (!ds.tiene(f.col)) return;
                if (f.val && f.val.length) preds.push(predicado(ds, f.col, f.val));
                if (f.excluir) preds.push(predicado(ds, f.col, f.excluir, true));
            });
            const out = [];
            const P = preds.filter(Boolean);
            for (let i = 0; i < ds.n; i++) {
                let ok = true;
                for (let q = 0; q < P.length; q++) if (!P[q](i)) { ok = false; break; }
                if (ok) out.push(i);
            }
            if (v.ultimo && ds.tiene(v.ultimo) && out.length) {
                let max = null;
                out.forEach((i) => { const x = ds.valor(v.ultimo, i); if (x !== null && (max === null || cmpNatural(x, max) > 0)) max = x; });
                return Object.assign({ ultimo: max }, this._proteger(ds, v, out.filter((i) => ds.valor(v.ultimo, i) === max)));
            }
            return Object.assign({ ultimo: null }, this._proteger(ds, v, out));
        }

        // -------------------------------------------------------------- dibujo
        dibujar() {
            this.graficas.forEach((g) => { try { g.dispose(); } catch (e) { /* nada */ } });
            this.graficas = [];
            if (this._ro) this._ro.disconnect();
            this.raiz.innerHTML = '';
            this.raiz.appendChild(this._barraFiltros());
            const rejilla = el('div', { class: 'td-rejilla' });
            (this.p.visuales || []).forEach((v, i) => {
                v.id = v.id || 'v' + (i + 1);
                rejilla.appendChild(this._tarjeta(v, i));
            });
            if (!(this.p.visuales || []).length) {
                rejilla.appendChild(el('div', { class: 'td-vacio' }, icono('fa-chart-simple'), el('p', { text: 'Esta página todavía no tiene visuales.' })));
            }
            this.raiz.appendChild(rejilla);
        }

        _barraFiltros() {
            const barra = el('div', { class: 'td-filtros', role: 'region', 'aria-label': 'Filtros de la página' });
            const filtros = this.p.filtros || [];
            filtros.forEach((f, i) => {
                const ops = this._opciones(i);
                if (!ops.length) return;
                const etiqueta = f.etiqueta || f.col;
                const sel = this.estado.filtros[f.col];
                const grupo = el('div', { class: 'td-filtro' }, el('span', { class: 'td-filtro__label', text: etiqueta }));
                const usarBotones = f.tipo === 'botones' && ops.length <= 8 && ops.every((o) => String(o).length <= 40);
                grupo.appendChild(usarBotones ? this._botones(f, ops, sel, etiqueta) : this._lista(f, ops, sel, etiqueta));
                barra.appendChild(grupo);
            });
            const acciones = el('div', { class: 'td-filtros__acciones' });
            const cz = this.estado.cruzado;
            if (cz) {
                acciones.appendChild(el('button', {
                    type: 'button', class: 'td-chip', title: 'Quitar este filtro',
                    onclick: () => { this.estado.cruzado = null; this.dibujar(); },
                }, icono('fa-filter'), ' ' + cz.col + ': ' + cz.val + ' ', icono('fa-xmark')));
            }
            if (filtros.length || cz) {
                acciones.appendChild(el('button', { type: 'button', class: 'td-btn-texto', onclick: () => this.restablecer() }, icono('fa-rotate-left'), ' Restablecer'));
            }
            barra.appendChild(acciones);
            if (!filtros.length && !cz) barra.classList.add('td-filtros--vacio');
            return barra;
        }

        _botones(f, ops, sel, etiqueta) {
            const caja = el('div', { class: 'td-botones', role: 'group', 'aria-label': etiqueta });
            const multiple = f.multiple !== false;
            if (multiple) {
                caja.appendChild(el('button', {
                    type: 'button', class: 'td-boton' + (!sel ? ' is-on' : ''), 'aria-pressed': !sel ? 'true' : 'false',
                    onclick: () => this.cambiarFiltro(f.col, null),
                }, 'Todos'));
            }
            ops.forEach((o) => {
                const on = sel && sel.has(o);
                caja.appendChild(el('button', {
                    type: 'button', class: 'td-boton' + (on ? ' is-on' : ''), 'aria-pressed': on ? 'true' : 'false',
                    onclick: () => {
                        if (!multiple) return this.cambiarFiltro(f.col, new Set([o]));
                        const n = new Set(sel || []);
                        if (n.has(o)) n.delete(o); else n.add(o);
                        this.cambiarFiltro(f.col, n.size === ops.length ? null : n);
                    },
                }, String(o)));
            });
            return caja;
        }

        _lista(f, ops, sel, etiqueta) {
            const multiple = f.multiple !== false;
            const resumen = !sel ? 'Todos' : sel.size === 1 ? String(Array.from(sel)[0]) : sel.size + ' seleccionados';
            const id = 'tdl-' + Math.random().toString(36).slice(2, 8);
            const panel = el('div', { class: 'td-lista__panel', id, role: 'dialog', 'aria-label': etiqueta, hidden: true });
            const btn = el('button', { type: 'button', class: 'td-lista__btn', 'aria-haspopup': 'dialog', 'aria-expanded': 'false', 'aria-controls': id, title: resumen },
                el('span', { class: 'td-lista__txt', text: resumen }), icono('fa-chevron-down'));
            const caja = el('div', { class: 'td-lista' + (sel ? ' is-activo' : '') }, btn, panel);
            const buscar = el('input', { type: 'search', class: 'td-lista__buscar', placeholder: 'Buscar…', 'aria-label': 'Buscar en ' + etiqueta });
            const ul = el('ul', { class: 'td-lista__ops', role: multiple ? 'group' : 'radiogroup' });
            let elegidos = new Set(sel || []);
            const pintar = () => {
                const q = clave(buscar.value);
                ul.innerHTML = '';
                ops.filter((o) => !q || clave(o).includes(q)).slice(0, 400).forEach((o) => {
                    const marcado = multiple ? (sel ? elegidos.has(o) : true) : elegidos.has(o);
                    const inp = el('input', { type: multiple ? 'checkbox' : 'radio', name: id, checked: marcado });
                    inp.addEventListener('change', () => {
                        if (!multiple) {
                            cerrar();
                            this.cambiarFiltro(f.col, new Set([o]));
                            return;
                        }
                        if (!sel && !elegidos.size) elegidos = new Set(ops);
                        if (inp.checked) elegidos.add(o); else elegidos.delete(o);
                        sel = elegidos.size === ops.length ? null : new Set(elegidos);
                    });
                    ul.appendChild(el('li', null, el('label', null, inp, el('span', { text: String(o) }))));
                });
            };
            const cerrar = (aplicar) => {
                if (panel.hidden) return;
                panel.hidden = true;
                btn.setAttribute('aria-expanded', 'false');
                document.removeEventListener('mousedown', fuera, true);
                if (aplicar && multiple) this.cambiarFiltro(f.col, sel ? new Set(sel) : null);
            };
            const fuera = (e) => { if (!caja.contains(e.target)) cerrar(true); };
            if (multiple) {
                panel.appendChild(el('div', { class: 'td-lista__atajos' },
                    el('button', { type: 'button', onclick: () => { sel = null; elegidos = new Set(); pintar(); } }, 'Todos'),
                    el('button', { type: 'button', onclick: () => { sel = new Set(); elegidos = new Set(); pintar(); } }, 'Ninguno'),
                    el('button', { type: 'button', class: 'td-lista__aplicar', onclick: () => cerrar(true) }, 'Aplicar')));
            }
            if (ops.length > 8) panel.appendChild(buscar);
            panel.appendChild(ul);
            buscar.addEventListener('input', pintar);
            panel.addEventListener('keydown', (e) => { if (e.key === 'Escape') { cerrar(true); btn.focus(); } });
            btn.addEventListener('click', () => {
                if (!panel.hidden) return cerrar(true);
                document.querySelectorAll('.td-lista__panel:not([hidden])').forEach((p) => { p.hidden = true; });
                elegidos = new Set(sel || []);
                pintar();
                panel.hidden = false;
                btn.setAttribute('aria-expanded', 'true');
                document.addEventListener('mousedown', fuera, true);
                (ops.length > 8 ? buscar : ul.querySelector('input'))?.focus();
            });
            return caja;
        }

        // -------------------------------------------------------------- tarjeta de cada visual
        _tarjeta(v, pos) {
            const ancho = Math.max(2, Math.min(12, parseInt(v.ancho, 10) || 6));
            const alto = ALTOS[v.alto] ? v.alto : 'm';
            const tarjeta = el('article', { class: `td-tarjeta td-w-${ancho} td-h-${alto} td-t-${v.tipo}`, 'data-visual': v.id });
            if (this.op.editable) {
                tarjeta.tabIndex = 0;
                if (this.seleccionado === pos) tarjeta.classList.add('is-sel');
                tarjeta.addEventListener('click', (e) => {
                    if (e.target.closest('.td-tarjeta__acciones')) return;
                    this.seleccionado = pos;
                    this.raiz.querySelectorAll('.td-tarjeta.is-sel').forEach((t) => t.classList.remove('is-sel'));
                    tarjeta.classList.add('is-sel');
                    if (this.op.onSeleccion) this.op.onSeleccion(pos);
                });
            }
            const ds = this.ds[v.ds];
            if (v.tipo === 'texto') {
                tarjeta.appendChild(this._texto(v));
                return tarjeta;
            }
            if (!ds) {
                tarjeta.appendChild(el('div', { class: 'td-aviso' }, icono('fa-database'), ' Conjunto de datos «' + (v.ds || '?') + '» no disponible.'));
                return tarjeta;
            }
            try {
                if (v.tipo === 'kpi') return this._kpi(tarjeta, v, ds);
                const r = this._calcular(v, ds);
                tarjeta.appendChild(this._cabecera(v, r, ds));
                const cuerpo = el('div', { class: 'td-tarjeta__cuerpo' });
                tarjeta.appendChild(cuerpo);
                if (!r.vacio && this.vistaTabla[v.id] && v.tipo !== 'tabla' && v.tipo !== 'matriz') {
                    cuerpo.appendChild(this._tablaDeDatos(r, v));
                } else if (r.vacio) {
                    cuerpo.appendChild(el('div', { class: 'td-sin-datos' }, icono(r.reservado ? 'fa-user-shield' : 'fa-filter-circle-xmark'), el('span', { text: r.reservado ? AVISO_RESERVA : 'Sin datos para esta selección' })));
                } else if (v.tipo === 'tabla') {
                    cuerpo.appendChild(this._tablaAgrupada(v, ds, r));
                } else if (v.tipo === 'matriz') {
                    cuerpo.appendChild(this._matriz(v, ds, r));
                } else if (r.multiples) {
                    this._multiples(cuerpo, v, r);
                } else {
                    const div = el('div', { class: 'td-grafica', role: 'img', 'aria-label': (v.titulo || '') + '. Use el botón de tabla para ver los datos.' });
                    cuerpo.appendChild(div);
                    this._echarts(div, this._opcionGrafica(v, r), v, r);
                }
                const pie = [];
                if (v.nota) pie.push(v.nota);
                if (r.nota) pie.push(r.nota);
                if (pie.length) tarjeta.appendChild(el('p', { class: 'td-tarjeta__nota', text: pie.join(' ') }));
            } catch (err) {
                console.error(err);
                tarjeta.appendChild(el('div', { class: 'td-aviso' }, icono('fa-triangle-exclamation'), ' No se pudo dibujar este visual.'));
            }
            return tarjeta;
        }

        _cabecera(v, r, ds) {
            const sub = [];
            if (v.subtitulo) sub.push(v.subtitulo);
            if (r.unidad === '__varias__') sub.push('Varias unidades: filtre para comparar');
            else if (r.unidad) sub.push(r.unidad);
            if (r.ultimo !== null && r.ultimo !== undefined) sub.push(String(r.ultimo));
            if (v.top && r.recortado) sub.push('Primeros ' + v.top);
            const acciones = el('div', { class: 'td-tarjeta__acciones' });
            const conTabla = v.tipo !== 'tabla' && v.tipo !== 'matriz' && !r.vacio;
            if (conTabla) {
                const enTabla = !!this.vistaTabla[v.id];
                acciones.appendChild(el('button', {
                    type: 'button', class: 'td-accion', title: enTabla ? 'Ver gráfica' : 'Ver tabla de datos', 'aria-label': enTabla ? 'Ver gráfica' : 'Ver tabla de datos',
                    onclick: () => { this.vistaTabla[v.id] = !enTabla; this.dibujar(); },
                }, icono(enTabla ? 'fa-chart-column' : 'fa-table')));
            }
            if (!r.vacio && !this.op.editable && global.OBS_ASISTENTE) {
                // Abre el asistente del portal con lo que muestra esta gráfica (filas agregadas y filtros).
                acciones.appendChild(el('button', {
                    type: 'button', class: 'td-accion td-accion--ia', title: 'Pregúntale a la IA sobre esta gráfica',
                    'aria-label': 'Pregúntale a la IA sobre la gráfica ' + (v.titulo || ''),
                    onclick: () => {
                        if (global.ObsAsistente) global.ObsAsistente.preguntarGrafica(this._contextoIA(v, r, ds));
                    },
                }, icono('fa-robot')));
            }
            if (!r.vacio) {
                acciones.appendChild(el('button', {
                    type: 'button', class: 'td-accion', title: 'Descargar estos datos (CSV)', 'aria-label': 'Descargar estos datos en CSV',
                    onclick: () => descargar(slugArchivo(v.titulo) + '.csv', aCSV(r.tabla())),
                }, icono('fa-download')));
                acciones.appendChild(el('button', {
                    type: 'button', class: 'td-accion', title: 'Ampliar', 'aria-label': 'Ampliar este visual',
                    onclick: (e) => {
                        const t = e.currentTarget.closest('.td-tarjeta');
                        if (document.fullscreenElement) document.exitFullscreen();
                        else if (t.requestFullscreen) t.requestFullscreen();
                    },
                }, icono('fa-expand')));
            }
            return el('header', { class: 'td-tarjeta__cab' },
                el('div', { class: 'td-tarjeta__titulos' },
                    el('h3', { class: 'td-tarjeta__titulo', text: v.titulo || '' }),
                    sub.length ? el('p', { class: 'td-tarjeta__sub', text: sub.join(' · ') }) : null),
                acciones);
        }

        /**
         * Contexto de una gráfica para el asistente: título, nota, filtros activos y las
         * filas agregadas que ya calcula el visual (máximo 200; si hay más, se envían las
         * primeras y los totales de todas en la nota).
         */
        _contextoIA(v, r, ds) {
            const t = typeof r.tabla === 'function' ? r.tabla() : [];
            const cab = (t[0] || []).map((c) => String(c == null ? '' : c));
            const todas = t.slice(1);
            let filas = todas.slice(0, 200).map((f) => f.map((x) => (typeof x === 'number' && !isFinite(x) ? null : x)));
            // En los mapas la categoría es el código DANE: se envía también el nombre del municipio.
            if (v.tipo === 'mapa' && filas.some((f) => /^\d{5}$/.test(String(f[0])))) {
                cab.splice(1, 0, 'Municipio');
                filas = filas.map((f) => [f[0], nombreEnMapa(f[0]) || ''].concat(f.slice(1)));
            }
            const filtros = {};
            (this.p.filtros || []).forEach((f) => {
                const sel = this.estado.filtros[f.col];
                if (sel && sel.size) filtros[f.etiqueta || f.col] = Array.from(sel).slice(0, 20).map(String);
            });
            const cz = this.estado.cruzado;
            if (cz && cz.origen !== v.id && ds.tiene(cz.col)) filtros[cz.col + ' (clic en otra gráfica)'] = [String(cz.val)];
            (v.fijos || []).forEach((f) => {
                if (f.val && f.val.length) filtros[f.col + ' (fijo en esta gráfica)'] = f.val.slice(0, 20).map(String);
                if (f.excluir && f.excluir.length) filtros[f.col + ' (excluido)'] = f.excluir.slice(0, 20).map(String);
            });
            const nota = [v.nota, r.nota].filter(Boolean);
            if (todas.length > 200) {
                const totales = (t[0] || []).slice(1).map((c, j) => {
                    let s = 0, n = 0;
                    todas.forEach((f) => { const x = f[j + 1]; if (typeof x === 'number' && isFinite(x)) { s += x; n++; } });
                    return n ? c + ' = ' + fmtNum(s) : null;
                }).filter(Boolean);
                nota.push('La gráfica tiene ' + todas.length + ' filas; se envían las primeras 200.' + (totales.length ? ' Totales de todas las filas: ' + totales.join('; ') + '.' : ''));
            }
            const sub = [v.subtitulo, r.unidad && r.unidad !== '__varias__' ? r.unidad : '', r.ultimo != null ? 'último periodo: ' + r.ultimo : ''].filter(Boolean);
            return {
                titulo: v.titulo || '',
                subtitulo: sub.join(' · '),
                nota: nota.join(' '),
                tipo: v.tipo,
                pagina: (this.p && this.p.titulo) || '',
                fuente: [ds.nombre, ds.fuente, ds.actualizado ? 'actualizado ' + String(ds.actualizado).slice(0, 10) : ''].filter(Boolean).join(' · '),
                columnas: cab,
                filas,
                filas_totales: todas.length,
                filtros,
            };
        }

        // -------------------------------------------------------------- cálculo genérico
        _calcular(v, ds) {
            const { idx, ultimo, reservado, omitidos } = this.filas(ds, v);
            const medidas = (v.medidas && v.medidas.length ? v.medidas : [{ agg: 'conteo' }]);
            const unidad = unidadDe(ds, idx, v);
            const f = formatoCon(v, unidad);
            const r = { idx, ultimo, medidas, unidad, f, vacio: idx.length === 0, reservado };
            if (omitidos) r.nota = 'No se muestran los municipios con menos de ' + MINIMO_CASOS + ' casos.';
            if (r.vacio) return r;

            if (v.tipo === 'tabla' || v.tipo === 'matriz') {
                r.tabla = () => [];
                return r;
            }

            // Sin eje X y varias medidas: cada medida es una categoría.
            if (!v.x) {
                const tot = agregarTotal(ds, idx, medidas);
                r.cats = medidas.map(nombreMedida);
                r.series = [{ nombre: v.titulo || 'Valor', datos: tot, color: PALETA[0] }];
                r.porMedida = true;
                r.tabla = () => [['Medida', 'Valor'], ...r.cats.map((c, i) => [c, tot[i]])];
                r.vacio = tot.every((x) => x === null);
                return r;
            }

            if (v.dividir && ds.tiene(v.dividir) && v.tipo !== 'mapa') {
                const valores = Array.from(new Set(idx.map((i) => ds.valor(v.dividir, i)).filter((x) => x !== null))).sort(cmpNatural);
                if (valores.length > 1) {
                    r.multiples = valores.slice(0, 12).map((val) => {
                        const sub = idx.filter((i) => ds.valor(v.dividir, i) === val);
                        return Object.assign({ titulo: String(val) }, this._series(v, ds, sub, medidas));
                    });
                    const todasCats = r.multiples[0].cats;
                    r.tabla = () => {
                        const cab = [v.dividir, v.x, ...r.multiples[0].series.map((s) => s.nombre)];
                        const filas = [cab];
                        r.multiples.forEach((m) => m.cats.forEach((c, ci) => filas.push([m.titulo, c, ...m.series.map((s) => s.datos[ci])])));
                        return filas;
                    };
                    r.cats = todasCats;
                    return r;
                }
            }
            Object.assign(r, this._series(v, ds, idx, medidas));
            r.vacio = !r.cats.length;
            r.tabla = () => {
                const cab = [v.x, ...r.series.map((s) => s.nombre)];
                return [cab, ...r.cats.map((c, ci) => [c, ...r.series.map((s) => s.datos[ci])])];
            };
            return r;
        }

        /** Categorías + series (por columna «serie» o por medidas). */
        _series(v, ds, idx, medidas) {
            const out = {};
            const usaSerie = v.serie && ds.tiene(v.serie);
            const claves = usaSerie ? [v.x, v.serie] : [v.x];
            const med = usaSerie ? [medidas[0]] : medidas;
            const grupos = agregar(ds, idx, claves, med);
            const totales = new Map();
            grupos.forEach((g) => totales.set(g.vals[0], (totales.get(g.vals[0]) || 0) + (g.res[0] || 0)));
            // Para medidas no aditivas el total por categoría se recalcula sin la serie.
            if (usaSerie && medidas[0].agg !== 'suma' && medidas[0].agg !== 'conteo') {
                agregar(ds, idx, [v.x], [medidas[0]]).forEach((g) => totales.set(g.vals[0], g.res[0] || 0));
            }
            let cats = ordenarCategorias(Array.from(totales.keys()), totales, v, ds, idx);
            const top = parseInt(v.top, 10);
            if (top > 0 && cats.length > top) {
                if (!v.orden || v.orden === 'x') cats = cats.slice().sort((a, b) => (totales.get(b) || 0) - (totales.get(a) || 0)).slice(0, top).sort(cmpNatural);
                else cats = cats.slice(0, top);
                out.recortado = true;
            }
            const pos = new Map(cats.map((c, i) => [c, i]));
            let series;
            if (usaSerie) {
                const dominio = ds.dominio(v.serie);
                const porSerie = new Map();
                grupos.forEach((g) => {
                    if (!pos.has(g.vals[0])) return;
                    if (!porSerie.has(g.vals[1])) porSerie.set(g.vals[1], new Array(cats.length).fill(null));
                    porSerie.get(g.vals[1])[pos.get(g.vals[0])] = g.res[0];
                });
                let nombres = Array.from(porSerie.keys()).sort(cmpNatural);
                const topS = parseInt(v.top_series, 10) || 8;
                if (nombres.length > topS) {
                    const peso = (n) => porSerie.get(n).reduce((a, b) => a + (b || 0), 0);
                    const mejores = nombres.slice().sort((a, b) => peso(b) - peso(a)).slice(0, topS);
                    const aditiva = ['suma', 'conteo', 'suma_por'].includes(medidas[0].agg);
                    if (aditiva && v.tipo !== 'lineas') {
                        const otros = new Array(cats.length).fill(null);
                        nombres.filter((n) => !mejores.includes(n)).forEach((n) => porSerie.get(n).forEach((x, i) => { if (x !== null) otros[i] = (otros[i] || 0) + x; }));
                        porSerie.set('Otros', otros);
                        nombres = mejores.sort(cmpNatural).concat(['Otros']);
                    } else {
                        nombres = mejores.sort(cmpNatural);
                    }
                    out.nota = 'Se muestran las ' + topS + ' categorías con mayor valor.';
                }
                series = nombres.map((n) => {
                    const ix = dominio.indexOf(n);
                    return { nombre: String(n), datos: porSerie.get(n), color: n === 'Otros' ? OTROS : PALETA[(ix >= 0 ? ix : 0) % PALETA.length], clave: n };
                });
                if (series.length > PALETA.length) series.forEach((s, i) => { if (s.nombre !== 'Otros') s.color = PALETA[i % PALETA.length]; });
            } else {
                series = med.map((m, q) => {
                    const datos = new Array(cats.length).fill(null);
                    grupos.forEach((g) => { if (pos.has(g.vals[0])) datos[pos.get(g.vals[0])] = g.res[q]; });
                    return { nombre: nombreMedida(m), datos, color: PALETA[q % PALETA.length] };
                });
            }
            out.cats = cats;
            out.series = series;
            return out;
        }

        // -------------------------------------------------------------- KPI
        _kpi(tarjeta, v, ds) {
            const medidas = v.medidas && v.medidas.length ? v.medidas : [{ agg: 'conteo' }];
            const m = medidas[0];
            let valor, previo = null, periodo = null, periodoPrevio = null, reservado = false;
            const vv = Object.assign({}, v);
            if (v.comparar && ds.tiene(v.comparar)) {
                // Valor del periodo elegido (o el último) frente al periodo anterior.
                vv.ignorar = (v.ignorar || []).concat([v.comparar]);
                const { idx } = this.filas(ds, vv);
                const grupos = agregar(ds, idx, [v.comparar], [m]).filter((g) => g.res[0] !== null).sort((a, b) => cmpNatural(a.vals[0], b.vals[0]));
                const sel = this.estado.filtros[v.comparar];
                let objetivo = grupos.length ? grupos[grupos.length - 1] : null;
                if (sel && !(v.ignorar || []).includes(v.comparar)) {
                    const elegidos = grupos.filter((g) => sel.has(g.vals[0]));
                    objetivo = elegidos.length ? elegidos[elegidos.length - 1] : null;
                }
                if (objetivo) {
                    valor = objetivo.res[0];
                    periodo = objetivo.vals[0];
                    const k = grupos.indexOf(objetivo);
                    if (k > 0) { previo = grupos[k - 1].res[0]; periodoPrevio = grupos[k - 1].vals[0]; }
                } else valor = null;
                var unidad = unidadDe(ds, idx, v);
            } else {
                const filtradas = this.filas(ds, v);
                const idx = filtradas.idx;
                reservado = !!filtradas.reservado;
                valor = idx.length ? agregarTotal(ds, idx, [m])[0] : null;
                var unidad = unidadDe(ds, idx, v);
            }
            const f = formatoCon(v, unidad);
            const cab = el('div', { class: 'td-kpi__cab' },
                v.icono ? el('span', { class: 'td-kpi__icono' }, icono(v.icono)) : null,
                el('h3', { class: 'td-kpi__titulo', text: v.titulo || nombreMedida(m) }));
            const sub = [];
            if (v.subtitulo) sub.push(v.subtitulo);
            if (unidad && unidad !== '__varias__' && !/porcentaje/i.test(unidad)) sub.push(unidad);
            if (unidad === '__varias__') sub.push('varias unidades');
            if (periodo !== null) sub.push(String(periodo));
            const cuerpo = el('div', { class: 'td-kpi' }, cab,
                el('p', { class: 'td-kpi__valor', text: reservado ? 'Reservado' : fmtNum(valor, Object.assign({ compacto: Math.abs(valor || 0) >= 1e9 }, f)) }),
                reservado ? el('p', { class: 'td-kpi__sub', text: 'Menos de ' + MINIMO_CASOS + ' casos' }) : null,
                sub.length ? el('p', { class: 'td-kpi__sub', text: sub.join(' · ') }) : null);
            if (previo !== null && valor !== null) {
                const pp = f.suf === '%';
                const dif = valor - previo;
                const rel = previo ? dif / Math.abs(previo) * 100 : null;
                const txt = pp ? fmtNum(Math.abs(dif), { dec: 1 }) + ' pp' : rel === null ? fmtNum(Math.abs(dif), f) : fmtNum(Math.abs(rel), { dec: 1 }) + ' %';
                let clase = 'neutro';
                if (v.mejor && Math.abs(dif) > 1e-9) clase = (dif > 0) === (v.mejor === 'mayor') ? 'bien' : 'mal';
                const flecha = Math.abs(dif) < 1e-9 ? 'fa-equals' : dif > 0 ? 'fa-arrow-up' : 'fa-arrow-down';
                const palabra = Math.abs(dif) < 1e-9 ? 'Sin cambio' : (dif > 0 ? 'Sube ' : 'Baja ') + txt;
                cuerpo.appendChild(el('p', { class: 'td-kpi__delta td-kpi__delta--' + clase }, icono(flecha), ' ' + palabra + ' frente a ' + periodoPrevio));
            }
            tarjeta.appendChild(cuerpo);
            return tarjeta;
        }

        // -------------------------------------------------------------- opciones de ECharts
        _base(v, r) {
            const f = r.f;
            return {
                animationDuration: 350,
                textStyle: { fontFamily: 'inherit', color: TEXTO },
                color: r.series ? r.series.map((s) => s.color) : PALETA,
                tooltip: {
                    confine: true,
                    backgroundColor: '#fff', borderColor: REJILLA, textStyle: { color: TEXTO, fontSize: 13 },
                    valueFormatter: (x) => fmtNum(typeof x === 'number' ? x : null, f),
                },
            };
        }

        _opcionGrafica(v, r) {
            const o = this._base(v, r);
            const f = r.f;
            const tipo = v.tipo;
            if (tipo === 'torta' || tipo === 'dona') return this._opTorta(o, v, r);
            if (tipo === 'treemap') return this._opTreemap(o, v, r);
            if (tipo === 'mapa') return this._opMapa(o, v, r);

            const horizontal = tipo === 'barras';
            const linea = tipo === 'lineas' || tipo === 'area';
            const varias = r.series.length > 1;
            const ejeCat = {
                type: 'category', data: r.cats.map(String),
                axisLine: { lineStyle: { color: '#c3ccd6' } }, axisTick: { show: false },
                axisLabel: { color: TEXTO2, hideOverlap: true, ...(horizontal ? { width: 170, overflow: 'truncate' } : { interval: 'auto', rotate: !linea && r.cats.length > 8 && r.cats.some((c) => String(c).length > 10) ? 30 : 0, width: 110, overflow: 'truncate' }) },
                inverse: horizontal,
            };
            const ejeVal = {
                type: 'value', splitLine: { lineStyle: { color: REJILLA } }, axisLabel: { color: TEXTO2, formatter: (x) => fmtCorto(x, f) },
            };
            o.grid = { left: 8, right: horizontal && v.etiquetas !== false ? 56 : 16, top: varias ? 36 : 14, bottom: 8, containLabel: true };
            o.xAxis = horizontal ? ejeVal : ejeCat;
            o.yAxis = horizontal ? ejeCat : ejeVal;
            o.tooltip.trigger = 'axis';
            o.tooltip.axisPointer = { type: linea ? 'line' : 'shadow', lineStyle: { color: '#8a96a5' }, shadowStyle: { color: 'rgba(29,111,194,.06)' } };
            if (varias) o.legend = { type: 'scroll', top: 0, left: 0, icon: 'roundRect', itemWidth: 12, itemHeight: 12, textStyle: { color: TEXTO2 } };
            const etiquetas = v.etiquetas === true || (v.etiquetas !== false && horizontal && !varias && r.cats.length <= 25);
            const resaltar = v.resaltar || (v.resaltar_filtro && this.estado.filtros[v.resaltar_filtro] ? Array.from(this.estado.filtros[v.resaltar_filtro])[0] : null);
            const cz = this.estado.cruzado && this.estado.cruzado.origen === v.id ? this.estado.cruzado.val : null;
            const pocos = r.cats.length;
            // Nombre al final de cada línea solo si hay espacio (en móvil basta la leyenda).
            const conEtiquetaFinal = linea && varias && r.series.length <= 4 && !v.apilar && global.innerWidth >= 576;
            if (conEtiquetaFinal) o.grid.right = 96;
            o.series = r.series.map((s) => {
                const base = { name: s.nombre, emphasis: { focus: varias ? 'series' : 'none' } };
                if (linea) {
                    const grueso = resaltar && String(s.clave) === String(resaltar);
                    return Object.assign(base, {
                        type: 'line', data: s.datos, connectNulls: false, smooth: false,
                        symbol: 'circle', symbolSize: pocos > 40 ? 0 : 7, showSymbol: pocos <= 40,
                        lineStyle: { width: grueso ? 3.5 : 2 }, itemStyle: { color: s.color, borderColor: '#fff', borderWidth: 1.5 },
                        z: grueso ? 5 : 2,
                        stack: v.apilar ? 'total' : undefined,
                        areaStyle: tipo === 'area' ? { opacity: varias && !v.apilar ? 0.08 : 0.18 } : undefined,
                        label: { show: v.etiquetas === true, position: 'top', color: TEXTO, formatter: (p) => fmtCorto(p.value, f) },
                        endLabel: conEtiquetaFinal ? { show: true, color: TEXTO2, formatter: (p) => p.seriesName, distance: 6, width: 84, overflow: 'truncate' } : undefined,
                    });
                }
                const datos = s.datos.map((x, i) => {
                    const cat = r.cats[i];
                    let color = s.color;
                    if (v.signo && typeof x === 'number' && x < 0) color = PALETA[7];
                    if (!varias && resaltar) color = String(cat) === String(resaltar) ? RESALTE : PALETA[0];
                    if (cz !== null && String(cat) !== String(cz)) color = TENUE;
                    return { value: x, itemStyle: { color } };
                });
                return Object.assign(base, {
                    type: 'bar', data: datos, stack: v.apilar ? 'total' : undefined,
                    barMaxWidth: horizontal ? 22 : 38, barGap: '12%', barCategoryGap: horizontal ? '28%' : '32%',
                    itemStyle: { borderRadius: v.apilar ? 0 : horizontal ? [0, 4, 4, 0] : [4, 4, 0, 0], borderColor: v.apilar ? '#fff' : undefined, borderWidth: v.apilar ? 1 : 0 },
                    label: { show: etiquetas, position: horizontal ? 'right' : 'top', color: TEXTO, fontSize: 12, formatter: (p) => fmtCorto(p.value, f) },
                });
            });
            if (r.cats.length > 36 && !horizontal) {
                o.dataZoom = [{ type: 'inside', start: Math.max(0, 100 - 3600 / r.cats.length), end: 100 }, { type: 'slider', height: 18, bottom: 4, start: Math.max(0, 100 - 3600 / r.cats.length), end: 100, brushSelect: false }];
                o.grid.bottom = 34;
            }
            if (horizontal && r.cats.length > 18) {
                o.dataZoom = [{ type: 'inside', yAxisIndex: 0, start: 0, end: Math.min(100, 1800 / r.cats.length), zoomOnMouseWheel: false, moveOnMouseWheel: true }, { type: 'slider', yAxisIndex: 0, width: 12, right: 2, start: 0, end: Math.min(100, 1800 / r.cats.length), showDetail: false, brushSelect: false }];
                o.grid.right += 18;
            }
            return o;
        }

        _opTorta(o, v, r) {
            const f = r.f;
            let pares = r.cats.map((c, i) => ({ name: String(c), value: r.series[0].datos[i], clave: c })).filter((p) => p.value !== null && p.value > 0);
            pares.sort((a, b) => b.value - a.value);
            if (pares.length > 7) {
                const resto = pares.slice(6).reduce((a, p) => a + p.value, 0);
                pares = pares.slice(0, 6).concat([{ name: 'Otros', value: resto, clave: null }]);
            }
            if (v.orden_col) pares.sort((a, b) => r.cats.indexOf(a.clave) - r.cats.indexOf(b.clave));
            const ds = this.ds[v.ds];
            const dominio = v.x && ds ? ds.dominio(v.x) : r.cats;
            const total = pares.reduce((a, p) => a + p.value, 0);
            const cz = this.estado.cruzado && this.estado.cruzado.origen === v.id ? this.estado.cruzado.val : null;
            o.color = undefined;
            o.tooltip.trigger = 'item';
            o.tooltip.formatter = (p) => `${p.marker}${p.name}<br><b>${fmtNum(p.value, f)}</b> · ${fmtNum(p.percent, { dec: 1 })} %`;
            o.legend = { type: 'scroll', bottom: 0, left: 'center', icon: 'circle', itemWidth: 10, itemHeight: 10, textStyle: { color: TEXTO2 } };
            o.series = [{
                type: 'pie', radius: v.tipo === 'dona' ? ['46%', '70%'] : [0, '70%'], center: ['50%', '45%'],
                itemStyle: { borderColor: '#fff', borderWidth: 2, borderRadius: v.tipo === 'dona' ? 4 : 0 },
                label: { color: TEXTO, formatter: (p) => `${p.name}\n${fmtNum(p.percent, { dec: 1 })} %`, fontSize: 12 },
                labelLine: { length: 8, length2: 8 },
                data: pares.map((p, i) => {
                    const ix = p.clave === null ? -1 : (v.x ? dominio.indexOf(p.clave) : i);
                    let color = p.clave === null ? OTROS : PALETA[(ix >= 0 ? ix : i) % PALETA.length];
                    if (pares.length <= PALETA.length && p.clave !== null && v.x && dominio.length > PALETA.length) color = PALETA[i % PALETA.length];
                    if (cz !== null && String(p.clave) !== String(cz)) color = '#dfe6ee';
                    return { name: p.name, value: p.value, itemStyle: { color }, clave: p.clave };
                }),
            }];
            if (v.tipo === 'dona') {
                o.graphic = [{ type: 'text', left: 'center', top: '40%', style: { text: fmtCorto(total, f), fontSize: 20, fontWeight: 700, fill: TEXTO, textAlign: 'center' } },
                    { type: 'text', left: 'center', top: '49%', style: { text: 'total', fontSize: 12, fill: TEXTO2, textAlign: 'center' } }];
            }
            return o;
        }

        _opTreemap(o, v, r) {
            const f = r.f;
            o.color = undefined;
            o.tooltip.trigger = 'item';
            const total = r.series[0].datos.reduce((a, x) => a + (x || 0), 0);
            o.tooltip.formatter = (p) => `${p.name}<br><b>${fmtNum(p.value, f)}</b> · ${fmtNum(total ? p.value / total * 100 : 0, { dec: 1 })} %`;
            // Tono explícito por tamaño (el mapeo automático de ECharts deja
            // los rectángulos en blanco cuando el color se define en la serie).
            const tonos = SECUENCIAL.slice(3);
            const datos = r.cats.map((c, i) => ({ name: String(c), value: r.series[0].datos[i], clave: c })).filter((d) => d.value > 0);
            const orden = datos.slice().sort((a, b) => a.value - b.value);
            orden.forEach((d, i) => { d.itemStyle = { color: tonos[Math.min(tonos.length - 1, Math.floor(i / orden.length * tonos.length))] }; });
            o.series = [{
                type: 'treemap', roam: false, nodeClick: false, breadcrumb: { show: false },
                width: '100%', height: '100%', top: 0, left: 0,
                itemStyle: { borderColor: '#fff', borderWidth: 2, gapWidth: 2 },
                label: { show: true, color: '#fff', fontSize: 12, overflow: 'break', formatter: (p) => `${p.name}\n${fmtNum(total ? p.value / total * 100 : 0, { dec: 1 })} %` },
                data: datos,
            }];
            return o;
        }

        _opMapa(o, v, r) {
            const f = r.f;
            const datos = [];
            let sinUbicar = 0;
            const vistos = new Map();
            r.cats.forEach((c, i) => {
                const n = nombreEnMapa(c);
                const x = r.series[0].datos[i];
                if (!n) { if (x !== null) sinUbicar++; return; }
                const prev = vistos.get(n);
                if (prev) { prev.value = (prev.value || 0) + (x || 0); return; }
                const d = { name: n, value: x, clave: c };
                vistos.set(n, d);
                datos.push(d);
            });
            if (sinUbicar) r.nota = sinUbicar + ' registro' + (sinUbicar > 1 ? 's' : '') + ' sin municipio reconocible en el mapa.';
            const vals = datos.map((d) => d.value).filter((x) => typeof x === 'number');
            const cz = this.estado.cruzado && this.estado.cruzado.origen === v.id ? nombreEnMapa(this.estado.cruzado.val) : null;
            o.color = undefined;
            o.tooltip.trigger = 'item';
            o.tooltip.formatter = (p) => `${p.name}<br><b>${p.value === undefined || Number.isNaN(p.value) ? 'Sin dato' : fmtNum(p.value, f)}</b>`;
            // Coropleta por quintiles: con escala lineal uno o dos municipios
            // muy grandes dejan al resto del mismo tono.
            o.visualMap = {
                type: 'piecewise', pieces: clasesCuantiles(vals, f), orient: 'vertical', left: 4, bottom: 4,
                itemWidth: 14, itemHeight: 10, itemGap: 4, textStyle: { color: TEXTO2, fontSize: 11 },
                showLabel: true, selectedMode: false,
            };
            o.series = [{
                type: 'map', map: 'boyaca', roam: true, scaleLimit: { min: 1, max: 8 }, layoutCenter: ['54%', '50%'], layoutSize: '96%',
                nameProperty: 'name', selectedMode: false,
                itemStyle: { areaColor: '#eef1f5', borderColor: '#fff', borderWidth: 0.6 },
                emphasis: { label: { show: true, color: TEXTO, fontSize: 11 }, itemStyle: { areaColor: RESALTE } },
                label: { show: false },
                data: datos.map((d) => cz && d.name !== cz ? Object.assign({}, d, { itemStyle: { opacity: 0.35 } }) : d),
            }];
            return o;
        }

        _echarts(div, opcion, v, r) {
            const g = global.echarts.init(div, null, { renderer: 'svg' });
            g.setOption(opcion);
            div.__td = g;
            this.graficas.push(g);
            if (this._ro) this._ro.observe(div);
            if (v.x && TIPOS_CLIC[v.tipo]) {
                g.on('click', (p) => {
                    let val = p.data && p.data.clave !== undefined ? p.data.clave : (r.cats ? r.cats[p.dataIndex] : p.name);
                    if (val === null || val === undefined) return;
                    if (p.componentType === 'series' && p.seriesType === 'line' && r.cats) val = r.cats[p.dataIndex];
                    const cz = this.estado.cruzado;
                    this.estado.cruzado = cz && cz.origen === v.id && String(cz.val) === String(val) ? null : { col: v.x, val, origen: v.id };
                    this.dibujar();
                });
                div.classList.add('td-grafica--clic');
            }
            return g;
        }

        /** Pequeños múltiplos: una mini-gráfica por valor, con la misma escala. */
        _multiples(cuerpo, v, r) {
            const f = r.f;
            let max = 0;
            let min = 0;
            r.multiples.forEach((m) => m.series.forEach((s) => s.datos.forEach((x) => { if (typeof x === 'number') { max = Math.max(max, x); min = Math.min(min, x); } })));
            const series0 = r.multiples[0].series;
            if (series0.length > 1) {
                cuerpo.appendChild(el('div', { class: 'td-leyenda' }, series0.map((s) => el('span', { class: 'td-leyenda__item' }, el('i', { style: 'background:' + s.color }), s.nombre))));
            }
            const grid = el('div', { class: 'td-multiples', style: '--td-mult:' + Math.min(4, r.multiples.length) });
            cuerpo.appendChild(grid);
            r.multiples.forEach((m) => {
                const div = el('div', { class: 'td-multiple__graf' });
                grid.appendChild(el('figure', { class: 'td-multiple' }, el('figcaption', { text: m.titulo }), div));
                const sub = Object.assign({}, r, m, { multiples: null });
                const o = this._opcionGrafica(Object.assign({}, v, { etiquetas: v.etiquetas !== false && m.cats.length * m.series.length <= 12 }), sub);
                o.legend = undefined;
                o.grid.top = 18;
                const eje = v.tipo === 'barras' ? o.xAxis : o.yAxis;
                eje.max = max * 1.08 || undefined;
                eje.min = min < 0 ? min * 1.08 : 0;
                o.series.forEach((s) => { if (s.label) s.label.fontSize = 11; });
                this._echarts(div, o, Object.assign({}, v, { x: null }), sub);
            });
        }

        // -------------------------------------------------------------- tablas
        _tablaDeDatos(r, v) {
            const filas = r.tabla();
            const cab = filas[0];
            const t = el('table', { class: 'td-tabla' });
            t.appendChild(el('thead', null, el('tr', null, cab.map((c) => el('th', { scope: 'col', text: String(c) })))));
            const tb = el('tbody');
            filas.slice(1, 501).forEach((f) => tb.appendChild(el('tr', null, f.map((x, i) => el('td', { class: typeof x === 'number' ? 'num' : '', text: typeof x === 'number' ? fmtNum(x, r.f) : x === null ? '–' : String(x) })))));
            t.appendChild(tb);
            return el('div', { class: 'td-tabla-caja' }, t);
        }

        _tablaAgrupada(v, ds, r) {
            const columnas = (v.columnas || []).filter((c) => ds.tiene(c));
            const medidas = r.medidas;
            let filas;
            if (medidas.length && v.medidas && v.medidas.length) {
                filas = agregar(ds, r.idx, columnas, medidas).map((g) => g.vals.concat(g.res));
            } else {
                filas = r.idx.slice(0, 5000).map((i) => columnas.map((c) => ds.valor(c, i)));
            }
            const cab = columnas.concat(v.medidas && v.medidas.length ? medidas.map(nombreMedida) : []);
            const nCol = columnas.length;
            let ordenCol = v.orden === 'desc' || v.orden === 'asc' ? nCol : 0;
            let ordenDir = v.orden === 'asc' ? 1 : v.orden === 'desc' ? -1 : 1;
            let limite = 200;
            r.tabla = () => [cab].concat(filas);
            const caja = el('div', { class: 'td-tabla-caja' });
            const pintar = () => {
                filas.sort((a, b) => ordenDir * (typeof a[ordenCol] === 'number' && typeof b[ordenCol] === 'number' ? a[ordenCol] - b[ordenCol] : cmpNatural(a[ordenCol], b[ordenCol])));
                caja.innerHTML = '';
                const t = el('table', { class: 'td-tabla' });
                t.appendChild(el('thead', null, el('tr', null, cab.map((c, i) => el('th', {
                    scope: 'col', class: i >= nCol ? 'num' : '', 'aria-sort': i === ordenCol ? (ordenDir > 0 ? 'ascending' : 'descending') : 'none',
                }, el('button', { type: 'button', onclick: () => { if (ordenCol === i) ordenDir = -ordenDir; else { ordenCol = i; ordenDir = i >= nCol ? -1 : 1; } pintar(); } },
                    String(c), ' ', icono(i === ordenCol ? (ordenDir > 0 ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort')))))));
                const tb = el('tbody');
                filas.slice(0, limite).forEach((f) => tb.appendChild(el('tr', null, f.map((x, i) => el('td', { class: i >= nCol ? 'num' : '', text: i >= nCol ? fmtNum(x, r.f) : x === null ? '–' : String(x) })))));
                t.appendChild(tb);
                caja.appendChild(t);
                if (filas.length > limite) {
                    caja.appendChild(el('button', { type: 'button', class: 'td-btn-texto td-mas', onclick: () => { limite += 300; pintar(); } }, `Mostrar más (${filas.length - limite} restantes)`));
                }
            };
            pintar();
            return caja;
        }

        _matriz(v, ds, r) {
            const m = r.medidas[0];
            const grupos = agregar(ds, r.idx, [v.filas, v.columnas_pivot], [m]);
            const filasV = Array.from(new Set(grupos.map((g) => g.vals[0]))).sort(cmpNatural);
            const colsV = Array.from(new Set(grupos.map((g) => g.vals[1]))).sort(cmpNatural);
            const celda = new Map(grupos.map((g) => [g.vals[0] + '\u0001' + g.vals[1], g.res[0]]));
            const vals = grupos.map((g) => g.res[0]).filter((x) => typeof x === 'number');
            const lo = Math.min(...vals), hi = Math.max(...vals);
            const fondo = (x) => {
                if (typeof x !== 'number' || hi === lo) return '';
                const t = (x - lo) / (hi - lo);
                return 'background:' + SECUENCIAL[Math.min(2, Math.floor(t * 3))] + (t < 0.34 ? '66' : '');
            };
            r.tabla = () => [[v.filas].concat(colsV)].concat(filasV.map((fv) => [fv].concat(colsV.map((cv) => celda.get(fv + '\u0001' + cv) ?? null))));
            const t = el('table', { class: 'td-tabla td-matriz' });
            t.appendChild(el('thead', null, el('tr', null, el('th', { scope: 'col', text: v.filas }), colsV.map((c) => el('th', { scope: 'col', class: 'num', text: String(c) })))));
            const tb = el('tbody');
            filasV.forEach((fv) => tb.appendChild(el('tr', null, el('th', { scope: 'row', text: String(fv) }),
                colsV.map((cv) => { const x = celda.get(fv + '\u0001' + cv); return el('td', { class: 'num', style: fondo(x), text: fmtNum(x ?? null, r.f) }); }))));
            t.appendChild(tb);
            return el('div', { class: 'td-tabla-caja' }, t);
        }

        _texto(v) {
            const caja = el('div', { class: 'td-texto' });
            if (v.titulo) caja.appendChild(el('h3', { class: 'td-tarjeta__titulo', text: v.titulo }));
            String(v.texto || '').split(/\n{2,}/).forEach((par) => {
                const p = el('p');
                par.split(/(\*\*[^*]+\*\*)/).forEach((trozo) => {
                    if (/^\*\*[^*]+\*\*$/.test(trozo)) p.appendChild(el('strong', { text: trozo.slice(2, -2) }));
                    else p.appendChild(document.createTextNode(trozo));
                });
                caja.appendChild(p);
            });
            return caja;
        }
    }

    // ================================================================== Navegación del tablero público
    class Tablero {
        constructor(raiz, cfg) {
            this.raiz = raiz;
            this.cfg = cfg; // {api, base, estructura, cat, pag, observatorio}
            this.cache = new Map();
            this.zonaPagina = raiz.querySelector('[data-td-pagina]');
            this.zonaCab = raiz.querySelector('[data-td-cabecera]');
            this.pagina = new Pagina(this.zonaPagina, {
                base: cfg.base,
                onCambio: (estado) => this._guardarUrl(estado),
            });
            window.addEventListener('popstate', () => this._desdeUrl());
            raiz.addEventListener('click', (e) => {
                const a = e.target.closest('a[data-td-ir]');
                if (!a || e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;
                e.preventDefault();
                const [cat, pag] = a.getAttribute('data-td-ir').split('/');
                this.ir(cat, pag, {}, true);
            });
            this._desdeUrl();
        }

        _desdeUrl() {
            const q = new URLSearchParams(location.search);
            let filtros = {};
            try { filtros = location.hash.startsWith('#f=') ? JSON.parse(decodeURIComponent(location.hash.slice(3))) : {}; } catch (e) { filtros = {}; }
            this.ir(q.get('cat') || '', q.get('pag') || '', filtros, false);
        }

        _buscar(cat, pag) {
            const cats = this.cfg.estructura.categorias;
            const c = cats.find((x) => x.slug === cat);
            if (!c) return null;
            const p = c.paginas.find((x) => x.slug === pag) || c.paginas[0];
            return p ? { c, p } : null;
        }

        ir(cat, pag, filtros, empujar) {
            const hallado = this._buscar(cat, pag);
            this.raiz.classList.toggle('td-en-inicio', !hallado);
            this.raiz.querySelectorAll('[data-td-cat]').forEach((a) => {
                const on = hallado && a.getAttribute('data-td-cat') === hallado.c.slug;
                a.classList.toggle('is-on', !!on);
                if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
            });
            if (!hallado) {
                this.pagina.destruir();
                if (empujar) history.pushState(null, '', '?obs=' + encodeURIComponent(this.cfg.observatorio));
                document.title = this.cfg.tituloDoc;
                return;
            }
            const { c, p } = hallado;
            this.actual = { cat: c.slug, pag: p.slug };
            if (empujar) {
                history.pushState(null, '', '?obs=' + encodeURIComponent(this.cfg.observatorio) + '&cat=' + encodeURIComponent(c.slug) + '&pag=' + encodeURIComponent(p.slug));
                window.scrollTo({ top: this.raiz.offsetTop - 8, behavior: 'smooth' });
            }
            document.title = p.titulo + ' · ' + c.nombre + ' · ' + this.cfg.tituloDoc;
            this._pintarCabecera(c, p);
            this.zonaPagina.innerHTML = '';
            this.zonaPagina.appendChild(el('div', { class: 'td-cargando', role: 'status' }, el('span', { class: 'td-spinner' }), ' Cargando datos…'));
            this._modelo(p.id).then((m) => {
                if (!this.actual || this.actual.pag !== p.slug || this.actual.cat !== c.slug) return;
                this._pintarCabecera(c, p, m);
                this.pagina.mostrar(m, filtros);
                if (typeof this.cfg.onPagina === 'function') this.cfg.onPagina(c, p);
            }).catch(() => {
                this.zonaPagina.innerHTML = '';
                this.zonaPagina.appendChild(el('div', { class: 'td-aviso' }, icono('fa-plug-circle-xmark'), ' No se pudieron cargar los datos. Intente de nuevo en unos minutos.'));
            });
        }

        _modelo(id) {
            if (!this.cache.has(id)) {
                const p = fetch(this.cfg.api + '?pagina=' + id, { headers: { Accept: 'application/json' } })
                    .then((r) => { if (!r.ok) throw new Error(r.status); return r.json(); })
                    .then((j) => j.data);
                p.catch(() => this.cache.delete(id));
                this.cache.set(id, p);
            }
            return this.cache.get(id);
        }

        _guardarUrl(estado) {
            const h = Object.keys(estado).length ? '#f=' + encodeURIComponent(JSON.stringify(estado)) : '';
            history.replaceState(null, '', location.pathname + location.search + h);
        }

        _pintarCabecera(c, p, modelo) {
            const z = this.zonaCab;
            z.innerHTML = '';
            const tabs = el('nav', { class: 'td-paginas', 'aria-label': 'Páginas de ' + c.nombre },
                c.paginas.map((x) => el('a', {
                    href: '?obs=' + encodeURIComponent(this.cfg.observatorio) + '&cat=' + c.slug + '&pag=' + x.slug,
                    'data-td-ir': c.slug + '/' + x.slug, class: 'td-pagina-tab' + (x.slug === p.slug ? ' is-on' : ''),
                    'aria-current': x.slug === p.slug ? 'page' : null,
                }, x.titulo)));
            const meta = [];
            let fuentes = [];
            if (modelo) {
                const ds = Object.entries(modelo.datasets || {});
                const fechas = ds.map(([, d]) => d.actualizado).filter(Boolean).sort();
                if (fechas.length) meta.push(el('span', null, icono('fa-clock-rotate-left'), ' Datos actualizados el ' + fechaLarga(fechas[fechas.length - 1])));
                fuentes = ds;
            }
            const descargas = fuentes.length ? el('details', { class: 'td-descargas' },
                el('summary', null, icono('fa-file-arrow-down'), ' Descargar datos'),
                el('ul', null, fuentes.map(([slug, d]) => el('li', null,
                    el('a', { href: this.cfg.api + '?dataset=' + encodeURIComponent(slug) + '&formato=csv', download: slug + '.csv' }, icono('fa-file-csv'), ' ' + d.nombre),
                    d.fuente ? el('small', { text: d.fuente }) : null)))) : null;
            z.appendChild(el('div', { class: 'td-cab' },
                el('p', { class: 'td-cab__miga' }, el('a', { href: '?obs=' + encodeURIComponent(this.cfg.observatorio), 'data-td-ir': '/' }, 'Tablero'), ' / ', c.nombre),
                el('h2', { class: 'td-cab__titulo', text: p.titulo }),
                p.descripcion ? el('p', { class: 'td-cab__desc', text: p.descripcion }) : null,
                c.paginas.length > 1 ? tabs : null,
                el('div', { class: 'td-cab__meta' }, meta, descargas)));
            if (modelo && modelo.pagina.nota_fuente) {
                z.appendChild(el('p', { class: 'td-fuente' }, icono('fa-circle-info'), ' ', modelo.pagina.nota_fuente));
            }
        }
    }

    global.TD = { Pagina, Tablero, PALETA, fmtNum, cmpNatural, crearConjunto, cargarMapa };
})(window);
