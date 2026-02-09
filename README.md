# mod.io REST API by Conor Wilson

A REST API server implementing the [mod.io challenge](docs/requirements.md) specification.

**Repository:** https://github.com/conor-wilson/modio-challenge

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

3. Get an OAuth2 access token:
```bash
# First, create a password grant client (if not already created)
docker-compose exec app php artisan passport:client --password

# Copy the Client ID (should be 2) and Client secret
# Then acquire a token:
make get-token CLIENT_SECRET="your_client_secret_here"

# Save the token for API requests
export TOKEN="your_access_token_here"
```

4. Test the API:
```bash
# Browse the games
make api-browse-games TOKEN="$TOKEN"
```

### API Documentation

Swagger documentation is available at `http://localhost:8000/api/documentation` when running the application.

A Postman collection is available in [docs/postman_collection.json](docs/postman_collection.json). Import it into Postman to test all API endpoints.

Additional documentation:
- [Challenge Requirements](docs/requirements.md)
- [Development Plan](docs/plan-of-attack.md)
- [Pull Request Template](docs/pull_request_template.md)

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

# Get an OAuth2 token (in another terminal)
make get-token CLIENT_SECRET="your_client_secret_here"

# Browse the games with your token
make api-browse-games TOKEN="$TOKEN"
```

**NOTE:** This method requires PHP 8.5 and a locally configured MySQL database. You may need to adjust the `.env` file accordingly.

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

#### Authentication Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make get-token CLIENT_SECRET="xxx"` | Acquire OAuth2 access token for test user |

**Note:** All API commands require a valid OAuth2 token passed via the `TOKEN` parameter.

#### API Commands

| Command                     | Description                                     |
|-----------------------------|-------------------------------------------------|
| `make api-browse-games TOKEN="$TOKEN"`     | Browse the existing games                       |
| `make api-create-game TOKEN="$TOKEN"`      | Create a new game                               |
| `make api-read-game ID=1 TOKEN="$TOKEN"`   | Get an existing game by ID                      |
| `make api-update-game ID=1 TOKEN="$TOKEN"` | Update an existing game (if authorized) |
| `make api-delete-game ID=1 TOKEN="$TOKEN"` | Delete an existing game (if authorized) |
| `make api-browse-mods GAME_ID=1 TOKEN="$TOKEN"`     | Browse the existing mods of a game             |
| `make api-create-mod GAME_ID=1 TOKEN="$TOKEN"`      | Create a new mod for a game                    |
| `make api-read-mod GAME_ID=1 ID=1 TOKEN="$TOKEN"`   | Get an existing mod for a game by ID           |
| `make api-update-mod GAME_ID=1 ID=1 TOKEN="$TOKEN"` | Update an existing mod (if authorized) |
| `make api-delete-mod GAME_ID=1 ID=1 TOKEN="$TOKEN"` | Delete an existing mod (if authorized) |

#### Testing Commands

| Command | Description |
|---------|-------------|
| `make test-all` | Run the repo's full test suite |
| `make test-games` | Run the repo's game feature tests |
| `make test-mods` | Run the repo's mod feature tests |

## Development Process

The project was developed using a structured, sprint-based approach with each feature implemented in its own branch and merged via pull request, all viewable on the project's github repo:

**Sprint 0 - Repo Setup:** Initial configuration, documentation setup, and ensuring the base API could run successfully.

**Sprint 1 - Authentication:** Implemented API key authentication with database storage. Designed with extensibility in mind for future OAuth2 implementation.

**Sprint 2 - Games CRUD:** Built complete CRUD endpoints for the games resource, including service/repository layers, policies for authorization, and comprehensive feature tests.

**Sprint 3 - Mods CRUD:** Implemented nested CRUD endpoints for mods under games, maintaining the same architectural patterns established in Sprint 2.

**Sprint 4 - Bonus Material:** Added Docker deployment setup for consistent cross-platform execution. Implemented input validation on create/update endpoints. Applied authorization checks across all endpoints to make policies the source of truth. Migrated tests to SQLite to remove external dependencies. Added Postman collection for API testing.

**Sprint 5 - OAuth2 Migration:** Migrated from API key authentication to OAuth2 using Laravel Passport. Updated Makefile commands with token acquisition and Bearer token authentication for all API endpoints.

## Design Decisions

**Laravel Standard Approach:** Follows Laravel conventions with service/repository layers for separation of concerns, policy-based authorization for resource ownership, and standard naming conventions (pluralized table names for `games` and `mods`).

**OAuth2 Authentication:** Implemented using Laravel Passport, providing industry-standard token-based authentication with password grant flow. Tokens are required for all API endpoints and are associated with authenticated users.

**In-Memory SQLite for Tests:** Tests run against an isolated in-memory database, ensuring fast execution without external dependencies.

**Docker-First Approach:** Provides consistent development environment and simplifies setup across different machines.

## What I Would Do Differently

**Caching Layer:** No caching implemented due to time constraints. Would add Redis for frequently accessed resources like game listings.

**Additional OAuth2 Flows:** Currently implements password grant flow. Production use would benefit from authorization code flow for third-party applications and client credentials for service-to-service communication.

**Email Verification:** Authentication infrastructure hints at email verification, but it's not implemented. Would add this for production use.

**General Improvements:**

- Rate limiting for API endpoints
- More comprehensive logging beyond Laravel's defaults
- Expanded test coverage for edge cases
- API versioning strategy (I believe this is typical)

---

**Developer:** Conor Wilson  
**Repository:** [conor-wilson/modio-challenge](https://github.com/conor-wilson/modio-challenge)
