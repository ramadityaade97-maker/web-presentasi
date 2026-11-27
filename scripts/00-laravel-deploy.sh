#!/usr/bin/env bash
# Dijalankan otomatis oleh conf/start.sh setiap kali container dinyalakan.
set -e

cd /var/www/html

echo "==> Menyiapkan database SQLite"
# Disk di Render bersifat sementara, jadi file database dibuat ulang tiap hidup.
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi
chown www-data:www-data database/database.sqlite

echo "==> Membuat cache konfigurasi"
php artisan config:cache

echo "==> Membuat cache rute"
# Rute presentasi memakai closure, sehingga route:cache akan menolaknya.
# Bukan masalah — dilewati saja, situs tetap berjalan.
php artisan route:cache || echo "    cache rute dilewati (rute memakai closure)"

echo "==> Menjalankan migrasi database"
php artisan migrate --force

echo "==> Deploy selesai, nginx + php-fpm akan dinyalakan"
