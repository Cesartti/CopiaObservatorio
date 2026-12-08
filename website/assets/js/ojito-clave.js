/*
 * Botón «ojito» para ver u ocultar lo escrito en los campos de contraseña.
 * Se aplica solo a todos los <input type="password"> de la página (login del
 * CMS y CMS › Usuarios). Iconos en SVG para no depender de Font Awesome.
 */
(function () {
    var ojo = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    var ojoTachado = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="2" y1="2" x2="22" y2="22"/></svg>';

    function equipar(input) {
        if (input.dataset.ojito) {
            return;
        }
        input.dataset.ojito = '1';
        var grupo = document.createElement('div');
        grupo.className = 'input-group';
        input.parentNode.insertBefore(grupo, input);
        grupo.appendChild(input);
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-outline-secondary';
        btn.innerHTML = ojo;
        btn.setAttribute('aria-label', 'Mostrar contraseña');
        btn.setAttribute('aria-pressed', 'false');
        btn.title = 'Mostrar contraseña';
        btn.addEventListener('click', function () {
            var ver = input.type === 'password';
            input.type = ver ? 'text' : 'password';
            btn.innerHTML = ver ? ojoTachado : ojo;
            btn.setAttribute('aria-pressed', ver ? 'true' : 'false');
            btn.setAttribute('aria-label', ver ? 'Ocultar contraseña' : 'Mostrar contraseña');
            btn.title = ver ? 'Ocultar contraseña' : 'Mostrar contraseña';
            input.focus();
        });
        grupo.appendChild(btn);
        // Al enviar el formulario se vuelve a ocultar (que el navegador no la guarde como texto).
        if (input.form) {
            input.form.addEventListener('submit', function () {
                input.type = 'password';
            });
        }
    }

    function iniciar() {
        document.querySelectorAll('input[type="password"]').forEach(equipar);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar);
    } else {
        iniciar();
    }
})();
