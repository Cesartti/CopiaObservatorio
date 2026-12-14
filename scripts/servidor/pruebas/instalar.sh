#!/bin/bash
# Instala el ENTORNO DE PRUEBAS en el servidor (una sola vez, como root).
#   https://observatorios.boyaca.gov.co/pruebas/  · rama «pruebas» · base observatorio_pruebas
# Producción (docroot, base de datos, grupo www de PHP-FPM y deploy.sh) no se toca.
set -uo pipefail
PROD=/var/www/html/observatorioboyaca
RAIZ=/var/www/html/observatorioboyaca_pruebas
DOC=$RAIZ/website
REPO_PROD=/opt/observatorios/repo
REPO=/opt/observatorios/repo_pruebas
DB_PROD=observatorio_boyaca
DB=observatorio_pruebas
paso() { echo; echo "== $*"; }
falla() { echo "ERROR: $*"; exit 1; }

paso "1. Código de la rama «pruebas»"
if [ ! -d "$REPO/.git" ]; then
  git clone --quiet "$(git -C "$REPO_PROD" remote get-url origin)" "$REPO" || falla "no se pudo clonar el repositorio"
fi
git -C "$REPO" fetch --quiet origin pruebas || falla "no existe la rama pruebas en el repositorio"
git -C "$REPO" checkout --quiet -B pruebas origin/pruebas
git -C "$REPO" log --oneline -1

paso "2. Base de datos $DB (copia de producción)"
if mysql -e "USE $DB" 2>/dev/null; then
  echo "ya existe: se conserva"
else
  mysql -e "CREATE DATABASE $DB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci" || falla "no se pudo crear la base"
  mysqldump --single-transaction --routines --triggers "$DB_PROD" | mysql "$DB" || falla "no se pudo copiar la base"
  USR=$(grep -oP "'(user|username)'\s*=>\s*'\K[^']+" "$PROD/config/database.local.php" | head -1)
  [ -n "$USR" ] && mysql -e "GRANT ALL PRIVILEGES ON $DB.* TO '$USR'@'localhost'; FLUSH PRIVILEGES"
  echo "copiada: $(mysql -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DB'") tablas"
fi

paso "3. Archivos del sitio de pruebas"
mkdir -p "$DOC" "$RAIZ/_pruebas"
if [ ! -f "$DOC/config/database.local.php" ]; then
  rsync -a "$PROD/" "$DOC/"     # uploads, semillas locales y configuraciones *.local.php
  sed -i "s/$DB_PROD/$DB/g" "$DOC/config/database.local.php"
fi
grep -q "$DB" "$DOC/config/database.local.php" || falla "database.local.php de pruebas no apunta a $DB"
rsync -a --exclude 'config/*.local.php' "$REPO/website/" "$DOC/"
install -m 644 "$REPO/scripts/servidor/pruebas/guardia.php" "$RAIZ/_pruebas/guardia.php"
install -m 700 "$REPO/scripts/servidor/pruebas/deploy_pruebas.sh" /opt/observatorios/deploy_pruebas.sh
mkdir -p /var/lib/php/session_pruebas
chown apache:apache /var/lib/php/session_pruebas && chmod 770 /var/lib/php/session_pruebas
chcon --reference=/var/lib/php/session /var/lib/php/session_pruebas 2>/dev/null || true
chown -R apache:apache "$RAIZ"
restorecon -R "$RAIZ" 2>/dev/null || true

paso "4. Configuración de PHP-FPM y Apache (se valida antes de recargar)"
install -m 644 "$REPO/scripts/servidor/pruebas/php-fpm-pruebas.conf" /etc/php-fpm.d/pruebas.conf
install -m 644 "$REPO/scripts/servidor/pruebas/pruebas.conf" /etc/httpd/conf.d/pruebas.conf
httpd -M 2>/dev/null | grep -q headers_module || sed -i '/Header always set/d' /etc/httpd/conf.d/pruebas.conf
if ! php-fpm -t 2>&1 | grep -q 'successful' || ! apachectl configtest 2>&1 | grep -q 'Syntax OK'; then
  php-fpm -t; apachectl configtest
  rm -f /etc/php-fpm.d/pruebas.conf /etc/httpd/conf.d/pruebas.conf
  falla "la configuración no pasó la validación; se retiró y producción sigue igual"
fi
systemctl reload php-fpm && systemctl reload httpd
sleep 2
ls -l /run/php-fpm/pruebas.sock

paso "5. Migraciones y tableros que solo están en «pruebas»"
git -C "$REPO" fetch --quiet origin main
for f in $(git -C "$REPO" diff --name-only origin/main origin/pruebas -- database/migrations/ | grep '\.sql$'); do
  mysql "$DB" < "$REPO/$f" && echo "migración aplicada: $f"
done
OBS=$(git -C "$REPO" diff --name-only origin/main origin/pruebas -- website/data/tableros/semilla/ \
      | sed -n 's#.*/semilla/\([a-z_]*\)\.json.*#\1#p' | sort -u | paste -sd, -)
[ -n "$OBS" ] && php "$REPO/scripts/tableros_reinstalar.php" --sitio="$DOC" --obs="$OBS"

paso "6. Tareas programadas (cron)"
( crontab -l 2>/dev/null | grep -v 'deploy_pruebas\|observatorioboyaca_pruebas'
  echo "*/2 * * * * /opt/observatorios/deploy_pruebas.sh >> /var/log/observatorios_pruebas.log 2>&1"
  echo "40 3 * * * php $REPO/scripts/etl_runner.php --sitio=$DOC >> /var/log/observatorios_pruebas_etl.log 2>&1"
) | crontab -
crontab -l | grep pruebas

paso "7. Histórico de focos de calor para pruebas (en segundo plano, ~55 min)"
if [ -f "$REPO/scripts/fenomenos_historico.php" ]; then
  nohup php "$REPO/scripts/fenomenos_historico.php" --sitio="$DOC" >> /var/log/observatorios_pruebas_focos.log 2>&1 &
  echo "lanzado (log: /var/log/observatorios_pruebas_focos.log)"
fi

paso "8. Verificación"
echo "pruebas  : $(curl -s -o /dev/null -w '%{http_code} -> %{redirect_url}' https://observatorios.boyaca.gov.co/pruebas/website/index.php)"
echo "login    : $(curl -s -o /dev/null -w '%{http_code}' https://observatorios.boyaca.gov.co/pruebas/website/admin/auth/login.php)"
echo "producción: $(curl -s -o /dev/null -w '%{http_code}' https://observatorios.boyaca.gov.co/)"
echo; echo "Listo. Entre a https://observatorios.boyaca.gov.co/pruebas/ con su usuario del CMS."
