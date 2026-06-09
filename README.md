# School Management System (Laravel)

A full CRUD-based School Management System built with Laravel + MySQL using MVC architecture and RESTful routing.

## What Is Implemented

- Student management module with full CRUD flow (web + API)
- Mobile-responsive UI built with Blade + Bootstrap
- Role-based authorization (`admin` and `staff`)
- Form request validation for secure data input
- Token-based API authentication for Postman/API clients
- Dockerized deployment (Laravel app + MySQL)
- API documentation and ready Postman collection

## Tech Stack

- Laravel 13 (PHP 8.3)
- MySQL 8.4
- Blade Templates + Bootstrap 5
- Docker + Docker Compose

## Project Structure

- `app/Http/Controllers` - Web and API controllers
- `app/Http/Middleware` - Role and API token middleware
- `app/Http/Requests` - Form validation rules
- `app/Models` - Eloquent models (`User`, `Student`)
- `database/migrations` - Schema and auth-related columns
- `resources/views` - Blade UI screens
- `docs/API.md` - API endpoint reference
- `postman/SchoolManagementSystem.postman_collection.json` - Postman collection

## Quick Start (Local)

1. Install dependencies:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

2. Prepare database (MySQL):

- Create a database named `school_management`
- In `.env`, set `DB_HOST=127.0.0.1` and `DB_PORT=3306` (the default `DB_HOST=mysql`
  is for Docker). Alternatively, set `DB_CONNECTION=sqlite` for a zero-config local run.

3. Run migrations and seed:

```bash
php artisan migrate --seed
```

4. Serve app:

```bash
php artisan serve
```

App URL: `http://localhost:8000`

## Quick Start (Docker)

This is the recommended way to run the app. The app container automatically
generates the application key, waits for MySQL, and runs migrations + seeders on
startup, so a single command brings the whole stack up:

```bash
docker compose up --build
```

Open the app and sign in with one of the seeded accounts listed below:

- Web: `http://localhost:8000`
- MySQL host from your machine: `127.0.0.1:3307`

There is no front-end build step (the UI uses Bootstrap via CDN), so Node/npm is
not required.

## Default Seeded Accounts

- Admin
	- Email: `admin@atlasacademy.local`
	- Password: `Admin123!`

- Staff
	- Email: `staff@atlasacademy.local`
	- Password: `Staff123!`

## API Testing

- Base URL: `http://localhost:8000/api/v1`
- API docs: `docs/API.md`
- Import collection: `postman/SchoolManagementSystem.postman_collection.json`

## Authorization Rules

- `staff`
	- Can login, view dashboard, view student list/detail
	- Can call read-only student API endpoints

- `admin`
	- Full web CRUD access
	- Full API CRUD access

## Validation and Security

- Form requests enforce strict schema checks for all create/update operations
- Passwords are hashed using Laravel defaults
- API tokens are stored hashed (SHA-256)
- Sensitive token and password fields are hidden on model serialization
