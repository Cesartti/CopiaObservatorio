/* Recorrido en el tiempo del mapa del agua y ficha por municipio.
 *
 * El mapa (include/fenomenos-tab.php) pinta; este archivo decide QUÉ periodo y
 * QUÉ municipio se están viendo. Cada periodo ("paso") guarda las semanas de
 * VHI que promedia y los días de focos de calor que suma.
 */
window.FenRecorrido = (function () {
    'use strict';

    var MESES = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
                 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    var ctx, agua, emergencias = null;

    function $(id) { return document.getElementById(id); }
    function iso(d) { return d.toISOString().slice(0, 10); }
    function fecha(s) { return new Date(s + 'T12:00:00Z'); }
    function sumarDias(s, n) { return iso(new Date(fecha(s).getTime() + n * 86400000)); }
    function corta(s) {
        var f = fecha(s);
        return f.getUTCDate() + ' ' + MESES[f.getUTCMonth()].slice(0, 3) + ' ' + f.getUTCFullYear();
    }
    function esc(t) {
        return String(t).replace(/[&<>"]/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
        });
    }

    // Qué significa cada categoría del estudio del IDEAM, en palabras sencillas.
    function explicaAgua(cat) {
        if (/seca\s*-\s*h/i.test(cat)) { return 'Puede faltar agua tanto en temporada seca como en temporada de lluvias.'; }
        if (/seca/i.test(cat)) { return 'El riesgo de que falte agua aparece en la temporada seca.'; }
        if (/h[uú]meda/i.test(cat)) { return 'El riesgo de que falte agua aparece en la temporada de lluvias.'; }
        return 'El estudio no registra afectación por desabastecimiento.';
    }
    function lecturaVhi(v) {
        if (v === null) { return 'sin dato'; }
        if (v < 20) { return 'sequía severa'; }
        if (v < 40) { return 'estrés moderado'; }
        if (v < 60) { return 'condición favorable'; }
        return 'vegetación vigorosa';
    }

    /* ---------------------------------------------------------- series */
    function fechasVhi() { return agua.hist ? agua.hist.vhi.fechas : []; }

    // VHI de un municipio en un paso: promedio de las semanas que abarca.
    function vhiPaso(paso, dane) {
        var s = agua.hist && agua.hist.vhi.municipios[dane];
        if (!s) { return null; }
        var suma = 0, n = 0;
        paso.semanas.forEach(function (i) {
            if (s[i] !== null && s[i] !== undefined) { suma += s[i]; n++; }
        });
        return n ? Math.round(suma / n) : null;
    }

    function municipiosVisibles() {
        var todos = Object.keys(ctx.provincias);
        if (agua.municipio) { return [agua.municipio]; }
        if (!agua.provincia) { return todos; }
        return todos.filter(function (d) { return ctx.provincias[d].provincia === agua.provincia; });
    }

    function focosPaso(paso, danes) {
        var dias = agua.calor && agua.calor.dias, total = 0;
        if (!dias) { return 0; }
        paso.dias.forEach(function (d) {
            var m = dias[d];
            if (!m) { return; }
            danes.forEach(function (dane) { total += m[dane] || 0; });
        });
        return total;
    }

    function limites() {
        var f = fechasVhi(), fin = f[f.length - 1] || iso(new Date()), ini = f[0] || fin;
        if (agua.calor && agua.calor.dias) {
            // Los focos llegan más atrás que el índice de sequía y también más adelante.
            var d = Object.keys(agua.calor.dias).sort();
            if (d.length && d[d.length - 1] > fin) { fin = d[d.length - 1]; }
            if (d.length && d[0] < ini) { ini = d[0]; }
        }
        var rango = $('aguaRango').value;
        if (rango === 'fechas') {
            var a = $('aguaDesde').value || ini, b = $('aguaHasta').value || fin;
            if (a > b) { var t = a; a = b; b = t; }
            return { desde: a < ini ? ini : a, hasta: b > fin ? fin : b };
        }
        if (rango === 'todo') { return { desde: ini, hasta: fin }; }
        var desde = sumarDias(fin, -(parseInt(rango, 10) - 1));
        return { desde: desde < ini ? ini : desde, hasta: fin };
    }

    function construirPasos() {
        var f = fechasVhi(), pasos = [], lim = limites(), gran = $('aguaPaso').value;
        if (!f.length) { return pasos; }
        // Última semana de VHI publicada hasta ese día; ninguna antes de la primera.
        function semanaDe(dia) {
            var idx = -1;
            for (var i = 0; i < f.length && f[i] <= dia; i++) { idx = i; }
            return idx < 0 ? [] : [idx];
        }
        if (gran === 'dia') {
            for (var d = lim.desde; d <= lim.hasta; d = sumarDias(d, 1)) {
                pasos.push({ dias: [d], semanas: semanaDe(d), etiqueta: corta(d), corte: d });
            }
        } else if (gran === 'mes') {
            var mes = lim.desde.slice(0, 7);
            while (mes <= lim.hasta.slice(0, 7)) {
                var y = +mes.slice(0, 4), mm = +mes.slice(5, 7);
                var ultimo = new Date(Date.UTC(y, mm, 0)).getUTCDate(), dias = [], semanas = [];
                for (var k = 1; k <= ultimo; k++) { dias.push(mes + '-' + (k < 10 ? '0' : '') + k); }
                f.forEach(function (s, i) { if (s.slice(0, 7) === mes) { semanas.push(i); } });
                if (!semanas.length && mes >= f[0].slice(0, 7)) { semanas = semanaDe(mes + '-' + ultimo); }
                pasos.push({ dias: dias, semanas: semanas, etiqueta: MESES[mm - 1] + ' de ' + y, corte: mes + '-' + ultimo });
                mes = mm === 12 ? (y + 1) + '-01' : y + '-' + (mm < 9 ? '0' : '') + (mm + 1);
            }
        } else {
            // Los cortes son las semanas publicadas por la NOAA (se realinean cada
            // enero) y, antes de la primera, semanas corridas hacia atrás.
            var cortes = [];
            for (var a = sumarDias(f[0], -7); a >= lim.desde; a = sumarDias(a, -7)) {
                if (a <= lim.hasta) { cortes.unshift(a); }
            }
            f.forEach(function (s) { if (s >= lim.desde && s <= lim.hasta) { cortes.push(s); } });
            cortes.forEach(function (s, n) {
                // Cada semana suma los días desde el corte anterior, sin huecos ni repetidos.
                var d0 = n ? sumarDias(cortes[n - 1], 1) : sumarDias(s, -6), dias7 = [];
                for (var d = d0; d <= s; d = sumarDias(d, 1)) { dias7.push(d); }
                var idx = f.indexOf(s);
                pasos.push({ dias: dias7, semanas: idx >= 0 ? [idx] : [], etiqueta: 'Semana del ' + corta(s), corte: s });
            });
            // Los focos pueden ir unos días por delante del último VHI publicado.
            var ultimo = cortes[cortes.length - 1];
            if (ultimo && ultimo < lim.hasta) {
                var resto = [];
                for (var r = sumarDias(ultimo, 1); r <= lim.hasta; r = sumarDias(r, 1)) { resto.push(r); }
                pasos.push({ dias: resto, semanas: [f.length - 1], etiqueta: 'Del ' + corta(resto[0]) + ' a hoy', corte: lim.hasta });
            }
        }
        return pasos;
    }

    /* ---------------------------------------------------------- dibujo */
    // Dos gráficas pequeñas, una debajo de otra: cada una con su escala.
    var W = 1000, H = 70;
    function svg(cuerpo, titulo) {
        return '<figure class="fen-rec__fig"><figcaption>' + titulo + '</figcaption>'
            + '<svg viewBox="0 0 ' + W + ' ' + H + '" preserveAspectRatio="none" role="img" aria-label="'
            + esc(titulo.replace(/<[^>]+>/g, '')) + '">' + cuerpo + '</svg></figure>';
    }

    function dibujarGraficas() {
        var caja = $('aguaGraf'), pasos = agua.pasos || [];
        if (!caja) { return; }
        if (!pasos.length) { caja.innerHTML = ''; return; }
        var danes = municipiosVisibles(), n = pasos.length;
        var x = function (i) { return n === 1 ? W / 2 : i * (W - 8) / (n - 1) + 4; };

        var serie = pasos.map(function (p) {
            if (!p.semanas.length) { return null; }
            if (agua.municipio) { return vhiPaso(p, agua.municipio); }
            return danes.filter(function (d) { var v = vhiPaso(p, d); return v !== null && v < 40; }).length;
        });
        var tope = agua.municipio ? 100 : Math.max(danes.length, 1);
        var y = function (v) { return H - 4 - (v / tope) * (H - 8); };
        var puntos = '';
        serie.forEach(function (v, i) { if (v !== null) { puntos += x(i).toFixed(1) + ',' + y(v).toFixed(1) + ' '; } });
        var guias = agua.municipio
            ? '<rect x="0" y="' + y(40) + '" width="' + W + '" height="' + (y(0) - y(40)) + '" fill="#fef3c7"/>'
              + '<rect x="0" y="' + y(20) + '" width="' + W + '" height="' + (y(0) - y(20)) + '" fill="#fee2e2"/>'
            : '';
        var g1 = guias + '<polyline points="' + puntos + '" fill="none" stroke="#b45309" stroke-width="2" vector-effect="non-scaling-stroke"/>';

        var focos = pasos.map(function (p) { return focosPaso(p, danes); });
        var maxF = Math.max.apply(null, focos.concat([1]));
        var ancho = Math.max((W - 8) / n - 1, 1.2);
        var g2 = focos.map(function (v, i) {
            var alto = v ? Math.max(v / maxF * (H - 8), 2) : 0;
            return '<rect x="' + (x(i) - ancho / 2).toFixed(1) + '" y="' + (H - 2 - alto).toFixed(1)
                + '" width="' + ancho.toFixed(1) + '" height="' + alto.toFixed(1) + '" fill="#ea580c"/>';
        }).join('');

        var i = agua.paso === null ? n - 1 : agua.paso;
        var cursor = '<line x1="' + x(i) + '" x2="' + x(i) + '" y1="0" y2="' + H
            + '" stroke="#111827" stroke-width="1.5" vector-effect="non-scaling-stroke"/>';
        var t1 = agua.municipio
            ? 'Índice de salud de la vegetación (VHI) · bajo 40 hay estrés, bajo 20 sequía severa'
            : 'Municipios con sequía en la vegetación (VHI menor que 40) · máximo del periodo: '
              + Math.max.apply(null, serie.concat([0]));
        var t2 = 'Focos de calor por ' + ({ dia: 'día', semana: 'semana', mes: 'mes' })[$('aguaPaso').value]
            + ' · máximo: ' + Math.max.apply(null, focos.concat([0]));
        caja.innerHTML = svg(g1 + cursor, t1) + svg(g2 + cursor, t2)
            + '<div class="fen-rec__eje"><span>' + corta(limites().desde) + '</span><span>Clic en una gráfica para ir a esa fecha</span><span>'
            + corta(limites().hasta) + '</span></div>';
        caja.querySelectorAll('svg').forEach(function (s) {
            s.addEventListener('click', function (e) {
                var r = s.getBoundingClientRect();
                detener();
                ir(Math.round((e.clientX - r.left) / r.width * (n - 1)));
            });
        });
    }

    function resumen() {
        var caja = $('aguaResumen');
        if (!caja || !agua.pasos || !agua.pasos.length) { return; }
        var p = agua.pasos[agua.paso === null ? agua.pasos.length - 1 : agua.paso];
        var danes = municipiosVisibles(), severa = 0, moderada = 0;
        danes.forEach(function (d) {
            var v = vhiPaso(p, d);
            if (v !== null && v < 20) { severa++; } else if (v !== null && v < 40) { moderada++; }
        });
        var focos = focosPaso(p, danes);
        var tarjetas = [];
        if (!p.semanas.length) {
            tarjetas.push(['—', 'sin índice de sequía (empieza en 2024)']);
        } else if (agua.municipio) {
            var v = vhiPaso(p, agua.municipio);
            tarjetas.push([v === null ? '—' : v, 'VHI · ' + lecturaVhi(v)]);
        } else {
            tarjetas.push([severa, 'municipios en sequía severa']);
            tarjetas.push([moderada, 'en estrés moderado']);
        }
        tarjetas.push([focos, focos === 1 ? 'foco de calor' : 'focos de calor']);
        var emb = agua.hist && agua.hist.embalse;
        if (emb && emb.fechas && emb.fechas.length && !agua.municipio) {
            var val = emb.valores || emb.pct || [], ult = null;
            for (var i = 0; i < emb.fechas.length && emb.fechas[i] <= p.corte; i++) { ult = val[i]; }
            if (ult !== null && ult !== undefined) {
                tarjetas.push([Math.round(ult) + ' %', 'embalse La Esmeralda']);
            }
        }
        caja.innerHTML = '<div class="fen-rec__periodo">' + esc(p.etiqueta) + '</div>'
            + tarjetas.map(function (t) {
                return '<div class="fen-rec__dato"><b>' + t[0] + '</b><span>' + t[1] + '</span></div>';
            }).join('');
    }

    function fichaMunicipio() {
        var caja = $('aguaDetalle');
        if (!caja) { return; }
        var dane = agua.municipio;
        if (!dane) { caja.hidden = true; caja.innerHTML = ''; return; }
        var p = ctx.provincias[dane] || {}, des = ctx.municipios[dane];
        var cat = des ? des.categoria : 'Sin información';
        var pasos = agua.pasos || [];
        var lim = pasos.length ? limites() : null;

        var bloqueVhi = 'Sin serie de vegetación para este municipio.';
        var s = agua.hist && agua.hist.vhi.municipios[dane];
        if (s && lim) {
            var f = fechasVhi(), vals = [];
            f.forEach(function (d, i) { if (d >= lim.desde && d <= lim.hasta && s[i] !== null) { vals.push([d, s[i]]); } });
            if (vals.length) {
                var u = vals[vals.length - 1];
                var peor = vals.reduce(function (a, b) { return b[1] < a[1] ? b : a; });
                var estres = vals.filter(function (v) { return v[1] < 40; }).length;
                bloqueVhi = '<b>' + u[1] + '</b> · ' + lecturaVhi(u[1]) + ' (semana del ' + corta(u[0]) + ')<br>'
                    + 'Peor semana del periodo: ' + peor[1] + ' (' + corta(peor[0]) + ')<br>'
                    + 'Semanas con estrés: ' + estres + ' de ' + vals.length;
            }
        }

        var total = 0, dias = 0, ultimo = '';
        if (agua.calor && agua.calor.dias && lim) {
            Object.keys(agua.calor.dias).sort().forEach(function (d) {
                if (d < lim.desde || d > lim.hasta) { return; }
                var n = agua.calor.dias[d][dane];
                if (n) { total += n; dias++; ultimo = d; }
            });
        }
        var bloqueFocos = total
            ? '<b>' + total + '</b> en ' + dias + (dias === 1 ? ' día' : ' días') + '<br>Último: ' + corta(ultimo)
            : '<b>0</b> en el periodo elegido';

        var bloqueEm = 'Cargando…';
        if (emergencias) {
            var em = emergencias[dane];
            if (!em) {
                bloqueEm = 'Sin emergencias registradas entre 2019 y 2025.';
            } else {
                var tipos = Object.keys(em.tipos || {}).sort(function (a, b) { return em.tipos[b] - em.tipos[a]; });
                bloqueEm = '<b>' + em.total + '</b> emergencias' + (em.ha ? ' · ' + em.ha + ' hectáreas' : '')
                    + '<ul>' + tipos.map(function (t) { return '<li>' + esc(t) + ': ' + em.tipos[t] + '</li>'; }).join('') + '</ul>'
                    + '<span class="text-muted">Por año: ' + Object.keys(em.anios || {}).sort().map(function (a) {
                        return a + ': ' + em.anios[a];
                    }).join(' · ') + '</span>';
            }
        }

        var periodo = lim ? 'del ' + corta(lim.desde) + ' al ' + corta(lim.hasta) : '';
        caja.hidden = false;
        caja.innerHTML = '<div class="fen-rec__cab"><div><h5>' + esc(p.municipio || dane) + '</h5>'
            + '<span>Provincia de ' + esc(p.provincia || '—') + ' · periodo ' + periodo + '</span></div>'
            + '<button type="button" class="btn btn-sm btn-outline-secondary" id="aguaVerTodos">Ver todos los municipios</button></div>'
            + '<div class="fen-rec__bloques">'
            + '<div><h6>Riesgo de desabastecimiento</h6><b>' + esc(cat) + '</b><br>' + explicaAgua(cat)
            + '<br><span class="text-muted">Estudio del IDEAM con registros 1998-2021.</span></div>'
            + '<div><h6>Sequía en la vegetación (VHI)</h6>' + bloqueVhi + '</div>'
            + '<div><h6>Focos de calor</h6>' + bloqueFocos + '</div>'
            + '<div><h6>Emergencias 2019-2025</h6>' + bloqueEm + '</div></div>';
        $('aguaVerTodos').addEventListener('click', function () { elegir(''); });
    }

    /* ---------------------------------------------------------- control */
    function refrescar() {
        ctx.repintar();
        resumen();
        dibujarGraficas();
    }

    function ir(i) {
        if (!agua.pasos || !agua.pasos.length) { return; }
        agua.paso = Math.max(0, Math.min(i, agua.pasos.length - 1));
        $('aguaTiempo').value = agua.paso;
        $('aguaFecha').textContent = agua.pasos[agua.paso].etiqueta;
        refrescar();
    }

    function preparar() {
        if (!agua.hist) { $('aguaTiempoWrap').hidden = true; return; }
        agua.pasos = construirPasos();
        var r = $('aguaTiempo');
        r.max = Math.max(agua.pasos.length - 1, 0);
        r.value = r.max;
        agua.paso = null;
        $('aguaFecha').textContent = 'Último dato';
        $('aguaTiempoWrap').hidden = ctx.enHistorico();
        var aviso = $('aguaAviso'), primera = fechasVhi()[0];
        if (agua.pasos.length && limites().desde < primera) {
            aviso.hidden = false;
            aviso.textContent = 'El índice de sequía (VHI) existe desde el ' + corta(primera)
                + '. Antes de esa fecha el mapa solo muestra los focos de calor.';
        } else {
            aviso.hidden = true;
        }
        refrescar();
        fichaMunicipio();
    }

    function detener() {
        if (agua.timer) { clearInterval(agua.timer); agua.timer = null; }
        var b = $('aguaPlay');
        if (b) { b.innerHTML = '<i class="fa-solid fa-play me-1" aria-hidden="true"></i> Reproducir'; }
    }

    function reproducir() {
        if (agua.timer) { detener(); return; }
        if (!agua.pasos || !agua.pasos.length) { return; }
        // Las capas fijas no cambian con la fecha: se pasa a la de sequía.
        if (agua.vista !== 'vhi') {
            var sel = $('aguaCapa');
            if (sel.querySelector('option[value="vhi"]')) {
                sel.value = 'vhi';
                sel.dispatchEvent(new Event('change'));
                var aviso = $('aguaAviso');
                aviso.hidden = false;
                aviso.textContent = 'La capa que estaba viendo no cambia con la fecha, así que se muestra la sequía (VHI), que se actualiza cada semana.';
            }
        }
        // Los focos de cada periodo solo se ven con la capa de calor encendida.
        var calor = $('aguaVerCalor');
        if (calor && !calor.checked) { calor.checked = true; calor.dispatchEvent(new Event('change')); }
        $('aguaPlay').innerHTML = '<i class="fa-solid fa-pause me-1" aria-hidden="true"></i> Pausar';
        if (agua.paso === null || agua.paso >= agua.pasos.length - 1) { ir(0); }
        agua.timer = setInterval(function () {
            if (agua.paso >= agua.pasos.length - 1) { detener(); return; }
            ir(agua.paso + 1);
        }, parseInt($('aguaVel').value, 10));
    }

    function elegir(dane) {
        agua.municipio = dane;
        var sel = $('aguaMunicipio');
        if (sel) { sel.value = dane; }
        ctx.enfocar(dane);
        ctx.repintar();
        resumen();
        dibujarGraficas();
        fichaMunicipio();
    }

    function init(contexto) {
        ctx = contexto;
        agua = ctx.agua;
        agua.municipio = '';

        var sel = $('aguaMunicipio');
        Object.keys(ctx.provincias)
            .sort(function (a, b) { return ctx.provincias[a].municipio.localeCompare(ctx.provincias[b].municipio, 'es'); })
            .forEach(function (d) {
                var o = document.createElement('option');
                o.value = d; o.textContent = ctx.provincias[d].municipio;
                sel.appendChild(o);
            });
        sel.addEventListener('change', function () { elegir(sel.value); });

        $('aguaPaso').addEventListener('change', function () { detener(); preparar(); });
        $('aguaRango').addEventListener('change', function () {
            detener();
            $('aguaFechas').hidden = this.value !== 'fechas';
            preparar();
        });
        ['aguaDesde', 'aguaHasta'].forEach(function (id) {
            $(id).addEventListener('change', function () { detener(); preparar(); });
        });
        $('aguaVel').addEventListener('change', function () {
            if (agua.timer) { detener(); reproducir(); }
        });
        $('aguaTiempo').addEventListener('input', function () { detener(); ir(parseInt(this.value, 10)); });
        $('aguaAntes').addEventListener('click', function () {
            detener(); ir((agua.paso === null ? agua.pasos.length - 1 : agua.paso) - 1);
        });
        $('aguaDespues').addEventListener('click', function () {
            detener(); ir(agua.paso === null ? agua.pasos.length - 1 : agua.paso + 1);
        });
        $('aguaPlay').addEventListener('click', reproducir);
        $('aguaHoy').addEventListener('click', function () { detener(); preparar(); });

        // Botones con data-dane (lista de desabastecimiento y globos del mapa).
        document.addEventListener('click', function (e) {
            var b = e.target.closest && e.target.closest('[data-ver-municipio]');
            if (!b) { return; }
            elegir(b.getAttribute('data-ver-municipio'));
            $('fenMapaAgua').scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        fetch('api/agua.php?recurso=emergencias')
            .then(function (r) { return r.json(); })
            .then(function (d) { emergencias = d.municipios || {}; fichaMunicipio(); })
            .catch(function () { emergencias = {}; });
    }

    return {
        init: init,
        preparar: preparar,
        detener: detener,
        vhi: vhiPaso,
        // El mapa avisa cuando cambian la provincia o los filtros.
        filtrosCambiaron: function () { resumen(); dibujarGraficas(); }
    };
})();
