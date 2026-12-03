# Gestión de horarios y usuarios

**Español** · [English](README.en.md)

[![CI](https://github.com/riveoca/gestion-horarios-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/riveoca/gestion-horarios-laravel/actions/workflows/ci.yml)
[![Versión](https://img.shields.io/github/v/release/riveoca/gestion-horarios-laravel?label=versión)](https://github.com/riveoca/gestion-horarios-laravel/releases)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
[![Licencia: MIT](https://img.shields.io/badge/Licencia-MIT-green.svg)](LICENSE)

Aplicación web en Laravel para gestionar usuarios, horarios y días festivos colombianos, con calendario interactivo, roles y permisos, e importación y exportación de horarios en CSV.

## Características

- **Usuarios:** creación, edición, eliminación y autenticación.
- **Horarios:** asignación de horarios con validación de días festivos colombianos.
- **Calendario interactivo:** visualización de horarios con FullCalendar.
- **Festivos:** gestión de días festivos y eventos especiales.
- **Roles y permisos** para los usuarios.
- **CSV:** importación y exportación de horarios.
- **API REST con JWT:** inicio de sesión y consulta de usuarios y horarios, con permisos por token.
- **Chat con IA:** endpoint que reenvía mensajes y audio a un servicio de IA externo.

## Tecnologías

- **Backend:** Laravel 12, PHP 8.2+, JWT (`php-open-source-saver/jwt-auth`)
- **Frontend:** Vite, Bootstrap, Tailwind CSS 4, FullCalendar 6
- **Base de datos:** SQLite (por defecto) o MySQL 8 con Docker
- **Contenedores:** Docker Compose con PHP-FPM, Nginx y MySQL

## Instalación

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

### Con Docker

```bash
docker compose up -d --build
```

La aplicación queda en `http://localhost:8003`.

## Uso

- `/`: página principal e inicio de sesión
- `/lista`: gestión de usuarios
- `/Horario`: calendario de horarios
- `/Festivos`: administración de festivos

### API

| Método | Ruta | Descripción |
| --- | --- | --- |
| `POST` | `/api/login` | Devuelve un token JWT |
| `GET` | `/api/usuarios`, `/api/usuarios/{id}` | Usuarios (requiere token con permiso) |
| `GET` | `/api/horarios`, `/api/horarios/{id}` | Horarios (requiere token con permiso) |

## Licencia

[MIT](LICENSE)
