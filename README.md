# 6CS056-Tutorial — Week 1 to Week 6 Tutorial Labs

Complete tutorial implementations for **6CS056 Advanced Full Stack Development**.

## Branches

| Branch | Week | Topic |
|---|---|---|
| `Tutorial1` | Week 1 | Contact Form, Validation, Eloquent Migration & Model |
| `Tutorial2` | Week 2 | MVC Contact Manager, Blade Layouts, `<x-button>` Component & CRUD |
| `Tutorial3` | Week 3 | REST API Task Manager (`TaskResource`, Form Requests, `routes/api.php`) |
| `Tutorial4` | Week 4 | Authentication, Roles (`admin`/`user`), `AdminSeeder`, `manage-tasks` Gate |
| `Tutorial5` | Week 5 | RIA: Modal Delete, Debounced Search & `AbortController` |
| `Tutorial6` | Week 6 | Tailwind CSS v4 Responsive Sidebar Layout & `<x-task-card>` Grid |
| `main` | Latest | Mirrors `Tutorial6` with repository overview |

## Quick Start

```bash
git checkout Tutorial6
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```
