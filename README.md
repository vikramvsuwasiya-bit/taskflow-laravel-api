# TaskFlow Laravel API

Maintainer: Vikram Suwasiya

Laravel 12 REST API, Sanctum authentication and MySQL. Requires PHP 8.2+, Composer and MySQL 8.

## Local setup

1. Copy `.env.example` to `.env` and configure DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD and FRONTEND_URL.
2. Run `composer install`, `php artisan key:generate`, `php artisan migrate --seed`, then `php artisan serve`.
3. Configure the Django worker to use the same database and run `python manage.py overdue --watch`.
4. Set the React VITE_API_URL to the API base URL.

## Live deployment

API: https://laravel-api-production-32c05ab7.up.railway.app/api
Frontend: https://ascenciatest.vikramsuwasiya.com/

Railway uses the included Dockerfile. Configure APP_KEY, database variables and FRONTEND_URL. Demo accounts are seeded; credentials are supplied separately.

## API routes

POST /login, POST /register, GET /me, POST /logout; GET/POST /projects, GET/PUT/DELETE /projects/{id}, POST /projects/{id}/tasks, GET /tasks, PATCH /tasks/{id}/status, GET /users. Authenticated requests use a Bearer token.

## Verification

[Successful live acceptance run](https://github.com/vikramvsuwasiya-bit/taskflow-react-ui/actions/runs/48522286766). Browser login and API project/task lifecycle, registration and role restrictions passed. Worker scheduling was observed separately in Railway logs.
