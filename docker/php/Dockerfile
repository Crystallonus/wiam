FROM php:8.2-fpm

# Установка системных зависимостей
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libssl-dev \
    libzip-dev \
    libpq-dev \
    unzip \
    git \
    ffmpeg \
    wget \
    && rm -rf /var/lib/apt/lists/*

# Настройка и установка PHP расширений
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        gd \
        pdo \
        pdo_pgsql \
        pgsql \
        sockets \
        zip \
        opcache

# Установка Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && chmod +x /usr/local/bin/composer

# Настройка прав для PHP-FPM
RUN chown -R www-data:www-data /var/www/html

# Рабочая директория
WORKDIR /var/www

# Копирование вашего приложения (делается в последнюю очередь для кеширования)
COPY . /var/www

# Установка зависимостей Composer (если нужно)
# RUN composer install --no-dev --optimize-autoloader