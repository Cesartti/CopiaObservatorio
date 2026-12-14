<?php http_response_code(404); exit; __halt_compiler();
{
    "tablero": {
        "titulo": "Tablero de datos del Observatorio de Turismo",
        "descripcion": "Oferta turística, visitantes extranjeros, conectividad, perfil del visitante y ocupación hotelera de Boyacá, siempre frente al total nacional. Datos de APIs oficiales que se actualizan solas.",
        "activo": 0,
        "en_micrositio": 0
    },
    "datasets": [
        {
            "slug": "tur_rnt_departamentos",
            "nombre": "Prestadores de servicios turísticos activos por departamento y categoría",
            "fuente": "MinCIT · Registro Nacional de Turismo (RNT), datos.gov.co thwd-ivmp. Solo prestadores con RNT activo; se publican conteos agregados, sin nombres, NIT ni datos de contacto.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/thwd-ivmp.json?$query=SELECT%20departamento%2C%20categoria%2C%20sub_categoria%2C%20case%28cod_dpto%3D15%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20count%28%2A%29%20AS%20prestadores%2C%20sum%28habitaciones%29%20AS%20hab%2C%20sum%28camas%29%20AS%20cam%2C%20sum%28num_emp1%29%20AS%20emp%2C%20sum%28case%28cod_dpto%3D15%2C1%2Ctrue%2C0%29%29%20AS%20prestadores_boyaca%2C%20sum%28case%28cod_dpto%3D15%2Chabitaciones%2Ctrue%2C0%29%29%20AS%20habitaciones_boyaca%2C%20sum%28case%28cod_dpto%3D15%2Ccamas%2Ctrue%2C0%29%29%20AS%20camas_boyaca%2C%20sum%28case%28cod_dpto%3D15%2Cnum_emp1%2Ctrue%2C0%29%29%20AS%20empleados_boyaca%2C%20max%28periodo%29%20AS%20mes_corte%2C%20max%28ano%29%20AS%20anio_corte%20WHERE%20estado_rnt%3D%27ACTIVO%27%20AND%20cod_dpto%20%21%3D%200%20GROUP%20BY%20departamento%2C%20categoria%2C%20sub_categoria%2C%20ambito%20ORDER%20BY%20prestadores_boyaca%20DESC%20LIMIT%2020000"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "departamento",
                    "t": "texto",
                    "valores": {
                        "AMAZONAS": "Amazonas",
                        "ANTIOQUIA": "Antioquia",
                        "ARAUCA": "Arauca",
                        "ATLANTICO": "Atlántico",
                        "BOGOTA": "Bogotá D.C.",
                        "BOLIVAR": "Bolívar",
                        "BOYACA": "Boyacá",
                        "CALDAS": "Caldas",
                        "CAQUETA": "Caquetá",
                        "CASANARE": "Casanare",
                        "CAUCA": "Cauca",
                        "CESAR": "Cesar",
                        "CHOCO": "Chocó",
                        "CORDOBA": "Córdoba",
                        "CUNDINAMARCA": "Cundinamarca",
                        "GUAINIA": "Guainía",
                        "GUAVIARE": "Guaviare",
                        "HUILA": "Huila",
                        "GUAJIRA": "La Guajira",
                        "LA GUAJIRA": "La Guajira",
                        "MAGDALENA": "Magdalena",
                        "META": "Meta",
                        "NARINO": "Nariño",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "PUTUMAYO": "Putumayo",
                        "QUINDIO": "Quindío",
                        "RISARALDA": "Risaralda",
                        "SAN ANDRES": "San Andrés y Providencia",
                        "SANTANDER": "Santander",
                        "SUCRE": "Sucre",
                        "TOLIMA": "Tolima",
                        "VALLE": "Valle del Cauca",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada",
                        "SIN ESPECIFICAR": "Sin especificar"
                    }
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Categoría",
                    "o": "categoria",
                    "t": "texto",
                    "valores": {
                        "VIVIENDAS TUR": "Viviendas turísticas",
                        "ESTABLECIMIENTOS DE ALOJAMIENTO": "Establecimientos de alojamiento",
                        "AGENCIAS DE VIAJES": "Agencias de viajes",
                        "GUIAS DE TURISMO": "Guías de turismo",
                        "ESTABLECIMIENTOS DE GASTRONOM": "Gastronomía",
                        "OPERADORES PROFESIONALES": "Congresos, ferias y convenciones",
                        "EMPRESAS DE TRANSPORTE": "Transporte terrestre turístico",
                        "ARRENDADORES": "Arrendadores de vehículos",
                        "OFICINAS DE REPRESENTACION": "Oficinas de representación turística",
                        "PARQUES TEM": "Parques temáticos",
                        "OPERADORES DE PLATAFORMAS": "Plataformas digitales de servicios turísticos",
                        "BARES": "Bares",
                        "ORGANIZADORES DE BODA": "Organizadores de boda destino",
                        "CONCESIONARIOS": "Concesionarios en parques",
                        "EMPRESAS DE TIEMPO COMPARTIDO": "Tiempo compartido y multipropiedad",
                        "EMPRESAS CAPTADORAS": "Captadoras de ahorro para viajes",
                        "USUARIOS INDUSTRIALES": "Operadores turísticos de zonas francas",
                        "COMPA": "Intercambio vacacional",
                        "OTROS TIPOS DE HOSPEDAJE": "Otros hospedajes no permanentes"
                    }
                },
                {
                    "n": "Subcategoría",
                    "o": "sub_categoria",
                    "t": "texto",
                    "valores": {
                        "TRANSPORTE TERRESTRE AUTOMOTOR ESPECIAL": "Transporte terrestre especial",
                        "AGENCIA DE VIAJES Y DE TURISMO": "Agencia de viajes y de turismo",
                        "AGENCIA DE VIAJES MAYORISTAS": "Agencia de viajes mayorista",
                        "AGENCIA DE VIAJES OPERADORAS": "Agencia de viajes operadora",
                        "PROMOTORA Y COMERCIALIZADORA": "Promotora y comercializadora",
                        "RESTAURANTE DE AUTOSERVICIO": "Restaurante de autoservicio",
                        "OFICINA DE REPRESENTACION": "Oficina de representación turística",
                        "OTROS TIPOS DE HOSPEDAJE": "Otros hospedajes no permanentes",
                        "ARRENDADOR DE VEHICULOS": "Arrendador de vehículos",
                        "ORGANIZADORES DE BODA": "Organizadores de boda destino",
                        "OTRO TIPO DE VIVIENDA": "Otra vivienda turística",
                        "PARQUE DE AGROTURISMO": "Parque de agroturismo",
                        "RESTAURANTE DE COMIDA": "Restaurante de comida rápida",
                        "USUARIO DESARROLLADOR": "Usuario desarrollador",
                        "OPERADOR PROFESIONAL": "Congresos, ferias y convenciones",
                        "PARQUE DE ECOTURISMO": "Parque de ecoturismo",
                        "OPERADOR DE CHIVAS": "Operador de chivas",
                        "OPERADOR DE YIPAOS": "Operador de yipaos",
                        "USUARIO INDUSTRIAL": "Usuario industrial",
                        "BAR Y RESTAURANTE": "Bar y restaurante",
                        "CENTRO VACACIONAL": "Centro vacacional",
                        "EMPRESA CAPTADORA": "Captadora de ahorro para viajes",
                        "PLATAFORMA ELECTR": "Plataforma electrónica o digital",
                        "COMERCIALIZADORA": "Comercializadora",
                        "COMIDA CALLEJERA": "Comida callejera autorizada",
                        "USUARIO OPERADOR": "Usuario operador",
                        "APARTAMENTO TUR": "Apartamento turístico",
                        "FINCA TURISTICA": "Finca turística (alojamiento rural)",
                        "GUIA DE TURISMO": "Guía de turismo",
                        "CONCESIONARIO": "Concesionario en parque",
                        "PIQUETEADERO": "Piqueteadero",
                        "APARTAHOTEL": "Apartahotel",
                        "RESTAURANTE": "Restaurante",
                        "BAR SOCIAL": "Bar social",
                        "CAMPAMENTO": "Campamento",
                        "PARQUE TEM": "Parque temático",
                        "BAR CON M": "Bar con música en vivo",
                        "GASTROBAR": "Gastrobar",
                        "PROMOTORA": "Promotora",
                        "ALBERGUE": "Albergue",
                        "CASA TUR": "Casa turística",
                        "CEVICHER": "Cevichería y pescadería",
                        "GLAMPING": "Glamping",
                        "HELADER": "Heladería",
                        "PANADER": "Panadería y repostería",
                        "REFUGIO": "Refugio",
                        "FRUTER": "Frutería",
                        "HOSTAL": "Hostal",
                        "COMPA": "Intercambio vacacional",
                        "HOTEL": "Hotel",
                        "CAFE": "Café o cafetería",
                        "BAR": "Bar"
                    }
                },
                {
                    "n": "Prestadores",
                    "o": "prestadores",
                    "t": "numero"
                },
                {
                    "n": "Habitaciones",
                    "o": "hab",
                    "t": "numero"
                },
                {
                    "n": "Camas",
                    "o": "cam",
                    "t": "numero"
                },
                {
                    "n": "Empleados",
                    "o": "emp",
                    "t": "numero"
                },
                {
                    "n": "Prestadores de Boyacá",
                    "o": "prestadores_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Habitaciones de Boyacá",
                    "o": "habitaciones_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Camas de Boyacá",
                    "o": "camas_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Empleados de Boyacá",
                    "o": "empleados_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Mes de corte",
                    "o": "mes_corte",
                    "t": "texto"
                },
                {
                    "n": "Año de corte",
                    "o": "anio_corte",
                    "t": "texto"
                },
                {
                    "n": "Corte del registro",
                    "t": "texto",
                    "formula": "concatenar",
                    "de": [
                        "Mes de corte",
                        "Año de corte"
                    ]
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 720
        },
        {
            "slug": "tur_rnt_densidad",
            "nombre": "Prestadores turísticos por 10.000 habitantes, por departamento",
            "fuente": "MinCIT · Registro Nacional de Turismo (RNT), datos.gov.co thwd-ivmp. Solo prestadores con RNT activo; se publican conteos agregados, sin nombres, NIT ni datos de contacto. Población: DANE, proyecciones 2026 (CNPV 2018), vía MinTIC tvzi-ba2g.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/thwd-ivmp.json?$query=SELECT%20departamento%2C%20case%28cod_dpto%3D15%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20count%28%2A%29%20AS%20prestadores%2C%20sum%28habitaciones%29%20AS%20habitaciones%2C%20sum%28camas%29%20AS%20camas%2C%20sum%28num_emp1%29%20AS%20empleados%2C%20sum%28case%28categoria%20IN%20%28%27ESTABLECIMIENTOS%20DE%20ALOJAMIENTO%20TUR%C3%8DSTICO%27%2C%27VIVIENDAS%20TUR%C3%8DSTICAS%27%2C%27OTROS%20TIPOS%20DE%20HOSPEDAJE%20TUR%C3%8DSTICOS%20NO%20PERMANENTES%27%29%2C1%2Ctrue%2C0%29%29%20AS%20alojamientos%2C%20max%28case%28cod_dpto%3D5%2C6994317%2Ccod_dpto%3D8%2C2859139%2Ccod_dpto%3D11%2C7935754%2Ccod_dpto%3D13%2C2290738%2Ccod_dpto%3D15%2C1335410%2Ccod_dpto%3D17%2C1055925%2Ccod_dpto%3D18%2C433247%2Ccod_dpto%3D19%2C1605145%2Ccod_dpto%3D20%2C1432338%2Ccod_dpto%3D23%2C1942796%2Ccod_dpto%3D25%2C3758429%2Ccod_dpto%3D27%2C624040%2Ccod_dpto%3D41%2C1217671%2Ccod_dpto%3D44%2C1088803%2Ccod_dpto%3D47%2C1542537%2Ccod_dpto%3D50%2C1174004%2Ccod_dpto%3D52%2C1727849%2Ccod_dpto%3D54%2C1723298%2Ccod_dpto%3D63%2C570728%2Ccod_dpto%3D66%2C974793%2Ccod_dpto%3D68%2C2407319%2Ccod_dpto%3D70%2C1026669%2Ccod_dpto%3D73%2C1392119%2Ccod_dpto%3D76%2C4654435%2Ccod_dpto%3D81%2C323346%2Ccod_dpto%3D85%2C488258%2Ccod_dpto%3D86%2C398933%2Ccod_dpto%3D88%2C62068%2Ccod_dpto%3D91%2C88555%2Ccod_dpto%3D94%2C60493%2Ccod_dpto%3D95%2C105855%2Ccod_dpto%3D97%2C50322%2Ccod_dpto%3D99%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20WHERE%20estado_rnt%3D%27ACTIVO%27%20AND%20cod_dpto%20%21%3D%200%20GROUP%20BY%20departamento%2C%20ambito%20ORDER%20BY%20departamento%20LIMIT%20100"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "departamento",
                    "t": "texto",
                    "valores": {
                        "AMAZONAS": "Amazonas",
                        "ANTIOQUIA": "Antioquia",
                        "ARAUCA": "Arauca",
                        "ATLANTICO": "Atlántico",
                        "BOGOTA": "Bogotá D.C.",
                        "BOLIVAR": "Bolívar",
                        "BOYACA": "Boyacá",
                        "CALDAS": "Caldas",
                        "CAQUETA": "Caquetá",
                        "CASANARE": "Casanare",
                        "CAUCA": "Cauca",
                        "CESAR": "Cesar",
                        "CHOCO": "Chocó",
                        "CORDOBA": "Córdoba",
                        "CUNDINAMARCA": "Cundinamarca",
                        "GUAINIA": "Guainía",
                        "GUAVIARE": "Guaviare",
                        "HUILA": "Huila",
                        "GUAJIRA": "La Guajira",
                        "LA GUAJIRA": "La Guajira",
                        "MAGDALENA": "Magdalena",
                        "META": "Meta",
                        "NARINO": "Nariño",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "PUTUMAYO": "Putumayo",
                        "QUINDIO": "Quindío",
                        "RISARALDA": "Risaralda",
                        "SAN ANDRES": "San Andrés y Providencia",
                        "SANTANDER": "Santander",
                        "SUCRE": "Sucre",
                        "TOLIMA": "Tolima",
                        "VALLE": "Valle del Cauca",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada",
                        "SIN ESPECIFICAR": "Sin especificar"
                    }
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Prestadores",
                    "o": "prestadores",
                    "t": "numero"
                },
                {
                    "n": "Habitaciones",
                    "o": "habitaciones",
                    "t": "numero"
                },
                {
                    "n": "Camas",
                    "o": "camas",
                    "t": "numero"
                },
                {
                    "n": "Empleados",
                    "o": "empleados",
                    "t": "numero"
                },
                {
                    "n": "Establecimientos de alojamiento",
                    "o": "alojamientos",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 720
        },
        {
            "slug": "tur_rnt_municipios",
            "nombre": "Prestadores turísticos activos en los municipios de Boyacá",
            "fuente": "MinCIT · Registro Nacional de Turismo (RNT), datos.gov.co thwd-ivmp. Solo prestadores con RNT activo; se publican conteos agregados, sin nombres, NIT ni datos de contacto.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/thwd-ivmp.json?$query=SELECT%20cod_mun%2C%20categoria%2C%20sub_categoria%2C%20count%28%2A%29%20AS%20prestadores%2C%20sum%28habitaciones%29%20AS%20habitaciones%2C%20sum%28camas%29%20AS%20camas%2C%20sum%28num_emp1%29%20AS%20empleados%20WHERE%20estado_rnt%3D%27ACTIVO%27%20AND%20cod_dpto%3D15%20GROUP%20BY%20cod_mun%2C%20categoria%2C%20sub_categoria%20ORDER%20BY%20cod_mun%20LIMIT%2020000"
            },
            "columnas": [
                {
                    "n": "Código DANE",
                    "o": "cod_mun",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod_mun",
                    "t": "texto",
                    "valores": {
                        "15001": "Tunja",
                        "15022": "Almeida",
                        "15047": "Aquitania",
                        "15051": "Arcabuco",
                        "15087": "Belén",
                        "15090": "Berbeo",
                        "15092": "Betéitiva",
                        "15097": "Boavita",
                        "15104": "Boyacá",
                        "15106": "Briceño",
                        "15109": "Buenavista",
                        "15114": "Busbanzá",
                        "15131": "Caldas",
                        "15135": "Campohermoso",
                        "15162": "Cerinza",
                        "15172": "Chinavita",
                        "15176": "Chiquinquirá",
                        "15180": "Chiscas",
                        "15183": "Chita",
                        "15185": "Chitaraque",
                        "15187": "Chivatá",
                        "15189": "Ciénega",
                        "15204": "Cómbita",
                        "15212": "Coper",
                        "15215": "Corrales",
                        "15218": "Covarachía",
                        "15223": "Cubará",
                        "15224": "Cucaita",
                        "15226": "Cuítiva",
                        "15232": "Chíquiza",
                        "15236": "Chivor",
                        "15238": "Duitama",
                        "15244": "El Cocuy",
                        "15248": "El Espino",
                        "15272": "Firavitoba",
                        "15276": "Floresta",
                        "15293": "Gachantivá",
                        "15296": "Gámeza",
                        "15299": "Garagoa",
                        "15317": "Guacamayas",
                        "15322": "Guateque",
                        "15325": "Guayatá",
                        "15332": "Güicán de la Sierra",
                        "15362": "Iza",
                        "15367": "Jenesano",
                        "15368": "Jericó",
                        "15377": "Labranzagrande",
                        "15380": "La Capilla",
                        "15401": "La Victoria",
                        "15403": "La Uvita",
                        "15407": "Villa de Leyva",
                        "15425": "Macanal",
                        "15442": "Maripí",
                        "15455": "Miraflores",
                        "15464": "Mongua",
                        "15466": "Monguí",
                        "15469": "Moniquirá",
                        "15476": "Motavita",
                        "15480": "Muzo",
                        "15491": "Nobsa",
                        "15494": "Nuevo Colón",
                        "15500": "Oicatá",
                        "15507": "Otanche",
                        "15511": "Pachavita",
                        "15514": "Páez",
                        "15516": "Paipa",
                        "15518": "Pajarito",
                        "15522": "Panqueba",
                        "15531": "Pauna",
                        "15533": "Paya",
                        "15537": "Paz de Río",
                        "15542": "Pesca",
                        "15550": "Pisba",
                        "15572": "Puerto Boyacá",
                        "15580": "Quípama",
                        "15599": "Ramiriquí",
                        "15600": "Ráquira",
                        "15621": "Rondón",
                        "15632": "Saboyá",
                        "15638": "Sáchica",
                        "15646": "Samacá",
                        "15660": "San Eduardo",
                        "15664": "San José de Pare",
                        "15667": "San Luis de Gaceno",
                        "15673": "San Mateo",
                        "15676": "San Miguel de Sema",
                        "15681": "San Pablo de Borbur",
                        "15686": "Santana",
                        "15690": "Santa María",
                        "15693": "Santa Rosa de Viterbo",
                        "15696": "Santa Sofía",
                        "15720": "Sativanorte",
                        "15723": "Sativasur",
                        "15740": "Siachoque",
                        "15753": "Soatá",
                        "15755": "Socotá",
                        "15757": "Socha",
                        "15759": "Sogamoso",
                        "15761": "Somondoco",
                        "15762": "Sora",
                        "15763": "Sotaquirá",
                        "15764": "Soracá",
                        "15774": "Susacón",
                        "15776": "Sutamarchán",
                        "15778": "Sutatenza",
                        "15790": "Tasco",
                        "15798": "Tenza",
                        "15804": "Tibaná",
                        "15806": "Tibasosa",
                        "15808": "Tinjacá",
                        "15810": "Tipacoque",
                        "15814": "Toca",
                        "15816": "Togüí",
                        "15820": "Tópaga",
                        "15822": "Tota",
                        "15832": "Tununguá",
                        "15835": "Turmequé",
                        "15837": "Tuta",
                        "15839": "Tutazá",
                        "15842": "Úmbita",
                        "15861": "Ventaquemada",
                        "15879": "Viracachá",
                        "15897": "Zetaquira"
                    }
                },
                {
                    "n": "Provincia",
                    "o": "cod_mun",
                    "t": "texto",
                    "valores": {
                        "15001": "Centro",
                        "15187": "Centro",
                        "15204": "Centro",
                        "15224": "Centro",
                        "15232": "Centro",
                        "15476": "Centro",
                        "15500": "Centro",
                        "15646": "Centro",
                        "15740": "Centro",
                        "15762": "Centro",
                        "15763": "Centro",
                        "15764": "Centro",
                        "15814": "Centro",
                        "15837": "Centro",
                        "15861": "Centro",
                        "15022": "Oriente",
                        "15236": "Oriente",
                        "15322": "Oriente",
                        "15325": "Oriente",
                        "15380": "Oriente",
                        "15761": "Oriente",
                        "15778": "Oriente",
                        "15798": "Oriente",
                        "15047": "Sugamuxi",
                        "15226": "Sugamuxi",
                        "15272": "Sugamuxi",
                        "15296": "Sugamuxi",
                        "15362": "Sugamuxi",
                        "15464": "Sugamuxi",
                        "15466": "Sugamuxi",
                        "15491": "Sugamuxi",
                        "15542": "Sugamuxi",
                        "15759": "Sugamuxi",
                        "15806": "Sugamuxi",
                        "15820": "Sugamuxi",
                        "15822": "Sugamuxi",
                        "15051": "Ricaurte",
                        "15185": "Ricaurte",
                        "15293": "Ricaurte",
                        "15407": "Ricaurte",
                        "15469": "Ricaurte",
                        "15600": "Ricaurte",
                        "15638": "Ricaurte",
                        "15664": "Ricaurte",
                        "15686": "Ricaurte",
                        "15696": "Ricaurte",
                        "15776": "Ricaurte",
                        "15808": "Ricaurte",
                        "15816": "Ricaurte",
                        "15087": "Tundama",
                        "15114": "Tundama",
                        "15162": "Tundama",
                        "15215": "Tundama",
                        "15238": "Tundama",
                        "15276": "Tundama",
                        "15516": "Tundama",
                        "15693": "Tundama",
                        "15839": "Tundama",
                        "15090": "Lengupá",
                        "15135": "Lengupá",
                        "15455": "Lengupá",
                        "15514": "Lengupá",
                        "15660": "Lengupá",
                        "15897": "Lengupá",
                        "15092": "Valderrama",
                        "15183": "Valderrama",
                        "15368": "Valderrama",
                        "15537": "Valderrama",
                        "15755": "Valderrama",
                        "15757": "Valderrama",
                        "15790": "Valderrama",
                        "15097": "Norte",
                        "15218": "Norte",
                        "15403": "Norte",
                        "15673": "Norte",
                        "15720": "Norte",
                        "15723": "Norte",
                        "15753": "Norte",
                        "15774": "Norte",
                        "15810": "Norte",
                        "15104": "Márquez",
                        "15189": "Márquez",
                        "15367": "Márquez",
                        "15494": "Márquez",
                        "15599": "Márquez",
                        "15621": "Márquez",
                        "15804": "Márquez",
                        "15835": "Márquez",
                        "15842": "Márquez",
                        "15879": "Márquez",
                        "15106": "Occidente",
                        "15109": "Occidente",
                        "15131": "Occidente",
                        "15176": "Occidente",
                        "15212": "Occidente",
                        "15401": "Occidente",
                        "15442": "Occidente",
                        "15480": "Occidente",
                        "15507": "Occidente",
                        "15531": "Occidente",
                        "15580": "Occidente",
                        "15632": "Occidente",
                        "15676": "Occidente",
                        "15681": "Occidente",
                        "15832": "Occidente",
                        "15172": "Neira",
                        "15299": "Neira",
                        "15425": "Neira",
                        "15511": "Neira",
                        "15667": "Neira",
                        "15690": "Neira",
                        "15180": "Gutiérrez",
                        "15244": "Gutiérrez",
                        "15248": "Gutiérrez",
                        "15317": "Gutiérrez",
                        "15332": "Gutiérrez",
                        "15522": "Gutiérrez",
                        "15223": "Distrito Fronterizo",
                        "15377": "La Libertad",
                        "15518": "La Libertad",
                        "15533": "La Libertad",
                        "15550": "La Libertad",
                        "15572": "Manejo especial"
                    }
                },
                {
                    "n": "Categoría",
                    "o": "categoria",
                    "t": "texto",
                    "valores": {
                        "VIVIENDAS TUR": "Viviendas turísticas",
                        "ESTABLECIMIENTOS DE ALOJAMIENTO": "Establecimientos de alojamiento",
                        "AGENCIAS DE VIAJES": "Agencias de viajes",
                        "GUIAS DE TURISMO": "Guías de turismo",
                        "ESTABLECIMIENTOS DE GASTRONOM": "Gastronomía",
                        "OPERADORES PROFESIONALES": "Congresos, ferias y convenciones",
                        "EMPRESAS DE TRANSPORTE": "Transporte terrestre turístico",
                        "ARRENDADORES": "Arrendadores de vehículos",
                        "OFICINAS DE REPRESENTACION": "Oficinas de representación turística",
                        "PARQUES TEM": "Parques temáticos",
                        "OPERADORES DE PLATAFORMAS": "Plataformas digitales de servicios turísticos",
                        "BARES": "Bares",
                        "ORGANIZADORES DE BODA": "Organizadores de boda destino",
                        "CONCESIONARIOS": "Concesionarios en parques",
                        "EMPRESAS DE TIEMPO COMPARTIDO": "Tiempo compartido y multipropiedad",
                        "EMPRESAS CAPTADORAS": "Captadoras de ahorro para viajes",
                        "USUARIOS INDUSTRIALES": "Operadores turísticos de zonas francas",
                        "COMPA": "Intercambio vacacional",
                        "OTROS TIPOS DE HOSPEDAJE": "Otros hospedajes no permanentes"
                    }
                },
                {
                    "n": "Subcategoría",
                    "o": "sub_categoria",
                    "t": "texto",
                    "valores": {
                        "TRANSPORTE TERRESTRE AUTOMOTOR ESPECIAL": "Transporte terrestre especial",
                        "AGENCIA DE VIAJES Y DE TURISMO": "Agencia de viajes y de turismo",
                        "AGENCIA DE VIAJES MAYORISTAS": "Agencia de viajes mayorista",
                        "AGENCIA DE VIAJES OPERADORAS": "Agencia de viajes operadora",
                        "PROMOTORA Y COMERCIALIZADORA": "Promotora y comercializadora",
                        "RESTAURANTE DE AUTOSERVICIO": "Restaurante de autoservicio",
                        "OFICINA DE REPRESENTACION": "Oficina de representación turística",
                        "OTROS TIPOS DE HOSPEDAJE": "Otros hospedajes no permanentes",
                        "ARRENDADOR DE VEHICULOS": "Arrendador de vehículos",
                        "ORGANIZADORES DE BODA": "Organizadores de boda destino",
                        "OTRO TIPO DE VIVIENDA": "Otra vivienda turística",
                        "PARQUE DE AGROTURISMO": "Parque de agroturismo",
                        "RESTAURANTE DE COMIDA": "Restaurante de comida rápida",
                        "USUARIO DESARROLLADOR": "Usuario desarrollador",
                        "OPERADOR PROFESIONAL": "Congresos, ferias y convenciones",
                        "PARQUE DE ECOTURISMO": "Parque de ecoturismo",
                        "OPERADOR DE CHIVAS": "Operador de chivas",
                        "OPERADOR DE YIPAOS": "Operador de yipaos",
                        "USUARIO INDUSTRIAL": "Usuario industrial",
                        "BAR Y RESTAURANTE": "Bar y restaurante",
                        "CENTRO VACACIONAL": "Centro vacacional",
                        "EMPRESA CAPTADORA": "Captadora de ahorro para viajes",
                        "PLATAFORMA ELECTR": "Plataforma electrónica o digital",
                        "COMERCIALIZADORA": "Comercializadora",
                        "COMIDA CALLEJERA": "Comida callejera autorizada",
                        "USUARIO OPERADOR": "Usuario operador",
                        "APARTAMENTO TUR": "Apartamento turístico",
                        "FINCA TURISTICA": "Finca turística (alojamiento rural)",
                        "GUIA DE TURISMO": "Guía de turismo",
                        "CONCESIONARIO": "Concesionario en parque",
                        "PIQUETEADERO": "Piqueteadero",
                        "APARTAHOTEL": "Apartahotel",
                        "RESTAURANTE": "Restaurante",
                        "BAR SOCIAL": "Bar social",
                        "CAMPAMENTO": "Campamento",
                        "PARQUE TEM": "Parque temático",
                        "BAR CON M": "Bar con música en vivo",
                        "GASTROBAR": "Gastrobar",
                        "PROMOTORA": "Promotora",
                        "ALBERGUE": "Albergue",
                        "CASA TUR": "Casa turística",
                        "CEVICHER": "Cevichería y pescadería",
                        "GLAMPING": "Glamping",
                        "HELADER": "Heladería",
                        "PANADER": "Panadería y repostería",
                        "REFUGIO": "Refugio",
                        "FRUTER": "Frutería",
                        "HOSTAL": "Hostal",
                        "COMPA": "Intercambio vacacional",
                        "HOTEL": "Hotel",
                        "CAFE": "Café o cafetería",
                        "BAR": "Bar"
                    }
                },
                {
                    "n": "Prestadores",
                    "o": "prestadores",
                    "t": "numero"
                },
                {
                    "n": "Habitaciones",
                    "o": "habitaciones",
                    "t": "numero"
                },
                {
                    "n": "Camas",
                    "o": "camas",
                    "t": "numero"
                },
                {
                    "n": "Empleados",
                    "o": "empleados",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 720
        },
        {
            "slug": "tur_rnt_municipios_densidad",
            "nombre": "Prestadores turísticos por 10.000 habitantes en los municipios de Boyacá",
            "fuente": "MinCIT · Registro Nacional de Turismo (RNT), datos.gov.co thwd-ivmp. Solo prestadores con RNT activo; se publican conteos agregados, sin nombres, NIT ni datos de contacto. Población: DANE, proyecciones 2026 (CNPV 2018), vía MinTIC tvzi-ba2g.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/thwd-ivmp.json?$query=SELECT%20cod_mun%2C%20count%28%2A%29%20AS%20prestadores%2C%20sum%28habitaciones%29%20AS%20habitaciones%2C%20sum%28camas%29%20AS%20camas%2C%20max%28case%28cod_mun%3D%2715001%27%2C190498%2Ccod_mun%3D%2715022%27%2C2097%2Ccod_mun%3D%2715047%27%2C16780%2Ccod_mun%3D%2715051%27%2C6448%2Ccod_mun%3D%2715087%27%2C8137%2Ccod_mun%3D%2715090%27%2C1722%2Ccod_mun%3D%2715092%27%2C2105%2Ccod_mun%3D%2715097%27%2C5523%2Ccod_mun%3D%2715104%27%2C5556%2Ccod_mun%3D%2715106%27%2C2360%2Ccod_mun%3D%2715109%27%2C4772%2Ccod_mun%3D%2715114%27%2C1233%2Ccod_mun%3D%2715131%27%2C3391%2Ccod_mun%3D%2715135%27%2C3343%2Ccod_mun%3D%2715162%27%2C4024%2Ccod_mun%3D%2715172%27%2C3467%2Ccod_mun%3D%2715176%27%2C61804%2Ccod_mun%3D%2715180%27%2C4279%2Ccod_mun%3D%2715183%27%2C8544%2Ccod_mun%3D%2715185%27%2C6346%2Ccod_mun%3D%2715187%27%2C3052%2Ccod_mun%3D%2715189%27%2C5044%2Ccod_mun%3D%2715204%27%2C14306%2Ccod_mun%3D%2715212%27%2C3914%2Ccod_mun%3D%2715215%27%2C2729%2Ccod_mun%3D%2715218%27%2C2992%2Ccod_mun%3D%2715223%27%2C11494%2Ccod_mun%3D%2715224%27%2C4084%2Ccod_mun%3D%2715226%27%2C1957%2Ccod_mun%3D%2715232%27%2C5119%2Ccod_mun%3D%2715236%27%2C2696%2Ccod_mun%3D%2715238%27%2C135198%2Ccod_mun%3D%2715244%27%2C4534%2Ccod_mun%3D%2715248%27%2C3292%2Ccod_mun%3D%2715272%27%2C7337%2Ccod_mun%3D%2715276%27%2C3507%2Ccod_mun%3D%2715293%27%2C3018%2Ccod_mun%3D%2715296%27%2C5271%2Ccod_mun%3D%2715299%27%2C19755%2Ccod_mun%3D%2715317%27%2C1987%2Ccod_mun%3D%2715322%27%2C11741%2Ccod_mun%3D%2715325%27%2C3605%2Ccod_mun%3D%2715332%27%2C4605%2Ccod_mun%3D%2715362%27%2C2142%2Ccod_mun%3D%2715367%27%2C7889%2Ccod_mun%3D%2715368%27%2C4251%2Ccod_mun%3D%2715377%27%2C3796%2Ccod_mun%3D%2715380%27%2C2906%2Ccod_mun%3D%2715401%27%2C1216%2Ccod_mun%3D%2715403%27%2C3276%2Ccod_mun%3D%2715407%27%2C17941%2Ccod_mun%3D%2715425%27%2C5441%2Ccod_mun%3D%2715442%27%2C6192%2Ccod_mun%3D%2715455%27%2C9662%2Ccod_mun%3D%2715464%27%2C5027%2Ccod_mun%3D%2715466%27%2C4582%2Ccod_mun%3D%2715469%27%2C24792%2Ccod_mun%3D%2715476%27%2C6124%2Ccod_mun%3D%2715480%27%2C9290%2Ccod_mun%3D%2715491%27%2C17635%2Ccod_mun%3D%2715494%27%2C5599%2Ccod_mun%3D%2715500%27%2C3101%2Ccod_mun%3D%2715507%27%2C8778%2Ccod_mun%3D%2715511%27%2C2642%2Ccod_mun%3D%2715514%27%2C3542%2Ccod_mun%3D%2715516%27%2C37096%2Ccod_mun%3D%2715518%27%2C2585%2Ccod_mun%3D%2715522%27%2C1852%2Ccod_mun%3D%2715531%27%2C7772%2Ccod_mun%3D%2715533%27%2C2832%2Ccod_mun%3D%2715537%27%2C4597%2Ccod_mun%3D%2715542%27%2C7324%2Ccod_mun%3D%2715550%27%2C1903%2Ccod_mun%3D%2715572%27%2C51582%2Ccod_mun%3D%2715580%27%2C5358%2Ccod_mun%3D%2715599%27%2C10847%2Ccod_mun%3D%2715600%27%2C8688%2Ccod_mun%3D%2715621%27%2C2585%2Ccod_mun%3D%2715632%27%2C14899%2Ccod_mun%3D%2715638%27%2C6023%2Ccod_mun%3D%2715646%27%2C20207%2Ccod_mun%3D%2715660%27%2C1818%2Ccod_mun%3D%2715664%27%2C5422%2Ccod_mun%3D%2715667%27%2C5963%2Ccod_mun%3D%2715673%27%2C3647%2Ccod_mun%3D%2715676%27%2C3261%2Ccod_mun%3D%2715681%27%2C7216%2Ccod_mun%3D%2715686%27%2C8307%2Ccod_mun%3D%2715690%27%2C3805%2Ccod_mun%3D%2715693%27%2C14390%2Ccod_mun%3D%2715696%27%2C3467%2Ccod_mun%3D%2715720%27%2C2366%2Ccod_mun%3D%2715723%27%2C1177%2Ccod_mun%3D%2715740%27%2C7335%2Ccod_mun%3D%2715753%27%2C9687%2Ccod_mun%3D%2715755%27%2C7835%2Ccod_mun%3D%2715757%27%2C8669%2Ccod_mun%3D%2715759%27%2C140193%2Ccod_mun%3D%2715761%27%2C3120%2Ccod_mun%3D%2715762%27%2C3312%2Ccod_mun%3D%2715763%27%2C8943%2Ccod_mun%3D%2715764%27%2C6547%2Ccod_mun%3D%2715774%27%2C2909%2Ccod_mun%3D%2715776%27%2C6714%2Ccod_mun%3D%2715778%27%2C4619%2Ccod_mun%3D%2715790%27%2C6347%2Ccod_mun%3D%2715798%27%2C4163%2Ccod_mun%3D%2715804%27%2C9865%2Ccod_mun%3D%2715806%27%2C14327%2Ccod_mun%3D%2715808%27%2C3586%2Ccod_mun%3D%2715810%27%2C3575%2Ccod_mun%3D%2715814%27%2C9621%2Ccod_mun%3D%2715816%27%2C4699%2Ccod_mun%3D%2715820%27%2C3944%2Ccod_mun%3D%2715822%27%2C5669%2Ccod_mun%3D%2715832%27%2C1668%2Ccod_mun%3D%2715835%27%2C6658%2Ccod_mun%3D%2715837%27%2C9083%2Ccod_mun%3D%2715839%27%2C2220%2Ccod_mun%3D%2715842%27%2C8193%2Ccod_mun%3D%2715861%27%2C17330%2Ccod_mun%3D%2715879%27%2C3075%2Ccod_mun%3D%2715897%27%2C5025%2Ctrue%2C0%29%29%20AS%20poblacion%20WHERE%20estado_rnt%3D%27ACTIVO%27%20AND%20cod_dpto%3D15%20GROUP%20BY%20cod_mun%20ORDER%20BY%20cod_mun%20LIMIT%20500"
            },
            "columnas": [
                {
                    "n": "Código DANE",
                    "o": "cod_mun",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod_mun",
                    "t": "texto",
                    "valores": {
                        "15001": "Tunja",
                        "15022": "Almeida",
                        "15047": "Aquitania",
                        "15051": "Arcabuco",
                        "15087": "Belén",
                        "15090": "Berbeo",
                        "15092": "Betéitiva",
                        "15097": "Boavita",
                        "15104": "Boyacá",
                        "15106": "Briceño",
                        "15109": "Buenavista",
                        "15114": "Busbanzá",
                        "15131": "Caldas",
                        "15135": "Campohermoso",
                        "15162": "Cerinza",
                        "15172": "Chinavita",
                        "15176": "Chiquinquirá",
                        "15180": "Chiscas",
                        "15183": "Chita",
                        "15185": "Chitaraque",
                        "15187": "Chivatá",
                        "15189": "Ciénega",
                        "15204": "Cómbita",
                        "15212": "Coper",
                        "15215": "Corrales",
                        "15218": "Covarachía",
                        "15223": "Cubará",
                        "15224": "Cucaita",
                        "15226": "Cuítiva",
                        "15232": "Chíquiza",
                        "15236": "Chivor",
                        "15238": "Duitama",
                        "15244": "El Cocuy",
                        "15248": "El Espino",
                        "15272": "Firavitoba",
                        "15276": "Floresta",
                        "15293": "Gachantivá",
                        "15296": "Gámeza",
                        "15299": "Garagoa",
                        "15317": "Guacamayas",
                        "15322": "Guateque",
                        "15325": "Guayatá",
                        "15332": "Güicán de la Sierra",
                        "15362": "Iza",
                        "15367": "Jenesano",
                        "15368": "Jericó",
                        "15377": "Labranzagrande",
                        "15380": "La Capilla",
                        "15401": "La Victoria",
                        "15403": "La Uvita",
                        "15407": "Villa de Leyva",
                        "15425": "Macanal",
                        "15442": "Maripí",
                        "15455": "Miraflores",
                        "15464": "Mongua",
                        "15466": "Monguí",
                        "15469": "Moniquirá",
                        "15476": "Motavita",
                        "15480": "Muzo",
                        "15491": "Nobsa",
                        "15494": "Nuevo Colón",
                        "15500": "Oicatá",
                        "15507": "Otanche",
                        "15511": "Pachavita",
                        "15514": "Páez",
                        "15516": "Paipa",
                        "15518": "Pajarito",
                        "15522": "Panqueba",
                        "15531": "Pauna",
                        "15533": "Paya",
                        "15537": "Paz de Río",
                        "15542": "Pesca",
                        "15550": "Pisba",
                        "15572": "Puerto Boyacá",
                        "15580": "Quípama",
                        "15599": "Ramiriquí",
                        "15600": "Ráquira",
                        "15621": "Rondón",
                        "15632": "Saboyá",
                        "15638": "Sáchica",
                        "15646": "Samacá",
                        "15660": "San Eduardo",
                        "15664": "San José de Pare",
                        "15667": "San Luis de Gaceno",
                        "15673": "San Mateo",
                        "15676": "San Miguel de Sema",
                        "15681": "San Pablo de Borbur",
                        "15686": "Santana",
                        "15690": "Santa María",
                        "15693": "Santa Rosa de Viterbo",
                        "15696": "Santa Sofía",
                        "15720": "Sativanorte",
                        "15723": "Sativasur",
                        "15740": "Siachoque",
                        "15753": "Soatá",
                        "15755": "Socotá",
                        "15757": "Socha",
                        "15759": "Sogamoso",
                        "15761": "Somondoco",
                        "15762": "Sora",
                        "15763": "Sotaquirá",
                        "15764": "Soracá",
                        "15774": "Susacón",
                        "15776": "Sutamarchán",
                        "15778": "Sutatenza",
                        "15790": "Tasco",
                        "15798": "Tenza",
                        "15804": "Tibaná",
                        "15806": "Tibasosa",
                        "15808": "Tinjacá",
                        "15810": "Tipacoque",
                        "15814": "Toca",
                        "15816": "Togüí",
                        "15820": "Tópaga",
                        "15822": "Tota",
                        "15832": "Tununguá",
                        "15835": "Turmequé",
                        "15837": "Tuta",
                        "15839": "Tutazá",
                        "15842": "Úmbita",
                        "15861": "Ventaquemada",
                        "15879": "Viracachá",
                        "15897": "Zetaquira"
                    }
                },
                {
                    "n": "Provincia",
                    "o": "cod_mun",
                    "t": "texto",
                    "valores": {
                        "15001": "Centro",
                        "15187": "Centro",
                        "15204": "Centro",
                        "15224": "Centro",
                        "15232": "Centro",
                        "15476": "Centro",
                        "15500": "Centro",
                        "15646": "Centro",
                        "15740": "Centro",
                        "15762": "Centro",
                        "15763": "Centro",
                        "15764": "Centro",
                        "15814": "Centro",
                        "15837": "Centro",
                        "15861": "Centro",
                        "15022": "Oriente",
                        "15236": "Oriente",
                        "15322": "Oriente",
                        "15325": "Oriente",
                        "15380": "Oriente",
                        "15761": "Oriente",
                        "15778": "Oriente",
                        "15798": "Oriente",
                        "15047": "Sugamuxi",
                        "15226": "Sugamuxi",
                        "15272": "Sugamuxi",
                        "15296": "Sugamuxi",
                        "15362": "Sugamuxi",
                        "15464": "Sugamuxi",
                        "15466": "Sugamuxi",
                        "15491": "Sugamuxi",
                        "15542": "Sugamuxi",
                        "15759": "Sugamuxi",
                        "15806": "Sugamuxi",
                        "15820": "Sugamuxi",
                        "15822": "Sugamuxi",
                        "15051": "Ricaurte",
                        "15185": "Ricaurte",
                        "15293": "Ricaurte",
                        "15407": "Ricaurte",
                        "15469": "Ricaurte",
                        "15600": "Ricaurte",
                        "15638": "Ricaurte",
                        "15664": "Ricaurte",
                        "15686": "Ricaurte",
                        "15696": "Ricaurte",
                        "15776": "Ricaurte",
                        "15808": "Ricaurte",
                        "15816": "Ricaurte",
                        "15087": "Tundama",
                        "15114": "Tundama",
                        "15162": "Tundama",
                        "15215": "Tundama",
                        "15238": "Tundama",
                        "15276": "Tundama",
                        "15516": "Tundama",
                        "15693": "Tundama",
                        "15839": "Tundama",
                        "15090": "Lengupá",
                        "15135": "Lengupá",
                        "15455": "Lengupá",
                        "15514": "Lengupá",
                        "15660": "Lengupá",
                        "15897": "Lengupá",
                        "15092": "Valderrama",
                        "15183": "Valderrama",
                        "15368": "Valderrama",
                        "15537": "Valderrama",
                        "15755": "Valderrama",
                        "15757": "Valderrama",
                        "15790": "Valderrama",
                        "15097": "Norte",
                        "15218": "Norte",
                        "15403": "Norte",
                        "15673": "Norte",
                        "15720": "Norte",
                        "15723": "Norte",
                        "15753": "Norte",
                        "15774": "Norte",
                        "15810": "Norte",
                        "15104": "Márquez",
                        "15189": "Márquez",
                        "15367": "Márquez",
                        "15494": "Márquez",
                        "15599": "Márquez",
                        "15621": "Márquez",
                        "15804": "Márquez",
                        "15835": "Márquez",
                        "15842": "Márquez",
                        "15879": "Márquez",
                        "15106": "Occidente",
                        "15109": "Occidente",
                        "15131": "Occidente",
                        "15176": "Occidente",
                        "15212": "Occidente",
                        "15401": "Occidente",
                        "15442": "Occidente",
                        "15480": "Occidente",
                        "15507": "Occidente",
                        "15531": "Occidente",
                        "15580": "Occidente",
                        "15632": "Occidente",
                        "15676": "Occidente",
                        "15681": "Occidente",
                        "15832": "Occidente",
                        "15172": "Neira",
                        "15299": "Neira",
                        "15425": "Neira",
                        "15511": "Neira",
                        "15667": "Neira",
                        "15690": "Neira",
                        "15180": "Gutiérrez",
                        "15244": "Gutiérrez",
                        "15248": "Gutiérrez",
                        "15317": "Gutiérrez",
                        "15332": "Gutiérrez",
                        "15522": "Gutiérrez",
                        "15223": "Distrito Fronterizo",
                        "15377": "La Libertad",
                        "15518": "La Libertad",
                        "15533": "La Libertad",
                        "15550": "La Libertad",
                        "15572": "Manejo especial"
                    }
                },
                {
                    "n": "Prestadores",
                    "o": "prestadores",
                    "t": "numero"
                },
                {
                    "n": "Habitaciones",
                    "o": "habitaciones",
                    "t": "numero"
                },
                {
                    "n": "Camas",
                    "o": "camas",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 720
        },
        {
            "slug": "tur_extranjeros_departamentos",
            "nombre": "Extranjeros no residentes que llegan a cada departamento, por mes",
            "fuente": "MinCIT con datos de Migración Colombia · Extranjeros no residentes, datos.gov.co 7wm8-w5ad",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/7wm8-w5ad.json?$query=SELECT%20a_o%2C%20mes%2C%20max%28case%28mes%3D%27Ene%27%2C1%2Cmes%3D%27Feb%27%2C2%2Cmes%3D%27Mar%27%2C3%2Cmes%3D%27Abr%27%2C4%2Cmes%3D%27May%27%2C5%2Cmes%3D%27Jun%27%2C6%2Cmes%3D%27Jul%27%2C7%2Cmes%3D%27Ago%27%2C8%2Cmes%3D%27Sep%27%2C9%2Cmes%3D%27Oct%27%2C10%2Cmes%3D%27Nov%27%2C11%2Cmes%3D%27Dic%27%2C12%29%29%20AS%20mes_num%2C%20departamento%2C%20case%28starts_with%28departamento%2C%27Boyac%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cant_extranjeros_no_residentes%29%20AS%20extranjeros%2C%20sum%28case%28starts_with%28departamento%2C%27Boyac%27%29%2Ccant_extranjeros_no_residentes%2Ctrue%2C0%29%29%20AS%20extranjeros_boyaca%20GROUP%20BY%20a_o%2C%20mes%2C%20departamento%2C%20ambito%20ORDER%20BY%20a_o%2C%20mes_num%20LIMIT%2050000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "a_o",
                    "t": "anio"
                },
                {
                    "n": "Mes",
                    "o": "mes",
                    "t": "texto",
                    "valores": {
                        "Ene": "Enero",
                        "Feb": "Febrero",
                        "Mar": "Marzo",
                        "Abr": "Abril",
                        "May": "Mayo",
                        "Jun": "Junio",
                        "Jul": "Julio",
                        "Ago": "Agosto",
                        "Sep": "Septiembre",
                        "Oct": "Octubre",
                        "Nov": "Noviembre",
                        "Dic": "Diciembre"
                    }
                },
                {
                    "n": "Mes (número)",
                    "o": "mes_num",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Departamento",
                    "o": "departamento",
                    "t": "texto",
                    "valores": {
                        "AMAZONAS": "Amazonas",
                        "ANTIOQUIA": "Antioquia",
                        "ARAUCA": "Arauca",
                        "ATLANTICO": "Atlántico",
                        "BOGOTA": "Bogotá D.C.",
                        "BOLIVAR": "Bolívar",
                        "BOYACA": "Boyacá",
                        "CALDAS": "Caldas",
                        "CAQUETA": "Caquetá",
                        "CASANARE": "Casanare",
                        "CAUCA": "Cauca",
                        "CESAR": "Cesar",
                        "CHOCO": "Chocó",
                        "CORDOBA": "Córdoba",
                        "CUNDINAMARCA": "Cundinamarca",
                        "GUAINIA": "Guainía",
                        "GUAVIARE": "Guaviare",
                        "HUILA": "Huila",
                        "GUAJIRA": "La Guajira",
                        "LA GUAJIRA": "La Guajira",
                        "MAGDALENA": "Magdalena",
                        "META": "Meta",
                        "NARINO": "Nariño",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "PUTUMAYO": "Putumayo",
                        "QUINDIO": "Quindío",
                        "RISARALDA": "Risaralda",
                        "SAN ANDRES": "San Andrés y Providencia",
                        "SANTANDER": "Santander",
                        "SUCRE": "Sucre",
                        "TOLIMA": "Tolima",
                        "VALLE": "Valle del Cauca",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada",
                        "SIN ESPECIFICAR": "Sin especificar"
                    }
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Extranjeros",
                    "o": "extranjeros",
                    "t": "numero"
                },
                {
                    "n": "Extranjeros en Boyacá",
                    "o": "extranjeros_boyaca",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_extranjeros_paises",
            "nombre": "Extranjeros no residentes por país de residencia: Colombia y Boyacá",
            "fuente": "MinCIT con datos de Migración Colombia · Extranjeros no residentes, datos.gov.co 7wm8-w5ad",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/7wm8-w5ad.json?$query=SELECT%20a_o%2C%20paisoeeresidencia%2C%20sum%28cant_extranjeros_no_residentes%29%20AS%20extranjeros%2C%20sum%28case%28starts_with%28departamento%2C%27Boyac%27%29%2Ccant_extranjeros_no_residentes%2Ctrue%2C0%29%29%20AS%20extranjeros_boyaca%20GROUP%20BY%20a_o%2C%20paisoeeresidencia%20ORDER%20BY%20a_o%20LIMIT%2050000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "a_o",
                    "t": "anio"
                },
                {
                    "n": "País de residencia",
                    "o": "paisoeeresidencia",
                    "t": "texto"
                },
                {
                    "n": "Extranjeros",
                    "o": "extranjeros",
                    "t": "numero"
                },
                {
                    "n": "Extranjeros en Boyacá",
                    "o": "extranjeros_boyaca",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_extranjeros_boyaca",
            "nombre": "Extranjeros no residentes en Boyacá por ciudad de destino y país",
            "fuente": "MinCIT con datos de Migración Colombia · Extranjeros no residentes, datos.gov.co 7wm8-w5ad",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/7wm8-w5ad.json?$query=SELECT%20a_o%2C%20mes%2C%20max%28case%28mes%3D%27Ene%27%2C1%2Cmes%3D%27Feb%27%2C2%2Cmes%3D%27Mar%27%2C3%2Cmes%3D%27Abr%27%2C4%2Cmes%3D%27May%27%2C5%2Cmes%3D%27Jun%27%2C6%2Cmes%3D%27Jul%27%2C7%2Cmes%3D%27Ago%27%2C8%2Cmes%3D%27Sep%27%2C9%2Cmes%3D%27Oct%27%2C10%2Cmes%3D%27Nov%27%2C11%2Cmes%3D%27Dic%27%2C12%29%29%20AS%20mes_num%2C%20ciudad%2C%20paisoeeresidencia%2C%20sum%28cant_extranjeros_no_residentes%29%20AS%20extranjeros%20WHERE%20starts_with%28departamento%2C%27Boyac%27%29%20GROUP%20BY%20a_o%2C%20mes%2C%20ciudad%2C%20paisoeeresidencia%20ORDER%20BY%20a_o%2C%20mes_num%20LIMIT%20100000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "a_o",
                    "t": "anio"
                },
                {
                    "n": "Mes",
                    "o": "mes",
                    "t": "texto",
                    "valores": {
                        "Ene": "Enero",
                        "Feb": "Febrero",
                        "Mar": "Marzo",
                        "Abr": "Abril",
                        "May": "Mayo",
                        "Jun": "Junio",
                        "Jul": "Julio",
                        "Ago": "Agosto",
                        "Sep": "Septiembre",
                        "Oct": "Octubre",
                        "Nov": "Noviembre",
                        "Dic": "Diciembre"
                    }
                },
                {
                    "n": "Mes (número)",
                    "o": "mes_num",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Ciudad de destino",
                    "o": "ciudad",
                    "t": "texto"
                },
                {
                    "n": "País de residencia",
                    "o": "paisoeeresidencia",
                    "t": "texto"
                },
                {
                    "n": "Extranjeros",
                    "o": "extranjeros",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_peajes_ani",
            "nombre": "Tráfico vehicular en los peajes de la ANI, por peaje y mes",
            "fuente": "Agencia Nacional de Infraestructura (ANI) · Tráfico vehicular en peajes concesionados, datos.gov.co 8yi9-t44c",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/8yi9-t44c.json?$query=SELECT%20peaje%2C%20date_extract_y%28desde%29%20AS%20anio%2C%20date_extract_m%28desde%29%20AS%20mes_num%2C%20case%28%28peaje%3D%27TUTA%27%20OR%20peaje%20like%20%27ALBARRAC%25%27%20OR%20peaje%3D%27SAN%20LUIS%20DE%20GACENO%27%20OR%20peaje%20like%20%27SABOY%25%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidadtrafico%29%20AS%20vehiculos%2C%20sum%28case%28%28peaje%3D%27TUTA%27%20OR%20peaje%20like%20%27ALBARRAC%25%27%20OR%20peaje%3D%27SAN%20LUIS%20DE%20GACENO%27%20OR%20peaje%20like%20%27SABOY%25%27%29%2Ccantidadtrafico%2Ctrue%2C0%29%29%20AS%20vehiculos_boyaca%20GROUP%20BY%20peaje%2C%20anio%2C%20mes_num%2C%20ambito%20ORDER%20BY%20anio%2C%20mes_num%20LIMIT%20100000"
            },
            "columnas": [
                {
                    "n": "Peaje",
                    "o": "peaje",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Mes (número)",
                    "o": "mes_num",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Vehículos",
                    "o": "vehiculos",
                    "t": "numero"
                },
                {
                    "n": "Vehículos en Boyacá",
                    "o": "vehiculos_boyaca",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_peajes_boyaca",
            "nombre": "Tráfico en los peajes de la ANI en Boyacá, por categoría de vehículo",
            "fuente": "Agencia Nacional de Infraestructura (ANI) · Tráfico vehicular en peajes concesionados, datos.gov.co 8yi9-t44c",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/8yi9-t44c.json?$query=SELECT%20peaje%2C%20date_extract_y%28desde%29%20AS%20anio%2C%20date_extract_m%28desde%29%20AS%20mes_num%2C%20categoriatarifa%2C%20sum%28cantidadtrafico%29%20AS%20vehiculos%2C%20sum%28cantidadexentos787%29%20AS%20exentos%20WHERE%20%28peaje%3D%27TUTA%27%20OR%20peaje%20like%20%27ALBARRAC%25%27%20OR%20peaje%3D%27SAN%20LUIS%20DE%20GACENO%27%20OR%20peaje%20like%20%27SABOY%25%27%29%20GROUP%20BY%20peaje%2C%20anio%2C%20mes_num%2C%20categoriatarifa%20ORDER%20BY%20anio%2C%20mes_num%20LIMIT%20100000"
            },
            "columnas": [
                {
                    "n": "Peaje",
                    "o": "peaje",
                    "t": "texto",
                    "valores": {
                        "ALBARRAC": "Albarracín",
                        "TUTA": "Tuta",
                        "SAN LUIS DE GACENO": "San Luis de Gaceno",
                        "SABOY": "Saboyá"
                    }
                },
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Mes (número)",
                    "o": "mes_num",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Categoría de vehículo",
                    "o": "categoriatarifa",
                    "t": "texto"
                },
                {
                    "n": "Vehículos",
                    "o": "vehiculos",
                    "t": "numero"
                },
                {
                    "n": "Exentos (Ley 787)",
                    "o": "exentos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_vuelos",
            "nombre": "Pasajeros en vuelos nacionales: total del país y aeropuertos de Boyacá",
            "fuente": "Aerocivil · Transporte aéreo comercial, tráfico origen-destino, datos.gov.co gb6w-ynu4",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/gb6w-ynu4.json?$query=SELECT%20a_o%2C%20n_mero_de_mes%20AS%20mes_num%2C%20sum%28pasajeros%29%20AS%20pas%2C%20sum%28case%28%28ciudad_origen%20IN%20%28%27PAIPA%27%2C%27PUERTO%20BOYACA%27%2C%27SOGAMOSO%27%29%20OR%20ciudad_destino%20IN%20%28%27PAIPA%27%2C%27PUERTO%20BOYACA%27%2C%27SOGAMOSO%27%29%29%2Cpasajeros%2Ctrue%2C0%29%29%20AS%20pasajeros_boyaca%20WHERE%20tr_fico_n_i%3D%27N%27%20GROUP%20BY%20a_o%2C%20mes_num%20ORDER%20BY%20a_o%2C%20mes_num%20LIMIT%205000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "a_o",
                    "t": "anio"
                },
                {
                    "n": "Mes (número)",
                    "o": "mes_num",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Pasajeros nacionales",
                    "o": "pas",
                    "t": "numero"
                },
                {
                    "n": "Pasajeros en Boyacá",
                    "o": "pasajeros_boyaca",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_vuelos_boyaca",
            "nombre": "Rutas aéreas de Boyacá (Paipa): pasajeros por ciudad conectada y aerolínea",
            "fuente": "Aerocivil · Transporte aéreo comercial, tráfico origen-destino, datos.gov.co gb6w-ynu4",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/gb6w-ynu4.json?$query=SELECT%20a_o%2C%20n_mero_de_mes%20AS%20mes_num%2C%20case%28ciudad_destino%20IN%20%28%27PAIPA%27%2C%27PUERTO%20BOYACA%27%2C%27SOGAMOSO%27%29%2C%27Llegadas%20a%20Boyac%C3%A1%27%2Ctrue%2C%27Salidas%20desde%20Boyac%C3%A1%27%29%20AS%20sentido%2C%20case%28ciudad_destino%20IN%20%28%27PAIPA%27%2C%27PUERTO%20BOYACA%27%2C%27SOGAMOSO%27%29%2Cciudad_origen%2Ctrue%2Cciudad_destino%29%20AS%20ciudad%2C%20nombre%2C%20sum%28pasajeros%29%20AS%20pasajeros%20WHERE%20%28ciudad_origen%20IN%20%28%27PAIPA%27%2C%27PUERTO%20BOYACA%27%2C%27SOGAMOSO%27%29%20OR%20ciudad_destino%20IN%20%28%27PAIPA%27%2C%27PUERTO%20BOYACA%27%2C%27SOGAMOSO%27%29%29%20GROUP%20BY%20a_o%2C%20mes_num%2C%20sentido%2C%20ciudad%2C%20nombre%20ORDER%20BY%20a_o%2C%20mes_num%20LIMIT%205000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "a_o",
                    "t": "anio"
                },
                {
                    "n": "Mes (número)",
                    "o": "mes_num",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Sentido",
                    "o": "sentido",
                    "t": "texto"
                },
                {
                    "n": "Ciudad conectada",
                    "o": "ciudad",
                    "t": "texto"
                },
                {
                    "n": "Aerolínea",
                    "o": "nombre",
                    "t": "texto"
                },
                {
                    "n": "Pasajeros",
                    "o": "pasajeros",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 2160
        },
        {
            "slug": "tur_pit_encuesta",
            "nombre": "Encuesta a visitantes en los puntos de información turística (PIT)",
            "fuente": "Secretaría de Turismo de Boyacá · encuesta a visitantes en los puntos de información turística (PIT)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "TURISMO",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Punto de información",
                    "o": "PUNTO DE INFORMACIoN",
                    "t": "texto"
                },
                {
                    "n": "Mes (número)",
                    "o": "MES",
                    "t": "numero"
                },
                {
                    "n": "Mes",
                    "o": "nombre mes",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "País de procedencia",
                    "o": "PAIS DE PROCEDENCIA",
                    "t": "texto"
                },
                {
                    "n": "Residencia",
                    "o": "PAIS DE PROCEDENCIA",
                    "t": "texto",
                    "valores": {
                        "Colombia": "Residentes en Colombia",
                        "a": "Residentes en el exterior",
                        "b": "Residentes en el exterior",
                        "c": "Residentes en el exterior",
                        "d": "Residentes en el exterior",
                        "e": "Residentes en el exterior",
                        "f": "Residentes en el exterior",
                        "g": "Residentes en el exterior",
                        "h": "Residentes en el exterior",
                        "i": "Residentes en el exterior",
                        "j": "Residentes en el exterior",
                        "k": "Residentes en el exterior",
                        "l": "Residentes en el exterior",
                        "m": "Residentes en el exterior",
                        "n": "Residentes en el exterior",
                        "o": "Residentes en el exterior",
                        "p": "Residentes en el exterior",
                        "q": "Residentes en el exterior",
                        "r": "Residentes en el exterior",
                        "s": "Residentes en el exterior",
                        "t": "Residentes en el exterior",
                        "u": "Residentes en el exterior",
                        "v": "Residentes en el exterior",
                        "w": "Residentes en el exterior",
                        "x": "Residentes en el exterior",
                        "y": "Residentes en el exterior",
                        "z": "Residentes en el exterior"
                    }
                },
                {
                    "n": "Ciudad de procedencia",
                    "o": "CIUDAD DE PROCEDENCIA",
                    "t": "texto"
                },
                {
                    "n": "Destino principal",
                    "o": "CIUDAD DE DESTINO 1",
                    "t": "texto"
                },
                {
                    "n": "Código DANE destino",
                    "o": "Cod mun des 1",
                    "t": "texto"
                },
                {
                    "n": "Sexo",
                    "o": "SEXO",
                    "t": "texto"
                },
                {
                    "n": "Motivo del viaje",
                    "o": "Agrupar motivo viaje",
                    "t": "texto"
                },
                {
                    "n": "Días de permanencia",
                    "o": "TIEMPO DE PERMANENCIA EN DIAS",
                    "t": "numero"
                },
                {
                    "n": "Alojamiento",
                    "o": "agrup tipo alojamiento",
                    "t": "texto"
                },
                {
                    "n": "Transporte",
                    "o": "Agru tipo transporte",
                    "t": "texto"
                },
                {
                    "n": "Presupuesto",
                    "o": "PRESUPUESTO",
                    "t": "texto"
                },
                {
                    "n": "Orden presupuesto",
                    "o": "AGRUP PRESUPUESTO",
                    "t": "numero"
                },
                {
                    "n": "Satisfacción",
                    "o": "satisfacción",
                    "t": "texto"
                },
                {
                    "n": "Calificación de satisfacción",
                    "o": "RESULTADO SATISFACCIÓN",
                    "t": "numero"
                },
                {
                    "n": "Viajeros",
                    "o": "CANTIDAD DE VIAJEROS",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 0
        },
        {
            "slug": "tur_ema_ocupacion",
            "nombre": "Ocupación hotelera mensual por región (EMA)",
            "fuente": "DANE · Encuesta Mensual de Alojamiento (EMA), anexo mensual, cuadro 4.2",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Ocupacion EMA",
                "libro": "EMA_ocupacion_regional.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Mes",
                    "t": "texto"
                },
                {
                    "n": "Mes (número)",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Mes (número)"
                    ]
                },
                {
                    "n": "Región",
                    "o": "Región",
                    "t": "texto",
                    "valores": {
                        "Central": "Central (incluye Boyacá)",
                        "Total nacional": "Total nacional"
                    }
                },
                {
                    "n": "Ocupación",
                    "o": "Ocupación (%)",
                    "t": "numero"
                },
                {
                    "n": "Anexo",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-14 22:43:39",
            "frecuencia_h": 0
        }
    ],
    "categorias": [
        {
            "nombre": "Oferta turística",
            "slug": "oferta",
            "icono": "fa-hotel",
            "descripcion": "Prestadores de servicios turísticos inscritos en el Registro Nacional de Turismo: Boyacá frente al país y por municipio.",
            "paginas": [
                {
                    "titulo": "Boyacá en el país",
                    "slug": "boyaca-en-el-pais",
                    "descripcion": "Cuántos prestadores turísticos activos tiene Boyacá, qué parte del país representan y cuántos hay por cada 10.000 habitantes frente al promedio nacional.",
                    "nota_fuente": "Fuente: MinCIT · Registro Nacional de Turismo (API thwd-ivmp, se actualiza cada mes; el tablero la vuelve a consultar cada 30 días). Prestadores con RNT activo en el corte publicado. Comparación: participación de Boyacá en el total nacional y prestadores por 10.000 habitantes (población DANE 2026). Solo conteos agregados: el tablero no guarda nombres, NIT, direcciones, teléfonos ni correos del registro.",
                    "filtros": [
                        {
                            "col": "Categoría",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Prestadores por 10.000 hab. · Boyacá",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "subtitulo": "Todos los prestadores activos",
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Prestadores por 10.000 hab. · Colombia",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "subtitulo": "Todos los prestadores activos",
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Prestadores activos en Boyacá",
                            "ds": "tur_rnt_departamentos",
                            "medidas": [
                                {
                                    "col": "Prestadores de Boyacá",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-store",
                            "subtitulo": "Según la categoría elegida"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "tur_rnt_departamentos",
                            "medidas": [
                                {
                                    "col": "Prestadores de Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Prestadores",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Prestadores de Boyacá / total nacional"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Prestadores por 10.000 habitantes, por departamento",
                            "ds": "tur_rnt_densidad",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "xl",
                            "nota": "Boyacá resaltado. La barra indica su puesto entre los 33 departamentos (incluye Bogotá)."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Prestadores activos por departamento",
                            "ds": "tur_rnt_departamentos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "xl",
                            "nota": "Según la categoría elegida."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Participación de Boyacá en el total nacional, por categoría",
                            "ds": "tur_rnt_departamentos",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Prestadores de Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación de Boyacá",
                                    "div": "Prestadores",
                                    "factor": 100
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "ignorar": [
                                "Categoría"
                            ],
                            "nota": "Referencia: Boyacá tiene el 2,5 % de la población del país."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Prestadores de Boyacá por categoría",
                            "ds": "tur_rnt_departamentos",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Prestadores de Boyacá",
                                    "agg": "suma",
                                    "nombre": "Prestadores"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "ignorar": [
                                "Categoría"
                            ]
                        }
                    ]
                },
                {
                    "titulo": "Alojamiento y empleo",
                    "slug": "alojamiento",
                    "descripcion": "Habitaciones, camas y empleos declarados por los prestadores de alojamiento (hoteles, hostales, viviendas turísticas, glamping…): Boyacá frente al país.",
                    "nota_fuente": "Fuente: MinCIT · Registro Nacional de Turismo (API thwd-ivmp, se actualiza cada mes; el tablero la vuelve a consultar cada 30 días). Prestadores con RNT activo en el corte publicado. Comparación: participación de Boyacá en el total nacional y prestadores por 10.000 habitantes (población DANE 2026). Solo conteos agregados: el tablero no guarda nombres, NIT, direcciones, teléfonos ni correos del registro. Habitaciones, camas y empleados son los que declara cada prestador al inscribirse o renovar.",
                    "filtros": [
                        {
                            "col": "Subcategoría",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Habitaciones por 10.000 hab. · Boyacá",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Habitaciones",
                                    "agg": "razon",
                                    "nombre": "Habitaciones por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Habitaciones por 10.000 hab. · Colombia",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Habitaciones",
                                    "agg": "razon",
                                    "nombre": "Habitaciones por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Camas por 10.000 hab. · Boyacá",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Camas",
                                    "agg": "razon",
                                    "nombre": "Camas por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Camas por 10.000 hab. · Colombia",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Camas",
                                    "agg": "razon",
                                    "nombre": "Camas por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Habitaciones en Boyacá",
                            "ds": "tur_rnt_departamentos",
                            "medidas": [
                                {
                                    "col": "Habitaciones de Boyacá",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "Establecimientos de alojamiento",
                                        "Viviendas turísticas",
                                        "Otros hospedajes no permanentes"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-bed"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación en las habitaciones del país",
                            "ds": "tur_rnt_departamentos",
                            "medidas": [
                                {
                                    "col": "Habitaciones de Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Habitaciones",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "Establecimientos de alojamiento",
                                        "Viviendas turísticas",
                                        "Otros hospedajes no permanentes"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-chart-pie"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación en el empleo turístico del país",
                            "ds": "tur_rnt_departamentos",
                            "medidas": [
                                {
                                    "col": "Empleados de Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Empleados",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-people-group",
                            "ignorar": [
                                "Subcategoría"
                            ],
                            "subtitulo": "Empleados declarados por todos los prestadores"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Habitaciones por 10.000 habitantes, por departamento",
                            "ds": "tur_rnt_densidad",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Habitaciones",
                                    "agg": "razon",
                                    "nombre": "Habitaciones por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "xl"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Habitaciones de Boyacá por tipo de alojamiento",
                            "ds": "tur_rnt_departamentos",
                            "x": "Subcategoría",
                            "medidas": [
                                {
                                    "col": "Habitaciones de Boyacá",
                                    "agg": "suma",
                                    "nombre": "Habitaciones"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "Establecimientos de alojamiento",
                                        "Viviendas turísticas",
                                        "Otros hospedajes no permanentes"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 12,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Participación de Boyacá en las habitaciones del país, por tipo",
                            "ds": "tur_rnt_departamentos",
                            "x": "Subcategoría",
                            "medidas": [
                                {
                                    "col": "Habitaciones de Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación de Boyacá",
                                    "div": "Habitaciones",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "Establecimientos de alojamiento",
                                        "Viviendas turísticas",
                                        "Otros hospedajes no permanentes"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 12,
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "m",
                            "nota": "Tipos de alojamiento con habitaciones declaradas."
                        }
                    ]
                },
                {
                    "titulo": "Oferta por municipio",
                    "slug": "municipios",
                    "descripcion": "Dónde se concentra la oferta turística de Boyacá: prestadores por municipio y por cada 10.000 habitantes. Haga clic en un municipio o en una categoría para filtrar.",
                    "nota_fuente": "Fuente: MinCIT · Registro Nacional de Turismo (API thwd-ivmp, se actualiza cada mes; el tablero la vuelve a consultar cada 30 días). Prestadores con RNT activo en el corte publicado. Comparación: participación de Boyacá en el total nacional y prestadores por 10.000 habitantes (población DANE 2026). Solo conteos agregados: el tablero no guarda nombres, NIT, direcciones, teléfonos ni correos del registro. Tasa municipal con la población DANE 2026 de cada municipio; la referencia nacional es la tasa de Colombia.",
                    "filtros": [
                        {
                            "col": "Categoría",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Provincia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Municipio",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Prestadores activos",
                            "ds": "tur_rnt_municipios",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-store"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con prestadores",
                            "ds": "tur_rnt_municipios",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-map-location-dot",
                            "subtitulo": "De 123"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Prestadores por 10.000 hab. · Boyacá",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Prestadores por 10.000 hab. · Colombia",
                            "ds": "tur_rnt_densidad",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag",
                            "subtitulo": "Referencia nacional"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Prestadores activos por municipio",
                            "ds": "tur_rnt_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Prestadores por 10.000 habitantes",
                            "ds": "tur_rnt_municipios_densidad",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Todas las categorías. Compárelo con la tasa nacional de la tarjeta de arriba."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con más prestadores",
                            "ds": "tur_rnt_municipios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con más prestadores por 10.000 hab.",
                            "ds": "tur_rnt_municipios_densidad",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "razon",
                                    "nombre": "Prestadores por 10.000 hab.",
                                    "div": "Población 2026",
                                    "factor": 10000
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "l"
                        },
                        {
                            "tipo": "treemap",
                            "titulo": "Prestadores por categoría",
                            "ds": "tur_rnt_municipios",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Prestadores",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "l"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Prestadores, habitaciones y camas por municipio y subcategoría",
                            "ds": "tur_rnt_municipios",
                            "columnas": [
                                "Provincia",
                                "Municipio",
                                "Categoría",
                                "Subcategoría",
                                "Prestadores",
                                "Habitaciones",
                                "Camas",
                                "Empleados"
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Visitantes extranjeros",
            "slug": "extranjeros",
            "icono": "fa-earth-americas",
            "descripcion": "Extranjeros no residentes que llegan a Boyacá, frente al total del país: tendencia, participación, ciudades y países de origen.",
            "paginas": [
                {
                    "titulo": "Boyacá frente al país",
                    "slug": "boyaca-pais",
                    "descripcion": "Llegadas de extranjeros no residentes a Boyacá y al país, y la parte que corresponde a Boyacá. Elija años o meses para comparar.",
                    "nota_fuente": "Fuente: MinCIT con datos de Migración Colombia · Extranjeros no residentes (API 7wm8-w5ad; se publica por trimestres, el tablero la consulta cada 90 días). Cuenta a los extranjeros no residentes según el departamento y la ciudad de hospedaje que declaran al entrar al país. Comparación: participación de Boyacá en el total nacional. El año en curso está incompleto: compare meses o años cerrados.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Mes",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Extranjeros en Boyacá · último mes",
                            "ds": "tur_extranjeros_departamentos",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Periodo",
                            "mejor": "mayor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Extranjeros en Colombia · último mes",
                            "ds": "tur_extranjeros_departamentos",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Periodo",
                            "mejor": "mayor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá · último mes",
                            "ds": "tur_extranjeros_departamentos",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Extranjeros",
                                    "factor": 100
                                }
                            ],
                            "comparar": "Periodo",
                            "mejor": "mayor",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá · periodo elegido",
                            "ds": "tur_extranjeros_departamentos",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Extranjeros",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Suma de los meses elegidos"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Extranjeros que llegan a Boyacá por año",
                            "ds": "tur_extranjeros_departamentos",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Boyacá"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Participación de Boyacá en las llegadas del país (%)",
                            "ds": "tur_extranjeros_departamentos",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Boyacá / Colombia",
                                    "div": "Extranjeros",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Llegadas mensuales a Boyacá",
                            "ds": "tur_extranjeros_departamentos",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Boyacá"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "nota": "Estacionalidad de Boyacá: picos en enero, junio-julio y diciembre."
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Llegadas mensuales al país",
                            "ds": "tur_extranjeros_departamentos",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma",
                                    "nombre": "Colombia"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Departamentos que más extranjeros reciben",
                            "ds": "tur_extranjeros_departamentos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "xl",
                            "nota": "Boyacá resaltado; su barra muestra el puesto entre los departamentos en el periodo elegido."
                        }
                    ]
                },
                {
                    "titulo": "Ciudades y países de origen",
                    "slug": "ciudades-paises",
                    "descripcion": "A qué ciudades de Boyacá llegan los extranjeros y de qué países vienen, comparado con la mezcla de países del total nacional.",
                    "nota_fuente": "Fuente: MinCIT con datos de Migración Colombia · Extranjeros no residentes (API 7wm8-w5ad; se publica por trimestres, el tablero la consulta cada 90 días). Cuenta a los extranjeros no residentes según el departamento y la ciudad de hospedaje que declaran al entrar al país. Comparación: participación de Boyacá en el total nacional. El año en curso está incompleto: compare meses o años cerrados. Ciudad: la de hospedaje declarada en Migración.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "País de residencia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Extranjeros en Boyacá",
                            "ds": "tur_extranjeros_boyaca",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "subtitulo": "Periodo y país elegidos"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Ciudades de Boyacá con llegadas",
                            "ds": "tur_extranjeros_boyaca",
                            "medidas": [
                                {
                                    "col": "Ciudad de destino",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-city"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Países de residencia",
                            "ds": "tur_extranjeros_boyaca",
                            "medidas": [
                                {
                                    "col": "País de residencia",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-globe"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Llegadas por ciudad de destino",
                            "ds": "tur_extranjeros_boyaca",
                            "x": "Ciudad de destino",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ciudades de destino en Boyacá",
                            "ds": "tur_extranjeros_boyaca",
                            "x": "Ciudad de destino",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Países de residencia · Boyacá",
                            "ds": "tur_extranjeros_paises",
                            "x": "País de residencia",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Boyacá"
                                }
                            ],
                            "top": 8,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Países de residencia · Colombia",
                            "ds": "tur_extranjeros_paises",
                            "x": "País de residencia",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma",
                                    "nombre": "Colombia"
                                }
                            ],
                            "top": 8,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Participación de Boyacá en los visitantes de cada país",
                            "ds": "tur_extranjeros_paises",
                            "x": "País de residencia",
                            "medidas": [
                                {
                                    "col": "Extranjeros en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Boyacá / Colombia",
                                    "div": "Extranjeros",
                                    "factor": 100
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Solo los 15 países con mayor participación; los de muy pocos viajeros pueden dar porcentajes altos."
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Llegadas a Boyacá por año, principales países",
                            "ds": "tur_extranjeros_boyaca",
                            "x": "Año",
                            "serie": "País de residencia",
                            "top_series": 6,
                            "medidas": [
                                {
                                    "col": "Extranjeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Conectividad y movilidad",
            "slug": "conectividad",
            "icono": "fa-route",
            "descripcion": "Cómo se llega a Boyacá: tráfico en los peajes de la ANI y vuelos comerciales, siempre frente al total nacional.",
            "paginas": [
                {
                    "titulo": "Peajes de la ANI",
                    "slug": "peajes",
                    "descripcion": "Vehículos que pasan por los peajes concesionados de la ANI en Boyacá (Tuta, Albarracín, San Luis de Gaceno y, hasta 2017, Saboyá) y su peso en el tráfico de todos los peajes de la ANI.",
                    "nota_fuente": "Fuente: ANI · Tráfico vehicular en peajes (API 8yi9-t44c; se actualiza por semestres, el tablero la consulta cada 90 días). Comparación: participación de los peajes de Boyacá en el tráfico de los 162 peajes de la ANI. Los peajes del INVÍAS (no concesionados) no están en esta fuente. San Luis de Gaceno reporta desde noviembre de 2023.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Peaje",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Vehículos en peajes de Boyacá · último mes",
                            "ds": "tur_peajes_ani",
                            "medidas": [
                                {
                                    "col": "Vehículos en Boyacá",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-car-side"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Vehículos en todos los peajes ANI · último mes",
                            "ds": "tur_peajes_ani",
                            "medidas": [
                                {
                                    "col": "Vehículos",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá · último mes",
                            "ds": "tur_peajes_ani",
                            "medidas": [
                                {
                                    "col": "Vehículos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Vehículos",
                                    "factor": 100
                                }
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-chart-pie"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Vehículos por año en los peajes de Boyacá",
                            "ds": "tur_peajes_boyaca",
                            "x": "Año",
                            "serie": "Peaje",
                            "medidas": [
                                {
                                    "col": "Vehículos",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Participación de Boyacá en el tráfico de la ANI (%)",
                            "ds": "tur_peajes_ani",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Vehículos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Boyacá / total ANI",
                                    "div": "Vehículos",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "area",
                            "titulo": "Tráfico mensual en los peajes de Boyacá",
                            "ds": "tur_peajes_boyaca",
                            "x": "Periodo",
                            "serie": "Peaje",
                            "medidas": [
                                {
                                    "col": "Vehículos",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "m",
                            "nota": "Áreas apiladas: la altura total es el tráfico de los peajes de la ANI en Boyacá. Saboyá operó hasta 2017 y San Luis de Gaceno desde noviembre de 2023. Los picos de enero, junio-julio y diciembre marcan las temporadas de viaje."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Vehículos por categoría de tarifa",
                            "ds": "tur_peajes_boyaca",
                            "x": "Categoría de vehículo",
                            "medidas": [
                                {
                                    "col": "Vehículos",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Peajes de la ANI con más tráfico",
                            "ds": "tur_peajes_ani",
                            "x": "Peaje",
                            "medidas": [
                                {
                                    "col": "Vehículos",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 25,
                            "resaltar": "TUTA",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Tuta resaltado."
                        }
                    ]
                },
                {
                    "titulo": "Vuelos",
                    "slug": "vuelos",
                    "descripcion": "Pasajeros de vuelos nacionales con origen o destino en Boyacá (aeropuerto Juan José Rondón de Paipa) frente al total de pasajeros nacionales del país.",
                    "nota_fuente": "Fuente: Aerocivil · tráfico origen-destino (API gb6w-ynu4; trimestral, el tablero la consulta cada 90 días), vuelos nacionales desde 2020. Comparación: participación de Boyacá en los pasajeros nacionales. Sogamoso no registra vuelos comerciales en la fuente desde 2020; Puerto Boyacá, un vuelo en 2021.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Sentido",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Aerolínea",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Pasajeros en Boyacá",
                            "ds": "tur_vuelos",
                            "medidas": [
                                {
                                    "col": "Pasajeros en Boyacá",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-plane",
                            "subtitulo": "Llegadas y salidas, periodo elegido"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Pasajeros nacionales del país",
                            "ds": "tur_vuelos",
                            "medidas": [
                                {
                                    "col": "Pasajeros nacionales",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "subtitulo": "Periodo elegido"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá",
                            "ds": "tur_vuelos",
                            "medidas": [
                                {
                                    "col": "Pasajeros en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Pasajeros nacionales",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 3,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-chart-pie"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Pasajeros de Boyacá por año y sentido",
                            "ds": "tur_vuelos_boyaca",
                            "x": "Año",
                            "serie": "Sentido",
                            "medidas": [
                                {
                                    "col": "Pasajeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Participación de Boyacá en los pasajeros nacionales (%)",
                            "ds": "tur_vuelos",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Pasajeros en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Boyacá / Colombia",
                                    "div": "Pasajeros nacionales",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 3,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Pasajeros por mes en Boyacá",
                            "ds": "tur_vuelos_boyaca",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Pasajeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ciudades conectadas con Boyacá",
                            "ds": "tur_vuelos_boyaca",
                            "x": "Ciudad conectada",
                            "medidas": [
                                {
                                    "col": "Pasajeros",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Aerolíneas",
                            "ds": "tur_vuelos_boyaca",
                            "x": "Aerolínea",
                            "medidas": [
                                {
                                    "col": "Pasajeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Perfil del visitante",
            "slug": "perfil",
            "icono": "fa-person-walking-luggage",
            "descripcion": "Quién visita Boyacá, de dónde viene, a qué viene y qué tan satisfecho se va, según la encuesta en los puntos de información turística.",
            "paginas": [
                {
                    "titulo": "Quién nos visita",
                    "slug": "quien",
                    "descripcion": "Procedencia, destino y sexo de los visitantes atendidos en los puntos de información turística. Haga clic en una barra para filtrar el resto.",
                    "nota_fuente": "Fuente: Secretaría de Turismo de Boyacá · encuesta en los puntos de información turística, 2022 a 2024 (hoja TURISMO de la base del Observatorio Económico; la versión en datos.gov.co, vaev-r5if, solo trae 2023 y 2024). Se actualiza subiendo el Excel en el CMS. Una fila = una encuesta; «viajeros» suma el grupo declarado. No hay una encuesta nacional equivalente: la comparación con el país está en «Visitantes extranjeros» (Migración) y «Ocupación hotelera» (DANE).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Mes",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Punto de información",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Residencia",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Destino principal",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Encuestas",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-clipboard-list"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Viajeros representados",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Viajeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-people-group"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Permanencia promedio",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Días de permanencia",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " días"
                            },
                            "ancho": 3,
                            "icono": "fa-bed"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Satisfacción promedio",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Calificación de satisfacción",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " / 10"
                            },
                            "ancho": 3,
                            "icono": "fa-face-smile"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Residentes en Colombia y en el exterior",
                            "ds": "tur_pit_encuesta",
                            "x": "Residencia",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "nota": "Compárelo con las llegadas de extranjeros de Migración (categoría «Visitantes extranjeros»)."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "País de procedencia (exterior)",
                            "ds": "tur_pit_encuesta",
                            "x": "País de procedencia",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Residencia",
                                    "val": [
                                        "Residentes en el exterior"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 10,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ciudad de procedencia",
                            "ds": "tur_pit_encuesta",
                            "x": "Ciudad de procedencia",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden": "desc",
                            "top": 10,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Destinos en el mapa de Boyacá",
                            "ds": "tur_pit_encuesta",
                            "x": "Código DANE destino",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipio de destino principal",
                            "ds": "tur_pit_encuesta",
                            "x": "Destino principal",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Sexo del encuestado",
                            "ds": "tur_pit_encuesta",
                            "x": "Sexo",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Encuestas por punto de información",
                            "ds": "tur_pit_encuesta",
                            "x": "Punto de información",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 8
                        }
                    ]
                },
                {
                    "titulo": "Viaje y satisfacción",
                    "slug": "viaje",
                    "descripcion": "Motivo del viaje, alojamiento, transporte, presupuesto y satisfacción de los visitantes.",
                    "nota_fuente": "Fuente: Secretaría de Turismo de Boyacá · encuesta en los puntos de información turística, 2022 a 2024 (hoja TURISMO de la base del Observatorio Económico; la versión en datos.gov.co, vaev-r5if, solo trae 2023 y 2024). Se actualiza subiendo el Excel en el CMS. Una fila = una encuesta; «viajeros» suma el grupo declarado. No hay una encuesta nacional equivalente: la comparación con el país está en «Visitantes extranjeros» (Migración) y «Ocupación hotelera» (DANE).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Mes",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Punto de información",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Residencia",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Destino principal",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Encuestas",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-clipboard-list"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Viajeros representados",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Viajeros",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-people-group"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Permanencia promedio",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Días de permanencia",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " días"
                            },
                            "ancho": 3,
                            "icono": "fa-bed"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Satisfacción promedio",
                            "ds": "tur_pit_encuesta",
                            "medidas": [
                                {
                                    "col": "Calificación de satisfacción",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " / 10"
                            },
                            "ancho": 3,
                            "icono": "fa-face-smile"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Motivo del viaje",
                            "ds": "tur_pit_encuesta",
                            "x": "Motivo del viaje",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Tipo de alojamiento",
                            "ds": "tur_pit_encuesta",
                            "x": "Alojamiento",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Medio de transporte",
                            "ds": "tur_pit_encuesta",
                            "x": "Transporte",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Presupuesto del viaje",
                            "ds": "tur_pit_encuesta",
                            "x": "Presupuesto",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden_col": "Orden presupuesto",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Calificación de satisfacción",
                            "ds": "tur_pit_encuesta",
                            "x": "Satisfacción",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden_col": "Calificación de satisfacción",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Permanencia promedio según residencia",
                            "ds": "tur_pit_encuesta",
                            "x": "Residencia",
                            "medidas": [
                                {
                                    "col": "Días de permanencia",
                                    "agg": "promedio",
                                    "nombre": "Días"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " días"
                            },
                            "etiquetas": true,
                            "ancho": 4
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Encuestas por mes",
                            "ds": "tur_pit_encuesta",
                            "x": "Mes",
                            "serie": "Año",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Encuestas"
                                }
                            ],
                            "orden_col": "Mes (número)",
                            "ignorar": [
                                "Mes"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 8
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Ocupación hotelera",
            "slug": "ocupacion",
            "icono": "fa-bed",
            "descripcion": "Porcentaje de ocupación de los hoteles: región Central (Boyacá, Cundinamarca, Huila y Tolima) frente al total nacional.",
            "paginas": [
                {
                    "titulo": "Ocupación hotelera",
                    "slug": "ocupacion-hotelera",
                    "descripcion": "Porcentaje de habitaciones ocupadas cada mes. El DANE no publica Boyacá por separado: la cifra más cercana es la de la región Central, que lo incluye junto con Cundinamarca, Huila y Tolima.",
                    "nota_fuente": "Fuente: DANE · Encuesta Mensual de Alojamiento (EMA), anexo mensual, cuadro 4.2, desde enero de 2019 (el último año es preliminar). Sin API: el anexo se baja con scripts/turismo_ema_ocupacion.py y se sube en el CMS cada mes. Comparación: región Central frente al total nacional; Boyacá no se publica aparte.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Región",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Región Central (incluye Boyacá) · último mes",
                            "ds": "tur_ema_ocupacion",
                            "medidas": [
                                {
                                    "col": "Ocupación",
                                    "agg": "promedio",
                                    "nombre": "Ocupación"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Región",
                                    "val": [
                                        "Central (incluye Boyacá)"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Región"
                            ],
                            "comparar": "Periodo",
                            "mejor": "mayor",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional · último mes",
                            "ds": "tur_ema_ocupacion",
                            "medidas": [
                                {
                                    "col": "Ocupación",
                                    "agg": "promedio",
                                    "nombre": "Ocupación"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Región",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Región"
                            ],
                            "comparar": "Periodo",
                            "mejor": "mayor",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Promedio de los meses elegidos · región Central",
                            "ds": "tur_ema_ocupacion",
                            "medidas": [
                                {
                                    "col": "Ocupación",
                                    "agg": "promedio",
                                    "nombre": "Ocupación"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Región",
                                    "val": [
                                        "Central (incluye Boyacá)"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Región"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-calendar"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Ocupación mensual: región Central y total nacional",
                            "ds": "tur_ema_ocupacion",
                            "x": "Periodo",
                            "serie": "Región",
                            "medidas": [
                                {
                                    "col": "Ocupación",
                                    "agg": "promedio",
                                    "nombre": "Ocupación"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Región",
                                    "val": [
                                        "Central (incluye Boyacá)",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Región"
                            ],
                            "resaltar": "Central (incluye Boyacá)",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "m",
                            "nota": "La caída de 2020 es el cierre por la pandemia."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Ocupación promedio por año",
                            "ds": "tur_ema_ocupacion",
                            "x": "Año",
                            "serie": "Región",
                            "medidas": [
                                {
                                    "col": "Ocupación",
                                    "agg": "promedio",
                                    "nombre": "Ocupación"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Región",
                                    "val": [
                                        "Central (incluye Boyacá)",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Región"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "Promedio simple de los meses publicados de cada año."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ocupación promedio por región",
                            "ds": "tur_ema_ocupacion",
                            "x": "Región",
                            "medidas": [
                                {
                                    "col": "Ocupación",
                                    "agg": "promedio",
                                    "nombre": "Ocupación"
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Central (incluye Boyacá)",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Promedio de los meses elegidos."
                        }
                    ]
                }
            ]
        }
    ]
}