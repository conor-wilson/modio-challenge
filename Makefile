# Makefile for running mod.io Challenge by Conor Wilson

# Run the REST application
run-server:
	php artisan serve

# Setup the environment 
# TODO: Change this to setup database in a container
setup-env:
	cp .env.example .env
	php artisan key:generate

# Setup the database
setup-db:
	php artisan migrate:reset
	php artisan migrate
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

# Run the test suite
test-all:
	php artisan test

# Run the game feature tests
test-games:
	php artisan test --filter GameTest
