FROM php:8.2-cli-alpine

RUN apk add --no-cache \
    postgresql-dev libpng-dev libzip-dev \
    unzip git nodejs npm oniguruma-dev icu-dev curl

RUN docker-php-ext-install pdo pdo_pgsql zip gd bcmath mbstring intl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Scaffold fresh Laravel 11
RUN composer create-project laravel/laravel . --prefer-dist --no-interaction

# Install Filament v3
RUN composer require filament/filament:"^3.2" --no-interaction

# Install Filament panels (creates AdminPanelProvider)
RUN php artisan filament:install --panels --no-interaction || true

# Copy our custom files on top
COPY app/Models/Product.php                     app/Models/Product.php
COPY app/Models/User.php                        app/Models/User.php
COPY app/Filament/Resources/                    app/Filament/Resources/
COPY app/Console/Commands/CreateAdminUser.php   app/Console/Commands/CreateAdminUser.php
COPY database/migrations/2024_01_01_000000_create_products_table.php \
     database/migrations/2024_01_01_000000_create_products_table.php
COPY database/factories/ProductFactory.php      database/factories/ProductFactory.php
COPY database/seeders/DatabaseSeeder.php        database/seeders/DatabaseSeeder.php
COPY routes/web.php                             routes/web.php
COPY config/database.php                        config/database.php
COPY config/app.php                             config/app.php
COPY .env.production                            .env

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8000

CMD ["sh", "-c", "\
  php artisan key:generate --force && \
  php artisan migrate --force && \
  php artisan admin:create \
    --name=\"${ADMIN_NAME:-Admin}\" \
    --email=\"${ADMIN_EMAIL:-admin@admin.com}\" \
    --password=\"${ADMIN_PASSWORD:-password}\" && \
  php artisan optimize:clear && \
  php artisan serve --host=0.0.0.0 --port=8000"]
