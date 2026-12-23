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
.exp-filtros{margin:.2rem 0 .6rem}
.exp-fila{display:flex;flex-wrap:wrap;gap:.5rem .8rem;align-items:flex-end}
.exp-fila label{font-size:.72rem;font-weight:700;color:#5d6b80;text-transform:uppercase;margin:0}
.exp-fila .form-select,.exp-fila .form-control{min-width:10rem;margin-top:.15rem;text-transform:none}
.exp-rapidos{display:inline-flex;flex-wrap:wrap;gap:.3rem}
.exp-rapidos button{border:1px solid #cfd8e6;background:#fff;border-radius:999px;font-size:.78rem;padding:.25rem .65rem;cursor:pointer}
.exp-rapidos button:hover,.exp-rapidos button:focus-visible{background:#eef2f7}
.exp-kpis{display:flex;flex-wrap:wrap;gap:.5rem;align-items:stretch;margin-top:.6rem}
.exp-kpis p{display:flex;align-items:center;font-weight:800;color:#132033;margin:0;min-width:11rem}
.exp-kpis div{background:#f6f9ff;border:1px solid #e3ebfa;border-radius:10px;padding:.35rem .7rem}
.exp-kpis b{display:block;font-size:1.2rem;font-weight:800;color:#9a3412;line-height:1.2}
.exp-kpis span{font-size:.75rem;color:#4b5768}
.exp-panel{margin-top:.8rem}
.exp-ficha{border:1px solid #cfe3d6;background:#f7fbf8;border-radius:12px;padding:.7rem .85rem;margin-bottom:.6rem;font-size:.86rem}
.exp-hist{margin:.5rem 0 .8rem}
.exp-hist figcaption{font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.2rem}
.exp-barras{display:flex;align-items:flex-end;gap:2px;height:84px;background:#fff;border:1px solid #e6ecf6;border-radius:8px;padding:4px;overflow:hidden}
.exp-barra{flex:1 1 0;min-width:0;height:100%;display:flex;align-items:flex-end;border:0;background:transparent;padding:0;cursor:pointer}
.exp-barra span{display:block;width:100%;background:#0f766e;border-radius:2px 2px 0 0}
.exp-barra:hover,.exp-barra:focus-visible{background:#ccfbf1}
.exp-eje{display:flex;justify-content:space-between;gap:.5rem;flex-wrap:wrap;font-size:.72rem;color:#6b7280}
.exp-titulo{font-weight:800;margin:.8rem 0 .4rem}
.exp-det{border:1px solid #e6ecf6;border-radius:10px;padding:.45rem .75rem;margin-bottom:.4rem;background:#fff}
.exp-det summary{cursor:pointer;font-weight:700;font-size:.9rem}
.exp-explica{font-size:.83rem;color:#4b5768;margin:.4rem 0}
.exp-tabla{font-size:.8rem;margin-bottom:.3rem}
.exp-vacio{font-size:.8rem;color:#6b7280;margin:.3rem 0}
.exp-link{border:0;background:transparent;color:#14532d;text-decoration:underline;padding:0;cursor:pointer}
</style>
