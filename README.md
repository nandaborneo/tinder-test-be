# Tinder Replicate Backend

Laravel 12 backend for a simple Tinder-like app.

Requirements
- PHP 8.2+, Composer
- SQLite (default)

Setup
1) Copy environment file
- Windows: `copy .env.example .env`
- macOS/Linux: `cp .env.example .env`

2) Generate APP_KEY
- `php artisan key:generate`

3) Database (SQLite)
- Ensure `database/database.sqlite` exists (create an empty file if missing)
- Run migrations and seed initial data:
  - `php artisan migrate`
  - `php artisan db:seed --class=PersonSeeder`

4) Run the server
- Simple: `php artisan serve`
- Or run all dev processes (server, queue, logs, Vite) at once: `composer run dev`
- access swagger `localhost:8000/api/documentation`

API Endpoints
- GET `/api/people`
- POST `/api/people/{id}/like`
- POST `/api/people/{id}/dislike`
- GET `/api/people/liked`

Schedulers / Cron
Laravel’s scheduler must be triggered every minute.
- Linux/macOS (crontab):
  - `* * * * * cd /path/to/tinder-replicate-be && php artisan schedule:run >> /dev/null 2>&1`
- Windows (development):
  - Run in a separate terminal: `php artisan schedule:work`
- Windows (production):
  - Use Task Scheduler to execute `php artisan schedule:run` every minute.

Mailer (Log or Mailpit)
- Log driver (writes emails to `storage/logs/laravel.log`):
  - In `.env`: `MAIL_MAILER=log`

- Mailpit (SMTP sink + web UI):
  - Start Mailpit (Docker): `docker run -p 1025:1025 -p 8025:8025 axllent/mailpit`
  - In `.env`:
    - `MAIL_MAILER=smtp`
    - `MAIL_HOST=127.0.0.1`
    - `MAIL_PORT=1025`
    - `MAIL_ENCRYPTION=null`
    - `MAIL_USERNAME=`
    - `MAIL_PASSWORD=`
    - `MAIL_FROM_ADDRESS=noreply@example.test`
    - `MAIL_FROM_NAME=Tinder Replicate`
  - View emails at: `http://localhost:8025`

Optional: API Docs (Swagger)
- Generate: `php artisan l5-swagger:generate`
- Visit: `/api/documentation`
