# Laravel + Docker

## Требования

- Docker
- Docker Compose
- Make

## Команды

### Запуск проекта

```bash
make dev
```

Эквивалентно:

```bash
docker compose up -d --build
```

### Миграции и сиды

```bash
make migrate
```

Эквивалентно:

```bash
docker compose exec laravel php artisan migrate:fresh --seed
```

⚠️ Команда `migrate:fresh` удаляет все таблицы и данные.

## Контейнеры

- laravel — backend-приложение
- db — база данных

## Быстрый старт

```bash
make dev
make migrate
```
