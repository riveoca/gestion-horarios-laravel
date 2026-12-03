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

![Monthly schedule calendar with each user's shifts](docs/img/calendario.png)

![Role management with their permissions](docs/img/roles.png)

*Screenshots with the sample data from `php artisan migrate --seed`.*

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
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

Log in with user `admin` and password `admin123`. They are sample data from `database/seeders/DemoSeeder.php`,
along with two more users and their schedules for the current month.

### With Docker

```bash
docker compose up -d --build
```

The app runs at `http://localhost:8003`.

### In GitHub Codespaces

Open the project in the browser with everything installed, no local setup needed:

[![Open in GitHub Codespaces](https://github.com/codespaces/badge.svg)](https://codespaces.new/riveoca/gestion-horarios-laravel?quickstart=1)

On creation it installs the dependencies, builds the assets, creates the database with the sample data and opens the app on port 8000. Log in with `admin` / `admin123`.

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
