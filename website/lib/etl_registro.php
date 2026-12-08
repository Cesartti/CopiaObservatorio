<?php

/**
 * Registro liviano en el catálogo de fuentes (tabla etl_fuentes) para los
 * módulos que ya descargaban datos por su cuenta (fenómenos, agua, TRM).
 *
 * No cambia cómo descargan: solo anota, cuando hay una descarga real (no en
 * cada visita servida desde caché), si la fuente respondió. Así «Estado de
 * datos» y el CMS muestran el estado de todas las fuentes en un solo lugar.
 * Nunca lanza excepciones ni guarda URLs (algunas llevan claves).
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/** Clave del catálogo según el servidor al que se le pidió el dato. */
function etl_clave_por_url(string $url): ?string
{
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));

    return match (true) {
        str_ends_with($host, 'cpc.ncep.noaa.gov') => 'noaa_oni',
        str_starts_with($host, 'firms.') => 'nasa_firms',
        str_starts_with($host, 'eonet.') => 'nasa_eonet',
        $host === 'fews.ideam.gov.co' => 'ideam_fews',
        $host === 'www.datos.gov.co' && str_contains($url, '32sa-8pi3') => 'datos_gov_trm',
        default => null,
    };
}

function etl_registrar_modulo(string $clave, bool $ok, string $mensaje = '', ?int $registros = null): void
{
    try {
        $pdo = cms_pdo();
        if (!$pdo) {
            return;
        }
        $pdo->prepare(
            'UPDATE etl_fuentes SET ultima_ejecucion = NOW(), ultimo_estado = ?, ultimo_mensaje = ?,
                    ultimos_registros = COALESCE(?, ultimos_registros)' . ($ok ? ', ultimo_exito = NOW()' : '') . '
             WHERE clave = ? AND gestionada = 0'
        )->execute([$ok ? 'ok' : 'error', mb_substr($mensaje !== '' ? $mensaje : ($ok ? 'Respondió' : 'Sin respuesta; se usa la copia en caché'), 0, 500), $registros, $clave]);
    } catch (Throwable $e) {
        // La migración 040 aún no se aplicó o no hay base de datos: no pasa nada.
    }
}

/** Atajo para los módulos: registra según la URL pedida. */
function etl_registrar_url(string $url, bool $ok): void
{
    $clave = etl_clave_por_url($url);
    if ($clave !== null) {
        etl_registrar_modulo($clave, $ok);
    }
}
