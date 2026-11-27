#!/usr/bin/env bash
# Dijalankan setiap kali container hidup (lihat CMD pada Dockerfile).
set -e

# Jalankan skrip deploy terurut berdasarkan nama file (00-, 01-, dst.)
for script in /var/www/html/scripts/*; do
  if [ -f "$script" ]; then
    bash "$script"
  fi
done

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
