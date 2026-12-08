/**
 * Mapa común de las fuentes del motor ETL (api/v1/capas.php).
 *
 * Cada pestaña declara sus capas (estilo, símbolo de punto y ventana
 * emergente) y este módulo se encarga del resto: cargar Leaflet y los
 * límites municipales solo cuando se abre la pestaña, pedir cada capa a la
 * API la primera vez que se prende, atenuar lo que queda fuera de Boyacá y
 * mantener el orden de dibujo.
 *
 *   EtlMapa({
 *     mapa: 'idDelDiv', boton: '[data-bs-target="#p-…"]', hash: 'ancla',
 *     fuente: 'anh_geovisor', interruptores: '#idGrupoDeCasillas',
 *     orden: ['areas', 'pozos'],
 *     capas: { areas: { estilo: fn(feature), popup: fn(props) },
 *              pozos: { punto: fn(feature, latlng), popup: fn(props) },
 *              otra: { fuente: 'anm_mineria', capa: 'titulos', … } }   // capa de otra fuente
 *   });
 */
(function () {
    'use strict';

    function cargarScript(src, cb) {
        var s = document.createElement('script'); s.src = src; s.onload = cb; document.head.appendChild(s);
    }

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function titulo(s) {
        return String(s || '').toLowerCase()
            .replace(/(^|[\s(\/-])([a-záéíóúñü])/g, function (m, a, b) { return a + b.toUpperCase(); })
            .replace(/\s(De|Del|La|Las|Los|Y|E)\s/g, function (m) { return m.toLowerCase(); });
    }

    function fila(etq, v) { return v == null || v === '' ? '' : '<div>' + etq + ': ' + esc(v) + '</div>'; }

    function numero(v) { return Number(v || 0).toLocaleString('es-CO'); }

    function EtlMapa(cfg) {
        var st = { mapa: null, capas: {}, cargando: {} };
        var api = 'api/v1/capas.php?fuente=' + encodeURIComponent(cfg.fuente) + '&capa=';
        var orden = cfg.orden || Object.keys(cfg.capas);

        function capaLeaflet(nombre, geo) {
            var def = cfg.capas[nombre];
            var op = {
                onEachFeature: function (f, l) {
                    if (def.popup) { l.bindPopup('<div class="etl-pop">' + def.popup(f.properties) + '</div>'); }
                }
            };
            if (def.estilo) { op.style = def.estilo; }
            if (def.punto) { op.pointToLayer = def.punto; }
            return L.geoJSON(geo, op);
        }

        function reordenar() {
            orden.forEach(function (n) {
                var c = st.capas[n];
                if (c && st.mapa.hasLayer(c) && c.bringToFront) { c.bringToFront(); }
            });
        }

        function casilla(nombre) {
            return cfg.interruptores ? document.querySelector(cfg.interruptores + ' input[data-capa="' + nombre + '"]') : null;
        }

        function mostrar(nombre, visible) {
            if (!st.mapa) { return; }
            if (!visible) {
                if (st.capas[nombre]) { st.mapa.removeLayer(st.capas[nombre]); }
                return;
            }
            if (st.capas[nombre]) { st.capas[nombre].addTo(st.mapa); reordenar(); return; }
            if (st.cargando[nombre]) { return; }
            st.cargando[nombre] = true;
            var def = cfg.capas[nombre] || {};
            fetch(def.fuente || def.capa
                ? 'api/v1/capas.php?fuente=' + encodeURIComponent(def.fuente || cfg.fuente) + '&capa=' + encodeURIComponent(def.capa || nombre)
                : api + encodeURIComponent(nombre))
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    st.cargando[nombre] = false;
                    if (!j.data) { return; }
                    st.capas[nombre] = capaLeaflet(nombre, j.data);
                    var chk = casilla(nombre);
                    if (!chk || chk.checked) { st.capas[nombre].addTo(st.mapa); reordenar(); }
                })
                .catch(function () { st.cargando[nombre] = false; });
        }

        function mascara() {
            st.mapa.createPane('etlMascara');
            var pane = st.mapa.getPane('etlMascara');
            pane.style.zIndex = 450;
            pane.style.pointerEvents = 'none';
            fetch(api + 'limite').then(function (r) { return r.json(); }).then(function (j) {
                var anillos = j.data && j.data.geometry ? j.data.geometry.coordinates : null;
                if (!anillos) { return; }
                var huecos = anillos.map(function (a) { return a.map(function (c) { return [c[1], c[0]]; }); });
                var rend = L.svg({ pane: 'etlMascara' });
                L.polygon([[[-90, -180], [-90, 180], [90, 180], [90, -180]]].concat(huecos), {
                    pane: 'etlMascara', renderer: rend, interactive: false,
                    stroke: false, fillColor: '#f8fafc', fillOpacity: 0.62
                }).addTo(st.mapa);
                L.polygon(huecos, {
                    pane: 'etlMascara', renderer: rend, interactive: false,
                    color: '#0f172a', weight: 2, fill: false
                }).addTo(st.mapa);
            }).catch(function () {});
        }

        function construir() {
            if (st.mapa) { return; }
            st.mapa = L.map(cfg.mapa, { scrollWheelZoom: false, preferCanvas: true }).setView([5.75, -73.4], 8);
            // Mismo fondo que los demás mapas del sitio, con OpenStreetMap de respaldo.
            var fondo = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 16, attribution: 'Esri, HERE, Garmin, &copy; OpenStreetMap · Datos: ' + (cfg.atribucion || 'entidad fuente')
            });
            var respaldo = false;
            fondo.on('tileerror', function () {
                if (respaldo) { return; }
                respaldo = true;
                st.mapa.removeLayer(fondo);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18, attribution: '&copy; OpenStreetMap · Datos: ' + (cfg.atribucion || 'entidad fuente')
                }).addTo(st.mapa);
            });
            fondo.addTo(st.mapa);
            mascara();
            if (typeof boyacaData !== 'undefined') {
                var lim = L.geoJSON(boyacaData, {
                    style: { color: '#334155', weight: 0.7, fill: false, opacity: 0.6 },
                    interactive: false
                }).addTo(st.mapa);
                st.mapa.fitBounds(lim.getBounds(), { padding: [10, 10] });
            }
            Object.keys(cfg.capas).forEach(function (n) {
                var chk = casilla(n);
                if (chk) {
                    chk.addEventListener('change', function () { mostrar(n, chk.checked); });
                    if (chk.checked) { mostrar(n, true); }
                } else if (cfg.capas[n].visible !== false) {
                    mostrar(n, true);
                }
            });
        }

        function iniciar() {
            if (st.mapa) { setTimeout(function () { st.mapa.invalidateSize(); }, 60); return; }
            var conLimites = function () {
                if (typeof boyacaData !== 'undefined') { construir(); return; }
                cargarScript('assets/js/boyaca_low.js', construir);
            };
            if (typeof L === 'undefined') {
                if (!document.querySelector('link[href*="leaflet@1.9.4"]')) {
                    var css = document.createElement('link');
                    css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(css);
                }
                cargarScript('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', conLimites);
            } else {
                conLimites();
            }
        }

        // El mapa se arma solo cuando se abre la pestaña (o si se llega con su ancla).
        var boton = document.querySelector(cfg.boton);
        if (boton) { boton.addEventListener('shown.bs.tab', iniciar); }
        window.addEventListener('load', function () {
            if (cfg.hash && location.hash === '#' + cfg.hash && boton && window.bootstrap) {
                bootstrap.Tab.getOrCreateInstance(boton).show();
            }
        });
        return st;
    }

    EtlMapa.esc = esc;
    EtlMapa.titulo = titulo;
    EtlMapa.fila = fila;
    EtlMapa.numero = numero;
    window.EtlMapa = EtlMapa;
})();
