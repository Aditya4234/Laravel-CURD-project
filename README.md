# Laravel-CURD-project

**ProManage** — a production-style Laravel CRUD management system with authentication, roles, and a Bootstrap 5 admin UI.

## Features

- **Auth** — registration, login, logout, forgot/reset password (throttled)
- **Roles** — `admin` (full CRUD + activity logs) and `user` (read-only + task status updates)
- **Dashboard** — stat cards, task status breakdown, recent activities
- **Employees** — search, department filter, pagination, photo upload
- **Departments**, **Projects** (assign employees), **Tasks** (assign, status, priority, due date)
- **Activity Logs** — audit trail of every create/update/delete/status change (admin only)
- **Product module** — the original CRUD demo, kept alongside ProManage

## Stack

Laravel 13 · PHP 8.3+ · MySQL/SQLite · Blade · Bootstrap 5 · Font Awesome · Vanilla JS · Vite (Bun)

## Setup

```bash
composer install
bun install
bun run build

cp .env.example .env
php artisan key:generate

# configure DB credentials in .env, then:
php artisan migrate --seed

php artisan serve
```

Login with the seeded accounts:

| Role  | Email             | Password |
|-------|-------------------|----------|
| Admin | admin@example.com | password |
| User  | user@example.com  | password |

## Tests

```bash
php artisan test --compact
```

## Deployment

Ships with a Dockerfile (FrankenPHP), `Caddyfile`, and `vercel.json` for container-backed deploys on Vercel. See the Vercel Laravel Docker guide; supply an external database (Neon/TiDB) via environment variables.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
