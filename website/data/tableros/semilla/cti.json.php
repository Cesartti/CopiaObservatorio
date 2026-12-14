<?php http_response_code(404); exit; __halt_compiler();
{
    "tablero": {
        "titulo": "Tablero de datos del Observatorio de Ciencia, Tecnología e Innovación",
        "descripcion": "Propiedad industrial, inversión, investigadores, grupos, revistas, posgrados y museos de Boyacá, y el acceso, la infraestructura, el uso y la seguridad de las TIC frente al país y la región. Filtre, compare y descargue los datos.",
        "activo": 1,
        "en_micrositio": 0
    },
    "datasets": [
        {
            "slug": "cti_disenos_industriales",
            "nombre": "Diseños industriales de residentes en Boyacá",
            "fuente": "Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial (CIGEPI)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Diseños industriales",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Tipo de solicitud",
                    "o": "Tipo de solicitud",
                    "t": "texto",
                    "valores": {
                        "Diseño industrial presentado": "Presentado",
                        "Diseño industrial concedido": "Concedido"
                    }
                },
                {
                    "n": "Dimensión",
                    "t": "texto"
                },
                {
                    "n": "Mes",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Cuidad",
                    "t": "texto",
                    "valores": {
                        "Güicán de la Sierra": "Güicán de la Sierra",
                        "Santa Rosa de Viterbo": "Santa Rosa de Viterbo",
                        "Guican de la Sierra": "Güicán de la Sierra",
                        "San Pablo de Borbur": "San Pablo de Borbur",
                        "San Luis de Gaceno": "San Luis de Gaceno",
                        "San Miguel de Sema": "San Miguel de Sema",
                        "San José de Pare": "San José de Pare",
                        "San Jose de Pare": "San José de Pare",
                        "Labranzagrande": "Labranzagrande",
                        "Puerto Boyacá": "Puerto Boyacá",
                        "Villa de Leiva": "Villa de Leyva",
                        "Villa de Leyva": "Villa de Leyva",
                        "Chiquinquirá": "Chiquinquirá",
                        "Puerto Boyaca": "Puerto Boyacá",
                        "Campohermoso": "Campohermoso",
                        "Chiquinquira": "Chiquinquirá",
                        "Nuevo Colón": "Nuevo Colón",
                        "Santa María": "Santa María",
                        "Santa Sofía": "Santa Sofía",
                        "Sutamarchán": "Sutamarchán",
                        "Ventaquemada": "Ventaquemada",
                        "Covarachía": "Covarachía",
                        "Gachantivá": "Gachantivá",
                        "La Victoria": "La Victoria",
                        "Nuevo Colon": "Nuevo Colón",
                        "Paz de Río": "Paz de Río",
                        "San Eduardo": "San Eduardo",
                        "Santa Maria": "Santa María",
                        "Santa Sofia": "Santa Sofía",
                        "Sativanorte": "Sativanorte",
                        "Sutamarchan": "Sutamarchán",
                        "Betéitiva": "Betéitiva",
                        "Buenavista": "Buenavista",
                        "Chitaraque": "Chitaraque",
                        "Covarachia": "Covarachía",
                        "Firavitoba": "Firavitoba",
                        "Gachantiva": "Gachantivá",
                        "Guacamayas": "Guacamayas",
                        "La Capilla": "La Capilla",
                        "Miraflores": "Miraflores",
                        "Moniquirá": "Moniquirá",
                        "Paz de Rio": "Paz de Río",
                        "Ramiriquí": "Ramiriquí",
                        "Sotaquirá": "Sotaquirá",
                        "Viracachá": "Viracachá",
                        "Aquitania": "Aquitania",
                        "Beteitiva": "Betéitiva",
                        "Busbanzá": "Busbanzá",
                        "Chinavita": "Chinavita",
                        "Chíquiza": "Chíquiza",
                        "El Espino": "El Espino",
                        "Moniquira": "Moniquirá",
                        "Pachavita": "Pachavita",
                        "Ramiriqui": "Ramiriquí",
                        "San Mateo": "San Mateo",
                        "Sativasur": "Sativasur",
                        "Siachoque": "Siachoque",
                        "Somondoco": "Somondoco",
                        "Sotaquira": "Sotaquirá",
                        "Sutatenza": "Sutatenza",
                        "Tipacoque": "Tipacoque",
                        "Tununguá": "Tununguá",
                        "Turmequé": "Turmequé",
                        "Viracacha": "Viracachá",
                        "Zetaquira": "Zetaquira",
                        "Arcabuco": "Arcabuco",
                        "Briceño": "Briceño",
                        "Busbanza": "Busbanzá",
                        "Chiquiza": "Chíquiza",
                        "Chivatá": "Chivatá",
                        "Ciénega": "Ciénega",
                        "Corrales": "Corrales",
                        "Cuítiva": "Cuítiva",
                        "Cómbita": "Cómbita",
                        "El Cocuy": "El Cocuy",
                        "Floresta": "Floresta",
                        "Guateque": "Guateque",
                        "Guayatá": "Guayatá",
                        "Jenesano": "Jenesano",
                        "La Uvita": "La Uvita",
                        "Motavita": "Motavita",
                        "Pajarito": "Pajarito",
                        "Panqueba": "Panqueba",
                        "Quípama": "Quípama",
                        "Ráquira": "Ráquira",
                        "Sogamoso": "Sogamoso",
                        "Susacón": "Susacón",
                        "Sáchica": "Sáchica",
                        "Tibasosa": "Tibasosa",
                        "Tinjacá": "Tinjacá",
                        "Tunungua": "Tununguá",
                        "Turmeque": "Turmequé",
                        "Almeida": "Almeida",
                        "Boavita": "Boavita",
                        "Boyacá": "Boyacá",
                        "Briceno": "Briceño",
                        "Cerinza": "Cerinza",
                        "Chiscas": "Chiscas",
                        "Chivata": "Chivatá",
                        "Cienega": "Ciénega",
                        "Combita": "Cómbita",
                        "Cubará": "Cubará",
                        "Cucaita": "Cucaita",
                        "Cuitiva": "Cuítiva",
                        "Duitama": "Duitama",
                        "Garagoa": "Garagoa",
                        "Guayata": "Guayatá",
                        "Gámeza": "Gámeza",
                        "Jericó": "Jericó",
                        "Macanal": "Macanal",
                        "Maripí": "Maripí",
                        "Monguí": "Monguí",
                        "Oicatá": "Oicatá",
                        "Otanche": "Otanche",
                        "Quipama": "Quípama",
                        "Raquira": "Ráquira",
                        "Rondón": "Rondón",
                        "Saboyá": "Saboyá",
                        "Sachica": "Sáchica",
                        "Samacá": "Samacá",
                        "Santana": "Santana",
                        "Socotá": "Socotá",
                        "Soracá": "Soracá",
                        "Susacon": "Susacón",
                        "Tibaná": "Tibaná",
                        "Tinjaca": "Tinjacá",
                        "Togüí": "Togüí",
                        "Tutazá": "Tutazá",
                        "Tópaga": "Tópaga",
                        "Úmbita": "Úmbita",
                        "Belén": "Belén",
                        "Berbeo": "Berbeo",
                        "Boyaca": "Boyacá",
                        "Caldas": "Caldas",
                        "Chivor": "Chivor",
                        "Cubara": "Cubará",
                        "Gameza": "Gámeza",
                        "Guican": "Güicán de la Sierra",
                        "Jerico": "Jericó",
                        "Maripi": "Maripí",
                        "Mongua": "Mongua",
                        "Mongui": "Monguí",
                        "Oicata": "Oicatá",
                        "Rondon": "Rondón",
                        "Saboya": "Saboyá",
                        "Samaca": "Samacá",
                        "Soatá": "Soatá",
                        "Socota": "Socotá",
                        "Soraca": "Soracá",
                        "Tibana": "Tibaná",
                        "Topaga": "Tópaga",
                        "Tutaza": "Tutazá",
                        "Umbita": "Úmbita",
                        "Belen": "Belén",
                        "Chita": "Chita",
                        "Coper": "Coper",
                        "Nobsa": "Nobsa",
                        "Paipa": "Paipa",
                        "Pauna": "Pauna",
                        "Pesca": "Pesca",
                        "Pisba": "Pisba",
                        "Páez": "Páez",
                        "Soata": "Soatá",
                        "Socha": "Socha",
                        "Tasco": "Tasco",
                        "Tenza": "Tenza",
                        "Togui": "Togüí",
                        "Tunja": "Tunja",
                        "Muzo": "Muzo",
                        "Paez": "Páez",
                        "Paya": "Paya",
                        "Sora": "Sora",
                        "Toca": "Toca",
                        "Tota": "Tota",
                        "Tuta": "Tuta",
                        "Iza": "Iza"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_patentes",
            "nombre": "Patentes de residentes en Boyacá",
            "fuente": "Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial (CIGEPI)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Patentes",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Tipo de solicitud",
                    "o": "Tipo de solicitud",
                    "t": "texto",
                    "valores": {
                        "Patentes presentadas": "Presentadas",
                        "Patentes publicadas": "Publicadas",
                        "Patentes concedidas": "Concedidas"
                    }
                },
                {
                    "n": "Naturaleza",
                    "o": "Naturaleza",
                    "t": "texto",
                    "valores": {
                        "Patente de Modelo": "Modelo de utilidad",
                        "Patente de Invenci": "Invención"
                    }
                },
                {
                    "n": "Sector tecnológico",
                    "o": "Sector",
                    "t": "texto"
                },
                {
                    "n": "Mes",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Ciudad",
                    "t": "texto",
                    "valores": {
                        "Güicán de la Sierra": "Güicán de la Sierra",
                        "Santa Rosa de Viterbo": "Santa Rosa de Viterbo",
                        "Guican de la Sierra": "Güicán de la Sierra",
                        "San Pablo de Borbur": "San Pablo de Borbur",
                        "San Luis de Gaceno": "San Luis de Gaceno",
                        "San Miguel de Sema": "San Miguel de Sema",
                        "San José de Pare": "San José de Pare",
                        "San Jose de Pare": "San José de Pare",
                        "Labranzagrande": "Labranzagrande",
                        "Puerto Boyacá": "Puerto Boyacá",
                        "Villa de Leiva": "Villa de Leyva",
                        "Villa de Leyva": "Villa de Leyva",
                        "Chiquinquirá": "Chiquinquirá",
                        "Puerto Boyaca": "Puerto Boyacá",
                        "Campohermoso": "Campohermoso",
                        "Chiquinquira": "Chiquinquirá",
                        "Nuevo Colón": "Nuevo Colón",
                        "Santa María": "Santa María",
                        "Santa Sofía": "Santa Sofía",
                        "Sutamarchán": "Sutamarchán",
                        "Ventaquemada": "Ventaquemada",
                        "Covarachía": "Covarachía",
                        "Gachantivá": "Gachantivá",
                        "La Victoria": "La Victoria",
                        "Nuevo Colon": "Nuevo Colón",
                        "Paz de Río": "Paz de Río",
                        "San Eduardo": "San Eduardo",
                        "Santa Maria": "Santa María",
                        "Santa Sofia": "Santa Sofía",
                        "Sativanorte": "Sativanorte",
                        "Sutamarchan": "Sutamarchán",
                        "Betéitiva": "Betéitiva",
                        "Buenavista": "Buenavista",
                        "Chitaraque": "Chitaraque",
                        "Covarachia": "Covarachía",
                        "Firavitoba": "Firavitoba",
                        "Gachantiva": "Gachantivá",
                        "Guacamayas": "Guacamayas",
                        "La Capilla": "La Capilla",
                        "Miraflores": "Miraflores",
                        "Moniquirá": "Moniquirá",
                        "Paz de Rio": "Paz de Río",
                        "Ramiriquí": "Ramiriquí",
                        "Sotaquirá": "Sotaquirá",
                        "Viracachá": "Viracachá",
                        "Aquitania": "Aquitania",
                        "Beteitiva": "Betéitiva",
                        "Busbanzá": "Busbanzá",
                        "Chinavita": "Chinavita",
                        "Chíquiza": "Chíquiza",
                        "El Espino": "El Espino",
                        "Moniquira": "Moniquirá",
                        "Pachavita": "Pachavita",
                        "Ramiriqui": "Ramiriquí",
                        "San Mateo": "San Mateo",
                        "Sativasur": "Sativasur",
                        "Siachoque": "Siachoque",
                        "Somondoco": "Somondoco",
                        "Sotaquira": "Sotaquirá",
                        "Sutatenza": "Sutatenza",
                        "Tipacoque": "Tipacoque",
                        "Tununguá": "Tununguá",
                        "Turmequé": "Turmequé",
                        "Viracacha": "Viracachá",
                        "Zetaquira": "Zetaquira",
                        "Arcabuco": "Arcabuco",
                        "Briceño": "Briceño",
                        "Busbanza": "Busbanzá",
                        "Chiquiza": "Chíquiza",
                        "Chivatá": "Chivatá",
                        "Ciénega": "Ciénega",
                        "Corrales": "Corrales",
                        "Cuítiva": "Cuítiva",
                        "Cómbita": "Cómbita",
                        "El Cocuy": "El Cocuy",
                        "Floresta": "Floresta",
                        "Guateque": "Guateque",
                        "Guayatá": "Guayatá",
                        "Jenesano": "Jenesano",
                        "La Uvita": "La Uvita",
                        "Motavita": "Motavita",
                        "Pajarito": "Pajarito",
                        "Panqueba": "Panqueba",
                        "Quípama": "Quípama",
                        "Ráquira": "Ráquira",
                        "Sogamoso": "Sogamoso",
                        "Susacón": "Susacón",
                        "Sáchica": "Sáchica",
                        "Tibasosa": "Tibasosa",
                        "Tinjacá": "Tinjacá",
                        "Tunungua": "Tununguá",
                        "Turmeque": "Turmequé",
                        "Almeida": "Almeida",
                        "Boavita": "Boavita",
                        "Boyacá": "Boyacá",
                        "Briceno": "Briceño",
                        "Cerinza": "Cerinza",
                        "Chiscas": "Chiscas",
                        "Chivata": "Chivatá",
                        "Cienega": "Ciénega",
                        "Combita": "Cómbita",
                        "Cubará": "Cubará",
                        "Cucaita": "Cucaita",
                        "Cuitiva": "Cuítiva",
                        "Duitama": "Duitama",
                        "Garagoa": "Garagoa",
                        "Guayata": "Guayatá",
                        "Gámeza": "Gámeza",
                        "Jericó": "Jericó",
                        "Macanal": "Macanal",
                        "Maripí": "Maripí",
                        "Monguí": "Monguí",
                        "Oicatá": "Oicatá",
                        "Otanche": "Otanche",
                        "Quipama": "Quípama",
                        "Raquira": "Ráquira",
                        "Rondón": "Rondón",
                        "Saboyá": "Saboyá",
                        "Sachica": "Sáchica",
                        "Samacá": "Samacá",
                        "Santana": "Santana",
                        "Socotá": "Socotá",
                        "Soracá": "Soracá",
                        "Susacon": "Susacón",
                        "Tibaná": "Tibaná",
                        "Tinjaca": "Tinjacá",
                        "Togüí": "Togüí",
                        "Tutazá": "Tutazá",
                        "Tópaga": "Tópaga",
                        "Úmbita": "Úmbita",
                        "Belén": "Belén",
                        "Berbeo": "Berbeo",
                        "Boyaca": "Boyacá",
                        "Caldas": "Caldas",
                        "Chivor": "Chivor",
                        "Cubara": "Cubará",
                        "Gameza": "Gámeza",
                        "Guican": "Güicán de la Sierra",
                        "Jerico": "Jericó",
                        "Maripi": "Maripí",
                        "Mongua": "Mongua",
                        "Mongui": "Monguí",
                        "Oicata": "Oicatá",
                        "Rondon": "Rondón",
                        "Saboya": "Saboyá",
                        "Samaca": "Samacá",
                        "Soatá": "Soatá",
                        "Socota": "Socotá",
                        "Soraca": "Soracá",
                        "Tibana": "Tibaná",
                        "Topaga": "Tópaga",
                        "Tutaza": "Tutazá",
                        "Umbita": "Úmbita",
                        "Belen": "Belén",
                        "Chita": "Chita",
                        "Coper": "Coper",
                        "Nobsa": "Nobsa",
                        "Paipa": "Paipa",
                        "Pauna": "Pauna",
                        "Pesca": "Pesca",
                        "Pisba": "Pisba",
                        "Páez": "Páez",
                        "Soata": "Soatá",
                        "Socha": "Socha",
                        "Tasco": "Tasco",
                        "Tenza": "Tenza",
                        "Togui": "Togüí",
                        "Tunja": "Tunja",
                        "Muzo": "Muzo",
                        "Paez": "Páez",
                        "Paya": "Paya",
                        "Sora": "Sora",
                        "Toca": "Toca",
                        "Tota": "Tota",
                        "Tuta": "Tuta",
                        "Iza": "Iza"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_inversion_acti",
            "nombre": "Inversión en actividades de ciencia, tecnología e innovación (ACTI)",
            "fuente": "Minciencias · La ciencia en cifras (inversión en ACTI e I+D)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Proyectos de investigación e in",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "I+D",
                    "t": "numero"
                },
                {
                    "n": "Formación científica",
                    "o": "Formación",
                    "t": "numero"
                },
                {
                    "n": "Servicios científicos",
                    "o": "Servicios",
                    "t": "numero"
                },
                {
                    "n": "Administración",
                    "o": "Adminstración",
                    "t": "numero"
                },
                {
                    "n": "Innovación",
                    "t": "numero"
                },
                {
                    "n": "Total ACTI",
                    "t": "numero"
                },
                {
                    "n": "PIB (miles de millones)",
                    "o": "PIB (mil-mill)",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_investigadores",
            "nombre": "Investigadores reconocidos por Minciencias con residencia en Boyacá",
            "fuente": "Minciencias · convocatorias de reconocimiento y medición de grupos e investigadores (ScienTI)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Investigadores Reconocidos",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Convocatoria",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "o": "Año Convocatoria",
                    "t": "anio"
                },
                {
                    "n": "Gran área",
                    "o": "Gran Área",
                    "t": "texto"
                },
                {
                    "n": "Área del conocimiento",
                    "o": "Área del Conocimiento",
                    "t": "texto"
                },
                {
                    "n": "Género",
                    "t": "texto"
                },
                {
                    "n": "Nivel de formación",
                    "o": "Nivel de Formación",
                    "t": "texto",
                    "valores": {
                        "Maestría": "Maestría",
                        "Pregrado": "Pregrado universitario"
                    }
                },
                {
                    "n": "Categoría",
                    "o": "Categoría",
                    "t": "texto",
                    "valores": {
                        "Investigador Junior": "Junior",
                        "Investigador Asociado": "Asociado",
                        "Investigador Sénior": "Sénior",
                        "Investigador Emérito": "Emérito"
                    }
                },
                {
                    "n": "Grupo de edad",
                    "o": "Edad Entera",
                    "t": "texto",
                    "valores": {
                        "2": "20 a 29 años",
                        "3": "30 a 39 años",
                        "4": "40 a 49 años",
                        "5": "50 a 59 años",
                        "6": "60 a 69 años",
                        "7": "70 años o más",
                        "8": "70 años o más",
                        "9": "70 años o más"
                    }
                },
                {
                    "n": "Municipio",
                    "o": "Codigo Dane Municipio",
                    "t": "texto",
                    "valores": {
                        "15001": "Tunja",
                        "15238": "Duitama",
                        "15759": "Sogamoso",
                        "15407": "Villa de Leyva",
                        "15": "Otros municipios"
                    }
                },
                {
                    "n": "Institución de afiliación",
                    "o": "Institución de Afiliación",
                    "t": "texto",
                    "valores": {
                        "Universidad Pedagogica Y Tecnologica": "Universidad Pedagógica y Tecnológica de Colombia (UPTC)",
                        "Universidad De Boyaca": "Universidad de Boyacá",
                        "Universidad Santo Tomas": "Universidad Santo Tomás",
                        "Fundacion Universitaria Juan De Castellanos": "Fundación Universitaria Juan de Castellanos",
                        "Universidad Nacional Abierta": "Universidad Nacional Abierta y a Distancia (UNAD)",
                        "a": "Otras instituciones",
                        "b": "Otras instituciones",
                        "c": "Otras instituciones",
                        "d": "Otras instituciones",
                        "e": "Otras instituciones",
                        "f": "Otras instituciones",
                        "g": "Otras instituciones",
                        "h": "Otras instituciones",
                        "i": "Otras instituciones",
                        "j": "Otras instituciones",
                        "k": "Otras instituciones",
                        "l": "Otras instituciones",
                        "m": "Otras instituciones",
                        "n": "Otras instituciones",
                        "o": "Otras instituciones",
                        "p": "Otras instituciones",
                        "q": "Otras instituciones",
                        "r": "Otras instituciones",
                        "s": "Otras instituciones",
                        "t": "Otras instituciones",
                        "u": "Otras instituciones",
                        "v": "Otras instituciones",
                        "w": "Otras instituciones",
                        "x": "Otras instituciones",
                        "y": "Otras instituciones",
                        "z": "Otras instituciones",
                        "0": "Otras instituciones",
                        "1": "Otras instituciones",
                        "2": "Otras instituciones",
                        "3": "Otras instituciones",
                        "4": "Otras instituciones",
                        "5": "Otras instituciones",
                        "6": "Otras instituciones",
                        "7": "Otras instituciones",
                        "8": "Otras instituciones",
                        "9": "Otras instituciones"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_grupos_investigacion",
            "nombre": "Grupos de investigación reconocidos por Minciencias con sede en Boyacá",
            "fuente": "Minciencias · convocatorias de reconocimiento y medición de grupos e investigadores (ScienTI)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Grupos de Investigacion",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Convocatoria",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "o": "Año de Vigencia",
                    "t": "anio"
                },
                {
                    "n": "Código GrupLAC",
                    "t": "texto"
                },
                {
                    "n": "Grupo",
                    "o": "Nombre del Grupo",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Codigo Municipio",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Área del conocimiento",
                    "o": "Área del Conocimiento",
                    "t": "texto"
                },
                {
                    "n": "Gran área",
                    "o": "Gran Área",
                    "t": "texto"
                },
                {
                    "n": "Clasificación",
                    "o": "Clasificacion",
                    "t": "texto"
                },
                {
                    "n": "Antigüedad (años)",
                    "o": "Antigüedad (Años) Enteros",
                    "t": "numero"
                },
                {
                    "n": "Institución avaladora",
                    "o": "Institución Avaladora",
                    "t": "texto",
                    "valores": {
                        "Universidad Pedagogica Y Tecnologica De Colombia |": "UPTC en alianza con otras instituciones",
                        "Universidad Pedagogica Y Tecnologica": "Universidad Pedagógica y Tecnológica de Colombia (UPTC)",
                        "Universidad De Boyaca": "Universidad de Boyacá",
                        "Universidad Santo Tomas": "Universidad Santo Tomás",
                        "Fundacion Universitaria Juan De Castellanos": "Fundación Universitaria Juan de Castellanos",
                        "Universidad Nacional Abierta": "Universidad Nacional Abierta y a Distancia (UNAD)",
                        "Escuela Superior De Administracion Publica": "Escuela Superior de Administración Pública (ESAP)"
                    }
                },
                {
                    "n": "Programa nacional de CTeI",
                    "o": "Programa Nacional CTI",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_revistas_indexadas",
            "nombre": "Revistas científicas de Boyacá indexadas en Publindex",
            "fuente": "Minciencias · Índice Bibliográfico Nacional Publindex",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Revistas Indexadas",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Revista",
                    "o": "Nombre de la Revista",
                    "t": "texto"
                },
                {
                    "n": "ISSN",
                    "o": "ISSN (Impreso)",
                    "t": "texto"
                },
                {
                    "n": "Año de vigencia",
                    "o": "Año de Vigencia",
                    "t": "anio"
                },
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Codigo Dane Municipio",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Área del conocimiento",
                    "o": "Área del Conocimiento",
                    "t": "texto"
                },
                {
                    "n": "Gran área",
                    "o": "Gran Área",
                    "t": "texto"
                },
                {
                    "n": "Institución editora",
                    "o": "Institución Editora",
                    "t": "texto",
                    "valores": {
                        "UNIVERSIDAD PEDAGOGICA": "Universidad Pedagógica y Tecnológica de Colombia (UPTC)",
                        "UNIVERSIDAD SANTO TOMAS": "Universidad Santo Tomás",
                        "FUNDACION UNIVERSITARIA JUAN": "Fundación Universitaria Juan de Castellanos",
                        "ASOCIACION DE GRADUADOS": "Asociación de Graduados de Enfermería"
                    }
                },
                {
                    "n": "Tipo de institución",
                    "o": "Tipo de Institución",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_programas_posgrado",
            "nombre": "Programas de maestría y doctorado ofrecidos en Boyacá",
            "fuente": "Ministerio de Educación Nacional · Sistema Nacional de Información de la Educación Superior (SNIES)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Maestrías_Doctorados",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Código SNIES",
                    "o": "CÓDIGO_SNIES_DEL_PROGRAMA",
                    "t": "texto"
                },
                {
                    "n": "Programa",
                    "o": "NOMBRE_DEL_PROGRAMA2",
                    "t": "texto"
                },
                {
                    "n": "Institución",
                    "o": "Nombre de la institución",
                    "t": "texto",
                    "valores": {
                        "UNIVERSIDAD PEDAGOGICA": "Universidad Pedagógica y Tecnológica de Colombia (UPTC)",
                        "UNIVERSIDAD SANTO TOMAS": "Universidad Santo Tomás",
                        "UNIVERSIDAD DE BOYACA": "Universidad de Boyacá",
                        "UNIVERSIDAD ANTONIO NARI": "Universidad Antonio Nariño",
                        "FUNDACION UNIVERSITARIA JUAN": "Fundación Universitaria Juan de Castellanos"
                    }
                },
                {
                    "n": "Sector",
                    "o": "SECTOR",
                    "t": "texto"
                },
                {
                    "n": "Estado del programa",
                    "o": "ESTADO_PROGRAMA",
                    "t": "texto"
                },
                {
                    "n": "Reconocimiento",
                    "o": "RECONOCIMIENTO_DEL_MINISTERIO",
                    "t": "texto"
                },
                {
                    "n": "Nivel de formación",
                    "o": "NIVEL_DE_FORMACIÓN",
                    "t": "texto"
                },
                {
                    "n": "Modalidad",
                    "o": "MODALIDAD",
                    "t": "texto",
                    "valores": {
                        "Presencial-Virtual": "Híbrida (presencial-virtual)",
                        "Híbrida": "Híbrida (presencial-virtual)"
                    }
                },
                {
                    "n": "Periodicidad",
                    "o": "PERIODICIDAD",
                    "t": "texto"
                },
                {
                    "n": "Área de conocimiento",
                    "o": "ÁREA_DE_CONOCIMIENTO",
                    "t": "texto"
                },
                {
                    "n": "Campo amplio (CINE)",
                    "o": "CINE_F_2013_AC_CAMPO_AMPLIO",
                    "t": "texto"
                },
                {
                    "n": "Municipio de oferta",
                    "o": "MUNICIPIO_OFERTA_PROGRAMA",
                    "t": "texto",
                    "valores": {
                        "Güicán de la Sierra": "Güicán de la Sierra",
                        "Santa Rosa de Viterbo": "Santa Rosa de Viterbo",
                        "Guican de la Sierra": "Güicán de la Sierra",
                        "San Pablo de Borbur": "San Pablo de Borbur",
                        "San Luis de Gaceno": "San Luis de Gaceno",
                        "San Miguel de Sema": "San Miguel de Sema",
                        "San José de Pare": "San José de Pare",
                        "San Jose de Pare": "San José de Pare",
                        "Labranzagrande": "Labranzagrande",
                        "Puerto Boyacá": "Puerto Boyacá",
                        "Villa de Leiva": "Villa de Leyva",
                        "Villa de Leyva": "Villa de Leyva",
                        "Chiquinquirá": "Chiquinquirá",
                        "Puerto Boyaca": "Puerto Boyacá",
                        "Campohermoso": "Campohermoso",
                        "Chiquinquira": "Chiquinquirá",
                        "Nuevo Colón": "Nuevo Colón",
                        "Santa María": "Santa María",
                        "Santa Sofía": "Santa Sofía",
                        "Sutamarchán": "Sutamarchán",
                        "Ventaquemada": "Ventaquemada",
                        "Covarachía": "Covarachía",
                        "Gachantivá": "Gachantivá",
                        "La Victoria": "La Victoria",
                        "Nuevo Colon": "Nuevo Colón",
                        "Paz de Río": "Paz de Río",
                        "San Eduardo": "San Eduardo",
                        "Santa Maria": "Santa María",
                        "Santa Sofia": "Santa Sofía",
                        "Sativanorte": "Sativanorte",
                        "Sutamarchan": "Sutamarchán",
                        "Betéitiva": "Betéitiva",
                        "Buenavista": "Buenavista",
                        "Chitaraque": "Chitaraque",
                        "Covarachia": "Covarachía",
                        "Firavitoba": "Firavitoba",
                        "Gachantiva": "Gachantivá",
                        "Guacamayas": "Guacamayas",
                        "La Capilla": "La Capilla",
                        "Miraflores": "Miraflores",
                        "Moniquirá": "Moniquirá",
                        "Paz de Rio": "Paz de Río",
                        "Ramiriquí": "Ramiriquí",
                        "Sotaquirá": "Sotaquirá",
                        "Viracachá": "Viracachá",
                        "Aquitania": "Aquitania",
                        "Beteitiva": "Betéitiva",
                        "Busbanzá": "Busbanzá",
                        "Chinavita": "Chinavita",
                        "Chíquiza": "Chíquiza",
                        "El Espino": "El Espino",
                        "Moniquira": "Moniquirá",
                        "Pachavita": "Pachavita",
                        "Ramiriqui": "Ramiriquí",
                        "San Mateo": "San Mateo",
                        "Sativasur": "Sativasur",
                        "Siachoque": "Siachoque",
                        "Somondoco": "Somondoco",
                        "Sotaquira": "Sotaquirá",
                        "Sutatenza": "Sutatenza",
                        "Tipacoque": "Tipacoque",
                        "Tununguá": "Tununguá",
                        "Turmequé": "Turmequé",
                        "Viracacha": "Viracachá",
                        "Zetaquira": "Zetaquira",
                        "Arcabuco": "Arcabuco",
                        "Briceño": "Briceño",
                        "Busbanza": "Busbanzá",
                        "Chiquiza": "Chíquiza",
                        "Chivatá": "Chivatá",
                        "Ciénega": "Ciénega",
                        "Corrales": "Corrales",
                        "Cuítiva": "Cuítiva",
                        "Cómbita": "Cómbita",
                        "El Cocuy": "El Cocuy",
                        "Floresta": "Floresta",
                        "Guateque": "Guateque",
                        "Guayatá": "Guayatá",
                        "Jenesano": "Jenesano",
                        "La Uvita": "La Uvita",
                        "Motavita": "Motavita",
                        "Pajarito": "Pajarito",
                        "Panqueba": "Panqueba",
                        "Quípama": "Quípama",
                        "Ráquira": "Ráquira",
                        "Sogamoso": "Sogamoso",
                        "Susacón": "Susacón",
                        "Sáchica": "Sáchica",
                        "Tibasosa": "Tibasosa",
                        "Tinjacá": "Tinjacá",
                        "Tunungua": "Tununguá",
                        "Turmeque": "Turmequé",
                        "Almeida": "Almeida",
                        "Boavita": "Boavita",
                        "Boyacá": "Boyacá",
                        "Briceno": "Briceño",
                        "Cerinza": "Cerinza",
                        "Chiscas": "Chiscas",
                        "Chivata": "Chivatá",
                        "Cienega": "Ciénega",
                        "Combita": "Cómbita",
                        "Cubará": "Cubará",
                        "Cucaita": "Cucaita",
                        "Cuitiva": "Cuítiva",
                        "Duitama": "Duitama",
                        "Garagoa": "Garagoa",
                        "Guayata": "Guayatá",
                        "Gámeza": "Gámeza",
                        "Jericó": "Jericó",
                        "Macanal": "Macanal",
                        "Maripí": "Maripí",
                        "Monguí": "Monguí",
                        "Oicatá": "Oicatá",
                        "Otanche": "Otanche",
                        "Quipama": "Quípama",
                        "Raquira": "Ráquira",
                        "Rondón": "Rondón",
                        "Saboyá": "Saboyá",
                        "Sachica": "Sáchica",
                        "Samacá": "Samacá",
                        "Santana": "Santana",
                        "Socotá": "Socotá",
                        "Soracá": "Soracá",
                        "Susacon": "Susacón",
                        "Tibaná": "Tibaná",
                        "Tinjaca": "Tinjacá",
                        "Togüí": "Togüí",
                        "Tutazá": "Tutazá",
                        "Tópaga": "Tópaga",
                        "Úmbita": "Úmbita",
                        "Belén": "Belén",
                        "Berbeo": "Berbeo",
                        "Boyaca": "Boyacá",
                        "Caldas": "Caldas",
                        "Chivor": "Chivor",
                        "Cubara": "Cubará",
                        "Gameza": "Gámeza",
                        "Guican": "Güicán de la Sierra",
                        "Jerico": "Jericó",
                        "Maripi": "Maripí",
                        "Mongua": "Mongua",
                        "Mongui": "Monguí",
                        "Oicata": "Oicatá",
                        "Rondon": "Rondón",
                        "Saboya": "Saboyá",
                        "Samaca": "Samacá",
                        "Soatá": "Soatá",
                        "Socota": "Socotá",
                        "Soraca": "Soracá",
                        "Tibana": "Tibaná",
                        "Topaga": "Tópaga",
                        "Tutaza": "Tutazá",
                        "Umbita": "Úmbita",
                        "Belen": "Belén",
                        "Chita": "Chita",
                        "Coper": "Coper",
                        "Nobsa": "Nobsa",
                        "Paipa": "Paipa",
                        "Pauna": "Pauna",
                        "Pesca": "Pesca",
                        "Pisba": "Pisba",
                        "Páez": "Páez",
                        "Soata": "Soatá",
                        "Socha": "Socha",
                        "Tasco": "Tasco",
                        "Tenza": "Tenza",
                        "Togui": "Togüí",
                        "Tunja": "Tunja",
                        "Muzo": "Muzo",
                        "Paez": "Páez",
                        "Paya": "Paya",
                        "Sora": "Sora",
                        "Toca": "Toca",
                        "Tota": "Tota",
                        "Tuta": "Tuta",
                        "Iza": "Iza"
                    }
                },
                {
                    "n": "Provincia",
                    "o": "PROVINCIA",
                    "t": "texto"
                },
                {
                    "n": "Año de registro en el SNIES",
                    "o": "AÑO REGISTRO SNIES",
                    "t": "anio"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_museos",
            "nombre": "Museos y centros de ciencia de Boyacá",
            "fuente": "Ministerio de las Culturas · Sistema de Información de Museos Colombianos (SIMCO) y páginas de cada museo",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Museos",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Museo",
                    "o": "Nombre del Museo",
                    "t": "texto"
                },
                {
                    "n": "Clasificación",
                    "o": "Clasificacion",
                    "t": "texto",
                    "valores": {
                        "Centro de Ciencia": "Centro de ciencia / museo",
                        "Centro Cientifico": "Centro científico",
                        "Jardin": "Jardín botánico",
                        "Observatorio": "Observatorio astronómico",
                        "Museo": "Museo"
                    }
                },
                {
                    "n": "Categoría temática",
                    "o": "Categoria Tematica",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Municipio",
                    "t": "texto",
                    "valores": {
                        "Güicán de la Sierra": "Güicán de la Sierra",
                        "Santa Rosa de Viterbo": "Santa Rosa de Viterbo",
                        "Guican de la Sierra": "Güicán de la Sierra",
                        "San Pablo de Borbur": "San Pablo de Borbur",
                        "San Luis de Gaceno": "San Luis de Gaceno",
                        "San Miguel de Sema": "San Miguel de Sema",
                        "San José de Pare": "San José de Pare",
                        "San Jose de Pare": "San José de Pare",
                        "Labranzagrande": "Labranzagrande",
                        "Puerto Boyacá": "Puerto Boyacá",
                        "Villa de Leiva": "Villa de Leyva",
                        "Villa de Leyva": "Villa de Leyva",
                        "Chiquinquirá": "Chiquinquirá",
                        "Puerto Boyaca": "Puerto Boyacá",
                        "Campohermoso": "Campohermoso",
                        "Chiquinquira": "Chiquinquirá",
                        "Nuevo Colón": "Nuevo Colón",
                        "Santa María": "Santa María",
                        "Santa Sofía": "Santa Sofía",
                        "Sutamarchán": "Sutamarchán",
                        "Ventaquemada": "Ventaquemada",
                        "Covarachía": "Covarachía",
                        "Gachantivá": "Gachantivá",
                        "La Victoria": "La Victoria",
                        "Nuevo Colon": "Nuevo Colón",
                        "Paz de Río": "Paz de Río",
                        "San Eduardo": "San Eduardo",
                        "Santa Maria": "Santa María",
                        "Santa Sofia": "Santa Sofía",
                        "Sativanorte": "Sativanorte",
                        "Sutamarchan": "Sutamarchán",
                        "Betéitiva": "Betéitiva",
                        "Buenavista": "Buenavista",
                        "Chitaraque": "Chitaraque",
                        "Covarachia": "Covarachía",
                        "Firavitoba": "Firavitoba",
                        "Gachantiva": "Gachantivá",
                        "Guacamayas": "Guacamayas",
                        "La Capilla": "La Capilla",
                        "Miraflores": "Miraflores",
                        "Moniquirá": "Moniquirá",
                        "Paz de Rio": "Paz de Río",
                        "Ramiriquí": "Ramiriquí",
                        "Sotaquirá": "Sotaquirá",
                        "Viracachá": "Viracachá",
                        "Aquitania": "Aquitania",
                        "Beteitiva": "Betéitiva",
                        "Busbanzá": "Busbanzá",
                        "Chinavita": "Chinavita",
                        "Chíquiza": "Chíquiza",
                        "El Espino": "El Espino",
                        "Moniquira": "Moniquirá",
                        "Pachavita": "Pachavita",
                        "Ramiriqui": "Ramiriquí",
                        "San Mateo": "San Mateo",
                        "Sativasur": "Sativasur",
                        "Siachoque": "Siachoque",
                        "Somondoco": "Somondoco",
                        "Sotaquira": "Sotaquirá",
                        "Sutatenza": "Sutatenza",
                        "Tipacoque": "Tipacoque",
                        "Tununguá": "Tununguá",
                        "Turmequé": "Turmequé",
                        "Viracacha": "Viracachá",
                        "Zetaquira": "Zetaquira",
                        "Arcabuco": "Arcabuco",
                        "Briceño": "Briceño",
                        "Busbanza": "Busbanzá",
                        "Chiquiza": "Chíquiza",
                        "Chivatá": "Chivatá",
                        "Ciénega": "Ciénega",
                        "Corrales": "Corrales",
                        "Cuítiva": "Cuítiva",
                        "Cómbita": "Cómbita",
                        "El Cocuy": "El Cocuy",
                        "Floresta": "Floresta",
                        "Guateque": "Guateque",
                        "Guayatá": "Guayatá",
                        "Jenesano": "Jenesano",
                        "La Uvita": "La Uvita",
                        "Motavita": "Motavita",
                        "Pajarito": "Pajarito",
                        "Panqueba": "Panqueba",
                        "Quípama": "Quípama",
                        "Ráquira": "Ráquira",
                        "Sogamoso": "Sogamoso",
                        "Susacón": "Susacón",
                        "Sáchica": "Sáchica",
                        "Tibasosa": "Tibasosa",
                        "Tinjacá": "Tinjacá",
                        "Tunungua": "Tununguá",
                        "Turmeque": "Turmequé",
                        "Almeida": "Almeida",
                        "Boavita": "Boavita",
                        "Boyacá": "Boyacá",
                        "Briceno": "Briceño",
                        "Cerinza": "Cerinza",
                        "Chiscas": "Chiscas",
                        "Chivata": "Chivatá",
                        "Cienega": "Ciénega",
                        "Combita": "Cómbita",
                        "Cubará": "Cubará",
                        "Cucaita": "Cucaita",
                        "Cuitiva": "Cuítiva",
                        "Duitama": "Duitama",
                        "Garagoa": "Garagoa",
                        "Guayata": "Guayatá",
                        "Gámeza": "Gámeza",
                        "Jericó": "Jericó",
                        "Macanal": "Macanal",
                        "Maripí": "Maripí",
                        "Monguí": "Monguí",
                        "Oicatá": "Oicatá",
                        "Otanche": "Otanche",
                        "Quipama": "Quípama",
                        "Raquira": "Ráquira",
                        "Rondón": "Rondón",
                        "Saboyá": "Saboyá",
                        "Sachica": "Sáchica",
                        "Samacá": "Samacá",
                        "Santana": "Santana",
                        "Socotá": "Socotá",
                        "Soracá": "Soracá",
                        "Susacon": "Susacón",
                        "Tibaná": "Tibaná",
                        "Tinjaca": "Tinjacá",
                        "Togüí": "Togüí",
                        "Tutazá": "Tutazá",
                        "Tópaga": "Tópaga",
                        "Úmbita": "Úmbita",
                        "Belén": "Belén",
                        "Berbeo": "Berbeo",
                        "Boyaca": "Boyacá",
                        "Caldas": "Caldas",
                        "Chivor": "Chivor",
                        "Cubara": "Cubará",
                        "Gameza": "Gámeza",
                        "Guican": "Güicán de la Sierra",
                        "Jerico": "Jericó",
                        "Maripi": "Maripí",
                        "Mongua": "Mongua",
                        "Mongui": "Monguí",
                        "Oicata": "Oicatá",
                        "Rondon": "Rondón",
                        "Saboya": "Saboyá",
                        "Samaca": "Samacá",
                        "Soatá": "Soatá",
                        "Socota": "Socotá",
                        "Soraca": "Soracá",
                        "Tibana": "Tibaná",
                        "Topaga": "Tópaga",
                        "Tutaza": "Tutazá",
                        "Umbita": "Úmbita",
                        "Belen": "Belén",
                        "Chita": "Chita",
                        "Coper": "Coper",
                        "Nobsa": "Nobsa",
                        "Paipa": "Paipa",
                        "Pauna": "Pauna",
                        "Pesca": "Pesca",
                        "Pisba": "Pisba",
                        "Páez": "Páez",
                        "Soata": "Soatá",
                        "Socha": "Socha",
                        "Tasco": "Tasco",
                        "Tenza": "Tenza",
                        "Togui": "Togüí",
                        "Tunja": "Tunja",
                        "Muzo": "Muzo",
                        "Paez": "Páez",
                        "Paya": "Paya",
                        "Sora": "Sora",
                        "Toca": "Toca",
                        "Tota": "Tota",
                        "Tuta": "Tuta",
                        "Iza": "Iza"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_gobierno_digital",
            "nombre": "Índice de Gobierno Digital (mediana departamental)",
            "fuente": "MinTIC · Función Pública, Índice de Gobierno Digital (FURAG)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Ind Gobierno Digital",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Índice de Gobierno Digital",
                    "o": "MEDIANA INDICE DE GOBIERNO DIGITAL",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_brecha_digital",
            "nombre": "Índice de Brecha Digital y sus dimensiones",
            "fuente": "MinTIC · Índice de Brecha Digital (IBD)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Ind Brecha Digital",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Componente",
                    "o": "COMPONENTE",
                    "t": "texto",
                    "valores": {
                        "Índice Total": "Índice de Brecha Digital",
                        "Acceso Material": "Acceso material",
                        "Aprovechamiento": "Aprovechamiento",
                        "Habilidades": "Habilidades digitales",
                        "Motivaci": "Motivación"
                    }
                },
                {
                    "n": "Valor",
                    "o": "VALOR",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_hogares_internet",
            "nombre": "Hogares con conexión a Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Hog conexion Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Tipo de conexión",
                    "o": "TIPO DE CONEXIÓN",
                    "t": "texto",
                    "valores": {
                        "HOGARES CON INTERNET": "Hogares con Internet",
                        "FIJO": "Fijo",
                        "MOVIL": "Móvil"
                    }
                },
                {
                    "n": "Zona",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Porcentaje de hogares",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_hogares_campesinos_internet",
            "nombre": "Hogares campesinos con conexión a Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Hog conexión campesinos",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Tipo de conexión",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "HOGARES": "Hogares con Internet",
                        "FIJO": "Fijo",
                        "MOVIL": "Móvil"
                    }
                },
                {
                    "n": "Porcentaje de hogares",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_accesos_fijos",
            "nombre": "Accesos fijos a Internet por municipio",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Accesos Fijos a Internet x Mun",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Trimestre",
                    "o": "TRIMESTRE",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Trimestre"
                    ]
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Municipio",
                    "o": "CÓDIGO DANE2",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Provincia",
                    "o": "CÓDIGO DANE2",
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
                        "15572": "Manejo especial",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Accesos",
                    "o": "No. ACCESOS FIJOS A INTERNET",
                    "t": "numero"
                },
                {
                    "n": "Población",
                    "o": "POBLACIÓN DANE",
                    "t": "numero"
                },
                {
                    "n": "Comparación regional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "BOYAC": "Departamento de Boyacá",
                        "BOGOT": "Centro oriente sin Boyacá",
                        "CUNDINAMARCA": "Centro oriente sin Boyacá",
                        "NORTE DE SANTANDER": "Centro oriente sin Boyacá",
                        "SANTANDER": "Centro oriente sin Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_velocidad_deptos",
            "nombre": "Accesos fijos a Internet por rango de velocidad de bajada (departamentos)",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Velocidad Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "agrupar": [
                    "Accesos"
                ]
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Tecnología",
                    "o": "CATEGORÍA",
                    "t": "texto",
                    "valores": {
                        "CABLE": "Cable coaxial",
                        "COBRE": "Cobre (xDSL)",
                        "FIBRA": "Fibra óptica",
                        "INALAMBRICO": "Inalámbrico terrestre",
                        "SATELITAL": "Satelital",
                        "OTRAS": "Otras"
                    }
                },
                {
                    "n": "Rango de velocidad",
                    "o": "VELOCIDAD BAJADA",
                    "t": "texto",
                    "valores": {
                        "1000": "1000 Mbps o más",
                        "1002": "1000 Mbps o más",
                        "1003": "1000 Mbps o más",
                        "1004": "1000 Mbps o más",
                        "1007": "1000 Mbps o más",
                        "1010": "1000 Mbps o más",
                        "1020": "1000 Mbps o más",
                        "1024": "1000 Mbps o más",
                        "1030": "1000 Mbps o más",
                        "1032": "1000 Mbps o más",
                        "1040": "1000 Mbps o más",
                        "1044": "1000 Mbps o más",
                        "1048": "1000 Mbps o más",
                        "1050": "1000 Mbps o más",
                        "1051": "1000 Mbps o más",
                        "1055": "1000 Mbps o más",
                        "1058": "1000 Mbps o más",
                        "1060": "1000 Mbps o más",
                        "1064": "1000 Mbps o más",
                        "1066": "1000 Mbps o más",
                        "1070": "1000 Mbps o más",
                        "1076": "1000 Mbps o más",
                        "1100": "1000 Mbps o más",
                        "1104": "1000 Mbps o más",
                        "1105": "1000 Mbps o más",
                        "1110": "1000 Mbps o más",
                        "1120": "1000 Mbps o más",
                        "1122": "1000 Mbps o más",
                        "1123": "1000 Mbps o más",
                        "1125": "1000 Mbps o más",
                        "1127": "1000 Mbps o más",
                        "1130": "1000 Mbps o más",
                        "1138": "1000 Mbps o más",
                        "1139": "1000 Mbps o más",
                        "1140": "1000 Mbps o más",
                        "1142": "1000 Mbps o más",
                        "1146": "1000 Mbps o más",
                        "1149": "1000 Mbps o más",
                        "1150": "1000 Mbps o más",
                        "1151": "1000 Mbps o más",
                        "1170": "1000 Mbps o más",
                        "1175": "1000 Mbps o más",
                        "1200": "1000 Mbps o más",
                        "1210": "1000 Mbps o más",
                        "1213": "1000 Mbps o más",
                        "1214": "1000 Mbps o más",
                        "1220": "1000 Mbps o más",
                        "1224": "1000 Mbps o más",
                        "1228": "1000 Mbps o más",
                        "1230": "1000 Mbps o más",
                        "1234": "1000 Mbps o más",
                        "1250": "1000 Mbps o más",
                        "1260": "1000 Mbps o más",
                        "1261": "1000 Mbps o más",
                        "1274": "1000 Mbps o más",
                        "1275": "1000 Mbps o más",
                        "1280": "1000 Mbps o más",
                        "1290": "1000 Mbps o más",
                        "1294": "1000 Mbps o más",
                        "1297": "1000 Mbps o más",
                        "1300": "1000 Mbps o más",
                        "1304": "1000 Mbps o más",
                        "1305": "1000 Mbps o más",
                        "1312": "1000 Mbps o más",
                        "1320": "1000 Mbps o más",
                        "1322": "1000 Mbps o más",
                        "1330": "1000 Mbps o más",
                        "1340": "1000 Mbps o más",
                        "1350": "1000 Mbps o más",
                        "1353": "1000 Mbps o más",
                        "1354": "1000 Mbps o más",
                        "1360": "1000 Mbps o más",
                        "1375": "1000 Mbps o más",
                        "1391": "1000 Mbps o más",
                        "1395": "1000 Mbps o más",
                        "1400": "1000 Mbps o más",
                        "1403": "1000 Mbps o más",
                        "1409": "1000 Mbps o más",
                        "1410": "1000 Mbps o más",
                        "1420": "1000 Mbps o más",
                        "1425": "1000 Mbps o más",
                        "1430": "1000 Mbps o más",
                        "1440": "1000 Mbps o más",
                        "1445": "1000 Mbps o más",
                        "1448": "1000 Mbps o más",
                        "1450": "1000 Mbps o más",
                        "1455": "1000 Mbps o más",
                        "1463": "1000 Mbps o más",
                        "1468": "1000 Mbps o más",
                        "1470": "1000 Mbps o más",
                        "1483": "1000 Mbps o más",
                        "1485": "1000 Mbps o más",
                        "1500": "1000 Mbps o más",
                        "1503": "1000 Mbps o más",
                        "1512": "1000 Mbps o más",
                        "1515": "1000 Mbps o más",
                        "1518": "1000 Mbps o más",
                        "1520": "1000 Mbps o más",
                        "1524": "1000 Mbps o más",
                        "1530": "1000 Mbps o más",
                        "1532": "1000 Mbps o más",
                        "1533": "1000 Mbps o más",
                        "1536": "1000 Mbps o más",
                        "1543": "1000 Mbps o más",
                        "1545": "1000 Mbps o más",
                        "1546": "1000 Mbps o más",
                        "1550": "1000 Mbps o más",
                        "1560": "1000 Mbps o más",
                        "1564": "1000 Mbps o más",
                        "1570": "1000 Mbps o más",
                        "1572": "1000 Mbps o más",
                        "1574": "1000 Mbps o más",
                        "1575": "1000 Mbps o más",
                        "1581": "1000 Mbps o más",
                        "1582": "1000 Mbps o más",
                        "1590": "1000 Mbps o más",
                        "1598": "1000 Mbps o más",
                        "1600": "1000 Mbps o más",
                        "1602": "1000 Mbps o más",
                        "1607": "1000 Mbps o más",
                        "1610": "1000 Mbps o más",
                        "1638": "1000 Mbps o más",
                        "1640": "1000 Mbps o más",
                        "1650": "1000 Mbps o más",
                        "1653": "1000 Mbps o más",
                        "1680": "1000 Mbps o más",
                        "1695": "1000 Mbps o más",
                        "1700": "1000 Mbps o más",
                        "1707": "1000 Mbps o más",
                        "1720": "1000 Mbps o más",
                        "1730": "1000 Mbps o más",
                        "1740": "1000 Mbps o más",
                        "1750": "1000 Mbps o más",
                        "1752": "1000 Mbps o más",
                        "1754": "1000 Mbps o más",
                        "1760": "1000 Mbps o más",
                        "1771": "1000 Mbps o más",
                        "1773": "1000 Mbps o más",
                        "1794": "1000 Mbps o más",
                        "1795": "1000 Mbps o más",
                        "1800": "1000 Mbps o más",
                        "1803": "1000 Mbps o más",
                        "1823": "1000 Mbps o más",
                        "1825": "1000 Mbps o más",
                        "1832": "1000 Mbps o más",
                        "1834": "1000 Mbps o más",
                        "1840": "1000 Mbps o más",
                        "1843": "1000 Mbps o más",
                        "1846": "1000 Mbps o más",
                        "1850": "1000 Mbps o más",
                        "1878": "1000 Mbps o más",
                        "1882": "1000 Mbps o más",
                        "1884": "1000 Mbps o más",
                        "1889": "1000 Mbps o más",
                        "1900": "1000 Mbps o más",
                        "1904": "1000 Mbps o más",
                        "1911": "1000 Mbps o más",
                        "1921": "1000 Mbps o más",
                        "1923": "1000 Mbps o más",
                        "1935": "1000 Mbps o más",
                        "1939": "1000 Mbps o más",
                        "1945": "1000 Mbps o más",
                        "1950": "1000 Mbps o más",
                        "1953": "1000 Mbps o más",
                        "1967": "1000 Mbps o más",
                        "1969": "1000 Mbps o más",
                        "1976": "1000 Mbps o más",
                        "1977": "1000 Mbps o más",
                        "1981": "1000 Mbps o más",
                        "1998": "1000 Mbps o más",
                        "1999": "1000 Mbps o más",
                        "2000": "1000 Mbps o más",
                        "2001": "1000 Mbps o más",
                        "2003": "1000 Mbps o más",
                        "2005": "1000 Mbps o más",
                        "2027": "1000 Mbps o más",
                        "2030": "1000 Mbps o más",
                        "2040": "1000 Mbps o más",
                        "2044": "1000 Mbps o más",
                        "2048": "1000 Mbps o más",
                        "2049": "1000 Mbps o más",
                        "2050": "1000 Mbps o más",
                        "2051": "1000 Mbps o más",
                        "2058": "1000 Mbps o más",
                        "2060": "1000 Mbps o más",
                        "2067": "1000 Mbps o más",
                        "2070": "1000 Mbps o más",
                        "2100": "1000 Mbps o más",
                        "2126": "1000 Mbps o más",
                        "2130": "1000 Mbps o más",
                        "2132": "1000 Mbps o más",
                        "2140": "1000 Mbps o más",
                        "2150": "1000 Mbps o más",
                        "2155": "1000 Mbps o más",
                        "2184": "1000 Mbps o más",
                        "2194": "1000 Mbps o más",
                        "2198": "1000 Mbps o más",
                        "2200": "1000 Mbps o más",
                        "2214": "1000 Mbps o más",
                        "2217": "1000 Mbps o más",
                        "2220": "1000 Mbps o más",
                        "2224": "1000 Mbps o más",
                        "2235": "1000 Mbps o más",
                        "2240": "1000 Mbps o más",
                        "2247": "1000 Mbps o más",
                        "2250": "1000 Mbps o más",
                        "2260": "1000 Mbps o más",
                        "2261": "1000 Mbps o más",
                        "2270": "1000 Mbps o más",
                        "2273": "1000 Mbps o más",
                        "2280": "1000 Mbps o más",
                        "2282": "1000 Mbps o más",
                        "2289": "1000 Mbps o más",
                        "2290": "1000 Mbps o más",
                        "2295": "1000 Mbps o más",
                        "2298": "1000 Mbps o más",
                        "2300": "1000 Mbps o más",
                        "2311": "1000 Mbps o más",
                        "2316": "1000 Mbps o más",
                        "2320": "1000 Mbps o más",
                        "2346": "1000 Mbps o más",
                        "2350": "1000 Mbps o más",
                        "2355": "1000 Mbps o más",
                        "2356": "1000 Mbps o más",
                        "2370": "1000 Mbps o más",
                        "2385": "1000 Mbps o más",
                        "2394": "1000 Mbps o más",
                        "2400": "1000 Mbps o más",
                        "2415": "1000 Mbps o más",
                        "2422": "1000 Mbps o más",
                        "2423": "1000 Mbps o más",
                        "2424": "1000 Mbps o más",
                        "2430": "1000 Mbps o más",
                        "2432": "1000 Mbps o más",
                        "2439": "1000 Mbps o más",
                        "2466": "1000 Mbps o más",
                        "2470": "1000 Mbps o más",
                        "2480": "1000 Mbps o más",
                        "2489": "1000 Mbps o más",
                        "2500": "1000 Mbps o más",
                        "2504": "1000 Mbps o más",
                        "2511": "1000 Mbps o más",
                        "2515": "1000 Mbps o más",
                        "2520": "1000 Mbps o más",
                        "2548": "1000 Mbps o más",
                        "2550": "1000 Mbps o más",
                        "2553": "1000 Mbps o más",
                        "2560": "1000 Mbps o más",
                        "2564": "1000 Mbps o más",
                        "2593": "1000 Mbps o más",
                        "2596": "1000 Mbps o más",
                        "2600": "1000 Mbps o más",
                        "2603": "1000 Mbps o más",
                        "2605": "1000 Mbps o más",
                        "2650": "1000 Mbps o más",
                        "2662": "1000 Mbps o más",
                        "2664": "1000 Mbps o más",
                        "2700": "1000 Mbps o más",
                        "2701": "1000 Mbps o más",
                        "2706": "1000 Mbps o más",
                        "2717": "1000 Mbps o más",
                        "2730": "1000 Mbps o más",
                        "2743": "1000 Mbps o más",
                        "2767": "1000 Mbps o más",
                        "2778": "1000 Mbps o más",
                        "2780": "1000 Mbps o más",
                        "2800": "1000 Mbps o más",
                        "2807": "1000 Mbps o más",
                        "2812": "1000 Mbps o más",
                        "2816": "1000 Mbps o más",
                        "2837": "1000 Mbps o más",
                        "2842": "1000 Mbps o más",
                        "2850": "1000 Mbps o más",
                        "2867": "1000 Mbps o más",
                        "2900": "1000 Mbps o más",
                        "2929": "1000 Mbps o más",
                        "2950": "1000 Mbps o más",
                        "3000": "1000 Mbps o más",
                        "3003": "1000 Mbps o más",
                        "3005": "1000 Mbps o más",
                        "3008": "1000 Mbps o más",
                        "3012": "1000 Mbps o más",
                        "3020": "1000 Mbps o más",
                        "3025": "1000 Mbps o más",
                        "3030": "1000 Mbps o más",
                        "3034": "1000 Mbps o más",
                        "3037": "1000 Mbps o más",
                        "3045": "1000 Mbps o más",
                        "3048": "1000 Mbps o más",
                        "3072": "1000 Mbps o más",
                        "3086": "1000 Mbps o más",
                        "3095": "1000 Mbps o más",
                        "3096": "1000 Mbps o más",
                        "3100": "1000 Mbps o más",
                        "3105": "1000 Mbps o más",
                        "3120": "1000 Mbps o más",
                        "3130": "1000 Mbps o más",
                        "3134": "1000 Mbps o más",
                        "3140": "1000 Mbps o más",
                        "3150": "1000 Mbps o más",
                        "3180": "1000 Mbps o más",
                        "3200": "1000 Mbps o más",
                        "3210": "1000 Mbps o más",
                        "3220": "1000 Mbps o más",
                        "3237": "1000 Mbps o más",
                        "3240": "1000 Mbps o más",
                        "3250": "1000 Mbps o más",
                        "3260": "1000 Mbps o más",
                        "3290": "1000 Mbps o más",
                        "3300": "1000 Mbps o más",
                        "3333": "1000 Mbps o más",
                        "3337": "1000 Mbps o más",
                        "3342": "1000 Mbps o más",
                        "3360": "1000 Mbps o más",
                        "3372": "1000 Mbps o más",
                        "3400": "1000 Mbps o más",
                        "3448": "1000 Mbps o más",
                        "3450": "1000 Mbps o más",
                        "3461": "1000 Mbps o más",
                        "3462": "1000 Mbps o más",
                        "3486": "1000 Mbps o más",
                        "3497": "1000 Mbps o más",
                        "3500": "1000 Mbps o más",
                        "3510": "1000 Mbps o más",
                        "3515": "1000 Mbps o más",
                        "3530": "1000 Mbps o más",
                        "3533": "1000 Mbps o más",
                        "3547": "1000 Mbps o más",
                        "3549": "1000 Mbps o más",
                        "3584": "1000 Mbps o más",
                        "3600": "1000 Mbps o más",
                        "3603": "1000 Mbps o más",
                        "3616": "1000 Mbps o más",
                        "3625": "1000 Mbps o más",
                        "3626": "1000 Mbps o más",
                        "3627": "1000 Mbps o más",
                        "3630": "1000 Mbps o más",
                        "3634": "1000 Mbps o más",
                        "3641": "1000 Mbps o más",
                        "3660": "1000 Mbps o más",
                        "3675": "1000 Mbps o más",
                        "3688": "1000 Mbps o más",
                        "3697": "1000 Mbps o más",
                        "3700": "1000 Mbps o más",
                        "3741": "1000 Mbps o más",
                        "3768": "1000 Mbps o más",
                        "3796": "1000 Mbps o más",
                        "3800": "1000 Mbps o más",
                        "3806": "1000 Mbps o más",
                        "3850": "1000 Mbps o más",
                        "3900": "1000 Mbps o más",
                        "3923": "1000 Mbps o más",
                        "3948": "1000 Mbps o más",
                        "3975": "1000 Mbps o más",
                        "4000": "1000 Mbps o más",
                        "4002": "1000 Mbps o más",
                        "4020": "1000 Mbps o más",
                        "4048": "1000 Mbps o más",
                        "4050": "1000 Mbps o más",
                        "4060": "1000 Mbps o más",
                        "4075": "1000 Mbps o más",
                        "4076": "1000 Mbps o más",
                        "4085": "1000 Mbps o más",
                        "4096": "1000 Mbps o más",
                        "4097": "1000 Mbps o más",
                        "4098": "1000 Mbps o más",
                        "4100": "1000 Mbps o más",
                        "4108": "1000 Mbps o más",
                        "4135": "1000 Mbps o más",
                        "4136": "1000 Mbps o más",
                        "4140": "1000 Mbps o más",
                        "4165": "1000 Mbps o más",
                        "4193": "1000 Mbps o más",
                        "4200": "1000 Mbps o más",
                        "4215": "1000 Mbps o más",
                        "4250": "1000 Mbps o más",
                        "4260": "1000 Mbps o más",
                        "4275": "1000 Mbps o más",
                        "4300": "1000 Mbps o más",
                        "4320": "1000 Mbps o más",
                        "4330": "1000 Mbps o más",
                        "4350": "1000 Mbps o más",
                        "4352": "1000 Mbps o más",
                        "4359": "1000 Mbps o más",
                        "4365": "1000 Mbps o más",
                        "4370": "1000 Mbps o más",
                        "4410": "1000 Mbps o más",
                        "4415": "1000 Mbps o más",
                        "4446": "1000 Mbps o más",
                        "4500": "1000 Mbps o más",
                        "4511": "1000 Mbps o más",
                        "4530": "1000 Mbps o más",
                        "4548": "1000 Mbps o más",
                        "4550": "1000 Mbps o más",
                        "4585": "1000 Mbps o más",
                        "4600": "1000 Mbps o más",
                        "4625": "1000 Mbps o más",
                        "4694": "1000 Mbps o más",
                        "4716": "1000 Mbps o más",
                        "4718": "1000 Mbps o más",
                        "4743": "1000 Mbps o más",
                        "4760": "1000 Mbps o más",
                        "4765": "1000 Mbps o más",
                        "4800": "1000 Mbps o más",
                        "4808": "1000 Mbps o más",
                        "4815": "1000 Mbps o más",
                        "4876": "1000 Mbps o más",
                        "4883": "1000 Mbps o más",
                        "4886": "1000 Mbps o más",
                        "4900": "1000 Mbps o más",
                        "4905": "1000 Mbps o más",
                        "4914": "1000 Mbps o más",
                        "4950": "1000 Mbps o más",
                        "4960": "1000 Mbps o más",
                        "4970": "1000 Mbps o más",
                        "4975": "1000 Mbps o más",
                        "5000": "1000 Mbps o más",
                        "5001": "1000 Mbps o más",
                        "5004": "1000 Mbps o más",
                        "5050": "1000 Mbps o más",
                        "5062": "1000 Mbps o más",
                        "5120": "1000 Mbps o más",
                        "5121": "1000 Mbps o más",
                        "5150": "1000 Mbps o más",
                        "5190": "1000 Mbps o más",
                        "5195": "1000 Mbps o más",
                        "5200": "1000 Mbps o más",
                        "5240": "1000 Mbps o más",
                        "5312": "1000 Mbps o más",
                        "5315": "1000 Mbps o más",
                        "5329": "1000 Mbps o más",
                        "5342": "1000 Mbps o más",
                        "5356": "1000 Mbps o más",
                        "5380": "1000 Mbps o más",
                        "5400": "1000 Mbps o más",
                        "5430": "1000 Mbps o más",
                        "5450": "1000 Mbps o más",
                        "5460": "1000 Mbps o más",
                        "5486": "1000 Mbps o más",
                        "5500": "1000 Mbps o más",
                        "5529": "1000 Mbps o más",
                        "5560": "1000 Mbps o más",
                        "5573": "1000 Mbps o más",
                        "5585": "1000 Mbps o más",
                        "5605": "1000 Mbps o más",
                        "5610": "1000 Mbps o más",
                        "5618": "1000 Mbps o más",
                        "5653": "1000 Mbps o más",
                        "5700": "1000 Mbps o más",
                        "5775": "1000 Mbps o más",
                        "5777": "1000 Mbps o más",
                        "5800": "1000 Mbps o más",
                        "5828": "1000 Mbps o más",
                        "5894": "1000 Mbps o más",
                        "5908": "1000 Mbps o más",
                        "5909": "1000 Mbps o más",
                        "5951": "1000 Mbps o más",
                        "5966": "1000 Mbps o más",
                        "5976": "1000 Mbps o más",
                        "6000": "1000 Mbps o más",
                        "6001": "1000 Mbps o más",
                        "6003": "1000 Mbps o más",
                        "6004": "1000 Mbps o más",
                        "6029": "1000 Mbps o más",
                        "6030": "1000 Mbps o más",
                        "6040": "1000 Mbps o más",
                        "6060": "1000 Mbps o más",
                        "6080": "1000 Mbps o más",
                        "6090": "1000 Mbps o más",
                        "6095": "1000 Mbps o más",
                        "6100": "1000 Mbps o más",
                        "6116": "1000 Mbps o más",
                        "6144": "1000 Mbps o más",
                        "6150": "1000 Mbps o más",
                        "6154": "1000 Mbps o más",
                        "6200": "1000 Mbps o más",
                        "6240": "1000 Mbps o más",
                        "6251": "1000 Mbps o más",
                        "6255": "1000 Mbps o más",
                        "6280": "1000 Mbps o más",
                        "6281": "1000 Mbps o más",
                        "6282": "1000 Mbps o más",
                        "6285": "1000 Mbps o más",
                        "6300": "1000 Mbps o más",
                        "6320": "1000 Mbps o más",
                        "6340": "1000 Mbps o más",
                        "6365": "1000 Mbps o más",
                        "6383": "1000 Mbps o más",
                        "6400": "1000 Mbps o más",
                        "6450": "1000 Mbps o más",
                        "6460": "1000 Mbps o más",
                        "6461": "1000 Mbps o más",
                        "6500": "1000 Mbps o más",
                        "6576": "1000 Mbps o más",
                        "6600": "1000 Mbps o más",
                        "6606": "1000 Mbps o más",
                        "6630": "1000 Mbps o más",
                        "6650": "1000 Mbps o más",
                        "6685": "1000 Mbps o más",
                        "6692": "1000 Mbps o más",
                        "6700": "1000 Mbps o más",
                        "6725": "1000 Mbps o más",
                        "6839": "1000 Mbps o más",
                        "6840": "1000 Mbps o más",
                        "6900": "1000 Mbps o más",
                        "6963": "1000 Mbps o más",
                        "6969": "1000 Mbps o más",
                        "6976": "1000 Mbps o más",
                        "7000": "1000 Mbps o más",
                        "7020": "1000 Mbps o más",
                        "7025": "1000 Mbps o más",
                        "7050": "1000 Mbps o más",
                        "7077": "1000 Mbps o más",
                        "7100": "1000 Mbps o más",
                        "7140": "1000 Mbps o más",
                        "7147": "1000 Mbps o más",
                        "7150": "1000 Mbps o más",
                        "7168": "1000 Mbps o más",
                        "7180": "1000 Mbps o más",
                        "7190": "1000 Mbps o más",
                        "7200": "1000 Mbps o más",
                        "7210": "1000 Mbps o más",
                        "7260": "1000 Mbps o más",
                        "7300": "1000 Mbps o más",
                        "7400": "1000 Mbps o más",
                        "7450": "1000 Mbps o más",
                        "7463": "1000 Mbps o más",
                        "7475": "1000 Mbps o más",
                        "7490": "1000 Mbps o más",
                        "7500": "1000 Mbps o más",
                        "7535": "1000 Mbps o más",
                        "7562": "1000 Mbps o más",
                        "7600": "1000 Mbps o más",
                        "7610": "1000 Mbps o más",
                        "7680": "1000 Mbps o más",
                        "7700": "1000 Mbps o más",
                        "7780": "1000 Mbps o más",
                        "7824": "1000 Mbps o más",
                        "7836": "1000 Mbps o más",
                        "7840": "1000 Mbps o más",
                        "7860": "1000 Mbps o más",
                        "7876": "1000 Mbps o más",
                        "7884": "1000 Mbps o más",
                        "7900": "1000 Mbps o más",
                        "7999": "1000 Mbps o más",
                        "8000": "1000 Mbps o más",
                        "8004": "1000 Mbps o más",
                        "8030": "1000 Mbps o más",
                        "8050": "1000 Mbps o más",
                        "8075": "1000 Mbps o más",
                        "8084": "1000 Mbps o más",
                        "8100": "1000 Mbps o más",
                        "8110": "1000 Mbps o más",
                        "8180": "1000 Mbps o más",
                        "8192": "1000 Mbps o más",
                        "8200": "1000 Mbps o más",
                        "8300": "1000 Mbps o más",
                        "8343": "1000 Mbps o más",
                        "8346": "1000 Mbps o más",
                        "8400": "1000 Mbps o más",
                        "8404": "1000 Mbps o más",
                        "8500": "1000 Mbps o más",
                        "8565": "1000 Mbps o más",
                        "8601": "1000 Mbps o más",
                        "8664": "1000 Mbps o más",
                        "8678": "1000 Mbps o más",
                        "8700": "1000 Mbps o más",
                        "8760": "1000 Mbps o más",
                        "8800": "1000 Mbps o más",
                        "8810": "1000 Mbps o más",
                        "8840": "1000 Mbps o más",
                        "8900": "1000 Mbps o más",
                        "9000": "1000 Mbps o más",
                        "9030": "1000 Mbps o más",
                        "9032": "1000 Mbps o más",
                        "9060": "1000 Mbps o más",
                        "9080": "1000 Mbps o más",
                        "9095": "1000 Mbps o más",
                        "9100": "1000 Mbps o más",
                        "9200": "1000 Mbps o más",
                        "9216": "1000 Mbps o más",
                        "9250": "1000 Mbps o más",
                        "9260": "1000 Mbps o más",
                        "9306": "1000 Mbps o más",
                        "9400": "1000 Mbps o más",
                        "9500": "1000 Mbps o más",
                        "9598": "1000 Mbps o más",
                        "9600": "1000 Mbps o más",
                        "9630": "1000 Mbps o más",
                        "9665": "1000 Mbps o más",
                        "9700": "1000 Mbps o más",
                        "9728": "1000 Mbps o más",
                        "9740": "1000 Mbps o más",
                        "9900": "1000 Mbps o más",
                        "9920": "1000 Mbps o más",
                        "9932": "1000 Mbps o más",
                        "999": "500–999 Mbps",
                        "998": "500–999 Mbps",
                        "997": "500–999 Mbps",
                        "996": "500–999 Mbps",
                        "995": "500–999 Mbps",
                        "994": "500–999 Mbps",
                        "993": "500–999 Mbps",
                        "992": "500–999 Mbps",
                        "991": "500–999 Mbps",
                        "990": "500–999 Mbps",
                        "989": "500–999 Mbps",
                        "988": "500–999 Mbps",
                        "987": "500–999 Mbps",
                        "986": "500–999 Mbps",
                        "985": "500–999 Mbps",
                        "984": "500–999 Mbps",
                        "983": "500–999 Mbps",
                        "982": "500–999 Mbps",
                        "981": "500–999 Mbps",
                        "980": "500–999 Mbps",
                        "979": "500–999 Mbps",
                        "978": "500–999 Mbps",
                        "977": "500–999 Mbps",
                        "976": "500–999 Mbps",
                        "975": "500–999 Mbps",
                        "974": "500–999 Mbps",
                        "973": "500–999 Mbps",
                        "972": "500–999 Mbps",
                        "971": "500–999 Mbps",
                        "970": "500–999 Mbps",
                        "969": "500–999 Mbps",
                        "968": "500–999 Mbps",
                        "967": "500–999 Mbps",
                        "966": "500–999 Mbps",
                        "965": "500–999 Mbps",
                        "964": "500–999 Mbps",
                        "963": "500–999 Mbps",
                        "962": "500–999 Mbps",
                        "961": "500–999 Mbps",
                        "960": "500–999 Mbps",
                        "959": "500–999 Mbps",
                        "958": "500–999 Mbps",
                        "957": "500–999 Mbps",
                        "956": "500–999 Mbps",
                        "955": "500–999 Mbps",
                        "954": "500–999 Mbps",
                        "953": "500–999 Mbps",
                        "952": "500–999 Mbps",
                        "951": "500–999 Mbps",
                        "950": "500–999 Mbps",
                        "949": "500–999 Mbps",
                        "948": "500–999 Mbps",
                        "947": "500–999 Mbps",
                        "946": "500–999 Mbps",
                        "945": "500–999 Mbps",
                        "944": "500–999 Mbps",
                        "943": "500–999 Mbps",
                        "942": "500–999 Mbps",
                        "941": "500–999 Mbps",
                        "940": "500–999 Mbps",
                        "939": "500–999 Mbps",
                        "938": "500–999 Mbps",
                        "937": "500–999 Mbps",
                        "936": "500–999 Mbps",
                        "935": "500–999 Mbps",
                        "934": "500–999 Mbps",
                        "933": "500–999 Mbps",
                        "932": "500–999 Mbps",
                        "931": "500–999 Mbps",
                        "930": "500–999 Mbps",
                        "929": "500–999 Mbps",
                        "928": "500–999 Mbps",
                        "927": "500–999 Mbps",
                        "926": "500–999 Mbps",
                        "925": "500–999 Mbps",
                        "924": "500–999 Mbps",
                        "923": "500–999 Mbps",
                        "922": "500–999 Mbps",
                        "921": "500–999 Mbps",
                        "920": "500–999 Mbps",
                        "919": "500–999 Mbps",
                        "918": "500–999 Mbps",
                        "917": "500–999 Mbps",
                        "916": "500–999 Mbps",
                        "915": "500–999 Mbps",
                        "914": "500–999 Mbps",
                        "913": "500–999 Mbps",
                        "912": "500–999 Mbps",
                        "911": "500–999 Mbps",
                        "910": "500–999 Mbps",
                        "909": "500–999 Mbps",
                        "908": "500–999 Mbps",
                        "907": "500–999 Mbps",
                        "906": "500–999 Mbps",
                        "905": "500–999 Mbps",
                        "904": "500–999 Mbps",
                        "903": "500–999 Mbps",
                        "902": "500–999 Mbps",
                        "901": "500–999 Mbps",
                        "900": "500–999 Mbps",
                        "899": "500–999 Mbps",
                        "898": "500–999 Mbps",
                        "897": "500–999 Mbps",
                        "896": "500–999 Mbps",
                        "895": "500–999 Mbps",
                        "894": "500–999 Mbps",
                        "893": "500–999 Mbps",
                        "892": "500–999 Mbps",
                        "891": "500–999 Mbps",
                        "890": "500–999 Mbps",
                        "889": "500–999 Mbps",
                        "888": "500–999 Mbps",
                        "887": "500–999 Mbps",
                        "886": "500–999 Mbps",
                        "885": "500–999 Mbps",
                        "884": "500–999 Mbps",
                        "883": "500–999 Mbps",
                        "882": "500–999 Mbps",
                        "881": "500–999 Mbps",
                        "880": "500–999 Mbps",
                        "879": "500–999 Mbps",
                        "878": "500–999 Mbps",
                        "877": "500–999 Mbps",
                        "876": "500–999 Mbps",
                        "875": "500–999 Mbps",
                        "874": "500–999 Mbps",
                        "873": "500–999 Mbps",
                        "872": "500–999 Mbps",
                        "871": "500–999 Mbps",
                        "870": "500–999 Mbps",
                        "869": "500–999 Mbps",
                        "868": "500–999 Mbps",
                        "867": "500–999 Mbps",
                        "866": "500–999 Mbps",
                        "865": "500–999 Mbps",
                        "864": "500–999 Mbps",
                        "863": "500–999 Mbps",
                        "862": "500–999 Mbps",
                        "861": "500–999 Mbps",
                        "860": "500–999 Mbps",
                        "859": "500–999 Mbps",
                        "858": "500–999 Mbps",
                        "857": "500–999 Mbps",
                        "856": "500–999 Mbps",
                        "855": "500–999 Mbps",
                        "854": "500–999 Mbps",
                        "853": "500–999 Mbps",
                        "852": "500–999 Mbps",
                        "851": "500–999 Mbps",
                        "850": "500–999 Mbps",
                        "849": "500–999 Mbps",
                        "848": "500–999 Mbps",
                        "847": "500–999 Mbps",
                        "846": "500–999 Mbps",
                        "845": "500–999 Mbps",
                        "844": "500–999 Mbps",
                        "843": "500–999 Mbps",
                        "842": "500–999 Mbps",
                        "841": "500–999 Mbps",
                        "840": "500–999 Mbps",
                        "839": "500–999 Mbps",
                        "838": "500–999 Mbps",
                        "837": "500–999 Mbps",
                        "836": "500–999 Mbps",
                        "835": "500–999 Mbps",
                        "834": "500–999 Mbps",
                        "833": "500–999 Mbps",
                        "832": "500–999 Mbps",
                        "831": "500–999 Mbps",
                        "830": "500–999 Mbps",
                        "829": "500–999 Mbps",
                        "828": "500–999 Mbps",
                        "827": "500–999 Mbps",
                        "826": "500–999 Mbps",
                        "825": "500–999 Mbps",
                        "824": "500–999 Mbps",
                        "823": "500–999 Mbps",
                        "822": "500–999 Mbps",
                        "821": "500–999 Mbps",
                        "820": "500–999 Mbps",
                        "819": "500–999 Mbps",
                        "818": "500–999 Mbps",
                        "817": "500–999 Mbps",
                        "816": "500–999 Mbps",
                        "815": "500–999 Mbps",
                        "814": "500–999 Mbps",
                        "813": "500–999 Mbps",
                        "812": "500–999 Mbps",
                        "811": "500–999 Mbps",
                        "810": "500–999 Mbps",
                        "809": "500–999 Mbps",
                        "808": "500–999 Mbps",
                        "807": "500–999 Mbps",
                        "806": "500–999 Mbps",
                        "805": "500–999 Mbps",
                        "804": "500–999 Mbps",
                        "803": "500–999 Mbps",
                        "802": "500–999 Mbps",
                        "801": "500–999 Mbps",
                        "800": "500–999 Mbps",
                        "799": "500–999 Mbps",
                        "798": "500–999 Mbps",
                        "797": "500–999 Mbps",
                        "796": "500–999 Mbps",
                        "795": "500–999 Mbps",
                        "794": "500–999 Mbps",
                        "793": "500–999 Mbps",
                        "792": "500–999 Mbps",
                        "791": "500–999 Mbps",
                        "790": "500–999 Mbps",
                        "789": "500–999 Mbps",
                        "788": "500–999 Mbps",
                        "787": "500–999 Mbps",
                        "786": "500–999 Mbps",
                        "785": "500–999 Mbps",
                        "784": "500–999 Mbps",
                        "783": "500–999 Mbps",
                        "782": "500–999 Mbps",
                        "781": "500–999 Mbps",
                        "780": "500–999 Mbps",
                        "779": "500–999 Mbps",
                        "778": "500–999 Mbps",
                        "777": "500–999 Mbps",
                        "776": "500–999 Mbps",
                        "775": "500–999 Mbps",
                        "774": "500–999 Mbps",
                        "773": "500–999 Mbps",
                        "772": "500–999 Mbps",
                        "771": "500–999 Mbps",
                        "770": "500–999 Mbps",
                        "769": "500–999 Mbps",
                        "768": "500–999 Mbps",
                        "767": "500–999 Mbps",
                        "766": "500–999 Mbps",
                        "765": "500–999 Mbps",
                        "764": "500–999 Mbps",
                        "763": "500–999 Mbps",
                        "762": "500–999 Mbps",
                        "761": "500–999 Mbps",
                        "760": "500–999 Mbps",
                        "759": "500–999 Mbps",
                        "758": "500–999 Mbps",
                        "757": "500–999 Mbps",
                        "756": "500–999 Mbps",
                        "755": "500–999 Mbps",
                        "754": "500–999 Mbps",
                        "753": "500–999 Mbps",
                        "752": "500–999 Mbps",
                        "751": "500–999 Mbps",
                        "750": "500–999 Mbps",
                        "749": "500–999 Mbps",
                        "748": "500–999 Mbps",
                        "747": "500–999 Mbps",
                        "746": "500–999 Mbps",
                        "745": "500–999 Mbps",
                        "744": "500–999 Mbps",
                        "743": "500–999 Mbps",
                        "742": "500–999 Mbps",
                        "741": "500–999 Mbps",
                        "740": "500–999 Mbps",
                        "739": "500–999 Mbps",
                        "738": "500–999 Mbps",
                        "737": "500–999 Mbps",
                        "736": "500–999 Mbps",
                        "735": "500–999 Mbps",
                        "734": "500–999 Mbps",
                        "733": "500–999 Mbps",
                        "732": "500–999 Mbps",
                        "731": "500–999 Mbps",
                        "730": "500–999 Mbps",
                        "729": "500–999 Mbps",
                        "728": "500–999 Mbps",
                        "727": "500–999 Mbps",
                        "726": "500–999 Mbps",
                        "725": "500–999 Mbps",
                        "724": "500–999 Mbps",
                        "723": "500–999 Mbps",
                        "722": "500–999 Mbps",
                        "721": "500–999 Mbps",
                        "720": "500–999 Mbps",
                        "719": "500–999 Mbps",
                        "718": "500–999 Mbps",
                        "717": "500–999 Mbps",
                        "716": "500–999 Mbps",
                        "715": "500–999 Mbps",
                        "714": "500–999 Mbps",
                        "713": "500–999 Mbps",
                        "712": "500–999 Mbps",
                        "711": "500–999 Mbps",
                        "710": "500–999 Mbps",
                        "709": "500–999 Mbps",
                        "708": "500–999 Mbps",
                        "707": "500–999 Mbps",
                        "706": "500–999 Mbps",
                        "705": "500–999 Mbps",
                        "704": "500–999 Mbps",
                        "703": "500–999 Mbps",
                        "702": "500–999 Mbps",
                        "701": "500–999 Mbps",
                        "700": "500–999 Mbps",
                        "699": "500–999 Mbps",
                        "698": "500–999 Mbps",
                        "697": "500–999 Mbps",
                        "696": "500–999 Mbps",
                        "695": "500–999 Mbps",
                        "694": "500–999 Mbps",
                        "693": "500–999 Mbps",
                        "692": "500–999 Mbps",
                        "691": "500–999 Mbps",
                        "690": "500–999 Mbps",
                        "689": "500–999 Mbps",
                        "688": "500–999 Mbps",
                        "687": "500–999 Mbps",
                        "686": "500–999 Mbps",
                        "685": "500–999 Mbps",
                        "684": "500–999 Mbps",
                        "683": "500–999 Mbps",
                        "682": "500–999 Mbps",
                        "681": "500–999 Mbps",
                        "680": "500–999 Mbps",
                        "679": "500–999 Mbps",
                        "678": "500–999 Mbps",
                        "677": "500–999 Mbps",
                        "676": "500–999 Mbps",
                        "675": "500–999 Mbps",
                        "674": "500–999 Mbps",
                        "673": "500–999 Mbps",
                        "672": "500–999 Mbps",
                        "671": "500–999 Mbps",
                        "670": "500–999 Mbps",
                        "669": "500–999 Mbps",
                        "668": "500–999 Mbps",
                        "667": "500–999 Mbps",
                        "666": "500–999 Mbps",
                        "665": "500–999 Mbps",
                        "664": "500–999 Mbps",
                        "663": "500–999 Mbps",
                        "662": "500–999 Mbps",
                        "661": "500–999 Mbps",
                        "660": "500–999 Mbps",
                        "659": "500–999 Mbps",
                        "658": "500–999 Mbps",
                        "657": "500–999 Mbps",
                        "656": "500–999 Mbps",
                        "655": "500–999 Mbps",
                        "654": "500–999 Mbps",
                        "653": "500–999 Mbps",
                        "652": "500–999 Mbps",
                        "651": "500–999 Mbps",
                        "650": "500–999 Mbps",
                        "649": "500–999 Mbps",
                        "648": "500–999 Mbps",
                        "647": "500–999 Mbps",
                        "646": "500–999 Mbps",
                        "645": "500–999 Mbps",
                        "644": "500–999 Mbps",
                        "643": "500–999 Mbps",
                        "642": "500–999 Mbps",
                        "641": "500–999 Mbps",
                        "640": "500–999 Mbps",
                        "639": "500–999 Mbps",
                        "638": "500–999 Mbps",
                        "637": "500–999 Mbps",
                        "636": "500–999 Mbps",
                        "635": "500–999 Mbps",
                        "634": "500–999 Mbps",
                        "633": "500–999 Mbps",
                        "632": "500–999 Mbps",
                        "631": "500–999 Mbps",
                        "630": "500–999 Mbps",
                        "629": "500–999 Mbps",
                        "628": "500–999 Mbps",
                        "627": "500–999 Mbps",
                        "626": "500–999 Mbps",
                        "625": "500–999 Mbps",
                        "624": "500–999 Mbps",
                        "623": "500–999 Mbps",
                        "622": "500–999 Mbps",
                        "621": "500–999 Mbps",
                        "620": "500–999 Mbps",
                        "619": "500–999 Mbps",
                        "618": "500–999 Mbps",
                        "617": "500–999 Mbps",
                        "616": "500–999 Mbps",
                        "615": "500–999 Mbps",
                        "614": "500–999 Mbps",
                        "613": "500–999 Mbps",
                        "612": "500–999 Mbps",
                        "611": "500–999 Mbps",
                        "610": "500–999 Mbps",
                        "609": "500–999 Mbps",
                        "608": "500–999 Mbps",
                        "607": "500–999 Mbps",
                        "606": "500–999 Mbps",
                        "605": "500–999 Mbps",
                        "604": "500–999 Mbps",
                        "603": "500–999 Mbps",
                        "602": "500–999 Mbps",
                        "601": "500–999 Mbps",
                        "600": "500–999 Mbps",
                        "599": "500–999 Mbps",
                        "598": "500–999 Mbps",
                        "597": "500–999 Mbps",
                        "596": "500–999 Mbps",
                        "595": "500–999 Mbps",
                        "594": "500–999 Mbps",
                        "593": "500–999 Mbps",
                        "592": "500–999 Mbps",
                        "591": "500–999 Mbps",
                        "590": "500–999 Mbps",
                        "589": "500–999 Mbps",
                        "588": "500–999 Mbps",
                        "587": "500–999 Mbps",
                        "586": "500–999 Mbps",
                        "585": "500–999 Mbps",
                        "584": "500–999 Mbps",
                        "583": "500–999 Mbps",
                        "582": "500–999 Mbps",
                        "581": "500–999 Mbps",
                        "580": "500–999 Mbps",
                        "579": "500–999 Mbps",
                        "578": "500–999 Mbps",
                        "577": "500–999 Mbps",
                        "576": "500–999 Mbps",
                        "575": "500–999 Mbps",
                        "574": "500–999 Mbps",
                        "573": "500–999 Mbps",
                        "572": "500–999 Mbps",
                        "571": "500–999 Mbps",
                        "570": "500–999 Mbps",
                        "569": "500–999 Mbps",
                        "568": "500–999 Mbps",
                        "567": "500–999 Mbps",
                        "566": "500–999 Mbps",
                        "565": "500–999 Mbps",
                        "564": "500–999 Mbps",
                        "563": "500–999 Mbps",
                        "562": "500–999 Mbps",
                        "561": "500–999 Mbps",
                        "560": "500–999 Mbps",
                        "559": "500–999 Mbps",
                        "558": "500–999 Mbps",
                        "557": "500–999 Mbps",
                        "556": "500–999 Mbps",
                        "555": "500–999 Mbps",
                        "554": "500–999 Mbps",
                        "553": "500–999 Mbps",
                        "552": "500–999 Mbps",
                        "551": "500–999 Mbps",
                        "550": "500–999 Mbps",
                        "549": "500–999 Mbps",
                        "548": "500–999 Mbps",
                        "547": "500–999 Mbps",
                        "546": "500–999 Mbps",
                        "545": "500–999 Mbps",
                        "544": "500–999 Mbps",
                        "543": "500–999 Mbps",
                        "542": "500–999 Mbps",
                        "541": "500–999 Mbps",
                        "540": "500–999 Mbps",
                        "539": "500–999 Mbps",
                        "538": "500–999 Mbps",
                        "537": "500–999 Mbps",
                        "536": "500–999 Mbps",
                        "535": "500–999 Mbps",
                        "534": "500–999 Mbps",
                        "533": "500–999 Mbps",
                        "532": "500–999 Mbps",
                        "531": "500–999 Mbps",
                        "530": "500–999 Mbps",
                        "529": "500–999 Mbps",
                        "528": "500–999 Mbps",
                        "527": "500–999 Mbps",
                        "526": "500–999 Mbps",
                        "525": "500–999 Mbps",
                        "524": "500–999 Mbps",
                        "523": "500–999 Mbps",
                        "522": "500–999 Mbps",
                        "521": "500–999 Mbps",
                        "520": "500–999 Mbps",
                        "519": "500–999 Mbps",
                        "518": "500–999 Mbps",
                        "517": "500–999 Mbps",
                        "516": "500–999 Mbps",
                        "515": "500–999 Mbps",
                        "514": "500–999 Mbps",
                        "513": "500–999 Mbps",
                        "512": "500–999 Mbps",
                        "511": "500–999 Mbps",
                        "510": "500–999 Mbps",
                        "509": "500–999 Mbps",
                        "508": "500–999 Mbps",
                        "507": "500–999 Mbps",
                        "506": "500–999 Mbps",
                        "505": "500–999 Mbps",
                        "504": "500–999 Mbps",
                        "503": "500–999 Mbps",
                        "502": "500–999 Mbps",
                        "501": "500–999 Mbps",
                        "500": "500–999 Mbps",
                        "499": "300–499 Mbps",
                        "498": "300–499 Mbps",
                        "497": "300–499 Mbps",
                        "496": "300–499 Mbps",
                        "495": "300–499 Mbps",
                        "494": "300–499 Mbps",
                        "493": "300–499 Mbps",
                        "492": "300–499 Mbps",
                        "491": "300–499 Mbps",
                        "490": "300–499 Mbps",
                        "489": "300–499 Mbps",
                        "488": "300–499 Mbps",
                        "487": "300–499 Mbps",
                        "486": "300–499 Mbps",
                        "485": "300–499 Mbps",
                        "484": "300–499 Mbps",
                        "483": "300–499 Mbps",
                        "482": "300–499 Mbps",
                        "481": "300–499 Mbps",
                        "480": "300–499 Mbps",
                        "479": "300–499 Mbps",
                        "478": "300–499 Mbps",
                        "477": "300–499 Mbps",
                        "476": "300–499 Mbps",
                        "475": "300–499 Mbps",
                        "474": "300–499 Mbps",
                        "473": "300–499 Mbps",
                        "472": "300–499 Mbps",
                        "471": "300–499 Mbps",
                        "470": "300–499 Mbps",
                        "469": "300–499 Mbps",
                        "468": "300–499 Mbps",
                        "467": "300–499 Mbps",
                        "466": "300–499 Mbps",
                        "465": "300–499 Mbps",
                        "464": "300–499 Mbps",
                        "463": "300–499 Mbps",
                        "462": "300–499 Mbps",
                        "461": "300–499 Mbps",
                        "460": "300–499 Mbps",
                        "459": "300–499 Mbps",
                        "458": "300–499 Mbps",
                        "457": "300–499 Mbps",
                        "456": "300–499 Mbps",
                        "455": "300–499 Mbps",
                        "454": "300–499 Mbps",
                        "453": "300–499 Mbps",
                        "452": "300–499 Mbps",
                        "451": "300–499 Mbps",
                        "450": "300–499 Mbps",
                        "449": "300–499 Mbps",
                        "448": "300–499 Mbps",
                        "447": "300–499 Mbps",
                        "446": "300–499 Mbps",
                        "445": "300–499 Mbps",
                        "444": "300–499 Mbps",
                        "443": "300–499 Mbps",
                        "442": "300–499 Mbps",
                        "441": "300–499 Mbps",
                        "440": "300–499 Mbps",
                        "439": "300–499 Mbps",
                        "438": "300–499 Mbps",
                        "437": "300–499 Mbps",
                        "436": "300–499 Mbps",
                        "435": "300–499 Mbps",
                        "434": "300–499 Mbps",
                        "433": "300–499 Mbps",
                        "432": "300–499 Mbps",
                        "431": "300–499 Mbps",
                        "430": "300–499 Mbps",
                        "429": "300–499 Mbps",
                        "428": "300–499 Mbps",
                        "427": "300–499 Mbps",
                        "426": "300–499 Mbps",
                        "425": "300–499 Mbps",
                        "424": "300–499 Mbps",
                        "423": "300–499 Mbps",
                        "422": "300–499 Mbps",
                        "421": "300–499 Mbps",
                        "420": "300–499 Mbps",
                        "419": "300–499 Mbps",
                        "418": "300–499 Mbps",
                        "417": "300–499 Mbps",
                        "416": "300–499 Mbps",
                        "415": "300–499 Mbps",
                        "414": "300–499 Mbps",
                        "413": "300–499 Mbps",
                        "412": "300–499 Mbps",
                        "411": "300–499 Mbps",
                        "410": "300–499 Mbps",
                        "409": "300–499 Mbps",
                        "408": "300–499 Mbps",
                        "407": "300–499 Mbps",
                        "406": "300–499 Mbps",
                        "405": "300–499 Mbps",
                        "404": "300–499 Mbps",
                        "403": "300–499 Mbps",
                        "402": "300–499 Mbps",
                        "401": "300–499 Mbps",
                        "400": "300–499 Mbps",
                        "399": "300–499 Mbps",
                        "398": "300–499 Mbps",
                        "397": "300–499 Mbps",
                        "396": "300–499 Mbps",
                        "395": "300–499 Mbps",
                        "394": "300–499 Mbps",
                        "393": "300–499 Mbps",
                        "392": "300–499 Mbps",
                        "391": "300–499 Mbps",
                        "390": "300–499 Mbps",
                        "389": "300–499 Mbps",
                        "388": "300–499 Mbps",
                        "387": "300–499 Mbps",
                        "386": "300–499 Mbps",
                        "385": "300–499 Mbps",
                        "384": "300–499 Mbps",
                        "383": "300–499 Mbps",
                        "382": "300–499 Mbps",
                        "381": "300–499 Mbps",
                        "380": "300–499 Mbps",
                        "379": "300–499 Mbps",
                        "378": "300–499 Mbps",
                        "377": "300–499 Mbps",
                        "376": "300–499 Mbps",
                        "375": "300–499 Mbps",
                        "374": "300–499 Mbps",
                        "373": "300–499 Mbps",
                        "372": "300–499 Mbps",
                        "371": "300–499 Mbps",
                        "370": "300–499 Mbps",
                        "369": "300–499 Mbps",
                        "368": "300–499 Mbps",
                        "367": "300–499 Mbps",
                        "366": "300–499 Mbps",
                        "365": "300–499 Mbps",
                        "364": "300–499 Mbps",
                        "363": "300–499 Mbps",
                        "362": "300–499 Mbps",
                        "361": "300–499 Mbps",
                        "360": "300–499 Mbps",
                        "359": "300–499 Mbps",
                        "358": "300–499 Mbps",
                        "357": "300–499 Mbps",
                        "356": "300–499 Mbps",
                        "355": "300–499 Mbps",
                        "354": "300–499 Mbps",
                        "353": "300–499 Mbps",
                        "352": "300–499 Mbps",
                        "351": "300–499 Mbps",
                        "350": "300–499 Mbps",
                        "349": "300–499 Mbps",
                        "348": "300–499 Mbps",
                        "347": "300–499 Mbps",
                        "346": "300–499 Mbps",
                        "345": "300–499 Mbps",
                        "344": "300–499 Mbps",
                        "343": "300–499 Mbps",
                        "342": "300–499 Mbps",
                        "341": "300–499 Mbps",
                        "340": "300–499 Mbps",
                        "339": "300–499 Mbps",
                        "338": "300–499 Mbps",
                        "337": "300–499 Mbps",
                        "336": "300–499 Mbps",
                        "335": "300–499 Mbps",
                        "334": "300–499 Mbps",
                        "333": "300–499 Mbps",
                        "332": "300–499 Mbps",
                        "331": "300–499 Mbps",
                        "330": "300–499 Mbps",
                        "329": "300–499 Mbps",
                        "328": "300–499 Mbps",
                        "327": "300–499 Mbps",
                        "326": "300–499 Mbps",
                        "325": "300–499 Mbps",
                        "324": "300–499 Mbps",
                        "323": "300–499 Mbps",
                        "322": "300–499 Mbps",
                        "321": "300–499 Mbps",
                        "320": "300–499 Mbps",
                        "319": "300–499 Mbps",
                        "318": "300–499 Mbps",
                        "317": "300–499 Mbps",
                        "316": "300–499 Mbps",
                        "315": "300–499 Mbps",
                        "314": "300–499 Mbps",
                        "313": "300–499 Mbps",
                        "312": "300–499 Mbps",
                        "311": "300–499 Mbps",
                        "310": "300–499 Mbps",
                        "309": "300–499 Mbps",
                        "308": "300–499 Mbps",
                        "307": "300–499 Mbps",
                        "306": "300–499 Mbps",
                        "305": "300–499 Mbps",
                        "304": "300–499 Mbps",
                        "303": "300–499 Mbps",
                        "302": "300–499 Mbps",
                        "301": "300–499 Mbps",
                        "300": "300–499 Mbps",
                        "299": "100–299 Mbps",
                        "298": "100–299 Mbps",
                        "297": "100–299 Mbps",
                        "296": "100–299 Mbps",
                        "295": "100–299 Mbps",
                        "294": "100–299 Mbps",
                        "293": "100–299 Mbps",
                        "292": "100–299 Mbps",
                        "291": "100–299 Mbps",
                        "290": "100–299 Mbps",
                        "289": "100–299 Mbps",
                        "288": "100–299 Mbps",
                        "287": "100–299 Mbps",
                        "286": "100–299 Mbps",
                        "285": "100–299 Mbps",
                        "284": "100–299 Mbps",
                        "283": "100–299 Mbps",
                        "282": "100–299 Mbps",
                        "281": "100–299 Mbps",
                        "280": "100–299 Mbps",
                        "279": "100–299 Mbps",
                        "278": "100–299 Mbps",
                        "277": "100–299 Mbps",
                        "276": "100–299 Mbps",
                        "275": "100–299 Mbps",
                        "274": "100–299 Mbps",
                        "273": "100–299 Mbps",
                        "272": "100–299 Mbps",
                        "271": "100–299 Mbps",
                        "270": "100–299 Mbps",
                        "269": "100–299 Mbps",
                        "268": "100–299 Mbps",
                        "267": "100–299 Mbps",
                        "266": "100–299 Mbps",
                        "265": "100–299 Mbps",
                        "264": "100–299 Mbps",
                        "263": "100–299 Mbps",
                        "262": "100–299 Mbps",
                        "261": "100–299 Mbps",
                        "260": "100–299 Mbps",
                        "259": "100–299 Mbps",
                        "258": "100–299 Mbps",
                        "257": "100–299 Mbps",
                        "256": "100–299 Mbps",
                        "255": "100–299 Mbps",
                        "254": "100–299 Mbps",
                        "253": "100–299 Mbps",
                        "252": "100–299 Mbps",
                        "251": "100–299 Mbps",
                        "250": "100–299 Mbps",
                        "249": "100–299 Mbps",
                        "248": "100–299 Mbps",
                        "247": "100–299 Mbps",
                        "246": "100–299 Mbps",
                        "245": "100–299 Mbps",
                        "244": "100–299 Mbps",
                        "243": "100–299 Mbps",
                        "242": "100–299 Mbps",
                        "241": "100–299 Mbps",
                        "240": "100–299 Mbps",
                        "239": "100–299 Mbps",
                        "238": "100–299 Mbps",
                        "237": "100–299 Mbps",
                        "236": "100–299 Mbps",
                        "235": "100–299 Mbps",
                        "234": "100–299 Mbps",
                        "233": "100–299 Mbps",
                        "232": "100–299 Mbps",
                        "231": "100–299 Mbps",
                        "230": "100–299 Mbps",
                        "229": "100–299 Mbps",
                        "228": "100–299 Mbps",
                        "227": "100–299 Mbps",
                        "226": "100–299 Mbps",
                        "225": "100–299 Mbps",
                        "224": "100–299 Mbps",
                        "223": "100–299 Mbps",
                        "222": "100–299 Mbps",
                        "221": "100–299 Mbps",
                        "220": "100–299 Mbps",
                        "219": "100–299 Mbps",
                        "218": "100–299 Mbps",
                        "217": "100–299 Mbps",
                        "216": "100–299 Mbps",
                        "215": "100–299 Mbps",
                        "214": "100–299 Mbps",
                        "213": "100–299 Mbps",
                        "212": "100–299 Mbps",
                        "211": "100–299 Mbps",
                        "210": "100–299 Mbps",
                        "209": "100–299 Mbps",
                        "208": "100–299 Mbps",
                        "207": "100–299 Mbps",
                        "206": "100–299 Mbps",
                        "205": "100–299 Mbps",
                        "204": "100–299 Mbps",
                        "203": "100–299 Mbps",
                        "202": "100–299 Mbps",
                        "201": "100–299 Mbps",
                        "200": "100–299 Mbps",
                        "199": "100–299 Mbps",
                        "198": "100–299 Mbps",
                        "197": "100–299 Mbps",
                        "196": "100–299 Mbps",
                        "195": "100–299 Mbps",
                        "194": "100–299 Mbps",
                        "193": "100–299 Mbps",
                        "192": "100–299 Mbps",
                        "191": "100–299 Mbps",
                        "190": "100–299 Mbps",
                        "189": "100–299 Mbps",
                        "188": "100–299 Mbps",
                        "187": "100–299 Mbps",
                        "186": "100–299 Mbps",
                        "185": "100–299 Mbps",
                        "184": "100–299 Mbps",
                        "183": "100–299 Mbps",
                        "182": "100–299 Mbps",
                        "181": "100–299 Mbps",
                        "180": "100–299 Mbps",
                        "179": "100–299 Mbps",
                        "178": "100–299 Mbps",
                        "177": "100–299 Mbps",
                        "176": "100–299 Mbps",
                        "175": "100–299 Mbps",
                        "174": "100–299 Mbps",
                        "173": "100–299 Mbps",
                        "172": "100–299 Mbps",
                        "171": "100–299 Mbps",
                        "170": "100–299 Mbps",
                        "169": "100–299 Mbps",
                        "168": "100–299 Mbps",
                        "167": "100–299 Mbps",
                        "166": "100–299 Mbps",
                        "165": "100–299 Mbps",
                        "164": "100–299 Mbps",
                        "163": "100–299 Mbps",
                        "162": "100–299 Mbps",
                        "161": "100–299 Mbps",
                        "160": "100–299 Mbps",
                        "159": "100–299 Mbps",
                        "158": "100–299 Mbps",
                        "157": "100–299 Mbps",
                        "156": "100–299 Mbps",
                        "155": "100–299 Mbps",
                        "154": "100–299 Mbps",
                        "153": "100–299 Mbps",
                        "152": "100–299 Mbps",
                        "151": "100–299 Mbps",
                        "150": "100–299 Mbps",
                        "149": "100–299 Mbps",
                        "148": "100–299 Mbps",
                        "147": "100–299 Mbps",
                        "146": "100–299 Mbps",
                        "145": "100–299 Mbps",
                        "144": "100–299 Mbps",
                        "143": "100–299 Mbps",
                        "142": "100–299 Mbps",
                        "141": "100–299 Mbps",
                        "140": "100–299 Mbps",
                        "139": "100–299 Mbps",
                        "138": "100–299 Mbps",
                        "137": "100–299 Mbps",
                        "136": "100–299 Mbps",
                        "135": "100–299 Mbps",
                        "134": "100–299 Mbps",
                        "133": "100–299 Mbps",
                        "132": "100–299 Mbps",
                        "131": "100–299 Mbps",
                        "130": "100–299 Mbps",
                        "129": "100–299 Mbps",
                        "128": "100–299 Mbps",
                        "127": "100–299 Mbps",
                        "126": "100–299 Mbps",
                        "125": "100–299 Mbps",
                        "124": "100–299 Mbps",
                        "123": "100–299 Mbps",
                        "122": "100–299 Mbps",
                        "121": "100–299 Mbps",
                        "120": "100–299 Mbps",
                        "119": "100–299 Mbps",
                        "118": "100–299 Mbps",
                        "117": "100–299 Mbps",
                        "116": "100–299 Mbps",
                        "115": "100–299 Mbps",
                        "114": "100–299 Mbps",
                        "113": "100–299 Mbps",
                        "112": "100–299 Mbps",
                        "111": "100–299 Mbps",
                        "110": "100–299 Mbps",
                        "109": "100–299 Mbps",
                        "108": "100–299 Mbps",
                        "107": "100–299 Mbps",
                        "106": "100–299 Mbps",
                        "105": "100–299 Mbps",
                        "104": "100–299 Mbps",
                        "103": "100–299 Mbps",
                        "102": "100–299 Mbps",
                        "101": "100–299 Mbps",
                        "100": "100–299 Mbps",
                        "99": "50–99 Mbps",
                        "98": "50–99 Mbps",
                        "97": "50–99 Mbps",
                        "96": "50–99 Mbps",
                        "95": "50–99 Mbps",
                        "94": "50–99 Mbps",
                        "93": "50–99 Mbps",
                        "92": "50–99 Mbps",
                        "91": "50–99 Mbps",
                        "90": "50–99 Mbps",
                        "89": "50–99 Mbps",
                        "88": "50–99 Mbps",
                        "87": "50–99 Mbps",
                        "86": "50–99 Mbps",
                        "85": "50–99 Mbps",
                        "84": "50–99 Mbps",
                        "83": "50–99 Mbps",
                        "82": "50–99 Mbps",
                        "81": "50–99 Mbps",
                        "80": "50–99 Mbps",
                        "79": "50–99 Mbps",
                        "78": "50–99 Mbps",
                        "77": "50–99 Mbps",
                        "76": "50–99 Mbps",
                        "75": "50–99 Mbps",
                        "74": "50–99 Mbps",
                        "73": "50–99 Mbps",
                        "72": "50–99 Mbps",
                        "71": "50–99 Mbps",
                        "70": "50–99 Mbps",
                        "69": "50–99 Mbps",
                        "68": "50–99 Mbps",
                        "67": "50–99 Mbps",
                        "66": "50–99 Mbps",
                        "65": "50–99 Mbps",
                        "64": "50–99 Mbps",
                        "63": "50–99 Mbps",
                        "62": "50–99 Mbps",
                        "61": "50–99 Mbps",
                        "60": "50–99 Mbps",
                        "59": "50–99 Mbps",
                        "58": "50–99 Mbps",
                        "57": "50–99 Mbps",
                        "56": "50–99 Mbps",
                        "55": "50–99 Mbps",
                        "54": "50–99 Mbps",
                        "53": "50–99 Mbps",
                        "52": "50–99 Mbps",
                        "51": "50–99 Mbps",
                        "50": "50–99 Mbps",
                        "49": "25–49 Mbps",
                        "48": "25–49 Mbps",
                        "47": "25–49 Mbps",
                        "46": "25–49 Mbps",
                        "45": "25–49 Mbps",
                        "44": "25–49 Mbps",
                        "43": "25–49 Mbps",
                        "42": "25–49 Mbps",
                        "41": "25–49 Mbps",
                        "40": "25–49 Mbps",
                        "39": "25–49 Mbps",
                        "38": "25–49 Mbps",
                        "37": "25–49 Mbps",
                        "36": "25–49 Mbps",
                        "35": "25–49 Mbps",
                        "34": "25–49 Mbps",
                        "33": "25–49 Mbps",
                        "32": "25–49 Mbps",
                        "31": "25–49 Mbps",
                        "30": "25–49 Mbps",
                        "29": "25–49 Mbps",
                        "28": "25–49 Mbps",
                        "27": "25–49 Mbps",
                        "26": "25–49 Mbps",
                        "25": "25–49 Mbps",
                        "24": "10–24 Mbps",
                        "23": "10–24 Mbps",
                        "22": "10–24 Mbps",
                        "21": "10–24 Mbps",
                        "20": "10–24 Mbps",
                        "19": "10–24 Mbps",
                        "18": "10–24 Mbps",
                        "17": "10–24 Mbps",
                        "16": "10–24 Mbps",
                        "15": "10–24 Mbps",
                        "14": "10–24 Mbps",
                        "13": "10–24 Mbps",
                        "12": "10–24 Mbps",
                        "11": "10–24 Mbps",
                        "10": "10–24 Mbps",
                        "9": "0–9 Mbps",
                        "8": "0–9 Mbps",
                        "7": "0–9 Mbps",
                        "6": "0–9 Mbps",
                        "5": "0–9 Mbps",
                        "4": "0–9 Mbps",
                        "3": "0–9 Mbps",
                        "2": "0–9 Mbps",
                        "1": "0–9 Mbps",
                        "0": "0–9 Mbps"
                    }
                },
                {
                    "n": "Accesos",
                    "o": "ACCESOS FIJOS",
                    "t": "numero"
                },
                {
                    "n": "Comparación regional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "BOYAC": "Departamento de Boyacá",
                        "BOGOT": "Centro oriente sin Boyacá",
                        "CUNDINAMARCA": "Centro oriente sin Boyacá",
                        "NORTE DE SANTANDER": "Centro oriente sin Boyacá",
                        "SANTANDER": "Centro oriente sin Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_velocidad_boyaca",
            "nombre": "Accesos fijos a Internet por rango de velocidad de bajada (municipios de Boyacá)",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Velocidad Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "filtrar": {
                    "Departamento": [
                        "Boyacá"
                    ]
                },
                "agrupar": [
                    "Accesos"
                ]
            },
            "columnas": [
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Municipio",
                    "o": "CÓDIGO DANE2",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Tecnología",
                    "o": "CATEGORÍA",
                    "t": "texto",
                    "valores": {
                        "CABLE": "Cable coaxial",
                        "COBRE": "Cobre (xDSL)",
                        "FIBRA": "Fibra óptica",
                        "INALAMBRICO": "Inalámbrico terrestre",
                        "SATELITAL": "Satelital",
                        "OTRAS": "Otras"
                    }
                },
                {
                    "n": "Rango de velocidad",
                    "o": "VELOCIDAD BAJADA",
                    "t": "texto",
                    "valores": {
                        "1000": "1000 Mbps o más",
                        "1002": "1000 Mbps o más",
                        "1003": "1000 Mbps o más",
                        "1004": "1000 Mbps o más",
                        "1007": "1000 Mbps o más",
                        "1010": "1000 Mbps o más",
                        "1020": "1000 Mbps o más",
                        "1024": "1000 Mbps o más",
                        "1030": "1000 Mbps o más",
                        "1032": "1000 Mbps o más",
                        "1040": "1000 Mbps o más",
                        "1044": "1000 Mbps o más",
                        "1048": "1000 Mbps o más",
                        "1050": "1000 Mbps o más",
                        "1051": "1000 Mbps o más",
                        "1055": "1000 Mbps o más",
                        "1058": "1000 Mbps o más",
                        "1060": "1000 Mbps o más",
                        "1064": "1000 Mbps o más",
                        "1066": "1000 Mbps o más",
                        "1070": "1000 Mbps o más",
                        "1076": "1000 Mbps o más",
                        "1100": "1000 Mbps o más",
                        "1104": "1000 Mbps o más",
                        "1105": "1000 Mbps o más",
                        "1110": "1000 Mbps o más",
                        "1120": "1000 Mbps o más",
                        "1122": "1000 Mbps o más",
                        "1123": "1000 Mbps o más",
                        "1125": "1000 Mbps o más",
                        "1127": "1000 Mbps o más",
                        "1130": "1000 Mbps o más",
                        "1138": "1000 Mbps o más",
                        "1139": "1000 Mbps o más",
                        "1140": "1000 Mbps o más",
                        "1142": "1000 Mbps o más",
                        "1146": "1000 Mbps o más",
                        "1149": "1000 Mbps o más",
                        "1150": "1000 Mbps o más",
                        "1151": "1000 Mbps o más",
                        "1170": "1000 Mbps o más",
                        "1175": "1000 Mbps o más",
                        "1200": "1000 Mbps o más",
                        "1210": "1000 Mbps o más",
                        "1213": "1000 Mbps o más",
                        "1214": "1000 Mbps o más",
                        "1220": "1000 Mbps o más",
                        "1224": "1000 Mbps o más",
                        "1228": "1000 Mbps o más",
                        "1230": "1000 Mbps o más",
                        "1234": "1000 Mbps o más",
                        "1250": "1000 Mbps o más",
                        "1260": "1000 Mbps o más",
                        "1261": "1000 Mbps o más",
                        "1274": "1000 Mbps o más",
                        "1275": "1000 Mbps o más",
                        "1280": "1000 Mbps o más",
                        "1290": "1000 Mbps o más",
                        "1294": "1000 Mbps o más",
                        "1297": "1000 Mbps o más",
                        "1300": "1000 Mbps o más",
                        "1304": "1000 Mbps o más",
                        "1305": "1000 Mbps o más",
                        "1312": "1000 Mbps o más",
                        "1320": "1000 Mbps o más",
                        "1322": "1000 Mbps o más",
                        "1330": "1000 Mbps o más",
                        "1340": "1000 Mbps o más",
                        "1350": "1000 Mbps o más",
                        "1353": "1000 Mbps o más",
                        "1354": "1000 Mbps o más",
                        "1360": "1000 Mbps o más",
                        "1375": "1000 Mbps o más",
                        "1391": "1000 Mbps o más",
                        "1395": "1000 Mbps o más",
                        "1400": "1000 Mbps o más",
                        "1403": "1000 Mbps o más",
                        "1409": "1000 Mbps o más",
                        "1410": "1000 Mbps o más",
                        "1420": "1000 Mbps o más",
                        "1425": "1000 Mbps o más",
                        "1430": "1000 Mbps o más",
                        "1440": "1000 Mbps o más",
                        "1445": "1000 Mbps o más",
                        "1448": "1000 Mbps o más",
                        "1450": "1000 Mbps o más",
                        "1455": "1000 Mbps o más",
                        "1463": "1000 Mbps o más",
                        "1468": "1000 Mbps o más",
                        "1470": "1000 Mbps o más",
                        "1483": "1000 Mbps o más",
                        "1485": "1000 Mbps o más",
                        "1500": "1000 Mbps o más",
                        "1503": "1000 Mbps o más",
                        "1512": "1000 Mbps o más",
                        "1515": "1000 Mbps o más",
                        "1518": "1000 Mbps o más",
                        "1520": "1000 Mbps o más",
                        "1524": "1000 Mbps o más",
                        "1530": "1000 Mbps o más",
                        "1532": "1000 Mbps o más",
                        "1533": "1000 Mbps o más",
                        "1536": "1000 Mbps o más",
                        "1543": "1000 Mbps o más",
                        "1545": "1000 Mbps o más",
                        "1546": "1000 Mbps o más",
                        "1550": "1000 Mbps o más",
                        "1560": "1000 Mbps o más",
                        "1564": "1000 Mbps o más",
                        "1570": "1000 Mbps o más",
                        "1572": "1000 Mbps o más",
                        "1574": "1000 Mbps o más",
                        "1575": "1000 Mbps o más",
                        "1581": "1000 Mbps o más",
                        "1582": "1000 Mbps o más",
                        "1590": "1000 Mbps o más",
                        "1598": "1000 Mbps o más",
                        "1600": "1000 Mbps o más",
                        "1602": "1000 Mbps o más",
                        "1607": "1000 Mbps o más",
                        "1610": "1000 Mbps o más",
                        "1638": "1000 Mbps o más",
                        "1640": "1000 Mbps o más",
                        "1650": "1000 Mbps o más",
                        "1653": "1000 Mbps o más",
                        "1680": "1000 Mbps o más",
                        "1695": "1000 Mbps o más",
                        "1700": "1000 Mbps o más",
                        "1707": "1000 Mbps o más",
                        "1720": "1000 Mbps o más",
                        "1730": "1000 Mbps o más",
                        "1740": "1000 Mbps o más",
                        "1750": "1000 Mbps o más",
                        "1752": "1000 Mbps o más",
                        "1754": "1000 Mbps o más",
                        "1760": "1000 Mbps o más",
                        "1771": "1000 Mbps o más",
                        "1773": "1000 Mbps o más",
                        "1794": "1000 Mbps o más",
                        "1795": "1000 Mbps o más",
                        "1800": "1000 Mbps o más",
                        "1803": "1000 Mbps o más",
                        "1823": "1000 Mbps o más",
                        "1825": "1000 Mbps o más",
                        "1832": "1000 Mbps o más",
                        "1834": "1000 Mbps o más",
                        "1840": "1000 Mbps o más",
                        "1843": "1000 Mbps o más",
                        "1846": "1000 Mbps o más",
                        "1850": "1000 Mbps o más",
                        "1878": "1000 Mbps o más",
                        "1882": "1000 Mbps o más",
                        "1884": "1000 Mbps o más",
                        "1889": "1000 Mbps o más",
                        "1900": "1000 Mbps o más",
                        "1904": "1000 Mbps o más",
                        "1911": "1000 Mbps o más",
                        "1921": "1000 Mbps o más",
                        "1923": "1000 Mbps o más",
                        "1935": "1000 Mbps o más",
                        "1939": "1000 Mbps o más",
                        "1945": "1000 Mbps o más",
                        "1950": "1000 Mbps o más",
                        "1953": "1000 Mbps o más",
                        "1967": "1000 Mbps o más",
                        "1969": "1000 Mbps o más",
                        "1976": "1000 Mbps o más",
                        "1977": "1000 Mbps o más",
                        "1981": "1000 Mbps o más",
                        "1998": "1000 Mbps o más",
                        "1999": "1000 Mbps o más",
                        "2000": "1000 Mbps o más",
                        "2001": "1000 Mbps o más",
                        "2003": "1000 Mbps o más",
                        "2005": "1000 Mbps o más",
                        "2027": "1000 Mbps o más",
                        "2030": "1000 Mbps o más",
                        "2040": "1000 Mbps o más",
                        "2044": "1000 Mbps o más",
                        "2048": "1000 Mbps o más",
                        "2049": "1000 Mbps o más",
                        "2050": "1000 Mbps o más",
                        "2051": "1000 Mbps o más",
                        "2058": "1000 Mbps o más",
                        "2060": "1000 Mbps o más",
                        "2067": "1000 Mbps o más",
                        "2070": "1000 Mbps o más",
                        "2100": "1000 Mbps o más",
                        "2126": "1000 Mbps o más",
                        "2130": "1000 Mbps o más",
                        "2132": "1000 Mbps o más",
                        "2140": "1000 Mbps o más",
                        "2150": "1000 Mbps o más",
                        "2155": "1000 Mbps o más",
                        "2184": "1000 Mbps o más",
                        "2194": "1000 Mbps o más",
                        "2198": "1000 Mbps o más",
                        "2200": "1000 Mbps o más",
                        "2214": "1000 Mbps o más",
                        "2217": "1000 Mbps o más",
                        "2220": "1000 Mbps o más",
                        "2224": "1000 Mbps o más",
                        "2235": "1000 Mbps o más",
                        "2240": "1000 Mbps o más",
                        "2247": "1000 Mbps o más",
                        "2250": "1000 Mbps o más",
                        "2260": "1000 Mbps o más",
                        "2261": "1000 Mbps o más",
                        "2270": "1000 Mbps o más",
                        "2273": "1000 Mbps o más",
                        "2280": "1000 Mbps o más",
                        "2282": "1000 Mbps o más",
                        "2289": "1000 Mbps o más",
                        "2290": "1000 Mbps o más",
                        "2295": "1000 Mbps o más",
                        "2298": "1000 Mbps o más",
                        "2300": "1000 Mbps o más",
                        "2311": "1000 Mbps o más",
                        "2316": "1000 Mbps o más",
                        "2320": "1000 Mbps o más",
                        "2346": "1000 Mbps o más",
                        "2350": "1000 Mbps o más",
                        "2355": "1000 Mbps o más",
                        "2356": "1000 Mbps o más",
                        "2370": "1000 Mbps o más",
                        "2385": "1000 Mbps o más",
                        "2394": "1000 Mbps o más",
                        "2400": "1000 Mbps o más",
                        "2415": "1000 Mbps o más",
                        "2422": "1000 Mbps o más",
                        "2423": "1000 Mbps o más",
                        "2424": "1000 Mbps o más",
                        "2430": "1000 Mbps o más",
                        "2432": "1000 Mbps o más",
                        "2439": "1000 Mbps o más",
                        "2466": "1000 Mbps o más",
                        "2470": "1000 Mbps o más",
                        "2480": "1000 Mbps o más",
                        "2489": "1000 Mbps o más",
                        "2500": "1000 Mbps o más",
                        "2504": "1000 Mbps o más",
                        "2511": "1000 Mbps o más",
                        "2515": "1000 Mbps o más",
                        "2520": "1000 Mbps o más",
                        "2548": "1000 Mbps o más",
                        "2550": "1000 Mbps o más",
                        "2553": "1000 Mbps o más",
                        "2560": "1000 Mbps o más",
                        "2564": "1000 Mbps o más",
                        "2593": "1000 Mbps o más",
                        "2596": "1000 Mbps o más",
                        "2600": "1000 Mbps o más",
                        "2603": "1000 Mbps o más",
                        "2605": "1000 Mbps o más",
                        "2650": "1000 Mbps o más",
                        "2662": "1000 Mbps o más",
                        "2664": "1000 Mbps o más",
                        "2700": "1000 Mbps o más",
                        "2701": "1000 Mbps o más",
                        "2706": "1000 Mbps o más",
                        "2717": "1000 Mbps o más",
                        "2730": "1000 Mbps o más",
                        "2743": "1000 Mbps o más",
                        "2767": "1000 Mbps o más",
                        "2778": "1000 Mbps o más",
                        "2780": "1000 Mbps o más",
                        "2800": "1000 Mbps o más",
                        "2807": "1000 Mbps o más",
                        "2812": "1000 Mbps o más",
                        "2816": "1000 Mbps o más",
                        "2837": "1000 Mbps o más",
                        "2842": "1000 Mbps o más",
                        "2850": "1000 Mbps o más",
                        "2867": "1000 Mbps o más",
                        "2900": "1000 Mbps o más",
                        "2929": "1000 Mbps o más",
                        "2950": "1000 Mbps o más",
                        "3000": "1000 Mbps o más",
                        "3003": "1000 Mbps o más",
                        "3005": "1000 Mbps o más",
                        "3008": "1000 Mbps o más",
                        "3012": "1000 Mbps o más",
                        "3020": "1000 Mbps o más",
                        "3025": "1000 Mbps o más",
                        "3030": "1000 Mbps o más",
                        "3034": "1000 Mbps o más",
                        "3037": "1000 Mbps o más",
                        "3045": "1000 Mbps o más",
                        "3048": "1000 Mbps o más",
                        "3072": "1000 Mbps o más",
                        "3086": "1000 Mbps o más",
                        "3095": "1000 Mbps o más",
                        "3096": "1000 Mbps o más",
                        "3100": "1000 Mbps o más",
                        "3105": "1000 Mbps o más",
                        "3120": "1000 Mbps o más",
                        "3130": "1000 Mbps o más",
                        "3134": "1000 Mbps o más",
                        "3140": "1000 Mbps o más",
                        "3150": "1000 Mbps o más",
                        "3180": "1000 Mbps o más",
                        "3200": "1000 Mbps o más",
                        "3210": "1000 Mbps o más",
                        "3220": "1000 Mbps o más",
                        "3237": "1000 Mbps o más",
                        "3240": "1000 Mbps o más",
                        "3250": "1000 Mbps o más",
                        "3260": "1000 Mbps o más",
                        "3290": "1000 Mbps o más",
                        "3300": "1000 Mbps o más",
                        "3333": "1000 Mbps o más",
                        "3337": "1000 Mbps o más",
                        "3342": "1000 Mbps o más",
                        "3360": "1000 Mbps o más",
                        "3372": "1000 Mbps o más",
                        "3400": "1000 Mbps o más",
                        "3448": "1000 Mbps o más",
                        "3450": "1000 Mbps o más",
                        "3461": "1000 Mbps o más",
                        "3462": "1000 Mbps o más",
                        "3486": "1000 Mbps o más",
                        "3497": "1000 Mbps o más",
                        "3500": "1000 Mbps o más",
                        "3510": "1000 Mbps o más",
                        "3515": "1000 Mbps o más",
                        "3530": "1000 Mbps o más",
                        "3533": "1000 Mbps o más",
                        "3547": "1000 Mbps o más",
                        "3549": "1000 Mbps o más",
                        "3584": "1000 Mbps o más",
                        "3600": "1000 Mbps o más",
                        "3603": "1000 Mbps o más",
                        "3616": "1000 Mbps o más",
                        "3625": "1000 Mbps o más",
                        "3626": "1000 Mbps o más",
                        "3627": "1000 Mbps o más",
                        "3630": "1000 Mbps o más",
                        "3634": "1000 Mbps o más",
                        "3641": "1000 Mbps o más",
                        "3660": "1000 Mbps o más",
                        "3675": "1000 Mbps o más",
                        "3688": "1000 Mbps o más",
                        "3697": "1000 Mbps o más",
                        "3700": "1000 Mbps o más",
                        "3741": "1000 Mbps o más",
                        "3768": "1000 Mbps o más",
                        "3796": "1000 Mbps o más",
                        "3800": "1000 Mbps o más",
                        "3806": "1000 Mbps o más",
                        "3850": "1000 Mbps o más",
                        "3900": "1000 Mbps o más",
                        "3923": "1000 Mbps o más",
                        "3948": "1000 Mbps o más",
                        "3975": "1000 Mbps o más",
                        "4000": "1000 Mbps o más",
                        "4002": "1000 Mbps o más",
                        "4020": "1000 Mbps o más",
                        "4048": "1000 Mbps o más",
                        "4050": "1000 Mbps o más",
                        "4060": "1000 Mbps o más",
                        "4075": "1000 Mbps o más",
                        "4076": "1000 Mbps o más",
                        "4085": "1000 Mbps o más",
                        "4096": "1000 Mbps o más",
                        "4097": "1000 Mbps o más",
                        "4098": "1000 Mbps o más",
                        "4100": "1000 Mbps o más",
                        "4108": "1000 Mbps o más",
                        "4135": "1000 Mbps o más",
                        "4136": "1000 Mbps o más",
                        "4140": "1000 Mbps o más",
                        "4165": "1000 Mbps o más",
                        "4193": "1000 Mbps o más",
                        "4200": "1000 Mbps o más",
                        "4215": "1000 Mbps o más",
                        "4250": "1000 Mbps o más",
                        "4260": "1000 Mbps o más",
                        "4275": "1000 Mbps o más",
                        "4300": "1000 Mbps o más",
                        "4320": "1000 Mbps o más",
                        "4330": "1000 Mbps o más",
                        "4350": "1000 Mbps o más",
                        "4352": "1000 Mbps o más",
                        "4359": "1000 Mbps o más",
                        "4365": "1000 Mbps o más",
                        "4370": "1000 Mbps o más",
                        "4410": "1000 Mbps o más",
                        "4415": "1000 Mbps o más",
                        "4446": "1000 Mbps o más",
                        "4500": "1000 Mbps o más",
                        "4511": "1000 Mbps o más",
                        "4530": "1000 Mbps o más",
                        "4548": "1000 Mbps o más",
                        "4550": "1000 Mbps o más",
                        "4585": "1000 Mbps o más",
                        "4600": "1000 Mbps o más",
                        "4625": "1000 Mbps o más",
                        "4694": "1000 Mbps o más",
                        "4716": "1000 Mbps o más",
                        "4718": "1000 Mbps o más",
                        "4743": "1000 Mbps o más",
                        "4760": "1000 Mbps o más",
                        "4765": "1000 Mbps o más",
                        "4800": "1000 Mbps o más",
                        "4808": "1000 Mbps o más",
                        "4815": "1000 Mbps o más",
                        "4876": "1000 Mbps o más",
                        "4883": "1000 Mbps o más",
                        "4886": "1000 Mbps o más",
                        "4900": "1000 Mbps o más",
                        "4905": "1000 Mbps o más",
                        "4914": "1000 Mbps o más",
                        "4950": "1000 Mbps o más",
                        "4960": "1000 Mbps o más",
                        "4970": "1000 Mbps o más",
                        "4975": "1000 Mbps o más",
                        "5000": "1000 Mbps o más",
                        "5001": "1000 Mbps o más",
                        "5004": "1000 Mbps o más",
                        "5050": "1000 Mbps o más",
                        "5062": "1000 Mbps o más",
                        "5120": "1000 Mbps o más",
                        "5121": "1000 Mbps o más",
                        "5150": "1000 Mbps o más",
                        "5190": "1000 Mbps o más",
                        "5195": "1000 Mbps o más",
                        "5200": "1000 Mbps o más",
                        "5240": "1000 Mbps o más",
                        "5312": "1000 Mbps o más",
                        "5315": "1000 Mbps o más",
                        "5329": "1000 Mbps o más",
                        "5342": "1000 Mbps o más",
                        "5356": "1000 Mbps o más",
                        "5380": "1000 Mbps o más",
                        "5400": "1000 Mbps o más",
                        "5430": "1000 Mbps o más",
                        "5450": "1000 Mbps o más",
                        "5460": "1000 Mbps o más",
                        "5486": "1000 Mbps o más",
                        "5500": "1000 Mbps o más",
                        "5529": "1000 Mbps o más",
                        "5560": "1000 Mbps o más",
                        "5573": "1000 Mbps o más",
                        "5585": "1000 Mbps o más",
                        "5605": "1000 Mbps o más",
                        "5610": "1000 Mbps o más",
                        "5618": "1000 Mbps o más",
                        "5653": "1000 Mbps o más",
                        "5700": "1000 Mbps o más",
                        "5775": "1000 Mbps o más",
                        "5777": "1000 Mbps o más",
                        "5800": "1000 Mbps o más",
                        "5828": "1000 Mbps o más",
                        "5894": "1000 Mbps o más",
                        "5908": "1000 Mbps o más",
                        "5909": "1000 Mbps o más",
                        "5951": "1000 Mbps o más",
                        "5966": "1000 Mbps o más",
                        "5976": "1000 Mbps o más",
                        "6000": "1000 Mbps o más",
                        "6001": "1000 Mbps o más",
                        "6003": "1000 Mbps o más",
                        "6004": "1000 Mbps o más",
                        "6029": "1000 Mbps o más",
                        "6030": "1000 Mbps o más",
                        "6040": "1000 Mbps o más",
                        "6060": "1000 Mbps o más",
                        "6080": "1000 Mbps o más",
                        "6090": "1000 Mbps o más",
                        "6095": "1000 Mbps o más",
                        "6100": "1000 Mbps o más",
                        "6116": "1000 Mbps o más",
                        "6144": "1000 Mbps o más",
                        "6150": "1000 Mbps o más",
                        "6154": "1000 Mbps o más",
                        "6200": "1000 Mbps o más",
                        "6240": "1000 Mbps o más",
                        "6251": "1000 Mbps o más",
                        "6255": "1000 Mbps o más",
                        "6280": "1000 Mbps o más",
                        "6281": "1000 Mbps o más",
                        "6282": "1000 Mbps o más",
                        "6285": "1000 Mbps o más",
                        "6300": "1000 Mbps o más",
                        "6320": "1000 Mbps o más",
                        "6340": "1000 Mbps o más",
                        "6365": "1000 Mbps o más",
                        "6383": "1000 Mbps o más",
                        "6400": "1000 Mbps o más",
                        "6450": "1000 Mbps o más",
                        "6460": "1000 Mbps o más",
                        "6461": "1000 Mbps o más",
                        "6500": "1000 Mbps o más",
                        "6576": "1000 Mbps o más",
                        "6600": "1000 Mbps o más",
                        "6606": "1000 Mbps o más",
                        "6630": "1000 Mbps o más",
                        "6650": "1000 Mbps o más",
                        "6685": "1000 Mbps o más",
                        "6692": "1000 Mbps o más",
                        "6700": "1000 Mbps o más",
                        "6725": "1000 Mbps o más",
                        "6839": "1000 Mbps o más",
                        "6840": "1000 Mbps o más",
                        "6900": "1000 Mbps o más",
                        "6963": "1000 Mbps o más",
                        "6969": "1000 Mbps o más",
                        "6976": "1000 Mbps o más",
                        "7000": "1000 Mbps o más",
                        "7020": "1000 Mbps o más",
                        "7025": "1000 Mbps o más",
                        "7050": "1000 Mbps o más",
                        "7077": "1000 Mbps o más",
                        "7100": "1000 Mbps o más",
                        "7140": "1000 Mbps o más",
                        "7147": "1000 Mbps o más",
                        "7150": "1000 Mbps o más",
                        "7168": "1000 Mbps o más",
                        "7180": "1000 Mbps o más",
                        "7190": "1000 Mbps o más",
                        "7200": "1000 Mbps o más",
                        "7210": "1000 Mbps o más",
                        "7260": "1000 Mbps o más",
                        "7300": "1000 Mbps o más",
                        "7400": "1000 Mbps o más",
                        "7450": "1000 Mbps o más",
                        "7463": "1000 Mbps o más",
                        "7475": "1000 Mbps o más",
                        "7490": "1000 Mbps o más",
                        "7500": "1000 Mbps o más",
                        "7535": "1000 Mbps o más",
                        "7562": "1000 Mbps o más",
                        "7600": "1000 Mbps o más",
                        "7610": "1000 Mbps o más",
                        "7680": "1000 Mbps o más",
                        "7700": "1000 Mbps o más",
                        "7780": "1000 Mbps o más",
                        "7824": "1000 Mbps o más",
                        "7836": "1000 Mbps o más",
                        "7840": "1000 Mbps o más",
                        "7860": "1000 Mbps o más",
                        "7876": "1000 Mbps o más",
                        "7884": "1000 Mbps o más",
                        "7900": "1000 Mbps o más",
                        "7999": "1000 Mbps o más",
                        "8000": "1000 Mbps o más",
                        "8004": "1000 Mbps o más",
                        "8030": "1000 Mbps o más",
                        "8050": "1000 Mbps o más",
                        "8075": "1000 Mbps o más",
                        "8084": "1000 Mbps o más",
                        "8100": "1000 Mbps o más",
                        "8110": "1000 Mbps o más",
                        "8180": "1000 Mbps o más",
                        "8192": "1000 Mbps o más",
                        "8200": "1000 Mbps o más",
                        "8300": "1000 Mbps o más",
                        "8343": "1000 Mbps o más",
                        "8346": "1000 Mbps o más",
                        "8400": "1000 Mbps o más",
                        "8404": "1000 Mbps o más",
                        "8500": "1000 Mbps o más",
                        "8565": "1000 Mbps o más",
                        "8601": "1000 Mbps o más",
                        "8664": "1000 Mbps o más",
                        "8678": "1000 Mbps o más",
                        "8700": "1000 Mbps o más",
                        "8760": "1000 Mbps o más",
                        "8800": "1000 Mbps o más",
                        "8810": "1000 Mbps o más",
                        "8840": "1000 Mbps o más",
                        "8900": "1000 Mbps o más",
                        "9000": "1000 Mbps o más",
                        "9030": "1000 Mbps o más",
                        "9032": "1000 Mbps o más",
                        "9060": "1000 Mbps o más",
                        "9080": "1000 Mbps o más",
                        "9095": "1000 Mbps o más",
                        "9100": "1000 Mbps o más",
                        "9200": "1000 Mbps o más",
                        "9216": "1000 Mbps o más",
                        "9250": "1000 Mbps o más",
                        "9260": "1000 Mbps o más",
                        "9306": "1000 Mbps o más",
                        "9400": "1000 Mbps o más",
                        "9500": "1000 Mbps o más",
                        "9598": "1000 Mbps o más",
                        "9600": "1000 Mbps o más",
                        "9630": "1000 Mbps o más",
                        "9665": "1000 Mbps o más",
                        "9700": "1000 Mbps o más",
                        "9728": "1000 Mbps o más",
                        "9740": "1000 Mbps o más",
                        "9900": "1000 Mbps o más",
                        "9920": "1000 Mbps o más",
                        "9932": "1000 Mbps o más",
                        "999": "500–999 Mbps",
                        "998": "500–999 Mbps",
                        "997": "500–999 Mbps",
                        "996": "500–999 Mbps",
                        "995": "500–999 Mbps",
                        "994": "500–999 Mbps",
                        "993": "500–999 Mbps",
                        "992": "500–999 Mbps",
                        "991": "500–999 Mbps",
                        "990": "500–999 Mbps",
                        "989": "500–999 Mbps",
                        "988": "500–999 Mbps",
                        "987": "500–999 Mbps",
                        "986": "500–999 Mbps",
                        "985": "500–999 Mbps",
                        "984": "500–999 Mbps",
                        "983": "500–999 Mbps",
                        "982": "500–999 Mbps",
                        "981": "500–999 Mbps",
                        "980": "500–999 Mbps",
                        "979": "500–999 Mbps",
                        "978": "500–999 Mbps",
                        "977": "500–999 Mbps",
                        "976": "500–999 Mbps",
                        "975": "500–999 Mbps",
                        "974": "500–999 Mbps",
                        "973": "500–999 Mbps",
                        "972": "500–999 Mbps",
                        "971": "500–999 Mbps",
                        "970": "500–999 Mbps",
                        "969": "500–999 Mbps",
                        "968": "500–999 Mbps",
                        "967": "500–999 Mbps",
                        "966": "500–999 Mbps",
                        "965": "500–999 Mbps",
                        "964": "500–999 Mbps",
                        "963": "500–999 Mbps",
                        "962": "500–999 Mbps",
                        "961": "500–999 Mbps",
                        "960": "500–999 Mbps",
                        "959": "500–999 Mbps",
                        "958": "500–999 Mbps",
                        "957": "500–999 Mbps",
                        "956": "500–999 Mbps",
                        "955": "500–999 Mbps",
                        "954": "500–999 Mbps",
                        "953": "500–999 Mbps",
                        "952": "500–999 Mbps",
                        "951": "500–999 Mbps",
                        "950": "500–999 Mbps",
                        "949": "500–999 Mbps",
                        "948": "500–999 Mbps",
                        "947": "500–999 Mbps",
                        "946": "500–999 Mbps",
                        "945": "500–999 Mbps",
                        "944": "500–999 Mbps",
                        "943": "500–999 Mbps",
                        "942": "500–999 Mbps",
                        "941": "500–999 Mbps",
                        "940": "500–999 Mbps",
                        "939": "500–999 Mbps",
                        "938": "500–999 Mbps",
                        "937": "500–999 Mbps",
                        "936": "500–999 Mbps",
                        "935": "500–999 Mbps",
                        "934": "500–999 Mbps",
                        "933": "500–999 Mbps",
                        "932": "500–999 Mbps",
                        "931": "500–999 Mbps",
                        "930": "500–999 Mbps",
                        "929": "500–999 Mbps",
                        "928": "500–999 Mbps",
                        "927": "500–999 Mbps",
                        "926": "500–999 Mbps",
                        "925": "500–999 Mbps",
                        "924": "500–999 Mbps",
                        "923": "500–999 Mbps",
                        "922": "500–999 Mbps",
                        "921": "500–999 Mbps",
                        "920": "500–999 Mbps",
                        "919": "500–999 Mbps",
                        "918": "500–999 Mbps",
                        "917": "500–999 Mbps",
                        "916": "500–999 Mbps",
                        "915": "500–999 Mbps",
                        "914": "500–999 Mbps",
                        "913": "500–999 Mbps",
                        "912": "500–999 Mbps",
                        "911": "500–999 Mbps",
                        "910": "500–999 Mbps",
                        "909": "500–999 Mbps",
                        "908": "500–999 Mbps",
                        "907": "500–999 Mbps",
                        "906": "500–999 Mbps",
                        "905": "500–999 Mbps",
                        "904": "500–999 Mbps",
                        "903": "500–999 Mbps",
                        "902": "500–999 Mbps",
                        "901": "500–999 Mbps",
                        "900": "500–999 Mbps",
                        "899": "500–999 Mbps",
                        "898": "500–999 Mbps",
                        "897": "500–999 Mbps",
                        "896": "500–999 Mbps",
                        "895": "500–999 Mbps",
                        "894": "500–999 Mbps",
                        "893": "500–999 Mbps",
                        "892": "500–999 Mbps",
                        "891": "500–999 Mbps",
                        "890": "500–999 Mbps",
                        "889": "500–999 Mbps",
                        "888": "500–999 Mbps",
                        "887": "500–999 Mbps",
                        "886": "500–999 Mbps",
                        "885": "500–999 Mbps",
                        "884": "500–999 Mbps",
                        "883": "500–999 Mbps",
                        "882": "500–999 Mbps",
                        "881": "500–999 Mbps",
                        "880": "500–999 Mbps",
                        "879": "500–999 Mbps",
                        "878": "500–999 Mbps",
                        "877": "500–999 Mbps",
                        "876": "500–999 Mbps",
                        "875": "500–999 Mbps",
                        "874": "500–999 Mbps",
                        "873": "500–999 Mbps",
                        "872": "500–999 Mbps",
                        "871": "500–999 Mbps",
                        "870": "500–999 Mbps",
                        "869": "500–999 Mbps",
                        "868": "500–999 Mbps",
                        "867": "500–999 Mbps",
                        "866": "500–999 Mbps",
                        "865": "500–999 Mbps",
                        "864": "500–999 Mbps",
                        "863": "500–999 Mbps",
                        "862": "500–999 Mbps",
                        "861": "500–999 Mbps",
                        "860": "500–999 Mbps",
                        "859": "500–999 Mbps",
                        "858": "500–999 Mbps",
                        "857": "500–999 Mbps",
                        "856": "500–999 Mbps",
                        "855": "500–999 Mbps",
                        "854": "500–999 Mbps",
                        "853": "500–999 Mbps",
                        "852": "500–999 Mbps",
                        "851": "500–999 Mbps",
                        "850": "500–999 Mbps",
                        "849": "500–999 Mbps",
                        "848": "500–999 Mbps",
                        "847": "500–999 Mbps",
                        "846": "500–999 Mbps",
                        "845": "500–999 Mbps",
                        "844": "500–999 Mbps",
                        "843": "500–999 Mbps",
                        "842": "500–999 Mbps",
                        "841": "500–999 Mbps",
                        "840": "500–999 Mbps",
                        "839": "500–999 Mbps",
                        "838": "500–999 Mbps",
                        "837": "500–999 Mbps",
                        "836": "500–999 Mbps",
                        "835": "500–999 Mbps",
                        "834": "500–999 Mbps",
                        "833": "500–999 Mbps",
                        "832": "500–999 Mbps",
                        "831": "500–999 Mbps",
                        "830": "500–999 Mbps",
                        "829": "500–999 Mbps",
                        "828": "500–999 Mbps",
                        "827": "500–999 Mbps",
                        "826": "500–999 Mbps",
                        "825": "500–999 Mbps",
                        "824": "500–999 Mbps",
                        "823": "500–999 Mbps",
                        "822": "500–999 Mbps",
                        "821": "500–999 Mbps",
                        "820": "500–999 Mbps",
                        "819": "500–999 Mbps",
                        "818": "500–999 Mbps",
                        "817": "500–999 Mbps",
                        "816": "500–999 Mbps",
                        "815": "500–999 Mbps",
                        "814": "500–999 Mbps",
                        "813": "500–999 Mbps",
                        "812": "500–999 Mbps",
                        "811": "500–999 Mbps",
                        "810": "500–999 Mbps",
                        "809": "500–999 Mbps",
                        "808": "500–999 Mbps",
                        "807": "500–999 Mbps",
                        "806": "500–999 Mbps",
                        "805": "500–999 Mbps",
                        "804": "500–999 Mbps",
                        "803": "500–999 Mbps",
                        "802": "500–999 Mbps",
                        "801": "500–999 Mbps",
                        "800": "500–999 Mbps",
                        "799": "500–999 Mbps",
                        "798": "500–999 Mbps",
                        "797": "500–999 Mbps",
                        "796": "500–999 Mbps",
                        "795": "500–999 Mbps",
                        "794": "500–999 Mbps",
                        "793": "500–999 Mbps",
                        "792": "500–999 Mbps",
                        "791": "500–999 Mbps",
                        "790": "500–999 Mbps",
                        "789": "500–999 Mbps",
                        "788": "500–999 Mbps",
                        "787": "500–999 Mbps",
                        "786": "500–999 Mbps",
                        "785": "500–999 Mbps",
                        "784": "500–999 Mbps",
                        "783": "500–999 Mbps",
                        "782": "500–999 Mbps",
                        "781": "500–999 Mbps",
                        "780": "500–999 Mbps",
                        "779": "500–999 Mbps",
                        "778": "500–999 Mbps",
                        "777": "500–999 Mbps",
                        "776": "500–999 Mbps",
                        "775": "500–999 Mbps",
                        "774": "500–999 Mbps",
                        "773": "500–999 Mbps",
                        "772": "500–999 Mbps",
                        "771": "500–999 Mbps",
                        "770": "500–999 Mbps",
                        "769": "500–999 Mbps",
                        "768": "500–999 Mbps",
                        "767": "500–999 Mbps",
                        "766": "500–999 Mbps",
                        "765": "500–999 Mbps",
                        "764": "500–999 Mbps",
                        "763": "500–999 Mbps",
                        "762": "500–999 Mbps",
                        "761": "500–999 Mbps",
                        "760": "500–999 Mbps",
                        "759": "500–999 Mbps",
                        "758": "500–999 Mbps",
                        "757": "500–999 Mbps",
                        "756": "500–999 Mbps",
                        "755": "500–999 Mbps",
                        "754": "500–999 Mbps",
                        "753": "500–999 Mbps",
                        "752": "500–999 Mbps",
                        "751": "500–999 Mbps",
                        "750": "500–999 Mbps",
                        "749": "500–999 Mbps",
                        "748": "500–999 Mbps",
                        "747": "500–999 Mbps",
                        "746": "500–999 Mbps",
                        "745": "500–999 Mbps",
                        "744": "500–999 Mbps",
                        "743": "500–999 Mbps",
                        "742": "500–999 Mbps",
                        "741": "500–999 Mbps",
                        "740": "500–999 Mbps",
                        "739": "500–999 Mbps",
                        "738": "500–999 Mbps",
                        "737": "500–999 Mbps",
                        "736": "500–999 Mbps",
                        "735": "500–999 Mbps",
                        "734": "500–999 Mbps",
                        "733": "500–999 Mbps",
                        "732": "500–999 Mbps",
                        "731": "500–999 Mbps",
                        "730": "500–999 Mbps",
                        "729": "500–999 Mbps",
                        "728": "500–999 Mbps",
                        "727": "500–999 Mbps",
                        "726": "500–999 Mbps",
                        "725": "500–999 Mbps",
                        "724": "500–999 Mbps",
                        "723": "500–999 Mbps",
                        "722": "500–999 Mbps",
                        "721": "500–999 Mbps",
                        "720": "500–999 Mbps",
                        "719": "500–999 Mbps",
                        "718": "500–999 Mbps",
                        "717": "500–999 Mbps",
                        "716": "500–999 Mbps",
                        "715": "500–999 Mbps",
                        "714": "500–999 Mbps",
                        "713": "500–999 Mbps",
                        "712": "500–999 Mbps",
                        "711": "500–999 Mbps",
                        "710": "500–999 Mbps",
                        "709": "500–999 Mbps",
                        "708": "500–999 Mbps",
                        "707": "500–999 Mbps",
                        "706": "500–999 Mbps",
                        "705": "500–999 Mbps",
                        "704": "500–999 Mbps",
                        "703": "500–999 Mbps",
                        "702": "500–999 Mbps",
                        "701": "500–999 Mbps",
                        "700": "500–999 Mbps",
                        "699": "500–999 Mbps",
                        "698": "500–999 Mbps",
                        "697": "500–999 Mbps",
                        "696": "500–999 Mbps",
                        "695": "500–999 Mbps",
                        "694": "500–999 Mbps",
                        "693": "500–999 Mbps",
                        "692": "500–999 Mbps",
                        "691": "500–999 Mbps",
                        "690": "500–999 Mbps",
                        "689": "500–999 Mbps",
                        "688": "500–999 Mbps",
                        "687": "500–999 Mbps",
                        "686": "500–999 Mbps",
                        "685": "500–999 Mbps",
                        "684": "500–999 Mbps",
                        "683": "500–999 Mbps",
                        "682": "500–999 Mbps",
                        "681": "500–999 Mbps",
                        "680": "500–999 Mbps",
                        "679": "500–999 Mbps",
                        "678": "500–999 Mbps",
                        "677": "500–999 Mbps",
                        "676": "500–999 Mbps",
                        "675": "500–999 Mbps",
                        "674": "500–999 Mbps",
                        "673": "500–999 Mbps",
                        "672": "500–999 Mbps",
                        "671": "500–999 Mbps",
                        "670": "500–999 Mbps",
                        "669": "500–999 Mbps",
                        "668": "500–999 Mbps",
                        "667": "500–999 Mbps",
                        "666": "500–999 Mbps",
                        "665": "500–999 Mbps",
                        "664": "500–999 Mbps",
                        "663": "500–999 Mbps",
                        "662": "500–999 Mbps",
                        "661": "500–999 Mbps",
                        "660": "500–999 Mbps",
                        "659": "500–999 Mbps",
                        "658": "500–999 Mbps",
                        "657": "500–999 Mbps",
                        "656": "500–999 Mbps",
                        "655": "500–999 Mbps",
                        "654": "500–999 Mbps",
                        "653": "500–999 Mbps",
                        "652": "500–999 Mbps",
                        "651": "500–999 Mbps",
                        "650": "500–999 Mbps",
                        "649": "500–999 Mbps",
                        "648": "500–999 Mbps",
                        "647": "500–999 Mbps",
                        "646": "500–999 Mbps",
                        "645": "500–999 Mbps",
                        "644": "500–999 Mbps",
                        "643": "500–999 Mbps",
                        "642": "500–999 Mbps",
                        "641": "500–999 Mbps",
                        "640": "500–999 Mbps",
                        "639": "500–999 Mbps",
                        "638": "500–999 Mbps",
                        "637": "500–999 Mbps",
                        "636": "500–999 Mbps",
                        "635": "500–999 Mbps",
                        "634": "500–999 Mbps",
                        "633": "500–999 Mbps",
                        "632": "500–999 Mbps",
                        "631": "500–999 Mbps",
                        "630": "500–999 Mbps",
                        "629": "500–999 Mbps",
                        "628": "500–999 Mbps",
                        "627": "500–999 Mbps",
                        "626": "500–999 Mbps",
                        "625": "500–999 Mbps",
                        "624": "500–999 Mbps",
                        "623": "500–999 Mbps",
                        "622": "500–999 Mbps",
                        "621": "500–999 Mbps",
                        "620": "500–999 Mbps",
                        "619": "500–999 Mbps",
                        "618": "500–999 Mbps",
                        "617": "500–999 Mbps",
                        "616": "500–999 Mbps",
                        "615": "500–999 Mbps",
                        "614": "500–999 Mbps",
                        "613": "500–999 Mbps",
                        "612": "500–999 Mbps",
                        "611": "500–999 Mbps",
                        "610": "500–999 Mbps",
                        "609": "500–999 Mbps",
                        "608": "500–999 Mbps",
                        "607": "500–999 Mbps",
                        "606": "500–999 Mbps",
                        "605": "500–999 Mbps",
                        "604": "500–999 Mbps",
                        "603": "500–999 Mbps",
                        "602": "500–999 Mbps",
                        "601": "500–999 Mbps",
                        "600": "500–999 Mbps",
                        "599": "500–999 Mbps",
                        "598": "500–999 Mbps",
                        "597": "500–999 Mbps",
                        "596": "500–999 Mbps",
                        "595": "500–999 Mbps",
                        "594": "500–999 Mbps",
                        "593": "500–999 Mbps",
                        "592": "500–999 Mbps",
                        "591": "500–999 Mbps",
                        "590": "500–999 Mbps",
                        "589": "500–999 Mbps",
                        "588": "500–999 Mbps",
                        "587": "500–999 Mbps",
                        "586": "500–999 Mbps",
                        "585": "500–999 Mbps",
                        "584": "500–999 Mbps",
                        "583": "500–999 Mbps",
                        "582": "500–999 Mbps",
                        "581": "500–999 Mbps",
                        "580": "500–999 Mbps",
                        "579": "500–999 Mbps",
                        "578": "500–999 Mbps",
                        "577": "500–999 Mbps",
                        "576": "500–999 Mbps",
                        "575": "500–999 Mbps",
                        "574": "500–999 Mbps",
                        "573": "500–999 Mbps",
                        "572": "500–999 Mbps",
                        "571": "500–999 Mbps",
                        "570": "500–999 Mbps",
                        "569": "500–999 Mbps",
                        "568": "500–999 Mbps",
                        "567": "500–999 Mbps",
                        "566": "500–999 Mbps",
                        "565": "500–999 Mbps",
                        "564": "500–999 Mbps",
                        "563": "500–999 Mbps",
                        "562": "500–999 Mbps",
                        "561": "500–999 Mbps",
                        "560": "500–999 Mbps",
                        "559": "500–999 Mbps",
                        "558": "500–999 Mbps",
                        "557": "500–999 Mbps",
                        "556": "500–999 Mbps",
                        "555": "500–999 Mbps",
                        "554": "500–999 Mbps",
                        "553": "500–999 Mbps",
                        "552": "500–999 Mbps",
                        "551": "500–999 Mbps",
                        "550": "500–999 Mbps",
                        "549": "500–999 Mbps",
                        "548": "500–999 Mbps",
                        "547": "500–999 Mbps",
                        "546": "500–999 Mbps",
                        "545": "500–999 Mbps",
                        "544": "500–999 Mbps",
                        "543": "500–999 Mbps",
                        "542": "500–999 Mbps",
                        "541": "500–999 Mbps",
                        "540": "500–999 Mbps",
                        "539": "500–999 Mbps",
                        "538": "500–999 Mbps",
                        "537": "500–999 Mbps",
                        "536": "500–999 Mbps",
                        "535": "500–999 Mbps",
                        "534": "500–999 Mbps",
                        "533": "500–999 Mbps",
                        "532": "500–999 Mbps",
                        "531": "500–999 Mbps",
                        "530": "500–999 Mbps",
                        "529": "500–999 Mbps",
                        "528": "500–999 Mbps",
                        "527": "500–999 Mbps",
                        "526": "500–999 Mbps",
                        "525": "500–999 Mbps",
                        "524": "500–999 Mbps",
                        "523": "500–999 Mbps",
                        "522": "500–999 Mbps",
                        "521": "500–999 Mbps",
                        "520": "500–999 Mbps",
                        "519": "500–999 Mbps",
                        "518": "500–999 Mbps",
                        "517": "500–999 Mbps",
                        "516": "500–999 Mbps",
                        "515": "500–999 Mbps",
                        "514": "500–999 Mbps",
                        "513": "500–999 Mbps",
                        "512": "500–999 Mbps",
                        "511": "500–999 Mbps",
                        "510": "500–999 Mbps",
                        "509": "500–999 Mbps",
                        "508": "500–999 Mbps",
                        "507": "500–999 Mbps",
                        "506": "500–999 Mbps",
                        "505": "500–999 Mbps",
                        "504": "500–999 Mbps",
                        "503": "500–999 Mbps",
                        "502": "500–999 Mbps",
                        "501": "500–999 Mbps",
                        "500": "500–999 Mbps",
                        "499": "300–499 Mbps",
                        "498": "300–499 Mbps",
                        "497": "300–499 Mbps",
                        "496": "300–499 Mbps",
                        "495": "300–499 Mbps",
                        "494": "300–499 Mbps",
                        "493": "300–499 Mbps",
                        "492": "300–499 Mbps",
                        "491": "300–499 Mbps",
                        "490": "300–499 Mbps",
                        "489": "300–499 Mbps",
                        "488": "300–499 Mbps",
                        "487": "300–499 Mbps",
                        "486": "300–499 Mbps",
                        "485": "300–499 Mbps",
                        "484": "300–499 Mbps",
                        "483": "300–499 Mbps",
                        "482": "300–499 Mbps",
                        "481": "300–499 Mbps",
                        "480": "300–499 Mbps",
                        "479": "300–499 Mbps",
                        "478": "300–499 Mbps",
                        "477": "300–499 Mbps",
                        "476": "300–499 Mbps",
                        "475": "300–499 Mbps",
                        "474": "300–499 Mbps",
                        "473": "300–499 Mbps",
                        "472": "300–499 Mbps",
                        "471": "300–499 Mbps",
                        "470": "300–499 Mbps",
                        "469": "300–499 Mbps",
                        "468": "300–499 Mbps",
                        "467": "300–499 Mbps",
                        "466": "300–499 Mbps",
                        "465": "300–499 Mbps",
                        "464": "300–499 Mbps",
                        "463": "300–499 Mbps",
                        "462": "300–499 Mbps",
                        "461": "300–499 Mbps",
                        "460": "300–499 Mbps",
                        "459": "300–499 Mbps",
                        "458": "300–499 Mbps",
                        "457": "300–499 Mbps",
                        "456": "300–499 Mbps",
                        "455": "300–499 Mbps",
                        "454": "300–499 Mbps",
                        "453": "300–499 Mbps",
                        "452": "300–499 Mbps",
                        "451": "300–499 Mbps",
                        "450": "300–499 Mbps",
                        "449": "300–499 Mbps",
                        "448": "300–499 Mbps",
                        "447": "300–499 Mbps",
                        "446": "300–499 Mbps",
                        "445": "300–499 Mbps",
                        "444": "300–499 Mbps",
                        "443": "300–499 Mbps",
                        "442": "300–499 Mbps",
                        "441": "300–499 Mbps",
                        "440": "300–499 Mbps",
                        "439": "300–499 Mbps",
                        "438": "300–499 Mbps",
                        "437": "300–499 Mbps",
                        "436": "300–499 Mbps",
                        "435": "300–499 Mbps",
                        "434": "300–499 Mbps",
                        "433": "300–499 Mbps",
                        "432": "300–499 Mbps",
                        "431": "300–499 Mbps",
                        "430": "300–499 Mbps",
                        "429": "300–499 Mbps",
                        "428": "300–499 Mbps",
                        "427": "300–499 Mbps",
                        "426": "300–499 Mbps",
                        "425": "300–499 Mbps",
                        "424": "300–499 Mbps",
                        "423": "300–499 Mbps",
                        "422": "300–499 Mbps",
                        "421": "300–499 Mbps",
                        "420": "300–499 Mbps",
                        "419": "300–499 Mbps",
                        "418": "300–499 Mbps",
                        "417": "300–499 Mbps",
                        "416": "300–499 Mbps",
                        "415": "300–499 Mbps",
                        "414": "300–499 Mbps",
                        "413": "300–499 Mbps",
                        "412": "300–499 Mbps",
                        "411": "300–499 Mbps",
                        "410": "300–499 Mbps",
                        "409": "300–499 Mbps",
                        "408": "300–499 Mbps",
                        "407": "300–499 Mbps",
                        "406": "300–499 Mbps",
                        "405": "300–499 Mbps",
                        "404": "300–499 Mbps",
                        "403": "300–499 Mbps",
                        "402": "300–499 Mbps",
                        "401": "300–499 Mbps",
                        "400": "300–499 Mbps",
                        "399": "300–499 Mbps",
                        "398": "300–499 Mbps",
                        "397": "300–499 Mbps",
                        "396": "300–499 Mbps",
                        "395": "300–499 Mbps",
                        "394": "300–499 Mbps",
                        "393": "300–499 Mbps",
                        "392": "300–499 Mbps",
                        "391": "300–499 Mbps",
                        "390": "300–499 Mbps",
                        "389": "300–499 Mbps",
                        "388": "300–499 Mbps",
                        "387": "300–499 Mbps",
                        "386": "300–499 Mbps",
                        "385": "300–499 Mbps",
                        "384": "300–499 Mbps",
                        "383": "300–499 Mbps",
                        "382": "300–499 Mbps",
                        "381": "300–499 Mbps",
                        "380": "300–499 Mbps",
                        "379": "300–499 Mbps",
                        "378": "300–499 Mbps",
                        "377": "300–499 Mbps",
                        "376": "300–499 Mbps",
                        "375": "300–499 Mbps",
                        "374": "300–499 Mbps",
                        "373": "300–499 Mbps",
                        "372": "300–499 Mbps",
                        "371": "300–499 Mbps",
                        "370": "300–499 Mbps",
                        "369": "300–499 Mbps",
                        "368": "300–499 Mbps",
                        "367": "300–499 Mbps",
                        "366": "300–499 Mbps",
                        "365": "300–499 Mbps",
                        "364": "300–499 Mbps",
                        "363": "300–499 Mbps",
                        "362": "300–499 Mbps",
                        "361": "300–499 Mbps",
                        "360": "300–499 Mbps",
                        "359": "300–499 Mbps",
                        "358": "300–499 Mbps",
                        "357": "300–499 Mbps",
                        "356": "300–499 Mbps",
                        "355": "300–499 Mbps",
                        "354": "300–499 Mbps",
                        "353": "300–499 Mbps",
                        "352": "300–499 Mbps",
                        "351": "300–499 Mbps",
                        "350": "300–499 Mbps",
                        "349": "300–499 Mbps",
                        "348": "300–499 Mbps",
                        "347": "300–499 Mbps",
                        "346": "300–499 Mbps",
                        "345": "300–499 Mbps",
                        "344": "300–499 Mbps",
                        "343": "300–499 Mbps",
                        "342": "300–499 Mbps",
                        "341": "300–499 Mbps",
                        "340": "300–499 Mbps",
                        "339": "300–499 Mbps",
                        "338": "300–499 Mbps",
                        "337": "300–499 Mbps",
                        "336": "300–499 Mbps",
                        "335": "300–499 Mbps",
                        "334": "300–499 Mbps",
                        "333": "300–499 Mbps",
                        "332": "300–499 Mbps",
                        "331": "300–499 Mbps",
                        "330": "300–499 Mbps",
                        "329": "300–499 Mbps",
                        "328": "300–499 Mbps",
                        "327": "300–499 Mbps",
                        "326": "300–499 Mbps",
                        "325": "300–499 Mbps",
                        "324": "300–499 Mbps",
                        "323": "300–499 Mbps",
                        "322": "300–499 Mbps",
                        "321": "300–499 Mbps",
                        "320": "300–499 Mbps",
                        "319": "300–499 Mbps",
                        "318": "300–499 Mbps",
                        "317": "300–499 Mbps",
                        "316": "300–499 Mbps",
                        "315": "300–499 Mbps",
                        "314": "300–499 Mbps",
                        "313": "300–499 Mbps",
                        "312": "300–499 Mbps",
                        "311": "300–499 Mbps",
                        "310": "300–499 Mbps",
                        "309": "300–499 Mbps",
                        "308": "300–499 Mbps",
                        "307": "300–499 Mbps",
                        "306": "300–499 Mbps",
                        "305": "300–499 Mbps",
                        "304": "300–499 Mbps",
                        "303": "300–499 Mbps",
                        "302": "300–499 Mbps",
                        "301": "300–499 Mbps",
                        "300": "300–499 Mbps",
                        "299": "100–299 Mbps",
                        "298": "100–299 Mbps",
                        "297": "100–299 Mbps",
                        "296": "100–299 Mbps",
                        "295": "100–299 Mbps",
                        "294": "100–299 Mbps",
                        "293": "100–299 Mbps",
                        "292": "100–299 Mbps",
                        "291": "100–299 Mbps",
                        "290": "100–299 Mbps",
                        "289": "100–299 Mbps",
                        "288": "100–299 Mbps",
                        "287": "100–299 Mbps",
                        "286": "100–299 Mbps",
                        "285": "100–299 Mbps",
                        "284": "100–299 Mbps",
                        "283": "100–299 Mbps",
                        "282": "100–299 Mbps",
                        "281": "100–299 Mbps",
                        "280": "100–299 Mbps",
                        "279": "100–299 Mbps",
                        "278": "100–299 Mbps",
                        "277": "100–299 Mbps",
                        "276": "100–299 Mbps",
                        "275": "100–299 Mbps",
                        "274": "100–299 Mbps",
                        "273": "100–299 Mbps",
                        "272": "100–299 Mbps",
                        "271": "100–299 Mbps",
                        "270": "100–299 Mbps",
                        "269": "100–299 Mbps",
                        "268": "100–299 Mbps",
                        "267": "100–299 Mbps",
                        "266": "100–299 Mbps",
                        "265": "100–299 Mbps",
                        "264": "100–299 Mbps",
                        "263": "100–299 Mbps",
                        "262": "100–299 Mbps",
                        "261": "100–299 Mbps",
                        "260": "100–299 Mbps",
                        "259": "100–299 Mbps",
                        "258": "100–299 Mbps",
                        "257": "100–299 Mbps",
                        "256": "100–299 Mbps",
                        "255": "100–299 Mbps",
                        "254": "100–299 Mbps",
                        "253": "100–299 Mbps",
                        "252": "100–299 Mbps",
                        "251": "100–299 Mbps",
                        "250": "100–299 Mbps",
                        "249": "100–299 Mbps",
                        "248": "100–299 Mbps",
                        "247": "100–299 Mbps",
                        "246": "100–299 Mbps",
                        "245": "100–299 Mbps",
                        "244": "100–299 Mbps",
                        "243": "100–299 Mbps",
                        "242": "100–299 Mbps",
                        "241": "100–299 Mbps",
                        "240": "100–299 Mbps",
                        "239": "100–299 Mbps",
                        "238": "100–299 Mbps",
                        "237": "100–299 Mbps",
                        "236": "100–299 Mbps",
                        "235": "100–299 Mbps",
                        "234": "100–299 Mbps",
                        "233": "100–299 Mbps",
                        "232": "100–299 Mbps",
                        "231": "100–299 Mbps",
                        "230": "100–299 Mbps",
                        "229": "100–299 Mbps",
                        "228": "100–299 Mbps",
                        "227": "100–299 Mbps",
                        "226": "100–299 Mbps",
                        "225": "100–299 Mbps",
                        "224": "100–299 Mbps",
                        "223": "100–299 Mbps",
                        "222": "100–299 Mbps",
                        "221": "100–299 Mbps",
                        "220": "100–299 Mbps",
                        "219": "100–299 Mbps",
                        "218": "100–299 Mbps",
                        "217": "100–299 Mbps",
                        "216": "100–299 Mbps",
                        "215": "100–299 Mbps",
                        "214": "100–299 Mbps",
                        "213": "100–299 Mbps",
                        "212": "100–299 Mbps",
                        "211": "100–299 Mbps",
                        "210": "100–299 Mbps",
                        "209": "100–299 Mbps",
                        "208": "100–299 Mbps",
                        "207": "100–299 Mbps",
                        "206": "100–299 Mbps",
                        "205": "100–299 Mbps",
                        "204": "100–299 Mbps",
                        "203": "100–299 Mbps",
                        "202": "100–299 Mbps",
                        "201": "100–299 Mbps",
                        "200": "100–299 Mbps",
                        "199": "100–299 Mbps",
                        "198": "100–299 Mbps",
                        "197": "100–299 Mbps",
                        "196": "100–299 Mbps",
                        "195": "100–299 Mbps",
                        "194": "100–299 Mbps",
                        "193": "100–299 Mbps",
                        "192": "100–299 Mbps",
                        "191": "100–299 Mbps",
                        "190": "100–299 Mbps",
                        "189": "100–299 Mbps",
                        "188": "100–299 Mbps",
                        "187": "100–299 Mbps",
                        "186": "100–299 Mbps",
                        "185": "100–299 Mbps",
                        "184": "100–299 Mbps",
                        "183": "100–299 Mbps",
                        "182": "100–299 Mbps",
                        "181": "100–299 Mbps",
                        "180": "100–299 Mbps",
                        "179": "100–299 Mbps",
                        "178": "100–299 Mbps",
                        "177": "100–299 Mbps",
                        "176": "100–299 Mbps",
                        "175": "100–299 Mbps",
                        "174": "100–299 Mbps",
                        "173": "100–299 Mbps",
                        "172": "100–299 Mbps",
                        "171": "100–299 Mbps",
                        "170": "100–299 Mbps",
                        "169": "100–299 Mbps",
                        "168": "100–299 Mbps",
                        "167": "100–299 Mbps",
                        "166": "100–299 Mbps",
                        "165": "100–299 Mbps",
                        "164": "100–299 Mbps",
                        "163": "100–299 Mbps",
                        "162": "100–299 Mbps",
                        "161": "100–299 Mbps",
                        "160": "100–299 Mbps",
                        "159": "100–299 Mbps",
                        "158": "100–299 Mbps",
                        "157": "100–299 Mbps",
                        "156": "100–299 Mbps",
                        "155": "100–299 Mbps",
                        "154": "100–299 Mbps",
                        "153": "100–299 Mbps",
                        "152": "100–299 Mbps",
                        "151": "100–299 Mbps",
                        "150": "100–299 Mbps",
                        "149": "100–299 Mbps",
                        "148": "100–299 Mbps",
                        "147": "100–299 Mbps",
                        "146": "100–299 Mbps",
                        "145": "100–299 Mbps",
                        "144": "100–299 Mbps",
                        "143": "100–299 Mbps",
                        "142": "100–299 Mbps",
                        "141": "100–299 Mbps",
                        "140": "100–299 Mbps",
                        "139": "100–299 Mbps",
                        "138": "100–299 Mbps",
                        "137": "100–299 Mbps",
                        "136": "100–299 Mbps",
                        "135": "100–299 Mbps",
                        "134": "100–299 Mbps",
                        "133": "100–299 Mbps",
                        "132": "100–299 Mbps",
                        "131": "100–299 Mbps",
                        "130": "100–299 Mbps",
                        "129": "100–299 Mbps",
                        "128": "100–299 Mbps",
                        "127": "100–299 Mbps",
                        "126": "100–299 Mbps",
                        "125": "100–299 Mbps",
                        "124": "100–299 Mbps",
                        "123": "100–299 Mbps",
                        "122": "100–299 Mbps",
                        "121": "100–299 Mbps",
                        "120": "100–299 Mbps",
                        "119": "100–299 Mbps",
                        "118": "100–299 Mbps",
                        "117": "100–299 Mbps",
                        "116": "100–299 Mbps",
                        "115": "100–299 Mbps",
                        "114": "100–299 Mbps",
                        "113": "100–299 Mbps",
                        "112": "100–299 Mbps",
                        "111": "100–299 Mbps",
                        "110": "100–299 Mbps",
                        "109": "100–299 Mbps",
                        "108": "100–299 Mbps",
                        "107": "100–299 Mbps",
                        "106": "100–299 Mbps",
                        "105": "100–299 Mbps",
                        "104": "100–299 Mbps",
                        "103": "100–299 Mbps",
                        "102": "100–299 Mbps",
                        "101": "100–299 Mbps",
                        "100": "100–299 Mbps",
                        "99": "50–99 Mbps",
                        "98": "50–99 Mbps",
                        "97": "50–99 Mbps",
                        "96": "50–99 Mbps",
                        "95": "50–99 Mbps",
                        "94": "50–99 Mbps",
                        "93": "50–99 Mbps",
                        "92": "50–99 Mbps",
                        "91": "50–99 Mbps",
                        "90": "50–99 Mbps",
                        "89": "50–99 Mbps",
                        "88": "50–99 Mbps",
                        "87": "50–99 Mbps",
                        "86": "50–99 Mbps",
                        "85": "50–99 Mbps",
                        "84": "50–99 Mbps",
                        "83": "50–99 Mbps",
                        "82": "50–99 Mbps",
                        "81": "50–99 Mbps",
                        "80": "50–99 Mbps",
                        "79": "50–99 Mbps",
                        "78": "50–99 Mbps",
                        "77": "50–99 Mbps",
                        "76": "50–99 Mbps",
                        "75": "50–99 Mbps",
                        "74": "50–99 Mbps",
                        "73": "50–99 Mbps",
                        "72": "50–99 Mbps",
                        "71": "50–99 Mbps",
                        "70": "50–99 Mbps",
                        "69": "50–99 Mbps",
                        "68": "50–99 Mbps",
                        "67": "50–99 Mbps",
                        "66": "50–99 Mbps",
                        "65": "50–99 Mbps",
                        "64": "50–99 Mbps",
                        "63": "50–99 Mbps",
                        "62": "50–99 Mbps",
                        "61": "50–99 Mbps",
                        "60": "50–99 Mbps",
                        "59": "50–99 Mbps",
                        "58": "50–99 Mbps",
                        "57": "50–99 Mbps",
                        "56": "50–99 Mbps",
                        "55": "50–99 Mbps",
                        "54": "50–99 Mbps",
                        "53": "50–99 Mbps",
                        "52": "50–99 Mbps",
                        "51": "50–99 Mbps",
                        "50": "50–99 Mbps",
                        "49": "25–49 Mbps",
                        "48": "25–49 Mbps",
                        "47": "25–49 Mbps",
                        "46": "25–49 Mbps",
                        "45": "25–49 Mbps",
                        "44": "25–49 Mbps",
                        "43": "25–49 Mbps",
                        "42": "25–49 Mbps",
                        "41": "25–49 Mbps",
                        "40": "25–49 Mbps",
                        "39": "25–49 Mbps",
                        "38": "25–49 Mbps",
                        "37": "25–49 Mbps",
                        "36": "25–49 Mbps",
                        "35": "25–49 Mbps",
                        "34": "25–49 Mbps",
                        "33": "25–49 Mbps",
                        "32": "25–49 Mbps",
                        "31": "25–49 Mbps",
                        "30": "25–49 Mbps",
                        "29": "25–49 Mbps",
                        "28": "25–49 Mbps",
                        "27": "25–49 Mbps",
                        "26": "25–49 Mbps",
                        "25": "25–49 Mbps",
                        "24": "10–24 Mbps",
                        "23": "10–24 Mbps",
                        "22": "10–24 Mbps",
                        "21": "10–24 Mbps",
                        "20": "10–24 Mbps",
                        "19": "10–24 Mbps",
                        "18": "10–24 Mbps",
                        "17": "10–24 Mbps",
                        "16": "10–24 Mbps",
                        "15": "10–24 Mbps",
                        "14": "10–24 Mbps",
                        "13": "10–24 Mbps",
                        "12": "10–24 Mbps",
                        "11": "10–24 Mbps",
                        "10": "10–24 Mbps",
                        "9": "0–9 Mbps",
                        "8": "0–9 Mbps",
                        "7": "0–9 Mbps",
                        "6": "0–9 Mbps",
                        "5": "0–9 Mbps",
                        "4": "0–9 Mbps",
                        "3": "0–9 Mbps",
                        "2": "0–9 Mbps",
                        "1": "0–9 Mbps",
                        "0": "0–9 Mbps"
                    }
                },
                {
                    "n": "Accesos",
                    "o": "ACCESOS FIJOS",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_cobertura_movil",
            "nombre": "Cobertura del servicio móvil por localidad, operador y tecnología",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Cobertura",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "filtrar": {
                    "Tecnología": [
                        "2G",
                        "3G",
                        "4G",
                        "5G"
                    ]
                }
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Operador",
                    "o": "PROVEEDOR",
                    "t": "texto",
                    "valores": {
                        "COLOMBIA MOVIL": "Colombia Móvil (Tigo)",
                        "COLOMBIA TELECOMUNICACIONES": "Colombia Telecomunicaciones (Movistar)",
                        "COMUNICACION CELULAR": "Comcel (Claro)",
                        "PARTNERS TELECOM": "Partners Telecom (WOM)"
                    }
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Municipio",
                    "o": "CÓDIGO DANE2",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Localidad",
                    "o": "CABECERA MUNICIPAL",
                    "t": "texto",
                    "valores": {
                        "SI": "Cabecera municipal",
                        "NO": "Centro poblado"
                    }
                },
                {
                    "n": "Tecnología",
                    "o": "TECNOLOGIA",
                    "t": "texto"
                },
                {
                    "n": "Con cobertura",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación regional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "BOYAC": "Departamento de Boyacá",
                        "BOGOT": "Centro oriente sin Boyacá",
                        "CUNDINAMARCA": "Centro oriente sin Boyacá",
                        "NORTE DE SANTANDER": "Centro oriente sin Boyacá",
                        "SANTANDER": "Centro oriente sin Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_ultima_milla",
            "nombre": "Inversión del proyecto Última Milla",
            "fuente": "MinTIC · proyecto Última Milla (hogares conectados)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Ultima Milla",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Fecha de corte",
                    "o": "MES DE CORTE",
                    "t": "fecha"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Inversión (millones de pesos)",
                    "o": "TOTAL INVERSION DEL PROYECTO ( millones de pesos)",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_tv_deptos",
            "nombre": "Conexiones a televisión por suscripción (departamentos)",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Conexiones a T V por suscripcio",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "filtrar": {
                    "Mes del trimestre": [
                        "3"
                    ]
                },
                "agrupar": [
                    "Conexiones"
                ]
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Mes del trimestre",
                    "o": "MES DEL TRIMESTRE",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Modalidad",
                    "o": "MODALIDAD DE SERVICIO",
                    "t": "texto",
                    "valores": {
                        "TELEVISION COMUNITARIA": "Televisión comunitaria",
                        "TELEVISION SUSCRIPCION": "Televisión por suscripción"
                    }
                },
                {
                    "n": "Segmento",
                    "o": "SEGMENTO",
                    "t": "texto",
                    "valores": {
                        "ESTRATO 1": "Estrato 1",
                        "ESTRATO 2": "Estrato 2",
                        "ESTRATO 3": "Estrato 3",
                        "ESTRATO 4": "Estrato 4",
                        "ESTRATO 5": "Estrato 5",
                        "ESTRATO 6": "Estrato 6",
                        "SIN ANIMO": "Sin ánimo de lucro",
                        "SIN ESPECIFICAR": "Sin especificar",
                        "CORPORATIVO": "Corporativo"
                    }
                },
                {
                    "n": "Tecnología",
                    "o": "TECNOLOGÍA",
                    "t": "texto",
                    "valores": {
                        "HFC ANALOGICA": "HFC analógica",
                        "HFC DIGITAL": "HFC digital",
                        "IPTV POR FIBRA": "IPTV por fibra",
                        "IPTV": "IPTV",
                        "SATELITAL": "Satelital",
                        "OTRO": "Otra"
                    }
                },
                {
                    "n": "Conexiones",
                    "o": "No CONEXIONES",
                    "t": "numero"
                },
                {
                    "n": "Comparación regional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "BOYAC": "Departamento de Boyacá",
                        "BOGOT": "Centro oriente sin Boyacá",
                        "CUNDINAMARCA": "Centro oriente sin Boyacá",
                        "NORTE DE SANTANDER": "Centro oriente sin Boyacá",
                        "SANTANDER": "Centro oriente sin Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_tv_operadores",
            "nombre": "Conexiones a televisión por suscripción por operador",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Conexiones a T V por suscripcio",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "filtrar": {
                    "Mes del trimestre": [
                        "3"
                    ]
                },
                "agrupar": [
                    "Conexiones"
                ]
            },
            "columnas": [
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Mes del trimestre",
                    "o": "MES DEL TRIMESTRE",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Operador",
                    "o": "OPERADOR",
                    "t": "texto",
                    "valores": {
                        "COMUNICACION CELULAR": "Comcel (Claro)",
                        "COLOMBIA TELECOMUNICACIONES": "Colombia Telecomunicaciones (Movistar)",
                        "UNE EPM": "UNE EPM (Tigo)",
                        "DIRECTV": "DirecTV Colombia",
                        "EMPRESA DE TELECOMUNICACIONES DE BOGOTA": "ETB"
                    }
                },
                {
                    "n": "Conexiones",
                    "o": "No CONEXIONES",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_tv_boyaca",
            "nombre": "Conexiones a televisión por suscripción en los municipios de Boyacá",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Conexiones a T V por suscripcio",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "filtrar": {
                    "Mes del trimestre": [
                        "3"
                    ],
                    "Departamento": [
                        "Boyacá"
                    ]
                },
                "agrupar": [
                    "Conexiones"
                ]
            },
            "columnas": [
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Mes del trimestre",
                    "o": "MES DEL TRIMESTRE",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Municipio",
                    "o": "CÓDIGO DANE MUNICIPIO",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Provincia",
                    "o": "CÓDIGO DANE MUNICIPIO",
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
                        "15572": "Manejo especial",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Tecnología",
                    "o": "TECNOLOGÍA",
                    "t": "texto",
                    "valores": {
                        "HFC ANALOGICA": "HFC analógica",
                        "HFC DIGITAL": "HFC digital",
                        "IPTV POR FIBRA": "IPTV por fibra",
                        "IPTV": "IPTV",
                        "SATELITAL": "Satelital",
                        "OTRO": "Otra"
                    }
                },
                {
                    "n": "Conexiones",
                    "o": "No CONEXIONES",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_lineas_fijas_deptos",
            "nombre": "Líneas de telefonía fija en servicio (millones)",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Líneas de telefonía fija",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Trimestre",
                    "o": "TRIMESTRE",
                    "t": "numero"
                },
                {
                    "n": "Periodo",
                    "t": "texto",
                    "formula": "periodo",
                    "de": [
                        "Año",
                        "Trimestre"
                    ]
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Líneas (millones)",
                    "o": "CANTIDAD",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_telefonia_fija",
            "nombre": "Líneas de telefonía fija por municipio, segmento y proveedor",
            "fuente": "MinTIC · ColombiaTIC (información reportada por los proveedores de redes y servicios)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Telefonia estrato proveedor",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "agrupar": [
                    "Líneas"
                ]
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Periodo",
                    "o": "PERIODO",
                    "t": "texto"
                },
                {
                    "n": "Proveedor",
                    "o": "PROVEEDOR",
                    "t": "texto",
                    "valores": {
                        "COMUNICACION CELULAR": "Comcel (Claro)",
                        "COLOMBIA TELECOMUNICACIONES": "Colombia Telecomunicaciones (Movistar)",
                        "UNE EPM": "UNE EPM (Tigo)",
                        "EMPRESA DE TELECOMUNICACIONES DE BOGOTA": "ETB",
                        "EDATEL": "Edatel (en liquidación)",
                        "HABLAME": "Háblame Colombia"
                    }
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Municipio",
                    "o": "CÓDIGO DANE MUNICIPIO",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Segmento",
                    "o": "SEGMENTO",
                    "t": "texto",
                    "valores": {
                        "ESTRATO 1": "Estrato 1",
                        "ESTRATO 2": "Estrato 2",
                        "ESTRATO 3": "Estrato 3",
                        "ESTRATO 4": "Estrato 4",
                        "ESTRATO 5": "Estrato 5",
                        "ESTRATO 6": "Estrato 6",
                        "SIN ESTRATIFICAR": "Sin estratificar",
                        "CORPORATIVO": "Corporativo",
                        "USO INTERNO": "Uso interno del operador"
                    }
                },
                {
                    "n": "Líneas",
                    "o": "LÍNEAS EN SERVICIO",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_tenencia_bienes_tic",
            "nombre": "Hogares con tenencia de bienes TIC",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Hogares tenencia bienes",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "Departamento",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Bien TIC",
                    "o": "Bien TIC",
                    "t": "texto",
                    "valores": {
                        "computador de escritorio portatil": "Computador de escritorio, portátil o tableta",
                        "computador de escritorio": "Computador de escritorio",
                        "computador portatil": "Computador portátil",
                        "tableta": "Tableta",
                        "tv a color convensional,": "Televisor (convencional, LCD, plasma o LED)",
                        "tv a color conven": "Televisor convencional",
                        "tv lcd": "Televisor LCD, plasma o LED",
                        "consolas": "Consola de videojuegos",
                        "suscripcion": "Suscripción a plataformas de video o música"
                    }
                },
                {
                    "n": "Zona",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Porcentaje de hogares",
                    "o": "Valor (%)",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "Departamento",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_uso_internet",
            "nombre": "Personas de 5 años o más que usan Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Uso Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑOS",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Zona",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_uso_internet_campesinos",
            "nombre": "Población campesina de 15 años o más que usa Internet y frecuencia de uso",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Uso Internet campesina",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "Departamento",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Indicador",
                    "o": "Frecuencia",
                    "t": "texto",
                    "valores": {
                        "Personas de 15": "Usan Internet",
                        "Todos los d": "Todos los días",
                        "Al menos una vez a la semana": "Al menos una vez a la semana",
                        "Al menos una vez al mes": "Al menos una vez al mes",
                        "Al menos una vez al a": "Al menos una vez al año"
                    }
                },
                {
                    "n": "Porcentaje",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "Departamento",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_sitios_uso_internet",
            "nombre": "Sitios de uso de Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Sitios Uso Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Lugar de uso",
                    "o": "HOGARES",
                    "t": "texto",
                    "valores": {
                        "EN EL HOGAR": "En el hogar",
                        "EN EL TRABAJO": "En el trabajo",
                        "EN DESPLAZAMIENTO": "En desplazamiento",
                        "EN LA VIVIENDA DE OTRA": "En la vivienda de otra persona",
                        "EN LA INSTITUCION": "En la institución educativa",
                        "EN CENTROS DE ACCESO PUBLICO GRATIS": "Centros de acceso público gratuito",
                        "EN CENTROS DE ACCESO PUBLICO CON COSTO": "Centros de acceso público con costo",
                        "EN OTRO SITIO": "Otro sitio"
                    }
                },
                {
                    "n": "Zona",
                    "o": "ÁREA",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Sexo",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "HOMBRE": "Hombres",
                        "FEMENINO": "Mujeres",
                        "MUJER": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_razones_hogar_sin_internet",
            "nombre": "Razón principal por la que el hogar no tiene Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Razón No Conexión a internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Razón",
                    "o": "DETALLE",
                    "t": "texto",
                    "valores": {
                        "ES MUY COSTOSO": "Es muy costoso",
                        "NO LO CONSIDERA": "No lo considera necesario",
                        "NO SABE": "No sabe usarlo",
                        "NO TIENE UN DISPOSITIVO": "No tiene un dispositivo para conectarse",
                        "PUEDE ACCEDER DESDE": "Accede desde el trabajo, el estudio u otra vivienda",
                        "AUNQUE EN LA ZONA": "Hay cobertura, pero el servicio es deficiente",
                        "PUEDE CONECTARSE SIN COSTO": "Se conecta gratis en lugares públicos",
                        "NO HAY COBERTURA": "No hay cobertura",
                        "OTRA": "Otra"
                    }
                },
                {
                    "n": "Zona",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Porcentaje de hogares",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_razones_no_uso_internet",
            "nombre": "Razón principal por la que las personas no usan Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Personas que no usan Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Zona",
                    "o": "AREA",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Razón",
                    "o": "DETALLE",
                    "t": "texto",
                    "valores": {
                        "OTRA": "Otra",
                        "POR RAZONES DE SEGURIDAD": "Por seguridad o privacidad",
                        "NO LE TIENEN PERMITIDO": "No le tienen permitido usarlo",
                        "NO HAY SERVICIO": "No hay cobertura",
                        "NO SABE": "No sabe usarlo",
                        "NO LO CONSIDERA": "No lo considera necesario",
                        "ES MUY COSTOSO": "Es muy costoso"
                    }
                },
                {
                    "n": "Sexo",
                    "o": "Sexo",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "HOMBRE": "Hombres",
                        "FEMENINO": "Mujeres",
                        "MUJER": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_escucha_radio",
            "nombre": "Personas de 5 años o más que escucharon radio en el hogar, según actividad",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Escuchan Radio",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Zona",
                    "o": "ÁREA",
                    "t": "texto",
                    "valores": {
                        "TOTAL": "Total",
                        "CABECERA": "Cabecera",
                        "CENTRO": "Centros poblados y rural disperso"
                    }
                },
                {
                    "n": "Actividad",
                    "o": "ACTIVIDAD DE ESCUCHA",
                    "t": "texto"
                },
                {
                    "n": "Sexo",
                    "o": "SEXO",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "HOMBRE": "Hombres",
                        "FEMENINO": "Mujeres",
                        "MUJER": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "VALOR",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_razones_no_compra",
            "nombre": "Razones por las que no se compra por Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta de Tecnologías de la Información y las Comunicaciones en Hogares (ENTIC) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Razones No compras Internet",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Razón",
                    "o": "RAZONES",
                    "t": "texto",
                    "valores": {
                        "No le interesa": "No le interesa comprar por Internet",
                        "No sabe hacer": "No sabe comprar o pagar por Internet"
                    }
                },
                {
                    "n": "Sexo",
                    "o": "Sexo",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "HOMBRE": "Hombres",
                        "FEMENINO": "Mujeres",
                        "MUJER": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "Valor %",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_bienes_sedes",
            "nombre": "Unidades promedio de bienes TIC por sede educativa",
            "fuente": "MinTIC · ColombiaTIC, a partir del formulario C-600 del DANE (sedes educativas)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Bienes de sedes educativas",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Bien TIC",
                    "o": "BIEN TIC",
                    "t": "texto"
                },
                {
                    "n": "Tipo de institución",
                    "o": "Tipo Institución",
                    "t": "texto"
                },
                {
                    "n": "Unidades promedio por sede",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_sedes_bienes_pedagogicos",
            "nombre": "Sedes educativas con bienes TIC para uso pedagógico",
            "fuente": "MinTIC · ColombiaTIC, a partir del formulario C-600 del DANE (sedes educativas)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Sedes_edu acceso bienes TIC",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑOS",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Bien o servicio",
                    "o": "BIENES TIC",
                    "t": "texto"
                },
                {
                    "n": "Tipo de institución",
                    "o": "TIPO INSTITUCION",
                    "t": "texto"
                },
                {
                    "n": "Porcentaje de sedes",
                    "o": "VALOR",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_computadores_educar",
            "nombre": "Equipos entregados por Computadores para Educar en Boyacá",
            "fuente": "MinTIC · Computadores para Educar",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Computadores Educar",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Municipio",
                    "o": "Municipio",
                    "t": "texto",
                    "valores": {
                        "Güicán de la Sierra": "Güicán de la Sierra",
                        "Santa Rosa de Viterbo": "Santa Rosa de Viterbo",
                        "Guican de la Sierra": "Güicán de la Sierra",
                        "San Pablo de Borbur": "San Pablo de Borbur",
                        "San Luis de Gaceno": "San Luis de Gaceno",
                        "San Miguel de Sema": "San Miguel de Sema",
                        "San José de Pare": "San José de Pare",
                        "San Jose de Pare": "San José de Pare",
                        "Labranzagrande": "Labranzagrande",
                        "Puerto Boyacá": "Puerto Boyacá",
                        "Villa de Leiva": "Villa de Leyva",
                        "Villa de Leyva": "Villa de Leyva",
                        "Chiquinquirá": "Chiquinquirá",
                        "Puerto Boyaca": "Puerto Boyacá",
                        "Campohermoso": "Campohermoso",
                        "Chiquinquira": "Chiquinquirá",
                        "Nuevo Colón": "Nuevo Colón",
                        "Santa María": "Santa María",
                        "Santa Sofía": "Santa Sofía",
                        "Sutamarchán": "Sutamarchán",
                        "Ventaquemada": "Ventaquemada",
                        "Covarachía": "Covarachía",
                        "Gachantivá": "Gachantivá",
                        "La Victoria": "La Victoria",
                        "Nuevo Colon": "Nuevo Colón",
                        "Paz de Río": "Paz de Río",
                        "San Eduardo": "San Eduardo",
                        "Santa Maria": "Santa María",
                        "Santa Sofia": "Santa Sofía",
                        "Sativanorte": "Sativanorte",
                        "Sutamarchan": "Sutamarchán",
                        "Betéitiva": "Betéitiva",
                        "Buenavista": "Buenavista",
                        "Chitaraque": "Chitaraque",
                        "Covarachia": "Covarachía",
                        "Firavitoba": "Firavitoba",
                        "Gachantiva": "Gachantivá",
                        "Guacamayas": "Guacamayas",
                        "La Capilla": "La Capilla",
                        "Miraflores": "Miraflores",
                        "Moniquirá": "Moniquirá",
                        "Paz de Rio": "Paz de Río",
                        "Ramiriquí": "Ramiriquí",
                        "Sotaquirá": "Sotaquirá",
                        "Viracachá": "Viracachá",
                        "Aquitania": "Aquitania",
                        "Beteitiva": "Betéitiva",
                        "Busbanzá": "Busbanzá",
                        "Chinavita": "Chinavita",
                        "Chíquiza": "Chíquiza",
                        "El Espino": "El Espino",
                        "Moniquira": "Moniquirá",
                        "Pachavita": "Pachavita",
                        "Ramiriqui": "Ramiriquí",
                        "San Mateo": "San Mateo",
                        "Sativasur": "Sativasur",
                        "Siachoque": "Siachoque",
                        "Somondoco": "Somondoco",
                        "Sotaquira": "Sotaquirá",
                        "Sutatenza": "Sutatenza",
                        "Tipacoque": "Tipacoque",
                        "Tununguá": "Tununguá",
                        "Turmequé": "Turmequé",
                        "Viracacha": "Viracachá",
                        "Zetaquira": "Zetaquira",
                        "Arcabuco": "Arcabuco",
                        "Briceño": "Briceño",
                        "Busbanza": "Busbanzá",
                        "Chiquiza": "Chíquiza",
                        "Chivatá": "Chivatá",
                        "Ciénega": "Ciénega",
                        "Corrales": "Corrales",
                        "Cuítiva": "Cuítiva",
                        "Cómbita": "Cómbita",
                        "El Cocuy": "El Cocuy",
                        "Floresta": "Floresta",
                        "Guateque": "Guateque",
                        "Guayatá": "Guayatá",
                        "Jenesano": "Jenesano",
                        "La Uvita": "La Uvita",
                        "Motavita": "Motavita",
                        "Pajarito": "Pajarito",
                        "Panqueba": "Panqueba",
                        "Quípama": "Quípama",
                        "Ráquira": "Ráquira",
                        "Sogamoso": "Sogamoso",
                        "Susacón": "Susacón",
                        "Sáchica": "Sáchica",
                        "Tibasosa": "Tibasosa",
                        "Tinjacá": "Tinjacá",
                        "Tunungua": "Tununguá",
                        "Turmeque": "Turmequé",
                        "Almeida": "Almeida",
                        "Boavita": "Boavita",
                        "Boyacá": "Boyacá",
                        "Briceno": "Briceño",
                        "Cerinza": "Cerinza",
                        "Chiscas": "Chiscas",
                        "Chivata": "Chivatá",
                        "Cienega": "Ciénega",
                        "Combita": "Cómbita",
                        "Cubará": "Cubará",
                        "Cucaita": "Cucaita",
                        "Cuitiva": "Cuítiva",
                        "Duitama": "Duitama",
                        "Garagoa": "Garagoa",
                        "Guayata": "Guayatá",
                        "Gámeza": "Gámeza",
                        "Jericó": "Jericó",
                        "Macanal": "Macanal",
                        "Maripí": "Maripí",
                        "Monguí": "Monguí",
                        "Oicatá": "Oicatá",
                        "Otanche": "Otanche",
                        "Quipama": "Quípama",
                        "Raquira": "Ráquira",
                        "Rondón": "Rondón",
                        "Saboyá": "Saboyá",
                        "Sachica": "Sáchica",
                        "Samacá": "Samacá",
                        "Santana": "Santana",
                        "Socotá": "Socotá",
                        "Soracá": "Soracá",
                        "Susacon": "Susacón",
                        "Tibaná": "Tibaná",
                        "Tinjaca": "Tinjacá",
                        "Togüí": "Togüí",
                        "Tutazá": "Tutazá",
                        "Tópaga": "Tópaga",
                        "Úmbita": "Úmbita",
                        "Belén": "Belén",
                        "Berbeo": "Berbeo",
                        "Boyaca": "Boyacá",
                        "Caldas": "Caldas",
                        "Chivor": "Chivor",
                        "Cubara": "Cubará",
                        "Gameza": "Gámeza",
                        "Guican": "Güicán de la Sierra",
                        "Jerico": "Jericó",
                        "Maripi": "Maripí",
                        "Mongua": "Mongua",
                        "Mongui": "Monguí",
                        "Oicata": "Oicatá",
                        "Rondon": "Rondón",
                        "Saboya": "Saboyá",
                        "Samaca": "Samacá",
                        "Soatá": "Soatá",
                        "Socota": "Socotá",
                        "Soraca": "Soracá",
                        "Tibana": "Tibaná",
                        "Topaga": "Tópaga",
                        "Tutaza": "Tutazá",
                        "Umbita": "Úmbita",
                        "Belen": "Belén",
                        "Chita": "Chita",
                        "Coper": "Coper",
                        "Nobsa": "Nobsa",
                        "Paipa": "Paipa",
                        "Pauna": "Pauna",
                        "Pesca": "Pesca",
                        "Pisba": "Pisba",
                        "Páez": "Páez",
                        "Soata": "Soatá",
                        "Socha": "Socha",
                        "Tasco": "Tasco",
                        "Tenza": "Tenza",
                        "Togui": "Togüí",
                        "Tunja": "Tunja",
                        "Muzo": "Muzo",
                        "Paez": "Páez",
                        "Paya": "Paya",
                        "Sora": "Sora",
                        "Toca": "Toca",
                        "Tota": "Tota",
                        "Tuta": "Tuta",
                        "Iza": "Iza"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Sede beneficiada",
                    "t": "texto"
                },
                {
                    "n": "Tipo de beneficiario",
                    "o": "Tipo-Beneficiario",
                    "t": "texto"
                },
                {
                    "n": "Equipo",
                    "o": "Equipo",
                    "t": "texto",
                    "valores": {
                        "Portatil": "Portátil"
                    }
                },
                {
                    "n": "Equipos",
                    "o": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_incidentes_seguridad",
            "nombre": "Personas que sufrieron incidentes de seguridad digital",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta de Tecnologías de la Información y las Comunicaciones en Hogares (ENTIC) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Incidente seguridad digitales",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Incidente",
                    "o": "Incidente",
                    "t": "texto",
                    "valores": {
                        "Extorci": "Extorsión a cambio de no divulgar información personal"
                    }
                },
                {
                    "n": "Sexo",
                    "o": "SEXO",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "HOMBRE": "Hombres",
                        "FEMENINO": "Mujeres",
                        "MUJER": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "TOTAL",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_acciones_incidentes",
            "nombre": "Acciones tras ser víctima de un incidente de seguridad digital",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta de Tecnologías de la Información y las Comunicaciones en Hogares (ENTIC) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Acciones victima de seguridad",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "AÑOS",
                    "t": "anio"
                },
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Total nacional",
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYAC": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "BOGOT": "Bogotá D.C.",
                        "CASANARE": "Casanare"
                    }
                },
                {
                    "n": "Acción",
                    "o": "Acciones Tomadas",
                    "t": "texto"
                },
                {
                    "n": "Sexo",
                    "o": "Sexo",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "HOMBRE": "Hombres",
                        "FEMENINO": "Mujeres",
                        "MUJER": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de víctimas",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Comparación nacional",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "TOTAL NACIONAL": "Colombia",
                        "NACIONAL": "Colombia",
                        "BOYAC": "Departamento de Boyacá"
                    }
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        },
        {
            "slug": "cti_delitos_informaticos",
            "nombre": "Delitos informáticos denunciados en Boyacá",
            "fuente": "Policía Nacional · SIEDCO, consolidado por la Secretaría de Gobierno de Boyacá",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Delitos Informáticos",
                "libro": "BASE DATOS CTeI 2026-12-14.xlsx",
                "agrupar": [
                    "Casos"
                ]
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "año",
                    "t": "anio"
                },
                {
                    "n": "Mes (número)",
                    "o": "Cod mes",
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
                    "n": "Municipio",
                    "o": "COD_MUNI",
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
                        "15897": "Zetaquira",
                        "11": "Fuera de Boyacá",
                        "25": "Fuera de Boyacá",
                        "54": "Fuera de Boyacá",
                        "68": "Fuera de Boyacá"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Conducta",
                    "o": "ARTICULO CONDUCTA",
                    "t": "texto"
                },
                {
                    "n": "Artículo del Código Penal",
                    "o": "DESCRIPCION CONDUCTA",
                    "t": "texto"
                },
                {
                    "n": "Casos",
                    "o": "CANTIDAD",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-14 17:37:29"
        }
    ],
    "categorias": [
        {
            "nombre": "Gestión de ciencia, tecnología e innovación",
            "slug": "gestion-ctei",
            "icono": "fa-flask",
            "descripcion": "Propiedad industrial, inversión en ACTI, investigadores, grupos, revistas, posgrados y museos de Boyacá.",
            "paginas": [
                {
                    "titulo": "Diseños industriales",
                    "slug": "disenos-industriales",
                    "descripcion": "Solicitudes presentadas y diseños concedidos a residentes en Boyacá. Elija el tipo de solicitud: presentar y conceder son etapas distintas del mismo trámite y no se suman.",
                    "nota_fuente": "SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. Una fila = un diseño. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Tipo de solicitud",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Presentado"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Dimensión",
                            "tipo": "botones",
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
                            "titulo": "Diseños presentados",
                            "ds": "cti_disenos_industriales",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de solicitud",
                                    "val": [
                                        "Presentado"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-file-import"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Diseños concedidos",
                            "ds": "cti_disenos_industriales",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de solicitud",
                                    "val": [
                                        "Concedido"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-award"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con diseños",
                            "ds": "cti_disenos_industriales",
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
                            "subtitulo": "Según el tipo de solicitud elegido"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Diseños por año y tipo de solicitud",
                            "ds": "cti_disenos_industriales",
                            "x": "Año",
                            "serie": "Tipo de solicitud",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 8
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por dimensión",
                            "ds": "cti_disenos_industriales",
                            "x": "Dimensión",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Diseños por municipio",
                            "ds": "cti_disenos_industriales",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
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
                            "titulo": "Municipios con más diseños",
                            "ds": "cti_disenos_industriales",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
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
                            "tipo": "columnas",
                            "titulo": "Presentados y concedidos por provincia",
                            "ds": "cti_disenos_industriales",
                            "x": "Provincia",
                            "serie": "Tipo de solicitud",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Diseños"
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Patentes",
                    "slug": "patentes",
                    "descripcion": "Patentes de invención y de modelo de utilidad de residentes en Boyacá: solicitudes presentadas, publicadas y concedidas. Son etapas del mismo trámite: elija una, no se suman.",
                    "nota_fuente": "SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. Una fila = una patente en una etapa del trámite. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Tipo de solicitud",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Presentadas"
                        },
                        {
                            "col": "Naturaleza",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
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
                            "titulo": "Presentadas",
                            "ds": "cti_patentes",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de solicitud",
                                    "val": [
                                        "Presentadas"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-file-import"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Publicadas",
                            "ds": "cti_patentes",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de solicitud",
                                    "val": [
                                        "Publicadas"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-newspaper"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Concedidas",
                            "ds": "cti_patentes",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de solicitud",
                                    "val": [
                                        "Concedidas"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-award"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Patentes por año y etapa del trámite",
                            "ds": "cti_patentes",
                            "x": "Año",
                            "serie": "Tipo de solicitud",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 8
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por naturaleza",
                            "ds": "cti_patentes",
                            "x": "Naturaleza",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Por provincia y etapa",
                            "ds": "cti_patentes",
                            "x": "Provincia",
                            "serie": "Tipo de solicitud",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "ignorar": [
                                "Tipo de solicitud"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por municipio",
                            "ds": "cti_patentes",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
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
                            "titulo": "Por sector tecnológico",
                            "ds": "cti_patentes",
                            "x": "Sector tecnológico",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo",
                                    "nombre": "Patentes"
                                }
                            ],
                            "orden": "desc",
                            "top": 12,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "m",
                            "nota": "Una patente puede declarar varios sectores: se muestran tal como vienen en la fuente."
                        }
                    ]
                },
                {
                    "titulo": "Inversión en ACTI",
                    "slug": "inversion-acti",
                    "descripcion": "Inversión en actividades de ciencia, tecnología e innovación (ACTI) y sus componentes: I+D, formación científica, servicios científicos, administración e innovación.",
                    "nota_fuente": "Minciencias · la ciencia en cifras, 2000 a 2023. La hoja no indica unidades ni territorio; por su magnitud corresponde a Boyacá, con la inversión en millones de pesos y el PIB en miles de millones. El porcentaje del PIB se calcula con esa lectura (coincide con la serie de Boyacá del indicador 4017 del portal). La hoja no trae el total nacional; la referencia nacional está en el indicador 4017 (OCyT).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Inversión total en ACTI",
                            "ds": "cti_inversion_acti",
                            "medidas": [
                                {
                                    "col": "Total ACTI",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 4,
                            "icono": "fa-sack-dollar",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Inversión en I+D",
                            "ds": "cti_inversion_acti",
                            "medidas": [
                                {
                                    "col": "I+D",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 4,
                            "icono": "fa-microscope",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "ACTI como porcentaje del PIB",
                            "ds": "cti_inversion_acti",
                            "medidas": [
                                {
                                    "col": "Total ACTI",
                                    "agg": "razon",
                                    "nombre": "ACTI / PIB",
                                    "div": "PIB (miles de millones)",
                                    "factor": 0.1
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-percent",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Inversión en ACTI por componente",
                            "ds": "cti_inversion_acti",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "I+D",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Formación científica",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Servicios científicos",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Administración",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Innovación",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 12,
                            "alto": "l"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "ACTI como porcentaje del PIB",
                            "ds": "cti_inversion_acti",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Total ACTI",
                                    "agg": "razon",
                                    "nombre": "ACTI / PIB",
                                    "div": "PIB (miles de millones)",
                                    "factor": 0.1
                                }
                            ],
                            "formato": {
                                "dec": 2,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "PIB (miles de millones de pesos)",
                            "ds": "cti_inversion_acti",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "PIB (miles de millones)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Tabla de valores",
                            "ds": "cti_inversion_acti",
                            "columnas": [
                                "Año",
                                "I+D",
                                "Formación científica",
                                "Servicios científicos",
                                "Administración",
                                "Innovación",
                                "Total ACTI",
                                "PIB (miles de millones)"
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                },
                {
                    "titulo": "Investigadores reconocidos",
                    "slug": "investigadores",
                    "descripcion": "Investigadores reconocidos por Minciencias que residen en Boyacá, por convocatoria, categoría, género, nivel de formación y área. Solo se publican conteos: el tablero no incluye el identificador ni la edad de cada persona.",
                    "nota_fuente": "Minciencias · convocatorias de reconocimiento y medición 640 (2013) a 894 (2021). Un investigador cuenta una vez por convocatoria. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Convocatoria",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Género",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Categoría",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Nivel de formación",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Gran área",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Municipio",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Institución de afiliación",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Investigadores",
                            "ds": "cti_investigadores",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "comparar": "Convocatoria",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-user-graduate",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Mujeres",
                            "ds": "cti_investigadores",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Género",
                                    "val": [
                                        "Femenino"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Género"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-person-dress"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Sénior o emérito",
                            "ds": "cti_investigadores",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "Sénior",
                                        "Emérito"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Categoría"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-medal"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Con doctorado o posdoctorado",
                            "ds": "cti_investigadores",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Nivel de formación",
                                    "val": [
                                        "Doctorado",
                                        "Postdoctorado"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Nivel de formación"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-scroll"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Investigadores por convocatoria y categoría",
                            "ds": "cti_investigadores",
                            "x": "Convocatoria",
                            "serie": "Categoría",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "ignorar": [
                                "Convocatoria"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 8
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por género",
                            "ds": "cti_investigadores",
                            "x": "Género",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por gran área y género",
                            "ds": "cti_investigadores",
                            "x": "Gran área",
                            "serie": "Género",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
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
                            "titulo": "Por nivel de formación",
                            "ds": "cti_investigadores",
                            "x": "Nivel de formación",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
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
                            "titulo": "Municipio de residencia",
                            "ds": "cti_investigadores",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Los municipios con menos de 20 investigadores se agrupan en «Otros municipios»."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Instituciones de afiliación",
                            "ds": "cti_investigadores",
                            "x": "Institución de afiliación",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "nota": "Las instituciones con pocos investigadores se agrupan en «Otras instituciones»; 135 registros no traen institución."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Por grupo de edad y género",
                            "ds": "cti_investigadores",
                            "x": "Grupo de edad",
                            "serie": "Género",
                            "medidas": [
                                {
                                    "col": "Convocatoria",
                                    "agg": "conteo",
                                    "nombre": "Investigadores"
                                }
                            ],
                            "orden": "x",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Grupos de investigación",
                    "slug": "grupos-investigacion",
                    "descripcion": "Grupos de investigación reconocidos por Minciencias con sede en Boyacá, por clasificación (A1 la más alta), área, institución avaladora y municipio.",
                    "nota_fuente": "Minciencias · convocatorias 640 (2013) a 894 (2021). Un grupo cuenta una vez por convocatoria. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Convocatoria",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Clasificación",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Gran área",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Municipio",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Institución avaladora",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Grupos reconocidos",
                            "ds": "cti_grupos_investigacion",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
                                }
                            ],
                            "comparar": "Convocatoria",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-people-group",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "En categoría A1 o A",
                            "ds": "cti_grupos_investigacion",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Clasificación",
                                    "val": [
                                        "A1",
                                        "A"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Clasificación"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-star"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Instituciones avaladoras",
                            "ds": "cti_grupos_investigacion",
                            "medidas": [
                                {
                                    "col": "Institución avaladora",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Grupos por convocatoria y clasificación",
                            "ds": "cti_grupos_investigacion",
                            "x": "Convocatoria",
                            "serie": "Clasificación",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
                                }
                            ],
                            "ignorar": [
                                "Convocatoria"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 8
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por clasificación",
                            "ds": "cti_grupos_investigacion",
                            "x": "Clasificación",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por gran área",
                            "ds": "cti_grupos_investigacion",
                            "x": "Gran área",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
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
                            "titulo": "Por programa nacional de CTeI",
                            "ds": "cti_grupos_investigacion",
                            "x": "Programa nacional de CTeI",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Municipio sede",
                            "ds": "cti_grupos_investigacion",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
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
                            "titulo": "Instituciones avaladoras",
                            "ds": "cti_grupos_investigacion",
                            "x": "Institución avaladora",
                            "medidas": [
                                {
                                    "col": "Código GrupLAC",
                                    "agg": "distintos",
                                    "nombre": "Grupos"
                                }
                            ],
                            "orden": "desc",
                            "top": 10,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Grupos",
                            "ds": "cti_grupos_investigacion",
                            "columnas": [
                                "Grupo",
                                "Clasificación",
                                "Institución avaladora",
                                "Gran área",
                                "Municipio",
                                "Antigüedad (años)"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Revistas indexadas en Publindex",
                    "slug": "revistas-indexadas",
                    "descripcion": "Revistas científicas editadas en Boyacá clasificadas en el Índice Bibliográfico Nacional Publindex, por año de vigencia y categoría (A1 la más alta).",
                    "nota_fuente": "Minciencias · Publindex, vigencias 2004 a 2022. Una fila = una revista en un año de vigencia. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Año de vigencia",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Categoría",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Institución editora",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Gran área",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Revistas indexadas",
                            "ds": "cti_revistas_indexadas",
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos",
                                    "nombre": "Revistas"
                                }
                            ],
                            "comparar": "Año de vigencia",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-book-open",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "En categoría A1 o A2",
                            "ds": "cti_revistas_indexadas",
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos",
                                    "nombre": "Revistas"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "A1",
                                        "A2"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Categoría"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-star"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Instituciones editoras",
                            "ds": "cti_revistas_indexadas",
                            "medidas": [
                                {
                                    "col": "Institución editora",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Revistas por año de vigencia y categoría",
                            "ds": "cti_revistas_indexadas",
                            "x": "Año de vigencia",
                            "serie": "Categoría",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos",
                                    "nombre": "Revistas"
                                }
                            ],
                            "ignorar": [
                                "Año de vigencia"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por institución editora y categoría",
                            "ds": "cti_revistas_indexadas",
                            "x": "Institución editora",
                            "serie": "Categoría",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos",
                                    "nombre": "Revistas"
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
                            "titulo": "Por gran área",
                            "ds": "cti_revistas_indexadas",
                            "x": "Gran área",
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos",
                                    "nombre": "Revistas"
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
                            "titulo": "Revistas",
                            "ds": "cti_revistas_indexadas",
                            "columnas": [
                                "Revista",
                                "Institución editora",
                                "Categoría",
                                "Área del conocimiento",
                                "Municipio",
                                "Año de vigencia"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Maestrías y doctorados",
                    "slug": "maestrias-doctorados",
                    "descripcion": "Oferta de programas de maestría y doctorado en Boyacá por institución, modalidad y área de conocimiento.",
                    "nota_fuente": "Ministerio de Educación · SNIES (consulta pública de programas). Por defecto se muestran los programas activos. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Estado del programa",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Activo"
                        },
                        {
                            "col": "Nivel de formación",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Sector",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Modalidad",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Institución",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Municipio de oferta",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Área de conocimiento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Año de registro en el SNIES",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Programas",
                            "ds": "cti_programas_posgrado",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-graduation-cap"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Maestrías",
                            "ds": "cti_programas_posgrado",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Nivel de formación",
                                    "val": [
                                        "Maestría"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Nivel de formación"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-user-graduate"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Doctorados",
                            "ds": "cti_programas_posgrado",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Nivel de formación",
                                    "val": [
                                        "Doctorado"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Nivel de formación"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-scroll"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Instituciones",
                            "ds": "cti_programas_posgrado",
                            "medidas": [
                                {
                                    "col": "Institución",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Nivel de formación",
                            "ds": "cti_programas_posgrado",
                            "x": "Nivel de formación",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Sector",
                            "ds": "cti_programas_posgrado",
                            "x": "Sector",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Modalidad por nivel de formación",
                            "ds": "cti_programas_posgrado",
                            "x": "Modalidad",
                            "serie": "Nivel de formación",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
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
                            "titulo": "Instituciones por nivel de formación",
                            "ds": "cti_programas_posgrado",
                            "x": "Institución",
                            "serie": "Nivel de formación",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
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
                            "titulo": "Área de conocimiento por nivel de formación",
                            "ds": "cti_programas_posgrado",
                            "x": "Área de conocimiento",
                            "serie": "Nivel de formación",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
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
                            "titulo": "Programas por año de registro en el SNIES",
                            "ds": "cti_programas_posgrado",
                            "x": "Año de registro en el SNIES",
                            "medidas": [
                                {
                                    "col": "Código SNIES",
                                    "agg": "distintos",
                                    "nombre": "Programas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 12,
                            "alto": "s"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Programas ofrecidos",
                            "ds": "cti_programas_posgrado",
                            "columnas": [
                                "Programa",
                                "Institución",
                                "Nivel de formación",
                                "Modalidad",
                                "Municipio de oferta",
                                "Año de registro en el SNIES"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Museos y centros de ciencia",
                    "slug": "museos-centros-ciencia",
                    "descripcion": "Museos, centros de ciencia, jardines y observatorios de Boyacá por categoría temática, provincia y municipio.",
                    "nota_fuente": "Ministerio de las Culturas · SIMCO y páginas de los museos (inventario del Observatorio, sin fecha de corte). No se publican direcciones ni contactos. La hoja solo trae Boyacá: no hay referencia nacional.",
                    "filtros": [
                        {
                            "col": "Clasificación",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Categoría temática",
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
                            "titulo": "Museos y centros",
                            "ds": "cti_museos",
                            "medidas": [
                                {
                                    "col": "Museo",
                                    "agg": "conteo",
                                    "nombre": "Museos y centros"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con museos",
                            "ds": "cti_museos",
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
                            "tipo": "kpi",
                            "titulo": "Dedicados a ciencia y naturaleza",
                            "ds": "cti_museos",
                            "medidas": [
                                {
                                    "col": "Museo",
                                    "agg": "conteo",
                                    "nombre": "Museos y centros"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría temática",
                                    "val": [
                                        "Paleontología y ciencias naturales",
                                        "Ciencia y tecnología"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Categoría temática"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-flask"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por categoría temática",
                            "ds": "cti_museos",
                            "x": "Categoría temática",
                            "medidas": [
                                {
                                    "col": "Museo",
                                    "agg": "conteo",
                                    "nombre": "Museos y centros"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por clasificación",
                            "ds": "cti_museos",
                            "x": "Clasificación",
                            "medidas": [
                                {
                                    "col": "Museo",
                                    "agg": "conteo",
                                    "nombre": "Museos y centros"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Museos por municipio",
                            "ds": "cti_museos",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Museo",
                                    "agg": "conteo",
                                    "nombre": "Museos y centros"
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
                            "titulo": "Por provincia",
                            "ds": "cti_museos",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Museo",
                                    "agg": "conteo",
                                    "nombre": "Museos y centros"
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
                            "titulo": "Museos y centros de ciencia",
                            "ds": "cti_museos",
                            "columnas": [
                                "Museo",
                                "Clasificación",
                                "Categoría temática",
                                "Municipio",
                                "Provincia"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Acceso y conectividad digital",
            "slug": "acceso-conectividad",
            "icono": "fa-wifi",
            "descripcion": "Gobierno digital, brecha digital, hogares conectados, accesos fijos, velocidad, cobertura móvil y Última Milla en Boyacá frente al país y la región.",
            "paginas": [
                {
                    "titulo": "Índice de Gobierno Digital",
                    "slug": "gobierno-digital",
                    "descripcion": "Mediana del Índice de Gobierno Digital de las entidades públicas de cada departamento (0 a 100; mayor es mejor).",
                    "nota_fuente": "MinTIC · Índice de Gobierno Digital (medición del FURAG), 2019 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_gobierno_digital",
                            "medidas": [
                                {
                                    "col": "Índice de Gobierno Digital",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_gobierno_digital",
                            "medidas": [
                                {
                                    "col": "Índice de Gobierno Digital",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_gobierno_digital",
                            "medidas": [
                                {
                                    "col": "Índice de Gobierno Digital",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "cti_gobierno_digital",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Índice de Gobierno Digital",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 8,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Comparación en el último año",
                            "ds": "cti_gobierno_digital",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Índice de Gobierno Digital",
                                    "agg": "suma"
                                }
                            ],
                            "ultimo": "Año",
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "resaltar": "Boyacá",
                            "etiquetas": true
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "cti_gobierno_digital",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Índice de Gobierno Digital",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Índice de Brecha Digital",
                    "slug": "brecha-digital",
                    "descripcion": "Distancia de la población frente al aprovechamiento pleno de las TIC (0 a 1; menor es mejor) y sus cuatro dimensiones. Elija el componente.",
                    "nota_fuente": "MinTIC · Índice de Brecha Digital, 2020 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
                    "filtros": [
                        {
                            "col": "Componente",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Índice de Brecha Digital"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_brecha_digital",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_brecha_digital",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_brecha_digital",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "cti_brecha_digital",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Comparación en el último año",
                            "ds": "cti_brecha_digital",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "ultimo": "Año",
                            "orden": "asc",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "etiquetas": true,
                            "nota": "De menor a mayor brecha."
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Las cuatro dimensiones por departamento en el último año",
                            "ds": "cti_brecha_digital",
                            "x": "Departamento",
                            "serie": "Componente",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Componente",
                                    "excluir": [
                                        "Índice de Brecha Digital"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Componente"
                            ],
                            "ultimo": "Año",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla del componente elegido",
                            "ds": "cti_brecha_digital",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Hogares con Internet",
                    "slug": "hogares-internet",
                    "descripcion": "Porcentaje de hogares con conexión a Internet, por tipo de conexión (fija o móvil) y zona.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2020 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). Un hogar puede tener conexión fija y móvil a la vez.",
                    "filtros": [
                        {
                            "col": "Tipo de conexión",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Hogares con Internet"
                        },
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_hogares_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_hogares_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_hogares_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá rural frente al rural nacional",
                            "ds": "cti_hogares_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Zona",
                                    "val": [
                                        "Centros poblados y rural disperso"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Zona"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá y total nacional por año",
                            "ds": "cti_hogares_internet",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: conexión fija y móvil",
                            "ds": "cti_hogares_internet",
                            "x": "Año",
                            "serie": "Tipo de conexión",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Tipo de conexión",
                                    "val": [
                                        "Fijo",
                                        "Móvil"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Tipo de conexión"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Cabecera y zona rural por departamento",
                            "ds": "cti_hogares_internet",
                            "x": "Año",
                            "serie": "Zona",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Zona",
                                    "excluir": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Zona"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "cti_hogares_internet",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Hogares campesinos con Internet",
                    "slug": "hogares-campesinos-internet",
                    "descripcion": "Porcentaje de hogares campesinos con conexión a Internet, en total y por tipo de conexión.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina), 2020 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
                    "filtros": [
                        {
                            "col": "Tipo de conexión",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Hogares con Internet"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_hogares_campesinos_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_hogares_campesinos_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_hogares_campesinos_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá y total nacional por año",
                            "ds": "cti_hogares_campesinos_internet",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "cti_hogares_campesinos_internet",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Conexión fija y móvil por departamento",
                            "ds": "cti_hogares_campesinos_internet",
                            "x": "Año",
                            "serie": "Tipo de conexión",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de conexión",
                                    "val": [
                                        "Fijo",
                                        "Móvil"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tipo de conexión"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "cti_hogares_campesinos_internet",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Accesos fijos a Internet",
                    "slug": "accesos-fijos-internet",
                    "descripcion": "Accesos fijos a Internet en servicio y accesos por cada 100 habitantes (penetración), por departamento y municipio. Las cifras son del trimestre elegido: no se suman trimestres.",
                    "nota_fuente": "MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Penetración = accesos / población DANE × 100. La hoja no trae el total nacional.",
                    "filtros": [
                        {
                            "col": "Periodo",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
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
                            "titulo": "Boyacá · accesos fijos",
                            "ds": "cti_accesos_fijos",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · accesos por cada 100 habitantes",
                            "ds": "cti_accesos_fijos",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-house-signal",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Penetración: Boyacá frente al resto de la región",
                            "ds": "cti_accesos_fijos",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación regional",
                                    "val": [
                                        "Centro oriente sin Boyacá",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación regional",
                                "Provincia",
                                "Municipio"
                            ],
                            "comparar": "Comparación regional",
                            "ultimo": "Periodo",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 3,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el resto de la región (Bogotá, Cundinamarca, Santander y Norte de Santander)",
                            "mejor": "mayor",
                            "nota": "Penetración = accesos fijos / población DANE × 100, de Boyacá y del conjunto Bogotá, Cundinamarca, Santander y Norte de Santander. La hoja no trae el total nacional."
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Cinco departamentos · accesos fijos",
                            "ds": "cti_accesos_fijos",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Provincia",
                                "Municipio"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-wifi",
                            "subtitulo": "Departamentos elegidos (la hoja no trae el total nacional)"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: accesos por trimestre",
                            "ds": "cti_accesos_fijos",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Penetración por departamento",
                            "ds": "cti_accesos_fijos",
                            "x": "Periodo",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Periodo",
                                "Provincia",
                                "Municipio"
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Participación de cada departamento en los accesos de la región",
                            "ds": "cti_accesos_fijos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Provincia",
                                "Municipio"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "nota": "Participación = accesos del departamento / accesos de los cinco departamentos."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Penetración por departamento",
                            "ds": "cti_accesos_fijos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Provincia",
                                "Municipio"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá",
                            "etiquetas": true
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Boyacá: accesos por cada 100 habitantes",
                            "ds": "cti_accesos_fijos",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: municipios con más accesos",
                            "ds": "cti_accesos_fijos",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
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
                            "tipo": "barras",
                            "titulo": "Boyacá: penetración por provincia",
                            "ds": "cti_accesos_fijos",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "razon",
                                    "nombre": "Accesos por cada 100 habitantes",
                                    "div": "Población",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Velocidad de Internet fijo",
                    "slug": "velocidad-internet-fijo",
                    "descripcion": "Accesos fijos a Internet según la velocidad de bajada contratada y la tecnología. Más accesos en los rangos altos indican mejor velocidad.",
                    "nota_fuente": "MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Cifras del trimestre elegido. La velocidad promedio ponderada por accesos (la cifra oficial) necesita una columna velocidad × accesos que la hoja no trae; el tablero muestra la distribución de los accesos por rango.",
                    "filtros": [
                        {
                            "col": "Periodo",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tecnología",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Rango de velocidad",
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
                            "titulo": "Boyacá · accesos fijos",
                            "ds": "cti_velocidad_boyaca",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · accesos de 100 Mbps o más",
                            "ds": "cti_velocidad_boyaca",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Rango de velocidad",
                                    "val": [
                                        "100–299 Mbps",
                                        "300–499 Mbps",
                                        "500–999 Mbps",
                                        "1000 Mbps o más"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Rango de velocidad"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-gauge-high",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · accesos por fibra óptica",
                            "ds": "cti_velocidad_boyaca",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tecnología",
                                    "val": [
                                        "Fibra óptica"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Tecnología"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-bolt",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: accesos por rango de velocidad y trimestre",
                            "ds": "cti_velocidad_boyaca",
                            "x": "Periodo",
                            "serie": "Rango de velocidad",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "l"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Boyacá: accesos por rango de velocidad",
                            "ds": "cti_velocidad_boyaca",
                            "x": "Rango de velocidad",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "nota": "Compárela con la dona del resto de la región: el porcentaje de cada rango es accesos del rango / accesos totales."
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Resto de la región: accesos por rango de velocidad",
                            "ds": "cti_velocidad_deptos",
                            "x": "Rango de velocidad",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación regional",
                                    "val": [
                                        "Centro oriente sin Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "nota": "Bogotá, Cundinamarca, Santander y Norte de Santander. La hoja no trae el total nacional."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Departamentos: accesos por rango de velocidad",
                            "ds": "cti_velocidad_deptos",
                            "x": "Departamento",
                            "serie": "Rango de velocidad",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Accesos",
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
                            "tipo": "barras",
                            "titulo": "Boyacá: rango de velocidad por tecnología",
                            "ds": "cti_velocidad_boyaca",
                            "x": "Tecnología",
                            "serie": "Rango de velocidad",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Accesos",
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
                            "titulo": "Boyacá: accesos de 100 Mbps o más por municipio",
                            "ds": "cti_velocidad_boyaca",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Accesos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Rango de velocidad",
                                    "val": [
                                        "100–299 Mbps",
                                        "300–499 Mbps",
                                        "500–999 Mbps",
                                        "1000 Mbps o más"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Rango de velocidad"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: municipios con más accesos y su velocidad",
                            "ds": "cti_velocidad_boyaca",
                            "x": "Municipio",
                            "serie": "Rango de velocidad",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Accesos",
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
                        }
                    ]
                },
                {
                    "titulo": "Cobertura del servicio móvil",
                    "slug": "cobertura-movil",
                    "descripcion": "Porcentaje de localidades (cabeceras municipales y centros poblados) con cobertura de cada operador, por tecnología. Elija la tecnología y, si quiere, el operador.",
                    "nota_fuente": "MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Cada localidad cuenta una vez por operador: sin elegir operador, el porcentaje es el promedio de los cuatro. La hoja trae LTE en cero en todas las filas, por eso no se muestra.",
                    "filtros": [
                        {
                            "col": "Tecnología",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "4G"
                        },
                        {
                            "col": "Periodo",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Operador",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Localidad",
                            "tipo": "botones",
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
                            "titulo": "Boyacá · tecnología elegida",
                            "ds": "cti_cobertura_movil",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-tower-cell",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Tecnología elegida: Boyacá frente al resto de la región",
                            "ds": "cti_cobertura_movil",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación regional",
                                    "val": [
                                        "Centro oriente sin Boyacá",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación regional",
                                "Municipio"
                            ],
                            "comparar": "Comparación regional",
                            "ultimo": "Periodo",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el resto de la región (Bogotá, Cundinamarca, Santander y Norte de Santander)",
                            "mejor": "mayor",
                            "nota": "Porcentaje de pares localidad-operador con cobertura en Boyacá y en Bogotá, Cundinamarca, Santander y Norte de Santander juntos. La hoja no trae el total nacional."
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · 4G",
                            "ds": "cti_cobertura_movil",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Tecnología",
                                    "val": [
                                        "4G"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Tecnología"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-signal",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · 5G",
                            "ds": "cti_cobertura_movil",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Tecnología",
                                    "val": [
                                        "5G"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Tecnología"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 3,
                            "icono": "fa-wifi",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Cobertura por departamento y tecnología",
                            "ds": "cti_cobertura_movil",
                            "x": "Departamento",
                            "serie": "Tecnología",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Tecnología"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Cobertura por operador y departamento",
                            "ds": "cti_cobertura_movil",
                            "x": "Operador",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "ignorar": [
                                "Operador"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Boyacá: evolución por tecnología",
                            "ds": "cti_cobertura_movil",
                            "x": "Periodo",
                            "serie": "Tecnología",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Periodo",
                                "Tecnología"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Boyacá: cobertura por municipio",
                            "ds": "cti_cobertura_movil",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: municipios con menor cobertura",
                            "ds": "cti_cobertura_movil",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Con cobertura",
                                    "agg": "promedio",
                                    "nombre": "% con cobertura",
                                    "factor": 100
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "asc",
                            "top": 20,
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Proyecto Última Milla",
                    "slug": "ultima-milla",
                    "descripcion": "Inversión del proyecto Última Milla de MinTIC (conexión de hogares de estratos 1 y 2) por departamento, con su fecha de corte.",
                    "nota_fuente": "MinTIC · proyecto Última Milla, 2020 a 2024, millones de pesos. Cada año es el valor reportado a su fecha de corte (los valores se repiten de un año a otro: parecen acumulados), por eso no se suman años. La hoja no trae el número de hogares conectados. Participación de Boyacá en la inversión nacional (Boyacá / total nacional, calculada con esta hoja): 1,6 % en 2020, 4,3 % en 2021 y 3,9 % en 2022 a 2024; el total nacional baja de 465.348 en 2020 a 228.268 en 2021, lo que contradice que sean acumulados.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_ultima_milla",
                            "medidas": [
                                {
                                    "col": "Inversión (millones de pesos)",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_ultima_milla",
                            "medidas": [
                                {
                                    "col": "Inversión (millones de pesos)",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6,
                            "icono": "fa-flag"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Inversión por departamento y año",
                            "ds": "cti_ultima_milla",
                            "x": "Departamento",
                            "serie": "Año",
                            "medidas": [
                                {
                                    "col": "Inversión (millones de pesos)",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "excluir": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 8
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Boyacá por año",
                            "ds": "cti_ultima_milla",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Inversión (millones de pesos)",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "etiquetas": true,
                            "ancho": 4
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Tabla de valores",
                            "ds": "cti_ultima_milla",
                            "columnas": [
                                "Año",
                                "Fecha de corte",
                                "Departamento",
                                "Inversión (millones de pesos)"
                            ],
                            "ancho": 12,
                            "alto": "m"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Infraestructura y servicios TIC",
            "slug": "infraestructura-servicios",
            "icono": "fa-tower-broadcast",
            "descripcion": "Televisión por suscripción y telefonía fija: conexiones y líneas por departamento, municipio, tecnología, segmento y operador.",
            "paginas": [
                {
                    "titulo": "Televisión por suscripción",
                    "slug": "television-suscripcion",
                    "descripcion": "Conexiones a televisión por suscripción y comunitaria al cierre de cada trimestre, por departamento, tecnología, segmento y operador.",
                    "nota_fuente": "MinTIC · ColombiaTIC, primer trimestre de 2021 a segundo de 2026. La hoja trae las conexiones de cada mes: se toma el tercer mes del trimestre (cierre). Sumar los tres meses triplica las conexiones.",
                    "filtros": [
                        {
                            "col": "Periodo",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tecnología",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Segmento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Modalidad",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · conexiones",
                            "ds": "cti_tv_deptos",
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Cinco departamentos · conexiones",
                            "ds": "cti_tv_deptos",
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-tv",
                            "subtitulo": "Boyacá, Bogotá, Cundinamarca, Santander y Norte de Santander"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "cti_tv_deptos",
                            "x": "Periodo",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: evolución por tecnología",
                            "ds": "cti_tv_deptos",
                            "x": "Periodo",
                            "serie": "Tecnología",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Participación de cada departamento en las conexiones de la región",
                            "ds": "cti_tv_deptos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s",
                            "nota": "Participación = conexiones del departamento / conexiones de los cinco departamentos. La hoja no trae el total nacional ni la población, por eso no se calcula la penetración."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por segmento",
                            "ds": "cti_tv_deptos",
                            "x": "Segmento",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "x",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Operadores con más conexiones",
                            "ds": "cti_tv_operadores",
                            "x": "Operador",
                            "medidas": [
                                {
                                    "col": "Conexiones",
                                    "agg": "suma"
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
                            "tipo": "mapa",
                            "titulo": "Boyacá: conexiones por municipio",
                            "ds": "cti_tv_boyaca",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Conexiones",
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
                            "titulo": "Boyacá: municipios con más conexiones",
                            "ds": "cti_tv_boyaca",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Conexiones",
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
                        }
                    ]
                },
                {
                    "titulo": "Telefonía fija",
                    "slug": "telefonia-fija",
                    "descripcion": "Líneas de telefonía fija en servicio: tendencia departamental y nacional, y para Boyacá por municipio, segmento (estrato) y proveedor.",
                    "nota_fuente": "MinTIC · ColombiaTIC, cuarto trimestre de 2023 a segundo de 2026. Cifras del trimestre elegido (existencias: no se suman trimestres). La serie departamental viene en millones de líneas.",
                    "filtros": [
                        {
                            "col": "Periodo",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Segmento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Proveedor",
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
                            "titulo": "Boyacá · líneas en servicio",
                            "ds": "cti_telefonia_fija",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-phone"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional · millones de líneas",
                            "ds": "cti_lineas_fijas_deptos",
                            "medidas": [
                                {
                                    "col": "Líneas (millones)",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Periodo",
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 6,
                            "icono": "fa-flag",
                            "nota": "Compare la variación trimestral (%) con la de Boyacá en la tarjeta de al lado."
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Total nacional y departamentos (millones de líneas)",
                            "ds": "cti_lineas_fijas_deptos",
                            "x": "Periodo",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Líneas (millones)",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: líneas por trimestre",
                            "ds": "cti_telefonia_fija",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Participación de cada departamento en las líneas de la región",
                            "ds": "cti_telefonia_fija",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "nota": "Participación = líneas del departamento / líneas de los cinco departamentos (hoja por municipio)."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por segmento y departamento",
                            "ds": "cti_telefonia_fija",
                            "x": "Segmento",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "x",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Boyacá: líneas por proveedor y trimestre",
                            "ds": "cti_telefonia_fija",
                            "filas": "Proveedor",
                            "columnas_pivot": "Periodo",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Periodo"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Boyacá: líneas por municipio",
                            "ds": "cti_telefonia_fija",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: municipios con más líneas",
                            "ds": "cti_telefonia_fija",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Líneas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "top": 15,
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
            "nombre": "Apropiación y uso de las TIC",
            "slug": "apropiacion-uso",
            "icono": "fa-laptop",
            "descripcion": "Bienes TIC en los hogares, uso de Internet, lugares y razones de uso o no uso, escucha de radio y compras por Internet.",
            "paginas": [
                {
                    "titulo": "Bienes TIC en los hogares",
                    "slug": "tenencia-bienes-tic",
                    "descripcion": "Porcentaje de hogares que tienen computador, tableta, televisor, consola o suscripción a plataformas. Elija el bien y la zona.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2020 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). La suscripción a plataformas se mide desde 2023.",
                    "filtros": [
                        {
                            "col": "Bien TIC",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "Computador de escritorio, portátil o tableta"
                        },
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_tenencia_bienes_tic",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_tenencia_bienes_tic",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_tenencia_bienes_tic",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: hogares con cada bien en el último año",
                            "ds": "cti_tenencia_bienes_tic",
                            "x": "Bien TIC",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Bien TIC",
                                "Departamento"
                            ],
                            "ultimo": "Año",
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "resaltar_filtro": "Bien TIC"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución del bien elegido por departamento",
                            "ds": "cti_tenencia_bienes_tic",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Todos los bienes por año y departamento",
                            "ds": "cti_tenencia_bienes_tic",
                            "x": "Año",
                            "serie": "Bien TIC",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Bien TIC"
                            ],
                            "top_series": 9,
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "l"
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla del bien elegido",
                            "ds": "cti_tenencia_bienes_tic",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Uso de Internet",
                    "slug": "uso-internet",
                    "descripcion": "Porcentaje de personas de 5 años o más que usaron Internet, por zona.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2020 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
                    "filtros": [
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá y total nacional por año",
                            "ds": "cti_uso_internet",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "etiquetas": true,
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "cti_uso_internet",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Cabecera y zona rural por departamento",
                            "ds": "cti_uso_internet",
                            "x": "Año",
                            "serie": "Zona",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Zona",
                                    "excluir": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Zona"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "cti_uso_internet",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Población campesina que usa Internet",
                    "slug": "campesinos-uso-internet",
                    "descripcion": "Porcentaje de la población campesina de 15 años o más que usó Internet y, entre quienes lo usan, con qué frecuencia.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina), 2021 a 2025. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). La frecuencia es el porcentaje de los usuarios campesinos (suma 100).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá",
                            "ds": "cti_uso_internet_campesinos",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_uso_internet_campesinos",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_uso_internet_campesinos",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Total nacional"
                                    ]
                                },
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Usan Internet: evolución por departamento",
                            "ds": "cti_uso_internet_campesinos",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 8,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Usan Internet en el último año",
                            "ds": "cti_uso_internet_campesinos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "ultimo": "Año",
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "resaltar": "Boyacá",
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Frecuencia de uso por departamento en el último año",
                            "ds": "cti_uso_internet_campesinos",
                            "x": "Departamento",
                            "serie": "Indicador",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "excluir": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: frecuencia de uso por año",
                            "ds": "cti_uso_internet_campesinos",
                            "x": "Año",
                            "serie": "Indicador",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Indicador",
                                    "excluir": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Año"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla: usan Internet",
                            "ds": "cti_uso_internet_campesinos",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Usan Internet"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Sitios de uso de Internet",
                    "slug": "sitios-uso-internet",
                    "descripcion": "Dónde usan Internet las personas que se conectan: hogar, trabajo, institución educativa y otros lugares. Una persona puede usarlo en varios sitios.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Respuesta múltiple: los porcentajes no suman 100.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Lugar de uso",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · en el hogar",
                            "ds": "cti_sitios_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Lugar de uso",
                                    "val": [
                                        "En el hogar"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Lugar de uso"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · en el trabajo",
                            "ds": "cti_sitios_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Lugar de uso",
                                    "val": [
                                        "En el trabajo"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Lugar de uso"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · en la institución educativa",
                            "ds": "cti_sitios_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Lugar de uso",
                                    "val": [
                                        "En la institución educativa"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Lugar de uso"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_sitios_uso_internet",
                            "serie": "Departamento",
                            "x": "Lugar de uso",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: hombres y mujeres",
                            "ds": "cti_sitios_uso_internet",
                            "x": "Lugar de uso",
                            "serie": "Sexo",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Hombres",
                                        "Mujeres"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Lugar de uso por departamento",
                            "ds": "cti_sitios_uso_internet",
                            "x": "Lugar de uso",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: evolución por lugar",
                            "ds": "cti_sitios_uso_internet",
                            "x": "Lugar de uso",
                            "serie": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Año"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Hogares sin Internet: razones",
                    "slug": "razones-hogar-sin-internet",
                    "descripcion": "Razón principal por la que los hogares no tienen conexión a Internet.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Porcentaje de los hogares sin Internet; cada hogar da una sola razón principal.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Razón",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · es muy costoso",
                            "ds": "cti_razones_hogar_sin_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "Es muy costoso"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · no lo considera necesario",
                            "ds": "cti_razones_hogar_sin_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "No lo considera necesario"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · no sabe usarlo",
                            "ds": "cti_razones_hogar_sin_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "No sabe usarlo"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_razones_hogar_sin_internet",
                            "serie": "Departamento",
                            "x": "Razón",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: cabecera y zona rural",
                            "ds": "cti_razones_hogar_sin_internet",
                            "x": "Razón",
                            "serie": "Zona",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Zona",
                                    "excluir": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Zona"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Razón principal por departamento",
                            "ds": "cti_razones_hogar_sin_internet",
                            "x": "Razón",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "l"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución de la razón principal en Boyacá",
                            "ds": "cti_razones_hogar_sin_internet",
                            "x": "Año",
                            "serie": "Razón",
                            "medidas": [
                                {
                                    "col": "Porcentaje de hogares",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Año"
                            ],
                            "top_series": 5,
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Personas que no usan Internet: razones",
                    "slug": "razones-no-uso-internet",
                    "descripcion": "Razón principal por la que las personas de 5 años o más no usaron Internet, por sexo y zona.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Porcentaje de las personas que no usaron Internet; cada persona da una sola razón principal.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Razón",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · no sabe usarlo",
                            "ds": "cti_razones_no_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "No sabe usarlo"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · no lo considera necesario",
                            "ds": "cti_razones_no_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "No lo considera necesario"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · es muy costoso",
                            "ds": "cti_razones_no_uso_internet",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "Es muy costoso"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_razones_no_uso_internet",
                            "serie": "Departamento",
                            "x": "Razón",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: hombres y mujeres",
                            "ds": "cti_razones_no_uso_internet",
                            "x": "Razón",
                            "serie": "Sexo",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Hombres",
                                        "Mujeres"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Sexo"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Razón principal por departamento",
                            "ds": "cti_razones_no_uso_internet",
                            "x": "Razón",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Escucha de radio",
                    "slug": "escucha-radio",
                    "descripcion": "Personas de 5 años o más que escucharon radio dentro del hogar, según la actividad para la que la escuchan. Una persona puede indicar varias actividades.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE, 2023 a 2025. Respuesta múltiple: los porcentajes no suman 100. La hoja no trae el porcentaje total de personas que escuchan radio.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Zona",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Actividad",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · entretenimiento",
                            "ds": "cti_escucha_radio",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Actividad",
                                    "val": [
                                        "Entretenimiento"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Actividad"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · noticias",
                            "ds": "cti_escucha_radio",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Actividad",
                                    "val": [
                                        "Noticias"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Actividad"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · información de interés comunitario",
                            "ds": "cti_escucha_radio",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Actividad",
                                    "val": [
                                        "Información de interés comunitario"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Actividad"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_escucha_radio",
                            "serie": "Departamento",
                            "x": "Actividad",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: hombres y mujeres",
                            "ds": "cti_escucha_radio",
                            "x": "Actividad",
                            "serie": "Sexo",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Hombres",
                                        "Mujeres"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Sexo"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Actividad por departamento",
                            "ds": "cti_escucha_radio",
                            "x": "Actividad",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: cabecera y zona rural",
                            "ds": "cti_escucha_radio",
                            "x": "Actividad",
                            "serie": "Zona",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Zona",
                                    "excluir": [
                                        "Total"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Zona"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Compras por Internet: razones para no comprar",
                    "slug": "razones-no-compra-internet",
                    "descripcion": "Razones por las que las personas no compran productos o servicios por Internet. Una persona puede indicar varias razones.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ENTIC Hogares del DANE, 2021 y 2024. Respuesta múltiple: los porcentajes no suman 100.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Razón",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · prefiere comprar personalmente",
                            "ds": "cti_razones_no_compra",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "Prefiere ir a comprar personalmente"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · no sabe comprar o pagar por Internet",
                            "ds": "cti_razones_no_compra",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "No sabe comprar o pagar por Internet"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · seguridad de la información bancaria",
                            "ds": "cti_razones_no_compra",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Razón",
                                    "val": [
                                        "Cuestiones de seguridad en dar información bancaria"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Razón"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá frente al total nacional",
                            "ds": "cti_razones_no_compra",
                            "serie": "Departamento",
                            "x": "Razón",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá",
                                        "Total nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: hombres y mujeres",
                            "ds": "cti_razones_no_compra",
                            "x": "Razón",
                            "serie": "Sexo",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Hombres",
                                        "Mujeres"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Sexo"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Razones por departamento",
                            "ds": "cti_razones_no_compra",
                            "x": "Razón",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Educación digital y seguridad digital",
            "slug": "educacion-seguridad-digital",
            "icono": "fa-shield-halved",
            "descripcion": "Bienes TIC en las sedes educativas, Computadores para Educar, incidentes de seguridad digital en los hogares y delitos informáticos.",
            "paginas": [
                {
                    "titulo": "Bienes TIC en las sedes educativas",
                    "slug": "bienes-tic-sedes-educativas",
                    "descripcion": "Porcentaje de sedes educativas con bienes y servicios TIC para uso pedagógico, y unidades promedio de computadores, portátiles y tabletas por sede, según el tipo de institución.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en el formulario C-600 del DANE, 2023 y 2024. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). Los tipos de institución no se suman entre sí.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Tipo de institución",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Oficial Rural"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Bien o servicio",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Bien TIC",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · sedes con Internet",
                            "ds": "cti_sedes_bienes_pedagogicos",
                            "medidas": [
                                {
                                    "col": "Porcentaje de sedes",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Bien o servicio",
                                    "val": [
                                        "Internet"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Bien o servicio"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · sedes con computador o tableta",
                            "ds": "cti_sedes_bienes_pedagogicos",
                            "medidas": [
                                {
                                    "col": "Porcentaje de sedes",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Bien o servicio",
                                    "val": [
                                        "Computador de escritorio, portátil o tableta"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Bien o servicio"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · portátiles por sede",
                            "ds": "cti_bienes_sedes",
                            "medidas": [
                                {
                                    "col": "Unidades promedio por sede",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Bien TIC",
                                    "val": [
                                        "Portátiles"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Bien TIC"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: sedes con cada bien o servicio, por tipo de institución",
                            "ds": "cti_sedes_bienes_pedagogicos",
                            "x": "Bien o servicio",
                            "serie": "Tipo de institución",
                            "medidas": [
                                {
                                    "col": "Porcentaje de sedes",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Tipo de institución"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Sedes con cada bien o servicio, por departamento",
                            "ds": "cti_sedes_bienes_pedagogicos",
                            "x": "Bien o servicio",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de sedes",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Boyacá: unidades promedio por sede y tipo de institución",
                            "ds": "cti_bienes_sedes",
                            "x": "Bien TIC",
                            "serie": "Tipo de institución",
                            "medidas": [
                                {
                                    "col": "Unidades promedio por sede",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Tipo de institución"
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Unidades promedio por sede, por departamento",
                            "ds": "cti_bienes_sedes",
                            "x": "Bien TIC",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Unidades promedio por sede",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Computadores para Educar",
                    "slug": "computadores-para-educar",
                    "descripcion": "Equipos entregados en Boyacá por el programa Computadores para Educar, por año, tipo de equipo, beneficiario, provincia y municipio.",
                    "nota_fuente": "MinTIC · Computadores para Educar, 2020 a julio de 2026. La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Equipo",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de beneficiario",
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
                            "titulo": "Equipos entregados",
                            "ds": "cti_computadores_educar",
                            "medidas": [
                                {
                                    "col": "Equipos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-laptop"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Sedes y beneficiarios",
                            "ds": "cti_computadores_educar",
                            "medidas": [
                                {
                                    "col": "Sede beneficiada",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-school"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios",
                            "ds": "cti_computadores_educar",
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
                            "tipo": "columnas",
                            "titulo": "Equipos por año",
                            "ds": "cti_computadores_educar",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Equipos",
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
                            "tipo": "barras",
                            "titulo": "Por tipo de equipo",
                            "ds": "cti_computadores_educar",
                            "x": "Equipo",
                            "medidas": [
                                {
                                    "col": "Equipos",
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
                            "tipo": "mapa",
                            "titulo": "Equipos por municipio",
                            "ds": "cti_computadores_educar",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Equipos",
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
                            "titulo": "Por provincia",
                            "ds": "cti_computadores_educar",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Equipos",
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
                            "tipo": "barras",
                            "titulo": "Municipios con más equipos",
                            "ds": "cti_computadores_educar",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Equipos",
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
                            "tipo": "barras",
                            "titulo": "Por tipo de beneficiario",
                            "ds": "cti_computadores_educar",
                            "x": "Tipo de beneficiario",
                            "medidas": [
                                {
                                    "col": "Equipos",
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
                            "titulo": "Entregas por sede",
                            "ds": "cti_computadores_educar",
                            "columnas": [
                                "Año",
                                "Municipio",
                                "Sede beneficiada",
                                "Tipo de beneficiario",
                                "Equipo",
                                "Equipos"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Seguridad digital en los hogares",
                    "slug": "seguridad-digital",
                    "descripcion": "Personas que sufrieron incidentes de seguridad digital (fraudes, virus, suplantación, acoso) y lo que hicieron después.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ENTIC Hogares del DANE, 2021 y 2024. Los incidentes son porcentaje de las personas que usan Internet; las acciones, porcentaje de quienes sufrieron un incidente. Respuesta múltiple.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Total"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Incidente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Acción",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · virus u otra infección",
                            "ds": "cti_incidentes_seguridad",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Incidente",
                                    "val": [
                                        "Captura de un virus u otra infección informática"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Incidente"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · pagos fraudulentos con tarjeta",
                            "ds": "cti_incidentes_seguridad",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Incidente",
                                    "val": [
                                        "Pérdidas económicas por pagos fraudulentos con tarjetas"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Incidente"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · víctimas que no tomaron ninguna medida",
                            "ds": "cti_acciones_incidentes",
                            "medidas": [
                                {
                                    "col": "Porcentaje de víctimas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Comparación nacional",
                                    "val": [
                                        "Colombia",
                                        "Departamento de Boyacá"
                                    ]
                                },
                                {
                                    "col": "Acción",
                                    "val": [
                                        "No tomar ninguna medida"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Comparación nacional",
                                "Acción"
                            ],
                            "comparar": "Comparación nacional",
                            "ultimo": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "subtitulo": "Diferencia con el total nacional",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: incidentes por año",
                            "ds": "cti_incidentes_seguridad",
                            "x": "Incidente",
                            "serie": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Año"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Incidentes por departamento",
                            "ds": "cti_incidentes_seguridad",
                            "x": "Incidente",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: acciones tras el incidente, por año",
                            "ds": "cti_acciones_incidentes",
                            "x": "Acción",
                            "serie": "Año",
                            "medidas": [
                                {
                                    "col": "Porcentaje de víctimas",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Año"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Acciones por departamento",
                            "ds": "cti_acciones_incidentes",
                            "x": "Acción",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de víctimas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Delitos informáticos",
                    "slug": "delitos-informaticos",
                    "descripcion": "Delitos informáticos denunciados en Boyacá (Ley 1273 de 2009) por año, conducta, provincia y municipio. Solo conteos.",
                    "nota_fuente": "Policía Nacional · SIEDCO, consolidado por la Secretaría de Gobierno, enero de 2020 a junio de 2026 (2026 es parcial). La hoja solo trae Boyacá: no permite calcular la participación en el total nacional ni el puesto entre departamentos.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Conducta",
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
                            "titulo": "Delitos informáticos",
                            "ds": "cti_delitos_informaticos",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-user-secret"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Hurto por medios informáticos",
                            "ds": "cti_delitos_informaticos",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Conducta",
                                    "val": [
                                        "Hurto por medios informáticos y semejantes"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Conducta"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-money-bill-transfer"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con casos",
                            "ds": "cti_delitos_informaticos",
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
                            "tipo": "columnas",
                            "titulo": "Delitos por año",
                            "ds": "cti_delitos_informaticos",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Casos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "etiquetas": true,
                            "ancho": 6,
                            "nota": "2026 llega a junio."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por conducta",
                            "ds": "cti_delitos_informaticos",
                            "x": "Conducta",
                            "medidas": [
                                {
                                    "col": "Casos",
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
                            "tipo": "lineas",
                            "titulo": "Delitos por mes",
                            "ds": "cti_delitos_informaticos",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Casos",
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
                            "tipo": "mapa",
                            "titulo": "Delitos por municipio",
                            "ds": "cti_delitos_informaticos",
                            "x": "Municipio",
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
                            "titulo": "Por provincia",
                            "ds": "cti_delitos_informaticos",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Casos",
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
                            "tipo": "barras",
                            "titulo": "Municipios con más casos",
                            "ds": "cti_delitos_informaticos",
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
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                }
            ]
        }
    ]
}