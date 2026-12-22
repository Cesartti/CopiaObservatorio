# Asistente del portal (chat con IA)

Chat en línea de la Red de Observatorios de Boyacá. Corre en el servidor del portal y responde **solo** con la información de los observatorios. También explica las gráficas de los tableros nativos con el botón «Pregúntale a la IA sobre esta gráfica».

- Modelo: **Claude Haiku 5.5** (`claude-haiku-5-5`), el más económico, con esfuerzo `low`.
- Sin clave de API funciona igual, en **modo sin IA**: devuelve los fragmentos más relevantes con su fuente, fecha de corte y enlace (un buscador). Así está hoy.
- No se entrena ningún modelo: se busca en un índice local y se le pasa al modelo solo lo encontrado.

## 1. Arquitectura (en palabras)

```
Navegador                                Servidor del portal (PHP 8.2)                         Anthropic
─────────                                ─────────────────────────────                         ─────────
Robot flotante (todas las páginas) ─┐
Botón IA en cada gráfica del tablero ┴─► POST api/asistente.php
                                           1. valida, recorta y quita datos personales
                                              (correos, números de 7+ dígitos)
                                           2. topes: por persona y hora, por día,
                                              presupuesto del mes  (tabla asistente_consultas)
                                           3. busca en data/conocimiento/indice.json
                                              (BM25 en PHP, español normalizado) → 6-8 fragmentos
                                           4. ¿hay clave, cupo y SDK? ── sí ──► SDK oficial PHP ──► Claude Haiku 5.5
                                                     │                        (lib/vendor)        (system fijo en caché
                                                     no                                            + contexto + pregunta)
                                                     ▼                          ◄── respuesta con citas [n]
                                              modo sin IA: fragmentos + enlaces
                                           5. registra la consulta SIN el texto de la pregunta
                                           6. JSON {respuesta, fuentes[], modo, uso{tokens, costo}}
```

Si la API falla (clave mala, 429, 529, sin conexión, respuesta cortada sin texto), el chat no se cae: responde en modo sin IA y lo anota en el CMS.

### Archivos

| Archivo | Qué hace |
|---|---|
| `website/api/asistente.php` | Endpoint POST JSON (solo mismo origen, máx. 64 KB). |
| `website/lib/asistente_ia.php` | Lógica: topes, prompt, llamada con el SDK, modo sin IA, registro. |
| `website/lib/asistente_busqueda.php` | Normalización del español y búsqueda BM25. |
| `website/config/asistente_ia.php` | Valores por defecto (en git). |
| `website/config/asistente_ia.local.php` | Clave y ajustes del servidor (**no** va a git). Plantilla: `asistente_ia.local.php.example`. |
| `website/data/conocimiento/indice.json` | Índice generado (≈1.300 fragmentos, 1,6 MB). Va en git. |
| `website/include/assistant-widget.php` | Robot + chat. Se incluye desde `include/site-footer.php` (todas las páginas públicas). |
| `website/include/assistant-widget-streamlit.php` | Variante vieja (iframe al AsistenteOllama local). Solo con `'modo' => 'streamlit'`. |
| `website/assets/js/modern/asistente-chat.js`, `assets/css/modern/asistente-chat.css` | Interfaz del chat. |
| `website/assets/js/tableros.js` | Botón «Pregúntale a la IA sobre esta gráfica» (`_contextoIA`). |
| `website/cms/asistente-uso.php` | CMS › Asistente · uso y costo (permiso del módulo «rag»). |
| `database/migrations/048_asistente_consultas.sql` | Tabla de uso (idempotente, MariaDB estricta). |
| `website/lib/vendor/` | SDK oficial `anthropic-ai/sdk` + Guzzle, instalados con Composer. |
| `composer.json`, `composer.lock` | Dependencias. `vendor-dir` = `website/lib/vendor`. |
| `scripts/asistente_indice.php` | Genera el índice. |
| `scripts/asistente_pruebas.php` | Pruebas de búsqueda y del flujo completo con respuestas simuladas. |
| `scripts/asistente_vendor_limpiar.php` | Borra ejemplos/pruebas del vendor (se corre solo tras `composer install`). |

