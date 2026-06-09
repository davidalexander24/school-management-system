<h1 align="center">🎓 School Management System</h1>

<p align="center">
  A full-stack student records platform built with <b>Laravel 13</b>: role-based access,
  a clean Bootstrap UI, a token-secured REST API, and a one-command Docker setup.
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white">
  <img alt="Bootstrap" src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white">
  <img alt="Docker" src="https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green">
</p>

<p align="center">
  <img src="docs/screenshots/02-dashboard.png" alt="Admin dashboard" width="850">
</p>

---

## ✨ Overview

A production-style CRUD application for managing student enrollment records. It demonstrates a
clean **MVC + RESTful** architecture, **role-based authorization**, secure **form-request
validation**, and a **token-authenticated API** ready for Postman or any client. The whole
stack (Laravel app + MySQL) runs with a single `docker compose up`.

## 🧩 Features

- **Student management** with full CRUD on both the web app and the REST API
- **Role-based authorization** (`admin` full access, `staff` read-only)
- **Form-request validation** enforcing a strict schema on every write
- **Token-based API auth** with SHA-256 hashed tokens (never stored in plaintext)
- **Search, sorting, and pagination** on the student registry
- **Responsive UI** built with Blade + Bootstrap 5
- **Dockerized** Laravel + MySQL with automatic key generation, migrations, and seeding on boot
- **API docs + Postman collection** included

## 🛠 Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 13, PHP 8.3 |
| Database | MySQL 8.4 |
| Frontend | Blade templates, Bootstrap 5 |
| Auth | Session (web) + hashed bearer tokens (API) |
| Infra | Docker, Docker Compose, Apache |

## 📸 Screenshots

<table>
  <tr>
    <td width="50%" align="center">
      <img src="docs/screenshots/03-students.png" alt="Student registry"><br>
      <sub><b>Student registry</b> — search, pagination, and role-gated actions</sub>
    </td>
    <td width="50%" align="center">
      <img src="docs/screenshots/04-student-detail.png" alt="Student detail"><br>
      <sub><b>Student profile</b> — full record detail</sub>
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <img src="docs/screenshots/01-login.png" alt="Login"><br>
      <sub><b>Sign in</b> — role-based authentication</sub>
    </td>
    <td width="50%" align="center">
      <img src="docs/screenshots/02-dashboard.png" alt="Dashboard"><br>
      <sub><b>Dashboard</b> — live enrollment metrics</sub>
    </td>
  </tr>
</table>

## 🚀 Quick Start (Docker)

The recommended way to run the app. The container automatically generates the application key,
waits for MySQL, and runs migrations + seeders on startup, so a single command brings the whole
stack up:

```bash
docker compose up --build
```

Then open **http://localhost:8000** and sign in with a seeded account below.

> No Node/npm or front-end build step is required (the UI uses Bootstrap via CDN).
> Port already in use? Run `APP_PORT=8080 docker compose up --build` and open `:8080`.

### 🔑 Seeded accounts

| Role | Email | Password | Capabilities |
|------|-------|----------|--------------|
| Admin | `admin@atlasacademy.local` | `Admin123!` | Full web + API CRUD |
| Staff | `staff@atlasacademy.local` | `Staff123!` | Login, view dashboard and students (read-only) |

## 💻 Quick Start (without Docker)

Requires PHP 8.3 and Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
# Use SQLite for a zero-config database:
# set DB_CONNECTION=sqlite in .env, then:
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

App URL: **http://localhost:8000**

## 🔌 REST API

- **Base URL:** `http://localhost:8000/api/v1`
- **Auth:** `POST /auth/login` returns a bearer token; send it as `Authorization: Bearer <token>`
- **Full reference:** [`docs/API.md`](docs/API.md)
- **Postman:** [`postman/SchoolManagementSystem.postman_collection.json`](postman/SchoolManagementSystem.postman_collection.json)

| Method | Endpoint | Access |
|--------|----------|--------|
| `POST` | `/auth/login` | Public |
| `POST` | `/auth/logout` | Authenticated |
| `GET` | `/students` | Authenticated |
| `GET` | `/students/{id}` | Authenticated |
| `POST` | `/students` | Admin |
| `PUT` | `/students/{id}` | Admin |
| `DELETE` | `/students/{id}` | Admin |

Example:

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Accept: application/json" \
  -d "email=admin@atlasacademy.local&password=Admin123!"
```

## 🗂 Project Structure

```
app/
├── Http/Controllers/        # Web + API controllers
├── Http/Middleware/         # Role guard + API token auth
├── Http/Requests/           # Form-request validation rules
└── Models/                  # Eloquent models (User, Student)
database/
├── migrations/              # Schema + auth columns
└── seeders/                 # Demo users and students
resources/views/             # Blade UI (auth, dashboard, students)
routes/                      # web.php + api.php
docker/                      # Apache vhost + container entrypoint
docs/API.md                  # API reference
```

## 🔐 Authorization & Security

- `admin` — full web and API CRUD access
- `staff` — login, dashboard, and read-only student access
- Passwords hashed with Laravel's default hasher
- API tokens stored as SHA-256 hashes; token and password fields hidden on serialization
- Every create/update flows through a dedicated form request with strict validation

---

<p align="center"><sub>Built by David Alexander · Laravel 13 · MIT License</sub></p>
