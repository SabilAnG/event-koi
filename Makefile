SHELL := /bin/bash

.PHONY: up down build sh logs install migrate fresh seed test tinker key permission queue cache-clear

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build --no-cache

sh:
	docker compose exec app sh

logs:
	docker compose logs -f app

install:
	docker compose exec app composer install
	docker compose exec app npm install
	docker compose exec app npm run build

key:
	docker compose exec app php artisan key:generate

migrate:
	docker compose exec app php artisan migrate

fresh:
	docker compose exec app php artisan migrate:fresh --seed

seed:
	docker compose exec app php artisan db:seed

test:
	docker compose exec app php artisan test

tinker:
	docker compose exec app php artisan tinker

permission:
	docker compose exec app chmod -R 775 storage bootstrap/cache

queue:
	docker compose exec app php artisan queue:work

cache-clear:
	docker compose exec app php artisan optimize:clear
