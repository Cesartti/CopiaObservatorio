/* Micrositio de Seguridad y Convivencia: pestañas de tablero, filtros y descargas. */
(function () {
    var $ = function (s) { return document.querySelector(s); };
    var $$ = function (s) { return Array.prototype.slice.call(document.querySelectorAll(s)); };
    var normal = function (s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim(); };

    // Cada tablero externo se carga solo cuando se abre su pestaña.
    document.addEventListener('shown.bs.tab', function (e) {
        var f = $((e.target.getAttribute('data-bs-target') || '#x') + ' iframe[data-src]');
        if (f) { f.src = f.getAttribute('data-src'); f.removeAttribute('data-src'); }
    });

    // Sección visible resaltada en el menú.
    var enlaces = $$('.sg-nav a');
    function marcar() {
        var actual = null;
        enlaces.forEach(function (a) {
            var s = $(a.getAttribute('href'));
            if (s && s.getBoundingClientRect().top < 140) actual = a;
        });
        enlaces.forEach(function (a) { a.classList.toggle('active', a === actual); });
    }
    window.addEventListener('scroll', marcar, { passive: true });
    marcar();

    // Hoja de vida: texto, estado y categoría.
    var categoria = '';
    function filtrar() {
        var q = normal($('#sgBuscar').value), estado = $('#sgEstado').value, n = 0;
        $$('.sg-tabla tbody tr').forEach(function (tr) {
            var ver = (!q || tr.dataset.texto.indexOf(q) >= 0) && (!estado || tr.dataset.estado === estado)
                && (!categoria || tr.dataset.cat === categoria);
            tr.hidden = !ver;
            if (ver) n++;
        });
        $('#sgConteo').textContent = n + ' indicadores' + (categoria ? ' de ' + categoria : '');
    }
    $('#sgBuscar').addEventListener('input', filtrar);
    $('#sgEstado').addEventListener('change', filtrar);
    $$('[data-filtro]').forEach(function (b) {
        b.addEventListener('click', function () {
            categoria = b.dataset.filtro;
            $$('.sg-filtro').forEach(function (x) { x.classList.toggle('active', x.dataset.filtro === categoria); });
            filtrar();
            $('#hojavida').scrollIntoView();
        });
    });

    // Descargas generadas en el navegador.
    function bajar(nombre, texto, tipo) {
        var a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([texto], { type: tipo }));
        a.download = nombre;
        a.click();
        setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
    }
    var celda = function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; };
    $$('[data-hoja]').forEach(function (b) {
        b.addEventListener('click', function () {
            var filas = JSON.parse($('#sgHoja').textContent);
            if (b.dataset.hoja === 'json') {
                bajar('seguridad_hoja_de_vida.json', JSON.stringify(filas, null, 2), 'application/json');
                return;
            }
            var campos = Object.keys(filas[0] || {});
            var csv = [campos.join(';')].concat(filas.map(function (f) {
                return campos.map(function (c) { return celda(f[c]); }).join(';');
            })).join('\r\n');
            bajar('seguridad_hoja_de_vida.csv', '\ufeff' + csv, 'text/csv;charset=utf-8');
        });
    });
    var serie = $('#sgSerie');
    function enlazar() { $('#sgSerieCsv').href = 'indicador/' + serie.value + '/1.csv'; }
    serie.addEventListener('change', enlazar);
    enlazar();
    $('#sgSerieJson').addEventListener('click', function () {
        var id = serie.value;
        fetch('indicador/' + id + '/1.csv').then(function (r) {
            if (!r.ok) throw new Error(r.status);
            return r.text();
        }).then(function (t) {
            var lineas = t.replace(/^\ufeff/, '').trim().split(/\r?\n/).map(function (l) {
                return (l.match(/("([^"]|"")*"|[^,]*)(,|$)/g) || []).map(function (c) {
                    return c.replace(/,$/, '').replace(/^"|"$/g, '').replace(/""/g, '"');
                });
            });
            var campos = lineas.shift().filter(function (c) { return c !== ''; });
            var datos = lineas.map(function (l) {
                var o = {};
                campos.forEach(function (c, i) { o[c] = l[i] || ''; });
                return o;
            });
            bajar('indicador_' + id + '.json', JSON.stringify(datos, null, 2), 'application/json');
        }).catch(function () { window.alert('No fue posible descargar la serie.'); });
    });
})();
