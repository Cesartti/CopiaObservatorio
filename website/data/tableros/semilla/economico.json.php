<?php http_response_code(404); exit; __halt_compiler();
{
    "tablero": {
        "titulo": "Tablero de datos del Observatorio Económico",
        "descripcion": "Pobreza, turismo, producción agropecuaria y minera, calidad de vida, macroeconomía y finanzas municipales de Boyacá en un solo lugar. Filtre, compare y descargue los datos.",
        "activo": 0,
        "en_micrositio": 0
    },
    "datasets": [
        {
            "slug": "pob_monetaria",
            "nombre": "Pobreza monetaria · región Centro Oriente",
            "fuente": "DANE · Gran Encuesta Integrada de Hogares (GEIH), pobreza monetaria departamental",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Pob Monetaria",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "o": "Variable",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Valor",
                    "o": "Total",
                    "t": "numero"
                },
                {
                    "n": "Unidad",
                    "o": "Unidad de medida",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pob_monetaria_sexo",
            "nombre": "Pobreza monetaria según sexo",
            "fuente": "DANE · GEIH, pobreza monetaria según sexo de la persona",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Pob Monetario sexo",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "o": "Variable",
                    "t": "texto",
                    "valores": {
                        "Incidencia de la Pobreza Monetaria Extrema": "Incidencia de la pobreza monetaria extrema",
                        "Incidencia de la Pobreza Monetaria Segun": "Incidencia de la pobreza monetaria"
                    }
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Sexo",
                    "t": "texto"
                },
                {
                    "n": "Valor",
                    "o": "Total",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pob_multidimensional",
            "nombre": "Pobreza multidimensional por privación",
            "fuente": "DANE · Índice de Pobreza Multidimensional (IPM) departamental",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Pob Multidimensional",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Privación",
                    "o": "Variable",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Total",
                    "t": "numero"
                },
                {
                    "n": "Cabeceras",
                    "t": "numero"
                },
                {
                    "n": "Centros poblados y rural disperso",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pob_multidimensional_sexo",
            "nombre": "Pobreza multidimensional según sexo",
            "fuente": "DANE · Índice de Pobreza Multidimensional (IPM) según sexo",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Pob Multidimensional sexo",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "o": "Variable",
                    "t": "texto",
                    "valores": {
                        "Incidencia de Pobreza Multidimensional según sexo de la persona": "Según sexo de la persona",
                        "Incidencia de Pobreza Multidimensional según sexo del jefe": "Según sexo del jefe de hogar"
                    }
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Sexo",
                    "t": "texto"
                },
                {
                    "n": "Valor",
                    "o": "Total",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "turismo",
            "nombre": "Encuesta a visitantes · puntos de información turística",
            "fuente": "Secretaría de Turismo de Boyacá · encuesta en puntos de información turística",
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
                    "n": "Semestre",
                    "o": "semestre",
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
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "agricola",
            "nombre": "Evaluaciones agropecuarias municipales · cultivos",
            "fuente": "UPRA · Evaluaciones Agropecuarias Municipales (EVA)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Agricola",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Código DANE municipio",
                    "o": "Código Dane municipio",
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
                    "n": "Cultivo",
                    "t": "texto"
                },
                {
                    "n": "Grupo de cultivo",
                    "o": "Grupo cultivo",
                    "t": "texto"
                },
                {
                    "n": "Ciclo del cultivo",
                    "t": "texto"
                },
                {
                    "n": "Estado físico del cultivo",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Periodo",
                    "t": "texto"
                },
                {
                    "n": "Área sembrada (ha)",
                    "t": "numero"
                },
                {
                    "n": "Área cosechada (ha)",
                    "t": "numero"
                },
                {
                    "n": "Producción (t)",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pecuario_inventario",
            "nombre": "Inventario pecuario municipal",
            "fuente": "ICA · Censo pecuario nacional",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Inventario Pecuario",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Código DANE municipio",
                    "o": "Código Dane municipio",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Especie",
                    "o": "Tipo Base Pecuaria",
                    "t": "texto",
                    "valores": {
                        "Inventario Bovino": "Bovinos",
                        "Inventario Bufalino": "Bufalinos, caprinos, ovinos y equinos",
                        "Inventario Aves": "Aves",
                        "Inventario Porcinos": "Porcinos"
                    }
                },
                {
                    "n": "Categoría",
                    "o": "Tipo Bovino",
                    "t": "texto"
                },
                {
                    "n": "Animales",
                    "o": "Total",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pecuario_predios",
            "nombre": "Predios pecuarios municipales",
            "fuente": "ICA · Censo pecuario nacional",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Predios Pecuario",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Código DANE municipio",
                    "o": "Código Dane municipio",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Tipo de predio",
                    "o": "Tipo Predio",
                    "t": "texto"
                },
                {
                    "n": "Predios",
                    "o": "Total",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "sacrificio_bovino",
            "nombre": "Sacrificio de ganado bovino",
            "fuente": "DANE · Encuesta de Sacrificio de Ganado (ESAG)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Sacrificio Bovino",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Código DANE municipio",
                    "o": "Código Dane municipio",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Mes (número)",
                    "o": "No. Mes",
                    "t": "numero"
                },
                {
                    "n": "Mes",
                    "t": "texto"
                },
                {
                    "n": "Cabezas",
                    "o": "Total",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "exportaciones_mineras",
            "nombre": "Exportaciones mineras de Boyacá",
            "fuente": "DANE · DIAN, exportaciones por subpartida arancelaria",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Exportaciones",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "o": "Año de Fecha",
                    "t": "anio"
                },
                {
                    "n": "Subpartida",
                    "t": "texto"
                },
                {
                    "n": "País de destino",
                    "o": "País destino",
                    "t": "texto"
                },
                {
                    "n": "Producto",
                    "o": "Tipo",
                    "t": "texto"
                },
                {
                    "n": "Cantidad",
                    "o": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Unidad",
                    "o": "Equivalencia",
                    "t": "texto"
                },
                {
                    "n": "FOB (USD)",
                    "o": "FOB dólares",
                    "t": "numero"
                },
                {
                    "n": "FOB (pesos)",
                    "o": "FOB_Pesos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "importaciones_mineras",
            "nombre": "Importaciones de minerales hacia Boyacá",
            "fuente": "DANE · DIAN, importaciones por subpartida arancelaria",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Importaciones",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Subpartida",
                    "t": "texto"
                },
                {
                    "n": "País de origen",
                    "o": "País origen",
                    "t": "texto"
                },
                {
                    "n": "Producto",
                    "o": "Tipo Material",
                    "t": "texto"
                },
                {
                    "n": "CIF (USD)",
                    "o": "CIF dólares",
                    "t": "numero"
                },
                {
                    "n": "CIF (pesos)",
                    "o": "CIF pesos",
                    "t": "numero"
                },
                {
                    "n": "Kilos netos",
                    "o": "Kilos Netos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "balanza_comercial",
            "nombre": "Balanza comercial de Colombia",
            "fuente": "DANE · DIAN, balanza comercial (millones de dólares FOB)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "BALANZA COMERCIAL",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Exportaciones",
                    "t": "numero"
                },
                {
                    "n": "Importaciones",
                    "t": "numero"
                },
                {
                    "n": "Balanza",
                    "t": "numero"
                },
                {
                    "n": "Unidad",
                    "o": "UNIDAD DE MEDIDA",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "hidrocarburos_produccion",
            "nombre": "Producción fiscalizada de hidrocarburos",
            "fuente": "Ministerio de Minas y Energía · ANH, producción fiscalizada por campo",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Producción Hidrocarburo",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Producto",
                    "o": "Descripción",
                    "t": "texto",
                    "valores": {
                        "PRODUCCION FISCALIZADA DE GAS": "Gas (millones de pies cúbicos por día)",
                        "PRODUCCION FISCALIZADA DE PETROLEO": "Petróleo (barriles por día)"
                    }
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "o": "PROVINCIA",
                    "t": "texto"
                },
                {
                    "n": "Operadora",
                    "t": "texto"
                },
                {
                    "n": "Campo",
                    "t": "texto"
                },
                {
                    "n": "Contrato",
                    "t": "texto"
                },
                {
                    "n": "Mes (número)",
                    "o": "Cod mes",
                    "t": "numero"
                },
                {
                    "n": "Mes",
                    "o": "mes frac",
                    "t": "texto"
                },
                {
                    "n": "Producción",
                    "o": "Valor",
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
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "minerales_produccion",
            "nombre": "Producción de minerales por municipio",
            "fuente": "Agencia Nacional de Minería · producción y regalías por mineral",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Producción Minerales",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Mineral",
                    "t": "texto"
                },
                {
                    "n": "Grupo de mineral",
                    "o": "Tipo Mineral",
                    "t": "texto"
                },
                {
                    "n": "Unidad",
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
                    "n": "Producción",
                    "o": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "accidentalidad_minera",
            "nombre": "Emergencias y accidentes mineros",
            "fuente": "Agencia Nacional de Minería · Grupo de Seguridad y Salvamento Minero",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Accidentalidad Mínera",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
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
                    "o": "Cod mes",
                    "t": "numero"
                },
                {
                    "n": "Semestre",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Nombre Municipio",
                    "t": "texto"
                },
                {
                    "n": "Mineral",
                    "o": "Mineral explotado en la mina del accidente",
                    "t": "texto"
                },
                {
                    "n": "Modalidad",
                    "t": "texto"
                },
                {
                    "n": "Estado jurídico",
                    "o": "Estado Jurídico de las labores mineras donde se presento el accidente",
                    "t": "texto"
                },
                {
                    "n": "Método de explotación",
                    "o": "Método de Explotación",
                    "t": "texto"
                },
                {
                    "n": "Tipo de accidente",
                    "o": "Agrup Tipo Accidente",
                    "t": "texto"
                },
                {
                    "n": "Clase de accidente",
                    "t": "texto"
                },
                {
                    "n": "Emergencias",
                    "o": "Numero de Emergencias",
                    "t": "numero"
                },
                {
                    "n": "Personas involucradas",
                    "o": "Número de personas involucradas en el accidente",
                    "t": "numero"
                },
                {
                    "n": "Afectados sin lesiones",
                    "o": "Número de afectados sin lesiones físicas",
                    "t": "numero"
                },
                {
                    "n": "Heridos",
                    "o": "Número de heridos",
                    "t": "numero"
                },
                {
                    "n": "Fallecidos",
                    "o": "Número de fallecidos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "ecv",
            "nombre": "Encuesta Nacional de Calidad de Vida (ECV)",
            "fuente": "DANE · Encuesta Nacional de Calidad de Vida (ECV)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "ECV",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Categoría",
                    "t": "texto"
                },
                {
                    "n": "Pregunta",
                    "o": "Descripción",
                    "t": "texto"
                },
                {
                    "n": "Respuesta",
                    "o": "Clasificación",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Área",
                    "t": "texto"
                },
                {
                    "n": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Rango de edad",
                    "o": "Rango edad",
                    "t": "texto"
                },
                {
                    "n": "Unidad",
                    "o": "Unidad de medida",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "ecv_campesina",
            "nombre": "Calidad de vida de la población campesina",
            "fuente": "DANE · ECV, módulo de población campesina",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "ECV HCAMP",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "DEPARTAMENTO",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "o": "AÑO",
                    "t": "anio"
                },
                {
                    "n": "Valor",
                    "o": "VALOR",
                    "t": "numero"
                },
                {
                    "n": "Unidad",
                    "o": "UNIDAD",
                    "t": "texto"
                },
                {
                    "n": "Respuesta",
                    "o": "CATEGORIA",
                    "t": "texto"
                },
                {
                    "n": "Pregunta",
                    "o": "INDICADOR",
                    "t": "texto"
                },
                {
                    "n": "Sexo",
                    "o": "SEXO",
                    "t": "texto"
                },
                {
                    "n": "Orden respuesta",
                    "o": "CONS CAT",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "desempeno_municipal",
            "nombre": "Medición de Desempeño Municipal (MDM)",
            "fuente": "DNP · Medición de Desempeño Municipal (MDM)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Ind Desempeño Mun",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Grupo de capacidades",
                    "o": "Grupo de Capacidades iniciales",
                    "t": "texto"
                },
                {
                    "n": "Movilización de recursos",
                    "t": "numero"
                },
                {
                    "n": "Ejecución de recursos",
                    "t": "numero"
                },
                {
                    "n": "Gobierno abierto",
                    "t": "numero"
                },
                {
                    "n": "Ordenamiento territorial",
                    "o": "Ordenamiento recursos",
                    "t": "numero"
                },
                {
                    "n": "Componente de gestión",
                    "t": "numero"
                },
                {
                    "n": "Educación",
                    "t": "numero"
                },
                {
                    "n": "Salud",
                    "t": "numero"
                },
                {
                    "n": "Servicios públicos",
                    "t": "numero"
                },
                {
                    "n": "Seguridad",
                    "t": "numero"
                },
                {
                    "n": "Componente de resultados",
                    "t": "numero"
                },
                {
                    "n": "MDM",
                    "o": "Medición de Desempeño Municipal",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "desempeno_fiscal",
            "nombre": "Índice de Desempeño Fiscal municipal (IDF)",
            "fuente": "DNP · Índice de Desempeño Fiscal (nueva metodología), 2020-2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "IDF Municipios",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "Código",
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
                    "n": "Categoría",
                    "o": "Categorías",
                    "t": "texto"
                },
                {
                    "n": "IDF",
                    "o": "Nuevo IDF",
                    "t": "numero"
                },
                {
                    "n": "IDF sin bonos",
                    "o": "Nuevo IDF (sin bonos)",
                    "t": "numero"
                },
                {
                    "n": "Rango",
                    "t": "texto"
                },
                {
                    "n": "Orden rango",
                    "o": "Cod Rango",
                    "t": "numero"
                },
                {
                    "n": "Dependencia de transferencias",
                    "o": "Dependencia de las Transferencias",
                    "t": "numero"
                },
                {
                    "n": "Relevancia FBK fijo",
                    "t": "numero"
                },
                {
                    "n": "Endeudamiento",
                    "o": "Endeudamiento (Total)",
                    "t": "numero"
                },
                {
                    "n": "Ahorro corriente",
                    "o": "Ahorro Corriente",
                    "t": "numero"
                },
                {
                    "n": "Balance primario",
                    "o": "Balance Primario",
                    "t": "numero"
                },
                {
                    "n": "Capacidad de programación y recaudo",
                    "o": "Capacidad de programación y recaudo de ingresos",
                    "t": "numero"
                },
                {
                    "n": "Capacidad de ejecución de inversión",
                    "o": "Capacidad de Ejecución de Inversión",
                    "t": "numero"
                },
                {
                    "n": "Holgura Ley 617",
                    "o": "Holgura",
                    "t": "numero"
                },
                {
                    "n": "Tipología",
                    "t": "texto"
                },
                {
                    "n": "Puesto nacional",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "idf_comparacion",
            "nombre": "IDF 2025: indicadores de Boyacá y Colombia",
            "fuente": "DNP · Visor IDF Municipios, vigencia 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Boyacá vs Colombia",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Indicador",
                    "t": "texto"
                },
                {
                    "n": "Ámbito",
                    "t": "texto"
                },
                {
                    "n": "Valor",
                    "t": "numero"
                },
                {
                    "n": "Orden",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "idf_rangos",
            "nombre": "IDF 2025: municipios por rango, Boyacá y Colombia",
            "fuente": "DNP · Visor IDF Municipios, vigencia 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Rangos 2025",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Rango",
                    "t": "texto"
                },
                {
                    "n": "Ámbito",
                    "t": "texto"
                },
                {
                    "n": "Porcentaje",
                    "t": "numero"
                },
                {
                    "n": "Municipios",
                    "t": "numero"
                },
                {
                    "n": "Orden",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "idf_tipologia",
            "nombre": "IDF 2025 por tipología, Boyacá y Colombia",
            "fuente": "DNP · Visor IDF Municipios, vigencia 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Tipología 2025",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Tipología",
                    "t": "texto"
                },
                {
                    "n": "Ámbito",
                    "t": "texto"
                },
                {
                    "n": "IDF promedio",
                    "t": "numero"
                },
                {
                    "n": "Municipios",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "ingresos_municipales",
            "nombre": "Ingresos de los municipios",
            "fuente": "DNP · Consolidador de Información Fiscal y Financiera Territorial (CIFFIT)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Ingresos totales Mun",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "Código Municipio",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Entidad",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "t": "texto"
                },
                {
                    "n": "Ingresos totales",
                    "o": "Ingresos Totales",
                    "t": "numero"
                },
                {
                    "n": "Ingresos corrientes",
                    "o": "Ingresos Corrientes",
                    "t": "numero"
                },
                {
                    "n": "Ingresos tributarios",
                    "t": "numero"
                },
                {
                    "n": "Predial",
                    "t": "numero"
                },
                {
                    "n": "Industria y comercio",
                    "t": "numero"
                },
                {
                    "n": "Sobretasa a la gasolina",
                    "t": "numero"
                },
                {
                    "n": "Otros ingresos tributarios",
                    "t": "numero"
                },
                {
                    "n": "Ingresos no tributarios",
                    "o": "Ingresos No Tributarios",
                    "t": "numero"
                },
                {
                    "n": "Transferencias corrientes",
                    "t": "numero"
                },
                {
                    "n": "Ingresos de capital",
                    "o": "Ingresos de Capital",
                    "t": "numero"
                },
                {
                    "n": "Regalías",
                    "t": "numero"
                },
                {
                    "n": "Transferencias nacionales",
                    "t": "numero"
                },
                {
                    "n": "Cofinanciación",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "gastos_municipales",
            "nombre": "Gastos de los municipios",
            "fuente": "DNP · Consolidador de Información Fiscal y Financiera Territorial (CIFFIT)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Gastos Funcionamiento Mun",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Código DANE",
                    "o": "Código Municipio",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "o": "Entidad",
                    "t": "texto"
                },
                {
                    "n": "Provincia",
                    "o": "Provincias",
                    "t": "texto"
                },
                {
                    "n": "Gastos totales",
                    "o": "GASTOS TOTALES",
                    "t": "numero"
                },
                {
                    "n": "Gastos corrientes",
                    "o": "Gastos Corrientes",
                    "t": "numero"
                },
                {
                    "n": "Gastos de funcionamiento",
                    "t": "numero"
                },
                {
                    "n": "Servicios personales",
                    "t": "numero"
                },
                {
                    "n": "Gastos generales",
                    "t": "numero"
                },
                {
                    "n": "Transferencias pagadas",
                    "t": "numero"
                },
                {
                    "n": "Intereses de la deuda",
                    "o": "Intereses de la deuda pública",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pib_departamental",
            "nombre": "Producto Interno Bruto departamental",
            "fuente": "DANE · Cuentas nacionales departamentales (base 2015)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "PIB",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Medición",
                    "o": "Categoría",
                    "t": "texto",
                    "valores": {
                        "Producto Interno Bruto - PIB a precios corrientes": "PIB a precios corrientes",
                        "Producto Interno Bruto - PIB a precios constantes": "PIB a precios constantes",
                        "Producto Interno Bruto - PIB por habitante": "PIB por habitante"
                    }
                },
                {
                    "n": "Unidad",
                    "o": "Subcategoría",
                    "t": "texto"
                },
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Valor",
                    "o": "PIB",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "pib_actividad",
            "nombre": "PIB por actividad económica",
            "fuente": "DANE · Cuentas nacionales departamentales, series encadenadas de volumen (año de referencia 2015)",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "PIB POR ACTIVIDAD ECO",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Actividad económica",
                    "o": "ACTIVIDADES ECONÓMICAS",
                    "t": "texto",
                    "valores": {
                        "Actividades artísticas": "Artes, entretenimiento y otros servicios",
                        "Actividades financieras": "Financieras y de seguros",
                        "Actividades inmobiliarias": "Inmobiliarias",
                        "Actividades profesionales": "Profesionales, científicas y técnicas",
                        "Administración pública": "Administración pública, educación y salud",
                        "Agricultura": "Agropecuario, silvicultura y pesca",
                        "Comercio al por mayor": "Comercio, transporte, alojamiento y comida",
                        "Explotación de minas": "Minas y canteras",
                        "Industrias manufactureras": "Industria manufacturera",
                        "PIB DEPARTAMENTAL": "PIB departamental",
                        "Suministro de electricidad": "Electricidad, gas y agua",
                        "Valor agregado bruto": "Valor agregado bruto"
                    }
                },
                {
                    "n": "Departamento",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Valor",
                    "o": "PIB",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        },
        {
            "slug": "idc",
            "nombre": "Índice Departamental de Competitividad (IDC)",
            "fuente": "Consejo Privado de Competitividad · Universidad del Rosario, IDC",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "IDC- CONSOLIDADO",
                "libro": "BASE DX OBS ECONÓMICO.xlsx"
            },
            "columnas": [
                {
                    "n": "Departamento",
                    "o": "Dpto",
                    "t": "texto"
                },
                {
                    "n": "Año",
                    "t": "anio"
                },
                {
                    "n": "Factor",
                    "o": "Nombre factor",
                    "t": "texto"
                },
                {
                    "n": "Pilar",
                    "t": "texto"
                },
                {
                    "n": "Subpilar",
                    "o": "Nombre subpilar",
                    "t": "texto"
                },
                {
                    "n": "Código",
                    "o": "Codigo",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "o": "Nombre",
                    "t": "texto"
                },
                {
                    "n": "Puntaje",
                    "o": "Valor",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 21:46:32",
            "frecuencia_h": 0
        }
    ],
    "categorias": [
        {
            "nombre": "Pobreza",
            "slug": "pobreza",
            "icono": "fa-hand-holding-dollar",
            "descripcion": "Pobreza monetaria y multidimensional de Boyacá frente a la región Centro Oriente.",
            "paginas": [
                {
                    "titulo": "Pobreza monetaria",
                    "slug": "monetaria",
                    "descripcion": "Incidencia, brecha, Gini, ingreso per cápita y líneas de pobreza. Seleccione el indicador para cambiar todas las gráficas.",
                    "nota_fuente": "DANE · GEIH. Los indicadores en porcentaje se comparan en puntos porcentuales (pp).",
                    "filtros": [
                        {
                            "col": "Indicador",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "Incidencia de la Pobreza Monetaria"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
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
                            "ds": "pob_monetaria",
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
                                "dec": 1
                            },
                            "ancho": 3,
                            "unidad_col": "Unidad",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Cundinamarca",
                            "ds": "pob_monetaria",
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
                                        "Cundinamarca"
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
                            "ancho": 3,
                            "unidad_col": "Unidad",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Santander",
                            "ds": "pob_monetaria",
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
                                        "Santander"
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
                            "ancho": 3,
                            "unidad_col": "Unidad",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Norte de Santander",
                            "ds": "pob_monetaria",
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
                                        "Norte de Santander"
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
                            "ancho": 3,
                            "unidad_col": "Unidad",
                            "mejor": "menor"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "pob_monetaria",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 8,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Comparación en el último año",
                            "ds": "pob_monetaria",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "ultimo": "Año",
                            "orden": "desc",
                            "unidad_col": "Unidad",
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
                            "ds": "pob_monetaria",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Pobreza monetaria según sexo",
                    "slug": "monetaria-sexo",
                    "descripcion": "Incidencia de la pobreza monetaria y la pobreza extrema en hombres y mujeres.",
                    "nota_fuente": "DANE · GEIH, pobreza monetaria según sexo de la persona.",
                    "filtros": [
                        {
                            "col": "Indicador",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Incidencia de la pobreza monetaria"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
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
                            "titulo": "Mujeres en Boyacá",
                            "ds": "pob_monetaria_sexo",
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
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Mujer"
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
                            "mejor": "menor",
                            "ancho": 3
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Hombres en Boyacá",
                            "ds": "pob_monetaria_sexo",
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
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Hombre"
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
                            "mejor": "menor",
                            "ancho": 3
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Boyacá: mujeres y hombres",
                            "ds": "pob_monetaria_sexo",
                            "x": "Año",
                            "serie": "Sexo",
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
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "s"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Comparación por departamento y sexo",
                            "ds": "pob_monetaria_sexo",
                            "x": "Año",
                            "serie": "Sexo",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        }
                    ]
                },
                {
                    "titulo": "Pobreza multidimensional",
                    "slug": "multidimensional",
                    "descripcion": "Porcentaje de hogares con cada privación del IPM, en cabeceras y en centros poblados y rural disperso.",
                    "nota_fuente": "DANE · IPM. 2020: operación afectada por la pandemia; 2021: cambio en el marco muestral.",
                    "filtros": [
                        {
                            "col": "Privación",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "Trabajo informal"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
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
                            "titulo": "Boyacá · total",
                            "ds": "pob_multidimensional",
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
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "mejor": "menor",
                            "ancho": 4
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · cabeceras",
                            "ds": "pob_multidimensional",
                            "medidas": [
                                {
                                    "col": "Cabeceras",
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
                            "mejor": "menor",
                            "ancho": 4
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Boyacá · rural",
                            "ds": "pob_multidimensional",
                            "subtitulo": "Centros poblados y rural disperso",
                            "medidas": [
                                {
                                    "col": "Centros poblados y rural disperso",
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
                            "mejor": "menor",
                            "ancho": 4
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Cabeceras frente a zona rural, por departamento",
                            "ds": "pob_multidimensional",
                            "x": "Año",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Cabeceras",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Centros poblados y rural disperso",
                                    "agg": "suma",
                                    "nombre": "Rural"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Total por año y departamento",
                            "ds": "pob_multidimensional",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Total",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 8
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Privaciones de Boyacá en el último año",
                            "ds": "pob_multidimensional",
                            "x": "Privación",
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
                                "Privación",
                                "Departamento"
                            ],
                            "ultimo": "Año",
                            "orden": "desc",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 4,
                            "alto": "l",
                            "nota": "Muestra todas las privaciones; el resaltado es la seleccionada.",
                            "resaltar_filtro": "Privación"
                        }
                    ]
                },
                {
                    "titulo": "Pobreza multidimensional según sexo",
                    "slug": "multidimensional-sexo",
                    "descripcion": "Incidencia del IPM según el sexo de la persona y del jefe de hogar.",
                    "nota_fuente": "DANE · IPM según sexo.",
                    "filtros": [
                        {
                            "col": "Indicador",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Departamento",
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
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Mujeres en Boyacá",
                            "ds": "pob_multidimensional_sexo",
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
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Mujer"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Sexo"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "mejor": "menor",
                            "ancho": 3
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Hombres en Boyacá",
                            "ds": "pob_multidimensional_sexo",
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
                                },
                                {
                                    "col": "Sexo",
                                    "val": [
                                        "Hombre"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Sexo"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "mejor": "menor",
                            "ancho": 3
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Boyacá: mujeres y hombres",
                            "ds": "pob_multidimensional_sexo",
                            "x": "Año",
                            "serie": "Sexo",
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
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 6,
                            "alto": "s"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Comparación por departamento y sexo",
                            "ds": "pob_multidimensional_sexo",
                            "x": "Año",
                            "serie": "Sexo",
                            "dividir": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 12
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Turismo",
            "slug": "turismo",
            "icono": "fa-plane-departure",
            "descripcion": "Perfil, motivos y satisfacción de los visitantes atendidos en los puntos de información turística.",
            "paginas": [
                {
                    "titulo": "Perfil del visitante",
                    "slug": "perfil",
                    "descripcion": "Quién nos visita, de dónde viene y a qué municipios llega. Haga clic en una barra para filtrar el resto del tablero.",
                    "nota_fuente": "Encuesta en puntos de información turística de Boyacá. Una fila = una encuesta; «viajeros» suma el grupo de viaje declarado.",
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
                            "col": "País de procedencia",
                            "tipo": "lista",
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
                            "ds": "turismo",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo"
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "titulo": "Municipio de destino principal",
                            "ds": "turismo",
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
                            "tipo": "mapa",
                            "titulo": "Destinos en el mapa de Boyacá",
                            "ds": "turismo",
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
                            "titulo": "País de procedencia",
                            "ds": "turismo",
                            "x": "País de procedencia",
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
                            "tipo": "barras",
                            "titulo": "Ciudad de procedencia",
                            "ds": "turismo",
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
                            "tipo": "dona",
                            "titulo": "Sexo del encuestado",
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Viaje y satisfacción",
                    "slug": "viaje",
                    "descripcion": "Motivo del viaje, alojamiento, transporte, presupuesto y satisfacción.",
                    "nota_fuente": "Encuesta en puntos de información turística de Boyacá.",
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
                            "col": "País de procedencia",
                            "tipo": "lista",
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
                            "ds": "turismo",
                            "medidas": [
                                {
                                    "col": "Año",
                                    "agg": "conteo"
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "ds": "turismo",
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
                            "tipo": "lineas",
                            "titulo": "Encuestas por mes",
                            "ds": "turismo",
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
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Agropecuario",
            "slug": "agropecuario",
            "icono": "fa-tractor",
            "descripcion": "Producción agrícola por cultivo y municipio, inventario y predios pecuarios y sacrificio de ganado.",
            "paginas": [
                {
                    "titulo": "Producción agrícola",
                    "slug": "agricola",
                    "descripcion": "Área sembrada, área cosechada y producción por cultivo, municipio y provincia.",
                    "nota_fuente": "UPRA · Evaluaciones Agropecuarias Municipales. El rendimiento es la producción dividida por el área cosechada.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "ultimo"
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
                            "col": "Grupo de cultivo",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Cultivo",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Producción",
                            "ds": "agricola",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 3,
                            "icono": "fa-wheat-awn"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Área sembrada",
                            "ds": "agricola",
                            "medidas": [
                                {
                                    "col": "Área sembrada (ha)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " ha"
                            },
                            "ancho": 3,
                            "icono": "fa-seedling"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Área cosechada",
                            "ds": "agricola",
                            "medidas": [
                                {
                                    "col": "Área cosechada (ha)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " ha"
                            },
                            "ancho": 3,
                            "icono": "fa-basket-shopping"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Rendimiento",
                            "ds": "agricola",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "razon",
                                    "nombre": "Rendimiento",
                                    "div": "Área cosechada (ha)"
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " t/ha"
                            },
                            "ancho": 3,
                            "icono": "fa-gauge-high"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Producción por municipio",
                            "ds": "agricola",
                            "x": "Código DANE municipio",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Producción por cultivo",
                            "ds": "agricola",
                            "x": "Cultivo",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Área sembrada y cosechada por cultivo",
                            "ds": "agricola",
                            "x": "Cultivo",
                            "medidas": [
                                {
                                    "col": "Área sembrada (ha)",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Área cosechada (ha)",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 12,
                            "formato": {
                                "dec": 0,
                                "suf": " ha"
                            },
                            "ancho": 8
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Producción por ciclo del cultivo",
                            "ds": "agricola",
                            "x": "Ciclo del cultivo",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Producción por provincia",
                            "ds": "agricola",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Producción por año",
                            "ds": "agricola",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 6
                        }
                    ]
                },
                {
                    "titulo": "Cultivos por municipio",
                    "slug": "cultivos-municipio",
                    "descripcion": "Tabla detallada: seleccione un municipio para ver todos sus cultivos.",
                    "nota_fuente": "UPRA · Evaluaciones Agropecuarias Municipales.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "ultimo"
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
                            "multiple": false,
                            "defecto": "Tunja"
                        },
                        {
                            "col": "Grupo de cultivo",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "columnas",
                            "titulo": "Producción por cultivo en el municipio",
                            "ds": "agricola",
                            "x": "Cultivo",
                            "medidas": [
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 20,
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Detalle por cultivo",
                            "ds": "agricola",
                            "columnas": [
                                "Municipio",
                                "Cultivo",
                                "Grupo de cultivo"
                            ],
                            "medidas": [
                                {
                                    "col": "Área sembrada (ha)",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Área cosechada (ha)",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Producción (t)",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Producción (t)",
                                    "agg": "razon",
                                    "nombre": "Rendimiento (t/ha)",
                                    "div": "Área cosechada (ha)"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Inventario pecuario",
                    "slug": "inventario-pecuario",
                    "descripcion": "Número de animales por especie, categoría, municipio y provincia.",
                    "nota_fuente": "ICA · Censo pecuario nacional.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Especie",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Bovinos"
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
                            "titulo": "Animales",
                            "ds": "pecuario_inventario",
                            "medidas": [
                                {
                                    "col": "Animales",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-cow"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con registro",
                            "ds": "pecuario_inventario",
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
                            "titulo": "Promedio por municipio",
                            "ds": "pecuario_inventario",
                            "medidas": [
                                {
                                    "col": "Animales",
                                    "agg": "suma_por",
                                    "por": [
                                        "Municipio"
                                    ],
                                    "promediar": true
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Animales por municipio",
                            "ds": "pecuario_inventario",
                            "x": "Código DANE municipio",
                            "medidas": [
                                {
                                    "col": "Animales",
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
                            "titulo": "Municipios con más animales",
                            "ds": "pecuario_inventario",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Animales",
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
                            "tipo": "barras",
                            "titulo": "Por categoría",
                            "ds": "pecuario_inventario",
                            "x": "Categoría",
                            "medidas": [
                                {
                                    "col": "Animales",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 12,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por provincia",
                            "ds": "pecuario_inventario",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Animales",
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
                            "tipo": "columnas",
                            "titulo": "Evolución anual",
                            "ds": "pecuario_inventario",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Animales",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Predios pecuarios",
                    "slug": "predios-pecuarios",
                    "descripcion": "Fincas y granjas con producción pecuaria por tipo de predio.",
                    "nota_fuente": "ICA · Censo pecuario nacional.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Tipo de predio",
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
                            "titulo": "Predios",
                            "ds": "pecuario_predios",
                            "medidas": [
                                {
                                    "col": "Predios",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "icono": "fa-house-flag"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con predios",
                            "ds": "pecuario_predios",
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
                            "titulo": "Por tipo de predio",
                            "ds": "pecuario_predios",
                            "x": "Tipo de predio",
                            "medidas": [
                                {
                                    "col": "Predios",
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
                            "titulo": "Municipios con más predios",
                            "ds": "pecuario_predios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Predios",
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
                            "tipo": "barras",
                            "titulo": "Por provincia",
                            "ds": "pecuario_predios",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Predios",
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
                            "titulo": "Predios por municipio",
                            "ds": "pecuario_predios",
                            "x": "Código DANE municipio",
                            "medidas": [
                                {
                                    "col": "Predios",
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
                    "titulo": "Sacrificio de ganado bovino",
                    "slug": "sacrificio-bovino",
                    "descripcion": "Cabezas de ganado bovino sacrificadas por mes, municipio y provincia.",
                    "nota_fuente": "DANE · Encuesta de Sacrificio de Ganado (ESAG).",
                    "filtros": [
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
                            "titulo": "Cabezas sacrificadas",
                            "ds": "sacrificio_bovino",
                            "medidas": [
                                {
                                    "col": "Cabezas",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "comparar": "Año",
                            "ancho": 4,
                            "icono": "fa-cow"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Promedio mensual",
                            "ds": "sacrificio_bovino",
                            "medidas": [
                                {
                                    "col": "Cabezas",
                                    "agg": "suma_por",
                                    "por": [
                                        "Año",
                                        "Mes (número)"
                                    ],
                                    "promediar": true
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-calendar-days"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios con plantas",
                            "ds": "sacrificio_bovino",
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
                            "icono": "fa-industry"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Sacrificio por mes",
                            "ds": "sacrificio_bovino",
                            "x": "Mes",
                            "serie": "Año",
                            "medidas": [
                                {
                                    "col": "Cabezas",
                                    "agg": "suma"
                                }
                            ],
                            "orden_col": "Mes (número)",
                            "ignorar": [
                                "Mes"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por municipio",
                            "ds": "sacrificio_bovino",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Cabezas",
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
                            "titulo": "Por provincia",
                            "ds": "sacrificio_bovino",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Cabezas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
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
            "nombre": "Encuesta de calidad de vida",
            "slug": "calidad-de-vida",
            "icono": "fa-house-user",
            "descripcion": "Resultados de la ECV del DANE para Boyacá, la región y el total nacional, incluido el módulo campesino.",
            "paginas": [
                {
                    "titulo": "Calidad de vida",
                    "slug": "ecv",
                    "descripcion": "Elija una categoría y una pregunta; las gráficas muestran la distribución de respuestas y su evolución.",
                    "nota_fuente": "DANE · Encuesta Nacional de Calidad de Vida.",
                    "filtros": [
                        {
                            "col": "Categoría",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Pregunta",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Respuesta",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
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
                            "col": "Área",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Rango de edad",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "barras",
                            "titulo": "Distribución de respuestas",
                            "ds": "ecv",
                            "x": "Respuesta",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Respuesta"
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 7,
                            "alto": "l"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Evolución de la respuesta seleccionada",
                            "ds": "ecv",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 5,
                            "alto": "l"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Cabecera frente a zona rural",
                            "ds": "ecv",
                            "x": "Departamento",
                            "serie": "Área",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Área",
                                "Departamento"
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Población campesina",
                    "slug": "campesina",
                    "descripcion": "Módulo de hogares y personas que se identifican como campesinas.",
                    "nota_fuente": "DANE · ECV, módulo de población campesina.",
                    "filtros": [
                        {
                            "col": "Pregunta",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Respuesta",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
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
                            "col": "Sexo",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "primero"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "barras",
                            "titulo": "Distribución de respuestas",
                            "ds": "ecv_campesina",
                            "x": "Respuesta",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Respuesta"
                            ],
                            "orden_col": "Orden respuesta",
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 7,
                            "alto": "l"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Evolución de la respuesta seleccionada",
                            "ds": "ecv_campesina",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 5,
                            "alto": "l"
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla por departamento y año",
                            "ds": "ecv_campesina",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Variables macroeconómicas",
            "slug": "macroeconomia",
            "icono": "fa-chart-line",
            "descripcion": "PIB departamental, estructura productiva, competitividad y comercio exterior.",
            "paginas": [
                {
                    "titulo": "PIB departamental",
                    "slug": "pib",
                    "descripcion": "Producto Interno Bruto a precios corrientes, constantes y por habitante. Elija la medición y la unidad.",
                    "nota_fuente": "DANE · Cuentas nacionales departamentales. Los últimos años son provisionales o preliminares.",
                    "filtros": [
                        {
                            "col": "Medición",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "PIB a precios corrientes"
                        },
                        {
                            "col": "Unidad",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "primero"
                        },
                        {
                            "col": "Departamento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": [
                                "Boyacá",
                                "Cundinamarca",
                                "Santander",
                                "Norte de Santander"
                            ]
                        },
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
                            "titulo": "Boyacá",
                            "ds": "pib_departamental",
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
                                "dec": 1
                            },
                            "ancho": 4,
                            "unidad_col": "Unidad",
                            "mejor": "mayor"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Participación de Boyacá en el PIB nacional",
                            "ds": "pib_departamental",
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
                                },
                                {
                                    "col": "Medición",
                                    "val": [
                                        "PIB a precios corrientes"
                                    ]
                                },
                                {
                                    "col": "Unidad",
                                    "val": [
                                        "Participación porcentual del producto interno bruto"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Medición",
                                "Unidad"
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
                            "tipo": "kpi",
                            "titulo": "PIB por habitante en Boyacá",
                            "ds": "pib_departamental",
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
                                },
                                {
                                    "col": "Medición",
                                    "val": [
                                        "PIB por habitante"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Medición",
                                "Unidad"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$"
                            },
                            "ancho": 4,
                            "icono": "fa-user"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución por departamento",
                            "ds": "pib_departamental",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 8,
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ranking nacional en el último año",
                            "ds": "pib_departamental",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Departamento",
                                    "excluir": [
                                        "Total Nacional"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento"
                            ],
                            "ultimo": "Año",
                            "orden": "desc",
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 4,
                            "alto": "xl",
                            "resaltar": "Boyacá"
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Tabla de valores",
                            "ds": "pib_departamental",
                            "filas": "Departamento",
                            "columnas_pivot": "Año",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "PIB por actividad económica",
                    "slug": "pib-actividad",
                    "descripcion": "Qué actividades generan el valor agregado del departamento (miles de millones de pesos, volumen encadenado 2015).",
                    "nota_fuente": "DANE · Cuentas nacionales departamentales por actividad, series encadenadas de volumen con año de referencia 2015.",
                    "filtros": [
                        {
                            "col": "Departamento",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "Boyacá"
                        },
                        {
                            "col": "Año",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Actividad económica",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "PIB departamental",
                            "ds": "pib_actividad",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actividad económica",
                                    "val": [
                                        "PIB departamental"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Actividad económica"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "suf": " mil M"
                            },
                            "mejor": "mayor",
                            "ancho": 6,
                            "icono": "fa-sack-dollar"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Minas y canteras",
                            "ds": "pib_actividad",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actividad económica",
                                    "val": [
                                        "Minas y canteras"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Actividad económica"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "suf": " mil M"
                            },
                            "mejor": "mayor",
                            "ancho": 6,
                            "icono": "fa-gem"
                        },
                        {
                            "tipo": "treemap",
                            "titulo": "Composición del valor agregado",
                            "ds": "pib_actividad",
                            "x": "Actividad económica",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actividad económica",
                                    "excluir": [
                                        "PIB departamental",
                                        "Valor agregado bruto",
                                        "Impuestos"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " mil M"
                            },
                            "ancho": 7,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Valor agregado por actividad",
                            "ds": "pib_actividad",
                            "x": "Actividad económica",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actividad económica",
                                    "excluir": [
                                        "PIB departamental",
                                        "Valor agregado bruto",
                                        "Impuestos"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0,
                                "suf": " mil M"
                            },
                            "ancho": 5,
                            "alto": "l"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución de las principales actividades",
                            "ds": "pib_actividad",
                            "x": "Año",
                            "serie": "Actividad económica",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actividad económica",
                                    "excluir": [
                                        "PIB departamental",
                                        "Valor agregado bruto",
                                        "Impuestos"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "top_series": 6,
                            "formato": {
                                "dec": 0,
                                "suf": " mil M"
                            },
                            "ancho": 12
                        }
                    ]
                },
                {
                    "titulo": "Competitividad (IDC)",
                    "slug": "competitividad",
                    "descripcion": "Puntaje de 0 a 10 del Índice Departamental de Competitividad por pilar, frente a los departamentos vecinos.",
                    "nota_fuente": "Consejo Privado de Competitividad · Universidad del Rosario. Puntajes de 0 a 10 (mayor es mejor).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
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
                            "col": "Factor",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Puntaje general de Boyacá",
                            "ds": "idc",
                            "medidas": [
                                {
                                    "col": "Puntaje",
                                    "agg": "promedio"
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
                                    "col": "Código",
                                    "val": [
                                        "IDC"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Departamento",
                                "Factor"
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 2,
                                "suf": " / 10"
                            },
                            "mejor": "mayor",
                            "ancho": 4,
                            "icono": "fa-trophy"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Puntaje general por departamento",
                            "ds": "idc",
                            "x": "Departamento",
                            "medidas": [
                                {
                                    "col": "Puntaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Código",
                                    "val": [
                                        "IDC"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Factor"
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 8,
                            "alto": "s",
                            "resaltar": "Boyacá",
                            "etiquetas": true
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Puntaje por pilar",
                            "ds": "idc",
                            "x": "Indicador",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Puntaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Código",
                                    "val": [
                                        "INS",
                                        "INF",
                                        "TIC",
                                        "AMB",
                                        "SAL",
                                        "EDU",
                                        "EDS",
                                        "NEG",
                                        "LAB",
                                        "FIN",
                                        "TAM",
                                        "SOF",
                                        "INN"
                                    ]
                                }
                            ],
                            "orden_col": "Pilar",
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 12,
                            "alto": "l"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Evolución del puntaje general",
                            "ds": "idc",
                            "x": "Año",
                            "serie": "Departamento",
                            "medidas": [
                                {
                                    "col": "Puntaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Código",
                                    "val": [
                                        "IDC"
                                    ]
                                }
                            ],
                            "ignorar": [
                                "Año",
                                "Factor"
                            ],
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 12,
                            "resaltar": "Boyacá"
                        }
                    ]
                },
                {
                    "titulo": "Comercio exterior de Colombia",
                    "slug": "balanza-comercial",
                    "descripcion": "Exportaciones, importaciones y balanza comercial del país en millones de dólares FOB.",
                    "nota_fuente": "DANE · DIAN. El último año puede ser parcial (corte del mes más reciente).",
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
                            "titulo": "Exportaciones",
                            "ds": "balanza_comercial",
                            "medidas": [
                                {
                                    "col": "Exportaciones",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "US$ ",
                                "suf": " M"
                            },
                            "mejor": "mayor",
                            "ancho": 4,
                            "icono": "fa-ship"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Importaciones",
                            "ds": "balanza_comercial",
                            "medidas": [
                                {
                                    "col": "Importaciones",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "US$ ",
                                "suf": " M"
                            },
                            "ancho": 4,
                            "icono": "fa-truck-ramp-box"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Balanza comercial",
                            "ds": "balanza_comercial",
                            "medidas": [
                                {
                                    "col": "Balanza",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "US$ ",
                                "suf": " M"
                            },
                            "mejor": "mayor",
                            "ancho": 4,
                            "icono": "fa-scale-unbalanced"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Exportaciones e importaciones",
                            "ds": "balanza_comercial",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Exportaciones",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Importaciones",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Balanza comercial",
                            "ds": "balanza_comercial",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Balanza",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "s",
                            "signo": true
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Minas y energía",
            "slug": "minas",
            "icono": "fa-helmet-safety",
            "descripcion": "Producción de minerales e hidrocarburos, accidentalidad minera y comercio exterior de minerales.",
            "paginas": [
                {
                    "titulo": "Producción de minerales",
                    "slug": "minerales",
                    "descripcion": "Producción reportada por mineral y municipio. Cada grupo de mineral tiene su propia unidad.",
                    "nota_fuente": "Agencia Nacional de Minería. Las unidades (toneladas, m³ o quilates) dependen del mineral.",
                    "filtros": [
                        {
                            "col": "Grupo de mineral",
                            "tipo": "lista",
                            "multiple": false,
                            "defecto": "CARBON"
                        },
                        {
                            "col": "Mineral",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "ultimo"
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
                            "titulo": "Producción",
                            "ds": "minerales_produccion",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma"
                                }
                            ],
                            "unidad_col": "Unidad",
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-gem"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios productores",
                            "ds": "minerales_produccion",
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
                            "titulo": "Minerales reportados",
                            "ds": "minerales_produccion",
                            "medidas": [
                                {
                                    "col": "Mineral",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-cubes"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Producción por municipio",
                            "ds": "minerales_produccion",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma"
                                }
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con mayor producción",
                            "ds": "minerales_produccion",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Producción por mineral",
                            "ds": "minerales_produccion",
                            "x": "Mineral",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Producción por año",
                            "ds": "minerales_produccion",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "unidad_col": "Unidad",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "nota": "El último año puede estar incompleto."
                        }
                    ]
                },
                {
                    "titulo": "Producción de hidrocarburos",
                    "slug": "hidrocarburos",
                    "descripcion": "Producción fiscalizada de petróleo y gas por campo, operadora y municipio (promedio diario del mes).",
                    "nota_fuente": "ANH · Ministerio de Minas y Energía. Las cifras son promedios diarios: el total departamental del mes es la suma de los campos, y el valor anual es el promedio de los meses.",
                    "filtros": [
                        {
                            "col": "Producto",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "Petróleo (barriles por día)"
                        },
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "ultimo"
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
                            "col": "Operadora",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Campo",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Producción diaria promedio",
                            "ds": "hidrocarburos_produccion",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma_por",
                                    "por": [
                                        "Periodo"
                                    ],
                                    "promediar": true
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "mejor": "mayor",
                            "ancho": 4,
                            "icono": "fa-oil-well"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Campos en producción",
                            "ds": "hidrocarburos_produccion",
                            "medidas": [
                                {
                                    "col": "Campo",
                                    "agg": "distintos"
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
                            "titulo": "Operadoras",
                            "ds": "hidrocarburos_produccion",
                            "medidas": [
                                {
                                    "col": "Operadora",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-building"
                        },
                        {
                            "tipo": "area",
                            "titulo": "Producción mensual",
                            "ds": "hidrocarburos_produccion",
                            "x": "Periodo",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por campo",
                            "ds": "hidrocarburos_produccion",
                            "x": "Campo",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma_por",
                                    "por": [
                                        "Periodo"
                                    ],
                                    "promediar": true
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
                            "titulo": "Por operadora",
                            "ds": "hidrocarburos_produccion",
                            "x": "Operadora",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma_por",
                                    "por": [
                                        "Periodo"
                                    ],
                                    "promediar": true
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
                            "titulo": "Por municipio",
                            "ds": "hidrocarburos_produccion",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma_por",
                                    "por": [
                                        "Periodo"
                                    ],
                                    "promediar": true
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
                            "titulo": "Por contrato",
                            "ds": "hidrocarburos_produccion",
                            "x": "Contrato",
                            "medidas": [
                                {
                                    "col": "Producción",
                                    "agg": "suma_por",
                                    "por": [
                                        "Periodo"
                                    ],
                                    "promediar": true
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
                    "titulo": "Accidentalidad minera",
                    "slug": "accidentalidad",
                    "descripcion": "Emergencias mineras atendidas, personas afectadas y tipo de accidente.",
                    "nota_fuente": "ANM · Grupo de Seguridad y Salvamento Minero. No se publican nombres de personas, minas ni titulares.",
                    "filtros": [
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
                        },
                        {
                            "col": "Mineral",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de accidente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Método de explotación",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Emergencias",
                            "ds": "accidentalidad_minera",
                            "medidas": [
                                {
                                    "col": "Emergencias",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-triangle-exclamation"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Personas involucradas",
                            "ds": "accidentalidad_minera",
                            "medidas": [
                                {
                                    "col": "Personas involucradas",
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
                            "titulo": "Heridos",
                            "ds": "accidentalidad_minera",
                            "medidas": [
                                {
                                    "col": "Heridos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-user-injured"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Fallecidos",
                            "ds": "accidentalidad_minera",
                            "medidas": [
                                {
                                    "col": "Fallecidos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-ribbon"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Emergencias por año y mineral",
                            "ds": "accidentalidad_minera",
                            "x": "Año",
                            "serie": "Mineral",
                            "medidas": [
                                {
                                    "col": "Emergencias",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "apilar": true,
                            "top_series": 5,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 8
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Clase de accidente",
                            "ds": "accidentalidad_minera",
                            "x": "Clase de accidente",
                            "medidas": [
                                {
                                    "col": "Emergencias",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Emergencias por municipio",
                            "ds": "accidentalidad_minera",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Emergencias",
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
                            "titulo": "Tipo de accidente",
                            "ds": "accidentalidad_minera",
                            "x": "Tipo de accidente",
                            "medidas": [
                                {
                                    "col": "Emergencias",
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
                            "tipo": "dona",
                            "titulo": "Método de explotación",
                            "ds": "accidentalidad_minera",
                            "x": "Método de explotación",
                            "medidas": [
                                {
                                    "col": "Emergencias",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Estado jurídico de la mina",
                            "ds": "accidentalidad_minera",
                            "x": "Estado jurídico",
                            "medidas": [
                                {
                                    "col": "Emergencias",
                                    "agg": "suma"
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
                            "titulo": "Por provincia",
                            "ds": "accidentalidad_minera",
                            "x": "Provincia",
                            "medidas": [
                                {
                                    "col": "Emergencias",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        }
                    ]
                },
                {
                    "titulo": "Exportaciones mineras",
                    "slug": "exportaciones",
                    "descripcion": "Valor FOB de las exportaciones de esmeraldas, arenas, arcillas y otros minerales de Boyacá.",
                    "nota_fuente": "DANE · DIAN. FOB: valor de la mercancía puesta a bordo en el puerto de salida.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Producto",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "País de destino",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Valor FOB",
                            "ds": "exportaciones_mineras",
                            "medidas": [
                                {
                                    "col": "FOB (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 4,
                            "icono": "fa-dollar-sign"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Valor FOB en pesos",
                            "ds": "exportaciones_mineras",
                            "medidas": [
                                {
                                    "col": "FOB (pesos)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "compacto": true
                            },
                            "ancho": 4,
                            "icono": "fa-coins"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Países de destino",
                            "ds": "exportaciones_mineras",
                            "medidas": [
                                {
                                    "col": "País de destino",
                                    "agg": "distintos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-earth-americas"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "País de destino",
                            "ds": "exportaciones_mineras",
                            "x": "País de destino",
                            "serie": "Producto",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "FOB (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 7,
                            "alto": "l"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por producto",
                            "ds": "exportaciones_mineras",
                            "x": "Producto",
                            "medidas": [
                                {
                                    "col": "FOB (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 5,
                            "alto": "l"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Exportaciones por año",
                            "ds": "exportaciones_mineras",
                            "x": "Año",
                            "serie": "Producto",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "FOB (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 12,
                            "alto": "s"
                        }
                    ]
                },
                {
                    "titulo": "Importaciones de minerales",
                    "slug": "importaciones",
                    "descripcion": "Valor CIF y volumen de minerales importados con destino a Boyacá.",
                    "nota_fuente": "DANE · DIAN. CIF: valor de la mercancía con costo, seguro y flete.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Producto",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "País de origen",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Valor CIF",
                            "ds": "importaciones_mineras",
                            "medidas": [
                                {
                                    "col": "CIF (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 4,
                            "icono": "fa-dollar-sign"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Valor CIF en pesos",
                            "ds": "importaciones_mineras",
                            "medidas": [
                                {
                                    "col": "CIF (pesos)",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "compacto": true
                            },
                            "ancho": 4,
                            "icono": "fa-coins"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Toneladas importadas",
                            "ds": "importaciones_mineras",
                            "medidas": [
                                {
                                    "col": "Kilos netos",
                                    "agg": "suma",
                                    "factor": 0.001
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "suf": " t"
                            },
                            "ancho": 4,
                            "icono": "fa-weight-hanging"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "País de origen",
                            "ds": "importaciones_mineras",
                            "x": "País de origen",
                            "serie": "Producto",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "CIF (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Importaciones por año",
                            "ds": "importaciones_mineras",
                            "x": "Año",
                            "serie": "Producto",
                            "apilar": true,
                            "medidas": [
                                {
                                    "col": "CIF (USD)",
                                    "agg": "suma"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "US$ "
                            },
                            "ancho": 6
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Política fiscal",
            "slug": "politica-fiscal",
            "icono": "fa-landmark",
            "descripcion": "Desempeño municipal y fiscal de los 123 municipios, y sus ingresos y gastos.",
            "paginas": [
                {
                    "titulo": "Desempeño municipal (MDM)",
                    "slug": "desempeno-municipal",
                    "descripcion": "Medición de Desempeño Municipal del DNP: gestión (cómo administra) y resultados (qué logra) de cada municipio.",
                    "nota_fuente": "DNP · Medición de Desempeño Municipal. Puntajes de 0 a 100 (mayor es mejor).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Grupo de capacidades",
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
                            "titulo": "MDM promedio",
                            "ds": "desempeno_municipal",
                            "medidas": [
                                {
                                    "col": "MDM",
                                    "agg": "promedio"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "mejor": "mayor",
                            "ancho": 3,
                            "icono": "fa-award"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Componente de gestión",
                            "ds": "desempeno_municipal",
                            "medidas": [
                                {
                                    "col": "Componente de gestión",
                                    "agg": "promedio"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "mejor": "mayor",
                            "ancho": 3,
                            "icono": "fa-gears"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Componente de resultados",
                            "ds": "desempeno_municipal",
                            "medidas": [
                                {
                                    "col": "Componente de resultados",
                                    "agg": "promedio"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "mejor": "mayor",
                            "ancho": 3,
                            "icono": "fa-bullseye"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios evaluados",
                            "ds": "desempeno_municipal",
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
                            "icono": "fa-city"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "MDM por municipio",
                            "ds": "desempeno_municipal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "MDM",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con mejor desempeño",
                            "ds": "desempeno_municipal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "MDM",
                                    "agg": "promedio"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Promedio por componente",
                            "ds": "desempeno_municipal",
                            "medidas": [
                                {
                                    "col": "Movilización de recursos",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Ejecución de recursos",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Gobierno abierto",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Ordenamiento territorial",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Educación",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Salud",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Servicios públicos",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Seguridad",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "MDM promedio por año",
                            "ds": "desempeno_municipal",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "MDM",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "etiquetas": true
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Puntajes por municipio",
                            "ds": "desempeno_municipal",
                            "columnas": [
                                "Municipio",
                                "Grupo de capacidades"
                            ],
                            "medidas": [
                                {
                                    "col": "MDM",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Componente de gestión",
                                    "agg": "promedio",
                                    "nombre": "Gestión"
                                },
                                {
                                    "col": "Componente de resultados",
                                    "agg": "promedio",
                                    "nombre": "Resultados"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Desempeño fiscal (IDF)",
                    "slug": "desempeno-fiscal",
                    "descripcion": "Índice de Desempeño Fiscal: sostenibilidad de las finanzas de cada municipio.",
                    "nota_fuente": "DNP · IDF, nueva metodología. Rangos: sostenible (≥80), solvente (70–80), vulnerable (60–70), riesgo (40–60), deterioro (<40).",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
                        },
                        {
                            "col": "Provincia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Rango",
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
                            "titulo": "IDF promedio",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 1
                            },
                            "mejor": "mayor",
                            "ancho": 4,
                            "icono": "fa-scale-balanced"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios en riesgo o deterioro",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Rango",
                                    "val": [
                                        "Riesgo (>=40 y <60)",
                                        "Deterioro (<40)"
                                    ]
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "mejor": "menor",
                            "ancho": 4,
                            "icono": "fa-triangle-exclamation"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios solventes o sostenibles",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Rango",
                                    "val": [
                                        "Solvente (>=70 y <80)",
                                        "Sostenible (>=80)"
                                    ]
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0
                            },
                            "mejor": "mayor",
                            "ancho": 4,
                            "icono": "fa-circle-check"
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "IDF por municipio",
                            "ds": "desempeno_fiscal",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Municipios por rango",
                            "ds": "desempeno_fiscal",
                            "x": "Rango",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos",
                                    "nombre": "Municipios"
                                }
                            ],
                            "orden_col": "Orden rango",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Promedio de los componentes",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "Capacidad de ejecución de inversión",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Capacidad de programación y recaudo",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "s",
                            "nota": "Componentes de gestión del IDF, puntaje de 0 a 100."
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "IDF promedio por año",
                            "ds": "desempeno_fiscal",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "alto": "s"
                        },
                        {
                            "tipo": "lineas",
                            "titulo": "Indicadores del IDF por año",
                            "ds": "desempeno_fiscal",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Dependencia de transferencias",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Ahorro corriente",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Holgura Ley 617",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Relevancia FBK fijo",
                                    "agg": "promedio",
                                    "nombre": "Inversión en capital fijo"
                                },
                                {
                                    "col": "Balance primario",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Endeudamiento",
                                    "agg": "promedio"
                                }
                            ],
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "nota": "Promedio simple de los municipios."
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "IDF por municipio",
                            "ds": "desempeno_fiscal",
                            "columnas": [
                                "Municipio",
                                "Provincia",
                                "Rango"
                            ],
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Dependencia de transferencias",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Ahorro corriente",
                                    "agg": "promedio"
                                },
                                {
                                    "col": "Endeudamiento",
                                    "agg": "promedio"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "IDF 2025: Boyacá frente a Colombia",
                    "slug": "idf-2025",
                    "descripcion": "Resultados 2025 del Índice de Desempeño Fiscal comparados con el país.",
                    "nota_fuente": "DNP · Visor IDF Municipios, vigencia 2025. Boyacá: 123 municipios. Colombia: 1.103. Promedios simples por municipio.",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "IDF promedio 2025",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 4,
                            "icono": "fa-scale-balanced",
                            "nota": "Colombia: 57,25"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios en riesgo",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                },
                                {
                                    "col": "Rango",
                                    "val": [
                                        "Riesgo (>=40 y <60)",
                                        "Deterioro (<40)"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-triangle-exclamation",
                            "nota": "De 123 municipios"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Municipios solventes",
                            "ds": "desempeno_fiscal",
                            "medidas": [
                                {
                                    "col": "Municipio",
                                    "agg": "distintos"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                },
                                {
                                    "col": "Rango",
                                    "val": [
                                        "Solvente (>=70 y <80)",
                                        "Sostenible (>=80)"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-circle-check",
                            "nota": "De 123 municipios"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Los ocho indicadores: Boyacá frente a Colombia",
                            "ds": "idf_comparacion",
                            "x": "Indicador",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "l",
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "etiquetas": true
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "IDF según la tipología del municipio",
                            "ds": "idf_tipologia",
                            "x": "Tipología",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "IDF promedio",
                                    "agg": "promedio"
                                }
                            ],
                            "formato": {
                                "dec": 1
                            },
                            "ancho": 6,
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Diez municipios con el IDF más alto",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 10,
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 6,
                            "alto": "l",
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Diez municipios con el IDF más bajo",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "IDF",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 10,
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 6,
                            "alto": "l",
                            "etiquetas": true
                        }
                    ]
                },
                {
                    "titulo": "IDF 2025: indicador por indicador",
                    "slug": "idf-2025-indicadores",
                    "descripcion": "Los cinco municipios más altos y los cinco más bajos en cada componente del IDF.",
                    "nota_fuente": "DNP · Visor IDF Municipios, vigencia 2025. Boyacá: 123 municipios. Colombia: 1.103. Promedios simples por municipio.",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "barras",
                            "titulo": "Dependencia de las transferencias: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Dependencia de transferencias",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 72,68 %. Colombia: 72,66 %. Un valor más bajo es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Dependencia de las transferencias: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Dependencia de transferencias",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 72,68 %. Colombia: 72,66 %. Un valor más bajo es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Inversión en capital fijo: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Relevancia FBK fijo",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 18,88 %. Colombia: 17,87 %. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Inversión en capital fijo: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Relevancia FBK fijo",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 18,88 %. Colombia: 17,87 %. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Endeudamiento: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Endeudamiento",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 14,39 %. Colombia: 24,89 %. Un valor más bajo es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Endeudamiento: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Endeudamiento",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 14,39 %. Colombia: 24,89 %. Un valor más bajo es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ahorro corriente: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Ahorro corriente",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 51,86 %. Colombia: 42,59 %. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ahorro corriente: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Ahorro corriente",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 51,86 %. Colombia: 42,59 %. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Balance primario: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Balance primario",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 16,49 %. Colombia: 8,67 %. Un superávit mayor al 20 % baja la calificación."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Balance primario: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Balance primario",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 16,49 %. Colombia: 8,67 %. Un superávit mayor al 20 % baja la calificación."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Holgura frente a la Ley 617: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Holgura Ley 617",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " pts"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 32,24 pts. Colombia: 29,07 pts. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Holgura frente a la Ley 617: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Holgura Ley 617",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " pts"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 32,24 pts. Colombia: 29,07 pts. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Programación y recaudo: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Capacidad de programación y recaudo",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 143,22 %. Colombia: 134,56 %. Lo ideal es estar cerca de 100 %."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Programación y recaudo: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Capacidad de programación y recaudo",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 143,22 %. Colombia: 134,56 %. Lo ideal es estar cerca de 100 %."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ejecución de la inversión: cinco más altos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Capacidad de ejecución de inversión",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 90,50 %. Colombia: 90,13 %. Un valor más alto es mejor."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Ejecución de la inversión: cinco más bajos",
                            "ds": "desempeno_fiscal",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Capacidad de ejecución de inversión",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Año",
                                    "val": [
                                        "2025"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 5,
                            "formato": {
                                "dec": 2,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "s",
                            "etiquetas": true,
                            "nota": "Promedio de Boyacá: 90,50 %. Colombia: 90,13 %. Un valor más alto es mejor."
                        }
                    ]
                },
                {
                    "titulo": "Ingresos y gastos municipales",
                    "slug": "ingresos-gastos",
                    "descripcion": "Cuánto recaudan y cuánto gastan los municipios (millones de pesos corrientes).",
                    "nota_fuente": "DNP · CIFFIT, operaciones efectivas de caja. Millones de pesos corrientes.",
                    "filtros": [
                        {
                            "col": "Año",
                            "tipo": "botones",
                            "multiple": false,
                            "defecto": "ultimo"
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
                            "titulo": "Ingresos totales",
                            "ds": "ingresos_municipales",
                            "medidas": [
                                {
                                    "col": "Ingresos totales",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 3,
                            "icono": "fa-arrow-trend-up"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Ingresos tributarios",
                            "ds": "ingresos_municipales",
                            "medidas": [
                                {
                                    "col": "Ingresos tributarios",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "mejor": "mayor",
                            "ancho": 3,
                            "icono": "fa-file-invoice-dollar"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Gastos totales",
                            "ds": "gastos_municipales",
                            "medidas": [
                                {
                                    "col": "Gastos totales",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 3,
                            "icono": "fa-arrow-trend-down"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Gastos de funcionamiento",
                            "ds": "gastos_municipales",
                            "medidas": [
                                {
                                    "col": "Gastos de funcionamiento",
                                    "agg": "suma"
                                }
                            ],
                            "comparar": "Año",
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 3,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Ingresos por año",
                            "ds": "ingresos_municipales",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Ingresos corrientes",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Ingresos de capital",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Composición de los ingresos tributarios",
                            "ds": "ingresos_municipales",
                            "medidas": [
                                {
                                    "col": "Predial",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Industria y comercio",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Sobretasa a la gasolina",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Otros ingresos tributarios",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Gastos por año",
                            "ds": "gastos_municipales",
                            "x": "Año",
                            "medidas": [
                                {
                                    "col": "Servicios personales",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Gastos generales",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Transferencias pagadas",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Intereses de la deuda",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "ignorar": [
                                "Año"
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "mapa",
                            "titulo": "Ingresos tributarios por municipio",
                            "ds": "ingresos_municipales",
                            "x": "Código DANE",
                            "medidas": [
                                {
                                    "col": "Ingresos tributarios",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Municipios con mayores ingresos",
                            "ds": "ingresos_municipales",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Ingresos totales",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Regalías por municipio",
                            "ds": "ingresos_municipales",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Regalías",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "top": 15,
                            "formato": {
                                "dec": 0,
                                "pre": "$",
                                "suf": " M"
                            },
                            "ancho": 6,
                            "alto": "l"
                        }
                    ]
                }
            ]
        }
    ]
}