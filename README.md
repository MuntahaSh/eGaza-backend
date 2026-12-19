# eGaza Backend

The eGaza Backend is a REST API for a civic-services platform. It connects citizens with government institutes and employees so they can access public announcements, request services, submit and track complaints, communicate, and manage bills.

The API also supports account registration and verification, sign-in and password recovery, citizen profiles, institute/employee workflows, notifications, and role-based access. Most API routes are in `routes/api.php`; protected routes use Laravel Sanctum authentication.

## Design

[View the Figma designs](https://www.figma.com/design/59TXpQqfkWT7KbdCrnCo0x/civic-services-platform?node-id=0-1&p=f&t=ALswAdLoPkEJvqkr-0).

## Technology stack

- **PHP 8.1+ and Laravel 10** — backend application and REST API.
- **Laravel Sanctum** — API authentication and personal access tokens.
- **PostgreSQL (Neon)** — the deployed application uses Neon PostgreSQL. Database schema changes are in `database/migrations`.
- **Composer** — PHP dependency management. Other integrations include Guzzle and the Twilio SDK.
- **Vite, JavaScript, and CSS** — asset tooling included with the Laravel app; this repository is primarily a backend, not a separate frontend application.
- **Docker** — container setup in `Dockerfile`, with PHP-FPM, PostgreSQL/MySQL extensions, Composer, and Laravel's development server.
- **PHPUnit** — test framework (`php artisan test`). An Insomnia request collection is provided as `eGaza-insomnia.json`.

## Getting started

Requirements: PHP 8.1+, Composer, Node.js/npm (only if building assets), and a PostgreSQL database.

1. Clone the repository and enter its directory.
2. Install PHP dependencies and configure the environment:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. Set the database connection details in `.env` (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`). Configure mail and any external services required by the feature you use.
4. Create/update the database schema and start the API:

   ```sh
   php artisan migrate
   php artisan serve
   ```

   The local API is available at `http://127.0.0.1:8000`; API routes are under `/api`.
5. Optionally install and build the bundled frontend assets with `npm install` and `npm run build`.

## Running tests

```sh
php artisan test
```

## Deployment

The backend is deployed on [Render](https://egaza-backend-1.onrender.com), with its PostgreSQL database hosted on [Neon](https://neon.tech). Deployment requires environment variables for the application key, database, and any enabled mail or third-party integrations; do not commit real credentials.

## Repository layout

- `app/Http/Controllers/` — API and authentication controllers.
- `app/Models/` — Eloquent models.
- `database/migrations/` — database schema history.
- `routes/api.php` — API endpoints.
- `resources/` and `vite.config.js` — Laravel views and asset tooling.
- `eGaza-insomnia.json` — API request collection.
