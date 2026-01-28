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

# Curl the List Games endpoint of the REST application
list-games:
	curl http://localhost:8000/api/games -H "x-api-key: test-api-key-value"
