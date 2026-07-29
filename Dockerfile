FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    git unzip libpng-dev libjpeg-dev libfreetype6-dev \
    libonig-dev libxml2-dev libzip-dev libpq-dev curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql pgsql mbstring xml gd zip bcmath fileinfo \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && echo '<Directory /var/www/html/public>\n    AllowOverride All\n</Directory>' > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts

COPY package.json package-lock.json ./
RUN npm ci

COPY . .

RUN mkdir -p storage/logs storage/framework/sessions storage/framework/views storage/framework/cache/data bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Temporary .env so artisan/vite don't crash during build
RUN echo "APP_NAME=ImmoClair\nAPP_ENV=production\nAPP_KEY=base64:placeholder000000000000000000000000000=\nAPP_DEBUG=false\nAPP_URL=https://immoclair.onrender.com\nDB_CONNECTION=sqlite" > .env

RUN composer dump-autoload --optimize
RUN npm run build
RUN php artisan view:cache

# Remove build-time .env (runtime env vars come from Render)
RUN rm -f .env

RUN sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i 's/:80/:8080/' /etc/apache2/sites-available/*.conf

EXPOSE 8080
CMD echo "APP_NAME=ImmoClair" > .env && \
    echo "APP_ENV=production" >> .env && \
    echo "APP_KEY=${APP_KEY}" >> .env && \
    echo "APP_DEBUG=false" >> .env && \
    echo "APP_URL=${APP_URL:-https://immoclair.onrender.com}" >> .env && \
    echo "DB_CONNECTION=pgsql" >> .env && \
    echo "DATABASE_URL=${DATABASE_URL}" >> .env && \
    echo "SESSION_DRIVER=database" >> .env && \
    echo "CACHE_STORE=database" >> .env && \
    echo "LOG_CHANNEL=stderr" >> .env && \
    echo "MAIL_MAILER=${MAIL_MAILER:-resend}" >> .env && \
    echo "RESEND_API_KEY=${RESEND_API_KEY}" >> .env && \
    echo "MAIL_FROM_ADDRESS=${MAIL_FROM_ADDRESS:-noreply@immoclair.onrender.com}" >> .env && \
    echo "MAIL_FROM_NAME=${MAIL_FROM_NAME:-ImmoClair}" >> .env && \
    php artisan config:cache && \
    php artisan migrate --force && \
    php artisan storage:link && \
    apache2-foreground
