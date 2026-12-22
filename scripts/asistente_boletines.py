#!/usr/bin/env python3
"""Indexa los boletines PDF página por página para el asistente.

Genera website/data/conocimiento/boletines_paginas.json. El chat lo usa para
decir en qué página está un tema y abrir el PDF justo ahí (#page=N).

Solo entran los boletines de la lista. Al publicar uno nuevo se agrega aquí y
se vuelve a ejecutar:  python scripts/asistente_boletines.py
Requiere PyMuPDF (pip install pymupdf).
"""
import json
import re
from pathlib import Path

import fitz

RAIZ = Path(__file__).resolve().parent.parent / "website"
SALIDA = RAIZ / "data" / "conocimiento" / "boletines_paginas.json"

# archivo en assets/pdf -> (título, observatorio, año)
BOLETINES = {
    "BOLETIN_VIOLENCIAS_2026.pdf": ("Boletín de Violencia Boyacá 2026", "social", 2026),
    "RESUMEN_EJECUTIVO_BOLETIN_VIOLENCIAS_2026.pdf": ("Resumen ejecutivo del Boletín de Violencia Boyacá 2026", "social", 2026),
    "BOLETIN_VIOLENCIAS_NOVIEMBRE_2025.pdf": ("Boletín de violencias, noviembre 2025", "social", 2025),
}
MAX_TEXTO = 2600  # caracteres por página: una página densa cabe casi completa


def limpiar(texto: str) -> str:
    texto = texto.replace("­", "")
    texto = re.sub(r"(\w)-\n(\w)", r"\1\2", texto)  # palabras partidas al final de la línea
    return re.sub(r"\s+", " ", texto).strip()


def es_indice(texto: str) -> bool:
    """Las páginas de contenido y las de bibliografía mencionan todo y no explican nada."""
    return len(re.findall(r"\.{6,}|…{3,}", texto)) >= 5 or len(re.findall(r"https?://", texto)) >= 3


def main() -> None:
    paginas = []
    for archivo, (titulo, obs, anio) in BOLETINES.items():
        ruta = RAIZ / "assets" / "pdf" / archivo
        if not ruta.exists():
            print("falta", archivo)
            continue
        n = 0
        with fitz.open(ruta) as pdf:
            for i, pagina in enumerate(pdf, start=1):
                texto = limpiar(pagina.get_text(sort=True))
                if len(texto) < 200 or es_indice(texto):
                    continue
                paginas.append({"archivo": "assets/pdf/" + archivo, "titulo": titulo, "obs": obs,
                                "anio": anio, "pagina": i, "texto": texto[:MAX_TEXTO]})
                n += 1
        print(f"{archivo}: {n} páginas")
    SALIDA.parent.mkdir(parents=True, exist_ok=True)
    SALIDA.write_text(json.dumps({"paginas": paginas}, ensure_ascii=False, separators=(",", ":")),
                      encoding="utf-8", newline="\n")
    print(f"{len(paginas)} páginas en {SALIDA.name} ({SALIDA.stat().st_size // 1024} KB)")


if __name__ == "__main__":
    main()
