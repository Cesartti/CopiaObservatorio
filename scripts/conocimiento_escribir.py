"""Escribe en docs/conocimiento/ lo que devuelve api/conocimiento_md.php.

Uso: python scripts/conocimiento_escribir.py respuesta.json
Solo acepta rutas .md sencillas dentro de la carpeta (el JSON viene de la red).
"""
import io
import json
import pathlib
import re
import sys

DESTINO = pathlib.Path(__file__).resolve().parent.parent / "docs" / "conocimiento"
RUTA = re.compile(r"^(?:(?:indicadores|tableros)/)?[A-Za-z0-9_-]+\.md$")

with io.open(sys.argv[1], encoding="utf-8") as f:
    archivos = json.load(f)["archivos"]

if "README.md" not in archivos or "boletines.md" not in archivos:
    sys.exit("La respuesta está incompleta: no se toca nada.")

nuevos = {r: c for r, c in archivos.items() if RUTA.match(r) and isinstance(c, str)}
for viejo in DESTINO.rglob("*.md"):
    if viejo.relative_to(DESTINO).as_posix() not in nuevos:
        viejo.unlink()
for ruta, contenido in nuevos.items():
    p = DESTINO / ruta
    p.parent.mkdir(parents=True, exist_ok=True)
    p.write_text(contenido, encoding="utf-8", newline="\n")
print(f"{len(nuevos)} archivos en {DESTINO.name}/")
