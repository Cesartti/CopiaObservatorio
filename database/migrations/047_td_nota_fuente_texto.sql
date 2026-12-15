-- 047_td_nota_fuente_texto.sql
-- La nota de fuente de las páginas de tableros explica fuente, frecuencia y medida de
-- comparación; algunas superan 600 caracteres (tablero interno de estado). Idempotente.
ALTER TABLE td_paginas MODIFY nota_fuente TEXT NULL;
