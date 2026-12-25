# Banking System

A Laravel application that demonstrates user accounts, money transfers, transaction records, ledger entries, and role-based administration.

Live demo: https://banking-system-6px3.onrender.com

## Features

- User registration and login
- Email verification and PIN management
- Account balances and peer-to-peer transfers
- Transaction history and downloadable records
- Ledger entries with encrypted transaction payloads and HMAC verification
- Admin dashboard and user management
- Deposits, withdrawals, and support conversations
- Responsive Blade and Tailwind CSS interface

## Stack

- Laravel 12
- PHP 8.3
- PostgreSQL or SQLite
- Blade and Tailwind CSS
- Vite
- Docker and Apache

## Local setup with Docker

Requirements: Docker and Docker Compose.

Start the application:

```bash
docker compose up --build
```

Open http://localhost:8000 for the local instance.

Stop the application:

```bash
docker compose down
```

The local Docker setup uses SQLite and stores application data in a Docker volume.

## Local setup without Docker

Requirements: PHP 8.2+, Composer, Node.js, and a supported database.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Run Vite in development mode with:

```bash
npm run dev
```

## Demo administrator

The Docker startup process creates the administrator account defined by the `ADMIN_*` environment variables. The normal login page is used for both regular users and administrators.

The verification page accepts `99999` as a showcase code so the demo does not depend on email delivery.

## Tests

```bash
php artisan test
```

## Scope

This is an educational and portfolio project. It is intended for demonstration and testing, not real financial transactions.
