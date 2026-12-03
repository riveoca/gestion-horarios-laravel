# Schedule and user management

[Español](README.md) · **English**

[![CI](https://github.com/riveoca/gestion-horarios-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/riveoca/gestion-horarios-laravel/actions/workflows/ci.yml)
[![Release](https://img.shields.io/github/v/release/riveoca/gestion-horarios-laravel?label=release)](https://github.com/riveoca/gestion-horarios-laravel/releases)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Laravel web application to manage users, schedules and Colombian public holidays, with an interactive calendar, roles and permissions, and CSV import and export of schedules.

## Features

- **Users:** create, edit, delete and authenticate users.
- **Schedules:** assign schedules, validated against Colombian public holidays.
- **Interactive calendar:** schedules shown with FullCalendar.
- **Holidays:** manage public holidays and special events.
- **Roles and permissions** for users.
- **CSV:** import and export schedules.
- **REST API with JWT:** login and access to users and schedules, with per-token permissions.
- **AI chat:** endpoint that forwards messages and audio to an external AI service.

## Tech stack

- **Backend:** Laravel 12, PHP 8.2+, JWT (`php-open-source-saver/jwt-auth`)
- **Frontend:** Vite, Bootstrap, Tailwind CSS 4, FullCalendar 6
- **Database:** SQLite (default) or MySQL 8 with Docker
- **Containers:** Docker Compose with PHP-FPM, Nginx and MySQL

## Installation

```bash
git clone https://github.com/riveoca/gestion-horarios-laravel.git
cd gestion-horarios-laravel
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

### With Docker

```bash
docker compose up -d --build
```

The app runs at `http://localhost:8003`.

## Usage

- `/`: home page and login
- `/lista`: user management
- `/Horario`: schedule calendar
- `/Festivos`: holiday management

### API

| Method | Route | Description |
| --- | --- | --- |
| `POST` | `/api/login` | Returns a JWT token |
| `GET` | `/api/usuarios`, `/api/usuarios/{id}` | Users (token with permission required) |
| `GET` | `/api/horarios`, `/api/horarios/{id}` | Schedules (token with permission required) |

## License

[MIT](LICENSE)
