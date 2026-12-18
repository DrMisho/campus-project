#!/usr/bin/env bash
set -euo pipefail

export PATH="$HOME/.config/herd-lite/bin:/usr/local/bin:$PATH"

if ! command -v php >/dev/null 2>&1; then
    curl -fsSL https://php.new/install/linux/8.5 -o /tmp/install-php.sh
    TERM=xterm bash /tmp/install-php.sh || true
    rm -f /tmp/install-php.sh
    if [ -w /usr/local/bin ] && [ -x "$HOME/.config/herd-lite/bin/php" ]; then
        ln -sf "$HOME/.config/herd-lite/bin/php" /usr/local/bin/php
        ln -sf "$HOME/.config/herd-lite/bin/composer" /usr/local/bin/composer
    fi
fi

if [ ! -f vendor/autoload.php ]; then
    COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --prefer-dist --no-progress
fi

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
    php artisan key:generate --force
fi

if [ ! -f database/database.sqlite ]; then
    mkdir -p database
    touch database/database.sqlite
    php artisan migrate --seed --force
fi

if [ ! -f public/build/manifest.json ]; then
    npm run build
fi

if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

rm -f public/hot

exec php artisan serve --host=0.0.0.0 --port=3000
