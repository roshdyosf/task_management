# Task Management

## Docker setup

Requirements: Docker Desktop with Docker Compose.

1. Clone the project:

   ```bash
   git clone https://github.com/roshdyosf/task_management.git
   cd task_management
   ```

2. Create the Laravel environment file:

   ```bash
   docker compose run --rm app sh -c "cp .env.example .env"
   ```

3. Edit `.env` and configure Docker MySQL:

   ```dotenv
   APP_NAME="Task Management"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel_task
   DB_USERNAME=laravel
   DB_PASSWORD=secret
   ```

4. Build the frontend assets using a temporary Node container:

   ```bash
   docker run --rm -v "${PWD}:/app" -w /app node:24-alpine sh -c "npm ci && npm run build"
   ```

5. Start the containers:

   ```bash
   docker compose up --build -d
   ```

6. Generate the application key and run migrations:

   ```bash
   docker compose exec app php artisan key:generate --force
   docker compose exec app php artisan migrate --force
   ```

Open <http://localhost:8000>.

## Docker commands

Stop the containers:

```bash
docker compose down
```

View logs:

```bash
docker compose logs -f app
```

Start again with existing data:

```bash
docker compose up --build -d
```

Reset the database:

```bash
docker compose down -v
docker compose up --build -d
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan migrate --force
```

Run an Artisan command:

```bash
docker compose exec app php artisan <command>
```

## Production deployment

1. Provision a server with Docker and Docker Compose.
2. Clone the repository and enter the project directory.
3. Create `.env` and set production values:

   ```dotenv
   APP_NAME="Task Management"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://tasks.example.com

   DB_CONNECTION=mysql
   DB_HOST=<database-host>
   DB_PORT=3306
   DB_DATABASE=<database-name>
   DB_USERNAME=<database-user>
   DB_PASSWORD=<database-password>
   ```

4. Build frontend assets with a Node container:

   ```bash
   docker run --rm -v "${PWD}:/app" -w /app node:24-alpine sh -c "npm ci && npm run build"
   ```

5. Build and start the containers:

   ```bash
   docker compose up --build -d
   ```

6. Initialize Laravel and the database:

   ```bash
   docker compose exec app php artisan key:generate --force
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan config:cache
   docker compose exec app php artisan route:cache
   docker compose exec app php artisan view:cache
   ```

7. Put HTTPS and a reverse proxy in front of `http://localhost:8000`, and update `APP_URL` to the public HTTPS domain.
