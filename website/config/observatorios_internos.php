<?php

/**
 * Observatorios en construcción que por ahora solo tienen tablero de datos.
 *
 * Se listan aparte de `observatories.php` a propósito: ese archivo alimenta los
 * micrositios, el menú, la portada, el buscador y la numeración de indicadores,
 * así que un observatorio puesto allí aparecería de inmediato en el portal. Los de
 * esta lista solo los leen `tablero.php` y el CMS (Tableros de datos), y
 * `tablero.php` responde 404 a quien no tenga sesión en el CMS mientras el
 * tablero siga sin publicar (td_tableros.activo = 0).
 *
 * Tampoco se agregan a la tabla `observatories`: los tableros no la necesitan
 * y desde allí saldrían en los filtros públicos de noticias y boletines.
 *
 * Para lanzar el observatorio completo: mover la entrada a `observatories.php`
 * (con 'categories' y 'legacy_url'), agregarlo a `observatories` con una
 * migración, darle su dígito en inf_observatories() y publicar el tablero.
 */
return [
    'turismo' => [
        'name' => 'Observatorio de Turismo',
        'color' => '#0b6e69',
        'accent' => '#f2a93b',
        'icon' => 'fa-mountain-sun',
        'description' => 'Oferta turística, visitantes, conectividad y ocupación hotelera de Boyacá frente al país.',
        // Código de indicadores propuesto (sin asignar aún en inf_observatories): 7 → 7000–7999.
        'digito_indicadores' => 7,
    ],
    // Observatorio completo (micrositio, hoja de vida, categorías, descargas y tablero) aún sin
    // lanzar: 'micrositio' => true hace que observatorio.php lo muestre SOLO a quien tenga sesión
    // en el CMS (a los demás les responde 404). Reemplaza al micrositio externo del proveedor
    // (encuestas.planseguridadboyaca.co), que no era administrable. Indicadores 6000–6109.
    'seguridad' => [
        'name' => 'Observatorio de Seguridad y Convivencia Ciudadana de Boyacá',
        'color' => '#2b3a55',
        'accent' => '#f97316',
        'icon' => 'fa-shield-halved',
        'description' => 'Vida e integridad, violencias contra mujeres, niñez y familia, delitos y economías criminales, convivencia, justicia, capacidad institucional, percepción ciudadana y avance del Plan Decenal 2026–2036.',
        'categories' => [
            'M2 · Protección de la vida e integridad personal',
            'M3 · Protección de la mujer, la familia y la niñez',
            'M4 · Seguridad ciudadana y economías criminales',
            'M5 · Convivencia ciudadana',
            'M6 · Respuesta institucional y acceso a la justicia',
            'M7 · Capacidad institucional y territorio',
            'M8 · Participación ciudadana y percepción',
            'M9 · Acciones estratégicas y avance del Plan 2036',
        ],
        'legacy_url' => 'observatorio.php?slug=seguridad',
        'cms_tablero_slug' => 'principal',
        'micrositio' => true,
        'digito_indicadores' => 6,
        // Los dos tableros del proveedor se mantienen por ahora (decisión del 21-dic-2026).
        // Enlaces de la propuesta de entrega (correo del 16-dic-2026). El Atlas solo se deja incrustar
        // desde observatorios.boyaca.gov.co (y localhost).
        'tableros_externos' => [
            ['id' => 'indicadores', 'titulo' => 'Tablero de indicadores', 'icono' => 'fa-chart-pie',
             'url' => 'https://app.powerbi.com/view?r=eyJrIjoiYzEwZjkxNzgtNzFmYS00MjM4LWEwMDctYzgzMGE4OTY2Y2M0IiwidCI6ImI2ZmYyOWRhLWZkNmUtNGYxNS1hM2UyLWRlMWVhOWM0NzU0NiIsImMiOjR9'],
            ['id' => 'atlas', 'titulo' => 'Atlas SIG', 'icono' => 'fa-map',
             'url' => 'https://encuestas.rotorr.io/atlas-sig?capa=hurtos'],
        ],
    ],
    // No es un observatorio: tablero interno de gestión de datos de toda la Red (estado de
    // actualización de los indicadores y de las fuentes). Su tablero nunca se publica.
    'red' => [
        'name' => 'Red de Observatorios · gestión de datos',
        'color' => '#1f3a5f',
        'accent' => '#e0a526',
        'icon' => 'fa-diagram-project',
        'description' => 'Estado de actualización de los indicadores de la Red: fuentes, acceso automático o manual, rezagos y estado del motor de descargas.',
    ],
];
