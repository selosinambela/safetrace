#!/bin/sh
set -eu
mkdir -p /state /checkpoints storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [ ! -f /state/.env ]; then cp .env.example /state/.env; fi
ln -sf /state/.env .env
if ! grep -q '^APP_KEY=base64:' .env; then php artisan key:generate --force; fi
php artisan safetrace:keys
php artisan migrate --force
php artisan db:seed --force
php artisan schedule:work >/dev/null 2>&1 &
SCHED=$!
trap 'kill "$SCHED" "$SERVER" 2>/dev/null || true' INT TERM
php -d upload_max_filesize=10M -d post_max_size=12M -d memory_limit=256M artisan serve --host=0.0.0.0 --port=8000 >/dev/null 2>&1 &
SERVER=$!
echo 'SafeTrace local: http://localhost:8000'
wait "$SERVER"
