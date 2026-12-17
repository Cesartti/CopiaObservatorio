<?php
/**
 * Tablero del Observatorio de Seguridad y Convivencia Ciudadana de Boyacá (indicadores 6000–6109).
 *
 * Reemplaza los informes de Power BI del micrositio anterior del proveedor
 * (encuestas.planseguridadboyaca.co), que no se podían administrar. Se organiza
 * por las ocho categorías M2–M9 del Plan Decenal 2026-2036.
 *
 * - Los conjuntos con 'url' son consultas SoQL a datos.gov.co que ya llegan AGREGADAS
 *   (nunca se piden columnas con nombres de personas: p. ej. RUCOM trae nombre_persona y
 *   no se consulta) y que el cron vuelve a pedir cada 'frecuencia_h' horas.
 *   Siempre que la fuente lo permite se compara Boyacá con Colombia (ámbito, tasa por
 *   100.000 habitantes con población DANE 2026 o participación en el total nacional).
 * - Los conjuntos con 'excel' salen de database/seeds/seguridad/seguridad_agregados.xlsx,
 *   que prepara scripts/seguridad_preparar.py a partir de las bases que entregó el
 *   proveedor: solo agregados, y las celdas con menos de 5 casos quedan vacías («<5»).
 *
 *   python scripts/seguridad_preparar.py --crudos <carpeta con las descargas crudas>
 *   php scripts/tableros_semilla.php --obs=seguridad --instalar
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
$c = fn (string $n, string $t = 'texto', ?string $o = null, array $extra = []) => array_merge(array_filter(['n' => $n, 'o' => $o, 't' => $t], fn ($v) => $v !== null), $extra);
$periodo = ['n' => 'Periodo', 't' => 'texto', 'formula' => 'periodo', 'de' => ['Año', 'Mes (número)']];
$ent = ['dec' => 0];
$pct = ['dec' => 1, 'suf' => '%'];
$pct2 = ['dec' => 2, 'suf' => '%'];
$tasa = ['dec' => 1];

/** URL de una consulta SoQL de datos.gov.co (la consulta va completa en $query, con LIMIT). */
$soql = fn (string $id, string $q) => 'https://www.datos.gov.co/resource/' . $id . '.json?$query=' . rawurlencode(preg_replace('/\s+/', ' ', trim($q)));
/** case() de SoQL que devuelve un valor fijo según el código (población por territorio). */
$casoPor = function (string $campo, array $valores, bool $comillas = false): string {
    $partes = [];
    foreach ($valores as $k => $v) {
        $partes[] = $campo . '=' . ($comillas ? "'" . $k . "'" : $k) . ',' . $v;
    }

    return 'case(' . implode(',', $partes) . ',true,0)';
};

const SEG_MENSUAL = 720;     // 30 días
const SEG_TRIMESTRAL = 2160; // 90 días
const SEG_ANUAL = 8760;      // fuentes que dejaron de actualizarse: se revisan una vez al año

// ---------------------------------------------------------------- población (DANE)
// Proyección de población 2026 del DANE (CNPV 2018), tal como la publica MinTIC en la API
// «Accesos fijos a Internet por departamento, municipio y población» (tvzi-ba2g), 2026-T2.
// Las APIs de turismo no traen población: se fija aquí para calcular tasas por 10.000
// habitantes. Revísela una vez al año (ver docs/indicadores/turismo/README.md).
$POB_ANIO = 2026;
$pobDepto = [5 => 6994317, 8 => 2859139, 11 => 7935754, 13 => 2290738, 15 => 1335410, 17 => 1055925, 18 => 433247, 19 => 1605145,
    20 => 1432338, 23 => 1942796, 25 => 3758429, 27 => 624040, 41 => 1217671, 44 => 1088803, 47 => 1542537, 50 => 1174004,
    52 => 1727849, 54 => 1723298, 63 => 570728, 66 => 974793, 68 => 2407319, 70 => 1026669, 73 => 1392119, 76 => 4654435,
    81 => 323346, 85 => 488258, 86 => 398933, 88 => 62068, 91 => 88555, 94 => 60493, 95 => 105855, 97 => 50322, 99 => 129304];
$pobMun = ['15001' => 190498, '15022' => 2097, '15047' => 16780, '15051' => 6448, '15087' => 8137, '15090' => 1722, '15092' => 2105, '15097' => 5523,
    '15104' => 5556, '15106' => 2360, '15109' => 4772, '15114' => 1233, '15131' => 3391, '15135' => 3343, '15162' => 4024, '15172' => 3467,
    '15176' => 61804, '15180' => 4279, '15183' => 8544, '15185' => 6346, '15187' => 3052, '15189' => 5044, '15204' => 14306, '15212' => 3914,
    '15215' => 2729, '15218' => 2992, '15223' => 11494, '15224' => 4084, '15226' => 1957, '15232' => 5119, '15236' => 2696, '15238' => 135198,
    '15244' => 4534, '15248' => 3292, '15272' => 7337, '15276' => 3507, '15293' => 3018, '15296' => 5271, '15299' => 19755, '15317' => 1987,
    '15322' => 11741, '15325' => 3605, '15332' => 4605, '15362' => 2142, '15367' => 7889, '15368' => 4251, '15377' => 3796, '15380' => 2906,
    '15401' => 1216, '15403' => 3276, '15407' => 17941, '15425' => 5441, '15442' => 6192, '15455' => 9662, '15464' => 5027, '15466' => 4582,
    '15469' => 24792, '15476' => 6124, '15480' => 9290, '15491' => 17635, '15494' => 5599, '15500' => 3101, '15507' => 8778, '15511' => 2642,
    '15514' => 3542, '15516' => 37096, '15518' => 2585, '15522' => 1852, '15531' => 7772, '15533' => 2832, '15537' => 4597, '15542' => 7324,
    '15550' => 1903, '15572' => 51582, '15580' => 5358, '15599' => 10847, '15600' => 8688, '15621' => 2585, '15632' => 14899, '15638' => 6023,
    '15646' => 20207, '15660' => 1818, '15664' => 5422, '15667' => 5963, '15673' => 3647, '15676' => 3261, '15681' => 7216, '15686' => 8307,
    '15690' => 3805, '15693' => 14390, '15696' => 3467, '15720' => 2366, '15723' => 1177, '15740' => 7335, '15753' => 9687, '15755' => 7835,
    '15757' => 8669, '15759' => 140193, '15761' => 3120, '15762' => 3312, '15763' => 8943, '15764' => 6547, '15774' => 2909, '15776' => 6714,
    '15778' => 4619, '15790' => 6347, '15798' => 4163, '15804' => 9865, '15806' => 14327, '15808' => 3586, '15810' => 3575, '15814' => 9621,
    '15816' => 4699, '15820' => 3944, '15822' => 5669, '15832' => 1668, '15835' => 6658, '15837' => 9083, '15839' => 2220, '15842' => 8193,
    '15861' => 17330, '15879' => 3075, '15897' => 5025];

// ---------------------------------------------------------------- valores normalizados
// Reglas por el inicio del texto (sin tildes ni mayúsculas), como en los demás tableros.
$deptos = [
    'AMAZONAS' => 'Amazonas', 'ANTIOQUIA' => 'Antioquia', 'ARAUCA' => 'Arauca', 'ATLANTICO' => 'Atlántico', 'BOGOTA' => 'Bogotá D.C.',
    'BOLIVAR' => 'Bolívar', 'BOYACA' => 'Boyacá', 'CALDAS' => 'Caldas', 'CAQUETA' => 'Caquetá', 'CASANARE' => 'Casanare', 'CAUCA' => 'Cauca',
    'CESAR' => 'Cesar', 'CHOCO' => 'Chocó', 'CORDOBA' => 'Córdoba', 'CUNDINAMARCA' => 'Cundinamarca', 'GUAINIA' => 'Guainía',
    'GUAVIARE' => 'Guaviare', 'HUILA' => 'Huila', 'GUAJIRA' => 'La Guajira', 'LA GUAJIRA' => 'La Guajira', 'MAGDALENA' => 'Magdalena',
    'META' => 'Meta', 'NARINO' => 'Nariño', 'NORTE DE SANTANDER' => 'Norte de Santander', 'PUTUMAYO' => 'Putumayo', 'QUINDIO' => 'Quindío',
    'RISARALDA' => 'Risaralda', 'SAN ANDRES' => 'San Andrés y Providencia', 'SANTANDER' => 'Santander', 'SUCRE' => 'Sucre', 'TOLIMA' => 'Tolima',
    'VALLE' => 'Valle del Cauca', 'VAUPES' => 'Vaupés', 'VICHADA' => 'Vichada', 'SIN ESPECIFICAR' => 'Sin especificar',
];
// Municipios y provincias de Boyacá por código DANE (misma lista que los demás tableros).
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

// ---------------------------------------------------------------- ayudas propias
$pobDeptoTxt = [];
foreach ($pobDepto as $k => $v) {
    $pobDeptoTxt[str_pad((string) $k, 2, '0', STR_PAD_LEFT)] = $v;
}
$colDepto = fn (string $o = 'departamento') => $c('Departamento', 'texto', $o, ['valores' => $deptos]);
$colMun = fn (string $o) => [$c('Código DANE', 'texto', $o), $c('Municipio', 'texto', $o, ['valores' => $munPorCodigo]), $c('Provincia', 'texto', $o, ['valores' => $provPorCodigo])];
$sexos = ['MASC' => 'Hombre', 'HOMBRE' => 'Hombre', 'FEMEN' => 'Mujer', 'MUJER' => 'Mujer', 'NO REPORT' => 'Sin dato', 'NO APLICA' => 'Sin dato', 'SIN' => 'Sin dato',
    '-' => 'Sin dato', 'INTERSEX' => 'Intersexual', 'INDETERMINADO' => 'Sin dato'];
