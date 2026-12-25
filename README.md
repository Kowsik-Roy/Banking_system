# Banking System

A Laravel 12 banking application for demonstrating authentication, transfers, transaction history, administration, and transaction security concepts.

## Features

- User registration, login, email verification, profiles, and PIN management
- Peer-to-peer transfers and transaction history
- Ledger entries and encrypted transaction payloads
- HMAC verification and Diffie-Hellman key exchange demonstrations
- Admin dashboard, user management, deposits, withdrawals, and support chat
- Responsive Blade and Tailwind CSS interface
- Docker deployment with Apache and PHP 8.3
- PostgreSQL and SQLite support

## Requirements

For local development without Docker:

- PHP 8.2 or newer
- Composer 2
- Node.js 16 or newer
- PostgreSQL, MySQL, or SQLite

For Docker development:

- Docker
- Docker Compose

## Run with Docker

From the project directory:

```bash
docker compose up --build
```

Open http://localhost:8000.

The container uses Apache with PHP 8.3 and serves the application on port 10000 internally. Docker Compose maps it to port 8000. SQLite data and Laravel storage use Docker volumes.

Stop the application with:

```bash
docker compose down
```

## Run without Docker

Install the PHP dependencies:

```bash
composer install
npm install
```

Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

Set the database values in `.env`, then run:

```bash
php artisan migrate
npm run build
php artisan serve
```

For development with Vite:

```bash
npm run dev
```

## PostgreSQL configuration

Use these variables for PostgreSQL:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example

DB_CONNECTION=pgsql
DB_HOST=your-postgres-host
DB_PORT=5432
DB_DATABASE=your-database
DB_USERNAME=your-username
DB_PASSWORD=your-password
DB_URL=postgresql://your-username:your-password@your-postgres-host:5432/your-database?sslmode=require
```

The Docker image includes both `pdo_pgsql` and `pdo_sqlite`.

## Deploy on Render

1. Push the repository to GitHub.
2. Create a Render Web Service from the repository.
3. Select Docker as the runtime.
4. Leave the Dockerfile path as `Dockerfile`.
5. Set the service environment variables, including `APP_KEY`, `APP_URL`, and the PostgreSQL variables above.
6. Set `PORT=10000` if Render does not provide it automatically.
7. Deploy the latest commit.

The container runs migrations, caches the Laravel configuration, routes, and views, then starts Apache.

Free hosting is suitable for a project showcase. A free instance may sleep when idle, and local files may not persist between deployments. Use a persistent database for demo data that must survive restarts.

## Testing

Run the Laravel test suite with:

```bash
php artisan test
```

Build the frontend with:

```bash
npm run build
```

## Demo admin account

The container seeds an administrator account on startup. Use the normal `/login` page; administrators are redirected to `/admin/dashboard` after login.

Default local credentials:

```text
Email: admin@example.com
Password: Admin1234!
PIN: 1234
```

Set `ADMIN_EMAIL`, `ADMIN_PASSWORD`, and `ADMIN_PIN` in the deployment environment to use different credentials. The admin account is created by `php artisan db:seed` during container startup.

## Project structure

```text
app/             Application code, models, controllers, and services
database/        Migrations, factories, and seeders
docker/          Apache configuration and container entrypoint
resources/       Blade views, JavaScript, and CSS
routes/          Web and authentication routes
tests/           Feature and unit tests
Dockerfile       Production image definition
docker-compose.yml  Local Docker setup
```

## Scope

This project is an educational and portfolio showcase. It is not intended for real financial transactions or production banking use.
