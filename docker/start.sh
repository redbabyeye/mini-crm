#!/bin/sh
set -eu
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY=$(php -r 'echo "base64:".base64_encode(random_bytes(32));')
fi
php artisan migrate --force
exec php -S 0.0.0.0:8000 -t public public/index.php