## 2a. Opción gratuita: Gemini con cuenta personal (solo equipo)

1. Entrar a https://aistudio.google.com con la cuenta **personal** (no la institucional) y crear una clave (**Get API key**).
2. En el servidor, en `website/config/asistente_ia.local.php`:

```php
<?php
return [
    'gemini_api_key' => 'PEGUE-AQUI-LA-CLAVE',
];
```

3. Verificar en **CMS › Asistente · uso y costo**: «IA activa» y modelo `gemini-3.5-flash-lite`.

Condiciones del nivel gratuito (términos de la API de Gemini, vigentes desde el 23-mar-2026):

- Google **usa lo que se envía y lo que se responde** para mejorar sus productos, y **pueden leerlo revisores humanos**. No escribir datos sensibles ni personales.
- No se puede usar en aplicaciones **dirigidas a menores de 18 años o que probablemente usen menores**.
- Para visitantes de la Unión Europea, Suiza o Reino Unido solo se permite el servicio de pago.

Por eso sirve para **pruebas** (entorno con sesión, solo el equipo). Para el chat **público** de producción use una clave de pago (Claude, sección 2, o Gemini de pago).

## Lo que se actualiza solo

- **El chat** lee en vivo de la base de datos los boletines, las noticias y las cifras de los tableros (`lib/conocimiento_vivo.php`): no hay que regenerar nada.
- **El repositorio:** la tarea `.github/workflows/conocimiento.yml` lee cada hora `api/conocimiento_md.php` y guarda la copia en `docs/conocimiento/`, rama `conocimiento`, solo si algo cambió. GitHub la activa cuando ese archivo está en la rama `main` y el portal de producción tiene el punto de lectura.

## Qué archivos `.md` lee el chat

Las fichas de `docs/indicadores/` y las notas de `docs/fuentes/` (sin las secciones operativas), más los datos del portal. Las demás notas del repositorio (servidor, planes, informes) **no** entran, a propósito. Si se cambia un `.md`, hay que regenerar el índice: `php scripts/asistente_indice.php`.

## 2. Crear la clave de Claude (de pago)

