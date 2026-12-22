<?php
/**
 * Lleva a la categoría «Turismo» del tablero económico las páginas del tablero de
 * turismo (ocupación, extranjeros, movilidad y oferta), que llegan hasta 2026. Usa los
 * mismos conjuntos de datos: no se duplican ni se vuelven a descargar ('reusar').
 */
function economico_turismo(): array
{
    $tur = (static function () {
        return require __DIR__ . '/turismo.php';
    })();

    // Dentro de una sola pestaña los títulos necesitan decir de qué hablan.
    $titulos = [
        'boyaca-en-el-pais' => 'Oferta: Boyacá en el país', 'alojamiento' => 'Oferta: alojamiento y empleo', 'municipios' => 'Oferta por municipio',
        'boyaca-pais' => 'Extranjeros: Boyacá frente al país', 'ciudades-paises' => 'Extranjeros: ciudades y países',
    ];
    $paginas = [];
    $usados = [];
    foreach (['ocupacion', 'extranjeros', 'conectividad', 'oferta'] as $slug) {
        foreach ($tur['categorias'] as $c) {
            if (($c['slug'] ?? '') !== $slug) {
                continue;
            }
            foreach ($c['paginas'] as $p) {
                $p['titulo'] = $titulos[$p['slug']] ?? $p['titulo'];
                $paginas[] = $p;
                foreach ($p['visuales'] as $v) {
                    $usados[$v['ds'] ?? ''] = true;
                }
            }
        }
    }
    $datasets = [];
    foreach ($tur['datasets'] as $ds) {
        if (isset($usados[$ds['slug']])) {
            $datasets[] = $ds + ['reusar' => 'turismo'];
        }
    }

    return [$paginas, $datasets];
}
