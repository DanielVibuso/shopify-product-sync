# Run all targets via Docker (app container). No need to have PHP/Composer on the host.
# Usage: make <target>
# Ensure docker-compose is available and run from the project root.

COMPOSE = docker-compose
APP = $(COMPOSE) run --rm app

.PHONY: install migrate test sync setup key queue clear autoload

# Install PHP dependencies (run once after clone or when composer.json changes).
# Run inside container so autoload paths match the environment where test/sync run.
install:
	$(APP) composer install

# Regenerate autoload (run if you see "Target class [...] does not exist")
autoload:
	$(APP) composer dump-autoload

# Clear config/cache and bootstrap cache (run if you see BindingResolutionException)
clear:
	$(APP) php artisan config:clear
	$(APP) php artisan cache:clear
	$(APP) sh -c "rm -f bootstrap/cache/*.php"

# Generate application key (run once after clone)
key:
	$(APP) php artisan key:generate

# Run database migrations
migrate:
	$(APP) php artisan migrate

# Run all tests (Pest)
test:
	$(APP) php artisan test

# Dispatch Shopify sync jobs (one job per product). Process them with: make queue
sync:
	$(APP) php artisan products:sync

# Process one queue job and exit (run multiple times to process all)
queue:
	$(APP) php artisan queue:work redis --max-jobs=10 --stop-when-empty

# Run queue worker in foreground (see logs; Ctrl+C to stop). Use this or "make queue" repeatedly.
queue-worker:
	$(COMPOSE) run --rm app php artisan queue:work redis --sleep=3 --tries=3

# Full setup: install deps, generate key, migrate (after: cp .env.example .env && docker-compose up -d)
setup: install key migrate

# Fix  small issues caused by autoload cache. clear caches and reinstall in container
fix-resolve: clear autoload
