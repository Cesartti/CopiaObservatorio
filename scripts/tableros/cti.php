<?php
/**
 * Tablero del Observatorio de Ciencia, Tecnología e Innovación (CTeI).
 * Reemplaza el Power BI «Observatorio CTeI» (32 páginas). Versión 2: toma
 * todas las hojas de la base del equipo del 14-dic-2026
 * («BASE DATOS CTeI 2026-12-14.xlsx», con Bogotá D.C. en lugar de Casanare)
 * y cubre las 29 páginas de contenido del Power BI más las nuevas de
 * investigadores, grupos, revistas y museos, consolidadas en 30 páginas.
 *
 * Cifras de cabecera: el dato publicado de cada territorio (el Power BI
 * promediaba departamentos, años, zonas o categorías). Existencias
 * trimestrales (accesos, conexiones, líneas): el periodo elegido, nunca la
 * suma de periodos ni de meses.
 *
 *   php scripts/tableros_semilla.php --obs=cti --instalar
 * Después todo se administra desde el CMS (Tableros de datos).
 */

// ---------------------------------------------------------------- atajos
$F = function (string $col, string $tipo = 'lista', bool $multiple = true, $defecto = 'todos', ?string $etiqueta = null): array {
    return array_filter(['col' => $col, 'etiqueta' => $etiqueta, 'tipo' => $tipo, 'multiple' => $multiple, 'defecto' => $defecto], fn ($v) => $v !== null);
};
$M = function (string $col, string $agg = 'suma', ?string $nombre = null, array $extra = []): array {
    return array_merge(array_filter(['col' => $col, 'agg' => $agg, 'nombre' => $nombre], fn ($v) => $v !== null), $extra);
};
$V = function (string $tipo, string $titulo, string $ds, array $extra = []): array {
    return array_merge(['tipo' => $tipo, 'titulo' => $titulo, 'ds' => $ds], $extra);
};
$fijo = fn (string $col, array $val) => ['col' => $col, 'val' => $val];
$pct = ['dec' => 1, 'suf' => '%'];
$ent = ['dec' => 0];
$ind = ['dec' => 3];
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);

$excel = 'database/seeds/BASE DATOS CTeI 2026-12-14.xlsx';

// ---------------------------------------------------------------- valores normalizados
// Las reglas de 'valores' se comparan por el inicio del texto (sin tildes ni mayúsculas).
$deptos = [
    'TOTAL NACIONAL' => 'Total nacional', 'NACIONAL' => 'Total nacional', 'NORTE DE SANTANDER' => 'Norte de Santander', 'SANTANDER' => 'Santander',
    'BOYAC' => 'Boyacá', 'CUNDINAMARCA' => 'Cundinamarca', 'BOGOT' => 'Bogotá D.C.', 'CASANARE' => 'Casanare',
];
$zonas = ['TOTAL' => 'Total', 'CABECERA' => 'Cabecera', 'CENTRO' => 'Centros poblados y rural disperso'];
$ZONA_RURAL = 'Centros poblados y rural disperso';
$sexos = ['MASCULINO' => 'Hombres', 'HOMBRE' => 'Hombres', 'FEMENINO' => 'Mujeres', 'MUJER' => 'Mujeres', 'TOTAL' => 'Total'];
$region = ['Total nacional', 'Boyacá', 'Bogotá D.C.', 'Cundinamarca', 'Santander', 'Norte de Santander'];

// Municipios de Boyacá por código DANE (mismo orden que la lista oficial).
$codigosBoyaca = ['15001', '15022', '15047', '15051', '15087', '15090', '15092', '15097', '15104', '15106', '15109', '15114', '15131', '15135', '15162',
    '15172', '15176', '15180', '15183', '15185', '15187', '15189', '15204', '15212', '15215', '15218', '15223', '15224', '15226', '15232', '15236', '15238',
    '15244', '15248', '15272', '15276', '15293', '15296', '15299', '15317', '15322', '15325', '15332', '15362', '15367', '15368', '15377', '15380', '15401',
    '15403', '15407', '15425', '15442', '15455', '15464', '15466', '15469', '15476', '15480', '15491', '15494', '15500', '15507', '15511', '15514', '15516',
    '15518', '15522', '15531', '15533', '15537', '15542', '15550', '15572', '15580', '15599', '15600', '15621', '15632', '15638', '15646', '15660', '15664',
    '15667', '15673', '15676', '15681', '15686', '15690', '15693', '15696', '15720', '15723', '15740', '15753', '15755', '15757', '15759', '15761', '15762',
    '15763', '15764', '15774', '15776', '15778', '15790', '15798', '15804', '15806', '15808', '15810', '15814', '15816', '15820', '15822', '15832', '15835',
    '15837', '15839', '15842', '15861', '15879', '15897'];
$municipiosBoyaca = ['Tunja', 'Almeida', 'Aquitania', 'Arcabuco', 'Belén', 'Berbeo', 'Betéitiva', 'Boavita', 'Boyacá', 'Briceño', 'Buenavista',
    'Busbanzá', 'Caldas', 'Campohermoso', 'Cerinza', 'Chinavita', 'Chiquinquirá', 'Chiscas', 'Chita', 'Chitaraque', 'Chivatá', 'Ciénega',
    'Cómbita', 'Coper', 'Corrales', 'Covarachía', 'Cubará', 'Cucaita', 'Cuítiva', 'Chíquiza', 'Chivor', 'Duitama', 'El Cocuy', 'El Espino',
    'Firavitoba', 'Floresta', 'Gachantivá', 'Gámeza', 'Garagoa', 'Guacamayas', 'Guateque', 'Guayatá', 'Güicán de la Sierra', 'Iza', 'Jenesano',
    'Jericó', 'Labranzagrande', 'La Capilla', 'La Victoria', 'La Uvita', 'Villa de Leyva', 'Macanal', 'Maripí', 'Miraflores', 'Mongua', 'Monguí',
    'Moniquirá', 'Motavita', 'Muzo', 'Nobsa', 'Nuevo Colón', 'Oicatá', 'Otanche', 'Pachavita', 'Páez', 'Paipa', 'Pajarito', 'Panqueba', 'Pauna',
    'Paya', 'Paz de Río', 'Pesca', 'Pisba', 'Puerto Boyacá', 'Quípama', 'Ramiriquí', 'Ráquira', 'Rondón', 'Saboyá', 'Sáchica', 'Samacá',
    'San Eduardo', 'San José de Pare', 'San Luis de Gaceno', 'San Mateo', 'San Miguel de Sema', 'San Pablo de Borbur', 'Santana', 'Santa María',
    'Santa Rosa de Viterbo', 'Santa Sofía', 'Sativanorte', 'Sativasur', 'Siachoque', 'Soatá', 'Socotá', 'Socha', 'Sogamoso', 'Somondoco', 'Sora',
    'Sotaquirá', 'Soracá', 'Susacón', 'Sutamarchán', 'Sutatenza', 'Tasco', 'Tenza', 'Tibaná', 'Tibasosa', 'Tinjacá', 'Tipacoque', 'Toca', 'Togüí',
    'Tópaga', 'Tota', 'Tununguá', 'Turmequé', 'Tuta', 'Tutazá', 'Úmbita', 'Ventaquemada', 'Viracachá', 'Zetaquira'];
$munPorCodigo = array_combine($codigosBoyaca, $municipiosBoyaca);
$provincias = [
    'Centro' => '15001 15187 15204 15224 15232 15476 15500 15646 15740 15762 15763 15764 15814 15837 15861',
    'Oriente' => '15022 15236 15322 15325 15380 15761 15778 15798',
    'Sugamuxi' => '15047 15226 15272 15296 15362 15464 15466 15491 15542 15759 15806 15820 15822',
    'Ricaurte' => '15051 15185 15293 15407 15469 15600 15638 15664 15686 15696 15776 15808 15816',
    'Tundama' => '15087 15114 15162 15215 15238 15276 15516 15693 15839',
    'Lengupá' => '15090 15135 15455 15514 15660 15897',
    'Valderrama' => '15092 15183 15368 15537 15755 15757 15790',
    'Norte' => '15097 15218 15403 15673 15720 15723 15753 15774 15810',
    'Márquez' => '15104 15189 15367 15494 15599 15621 15804 15835 15842 15879',
    'Occidente' => '15106 15109 15131 15176 15212 15401 15442 15480 15507 15531 15580 15632 15676 15681 15832',
    'Neira' => '15172 15299 15425 15511 15667 15690',
    'Gutiérrez' => '15180 15244 15248 15317 15332 15522',
    'Distrito Fronterizo' => '15223', 'La Libertad' => '15377 15518 15533 15550', 'Manejo especial' => '15572',
];
$provPorCodigo = [];
foreach ($provincias as $p => $cods) {
    foreach (explode(' ', $cods) as $cod) {
        $provPorCodigo[$cod] = $p;
    }
}
// Nombres escritos a mano (mayúsculas, sin tildes, «Villa De Leyva») → forma oficial.
// Van primero las reglas más largas (Chitaraque antes que Chita) y cada una con su forma sin tilde.
$sinTilde = fn (string $s) => strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
    'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N']);
$conAlias = function (array $reglas) use ($sinTilde): array {
    foreach ($reglas as $desde => $hacia) {
        $reglas += [$sinTilde((string) $desde) => $hacia];
    }
    uksort($reglas, fn ($a, $b) => strlen((string) $b) <=> strlen((string) $a) ?: strcmp((string) $a, (string) $b));

    return $reglas;
};
$munNombre = $conAlias(array_combine($municipiosBoyaca, $municipiosBoyaca) + ['Guican' => 'Güicán de la Sierra', 'Villa de Leiva' => 'Villa de Leyva']);

// Columnas de municipio a partir del código DANE (5 dígitos: la regla equivale a igualdad).
// Los códigos de otros departamentos (11, 25, 54, 68) quedan como «Fuera de Boyacá».
$fuera = ['11' => 'Fuera de Boyacá', '25' => 'Fuera de Boyacá', '54' => 'Fuera de Boyacá', '68' => 'Fuera de Boyacá'];
$colMunCod = fn (string $origen, string $n = 'Municipio') => $c($n, 'texto', $origen, ['valores' => $munPorCodigo + $fuera]);
$colProvCod = fn (string $origen) => $c('Provincia', 'texto', $origen, ['valores' => $provPorCodigo + $fuera]);
$tecTv = ['HFC ANALOGICA' => 'HFC analógica', 'HFC DIGITAL' => 'HFC digital', 'IPTV POR FIBRA' => 'IPTV por fibra', 'IPTV' => 'IPTV', 'SATELITAL' => 'Satelital', 'OTRO' => 'Otra'];
$colDepto = fn (string $origen = 'DEPARTAMENTO') => $c('Departamento', 'texto', $origen, ['valores' => $deptos]);

// Rangos de velocidad de bajada (Mbps). El Excel trae la velocidad de cada plan como número;
// las reglas por prefijo funcionan como igualdad si van de la más larga a la más corta:
// enteros de 0 a 999 y los prefijos de 4 cifras de las velocidades de 1.000 Mbps o más
// que trae la base (un valor nuevo con otro prefijo de 4 cifras caería en el rango de sus 3 primeras).
$rango = function (int $v): string {
    foreach ([[10, '0–9 Mbps'], [25, '10–24 Mbps'], [50, '25–49 Mbps'], [100, '50–99 Mbps'], [300, '100–299 Mbps'], [500, '300–499 Mbps'], [1000, '500–999 Mbps']] as [$tope, $et]) {
        if ($v < $tope) {
            return $et;
        }
    }

    return '1000 Mbps o más';
};
$RANGOS_100 = ['100–299 Mbps', '300–499 Mbps', '500–999 Mbps', '1000 Mbps o más'];
$prefijos4 = '1000 1002 1003 1004 1007 1010 1020 1024 1030 1032 1040 1044 1048 1050 1051 1055 1058 1060 1064 1066 1070 1076 1100 1104 1105 1110 1120 1122 1123 1125 1127 1130 1138 1139 1140 1142 1146 1149 1150 1151 1170 1175 1200 1210 1213 1214 1220 1224 1228 1230 1234 1250 1260 1261 1274 1275 1280 1290 1294 1297 1300 1304 1305 1312 1320 1322 1330 1340 1350 1353 1354 1360 1375 1391 1395 1400 1403 1409 1410 1420 1425 1430 1440 1445 1448 1450 1455 1463 1468 1470 1483 1485 1500 1503 1512 1515 1518 1520 1524 1530 1532 1533 1536 1543 1545 1546 1550 1560 1564 1570 1572 1574 1575 1581 1582 1590 1598 1600 1602 1607 1610 1638 1640 1650 1653 1680 1695 1700 1707 1720 1730 1740 1750 1752 1754 1760 1771 1773 1794 1795 1800 1803 1823 1825 1832 1834 1840 1843 1846 1850 1878 1882 1884 1889 1900 1904 1911 1921 1923 1935 1939 1945 1950 1953 1967 1969 1976 1977 1981 1998 1999 2000 2001 2003 2005 2027 2030 2040 2044 2048 2049 2050 2051 2058 2060 2067 2070 2100 2126 2130 2132 2140 2150 2155 2184 2194 2198 2200 2214 2217 2220 2224 2235 2240 2247 2250 2260 2261 2270 2273 2280 2282 2289 2290 2295 2298 2300 2311 2316 2320 2346 2350 2355 2356 2370 2385 2394 2400 2415 2422 2423 2424 2430 2432 2439 2466 2470 2480 2489 2500 2504 2511 2515 2520 2548 2550 2553 2560 2564 2593 2596 2600 2603 2605 2650 2662 2664 2700 2701 2706 2717 2730 2743 2767 2778 2780 2800 2807 2812 2816 2837 2842 2850 2867 2900 2929 2950 3000 3003 3005 3008 3012 3020 3025 3030 3034 3037 3045 3048 3072 3086 3095 3096 3100 3105 3120 3130 3134 3140 3150 3180 3200 3210 3220 3237 3240 3250 3260 3290 3300 3333 3337 3342 3360 3372 3400 3448 3450 3461 3462 3486 3497 3500 3510 3515 3530 3533 3547 3549 3584 3600 3603 3616 3625 3626 3627 3630 3634 3641 3660 3675 3688 3697 3700 3741 3768 3796 3800 3806 3850 3900 3923 3948 3975 4000 4002 4020 4048 4050 4060 4075 4076 4085 4096 4097 4098 4100 4108 4135 4136 4140 4165 4193 4200 4215 4250 4260 4275 4300 4320 4330 4350 4352 4359 4365 4370 4410 4415 4446 4500 4511 4530 4548 4550 4585 4600 4625 4694 4716 4718 4743 4760 4765 4800 4808 4815 4876 4883 4886 4900 4905 4914 4950 4960 4970 4975 5000 5001 5004 5050 5062 5120 5121 5150 5190 5195 5200 5240 5312 5315 5329 5342 5356 5380 5400 5430 5450 5460 5486 5500 5529 5560 5573 5585 5605 5610 5618 5653 5700 5775 5777 5800 5828 5894 5908 5909 5951 5966 5976 6000 6001 6003 6004 6029 6030 6040 6060 6080 6090 6095 6100 6116 6144 6150 6154 6200 6240 6251 6255 6280 6281 6282 6285 6300 6320 6340 6365 6383 6400 6450 6460 6461 6500 6576 6600 6606 6630 6650 6685 6692 6700 6725 6839 6840 6900 6963 6969 6976 7000 7020 7025 7050 7077 7100 7140 7147 7150 7168 7180 7190 7200 7210 7260 7300 7400 7450 7463 7475 7490 7500 7535 7562 7600 7610 7680 7700 7780 7824 7836 7840 7860 7876 7884 7900 7999 8000 8004 8030 8050 8075 8084 8100 8110 8180 8192 8200 8300 8343 8346 8400 8404 8500 8565 8601 8664 8678 8700 8760 8800 8810 8840 8900 9000 9030 9032 9060 9080 9095 9100 9200 9216 9250 9260 9306 9400 9500 9598 9600 9630 9665 9700 9728 9740 9900 9920 9932';
$reglasRango = [];
foreach (explode(' ', $prefijos4) as $p) {
    $reglasRango[$p] = '1000 Mbps o más';
}
for ($v = 999; $v >= 100; $v--) {
    $reglasRango[(string) $v] = $rango($v);
}
for ($v = 99; $v >= 10; $v--) {
    $reglasRango[(string) $v] = $rango($v);
}
for ($v = 9; $v >= 0; $v--) {
    $reglasRango[(string) $v] = $rango($v);
}

