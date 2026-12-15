<?php http_response_code(404); exit; __halt_compiler();
{
    "tablero": {
        "titulo": "Estado de actualización de indicadores",
        "descripcion": "Tablero interno de la Red de Observatorios: qué indicadores se actualizan solos y cuáles a mano, con qué fuente y formato, cuándo se actualizaron y cuáles están desactualizados.",
        "activo": 0,
        "en_micrositio": 0
    },
    "datasets": [
        {
            "slug": "red_indicadores",
            "nombre": "Indicadores de la Red: fuente, tipo de acceso y estado de actualización",
            "fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md.",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Indicadores",
                "libro": "Estado_indicadores_tablero.xlsx"
            },
            "columnas": [
                {
                    "n": "Observatorio",
                    "t": "texto"
                },
                {
                    "n": "ID",
                    "t": "texto"
                },
                {
                    "n": "Indicador",
                    "t": "texto"
                },
                {
                    "n": "Título",
                    "t": "texto"
                },
                {
                    "n": "Estado de la ficha",
                    "t": "texto"
                },
                {
                    "n": "Código de la fuente",
                    "t": "texto"
                },
                {
                    "n": "Fuente",
                    "t": "texto"
                },
                {
                    "n": "Entidad",
                    "t": "texto"
                },
                {
                    "n": "Operación estadística",
                    "t": "texto"
                },
                {
                    "n": "Tipo de acceso",
                    "t": "texto"
                },
                {
                    "n": "Actualización",
                    "t": "texto"
                },
                {
                    "n": "Frecuencia",
                    "t": "texto"
                },
                {
                    "n": "Frecuencia declarada",
                    "t": "texto"
                },
                {
                    "n": "URL o ID de la fuente",
                    "t": "texto"
                },
                {
                    "n": "Último en la fuente",
                    "t": "texto"
                },
                {
                    "n": "Última publicación de la fuente",
                    "t": "texto"
                },
                {
                    "n": "Próxima publicación esperada",
                    "t": "texto"
                },
                {
                    "n": "Último en el portal",
                    "t": "texto"
                },
                {
                    "n": "Último año en el portal",
                    "t": "anio"
                },
                {
                    "n": "Rezago (periodos)",
                    "t": "numero"
                },
                {
                    "n": "Situación",
                    "t": "texto"
                },
                {
                    "n": "¿Desactualizado?",
                    "t": "texto"
                },
                {
                    "n": "Acceso verificado",
                    "t": "texto"
                },
                {
                    "n": "Ruta recomendada",
                    "t": "texto"
                },
                {
                    "n": "Mes de carga",
                    "t": "texto"
                },
                {
                    "n": "Fecha límite de carga",
                    "t": "fecha"
                },
                {
                    "n": "Formato exigido",
                    "t": "texto"
                },
                {
                    "n": "Notas",
                    "t": "texto"
                },
                {
                    "n": "Corte del inventario",
                    "t": "texto"
                },
                {
                    "n": "Indicadores",
                    "t": "numero"
                },
                {
                    "n": "Automáticos",
                    "t": "numero"
                },
                {
                    "n": "Manuales",
                    "t": "numero"
                },
                {
                    "n": "Desactualizados",
                    "t": "numero"
                },
                {
                    "n": "Al día",
                    "t": "numero"
                },
                {
                    "n": "Verificados",
                    "t": "numero"
                },
                {
                    "n": "Sin verificar",
                    "t": "numero"
                },
                {
                    "n": "Activos",
                    "t": "numero"
                }
            ],
            "actualizado": "2026-12-15 02:00:16",
            "frecuencia_h": 0
        },
        {
            "slug": "red_fuentes",
            "nombre": "Fuentes y operaciones estadísticas que alimentan los indicadores",
            "fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md.",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Fuentes",
                "libro": "Estado_indicadores_tablero.xlsx"
            },
            "columnas": [
                {
                    "n": "Código de la fuente",
                    "t": "texto"
                },
                {
                    "n": "Fuente",
                    "t": "texto"
                },
                {
                    "n": "Fuente (nombre completo)",
                    "t": "texto"
                },
                {
                    "n": "Entidad",
                    "t": "texto"
                },
                {
                    "n": "Tipo de acceso",
                    "t": "texto"
                },
                {
                    "n": "Actualización",
                    "t": "texto"
                },
                {
                    "n": "Frecuencia",
                    "t": "texto"
                },
                {
                    "n": "Frecuencia declarada",
                    "t": "texto"
                },
                {
                    "n": "Último en la fuente",
                    "t": "texto"
                },
                {
                    "n": "Última publicación",
                    "t": "texto"
                },
                {
                    "n": "Próxima publicación esperada",
                    "t": "texto"
                },
                {
                    "n": "Indicadores",
                    "t": "numero"
                },
                {
                    "n": "Desactualizados",
                    "t": "numero"
                },
                {
                    "n": "Acceso verificado",
                    "t": "texto"
                },
                {
                    "n": "Ruta recomendada",
                    "t": "texto"
                },
                {
                    "n": "Mes de carga",
                    "t": "texto"
                },
                {
                    "n": "Fecha límite de carga",
                    "t": "fecha"
                },
                {
                    "n": "Formato exigido",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-15 02:00:16",
            "frecuencia_h": 0
        },
        {
            "slug": "red_inconsistencias",
            "nombre": "Inconsistencias encontradas en la hoja de vida de los indicadores",
            "fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md.",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Inconsistencias",
                "libro": "Estado_indicadores_tablero.xlsx"
            },
            "columnas": [
                {
                    "n": "Indicadores afectados",
                    "t": "texto"
                },
                {
                    "n": "Número de indicadores",
                    "t": "numero"
                },
                {
                    "n": "Campo",
                    "t": "texto"
                },
                {
                    "n": "La hoja de vida dice",
                    "t": "texto"
                },
                {
                    "n": "Lo que se encontró",
                    "t": "texto"
                },
                {
                    "n": "Evidencia",
                    "t": "texto"
                },
                {
                    "n": "Observatorio",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-15 02:00:16",
            "frecuencia_h": 0
        },
        {
            "slug": "red_conjuntos_api",
            "nombre": "Conjuntos de los tableros que se descargan solos de una API (estado en la base de datos)",
            "fuente": "Base de datos del portal (td_datasets con origen URL o ETL), leída por scripts/estado_fuentes_dataset.php.",
            "origen": "excel",
            "origen_cfg": {
                "hoja": "Conjuntos automáticos",
                "libro": "Estado_indicadores_tablero.xlsx"
            },
            "columnas": [
                {
                    "n": "Conjunto",
                    "t": "texto"
                },
                {
                    "n": "Nombre del conjunto",
                    "t": "texto"
                },
                {
                    "n": "Observatorio",
                    "t": "texto"
                },
                {
                    "n": "Tablero publicado",
                    "t": "texto"
                },
                {
                    "n": "Origen",
                    "t": "texto"
                },
                {
                    "n": "Servidor de origen",
                    "t": "texto"
                },
                {
                    "n": "Frecuencia (horas)",
                    "t": "numero"
                },
                {
                    "n": "Última actualización",
                    "t": "texto"
                },
                {
                    "n": "Horas desde la última actualización",
                    "t": "numero"
                },
                {
                    "n": "Filas",
                    "t": "numero"
                },
                {
                    "n": "Estado",
                    "t": "texto"
                },
                {
                    "n": "Último error",
                    "t": "texto"
                },
                {
                    "n": "Conjuntos",
                    "t": "numero"
                },
                {
                    "n": "Con error",
                    "t": "numero"
                },
                {
                    "n": "Vencidos",
                    "t": "numero"
                },
                {
                    "n": "Revisado el",
                    "t": "texto"
                }
            ],
            "actualizado": "2026-12-15 02:00:16",
            "frecuencia_h": 0
        },
        {
            "slug": "red_motor_etl",
            "nombre": "Fuentes del motor ETL del portal y su última ejecución",
            "fuente": "API del portal: api/v1/fuentes.php (tabla etl_fuentes del motor ETL).",
            "origen": "url",
            "origen_cfg": {
                "url": "https://observatorios.boyaca.gov.co/api/v1/fuentes.php",
                "formato": "json",
                "ruta": "data"
            },
            "columnas": [
                {
                    "n": "Clave",
                    "o": "clave",
                    "t": "texto"
                },
                {
                    "n": "Fuente",
                    "o": "nombre",
                    "t": "texto"
                },
                {
                    "n": "Entidad",
                    "o": "entidad",
                    "t": "texto"
                },
                {
                    "n": "Tipo de conexión",
                    "o": "tipo",
                    "t": "texto",
                    "valores": {
                        "arcgis_rest": "ArcGIS REST",
                        "api_json": "API JSON",
                        "api_csv": "API CSV",
                        "geojson": "GeoJSON",
                        "texto": "Texto plano"
                    }
                },
                {
                    "n": "Frecuencia (horas)",
                    "o": "frecuencia_horas",
                    "t": "numero"
                },
                {
                    "n": "Última ejecución",
                    "o": "ultima_ejecucion",
                    "t": "texto"
                },
                {
                    "n": "Último éxito",
                    "o": "ultimo_exito",
                    "t": "texto"
                },
                {
                    "n": "Estado",
                    "o": "ultimo_estado",
                    "t": "texto",
                    "valores": {
                        "ok": "OK",
                        "error": "Error",
                        "ejecutando": "En ejecución"
                    }
                },
                {
                    "n": "Registros",
                    "o": "ultimos_registros",
                    "t": "numero"
                },
                {
                    "n": "Observatorio",
                    "o": "observatorio",
                    "t": "texto",
                    "valores": {
                        "economico": "Económico",
                        "social": "Social",
                        "ambiente": "Ambiental",
                        "cti": "CTeI",
                        "genero": "Género"
                    }
                }
            ],
            "actualizado": "2026-12-15 02:00:16",
            "frecuencia_h": 6
        }
    ],
    "categorias": [
        {
            "nombre": "Estado de los indicadores",
            "slug": "indicadores",
            "icono": "fa-gauge-high",
            "descripcion": "Cuántos indicadores se actualizan solos y cuántos a mano, cuáles están desactualizados y qué hay que pedir a las entidades.",
            "paginas": [
                {
                    "titulo": "Resumen",
                    "slug": "resumen",
                    "descripcion": "Los 297 indicadores de la Red según cómo llega su dato: por API o archivo estable (automáticos) o por descarga web o solicitud (manuales), y si están al día.",
                    "nota_fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md. Tipos de acceso: A = API (datos.gov.co u otra), B = archivo con URL estable (DANE, DNP), C = solo página web (descarga manual), D = solicitud por oficio. Automáticos = A + B; manuales = C + D. Desactualizado: la fuente ya publicó un periodo completo posterior al último que tiene el portal (para fuentes mensuales se compara el último año completo). «Probable» cuando el último periodo de la fuente no se pudo confirmar con una petición real. «Al día» se calcula sobre los indicadores con periodo verificado; los «sin verificar» no tienen periodo comparable. El total incluye 12 fichas ambientales retiradas (fusionadas en otras). Cómo se actualiza: el inventario se regenera corriendo otra vez el inventario de fuentes (nuevo Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx en reportes/fuentes) y luego «php scripts/estado_fuentes_dataset.php --actualizar», que rehace la hoja preparada y recarga estos conjuntos. No se actualiza solo.",
                    "filtros": [
                        {
                            "col": "Observatorio",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de acceso",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Fuente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "¿Desactualizado?",
                            "etiqueta": "Desactualizado",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Indicadores",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-list-check",
                            "subtitulo": "En el inventario"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Automáticos (A + B)",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Automáticos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-robot",
                            "subtitulo": "API o archivo estable"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Manuales (C + D)",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-hand",
                            "subtitulo": "Web u oficio"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Desactualizados",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-triangle-exclamation",
                            "subtitulo": "Confirmados y probables"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Al día",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Al día",
                                    "agg": "razon",
                                    "nombre": "Al día",
                                    "div": "Verificados",
                                    "factor": 100
                                }
                            ],
                            "formato": {
                                "dec": 1,
                                "suf": "%"
                            },
                            "ancho": 2,
                            "icono": "fa-circle-check",
                            "subtitulo": "De los que tienen periodo verificado"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Sin verificar",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Sin verificar",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-circle-question",
                            "subtitulo": "Sin periodo comparable"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores por tipo de acceso y situación",
                            "ds": "red_indicadores",
                            "x": "Tipo de acceso",
                            "serie": "Situación",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "orden": "x",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores por observatorio: automáticos y manuales",
                            "ds": "red_indicadores",
                            "x": "Observatorio",
                            "serie": "Actualización",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "l",
                            "etiquetas": true
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Automáticos frente a manuales",
                            "ds": "red_indicadores",
                            "x": "Actualización",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Situación de actualización",
                            "ds": "red_indicadores",
                            "x": "Situación",
                            "medidas": [
                                {
                                    "col": "Indicadores",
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
                            "titulo": "Frecuencia con que publica la fuente",
                            "ds": "red_indicadores",
                            "x": "Frecuencia",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "etiquetas": true
                        },
                        {
                            "tipo": "matriz",
                            "titulo": "Indicadores por observatorio y tipo de acceso",
                            "ds": "red_indicadores",
                            "filas": "Observatorio",
                            "columnas_pivot": "Tipo de acceso",
                            "medidas": [
                                {
                                    "col": "Indicadores",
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
                            "titulo": "Desactualizados por observatorio y tipo de acceso",
                            "ds": "red_indicadores",
                            "filas": "Observatorio",
                            "columnas_pivot": "Tipo de acceso",
                            "medidas": [
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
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
                    "titulo": "Desactualizados",
                    "slug": "desactualizados",
                    "descripcion": "Indicadores cuya fuente ya publicó un periodo más reciente que el del portal: cuánto rezago llevan, de qué fuente vienen y cómo ponerlos al día.",
                    "nota_fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md. Desactualizado: la fuente ya publicó un periodo completo posterior al último que tiene el portal (para fuentes mensuales se compara el último año completo). «Probable» cuando el último periodo de la fuente no se pudo confirmar con una petición real. Rezago en periodos de la fuente (años, salvo «TV por suscripción», que va por trimestres). Cómo se actualiza: el inventario se regenera corriendo otra vez el inventario de fuentes (nuevo Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx en reportes/fuentes) y luego «php scripts/estado_fuentes_dataset.php --actualizar», que rehace la hoja preparada y recarga estos conjuntos. No se actualiza solo.",
                    "filtros": [
                        {
                            "col": "Observatorio",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Fuente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de acceso",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Situación",
                            "etiqueta": "Confirmación",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Desactualizados",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "¿Desactualizado?",
                                    "val": [
                                        "Sí"
                                    ]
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
                            "titulo": "Confirmados con petición real",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Situación",
                                    "val": [
                                        "Desactualizado"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-circle-check"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Fuentes con indicadores rezagados",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Fuente",
                                    "agg": "distintos",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "¿Desactualizado?",
                                    "val": [
                                        "Sí"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-database"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Rezago máximo (periodos)",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Rezago (periodos)",
                                    "agg": "max",
                                    "nombre": "Rezago máximo"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "¿Desactualizado?",
                                    "val": [
                                        "Sí"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-hourglass-half"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Desactualizados por fuente",
                            "ds": "red_indicadores",
                            "x": "Fuente",
                            "serie": "Situación",
                            "medidas": [
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "¿Desactualizado?",
                                    "val": [
                                        "Sí"
                                    ]
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 7,
                            "alto": "l",
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Desactualizados por observatorio",
                            "ds": "red_indicadores",
                            "x": "Observatorio",
                            "serie": "Tipo de acceso",
                            "medidas": [
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "¿Desactualizado?",
                                    "val": [
                                        "Sí"
                                    ]
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 5,
                            "alto": "l",
                            "etiquetas": true
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Indicadores desactualizados",
                            "ds": "red_indicadores",
                            "columnas": [
                                "Observatorio",
                                "Indicador",
                                "Fuente",
                                "Tipo de acceso",
                                "Último en la fuente",
                                "Último en el portal",
                                "Situación",
                                "Ruta recomendada"
                            ],
                            "medidas": [
                                {
                                    "col": "Rezago (periodos)",
                                    "agg": "max",
                                    "nombre": "Rezago (periodos)"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "¿Desactualizado?",
                                    "val": [
                                        "Sí"
                                    ]
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                },
                {
                    "titulo": "Indicadores manuales",
                    "slug": "manuales",
                    "descripcion": "Los indicadores que no se pueden descargar solos (C: solo página web; D: solicitud por oficio): a qué entidad se piden, cada cuánto, en qué formato y hasta cuándo.",
                    "nota_fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md. Mes y fecha límite de carga según el calendario de docs/fuentes/ruta-actualizacion.md (solicitudes anuales por oficio en febrero, revisión anual de las fuentes web en diciembre, y las fechas de publicación de cada entidad). Formato exigido: la plantilla de indicador manual reportes/plantillas_indicadores/Plantilla_indicador_manual.xlsx. Cómo se actualiza: el inventario se regenera corriendo otra vez el inventario de fuentes (nuevo Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx en reportes/fuentes) y luego «php scripts/estado_fuentes_dataset.php --actualizar», que rehace la hoja preparada y recarga estos conjuntos. No se actualiza solo.",
                    "filtros": [
                        {
                            "col": "Observatorio",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Entidad",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Frecuencia",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Mes de carga",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Indicadores manuales",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-hand"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "C · Descarga manual de la web",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de acceso",
                                    "val": [
                                        "C · Web, descarga manual"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-globe"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "D · Solicitud por oficio",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Tipo de acceso",
                                    "val": [
                                        "D · Solicitud por oficio"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-envelope-open-text"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Entidades a las que se piden datos",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Entidad",
                                    "agg": "distintos",
                                    "nombre": "Entidades"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "texto",
                            "titulo": "Formato exigido para los indicadores manuales",
                            "ds": "red_indicadores",
                            "ancho": 12,
                            "texto": "Toda entidad que entregue datos de un indicador manual, y todo integrante del equipo que los descargue de una página web, usa la **plantilla de indicador manual** (reportes/plantillas_indicadores/Plantilla_indicador_manual.xlsx): una fila por territorio, periodo y desagregación, con la hoja de vida del indicador. El conversor la transforma en los archivos del portal.\n\nLas solicitudes por oficio (tipo D) se envían en febrero con la plantilla adjunta; las fuentes web (tipo C) se revisan cada diciembre o cuando la entidad publica. La fecha límite de cada indicador está en la tabla de abajo."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores manuales por entidad",
                            "ds": "red_indicadores",
                            "x": "Entidad",
                            "serie": "Tipo de acceso",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "xl"
                        },
                        {
                            "tipo": "columnas",
                            "titulo": "Por fecha límite de carga",
                            "ds": "red_indicadores",
                            "x": "Fecha límite de carga",
                            "serie": "Tipo de acceso",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "apilar": true,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "alto": "xl",
                            "etiquetas": true,
                            "nota": "De la fecha más próxima a la más lejana. El mes de carga de cada fuente está en la tabla."
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Por frecuencia de la fuente",
                            "ds": "red_indicadores",
                            "x": "Frecuencia",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "m"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Por observatorio",
                            "ds": "red_indicadores",
                            "x": "Observatorio",
                            "serie": "Tipo de acceso",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "m",
                            "etiquetas": true
                        },
                        {
                            "tipo": "dona",
                            "titulo": "Situación de los indicadores manuales",
                            "ds": "red_indicadores",
                            "x": "Situación",
                            "medidas": [
                                {
                                    "col": "Manuales",
                                    "agg": "suma"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "m"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Indicadores manuales: entidad, frecuencia, formato y fecha límite",
                            "ds": "red_indicadores",
                            "columnas": [
                                "Fecha límite de carga",
                                "Indicador",
                                "Observatorio",
                                "Entidad",
                                "Fuente",
                                "Tipo de acceso",
                                "Frecuencia declarada",
                                "Mes de carga",
                                "Formato exigido",
                                "Situación"
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Fuentes",
            "slug": "fuentes",
            "icono": "fa-database",
            "descripcion": "Las fuentes y operaciones estadísticas que alimentan los indicadores, y el estado de las descargas automáticas del portal.",
            "paginas": [
                {
                    "titulo": "Por fuente",
                    "slug": "por-fuente",
                    "descripcion": "Cada fuente u operación estadística: cada cuánto publica, cuál es su último periodo, cuándo se espera el siguiente y cuántos indicadores alimenta.",
                    "nota_fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md. Tipos de acceso: A = API (datos.gov.co u otra), B = archivo con URL estable (DANE, DNP), C = solo página web (descarga manual), D = solicitud por oficio. Automáticos = A + B; manuales = C + D. La tabla de fuentes no tiene la columna Observatorio: ese filtro solo afecta a las gráficas. Cómo se actualiza: el inventario se regenera corriendo otra vez el inventario de fuentes (nuevo Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx en reportes/fuentes) y luego «php scripts/estado_fuentes_dataset.php --actualizar», que rehace la hoja preparada y recarga estos conjuntos. No se actualiza solo.",
                    "filtros": [
                        {
                            "col": "Observatorio",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Tipo de acceso",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Fuente",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "¿Desactualizado?",
                            "etiqueta": "Desactualizado",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Fuentes",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Código de la fuente",
                                    "agg": "distintos",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-database",
                            "subtitulo": "Grupos de fuente del inventario"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Fuentes automáticas",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Código de la fuente",
                                    "agg": "distintos",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Automática"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-robot"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Fuentes manuales",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Código de la fuente",
                                    "agg": "distintos",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Actualización",
                                    "val": [
                                        "Manual"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-hand"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Entidades",
                            "ds": "red_indicadores",
                            "medidas": [
                                {
                                    "col": "Entidad",
                                    "agg": "distintos",
                                    "nombre": "Entidades"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 3,
                            "icono": "fa-building-columns"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores que alimenta cada fuente",
                            "ds": "red_indicadores",
                            "x": "Fuente",
                            "serie": "¿Desactualizado?",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "top": 25,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 7,
                            "alto": "xl",
                            "nota": "Las 25 fuentes con más indicadores. Color: si el indicador está desactualizado."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores por entidad",
                            "ds": "red_indicadores",
                            "x": "Entidad",
                            "serie": "Actualización",
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "top": 20,
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 5,
                            "alto": "xl"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Fuentes: frecuencia, último periodo y próxima publicación",
                            "ds": "red_fuentes",
                            "columnas": [
                                "Fuente",
                                "Entidad",
                                "Tipo de acceso",
                                "Frecuencia declarada",
                                "Último en la fuente",
                                "Última publicación",
                                "Próxima publicación esperada"
                            ],
                            "medidas": [
                                {
                                    "col": "Indicadores",
                                    "agg": "suma"
                                },
                                {
                                    "col": "Desactualizados",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 12,
                            "alto": "xl"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Ruta de actualización recomendada por fuente",
                            "ds": "red_fuentes",
                            "columnas": [
                                "Código de la fuente",
                                "Fuente (nombre completo)",
                                "Tipo de acceso",
                                "Acceso verificado",
                                "Ruta recomendada"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                },
                {
                    "titulo": "Fuentes automáticas del portal",
                    "slug": "automaticas",
                    "descripcion": "Lo que el portal ya descarga solo: las fuentes del motor ETL y los conjuntos de los tableros que vienen de una API. Última ejecución, estado y errores.",
                    "nota_fuente": "Motor ETL: API del portal api/v1/fuentes.php (tabla etl_fuentes, del servidor de producción); este tablero la vuelve a consultar cada 6 horas con el cron del motor (etl_runner.php). Conjuntos de tableros: tabla td_datasets con origen URL o ETL, leída por scripts/estado_fuentes_dataset.php; se refresca al correr ese script con --actualizar (programarlo en el cron después del motor ETL). «Vencido»: sin refrescar en más del doble de su frecuencia (con un día de gracia).",
                    "filtros": [
                        {
                            "col": "Observatorio",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Estado",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Fuentes del motor ETL",
                            "ds": "red_motor_etl",
                            "medidas": [
                                {
                                    "col": "Clave",
                                    "agg": "conteo",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-gears"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Motor ETL · última ejecución OK",
                            "ds": "red_motor_etl",
                            "medidas": [
                                {
                                    "col": "Clave",
                                    "agg": "conteo",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Estado",
                                    "val": [
                                        "OK"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-circle-check"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Motor ETL · con error o sin ejecutar",
                            "ds": "red_motor_etl",
                            "medidas": [
                                {
                                    "col": "Clave",
                                    "agg": "conteo",
                                    "nombre": "Fuentes"
                                }
                            ],
                            "fijos": [
                                {
                                    "col": "Estado",
                                    "excluir": [
                                        "OK"
                                    ]
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-circle-xmark"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Conjuntos de tableros con API",
                            "ds": "red_conjuntos_api",
                            "medidas": [
                                {
                                    "col": "Conjuntos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-table"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Conjuntos con error",
                            "ds": "red_conjuntos_api",
                            "medidas": [
                                {
                                    "col": "Con error",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-circle-xmark"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Conjuntos vencidos",
                            "ds": "red_conjuntos_api",
                            "medidas": [
                                {
                                    "col": "Vencidos",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 2,
                            "icono": "fa-clock"
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Motor ETL: última ejecución de cada fuente",
                            "ds": "red_motor_etl",
                            "columnas": [
                                "Última ejecución",
                                "Fuente",
                                "Entidad",
                                "Observatorio",
                                "Tipo de conexión",
                                "Frecuencia (horas)",
                                "Último éxito",
                                "Estado",
                                "Registros"
                            ],
                            "ancho": 12,
                            "alto": "l",
                            "nota": "Ordenada de la ejecución más antigua a la más reciente: una fuente cuya última ejecución es más vieja que su frecuencia no se está refrescando (revise el cron). Sin fecha = nunca se ha ejecutado."
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Conjuntos de tableros con API, por observatorio y estado",
                            "ds": "red_conjuntos_api",
                            "x": "Observatorio",
                            "serie": "Estado",
                            "medidas": [
                                {
                                    "col": "Conjuntos",
                                    "agg": "suma"
                                }
                            ],
                            "apilar": true,
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "alto": "m",
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Filas que trae cada conjunto en su última descarga",
                            "ds": "red_conjuntos_api",
                            "x": "Nombre del conjunto",
                            "medidas": [
                                {
                                    "col": "Filas",
                                    "agg": "suma"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 8,
                            "alto": "m",
                            "nota": "Un conjunto que de pronto trae 0 filas o muchas menos que antes indica un cambio en la API de origen."
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Conjuntos de tableros que se descargan de una API",
                            "ds": "red_conjuntos_api",
                            "columnas": [
                                "Última actualización",
                                "Nombre del conjunto",
                                "Observatorio",
                                "Tablero publicado",
                                "Servidor de origen",
                                "Frecuencia (horas)",
                                "Horas desde la última actualización",
                                "Filas",
                                "Estado",
                                "Último error",
                                "Revisado el"
                            ],
                            "ancho": 12,
                            "alto": "l"
                        }
                    ]
                }
            ]
        },
        {
            "nombre": "Hoja de vida",
            "slug": "hoja-de-vida",
            "icono": "fa-file-circle-exclamation",
            "descripcion": "Diferencias entre lo que dice la hoja de vida de los indicadores y lo que se encontró en los datos y en las fuentes.",
            "paginas": [
                {
                    "titulo": "Inconsistencias de la hoja de vida",
                    "slug": "inconsistencias",
                    "descripcion": "Campos de la hoja de vida (fuente, entidad, forma de entrega…) que no coinciden con la fuente real del dato. Hay que corregirlos en la ficha, no en el indicador.",
                    "nota_fuente": "Inventario de fuentes de los indicadores de la Red (corte 14-dic-2026), reportes/fuentes/Inventario_fuentes_indicadores_2026-12-14.xlsx; ruta por fuente en docs/fuentes/ruta-actualizacion.md. Hoja «Inconsistencias hoja de vida». El observatorio sale del primer dígito del código del indicador. Cómo se actualiza: el inventario se regenera corriendo otra vez el inventario de fuentes (nuevo Inventario_fuentes_indicadores_AAAA-MM-DD.xlsx en reportes/fuentes) y luego «php scripts/estado_fuentes_dataset.php --actualizar», que rehace la hoja preparada y recarga estos conjuntos. No se actualiza solo.",
                    "filtros": [
                        {
                            "col": "Campo",
                            "tipo": "botones",
                            "multiple": true,
                            "defecto": "todos"
                        },
                        {
                            "col": "Observatorio",
                            "tipo": "lista",
                            "multiple": true,
                            "defecto": "todos"
                        }
                    ],
                    "visuales": [
                        {
                            "tipo": "kpi",
                            "titulo": "Inconsistencias",
                            "ds": "red_inconsistencias",
                            "medidas": [
                                {
                                    "col": "Campo",
                                    "agg": "conteo",
                                    "nombre": "Inconsistencias"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-file-circle-exclamation"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Indicadores afectados",
                            "ds": "red_inconsistencias",
                            "medidas": [
                                {
                                    "col": "Número de indicadores",
                                    "agg": "suma"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-list-check",
                            "subtitulo": "Un indicador puede tener más de una"
                        },
                        {
                            "tipo": "kpi",
                            "titulo": "Campos de la ficha con errores",
                            "ds": "red_inconsistencias",
                            "medidas": [
                                {
                                    "col": "Campo",
                                    "agg": "distintos",
                                    "nombre": "Campos"
                                }
                            ],
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 4,
                            "icono": "fa-table-columns"
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores afectados por campo de la hoja de vida",
                            "ds": "red_inconsistencias",
                            "x": "Campo",
                            "medidas": [
                                {
                                    "col": "Número de indicadores",
                                    "agg": "suma",
                                    "nombre": "Indicadores"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "etiquetas": true
                        },
                        {
                            "tipo": "barras",
                            "titulo": "Indicadores afectados por observatorio",
                            "ds": "red_inconsistencias",
                            "x": "Observatorio",
                            "medidas": [
                                {
                                    "col": "Número de indicadores",
                                    "agg": "suma",
                                    "nombre": "Indicadores"
                                }
                            ],
                            "orden": "desc",
                            "formato": {
                                "dec": 0
                            },
                            "ancho": 6,
                            "etiquetas": true
                        },
                        {
                            "tipo": "tabla",
                            "titulo": "Inconsistencias encontradas",
                            "ds": "red_inconsistencias",
                            "columnas": [
                                "Indicadores afectados",
                                "Campo",
                                "La hoja de vida dice",
                                "Lo que se encontró",
                                "Evidencia"
                            ],
                            "ancho": 12,
                            "alto": "xl"
                        }
                    ]
                }
            ]
        }
    ]
}