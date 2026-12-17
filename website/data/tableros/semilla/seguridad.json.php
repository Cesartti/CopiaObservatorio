<?php http_response_code(404); exit; __halt_compiler();
{
    "tablero": {
        "titulo": "Tablero de datos del Observatorio de Seguridad y Convivencia Ciudadana",
        "descripcion": "Vida e integridad, violencias contra mujeres y familias, delitos, convivencia, justicia, capacidad institucional, percepción ciudadana y Plan Decenal 2026-2036, con Boyacá frente a Colombia siempre que el dato lo permite.",
        "activo": 0,
        "en_micrositio": 0
    },
    "datasets": [
        {
            "slug": "seguridad_homicidios_deptos",
            "nombre": "Homicidios por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Homicidio · datos.gov.co m8fd-ahd9. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/m8fd-ahd9.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_homicidios_municipios",
            "nombre": "Homicidios en los municipios de Boyacá",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Homicidio · datos.gov.co m8fd-ahd9. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/m8fd-ahd9.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20cod_muni%2C%20sum%28cantidad%29%20AS%20casos%2C%20max%28case%28cod_muni%3D%2715001%27%2C190498%2Ccod_muni%3D%2715022%27%2C2097%2Ccod_muni%3D%2715047%27%2C16780%2Ccod_muni%3D%2715051%27%2C6448%2Ccod_muni%3D%2715087%27%2C8137%2Ccod_muni%3D%2715090%27%2C1722%2Ccod_muni%3D%2715092%27%2C2105%2Ccod_muni%3D%2715097%27%2C5523%2Ccod_muni%3D%2715104%27%2C5556%2Ccod_muni%3D%2715106%27%2C2360%2Ccod_muni%3D%2715109%27%2C4772%2Ccod_muni%3D%2715114%27%2C1233%2Ccod_muni%3D%2715131%27%2C3391%2Ccod_muni%3D%2715135%27%2C3343%2Ccod_muni%3D%2715162%27%2C4024%2Ccod_muni%3D%2715172%27%2C3467%2Ccod_muni%3D%2715176%27%2C61804%2Ccod_muni%3D%2715180%27%2C4279%2Ccod_muni%3D%2715183%27%2C8544%2Ccod_muni%3D%2715185%27%2C6346%2Ccod_muni%3D%2715187%27%2C3052%2Ccod_muni%3D%2715189%27%2C5044%2Ccod_muni%3D%2715204%27%2C14306%2Ccod_muni%3D%2715212%27%2C3914%2Ccod_muni%3D%2715215%27%2C2729%2Ccod_muni%3D%2715218%27%2C2992%2Ccod_muni%3D%2715223%27%2C11494%2Ccod_muni%3D%2715224%27%2C4084%2Ccod_muni%3D%2715226%27%2C1957%2Ccod_muni%3D%2715232%27%2C5119%2Ccod_muni%3D%2715236%27%2C2696%2Ccod_muni%3D%2715238%27%2C135198%2Ccod_muni%3D%2715244%27%2C4534%2Ccod_muni%3D%2715248%27%2C3292%2Ccod_muni%3D%2715272%27%2C7337%2Ccod_muni%3D%2715276%27%2C3507%2Ccod_muni%3D%2715293%27%2C3018%2Ccod_muni%3D%2715296%27%2C5271%2Ccod_muni%3D%2715299%27%2C19755%2Ccod_muni%3D%2715317%27%2C1987%2Ccod_muni%3D%2715322%27%2C11741%2Ccod_muni%3D%2715325%27%2C3605%2Ccod_muni%3D%2715332%27%2C4605%2Ccod_muni%3D%2715362%27%2C2142%2Ccod_muni%3D%2715367%27%2C7889%2Ccod_muni%3D%2715368%27%2C4251%2Ccod_muni%3D%2715377%27%2C3796%2Ccod_muni%3D%2715380%27%2C2906%2Ccod_muni%3D%2715401%27%2C1216%2Ccod_muni%3D%2715403%27%2C3276%2Ccod_muni%3D%2715407%27%2C17941%2Ccod_muni%3D%2715425%27%2C5441%2Ccod_muni%3D%2715442%27%2C6192%2Ccod_muni%3D%2715455%27%2C9662%2Ccod_muni%3D%2715464%27%2C5027%2Ccod_muni%3D%2715466%27%2C4582%2Ccod_muni%3D%2715469%27%2C24792%2Ccod_muni%3D%2715476%27%2C6124%2Ccod_muni%3D%2715480%27%2C9290%2Ccod_muni%3D%2715491%27%2C17635%2Ccod_muni%3D%2715494%27%2C5599%2Ccod_muni%3D%2715500%27%2C3101%2Ccod_muni%3D%2715507%27%2C8778%2Ccod_muni%3D%2715511%27%2C2642%2Ccod_muni%3D%2715514%27%2C3542%2Ccod_muni%3D%2715516%27%2C37096%2Ccod_muni%3D%2715518%27%2C2585%2Ccod_muni%3D%2715522%27%2C1852%2Ccod_muni%3D%2715531%27%2C7772%2Ccod_muni%3D%2715533%27%2C2832%2Ccod_muni%3D%2715537%27%2C4597%2Ccod_muni%3D%2715542%27%2C7324%2Ccod_muni%3D%2715550%27%2C1903%2Ccod_muni%3D%2715572%27%2C51582%2Ccod_muni%3D%2715580%27%2C5358%2Ccod_muni%3D%2715599%27%2C10847%2Ccod_muni%3D%2715600%27%2C8688%2Ccod_muni%3D%2715621%27%2C2585%2Ccod_muni%3D%2715632%27%2C14899%2Ccod_muni%3D%2715638%27%2C6023%2Ccod_muni%3D%2715646%27%2C20207%2Ccod_muni%3D%2715660%27%2C1818%2Ccod_muni%3D%2715664%27%2C5422%2Ccod_muni%3D%2715667%27%2C5963%2Ccod_muni%3D%2715673%27%2C3647%2Ccod_muni%3D%2715676%27%2C3261%2Ccod_muni%3D%2715681%27%2C7216%2Ccod_muni%3D%2715686%27%2C8307%2Ccod_muni%3D%2715690%27%2C3805%2Ccod_muni%3D%2715693%27%2C14390%2Ccod_muni%3D%2715696%27%2C3467%2Ccod_muni%3D%2715720%27%2C2366%2Ccod_muni%3D%2715723%27%2C1177%2Ccod_muni%3D%2715740%27%2C7335%2Ccod_muni%3D%2715753%27%2C9687%2Ccod_muni%3D%2715755%27%2C7835%2Ccod_muni%3D%2715757%27%2C8669%2Ccod_muni%3D%2715759%27%2C140193%2Ccod_muni%3D%2715761%27%2C3120%2Ccod_muni%3D%2715762%27%2C3312%2Ccod_muni%3D%2715763%27%2C8943%2Ccod_muni%3D%2715764%27%2C6547%2Ccod_muni%3D%2715774%27%2C2909%2Ccod_muni%3D%2715776%27%2C6714%2Ccod_muni%3D%2715778%27%2C4619%2Ccod_muni%3D%2715790%27%2C6347%2Ccod_muni%3D%2715798%27%2C4163%2Ccod_muni%3D%2715804%27%2C9865%2Ccod_muni%3D%2715806%27%2C14327%2Ccod_muni%3D%2715808%27%2C3586%2Ccod_muni%3D%2715810%27%2C3575%2Ccod_muni%3D%2715814%27%2C9621%2Ccod_muni%3D%2715816%27%2C4699%2Ccod_muni%3D%2715820%27%2C3944%2Ccod_muni%3D%2715822%27%2C5669%2Ccod_muni%3D%2715832%27%2C1668%2Ccod_muni%3D%2715835%27%2C6658%2Ccod_muni%3D%2715837%27%2C9083%2Ccod_muni%3D%2715839%27%2C2220%2Ccod_muni%3D%2715842%27%2C8193%2Ccod_muni%3D%2715861%27%2C17330%2Ccod_muni%3D%2715879%27%2C3075%2Ccod_muni%3D%2715897%27%2C5025%2Ctrue%2C0%29%29%20AS%20poblacion%20WHERE%20cod_depto%3D%2715%27%20GROUP%20BY%20anio%2C%20cod_muni%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "cod_muni",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod_muni",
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
                    "o": "cod_muni",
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_homicidios_perfil",
            "nombre": "Homicidios por sexo y arma o medio: Boyacá y resto del país",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Homicidio · datos.gov.co m8fd-ahd9. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/m8fd-ahd9.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sexo%2C%20arma_medio%2C%20sum%28cantidad%29%20AS%20casos%20GROUP%20BY%20anio%2C%20ambito%2C%20sexo%2C%20arma_medio%20ORDER%20BY%20anio%20LIMIT%2020000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Sexo",
                    "o": "sexo",
                    "t": "texto",
                    "valores": {
                        "MASC": "Hombre",
                        "HOMBRE": "Hombre",
                        "FEMEN": "Mujer",
                        "MUJER": "Mujer",
                        "NO REPORT": "Sin dato",
                        "NO APLICA": "Sin dato",
                        "SIN": "Sin dato",
                        "-": "Sin dato",
                        "INTERSEX": "Intersexual",
                        "INDETERMINADO": "Sin dato"
                    }
                },
                {
                    "n": "Arma o medio",
                    "o": "arma_medio",
                    "t": "texto"
                },
                {
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_ml_homicidios",
            "nombre": "Presuntos homicidios (Medicina Legal) por departamento, sexo y ciclo vital",
            "fuente": "Instituto Nacional de Medicina Legal y Ciencias Forenses · Presuntos homicidios 2015-2024, cifras definitivas · datos.gov.co vtub-3de2",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/vtub-3de2.json?$query=SELECT%20a_o_del_hecho%20AS%20anio%2C%20departamento_del_hecho_dane%20AS%20departamento%2C%20case%28starts_with%28departamento_del_hecho_dane%2C%27Boyac%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sexo_de_la_victima%20AS%20sexo%2C%20ciclo_vital%2C%20count%28%2A%29%20AS%20casos%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%2C%20sexo%2C%20ciclo_vital%20ORDER%20BY%20anio%20LIMIT%2050000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Sexo",
                    "o": "sexo",
                    "t": "texto",
                    "valores": {
                        "MASC": "Hombre",
                        "HOMBRE": "Hombre",
                        "FEMEN": "Mujer",
                        "MUJER": "Mujer",
                        "NO REPORT": "Sin dato",
                        "NO APLICA": "Sin dato",
                        "SIN": "Sin dato",
                        "-": "Sin dato",
                        "INTERSEX": "Intersexual",
                        "INDETERMINADO": "Sin dato"
                    }
                },
                {
                    "n": "Ciclo vital",
                    "o": "ciclo_vital",
                    "t": "texto",
                    "valores": {
                        "(00 A 05)": "Primera infancia (0 a 5)",
                        "PRIMERA INFANCIA": "Primera infancia (0 a 5)",
                        "(06 A 11)": "Infancia (6 a 11)",
                        "INFANCIA": "Infancia (6 a 11)",
                        "(12 A 17)": "Adolescencia (12 a 17)",
                        "ADOLESCENCIA": "Adolescencia (12 a 17)",
                        "(18 A 28)": "Juventud (18 a 28)",
                        "JUVENTUD": "Juventud (18 a 28)",
                        "(29 A 59)": "Adultez (29 a 59)",
                        "(MAS DE 60)": "Persona mayor (60 y más)",
                        "ADULTEZ": "Adultez (29 a 59)",
                        "PERSONA MAYOR": "Persona mayor (60 y más)",
                        "(60": "Persona mayor (60 y más)",
                        "SIN": "Sin dato",
                        "POR DETERMINAR": "Sin dato"
                    }
                },
                {
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_ml_lesiones",
            "nombre": "Lesiones no fatales de causa externa (Medicina Legal) por contexto y sexo",
            "fuente": "Instituto Nacional de Medicina Legal y Ciencias Forenses · Lesiones no fatales de causa externa, cifras preliminares · datos.gov.co 79dd-d24f",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/79dd-d24f.json?$query=SELECT%20a_o_del_hecho%20AS%20anio%2C%20departamento_del_hecho_dane%20AS%20departamento%2C%20case%28starts_with%28departamento_del_hecho_dane%2C%27Boyac%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20contexto_de_violencia%20AS%20contexto%2C%20sexo_de_la_victima%20AS%20sexo%2C%20count%28%2A%29%20AS%20casos%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%2C%20contexto%2C%20sexo%20ORDER%20BY%20anio%20LIMIT%2050000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Contexto",
                    "o": "contexto",
                    "t": "texto",
                    "valores": {
                        "1 ": "Violencia interpersonal",
                        "2 ": "Presunto delito sexual",
                        "3 ": "Violencia intrafamiliar contra niños, niñas y adolescentes",
                        "4 ": "Violencia entre otros familiares",
                        "5 ": "Violencia intrafamiliar contra la persona mayor",
                        "6 ": "Violencia de pareja",
                        "7 ": "Eventos de transporte",
                        "8 ": "Lesiones accidentales"
                    }
                },
                {
                    "n": "Sexo",
                    "o": "sexo",
                    "t": "texto",
                    "valores": {
                        "MASC": "Hombre",
                        "HOMBRE": "Hombre",
                        "FEMEN": "Mujer",
                        "MUJER": "Mujer",
                        "NO REPORT": "Sin dato",
                        "NO APLICA": "Sin dato",
                        "SIN": "Sin dato",
                        "-": "Sin dato",
                        "INTERSEX": "Intersexual",
                        "INDETERMINADO": "Sin dato"
                    }
                },
                {
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_muertes_violentas",
            "nombre": "Muertes violentas en Boyacá por evento, sexo, ciclo de vida, mecanismo y municipio",
            "fuente": "Medicina Legal (INMLCF) · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "muertes_violentas",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Evento",
                    "t": "texto"
                },
                {
                    "n": "Desagregación",
                    "t": "texto"
                },
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_intento_suicidio",
            "nombre": "Intento de suicidio en Boyacá por sexo, ciclo de vida y municipio",
            "fuente": "Secretaría de Salud de Boyacá · SIVIGILA · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "intento_suicidio",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Evento",
                    "t": "texto"
                },
                {
                    "n": "Desagregación",
                    "t": "texto"
                },
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_ml_vif",
            "nombre": "Violencia intrafamiliar (Medicina Legal) por departamento, sexo y ciclo vital",
            "fuente": "Instituto Nacional de Medicina Legal y Ciencias Forenses · Violencia intrafamiliar 2015-2024, cifras definitivas · datos.gov.co ers2-kerr",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/ers2-kerr.json?$query=SELECT%20a_o_del_hecho%20AS%20anio%2C%20departamento_del_hecho_dane%20AS%20departamento%2C%20case%28starts_with%28departamento_del_hecho_dane%2C%27Boyac%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sexo_de_la_victima%20AS%20sexo%2C%20ciclo_vital%2C%20count%28%2A%29%20AS%20casos%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%2C%20sexo%2C%20ciclo_vital%20ORDER%20BY%20anio%20LIMIT%2050000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Sexo",
                    "o": "sexo",
                    "t": "texto",
                    "valores": {
                        "MASC": "Hombre",
                        "HOMBRE": "Hombre",
                        "FEMEN": "Mujer",
                        "MUJER": "Mujer",
                        "NO REPORT": "Sin dato",
                        "NO APLICA": "Sin dato",
                        "SIN": "Sin dato",
                        "-": "Sin dato",
                        "INTERSEX": "Intersexual",
                        "INDETERMINADO": "Sin dato"
                    }
                },
                {
                    "n": "Ciclo vital",
                    "o": "ciclo_vital",
                    "t": "texto",
                    "valores": {
                        "(00 A 05)": "Primera infancia (0 a 5)",
                        "PRIMERA INFANCIA": "Primera infancia (0 a 5)",
                        "(06 A 11)": "Infancia (6 a 11)",
                        "INFANCIA": "Infancia (6 a 11)",
                        "(12 A 17)": "Adolescencia (12 a 17)",
                        "ADOLESCENCIA": "Adolescencia (12 a 17)",
                        "(18 A 28)": "Juventud (18 a 28)",
                        "JUVENTUD": "Juventud (18 a 28)",
                        "(29 A 59)": "Adultez (29 a 59)",
                        "(MAS DE 60)": "Persona mayor (60 y más)",
                        "ADULTEZ": "Adultez (29 a 59)",
                        "PERSONA MAYOR": "Persona mayor (60 y más)",
                        "(60": "Persona mayor (60 y más)",
                        "SIN": "Sin dato",
                        "POR DETERMINAR": "Sin dato"
                    }
                },
                {
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_ml_vif_municipios",
            "nombre": "Violencia intrafamiliar (Medicina Legal) en los municipios de Boyacá",
            "fuente": "Instituto Nacional de Medicina Legal y Ciencias Forenses · Violencia intrafamiliar 2015-2024, cifras definitivas · datos.gov.co ers2-kerr",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/ers2-kerr.json?$query=SELECT%20a_o_del_hecho%20AS%20anio%2C%20codigo_dane_municipio%20AS%20cod%2C%20count%28%2A%29%20AS%20casos%20WHERE%20starts_with%28departamento_del_hecho_dane%2C%27Boyac%27%29%20GROUP%20BY%20anio%2C%20cod%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "cod",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod",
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
                    "o": "cod",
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_violencias",
            "nombre": "Violencias (interpersonal, sexual y otros familiares) en Boyacá por sexo, ciclo de vida y municipio",
            "fuente": "Medicina Legal (INMLCF) · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "violencias",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Evento",
                    "t": "texto"
                },
                {
                    "n": "Desagregación",
                    "t": "texto"
                },
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_feminicidios",
            "nombre": "Feminicidios en Boyacá por año y municipio de residencia",
            "fuente": "Medicina Legal (INMLCF) · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "feminicidios",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Periodo",
                    "t": "texto"
                },
                {
                    "n": "Territorio",
                    "t": "texto"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Feminicidios",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_hurto_personas",
            "nombre": "Hurto a personas por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Hurto a personas · datos.gov.co 4rxi-8m8d. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/4rxi-8m8d.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_hurto_personas_municipios",
            "nombre": "Hurto a personas en los municipios de Boyacá",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Hurto a personas · datos.gov.co 4rxi-8m8d. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/4rxi-8m8d.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20cod_muni%2C%20sum%28cantidad%29%20AS%20casos%2C%20max%28case%28cod_muni%3D%2715001%27%2C190498%2Ccod_muni%3D%2715022%27%2C2097%2Ccod_muni%3D%2715047%27%2C16780%2Ccod_muni%3D%2715051%27%2C6448%2Ccod_muni%3D%2715087%27%2C8137%2Ccod_muni%3D%2715090%27%2C1722%2Ccod_muni%3D%2715092%27%2C2105%2Ccod_muni%3D%2715097%27%2C5523%2Ccod_muni%3D%2715104%27%2C5556%2Ccod_muni%3D%2715106%27%2C2360%2Ccod_muni%3D%2715109%27%2C4772%2Ccod_muni%3D%2715114%27%2C1233%2Ccod_muni%3D%2715131%27%2C3391%2Ccod_muni%3D%2715135%27%2C3343%2Ccod_muni%3D%2715162%27%2C4024%2Ccod_muni%3D%2715172%27%2C3467%2Ccod_muni%3D%2715176%27%2C61804%2Ccod_muni%3D%2715180%27%2C4279%2Ccod_muni%3D%2715183%27%2C8544%2Ccod_muni%3D%2715185%27%2C6346%2Ccod_muni%3D%2715187%27%2C3052%2Ccod_muni%3D%2715189%27%2C5044%2Ccod_muni%3D%2715204%27%2C14306%2Ccod_muni%3D%2715212%27%2C3914%2Ccod_muni%3D%2715215%27%2C2729%2Ccod_muni%3D%2715218%27%2C2992%2Ccod_muni%3D%2715223%27%2C11494%2Ccod_muni%3D%2715224%27%2C4084%2Ccod_muni%3D%2715226%27%2C1957%2Ccod_muni%3D%2715232%27%2C5119%2Ccod_muni%3D%2715236%27%2C2696%2Ccod_muni%3D%2715238%27%2C135198%2Ccod_muni%3D%2715244%27%2C4534%2Ccod_muni%3D%2715248%27%2C3292%2Ccod_muni%3D%2715272%27%2C7337%2Ccod_muni%3D%2715276%27%2C3507%2Ccod_muni%3D%2715293%27%2C3018%2Ccod_muni%3D%2715296%27%2C5271%2Ccod_muni%3D%2715299%27%2C19755%2Ccod_muni%3D%2715317%27%2C1987%2Ccod_muni%3D%2715322%27%2C11741%2Ccod_muni%3D%2715325%27%2C3605%2Ccod_muni%3D%2715332%27%2C4605%2Ccod_muni%3D%2715362%27%2C2142%2Ccod_muni%3D%2715367%27%2C7889%2Ccod_muni%3D%2715368%27%2C4251%2Ccod_muni%3D%2715377%27%2C3796%2Ccod_muni%3D%2715380%27%2C2906%2Ccod_muni%3D%2715401%27%2C1216%2Ccod_muni%3D%2715403%27%2C3276%2Ccod_muni%3D%2715407%27%2C17941%2Ccod_muni%3D%2715425%27%2C5441%2Ccod_muni%3D%2715442%27%2C6192%2Ccod_muni%3D%2715455%27%2C9662%2Ccod_muni%3D%2715464%27%2C5027%2Ccod_muni%3D%2715466%27%2C4582%2Ccod_muni%3D%2715469%27%2C24792%2Ccod_muni%3D%2715476%27%2C6124%2Ccod_muni%3D%2715480%27%2C9290%2Ccod_muni%3D%2715491%27%2C17635%2Ccod_muni%3D%2715494%27%2C5599%2Ccod_muni%3D%2715500%27%2C3101%2Ccod_muni%3D%2715507%27%2C8778%2Ccod_muni%3D%2715511%27%2C2642%2Ccod_muni%3D%2715514%27%2C3542%2Ccod_muni%3D%2715516%27%2C37096%2Ccod_muni%3D%2715518%27%2C2585%2Ccod_muni%3D%2715522%27%2C1852%2Ccod_muni%3D%2715531%27%2C7772%2Ccod_muni%3D%2715533%27%2C2832%2Ccod_muni%3D%2715537%27%2C4597%2Ccod_muni%3D%2715542%27%2C7324%2Ccod_muni%3D%2715550%27%2C1903%2Ccod_muni%3D%2715572%27%2C51582%2Ccod_muni%3D%2715580%27%2C5358%2Ccod_muni%3D%2715599%27%2C10847%2Ccod_muni%3D%2715600%27%2C8688%2Ccod_muni%3D%2715621%27%2C2585%2Ccod_muni%3D%2715632%27%2C14899%2Ccod_muni%3D%2715638%27%2C6023%2Ccod_muni%3D%2715646%27%2C20207%2Ccod_muni%3D%2715660%27%2C1818%2Ccod_muni%3D%2715664%27%2C5422%2Ccod_muni%3D%2715667%27%2C5963%2Ccod_muni%3D%2715673%27%2C3647%2Ccod_muni%3D%2715676%27%2C3261%2Ccod_muni%3D%2715681%27%2C7216%2Ccod_muni%3D%2715686%27%2C8307%2Ccod_muni%3D%2715690%27%2C3805%2Ccod_muni%3D%2715693%27%2C14390%2Ccod_muni%3D%2715696%27%2C3467%2Ccod_muni%3D%2715720%27%2C2366%2Ccod_muni%3D%2715723%27%2C1177%2Ccod_muni%3D%2715740%27%2C7335%2Ccod_muni%3D%2715753%27%2C9687%2Ccod_muni%3D%2715755%27%2C7835%2Ccod_muni%3D%2715757%27%2C8669%2Ccod_muni%3D%2715759%27%2C140193%2Ccod_muni%3D%2715761%27%2C3120%2Ccod_muni%3D%2715762%27%2C3312%2Ccod_muni%3D%2715763%27%2C8943%2Ccod_muni%3D%2715764%27%2C6547%2Ccod_muni%3D%2715774%27%2C2909%2Ccod_muni%3D%2715776%27%2C6714%2Ccod_muni%3D%2715778%27%2C4619%2Ccod_muni%3D%2715790%27%2C6347%2Ccod_muni%3D%2715798%27%2C4163%2Ccod_muni%3D%2715804%27%2C9865%2Ccod_muni%3D%2715806%27%2C14327%2Ccod_muni%3D%2715808%27%2C3586%2Ccod_muni%3D%2715810%27%2C3575%2Ccod_muni%3D%2715814%27%2C9621%2Ccod_muni%3D%2715816%27%2C4699%2Ccod_muni%3D%2715820%27%2C3944%2Ccod_muni%3D%2715822%27%2C5669%2Ccod_muni%3D%2715832%27%2C1668%2Ccod_muni%3D%2715835%27%2C6658%2Ccod_muni%3D%2715837%27%2C9083%2Ccod_muni%3D%2715839%27%2C2220%2Ccod_muni%3D%2715842%27%2C8193%2Ccod_muni%3D%2715861%27%2C17330%2Ccod_muni%3D%2715879%27%2C3075%2Ccod_muni%3D%2715897%27%2C5025%2Ctrue%2C0%29%29%20AS%20poblacion%20WHERE%20cod_depto%3D%2715%27%20GROUP%20BY%20anio%2C%20cod_muni%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "cod_muni",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod_muni",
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
                    "o": "cod_muni",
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_hurto_residencias",
            "nombre": "Hurto a residencias por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Hurto a residencias · datos.gov.co 7mn7-vzqp. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/7mn7-vzqp.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_extorsion",
            "nombre": "Extorsión por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Extorsión · datos.gov.co q2ib-t9am. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/q2ib-t9am.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_extorsion_municipios",
            "nombre": "Extorsión en los municipios de Boyacá",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Extorsión · datos.gov.co q2ib-t9am. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/q2ib-t9am.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20cod_muni%2C%20sum%28cantidad%29%20AS%20casos%2C%20max%28case%28cod_muni%3D%2715001%27%2C190498%2Ccod_muni%3D%2715022%27%2C2097%2Ccod_muni%3D%2715047%27%2C16780%2Ccod_muni%3D%2715051%27%2C6448%2Ccod_muni%3D%2715087%27%2C8137%2Ccod_muni%3D%2715090%27%2C1722%2Ccod_muni%3D%2715092%27%2C2105%2Ccod_muni%3D%2715097%27%2C5523%2Ccod_muni%3D%2715104%27%2C5556%2Ccod_muni%3D%2715106%27%2C2360%2Ccod_muni%3D%2715109%27%2C4772%2Ccod_muni%3D%2715114%27%2C1233%2Ccod_muni%3D%2715131%27%2C3391%2Ccod_muni%3D%2715135%27%2C3343%2Ccod_muni%3D%2715162%27%2C4024%2Ccod_muni%3D%2715172%27%2C3467%2Ccod_muni%3D%2715176%27%2C61804%2Ccod_muni%3D%2715180%27%2C4279%2Ccod_muni%3D%2715183%27%2C8544%2Ccod_muni%3D%2715185%27%2C6346%2Ccod_muni%3D%2715187%27%2C3052%2Ccod_muni%3D%2715189%27%2C5044%2Ccod_muni%3D%2715204%27%2C14306%2Ccod_muni%3D%2715212%27%2C3914%2Ccod_muni%3D%2715215%27%2C2729%2Ccod_muni%3D%2715218%27%2C2992%2Ccod_muni%3D%2715223%27%2C11494%2Ccod_muni%3D%2715224%27%2C4084%2Ccod_muni%3D%2715226%27%2C1957%2Ccod_muni%3D%2715232%27%2C5119%2Ccod_muni%3D%2715236%27%2C2696%2Ccod_muni%3D%2715238%27%2C135198%2Ccod_muni%3D%2715244%27%2C4534%2Ccod_muni%3D%2715248%27%2C3292%2Ccod_muni%3D%2715272%27%2C7337%2Ccod_muni%3D%2715276%27%2C3507%2Ccod_muni%3D%2715293%27%2C3018%2Ccod_muni%3D%2715296%27%2C5271%2Ccod_muni%3D%2715299%27%2C19755%2Ccod_muni%3D%2715317%27%2C1987%2Ccod_muni%3D%2715322%27%2C11741%2Ccod_muni%3D%2715325%27%2C3605%2Ccod_muni%3D%2715332%27%2C4605%2Ccod_muni%3D%2715362%27%2C2142%2Ccod_muni%3D%2715367%27%2C7889%2Ccod_muni%3D%2715368%27%2C4251%2Ccod_muni%3D%2715377%27%2C3796%2Ccod_muni%3D%2715380%27%2C2906%2Ccod_muni%3D%2715401%27%2C1216%2Ccod_muni%3D%2715403%27%2C3276%2Ccod_muni%3D%2715407%27%2C17941%2Ccod_muni%3D%2715425%27%2C5441%2Ccod_muni%3D%2715442%27%2C6192%2Ccod_muni%3D%2715455%27%2C9662%2Ccod_muni%3D%2715464%27%2C5027%2Ccod_muni%3D%2715466%27%2C4582%2Ccod_muni%3D%2715469%27%2C24792%2Ccod_muni%3D%2715476%27%2C6124%2Ccod_muni%3D%2715480%27%2C9290%2Ccod_muni%3D%2715491%27%2C17635%2Ccod_muni%3D%2715494%27%2C5599%2Ccod_muni%3D%2715500%27%2C3101%2Ccod_muni%3D%2715507%27%2C8778%2Ccod_muni%3D%2715511%27%2C2642%2Ccod_muni%3D%2715514%27%2C3542%2Ccod_muni%3D%2715516%27%2C37096%2Ccod_muni%3D%2715518%27%2C2585%2Ccod_muni%3D%2715522%27%2C1852%2Ccod_muni%3D%2715531%27%2C7772%2Ccod_muni%3D%2715533%27%2C2832%2Ccod_muni%3D%2715537%27%2C4597%2Ccod_muni%3D%2715542%27%2C7324%2Ccod_muni%3D%2715550%27%2C1903%2Ccod_muni%3D%2715572%27%2C51582%2Ccod_muni%3D%2715580%27%2C5358%2Ccod_muni%3D%2715599%27%2C10847%2Ccod_muni%3D%2715600%27%2C8688%2Ccod_muni%3D%2715621%27%2C2585%2Ccod_muni%3D%2715632%27%2C14899%2Ccod_muni%3D%2715638%27%2C6023%2Ccod_muni%3D%2715646%27%2C20207%2Ccod_muni%3D%2715660%27%2C1818%2Ccod_muni%3D%2715664%27%2C5422%2Ccod_muni%3D%2715667%27%2C5963%2Ccod_muni%3D%2715673%27%2C3647%2Ccod_muni%3D%2715676%27%2C3261%2Ccod_muni%3D%2715681%27%2C7216%2Ccod_muni%3D%2715686%27%2C8307%2Ccod_muni%3D%2715690%27%2C3805%2Ccod_muni%3D%2715693%27%2C14390%2Ccod_muni%3D%2715696%27%2C3467%2Ccod_muni%3D%2715720%27%2C2366%2Ccod_muni%3D%2715723%27%2C1177%2Ccod_muni%3D%2715740%27%2C7335%2Ccod_muni%3D%2715753%27%2C9687%2Ccod_muni%3D%2715755%27%2C7835%2Ccod_muni%3D%2715757%27%2C8669%2Ccod_muni%3D%2715759%27%2C140193%2Ccod_muni%3D%2715761%27%2C3120%2Ccod_muni%3D%2715762%27%2C3312%2Ccod_muni%3D%2715763%27%2C8943%2Ccod_muni%3D%2715764%27%2C6547%2Ccod_muni%3D%2715774%27%2C2909%2Ccod_muni%3D%2715776%27%2C6714%2Ccod_muni%3D%2715778%27%2C4619%2Ccod_muni%3D%2715790%27%2C6347%2Ccod_muni%3D%2715798%27%2C4163%2Ccod_muni%3D%2715804%27%2C9865%2Ccod_muni%3D%2715806%27%2C14327%2Ccod_muni%3D%2715808%27%2C3586%2Ccod_muni%3D%2715810%27%2C3575%2Ccod_muni%3D%2715814%27%2C9621%2Ccod_muni%3D%2715816%27%2C4699%2Ccod_muni%3D%2715820%27%2C3944%2Ccod_muni%3D%2715822%27%2C5669%2Ccod_muni%3D%2715832%27%2C1668%2Ccod_muni%3D%2715835%27%2C6658%2Ccod_muni%3D%2715837%27%2C9083%2Ccod_muni%3D%2715839%27%2C2220%2Ccod_muni%3D%2715842%27%2C8193%2Ccod_muni%3D%2715861%27%2C17330%2Ccod_muni%3D%2715879%27%2C3075%2Ccod_muni%3D%2715897%27%2C5025%2Ctrue%2C0%29%29%20AS%20poblacion%20WHERE%20cod_depto%3D%2715%27%20GROUP%20BY%20anio%2C%20cod_muni%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "cod_muni",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod_muni",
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
                    "o": "cod_muni",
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_secuestro",
            "nombre": "Secuestro por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Secuestro · datos.gov.co d7zw-hpf4. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/d7zw-hpf4.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_delitos_informaticos",
            "nombre": "Delitos informáticos por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Delitos informáticos · datos.gov.co 4v6r-wu98. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/4v6r-wu98.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_delitos_ambientales",
            "nombre": "Delitos contra el medio ambiente por departamento y año",
            "fuente": "Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO) · Delitos contra el medio ambiente · datos.gov.co 9zck-qfvc. Población: DANE, proyecciones 2026 (CNPV 2018).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/9zck-qfvc.json?$query=SELECT%20date_extract_y%28fecha_hecho%29%20AS%20anio%2C%20departamento%2C%20case%28cod_depto%3D%2715%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28cod_depto%3D%2715%27%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%2C%20max%28case%28cod_depto%3D%2705%27%2C6994317%2Ccod_depto%3D%2708%27%2C2859139%2Ccod_depto%3D%2711%27%2C7935754%2Ccod_depto%3D%2713%27%2C2290738%2Ccod_depto%3D%2715%27%2C1335410%2Ccod_depto%3D%2717%27%2C1055925%2Ccod_depto%3D%2718%27%2C433247%2Ccod_depto%3D%2719%27%2C1605145%2Ccod_depto%3D%2720%27%2C1432338%2Ccod_depto%3D%2723%27%2C1942796%2Ccod_depto%3D%2725%27%2C3758429%2Ccod_depto%3D%2727%27%2C624040%2Ccod_depto%3D%2741%27%2C1217671%2Ccod_depto%3D%2744%27%2C1088803%2Ccod_depto%3D%2747%27%2C1542537%2Ccod_depto%3D%2750%27%2C1174004%2Ccod_depto%3D%2752%27%2C1727849%2Ccod_depto%3D%2754%27%2C1723298%2Ccod_depto%3D%2763%27%2C570728%2Ccod_depto%3D%2766%27%2C974793%2Ccod_depto%3D%2768%27%2C2407319%2Ccod_depto%3D%2770%27%2C1026669%2Ccod_depto%3D%2773%27%2C1392119%2Ccod_depto%3D%2776%27%2C4654435%2Ccod_depto%3D%2781%27%2C323346%2Ccod_depto%3D%2785%27%2C488258%2Ccod_depto%3D%2786%27%2C398933%2Ccod_depto%3D%2788%27%2C62068%2Ccod_depto%3D%2791%27%2C88555%2Ccod_depto%3D%2794%27%2C60493%2Ccod_depto%3D%2795%27%2C105855%2Ccod_depto%3D%2797%27%2C50322%2Ccod_depto%3D%2799%27%2C129304%2Ctrue%2C0%29%29%20AS%20poblacion%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                },
                {
                    "n": "Población 2026",
                    "o": "poblacion",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_amenazas",
            "nombre": "Amenazas por departamento y año",
            "fuente": "Policía Nacional (SIEDCO) · Amenazas · datos.gov.co meew-mguv",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/meew-mguv.json?$query=SELECT%20substring%28fecha_hecho%2C7%2C4%29%20AS%20anio%2C%20departamento%2C%20case%28starts_with%28codigo_dane%2C%2715%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28cantidad%29%20AS%20casos%2C%20sum%28case%28starts_with%28codigo_dane%2C%2715%27%29%2Ccantidad%2Ctrue%2C0%29%29%20AS%20casos_boyaca%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                },
                {
                    "n": "Casos en Boyacá",
                    "o": "casos_boyaca",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_hurto_modalidades",
            "nombre": "Hurto de automotores y motocicletas por arma o medio: Boyacá y resto del país",
            "fuente": "Policía Nacional (SIEDCO) · Hurto por modalidades · datos.gov.co 9vha-vh9n",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/9vha-vh9n.json?$query=SELECT%20substring%28fecha_hecho%2C7%2C4%29%20AS%20anio%2C%20case%28starts_with%28codigo_dane%2C%2715%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20tipo_de_hurto%2C%20armas_medios%2C%20sum%28cantidad%29%20AS%20casos%20GROUP%20BY%20anio%2C%20ambito%2C%20tipo_de_hurto%2C%20armas_medios%20ORDER%20BY%20anio%20LIMIT%2020000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Tipo de hurto",
                    "o": "tipo_de_hurto",
                    "t": "texto",
                    "valores": {
                        "ARTICULO 239. HURTO AUTOMOTORES": "Automotores",
                        "ARTICULO 239. HURTO MOTOCICLETAS": "Motocicletas"
                    }
                },
                {
                    "n": "Arma o medio",
                    "o": "armas_medios",
                    "t": "texto"
                },
                {
                    "n": "Casos",
                    "o": "casos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_victimas_conflicto",
            "nombre": "Víctimas del conflicto armado por departamento de ocurrencia y hecho",
            "fuente": "Unidad para las Víctimas · Registro Único de Víctimas, cifra municipal · datos.gov.co 9qih-4vkc. Corte del 30/11/2026.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/9qih-4vkc.json?$query=SELECT%20estado_depto%2C%20case%28cod_estado_depto%3D15%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20hecho%2C%20sum%28per_ocu%29%20AS%20personas%2C%20sum%28case%28cod_estado_depto%3D15%2Cper_ocu%2Ctrue%2C0%29%29%20AS%20personas_boyaca%20WHERE%20fecha_corte%3D%2730%2F11%2F2026%27%20GROUP%20BY%20estado_depto%2C%20ambito%2C%20hecho%20LIMIT%205000"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "estado_depto",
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
                    "n": "Hecho victimizante",
                    "o": "hecho",
                    "t": "texto"
                },
                {
                    "n": "Víctimas",
                    "o": "personas",
                    "t": "numero"
                },
                {
                    "n": "Víctimas en Boyacá",
                    "o": "personas_boyaca",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_victimas_municipios",
            "nombre": "Víctimas del conflicto armado por municipio de ocurrencia en Boyacá",
            "fuente": "Unidad para las Víctimas · Registro Único de Víctimas, cifra municipal · datos.gov.co 9qih-4vkc. Corte del 30/11/2026.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/9qih-4vkc.json?$query=SELECT%20cod_ciudad_muni%2C%20hecho%2C%20sum%28per_ocu%29%20AS%20personas%20WHERE%20fecha_corte%3D%2730%2F11%2F2026%27%20AND%20cod_estado_depto%3D15%20GROUP%20BY%20cod_ciudad_muni%2C%20hecho%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Código DANE",
                    "o": "cod_ciudad_muni",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "cod_ciudad_muni",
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
                    "o": "cod_ciudad_muni",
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
                    "n": "Hecho victimizante",
                    "o": "hecho",
                    "t": "texto"
                },
                {
                    "n": "Víctimas",
                    "o": "personas",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_rucom",
            "nombre": "Solicitudes de legalización y formalización minera (RUCOM) por departamento y mineral",
            "fuente": "Agencia Nacional de Minería · RUCOM · datos.gov.co 7amp-4swy. Solo conteos: el tablero no consulta nombres de solicitantes.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/7amp-4swy.json?$query=SELECT%20departamento%2C%20case%28starts_with%28upper%28departamento%29%2C%27BOYAC%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20mineral%2C%20count%28%2A%29%20AS%20solicitudes%20GROUP%20BY%20departamento%2C%20ambito%2C%20mineral%20LIMIT%2010000"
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
                    "n": "Mineral",
                    "o": "mineral",
                    "t": "texto"
                },
                {
                    "n": "Solicitudes",
                    "o": "solicitudes",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_llamadas_123_municipio",
            "nombre": "Llamadas a la línea 123 por municipio, tipo de incidente y franja horaria",
            "fuente": "Policía Nacional · línea 123 · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "llamadas_123_municipio",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Población 2026",
                    "t": "numero"
                },
                {
                    "n": "Tipo de incidente",
                    "t": "texto"
                },
                {
                    "n": "Franja horaria",
                    "t": "texto"
                },
                {
                    "n": "Cierre",
                    "t": "texto"
                },
                {
                    "n": "Llamadas",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_llamadas_123_tiempo",
            "nombre": "Llamadas a la línea 123 por mes, día de la semana y hora",
            "fuente": "Policía Nacional · línea 123 · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "llamadas_123_tiempo",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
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
                    "n": "Tipo de incidente",
                    "t": "texto"
                },
                {
                    "n": "Día de la semana",
                    "t": "texto"
                },
                {
                    "n": "Hora",
                    "t": "texto"
                },
                {
                    "n": "Llamadas",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_capturas",
            "nombre": "Capturas por departamento y año",
            "fuente": "Policía Nacional (SIEDCO) · Capturas · datos.gov.co 3jdh-nmwu",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/3jdh-nmwu.json?$query=SELECT%20substring%28fecha_hecho%2C7%2C4%29%20AS%20anio%2C%20departamento%2C%20case%28starts_with%28codigo_dane%2C%2715%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20count%28%2A%29%20AS%20registros%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%20ORDER%20BY%20anio%20LIMIT%2010000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Capturas",
                    "o": "registros",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_conciliacion",
            "nombre": "Solicitudes de conciliación por departamento, año y área",
            "fuente": "Ministerio de Justicia y del Derecho · SICAAC · datos.gov.co xm4c-2rks",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/xm4c-2rks.json?$query=SELECT%20sic_anio%20AS%20anio%2C%20sic_departamento%20AS%20departamento%2C%20case%28starts_with%28sic_codigo_dane%2C%2715%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sic_area%20AS%20area%2C%20sum%28sic_solicitudes_conciliacion%29%20AS%20solicitudes%20GROUP%20BY%20anio%2C%20departamento%2C%20ambito%2C%20area%20ORDER%20BY%20anio%20LIMIT%2020000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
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
                    "n": "Área",
                    "o": "area",
                    "t": "texto"
                },
                {
                    "n": "Solicitudes",
                    "o": "solicitudes",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 2160
        },
        {
            "slug": "seguridad_inpec",
            "nombre": "Población privada de la libertad por establecimiento (INPEC)",
            "fuente": "INPEC · población intramural por establecimiento · datos.gov.co 58aq-7nep",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/58aq-7nep.json?$query=SELECT%20establecimiento%2C%20case%28%28establecimiento%20like%20%27%25TUNJA%25%27%20OR%20establecimiento%20like%20%27%25DUITAMA%25%27%20OR%20establecimiento%20like%20%27%25SOGAMOSO%25%27%20OR%20establecimiento%20like%20%27%25CHIQUINQUIRA%25%27%20OR%20establecimiento%20like%20%27%25SANTA%20ROSA%20DE%20VITERBO%25%27%20OR%20establecimiento%20like%20%27%25GUATEQUE%25%27%20OR%20establecimiento%20like%20%27%25PUERTO%20BOYACA%25%27%20OR%20establecimiento%20like%20%27%25RAMIRIQUI%25%27%20OR%20establecimiento%20like%20%27%25MONIQUIRA%25%27%20OR%20establecimiento%20like%20%27%25COMBITA%25%27%20OR%20establecimiento%20like%20%27%25EL%20BARNE%25%27%20OR%20establecimiento%20like%20%27%25GARAGOA%25%27%20OR%20establecimiento%20like%20%27%25SOATA%25%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20sum%28hombre_condenado_18_24%2Bhombre_condenado_25_29%2Bhombre_condenado_30_34%2Bhombre_condenado_35_39%2Bhombre_condenado_40_44%2Bhombre_condenado_45_49%2Bhombre_condenado_50_54%2Bhombre_condenado_55_59%2Bhombre_condenado_60_64%2Bhombre_condenado_65_69%2Bhombre_condenado_70%2Bhombre_sindicado_18_24%2Bhombre_sindicado_25_29%2Bhombre_sindicado_30_34%2Bhombre_sindicado_35_39%2Bhombre_sindicado_40_44%2Bhombre_sindicado_45_49%2Bhombre_sindicado_50_54%2Bhombre_sindicado_55_59%2Bhombre_sindicado_60_64%2Bhombre_sindicado_65_69%2Bhombre_sindicado_70%2Bhombre_actualiza_18_24%2Bhombre_actualiza_25_29%2Bhombre_actualiza_30_34%2Bhombre_actualiza_35_39%2Bhombre_actualiza_40_44%2Bhombre_actualiza_45_49%2Bhombre_actualiza_50_54%2Bhombre_actualiza_55_59%2Bhombre_actualiza_60_64%2Bhombre_actualiza_65_69%2Bhombre_actualiza_70%29%20AS%20hombres%2C%20sum%28mujer_condenado_18_24%2Bmujer_condenado_25_29%2Bmujer_condenado_30_34%2Bmujer_condenado_35_39%2Bmujer_condenado_40_44%2Bmujer_condenado_45_49%2Bmujer_condenado_50_54%2Bmujer_condenado_55_59%2Bmujer_condenado_60_64%2Bmujer_condenado_65_69%2Bmujer_condenado_70%2Bmujer_sindicado_18_24%2Bmujer_sindicado_25_29%2Bmujer_sindicado_30_34%2Bmujer_sindicado_35_39%2Bmujer_sindicado_40_44%2Bmujer_sindicado_45_49%2Bmujer_sindicado_50_54%2Bmujer_sindicado_55_59%2Bmujer_sindicado_60_64%2Bmujer_sindicado_65_69%2Bmujer_sindicado_70%2Bmujer_actualiza_18_24%2Bmujer_actualiza_25_29%2Bmujer_actualiza_30_34%2Bmujer_actualiza_35_39%2Bmujer_actualiza_40_44%2Bmujer_actualiza_45_49%2Bmujer_actualiza_50_54%2Bmujer_actualiza_55_59%2Bmujer_actualiza_60_64%2Bmujer_actualiza_65_69%2Bmujer_actualiza_70%29%20AS%20mujeres%2C%20sum%28hombre_condenado_18_24%2Bhombre_condenado_25_29%2Bhombre_condenado_30_34%2Bhombre_condenado_35_39%2Bhombre_condenado_40_44%2Bhombre_condenado_45_49%2Bhombre_condenado_50_54%2Bhombre_condenado_55_59%2Bhombre_condenado_60_64%2Bhombre_condenado_65_69%2Bhombre_condenado_70%2Bmujer_condenado_18_24%2Bmujer_condenado_25_29%2Bmujer_condenado_30_34%2Bmujer_condenado_35_39%2Bmujer_condenado_40_44%2Bmujer_condenado_45_49%2Bmujer_condenado_50_54%2Bmujer_condenado_55_59%2Bmujer_condenado_60_64%2Bmujer_condenado_65_69%2Bmujer_condenado_70%29%20AS%20condenados%2C%20sum%28hombre_sindicado_18_24%2Bhombre_sindicado_25_29%2Bhombre_sindicado_30_34%2Bhombre_sindicado_35_39%2Bhombre_sindicado_40_44%2Bhombre_sindicado_45_49%2Bhombre_sindicado_50_54%2Bhombre_sindicado_55_59%2Bhombre_sindicado_60_64%2Bhombre_sindicado_65_69%2Bhombre_sindicado_70%2Bmujer_sindicado_18_24%2Bmujer_sindicado_25_29%2Bmujer_sindicado_30_34%2Bmujer_sindicado_35_39%2Bmujer_sindicado_40_44%2Bmujer_sindicado_45_49%2Bmujer_sindicado_50_54%2Bmujer_sindicado_55_59%2Bmujer_sindicado_60_64%2Bmujer_sindicado_65_69%2Bmujer_sindicado_70%29%20AS%20sindicados%2C%20sum%28hombre_condenado_18_24%2Bhombre_condenado_25_29%2Bhombre_condenado_30_34%2Bhombre_condenado_35_39%2Bhombre_condenado_40_44%2Bhombre_condenado_45_49%2Bhombre_condenado_50_54%2Bhombre_condenado_55_59%2Bhombre_condenado_60_64%2Bhombre_condenado_65_69%2Bhombre_condenado_70%2Bhombre_sindicado_18_24%2Bhombre_sindicado_25_29%2Bhombre_sindicado_30_34%2Bhombre_sindicado_35_39%2Bhombre_sindicado_40_44%2Bhombre_sindicado_45_49%2Bhombre_sindicado_50_54%2Bhombre_sindicado_55_59%2Bhombre_sindicado_60_64%2Bhombre_sindicado_65_69%2Bhombre_sindicado_70%2Bhombre_actualiza_18_24%2Bhombre_actualiza_25_29%2Bhombre_actualiza_30_34%2Bhombre_actualiza_35_39%2Bhombre_actualiza_40_44%2Bhombre_actualiza_45_49%2Bhombre_actualiza_50_54%2Bhombre_actualiza_55_59%2Bhombre_actualiza_60_64%2Bhombre_actualiza_65_69%2Bhombre_actualiza_70%2Bmujer_condenado_18_24%2Bmujer_condenado_25_29%2Bmujer_condenado_30_34%2Bmujer_condenado_35_39%2Bmujer_condenado_40_44%2Bmujer_condenado_45_49%2Bmujer_condenado_50_54%2Bmujer_condenado_55_59%2Bmujer_condenado_60_64%2Bmujer_condenado_65_69%2Bmujer_condenado_70%2Bmujer_sindicado_18_24%2Bmujer_sindicado_25_29%2Bmujer_sindicado_30_34%2Bmujer_sindicado_35_39%2Bmujer_sindicado_40_44%2Bmujer_sindicado_45_49%2Bmujer_sindicado_50_54%2Bmujer_sindicado_55_59%2Bmujer_sindicado_60_64%2Bmujer_sindicado_65_69%2Bmujer_sindicado_70%2Bmujer_actualiza_18_24%2Bmujer_actualiza_25_29%2Bmujer_actualiza_30_34%2Bmujer_actualiza_35_39%2Bmujer_actualiza_40_44%2Bmujer_actualiza_45_49%2Bmujer_actualiza_50_54%2Bmujer_actualiza_55_59%2Bmujer_actualiza_60_64%2Bmujer_actualiza_65_69%2Bmujer_actualiza_70%29%20AS%20total%20GROUP%20BY%20establecimiento%2C%20ambito%20LIMIT%201000"
            },
            "columnas": [
                {
                    "n": "Establecimiento",
                    "o": "establecimiento",
                    "t": "texto"
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Hombres",
                    "o": "hombres",
                    "t": "numero"
                },
                {
                    "n": "Mujeres",
                    "o": "mujeres",
                    "t": "numero"
                },
                {
                    "n": "Condenados",
                    "o": "condenados",
                    "t": "numero"
                },
                {
                    "n": "Sindicados",
                    "o": "sindicados",
                    "t": "numero"
                },
                {
                    "n": "Total",
                    "o": "total",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 720
        },
        {
            "slug": "seguridad_emergencias",
            "nombre": "Emergencias atendidas en Boyacá por municipio y tipo de evento",
            "fuente": "Gobernación de Boyacá · emergencias atendidas y reportadas · datos.gov.co xsag-hp7j. Fuente sin actualizar desde el 25/07/2023; el tablero la revisa una vez al año.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/xsag-hp7j.json?$query=SELECT%20substring%28fecha_evento%2C1%2C4%29%20AS%20anio%2C%20municipio%2C%20tipo_de_evento%2C%20count%28%2A%29%20AS%20eventos%20GROUP%20BY%20anio%2C%20municipio%2C%20tipo_de_evento%20LIMIT%2020000"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "anio",
                    "t": "anio"
                },
                {
                    "n": "Municipio",
                    "o": "municipio",
                    "t": "texto"
                },
                {
                    "n": "Tipo de evento",
                    "o": "tipo_de_evento",
                    "t": "texto"
                },
                {
                    "n": "Eventos",
                    "o": "eventos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 8760
        },
        {
            "slug": "seguridad_alertas_tempranas",
            "nombre": "Alertas tempranas de la Defensoría del Pueblo que cubren municipios de Boyacá",
            "fuente": "Defensoría del Pueblo · Sistema de Alertas Tempranas (SAT)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "alertas_tempranas",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Alerta temprana",
                    "t": "texto"
                },
                {
                    "n": "Tipo",
                    "t": "texto"
                },
                {
                    "n": "Fecha de emisión",
                    "t": "texto"
                },
                {
                    "n": "Departamentos cubiertos",
                    "t": "texto"
                },
                {
                    "n": "Municipios de Boyacá",
                    "t": "texto"
                },
                {
                    "n": "Riesgos principales",
                    "t": "texto"
                },
                {
                    "n": "Enlace",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_alertas_municipios",
            "nombre": "Municipios de Boyacá cubiertos por alertas tempranas",
            "fuente": "Defensoría del Pueblo · Sistema de Alertas Tempranas (SAT)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "alertas_municipios",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Alertas que lo cubren",
                    "t": "texto"
                },
                {
                    "n": "Riesgo dominante",
                    "t": "texto"
                },
                {
                    "n": "Municipio priorizado",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_oferta_institucional",
            "nombre": "Oferta institucional de seguridad, justicia y convivencia (sedes)",
            "fuente": "Directorios oficiales de cada entidad, compilados por el observatorio. Solo datos institucionales.",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "oferta_institucional",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Tipo de entidad",
                    "t": "texto"
                },
                {
                    "n": "Sede",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Dirección",
                    "t": "texto"
                },
                {
                    "n": "Teléfono",
                    "t": "texto"
                },
                {
                    "n": "Correo institucional",
                    "t": "texto"
                },
                {
                    "n": "Latitud",
                    "t": "numero"
                },
                {
                    "n": "Longitud",
                    "t": "numero"
                },
                {
                    "n": "Cobertura o detalle",
                    "t": "texto"
                },
                {
                    "n": "Fuente",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_oferta_por_municipio",
            "nombre": "Sedes de la oferta institucional por municipio y tipo de entidad",
            "fuente": "Directorios oficiales de cada entidad, compilados por el observatorio. Población: DANE 2026.",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "oferta_por_municipio",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Población 2026",
                    "t": "numero"
                },
                {
                    "n": "Tipo de entidad",
                    "t": "texto"
                },
                {
                    "n": "Sedes",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_frentes",
            "nombre": "Frentes de seguridad por unidad de policía",
            "fuente": "Policía Nacional · frentes de seguridad · datos.gov.co cmxv-8tb9. Fuente sin actualizar desde el 16/09/2020; el tablero la revisa una vez al año.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/cmxv-8tb9.json?$query=SELECT%20metropolitana%2C%20case%28upper%28metropolitana%29%20like%20%27%25BOYAC%25%27%20OR%20upper%28metropolitana%29%20like%20%27%25TUNJA%25%27%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20zona%2C%20count%28%2A%29%20AS%20frentes%2C%20sum%28nro_integrantes%29%20AS%20integrantes%20WHERE%20upper%28estado%29%3D%27ACTIVO%27%20GROUP%20BY%20metropolitana%2C%20ambito%2C%20zona%20LIMIT%205000"
            },
            "columnas": [
                {
                    "n": "Unidad de policía",
                    "o": "metropolitana",
                    "t": "texto"
                },
                {
                    "n": "Ámbito",
                    "o": "ambito",
                    "t": "texto"
                },
                {
                    "n": "Zona",
                    "o": "zona",
                    "t": "texto"
                },
                {
                    "n": "Frentes",
                    "o": "frentes",
                    "t": "numero"
                },
                {
                    "n": "Integrantes",
                    "o": "integrantes",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 8760
        },
        {
            "slug": "seguridad_esal",
            "nombre": "Organizaciones solidarias (ESAL) renovadas por departamento y municipio",
            "fuente": "Unidad Administrativa Especial de Organizaciones Solidarias · datos.gov.co 7bzy-2j2h. Fuente sin actualizar desde el 25/08/2021; el tablero la revisa una vez al año.",
            "origen": "url",
            "origen_cfg": {
                "url": "https://www.datos.gov.co/resource/7bzy-2j2h.json?$query=SELECT%20departamento%2C%20case%28starts_with%28upper%28departamento%29%2C%27BOYAC%27%29%2C%27Boyac%C3%A1%27%2Ctrue%2C%27Resto%20del%20pa%C3%ADs%27%29%20AS%20ambito%2C%20municipio%2C%20sum%28total%29%20AS%20organizaciones%20GROUP%20BY%20departamento%2C%20ambito%2C%20municipio%20LIMIT%205000"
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
                    "n": "Municipio",
                    "o": "municipio",
                    "t": "texto"
                },
                {
                    "n": "Organizaciones",
                    "o": "organizaciones",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 8760
        },
        {
            "slug": "seguridad_migracion",
            "nombre": "Población extranjera en Boyacá por categoría",
            "fuente": "Migración Colombia · Base entregada al observatorio por la entidad (solicitud institucional); se publican solo agregados y las celdas con menos de 5 casos se reservan («<5»).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "migracion",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Nivel 1",
                    "t": "texto"
                },
                {
                    "n": "Nivel 2",
                    "t": "texto"
                },
                {
                    "n": "Nivel 3",
                    "t": "texto"
                },
                {
                    "n": "Periodo",
                    "t": "texto"
                },
                {
                    "n": "Extranjeros",
                    "t": "numero"
                },
                {
                    "n": "Participación (%)",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_indicadores_serie",
            "nombre": "Series anuales de los 110 indicadores del observatorio",
            "fuente": "Hojas de vida de los indicadores 6000-6109 (la fuente de cada indicador está en su ficha).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "indicadores_serie",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Código",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "t": "texto"
                },
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Variable",
                    "t": "texto"
                },
                {
                    "n": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_indicadores_municipio",
            "nombre": "Valores municipales de los indicadores del observatorio",
            "fuente": "Hojas de vida de los indicadores 6000-6109 (la fuente de cada indicador está en su ficha).",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "indicadores_municipio",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Código",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "t": "texto"
                },
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Código DANE",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Variable",
                    "t": "texto"
                },
                {
                    "n": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_plan_decenal",
            "nombre": "Plan Decenal de Seguridad y Convivencia 2026-2036: dimensiones, problemas y factores",
            "fuente": "Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "plan_decenal",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Componente",
                    "t": "texto"
                },
                {
                    "n": "Elemento",
                    "t": "texto"
                },
                {
                    "n": "Detalle",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        },
        {
            "slug": "seguridad_plan_acciones",
            "nombre": "Plan Decenal 2026-2036: acciones estratégicas e iniciativas priorizadas",
            "fuente": "Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "plan_acciones",
                "libro": "seguridad_agregados.xlsx"
            },
            "columnas": [
                {
                    "n": "Estrategia",
                    "t": "texto"
                },
                {
                    "n": "Acción estratégica",
                    "t": "texto"
                },
                {
                    "n": "Objetivo",
                    "t": "texto"
                },
                {
                    "n": "Iniciativa priorizada",
                    "t": "texto"
                },
                {
                    "n": "Iniciativas",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-17 22:58:08",
            "frecuencia_h": 0
        }
    ],
    "categorias": [
        {
            "nombre": "M2 · Protección de la vida e integridad personal",
            "slug": "m2-vida",
            "icono": "fa-heart-pulse",
            "descripcion": "Homicidios, lesiones, muertes en accidentes de transporte, suicidio e intento de suicidio: Boyacá frente al país.",
            "paginas": [
                {
                    "titulo": "Homicidios: Boyacá frente al país",
                    "slug": "homicidios",
                    "descripcion": "Homicidios por año, tasa por 100.000 habitantes y municipios de Boyacá, frente al total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co m8fd-ahd9; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Homicidios · Boyacá, último año",
                            "ds": "seguridad_homicidios_deptos",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_homicidios_deptos",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_homicidios_deptos",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_homicidios_deptos",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Homicidios por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_homicidios_deptos",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Homicidios en Boyacá por año",
                            "ds": "seguridad_homicidios_deptos",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Homicidios por 100.000 habitantes, por departamento",
                            "ds": "seguridad_homicidios_deptos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Homicidios por 100.000 habitantes en los municipios",
                            "ds": "seguridad_homicidios_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con más casos",
                            "ds": "seguridad_homicidios_municipios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 20,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Homicidios por arma o medio · Boyacá",
                            "ds": "seguridad_homicidios_perfil",
                            "x": "Arma o medio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "top": 6,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Homicidios por arma o medio · resto del país",
                            "ds": "seguridad_homicidios_perfil",
                            "x": "Arma o medio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Resto del país"
                                    ]
                                }
                            ],
                            "top": 6,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Víctimas de homicidio por sexo",
                            "ds": "seguridad_homicidios_perfil",
                            "x": "Ámbito",
                            "serie": "Sexo",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Medicina Legal: presuntos homicidios y lesiones",
                    "slug": "medicina-legal",
                    "descripcion": "Cifras definitivas de presuntos homicidios (2015-2024) y lesiones no fatales por contexto (preliminares), con Boyacá frente a Colombia.",
                    "nota_fuente": "Fuente: Instituto Nacional de Medicina Legal y Ciencias Forenses, datos.gov.co vtub-3de2 (presuntos homicidios, cifras definitivas 2015-2024) y 79dd-d24f (lesiones no fatales, preliminares). Comparación: participación de Boyacá en el total nacional y composición por sexo.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Presuntos homicidios · Boyacá",
                            "ds": "seguridad_ml_homicidios",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Presuntos homicidios · Colombia",
                            "ds": "seguridad_ml_homicidios",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Lesiones no fatales · Boyacá",
                            "ds": "seguridad_ml_lesiones",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-user-injured"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Presuntos homicidios de mujeres por año: Boyacá",
                            "ds": "seguridad_ml_homicidios",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma",
                                    "nombre": "Mujeres"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Mujer"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Sexo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "Referencia para el indicador 6011 (feminicidios). No todo homicidio de una mujer es un feminicidio."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Presuntos homicidios por ciclo vital: Boyacá y resto del país",
                            "ds": "seguridad_ml_homicidios",
                            "x": "Ciclo vital",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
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
                            "titulo": "Lesiones no fatales por contexto · Boyacá",
                            "ds": "seguridad_ml_lesiones",
                            "x": "Contexto",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Participación de Boyacá en las lesiones del país, por contexto",
                            "ds": "seguridad_ml_lesiones",
                            "x": "Contexto",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Boyacá / Colombia",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "nota": "Casos de Boyacá sobre el total del contexto en el país."
                        }
                    ]
                },
                {
                    "titulo": "Muertes violentas en Boyacá",
                    "slug": "muertes-violentas",
                    "descripcion": "Homicidios, suicidios, muertes en accidentes de transporte y otras muertes accidentales según Medicina Legal, por sexo, ciclo de vida y municipio.",
                    "nota_fuente": "Fuente: Medicina Legal (INMLCF), base de necropsias de Boyacá entregada al observatorio. Se descartaron 29 hechos ocurridos fuera de Boyacá que traía la base del proveedor anterior. Las bases con registros individuales no se publican: el observatorio las recibe por solicitud institucional y publica solo conteos agregados; toda cifra menor que 5 se reserva («<5») para que ninguna persona sea identificable.",
                    "filtros": [
                        {
                            "col": "Evento",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Homicidio"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Casos en Boyacá · último año",
                            "ds": "seguridad_muertes_violentas",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Casos en el periodo elegido",
                            "ds": "seguridad_muertes_violentas",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-calendar"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con casos",
                            "ds": "seguridad_muertes_violentas",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-map-location-dot",
                            "subtitulo": "De 123"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Casos por año",
                            "ds": "seguridad_muertes_violentas",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Casos por sexo",
                            "ds": "seguridad_muertes_violentas",
                            "x": "Año",
                            "serie": "Categoría",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Sexo"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Casos por ciclo de vida",
                            "ds": "seguridad_muertes_violentas",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Ciclo de vida"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Casos por municipio",
                            "ds": "seguridad_muertes_violentas",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Los municipios con menos de 5 casos en el año aparecen sin dato (reserva estadística)."
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Casos por municipio y año",
                            "ds": "seguridad_muertes_violentas",
                            "columnas": [
                                "Provincia",
                                "Municipio",
                                "Año",
                                "Casos"
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                },
                {
                    "titulo": "Intento de suicidio",
                    "slug": "intento-suicidio",
                    "descripcion": "Casos notificados al SIVIGILA en Boyacá por año, sexo, ciclo de vida y municipio de residencia.",
                    "nota_fuente": "Fuente: Secretaría de Salud de Boyacá · SIVIGILA (evento 356). Son datos de salud (Ley 1581 de 2012). Las bases con registros individuales no se publican: el observatorio las recibe por solicitud institucional y publica solo conteos agregados; toda cifra menor que 5 se reserva («<5») para que ninguna persona sea identificable.",
                    "filtros": [
                        {
                            "col": "Evento",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Intento de suicidio"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Casos en Boyacá · último año",
                            "ds": "seguridad_intento_suicidio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Casos en el periodo elegido",
                            "ds": "seguridad_intento_suicidio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-calendar"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con casos",
                            "ds": "seguridad_intento_suicidio",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-map-location-dot",
                            "subtitulo": "De 123"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Casos por año",
                            "ds": "seguridad_intento_suicidio",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Casos por sexo",
                            "ds": "seguridad_intento_suicidio",
                            "x": "Año",
                            "serie": "Categoría",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Sexo"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Casos por ciclo de vida",
                            "ds": "seguridad_intento_suicidio",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Ciclo de vida"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Casos por municipio",
                            "ds": "seguridad_intento_suicidio",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Los municipios con menos de 5 casos en el año aparecen sin dato (reserva estadística)."
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Casos por municipio y año",
                            "ds": "seguridad_intento_suicidio",
                            "columnas": [
                                "Provincia",
                                "Municipio",
                                "Año",
                                "Casos"
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "M3 · Protección de la mujer, la familia y la niñez",
            "slug": "m3-mujer-familia",
            "icono": "fa-person-dress",
            "descripcion": "Violencia intrafamiliar, violencias sexuales y feminicidios, con foco en mujeres, niñas, niños y adolescentes.",
            "paginas": [
                {
                    "titulo": "Violencia intrafamiliar: Boyacá frente al país",
                    "slug": "violencia-intrafamiliar",
                    "descripcion": "Casos de violencia intrafamiliar valorados por Medicina Legal (2015-2024), por sexo y ciclo vital, con Boyacá frente a Colombia y por municipio.",
                    "nota_fuente": "Fuente: Medicina Legal, datos.gov.co ers2-kerr (cifras definitivas 2015-2024; el tablero la consulta cada 90 días). Comparación: participación de Boyacá en el total nacional y proporción de mujeres víctimas.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Ciclo vital",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Casos · Boyacá",
                            "ds": "seguridad_ml_vif",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Casos · Colombia",
                            "ds": "seguridad_ml_vif",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con casos",
                            "ds": "seguridad_ml_vif_municipios",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-map-location-dot",
                            "subtitulo": "De 123"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Casos por año · Boyacá",
                            "ds": "seguridad_ml_vif",
                            "x": "Año",
                            "serie": "Sexo",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Casos por ciclo vital: Boyacá y resto del país",
                            "ds": "seguridad_ml_vif",
                            "x": "Ciclo vital",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Casos por municipio",
                            "ds": "seguridad_ml_vif_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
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
                            "titulo": "Departamentos con más casos",
                            "ds": "seguridad_ml_vif",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Violencias en Boyacá (Medicina Legal)",
                    "slug": "violencias",
                    "descripcion": "Violencia interpersonal, presunto delito sexual y violencia contra otros familiares valoradas por Medicina Legal en Boyacá, por sexo, ciclo de vida y municipio.",
                    "nota_fuente": "Fuente: Medicina Legal (INMLCF), base de Boyacá entregada al observatorio. La base no distingue la violencia de pareja; en 2025 el municipio es el de atención. Las bases con registros individuales no se publican: el observatorio las recibe por solicitud institucional y publica solo conteos agregados; toda cifra menor que 5 se reserva («<5») para que ninguna persona sea identificable.",
                    "filtros": [
                        {
                            "col": "Evento",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Presunto delito sexual"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Casos en Boyacá · último año",
                            "ds": "seguridad_violencias",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Casos en el periodo elegido",
                            "ds": "seguridad_violencias",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-calendar"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con casos",
                            "ds": "seguridad_violencias",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-map-location-dot",
                            "subtitulo": "De 123"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Casos por año",
                            "ds": "seguridad_violencias",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Casos por sexo",
                            "ds": "seguridad_violencias",
                            "x": "Año",
                            "serie": "Categoría",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Sexo"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Casos por ciclo de vida",
                            "ds": "seguridad_violencias",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Ciclo de vida"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Casos por municipio",
                            "ds": "seguridad_violencias",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Los municipios con menos de 5 casos en el año aparecen sin dato (reserva estadística)."
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Casos por municipio y año",
                            "ds": "seguridad_violencias",
                            "columnas": [
                                "Provincia",
                                "Municipio",
                                "Año",
                                "Casos"
                            ],
                            "fijos": [
                                {
                                    "col": "Desagregación",
                                    "val": [
                                        "Municipio"
                                    ]
                                }
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                },
                {
                    "titulo": "Feminicidios",
                    "slug": "feminicidios",
                    "descripcion": "Feminicidios en Boyacá por año y por municipio de residencia de la víctima en el periodo. Solo totales: con tan pocos casos, cualquier detalle adicional identificaría a la víctima.",
                    "nota_fuente": "Fuente: Medicina Legal (INMLCF), base entregada al observatorio. Pendiente confirmar con la fuente si corresponde a la tipificación penal de feminicidio (Ley 1761 de 2015) o a homicidios de mujeres de Medicina Legal. Las bases con registros individuales no se publican: el observatorio las recibe por solicitud institucional y publica solo conteos agregados; toda cifra menor que 5 se reserva («<5») para que ninguna persona sea identificable.",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "columnas",
                            "titulo": "Feminicidios por año · Boyacá",
                            "ds": "seguridad_feminicidios",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Feminicidios",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Territorio",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "Los años sin barra tienen menos de 5 casos (reserva estadística)."
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Feminicidios por municipio de residencia (todo el periodo)",
                            "ds": "seguridad_feminicidios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Feminicidios",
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
            "nombre": "M4 · Seguridad ciudadana y economías criminales",
            "slug": "m4-seguridad-ciudadana",
            "icono": "fa-user-secret",
            "descripcion": "Hurtos, extorsión, secuestro, amenazas, delitos informáticos y ambientales, víctimas del conflicto y minería en formalización.",
            "paginas": [
                {
                    "titulo": "Hurto a personas",
                    "slug": "hurto-personas",
                    "descripcion": "Hurto a personas en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co 4rxi-8m8d; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Hurto a personas · Boyacá, último año",
                            "ds": "seguridad_hurto_personas",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_hurto_personas",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_hurto_personas",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_hurto_personas",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Hurto a personas por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_hurto_personas",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Hurto a personas en Boyacá por año",
                            "ds": "seguridad_hurto_personas",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Hurto a personas por 100.000 habitantes, por departamento",
                            "ds": "seguridad_hurto_personas",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Hurto a personas por 100.000 habitantes en los municipios",
                            "ds": "seguridad_hurto_personas_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con más casos",
                            "ds": "seguridad_hurto_personas_municipios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 20,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Hurto a residencias",
                    "slug": "hurto-residencias",
                    "descripcion": "Hurto a residencias en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co 7mn7-vzqp; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Hurto a residencias · Boyacá, último año",
                            "ds": "seguridad_hurto_residencias",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_hurto_residencias",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_hurto_residencias",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_hurto_residencias",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Hurto a residencias por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_hurto_residencias",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Hurto a residencias en Boyacá por año",
                            "ds": "seguridad_hurto_residencias",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Hurto a residencias por 100.000 habitantes, por departamento",
                            "ds": "seguridad_hurto_residencias",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Hurto de vehículos",
                    "slug": "hurto-vehiculos",
                    "descripcion": "Hurto de automotores y motocicletas y el arma o medio empleado: Boyacá frente al resto del país.",
                    "nota_fuente": "Fuente: Policía Nacional, datos.gov.co 9vha-vh9n (hurto de automotores y motocicletas; se consulta cada 30 días). Comparación: composición de Boyacá frente a la del resto del país.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de hurto",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Hurtos · Boyacá",
                            "ds": "seguridad_hurto_modalidades",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Hurtos · Colombia",
                            "ds": "seguridad_hurto_modalidades",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Ámbito"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Automotores y motocicletas · Boyacá",
                            "ds": "seguridad_hurto_modalidades",
                            "x": "Tipo de hurto",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "ignorar": [
                                "Tipo de hurto"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Automotores y motocicletas · resto del país",
                            "ds": "seguridad_hurto_modalidades",
                            "x": "Tipo de hurto",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Resto del país"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de hurto"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Arma o medio empleado · Boyacá",
                            "ds": "seguridad_hurto_modalidades",
                            "x": "Arma o medio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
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
                            "orden": "desc",
                            "top": 10,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12
                        }
                    ]
                },
                {
                    "titulo": "Extorsión",
                    "slug": "extorsion",
                    "descripcion": "Extorsión en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co q2ib-t9am; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Extorsión · Boyacá, último año",
                            "ds": "seguridad_extorsion",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_extorsion",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_extorsion",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_extorsion",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Extorsión por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_extorsion",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Extorsión en Boyacá por año",
                            "ds": "seguridad_extorsion",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Extorsión por 100.000 habitantes, por departamento",
                            "ds": "seguridad_extorsion",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Extorsión por 100.000 habitantes en los municipios",
                            "ds": "seguridad_extorsion_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con más casos",
                            "ds": "seguridad_extorsion_municipios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 20,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Secuestro",
                    "slug": "secuestro",
                    "descripcion": "Secuestro en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co d7zw-hpf4; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Secuestro · Boyacá, último año",
                            "ds": "seguridad_secuestro",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_secuestro",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_secuestro",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_secuestro",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Secuestro por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_secuestro",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Secuestro en Boyacá por año",
                            "ds": "seguridad_secuestro",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Secuestro por 100.000 habitantes, por departamento",
                            "ds": "seguridad_secuestro",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Delitos informáticos",
                    "slug": "delitos-informaticos",
                    "descripcion": "Delitos informáticos en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co 4v6r-wu98; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Delitos informáticos · Boyacá, último año",
                            "ds": "seguridad_delitos_informaticos",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_delitos_informaticos",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_delitos_informaticos",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_delitos_informaticos",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Delitos informáticos por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_delitos_informaticos",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Delitos informáticos en Boyacá por año",
                            "ds": "seguridad_delitos_informaticos",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Delitos informáticos por 100.000 habitantes, por departamento",
                            "ds": "seguridad_delitos_informaticos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Delitos contra el medio ambiente",
                    "slug": "delitos-ambientales",
                    "descripcion": "Delitos ambientales en Boyacá por año, tasa por 100.000 habitantes y comparación con el total de Colombia.",
                    "nota_fuente": "Fuente: Ministerio de Defensa Nacional con datos de la Policía Nacional (SIEDCO), datos.gov.co 9zck-qfvc; el tablero la consulta cada 30 días. Comparación: tasa por 100.000 habitantes de Boyacá frente a la de Colombia y participación de Boyacá en el total nacional (población DANE, proyección 2026 para todos los años).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Delitos ambientales · Boyacá, último año",
                            "ds": "seguridad_delitos_ambientales",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Boyacá",
                            "ds": "seguridad_delitos_ambientales",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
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
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tasa por 100.000 hab. · Colombia",
                            "ds": "seguridad_delitos_ambientales",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el país",
                            "ds": "seguridad_delitos_ambientales",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-chart-pie",
                            "subtitulo": "Boyacá tiene el 2,6 % de la población"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Delitos ambientales por 100.000 habitantes: Boyacá y Colombia",
                            "ds": "seguridad_delitos_ambientales",
                            "x": "Año",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "nota": "«Resto del país» es Colombia sin Boyacá. Tasa con la población DANE 2026 de cada territorio."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Delitos ambientales en Boyacá por año",
                            "ds": "seguridad_delitos_ambientales",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto: la fuente publica mes a mes."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Delitos ambientales por 100.000 habitantes, por departamento",
                            "ds": "seguridad_delitos_ambientales",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "razon",
                                    "nombre": "Tasa",
                                    "div": "Población 2026",
                                    "factor": 100000
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Amenazas",
                    "slug": "amenazas",
                    "descripcion": "Denuncias de amenazas por año: Boyacá frente al país y su participación en el total nacional.",
                    "nota_fuente": "Fuente: Policía Nacional, datos.gov.co meew-mguv (se consulta cada 30 días). Comparación: participación de Boyacá en el total nacional.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Amenazas · Boyacá, último año",
                            "ds": "seguridad_amenazas",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Amenazas · Colombia, último año",
                            "ds": "seguridad_amenazas",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "mejor": "menor",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá",
                            "ds": "seguridad_amenazas",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-chart-pie"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Amenazas en Boyacá por año",
                            "ds": "seguridad_amenazas",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Casos"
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
                            "titulo": "Participación de Boyacá en las amenazas del país (%)",
                            "ds": "seguridad_amenazas",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Boyacá / Colombia",
                                    "div": "Casos",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Víctimas del conflicto armado",
                    "slug": "victimas-conflicto",
                    "descripcion": "Personas víctimas por hecho victimizante ocurrido en Boyacá y en el país, y por municipio de ocurrencia.",
                    "nota_fuente": "Fuente: Unidad para las Víctimas · Registro Único de Víctimas, cifra municipal (datos.gov.co 9qih-4vkc), corte del 30/11/2026. Para un corte más reciente se cambia la fecha en la consulta desde el CMS. Comparación: participación de Boyacá en el total nacional.",
                    "filtros": [
                        {
                            "col": "Hecho victimizante",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Víctimas por hechos en Boyacá",
                            "ds": "seguridad_victimas_conflicto",
                            "medidas": [
                                {
                                    "col": "Víctimas en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Víctimas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Víctimas en Colombia",
                            "ds": "seguridad_victimas_conflicto",
                            "medidas": [
                                {
                                    "col": "Víctimas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá",
                            "ds": "seguridad_victimas_conflicto",
                            "medidas": [
                                {
                                    "col": "Víctimas en Boyacá",
                                    "agg": "razon",
                                    "nombre": "Participación",
                                    "div": "Víctimas",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-chart-pie"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Víctimas por hecho en Boyacá",
                            "ds": "seguridad_victimas_conflicto",
                            "x": "Hecho victimizante",
                            "medidas": [
                                {
                                    "col": "Víctimas en Boyacá",
                                    "agg": "suma",
                                    "nombre": "Víctimas"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Víctimas por municipio de ocurrencia",
                            "ds": "seguridad_victimas_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Víctimas",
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
                },
                {
                    "titulo": "Minería en formalización (RUCOM)",
                    "slug": "mineria",
                    "descripcion": "Solicitudes de legalización y formalización minera por departamento y mineral, como señal de actividad minera informal.",
                    "nota_fuente": "Fuente: Agencia Nacional de Minería · RUCOM (datos.gov.co 7amp-4swy). El tablero solo cuenta solicitudes; la fuente publica nombres de personas que no se consultan ni se muestran.",
                    "filtros": [
                        {
                            "col": "Mineral",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Solicitudes en Boyacá",
                            "ds": "seguridad_rucom",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Solicitudes en Colombia",
                            "ds": "seguridad_rucom",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Solicitudes por departamento",
                            "ds": "seguridad_rucom",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "resaltar": "Boyacá",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Mineral solicitado · Boyacá",
                            "ds": "seguridad_rucom",
                            "x": "Mineral",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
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
                            "ignorar": [
                                "Mineral"
                            ],
                            "top": 6,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "M5 · Convivencia ciudadana",
            "slug": "m5-convivencia",
            "icono": "fa-people-arrows",
            "descripcion": "Llamadas a la línea 123 y comportamientos contrarios a la convivencia por municipio, tipo y hora.",
            "paginas": [
                {
                    "titulo": "Línea 123",
                    "slug": "linea-123",
                    "descripcion": "Llamadas atendidas por la línea 123 en Boyacá: tipo de incidente, municipio, franja horaria, día y hora. Haga clic en un tipo o municipio para filtrar.",
                    "nota_fuente": "Fuente: Policía Nacional, base de llamadas a la línea 123 de Boyacá entregada al observatorio. Solo Boyacá: la fuente no publica una base nacional comparable. Los tipos de incidente se agruparon a partir de la descripción final de la llamada.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de incidente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Provincia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Llamadas · último año",
                            "ds": "seguridad_llamadas_123_municipio",
                            "medidas": [
                                {
                                    "col": "Llamadas",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-phone"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Llamadas en el periodo elegido",
                            "ds": "seguridad_llamadas_123_municipio",
                            "medidas": [
                                {
                                    "col": "Llamadas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-calendar",
                            "subtitulo": "El año en curso está incompleto"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con llamadas",
                            "ds": "seguridad_llamadas_123_municipio",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-map-location-dot"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Llamadas por tipo de incidente",
                            "ds": "seguridad_llamadas_123_municipio",
                            "x": "Tipo de incidente",
                            "medidas": [
                                {
                                    "col": "Llamadas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Llamadas por municipio",
                            "ds": "seguridad_llamadas_123_municipio",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Llamadas",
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
                            "tipo": "lineas",
                            "titulo": "Llamadas por mes",
                            "ds": "seguridad_llamadas_123_tiempo",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Llamadas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s"
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Llamadas por día de la semana y hora",
                            "ds": "seguridad_llamadas_123_tiempo",
                            "filas": "Día de la semana",
                            "columnas_pivot": "Hora",
                            "medidas": [
                                {
                                    "col": "Llamadas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Llamadas por franja horaria",
                            "ds": "seguridad_llamadas_123_municipio",
                            "x": "Franja horaria",
                            "medidas": [
                                {
                                    "col": "Llamadas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Indicadores de convivencia",
                    "slug": "indicadores-convivencia",
                    "descripcion": "Los 20 indicadores de convivencia (riñas, ruido, consumo en espacio público, medidas correctivas…) según sus hojas de vida. Elija el indicador.",
                    "nota_fuente": "Fuente: hojas de vida 6026-6045 (Policía Nacional · Registro Nacional de Medidas Correctivas y línea 123). La base del RNMC no está publicada: se muestran las cifras de las fichas.",
                    "filtros": [
                        {
                            "col": "Indicador",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "lineas",
                            "titulo": "Serie anual",
                            "ds": "seguridad_indicadores_serie",
                            "x": "Año",
                            "serie": "Variable",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "M5 · Convivencia ciudadana"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Por municipio",
                            "ds": "seguridad_indicadores_municipio",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "M5 · Convivencia ciudadana"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "M6 · Respuesta institucional y acceso a la justicia",
            "slug": "m6-justicia",
            "icono": "fa-scale-balanced",
            "descripcion": "Capturas, conciliación, población privada de la libertad, emergencias atendidas y alertas tempranas.",
            "paginas": [
                {
                    "titulo": "Capturas y conciliación",
                    "slug": "capturas-conciliacion",
                    "descripcion": "Capturas registradas por la Policía y solicitudes de conciliación extrajudicial: Boyacá frente al país.",
                    "nota_fuente": "Fuente: Policía Nacional, datos.gov.co 3jdh-nmwu (capturas) y Ministerio de Justicia y del Derecho · SICAAC, xm4c-2rks (conciliación). Comparación: participación de Boyacá en el total nacional.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Capturas · Boyacá",
                            "ds": "seguridad_capturas",
                            "medidas": [
                                {
                                    "col": "Capturas",
                                    "agg": "suma"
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
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-handcuffs"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Capturas · Colombia",
                            "ds": "seguridad_capturas",
                            "medidas": [
                                {
                                    "col": "Capturas",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Solicitudes de conciliación · Boyacá",
                            "ds": "seguridad_conciliacion",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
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
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-handshake"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Solicitudes de conciliación · Colombia",
                            "ds": "seguridad_conciliacion",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Ámbito",
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Capturas en Boyacá por año",
                            "ds": "seguridad_capturas",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Capturas",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Conciliación en Boyacá por área",
                            "ds": "seguridad_conciliacion",
                            "x": "Área",
                            "medidas": [
                                {
                                    "col": "Solicitudes",
                                    "agg": "suma"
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
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Población privada de la libertad",
                    "slug": "inpec",
                    "descripcion": "Personas en los establecimientos del INPEC en Boyacá y en el país, por sexo y situación jurídica.",
                    "nota_fuente": "Fuente: INPEC, datos.gov.co 58aq-7nep (último corte publicado). Comparación: participación de los establecimientos de Boyacá en la población intramural del país.",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Personas privadas de la libertad · Boyacá",
                            "ds": "seguridad_inpec",
                            "medidas": [
                                {
                                    "col": "Total",
                                    "agg": "suma",
                                    "nombre": "Personas"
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
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Mujeres · Boyacá",
                            "ds": "seguridad_inpec",
                            "medidas": [
                                {
                                    "col": "Mujeres",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-person-dress"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Sindicados (sin condena) · Boyacá",
                            "ds": "seguridad_inpec",
                            "medidas": [
                                {
                                    "col": "Sindicados",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-gavel"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Población por establecimiento de Boyacá",
                            "ds": "seguridad_inpec",
                            "x": "Establecimiento",
                            "medidas": [
                                {
                                    "col": "Hombres",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Mujeres",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "fijos": [
                                {
                                    "col": "Ámbito",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Situación jurídica: Boyacá y resto del país",
                            "ds": "seguridad_inpec",
                            "x": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Condenados",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Sindicados",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Emergencias atendidas",
                    "slug": "emergencias",
                    "descripcion": "Emergencias atendidas por los organismos de socorro en Boyacá por tipo de evento y municipio.",
                    "nota_fuente": "Fuente: Gobernación de Boyacá, datos.gov.co xsag-hp7j. Fuente sin actualizar desde el 25/07/2023; solo Boyacá (no hay serie nacional comparable).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de evento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Emergencias atendidas",
                            "ds": "seguridad_emergencias",
                            "medidas": [
                                {
                                    "col": "Eventos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-truck-medical"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con emergencias",
                            "ds": "seguridad_emergencias",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-map-location-dot"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Emergencias por tipo de evento",
                            "ds": "seguridad_emergencias",
                            "x": "Tipo de evento",
                            "medidas": [
                                {
                                    "col": "Eventos",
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
                            "tipo": "mapa",
                            "titulo": "Emergencias por municipio",
                            "ds": "seguridad_emergencias",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Eventos",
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
                },
                {
                    "titulo": "Alertas tempranas",
                    "slug": "alertas-tempranas",
                    "descripcion": "Alertas tempranas de la Defensoría del Pueblo vigentes que cubren municipios de Boyacá y los riesgos que advierten.",
                    "nota_fuente": "Fuente: Defensoría del Pueblo · Sistema de Alertas Tempranas. Compilación del observatorio a partir de las alertas publicadas.",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "mapa",
                            "titulo": "Municipios cubiertos por alertas tempranas",
                            "ds": "seguridad_alertas_municipios",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Municipio priorizado",
                                    "agg": "suma",
                                    "nombre": "Cubierto"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Municipios y riesgo dominante",
                            "ds": "seguridad_alertas_municipios",
                            "columnas": [
                                "Provincia",
                                "Municipio",
                                "Alertas que lo cubren",
                                "Riesgo dominante"
                            ],
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Alertas tempranas",
                            "ds": "seguridad_alertas_tempranas",
                            "columnas": [
                                "Alerta temprana",
                                "Tipo",
                                "Fecha de emisión",
                                "Municipios de Boyacá",
                                "Riesgos principales"
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "M7 · Capacidad institucional y territorio",
            "slug": "m7-capacidad",
            "icono": "fa-building-shield",
            "descripcion": "Dónde están las sedes de policía, justicia, comisarías, bomberos y socorro, y la organización comunitaria.",
            "paginas": [
                {
                    "titulo": "Oferta institucional por municipio",
                    "slug": "oferta-institucional",
                    "descripcion": "Sedes de seguridad, justicia y convivencia por municipio y tipo de entidad, y por cada 10.000 habitantes. Haga clic en un tipo de entidad para filtrar.",
                    "nota_fuente": "Fuente: directorios oficiales de cada entidad (Policía, Rama Judicial, Fiscalía, INPEC, Defensa Civil, Cruz Roja, bomberos…), compilados por el observatorio. Solo datos institucionales: no incluye nombres de funcionarios.",
                    "filtros": [
                        {
                            "col": "Tipo de entidad",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Provincia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Sedes",
                            "ds": "seguridad_oferta_por_municipio",
                            "medidas": [
                                {
                                    "col": "Sedes",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-building"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con al menos una sede",
                            "ds": "seguridad_oferta_por_municipio",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-map-location-dot",
                            "subtitulo": "De 123"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tipos de entidad",
                            "ds": "seguridad_oferta_por_municipio",
                            "medidas": [
                                {
                                    "col": "Tipo de entidad",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-sitemap"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Sedes por municipio",
                            "ds": "seguridad_oferta_por_municipio",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Sedes",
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
                            "titulo": "Sedes por tipo de entidad",
                            "ds": "seguridad_oferta_por_municipio",
                            "x": "Tipo de entidad",
                            "medidas": [
                                {
                                    "col": "Sedes",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Directorio institucional",
                            "ds": "seguridad_oferta_institucional",
                            "columnas": [
                                "Tipo de entidad",
                                "Sede",
                                "Municipio",
                                "Dirección",
                                "Teléfono",
                                "Correo institucional"
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                },
                {
                    "titulo": "Organización comunitaria",
                    "slug": "organizacion-comunitaria",
                    "descripcion": "Frentes de seguridad ciudadana y organizaciones solidarias: Boyacá frente al país.",
                    "nota_fuente": "Fuentes: Policía Nacional, datos.gov.co cmxv-8tb9 (frentes de seguridad; fuente sin actualizar desde el 16/09/2020) y Organizaciones Solidarias, 7bzy-2j2h (ESAL renovadas; fuente sin actualizar desde el 25/08/2021).",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Frentes de seguridad activos · Boyacá",
                            "ds": "seguridad_frentes",
                            "medidas": [
                                {
                                    "col": "Frentes",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-people-roof"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Frentes de seguridad · Colombia",
                            "ds": "seguridad_frentes",
                            "medidas": [
                                {
                                    "col": "Frentes",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Organizaciones solidarias · Boyacá",
                            "ds": "seguridad_esal",
                            "medidas": [
                                {
                                    "col": "Organizaciones",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-hand-holding-heart"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Organizaciones solidarias · Colombia",
                            "ds": "seguridad_esal",
                            "medidas": [
                                {
                                    "col": "Organizaciones",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Frentes de seguridad por unidad de policía",
                            "ds": "seguridad_frentes",
                            "x": "Unidad de policía",
                            "medidas": [
                                {
                                    "col": "Frentes",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 20,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Organizaciones solidarias por municipio",
                            "ds": "seguridad_esal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Organizaciones",
                                    "agg": "suma"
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
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Población extranjera",
                    "slug": "migracion",
                    "descripcion": "Población extranjera en Boyacá por categoría migratoria y periodo.",
                    "nota_fuente": "Fuente: Migración Colombia, cifras entregadas al observatorio. Se corrigieron los separadores de miles y los porcentajes de la tabla del proveedor anterior.",
                    "filtros": [
                        {
                            "col": "Periodo",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "barras",
                            "titulo": "Extranjeros por categoría",
                            "ds": "seguridad_migracion",
                            "x": "Nivel 1",
                            "medidas": [
                                {
                                    "col": "Extranjeros",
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
                            "tipo": "tabla",
                            "titulo": "Detalle",
                            "ds": "seguridad_migracion",
                            "columnas": [
                                "Categoría",
                                "Nivel 1",
                                "Nivel 2",
                                "Periodo",
                                "Extranjeros",
                                "Participación (%)"
                            ],
                            "ancho": 6
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "M8 · Participación ciudadana y percepción",
            "slug": "m8-percepcion",
            "icono": "fa-comments",
            "descripcion": "Encuesta ciudadana del Plan Decenal (2026): percepción de seguridad, victimización, denuncia y confianza institucional.",
            "paginas": [
                {
                    "titulo": "Encuesta ciudadana",
                    "slug": "encuesta",
                    "descripcion": "Resultados de los 29 indicadores de la encuesta ciudadana del Plan Decenal. Elija el indicador.",
                    "nota_fuente": "Fuente: encuesta ciudadana del Plan Decenal de Seguridad y Convivencia (2026), hojas de vida 6075-6103. Las respuestas individuales no se publican; los municipios con menos de 5 respuestas se reservan. Sin comparación nacional: es una encuesta departamental.",
                    "filtros": [
                        {
                            "col": "Indicador",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "barras",
                            "titulo": "Resultado del indicador",
                            "ds": "seguridad_indicadores_serie",
                            "x": "Variable",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "M8 · Participación ciudadana y percepción"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Por municipio",
                            "ds": "seguridad_indicadores_municipio",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "M8 · Participación ciudadana y percepción"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Municipios con menos de 5 respuestas aparecen sin dato."
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "M9 · Acciones estratégicas y avance del Plan 2036",
            "slug": "m9-plan-2036",
            "icono": "fa-list-check",
            "descripcion": "Dimensiones, problemas, factores de cambio, acciones estratégicas e iniciativas priorizadas del Plan Decenal 2026-2036.",
            "paginas": [
                {
                    "titulo": "Plan Decenal 2026-2036",
                    "slug": "plan-decenal",
                    "descripcion": "Cómo está organizado el Plan y qué acciones e iniciativas prioriza.",
                    "nota_fuente": "Fuente: Gobernación de Boyacá · Plan Decenal de Seguridad y Convivencia Ciudadana 2026-2036 (hojas de vida 6104-6109).",
                    "filtros": [
                        {
                            "col": "Estrategia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Acciones estratégicas",
                            "ds": "seguridad_plan_acciones",
                            "medidas": [
                                {
                                    "col": "Acción estratégica",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-list-check"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Iniciativas priorizadas",
                            "ds": "seguridad_plan_acciones",
                            "medidas": [
                                {
                                    "col": "Iniciativas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-lightbulb"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Estrategias",
                            "ds": "seguridad_plan_acciones",
                            "medidas": [
                                {
                                    "col": "Estrategia",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-chess"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Iniciativas por estrategia",
                            "ds": "seguridad_plan_acciones",
                            "x": "Estrategia",
                            "medidas": [
                                {
                                    "col": "Iniciativas",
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
                            "tipo": "tabla",
                            "titulo": "Dimensiones, problemas y factores de cambio",
                            "ds": "seguridad_plan_decenal",
                            "columnas": [
                                "Componente",
                                "Elemento",
                                "Detalle"
                            ],
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Acciones e iniciativas priorizadas",
                            "ds": "seguridad_plan_acciones",
                            "columnas": [
                                "Estrategia",
                                "Acción estratégica",
                                "Iniciativa priorizada",
                                "Iniciativas"
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                }
            ]
        }
    ]
}