#!/bin/bash
# Actualiza el despliegue de pruebas a la versión del repositorio y lo corre ya.
set -uo pipefail
REPO=/opt/observatorios/repo_pruebas
git -C "$REPO" fetch --quiet origin pruebas && git -C "$REPO" reset --hard --quiet origin/pruebas
install -m 700 "$REPO/scripts/servidor/pruebas/deploy_pruebas.sh" /opt/observatorios/deploy_pruebas.sh
/opt/observatorios/deploy_pruebas.sh --forzar
mysql -N -e "SELECT observatorio, activo, en_micrositio FROM observatorio_pruebas.td_tableros"
tail -5 /var/log/observatorios_pruebas.log
echo "focos cargados en pruebas: $(mysql -N -e 'SELECT COUNT(*) FROM observatorio_pruebas.fen_focos_historico' 2>/dev/null)"