// ---------------------------------------------------------------- fuentes
$fuenteSic = 'Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial (CIGEPI)';
$fuenteMinciencias = 'Minciencias · convocatorias de reconocimiento y medición de grupos e investigadores (ScienTI)';
$fuenteEcv = 'MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE';
$fuenteEntic = 'MinTIC · ColombiaTIC, a partir de la Encuesta de Tecnologías de la Información y las Comunicaciones en Hogares (ENTIC) del DANE';
$fuenteTic = 'MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)';
$fuenteSedes = 'MinTIC · ColombiaTIC, a partir del formulario C-600 del DANE (sedes educativas)';

// ---------------------------------------------------------------- conjuntos de datos
$datasets = [
    // ---- Gestión de CTeI
    ['slug' => 'cti_disenos_industriales', 'nombre' => 'Diseños industriales de residentes en Boyacá', 'hoja' => 'Diseños industriales', 'fuente' => $fuenteSic,
        'columnas' => [
            $c('Año', 'anio'),
            $c('Tipo de solicitud', 'texto', 'Tipo de solicitud', ['valores' => ['Diseño industrial presentado' => 'Presentado', 'Diseño industrial concedido' => 'Concedido']]),
            $c('Dimensión'), $c('Mes'), $c('Municipio', 'texto', 'Cuidad', ['valores' => $munNombre]), $c('Provincia'),
        ]],
    ['slug' => 'cti_patentes', 'nombre' => 'Patentes de residentes en Boyacá', 'hoja' => 'Patentes', 'fuente' => $fuenteSic,
        'columnas' => [
            $c('Año', 'anio'),
            $c('Tipo de solicitud', 'texto', 'Tipo de solicitud', ['valores' => ['Patentes presentadas' => 'Presentadas', 'Patentes publicadas' => 'Publicadas', 'Patentes concedidas' => 'Concedidas']]),
            $c('Naturaleza', 'texto', 'Naturaleza', ['valores' => ['Patente de Modelo' => 'Modelo de utilidad', 'Patente de Invenci' => 'Invención']]),
            $c('Sector tecnológico', 'texto', 'Sector'), $c('Mes'),
            $c('Municipio', 'texto', 'Ciudad', ['valores' => $munNombre]), $c('Provincia'),
        ]],
    ['slug' => 'cti_inversion_acti', 'nombre' => 'Inversión en actividades de ciencia, tecnología e innovación (ACTI)', 'hoja' => 'Proyectos de investigación e in',
        'fuente' => 'Minciencias · La ciencia en cifras (inversión en ACTI e I+D)',
        'columnas' => [
            $c('Año', 'anio'), $c('I+D', 'numero'), $c('Formación científica', 'numero', 'Formación'), $c('Servicios científicos', 'numero', 'Servicios'),
            $c('Administración', 'numero', 'Adminstración'), $c('Innovación', 'numero'), $c('Total ACTI', 'numero'), $c('PIB (miles de millones)', 'numero', 'PIB (mil-mill)'),
        ]],
    ['slug' => 'cti_investigadores', 'nombre' => 'Investigadores reconocidos por Minciencias con residencia en Boyacá', 'hoja' => 'Investigadores Reconocidos', 'fuente' => $fuenteMinciencias,
        // Sin el identificador del investigador ni la edad exacta: solo atributos agregables y grupo de edad por decenio.
        'columnas' => [
            $c('Convocatoria'), $c('Año', 'anio', 'Año Convocatoria'),
            $c('Gran área', 'texto', 'Gran Área'), $c('Área del conocimiento', 'texto', 'Área del Conocimiento'),
            $c('Género'), $c('Nivel de formación', 'texto', 'Nivel de Formación', ['valores' => ['Maestría' => 'Maestría', 'Pregrado' => 'Pregrado universitario']]),
            $c('Categoría', 'texto', 'Categoría', ['valores' => ['Investigador Junior' => 'Junior', 'Investigador Asociado' => 'Asociado', 'Investigador Sénior' => 'Sénior', 'Investigador Emérito' => 'Emérito']]),
            $c('Grupo de edad', 'texto', 'Edad Entera', ['valores' => ['2' => '20 a 29 años', '3' => '30 a 39 años', '4' => '40 a 49 años', '5' => '50 a 59 años', '6' => '60 a 69 años', '7' => '70 años o más', '8' => '70 años o más', '9' => '70 años o más']]),
            // Municipio e institución agregados (los de menos de 20 investigadores quedan en «Otros») para que ninguna combinación identifique a una persona.
            $c('Municipio', 'texto', 'Codigo Dane Municipio', ['valores' => ['15001' => 'Tunja', '15238' => 'Duitama', '15759' => 'Sogamoso', '15407' => 'Villa de Leyva', '15' => 'Otros municipios']]),
            $c('Institución de afiliación', 'texto', 'Institución de Afiliación', ['valores' => [
                'Universidad Pedagogica Y Tecnologica' => 'Universidad Pedagógica y Tecnológica de Colombia (UPTC)', 'Universidad De Boyaca' => 'Universidad de Boyacá',
                'Universidad Santo Tomas' => 'Universidad Santo Tomás', 'Fundacion Universitaria Juan De Castellanos' => 'Fundación Universitaria Juan de Castellanos',
                'Universidad Nacional Abierta' => 'Universidad Nacional Abierta y a Distancia (UNAD)'] + array_fill_keys(array_merge(range('a', 'z'), array_map('strval', range(0, 9))), 'Otras instituciones')]),
        ]],
    ['slug' => 'cti_grupos_investigacion', 'nombre' => 'Grupos de investigación reconocidos por Minciencias con sede en Boyacá', 'hoja' => 'Grupos de Investigacion', 'fuente' => $fuenteMinciencias,
        'columnas' => [
            $c('Convocatoria'), $c('Año', 'anio', 'Año de Vigencia'), $c('Código GrupLAC'), $c('Grupo', 'texto', 'Nombre del Grupo'),
            $colMunCod('Codigo Municipio'), $c('Área del conocimiento', 'texto', 'Área del Conocimiento'), $c('Gran área', 'texto', 'Gran Área'),
            $c('Clasificación', 'texto', 'Clasificacion'), $c('Antigüedad (años)', 'numero', 'Antigüedad (Años) Enteros'),
            $c('Institución avaladora', 'texto', 'Institución Avaladora', ['valores' => [
                'Universidad Pedagogica Y Tecnologica De Colombia |' => 'UPTC en alianza con otras instituciones',
                'Universidad Pedagogica Y Tecnologica' => 'Universidad Pedagógica y Tecnológica de Colombia (UPTC)', 'Universidad De Boyaca' => 'Universidad de Boyacá',
                'Universidad Santo Tomas' => 'Universidad Santo Tomás', 'Fundacion Universitaria Juan De Castellanos' => 'Fundación Universitaria Juan de Castellanos',
                'Universidad Nacional Abierta' => 'Universidad Nacional Abierta y a Distancia (UNAD)', 'Escuela Superior De Administracion Publica' => 'Escuela Superior de Administración Pública (ESAP)']]),
            $c('Programa nacional de CTeI', 'texto', 'Programa Nacional CTI'),
        ]],
    ['slug' => 'cti_revistas_indexadas', 'nombre' => 'Revistas científicas de Boyacá indexadas en Publindex', 'hoja' => 'Revistas Indexadas',
        'fuente' => 'Minciencias · Índice Bibliográfico Nacional Publindex',
        'columnas' => [
            $c('Revista', 'texto', 'Nombre de la Revista'), $c('ISSN', 'texto', 'ISSN (Impreso)'), $c('Año de vigencia', 'anio', 'Año de Vigencia'),
            $c('Categoría'), $colMunCod('Codigo Dane Municipio'), $c('Área del conocimiento', 'texto', 'Área del Conocimiento'), $c('Gran área', 'texto', 'Gran Área'),
            $c('Institución editora', 'texto', 'Institución Editora', ['valores' => [
                'UNIVERSIDAD PEDAGOGICA' => 'Universidad Pedagógica y Tecnológica de Colombia (UPTC)', 'UNIVERSIDAD SANTO TOMAS' => 'Universidad Santo Tomás',
                'FUNDACION UNIVERSITARIA JUAN' => 'Fundación Universitaria Juan de Castellanos', 'ASOCIACION DE GRADUADOS' => 'Asociación de Graduados de Enfermería']]),
            $c('Tipo de institución', 'texto', 'Tipo de Institución'),
        ]],
    ['slug' => 'cti_programas_posgrado', 'nombre' => 'Programas de maestría y doctorado ofrecidos en Boyacá', 'hoja' => 'Maestrías_Doctorados',
        'fuente' => 'Ministerio de Educación Nacional · Sistema Nacional de Información de la Educación Superior (SNIES)',
        'columnas' => [
            $c('Código SNIES', 'texto', 'CÓDIGO_SNIES_DEL_PROGRAMA'), $c('Programa', 'texto', 'NOMBRE_DEL_PROGRAMA2'),
            $c('Institución', 'texto', 'Nombre de la institución', ['valores' => [
                'UNIVERSIDAD PEDAGOGICA' => 'Universidad Pedagógica y Tecnológica de Colombia (UPTC)', 'UNIVERSIDAD SANTO TOMAS' => 'Universidad Santo Tomás',
                'UNIVERSIDAD DE BOYACA' => 'Universidad de Boyacá', 'UNIVERSIDAD ANTONIO NARI' => 'Universidad Antonio Nariño',
                'FUNDACION UNIVERSITARIA JUAN' => 'Fundación Universitaria Juan de Castellanos']]),
            $c('Sector', 'texto', 'SECTOR'), $c('Estado del programa', 'texto', 'ESTADO_PROGRAMA'),
            $c('Reconocimiento', 'texto', 'RECONOCIMIENTO_DEL_MINISTERIO'), $c('Nivel de formación', 'texto', 'NIVEL_DE_FORMACIÓN'),
            $c('Modalidad', 'texto', 'MODALIDAD', ['valores' => ['Presencial-Virtual' => 'Híbrida (presencial-virtual)', 'Híbrida' => 'Híbrida (presencial-virtual)']]),
            $c('Periodicidad', 'texto', 'PERIODICIDAD'), $c('Área de conocimiento', 'texto', 'ÁREA_DE_CONOCIMIENTO'),
            $c('Campo amplio (CINE)', 'texto', 'CINE_F_2013_AC_CAMPO_AMPLIO'),
            $c('Municipio de oferta', 'texto', 'MUNICIPIO_OFERTA_PROGRAMA', ['valores' => $munNombre]), $c('Provincia', 'texto', 'PROVINCIA'),
            $c('Año de registro en el SNIES', 'anio', 'AÑO REGISTRO SNIES'),
        ]],
    ['slug' => 'cti_museos', 'nombre' => 'Museos y centros de ciencia de Boyacá', 'hoja' => 'Museos',
        'fuente' => 'Ministerio de las Culturas · Sistema de Información de Museos Colombianos (SIMCO) y páginas de cada museo',
        // Sin dirección ni contacto.
        'columnas' => [
            $c('Museo', 'texto', 'Nombre del Museo'),
            $c('Clasificación', 'texto', 'Clasificacion', ['valores' => ['Centro de Ciencia' => 'Centro de ciencia / museo', 'Centro Cientifico' => 'Centro científico', 'Jardin' => 'Jardín botánico', 'Observatorio' => 'Observatorio astronómico', 'Museo' => 'Museo']]),
            $c('Categoría temática', 'texto', 'Categoria Tematica'),
            $c('Municipio', 'texto', 'Municipio', ['valores' => $munNombre]), $c('Provincia'),
        ]],

    // ---- Acceso y conectividad digital
    ['slug' => 'cti_gobierno_digital', 'nombre' => 'Índice de Gobierno Digital (mediana departamental)', 'hoja' => 'Ind Gobierno Digital',
        'fuente' => 'MinTIC · Función Pública, Índice de Gobierno Digital (FURAG)',
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(), $c('Índice de Gobierno Digital', 'numero', 'MEDIANA INDICE DE GOBIERNO DIGITAL')]],
    ['slug' => 'cti_brecha_digital', 'nombre' => 'Índice de Brecha Digital y sus dimensiones', 'hoja' => 'Ind Brecha Digital',
        'fuente' => 'MinTIC · Índice de Brecha Digital (IBD)',
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(),
            $c('Componente', 'texto', 'COMPONENTE', ['valores' => ['Índice Total' => 'Índice de Brecha Digital', 'Acceso Material' => 'Acceso material',
                'Aprovechamiento' => 'Aprovechamiento', 'Habilidades' => 'Habilidades digitales', 'Motivaci' => 'Motivación']]),
            $c('Valor', 'numero', 'VALOR')]],
    ['slug' => 'cti_hogares_internet', 'nombre' => 'Hogares con conexión a Internet', 'hoja' => 'Hog conexion Internet', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(),
            $c('Tipo de conexión', 'texto', 'TIPO DE CONEXIÓN', ['valores' => ['HOGARES CON INTERNET' => 'Hogares con Internet', 'FIJO' => 'Fijo', 'MOVIL' => 'Móvil']]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de hogares', 'numero', 'Valor')]],
    ['slug' => 'cti_hogares_campesinos_internet', 'nombre' => 'Hogares campesinos con conexión a Internet', 'hoja' => 'Hog conexión campesinos', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(),
            $c('Tipo de conexión', 'texto', 'Atributo', ['valores' => ['HOGARES' => 'Hogares con Internet', 'FIJO' => 'Fijo', 'MOVIL' => 'Móvil']]),
            $c('Porcentaje de hogares', 'numero', 'Valor')]],
    ['slug' => 'cti_accesos_fijos', 'nombre' => 'Accesos fijos a Internet por municipio', 'hoja' => 'Accesos Fijos a Internet x Mun', 'fuente' => $fuenteTic,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Trimestre', 'numero', 'TRIMESTRE'),
            ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Trimestre']],
            $colDepto(), $colMunCod('CÓDIGO DANE2'), $colProvCod('CÓDIGO DANE2'),
            $c('Accesos', 'numero', 'No. ACCESOS FIJOS A INTERNET'), $c('Población', 'numero', 'POBLACIÓN DANE')]],
    ['slug' => 'cti_velocidad_deptos', 'nombre' => 'Accesos fijos a Internet por rango de velocidad de bajada (departamentos)', 'hoja' => 'Velocidad Internet', 'fuente' => $fuenteTic,
        'agrupar' => ['Accesos'],
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Periodo', 'texto', 'PERIODO'), $colDepto(),
            $c('Tecnología', 'texto', 'CATEGORÍA', ['valores' => ['CABLE' => 'Cable coaxial', 'COBRE' => 'Cobre (xDSL)', 'FIBRA' => 'Fibra óptica', 'INALAMBRICO' => 'Inalámbrico terrestre', 'SATELITAL' => 'Satelital', 'OTRAS' => 'Otras']]),
            $c('Rango de velocidad', 'texto', 'VELOCIDAD BAJADA', ['valores' => $reglasRango]),
            $c('Accesos', 'numero', 'ACCESOS FIJOS')]],
    ['slug' => 'cti_velocidad_boyaca', 'nombre' => 'Accesos fijos a Internet por rango de velocidad de bajada (municipios de Boyacá)', 'hoja' => 'Velocidad Internet', 'fuente' => $fuenteTic,
        'agrupar' => ['Accesos'], 'filtrar' => ['Departamento' => ['Boyacá']],
        'columnas' => [$c('Periodo', 'texto', 'PERIODO'), $colDepto(), $colMunCod('CÓDIGO DANE2'),
            $c('Tecnología', 'texto', 'CATEGORÍA', ['valores' => ['CABLE' => 'Cable coaxial', 'COBRE' => 'Cobre (xDSL)', 'FIBRA' => 'Fibra óptica', 'INALAMBRICO' => 'Inalámbrico terrestre', 'SATELITAL' => 'Satelital', 'OTRAS' => 'Otras']]),
            $c('Rango de velocidad', 'texto', 'VELOCIDAD BAJADA', ['valores' => $reglasRango]),
            $c('Accesos', 'numero', 'ACCESOS FIJOS')]],
    ['slug' => 'cti_cobertura_movil', 'nombre' => 'Cobertura del servicio móvil por localidad, operador y tecnología', 'hoja' => 'Cobertura', 'fuente' => $fuenteTic,
        // LTE viene en cero en toda la hoja y HSPA+ es una variante de 3G: se dejan 2G, 3G, 4G y 5G (cabe en el límite de filas).
        'filtrar' => ['Tecnología' => ['2G', '3G', '4G', '5G']],
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Periodo', 'texto', 'PERIODO'), $c('Operador', 'texto', 'PROVEEDOR', ['valores' => [
                'COLOMBIA MOVIL' => 'Colombia Móvil (Tigo)', 'COLOMBIA TELECOMUNICACIONES' => 'Colombia Telecomunicaciones (Movistar)',
                'COMUNICACION CELULAR' => 'Comcel (Claro)', 'PARTNERS TELECOM' => 'Partners Telecom (WOM)']]),
            $colDepto(), $colMunCod('CÓDIGO DANE2'),
            $c('Localidad', 'texto', 'CABECERA MUNICIPAL', ['valores' => ['SI' => 'Cabecera municipal', 'NO' => 'Centro poblado']]),
            $c('Tecnología', 'texto', 'TECNOLOGIA'), $c('Con cobertura', 'numero', 'Valor')]],
    ['slug' => 'cti_ultima_milla', 'nombre' => 'Inversión del proyecto Última Milla', 'hoja' => 'Ultima Milla',
        'fuente' => 'MinTIC · proyecto Última Milla (hogares conectados)',
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Fecha de corte', 'fecha', 'MES DE CORTE'), $colDepto(),
            $c('Inversión (millones de pesos)', 'numero', 'TOTAL INVERSION DEL PROYECTO ( millones de pesos)')]],

    // ---- Infraestructura y servicios TIC
    // Las conexiones vienen por mes dentro de cada trimestre: se toma el tercer mes (cierre del trimestre).
    ['slug' => 'cti_tv_deptos', 'nombre' => 'Conexiones a televisión por suscripción (departamentos)', 'hoja' => 'Conexiones a T V por suscripcio', 'fuente' => $fuenteTic,
        'agrupar' => ['Conexiones'], 'filtrar' => ['Mes del trimestre' => ['3']],
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Periodo', 'texto', 'PERIODO'), $c('Mes del trimestre', 'texto', 'MES DEL TRIMESTRE'), $colDepto(),
            $c('Modalidad', 'texto', 'MODALIDAD DE SERVICIO', ['valores' => ['TELEVISION COMUNITARIA' => 'Televisión comunitaria', 'TELEVISION SUSCRIPCION' => 'Televisión por suscripción']]),
            $c('Segmento', 'texto', 'SEGMENTO', ['valores' => ['ESTRATO 1' => 'Estrato 1', 'ESTRATO 2' => 'Estrato 2', 'ESTRATO 3' => 'Estrato 3', 'ESTRATO 4' => 'Estrato 4', 'ESTRATO 5' => 'Estrato 5', 'ESTRATO 6' => 'Estrato 6', 'SIN ANIMO' => 'Sin ánimo de lucro', 'SIN ESPECIFICAR' => 'Sin especificar', 'CORPORATIVO' => 'Corporativo']]),
            $c('Tecnología', 'texto', 'TECNOLOGÍA', ['valores' => $tecTv]), $c('Conexiones', 'numero', 'No CONEXIONES')]],
    ['slug' => 'cti_tv_operadores', 'nombre' => 'Conexiones a televisión por suscripción por operador', 'hoja' => 'Conexiones a T V por suscripcio', 'fuente' => $fuenteTic,
        'agrupar' => ['Conexiones'], 'filtrar' => ['Mes del trimestre' => ['3']],
        'columnas' => [$c('Periodo', 'texto', 'PERIODO'), $c('Mes del trimestre', 'texto', 'MES DEL TRIMESTRE'), $colDepto(),
            $c('Operador', 'texto', 'OPERADOR', ['valores' => ['COMUNICACION CELULAR' => 'Comcel (Claro)', 'COLOMBIA TELECOMUNICACIONES' => 'Colombia Telecomunicaciones (Movistar)',
                'UNE EPM' => 'UNE EPM (Tigo)', 'DIRECTV' => 'DirecTV Colombia', 'EMPRESA DE TELECOMUNICACIONES DE BOGOTA' => 'ETB']]),
            $c('Conexiones', 'numero', 'No CONEXIONES')]],
    ['slug' => 'cti_tv_boyaca', 'nombre' => 'Conexiones a televisión por suscripción en los municipios de Boyacá', 'hoja' => 'Conexiones a T V por suscripcio', 'fuente' => $fuenteTic,
        'agrupar' => ['Conexiones'], 'filtrar' => ['Mes del trimestre' => ['3'], 'Departamento' => ['Boyacá']],
        'columnas' => [$c('Periodo', 'texto', 'PERIODO'), $c('Mes del trimestre', 'texto', 'MES DEL TRIMESTRE'), $colDepto(),
            $colMunCod('CÓDIGO DANE MUNICIPIO'), $colProvCod('CÓDIGO DANE MUNICIPIO'), $c('Tecnología', 'texto', 'TECNOLOGÍA', ['valores' => $tecTv]), $c('Conexiones', 'numero', 'No CONEXIONES')]],
    ['slug' => 'cti_lineas_fijas_deptos', 'nombre' => 'Líneas de telefonía fija en servicio (millones)', 'hoja' => 'Líneas de telefonía fija', 'fuente' => $fuenteTic,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Trimestre', 'numero', 'TRIMESTRE'), ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Trimestre']],
            $colDepto(), $c('Líneas (millones)', 'numero', 'CANTIDAD')]],
    ['slug' => 'cti_telefonia_fija', 'nombre' => 'Líneas de telefonía fija por municipio, segmento y proveedor', 'hoja' => 'Telefonia estrato proveedor', 'fuente' => $fuenteTic,
        'agrupar' => ['Líneas'],
        'columnas' => [$c('Año', 'anio', 'AÑO'), $c('Periodo', 'texto', 'PERIODO'),
            $c('Proveedor', 'texto', 'PROVEEDOR', ['valores' => ['COMUNICACION CELULAR' => 'Comcel (Claro)', 'COLOMBIA TELECOMUNICACIONES' => 'Colombia Telecomunicaciones (Movistar)',
                'UNE EPM' => 'UNE EPM (Tigo)', 'EMPRESA DE TELECOMUNICACIONES DE BOGOTA' => 'ETB', 'EDATEL' => 'Edatel (en liquidación)', 'HABLAME' => 'Háblame Colombia']]),
            $colDepto(), $colMunCod('CÓDIGO DANE MUNICIPIO'),
            $c('Segmento', 'texto', 'SEGMENTO', ['valores' => ['ESTRATO 1' => 'Estrato 1', 'ESTRATO 2' => 'Estrato 2', 'ESTRATO 3' => 'Estrato 3', 'ESTRATO 4' => 'Estrato 4', 'ESTRATO 5' => 'Estrato 5', 'ESTRATO 6' => 'Estrato 6', 'SIN ESTRATIFICAR' => 'Sin estratificar', 'CORPORATIVO' => 'Corporativo', 'USO INTERNO' => 'Uso interno del operador']]),
            $c('Líneas', 'numero', 'LÍNEAS EN SERVICIO')]],

    // ---- Apropiación y uso de las TIC
    ['slug' => 'cti_tenencia_bienes_tic', 'nombre' => 'Hogares con tenencia de bienes TIC', 'hoja' => 'Hogares tenencia bienes', 'fuente' => $fuenteEcv,
        'columnas' => [$colDepto('Departamento'), $c('Año', 'anio'),
            $c('Bien TIC', 'texto', 'Bien TIC', ['valores' => [
                'computador de escritorio portatil' => 'Computador de escritorio, portátil o tableta', 'computador de escritorio' => 'Computador de escritorio',
                'computador portatil' => 'Computador portátil', 'tableta' => 'Tableta',
                'tv a color convensional,' => 'Televisor (convencional, LCD, plasma o LED)', 'tv a color conven' => 'Televisor convencional',
                'tv lcd' => 'Televisor LCD, plasma o LED', 'consolas' => 'Consola de videojuegos',
                'suscripcion' => 'Suscripción a plataformas de video o música']]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de hogares', 'numero', 'Valor (%)')]],
    ['slug' => 'cti_uso_internet', 'nombre' => 'Personas de 5 años o más que usan Internet', 'hoja' => 'Uso Internet', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑOS'), $colDepto(), $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de personas', 'numero', 'Valor')]],
    ['slug' => 'cti_uso_internet_campesinos', 'nombre' => 'Población campesina de 15 años o más que usa Internet y frecuencia de uso', 'hoja' => 'Uso Internet campesina', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio'), $colDepto('Departamento'),
            $c('Indicador', 'texto', 'Frecuencia', ['valores' => ['Personas de 15' => 'Usan Internet', 'Todos los d' => 'Todos los días',
                'Al menos una vez a la semana' => 'Al menos una vez a la semana', 'Al menos una vez al mes' => 'Al menos una vez al mes', 'Al menos una vez al a' => 'Al menos una vez al año']]),
            $c('Porcentaje', 'numero', 'Valor')]],
    ['slug' => 'cti_sitios_uso_internet', 'nombre' => 'Sitios de uso de Internet', 'hoja' => 'Sitios Uso Internet', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(),
            $c('Lugar de uso', 'texto', 'HOGARES', ['valores' => [
                'EN EL HOGAR' => 'En el hogar', 'EN EL TRABAJO' => 'En el trabajo', 'EN DESPLAZAMIENTO' => 'En desplazamiento',
                'EN LA VIVIENDA DE OTRA' => 'En la vivienda de otra persona', 'EN LA INSTITUCION' => 'En la institución educativa',
                'EN CENTROS DE ACCESO PUBLICO GRATIS' => 'Centros de acceso público gratuito', 'EN CENTROS DE ACCESO PUBLICO CON COSTO' => 'Centros de acceso público con costo',
                'EN OTRO SITIO' => 'Otro sitio']]),
            $c('Zona', 'texto', 'ÁREA', ['valores' => $zonas]),
            $c('Sexo', 'texto', 'Atributo', ['valores' => $sexos]),
            $c('Porcentaje de personas', 'numero', 'Valor')]],
    ['slug' => 'cti_razones_hogar_sin_internet', 'nombre' => 'Razón principal por la que el hogar no tiene Internet', 'hoja' => 'Razón No Conexión a internet', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(),
            $c('Razón', 'texto', 'DETALLE', ['valores' => [
                'ES MUY COSTOSO' => 'Es muy costoso', 'NO LO CONSIDERA' => 'No lo considera necesario', 'NO SABE' => 'No sabe usarlo',
                'NO TIENE UN DISPOSITIVO' => 'No tiene un dispositivo para conectarse',
                'PUEDE ACCEDER DESDE' => 'Accede desde el trabajo, el estudio u otra vivienda',
                'AUNQUE EN LA ZONA' => 'Hay cobertura, pero el servicio es deficiente',
                'PUEDE CONECTARSE SIN COSTO' => 'Se conecta gratis en lugares públicos', 'NO HAY COBERTURA' => 'No hay cobertura', 'OTRA' => 'Otra']]),
            $c('Zona', 'texto', 'Atributo', ['valores' => $zonas]), $c('Porcentaje de hogares', 'numero', 'Valor')]],
    ['slug' => 'cti_razones_no_uso_internet', 'nombre' => 'Razón principal por la que las personas no usan Internet', 'hoja' => 'Personas que no usan Internet', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(), $c('Zona', 'texto', 'AREA', ['valores' => $zonas]),
            $c('Razón', 'texto', 'DETALLE', ['valores' => [
                'OTRA' => 'Otra', 'POR RAZONES DE SEGURIDAD' => 'Por seguridad o privacidad', 'NO LE TIENEN PERMITIDO' => 'No le tienen permitido usarlo',
                'NO HAY SERVICIO' => 'No hay cobertura', 'NO SABE' => 'No sabe usarlo', 'NO LO CONSIDERA' => 'No lo considera necesario', 'ES MUY COSTOSO' => 'Es muy costoso']]),
            $c('Sexo', 'texto', 'Sexo', ['valores' => $sexos]), $c('Porcentaje de personas', 'numero', 'Valor')]],
    ['slug' => 'cti_escucha_radio', 'nombre' => 'Personas de 5 años o más que escucharon radio en el hogar, según actividad', 'hoja' => 'Escuchan Radio', 'fuente' => $fuenteEcv,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(), $c('Zona', 'texto', 'ÁREA', ['valores' => $zonas]),
            $c('Actividad', 'texto', 'ACTIVIDAD DE ESCUCHA'), $c('Sexo', 'texto', 'SEXO', ['valores' => $sexos]),
            $c('Porcentaje de personas', 'numero', 'VALOR')]],
    ['slug' => 'cti_razones_no_compra', 'nombre' => 'Razones por las que no se compra por Internet', 'hoja' => 'Razones No compras Internet', 'fuente' => $fuenteEntic,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(),
            $c('Razón', 'texto', 'RAZONES', ['valores' => ['No le interesa' => 'No le interesa comprar por Internet', 'No sabe hacer' => 'No sabe comprar o pagar por Internet']]),
            $c('Sexo', 'texto', 'Sexo', ['valores' => $sexos]), $c('Porcentaje de personas', 'numero', 'Valor %')]],

    // ---- Educación digital y seguridad digital
    ['slug' => 'cti_bienes_sedes', 'nombre' => 'Unidades promedio de bienes TIC por sede educativa', 'hoja' => 'Bienes de sedes educativas', 'fuente' => $fuenteSedes,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(), $c('Bien TIC', 'texto', 'BIEN TIC'), $c('Tipo de institución', 'texto', 'Tipo Institución'),
            $c('Unidades promedio por sede', 'numero', 'Valor')]],
    ['slug' => 'cti_sedes_bienes_pedagogicos', 'nombre' => 'Sedes educativas con bienes TIC para uso pedagógico', 'hoja' => 'Sedes_edu acceso bienes TIC', 'fuente' => $fuenteSedes,
        'columnas' => [$c('Año', 'anio', 'AÑOS'), $colDepto(), $c('Bien o servicio', 'texto', 'BIENES TIC'), $c('Tipo de institución', 'texto', 'TIPO INSTITUCION'),
            $c('Porcentaje de sedes', 'numero', 'VALOR')]],
    ['slug' => 'cti_computadores_educar', 'nombre' => 'Equipos entregados por Computadores para Educar en Boyacá', 'hoja' => 'Computadores Educar',
        'fuente' => 'MinTIC · Computadores para Educar',
        'columnas' => [$c('Año', 'anio'), $c('Municipio', 'texto', 'Municipio', ['valores' => $munNombre]), $c('Provincia'),
            $c('Sede beneficiada'), $c('Tipo de beneficiario', 'texto', 'Tipo-Beneficiario'),
            $c('Equipo', 'texto', 'Equipo', ['valores' => ['Portatil' => 'Portátil']]), $c('Equipos', 'numero', 'Valor')]],
    ['slug' => 'cti_incidentes_seguridad', 'nombre' => 'Personas que sufrieron incidentes de seguridad digital', 'hoja' => 'Incidente seguridad digitales', 'fuente' => $fuenteEntic,
        'columnas' => [$c('Año', 'anio', 'AÑO'), $colDepto(), $c('Incidente', 'texto', 'Incidente', ['valores' => ['Extorci' => 'Extorsión a cambio de no divulgar información personal']]),
            $c('Sexo', 'texto', 'SEXO', ['valores' => $sexos]), $c('Porcentaje de personas', 'numero', 'TOTAL')]],
    ['slug' => 'cti_acciones_incidentes', 'nombre' => 'Acciones tras ser víctima de un incidente de seguridad digital', 'hoja' => 'Acciones victima de seguridad', 'fuente' => $fuenteEntic,
        'columnas' => [$c('Año', 'anio', 'AÑOS'), $colDepto(), $c('Acción', 'texto', 'Acciones Tomadas'),
            $c('Sexo', 'texto', 'Sexo', ['valores' => $sexos]), $c('Porcentaje de víctimas', 'numero', 'Valor')]],
    ['slug' => 'cti_delitos_informaticos', 'nombre' => 'Delitos informáticos denunciados en Boyacá', 'hoja' => 'Delitos Informáticos',
        'fuente' => 'Policía Nacional · SIEDCO, consolidado por la Secretaría de Gobierno de Boyacá',
        // Solo conteos: se agrupa por mes, municipio y conducta (sin la fecha exacta del hecho).
        'agrupar' => ['Casos'],
        'columnas' => [$c('Año', 'anio', 'año'), $c('Mes (número)', 'numero', 'Cod mes'), ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Mes (número)']],
            $colMunCod('COD_MUNI'), $c('Provincia'), $c('Conducta', 'texto', 'ARTICULO CONDUCTA'), $c('Artículo del Código Penal', 'texto', 'DESCRIPCION CONDUCTA'),
            $c('Casos', 'numero', 'CANTIDAD')]],
];
// Columnas para comparar Boyacá con el total nacional (hojas que traen la fila «Nacional»)
// o con el resto de la región (hojas que solo traen los cinco departamentos). Los nombres
// están pensados para el KPI con 'comparar': el valor que va de último en orden alfabético
// («Departamento de Boyacá») se compara con el anterior («Colombia» o «Centro oriente sin Boyacá»).
$REF_NAC = 'Colombia';
$REF_REG = 'Centro oriente sin Boyacá';
$BOY_CMP = 'Departamento de Boyacá';
$conNacional = ['cti_gobierno_digital', 'cti_brecha_digital', 'cti_hogares_internet', 'cti_hogares_campesinos_internet', 'cti_tenencia_bienes_tic',
    'cti_uso_internet', 'cti_uso_internet_campesinos', 'cti_sitios_uso_internet', 'cti_razones_hogar_sin_internet', 'cti_razones_no_uso_internet',
    'cti_escucha_radio', 'cti_razones_no_compra', 'cti_bienes_sedes', 'cti_sedes_bienes_pedagogicos', 'cti_incidentes_seguridad', 'cti_acciones_incidentes',
    'cti_ultima_milla'];
