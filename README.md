# mod.io REST API by Conor Wilson

A REST API server implementing the mod.io challenge specification.

---

## Usage

### Quick Start

1. Clone the repo:
```bash
git clone https://github.com/conor-wilson/modio-challenge
```

2. Use the terminal to operate the app: 

```bash
# Install dependencies
composer install

# Setup environment
make setup-env

# Setup database
make setup-db

# Run the server
make run-server

# Browse the games
make api-browse-games
```

### Makefile Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make run-server`           | Start the server at port 8000                   |
| `make setup-env`            | Setup the environment variables                 |
| `make setup-db`             | Migrate and seed the database                   |
| `make api-browse-games`     | Browse the existing games                       |
| `make api-create-game`      | Create a new game                               |
| `make api-read-game ID=1`   | Get an existing game by ID                      |
| `make api-update-game ID=1` | Update an existing game (if you are authorized) |
| `make api-delete-game ID=1` | Delete an existing game (if you are authorized) |
| `make api-browse-mods GAME_ID=1`      | Browse the existing mods of a game             |
| `make api-create-mod GAME_ID=1`       | Create a new mod for a game                    |
| `make api-read-mod GAME_ID=1 ID=1`    | Get an existing mod for a game by ID           |
| `make api-update-mod GAME_ID=1 ID=1`  | Update an existing mod (if you are authorized) |
| `make api-delete-mod GAME_ID=1 ID=1`  | Delete an existing mod (if you are authorized) |
| `make test-all`             | Run the repo's full test suite                  |
| `make test-games`           | Run the repo's game feature tests               |
| `make test-mods`            | Run the repo's game feature tests               |
