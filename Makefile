dev:
	docker compose up -d --build

migrate:
	docker compose exec laravel php artisan migrate:fresh --seed