$conRegion = ['cti_accesos_fijos', 'cti_cobertura_movil', 'cti_velocidad_deptos', 'cti_tv_deptos'];
foreach ($datasets as &$d) {
    $d['excel'] = $excel;
    $origenDepto = null;
    foreach ($d['columnas'] as $col) {
        if ($col['n'] === 'Departamento') {
            $origenDepto = $col['o'] ?? 'Departamento';
        }
    }
    if ($origenDepto !== null && in_array($d['slug'], $conNacional, true)) {
        $d['columnas'][] = $c('Comparación nacional', 'texto', $origenDepto, ['valores' => ['TOTAL NACIONAL' => $REF_NAC, 'NACIONAL' => $REF_NAC, 'BOYAC' => $BOY_CMP]]);
    }
    if ($origenDepto !== null && in_array($d['slug'], $conRegion, true)) {
        $d['columnas'][] = $c('Comparación regional', 'texto', $origenDepto, ['valores' => ['BOYAC' => $BOY_CMP, 'BOGOT' => $REF_REG, 'CUNDINAMARCA' => $REF_REG, 'NORTE DE SANTANDER' => $REF_REG, 'SANTANDER' => $REF_REG]]);
    }
}
unset($d);

// ---------------------------------------------------------------- ayudas para páginas
/** KPI del valor de un territorio en el periodo elegido (o el último), comparado con el anterior. */
$kpiTerr = function (string $ds, string $terr, string $col, array $fmt, array $extra = []) use ($V, $M) {
    $fijos = array_merge([['col' => 'Departamento', 'val' => [$terr]]], $extra['fijos'] ?? []);
    $ignorar = array_values(array_unique(array_merge(['Departamento'], $extra['ignorar'] ?? [])));
    $medida = $extra['medida'] ?? $M($col);
    unset($extra['fijos'], $extra['ignorar'], $extra['medida']);

    return $V('kpi', $extra['titulo'] ?? $terr, $ds, array_merge([
        'medidas' => [$medida], 'fijos' => $fijos, 'ignorar' => $ignorar,
        'comparar' => 'Año', 'formato' => $fmt, 'ancho' => 6,
        'icono' => $terr === 'Boyacá' ? 'fa-location-dot' : 'fa-flag',
    ], array_diff_key($extra, ['titulo' => 1])));
};
/**
 * KPI de Boyacá frente a la referencia: el total nacional (o el resto de la región si la hoja no lo trae).
 * Muestra el valor de Boyacá en el último periodo (o el elegido) y la diferencia con la referencia
 * (en puntos porcentuales si el formato es %, si no en % relativo).
 */