$ciclos = ['(00 A 05)' => 'Primera infancia (0 a 5)', 'PRIMERA INFANCIA' => 'Primera infancia (0 a 5)', '(06 A 11)' => 'Infancia (6 a 11)', 'INFANCIA' => 'Infancia (6 a 11)',
    '(12 A 17)' => 'Adolescencia (12 a 17)', 'ADOLESCENCIA' => 'Adolescencia (12 a 17)', '(18 A 28)' => 'Juventud (18 a 28)', 'JUVENTUD' => 'Juventud (18 a 28)',
    '(29 A 59)' => 'Adultez (29 a 59)', '(MAS DE 60)' => 'Persona mayor (60 y más)', 'ADULTEZ' => 'Adultez (29 a 59)', 'PERSONA MAYOR' => 'Persona mayor (60 y más)', '(60' => 'Persona mayor (60 y más)',
    'SIN' => 'Sin dato', 'POR DETERMINAR' => 'Sin dato'];
$contextosMl = ['1 ' => 'Violencia interpersonal', '2 ' => 'Presunto delito sexual', '3 ' => 'Violencia intrafamiliar contra niños, niñas y adolescentes',
    '4 ' => 'Violencia entre otros familiares', '5 ' => 'Violencia intrafamiliar contra la persona mayor', '6 ' => 'Violencia de pareja', '7 ' => 'Eventos de transporte', '8 ' => 'Lesiones accidentales'];
$ambitoMd = "case(cod_depto='15','Boyacá',true,'Resto del país')";
$ambitoMl = "case(starts_with(departamento_del_hecho_dane,'Boyac'),'Boyacá',true,'Resto del país')";
$ambitoPol = "case(starts_with(codigo_dane,'15'),'Boyacá',true,'Resto del país')";
$por100k = fn (string $col, string $nombre) => ['col' => $col, 'agg' => 'razon', 'nombre' => $nombre, 'div' => 'Población 2026', 'factor' => 100000];
$partic = fn (string $colBoy, string $col, string $nombre) => ['col' => $colBoy, 'agg' => 'razon', 'nombre' => $nombre, 'div' => $col, 'factor' => 100];
$fDgc = fn (string $id, string $ent, string $extra = '') => "$ent · datos.gov.co $id" . ($extra !== '' ? ". $extra" : '');
$congelado = fn (string $fecha) => "Fuente sin actualizar desde el $fecha; el tablero la revisa una vez al año.";
$excelSeg = 'database/seeds/seguridad/seguridad_agregados.xlsx';
$fProv = 'Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).';

