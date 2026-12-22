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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
            "frecuencia_h": 0
        },
        {
            "slug": "idf_rangos_indicador",
            "nombre": "IDF 2025: municipios por rango en cada indicador",
            "fuente": "DNP · Visor IDF Municipios, vigencia 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Rangos por indicador",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Indicador",
                    "t": "texto"
                },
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
            "actualizado": "2026-12-22 22:06:22",
            "frecuencia_h": 0
        },
        {
            "slug": "idf_dimensiones",
            "nombre": "IDF 2025: dimensiones, Boyacá y Colombia",
            "fuente": "DNP · Visor IDF Municipios, vigencia 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Dimensiones 2025",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Dimensión",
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
            "actualizado": "2026-12-22 22:06:22",
            "frecuencia_h": 0
        },
        {
            "slug": "idf_municipios_2025",
            "nombre": "IDF 2025: resultados y puesto de cada municipio",
            "fuente": "DNP · Visor IDF Municipios, vigencia 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Municipios 2025",
                "libro": "idf_municipios_2020_2025.xlsx"
            },
            "columnas": [
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Tipología",
                    "t": "texto"
                },
                {
                    "n": "IDF",
                    "t": "numero"
                },
                {
                    "n": "Puesto nacional",
                    "t": "numero"
                },
                {
                    "n": "Puesto en su tipología",
                    "t": "numero"
                },
                {
                    "n": "Municipios en su tipología",
                    "t": "numero"
                },
                {
                    "n": "Resultados fiscales",
                    "t": "numero"
                },
                {
                    "n": "Gestión financiera",
                    "t": "numero"
                },
                {
                    "n": "Holgura (puntos)",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 22:06:22",
            "frecuencia_h": 0
        },
        {
            "slug": "sgp2025_componentes",
            "nombre": "SGP 2025: totales por componente",
            "fuente": "Secretaría de Planeación · Informe SGP 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Componentes",
                "libro": "sgp_2025_tablero.xlsx"
            },
            "columnas": [
                {
                    "n": "Componente",
                    "t": "texto"
                },
                {
                    "n": "Momento",
                    "t": "texto"
                },
                {
                    "n": "Asignado",
                    "t": "numero"
                },
                {
                    "n": "Ejecutado",
                    "t": "numero"
                },
                {
                    "n": "Porcentaje",
                    "t": "numero"
                },
                {
                    "n": "Municipios",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 22:06:22",
            "frecuencia_h": 0
        },
        {
            "slug": "sgp2025_municipios",
            "nombre": "SGP 2025: asignado y ejecutado por municipio",
            "fuente": "Secretaría de Planeación · Informe SGP 2025",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Municipios",
                "libro": "sgp_2025_tablero.xlsx"
            },
            "columnas": [
                {
                    "n": "Componente",
                    "t": "texto"
                },
                {
                    "n": "Momento",
                    "t": "texto"
                },
                {
                    "n": "Municipio",
                    "t": "texto"
                },
                {
                    "n": "Asignado (millones)",
                    "t": "numero"
                },
                {
                    "n": "Ejecutado (millones)",
                    "t": "numero"
                },
                {
                    "n": "Porcentaje",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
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
            "actualizado": "2026-12-22 22:06:22",
            "frecuencia_h": 0
        },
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
            "descripcion": "Ocupación hotelera, visitantes extranjeros, vuelos, peajes y oferta turística hasta 2026, y la encuesta a visitantes en los puntos de información.",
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
                },
                {
                    "titulo": "Extranjeros: Boyacá frente al país",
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
                    "titulo": "Extranjeros: ciudades y países",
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
                },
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
                },
                {
                    "titulo": "Oferta: Boyacá en el país",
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
                    "titulo": "Oferta: alojamiento y empleo",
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
                },
                {
                    "titulo": "Perfil del visitante",
                    "slug": "perfil",
                    "descripcion": "Quién nos visita, de dónde viene y a qué municipios llega, según la encuesta a visitantes (el archivo recibido llega hasta 2024). Haga clic en una barra para filtrar el resto del tablero.",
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
                            "tipo": "columnas",
                            "titulo": "Las dos dimensiones del IDF (0 a 100)",
                            "ds": "idf_dimensiones",
                            "x": "Dimensión",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Valor",
                                    "agg": "promedio"
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 2
                            },
                            "ancho": 12,
                            "etiquetas": true,
                            "nota": "Resultados fiscales pesa 80 % y gestión financiera 20 %."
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
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Los 123 municipios: puesto en el país y dentro de su tipología",
                            "ds": "idf_municipios_2025",
                            "columnas": [
                                "Municipio",
                                "Tipología",
                                "IDF",
                                "Puesto nacional",
                                "Puesto en su tipología",
                                "Municipios en su tipología",
                                "Resultados fiscales",
                                "Gestión financiera",
                                "Holgura (puntos)"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "IDF 2025: indicador por indicador",
                    "slug": "idf-2025-indicadores",
                    "descripcion": "En cada componente del IDF: los cinco municipios más altos, los cinco más bajos y cuántos hay en cada rango.",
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
                            "tipo": "columnas",
                            "titulo": "Dependencia de las transferencias: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Dependencia de las transferencias"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                            "tipo": "columnas",
                            "titulo": "Inversión en capital fijo: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Inversión en capital fijo"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                            "tipo": "columnas",
                            "titulo": "Endeudamiento: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Endeudamiento"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                            "tipo": "columnas",
                            "titulo": "Ahorro corriente: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Ahorro corriente"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                            "tipo": "columnas",
                            "titulo": "Balance primario: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Balance primario"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                            "tipo": "columnas",
                            "titulo": "Holgura frente a la Ley 617: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Holgura frente a la Ley 617"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                            "tipo": "columnas",
                            "titulo": "Programación y recaudo: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Programación y recaudo"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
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
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Ejecución de la inversión: municipios por rango (% de cada ámbito)",
                            "ds": "idf_rangos_indicador",
                            "x": "Rango",
                            "serie": "Ámbito",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Indicador",
                                    "val": [
                                        "Ejecución de la inversión"
                                    ]
                                }
                            ],
                            "orden_col": "Orden",
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 12,
                            "alto": "s",
                            "etiquetas": true
                        }
                    ]
                },
                {
                    "titulo": "SGP 2025: resumen",
                    "slug": "sgp-2025",
                    "descripcion": "Cómo incorporaron y ejecutaron los municipios los recursos del Sistema General de Participaciones en 2025.",
                    "nota_fuente": "Secretaría de Planeación de Boyacá · Informe SGP vigencia 2025, con datos de SICODIS (DNP) y CUIPO.",
                    "filtros": [],
                    "visuales": [
                        {
                            "tipo": "barras",
                            "titulo": "Gasto: cuánto se ejecutó de lo asignado (%)",
                            "ds": "sgp2025_componentes",
                            "x": "Componente",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Momento",
                                    "val": [
                                        "Gastos"
                                    ]
                                }
                            ],
                            "orden": "desc",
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
                            "titulo": "Ingresos: cuánto se incorporó al presupuesto (%)",
                            "ds": "sgp2025_componentes",
                            "x": "Componente",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Momento",
                                    "val": [
                                        "Ingresos"
                                    ]
                                }
                            ],
                            "orden": "desc",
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
                            "titulo": "Agua potable: diez municipios con menor ejecución del gasto",
                            "ds": "sgp2025_municipios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Componente",
                                    "val": [
                                        "Agua potable y saneamiento básico"
                                    ]
                                },
                                {
                                    "col": "Momento",
                                    "val": [
                                        "Gastos"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 10,
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Libre inversión: diez municipios con menor ejecución del gasto",
                            "ds": "sgp2025_municipios",
                            "x": "Municipio",
                            "medidas": [
                                {
                                    "col": "Porcentaje",
                                    "agg": "promedio"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Componente",
                                    "val": [
                                        "Propósito general · libre inversión"
                                    ]
                                },
                                {
                                    "col": "Momento",
                                    "val": [
                                        "Gastos"
                                    ]
                                }
                            ],
                            "orden": "asc",
                            "top": 10,
                            "formato": {
                                "dec": 1,
                                "suf": " %"
                            },
                            "ancho": 6,
                            "alto": "l",
                            "etiquetas": true
                        }
                    ]
                },
                {
                    "titulo": "SGP 2025: por municipio",
                    "slug": "sgp-2025-municipios",
                    "descripcion": "Elija un municipio o un componente para ver sus cifras.",
                    "nota_fuente": "Secretaría de Planeación de Boyacá · Informe SGP vigencia 2025, con datos de SICODIS (DNP) y CUIPO.",
                    "filtros": [
                        {
                            "col": "Municipio",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Componente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Momento",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "tabla",
                            "titulo": "Asignado y ejecutado por municipio",
                            "ds": "sgp2025_municipios",
                            "columnas": [
                                "Municipio",
                                "Componente",
                                "Momento",
                                "Asignado (millones)",
                                "Ejecutado (millones)",
                                "Porcentaje"
                            ],
                            "ancho": 12,
                            "alto": "l",
                            "nota": "No incluye los municipios sin reporte ni las 73 filas corridas de salud pública (tabla 23 del informe)."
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