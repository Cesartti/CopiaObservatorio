#!/bin/bash
# Retira el ENTORNO DE PRUEBAS (configuración, cron y procesos). La carpeta y la base
# de datos se conservan; para borrarlas del todo agregue --borrar-todo.
set -uo pipefail
rm -f /etc/httpd/conf.d/pruebas.conf /etc/php-fpm.d/pruebas.conf /opt/observatorios/deploy_pruebas.sh
crontab -l 2>/dev/null | grep -v 'deploy_pruebas\|observatorioboyaca_pruebas' | crontab -
apachectl configtest && systemctl reload httpd && systemctl reload php-fpm
if [ "${1:-}" = "--borrar-todo" ]; then
  rm -rf /var/www/html/observatorioboyaca_pruebas /opt/observatorios/repo_pruebas /var/lib/php/session_pruebas
  mysql -e "DROP DATABASE IF EXISTS observatorio_pruebas"
fi
echo "Entorno de pruebas retirado. Producción no se tocó."
