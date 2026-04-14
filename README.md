# Team task board

A small task management app for organizing daily work: create tasks, edit them, change status (pending, in progress, completed), and delete them. Each user only sees their own tasks.

## Technologies

- **Backend:** [Laravel](https://laravel.com/) 13, PHP 8.4
- **Frontend:** [Vue 3](https://vuejs.org/) with [Inertia.js](https://inertiajs.com/) and [Vite](https://vitejs.dev/)
- **UI:** [Tailwind CSS](https://tailwindcss.com/) (via Laravel Breeze)
- **Auth:** Laravel Breeze (session-based login/register, email verification gate for the task area)
- **Routing in Vue:** [Ziggy](https://github.com/tighten/ziggy) for `route()` helpers

## Requirements

- PHP 8.2+ with extensions: `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- **Database:** MySQL 8+ (or MariaDB 10.3+)
- [Composer](https://getcomposer.org/) and [Node.js](https://nodejs.org/) 18+ (with npm)

## Setup

1. Clone the repository and enter the project directory.

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Copy the environment file and generate an app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create MySQL databases and align `.env` with your server.

   Defaults in `.env.example` use `DB_DATABASE=qtech` on `127.0.0.1:3306` with user `root` and an empty password. Adjust `DB_HOST`, `DB_PORT`, `DB_USERNAME`, and `DB_PASSWORD` to match your server (for example, Docker often maps MySQL/MariaDB to a host port such as `3307`).

   Keep the same host, port, user, and password in `phpunit.xml` under the `<php>` section so `php artisan test` can reach the `qtech_testing` database, or edit those values to match your environment.

   Example (MySQL client):

   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS qtech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS qtech_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

   The `qtech_testing` database is used by PHPUnit (`phpunit.xml`). You can change both names in `.env` and `phpunit.xml` if you prefer different names.

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Install JavaScript dependencies and build assets:

   ```bash
   npm install
   npm run build
   ```

   For local development with hot reload:

   ```bash
   npm run dev
   ```

   In another terminal:

   ```bash
   php artisan serve
   ```

7. Visit `http://localhost:8000`, register an account, confirm email if your mail driver is configured (or temporarily disable verification in development), then open **Tasks** in the navigation.

## Assumptions and decisions

- **Inertia + Vue** instead of a separate SPA keeps one Laravel app, shared validation, CSRF protection, and simpler deployment while still using Vue for the UI.
- **Per-user tasks:** the brief mentioned a “team”; without roles or organizations, tasks are scoped to the signed-in user so data stays private and authorization stays straightforward. Adding teams later would mean a `team_id` on tasks and updated policies.
- **Email verification** is required for the task routes (same middleware as the default Breeze dashboard) so new accounts follow Laravel’s standard verification flow.
- **Statuses** are a backed PHP enum (`pending`, `in_progress`, `completed`) stored as strings in the database for readability and simple validation.

## Testing approach

Tests focus on **behavior users care about** and **authorization edges**:

- **Feature tests** (`tests/Feature/TaskManagementTest.php`): guests cannot open the board; authenticated users see the Inertia page; create/update/delete work; users cannot update or delete another user’s task (403).
- **Unit test** (`tests/Unit/TaskStatusTest.php`): enum values and labels stay stable so the API and UI do not drift.

Run the suite:

```bash
php artisan test
```

`phpunit.xml` points tests at MySQL database `qtech_testing` (same host/user/password as in that file). Create that database before running tests, or edit those `DB_*` entries to match your environment.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
