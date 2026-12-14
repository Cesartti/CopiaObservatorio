#!/bin/bash
# Revisión de solo lectura del servidor de producción (no cambia nada).
# Uso: ssh root@172.20.1.231 'bash -s' < scripts/servidor/revisar_servidor.sh
httpd -v | head -1
echo '--- conf.d'; ls /etc/httpd/conf.d/
echo '--- staging.conf'; grep -v '^\s*#' /etc/httpd/conf.d/staging.conf 2>/dev/null | grep -v '^\s*$'
echo '--- vhosts'; grep -n -i 'VirtualHost\|DocumentRoot\|ServerName\|Alias \|SetHandler\|proxy:\|AllowOverride' /etc/httpd/conf.d/ssl.conf /etc/httpd/conf/httpd.conf /etc/httpd/conf.d/php.conf 2>/dev/null | grep -v ':\s*#'
echo '--- php-fpm'; ls /etc/php-fpm.d/; grep -E '^(listen|user|group|php_)' /etc/php-fpm.d/www.conf
echo '--- firewall'; firewall-cmd --list-ports 2>/dev/null; firewall-cmd --list-services 2>/dev/null
echo '--- disco'; df -h /var /opt | tail -2; du -sh /var/www/html/observatorioboyaca /var/www/html/observatorioboyaca2 2>/dev/null
echo '--- bases de datos (MB)'; mysql -N -e "SELECT table_schema, ROUND(SUM(data_length+index_length)/1048576) FROM information_schema.tables GROUP BY table_schema" 2>&1 | head
echo '--- cron'; crontab -l 2>/dev/null | grep -v '^#'
echo '--- deploy.sh (sin credenciales)'; grep -v -i 'pass\|password\|-p' /opt/observatorios/deploy.sh | head -40
