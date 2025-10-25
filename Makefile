.PHONY: help install dev test lint fix clean migrate seed fresh docker-up docker-down docker-logs

help: ## Mostrar esta ayuda
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

install: ## Instalar dependencias
	composer install
	cp -n .env.example .env || true
	php artisan key:generate
	touch database/database.sqlite
	php artisan migrate --seed

dev: ## Iniciar servidor de desarrollo
	php artisan serve

test: ## Ejecutar tests
	php artisan test

test-coverage: ## Ejecutar tests con coverage
	php artisan test --coverage --min=80

lint: ## Verificar estilo de código
	./vendor/bin/pint --test

fix: ## Corregir estilo de código automáticamente
	./vendor/bin/pint

clean: ## Limpiar cache
	php artisan config:clear
	php artisan cache:clear
	php artisan route:clear
	php artisan view:clear

migrate: ## Ejecutar migraciones
	php artisan migrate

seed: ## Ejecutar seeders
	php artisan db:seed

fresh: ## Reset DB y seeders
	php artisan migrate:fresh --seed

docker-up: ## Iniciar contenedores Docker
	docker-compose up -d

docker-down: ## Detener contenedores Docker
	docker-compose down

docker-logs: ## Ver logs de Docker
	docker-compose logs -f

docker-test: ## Ejecutar tests en Docker
	docker-compose exec app php artisan test

docker-lint: ## Ejecutar lint en Docker
	docker-compose exec app ./vendor/bin/pint --test

docker-shell: ## Abrir shell en contenedor
	docker-compose exec app sh

health: ## Verificar health check
	@curl -s http://localhost:8000/api/health | jq .

optimize: ## Optimizar para producción
	composer install --optimize-autoloader --no-dev
	php artisan config:cache
	php artisan route:cache
	php artisan view:cache
