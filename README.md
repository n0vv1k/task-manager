# Task Manager (Laravel SaaS-style API + Web Demo)

Task Manager — pet-проект в стиле небольшого SaaS: проекты → доски → задачи.  
Сделан как production-like backend: REST API, nested routes, авторизация, политики доступа, тесты.

## Stack

-   PHP 8.2+
-   Laravel (API + Blade demo)
-   Laravel Sanctum (token auth)
-   MySQL (dev), SQLite in-memory (tests)
-   Feature tests (PHPUnit)

## Features

-   REST API: Projects / Boards / Tasks
-   Nested routes + shallow resources
-   FormRequest validation
-   JSON Resources (единый формат ответа)
-   Auth (register/login/me/logout) via Sanctum
-   Policies: доступ только к своим данным
-   Web demo pages: `/projects`, `/projects/{id}`

---

## Installation (local)

```bash
git clone <repo-url>
cd task-manager
composer install
cp .env.example .env
php artisan key:generate
```
