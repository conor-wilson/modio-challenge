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

# Acquire OAuth2 access token (uses test@example.com / password123)
get-token:
	curl -s -X POST http://localhost:8000/oauth/token \
	-H "Content-Type: application/json" \
	-d '{"grant_type": "password", "client_id": 2, "client_secret": "$(CLIENT_SECRET)", "username": "test@example.com", "password": "password123", "scope": ""}'

# Curl the Browse Games endpoint of the REST application
api-browse-games:
	curl http://localhost:8000/api/games -H "Authorization: Bearer $(TOKEN)"

# Curl the Create Game endpoint of the REST application
api-create-game:
	curl -X POST http://localhost:8000/api/games \
	-H "Authorization: Bearer $(TOKEN)" \
	-H "Content-Type: application/json" \
	-d '{"name": "The Search for the Secret Sapphire"}'

# Curl the Read Game endpoint of the REST application
api-read-game:
	curl http://localhost:8000/api/games/$(ID) -H "Authorization: Bearer $(TOKEN)"

# Curl the Update Game endpoint of the REST application
# Usage: make api-update-game ID=1 TOKEN="your_token"
api-update-game:
	curl -X PUT http://localhost:8000/api/games/$(ID) \
	-H "Authorization: Bearer $(TOKEN)" \
	-H "Content-Type: application/json" \
	-d '{"name": "Mapmancer"}'

# Curl the Delete Game endpoint of the REST application
api-delete-game:
	curl -X DELETE http://localhost:8000/api/games/$(ID) -H "Authorization: Bearer $(TOKEN)"

# Curl the Browse Mods endpoint of the REST application
api-browse-mods:
	curl http://localhost:8000/api/games/$(GAME_ID)/mods -H "Authorization: Bearer $(TOKEN)"

# Curl the Create Mod endpoint of the REST application
api-create-mod:
	curl -X POST http://localhost:8000/api/games/$(GAME_ID)/mods \
	-H "Authorization: Bearer $(TOKEN)" \
	-H "Content-Type: application/json" \
	-d '{"name": "Ultimate Mod"}'

# Curl the Read Mod endpoint of the REST application
api-read-mod:
	curl http://localhost:8000/api/games/$(GAME_ID)/mods/$(ID) -H "Authorization: Bearer $(TOKEN)"

# Curl the Update Mod endpoint of the REST application
api-update-mod:
	curl -X PUT http://localhost:8000/api/games/$(GAME_ID)/mods/$(ID) \
	-H "Authorization: Bearer $(TOKEN)" \
	-H "Content-Type: application/json" \
	-d '{"name": "Super Ultimate Mod"}'

# Curl the Delete Mod endpoint of the REST application
api-delete-mod:
	curl -X DELETE http://localhost:8000/api/games/$(GAME_ID)/mods/$(ID) -H "Authorization: Bearer $(TOKEN)"

# Run the test suite
test-all:
	php artisan test

# Run the game feature tests
test-games:
	php artisan test --filter GameTest

# Run the mod feature tests
test-mods:
	php artisan test --filter ModTest