$kpiVs = function (string $ds, string $col, array $fmt, array $extra = []) use ($V, $M, $REF_NAC, $REF_REG, $BOY_CMP) {
    $region = !empty($extra['region']);
    $comp = $region ? 'Comparación regional' : 'Comparación nacional';
    $ref = $region ? $REF_REG : $REF_NAC;
    $fijos = array_merge([['col' => $comp, 'val' => [$ref, $BOY_CMP]]], $extra['fijos'] ?? []);
    $ignorar = array_values(array_unique(array_merge(['Departamento', $comp], $extra['ignorar'] ?? [])));
    $medida = $extra['medida'] ?? $M($col);
    $titulo = $extra['titulo'] ?? 'Boyacá frente al total nacional';
    unset($extra['fijos'], $extra['ignorar'], $extra['medida'], $extra['titulo'], $extra['region']);

    return $V('kpi', $titulo, $ds, array_merge([
        'medidas' => [$medida], 'fijos' => $fijos, 'ignorar' => $ignorar,
        'comparar' => $comp, 'ultimo' => 'Año', 'formato' => $fmt, 'ancho' => 4, 'icono' => 'fa-scale-balanced',
        'subtitulo' => $region ? 'Diferencia con el resto de la región (Bogotá, Cundinamarca, Santander y Norte de Santander)' : 'Diferencia con el total nacional',
    ], $extra));
};
$notaCabecera = 'Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).';
$filtroDeptos = fn () => $F('Departamento', 'botones', true, 'todos');
$boy = [$fijo('Departamento', ['Boyacá'])];

$categorias = [];

