-- Tableros de datos nativos (reemplazo de Power BI).
-- Estructura: tablero (uno por observatorio) → categorías → páginas.
-- Cada página guarda su definición (filtros + visuales) en JSON; los datos
-- viven en conjuntos de datos (td_datasets) que se llenan subiendo Excel,
-- desde una URL (CSV/JSON/Socrata) o desde una fuente del motor ETL.

CREATE TABLE IF NOT EXISTS td_tableros (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    observatorio VARCHAR(40) NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    descripcion TEXT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    en_micrositio TINYINT(1) NOT NULL DEFAULT 0,
    actualizado DATETIME NULL,
    UNIQUE KEY uq_td_tablero_obs (observatorio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS td_categorias (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    tablero_id INT UNSIGNED NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    slug VARCHAR(80) NOT NULL,
    icono VARCHAR(60) NOT NULL DEFAULT 'fa-chart-column',
    descripcion VARCHAR(400) NULL,
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uq_td_cat (tablero_id, slug),
    CONSTRAINT fk_td_cat_tablero FOREIGN KEY (tablero_id) REFERENCES td_tableros (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS td_paginas (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    slug VARCHAR(80) NOT NULL,
    descripcion TEXT NULL,
    nota_fuente VARCHAR(600) NULL,
    definicion LONGTEXT NULL,
    orden INT NOT NULL DEFAULT 0,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    actualizado DATETIME NULL,
    UNIQUE KEY uq_td_pag (categoria_id, slug),
    CONSTRAINT fk_td_pag_cat FOREIGN KEY (categoria_id) REFERENCES td_categorias (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS td_datasets (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(80) NOT NULL,
    nombre VARCHAR(160) NOT NULL,
    observatorio VARCHAR(40) NULL,
    origen VARCHAR(10) NOT NULL DEFAULT 'excel',
    origen_cfg TEXT NULL,
    columnas TEXT NULL,
    fuente VARCHAR(400) NULL,
    n_filas INT UNSIGNED NOT NULL DEFAULT 0,
    datos LONGBLOB NULL,
    frecuencia_h INT UNSIGNED NOT NULL DEFAULT 0,
    actualizado DATETIME NULL,
    ultimo_error VARCHAR(600) NULL,
    UNIQUE KEY uq_td_ds_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
