# mod.io REST API by Conor Wilson

A REST API server implementing the mod.io challenge specification.

---

## Usage

### Quick Start with Docker (Recommended)

1. Clone the repo:
```bash
git clone https://github.com/conor-wilson/modio-challenge
cd modio-challenge
```

2. Start the application with Docker:
```bash
# Build and start all containers
make dc-up

# The app will be available at http://localhost:8000
```

The Docker setup automatically:
- Sets up a MySQL database
- Runs migrations and seeds test data
- Starts the Laravel application

3. Test the API:
```bash
# Browse the games
make api-browse-games
```

### API Documentation

A Postman collection is available in [`docs/postman-collection.json`](docs/postman-collection.json). Import it into Postman to test all API endpoints.

### Alternative: Local Setup

If you prefer to run without Docker:

```bash
# Install dependencies
make install-deps

# Setup environment
make setup-env

# Setup database
make setup-db

# Run the server
make run-server

# Browse the games
make api-browse-games
```

**NOTE:** If you use this method, you will need to setup and configure your own MySQL database locally, and as such you may need to configure the `.env` file. **You will also need to make sure you are using PHPv8.5!**

### Makefile Commands

#### Docker Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make dc-up`                | Build and start Docker containers               |
| `make dc-down`              | Stop and remove Docker containers               |

#### Local Development Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make install-deps`         | Install project dependancies                    |
| `make run-server`           | Start the server at port 8000                   |
| `make setup-env`            | Setup the environment variables                 |
| `make setup-db`             | Migrate and seed the database                   |

#### API Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make api-browse-games`     | Browse the existing games                       |
| `make api-create-game`      | Create a new game                               |
| `make api-read-game ID=1`   | Get an existing game by ID                      |
| `make api-update-game ID=1` | Update an existing game (if you are authorized) |
| `make api-delete-game ID=1` | Delete an existing game (if you are authorized) |
| `make api-browse-mods GAME_ID=1`     | Browse the existing mods of a game             |
| `make api-create-mod GAME_ID=1`      | Create a new mod for a game                    |
| `make api-read-mod GAME_ID=1 ID=1`   | Get an existing mod for a game by ID           |
| `make api-update-mod GAME_ID=1 ID=1` | Update an existing mod (if you are authorized) |
| `make api-delete-mod GAME_ID=1 ID=1` | Delete an existing mod (if you are authorized) |

#### Testing Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make test-all`             | Run the repo's full test suite                  |
| `make test-games`           | Run the repo's game feature tests               |
| `make test-mods`            | Run the repo's mod feature tests                |
