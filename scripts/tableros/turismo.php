<?php
/**
 * Tablero del Observatorio de Turismo (nuevo; carpeta SharePoint «5.2.6 Observatorio Turismo»).
 *
 * A diferencia de los demás tableros, casi todo sale de APIs oficiales que se
 * actualizan solas: cada conjunto con 'url' es una consulta SoQL a datos.gov.co
 * que ya llega AGREGADA (nunca se piden columnas con nombres, NIT, teléfonos,
 * correos ni direcciones del Registro Nacional de Turismo) y que el cron vuelve
 * a pedir cada 'frecuencia_h' horas (td_refrescar_vencidos en etl_runner).
 * Solo la encuesta de los puntos de información turística (PIT) y la ocupación
 * hotelera del DANE se cargan desde Excel.
 *
 * Toda cifra de Boyacá va junto a la del país: participación en el total
 * nacional, tasa por 10.000 habitantes o la serie nacional/regional al lado.
 *
 *   php scripts/tableros_semilla.php --obs=turismo --instalar
 * (la ocupación hotelera se prepara antes con  python scripts/turismo_ema_ocupacion.py)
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

const TUR_MENSUAL = 720;     // 30 días
const TUR_TRIMESTRAL = 2160; // 90 días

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
$categoriasRnt = [
    'VIVIENDAS TUR' => 'Viviendas turísticas', 'ESTABLECIMIENTOS DE ALOJAMIENTO' => 'Establecimientos de alojamiento', 'AGENCIAS DE VIAJES' => 'Agencias de viajes',
    'GUIAS DE TURISMO' => 'Guías de turismo', 'ESTABLECIMIENTOS DE GASTRONOM' => 'Gastronomía', 'OPERADORES PROFESIONALES' => 'Congresos, ferias y convenciones',
    'EMPRESAS DE TRANSPORTE' => 'Transporte terrestre turístico', 'ARRENDADORES' => 'Arrendadores de vehículos', 'OFICINAS DE REPRESENTACION' => 'Oficinas de representación turística',
    'PARQUES TEM' => 'Parques temáticos', 'OPERADORES DE PLATAFORMAS' => 'Plataformas digitales de servicios turísticos', 'BARES' => 'Bares',
    'ORGANIZADORES DE BODA' => 'Organizadores de boda destino', 'CONCESIONARIOS' => 'Concesionarios en parques', 'EMPRESAS DE TIEMPO COMPARTIDO' => 'Tiempo compartido y multipropiedad',
    'EMPRESAS CAPTADORAS' => 'Captadoras de ahorro para viajes', 'USUARIOS INDUSTRIALES' => 'Operadores turísticos de zonas francas', 'COMPA' => 'Intercambio vacacional',
    'OTROS TIPOS DE HOSPEDAJE' => 'Otros hospedajes no permanentes',
];
$subcategoriasRnt = [
    'AGENCIA DE VIAJES Y DE TURISMO' => 'Agencia de viajes y de turismo', 'AGENCIA DE VIAJES OPERADORAS' => 'Agencia de viajes operadora',
    'AGENCIA DE VIAJES MAYORISTAS' => 'Agencia de viajes mayorista', 'PLATAFORMA ELECTR' => 'Plataforma electrónica o digital',
    'OFICINA DE REPRESENTACION' => 'Oficina de representación turística', 'TRANSPORTE TERRESTRE AUTOMOTOR ESPECIAL' => 'Transporte terrestre especial',
    'ARRENDADOR DE VEHICULOS' => 'Arrendador de vehículos', 'GASTROBAR' => 'Gastrobar', 'BAR SOCIAL' => 'Bar social', 'BAR CON M' => 'Bar con música en vivo',
    'BAR Y RESTAURANTE' => 'Bar y restaurante', 'BAR' => 'Bar', 'COMPA' => 'Intercambio vacacional', 'CONCESIONARIO' => 'Concesionario en parque',
    'EMPRESA CAPTADORA' => 'Captadora de ahorro para viajes', 'PROMOTORA Y COMERCIALIZADORA' => 'Promotora y comercializadora', 'COMERCIALIZADORA' => 'Comercializadora',
    'PROMOTORA' => 'Promotora', 'OPERADOR DE CHIVAS' => 'Operador de chivas', 'OPERADOR DE YIPAOS' => 'Operador de yipaos', 'HOTEL' => 'Hotel', 'HOSTAL' => 'Hostal',
    'APARTAHOTEL' => 'Apartahotel', 'GLAMPING' => 'Glamping', 'CENTRO VACACIONAL' => 'Centro vacacional', 'CAMPAMENTO' => 'Campamento', 'ALBERGUE' => 'Albergue',
    'REFUGIO' => 'Refugio', 'FINCA TURISTICA' => 'Finca turística (alojamiento rural)', 'RESTAURANTE DE AUTOSERVICIO' => 'Restaurante de autoservicio',
    'RESTAURANTE DE COMIDA' => 'Restaurante de comida rápida', 'RESTAURANTE' => 'Restaurante', 'CAFE' => 'Café o cafetería', 'PANADER' => 'Panadería y repostería',
    'CEVICHER' => 'Cevichería y pescadería', 'HELADER' => 'Heladería', 'PIQUETEADERO' => 'Piqueteadero', 'COMIDA CALLEJERA' => 'Comida callejera autorizada',
    'FRUTER' => 'Frutería', 'GUIA DE TURISMO' => 'Guía de turismo', 'OPERADOR PROFESIONAL' => 'Congresos, ferias y convenciones',
    'ORGANIZADORES DE BODA' => 'Organizadores de boda destino', 'OTROS TIPOS DE HOSPEDAJE' => 'Otros hospedajes no permanentes', 'PARQUE TEM' => 'Parque temático',
    'PARQUE DE ECOTURISMO' => 'Parque de ecoturismo', 'PARQUE DE AGROTURISMO' => 'Parque de agroturismo', 'USUARIO OPERADOR' => 'Usuario operador',
    'USUARIO INDUSTRIAL' => 'Usuario industrial', 'USUARIO DESARROLLADOR' => 'Usuario desarrollador', 'APARTAMENTO TUR' => 'Apartamento turístico',
    'OTRO TIPO DE VIVIENDA' => 'Otra vivienda turística', 'CASA TUR' => 'Casa turística',
];
// Las reglas se aplican en orden: las más largas primero (BAR Y RESTAURANTE antes que BAR).
uksort($subcategoriasRnt, fn ($a, $b) => strlen($b) <=> strlen($a) ?: strcmp($a, $b));
$ALOJAMIENTO = ['Establecimientos de alojamiento', 'Viviendas turísticas', 'Otros hospedajes no permanentes'];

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
$mesesCortos = ['Ene' => 'Enero', 'Feb' => 'Febrero', 'Mar' => 'Marzo', 'Abr' => 'Abril', 'May' => 'Mayo', 'Jun' => 'Junio', 'Jul' => 'Julio',
    'Ago' => 'Agosto', 'Sep' => 'Septiembre', 'Oct' => 'Octubre', 'Nov' => 'Noviembre', 'Dic' => 'Diciembre'];
$mesNum = 'max(case(' . implode(',', array_map(fn ($k, $i) => "mes='$k',$i", array_keys($mesesCortos), range(1, 12))) . '))';

// Peajes de la ANI ubicados en Boyacá (los demás peajes del departamento son del INVÍAS y no están en la API).
// Tuta y Albarracín: concesión BTS (Briceño–Tunja–Sogamoso); San Luis de Gaceno: Transversal del Sisga
// (desde nov-2023); Saboyá: operó hasta jun-2017.
$condPeajeBoy = "(peaje='TUTA' OR peaje like 'ALBARRAC%' OR peaje='SAN LUIS DE GACENO' OR peaje like 'SABOY%')";
// Aeropuertos de Boyacá con vuelos comerciales en la API de la Aerocivil (2020 en adelante: Paipa; Puerto Boyacá tuvo un vuelo en 2021).
$aeropBoy = "('PAIPA','PUERTO BOYACA','SOGAMOSO')";
$condAeroBoy = "(ciudad_origen IN $aeropBoy OR ciudad_destino IN $aeropBoy)";
// Terminales de transporte (Supertransporte, eh75-8ah6): Boyacá tiene cuatro que reportan (Tunja, Duitama, Sogamoso y
// Chiquinquirá), pero la API no responde a tiempo a las consultas agregadas (más de 5 minutos; el motor corta a los 120 s).
// Queda fuera del tablero y documentada en docs/indicadores/turismo/README.md.

// ---------------------------------------------------------------- fuentes
$fRnt = 'MinCIT · Registro Nacional de Turismo (RNT), datos.gov.co thwd-ivmp. Solo prestadores con RNT activo; se publican conteos agregados, sin nombres, NIT ni datos de contacto.';
$fPob = 'Población: DANE, proyecciones 2026 (CNPV 2018), vía MinTIC tvzi-ba2g.';
$fExt = 'MinCIT con datos de Migración Colombia · Extranjeros no residentes, datos.gov.co 7wm8-w5ad';
$fPeajes = 'Agencia Nacional de Infraestructura (ANI) · Tráfico vehicular en peajes concesionados, datos.gov.co 8yi9-t44c';
$fAero = 'Aerocivil · Transporte aéreo comercial, tráfico origen-destino, datos.gov.co gb6w-ynu4';
$fPit = 'Secretaría de Turismo de Boyacá · encuesta a visitantes en los puntos de información turística (PIT)';
$fEma = 'DANE · Encuesta Mensual de Alojamiento (EMA), anexo mensual, cuadro 4.2';

$excelEco = 'database/seeds/BASE DX OBS ECONÓMICO.xlsx';
$excelEma = 'database/seeds/turismo/EMA_ocupacion_regional.xlsx';

// ---------------------------------------------------------------- conjuntos de datos
$colDepto = fn (string $o = 'departamento') => $c('Departamento', 'texto', $o, ['valores' => $deptos]);
$datasets = [
    // ---- Oferta turística: Registro Nacional de Turismo (mensual)
    ['slug' => 'tur_rnt_departamentos', 'nombre' => 'Prestadores de servicios turísticos activos por departamento y categoría', 'fuente' => $fRnt,
        'url' => $soql('thwd-ivmp', "SELECT departamento, categoria, sub_categoria, case(cod_dpto=15,'Boyacá',true,'Resto del país') AS ambito,
            count(*) AS prestadores, sum(habitaciones) AS hab, sum(camas) AS cam, sum(num_emp1) AS emp,
            sum(case(cod_dpto=15,1,true,0)) AS prestadores_boyaca, sum(case(cod_dpto=15,habitaciones,true,0)) AS habitaciones_boyaca,
            sum(case(cod_dpto=15,camas,true,0)) AS camas_boyaca, sum(case(cod_dpto=15,num_emp1,true,0)) AS empleados_boyaca,
            max(periodo) AS mes_corte, max(ano) AS anio_corte
            WHERE estado_rnt='ACTIVO' AND cod_dpto != 0
            GROUP BY departamento, categoria, sub_categoria, ambito ORDER BY prestadores_boyaca DESC LIMIT 20000"),
        'frecuencia_h' => TUR_MENSUAL,
        'columnas' => [$colDepto(), $c('Ámbito', 'texto', 'ambito'),
            $c('Categoría', 'texto', 'categoria', ['valores' => $categoriasRnt]), $c('Subcategoría', 'texto', 'sub_categoria', ['valores' => $subcategoriasRnt]),
            $c('Prestadores', 'numero', 'prestadores'), $c('Habitaciones', 'numero', 'hab'), $c('Camas', 'numero', 'cam'), $c('Empleados', 'numero', 'emp'),
            $c('Prestadores de Boyacá', 'numero', 'prestadores_boyaca'), $c('Habitaciones de Boyacá', 'numero', 'habitaciones_boyaca'),
            $c('Camas de Boyacá', 'numero', 'camas_boyaca'), $c('Empleados de Boyacá', 'numero', 'empleados_boyaca'),
            $c('Mes de corte', 'texto', 'mes_corte'), $c('Año de corte', 'texto', 'anio_corte'),
            ['n' => 'Corte del registro', 't' => 'texto', 'formula' => 'concatenar', 'de' => ['Mes de corte', 'Año de corte']]]],
    ['slug' => 'tur_rnt_densidad', 'nombre' => 'Prestadores turísticos por 10.000 habitantes, por departamento', 'fuente' => $fRnt . ' ' . $fPob,
        'url' => $soql('thwd-ivmp', "SELECT departamento, case(cod_dpto=15,'Boyacá',true,'Resto del país') AS ambito,
            count(*) AS prestadores, sum(habitaciones) AS habitaciones, sum(camas) AS camas, sum(num_emp1) AS empleados,
            sum(case(categoria IN ('ESTABLECIMIENTOS DE ALOJAMIENTO TURÍSTICO','VIVIENDAS TURÍSTICAS','OTROS TIPOS DE HOSPEDAJE TURÍSTICOS NO PERMANENTES'),1,true,0)) AS alojamientos,
            max(" . $casoPor('cod_dpto', $pobDepto) . ") AS poblacion
            WHERE estado_rnt='ACTIVO' AND cod_dpto != 0
            GROUP BY departamento, ambito ORDER BY departamento LIMIT 100"),
        'frecuencia_h' => TUR_MENSUAL,
        'columnas' => [$colDepto(), $c('Ámbito', 'texto', 'ambito'), $c('Prestadores', 'numero', 'prestadores'), $c('Habitaciones', 'numero', 'habitaciones'),
            $c('Camas', 'numero', 'camas'), $c('Empleados', 'numero', 'empleados'), $c('Establecimientos de alojamiento', 'numero', 'alojamientos'),
            $c("Población $POB_ANIO", 'numero', 'poblacion')]],
    ['slug' => 'tur_rnt_municipios', 'nombre' => 'Prestadores turísticos activos en los municipios de Boyacá', 'fuente' => $fRnt,
        'url' => $soql('thwd-ivmp', "SELECT cod_mun, categoria, sub_categoria, count(*) AS prestadores, sum(habitaciones) AS habitaciones,
            sum(camas) AS camas, sum(num_emp1) AS empleados
            WHERE estado_rnt='ACTIVO' AND cod_dpto=15 GROUP BY cod_mun, categoria, sub_categoria ORDER BY cod_mun LIMIT 20000"),
        'frecuencia_h' => TUR_MENSUAL,
        'columnas' => [$c('Código DANE', 'texto', 'cod_mun'), $c('Municipio', 'texto', 'cod_mun', ['valores' => $munPorCodigo]),
            $c('Provincia', 'texto', 'cod_mun', ['valores' => $provPorCodigo]),
            $c('Categoría', 'texto', 'categoria', ['valores' => $categoriasRnt]), $c('Subcategoría', 'texto', 'sub_categoria', ['valores' => $subcategoriasRnt]),
            $c('Prestadores', 'numero', 'prestadores'), $c('Habitaciones', 'numero', 'habitaciones'), $c('Camas', 'numero', 'camas'), $c('Empleados', 'numero', 'empleados')]],
    ['slug' => 'tur_rnt_municipios_densidad', 'nombre' => 'Prestadores turísticos por 10.000 habitantes en los municipios de Boyacá', 'fuente' => $fRnt . ' ' . $fPob,
        'url' => $soql('thwd-ivmp', "SELECT cod_mun, count(*) AS prestadores, sum(habitaciones) AS habitaciones, sum(camas) AS camas,
            max(" . $casoPor('cod_mun', $pobMun, true) . ") AS poblacion
            WHERE estado_rnt='ACTIVO' AND cod_dpto=15 GROUP BY cod_mun ORDER BY cod_mun LIMIT 500"),
        'frecuencia_h' => TUR_MENSUAL,
        'columnas' => [$c('Código DANE', 'texto', 'cod_mun'), $c('Municipio', 'texto', 'cod_mun', ['valores' => $munPorCodigo]),
            $c('Provincia', 'texto', 'cod_mun', ['valores' => $provPorCodigo]),
            $c('Prestadores', 'numero', 'prestadores'), $c('Habitaciones', 'numero', 'habitaciones'), $c('Camas', 'numero', 'camas'),
            $c("Población $POB_ANIO", 'numero', 'poblacion')]],

    // ---- Visitantes extranjeros: Migración Colombia (mensual, se publica por trimestres)
    ['slug' => 'tur_extranjeros_departamentos', 'nombre' => 'Extranjeros no residentes que llegan a cada departamento, por mes', 'fuente' => $fExt,
        'url' => $soql('7wm8-w5ad', "SELECT a_o, mes, $mesNum AS mes_num, departamento,
            case(starts_with(departamento,'Boyac'),'Boyacá',true,'Resto del país') AS ambito,
            sum(cant_extranjeros_no_residentes) AS extranjeros,
            sum(case(starts_with(departamento,'Boyac'),cant_extranjeros_no_residentes,true,0)) AS extranjeros_boyaca
            GROUP BY a_o, mes, departamento, ambito ORDER BY a_o, mes_num LIMIT 50000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'a_o'), $c('Mes', 'texto', 'mes', ['valores' => $mesesCortos]), $c('Mes (número)', 'numero', 'mes_num'), $periodo,
            $colDepto(), $c('Ámbito', 'texto', 'ambito'),
            $c('Extranjeros', 'numero', 'extranjeros'), $c('Extranjeros en Boyacá', 'numero', 'extranjeros_boyaca')]],
    ['slug' => 'tur_extranjeros_paises', 'nombre' => 'Extranjeros no residentes por país de residencia: Colombia y Boyacá', 'fuente' => $fExt,
        'url' => $soql('7wm8-w5ad', "SELECT a_o, paisoeeresidencia, sum(cant_extranjeros_no_residentes) AS extranjeros,
            sum(case(starts_with(departamento,'Boyac'),cant_extranjeros_no_residentes,true,0)) AS extranjeros_boyaca
            GROUP BY a_o, paisoeeresidencia ORDER BY a_o LIMIT 50000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'a_o'), $c('País de residencia', 'texto', 'paisoeeresidencia'),
            $c('Extranjeros', 'numero', 'extranjeros'), $c('Extranjeros en Boyacá', 'numero', 'extranjeros_boyaca')]],
    ['slug' => 'tur_extranjeros_boyaca', 'nombre' => 'Extranjeros no residentes en Boyacá por ciudad de destino y país', 'fuente' => $fExt,
        'url' => $soql('7wm8-w5ad', "SELECT a_o, mes, $mesNum AS mes_num, ciudad, paisoeeresidencia, sum(cant_extranjeros_no_residentes) AS extranjeros
            WHERE starts_with(departamento,'Boyac') GROUP BY a_o, mes, ciudad, paisoeeresidencia ORDER BY a_o, mes_num LIMIT 100000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'a_o'), $c('Mes', 'texto', 'mes', ['valores' => $mesesCortos]), $c('Mes (número)', 'numero', 'mes_num'), $periodo,
            $c('Ciudad de destino', 'texto', 'ciudad'), $c('País de residencia', 'texto', 'paisoeeresidencia'), $c('Extranjeros', 'numero', 'extranjeros')]],

    // ---- Conectividad: peajes ANI (semestral), vuelos Aerocivil (trimestral)
    ['slug' => 'tur_peajes_ani', 'nombre' => 'Tráfico vehicular en los peajes de la ANI, por peaje y mes', 'fuente' => $fPeajes,
        'url' => $soql('8yi9-t44c', "SELECT peaje, date_extract_y(desde) AS anio, date_extract_m(desde) AS mes_num,
            case($condPeajeBoy,'Boyacá',true,'Resto del país') AS ambito,
            sum(cantidadtrafico) AS vehiculos, sum(case($condPeajeBoy,cantidadtrafico,true,0)) AS vehiculos_boyaca
            GROUP BY peaje, anio, mes_num, ambito ORDER BY anio, mes_num LIMIT 100000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Peaje', 'texto', 'peaje'), $c('Año', 'anio', 'anio'), $c('Mes (número)', 'numero', 'mes_num'), $periodo,
            $c('Ámbito', 'texto', 'ambito'), $c('Vehículos', 'numero', 'vehiculos'), $c('Vehículos en Boyacá', 'numero', 'vehiculos_boyaca')]],
    ['slug' => 'tur_peajes_boyaca', 'nombre' => 'Tráfico en los peajes de la ANI en Boyacá, por categoría de vehículo', 'fuente' => $fPeajes,
        'url' => $soql('8yi9-t44c', "SELECT peaje, date_extract_y(desde) AS anio, date_extract_m(desde) AS mes_num, categoriatarifa,
            sum(cantidadtrafico) AS vehiculos, sum(cantidadexentos787) AS exentos
            WHERE $condPeajeBoy GROUP BY peaje, anio, mes_num, categoriatarifa ORDER BY anio, mes_num LIMIT 100000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Peaje', 'texto', 'peaje', ['valores' => ['ALBARRAC' => 'Albarracín', 'TUTA' => 'Tuta', 'SAN LUIS DE GACENO' => 'San Luis de Gaceno', 'SABOY' => 'Saboyá']]),
            $c('Año', 'anio', 'anio'), $c('Mes (número)', 'numero', 'mes_num'), $periodo,
            $c('Categoría de vehículo', 'texto', 'categoriatarifa'), $c('Vehículos', 'numero', 'vehiculos'), $c('Exentos (Ley 787)', 'numero', 'exentos')]],
    ['slug' => 'tur_vuelos', 'nombre' => 'Pasajeros en vuelos nacionales: total del país y aeropuertos de Boyacá', 'fuente' => $fAero,
        'url' => $soql('gb6w-ynu4', "SELECT a_o, n_mero_de_mes AS mes_num, sum(pasajeros) AS pas,
            sum(case($condAeroBoy,pasajeros,true,0)) AS pasajeros_boyaca
            WHERE tr_fico_n_i='N' GROUP BY a_o, mes_num ORDER BY a_o, mes_num LIMIT 5000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'a_o'), $c('Mes (número)', 'numero', 'mes_num'), $periodo,
            $c('Pasajeros nacionales', 'numero', 'pas'), $c('Pasajeros en Boyacá', 'numero', 'pasajeros_boyaca')]],
    ['slug' => 'tur_vuelos_boyaca', 'nombre' => 'Rutas aéreas de Boyacá (Paipa): pasajeros por ciudad conectada y aerolínea', 'fuente' => $fAero,
        'url' => $soql('gb6w-ynu4', "SELECT a_o, n_mero_de_mes AS mes_num,
            case(ciudad_destino IN $aeropBoy,'Llegadas a Boyacá',true,'Salidas desde Boyacá') AS sentido,
            case(ciudad_destino IN $aeropBoy,ciudad_origen,true,ciudad_destino) AS ciudad, nombre, sum(pasajeros) AS pasajeros
            WHERE $condAeroBoy GROUP BY a_o, mes_num, sentido, ciudad, nombre ORDER BY a_o, mes_num LIMIT 5000"),
        'frecuencia_h' => TUR_TRIMESTRAL,
        'columnas' => [$c('Año', 'anio', 'a_o'), $c('Mes (número)', 'numero', 'mes_num'), $periodo, $c('Sentido', 'texto', 'sentido'),
            $c('Ciudad conectada', 'texto', 'ciudad'), $c('Aerolínea', 'texto', 'nombre'), $c('Pasajeros', 'numero', 'pasajeros')]],

    // ---- Perfil del visitante: encuesta PIT (misma hoja que el tablero Económico, conjunto propio)
    ['slug' => 'tur_pit_encuesta', 'nombre' => 'Encuesta a visitantes en los puntos de información turística (PIT)', 'fuente' => $fPit,
        'excel' => $excelEco, 'hoja' => 'TURISMO',
        'columnas' => [
            $c('Punto de información', 'texto', 'PUNTO DE INFORMACIoN'), $c('Mes (número)', 'numero', 'MES'), $c('Mes', 'texto', 'nombre mes'),
            $c('Año', 'anio', 'AÑO'), $c('País de procedencia', 'texto', 'PAIS DE PROCEDENCIA'),
            $c('Residencia', 'texto', 'PAIS DE PROCEDENCIA', ['valores' => ['Colombia' => 'Residentes en Colombia'] + array_fill_keys(range('a', 'z'), 'Residentes en el exterior')]),
            $c('Ciudad de procedencia', 'texto', 'CIUDAD DE PROCEDENCIA'), $c('Destino principal', 'texto', 'CIUDAD DE DESTINO 1'),
            $c('Código DANE destino', 'texto', 'Cod mun des 1'), $c('Sexo', 'texto', 'SEXO'), $c('Motivo del viaje', 'texto', 'Agrupar motivo viaje'),
            $c('Días de permanencia', 'numero', 'TIEMPO DE PERMANENCIA EN DIAS'), $c('Alojamiento', 'texto', 'agrup tipo alojamiento'),
            $c('Transporte', 'texto', 'Agru tipo transporte'), $c('Presupuesto', 'texto', 'PRESUPUESTO'), $c('Orden presupuesto', 'numero', 'AGRUP PRESUPUESTO'),
            $c('Satisfacción', 'texto', 'satisfacción'), $c('Calificación de satisfacción', 'numero', 'RESULTADO SATISFACCIÓN'), $c('Viajeros', 'numero', 'CANTIDAD DE VIAJEROS'),
        ]],

    // ---- Ocupación hotelera: DANE EMA (sin API; anexo mensual preparado con scripts/turismo_ema_ocupacion.py)
    ['slug' => 'tur_ema_ocupacion', 'nombre' => 'Ocupación hotelera mensual por región (EMA)', 'fuente' => $fEma,
        'excel' => $excelEma, 'hoja' => 'Ocupacion EMA',
        'columnas' => [$c('Año', 'anio'), $c('Mes'), $c('Mes (número)', 'numero'), $periodo,
            $c('Región', 'texto', 'Región', ['valores' => ['Central' => 'Central (incluye Boyacá)', 'Total nacional' => 'Total nacional']]),
            $c('Ocupación', 'numero', 'Ocupación (%)'), $c('Anexo')]],
];

// ---------------------------------------------------------------- ayudas para páginas
$BOY = 'Boyacá';
$REG_CENTRAL = 'Central (incluye Boyacá)';
$soloBoy = [$fijo('Ámbito', [$BOY])];
/** Par de KPI con la misma medida: Boyacá y Colombia (total de todas las filas). */
$parKpi = function (string $ds, array $medida, array $fmt, string $que, array $extra = []) use ($V, $soloBoy) {
    $base = array_merge(['medidas' => [$medida], 'formato' => $fmt, 'ancho' => 3], $extra);

    return [
        $V('kpi', "$que · Boyacá", $ds, array_merge($base, ['fijos' => array_merge($soloBoy, $extra['fijos'] ?? []), 'ignorar' => array_merge(['Ámbito', 'Departamento'], $extra['ignorar'] ?? []), 'icono' => 'fa-location-dot'])),
        $V('kpi', "$que · Colombia", $ds, array_merge($base, ['ignorar' => array_merge(['Ámbito', 'Departamento'], $extra['ignorar'] ?? []), 'icono' => 'fa-flag'])),
    ];
};
$por10k = fn (string $col, string $nombre) => ['col' => $col, 'agg' => 'razon', 'nombre' => $nombre, 'div' => 'Población 2026', 'factor' => 10000];
$partic = fn (string $colBoy, string $col, string $nombre) => ['col' => $colBoy, 'agg' => 'razon', 'nombre' => $nombre, 'div' => $col, 'factor' => 100];