// 1. Gestión de CTeI ------------------------------------------------------------
$conteoDis = [$M('Año', 'conteo', 'Diseños')];
$conteoPat = [$M('Año', 'conteo', 'Patentes')];
$conteoInv = [$M('Convocatoria', 'conteo', 'Investigadores')];
$gruposDist = [$M('Código GrupLAC', 'distintos', 'Grupos')];
$revDist = [$M('Revista', 'distintos', 'Revistas')];
$progDist = [$M('Código SNIES', 'distintos', 'Programas')];
$museos = [$M('Museo', 'conteo', 'Museos y centros')];
$millones = ['dec' => 0, 'pre' => '$', 'suf' => ' M'];
$categorias[] = ['nombre' => 'Gestión de ciencia, tecnología e innovación', 'slug' => 'gestion-ctei', 'icono' => 'fa-flask',
    'descripcion' => 'Propiedad industrial, inversión en ACTI, investigadores, grupos, revistas, posgrados y museos de Boyacá.',
    'paginas' => [
        ['titulo' => 'Diseños industriales', 'slug' => 'disenos-industriales',
            'descripcion' => 'Solicitudes presentadas y diseños concedidos a residentes en Boyacá. Elija el tipo de solicitud: presentar y conceder son etapas distintas del mismo trámite y no se suman.',
            'nota_fuente' => 'SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. Una fila = un diseño. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Tipo de solicitud', 'botones', false, 'Presentado'), $F('Año', 'botones'), $F('Dimensión', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista'), $F('Mes', 'lista')],
            'visuales' => [
                $V('kpi', 'Diseños presentados', 'cti_disenos_industriales', ['medidas' => $conteoDis, 'fijos' => [$fijo('Tipo de solicitud', ['Presentado'])], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-file-import']),
                $V('kpi', 'Diseños concedidos', 'cti_disenos_industriales', ['medidas' => $conteoDis, 'fijos' => [$fijo('Tipo de solicitud', ['Concedido'])], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-award']),
                $V('kpi', 'Municipios con diseños', 'cti_disenos_industriales', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot', 'subtitulo' => 'Según el tipo de solicitud elegido']),
                $V('columnas', 'Diseños por año y tipo de solicitud', 'cti_disenos_industriales', ['x' => 'Año', 'serie' => 'Tipo de solicitud', 'medidas' => $conteoDis, 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 8]),
                $V('dona', 'Por dimensión', 'cti_disenos_industriales', ['x' => 'Dimensión', 'medidas' => $conteoDis, 'formato' => $ent, 'ancho' => 4]),
                $V('mapa', 'Diseños por municipio', 'cti_disenos_industriales', ['x' => 'Municipio', 'medidas' => $conteoDis, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más diseños', 'cti_disenos_industriales', ['x' => 'Municipio', 'medidas' => $conteoDis, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Presentados y concedidos por provincia', 'cti_disenos_industriales', ['x' => 'Provincia', 'serie' => 'Tipo de solicitud', 'medidas' => $conteoDis, 'ignorar' => ['Tipo de solicitud'], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Patentes', 'slug' => 'patentes',
            'descripcion' => 'Patentes de invención y de modelo de utilidad de residentes en Boyacá: solicitudes presentadas, publicadas y concedidas. Son etapas del mismo trámite: elija una, no se suman.',
            'nota_fuente' => 'SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. Una fila = una patente en una etapa del trámite. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Tipo de solicitud', 'botones', false, 'Presentadas'), $F('Naturaleza', 'botones'), $F('Año', 'botones'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Presentadas', 'cti_patentes', ['medidas' => $conteoPat, 'fijos' => [$fijo('Tipo de solicitud', ['Presentadas'])], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-file-import']),
                $V('kpi', 'Publicadas', 'cti_patentes', ['medidas' => $conteoPat, 'fijos' => [$fijo('Tipo de solicitud', ['Publicadas'])], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-newspaper']),
                $V('kpi', 'Concedidas', 'cti_patentes', ['medidas' => $conteoPat, 'fijos' => [$fijo('Tipo de solicitud', ['Concedidas'])], 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-award']),
                $V('columnas', 'Patentes por año y etapa del trámite', 'cti_patentes', ['x' => 'Año', 'serie' => 'Tipo de solicitud', 'medidas' => $conteoPat, 'ignorar' => ['Tipo de solicitud'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 8]),
                $V('dona', 'Por naturaleza', 'cti_patentes', ['x' => 'Naturaleza', 'medidas' => $conteoPat, 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Por provincia y etapa', 'cti_patentes', ['x' => 'Provincia', 'serie' => 'Tipo de solicitud', 'medidas' => $conteoPat, 'ignorar' => ['Tipo de solicitud'], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Por municipio', 'cti_patentes', ['x' => 'Municipio', 'medidas' => $conteoPat, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Por sector tecnológico', 'cti_patentes', ['x' => 'Sector tecnológico', 'medidas' => $conteoPat, 'orden' => 'desc', 'top' => 12, 'formato' => $ent, 'ancho' => 12, 'alto' => 'm',
                    'nota' => 'Una patente puede declarar varios sectores: se muestran tal como vienen en la fuente.']),
            ]],
        ['titulo' => 'Inversión en ACTI', 'slug' => 'inversion-acti',
            'descripcion' => 'Inversión en actividades de ciencia, tecnología e innovación (ACTI) y sus componentes: I+D, formación científica, servicios científicos, administración e innovación.',
            'nota_fuente' => 'Minciencias · la ciencia en cifras, 2000 a 2023. La hoja no indica unidades ni territorio; por su magnitud corresponde a Boyacá, con la inversión en millones de pesos y el PIB en miles de millones. El porcentaje del PIB se calcula con esa lectura (coincide con la serie de Boyacá del indicador 4017 del portal). La hoja no trae el total nacional; la referencia nacional está en el indicador 4017 (OCyT).',
            'filtros' => [$F('Año', 'lista')],
            'visuales' => [
                $V('kpi', 'Inversión total en ACTI', 'cti_inversion_acti', ['medidas' => [$M('Total ACTI')], 'comparar' => 'Año', 'formato' => $millones, 'ancho' => 4, 'icono' => 'fa-sack-dollar', 'mejor' => 'mayor']),
                $V('kpi', 'Inversión en I+D', 'cti_inversion_acti', ['medidas' => [$M('I+D')], 'comparar' => 'Año', 'formato' => $millones, 'ancho' => 4, 'icono' => 'fa-microscope', 'mejor' => 'mayor']),
                $V('kpi', 'ACTI como porcentaje del PIB', 'cti_inversion_acti', ['medidas' => [$M('Total ACTI', 'razon', 'ACTI / PIB', ['div' => 'PIB (miles de millones)', 'factor' => 0.1])], 'comparar' => 'Año', 'formato' => ['dec' => 2, 'suf' => '%'], 'ancho' => 4, 'icono' => 'fa-percent', 'mejor' => 'mayor']),
                $V('columnas', 'Inversión en ACTI por componente', 'cti_inversion_acti', ['x' => 'Año', 'medidas' => [$M('I+D'), $M('Formación científica'), $M('Servicios científicos'), $M('Administración'), $M('Innovación')], 'apilar' => true, 'formato' => $millones, 'ancho' => 12, 'alto' => 'l']),
                $V('lineas', 'ACTI como porcentaje del PIB', 'cti_inversion_acti', ['x' => 'Año', 'medidas' => [$M('Total ACTI', 'razon', 'ACTI / PIB', ['div' => 'PIB (miles de millones)', 'factor' => 0.1])], 'formato' => ['dec' => 2, 'suf' => '%'], 'ancho' => 6]),
                $V('lineas', 'PIB (miles de millones de pesos)', 'cti_inversion_acti', ['x' => 'Año', 'medidas' => [$M('PIB (miles de millones)')], 'formato' => $ent, 'ancho' => 6]),
                $V('tabla', 'Tabla de valores', 'cti_inversion_acti', ['columnas' => ['Año', 'I+D', 'Formación científica', 'Servicios científicos', 'Administración', 'Innovación', 'Total ACTI', 'PIB (miles de millones)'], 'ancho' => 12, 'alto' => 'm']),
            ]],
        ['titulo' => 'Investigadores reconocidos', 'slug' => 'investigadores',
            'descripcion' => 'Investigadores reconocidos por Minciencias que residen en Boyacá, por convocatoria, categoría, género, nivel de formación y área. Solo se publican conteos: el tablero no incluye el identificador ni la edad de cada persona.',
            'nota_fuente' => 'Minciencias · convocatorias de reconocimiento y medición 640 (2013) a 894 (2021). Un investigador cuenta una vez por convocatoria. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Convocatoria', 'botones', false, 'ultimo'), $F('Género', 'botones'), $F('Categoría', 'botones'), $F('Nivel de formación', 'lista'),
                $F('Gran área', 'lista'), $F('Municipio', 'lista'), $F('Institución de afiliación', 'lista')],
            'visuales' => [
                $V('kpi', 'Investigadores', 'cti_investigadores', ['medidas' => $conteoInv, 'comparar' => 'Convocatoria', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-graduate', 'mejor' => 'mayor']),
                $V('kpi', 'Mujeres', 'cti_investigadores', ['medidas' => $conteoInv, 'fijos' => [$fijo('Género', ['Femenino'])], 'ignorar' => ['Género'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-person-dress']),
                $V('kpi', 'Sénior o emérito', 'cti_investigadores', ['medidas' => $conteoInv, 'fijos' => [$fijo('Categoría', ['Sénior', 'Emérito'])], 'ignorar' => ['Categoría'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-medal']),
                $V('kpi', 'Con doctorado o posdoctorado', 'cti_investigadores', ['medidas' => $conteoInv, 'fijos' => [$fijo('Nivel de formación', ['Doctorado', 'Postdoctorado'])], 'ignorar' => ['Nivel de formación'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-scroll']),
                $V('columnas', 'Investigadores por convocatoria y categoría', 'cti_investigadores', ['x' => 'Convocatoria', 'serie' => 'Categoría', 'apilar' => true, 'medidas' => $conteoInv, 'ignorar' => ['Convocatoria'], 'formato' => $ent, 'ancho' => 8]),
                $V('dona', 'Por género', 'cti_investigadores', ['x' => 'Género', 'medidas' => $conteoInv, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Por gran área y género', 'cti_investigadores', ['x' => 'Gran área', 'serie' => 'Género', 'medidas' => $conteoInv, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Por nivel de formación', 'cti_investigadores', ['x' => 'Nivel de formación', 'medidas' => $conteoInv, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Municipio de residencia', 'cti_investigadores', ['x' => 'Municipio', 'medidas' => $conteoInv, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'nota' => 'Los municipios con menos de 20 investigadores se agrupan en «Otros municipios».']),
                $V('barras', 'Instituciones de afiliación', 'cti_investigadores', ['x' => 'Institución de afiliación', 'medidas' => $conteoInv, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'nota' => 'Las instituciones con pocos investigadores se agrupan en «Otras instituciones»; 135 registros no traen institución.']),
                $V('columnas', 'Por grupo de edad y género', 'cti_investigadores', ['x' => 'Grupo de edad', 'serie' => 'Género', 'medidas' => $conteoInv, 'orden' => 'x', 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Grupos de investigación', 'slug' => 'grupos-investigacion',
            'descripcion' => 'Grupos de investigación reconocidos por Minciencias con sede en Boyacá, por clasificación (A1 la más alta), área, institución avaladora y municipio.',
            'nota_fuente' => 'Minciencias · convocatorias 640 (2013) a 894 (2021). Un grupo cuenta una vez por convocatoria. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Convocatoria', 'botones', false, 'ultimo'), $F('Clasificación', 'botones'), $F('Gran área', 'lista'), $F('Municipio', 'lista'), $F('Institución avaladora', 'lista')],
            'visuales' => [
                $V('kpi', 'Grupos reconocidos', 'cti_grupos_investigacion', ['medidas' => $gruposDist, 'comparar' => 'Convocatoria', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-people-group', 'mejor' => 'mayor']),
                $V('kpi', 'En categoría A1 o A', 'cti_grupos_investigacion', ['medidas' => $gruposDist, 'fijos' => [$fijo('Clasificación', ['A1', 'A'])], 'ignorar' => ['Clasificación'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-star']),
                $V('kpi', 'Instituciones avaladoras', 'cti_grupos_investigacion', ['medidas' => [$M('Institución avaladora', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-building-columns']),
                $V('columnas', 'Grupos por convocatoria y clasificación', 'cti_grupos_investigacion', ['x' => 'Convocatoria', 'serie' => 'Clasificación', 'apilar' => true, 'medidas' => $gruposDist, 'ignorar' => ['Convocatoria'], 'formato' => $ent, 'ancho' => 8]),
                $V('dona', 'Por clasificación', 'cti_grupos_investigacion', ['x' => 'Clasificación', 'medidas' => $gruposDist, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Por gran área', 'cti_grupos_investigacion', ['x' => 'Gran área', 'medidas' => $gruposDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Por programa nacional de CTeI', 'cti_grupos_investigacion', ['x' => 'Programa nacional de CTeI', 'medidas' => $gruposDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Municipio sede', 'cti_grupos_investigacion', ['x' => 'Municipio', 'medidas' => $gruposDist, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Instituciones avaladoras', 'cti_grupos_investigacion', ['x' => 'Institución avaladora', 'medidas' => $gruposDist, 'orden' => 'desc', 'top' => 10, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Grupos', 'cti_grupos_investigacion', ['columnas' => ['Grupo', 'Clasificación', 'Institución avaladora', 'Gran área', 'Municipio', 'Antigüedad (años)'], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Revistas indexadas en Publindex', 'slug' => 'revistas-indexadas',
            'descripcion' => 'Revistas científicas editadas en Boyacá clasificadas en el Índice Bibliográfico Nacional Publindex, por año de vigencia y categoría (A1 la más alta).',
            'nota_fuente' => 'Minciencias · Publindex, vigencias 2004 a 2022. Una fila = una revista en un año de vigencia. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Año de vigencia', 'botones', false, 'ultimo'), $F('Categoría', 'botones'), $F('Institución editora', 'lista'), $F('Gran área', 'lista')],
            'visuales' => [
                $V('kpi', 'Revistas indexadas', 'cti_revistas_indexadas', ['medidas' => $revDist, 'comparar' => 'Año de vigencia', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-book-open', 'mejor' => 'mayor']),
                $V('kpi', 'En categoría A1 o A2', 'cti_revistas_indexadas', ['medidas' => $revDist, 'fijos' => [$fijo('Categoría', ['A1', 'A2'])], 'ignorar' => ['Categoría'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-star']),
                $V('kpi', 'Instituciones editoras', 'cti_revistas_indexadas', ['medidas' => [$M('Institución editora', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-building-columns']),
                $V('columnas', 'Revistas por año de vigencia y categoría', 'cti_revistas_indexadas', ['x' => 'Año de vigencia', 'serie' => 'Categoría', 'apilar' => true, 'medidas' => $revDist, 'ignorar' => ['Año de vigencia'], 'formato' => $ent, 'ancho' => 12]),
                $V('barras', 'Por institución editora y categoría', 'cti_revistas_indexadas', ['x' => 'Institución editora', 'serie' => 'Categoría', 'apilar' => true, 'medidas' => $revDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Por gran área', 'cti_revistas_indexadas', ['x' => 'Gran área', 'medidas' => $revDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('tabla', 'Revistas', 'cti_revistas_indexadas', ['columnas' => ['Revista', 'Institución editora', 'Categoría', 'Área del conocimiento', 'Municipio', 'Año de vigencia'], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Maestrías y doctorados', 'slug' => 'maestrias-doctorados',
            'descripcion' => 'Oferta de programas de maestría y doctorado en Boyacá por institución, modalidad y área de conocimiento.',
            'nota_fuente' => 'Ministerio de Educación · SNIES (consulta pública de programas). Por defecto se muestran los programas activos. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Estado del programa', 'botones', false, 'Activo'), $F('Nivel de formación', 'botones'), $F('Sector', 'botones'), $F('Modalidad', 'lista'),
                $F('Institución', 'lista'), $F('Municipio de oferta', 'lista'), $F('Área de conocimiento', 'lista'), $F('Año de registro en el SNIES', 'lista')],
            'visuales' => [
                $V('kpi', 'Programas', 'cti_programas_posgrado', ['medidas' => $progDist, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-graduation-cap']),
                $V('kpi', 'Maestrías', 'cti_programas_posgrado', ['medidas' => $progDist, 'fijos' => [$fijo('Nivel de formación', ['Maestría'])], 'ignorar' => ['Nivel de formación'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-user-graduate']),
                $V('kpi', 'Doctorados', 'cti_programas_posgrado', ['medidas' => $progDist, 'fijos' => [$fijo('Nivel de formación', ['Doctorado'])], 'ignorar' => ['Nivel de formación'], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-scroll']),
                $V('kpi', 'Instituciones', 'cti_programas_posgrado', ['medidas' => [$M('Institución', 'distintos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-building-columns']),
                $V('dona', 'Nivel de formación', 'cti_programas_posgrado', ['x' => 'Nivel de formación', 'medidas' => $progDist, 'formato' => $ent, 'ancho' => 4]),
                $V('dona', 'Sector', 'cti_programas_posgrado', ['x' => 'Sector', 'medidas' => $progDist, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Modalidad por nivel de formación', 'cti_programas_posgrado', ['x' => 'Modalidad', 'serie' => 'Nivel de formación', 'medidas' => $progDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Instituciones por nivel de formación', 'cti_programas_posgrado', ['x' => 'Institución', 'serie' => 'Nivel de formación', 'medidas' => $progDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Área de conocimiento por nivel de formación', 'cti_programas_posgrado', ['x' => 'Área de conocimiento', 'serie' => 'Nivel de formación', 'medidas' => $progDist, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Programas por año de registro en el SNIES', 'cti_programas_posgrado', ['x' => 'Año de registro en el SNIES', 'medidas' => $progDist, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 12, 'alto' => 's']),
                $V('tabla', 'Programas ofrecidos', 'cti_programas_posgrado', ['columnas' => ['Programa', 'Institución', 'Nivel de formación', 'Modalidad', 'Municipio de oferta', 'Año de registro en el SNIES'], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Museos y centros de ciencia', 'slug' => 'museos-centros-ciencia',
            'descripcion' => 'Museos, centros de ciencia, jardines y observatorios de Boyacá por categoría temática, provincia y municipio.',
            'nota_fuente' => 'Ministerio de las Culturas · SIMCO y páginas de los museos (inventario del Observatorio, sin fecha de corte). No se publican direcciones ni contactos. La hoja solo trae Boyacá: no hay referencia nacional.',
            'filtros' => [$F('Clasificación', 'botones'), $F('Categoría temática', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Museos y centros', 'cti_museos', ['medidas' => $museos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-building-columns']),
                $V('kpi', 'Municipios con museos', 'cti_museos', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('kpi', 'Dedicados a ciencia y naturaleza', 'cti_museos', ['medidas' => $museos, 'fijos' => [$fijo('Categoría temática', ['Paleontología y ciencias naturales', 'Ciencia y tecnología'])], 'ignorar' => ['Categoría temática'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flask']),
                $V('barras', 'Por categoría temática', 'cti_museos', ['x' => 'Categoría temática', 'medidas' => $museos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Por clasificación', 'cti_museos', ['x' => 'Clasificación', 'medidas' => $museos, 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Museos por municipio', 'cti_museos', ['x' => 'Municipio', 'medidas' => $museos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por provincia', 'cti_museos', ['x' => 'Provincia', 'medidas' => $museos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Museos y centros de ciencia', 'cti_museos', ['columnas' => ['Museo', 'Clasificación', 'Categoría temática', 'Municipio', 'Provincia'], 'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

// 2. Acceso y conectividad digital ---------------------------------------------------
$cob = [$M('Con cobertura', 'promedio', '% con cobertura', ['factor' => 100])];
$penetracion = $M('Accesos', 'razon', 'Accesos por cada 100 habitantes', ['div' => 'Población', 'factor' => 100]);
$categorias[] = ['nombre' => 'Acceso y conectividad digital', 'slug' => 'acceso-conectividad', 'icono' => 'fa-wifi',
    'descripcion' => 'Gobierno digital, brecha digital, hogares conectados, accesos fijos, velocidad, cobertura móvil y Última Milla en Boyacá frente al país y la región.',
    'paginas' => [
        ['titulo' => 'Índice de Gobierno Digital', 'slug' => 'gobierno-digital',
            'descripcion' => 'Mediana del Índice de Gobierno Digital de las entidades públicas de cada departamento (0 a 100; mayor es mejor).',
            'nota_fuente' => 'MinTIC · Índice de Gobierno Digital (medición del FURAG), 2019 a 2025. ' . $notaCabecera,
            'filtros' => [$F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_gobierno_digital', 'Boyacá', 'Índice de Gobierno Digital', ['dec' => 1], ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_gobierno_digital', 'Índice de Gobierno Digital', ['dec' => 1], ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_gobierno_digital', 'Total nacional', 'Índice de Gobierno Digital', ['dec' => 1], ['mejor' => 'mayor', 'ancho' => 4]),
                $V('lineas', 'Evolución por departamento', 'cti_gobierno_digital', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Índice de Gobierno Digital')], 'formato' => ['dec' => 1], 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el último año', 'cti_gobierno_digital', ['x' => 'Departamento', 'medidas' => [$M('Índice de Gobierno Digital')], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 4, 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('matriz', 'Tabla de valores', 'cti_gobierno_digital', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Índice de Gobierno Digital')], 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Índice de Brecha Digital', 'slug' => 'brecha-digital',
            'descripcion' => 'Distancia de la población frente al aprovechamiento pleno de las TIC (0 a 1; menor es mejor) y sus cuatro dimensiones. Elija el componente.',
            'nota_fuente' => 'MinTIC · Índice de Brecha Digital, 2020 a 2025. ' . $notaCabecera,
            'filtros' => [$F('Componente', 'botones', false, 'Índice de Brecha Digital'), $F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_brecha_digital', 'Boyacá', 'Valor', $ind, ['mejor' => 'menor', 'ancho' => 4]),
                $kpiVs('cti_brecha_digital', 'Valor', $ind, ['mejor' => 'menor', 'ancho' => 4]),
                $kpiTerr('cti_brecha_digital', 'Total nacional', 'Valor', $ind, ['mejor' => 'menor', 'ancho' => 4]),
                $V('lineas', 'Evolución por departamento', 'cti_brecha_digital', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Valor')], 'formato' => $ind, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('barras', 'Comparación en el último año', 'cti_brecha_digital', ['x' => 'Departamento', 'medidas' => [$M('Valor')], 'ultimo' => 'Año', 'orden' => 'asc', 'formato' => $ind, 'ancho' => 6, 'resaltar' => 'Boyacá', 'etiquetas' => true, 'nota' => 'De menor a mayor brecha.']),
                $V('columnas', 'Las cuatro dimensiones por departamento en el último año', 'cti_brecha_digital', ['x' => 'Departamento', 'serie' => 'Componente', 'medidas' => [$M('Valor')], 'fijos' => [['col' => 'Componente', 'excluir' => ['Índice de Brecha Digital']]], 'ignorar' => ['Componente'], 'ultimo' => 'Año', 'formato' => $ind, 'ancho' => 12]),
                $V('matriz', 'Tabla del componente elegido', 'cti_brecha_digital', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Valor')], 'formato' => $ind, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Hogares con Internet', 'slug' => 'hogares-internet',
            'descripcion' => 'Porcentaje de hogares con conexión a Internet, por tipo de conexión (fija o móvil) y zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2020 a 2025. ' . $notaCabecera . ' Un hogar puede tener conexión fija y móvil a la vez.',
            'filtros' => [$F('Tipo de conexión', 'botones', false, 'Hogares con Internet'), $F('Zona', 'botones', false, 'Total'), $F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_hogares_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 3]),
                $kpiVs('cti_hogares_internet', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 3]),
                $kpiTerr('cti_hogares_internet', 'Total nacional', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 3]),
                $kpiVs('cti_hogares_internet', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá rural frente al rural nacional', 'fijos' => [$fijo('Zona', [$ZONA_RURAL])], 'ignorar' => ['Zona'], 'mejor' => 'mayor', 'ancho' => 3]),
                $V('columnas', 'Boyacá y total nacional por año', 'cti_hogares_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Boyacá: conexión fija y móvil', 'cti_hogares_internet', ['x' => 'Año', 'serie' => 'Tipo de conexión', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [$fijo('Departamento', ['Boyacá']), $fijo('Tipo de conexión', ['Fijo', 'Móvil'])], 'ignorar' => ['Departamento', 'Tipo de conexión'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Cabecera y zona rural por departamento', 'cti_hogares_internet', ['x' => 'Año', 'serie' => 'Zona', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Zona'], 'formato' => $pct, 'ancho' => 12]),
                $V('matriz', 'Tabla de valores', 'cti_hogares_internet', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Hogares campesinos con Internet', 'slug' => 'hogares-campesinos-internet',
            'descripcion' => 'Porcentaje de hogares campesinos con conexión a Internet, en total y por tipo de conexión.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina), 2020 a 2025. ' . $notaCabecera,
            'filtros' => [$F('Tipo de conexión', 'botones', false, 'Hogares con Internet'), $F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_hogares_campesinos_internet', 'Boyacá', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_hogares_campesinos_internet', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_hogares_campesinos_internet', 'Total nacional', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $V('columnas', 'Boyacá y total nacional por año', 'cti_hogares_campesinos_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Evolución por departamento', 'cti_hogares_campesinos_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Conexión fija y móvil por departamento', 'cti_hogares_campesinos_internet', ['x' => 'Año', 'serie' => 'Tipo de conexión', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [$fijo('Tipo de conexión', ['Fijo', 'Móvil'])], 'ignorar' => ['Tipo de conexión'], 'formato' => $pct, 'ancho' => 12]),
                $V('matriz', 'Tabla de valores', 'cti_hogares_campesinos_internet', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Accesos fijos a Internet', 'slug' => 'accesos-fijos-internet',
            'descripcion' => 'Accesos fijos a Internet en servicio y accesos por cada 100 habitantes (penetración), por departamento y municipio. Las cifras son del trimestre elegido: no se suman trimestres.',
            'nota_fuente' => 'MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Penetración = accesos / población DANE × 100. La hoja no trae el total nacional.',
            'filtros' => [$F('Periodo', 'lista', false, 'ultimo'), $filtroDeptos(), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Boyacá · accesos fijos', 'cti_accesos_fijos', ['medidas' => [$M('Accesos')], 'fijos' => $boy, 'ignorar' => ['Departamento'], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-location-dot', 'mejor' => 'mayor']),
                $V('kpi', 'Boyacá · accesos por cada 100 habitantes', 'cti_accesos_fijos', ['medidas' => [$penetracion], 'fijos' => $boy, 'ignorar' => ['Departamento'], 'comparar' => 'Periodo', 'formato' => ['dec' => 1], 'ancho' => 3, 'icono' => 'fa-house-signal', 'mejor' => 'mayor']),
                $kpiVs('cti_accesos_fijos', 'Accesos', ['dec' => 1], ['region' => true, 'medida' => $penetracion, 'titulo' => 'Penetración: Boyacá frente al resto de la región', 'ultimo' => 'Periodo', 'ignorar' => ['Provincia', 'Municipio'], 'mejor' => 'mayor', 'ancho' => 3,
                    'nota' => 'Penetración = accesos fijos / población DANE × 100, de Boyacá y del conjunto Bogotá, Cundinamarca, Santander y Norte de Santander. La hoja no trae el total nacional.']),
                $V('kpi', 'Cinco departamentos · accesos fijos', 'cti_accesos_fijos', ['medidas' => [$M('Accesos')], 'ignorar' => ['Provincia', 'Municipio'], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-wifi', 'subtitulo' => 'Departamentos elegidos (la hoja no trae el total nacional)']),
                $V('columnas', 'Boyacá: accesos por trimestre', 'cti_accesos_fijos', ['x' => 'Periodo', 'medidas' => [$M('Accesos')], 'fijos' => $boy, 'ignorar' => ['Departamento', 'Periodo'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Penetración por departamento', 'cti_accesos_fijos', ['x' => 'Periodo', 'serie' => 'Departamento', 'medidas' => [$penetracion], 'ignorar' => ['Periodo', 'Provincia', 'Municipio'], 'formato' => ['dec' => 1], 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('dona', 'Participación de cada departamento en los accesos de la región', 'cti_accesos_fijos', ['x' => 'Departamento', 'medidas' => [$M('Accesos')], 'ignorar' => ['Provincia', 'Municipio'], 'formato' => $ent, 'ancho' => 6,
                    'nota' => 'Participación = accesos del departamento / accesos de los cinco departamentos.']),
                $V('barras', 'Penetración por departamento', 'cti_accesos_fijos', ['x' => 'Departamento', 'medidas' => [$penetracion], 'ignorar' => ['Provincia', 'Municipio'], 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 6, 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('mapa', 'Boyacá: accesos por cada 100 habitantes', 'cti_accesos_fijos', ['x' => 'Municipio', 'medidas' => [$penetracion], 'fijos' => $boy, 'ignorar' => ['Departamento'], 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: municipios con más accesos', 'cti_accesos_fijos', ['x' => 'Municipio', 'medidas' => [$M('Accesos'), $penetracion], 'fijos' => $boy, 'ignorar' => ['Departamento'], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: penetración por provincia', 'cti_accesos_fijos', ['x' => 'Provincia', 'medidas' => [$penetracion], 'fijos' => $boy, 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Velocidad de Internet fijo', 'slug' => 'velocidad-internet-fijo',
            'descripcion' => 'Accesos fijos a Internet según la velocidad de bajada contratada y la tecnología. Más accesos en los rangos altos indican mejor velocidad.',
            'nota_fuente' => 'MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Cifras del trimestre elegido. La velocidad promedio ponderada por accesos (la cifra oficial) necesita una columna velocidad × accesos que la hoja no trae; el tablero muestra la distribución de los accesos por rango.',
            'filtros' => [$F('Periodo', 'lista', false, 'ultimo'), $filtroDeptos(), $F('Tecnología', 'lista'), $F('Rango de velocidad', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Boyacá · accesos fijos', 'cti_velocidad_boyaca', ['medidas' => [$M('Accesos')], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot', 'mejor' => 'mayor']),
                $V('kpi', 'Boyacá · accesos de 100 Mbps o más', 'cti_velocidad_boyaca', ['medidas' => [$M('Accesos')], 'fijos' => [$fijo('Rango de velocidad', $RANGOS_100)], 'ignorar' => ['Rango de velocidad'], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-gauge-high', 'mejor' => 'mayor']),
                $V('kpi', 'Boyacá · accesos por fibra óptica', 'cti_velocidad_boyaca', ['medidas' => [$M('Accesos')], 'fijos' => [$fijo('Tecnología', ['Fibra óptica'])], 'ignorar' => ['Tecnología'], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-bolt', 'mejor' => 'mayor']),
                $V('columnas', 'Boyacá: accesos por rango de velocidad y trimestre', 'cti_velocidad_boyaca', ['x' => 'Periodo', 'serie' => 'Rango de velocidad', 'apilar' => true, 'medidas' => [$M('Accesos')], 'ignorar' => ['Periodo'], 'formato' => $ent, 'ancho' => 12, 'alto' => 'l']),
                $V('dona', 'Boyacá: accesos por rango de velocidad', 'cti_velocidad_boyaca', ['x' => 'Rango de velocidad', 'medidas' => [$M('Accesos')], 'formato' => $ent, 'ancho' => 6,
                    'nota' => 'Compárela con la dona del resto de la región: el porcentaje de cada rango es accesos del rango / accesos totales.']),
                $V('dona', 'Resto de la región: accesos por rango de velocidad', 'cti_velocidad_deptos', ['x' => 'Rango de velocidad', 'medidas' => [$M('Accesos')], 'fijos' => [$fijo('Comparación regional', [$REF_REG])], 'ignorar' => ['Departamento'], 'formato' => $ent, 'ancho' => 6,
                    'nota' => 'Bogotá, Cundinamarca, Santander y Norte de Santander. La hoja no trae el total nacional.']),
                $V('barras', 'Departamentos: accesos por rango de velocidad', 'cti_velocidad_deptos', ['x' => 'Departamento', 'serie' => 'Rango de velocidad', 'apilar' => true, 'medidas' => [$M('Accesos')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: rango de velocidad por tecnología', 'cti_velocidad_boyaca', ['x' => 'Tecnología', 'serie' => 'Rango de velocidad', 'apilar' => true, 'medidas' => [$M('Accesos')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Boyacá: accesos de 100 Mbps o más por municipio', 'cti_velocidad_boyaca', ['x' => 'Municipio', 'medidas' => [$M('Accesos')], 'fijos' => [$fijo('Rango de velocidad', $RANGOS_100)], 'ignorar' => ['Rango de velocidad'], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: municipios con más accesos y su velocidad', 'cti_velocidad_boyaca', ['x' => 'Municipio', 'serie' => 'Rango de velocidad', 'apilar' => true, 'medidas' => [$M('Accesos')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Cobertura del servicio móvil', 'slug' => 'cobertura-movil',
            'descripcion' => 'Porcentaje de localidades (cabeceras municipales y centros poblados) con cobertura de cada operador, por tecnología. Elija la tecnología y, si quiere, el operador.',
            'nota_fuente' => 'MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Cada localidad cuenta una vez por operador: sin elegir operador, el porcentaje es el promedio de los cuatro. La hoja trae LTE en cero en todas las filas, por eso no se muestra.',
            'filtros' => [$F('Tecnología', 'botones', false, '4G'), $F('Periodo', 'lista', false, 'ultimo'), $filtroDeptos(), $F('Operador', 'botones'), $F('Localidad', 'botones'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Boyacá · tecnología elegida', 'cti_cobertura_movil', ['medidas' => $cob, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'comparar' => 'Periodo', 'formato' => $pct, 'ancho' => 3, 'icono' => 'fa-tower-cell', 'mejor' => 'mayor']),
                $kpiVs('cti_cobertura_movil', 'Con cobertura', $pct, ['region' => true, 'medida' => $cob[0], 'titulo' => 'Tecnología elegida: Boyacá frente al resto de la región', 'ultimo' => 'Periodo', 'ignorar' => ['Municipio'], 'mejor' => 'mayor', 'ancho' => 3,
                    'nota' => 'Porcentaje de pares localidad-operador con cobertura en Boyacá y en Bogotá, Cundinamarca, Santander y Norte de Santander juntos. La hoja no trae el total nacional.']),
                $V('kpi', 'Boyacá · 4G', 'cti_cobertura_movil', ['medidas' => $cob, 'fijos' => array_merge($boy, [$fijo('Tecnología', ['4G'])]), 'ignorar' => ['Departamento', 'Tecnología'], 'comparar' => 'Periodo', 'formato' => $pct, 'ancho' => 3, 'icono' => 'fa-signal', 'mejor' => 'mayor']),
                $V('kpi', 'Boyacá · 5G', 'cti_cobertura_movil', ['medidas' => $cob, 'fijos' => array_merge($boy, [$fijo('Tecnología', ['5G'])]), 'ignorar' => ['Departamento', 'Tecnología'], 'comparar' => 'Periodo', 'formato' => $pct, 'ancho' => 3, 'icono' => 'fa-wifi', 'mejor' => 'mayor']),
                $V('columnas', 'Cobertura por departamento y tecnología', 'cti_cobertura_movil', ['x' => 'Departamento', 'serie' => 'Tecnología', 'medidas' => $cob, 'ignorar' => ['Tecnología'], 'formato' => $pct, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Cobertura por operador y departamento', 'cti_cobertura_movil', ['x' => 'Operador', 'serie' => 'Departamento', 'medidas' => $cob, 'ignorar' => ['Operador'], 'formato' => $pct, 'ancho' => 6]),
                $V('lineas', 'Boyacá: evolución por tecnología', 'cti_cobertura_movil', ['x' => 'Periodo', 'serie' => 'Tecnología', 'medidas' => $cob, 'fijos' => $boy, 'ignorar' => ['Departamento', 'Periodo', 'Tecnología'], 'formato' => $pct, 'ancho' => 12]),
                $V('mapa', 'Boyacá: cobertura por municipio', 'cti_cobertura_movil', ['x' => 'Municipio', 'medidas' => $cob, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'formato' => $pct, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: municipios con menor cobertura', 'cti_cobertura_movil', ['x' => 'Municipio', 'medidas' => $cob, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'orden' => 'asc', 'top' => 20, 'formato' => $pct, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Proyecto Última Milla', 'slug' => 'ultima-milla',
            'descripcion' => 'Inversión del proyecto Última Milla de MinTIC (conexión de hogares de estratos 1 y 2) por departamento, con su fecha de corte.',
            'nota_fuente' => 'MinTIC · proyecto Última Milla, 2020 a 2024, millones de pesos. Cada año es el valor reportado a su fecha de corte (los valores se repiten de un año a otro: parecen acumulados), por eso no se suman años. La hoja no trae el número de hogares conectados. Participación de Boyacá en la inversión nacional (Boyacá / total nacional, calculada con esta hoja): 1,6 % en 2020, 4,3 % en 2021 y 3,9 % en 2022 a 2024; el total nacional baja de 465.348 en 2020 a 228.268 en 2021, lo que contradice que sean acumulados.',
            'filtros' => [$F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_ultima_milla', 'Boyacá', 'Inversión (millones de pesos)', $millones),
                $kpiTerr('cti_ultima_milla', 'Total nacional', 'Inversión (millones de pesos)', $millones),
                $V('columnas', 'Inversión por departamento y año', 'cti_ultima_milla', ['x' => 'Departamento', 'serie' => 'Año', 'medidas' => [$M('Inversión (millones de pesos)')], 'fijos' => [['col' => 'Departamento', 'excluir' => ['Total nacional']]], 'formato' => $millones, 'ancho' => 8]),
                $V('lineas', 'Boyacá por año', 'cti_ultima_milla', ['x' => 'Año', 'medidas' => [$M('Inversión (millones de pesos)')], 'fijos' => $boy, 'ignorar' => ['Departamento'], 'formato' => $millones, 'etiquetas' => true, 'ancho' => 4]),
                $V('tabla', 'Tabla de valores', 'cti_ultima_milla', ['columnas' => ['Año', 'Fecha de corte', 'Departamento', 'Inversión (millones de pesos)'], 'ancho' => 12, 'alto' => 'm']),
            ]],
    ]];

// 3. Infraestructura y servicios TIC ------------------------------------------------------
$conex = [$M('Conexiones')];
$lin = [$M('Líneas')];
$categorias[] = ['nombre' => 'Infraestructura y servicios TIC', 'slug' => 'infraestructura-servicios', 'icono' => 'fa-tower-broadcast',
    'descripcion' => 'Televisión por suscripción y telefonía fija: conexiones y líneas por departamento, municipio, tecnología, segmento y operador.',
    'paginas' => [
        ['titulo' => 'Televisión por suscripción', 'slug' => 'television-suscripcion',
            'descripcion' => 'Conexiones a televisión por suscripción y comunitaria al cierre de cada trimestre, por departamento, tecnología, segmento y operador.',
            'nota_fuente' => 'MinTIC · ColombiaTIC, primer trimestre de 2021 a segundo de 2026. La hoja trae las conexiones de cada mes: se toma el tercer mes del trimestre (cierre). Sumar los tres meses triplica las conexiones.',
            'filtros' => [$F('Periodo', 'lista', false, 'ultimo'), $filtroDeptos(), $F('Tecnología', 'lista'), $F('Segmento', 'lista'), $F('Modalidad', 'botones')],
            'visuales' => [
                $V('kpi', 'Boyacá · conexiones', 'cti_tv_deptos', ['medidas' => $conex, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Cinco departamentos · conexiones', 'cti_tv_deptos', ['medidas' => $conex, 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-tv', 'subtitulo' => 'Boyacá, Bogotá, Cundinamarca, Santander y Norte de Santander']),
                $V('lineas', 'Evolución por departamento', 'cti_tv_deptos', ['x' => 'Periodo', 'serie' => 'Departamento', 'medidas' => $conex, 'ignorar' => ['Periodo'], 'formato' => $ent, 'ancho' => 12, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Boyacá: evolución por tecnología', 'cti_tv_deptos', ['x' => 'Periodo', 'serie' => 'Tecnología', 'apilar' => true, 'medidas' => $conex, 'fijos' => $boy, 'ignorar' => ['Departamento', 'Periodo'], 'formato' => $ent, 'ancho' => 12]),
                $V('dona', 'Participación de cada departamento en las conexiones de la región', 'cti_tv_deptos', ['x' => 'Departamento', 'medidas' => $conex, 'formato' => $ent, 'ancho' => 12, 'alto' => 's',
                    'nota' => 'Participación = conexiones del departamento / conexiones de los cinco departamentos. La hoja no trae el total nacional ni la población, por eso no se calcula la penetración.']),
                $V('barras', 'Por segmento', 'cti_tv_deptos', ['x' => 'Segmento', 'serie' => 'Departamento', 'medidas' => $conex, 'orden' => 'x', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Operadores con más conexiones', 'cti_tv_operadores', ['x' => 'Operador', 'medidas' => $conex, 'orden' => 'desc', 'top' => 12, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Boyacá: conexiones por municipio', 'cti_tv_boyaca', ['x' => 'Municipio', 'medidas' => $conex, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: municipios con más conexiones', 'cti_tv_boyaca', ['x' => 'Municipio', 'medidas' => $conex, 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Telefonía fija', 'slug' => 'telefonia-fija',
            'descripcion' => 'Líneas de telefonía fija en servicio: tendencia departamental y nacional, y para Boyacá por municipio, segmento (estrato) y proveedor.',
            'nota_fuente' => 'MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Cifras del trimestre elegido (existencias: no se suman trimestres). La serie departamental viene en millones de líneas.',
            'filtros' => [$F('Periodo', 'lista', false, 'ultimo'), $filtroDeptos(), $F('Segmento', 'lista'), $F('Proveedor', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Boyacá · líneas en servicio', 'cti_telefonia_fija', ['medidas' => $lin, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-phone']),
                $V('kpi', 'Total nacional · millones de líneas', 'cti_lineas_fijas_deptos', ['medidas' => [$M('Líneas (millones)')], 'fijos' => [$fijo('Departamento', ['Total nacional'])], 'ignorar' => ['Departamento'], 'comparar' => 'Periodo', 'formato' => ['dec' => 2], 'ancho' => 6, 'icono' => 'fa-flag',
                    'nota' => 'Compare la variación trimestral (%) con la de Boyacá en la tarjeta de al lado.']),
                $V('lineas', 'Total nacional y departamentos (millones de líneas)', 'cti_lineas_fijas_deptos', ['x' => 'Periodo', 'serie' => 'Departamento', 'medidas' => [$M('Líneas (millones)')], 'ignorar' => ['Periodo'], 'formato' => ['dec' => 2], 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Boyacá: líneas por trimestre', 'cti_telefonia_fija', ['x' => 'Periodo', 'medidas' => $lin, 'fijos' => $boy, 'ignorar' => ['Departamento', 'Periodo'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('dona', 'Participación de cada departamento en las líneas de la región', 'cti_telefonia_fija', ['x' => 'Departamento', 'medidas' => $lin, 'formato' => $ent, 'ancho' => 6,
                    'nota' => 'Participación = líneas del departamento / líneas de los cinco departamentos (hoja por municipio).']),
                $V('barras', 'Por segmento y departamento', 'cti_telefonia_fija', ['x' => 'Segmento', 'serie' => 'Departamento', 'medidas' => $lin, 'orden' => 'x', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('matriz', 'Boyacá: líneas por proveedor y trimestre', 'cti_telefonia_fija', ['filas' => 'Proveedor', 'columnas_pivot' => 'Periodo', 'medidas' => $lin, 'fijos' => $boy, 'ignorar' => ['Departamento', 'Periodo'], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Boyacá: líneas por municipio', 'cti_telefonia_fija', ['x' => 'Municipio', 'medidas' => $lin, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: municipios con más líneas', 'cti_telefonia_fija', ['x' => 'Municipio', 'medidas' => $lin, 'fijos' => $boy, 'ignorar' => ['Departamento'], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// 4. Apropiación y uso de las TIC ------------------------------------------------------
$categorias[] = ['nombre' => 'Apropiación y uso de las TIC', 'slug' => 'apropiacion-uso', 'icono' => 'fa-laptop',
    'descripcion' => 'Bienes TIC en los hogares, uso de Internet, lugares y razones de uso o no uso, escucha de radio y compras por Internet.',
    'paginas' => [
        ['titulo' => 'Bienes TIC en los hogares', 'slug' => 'tenencia-bienes-tic',
            'descripcion' => 'Porcentaje de hogares que tienen computador, tableta, televisor, consola o suscripción a plataformas. Elija el bien y la zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2020 a 2025. ' . $notaCabecera . ' La suscripción a plataformas se mide desde 2023.',
            'filtros' => [$F('Bien TIC', 'lista', false, 'Computador de escritorio, portátil o tableta'), $F('Zona', 'botones', false, 'Total'), $F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_tenencia_bienes_tic', 'Boyacá', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_tenencia_bienes_tic', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_tenencia_bienes_tic', 'Total nacional', 'Porcentaje de hogares', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $V('barras', 'Boyacá: hogares con cada bien en el último año', 'cti_tenencia_bienes_tic', ['x' => 'Bien TIC', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => $boy, 'ignorar' => ['Bien TIC', 'Departamento'], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l', 'resaltar_filtro' => 'Bien TIC']),
                $V('lineas', 'Evolución del bien elegido por departamento', 'cti_tenencia_bienes_tic', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 6, 'alto' => 'l', 'resaltar' => 'Boyacá']),
                $V('columnas', 'Todos los bienes por año y departamento', 'cti_tenencia_bienes_tic', ['x' => 'Año', 'serie' => 'Bien TIC', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'ignorar' => ['Bien TIC'], 'top_series' => 9, 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
                $V('matriz', 'Tabla del bien elegido', 'cti_tenencia_bienes_tic', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de hogares')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Uso de Internet', 'slug' => 'uso-internet',
            'descripcion' => 'Porcentaje de personas de 5 años o más que usaron Internet, por zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2020 a 2025. ' . $notaCabecera,
            'filtros' => [$F('Zona', 'botones', false, 'Total'), $F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_uso_internet', 'Boyacá', 'Porcentaje de personas', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_uso_internet', 'Porcentaje de personas', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_uso_internet', 'Total nacional', 'Porcentaje de personas', $pct, ['mejor' => 'mayor', 'ancho' => 4]),
                $V('columnas', 'Boyacá y total nacional por año', 'cti_uso_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Evolución por departamento', 'cti_uso_internet', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'formato' => $pct, 'ancho' => 6, 'resaltar' => 'Boyacá']),
                $V('columnas', 'Cabecera y zona rural por departamento', 'cti_uso_internet', ['x' => 'Año', 'serie' => 'Zona', 'dividir' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Zona'], 'formato' => $pct, 'ancho' => 12]),
                $V('matriz', 'Tabla de valores', 'cti_uso_internet', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje de personas')], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Población campesina que usa Internet', 'slug' => 'campesinos-uso-internet',
            'descripcion' => 'Porcentaje de la población campesina de 15 años o más que usó Internet y, entre quienes lo usan, con qué frecuencia.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina), 2021 a 2025. ' . $notaCabecera . ' La frecuencia es el porcentaje de los usuarios campesinos (suma 100).',
            'filtros' => [$F('Año', 'botones'), $filtroDeptos()],
            'visuales' => [
                $kpiTerr('cti_uso_internet_campesinos', 'Boyacá', 'Porcentaje', $pct, ['fijos' => [$fijo('Indicador', ['Usan Internet'])], 'mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_uso_internet_campesinos', 'Porcentaje', $pct, ['fijos' => [$fijo('Indicador', ['Usan Internet'])], 'mejor' => 'mayor', 'ancho' => 4]),
                $kpiTerr('cti_uso_internet_campesinos', 'Total nacional', 'Porcentaje', $pct, ['fijos' => [$fijo('Indicador', ['Usan Internet'])], 'mejor' => 'mayor', 'ancho' => 4]),
                $V('lineas', 'Usan Internet: evolución por departamento', 'cti_uso_internet_campesinos', ['x' => 'Año', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje')], 'fijos' => [$fijo('Indicador', ['Usan Internet'])], 'formato' => $pct, 'ancho' => 8, 'resaltar' => 'Boyacá']),
                $V('barras', 'Usan Internet en el último año', 'cti_uso_internet_campesinos', ['x' => 'Departamento', 'medidas' => [$M('Porcentaje')], 'fijos' => [$fijo('Indicador', ['Usan Internet'])], 'ultimo' => 'Año', 'orden' => 'desc', 'formato' => $pct, 'ancho' => 4, 'resaltar' => 'Boyacá', 'etiquetas' => true]),
                $V('barras', 'Frecuencia de uso por departamento en el último año', 'cti_uso_internet_campesinos', ['x' => 'Departamento', 'serie' => 'Indicador', 'apilar' => true, 'medidas' => [$M('Porcentaje')], 'fijos' => [['col' => 'Indicador', 'excluir' => ['Usan Internet']]], 'ultimo' => 'Año', 'formato' => $pct, 'ancho' => 6]),
                $V('columnas', 'Boyacá: frecuencia de uso por año', 'cti_uso_internet_campesinos', ['x' => 'Año', 'serie' => 'Indicador', 'apilar' => true, 'medidas' => [$M('Porcentaje')], 'fijos' => array_merge($boy, [['col' => 'Indicador', 'excluir' => ['Usan Internet']]]), 'ignorar' => ['Departamento', 'Año'], 'formato' => $pct, 'ancho' => 6]),
                $V('matriz', 'Tabla: usan Internet', 'cti_uso_internet_campesinos', ['filas' => 'Departamento', 'columnas_pivot' => 'Año', 'medidas' => [$M('Porcentaje')], 'fijos' => [$fijo('Indicador', ['Usan Internet'])], 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Sitios de uso de Internet', 'slug' => 'sitios-uso-internet',
            'descripcion' => 'Dónde usan Internet las personas que se conectan: hogar, trabajo, institución educativa y otros lugares. Una persona puede usarlo en varios sitios.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Respuesta múltiple: los porcentajes no suman 100.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $filtroDeptos(), $F('Lugar de uso', 'lista')],
            'visuales' => [
                $kpiVs('cti_sitios_uso_internet', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · en el hogar', 'fijos' => [$fijo('Lugar de uso', ['En el hogar']), $fijo('Sexo', ['Total'])], 'ignorar' => ['Lugar de uso'], 'mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_sitios_uso_internet', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · en el trabajo', 'fijos' => [$fijo('Lugar de uso', ['En el trabajo']), $fijo('Sexo', ['Total'])], 'ignorar' => ['Lugar de uso'], 'ancho' => 4]),
                $kpiVs('cti_sitios_uso_internet', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · en la institución educativa', 'fijos' => [$fijo('Lugar de uso', ['En la institución educativa']), $fijo('Sexo', ['Total'])], 'ignorar' => ['Lugar de uso'], 'ancho' => 4]),
                $V('barras', 'Boyacá frente al total nacional', 'cti_sitios_uso_internet', ['serie' => 'Departamento', 'x' => 'Lugar de uso', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional']), $fijo('Sexo', ['Total'])], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: hombres y mujeres', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'serie' => 'Sexo', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá']), $fijo('Sexo', ['Hombres', 'Mujeres'])], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('columnas', 'Lugar de uso por departamento', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Sexo', ['Total'])], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12]),
                $V('columnas', 'Boyacá: evolución por lugar', 'cti_sitios_uso_internet', ['x' => 'Lugar de uso', 'serie' => 'Año', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá']), $fijo('Sexo', ['Total'])], 'ignorar' => ['Departamento', 'Año'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Hogares sin Internet: razones', 'slug' => 'razones-hogar-sin-internet',
            'descripcion' => 'Razón principal por la que los hogares no tienen conexión a Internet.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Porcentaje de los hogares sin Internet; cada hogar da una sola razón principal.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $filtroDeptos(), $F('Razón', 'lista')],
            'visuales' => [
                $kpiVs('cti_razones_hogar_sin_internet', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · es muy costoso', 'fijos' => [$fijo('Razón', ['Es muy costoso'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiVs('cti_razones_hogar_sin_internet', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · no lo considera necesario', 'fijos' => [$fijo('Razón', ['No lo considera necesario'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiVs('cti_razones_hogar_sin_internet', 'Porcentaje de hogares', $pct, ['titulo' => 'Boyacá · no sabe usarlo', 'fijos' => [$fijo('Razón', ['No sabe usarlo'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $V('barras', 'Boyacá frente al total nacional', 'cti_razones_hogar_sin_internet', ['serie' => 'Departamento', 'x' => 'Razón', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: cabecera y zona rural', 'cti_razones_hogar_sin_internet', ['x' => 'Razón', 'serie' => 'Zona', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => [$fijo('Departamento', ['Boyacá']), ['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Departamento', 'Zona'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Razón principal por departamento', 'cti_razones_hogar_sin_internet', ['x' => 'Razón', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de hogares')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
                $V('lineas', 'Evolución de la razón principal en Boyacá', 'cti_razones_hogar_sin_internet', ['x' => 'Año', 'serie' => 'Razón', 'medidas' => [$M('Porcentaje de hogares')], 'fijos' => $boy, 'ignorar' => ['Departamento', 'Año'], 'top_series' => 5, 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Personas que no usan Internet: razones', 'slug' => 'razones-no-uso-internet',
            'descripcion' => 'Razón principal por la que las personas de 5 años o más no usaron Internet, por sexo y zona.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Porcentaje de las personas que no usaron Internet; cada persona da una sola razón principal.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $F('Sexo', 'botones', false, 'Total'), $filtroDeptos(), $F('Razón', 'lista')],
            'visuales' => [
                $kpiVs('cti_razones_no_uso_internet', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · no sabe usarlo', 'fijos' => [$fijo('Razón', ['No sabe usarlo'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiVs('cti_razones_no_uso_internet', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · no lo considera necesario', 'fijos' => [$fijo('Razón', ['No lo considera necesario'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiVs('cti_razones_no_uso_internet', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · es muy costoso', 'fijos' => [$fijo('Razón', ['Es muy costoso'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $V('barras', 'Boyacá frente al total nacional', 'cti_razones_no_uso_internet', ['serie' => 'Departamento', 'x' => 'Razón', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: hombres y mujeres', 'cti_razones_no_uso_internet', ['x' => 'Razón', 'serie' => 'Sexo', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá']), $fijo('Sexo', ['Hombres', 'Mujeres'])], 'ignorar' => ['Departamento', 'Sexo'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Razón principal por departamento', 'cti_razones_no_uso_internet', ['x' => 'Razón', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Escucha de radio', 'slug' => 'escucha-radio',
            'descripcion' => 'Personas de 5 años o más que escucharon radio dentro del hogar, según la actividad para la que la escuchan. Una persona puede indicar varias actividades.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Respuesta múltiple: los porcentajes no suman 100. La hoja no trae el porcentaje total de personas que escuchan radio.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Zona', 'botones', false, 'Total'), $F('Sexo', 'botones', false, 'Total'), $filtroDeptos(), $F('Actividad', 'lista')],
            'visuales' => [
                $kpiVs('cti_escucha_radio', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · entretenimiento', 'fijos' => [$fijo('Actividad', ['Entretenimiento'])], 'ignorar' => ['Actividad'], 'ancho' => 4]),
                $kpiVs('cti_escucha_radio', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · noticias', 'fijos' => [$fijo('Actividad', ['Noticias'])], 'ignorar' => ['Actividad'], 'ancho' => 4]),
                $kpiVs('cti_escucha_radio', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · información de interés comunitario', 'fijos' => [$fijo('Actividad', ['Información de interés comunitario'])], 'ignorar' => ['Actividad'], 'ancho' => 4]),
                $V('barras', 'Boyacá frente al total nacional', 'cti_escucha_radio', ['serie' => 'Departamento', 'x' => 'Actividad', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Boyacá: hombres y mujeres', 'cti_escucha_radio', ['x' => 'Actividad', 'serie' => 'Sexo', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá']), $fijo('Sexo', ['Hombres', 'Mujeres'])], 'ignorar' => ['Departamento', 'Sexo'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('columnas', 'Actividad por departamento', 'cti_escucha_radio', ['x' => 'Actividad', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12]),
                $V('barras', 'Boyacá: cabecera y zona rural', 'cti_escucha_radio', ['x' => 'Actividad', 'serie' => 'Zona', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá']), ['col' => 'Zona', 'excluir' => ['Total']]], 'ignorar' => ['Departamento', 'Zona'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 's']),
            ]],
        ['titulo' => 'Compras por Internet: razones para no comprar', 'slug' => 'razones-no-compra-internet',
            'descripcion' => 'Razones por las que las personas no compran productos o servicios por Internet. Una persona puede indicar varias razones.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ENTIC Hogares del DANE, 2021 y 2024. Respuesta múltiple: los porcentajes no suman 100.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Sexo', 'botones', false, 'Total'), $filtroDeptos(), $F('Razón', 'lista')],
            'visuales' => [
                $kpiVs('cti_razones_no_compra', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · prefiere comprar personalmente', 'fijos' => [$fijo('Razón', ['Prefiere ir a comprar personalmente'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiVs('cti_razones_no_compra', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · no sabe comprar o pagar por Internet', 'fijos' => [$fijo('Razón', ['No sabe comprar o pagar por Internet'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $kpiVs('cti_razones_no_compra', 'Porcentaje de personas', $pct, ['titulo' => 'Boyacá · seguridad de la información bancaria', 'fijos' => [$fijo('Razón', ['Cuestiones de seguridad en dar información bancaria'])], 'ignorar' => ['Razón'], 'ancho' => 4]),
                $V('barras', 'Boyacá frente al total nacional', 'cti_razones_no_compra', ['serie' => 'Departamento', 'x' => 'Razón', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá', 'Total nacional'])], 'ignorar' => ['Departamento'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: hombres y mujeres', 'cti_razones_no_compra', ['x' => 'Razón', 'serie' => 'Sexo', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => [$fijo('Departamento', ['Boyacá']), $fijo('Sexo', ['Hombres', 'Mujeres'])], 'ignorar' => ['Departamento', 'Sexo'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Razones por departamento', 'cti_razones_no_compra', ['x' => 'Razón', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

// 5. Educación digital y seguridad digital ------------------------------------------------
$equipos = [$M('Equipos')];
$casos = [$M('Casos')];
$categorias[] = ['nombre' => 'Educación digital y seguridad digital', 'slug' => 'educacion-seguridad-digital', 'icono' => 'fa-shield-halved',
    'descripcion' => 'Bienes TIC en las sedes educativas, Computadores para Educar, incidentes de seguridad digital en los hogares y delitos informáticos.',
    'paginas' => [
        ['titulo' => 'Bienes TIC en las sedes educativas', 'slug' => 'bienes-tic-sedes-educativas',
            'descripcion' => 'Porcentaje de sedes educativas con bienes y servicios TIC para uso pedagógico, y unidades promedio de computadores, portátiles y tabletas por sede, según el tipo de institución.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en el formulario C-600 del DANE, 2023 y 2024. ' . $notaCabecera . ' Los tipos de institución no se suman entre sí.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Tipo de institución', 'botones', false, 'Oficial Rural'), $filtroDeptos(), $F('Bien o servicio', 'lista'), $F('Bien TIC', 'lista')],
            'visuales' => [
                $kpiVs('cti_sedes_bienes_pedagogicos', 'Porcentaje de sedes', $pct, ['titulo' => 'Boyacá · sedes con Internet', 'fijos' => [$fijo('Bien o servicio', ['Internet'])], 'ignorar' => ['Bien o servicio'], 'mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_sedes_bienes_pedagogicos', 'Porcentaje de sedes', $pct, ['titulo' => 'Boyacá · sedes con computador o tableta', 'fijos' => [$fijo('Bien o servicio', ['Computador de escritorio, portátil o tableta'])], 'ignorar' => ['Bien o servicio'], 'mejor' => 'mayor', 'ancho' => 4]),
                $kpiVs('cti_bienes_sedes', 'Unidades promedio por sede', ['dec' => 1], ['titulo' => 'Boyacá · portátiles por sede', 'fijos' => [$fijo('Bien TIC', ['Portátiles'])], 'ignorar' => ['Bien TIC'], 'mejor' => 'mayor', 'ancho' => 4]),
                $V('barras', 'Boyacá: sedes con cada bien o servicio, por tipo de institución', 'cti_sedes_bienes_pedagogicos', ['x' => 'Bien o servicio', 'serie' => 'Tipo de institución', 'medidas' => [$M('Porcentaje de sedes')], 'fijos' => $boy, 'ignorar' => ['Departamento', 'Tipo de institución'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Sedes con cada bien o servicio, por departamento', 'cti_sedes_bienes_pedagogicos', ['x' => 'Bien o servicio', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de sedes')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l']),
                $V('columnas', 'Boyacá: unidades promedio por sede y tipo de institución', 'cti_bienes_sedes', ['x' => 'Bien TIC', 'serie' => 'Tipo de institución', 'medidas' => [$M('Unidades promedio por sede')], 'fijos' => $boy, 'ignorar' => ['Departamento', 'Tipo de institución'], 'formato' => ['dec' => 1], 'ancho' => 6]),
                $V('columnas', 'Unidades promedio por sede, por departamento', 'cti_bienes_sedes', ['x' => 'Bien TIC', 'serie' => 'Departamento', 'medidas' => [$M('Unidades promedio por sede')], 'formato' => ['dec' => 1], 'ancho' => 6]),
            ]],
        ['titulo' => 'Computadores para Educar', 'slug' => 'computadores-para-educar',
            'descripcion' => 'Equipos entregados en Boyacá por el programa Computadores para Educar, por año, tipo de equipo, beneficiario, provincia y municipio.',
            'nota_fuente' => 'MinTIC · Computadores para Educar, 2020 a julio de 2026. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Año', 'botones'), $F('Equipo', 'botones'), $F('Tipo de beneficiario', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Equipos entregados', 'cti_computadores_educar', ['medidas' => $equipos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-laptop']),
                $V('kpi', 'Sedes y beneficiarios', 'cti_computadores_educar', ['medidas' => [$M('Sede beneficiada', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-school']),
                $V('kpi', 'Municipios', 'cti_computadores_educar', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('columnas', 'Equipos por año', 'cti_computadores_educar', ['x' => 'Año', 'medidas' => $equipos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('barras', 'Por tipo de equipo', 'cti_computadores_educar', ['x' => 'Equipo', 'medidas' => $equipos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Equipos por municipio', 'cti_computadores_educar', ['x' => 'Municipio', 'medidas' => $equipos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por provincia', 'cti_computadores_educar', ['x' => 'Provincia', 'medidas' => $equipos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más equipos', 'cti_computadores_educar', ['x' => 'Municipio', 'medidas' => $equipos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por tipo de beneficiario', 'cti_computadores_educar', ['x' => 'Tipo de beneficiario', 'medidas' => $equipos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Entregas por sede', 'cti_computadores_educar', ['columnas' => ['Año', 'Municipio', 'Sede beneficiada', 'Tipo de beneficiario', 'Equipo', 'Equipos'], 'ancho' => 12, 'alto' => 'l']),
            ]],
        ['titulo' => 'Seguridad digital en los hogares', 'slug' => 'seguridad-digital',
            'descripcion' => 'Personas que sufrieron incidentes de seguridad digital (fraudes, virus, suplantación, acoso) y lo que hicieron después.',
            'nota_fuente' => 'MinTIC · ColombiaTIC con base en la ENTIC Hogares del DANE, 2021 y 2024. Los incidentes son porcentaje de las personas que usan Internet; las acciones, porcentaje de quienes sufrieron un incidente. Respuesta múltiple.',
            'filtros' => [$F('Año', 'botones', false, 'ultimo'), $F('Sexo', 'botones', false, 'Total'), $filtroDeptos(), $F('Incidente', 'lista'), $F('Acción', 'lista')],
            'visuales' => [
                $kpiVs('cti_incidentes_seguridad', 'Porcentaje de personas', ['dec' => 1, 'suf' => '%'], ['titulo' => 'Boyacá · virus u otra infección', 'fijos' => [$fijo('Incidente', ['Captura de un virus u otra infección informática'])], 'ignorar' => ['Incidente'], 'mejor' => 'menor', 'ancho' => 4]),
                $kpiVs('cti_incidentes_seguridad', 'Porcentaje de personas', ['dec' => 1, 'suf' => '%'], ['titulo' => 'Boyacá · pagos fraudulentos con tarjeta', 'fijos' => [$fijo('Incidente', ['Pérdidas económicas por pagos fraudulentos con tarjetas'])], 'ignorar' => ['Incidente'], 'mejor' => 'menor', 'ancho' => 4]),
                $kpiVs('cti_acciones_incidentes', 'Porcentaje de víctimas', $pct, ['titulo' => 'Boyacá · víctimas que no tomaron ninguna medida', 'fijos' => [$fijo('Acción', ['No tomar ninguna medida'])], 'ignorar' => ['Acción'], 'mejor' => 'menor', 'ancho' => 4]),
                $V('barras', 'Boyacá: incidentes por año', 'cti_incidentes_seguridad', ['x' => 'Incidente', 'serie' => 'Año', 'medidas' => [$M('Porcentaje de personas')], 'fijos' => $boy, 'ignorar' => ['Departamento', 'Año'], 'orden' => 'desc', 'formato' => ['dec' => 1, 'suf' => '%'], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Incidentes por departamento', 'cti_incidentes_seguridad', ['x' => 'Incidente', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de personas')], 'orden' => 'desc', 'formato' => ['dec' => 1, 'suf' => '%'], 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Boyacá: acciones tras el incidente, por año', 'cti_acciones_incidentes', ['x' => 'Acción', 'serie' => 'Año', 'medidas' => [$M('Porcentaje de víctimas')], 'fijos' => $boy, 'ignorar' => ['Departamento', 'Año'], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
                $V('barras', 'Acciones por departamento', 'cti_acciones_incidentes', ['x' => 'Acción', 'serie' => 'Departamento', 'medidas' => [$M('Porcentaje de víctimas')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6]),
            ]],
        ['titulo' => 'Delitos informáticos', 'slug' => 'delitos-informaticos',
            'descripcion' => 'Delitos informáticos denunciados en Boyacá (Ley 1273 de 2009) por año, conducta, provincia y municipio. Solo conteos.',
            'nota_fuente' => 'Policía Nacional · SIEDCO, consolidado por la Secretaría de Gobierno, enero de 2020 a junio de 2026 (2026 es parcial). La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.',
            'filtros' => [$F('Año', 'botones'), $F('Conducta', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Delitos informáticos', 'cti_delitos_informaticos', ['medidas' => $casos, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-user-secret']),
                $V('kpi', 'Hurto por medios informáticos', 'cti_delitos_informaticos', ['medidas' => $casos, 'fijos' => [$fijo('Conducta', ['Hurto por medios informáticos y semejantes'])], 'ignorar' => ['Conducta'], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-money-bill-transfer']),
                $V('kpi', 'Municipios con casos', 'cti_delitos_informaticos', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('columnas', 'Delitos por año', 'cti_delitos_informaticos', ['x' => 'Año', 'medidas' => $casos, 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6, 'nota' => '2026 llega a junio.']),
                $V('barras', 'Por conducta', 'cti_delitos_informaticos', ['x' => 'Conducta', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Delitos por mes', 'cti_delitos_informaticos', ['x' => 'Periodo', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('mapa', 'Delitos por municipio', 'cti_delitos_informaticos', ['x' => 'Municipio', 'medidas' => $casos, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Por provincia', 'cti_delitos_informaticos', ['x' => 'Provincia', 'medidas' => $casos, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipios con más casos', 'cti_delitos_informaticos', ['x' => 'Municipio', 'medidas' => $casos, 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 12, 'alto' => 'l']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio de Ciencia, Tecnología e Innovación',
        'descripcion' => 'Propiedad industrial, inversión, investigadores, grupos, revistas, posgrados y museos de Boyacá, y el acceso, la infraestructura, el uso y la seguridad de las TIC frente al país y la región. Filtre, compare y descargue los datos.',
        'activo' => 1, // publicado en producción
        'en_micrositio' => 0,
    ],
    'excel' => $excel,
    'datasets' => $datasets,
    'categorias' => $categorias,
];