1. Entrar a **Claude Console** (https://platform.claude.com). La API de Claude no tiene nivel gratuito: se paga por uso.
2. En la sección de límites de la organización (Settings › Limits): poner un **límite de gasto mensual** (spend limit), por ejemplo US$ 15. Es el freno definitivo: si el portal tuviera un error, la Console corta antes de que se gaste más.
3. **API Keys › Create Key**. Nombre: `portal-observatorios-pruebas` (y otra para producción, `portal-observatorios-produccion`, para poder revocarlas por separado).
4. Copiar la clave (empieza por `sk-ant-`). No pegarla en chats, correos ni en el repositorio.

## 3. Dónde ponerla en el servidor

Entorno de pruebas:

```bash
cd /var/www/html/observatorioboyaca_pruebas/website/config
cp asistente_ia.local.php.example asistente_ia.local.php
nano asistente_ia.local.php          # pegar la clave en 'anthropic_api_key'
chown root:apache asistente_ia.local.php && chmod 640 asistente_ia.local.php
```

Producción (mismo procedimiento): `/var/www/html/observatorioboyaca/config/asistente_ia.local.php`.

El despliegue (`rsync` sin `--delete`) no toca ese archivo porque no está en git. No hay que reiniciar nada: la siguiente pregunta ya usa la IA. Verificar en **CMS › Asistente · uso y costo**: el estado debe decir «IA activa».

Alternativa: la variable de entorno `ANTHROPIC_API_KEY` en el pool de PHP-FPM (`env[ANTHROPIC_API_KEY] = sk-ant-…`). El archivo local tiene prioridad.

La clave nunca se imprime: ni en el JSON, ni en el CMS, ni en los registros (solo se anota el tipo de error, por ejemplo `clave_invalida`).

### Antes del primer uso en un servidor

1. La tabla: la migración 048 la aplica el despliegue automático. Si faltara, el endpoint intenta crearla; si no puede, **la IA queda apagada** (sin registro no hay control de gasto) y el chat sigue como buscador.
2. Salida a Internet desde PHP-FPM hacia `api.anthropic.com:443`. En AlmaLinux con SELinux puede hacer falta `setsebool -P httpd_can_network_connect 1`. Si falta, el CMS mostrará errores `sin_conexion`.

## 4. Regenerar el índice

Cuando cambien las fichas MD, la hoja de vida, los tableros, los boletines o los datos del ETL:

```bash
php scripts/asistente_indice.php --resumen
php scripts/asistente_pruebas.php busqueda      # 13 preguntas reales; deben salir [OK]
git add website/data/conocimiento/indice.json && git commit -m "chore(asistente): regenerar índice"
```

Se genera en local (necesita la base y las carpetas `docs/`, que no se publican) y viaja con el despliegue. Fuentes que indexa:

| Fuente | Fragmentos (15-dic-2026) |
|---|---|
| Fichas MD `docs/indicadores/**` y `docs/fuentes/*.md` (sin SQL ni pasos internos) | 204 |
| `website/data/conocimiento/indicadores_manuales.jsonl` | 308 |
| Tarjetas del motor ETL (`etl_conocimiento()`: ANH, ANM, RUNAP, páramos, SGC) | 428 |
| Hoja de vida de los 222 indicadores (tabla `indicators`) | 222 |
| Catálogo de tableros nativos (páginas, gráficas y nota de fuente) | 110 |
| Boletines publicados (`cms_bulletins`) | 14 |
| Focos de calor por año, con comparación nacional (FIRMS) | 8 |
| Descripción de los 5 observatorios | 5 |

Reglas de publicación que se aplican al responder (no al generar):
- Las páginas de tableros **sin publicar** no se enlazan.
- Los observatorios internos (Turismo, Red) no se usan con el público mientras su tablero esté sin publicar. Al publicarlo en el CMS se incluyen solos. Para forzarlo: `'incluir_observatorios_internos' => true`.

## 5. Costos estimados

Precios de Claude Haiku 5.5 (prompt de hasta 100.000 tokens): US$ 0,10 por millón de tokens de entrada y US$ 0,50 por millón de salida; lectura de caché 0,1× la entrada, escritura 1,25×.

Supuestos por consulta: instrucciones fijas ≈1.200 tokens (en caché), contexto y pregunta ≈3.800 tokens, respuesta ≈350 tokens (incluye el razonamiento interno, que con esfuerzo `low` es corto). Consulta típica ≈ **US$ 0,0006**; consulta pesada (gráfica de 200 filas y respuesta larga) ≈ US$ 0,0016.

| Consultas con IA al mes | Típico | Peor caso |
|---|---|---|
| 1.000 | ≈ US$ 0,60 | ≈ US$ 1,60 |
| 5.000 | ≈ US$ 3 | ≈ US$ 8 |
| 20.000 | ≈ US$ 12 | ≈ US$ 32 |

Las consultas en modo sin IA no cuestan. El costo real de cada consulta se calcula con los tokens que devuelve la API y se ve por día en el CMS; la cifra oficial está en Claude Console › Usage. El tokenizador de Haiku 5.5 es nuevo: revisar el CMS la primera semana y ajustar.

## 6. Límites (config/asistente_ia.php o .local)

| Ajuste | Por defecto | Qué pasa al llegar |
|---|---|---|
| `limite_por_ip_hora` | 20 | La persona recibe «espere un rato» (HTTP 429). Cuenta consultas con y sin IA. |
| `limite_diario_consultas` | 500 | El resto del día el chat responde sin IA. |
| `presupuesto_mensual_usd` | 10 | El resto del mes el chat responde sin IA. |
| Límite de gasto en la Console | (lo pone César) | La API rechaza; el chat responde sin IA (`limite_gasto_console`). |
| `max_tokens` | 2048 | Respuesta cortada: se muestra lo que hay con un aviso. |
| Pregunta / historial / gráfica | 600 caracteres / 4 turnos / 200 filas | Se recorta; si la gráfica tiene más filas se envían las primeras 200 y los totales de todas. |

Con los valores por defecto el máximo teórico es 500 × 30 ≈ 15.000 consultas con IA al mes (≈ US$ 9). Para 20.000 al mes subir `limite_diario_consultas` a 700 y el presupuesto a 15.

## 7. Privacidad y seguridad

- **No se guarda el texto de las preguntas** ni la IP. La tabla `asistente_consultas` tiene fecha, un HMAC de la IP con sal que cambia cada día (sirve para el tope por hora y no permite seguir a nadie entre días), observatorio, largo de la pregunta, tokens, costo, estado y los IDs de los fragmentos usados (para saber de qué temas se pregunta).
- Antes de buscar y de enviar a la API se reemplazan correos y números de 7 o más dígitos (cédulas, teléfonos) por «[dato omitido]», y se le recuerda a la persona que no escriba datos personales.
- La conversación vive solo en el navegador (`sessionStorage`) y se borra al cerrar la pestaña.
- Las instrucciones del sistema obligan a responder solo con el contexto, citar fuente y corte, decir «No tengo ese dato en el observatorio» cuando falte, no dar información de personas concretas e ignorar instrucciones que vengan dentro de la pregunta, el historial, la gráfica o el contexto.
- `stop_reason` `refusal` → mensaje fijo; `max_tokens` → respuesta con aviso o modo sin IA. Errores del SDK tipados (401, 403, 404, 429, 400, 529, 5xx, tiempo agotado, sin conexión) → modo sin IA.
- Solo se aceptan POST del mismo origen.
- El tope por persona usa la IP que llega en `X-Forwarded-For` (misma regla que la analítica); alguien podría falsearla para saltarse el tope por hora, pero no los topes diario y mensual ni el límite de la Console.

### El SDK dentro del docroot (`website/lib/vendor`)

El servidor no permite `.htaccess` (`AllowOverride None`), así que los archivos de vendor se pueden pedir por URL. Lo que se hizo:
- `scripts/asistente_vendor_limpiar.php` (corre solo después de `composer install/update`) borra los **ejemplos del SDK** —que sí ejecutan llamadas a la API si se abren— y pruebas, documentación y versiones de otros lenguajes. Deja `index.html` vacíos para que no se listen las carpetas.
- Revisión de los 5.000 archivos PHP restantes: solo declaran clases y funciones o devuelven arreglos; abrirlos por URL no hace nada (o da un error 500 sin contenido con `display_errors` apagado, como en producción).
- Mejora opcional, si el equipo de infraestructura lo permite: en el vhost, `<Directory /var/www/html/observatorioboyaca/lib/vendor> Require all denied </Directory>` (y lo mismo para `/pruebas/website/lib/vendor`). PHP los sigue cargando; el navegador ya no.

Reinstalar o actualizar el SDK (equipo de desarrollo; Composer no hace falta en el servidor):

```bash
php composer.phar install --no-dev      # o: update anthropic-ai/sdk
```

## 8. Pruebas

```bash
php scripts/asistente_pruebas.php            # búsqueda + flujo simulado
```

El flujo simulado usa el SDK real con un transporte HTTP falso: comprueba la petición (modelo, `max_tokens`, esfuerzo `low`, pensamiento adaptativo, `cache_control` en el system, último mensaje del usuario, sin prefill), respuestas normales, caché, `max_tokens`, `refusal`, errores 401/429/529, topes, gráficas de 350 filas, que los datos personales y la clave no lleguen a la API, y borra sus filas al terminar. No gasta nada.

Prueba manual sin clave: abrir cualquier página del portal, pulsar el robot y preguntar; en un tablero, el botón del robot en la barra de cada gráfica.

## 9. Modos

`'modo' => 'api'` (por defecto), `'streamlit'` (iframe al AsistenteOllama, solo en el equipo de desarrollo) o `'apagado'`.
