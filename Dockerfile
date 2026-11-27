# ---------------------------------------------------------------------------
# Dockerfile untuk hosting gratis di Render (PHP 8.2 + nginx + php-fpm)
# Disesuaikan dari contoh resmi Render: render-examples/php-laravel-docker
# ---------------------------------------------------------------------------
FROM php:8.2-fpm-alpine

# Paket sistem + ekstensi PHP:
#   - pdo_sqlite : WAJIB, aplikasi ini memakai database SQLite
#   - pdo_pgsql  : dipasang agar mudah pindah ke Render Postgres bila perlu
#   - opcache    : mempercepat eksekusi PHP
# Ekstensi yang sudah tersedia di image tidak dipasang ulang (dicek dulu),
# supaya perintah docker-php-ext-install tidak gagal.
# zip/unzip dibutuhkan composer saat mengunduh paket (format .zip),
# tanpanya build gagal dengan pesan "zip extension and unzip ... missing".
RUN apk add --no-cache bash nginx supervisor libpq sqlite-libs libzip unzip \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS postgresql-dev sqlite-dev libzip-dev \
    && (php -r 'exit(extension_loaded("pdo_sqlite") ? 0 : 1);' || docker-php-ext-install pdo_sqlite) \
    && docker-php-ext-install pdo_pgsql zip opcache \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Nilai default untuk produksi (bisa ditimpa environment variable Render)
ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    COMPOSER_ALLOW_SUPERUSER=1

# Konfigurasi PHP, php-fpm, nginx, dan supervisor (mengikuti contoh resmi Render)
COPY conf/php/docker-vars.ini /usr/local/etc/php/conf.d/docker-vars.ini
COPY conf/php/www-overrides.conf /usr/local/etc/php-fpm.d/zz-overrides.conf
COPY conf/nginx/nginx-site.conf /etc/nginx/http.d/default.conf
COPY conf/supervisor/supervisord.conf /etc/supervisord.conf
COPY conf/start.sh /start.sh

RUN chmod +x /start.sh

WORKDIR /var/www/html

# File .env SENGAJA tidak ikut ke dalam image (lihat .dockerignore).
# Semua konfigurasi produksi datang dari environment variable Render.
COPY . .

# Dependensi PHP dipasang saat build, supaya saat situs dinyalakan tinggal jalan.
# Composer otomatis menjalankan `php artisan package:discover` lewat post-autoload-dump.
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist \
    && chown -R www-data:www-data storage bootstrap/cache database

# Render memakai nilai PORT (di-set 80 di render.yaml) untuk meneruskan
# trafik; EXPOSE dipakai sebagai deteksi cadangan.
EXPOSE 80

CMD ["/start.sh"]
