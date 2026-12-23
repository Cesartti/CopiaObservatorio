/* Explorador de los mapas del motor ETL: filtro por municipio y por fechas,
 * reproducción año a año, ficha del municipio y tablas desplegables.
 *
 * Cada pestaña lo declara dentro de EtlMapa({ explorar: { capas: { nombre: {
 *     titulo, uno, varios,        // textos
 *     explica,                    // qué es, en palabras sencillas
 *     fecha: fn(props) -> 'AAAA-MM-DD' | 'AAAA' | null,
 *     ha:    fn(props) -> número,
 *     columnas: [['Encabezado', 'propiedad' | fn(props)]]
 * } } } });
 */
(function () {
    'use strict';

    var ALIAS = { 'VILLA DE LEIVA': 'VILLA DE LEYVA', 'GUICAN DE LA SIERRA': 'GUICAN',
                  'LABRANZAGRANDE': 'LABRANZA GRANDE', 'PISVA': 'PISBA' };
    var MESES = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    function norma(s) {
        var n = String(s || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase()
            .replace(/[^A-Z ]/g, '').trim();
        return ALIAS[n] || n;
    }
    function esc(v) { return window.EtlMapa.esc(v); }
    function num(v) { return Math.round(Number(v) || 0).toLocaleString('es-CO'); }
    function nombreMun(s) { return window.EtlMapa.titulo(s); }

    /* ---------------------------------------------- geometría sencilla */
    function dentro(anillo, x, y) {
        var c = false;
        for (var i = 0, j = anillo.length - 1; i < anillo.length; j = i++) {
            var a = anillo[i], b = anillo[j];
            if ((a[1] > y) !== (b[1] > y) && x < (b[0] - a[0]) * (y - a[1]) / (b[1] - a[1]) + a[0]) { c = !c; }
        }
        return c;
    }
    function caja(pts) {
        var c = [180, 90, -180, -90];
        pts.forEach(function (p) {
            if (p[0] < c[0]) { c[0] = p[0]; } if (p[1] < c[1]) { c[1] = p[1]; }
            if (p[0] > c[2]) { c[2] = p[0]; } if (p[1] > c[3]) { c[3] = p[1]; }
        });
        return c;
    }
    function cruzan(a, b) { return a[0] <= b[2] && b[0] <= a[2] && a[1] <= b[3] && b[1] <= a[3]; }

    // Puntos cada ~500 m: una línea recta larga puede cruzar un municipio sin tener vértices en él.
    function densa(linea) {
        var out = linea.length ? [linea[0]] : [];
        for (var i = 1; i < linea.length; i++) {
            var a = linea[i - 1], b = linea[i];
            var n = Math.max(1, Math.ceil(Math.hypot(b[0] - a[0], b[1] - a[1]) / 0.005));
            for (var k = 1; k <= n; k++) { out.push([a[0] + (b[0] - a[0]) * k / n, a[1] + (b[1] - a[1]) * k / n]); }
        }
        return out;
    }

    // Anillos exteriores y vértices de cualquier geometría GeoJSON.
    function partes(g) {
        var anillos = [], puntos = [];
        if (!g) { return { anillos: anillos, puntos: puntos }; }
        if (g.type === 'Point') { puntos.push(g.coordinates); }
        else if (g.type === 'MultiPoint') { puntos = g.coordinates; }
        else if (g.type === 'LineString') { puntos = densa(g.coordinates); }
        else if (g.type === 'MultiLineString') { g.coordinates.forEach(function (l) { puntos = puntos.concat(densa(l)); }); }
        else if (g.type === 'Polygon') { anillos.push(g.coordinates[0]); }
        else if (g.type === 'MultiPolygon') { g.coordinates.forEach(function (p) { anillos.push(p[0]); }); }
        anillos.forEach(function (a) { puntos = puntos.concat(a); });
        return { anillos: anillos, puntos: puntos };
    }

    function municipiosBase() {
        return boyacaData.features.map(function (f) {
            var p = partes(f.geometry), pts = p.puntos;
            var cx = 0, cy = 0;
            pts.forEach(function (q) { cx += q[0]; cy += q[1]; });
            cx /= pts.length; cy /= pts.length;
            // Puntos de muestra un poco hacia adentro, para no contar a los vecinos.
            var muestra = pts.map(function (q) { return [q[0] + (cx - q[0]) * 0.12, q[1] + (cy - q[1]) * 0.12]; });
            muestra.push([cx, cy]);
            return { dane: f.properties.id, nombre: nombreMun(f.properties.name), anillos: p.anillos,
                     caja: caja(pts), muestra: muestra, feature: f };
        });
    }

    function Explorador(cfg, st) {
        var defs = cfg.explorar.capas, nombres = Object.keys(defs);
        var munis = null, porNombre = {}, porDane = {};
        var sel = { dane: '', desde: '', hasta: '', timer: null };
        var caja_ = null, contorno = null;

        function codigos(f) {
            if (f._danes) { return f._danes; }
            var p = f.properties, out = [];
            var texto = p.municipios || p.municipio;
            if (p.dane && porDane[p.dane]) { out = [p.dane]; }
            else if (texto) {
                String(texto).split(',').forEach(function (n) {
                    var d = porNombre[norma(n)];
                    if (d && out.indexOf(d) === -1) { out.push(d); }
                });
            } else {
                // Sin nombre de municipio: se cruza la geometría con los límites.
                var g = partes(f.geometry);
                if (g.puntos.length) {
                    var cg = caja(g.puntos);
                    munis.forEach(function (m) {
                        if (!cruzan(cg, m.caja)) { return; }
                        var toca = g.puntos.some(function (q) {
                            return m.anillos.some(function (a) { return dentro(a, q[0], q[1]); });
                        }) || g.anillos.some(function (a) {
                            return m.muestra.some(function (q) { return dentro(a, q[0], q[1]); });
                        });
                        if (toca) { out.push(m.dane); }
                    });
                }
            }
            f._danes = out;
            return out;
        }

        function fechaDe(nombre, f) {
            var fn = defs[nombre].fecha;
            var v = fn ? fn(f.properties) : null;
            return v ? String(v) : '';
        }
        function enFechas(nombre, f) {
            if (!defs[nombre].fecha || (!sel.desde && !sel.hasta)) { return true; }
            var v = fechaDe(nombre, f);
            if (!v) { return false; }
            var v1 = v.length === 4 ? v + '-12-31' : v, v0 = v.length === 4 ? v + '-01-01' : v;
            return (!sel.desde || v1 >= sel.desde) && (!sel.hasta || v0 <= sel.hasta);
        }
        function enMunicipio(f) { return !sel.dane || codigos(f).indexOf(sel.dane) !== -1; }

        function lista(nombre) {
            var d = st.datos[nombre];
            return d ? d.features.filter(function (f) { return enMunicipio(f) && enFechas(nombre, f); }) : [];
        }

        /* ------------------------------------------------------ controles */
        function crear() {
            var mapa = document.getElementById(cfg.mapa);
            var arriba = document.createElement('div');
            arriba.className = 'exp-filtros';
            var opciones = munis.slice().sort(function (a, b) { return a.nombre.localeCompare(b.nombre, 'es'); })
                .map(function (m) { return '<option value="' + m.dane + '">' + esc(m.nombre) + '</option>'; }).join('');
            var hayFechas = nombres.some(function (n) { return defs[n].fecha; });
            arriba.innerHTML = '<div class="exp-fila"><label>Municipio <select class="form-select form-select-sm" data-x="mun">'
                + '<option value="">Todo Boyacá</option>' + opciones + '</select></label>'
                + (hayFechas
                    ? '<label>Desde <input type="date" class="form-control form-control-sm" data-x="desde"></label>'
                      + '<label>Hasta <input type="date" class="form-control form-control-sm" data-x="hasta"></label>'
                      + '<span class="exp-rapidos"><button type="button" data-r="30">Último mes</button>'
                      + '<button type="button" data-r="365">Último año</button>'
                      + '<button type="button" data-r="1826">Últimos 5 años</button>'
                      + '<button type="button" data-r="">Todo</button></span>'
                      + '<button type="button" class="btn btn-sm btn-success" data-x="play">▶ Reproducir año a año</button>'
                    : '')
                + '</div><div class="exp-kpis" data-x="kpis" aria-live="polite"></div>';
            mapa.parentNode.insertBefore(arriba, mapa);

            caja_ = document.createElement('div');
            caja_.className = 'exp-panel';
            var despues = mapa.nextElementSibling && mapa.nextElementSibling.classList.contains('etl-leyenda')
                ? mapa.nextElementSibling : mapa;
            despues.parentNode.insertBefore(caja_, despues.nextSibling);

            var q = function (x) { return arriba.querySelector('[data-x="' + x + '"]'); };
            q('mun').addEventListener('change', function () { elegir(this.value); });
            if (hayFechas) {
                q('desde').addEventListener('change', function () { detener(); sel.desde = this.value; aplicar(); });
                q('hasta').addEventListener('change', function () { detener(); sel.hasta = this.value; aplicar(); });
                arriba.querySelectorAll('[data-r]').forEach(function (b) {
                    b.addEventListener('click', function () {
                        detener();
                        var d = b.getAttribute('data-r');
                        sel.hasta = '';
                        sel.desde = d ? new Date(Date.now() - d * 86400000).toISOString().slice(0, 10) : '';
                        ponerFechas();
                        aplicar();
                    });
                });
                q('play').addEventListener('click', reproducir);
            }
            caja_.addEventListener('click', function (e) {
                var b = e.target.closest('[data-mun]');
                if (b) { elegir(b.getAttribute('data-mun')); arriba.scrollIntoView({ behavior: 'smooth' }); return; }
                var a = e.target.closest('[data-rango]');
                if (a) {
                    detener();
                    var r = a.getAttribute('data-rango').split('|');
                    sel.desde = r[0]; sel.hasta = r[1];
                    ponerFechas(); aplicar();
                }
            });
            st.arriba = arriba;
        }

        function ponerFechas() {
            var d = st.arriba.querySelector('[data-x="desde"]'), h = st.arriba.querySelector('[data-x="hasta"]');
            if (d) { d.value = sel.desde; h.value = sel.hasta; }
        }

        function elegir(dane) {
            sel.dane = dane;
            st.arriba.querySelector('[data-x="mun"]').value = dane;
            if (contorno) { st.mapa.removeLayer(contorno); contorno = null; }
            if (dane) {
                var m = munis.filter(function (x) { return x.dane === dane; })[0];
                contorno = L.geoJSON(m.feature, { interactive: false, style: { color: '#dc2626', weight: 3, fill: false } }).addTo(st.mapa);
                st.mapa.fitBounds(contorno.getBounds(), { maxZoom: 12, padding: [20, 20] });
            } else {
                st.mapa.setView([5.75, -73.4], 8);
            }
            aplicar();
        }

        function anos() {
            var a = [];
            nombres.forEach(function (n) {
                if (!defs[n].fecha || !st.datos[n]) { return; }
                st.datos[n].features.forEach(function (f) {
                    var v = fechaDe(n, f).slice(0, 4);
                    if (v && enMunicipio(f)) { a.push(+v); }
                });
            });
            return a.length ? [Math.min.apply(null, a), Math.max.apply(null, a)] : null;
        }

        function detener() {
            if (sel.timer) { clearInterval(sel.timer); sel.timer = null; }
            var b = st.arriba && st.arriba.querySelector('[data-x="play"]');
            if (b) { b.textContent = '▶ Reproducir año a año'; }
        }

        function reproducir() {
            if (sel.timer) { detener(); return; }
            var r = anos();
            if (!r) { return; }
            var y = r[0], b = st.arriba.querySelector('[data-x="play"]');
            b.textContent = '❚❚ Pausar';
            var salto = Math.max(1, Math.ceil((r[1] - r[0]) / 60)), ultimo = false;
            var paso = function () {
                if (ultimo) { detener(); return; }
                if (y >= r[1]) { y = r[1]; ultimo = true; }
                // Acumulado: lo que ya estaba registrado hasta ese año.
                sel.desde = ''; sel.hasta = y + '-12-31';
                ponerFechas(); aplicar();
                y += salto;
            };
            paso();
            sel.timer = setInterval(paso, 800);
        }

        /* ---------------------------------------------------------- dibujo */
        function tabla(nombre, filas) {
            var def = defs[nombre], tope = 200;
            if (!filas.length) { return '<p class="exp-vacio">Sin registros con este filtro.</p>'; }
            var cab = def.columnas.map(function (c) { return '<th>' + esc(c[0]) + '</th>'; }).join('');
            var cuerpo = filas.slice(0, tope).map(function (f) {
                return '<tr>' + def.columnas.map(function (c) {
                    var v = typeof c[1] === 'function' ? c[1](f.properties) : f.properties[c[1]];
                    return '<td>' + esc(v === null || v === undefined || v === 'None' ? '—' : v) + '</td>';
                }).join('') + '</tr>';
            }).join('');
            return '<div class="table-responsive"><table class="table table-sm exp-tabla"><thead><tr>' + cab
                + '</tr></thead><tbody>' + cuerpo + '</tbody></table></div>'
                + (filas.length > tope ? '<p class="exp-vacio">Se muestran ' + tope + ' de ' + num(filas.length)
                    + '. Elija un municipio o un rango de fechas para ver menos.</p>' : '');
        }

        // Barras de registros por año, mes o día, según el rango que se mire.
        function historia(nombre) {
            var def = defs[nombre], d = st.datos[nombre];
            if (!def.fecha || !d) { return ''; }
            var fechas = d.features.filter(function (f) { return enMunicipio(f) && enFechas(nombre, f); })
                .map(function (f) { return fechaDe(nombre, f); }).filter(Boolean).sort();
            if (!fechas.length) { return ''; }
            var completas = fechas[0].length === 10;
            var ini = sel.desde || fechas[0], fin = sel.hasta || fechas[fechas.length - 1];
            var dias = (new Date(fin.slice(0, 10)) - new Date(ini.slice(0, 10))) / 86400000;
            var largo = !completas || dias > 800 ? 4 : (dias > 70 ? 7 : 10);
            var cuenta = {};
            fechas.forEach(function (v) { var k = v.slice(0, largo); cuenta[k] = (cuenta[k] || 0) + 1; });
            var claves = Object.keys(cuenta).sort();
            var decadas = largo === 4 && +fechas[fechas.length - 1].slice(0, 4) - +fechas[0].slice(0, 4) > 80;
            if (decadas) {
                largo = 3;
                cuenta = {};
                fechas.forEach(function (v) { var k = v.slice(0, 3); cuenta[k] = (cuenta[k] || 0) + 1; });
                claves = [];
                for (var x = +fechas[0].slice(0, 3); x <= +fechas[fechas.length - 1].slice(0, 3); x++) { claves.push(String(x)); }
            }
            if (largo === 4) {
                claves = [];
                for (var y = +fechas[0].slice(0, 4); y <= +fechas[fechas.length - 1].slice(0, 4); y++) { claves.push(String(y)); }
            }
            var max = Math.max.apply(null, claves.map(function (k) { return cuenta[k] || 0; }));
            var etq = function (k) {
                if (largo === 3) { return 'años ' + k + '0'; }
                return largo === 4 ? k : (largo === 7 ? MESES[+k.slice(5) - 1] + ' ' + k.slice(2, 4) : k.slice(8) + ' ' + MESES[+k.slice(5, 7) - 1]);
            };
            var barras = claves.map(function (k) {
                var n = cuenta[k] || 0;
                var r = largo === 3 ? k + '0-01-01|' + k + '9-12-31' : largo === 4 ? k + '-01-01|' + k + '-12-31' : (largo === 7 ? k + '-01|' + k + '-31' : k + '|' + k);
                return '<button type="button" class="exp-barra" data-rango="' + r + '" title="' + etq(k) + ': ' + n + '">'
                    + '<span style="height:' + (n ? Math.max(n / max * 100, 4) : 0) + '%"></span></button>';
            }).join('');
            return '<figure class="exp-hist"><figcaption>' + esc(def.titulo) + ' por ' + (largo === 3 ? 'década' : largo === 4 ? 'año' : (largo === 7 ? 'mes' : 'día'))
                + ' · máximo ' + num(max) + '</figcaption><div class="exp-barras">' + barras + '</div><div class="exp-eje"><span>'
                + etq(claves[0]) + '</span><span>Toque una barra para ver ese periodo en el mapa</span><span>'
                + etq(claves[claves.length - 1]) + '</span></div></figure>';
        }

        function porMunicipios() {
            var tot = {};
            nombres.forEach(function (n) {
                lista(n).forEach(function (f) {
                    codigos(f).forEach(function (d) {
                        tot[d] = tot[d] || {};
                        tot[d][n] = (tot[d][n] || 0) + 1;
                    });
                });
            });
            var filas = munis.filter(function (m) { return tot[m.dane]; }).sort(function (a, b) {
                return (tot[b.dane][nombres[0]] || 0) - (tot[a.dane][nombres[0]] || 0) || a.nombre.localeCompare(b.nombre, 'es');
            });
            var sin = munis.length - filas.length;
            return '<details class="exp-det"><summary>Comparar los municipios (' + filas.length + ' con registros)</summary>'
                + '<div class="table-responsive"><table class="table table-sm exp-tabla"><thead><tr><th>Municipio</th>'
                + nombres.map(function (n) { return '<th class="text-end">' + esc(defs[n].titulo) + '</th>'; }).join('')
                + '</tr></thead><tbody>' + filas.map(function (m) {
                    return '<tr><td><button type="button" class="exp-link" data-mun="' + m.dane + '">' + esc(m.nombre) + '</button></td>'
                        + nombres.map(function (n) { return '<td class="text-end">' + num(tot[m.dane][n] || 0) + '</td>'; }).join('') + '</tr>';
                }).join('') + '</tbody></table></div>'
                + (sin ? '<p class="exp-vacio">' + sin + ' municipios no tienen registros con este filtro.</p>' : '')
                + '</details>';
        }

        function dibujar() {
            var m = sel.dane ? munis.filter(function (x) { return x.dane === sel.dane; })[0] : null;
            var kpis = nombres.map(function (n) {
                var filas = lista(n), def = defs[n];
                var ha = def.ha ? filas.reduce(function (s, f) { return s + (Number(def.ha(f.properties)) || 0); }, 0) : 0;
                return '<div><b>' + num(filas.length) + '</b><span>' + esc(filas.length === 1 ? def.uno : def.varios)
                    + (ha ? ' · ' + num(ha) + ' ha' : '') + '</span></div>';
            }).join('');
            var periodo = sel.desde || sel.hasta
                ? ' · ' + (sel.desde ? 'desde ' + sel.desde.split('-').reverse().join('/') : '')
                  + (sel.hasta ? ' hasta ' + sel.hasta.split('-').reverse().join('/') : '') : '';
            st.arriba.querySelector('[data-x="kpis"]').innerHTML = '<p>' + esc(m ? m.nombre : 'Todo Boyacá') + periodo + '</p>' + kpis;

            var html = '';
            if (m && cfg.explorar.ficha) { html += '<div class="exp-ficha">' + cfg.explorar.ficha(m.dane, st.datos) + '</div>'; }
            html += nombres.map(historia).join('');
            html += '<h6 class="exp-titulo">' + (m ? 'Detalle de ' + esc(m.nombre) : 'Detalle de los registros') + '</h6>';
            html += nombres.map(function (n) {
                var def = defs[n], filas = lista(n);
                return '<details class="exp-det"><summary>' + esc(def.titulo) + ' (' + num(filas.length) + ')</summary>'
                    + '<p class="exp-explica">' + esc(def.explica) + '</p>' + tabla(n, filas) + '</details>';
            }).join('');
            if (!m) { html += porMunicipios(); }
            var abiertas = [];
            caja_.querySelectorAll('details').forEach(function (d, i) { if (d.open) { abiertas.push(i); } });
            caja_.innerHTML = html;
            caja_.querySelectorAll('details').forEach(function (d, i) { if (abiertas.indexOf(i) !== -1) { d.open = true; } });
        }

        function aplicar() {
            st.refiltrar(function (nombre, f) {
                if (!defs[nombre]) { return true; }
                return enMunicipio(f) && enFechas(nombre, f);
            });
            dibujar();
        }

        this.iniciar = function () {
            munis = municipiosBase();
            munis.forEach(function (m) { porNombre[norma(m.nombre)] = m.dane; porDane[m.dane] = m.nombre; });
            crear();
            var pendientes = nombres.length;
            st.arriba.querySelector('[data-x="kpis"]').innerHTML = '<p>Cargando el detalle…</p>';
            nombres.forEach(function (n) {
                st.pedir(n, function () { if (--pendientes === 0) { aplicar(); } });
            });
        };
    }

    window.EtlExplorar = Explorador;
})();
