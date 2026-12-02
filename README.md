# EduPlatform API

REST API for **EduPlatform**, an e-learning application. The backend is built with Laravel and exposes endpoints for authentication, course discovery, learner enrolment and progress, quizzes, and administrative management.

## Tech Stack

- **Backend:** Laravel 13
- **Language:** PHP 8.3+
- **Authentication:** Laravel Sanctum
- **Authorization:** Spatie Laravel Permission
- **Testing:** PHPUnit

## Main Capabilities

The API routes currently cover the following areas:

- **Authentication:** registration, login, current-user retrieval, and logout.
- **Course catalogue:** list, featured courses, search, course details, and categories.
- **Learner area:** enrolments, enrolled courses, learner statistics, and enrolment cancellation.
- **Learning progress:** lesson access, next/previous lesson navigation, and lesson completion.
- **Quizzes:** retrieve lesson quizzes and submit answers.
- **Administration:** manage courses, publication status, categories, enrolments, modules, lessons, learning resources, quizzes, questions, users, and roles.
- **File handling:** public file serving and protected administrative uploads.
- **Health check:** API status endpoint.

Protected endpoints use Laravel Sanctum. Administrative routes are grouped behind role-based authorization.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm (for the Laravel asset build)
- A database supported by your Laravel configuration

## Installation

Clone the repository and install PHP dependencies:

```bash
git clone https://github.com/Jiraya23/api-eduplatform-app.git
cd api-eduplatform-app
composer install
```

Create your local environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database connection and other environment values in `.env`, then run migrations:

```bash
php artisan migrate
```

Install frontend dependencies and build assets if required by your local setup:

```bash
npm install
npm run build
```

## Run the API

```bash
php artisan serve
```

By default, the local application is served at http://127.0.0.1:8000.

## API Routes

The routes are defined in `routes/api.php`. Laravel automatically prefixes these routes with `/api`.

| Area | Example endpoints |
|---|---|
| Health | `GET /api/health` |
| Authentication | `POST /api/register`, `POST /api/login` |
| Catalogue | `GET /api/formations`, `GET /api/categories` |
| Learner | `GET /api/me/formations`, `GET /api/me/stats` |
| Lessons | `GET /api/lecons/{id}`, `POST /api/lecons/{id}/complete` |
| Quizzes | `GET /api/lecons/{leconId}/quiz`, `POST /api/quizzes/{quizId}/submit` |
| Administration | `/api/admin/*` |

For protected endpoints, send the authentication token according to the Laravel Sanctum configuration.

## Tests

Run the automated test suite with:

```bash
php artisan test
```

## Repository

https://github.com/Jiraya23/api-eduplatform-app

---

This README describes the routes currently declared in the repository.