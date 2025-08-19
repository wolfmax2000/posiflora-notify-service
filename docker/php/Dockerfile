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

RUN useradd -G www-data,root -d /home/user user
RUN mkdir -p /home/user && chown -R user:user /home/user
USER user