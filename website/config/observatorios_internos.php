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
