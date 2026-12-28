#!/bin/bash
set -e
cd /var/www/html

export PORT="${PORT:-80}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:${PORT}}}"
export TRUST_PROXIES="${TRUST_PROXIES:-*}"
[ -z "$APP_KEY" ] && APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"

cat > .env <<EOF
APP_NAME=MediRendezVous
APP_ENV=${APP_ENV}
APP_KEY=${APP_KEY}
APP_DEBUG=${APP_DEBUG}
APP_URL=${APP_URL}
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US
LOG_CHANNEL=stderr
LOG_LEVEL=warning
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite
SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
BROADCAST_CONNECTION=log
MAIL_MAILER=log
TRUST_PROXIES=${TRUST_PROXIES}
EOF

touch database/database.sqlite
php artisan optimize:clear >/dev/null 2>&1 || true
php artisan package:discover --ansi >/dev/null 2>&1 || true
php artisan migrate --seed --force
php artisan storage:link >/dev/null 2>&1 || true

chown -R www-data:www-data database storage bootstrap/cache
chmod -R ug+rwX database storage bootstrap/cache

sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