/** Conjunto departamento × año de las fuentes del Ministerio de Defensa (fecha_hecho, cod_depto, cantidad). */
$mdDeptos = function (string $slug, string $id, string $nombre, string $fuente) use ($soql, $ambitoMd, $casoPor, $pobDeptoTxt, $c, $colDepto) {
    return ['slug' => $slug, 'nombre' => $nombre, 'fuente' => $fuente,
        'url' => $soql($id, "SELECT date_extract_y(fecha_hecho) AS anio, departamento, $ambitoMd AS ambito, sum(cantidad) AS casos,
            sum(case(cod_depto='15',cantidad,true,0)) AS casos_boyaca, max(" . $casoPor('cod_depto', $pobDeptoTxt, true) . ") AS poblacion
            GROUP BY anio, departamento, ambito ORDER BY anio LIMIT 10000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Casos', 'numero', 'casos'),
            $c('Casos en Boyacá', 'numero', 'casos_boyaca'), $c('Población 2026', 'numero', 'poblacion')]];
};
/** Conjunto municipio × año de Boyacá de las mismas fuentes. */
$mdMunicipios = function (string $slug, string $id, string $nombre, string $fuente) use ($soql, $casoPor, $pobMun, $c, $colMun) {
    return ['slug' => $slug, 'nombre' => $nombre, 'fuente' => $fuente,
        'url' => $soql($id, "SELECT date_extract_y(fecha_hecho) AS anio, cod_muni, sum(cantidad) AS casos, max(" . $casoPor('cod_muni', $pobMun, true) . ") AS poblacion
            WHERE cod_depto='15' GROUP BY anio, cod_muni ORDER BY anio LIMIT 10000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => array_merge([$c('Año', 'anio', 'anio')], $colMun('cod_muni'), [$c('Casos', 'numero', 'casos'), $c('Población 2026', 'numero', 'poblacion')])];
};
$casosExcel = fn () => [$c('Año', 'anio'), $c('Evento'), $c('Desagregación'), $c('Categoría'), $c('Código DANE'), $c('Municipio'), $c('Provincia'), $c('Casos', 'numero')];

// ---------------------------------------------------------------- fuentes
$fMd = fn (string $id, string $delito) => $fDgc($id, "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · $delito", 'Población: DANE, proyecciones 2026 (CNPV 2018).');
$fMl = fn (string $id, string $que) => $fDgc($id, "Instituto Nacional de Medicina Legal y Ciencias Forenses · $que");
$fPol = fn (string $id, string $que) => $fDgc($id, "Policía Nacional (SIEDCO) · $que");
$fUariv = $fDgc('9qih-4vkc', 'Unidad para las Víctimas · Registro Único de Víctimas, cifra municipal', 'Corte del 30/11/2026.');

// INPEC: población intramural sumando todas las columnas sexo × situación jurídica × edad.
$inpecEdades = ['18_24', '25_29', '30_34', '35_39', '40_44', '45_49', '50_54', '55_59', '60_64', '65_69', '70'];
$inpecSuma = function (array $sx, array $estados) use ($inpecEdades): string {
    $t = [];
    foreach ($sx as $s) {
        foreach ($estados as $e) {
            foreach ($inpecEdades as $ed) {
                $t[] = "{$s}_{$e}_{$ed}";
            }
        }
    }

    return 'sum(' . implode('+', $t) . ')';
};
$inpecBoy = '(' . implode(' OR ', array_map(fn ($m) => "establecimiento like '%$m%'", ['TUNJA', 'DUITAMA', 'SOGAMOSO', 'CHIQUINQUIRA', 'SANTA ROSA DE VITERBO',
    'GUATEQUE', 'PUERTO BOYACA', 'RAMIRIQUI', 'MONIQUIRA', 'COMBITA', 'EL BARNE', 'GARAGOA', 'SOATA'])) . ')';

$datasets = [
    // ---- M2 · Vida e integridad
    $mdDeptos('seguridad_homicidios_deptos', 'm8fd-ahd9', 'Homicidios por departamento y año', $fMd('m8fd-ahd9', 'Homicidio')),
    $mdMunicipios('seguridad_homicidios_municipios', 'm8fd-ahd9', 'Homicidios en los municipios de Boyacá', $fMd('m8fd-ahd9', 'Homicidio')),
    ['slug' => 'seguridad_homicidios_perfil', 'nombre' => 'Homicidios por sexo y arma o medio: Boyacá y resto del país', 'fuente' => $fMd('m8fd-ahd9', 'Homicidio'),
        'url' => $soql('m8fd-ahd9', "SELECT date_extract_y(fecha_hecho) AS anio, $ambitoMd AS ambito, sexo, arma_medio, sum(cantidad) AS casos
            GROUP BY anio, ambito, sexo, arma_medio ORDER BY anio LIMIT 20000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $c('Ámbito', 'texto', 'ambito'), $c('Sexo', 'texto', 'sexo', ['valores' => $sexos]),
            $c('Arma o medio', 'texto', 'arma_medio'), $c('Casos', 'numero', 'casos')]],
    ['slug' => 'seguridad_ml_homicidios', 'nombre' => 'Presuntos homicidios (Medicina Legal) por departamento, sexo y ciclo vital', 'fuente' => $fMl('vtub-3de2', 'Presuntos homicidios 2015-2024, cifras definitivas'),
        'url' => $soql('vtub-3de2', "SELECT a_o_del_hecho AS anio, departamento_del_hecho_dane AS departamento, $ambitoMl AS ambito, sexo_de_la_victima AS sexo,
            ciclo_vital, count(*) AS casos GROUP BY anio, departamento, ambito, sexo, ciclo_vital ORDER BY anio LIMIT 50000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Sexo', 'texto', 'sexo', ['valores' => $sexos]),
            $c('Ciclo vital', 'texto', 'ciclo_vital', ['valores' => $ciclos]), $c('Casos', 'numero', 'casos')]],
    ['slug' => 'seguridad_ml_lesiones', 'nombre' => 'Lesiones no fatales de causa externa (Medicina Legal) por contexto y sexo', 'fuente' => $fMl('79dd-d24f', 'Lesiones no fatales de causa externa, cifras preliminares'),
        'url' => $soql('79dd-d24f', "SELECT a_o_del_hecho AS anio, departamento_del_hecho_dane AS departamento, $ambitoMl AS ambito, contexto_de_violencia AS contexto,
            sexo_de_la_victima AS sexo, count(*) AS casos GROUP BY anio, departamento, ambito, contexto, sexo ORDER BY anio LIMIT 50000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Contexto', 'texto', 'contexto', ['valores' => $contextosMl]),
            $c('Sexo', 'texto', 'sexo', ['valores' => $sexos]), $c('Casos', 'numero', 'casos')]],
    ['slug' => 'seguridad_muertes_violentas', 'nombre' => 'Muertes violentas en Boyacá por evento, sexo, ciclo de vida, mecanismo y municipio', 'fuente' => 'Medicina Legal (INMLCF) · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'muertes_violentas', 'columnas' => $casosExcel()],
    ['slug' => 'seguridad_intento_suicidio', 'nombre' => 'Intento de suicidio en Boyacá por sexo, ciclo de vida y municipio', 'fuente' => 'Secretaría de Salud de Boyacá · SIVIGILA · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'intento_suicidio', 'columnas' => $casosExcel()],

    // ---- M3 · Mujer, familia y niñez
    ['slug' => 'seguridad_ml_vif', 'nombre' => 'Violencia intrafamiliar (Medicina Legal) por departamento, sexo y ciclo vital', 'fuente' => $fMl('ers2-kerr', 'Violencia intrafamiliar 2015-2024, cifras definitivas'),
        'url' => $soql('ers2-kerr', "SELECT a_o_del_hecho AS anio, departamento_del_hecho_dane AS departamento, $ambitoMl AS ambito, sexo_de_la_victima AS sexo,
            ciclo_vital, count(*) AS casos GROUP BY anio, departamento, ambito, sexo, ciclo_vital ORDER BY anio LIMIT 50000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Sexo', 'texto', 'sexo', ['valores' => $sexos]),
            $c('Ciclo vital', 'texto', 'ciclo_vital', ['valores' => $ciclos]), $c('Casos', 'numero', 'casos')]],
    ['slug' => 'seguridad_ml_vif_municipios', 'nombre' => 'Violencia intrafamiliar (Medicina Legal) en los municipios de Boyacá', 'fuente' => $fMl('ers2-kerr', 'Violencia intrafamiliar 2015-2024, cifras definitivas'),
        'url' => $soql('ers2-kerr', "SELECT a_o_del_hecho AS anio, codigo_dane_municipio AS cod, count(*) AS casos
            WHERE starts_with(departamento_del_hecho_dane,'Boyac') GROUP BY anio, cod ORDER BY anio LIMIT 10000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => array_merge([$c('Año', 'anio', 'anio')], $colMun('cod'), [$c('Casos', 'numero', 'casos')])],
    ['slug' => 'seguridad_violencias', 'nombre' => 'Violencias (interpersonal, sexual y otros familiares) en Boyacá por sexo, ciclo de vida y municipio', 'fuente' => 'Medicina Legal (INMLCF) · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'violencias', 'columnas' => $casosExcel()],
    ['slug' => 'seguridad_feminicidios', 'nombre' => 'Feminicidios en Boyacá por año y municipio de residencia', 'fuente' => 'Medicina Legal (INMLCF) · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'feminicidios',
        'columnas' => [$c('Periodo'), $c('Territorio'), $c('Código DANE'), $c('Provincia'), $c('Feminicidios', 'numero')]],

    // ---- M4 · Seguridad ciudadana y economías criminales
    $mdDeptos('seguridad_hurto_personas', '4rxi-8m8d', 'Hurto a personas por departamento y año', $fMd('4rxi-8m8d', 'Hurto a personas')),
    $mdMunicipios('seguridad_hurto_personas_municipios', '4rxi-8m8d', 'Hurto a personas en los municipios de Boyacá', $fMd('4rxi-8m8d', 'Hurto a personas')),
    $mdDeptos('seguridad_hurto_residencias', '7mn7-vzqp', 'Hurto a residencias por departamento y año', $fMd('7mn7-vzqp', 'Hurto a residencias')),
    $mdDeptos('seguridad_extorsion', 'q2ib-t9am', 'Extorsión por departamento y año', $fMd('q2ib-t9am', 'Extorsión')),
    $mdMunicipios('seguridad_extorsion_municipios', 'q2ib-t9am', 'Extorsión en los municipios de Boyacá', $fMd('q2ib-t9am', 'Extorsión')),
    $mdDeptos('seguridad_secuestro', 'd7zw-hpf4', 'Secuestro por departamento y año', $fMd('d7zw-hpf4', 'Secuestro')),
    $mdDeptos('seguridad_delitos_informaticos', '4v6r-wu98', 'Delitos informáticos por departamento y año', $fMd('4v6r-wu98', 'Delitos informáticos')),
    $mdDeptos('seguridad_delitos_ambientales', '9zck-qfvc', 'Delitos contra el medio ambiente por departamento y año', $fMd('9zck-qfvc', 'Delitos contra el medio ambiente')),
    ['slug' => 'seguridad_amenazas', 'nombre' => 'Amenazas por departamento y año', 'fuente' => $fPol('meew-mguv', 'Amenazas'),
        'url' => $soql('meew-mguv', "SELECT substring(fecha_hecho,7,4) AS anio, departamento, $ambitoPol AS ambito, sum(cantidad) AS casos,
            sum(case(starts_with(codigo_dane,'15'),cantidad,true,0)) AS casos_boyaca GROUP BY anio, departamento, ambito ORDER BY anio LIMIT 10000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Casos', 'numero', 'casos'), $c('Casos en Boyacá', 'numero', 'casos_boyaca')]],
    ['slug' => 'seguridad_hurto_modalidades', 'nombre' => 'Hurto de automotores y motocicletas por arma o medio: Boyacá y resto del país', 'fuente' => $fPol('9vha-vh9n', 'Hurto por modalidades'),
        'url' => $soql('9vha-vh9n', "SELECT substring(fecha_hecho,7,4) AS anio, $ambitoPol AS ambito, tipo_de_hurto, armas_medios, sum(cantidad) AS casos
            GROUP BY anio, ambito, tipo_de_hurto, armas_medios ORDER BY anio LIMIT 20000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $c('Ámbito', 'texto', 'ambito'), $c('Tipo de hurto', 'texto', 'tipo_de_hurto', ['valores' => ['ARTICULO 239. HURTO AUTOMOTORES' => 'Automotores', 'ARTICULO 239. HURTO MOTOCICLETAS' => 'Motocicletas']]), $c('Arma o medio', 'texto', 'armas_medios'), $c('Casos', 'numero', 'casos')]],
    ['slug' => 'seguridad_victimas_conflicto', 'nombre' => 'Víctimas del conflicto armado por departamento de ocurrencia y hecho', 'fuente' => $fUariv,
        'url' => $soql('9qih-4vkc', "SELECT estado_depto, case(cod_estado_depto=15,'Boyacá',true,'Resto del país') AS ambito, hecho, sum(per_ocu) AS personas,
            sum(case(cod_estado_depto=15,per_ocu,true,0)) AS personas_boyaca WHERE fecha_corte='30/11/2026' GROUP BY estado_depto, ambito, hecho LIMIT 5000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => [$colDepto('estado_depto'), $c('Ámbito', 'texto', 'ambito'), $c('Hecho victimizante', 'texto', 'hecho'),
            $c('Víctimas', 'numero', 'personas'), $c('Víctimas en Boyacá', 'numero', 'personas_boyaca')]],
    ['slug' => 'seguridad_victimas_municipios', 'nombre' => 'Víctimas del conflicto armado por municipio de ocurrencia en Boyacá', 'fuente' => $fUariv,
        'url' => $soql('9qih-4vkc', "SELECT cod_ciudad_muni, hecho, sum(per_ocu) AS personas WHERE fecha_corte='30/11/2026' AND cod_estado_depto=15
            GROUP BY cod_ciudad_muni, hecho LIMIT 10000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => array_merge($colMun('cod_ciudad_muni'), [$c('Hecho victimizante', 'texto', 'hecho'), $c('Víctimas', 'numero', 'personas')])],
    ['slug' => 'seguridad_rucom', 'nombre' => 'Solicitudes de legalización y formalización minera (RUCOM) por departamento y mineral', 'fuente' => $fDgc('7amp-4swy', 'Agencia Nacional de Minería · RUCOM', 'Solo conteos: el tablero no consulta nombres de solicitantes.'),
        'url' => $soql('7amp-4swy', "SELECT departamento, case(starts_with(upper(departamento),'BOYAC'),'Boyacá',true,'Resto del país') AS ambito, mineral, count(*) AS solicitudes
            GROUP BY departamento, ambito, mineral LIMIT 10000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => [$colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Mineral', 'texto', 'mineral'), $c('Solicitudes', 'numero', 'solicitudes')]],

    // ---- M5 · Convivencia
    ['slug' => 'seguridad_llamadas_123_municipio', 'nombre' => 'Llamadas a la línea 123 por municipio, tipo de incidente y franja horaria', 'fuente' => 'Policía Nacional · línea 123 · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'llamadas_123_municipio',
        'columnas' => [$c('Año', 'anio'), $c('Código DANE'), $c('Municipio'), $c('Provincia'), $c('Población 2026', 'numero'), $c('Tipo de incidente'), $c('Franja horaria'), $c('Cierre'), $c('Llamadas', 'numero')]],
    ['slug' => 'seguridad_llamadas_123_tiempo', 'nombre' => 'Llamadas a la línea 123 por mes, día de la semana y hora', 'fuente' => 'Policía Nacional · línea 123 · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'llamadas_123_tiempo',
        'columnas' => [$c('Año', 'anio'), $c('Mes (número)', 'numero'), $periodo, $c('Tipo de incidente'), $c('Día de la semana'), $c('Hora'), $c('Llamadas', 'numero')]],

    // ---- M6 · Justicia
    ['slug' => 'seguridad_capturas', 'nombre' => 'Capturas por departamento y año', 'fuente' => $fPol('3jdh-nmwu', 'Capturas'),
        'url' => $soql('3jdh-nmwu', "SELECT substring(fecha_hecho,7,4) AS anio, departamento, $ambitoPol AS ambito, count(*) AS registros
            GROUP BY anio, departamento, ambito ORDER BY anio LIMIT 10000"),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Capturas', 'numero', 'registros')]],
    ['slug' => 'seguridad_conciliacion', 'nombre' => 'Solicitudes de conciliación por departamento, año y área', 'fuente' => $fDgc('xm4c-2rks', 'Ministerio de Justicia y del Derecho · SICAAC'),
        'url' => $soql('xm4c-2rks', "SELECT sic_anio AS anio, sic_departamento AS departamento, case(starts_with(sic_codigo_dane,'15'),'Boyacá',true,'Resto del país') AS ambito,
            sic_area AS area, sum(sic_solicitudes_conciliacion) AS solicitudes GROUP BY anio, departamento, ambito, area ORDER BY anio LIMIT 20000"),
        'frecuencia_h' => SEG_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Área', 'texto', 'area'), $c('Solicitudes', 'numero', 'solicitudes')]],
    ['slug' => 'seguridad_inpec', 'nombre' => 'Población privada de la libertad por establecimiento (INPEC)', 'fuente' => $fDgc('58aq-7nep', 'INPEC · población intramural por establecimiento'),
        'url' => $soql('58aq-7nep', "SELECT establecimiento, case($inpecBoy,'Boyacá',true,'Resto del país') AS ambito, "
            . $inpecSuma(['hombre'], ['condenado', 'sindicado', 'actualiza']) . ' AS hombres, ' . $inpecSuma(['mujer'], ['condenado', 'sindicado', 'actualiza']) . ' AS mujeres, '
            . $inpecSuma(['hombre', 'mujer'], ['condenado']) . ' AS condenados, ' . $inpecSuma(['hombre', 'mujer'], ['sindicado']) . ' AS sindicados, '
            . $inpecSuma(['hombre', 'mujer'], ['condenado', 'sindicado', 'actualiza']) . ' AS total GROUP BY establecimiento, ambito LIMIT 1000'),
        'frecuencia_h' => SEG_MENSUAL,
        'columnas' => [$c('Establecimiento', 'texto', 'establecimiento'), $c('Ámbito', 'texto', 'ambito'), $c('Hombres', 'numero', 'hombres'), $c('Mujeres', 'numero', 'mujeres'),
            $c('Condenados', 'numero', 'condenados'), $c('Sindicados', 'numero', 'sindicados'), $c('Total', 'numero', 'total')]],
    ['slug' => 'seguridad_emergencias', 'nombre' => 'Emergencias atendidas en Boyacá por municipio y tipo de evento', 'fuente' => $fDgc('xsag-hp7j', 'Gobernación de Boyacá · emergencias atendidas y reportadas', $congelado('25/07/2023')),
        'url' => $soql('xsag-hp7j', "SELECT substring(fecha_evento,1,4) AS anio, municipio, tipo_de_evento, count(*) AS eventos GROUP BY anio, municipio, tipo_de_evento LIMIT 20000"),
        'frecuencia_h' => SEG_ANUAL,
        'columnas' => [$c('Año', 'anio', 'anio'), $c('Municipio', 'texto', 'municipio'), $c('Tipo de evento', 'texto', 'tipo_de_evento'), $c('Eventos', 'numero', 'eventos')]],
    ['slug' => 'seguridad_alertas_tempranas', 'nombre' => 'Alertas tempranas de la Defensoría del Pueblo que cubren municipios de Boyacá', 'fuente' => 'Defensoría del Pueblo · Sistema de Alertas Tempranas (SAT)',
        'excel' => $excelSeg, 'hoja' => 'alertas_tempranas',
        'columnas' => [$c('Alerta temprana'), $c('Tipo'), $c('Fecha de emisión'), $c('Departamentos cubiertos'), $c('Municipios de Boyacá'), $c('Riesgos principales'), $c('Enlace')]],
    ['slug' => 'seguridad_alertas_municipios', 'nombre' => 'Municipios de Boyacá cubiertos por alertas tempranas', 'fuente' => 'Defensoría del Pueblo · Sistema de Alertas Tempranas (SAT)',
        'excel' => $excelSeg, 'hoja' => 'alertas_municipios',
        'columnas' => [$c('Código DANE'), $c('Municipio'), $c('Provincia'), $c('Alertas que lo cubren'), $c('Riesgo dominante'), $c('Municipio priorizado', 'numero')]],

    // ---- M7 · Capacidad institucional
    ['slug' => 'seguridad_oferta_institucional', 'nombre' => 'Oferta institucional de seguridad, justicia y convivencia (sedes)', 'fuente' => 'Directorios oficiales de cada entidad, compilados por el observatorio. Solo datos institucionales.',
        'excel' => $excelSeg, 'hoja' => 'oferta_institucional',
        'columnas' => [$c('Tipo de entidad'), $c('Sede'), $c('Municipio'), $c('Código DANE'), $c('Provincia'), $c('Dirección'), $c('Teléfono'), $c('Correo institucional'),
            $c('Latitud', 'numero'), $c('Longitud', 'numero'), $c('Cobertura o detalle'), $c('Fuente')]],
    ['slug' => 'seguridad_oferta_por_municipio', 'nombre' => 'Sedes de la oferta institucional por municipio y tipo de entidad', 'fuente' => 'Directorios oficiales de cada entidad, compilados por el observatorio. Población: DANE 2026.',
        'excel' => $excelSeg, 'hoja' => 'oferta_por_municipio',
        'columnas' => [$c('Código DANE'), $c('Municipio'), $c('Provincia'), $c('Población 2026', 'numero'), $c('Tipo de entidad'), $c('Sedes', 'numero')]],
    ['slug' => 'seguridad_frentes', 'nombre' => 'Frentes de seguridad por unidad de policía', 'fuente' => $fDgc('cmxv-8tb9', 'Policía Nacional · frentes de seguridad', $congelado('16/09/2020')),
        'url' => $soql('cmxv-8tb9', "SELECT metropolitana, case(upper(metropolitana) like '%BOYAC%' OR upper(metropolitana) like '%TUNJA%','Boyacá',true,'Resto del país') AS ambito,
            zona, count(*) AS frentes, sum(nro_integrantes) AS integrantes WHERE upper(estado)='ACTIVO' GROUP BY metropolitana, ambito, zona LIMIT 5000"),
        'frecuencia_h' => SEG_ANUAL,
        'columnas' => [$c('Unidad de policía', 'texto', 'metropolitana'), $c('Ámbito', 'texto', 'ambito'), $c('Zona', 'texto', 'zona'), $c('Frentes', 'numero', 'frentes'), $c('Integrantes', 'numero', 'integrantes')]],
    ['slug' => 'seguridad_esal', 'nombre' => 'Organizaciones solidarias (ESAL) renovadas por departamento y municipio', 'fuente' => $fDgc('7bzy-2j2h', 'Unidad Administrativa Especial de Organizaciones Solidarias', $congelado('25/08/2021')),
        'url' => $soql('7bzy-2j2h', "SELECT departamento, case(starts_with(upper(departamento),'BOYAC'),'Boyacá',true,'Resto del país') AS ambito, municipio, sum(total) AS organizaciones
            GROUP BY departamento, ambito, municipio LIMIT 5000"),
        'frecuencia_h' => SEG_ANUAL,
        'columnas' => [$colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Municipio', 'texto', 'municipio'), $c('Organizaciones', 'numero', 'organizaciones')]],
    ['slug' => 'seguridad_migracion', 'nombre' => 'Población extranjera en Boyacá por categoría', 'fuente' => 'Migración Colombia · ' . $fProv,
        'excel' => $excelSeg, 'hoja' => 'migracion',
        'columnas' => [$c('Categoría'), $c('Nivel 1'), $c('Nivel 2'), $c('Nivel 3'), $c('Periodo'), $c('Extranjeros', 'numero'), $c('Participación (%)', 'numero')]],

    // ---- Series de las hojas de vida (todos los indicadores; M8 y M9 salen de aquí)
    ['slug' => 'seguridad_indicadores_serie', 'nombre' => 'Series anuales de los 110 indicadores del observatorio', 'fuente' => 'Hojas de vida de los indicadores 6000-6109 (la fuente de cada indicador está en su ficha).',
        'excel' => $excelSeg, 'hoja' => 'indicadores_serie',
        'columnas' => [$c('Código', 'texto'), $c('Indicador'), $c('Categoría'), $c('Año', 'anio'), $c('Variable'), $c('Valor', 'numero')]],
    ['slug' => 'seguridad_indicadores_municipio', 'nombre' => 'Valores municipales de los indicadores del observatorio', 'fuente' => 'Hojas de vida de los indicadores 6000-6109 (la fuente de cada indicador está en su ficha).',
        'excel' => $excelSeg, 'hoja' => 'indicadores_municipio',
        'columnas' => [$c('Código', 'texto'), $c('Indicador'), $c('Categoría'), $c('Código DANE'), $c('Municipio'), $c('Provincia'), $c('Variable'), $c('Valor', 'numero')]],
    ['slug' => 'seguridad_plan_decenal', 'nombre' => 'Plan Decenal de Seguridad y Convivencia 2026-2036: dimensiones, problemas y factores', 'fuente' => 'Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036',
        'excel' => $excelSeg, 'hoja' => 'plan_decenal', 'columnas' => [$c('Componente'), $c('Elemento'), $c('Detalle')]],
    ['slug' => 'seguridad_plan_acciones', 'nombre' => 'Plan Decenal 2026-2036: acciones estratégicas e iniciativas priorizadas', 'fuente' => 'Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036',
        'excel' => $excelSeg, 'hoja' => 'plan_acciones',
        'columnas' => [$c('Estrategia'), $c('Acción estratégica'), $c('Objetivo'), $c('Iniciativa priorizada'), $c('Iniciativas', 'numero')]],
];

// ---------------------------------------------------------------- ayudas para páginas
$BOY = 'Boyacá';
$soloBoy = [$fijo('Ámbito', [$BOY])];
$anios = $F('Año', 'botones', true, 'todos');
$ign = ['Ámbito', 'Departamento'];
/** Bloque estándar de un delito con conjunto departamento × año: Boyacá frente a Colombia. */
$bloqueDelito = function (string $ds, string $que, ?string $dsMun = null, string $mejor = 'menor') use ($V, $M, $por100k, $partic, $soloBoy, $ign, $ent, $tasa, $pct2, $BOY) {
    $v = [
        $V('kpi', "$que · Boyacá, último año", $ds, ['medidas' => [$M('Casos en Boyacá', 'suma', 'Casos')], 'comparar' => 'Año', 'mejor' => $mejor, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-location-dot']),
        $V('kpi', 'Tasa por 100.000 hab. · Boyacá', $ds, ['medidas' => [$por100k('Casos', 'Tasa')], 'fijos' => $soloBoy, 'ignorar' => $ign, 'comparar' => 'Año', 'mejor' => $mejor, 'formato' => $tasa, 'ancho' => 3, 'icono' => 'fa-location-dot']),
        $V('kpi', 'Tasa por 100.000 hab. · Colombia', $ds, ['medidas' => [$por100k('Casos', 'Tasa')], 'ignorar' => $ign, 'comparar' => 'Año', 'mejor' => $mejor, 'formato' => $tasa, 'ancho' => 3, 'icono' => 'fa-flag']),
        $V('kpi', 'Participación de Boyacá en el país', $ds, ['medidas' => [$partic('Casos en Boyacá', 'Casos', 'Participación')], 'ignorar' => $ign, 'comparar' => 'Año', 'formato' => $pct2, 'ancho' => 3, 'icono' => 'fa-chart-pie', 'subtitulo' => 'Boyacá tiene el 2,6 % de la población']),
        $V('lineas', "$que por 100.000 habitantes: Boyacá y Colombia", $ds, ['x' => 'Año', 'serie' => 'Ámbito', 'medidas' => [$por100k('Casos', 'Tasa')], 'formato' => $tasa, 'ancho' => 6, 'resaltar' => $BOY,
            'nota' => '«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio.']),
        $V('columnas', "$que en Boyacá por año", $ds, ['x' => 'Año', 'medidas' => [$M('Casos en Boyacá', 'suma', 'Casos')], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6,
            'nota' => 'El último año puede estar incompleto: la fuente publica mes a mes.']),
        $V('barras', "$que por 100.000 habitantes, por departamento", $ds, ['x' => 'Departamento', 'medidas' => [$por100k('Casos', 'Tasa')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $tasa, 'ancho' => $dsMun ? 4 : 12, 'alto' => 'xl']),
    ];
    if ($dsMun) {
        $v[] = $V('mapa', "$que por 100.000 habitantes en los municipios", $dsMun, ['x' => 'Código DANE', 'medidas' => [$por100k('Casos', 'Tasa')], 'formato' => $tasa, 'ancho' => 4, 'alto' => 'xl']);
        $v[] = $V('barras', 'Municipios con más casos', $dsMun, ['x' => 'Municipio', 'medidas' => [$M('Casos')], 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 4, 'alto' => 'xl']);
    }

    return $v;
};
/** Página con un evento de las bases agregadas del observatorio (Año, Evento, Desagregación, Categoría, municipio, Casos). */
$paginaEventos = function (string $ds, string $titulo, string $slug, string $desc, string $nota, array $eventos) use ($V, $M, $F, $fijo, $ent) {
    $f = fn (string $d) => [$fijo('Desagregación', [$d])];

    return ['titulo' => $titulo, 'slug' => $slug, 'descripcion' => $desc, 'nota_fuente' => $nota,
        'filtros' => [$F('Evento', 'botones', false, $eventos[0]), $F('Año', 'botones', true, 'todos')],
        'visuales' => [
            $V('kpi', 'Casos en Boyacá · último año', $ds, ['medidas' => [$M('Casos')], 'fijos' => $f('Total'), 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
            $V('kpi', 'Casos en el periodo elegido', $ds, ['medidas' => [$M('Casos')], 'fijos' => $f('Total'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-calendar']),
            $V('kpi', 'Municipios con casos', $ds, ['medidas' => [$M('Municipio', 'distintos')], 'fijos' => $f('Municipio'), 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot', 'subtitulo' => 'De 123']),
            $V('columnas', 'Casos por año', $ds, ['x' => 'Año', 'medidas' => [$M('Casos')], 'fijos' => $f('Total'), 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
            $V('columnas', 'Casos por sexo', $ds, ['x' => 'Año', 'serie' => 'Categoría', 'medidas' => [$M('Casos')], 'fijos' => $f('Sexo'), 'formato' => $ent, 'ancho' => 6]),
            $V('barras', 'Casos por ciclo de vida', $ds, ['x' => 'Categoría', 'medidas' => [$M('Casos')], 'fijos' => $f('Ciclo de vida'), 'formato' => $ent, 'ancho' => 6]),
            $V('mapa', 'Casos por municipio', $ds, ['x' => 'Código DANE', 'medidas' => [$M('Casos')], 'fijos' => $f('Municipio'), 'formato' => $ent, 'ancho' => 6, 'alto' => 'l',
                'nota' => 'Los municipios con menos de 5 casos en el año aparecen sin dato (reserva estadística).']),
            $V('tabla', 'Casos por municipio y año', $ds, ['columnas' => ['Provincia', 'Municipio', 'Año', 'Casos'], 'fijos' => $f('Municipio'), 'ancho' => 12, 'alto' => 'm']),
        ]];
};
$notaMd = fn (string $id) => "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co $id; el tablero la consulta cada 30 días. "
    . 'Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).';
$notaReserva = 'Las bases con registros individuales no se publican: el observatorio las recibe por solicitud institucional y publica solo conteos agregados; toda cifra menor que 5 se reserva («<5») para que ninguna persona sea identificable.';

$categorias = [];

// M2 ---------------------------------------------------------------------------------
$categorias[] = ['nombre' => 'M2 · Protección de la vida e integridad personal', 'slug' => 'm2-vida', 'icono' => 'fa-heart-pulse',
    'descripcion' => 'Homicidios, lesiones, muertes en accidentes de transporte, suicidio e intento de suicidio: Boyacá frente al país.',
    'paginas' => [
        ['titulo' => 'Homicidios: Boyacá frente al país', 'slug' => 'homicidios',
            'descripcion' => 'Homicidios por año, tasa por 100.000 habitantes y municipios de Boyacá, frente al total de Colombia.',
            'nota_fuente' => $notaMd('m8fd-ahd9'), 'filtros' => [$anios],
            'visuales' => array_merge($bloqueDelito('seguridad_homicidios_deptos', 'Homicidios', 'seguridad_homicidios_municipios'), [
                $V('dona', 'Homicidios por arma o medio · Boyacá', 'seguridad_homicidios_perfil', ['x' => 'Arma o medio', 'medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'top' => 6, 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Homicidios por arma o medio · resto del país', 'seguridad_homicidios_perfil', ['x' => 'Arma o medio', 'medidas' => [$M('Casos')], 'fijos' => [$fijo('Ámbito', ['Resto del país'])], 'top' => 6, 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Víctimas de homicidio por sexo', 'seguridad_homicidios_perfil', ['x' => 'Ámbito', 'serie' => 'Sexo', 'medidas' => [$M('Casos')], 'apilar' => true, 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
            ])],
        ['titulo' => 'Medicina Legal: presuntos homicidios y lesiones', 'slug' => 'medicina-legal',
            'descripcion' => 'Cifras definitivas de presuntos homicidios (2015-2024) y lesiones no fatales por contexto (preliminares), con Boyacá frente a Colombia.',
            'nota_fuente' => 'Fuente: Instituto Nacional de Medicina Legal y Ciencias Forenses, datos.gov.co vtub-3de2 (presuntos homicidios, cifras definitivas 2015-2024) y 79dd-d24f (lesiones no fatales, preliminares). Comparación: participación de Boyacá en el total nacional y composición por sexo.',
            'filtros' => [$anios, $F('Sexo', 'botones')],
            'visuales' => [
                $V('kpi', 'Presuntos homicidios · Boyacá', 'seguridad_ml_homicidios', ['medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Presuntos homicidios · Colombia', 'seguridad_ml_homicidios', ['medidas' => [$M('Casos')], 'ignorar' => $ign, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flag']),
                $V('kpi', 'Lesiones no fatales · Boyacá', 'seguridad_ml_lesiones', ['medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-user-injured']),
                $V('lineas', 'Presuntos homicidios de mujeres por año: Boyacá', 'seguridad_ml_homicidios', ['x' => 'Año', 'medidas' => [$M('Casos', 'suma', 'Mujeres')], 'fijos' => array_merge($soloBoy, [$fijo('Sexo', ['Mujer'])]), 'ignorar' => ['Sexo'], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6,
                    'nota' => 'Referencia para el indicador 6011 (feminicidios). No todo homicidio de una mujer es un feminicidio.']),
                $V('barras', 'Presuntos homicidios por ciclo vital: Boyacá y resto del país', 'seguridad_ml_homicidios', ['x' => 'Ciclo vital', 'serie' => 'Ámbito', 'medidas' => [$M('Casos')], 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Lesiones no fatales por contexto · Boyacá', 'seguridad_ml_lesiones', ['x' => 'Contexto', 'medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Participación de Boyacá en las lesiones del país, por contexto', 'seguridad_ml_lesiones', ['x' => 'Contexto', 'medidas' => [['col' => 'Casos', 'agg' => 'razon', 'nombre' => 'Boyacá / Colombia', 'div' => 'Casos', 'factor' => 100]], 'orden' => 'desc', 'formato' => $pct2, 'ancho' => 6, 'fijos' => $soloBoy,
                    'nota' => 'Casos de Boyacá sobre el total del contexto en el país.']),
            ]],
        $paginaEventos('seguridad_muertes_violentas', 'Muertes violentas en Boyacá', 'muertes-violentas',
            'Homicidios, suicidios, muertes en accidentes de transporte y otras muertes accidentales según Medicina Legal, por sexo, ciclo de vida y municipio.',
            'Fuente: Medicina Legal (INMLCF), base de necropsias de Boyacá entregada al observatorio. Se descartaron 29 hechos ocurridos fuera de Boyacá que traía la base del proveedor anterior. ' . $notaReserva,
            ['Homicidio', 'Suicidio', 'Muerte en accidente de transporte', 'Muerte accidental']),
        $paginaEventos('seguridad_intento_suicidio', 'Intento de suicidio', 'intento-suicidio',
            'Casos notificados al SIVIGILA en Boyacá por año, sexo, ciclo de vida y municipio de residencia.',
            'Fuente: Secretaría de Salud de Boyacá · SIVIGILA (evento 356). Son datos de salud (Ley 1581 de 2012). ' . $notaReserva,
            ['Intento de suicidio']),
    ]];

// M3 ---------------------------------------------------------------------------------
$categorias[] = ['nombre' => 'M3 · Protección de la mujer, la familia y la niñez', 'slug' => 'm3-mujer-familia', 'icono' => 'fa-person-dress',
    'descripcion' => 'Violencia intrafamiliar, violencias sexuales y feminicidios, con foco en mujeres, niñas, niños y adolescentes.',
    'paginas' => [
        ['titulo' => 'Violencia intrafamiliar: Boyacá frente al país', 'slug' => 'violencia-intrafamiliar',
            'descripcion' => 'Casos de violencia intrafamiliar valorados por Medicina Legal (2015-2024), por sexo y ciclo vital, con Boyacá frente a Colombia y por municipio.',
            'nota_fuente' => 'Fuente: Medicina Legal, datos.gov.co ers2-kerr (cifras definitivas 2015-2024; el tablero la consulta cada 90 días). Comparación: participación de Boyacá en el total nacional y proporción de mujeres víctimas.',
            'filtros' => [$anios, $F('Sexo', 'botones'), $F('Ciclo vital', 'lista')],
            'visuales' => [
                $V('kpi', 'Casos · Boyacá', 'seguridad_ml_vif', ['medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Casos · Colombia', 'seguridad_ml_vif', ['medidas' => [$M('Casos')], 'ignorar' => $ign, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flag']),
                $V('kpi', 'Municipios con casos', 'seguridad_ml_vif_municipios', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot', 'subtitulo' => 'De 123']),
                $V('lineas', 'Casos por año · Boyacá', 'seguridad_ml_vif', ['x' => 'Año', 'serie' => 'Sexo', 'medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Casos por ciclo vital: Boyacá y resto del país', 'seguridad_ml_vif', ['x' => 'Ciclo vital', 'serie' => 'Ámbito', 'medidas' => [$M('Casos')], 'formato' => $ent, 'ancho' => 6]),
                $V('mapa', 'Casos por municipio', 'seguridad_ml_vif_municipios', ['x' => 'Código DANE', 'medidas' => [$M('Casos')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Departamentos con más casos', 'seguridad_ml_vif', ['x' => 'Departamento', 'medidas' => [$M('Casos')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        $paginaEventos('seguridad_violencias', 'Violencias en Boyacá (Medicina Legal)', 'violencias',
            'Violencia interpersonal, presunto delito sexual y violencia contra otros familiares valoradas por Medicina Legal en Boyacá, por sexo, ciclo de vida y municipio.',
            'Fuente: Medicina Legal (INMLCF), base de Boyacá entregada al observatorio. La base no distingue la violencia de pareja; en 2025 el municipio es el de atención. ' . $notaReserva,
            ['Presunto delito sexual', 'Violencia interpersonal', 'Violencia contra otros familiares']),
        ['titulo' => 'Feminicidios', 'slug' => 'feminicidios',
            'descripcion' => 'Feminicidios en Boyacá por año y por municipio de residencia de la víctima en el periodo. Solo totales: con tan pocos casos, cualquier detalle adicional identificaría a la víctima.',
            'nota_fuente' => 'Fuente: Medicina Legal (INMLCF), base entregada al observatorio. Pendiente confirmar con la fuente si corresponde a la tipificación penal de feminicidio (Ley 1761 de 2015) o a homicidios de mujeres de Medicina Legal. ' . $notaReserva,
            'filtros' => [],
            'visuales' => [
                $V('columnas', 'Feminicidios por año · Boyacá', 'seguridad_feminicidios', ['x' => 'Periodo', 'medidas' => [$M('Feminicidios')], 'fijos' => [$fijo('Territorio', [$BOY])], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6,
                    'nota' => 'Los años sin barra tienen menos de 5 casos (reserva estadística).']),
                $V('mapa', 'Feminicidios por municipio de residencia (todo el periodo)', 'seguridad_feminicidios', ['x' => 'Código DANE', 'medidas' => [$M('Feminicidios')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// M4 ---------------------------------------------------------------------------------
$paginaDelito = fn (string $titulo, string $slug, string $ds, string $id, string $que, ?string $mun = null, string $desc = '') => ['titulo' => $titulo, 'slug' => $slug,
    'descripcion' => $desc ?: "$que en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
    'nota_fuente' => $notaMd($id), 'filtros' => [$anios], 'visuales' => $bloqueDelito($ds, $que, $mun)];
$categorias[] = ['nombre' => 'M4 · Seguridad ciudadana y economías criminales', 'slug' => 'm4-seguridad-ciudadana', 'icono' => 'fa-user-secret',
    'descripcion' => 'Hurtos, extorsión, secuestro, amenazas, delitos informáticos y ambientales, víctimas del conflicto y minería en formalización.',
    'paginas' => [
        $paginaDelito('Hurto a personas', 'hurto-personas', 'seguridad_hurto_personas', '4rxi-8m8d', 'Hurto a personas', 'seguridad_hurto_personas_municipios'),
        $paginaDelito('Hurto a residencias', 'hurto-residencias', 'seguridad_hurto_residencias', '7mn7-vzqp', 'Hurto a residencias'),
        ['titulo' => 'Hurto de vehículos', 'slug' => 'hurto-vehiculos',
            'descripcion' => 'Hurto de automotores y motocicletas y el arma o medio empleado: Boyacá frente al resto del país.',
            'nota_fuente' => 'Fuente: Policía Nacional, datos.gov.co 9vha-vh9n (hurto de automotores y motocicletas; se consulta cada 30 días). Comparación: composición de Boyacá frente a la del resto del país.',
            'filtros' => [$anios, $F('Tipo de hurto', 'lista')],
            'visuales' => [
                $V('kpi', 'Hurtos · Boyacá', 'seguridad_hurto_modalidades', ['medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Hurtos · Colombia', 'seguridad_hurto_modalidades', ['medidas' => [$M('Casos')], 'ignorar' => ['Ámbito'], 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-flag']),
                $V('dona', 'Automotores y motocicletas · Boyacá', 'seguridad_hurto_modalidades', ['x' => 'Tipo de hurto', 'medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'ignorar' => ['Tipo de hurto'], 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Automotores y motocicletas · resto del país', 'seguridad_hurto_modalidades', ['x' => 'Tipo de hurto', 'medidas' => [$M('Casos')], 'fijos' => [$fijo('Ámbito', ['Resto del país'])], 'ignorar' => ['Tipo de hurto'], 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Arma o medio empleado · Boyacá', 'seguridad_hurto_modalidades', ['x' => 'Arma o medio', 'medidas' => [$M('Casos')], 'fijos' => $soloBoy, 'orden' => 'desc', 'top' => 10, 'formato' => $ent, 'ancho' => 12]),
            ]],
        $paginaDelito('Extorsión', 'extorsion', 'seguridad_extorsion', 'q2ib-t9am', 'Extorsión', 'seguridad_extorsion_municipios'),
        $paginaDelito('Secuestro', 'secuestro', 'seguridad_secuestro', 'd7zw-hpf4', 'Secuestro'),
        $paginaDelito('Delitos informáticos', 'delitos-informaticos', 'seguridad_delitos_informaticos', '4v6r-wu98', 'Delitos informáticos'),
        $paginaDelito('Delitos contra el medio ambiente', 'delitos-ambientales', 'seguridad_delitos_ambientales', '9zck-qfvc', 'Delitos ambientales'),
        ['titulo' => 'Amenazas', 'slug' => 'amenazas',
            'descripcion' => 'Denuncias de amenazas por año: Boyacá frente al país y su participación en el total nacional.',
            'nota_fuente' => 'Fuente: Policía Nacional, datos.gov.co meew-mguv (se consulta cada 30 días). Comparación: participación de Boyacá en el total nacional.',
            'filtros' => [$anios],
            'visuales' => [
                $V('kpi', 'Amenazas · Boyacá, último año', 'seguridad_amenazas', ['medidas' => [$M('Casos en Boyacá', 'suma', 'Casos')], 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Amenazas · Colombia, último año', 'seguridad_amenazas', ['medidas' => [$M('Casos')], 'comparar' => 'Año', 'mejor' => 'menor', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flag']),
                $V('kpi', 'Participación de Boyacá', 'seguridad_amenazas', ['medidas' => [$partic('Casos en Boyacá', 'Casos', 'Participación')], 'comparar' => 'Año', 'formato' => $pct2, 'ancho' => 4, 'icono' => 'fa-chart-pie']),
                $V('columnas', 'Amenazas en Boyacá por año', 'seguridad_amenazas', ['x' => 'Año', 'medidas' => [$M('Casos en Boyacá', 'suma', 'Casos')], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Participación de Boyacá en las amenazas del país (%)', 'seguridad_amenazas', ['x' => 'Año', 'medidas' => [$partic('Casos en Boyacá', 'Casos', 'Boyacá / Colombia')], 'formato' => $pct2, 'etiquetas' => true, 'ancho' => 6]),
            ]],
        ['titulo' => 'Víctimas del conflicto armado', 'slug' => 'victimas-conflicto',
            'descripcion' => 'Personas víctimas por hecho victimizante ocurrido en Boyacá y en el país, y por municipio de ocurrencia.',
            'nota_fuente' => 'Fuente: Unidad para las Víctimas · Registro Único de Víctimas, cifra municipal (datos.gov.co 9qih-4vkc), corte del 30/11/2026. Para un corte más reciente se cambia la fecha en la consulta desde el CMS. Comparación: participación de Boyacá en el total nacional.',
            'filtros' => [$F('Hecho victimizante', 'lista')],
            'visuales' => [
                $V('kpi', 'Víctimas por hechos en Boyacá', 'seguridad_victimas_conflicto', ['medidas' => [$M('Víctimas en Boyacá', 'suma', 'Víctimas')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Víctimas en Colombia', 'seguridad_victimas_conflicto', ['medidas' => [$M('Víctimas')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flag']),
                $V('kpi', 'Participación de Boyacá', 'seguridad_victimas_conflicto', ['medidas' => [$partic('Víctimas en Boyacá', 'Víctimas', 'Participación')], 'formato' => $pct2, 'ancho' => 4, 'icono' => 'fa-chart-pie']),
                $V('barras', 'Víctimas por hecho en Boyacá', 'seguridad_victimas_conflicto', ['x' => 'Hecho victimizante', 'medidas' => [$M('Víctimas en Boyacá', 'suma', 'Víctimas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Víctimas por municipio de ocurrencia', 'seguridad_victimas_municipios', ['x' => 'Código DANE', 'medidas' => [$M('Víctimas')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Minería en formalización (RUCOM)', 'slug' => 'mineria',
            'descripcion' => 'Solicitudes de legalización y formalización minera por departamento y mineral, como señal de actividad minera informal.',
            'nota_fuente' => 'Fuente: Agencia Nacional de Minería · RUCOM (datos.gov.co 7amp-4swy). El tablero solo cuenta solicitudes; la fuente publica nombres de personas que no se consultan ni se muestran.',
            'filtros' => [$F('Mineral', 'lista')],
            'visuales' => [
                $V('kpi', 'Solicitudes en Boyacá', 'seguridad_rucom', ['medidas' => [$M('Solicitudes')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Solicitudes en Colombia', 'seguridad_rucom', ['medidas' => [$M('Solicitudes')], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-flag']),
                $V('barras', 'Solicitudes por departamento', 'seguridad_rucom', ['x' => 'Departamento', 'medidas' => [$M('Solicitudes')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Mineral solicitado · Boyacá', 'seguridad_rucom', ['x' => 'Mineral', 'medidas' => [$M('Solicitudes')], 'fijos' => $soloBoy, 'ignorar' => ['Mineral'], 'top' => 6, 'formato' => $ent, 'ancho' => 6]),
            ]],
    ]];

// M5 ---------------------------------------------------------------------------------
$m5 = [$fijo('Categoría', ['M5 · Convivencia ciudadana'])];
$categorias[] = ['nombre' => 'M5 · Convivencia ciudadana', 'slug' => 'm5-convivencia', 'icono' => 'fa-people-arrows',
    'descripcion' => 'Llamadas a la línea 123 y comportamientos contrarios a la convivencia por municipio, tipo y hora.',
    'paginas' => [
        ['titulo' => 'Línea 123', 'slug' => 'linea-123',
            'descripcion' => 'Llamadas atendidas por la línea 123 en Boyacá: tipo de incidente, municipio, franja horaria, día y hora. Haga clic en un tipo o municipio para filtrar.',
            'nota_fuente' => 'Fuente: Policía Nacional, base de llamadas a la línea 123 de Boyacá entregada al observatorio. Solo Boyacá: la fuente no publica una base nacional comparable. Los tipos de incidente se agruparon a partir de la descripción final de la llamada.',
            'filtros' => [$anios, $F('Tipo de incidente', 'lista'), $F('Provincia', 'lista')],
            'visuales' => [
                $V('kpi', 'Llamadas · último año', 'seguridad_llamadas_123_municipio', ['medidas' => [$M('Llamadas')], 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-phone']),
                $V('kpi', 'Llamadas en el periodo elegido', 'seguridad_llamadas_123_municipio', ['medidas' => [$M('Llamadas')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-calendar',
                    'subtitulo' => 'El año en curso está incompleto']),
                $V('kpi', 'Municipios con llamadas', 'seguridad_llamadas_123_municipio', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot']),
                $V('barras', 'Llamadas por tipo de incidente', 'seguridad_llamadas_123_municipio', ['x' => 'Tipo de incidente', 'medidas' => [$M('Llamadas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Llamadas por municipio', 'seguridad_llamadas_123_municipio', ['x' => 'Código DANE', 'medidas' => [$M('Llamadas')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('lineas', 'Llamadas por mes', 'seguridad_llamadas_123_tiempo', ['x' => 'Periodo', 'medidas' => [$M('Llamadas')], 'formato' => $ent, 'ancho' => 12, 'alto' => 's']),
                $V('matriz', 'Llamadas por día de la semana y hora', 'seguridad_llamadas_123_tiempo', ['filas' => 'Día de la semana', 'columnas_pivot' => 'Hora', 'medidas' => [$M('Llamadas')], 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Llamadas por franja horaria', 'seguridad_llamadas_123_municipio', ['x' => 'Franja horaria', 'medidas' => [$M('Llamadas')], 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Indicadores de convivencia', 'slug' => 'indicadores-convivencia',
            'descripcion' => 'Los 20 indicadores de convivencia (riñas, ruido, consumo en espacio público, medidas correctivas…) según sus hojas de vida. Elija el indicador.',
            'nota_fuente' => 'Fuente: hojas de vida 6026-6045 (Policía Nacional · Registro Nacional de Medidas Correctivas y línea 123). La base del RNMC no está publicada: se muestran las cifras de las fichas.',
            'filtros' => [$F('Indicador', 'lista', false, 'primero')],
            'visuales' => [
                $V('lineas', 'Serie anual', 'seguridad_indicadores_serie', ['x' => 'Año', 'serie' => 'Variable', 'medidas' => [$M('Valor')], 'fijos' => $m5, 'formato' => ['dec' => 1], 'ancho' => 6]),
                $V('mapa', 'Por municipio', 'seguridad_indicadores_municipio', ['x' => 'Código DANE', 'medidas' => [$M('Valor')], 'fijos' => $m5, 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// M6 ---------------------------------------------------------------------------------
$categorias[] = ['nombre' => 'M6 · Respuesta institucional y acceso a la justicia', 'slug' => 'm6-justicia', 'icono' => 'fa-scale-balanced',
    'descripcion' => 'Capturas, conciliación, población privada de la libertad, emergencias atendidas y alertas tempranas.',
    'paginas' => [
        ['titulo' => 'Capturas y conciliación', 'slug' => 'capturas-conciliacion',
            'descripcion' => 'Capturas registradas por la Policía y solicitudes de conciliación extrajudicial: Boyacá frente al país.',
            'nota_fuente' => 'Fuente: Policía Nacional, datos.gov.co 3jdh-nmwu (capturas) y Ministerio de Justicia y del Derecho · SICAAC, xm4c-2rks (conciliación). Comparación: participación de Boyacá en el total nacional.',
            'filtros' => [$anios],
            'visuales' => [
                $V('kpi', 'Capturas · Boyacá', 'seguridad_capturas', ['medidas' => [$M('Capturas')], 'fijos' => $soloBoy, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-handcuffs']),
                $V('kpi', 'Capturas · Colombia', 'seguridad_capturas', ['medidas' => [$M('Capturas')], 'ignorar' => $ign, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-flag']),
                $V('kpi', 'Solicitudes de conciliación · Boyacá', 'seguridad_conciliacion', ['medidas' => [$M('Solicitudes')], 'fijos' => $soloBoy, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-handshake']),
                $V('kpi', 'Solicitudes de conciliación · Colombia', 'seguridad_conciliacion', ['medidas' => [$M('Solicitudes')], 'ignorar' => $ign, 'comparar' => 'Año', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-flag']),
                $V('columnas', 'Capturas en Boyacá por año', 'seguridad_capturas', ['x' => 'Año', 'medidas' => [$M('Capturas')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Conciliación en Boyacá por área', 'seguridad_conciliacion', ['x' => 'Área', 'medidas' => [$M('Solicitudes')], 'fijos' => $soloBoy, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Población privada de la libertad', 'slug' => 'inpec',
            'descripcion' => 'Personas en los establecimientos del INPEC en Boyacá y en el país, por sexo y situación jurídica.',
            'nota_fuente' => 'Fuente: INPEC, datos.gov.co 58aq-7nep (último corte publicado). Comparación: participación de los establecimientos de Boyacá en la población intramural del país.',
            'filtros' => [],
            'visuales' => [
                $V('kpi', 'Personas privadas de la libertad · Boyacá', 'seguridad_inpec', ['medidas' => [$M('Total', 'suma', 'Personas')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Mujeres · Boyacá', 'seguridad_inpec', ['medidas' => [$M('Mujeres')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-person-dress']),
                $V('kpi', 'Sindicados (sin condena) · Boyacá', 'seguridad_inpec', ['medidas' => [$M('Sindicados')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-gavel']),
                $V('barras', 'Población por establecimiento de Boyacá', 'seguridad_inpec', ['x' => 'Establecimiento', 'medidas' => [$M('Hombres'), $M('Mujeres')], 'apilar' => true, 'fijos' => $soloBoy, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('columnas', 'Situación jurídica: Boyacá y resto del país', 'seguridad_inpec', ['x' => 'Ámbito', 'medidas' => [$M('Condenados'), $M('Sindicados')], 'formato' => $ent, 'ancho' => 6]),
            ]],
        ['titulo' => 'Emergencias atendidas', 'slug' => 'emergencias',
            'descripcion' => 'Emergencias atendidas por los organismos de socorro en Boyacá por tipo de evento y municipio.',
            'nota_fuente' => 'Fuente: Gobernación de Boyacá, datos.gov.co xsag-hp7j. Fuente sin actualizar desde el 25/07/2023; solo Boyacá (no hay serie nacional comparable).',
            'filtros' => [$anios, $F('Tipo de evento', 'lista')],
            'visuales' => [
                $V('kpi', 'Emergencias atendidas', 'seguridad_emergencias', ['medidas' => [$M('Eventos')], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-truck-medical']),
                $V('kpi', 'Municipios con emergencias', 'seguridad_emergencias', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 6, 'icono' => 'fa-map-location-dot']),
                $V('barras', 'Emergencias por tipo de evento', 'seguridad_emergencias', ['x' => 'Tipo de evento', 'medidas' => [$M('Eventos')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Emergencias por municipio', 'seguridad_emergencias', ['x' => 'Municipio', 'medidas' => [$M('Eventos')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Alertas tempranas', 'slug' => 'alertas-tempranas',
            'descripcion' => 'Alertas tempranas de la Defensoría del Pueblo vigentes que cubren municipios de Boyacá y los riesgos que advierten.',
            'nota_fuente' => 'Fuente: Defensoría del Pueblo · Sistema de Alertas Tempranas. Compilación del observatorio a partir de las alertas publicadas.',
            'filtros' => [],
            'visuales' => [
                $V('mapa', 'Municipios cubiertos por alertas tempranas', 'seguridad_alertas_municipios', ['x' => 'Código DANE', 'medidas' => [$M('Municipio priorizado', 'suma', 'Cubierto')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Municipios y riesgo dominante', 'seguridad_alertas_municipios', ['columnas' => ['Provincia', 'Municipio', 'Alertas que lo cubren', 'Riesgo dominante'], 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Alertas tempranas', 'seguridad_alertas_tempranas', ['columnas' => ['Alerta temprana', 'Tipo', 'Fecha de emisión', 'Municipios de Boyacá', 'Riesgos principales'], 'ancho' => 12, 'alto' => 'm']),
            ]],
    ]];

// M7 ---------------------------------------------------------------------------------
$categorias[] = ['nombre' => 'M7 · Capacidad institucional y territorio', 'slug' => 'm7-capacidad', 'icono' => 'fa-building-shield',
    'descripcion' => 'Dónde están las sedes de policía, justicia, comisarías, bomberos y socorro, y la organización comunitaria.',
    'paginas' => [
        ['titulo' => 'Oferta institucional por municipio', 'slug' => 'oferta-institucional',
            'descripcion' => 'Sedes de seguridad, justicia y convivencia por municipio y tipo de entidad, y por cada 10.000 habitantes. Haga clic en un tipo de entidad para filtrar.',
            'nota_fuente' => 'Fuente: directorios oficiales de cada entidad (Policía, Rama Judicial, Fiscalía, INPEC, Defensa Civil, Cruz Roja, bomberos…), compilados por el observatorio. Solo datos institucionales: no incluye nombres de funcionarios.',
            'filtros' => [$F('Tipo de entidad', 'lista'), $F('Provincia', 'lista')],
            'visuales' => [
                $V('kpi', 'Sedes', 'seguridad_oferta_por_municipio', ['medidas' => [$M('Sedes')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-building']),
                $V('kpi', 'Municipios con al menos una sede', 'seguridad_oferta_por_municipio', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-map-location-dot', 'subtitulo' => 'De 123']),
                $V('kpi', 'Tipos de entidad', 'seguridad_oferta_por_municipio', ['medidas' => [$M('Tipo de entidad', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-sitemap']),
                $V('mapa', 'Sedes por municipio', 'seguridad_oferta_por_municipio', ['x' => 'Código DANE', 'medidas' => [$M('Sedes')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Sedes por tipo de entidad', 'seguridad_oferta_por_municipio', ['x' => 'Tipo de entidad', 'medidas' => [$M('Sedes')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Directorio institucional', 'seguridad_oferta_institucional', ['columnas' => ['Tipo de entidad', 'Sede', 'Municipio', 'Dirección', 'Teléfono', 'Correo institucional'], 'ancho' => 12, 'alto' => 'm']),
            ]],
        ['titulo' => 'Organización comunitaria', 'slug' => 'organizacion-comunitaria',
            'descripcion' => 'Frentes de seguridad ciudadana y organizaciones solidarias: Boyacá frente al país.',
            'nota_fuente' => 'Fuentes: Policía Nacional, datos.gov.co cmxv-8tb9 (frentes de seguridad; fuente sin actualizar desde el 16/09/2020) y Organizaciones Solidarias, 7bzy-2j2h (ESAL renovadas; fuente sin actualizar desde el 25/08/2021).',
            'filtros' => [],
            'visuales' => [
                $V('kpi', 'Frentes de seguridad activos · Boyacá', 'seguridad_frentes', ['medidas' => [$M('Frentes')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-people-roof']),
                $V('kpi', 'Frentes de seguridad · Colombia', 'seguridad_frentes', ['medidas' => [$M('Frentes')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-flag']),
                $V('kpi', 'Organizaciones solidarias · Boyacá', 'seguridad_esal', ['medidas' => [$M('Organizaciones')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-hand-holding-heart']),
                $V('kpi', 'Organizaciones solidarias · Colombia', 'seguridad_esal', ['medidas' => [$M('Organizaciones')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-flag']),
                $V('barras', 'Frentes de seguridad por unidad de policía', 'seguridad_frentes', ['x' => 'Unidad de policía', 'medidas' => [$M('Frentes')], 'orden' => 'desc', 'top' => 20, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Organizaciones solidarias por municipio', 'seguridad_esal', ['x' => 'Municipio', 'medidas' => [$M('Organizaciones')], 'fijos' => $soloBoy, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
        ['titulo' => 'Población extranjera', 'slug' => 'migracion',
            'descripcion' => 'Población extranjera en Boyacá por categoría migratoria y periodo.',
            'nota_fuente' => 'Fuente: Migración Colombia, cifras entregadas al observatorio. Se corrigieron los separadores de miles y los porcentajes de la tabla del proveedor anterior.',
            'filtros' => [$F('Periodo', 'botones')],
            'visuales' => [
                $V('barras', 'Extranjeros por categoría', 'seguridad_migracion', ['x' => 'Nivel 1', 'medidas' => [$M('Extranjeros')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('tabla', 'Detalle', 'seguridad_migracion', ['columnas' => ['Categoría', 'Nivel 1', 'Nivel 2', 'Periodo', 'Extranjeros', 'Participación (%)'], 'ancho' => 6]),
            ]],
    ]];

// M8 y M9 (desde las hojas de vida) -------------------------------------------------------
$paginaIndicadores = fn (string $cat, string $titulo, string $slug, string $desc, string $nota) => ['titulo' => $titulo, 'slug' => $slug, 'descripcion' => $desc, 'nota_fuente' => $nota,
    'filtros' => [$F('Indicador', 'lista', false, 'primero')],
    'visuales' => [
        $V('barras', 'Resultado del indicador', 'seguridad_indicadores_serie', ['x' => 'Variable', 'medidas' => [$M('Valor')], 'fijos' => [$fijo('Categoría', [$cat])], 'orden' => 'desc', 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l']),
        $V('mapa', 'Por municipio', 'seguridad_indicadores_municipio', ['x' => 'Código DANE', 'medidas' => [$M('Valor', 'promedio')], 'fijos' => [$fijo('Categoría', [$cat])], 'formato' => ['dec' => 1], 'ancho' => 6, 'alto' => 'l',
            'nota' => 'Municipios con menos de 5 respuestas aparecen sin dato.']),
    ]];
$categorias[] = ['nombre' => 'M8 · Participación ciudadana y percepción', 'slug' => 'm8-percepcion', 'icono' => 'fa-comments',
    'descripcion' => 'Encuesta ciudadana del Plan Decenal (2026): percepción de seguridad, victimización, denuncia y confianza institucional.',
    'paginas' => [$paginaIndicadores('M8 · Participación ciudadana y percepción', 'Encuesta ciudadana', 'encuesta',
        'Resultados de los 29 indicadores de la encuesta ciudadana del Plan Decenal. Elija el indicador.',
        'Fuente: encuesta ciudadana del Plan Decenal de Seguridad y Convivencia (2026), hojas de vida 6075-6103. Las respuestas individuales no se publican; los municipios con menos de 5 respuestas se reservan. Sin comparación nacional: es una encuesta departamental.')]];
$categorias[] = ['nombre' => 'M9 · Acciones estratégicas y avance del Plan 2036', 'slug' => 'm9-plan-2036', 'icono' => 'fa-list-check',
    'descripcion' => 'Dimensiones, problemas, factores de cambio, acciones estratégicas e iniciativas priorizadas del Plan Decenal 2026-2036.',
    'paginas' => [
        ['titulo' => 'Plan Decenal 2026-2036', 'slug' => 'plan-decenal',
            'descripcion' => 'Cómo está organizado el Plan y qué acciones e iniciativas prioriza.',
            'nota_fuente' => 'Fuente: Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036 (hojas de vida 6104-6109).',
            'filtros' => [$F('Estrategia', 'lista')],
            'visuales' => [
                $V('kpi', 'Acciones estratégicas', 'seguridad_plan_acciones', ['medidas' => [$M('Acción estratégica', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-list-check']),
                $V('kpi', 'Iniciativas priorizadas', 'seguridad_plan_acciones', ['medidas' => [$M('Iniciativas')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-lightbulb']),
                $V('kpi', 'Estrategias', 'seguridad_plan_acciones', ['medidas' => [$M('Estrategia', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-chess']),
                $V('barras', 'Iniciativas por estrategia', 'seguridad_plan_acciones', ['x' => 'Estrategia', 'medidas' => [$M('Iniciativas')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('tabla', 'Dimensiones, problemas y factores de cambio', 'seguridad_plan_decenal', ['columnas' => ['Componente', 'Elemento', 'Detalle'], 'ancho' => 6, 'alto' => 'l']),
                $V('tabla', 'Acciones e iniciativas priorizadas', 'seguridad_plan_acciones', ['columnas' => ['Estrategia', 'Acción estratégica', 'Iniciativa priorizada', 'Iniciativas'], 'ancho' => 12, 'alto' => 'm']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio de Seguridad y Convivencia Ciudadana',
        'descripcion' => 'Vida e integridad, violencias contra mujeres y familias, delitos, convivencia, justicia, capacidad institucional, percepción ciudadana y Plan Decenal 2026-2036, con Boyacá frente a Colombia siempre que el dato lo permite.',
        'activo' => 0, // sin publicar: solo lo ve el equipo con sesión en el CMS (en /pruebas/ lo activa ajustes_pruebas.sql)
        'en_micrositio' => 0,
    ],
    'datasets' => $datasets,
    'categorias' => $categorias,
];
