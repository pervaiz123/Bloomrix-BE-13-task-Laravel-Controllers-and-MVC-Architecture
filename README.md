# BE13 — Laravel Controllers and MVC Architecture

A Laravel 13 company management application with employee and department CRUD, Blade views, Form Request validation, Eloquent relationships, resource routes, service classes, redirects, and flash messages.

## Requirements

- PHP 8.3 or newer with `fileinfo`, `openssl`, `pdo_mysql`, `mbstring`, `xml`, `ctype`, `tokenizer`, and `intl` enabled.
- Composer.
- MySQL 8.x.

## Setup on Windows / XAMPP

Extract the project directly into:

`C:\xampp\htdocs\Bloomrix_PHP\Laravel\BE-13`

Open CMD:

```cmd
cd /d C:\xampp\htdocs\Bloomrix_PHP\Laravel\BE-13
set "PATH=C:\xampp\php;%PATH%"
composer install
copy .env.example .env
notepad .env
```

Set `DB_DATABASE=be13_company_management`, `DB_USERNAME=root`, and your local MySQL `DB_PASSWORD` in `.env`. Keep `.env` private; it is excluded from Git.

Create the database in MySQL 8.x on port 3306:

```sql
CREATE DATABASE be13_company_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Then run:

```cmd
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan migrate
C:\xampp\php\php.exe artisan test
C:\xampp\php\php.exe artisan route:list
C:\xampp\php\php.exe artisan serve
```

Open `http://127.0.0.1:8000` or `http://127.0.0.1:8000/employees`.

## Features

- Employee create, list, show, edit, update, and delete.
- Department create, list, show, edit, update, and delete.
- Employee-to-department relationship.
- Server-side validation through Form Request classes.
- Success and error flash messages.
- Department deletion is blocked while employees are assigned.
- Thin controllers delegate persistence and business rules to service classes.

## Code organization

- `app/Http/Controllers`: request handling and responses.
- `app/Http/Requests`: server-side validation.
- `app/Models`: Eloquent models and relationships.
- `app/Services`: database operations and business rules.
- `database/migrations`: departments and employees table definitions.
- `resources/views`: Blade pages and reusable form partials.
- `routes/web.php`: Laravel resource routes.
- `tests/Feature`: CRUD and validation tests.
- `ROUTES.md`: endpoint reference.

## Tests

The PHPUnit configuration uses an in-memory SQLite database, so the automated tests do not modify the configured MySQL database.

```cmd
C:\xampp\php\php.exe artisan test
```
