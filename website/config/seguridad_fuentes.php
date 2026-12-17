<?php

/**
 * Conjuntos de datos.gov.co del Observatorio de Seguridad y Convivencia Ciudadana.
 *
 * Son los 21 que enlazaba el micrositio anterior. Los usa el tablero nativo
 * (scripts/tableros/seguridad.php, consultas SoQL agregadas) y la pestaña
 * «Descarga de datos» del micrositio. 'congelado' = fecha de la última
 * actualización en origen cuando la fuente dejó de actualizarse.
 */
return [
    'm8fd-ahd9' => ['nombre' => 'Homicidio', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M2'],
    'vtub-3de2' => ['nombre' => 'Presuntos homicidios 2015-2024 (cifras definitivas)', 'entidad' => 'Instituto Nacional de Medicina Legal y Ciencias Forenses', 'cat' => 'M2'],
    '79dd-d24f' => ['nombre' => 'Lesiones no fatales de causa externa (preliminar)', 'entidad' => 'Instituto Nacional de Medicina Legal y Ciencias Forenses', 'cat' => 'M2'],
    'ers2-kerr' => ['nombre' => 'Violencia intrafamiliar 2015-2024 (cifras definitivas)', 'entidad' => 'Instituto Nacional de Medicina Legal y Ciencias Forenses', 'cat' => 'M3'],
    '4rxi-8m8d' => ['nombre' => 'Hurto a personas', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M4'],
    '7mn7-vzqp' => ['nombre' => 'Hurto a residencias', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M4'],
    '9vha-vh9n' => ['nombre' => 'Hurto por modalidades', 'entidad' => 'Policía Nacional (DIJIN)', 'cat' => 'M4'],
    'q2ib-t9am' => ['nombre' => 'Extorsión', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M4'],
    'd7zw-hpf4' => ['nombre' => 'Secuestro', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M4'],
    'meew-mguv' => ['nombre' => 'Amenazas', 'entidad' => 'Policía Nacional', 'cat' => 'M4'],
    '4v6r-wu98' => ['nombre' => 'Delitos informáticos', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M4'],
    '9zck-qfvc' => ['nombre' => 'Delitos contra el medio ambiente', 'entidad' => 'Ministerio de Defensa Nacional', 'cat' => 'M4'],
    '9qih-4vkc' => ['nombre' => 'Víctimas del conflicto armado por hecho victimizante (cifra municipal)', 'entidad' => 'Unidad para las Víctimas', 'cat' => 'M4'],
    '7amp-4swy' => ['nombre' => 'RUCOM: solicitudes de legalización y formalización minera', 'entidad' => 'Agencia Nacional de Minería', 'cat' => 'M4'],
    'dbdv-iihs' => ['nombre' => 'Procesos de la Fiscalía (SPOA)', 'entidad' => 'Fiscalía General de la Nación', 'cat' => 'M6'],
    '3jdh-nmwu' => ['nombre' => 'Capturas', 'entidad' => 'Policía Nacional', 'cat' => 'M6'],
    'xm4c-2rks' => ['nombre' => 'Solicitudes de conciliación', 'entidad' => 'Ministerio de Justicia y del Derecho', 'cat' => 'M6'],
    '58aq-7nep' => ['nombre' => 'Población privada de la libertad por establecimiento', 'entidad' => 'INPEC', 'cat' => 'M6'],
    'xsag-hp7j' => ['nombre' => 'Emergencias atendidas y reportadas en Boyacá', 'entidad' => 'Gobernación de Boyacá', 'cat' => 'M6', 'congelado' => '2023-07-25'],
    '7bzy-2j2h' => ['nombre' => 'Entidades sin ánimo de lucro (ESAL) renovadas por municipio', 'entidad' => 'Unidad Administrativa Especial de Organizaciones Solidarias', 'cat' => 'M7', 'congelado' => '2021-08-25'],
    'cmxv-8tb9' => ['nombre' => 'Frentes de seguridad', 'entidad' => 'Policía Nacional', 'cat' => 'M7', 'congelado' => '2020-09-16'],
];
