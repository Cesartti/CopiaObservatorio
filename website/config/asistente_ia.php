<?php

/**
 * Asistente del portal (chat en línea con Claude Haiku 5.5).
 *
 * Valores por defecto, versionados. La clave y los ajustes de cada servidor van
 * en asistente_ia.local.php (NO versionado; plantilla: asistente_ia.local.php.example).
 * La clave también se puede dar con la variable de entorno ANTHROPIC_API_KEY
 * o GEMINI_API_KEY.
 *
 * Dos proveedores: Claude (de pago por uso) o Gemini (tiene nivel gratuito, con
 * condiciones: ver docs/asistente-ia.md antes de usarlo con el público).
 *
 * Sin clave el chat funciona igual, en «modo sin IA»: devuelve los fragmentos
 * más relevantes del índice de conocimiento con sus enlaces (un buscador).
 *
 * Documentación: docs/asistente-ia.md
 */

$defaults = [
    /*
     * api       → chat propio del portal (este módulo). Es el modo del servidor.
     * streamlit → iframe al AsistenteOllama local (solo sirve en el equipo de desarrollo).
     * apagado   → no se muestra ningún asistente.
     */
    'modo' => 'api',

    /** Clave de la API de Anthropic. Vacía = modo sin IA. Nunca se imprime ni se registra. */
    'anthropic_api_key' => '',

    /** Clave de Gemini (Google AI Studio). Alternativa a la de Claude. */
    'gemini_api_key' => '',

    /** claude | gemini. Vacío = automático: Claude si tiene clave; si no, Gemini. */
    'proveedor' => '',

    /** Modelo cuando el proveedor es Gemini. */
    'modelo_gemini' => 'gemini-3.5-flash-lite',

    /** Precios de Gemini en USD por millón de tokens (0 en el nivel gratuito). */
    'precios_gemini' => ['entrada' => 0.0, 'salida' => 0.0, 'cache_escritura' => 0.0, 'cache_lectura' => 0.0],

    /** Modelo: Claude Haiku 5.5 (el más económico). */
    'modelo' => 'claude-haiku-5-5',

    /** Esfuerzo de razonamiento (low | medium | high). «low» = más barato y rápido. */
    'esfuerzo' => 'low',

    /** Tope de tokens de salida por respuesta (incluye el razonamiento interno). */
    'max_tokens' => 2048,

    /** Segundos de espera de la API antes de rendirse (cada intento). */
    'timeout_s' => 30,

    /** Reintentos automáticos del SDK ante 429/5xx. */
    'reintentos' => 1,

    /** Topes de consumo (protegen el presupuesto). */
    'limite_diario_consultas' => 500,   // consultas a la IA por día, todo el portal
    'limite_por_ip_hora' => 20,          // consultas (con o sin IA) por persona y hora
    'presupuesto_mensual_usd' => 10.0,   // al llegar aquí la IA se apaga hasta el mes siguiente

    /** Precios de Claude Haiku 5.5 en USD por millón de tokens (prompt ≤ 100K tokens). */
    'precios' => [
        'entrada' => 0.10,
        'salida' => 0.50,
        'cache_escritura' => 0.125, // 1,25 × entrada (caché de 5 minutos)
        'cache_lectura' => 0.01,    // 0,1 × entrada
    ],

    /** Búsqueda: cuántos fragmentos enviar al modelo y tope aproximado de tokens de contexto. */
    'fragmentos' => 8,
    'tokens_contexto' => 6000,

    /**
     * Observatorios internos (config/observatorios_internos.php: Turismo, Red) mientras
     * su tablero esté sin publicar: false = el chat no usa sus fichas con el público.
     * Al publicar el tablero en el CMS se incluyen solos.
     */
    'incluir_observatorios_internos' => false,

    /** Índice de conocimiento (lo genera scripts/asistente_indice.php). */
    'indice' => __DIR__ . '/../data/conocimiento/indice.json',

    /**
     * Sal para el hash de la IP. Si se deja vacía se deriva de la ruta del sitio.
     * El hash además cambia cada día, así que no permite seguir a una persona entre días.
     */
    'sal_ip' => '',
];

$localFile = __DIR__ . '/asistente_ia.local.php';
if (is_readable($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        $defaults = array_replace($defaults, $local);
    }
}

if (($defaults['anthropic_api_key'] ?? '') === '') {
    $env = getenv('ANTHROPIC_API_KEY');
    if (is_string($env) && $env !== '') {
        $defaults['anthropic_api_key'] = $env;
    }
}

if (($defaults['gemini_api_key'] ?? '') === '') {
    $env = getenv('GEMINI_API_KEY');
    if (is_string($env) && $env !== '') {
        $defaults['gemini_api_key'] = $env;
    }
}

return $defaults;
