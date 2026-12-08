<?php
/**
 * Estilos comunes de las pestañas alimentadas por el motor ETL
 * (Hidrocarburos, Minería…). Se imprimen una sola vez por página.
 */
if (!empty($GLOBALS['etl_estilos_impresos'])) {
    return;
}
$GLOBALS['etl_estilos_impresos'] = true;
?>
<style>
    .etl-cab{border-radius:16px;padding:1.1rem 1.25rem;color:#fff;background:var(--etl-cab,linear-gradient(135deg,#1f2937,#78350f));display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between;margin-bottom:1rem}
    .etl-cab h3{font-size:1.15rem;font-weight:800;margin:0 0 .25rem}
    .etl-cab p{margin:0;font-size:.86rem;opacity:.92;max-width:760px}
    .etl-cab__fecha{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.28);border-radius:12px;padding:.5rem .85rem;font-size:.78rem;text-align:center}
    .etl-cab__fecha b{display:block;font-size:.95rem}
    .etl-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:.75rem;margin:0 0 1rem}
    .etl-kpi{background:#f8fafc;border:1px solid #e6ecf6;border-radius:12px;padding:.8rem .9rem}
    .etl-kpi b{display:block;font-size:1.5rem;font-weight:800;color:var(--obs-color,#0d6efd);line-height:1.1}
    .etl-kpi span{font-size:.78rem;color:#5d6b80;line-height:1.25;display:block}
    .etl-mapa{width:100%;height:560px;border-radius:14px;border:1px solid #e6ecf6;background:#eef2f7;z-index:0}
    @media (max-width:575.98px){.etl-mapa{height:440px}}
    .etl-capas{display:flex;flex-wrap:wrap;gap:.4rem 1rem;align-items:center;background:#f6f9ff;border:1px solid #e3ebfa;border-radius:12px;padding:.5rem .75rem;margin-bottom:.6rem;font-size:.85rem}
    .etl-capas label{cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:.35rem}
    .etl-capas input{cursor:pointer}
    .etl-capas input:not(:checked)+span{opacity:.5}
    .etl-capas small{color:#64748b;font-variant-numeric:tabular-nums}
    .etl-sim{display:inline-block;width:.7rem;height:.7rem;border-radius:50%;border:1px solid rgba(0,0,0,.25);vertical-align:middle}
    .etl-sim--linea{border-radius:0;height:3px;width:1rem;border:none}
    .etl-sim--area{border-radius:3px}
    .etl-leyenda{display:flex;flex-wrap:wrap;gap:.5rem 1rem;margin-top:.6rem;font-size:.8rem;color:#4b5768}
    .etl-leyenda i{width:12px;height:12px;border-radius:3px;display:inline-block;margin-right:.3rem;vertical-align:-1px;opacity:.85}
    .etl-lista{list-style:none;padding:0;margin:.4rem 0 0}
    .etl-lista li{display:flex;justify-content:space-between;gap:.75rem;padding:.35rem 0;border-bottom:1px dashed #e6ecf6;font-size:.86rem}
    .etl-lista li:last-child{border-bottom:none}
    .etl-lista li b{color:var(--obs-color,#0d6efd);font-variant-numeric:tabular-nums;white-space:nowrap}
    .etl-nota{font-size:.78rem;color:#5d6b80}
    .etl-pop{font-size:.82rem;line-height:1.35}
    .etl-pop b{display:block;font-size:.9rem;margin-bottom:.15rem}
</style>
