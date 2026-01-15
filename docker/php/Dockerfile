FROM php:8.2

# Установка системных пакетов и PHP расширений
RUN apt-get update && apt-get install -y \
    mariadb-client \
    zip unzip git curl libpq-dev libonig-dev libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip mbstring bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Установка Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Создаем пользователя с UID 1000 (чтобы совпадал с локальным)
RUN useradd -u 1000 -m -s /bin/bash laraveluser

# Рабочая директория проекта
WORKDIR /var/www

# Создаем необходимые папки с правами для нового пользователя
RUN mkdir -p storage bootstrap/cache vendor \
    && chown -R laraveluser:laraveluser storage bootstrap/cache vendor

# Переключаемся на пользователя с UID 1000
USER laraveluser

CMD sh -c "composer install && php artisan serve --host=0.0.0.0 --port=8000"