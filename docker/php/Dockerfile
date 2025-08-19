FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    librabbitmq-dev \
    pkg-config \
    libssl-dev

RUN docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath zip

RUN pecl install amqp && docker-php-ext-enable amqp

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Создаем пользователя и группу
RUN groupadd -g 1000 www
RUN useradd -u 1000 -ms /bin/bash -g www www

# Создаем папки и настраиваем права заранее
RUN mkdir -p var/cache var/log && \
    chown -R www:www /var/www/html && \
    chmod -R 755 var/

# Копируем файлы
COPY --chown=www:www . .

# Меняем пользователя
USER www

# Устанавливаем зависимости
RUN composer install --no-dev --no-scripts --no-progress