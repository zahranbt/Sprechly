#!/bin/bash
# Dijalankan Railway setiap kali web online dinyalakan.
# Yang wajib diisi di Railway > Variables: APP_KEY, ADMIN_EMAIL, ADMIN_PASSWORD, GEMINI_API_KEY, BREVO_API_KEY.
set -e

missing=""
for name in APP_KEY ADMIN_EMAIL ADMIN_PASSWORD GEMINI_API_KEY BREVO_API_KEY; do
  [ -n "${!name}" ] || missing="$missing $name"
done
[ -z "$missing" ] || { echo "BELUM SIAP: isi dulu di Variables:$missing"; exit 1; }
[ -n "$RAILWAY_PUBLIC_DOMAIN" ] || { echo "BELUM SIAP: buat alamat web dulu di Settings > Networking > Generate Domain"; exit 1; }
# Tanpa volume, semua akun hilang setiap kali web dinyalakan ulang
[ -n "$RAILWAY_VOLUME_MOUNT_PATH" ] || { echo "BELUM SIAP: pasang Volume dulu, dengan mount path /data"; exit 1; }

# Pengaturan biasa (bukan rahasia). Bisa diganti lewat Variables dengan nama yang sama.
export APP_NAME="${APP_NAME:-SprechlyID}"
export APP_ENV=production
export APP_DEBUG=false
export APP_URL="${APP_URL:-https://$RAILWAY_PUBLIC_DOMAIN}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
export DB_DATABASE="${DB_DATABASE:-$RAILWAY_VOLUME_MOUNT_PATH/database.sqlite}"
export SESSION_DRIVER="${SESSION_DRIVER:-database}"
export SESSION_SECURE_COOKIE="${SESSION_SECURE_COOKIE:-true}"
export MAIL_MAILER="${MAIL_MAILER:-brevo}"
export MAIL_FROM_ADDRESS="${MAIL_FROM_ADDRESS:-sprechly.id@gmail.com}"
export MAIL_FROM_NAME="${MAIL_FROM_NAME:-Sprechly}"

[ "$DB_CONNECTION" != "sqlite" ] || touch "$DB_DATABASE"

php artisan optimize:clear
php artisan sprechly:setup
php artisan optimize

echo "Sprechly siap di $APP_URL"
exec docker-php-entrypoint --config /Caddyfile --adapter caddyfile 2>&1
