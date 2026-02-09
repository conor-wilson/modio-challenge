# Makefile for running mod.io Challenge by Conor Wilson

# Install project dependencies
install-deps:
	composer install

# Run the REST application
run-server: install-deps
	php artisan serve

# Setup the environment 
setup-env:
	cp .env.example .env
	php artisan key:generate

# Docker commands
dc-up:
	docker-compose up --build -d

dc-down:
	docker-compose down

# Setup the database
setup-db:
	php artisan migrate:reset
	php artisan migrate
	php artisan passport:install
	php artisan db:seed

# Curl the Browse Games endpoint of the REST application
api-browse-games:
	curl http://localhost:8000/api/games -H "x-api-key: test-api-key-1"

# Curl the Create Game endpoint of the REST application
api-create-game:
	curl -X POST http://localhost:8000/api/games \
	-H "x-api-key: test-api-key-1" \
	-H "Content-Type: application/json" \
	-d '{"name": "The Search for the Secret Sapphire"}'

# Curl the Read Game endpoint of the REST application
api-read-game:
	curl http://localhost:8000/api/games/$(ID) -H "x-api-key: test-api-key-1"

# Curl the Update Game endpoint of the REST application
api-update-game:
	curl -X PUT http://localhost:8000/api/games/$(ID) \
	-H "x-api-key: test-api-key-1" \
	-H "Content-Type: application/json" \
	-d '{"name": "Mapmancer"}'

# Curl the Delete Game endpoint of the REST application
api-delete-game:
	curl -X DELETE http://localhost:8000/api/games/$(ID) -H "x-api-key: test-api-key-1"

# Curl the Browse Mods endpoint of the REST application
api-browse-mods:
	curl http://localhost:8000/api/games/$(GAME_ID)/mods -H "x-api-key: test-api-key-1"

# Curl the Create Mod endpoint of the REST application
api-create-mod:
	curl -X POST http://localhost:8000/api/games/$(GAME_ID)/mods \
	-H "x-api-key: test-api-key-1" \
	-H "Content-Type: application/json" \
	-d '{"name": "Ultimate Mod"}'

# Curl the Read Mod endpoint of the REST application
api-read-mod:
	curl http://localhost:8000/api/games/$(GAME_ID)/mods/$(ID) -H "x-api-key: test-api-key-1"

# Curl the Update Mod endpoint of the REST application
api-update-mod:
	curl -X PUT http://localhost:8000/api/games/$(GAME_ID)/mods/$(ID) \
	-H "x-api-key: test-api-key-1" \
	-H "Content-Type: application/json" \
	-d '{"name": "Super Ultimate Mod"}'

# Curl the Delete Mod endpoint of the REST application
api-delete-mod:
	curl -X DELETE http://localhost:8000/api/games/$(GAME_ID)/mods/$(ID) -H "x-api-key: test-api-key-1"

# Run the test suite
test-all:
	php artisan test

# Run the game feature tests
test-games:
	php artisan test --filter GameTest

# Run the mod feature tests
test-mods:
	php artisan test --filter ModTest