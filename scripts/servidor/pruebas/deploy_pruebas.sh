#!/bin/bash
# Despliegue automático del ENTORNO DE PRUEBAS desde la rama «pruebas» (cron cada 2 min).
# Producción sigue saliendo solo de «main» con /opt/observatorios/deploy.sh.
set -uo pipefail
REPO=/opt/observatorios/repo_pruebas
RAIZ=/var/www/html/observatorioboyaca_pruebas
DOC=$RAIZ/website
DB=observatorio_pruebas

cd "$REPO" || exit 1
git fetch --quiet origin pruebas || exit 0
BEFORE=$(git rev-parse HEAD)
AFTER=$(git rev-parse origin/pruebas)
[ "$BEFORE" = "$AFTER" ] && [ "${1:-}" != "--forzar" ] && exit 0
git reset --hard --quiet origin/pruebas

# Migraciones nuevas de este cambio (son idempotentes)
for f in $(git diff --name-only "$BEFORE" "$AFTER" -- database/migrations/ | grep '\.sql$'); do
  mysql "$DB" < "$f" && echo "$(date '+%F %T') migracion: $f"
done

rsync -a --exclude 'config/*.local.php' "$REPO/website/" "$DOC/"
install -m 644 "$REPO/scripts/servidor/pruebas/guardia.php" "$RAIZ/_pruebas/guardia.php"

# Tableros cuya semilla cambió: se reinstalan desde la semilla publicada
OBS=$(git diff --name-only "$BEFORE" "$AFTER" -- website/data/tableros/semilla/ \
      | sed -n 's#.*/semilla/\([a-z_]*\)\.json.*#\1#p; s#.*/datasets/\([a-z]*\)_.*#\1#p' | sort -u \
      | sed 's/^tur$/turismo/; s/^soc$/social/; s/^gen$/genero/' | paste -sd, -)
[ -n "$OBS" ] && php "$REPO/scripts/tableros_reinstalar.php" --sitio="$DOC" --obs="$OBS"

# Ajustes propios de pruebas (idempotentes)
[ -f "$REPO/scripts/servidor/pruebas/ajustes_pruebas.sql" ] && mysql "$DB" < "$REPO/scripts/servidor/pruebas/ajustes_pruebas.sql"

chown -R apache:apache "$RAIZ"
restorecon -R "$RAIZ" 2>/dev/null || true
echo "$(date '+%F %T') pruebas desplegado $AFTER"

# Se actualiza a sí mismo para el próximo ciclo (mv: el proceso actual sigue con su copia)
install -m 700 "$REPO/scripts/servidor/pruebas/deploy_pruebas.sh" /opt/observatorios/deploy_pruebas.sh.nuevo \
  && mv -f /opt/observatorios/deploy_pruebas.sh.nuevo /opt/observatorios/deploy_pruebas.sh