$categorias = [];

// 1. Oferta turística ---------------------------------------------------------------
$notaRnt = 'Fuente: MinCIT · Registro Nacional de Turismo (API thwd-ivmp, se actualiza cada mes; el tablero la vuelve a consultar cada 30 días). '
    . 'Prestadores con RNT activo en el corte publicado. Comparación: participación de Boyacá en el total nacional y prestadores por 10.000 habitantes '
    . '(población DANE 2026). Solo conteos agregados: el tablero no guarda nombres, NIT, direcciones, teléfonos ni correos del registro.';
$categorias[] = ['nombre' => 'Oferta turística', 'slug' => 'oferta', 'icono' => 'fa-hotel',
    'descripcion' => 'Prestadores de servicios turísticos inscritos en el Registro Nacional de Turismo: Boyacá frente al país y por municipio.',
    'paginas' => [
        ['titulo' => 'Boyacá en el país', 'slug' => 'boyaca-en-el-pais',
            'descripcion' => 'Cuántos prestadores turísticos activos tiene Boyacá, qué parte del país representan y cuántos hay por cada 10.000 habitantes frente al promedio nacional.',
            'nota_fuente' => $notaRnt,
            'filtros' => [$F('Categoría', 'lista')],
            'visuales' => array_merge(
                $parKpi('tur_rnt_densidad', $por10k('Prestadores', 'Prestadores por 10.000 hab.'), $tasa, 'Prestadores por 10.000 hab.', ['subtitulo' => 'Todos los prestadores activos']),
                [
                    $V('kpi', 'Prestadores activos en Boyacá', 'tur_rnt_departamentos', ['medidas' => [$M('Prestadores de Boyacá')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-store', 'subtitulo' => 'Según la categoría elegida']),
                    $V('kpi', 'Participación de Boyacá en el país', 'tur_rnt_departamentos', ['medidas' => [$partic('Prestadores de Boyacá', 'Prestadores', 'Participación')], 'formato' => $pct, 'ancho' => 3, 'icono' => 'fa-chart-pie', 'subtitulo' => 'Prestadores de Boyacá / total nacional']),
                    $V('barras', 'Prestadores por 10.000 habitantes, por departamento', 'tur_rnt_densidad', ['x' => 'Departamento', 'medidas' => [$por10k('Prestadores', 'Prestadores por 10.000 hab.')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $tasa, 'ancho' => 6, 'alto' => 'xl',
                        'nota' => 'Boyacá resaltado. La barra indica su puesto entre los 33 departamentos (incluye Bogotá).']),
                    $V('barras', 'Prestadores activos por departamento', 'tur_rnt_departamentos', ['x' => 'Departamento', 'medidas' => [$M('Prestadores')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $ent, 'ancho' => 6, 'alto' => 'xl',
                        'nota' => 'Según la categoría elegida.']),
                    $V('barras', 'Participación de Boyacá en el total nacional, por categoría', 'tur_rnt_departamentos', ['x' => 'Categoría', 'medidas' => [$partic('Prestadores de Boyacá', 'Prestadores', 'Participación de Boyacá')], 'orden' => 'desc', 'formato' => $pct, 'ancho' => 6, 'alto' => 'l', 'ignorar' => ['Categoría'],
                        'nota' => 'Referencia: Boyacá tiene el 2,5 % de la población del país.']),
                    $V('barras', 'Prestadores de Boyacá por categoría', 'tur_rnt_departamentos', ['x' => 'Categoría', 'medidas' => [$M('Prestadores de Boyacá', 'suma', 'Prestadores')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l', 'ignorar' => ['Categoría']]),
                ])],
        ['titulo' => 'Alojamiento y empleo', 'slug' => 'alojamiento',
            'descripcion' => 'Habitaciones, camas y empleos declarados por los prestadores de alojamiento (hoteles, hostales, viviendas turísticas, glamping…): Boyacá frente al país.',
            'nota_fuente' => $notaRnt . ' Habitaciones, camas y empleados son los que declara cada prestador al inscribirse o renovar.',
            'filtros' => [$F('Subcategoría', 'lista')],
            'visuales' => array_merge(
                $parKpi('tur_rnt_densidad', $por10k('Habitaciones', 'Habitaciones por 10.000 hab.'), $tasa, 'Habitaciones por 10.000 hab.'),
                $parKpi('tur_rnt_densidad', $por10k('Camas', 'Camas por 10.000 hab.'), $tasa, 'Camas por 10.000 hab.'),
                [
                    $V('kpi', 'Habitaciones en Boyacá', 'tur_rnt_departamentos', ['medidas' => [$M('Habitaciones de Boyacá')], 'fijos' => [$fijo('Categoría', $ALOJAMIENTO)], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-bed']),
                    $V('kpi', 'Participación en las habitaciones del país', 'tur_rnt_departamentos', ['medidas' => [$partic('Habitaciones de Boyacá', 'Habitaciones', 'Participación')], 'fijos' => [$fijo('Categoría', $ALOJAMIENTO)], 'formato' => $pct, 'ancho' => 4, 'icono' => 'fa-chart-pie']),
                    $V('kpi', 'Participación en el empleo turístico del país', 'tur_rnt_departamentos', ['medidas' => [$partic('Empleados de Boyacá', 'Empleados', 'Participación')], 'formato' => $pct, 'ancho' => 4, 'icono' => 'fa-people-group', 'ignorar' => ['Subcategoría'], 'subtitulo' => 'Empleados declarados por todos los prestadores']),
                    $V('barras', 'Habitaciones por 10.000 habitantes, por departamento', 'tur_rnt_densidad', ['x' => 'Departamento', 'medidas' => [$por10k('Habitaciones', 'Habitaciones por 10.000 hab.')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $tasa, 'ancho' => 6, 'alto' => 'xl']),
                    $V('barras', 'Habitaciones de Boyacá por tipo de alojamiento', 'tur_rnt_departamentos', ['x' => 'Subcategoría', 'medidas' => [$M('Habitaciones de Boyacá', 'suma', 'Habitaciones')], 'fijos' => [$fijo('Categoría', $ALOJAMIENTO)], 'orden' => 'desc', 'top' => 12, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                    $V('barras', 'Participación de Boyacá en las habitaciones del país, por tipo', 'tur_rnt_departamentos', ['x' => 'Subcategoría', 'medidas' => [$partic('Habitaciones de Boyacá', 'Habitaciones', 'Participación de Boyacá')], 'fijos' => [$fijo('Categoría', $ALOJAMIENTO)], 'orden' => 'desc', 'top' => 12, 'formato' => $pct, 'ancho' => 6, 'alto' => 'm',
                        'nota' => 'Tipos de alojamiento con habitaciones declaradas.']),
                ])],
        ['titulo' => 'Oferta por municipio', 'slug' => 'municipios',
            'descripcion' => 'Dónde se concentra la oferta turística de Boyacá: prestadores por municipio y por cada 10.000 habitantes. Haga clic en un municipio o en una categoría para filtrar.',
            'nota_fuente' => $notaRnt . ' Tasa municipal con la población DANE 2026 de cada municipio; la referencia nacional es la tasa de Colombia.',
            'filtros' => [$F('Categoría', 'lista'), $F('Provincia', 'lista'), $F('Municipio', 'lista')],
            'visuales' => [
                $V('kpi', 'Prestadores activos', 'tur_rnt_municipios', ['medidas' => [$M('Prestadores')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-store']),
                $V('kpi', 'Municipios con prestadores', 'tur_rnt_municipios', ['medidas' => [$M('Municipio', 'distintos')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-map-location-dot', 'subtitulo' => 'De 123']),
                $V('kpi', 'Prestadores por 10.000 hab. · Boyacá', 'tur_rnt_densidad', ['medidas' => [$por10k('Prestadores', 'Prestadores por 10.000 hab.')], 'fijos' => $soloBoy, 'formato' => $tasa, 'ancho' => 3, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Prestadores por 10.000 hab. · Colombia', 'tur_rnt_densidad', ['medidas' => [$por10k('Prestadores', 'Prestadores por 10.000 hab.')], 'formato' => $tasa, 'ancho' => 3, 'icono' => 'fa-flag', 'subtitulo' => 'Referencia nacional']),
                $V('mapa', 'Prestadores activos por municipio', 'tur_rnt_municipios', ['x' => 'Código DANE', 'medidas' => [$M('Prestadores')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('mapa', 'Prestadores por 10.000 habitantes', 'tur_rnt_municipios_densidad', ['x' => 'Código DANE', 'medidas' => [$por10k('Prestadores', 'Prestadores por 10.000 hab.')], 'formato' => $tasa, 'ancho' => 6, 'alto' => 'l',
                    'nota' => 'Todas las categorías. Compárelo con la tasa nacional de la tarjeta de arriba.']),
                $V('barras', 'Municipios con más prestadores', 'tur_rnt_municipios', ['x' => 'Municipio', 'medidas' => [$M('Prestadores')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('barras', 'Municipios con más prestadores por 10.000 hab.', 'tur_rnt_municipios_densidad', ['x' => 'Municipio', 'medidas' => [$por10k('Prestadores', 'Prestadores por 10.000 hab.')], 'orden' => 'desc', 'top' => 15, 'formato' => $tasa, 'ancho' => 4, 'alto' => 'l']),
                $V('treemap', 'Prestadores por categoría', 'tur_rnt_municipios', ['x' => 'Categoría', 'medidas' => [$M('Prestadores')], 'formato' => $ent, 'ancho' => 4, 'alto' => 'l']),
                $V('tabla', 'Prestadores, habitaciones y camas por municipio y subcategoría', 'tur_rnt_municipios', ['columnas' => ['Provincia', 'Municipio', 'Categoría', 'Subcategoría', 'Prestadores', 'Habitaciones', 'Camas', 'Empleados'], 'ancho' => 12, 'alto' => 'm']),
            ]],
    ]];

// 2. Visitantes extranjeros ------------------------------------------------------------
$notaExt = 'Fuente: MinCIT con datos de Migración Colombia · Extranjeros no residentes (API 7wm8-w5ad; se publica por trimestres, el tablero la consulta cada 90 días). '
    . 'Cuenta a los extranjeros no residentes según el departamento y la ciudad de hospedaje que declaran al entrar al país. Comparación: participación de Boyacá en el total nacional. '
    . 'El año en curso está incompleto: compare meses o años cerrados.';
$categorias[] = ['nombre' => 'Visitantes extranjeros', 'slug' => 'extranjeros', 'icono' => 'fa-earth-americas',
    'descripcion' => 'Extranjeros no residentes que llegan a Boyacá, frente al total del país: tendencia, participación, ciudades y países de origen.',
    'paginas' => [
        ['titulo' => 'Boyacá frente al país', 'slug' => 'boyaca-pais',
            'descripcion' => 'Llegadas de extranjeros no residentes a Boyacá y al país, y la parte que corresponde a Boyacá. Elija años o meses para comparar.',
            'nota_fuente' => $notaExt,
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Mes', 'lista')],
            'visuales' => [
                $V('kpi', 'Extranjeros en Boyacá · último mes', 'tur_extranjeros_departamentos', ['medidas' => [$M('Extranjeros en Boyacá')], 'comparar' => 'Periodo', 'mejor' => 'mayor', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Extranjeros en Colombia · último mes', 'tur_extranjeros_departamentos', ['medidas' => [$M('Extranjeros')], 'comparar' => 'Periodo', 'mejor' => 'mayor', 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-flag']),
                $V('kpi', 'Participación de Boyacá · último mes', 'tur_extranjeros_departamentos', ['medidas' => [$partic('Extranjeros en Boyacá', 'Extranjeros', 'Participación')], 'comparar' => 'Periodo', 'mejor' => 'mayor', 'formato' => $pct2, 'ancho' => 3, 'icono' => 'fa-chart-pie']),
                $V('kpi', 'Participación de Boyacá · periodo elegido', 'tur_extranjeros_departamentos', ['medidas' => [$partic('Extranjeros en Boyacá', 'Extranjeros', 'Participación')], 'formato' => $pct2, 'ancho' => 3, 'icono' => 'fa-scale-balanced', 'subtitulo' => 'Suma de los meses elegidos']),
                $V('columnas', 'Extranjeros que llegan a Boyacá por año', 'tur_extranjeros_departamentos', ['x' => 'Año', 'medidas' => [$M('Extranjeros en Boyacá', 'suma', 'Boyacá')], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Participación de Boyacá en las llegadas del país (%)', 'tur_extranjeros_departamentos', ['x' => 'Año', 'medidas' => [$partic('Extranjeros en Boyacá', 'Extranjeros', 'Boyacá / Colombia')], 'formato' => $pct2, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Llegadas mensuales a Boyacá', 'tur_extranjeros_departamentos', ['x' => 'Periodo', 'medidas' => [$M('Extranjeros en Boyacá', 'suma', 'Boyacá')], 'formato' => $ent, 'ancho' => 6,
                    'nota' => 'Estacionalidad de Boyacá: picos en enero, junio-julio y diciembre.']),
                $V('lineas', 'Llegadas mensuales al país', 'tur_extranjeros_departamentos', ['x' => 'Periodo', 'medidas' => [$M('Extranjeros', 'suma', 'Colombia')], 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Departamentos que más extranjeros reciben', 'tur_extranjeros_departamentos', ['x' => 'Departamento', 'medidas' => [$M('Extranjeros')], 'orden' => 'desc', 'resaltar' => $BOY, 'formato' => $ent, 'ancho' => 12, 'alto' => 'xl',
                    'nota' => 'Boyacá resaltado; su barra muestra el puesto entre los departamentos en el periodo elegido.']),
            ]],
        ['titulo' => 'Ciudades y países de origen', 'slug' => 'ciudades-paises',
            'descripcion' => 'A qué ciudades de Boyacá llegan los extranjeros y de qué países vienen, comparado con la mezcla de países del total nacional.',
            'nota_fuente' => $notaExt . ' Ciudad: la de hospedaje declarada en Migración.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('País de residencia', 'lista')],
            'visuales' => [
                $V('kpi', 'Extranjeros en Boyacá', 'tur_extranjeros_boyaca', ['medidas' => [$M('Extranjeros')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-location-dot', 'subtitulo' => 'Periodo y país elegidos']),
                $V('kpi', 'Ciudades de Boyacá con llegadas', 'tur_extranjeros_boyaca', ['medidas' => [$M('Ciudad de destino', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-city']),
                $V('kpi', 'Países de residencia', 'tur_extranjeros_boyaca', ['medidas' => [$M('País de residencia', 'distintos')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-globe']),
                $V('mapa', 'Llegadas por ciudad de destino', 'tur_extranjeros_boyaca', ['x' => 'Ciudad de destino', 'medidas' => [$M('Extranjeros')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Ciudades de destino en Boyacá', 'tur_extranjeros_boyaca', ['x' => 'Ciudad de destino', 'medidas' => [$M('Extranjeros')], 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Países de residencia · Boyacá', 'tur_extranjeros_paises', ['x' => 'País de residencia', 'medidas' => [$M('Extranjeros en Boyacá', 'suma', 'Boyacá')], 'top' => 8, 'formato' => $ent, 'ancho' => 6]),
                $V('dona', 'Países de residencia · Colombia', 'tur_extranjeros_paises', ['x' => 'País de residencia', 'medidas' => [$M('Extranjeros', 'suma', 'Colombia')], 'top' => 8, 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Participación de Boyacá en los visitantes de cada país', 'tur_extranjeros_paises', ['x' => 'País de residencia', 'medidas' => [$partic('Extranjeros en Boyacá', 'Extranjeros', 'Boyacá / Colombia')], 'orden' => 'desc', 'top' => 15, 'formato' => $pct2, 'ancho' => 6, 'alto' => 'l',
                    'nota' => 'Solo los 15 países con mayor participación; los de muy pocos viajeros pueden dar porcentajes altos.']),
                $V('lineas', 'Llegadas a Boyacá por año, principales países', 'tur_extranjeros_boyaca', ['x' => 'Año', 'serie' => 'País de residencia', 'top_series' => 6, 'medidas' => [$M('Extranjeros')], 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
            ]],
    ]];

// 3. Conectividad y movilidad -------------------------------------------------------------
$categorias[] = ['nombre' => 'Conectividad y movilidad', 'slug' => 'conectividad', 'icono' => 'fa-route',
    'descripcion' => 'Cómo se llega a Boyacá: tráfico en los peajes de la ANI y vuelos comerciales, siempre frente al total nacional.',
    'paginas' => [
        ['titulo' => 'Peajes de la ANI', 'slug' => 'peajes',
            'descripcion' => 'Vehículos que pasan por los peajes concesionados de la ANI en Boyacá (Tuta, Albarracín, San Luis de Gaceno y, hasta 2017, Saboyá) y su peso en el tráfico de todos los peajes de la ANI.',
            'nota_fuente' => 'Fuente: ANI · Tráfico vehicular en peajes (API 8yi9-t44c; se actualiza por semestres, el tablero la consulta cada 90 días). Comparación: participación de los peajes de Boyacá en el tráfico de los 162 peajes de la ANI. Los peajes del INVÍAS (no concesionados) no están en esta fuente. San Luis de Gaceno reporta desde noviembre de 2023.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Peaje', 'lista')],
            'visuales' => [
                $V('kpi', 'Vehículos en peajes de Boyacá · último mes', 'tur_peajes_ani', ['medidas' => [$M('Vehículos en Boyacá')], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-car-side']),
                $V('kpi', 'Vehículos en todos los peajes ANI · último mes', 'tur_peajes_ani', ['medidas' => [$M('Vehículos')], 'comparar' => 'Periodo', 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flag']),
                $V('kpi', 'Participación de Boyacá · último mes', 'tur_peajes_ani', ['medidas' => [$partic('Vehículos en Boyacá', 'Vehículos', 'Participación')], 'comparar' => 'Periodo', 'formato' => $pct2, 'ancho' => 4, 'icono' => 'fa-chart-pie']),
                $V('columnas', 'Vehículos por año en los peajes de Boyacá', 'tur_peajes_boyaca', ['x' => 'Año', 'serie' => 'Peaje', 'medidas' => [$M('Vehículos')], 'apilar' => true, 'formato' => $ent, 'ancho' => 6]),
                $V('lineas', 'Participación de Boyacá en el tráfico de la ANI (%)', 'tur_peajes_ani', ['x' => 'Año', 'medidas' => [$partic('Vehículos en Boyacá', 'Vehículos', 'Boyacá / total ANI')], 'formato' => $pct2, 'etiquetas' => true, 'ancho' => 6]),
                $V('area', 'Tráfico mensual en los peajes de Boyacá', 'tur_peajes_boyaca', ['x' => 'Periodo', 'serie' => 'Peaje', 'medidas' => [$M('Vehículos')], 'apilar' => true, 'formato' => $ent, 'ancho' => 12, 'alto' => 'm',
                    'nota' => 'Áreas apiladas: la altura total es el tráfico de los peajes de la ANI en Boyacá. Saboyá operó hasta 2017 y San Luis de Gaceno desde noviembre de 2023. Los picos de enero, junio-julio y diciembre marcan las temporadas de viaje.']),
                $V('barras', 'Vehículos por categoría de tarifa', 'tur_peajes_boyaca', ['x' => 'Categoría de vehículo', 'medidas' => [$M('Vehículos')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Peajes de la ANI con más tráfico', 'tur_peajes_ani', ['x' => 'Peaje', 'medidas' => [$M('Vehículos')], 'orden' => 'desc', 'top' => 25, 'resaltar' => 'TUTA', 'formato' => $ent, 'ancho' => 6, 'alto' => 'l',
                    'nota' => 'Tuta resaltado.']),
            ]],
        ['titulo' => 'Vuelos', 'slug' => 'vuelos',
            'descripcion' => 'Pasajeros de vuelos nacionales con origen o destino en Boyacá (aeropuerto Juan José Rondón de Paipa) frente al total de pasajeros nacionales del país.',
            'nota_fuente' => 'Fuente: Aerocivil · tráfico origen-destino (API gb6w-ynu4; trimestral, el tablero la consulta cada 90 días), vuelos nacionales desde 2020. Comparación: participación de Boyacá en los pasajeros nacionales. Sogamoso no registra vuelos comerciales en la fuente desde 2020; Puerto Boyacá, un vuelo en 2021.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Sentido', 'botones'), $F('Aerolínea', 'lista')],
            'visuales' => [
                $V('kpi', 'Pasajeros en Boyacá', 'tur_vuelos', ['medidas' => [$M('Pasajeros en Boyacá')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-plane', 'subtitulo' => 'Llegadas y salidas, periodo elegido']),
                $V('kpi', 'Pasajeros nacionales del país', 'tur_vuelos', ['medidas' => [$M('Pasajeros nacionales')], 'formato' => $ent, 'ancho' => 4, 'icono' => 'fa-flag', 'subtitulo' => 'Periodo elegido']),
                $V('kpi', 'Participación de Boyacá', 'tur_vuelos', ['medidas' => [$partic('Pasajeros en Boyacá', 'Pasajeros nacionales', 'Participación')], 'formato' => ['dec' => 3, 'suf' => '%'], 'ancho' => 4, 'icono' => 'fa-chart-pie']),
                $V('columnas', 'Pasajeros de Boyacá por año y sentido', 'tur_vuelos_boyaca', ['x' => 'Año', 'serie' => 'Sentido', 'medidas' => [$M('Pasajeros')], 'formato' => $ent, 'etiquetas' => true, 'ancho' => 6]),
                $V('lineas', 'Participación de Boyacá en los pasajeros nacionales (%)', 'tur_vuelos', ['x' => 'Año', 'medidas' => [$partic('Pasajeros en Boyacá', 'Pasajeros nacionales', 'Boyacá / Colombia')], 'formato' => ['dec' => 3, 'suf' => '%'], 'etiquetas' => true, 'ancho' => 6]),
                $V('columnas', 'Pasajeros por mes en Boyacá', 'tur_vuelos_boyaca', ['x' => 'Periodo', 'medidas' => [$M('Pasajeros')], 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Ciudades conectadas con Boyacá', 'tur_vuelos_boyaca', ['x' => 'Ciudad conectada', 'medidas' => [$M('Pasajeros')], 'orden' => 'desc', 'formato' => $ent, 'ancho' => 3]),
                $V('dona', 'Aerolíneas', 'tur_vuelos_boyaca', ['x' => 'Aerolínea', 'medidas' => [$M('Pasajeros')], 'formato' => $ent, 'ancho' => 3]),
            ]],
    ]];

// 4. Perfil del visitante (encuesta PIT) ----------------------------------------------------
$filtrosPit = [$F('Año', 'botones', true, 'todos'), $F('Mes', 'lista', true, 'todos'), $F('Punto de información', 'lista'), $F('Residencia', 'botones'), $F('Destino principal', 'lista')];
$encuestas = [$M('Año', 'conteo', 'Encuestas')];
$kpisPit = [
    $V('kpi', 'Encuestas', 'tur_pit_encuesta', ['medidas' => $encuestas, 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-clipboard-list']),
    $V('kpi', 'Viajeros representados', 'tur_pit_encuesta', ['medidas' => [$M('Viajeros')], 'formato' => $ent, 'ancho' => 3, 'icono' => 'fa-people-group']),
    $V('kpi', 'Permanencia promedio', 'tur_pit_encuesta', ['medidas' => [$M('Días de permanencia', 'promedio')], 'formato' => ['dec' => 1, 'suf' => ' días'], 'ancho' => 3, 'icono' => 'fa-bed']),
    $V('kpi', 'Satisfacción promedio', 'tur_pit_encuesta', ['medidas' => [$M('Calificación de satisfacción', 'promedio')], 'formato' => ['dec' => 1, 'suf' => ' / 10'], 'ancho' => 3, 'icono' => 'fa-face-smile']),
];
$notaPit = 'Fuente: Secretaría de Turismo de Boyacá · encuesta en los puntos de información turística, 2022 a 2024 (hoja TURISMO de la base del Observatorio Económico; '
    . 'la versión en datos.gov.co, vaev-r5if, solo trae 2023 y 2024). Se actualiza subiendo el Excel en el CMS. Una fila = una encuesta; «viajeros» suma el grupo declarado. '
    . 'No hay una encuesta nacional equivalente: la comparación con el país está en «Visitantes extranjeros» (Migración) y «Ocupación hotelera» (DANE).';
$categorias[] = ['nombre' => 'Perfil del visitante', 'slug' => 'perfil', 'icono' => 'fa-person-walking-luggage',
    'descripcion' => 'Quién visita Boyacá, de dónde viene, a qué viene y qué tan satisfecho se va, según la encuesta en los puntos de información turística.',
    'paginas' => [
        ['titulo' => 'Quién nos visita', 'slug' => 'quien',
            'descripcion' => 'Procedencia, destino y sexo de los visitantes atendidos en los puntos de información turística. Haga clic en una barra para filtrar el resto.',
            'nota_fuente' => $notaPit,
            'filtros' => $filtrosPit,
            'visuales' => array_merge($kpisPit, [
                $V('dona', 'Residentes en Colombia y en el exterior', 'tur_pit_encuesta', ['x' => 'Residencia', 'medidas' => $encuestas, 'formato' => $ent, 'ancho' => 4,
                    'nota' => 'Compárelo con las llegadas de extranjeros de Migración (categoría «Visitantes extranjeros»).']),
                $V('barras', 'País de procedencia (exterior)', 'tur_pit_encuesta', ['x' => 'País de procedencia', 'medidas' => $encuestas, 'fijos' => [['col' => 'Residencia', 'val' => ['Residentes en el exterior']]], 'orden' => 'desc', 'top' => 10, 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Ciudad de procedencia', 'tur_pit_encuesta', ['x' => 'Ciudad de procedencia', 'medidas' => $encuestas, 'orden' => 'desc', 'top' => 10, 'formato' => $ent, 'ancho' => 4]),
                $V('mapa', 'Destinos en el mapa de Boyacá', 'tur_pit_encuesta', ['x' => 'Código DANE destino', 'medidas' => $encuestas, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('barras', 'Municipio de destino principal', 'tur_pit_encuesta', ['x' => 'Destino principal', 'medidas' => $encuestas, 'orden' => 'desc', 'top' => 15, 'formato' => $ent, 'ancho' => 6, 'alto' => 'l']),
                $V('dona', 'Sexo del encuestado', 'tur_pit_encuesta', ['x' => 'Sexo', 'medidas' => $encuestas, 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Encuestas por punto de información', 'tur_pit_encuesta', ['x' => 'Punto de información', 'medidas' => $encuestas, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 8]),
            ])],
        ['titulo' => 'Viaje y satisfacción', 'slug' => 'viaje',
            'descripcion' => 'Motivo del viaje, alojamiento, transporte, presupuesto y satisfacción de los visitantes.',
            'nota_fuente' => $notaPit,
            'filtros' => $filtrosPit,
            'visuales' => array_merge($kpisPit, [
                $V('barras', 'Motivo del viaje', 'tur_pit_encuesta', ['x' => 'Motivo del viaje', 'medidas' => $encuestas, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Tipo de alojamiento', 'tur_pit_encuesta', ['x' => 'Alojamiento', 'medidas' => $encuestas, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 6]),
                $V('barras', 'Medio de transporte', 'tur_pit_encuesta', ['x' => 'Transporte', 'medidas' => $encuestas, 'orden' => 'desc', 'formato' => $ent, 'ancho' => 4]),
                $V('barras', 'Presupuesto del viaje', 'tur_pit_encuesta', ['x' => 'Presupuesto', 'medidas' => $encuestas, 'orden_col' => 'Orden presupuesto', 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Calificación de satisfacción', 'tur_pit_encuesta', ['x' => 'Satisfacción', 'medidas' => $encuestas, 'orden_col' => 'Calificación de satisfacción', 'formato' => $ent, 'ancho' => 4]),
                $V('columnas', 'Permanencia promedio según residencia', 'tur_pit_encuesta', ['x' => 'Residencia', 'medidas' => [$M('Días de permanencia', 'promedio', 'Días')], 'formato' => ['dec' => 1, 'suf' => ' días'], 'etiquetas' => true, 'ancho' => 4]),
                $V('columnas', 'Encuestas por mes', 'tur_pit_encuesta', ['x' => 'Mes', 'serie' => 'Año', 'medidas' => $encuestas, 'orden_col' => 'Mes (número)', 'ignorar' => ['Mes'], 'formato' => $ent, 'ancho' => 8]),
            ])],
    ]];

// 5. Ocupación hotelera (DANE EMA) -------------------------------------------------------------
$categorias[] = ['nombre' => 'Ocupación hotelera', 'slug' => 'ocupacion', 'icono' => 'fa-bed',
    'descripcion' => 'Porcentaje de ocupación de los hoteles: región Central (Boyacá, Cundinamarca, Huila y Tolima) frente al total nacional.',
    'paginas' => [
        ['titulo' => 'Ocupación hotelera', 'slug' => 'ocupacion-hotelera',
            'descripcion' => 'Porcentaje de habitaciones ocupadas cada mes. El DANE no publica Boyacá por separado: la cifra más cercana es la de la región Central, que lo incluye junto con Cundinamarca, Huila y Tolima.',
            'nota_fuente' => 'Fuente: DANE · Encuesta Mensual de Alojamiento (EMA), anexo mensual, cuadro 4.2, desde enero de 2019 (el último año es preliminar). Sin API: el anexo se baja con scripts/turismo_ema_ocupacion.py y se sube en el CMS cada mes. Comparación: región Central frente al total nacional; Boyacá no se publica aparte.',
            'filtros' => [$F('Año', 'botones', true, 'todos'), $F('Región', 'lista')],
            'visuales' => [
                $V('kpi', 'Región Central (incluye Boyacá) · último mes', 'tur_ema_ocupacion', ['medidas' => [$M('Ocupación', 'promedio', 'Ocupación')], 'fijos' => [$fijo('Región', [$REG_CENTRAL])], 'ignorar' => ['Región'], 'comparar' => 'Periodo', 'mejor' => 'mayor', 'formato' => $pct, 'ancho' => 4, 'icono' => 'fa-location-dot']),
                $V('kpi', 'Total nacional · último mes', 'tur_ema_ocupacion', ['medidas' => [$M('Ocupación', 'promedio', 'Ocupación')], 'fijos' => [$fijo('Región', ['Total nacional'])], 'ignorar' => ['Región'], 'comparar' => 'Periodo', 'mejor' => 'mayor', 'formato' => $pct, 'ancho' => 4, 'icono' => 'fa-flag']),
                $V('kpi', 'Promedio de los meses elegidos · región Central', 'tur_ema_ocupacion', ['medidas' => [$M('Ocupación', 'promedio', 'Ocupación')], 'fijos' => [$fijo('Región', [$REG_CENTRAL])], 'ignorar' => ['Región'], 'formato' => $pct, 'ancho' => 4, 'icono' => 'fa-calendar']),
                $V('lineas', 'Ocupación mensual: región Central y total nacional', 'tur_ema_ocupacion', ['x' => 'Periodo', 'serie' => 'Región', 'medidas' => [$M('Ocupación', 'promedio', 'Ocupación')], 'fijos' => [$fijo('Región', [$REG_CENTRAL, 'Total nacional'])], 'ignorar' => ['Región'], 'resaltar' => $REG_CENTRAL, 'formato' => $pct, 'ancho' => 12, 'alto' => 'm',
                    'nota' => 'La caída de 2020 es el cierre por la pandemia.']),
                $V('columnas', 'Ocupación promedio por año', 'tur_ema_ocupacion', ['x' => 'Año', 'serie' => 'Región', 'medidas' => [$M('Ocupación', 'promedio', 'Ocupación')], 'fijos' => [$fijo('Región', [$REG_CENTRAL, 'Total nacional'])], 'ignorar' => ['Región'], 'formato' => $pct, 'etiquetas' => true, 'ancho' => 6,
                    'nota' => 'Promedio simple de los meses publicados de cada año.']),
                $V('barras', 'Ocupación promedio por región', 'tur_ema_ocupacion', ['x' => 'Región', 'medidas' => [$M('Ocupación', 'promedio', 'Ocupación')], 'orden' => 'desc', 'resaltar' => $REG_CENTRAL, 'formato' => $pct, 'ancho' => 6, 'alto' => 'l',
                    'nota' => 'Promedio de los meses elegidos.']),
            ]],
    ]];

return [
    'tablero' => [
        'titulo' => 'Tablero de datos del Observatorio de Turismo',
        'descripcion' => 'Oferta turística, visitantes extranjeros, conectividad, perfil del visitante y ocupación hotelera de Boyacá, siempre frente al total nacional. Datos de APIs oficiales que se actualizan solas.',
        'activo' => 0, // sin publicar: solo lo ve el equipo con sesión en el CMS (se publica en CMS › Tableros de datos › Ajustes)
        'en_micrositio' => 0,
    ],
    'datasets' => $datasets,
    'categorias' => $categorias,
];
