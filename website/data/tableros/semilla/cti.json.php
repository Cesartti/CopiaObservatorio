<?php http_response_code(404); exit; __halt_compiler();
{
    "tablero": {
        "titulo": "Tablero de datos del Observatorio de Ciencia, Tecnología e Innovación",
        "descripcion": "Propiedad industrial, posgrados y revistas científicas de Boyacá, y el acceso, la conectividad y el uso de las TIC frente al país y la región. Filtre, compare y descargue los datos.",
        "activo": 0,
        "en_micrositio": 0
    },
    "datasets": [
        {
            "slug": "cti_disenos_industriales",
            "nombre": "Diseños industriales de residentes en Boyacá",
            "fuente": "Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Diseños industriales",
                "libro": "BASE DX OBS CTI.xlsx"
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
                    "o": "Ciudad",
                    "t": "texto",
                    "valores": {
                        "GACHANTIVÁ": "Gachantivá",
                        "PAIPA": "Paipa",
                        "SOTAQUIRÁ": "Sotaquirá",
                        "TUNJA": "Tunja",
                        "TIBASOSA": "Tibasosa",
                        "SOGAMOSO": "Sogamoso",
                        "PUERTO BOYACÁ": "Puerto Boyacá",
                        "DUITAMA": "Duitama",
                        "TIBANÁ": "Tibaná",
                        "NUEVO COLÓN": "Nuevo Colón",
                        "GUATEQUE": "Guateque",
                        "GARAGOA": "Garagoa",
                        "TENZA": "Tenza",
                        "MACANAL": "Macanal",
                        "RAMIRIQUÍ": "Ramiriquí",
                        "CAMPOHERMOSO": "Campohermoso",
                        "CHINAVITA": "Chinavita",
                        "ARCABUCO": "Arcabuco",
                        "AQUITANIA": "Aquitania",
                        "JENESANO": "Jenesano",
                        "SAMACÁ": "Samacá",
                        "CHIQUINQUIRÁ": "Chiquinquirá",
                        "VILLA DE LEYVA": "Villa de Leyva",
                        "IZA": "Iza",
                        "MONGUÍ": "Monguí",
                        "NOBSA": "Nobsa"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_patentes_invencion",
            "nombre": "Patentes de invención de residentes en Boyacá",
            "fuente": "Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Títulos de propiedad industrial",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "Patentes concedidas": "Concedidas"
                    }
                },
                {
                    "n": "Naturaleza",
                    "t": "texto"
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
                        "TUNJA": "Tunja",
                        "SOGAMOSO": "Sogamoso",
                        "DUITAMA": "Duitama",
                        "SAN LUIS DE GACENO": "San Luis de Gaceno",
                        "CÓMBITA": "Cómbita",
                        "CALDAS": "Caldas",
                        "CHIQUINQUIRÁ": "Chiquinquirá",
                        "PAIPA": "Paipa",
                        "SAN JOSÉ DE PARE": "San José de Pare",
                        "TOCA": "Toca"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_patentes_modelo",
            "nombre": "Patentes de modelo de utilidad de residentes en Boyacá",
            "fuente": "Superintendencia de Industria y Comercio (SIC) · estadísticas de propiedad industrial",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Patentes",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "Patentes concedidas": "Concedidas"
                    }
                },
                {
                    "n": "Naturaleza",
                    "t": "texto"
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
                        "TUNJA": "Tunja",
                        "SOGAMOSO": "Sogamoso",
                        "DUITAMA": "Duitama",
                        "SAN LUIS DE GACENO": "San Luis de Gaceno",
                        "CÓMBITA": "Cómbita",
                        "CALDAS": "Caldas",
                        "CHIQUINQUIRÁ": "Chiquinquirá",
                        "PAIPA": "Paipa",
                        "SAN JOSÉ DE PARE": "San José de Pare",
                        "TOCA": "Toca"
                    }
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_programas_posgrado",
            "nombre": "Programas de maestría y doctorado ofrecidos en Boyacá",
            "fuente": "Ministerio de Educación Nacional · Sistema Nacional de Información de la Educación Superior (SNIES)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Maestrías_Doctorados",
                "libro": "BASE DX OBS CTI.xlsx"
            },
            "columnas": [
                {
                    "n": "Código SNIES",
                    "o": "CÓDIGO_SNIES_DEL_PROGRAMA",
                    "t": "texto"
                },
                {
                    "n": "Programa",
                    "o": "NOMBRE_DEL_PROGRAMA",
                    "t": "texto"
                },
                {
                    "n": "Institución",
                    "o": "NOMBRE_INSTITUCIÓN",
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
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "o": "PROVINCIA",
                    "t": "texto"
                },
                {
                    "n": "Año de registro en el SNIES",
                    "o": "FECHA_DE_REGISTRO_EN_SNIES",
                    "t": "anio"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_revistas_indexadas",
            "nombre": "Revistas científicas de Boyacá indexadas en Publindex",
            "fuente": "Minciencias · Índice Bibliográfico Nacional Publindex",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Revistas indexadas",
                "libro": "BASE DX OBS CTI.xlsx"
            },
            "columnas": [
                {
                    "n": "Convocatoria",
                    "o": "CONVOCATORIA",
                    "t": "texto"
                },
                {
                    "n": "Revista",
                    "o": "TÍTULO",
                    "t": "texto"
                },
                {
                    "n": "Institución editora",
                    "o": "INSTITUCIONES EDITORAS",
                    "t": "texto",
                    "valores": {
                        "UNIVERSIDAD PEDAGÓGICA Y TECNOLÓGICA DE COLOMBIA-INSTITUTO": "UPTC e Instituto Geográfico Agustín Codazzi",
                        "UNIVERSIDAD PEDAGÓGICA": "Universidad Pedagógica y Tecnológica de Colombia (UPTC)",
                        "SOCIEDAD COLOMBIANA DE CIENCIAS": "Sociedad Colombiana de Ciencias Hortícolas y UPTC",
                        "UNIVERSIDAD DE BOYACÁ": "Universidad de Boyacá",
                        "FUNDACIÓN UNIVERSITARIA": "Fundación Universitaria Juan de Castellanos"
                    }
                },
                {
                    "n": "Categoría",
                    "o": "CATEGORÍA",
                    "t": "texto"
                },
                {
                    "n": "Clasificada por",
                    "o": "CLASIFICADO POR:1",
                    "t": "texto"
                },
                {
                    "n": "Área del conocimiento",
                    "o": "ÁREA DEL CONOCIMIENTO",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_gobierno_digital",
            "nombre": "Índice de Gobierno Digital (mediana departamental)",
            "fuente": "MinTIC · Función Pública, Índice de Gobierno Digital (FURAG)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "INDICE DE GOBIERNO DIGITAL",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
                    }
                },
                {
                    "n": "Índice de Gobierno Digital",
                    "o": "MEDIANA INDICE DE GOBIERNO DIGITAL",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_brecha_digital",
            "nombre": "Índice de Brecha Digital por departamento",
            "fuente": "MinTIC · Índice de Brecha Digital (IBD)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "INDICE BRECHA DIGITAL",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
                    }
                },
                {
                    "n": "Índice de Brecha Digital",
                    "o": "INDICE",
                    "t": "numero"
                },
                {
                    "n": "Acceso material",
                    "o": "ACCESO MATERIAL",
                    "t": "numero"
                },
                {
                    "n": "Aprovechamiento",
                    "o": "APROVECHAMIENTO",
                    "t": "numero"
                },
                {
                    "n": "Habilidades digitales",
                    "o": "HABILIDADES DIGITALES",
                    "t": "numero"
                },
                {
                    "n": "Motivación",
                    "o": "MOTIVACIÓN",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_hogares_internet",
            "nombre": "Hogares con conexión a Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "HOGARES CON CONEXION A INTERNET",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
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
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_hogares_campesinos_internet",
            "nombre": "Hogares campesinos con conexión a Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Hogares campesinos con conexión",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
                    }
                },
                {
                    "n": "Tipo de conexión",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "HOGARES CONECTADOS": "Hogares con Internet",
                        "FIJO": "Fijo",
                        "MOVIL": "Móvil"
                    }
                },
                {
                    "n": "Porcentaje de hogares",
                    "o": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_tenencia_bienes_tic",
            "nombre": "Hogares con tenencia de bienes TIC",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "INDICADOR HOGARES CON TENENCIA",
                "libro": "BASE DX OBS CTI.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto",
                    "valores": {
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
                    }
                },
                {
                    "n": "Año",
                    "o": "AÑO",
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
                        "tv a color convensional": "Televisor convencional",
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
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_sitios_uso_internet",
            "nombre": "Sitios de uso de Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "nnnnn",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
                    }
                },
                {
                    "n": "Lugar de uso",
                    "o": "LUGARES",
                    "t": "texto",
                    "valores": {
                        "EN EL HOGAR": "En el hogar",
                        "EN EL TRABAJO": "En el trabajo",
                        "EN DESPLAZAMIENTO": "En desplazamiento",
                        "EN LA VIVIENDA DE OTRA": "En la vivienda de otra persona",
                        "EN LA INSTITUCION": "En la institución educativa",
                        "EN CENTROS DE ACCESO PUBLICO GRATIS": "Centros de acceso público gratuito",
                        "EN CENTROS DE ACCESO PÚBLICO GRATIS": "Centros de acceso público gratuito",
                        "CENTROS DE ACCESO PUBLICO CON COSTO": "Centros de acceso público con costo",
                        "EN OTRO SITIO": "Otro sitio"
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
                    "n": "Sexo",
                    "o": "Atributo",
                    "t": "texto",
                    "valores": {
                        "MASCULINO": "Hombres",
                        "FEMENINO": "Mujeres",
                        "TOTAL": "Total"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_uso_internet",
            "nombre": "Personas de 5 años o más que usan Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Personas de 5 años o más que us",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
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
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_uso_internet_campesinos",
            "nombre": "Población campesina de 15 años o más que usa Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Población campesina de 15 años",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
                    }
                },
                {
                    "n": "Porcentaje de personas",
                    "o": "PORCENTAJE",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_razones_hogar_sin_internet",
            "nombre": "Razón principal por la que el hogar no tiene Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Razón principal por la que el h",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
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
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        },
        {
            "slug": "cti_razones_no_uso_internet",
            "nombre": "Razón principal por la que las personas no usan Internet",
            "fuente": "MinTIC · ColombiaTIC, a partir de la Encuesta Nacional de Calidad de Vida (ECV) del DANE",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Personas que no usan Internet,",
                "libro": "BASE DX OBS CTI.xlsx"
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
                        "NACIONAL": "Total nacional",
                        "NORTE DE SANTANDER": "Norte de Santander",
                        "SANTANDER": "Santander",
                        "BOYACA": "Boyacá",
                        "BOYACÁ": "Boyacá",
                        "CUNDINAMARCA": "Cundinamarca",
                        "CASANARE": "Casanare",
                        "BOGOTA": "Bogotá D.C.",
                        "ATLANTICO": "Atlántico",
                        "ANTIOQUIA": "Antioquia",
                        "SAN ANDRES": "San Andrés, Providencia y Santa Catalina",
                        "VALLDE DEL CAUCA": "Valle del Cauca",
                        "VALLE DEL CAUCA": "Valle del Cauca",
                        "META": "Meta",
                        "RISARALDA": "Risaralda",
                        "CALDAS": "Caldas",
                        "QUINDIO": "Quindío",
                        "TOLIMA": "Tolima",
                        "HUILA": "Huila",
                        "CESAR": "Cesar",
                        "BOLIVAR": "Bolívar",
                        "CAQUETA": "Caquetá",
                        "GUAVIARE": "Guaviare",
                        "MAGDALENA": "Magdalena",
                        "CAUCA": "Cauca",
                        "CORDOBA": "Córdoba",
                        "SUCRE": "Sucre",
                        "ARAUCA": "Arauca",
                        "NARIÑO": "Nariño",
                        "PUTUMAYO": "Putumayo",
                        "AMAZONAS": "Amazonas",
                        "LA GUAJIRA": "La Guajira",
                        "CHOCO": "Chocó",
                        "GUAINIA": "Guainía",
                        "VAUPES": "Vaupés",
                        "VICHADA": "Vichada"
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
                    "n": "Hombres",
                    "o": "HOMBRE",
                    "t": "numero"
                },
                {
                    "n": "Mujeres",
                    "o": "MUJER",
                    "t": "numero"
                },
                {
                    "n": "Total",
                    "o": "TOTAL H/M",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-09 00:22:14"
        }
    ],
    "categorias": [
        {
            "nombre": "Gestión de ciencia, tecnología e innovación",
            "slug": "gestion-ctei",
            "icono": "fa-flask",
            "descripcion": "Propiedad industrial (diseños y patentes), oferta de maestrías y doctorados y revistas científicas indexadas de Boyacá.",
            "paginas": [
                {
                    "titulo": "Diseños industriales",
                    "slug": "disenos-industriales",
                    "descripcion": "Solicitudes presentadas y diseños concedidos a residentes en Boyacá. Elija el tipo de solicitud: presentar y conceder son etapas distintas del mismo trámite y no se suman.",
                    "nota_fuente": "SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. Una fila = un diseño.",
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
                    "descripcion": "Patentes de invención y de modelo de utilidad presentadas y concedidas a residentes en Boyacá. Elija el tipo de solicitud para las gráficas.",
                    "nota_fuente": "SIC · estadísticas de propiedad industrial (CIGEPI), 2020 a 2025. El Excel trae las patentes presentadas y concedidas; no trae las publicadas.",
                    "filtros": [
                        {
                            "col": "Tipo de solicitud",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Presentadas"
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
                            "titulo": "Invención · presentadas",
                            "ds": "cti_patentes_invencion",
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
                            "ancho": 3,
                            "icono": "fa-lightbulb"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Invención · concedidas",
                            "ds": "cti_patentes_invencion",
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
                            "ancho": 3,
                            "icono": "fa-award"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Modelo de utilidad · presentadas",
                            "ds": "cti_patentes_modelo",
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
                            "ancho": 3,
                            "icono": "fa-screwdriver-wrench"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Modelo de utilidad · concedidas",
                            "ds": "cti_patentes_modelo",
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
                            "ancho": 3,
                            "icono": "fa-award"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Patentes de invención por año",
                            "ds": "cti_patentes_invencion",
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
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Modelos de utilidad por año",
                            "ds": "cti_patentes_modelo",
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
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Invención por municipio",
                            "ds": "cti_patentes_invencion",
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
                            "titulo": "Modelos de utilidad por municipio",
                            "ds": "cti_patentes_modelo",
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
                            "titulo": "Invención por sector tecnológico",
                            "ds": "cti_patentes_invencion",
                            "x": "Sector tecnológico",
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
                            "ancho": 6,
                            "alto": "s"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Modelos de utilidad por sector tecnológico",
                            "ds": "cti_patentes_modelo",
                            "x": "Sector tecnológico",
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
                            "ancho": 6,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Maestrías y doctorados",
                    "slug": "maestrias-doctorados",
                    "descripcion": "Oferta de programas de maestría y doctorado en Boyacá por institución, modalidad y área de conocimiento.",
                    "nota_fuente": "Ministerio de Educación · SNIES (consulta pública de programas). Por defecto se muestran los programas activos.",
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
                                    "agg": "distintos"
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
                                    "agg": "distintos"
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
                                    "agg": "distintos"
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
                    "titulo": "Revistas indexadas en Publindex",
                    "slug": "revistas-indexadas",
                    "descripcion": "Revistas científicas editadas en Boyacá que clasificaron en el Índice Bibliográfico Nacional Publindex.",
                    "nota_fuente": "Minciencias · Publindex, convocatoria 2026. Categorías de mayor a menor: A1, A2, B, C; «Reconocida» no tiene categoría.",
                    "filtros": [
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
                            "col": "Área del conocimiento",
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
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-book-open"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "En categoría A o B",
                            "ds": "cti_revistas_indexadas",
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Categoría",
                                    "val": [
                                        "A1",
                                        "A2",
                                        "B"
                                    ]
                                }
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
                            "tipo": "dona",
                            "titulo": "Revistas por categoría",
                            "ds": "cti_revistas_indexadas",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Revista",
                                    "agg": "distintos",
                                    "nombre": "Revistas"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Revistas por institución editora",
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
                            "ancho": 8
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Revistas",
                            "ds": "cti_revistas_indexadas",
                            "columnas": [
                                "Revista",
                                "Institución editora",
                                "Categoría",
                                "Área del conocimiento"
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
            "descripcion": "Gobierno digital, brecha digital y conexión de los hogares a Internet en Boyacá frente al país y a la región.",
            "paginas": [
                {
                    "titulo": "Índice de Gobierno Digital",
                    "slug": "gobierno-digital",
                    "descripcion": "Mediana del Índice de Gobierno Digital de las entidades públicas de cada departamento (0 a 100; mayor es mejor).",
                    "nota_fuente": "MinTIC · Índice de Gobierno Digital (medición del FURAG). Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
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
                            "ancho": 6,
                            "icono": "fa-location-dot",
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
                            "ancho": 6,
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
                    "descripcion": "Distancia de la población frente al aprovechamiento pleno de las TIC (0 a 1; menor es mejor) y sus cuatro dimensiones.",
                    "nota_fuente": "MinTIC · Índice de Brecha Digital. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). En 2025 el Excel solo trae seis territorios; elija 2024 para comparar todos los departamentos.",
                    "filtros": [
                        {
                            "col": "Departamento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": [
                                "Total nacional",
                                "Boyacá",
                                "Bogotá D.C.",
                                "Cundinamarca",
                                "Santander",
                                "Norte de Santander",
                                "Casanare"
                            ]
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
                            "titulo": "Boyacá",
                            "ds": "cti_brecha_digital",
                            "medidas": [
                                {
                                    "col": "Índice de Brecha Digital",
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
                            "ancho": 6,
                            "icono": "fa-location-dot",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_brecha_digital",
                            "medidas": [
                                {
                                    "col": "Índice de Brecha Digital",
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
                            "ancho": 6,
                            "icono": "fa-flag",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Boyacá y total nacional",
                            "ds": "cti_brecha_digital",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Índice de Brecha Digital",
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
                                "dec": 3
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Departamentos seleccionados",
                            "ds": "cti_brecha_digital",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Índice de Brecha Digital",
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
                            "tipo": "columnas",
                            "titulo": "Dimensiones por departamento en el último año",
                            "ds": "cti_brecha_digital",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Acceso material",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Aprovechamiento",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Habilidades digitales",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Motivación",
                                    "agg": "suma"
                                }
                            ],
                            "ultimo": "Año",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Todos los departamentos en el último año",
                            "ds": "cti_brecha_digital",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Índice de Brecha Digital",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "ultimo": "Año",
                            "orden": "asc",
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 5,
                            "alto": "xl",
                            "resaltar": "Boyacá",
                            "nota": "Ordenado de menor a mayor brecha."
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "cti_brecha_digital",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Índice de Brecha Digital",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 3
                            },
                            "ancho": 7,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Hogares con Internet",
                    "slug": "hogares-internet",
                    "descripcion": "Porcentaje de hogares con conexión a Internet, por tipo de conexión (fija o móvil) y zona.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). Un hogar puede tener conexión fija y móvil a la vez.",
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
                            "ancho": 4,
                            "icono": "fa-location-dot",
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
                            "ancho": 4,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · zona rural",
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
                                "Zona"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot",
                            "subtitulo": "Centros poblados y rural disperso",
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
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina). Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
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
                            "ancho": 6,
                            "icono": "fa-location-dot",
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
                            "ancho": 6,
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
                }
            ]
        },
        {
            "nombre": "Apropiación y uso de las TIC",
            "slug": "apropiacion-uso",
            "icono": "fa-laptop",
            "descripcion": "Bienes TIC en los hogares, uso de Internet, lugares desde donde se conectan y razones para no conectarse.",
            "paginas": [
                {
                    "titulo": "Bienes TIC en los hogares",
                    "slug": "tenencia-bienes-tic",
                    "descripcion": "Porcentaje de hogares que tienen computador, tableta, televisor, consola o suscripción a plataformas. Elija el bien y la zona.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). La suscripción a plataformas se mide desde 2023.",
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
                            "ancho": 6,
                            "icono": "fa-location-dot",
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
                            "ancho": 6,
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
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE. Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos).",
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
                            "ancho": 6,
                            "icono": "fa-location-dot",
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
                            "ancho": 6,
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
                    "descripcion": "Porcentaje de la población campesina de 15 años o más que usó Internet.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE (módulo de población campesina). Las cifras de cabecera son el dato publicado para cada territorio (no un promedio entre departamentos). El Excel no trae la frecuencia de uso.",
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
                            "ancho": 6,
                            "icono": "fa-location-dot",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Total nacional",
                            "ds": "cti_uso_internet_campesinos",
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
                            "ancho": 6,
                            "icono": "fa-flag",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "cti_uso_internet_campesinos",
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
                            "ancho": 8,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Comparación en el último año",
                            "ds": "cti_uso_internet_campesinos",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Porcentaje de personas",
                                    "agg": "suma"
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
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "cti_uso_internet_campesinos",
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
                    "titulo": "Sitios de uso de Internet",
                    "slug": "sitios-uso-internet",
                    "descripcion": "Dónde usan Internet las personas que se conectan: hogar, trabajo, institución educativa y otros lugares. Una persona puede usarlo en varios sitios.",
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE. Respuesta múltiple: los porcentajes no suman 100.",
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
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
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
                                "Lugar de uso"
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
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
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
                                "Lugar de uso"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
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
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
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
                                "Lugar de uso"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: lugar de uso de Internet",
                            "ds": "cti_sitios_uso_internet",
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
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE. Porcentaje de los hogares sin Internet; cada hogar da una sola razón principal.",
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
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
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
                                "Razón"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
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
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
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
                                "Razón"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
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
                                    "col": "Departamento",
                                    "val": [
                                        "Boyacá"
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
                                "Razón"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: razón principal",
                            "ds": "cti_razones_hogar_sin_internet",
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
                                        "Boyacá"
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
                    "nota_fuente": "MinTIC · ColombiaTIC con base en la ECV del DANE. Porcentaje de las personas que no usaron Internet; cada persona da una sola razón principal.",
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
                            "titulo": "Boyacá · no sabe usarlo",
                            "ds": "cti_razones_no_uso_internet",
                            "medidas": [
                                {
                                    "col": "Total",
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
                                    "col": "Razón",
                                    "val": [
                                        "No sabe usarlo"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Razón"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · no lo considera necesario",
                            "ds": "cti_razones_no_uso_internet",
                            "medidas": [
                                {
                                    "col": "Total",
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
                                    "col": "Razón",
                                    "val": [
                                        "No lo considera necesario"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Razón"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · es muy costoso",
                            "ds": "cti_razones_no_uso_internet",
                            "medidas": [
                                {
                                    "col": "Total",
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
                                    "col": "Razón",
                                    "val": [
                                        "Es muy costoso"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Razón"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "icono": "fa-location-dot"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Boyacá: razón principal",
                            "ds": "cti_razones_no_uso_internet",
                            "x": "Razón",
                            "medidas": [
                                {
                                    "col": "Total",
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
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Hombres y mujeres por departamento",
                            "ds": "cti_razones_no_uso_internet",
                            "x": "Razón",
                            "dividir": "Departamento",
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
        }
    ]
}