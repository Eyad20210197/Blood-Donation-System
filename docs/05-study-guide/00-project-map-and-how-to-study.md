# 00 — Start Here: Project Map, Folders & How Everything Connects

> **Why do you see so many folders?** Because **Laravel** is a "batteries-included" framework (like Django in Python or Spring Boot in Java). When a Laravel project is generated, Laravel creates **~12 internal framework folders** automatically. **100% of your actual project code lives in just 5 places** — the rest is Laravel's engine that you do **not** need to memorize.

> **Interactive Visual Tool:** Double-click **[`interactive-flow-explorer.html`](interactive-flow-explorer.html)** in this folder to open the interactive clickable Flow Explorer & Folder Decoder directly in Chrome or Edge (works 100% offline!).

---

## 1. What Template / Style of Work Is This Project?

Your project uses **Server-Rendered Full-Stack MVC + Service Layer** in **Laravel 9 (PHP 8 + MySQL + Bootstrap 5)**:

- **One unified full-stack project:** Unlike React + Node/Express where Frontend and Backend are two separate servers talking over `fetch()` JSON APIs, **Laravel handles both Backend and Frontend inside one project**.
- **How every click works:** Browser clicks a link (`GET`) or submits an HTML form (`POST`) -> PHP runs on the server -> queries **MySQL** -> fills an HTML template (**Blade** `.blade.php`) -> sends finished HTML + Bootstrap 5 CSS back to the browser.
- **Architectural Pattern (`MVC + Service Layer`):**
  1. **M — Model (`app/Models/`):** Talks to MySQL tables (one PHP class per table).
  2. **V — View (`resources/views/`):** Your Frontend HTML + Bootstrap 5 pages.
  3. **C — Controller (`app/Http/Controllers/`):** Thin HTTP coordinator that receives requests, calls a Service or Model, and returns a View or Redirect.
  4. **Service Layer (`app/Services/`):** Holds multi-step business logic (donation-gap calculation, booking transactions, private certificate storage) so Controllers stay short and clean.

```mermaid
flowchart LR
    Browser["Browser (HTML + Bootstrap 5)"] -->|"1. GET / POST URL"| Routes["routes/web.php"]
    Routes -->|"2. Check Login & Role"| MW["Middleware & Policies"]
    MW -->|"3. Validate Form Inputs"| Req["FormRequests"]
    Req -->|"4. Call Action"| Ctrl["Controller (Thin)"]
    Ctrl -->|"5. Run Business Rules"| Svc["Service Layer"]
    Svc -->|"6. Read / Write Rows"| Models["Eloquent Models"]
    Models <-->|"SQL"| DB[("MySQL Database")]
    Ctrl -->|"7. Render HTML"| Views["resources/views/*.blade.php"]
    Views -->|"8. Finished Web Page"| Browser
```

---

## 2. Every Folder in Your Project Explained (Study vs. Ignore)

### Part A — The 5 Places That Are YOUR Project (Focus 100% Here)

| Folder / File | Role | What Is Inside |
|---|---|---|
| [`routes/web.php`](../../routes/web.php) | **URL Map (Backend Entry)** | Maps every browser URL (`/`, `/login`, `/register`, `/admin/*`, `/donor/*`, `/bbc/*`) to a Controller method. Only 93 lines! |
| [`app/`](../../app) | **THE BACKEND** | All your PHP classes: `Models/`, `Http/Controllers/`, `Http/Requests/`, `Http/Middleware/RoleMiddleware.php`, `Policies/`, and `Services/`. |
| [`resources/views/`](../../resources/views) | **THE FRONTEND** | All HTML + Bootstrap 5 screens (`.blade.php`), organized by actor: `layouts/`, `public/`, `auth/`, `admin/`, `donor/`, and `bbc/`. |
| [`database/`](../../database) | **THE DATABASE** | `migrations/` (creates the 7 MySQL tables) and `seeders/` (inserts initial roles, cities, donation types, and admin user). |
| `.env` & [`config/`](../../config) | **CONFIGURATIONS** | `.env` stores your local MySQL database name/user/password and initial admin credentials; `config/*.php` reads `.env` for Laravel. |

---

### Part B — Laravel's Internal Engine Folders (Safe to Ignore!)

| Folder / File | Why It Exists & Why It Has That Name | Do You Need to Study It? |
|---|---|---|
| [`bootstrap/`](../../bootstrap) & `bootstrap/cache/` | **Confusing name alert!** In backend programming, *"bootstrapping"* ("booting up") means **starting up the PHP framework** — it has **nothing** to do with Twitter Bootstrap CSS! `bootstrap/app.php` powers on Laravel, and `bootstrap/cache/` caches installed package lists so PHP starts faster. | **No.** Never edit it. |
| [`public/`](../../public) | The **only** folder directly reachable from browser URLs. [`public/index.php`](../../public/index.php) is the front door that receives every web request, and [`public/css/app.css`](../../public/css/app.css) + [`public/js/app.js`](../../public/js/app.js) hold your custom CSS & JS. | Only know `public/` is the web root (which is why private certificates are **not** stored here). |
| [`app/Http/Kernel.php`](../../app/Http/Kernel.php) | *"Kernel"* means **central security switchboard**. Lists the security checks (*Middleware*) that run before controllers (cookies, sessions, CSRF protection). Only **line 66** (`'role' => RoleMiddleware::class`) was added for our project. | Only know line 66 registers `'role'`. |
| [`app/Console/Kernel.php`](../../app/Console/Kernel.php) | Switchboard for scheduled terminal commands (`php artisan ...`). Unused in our project. | **No.** Default Laravel file. |
| [`lang/en/`](../../lang/en) | Laravel's built-in English dictionary for validation messages (e.g., `"The email has already been taken."` in `validation.php`). | **No.** Default Laravel folder. |
| [`storage/`](../../storage) | Laravel's hard-drive folder:<br>1. `storage/app/private/certificates/` -> **Yours!** Stores uploaded PDF/JPG/PNG certificates safely outside `public/`.<br>2. `storage/framework/` -> Laravel's scratchpad (login sessions & compiled Blade HTML).<br>3. `storage/logs/` -> Error logs if PHP crashes. | Only know `storage/app/private/certificates/` stores private certificates. |
| `vendor/` | Identical to `node_modules/` in JavaScript — holds downloaded Laravel library source code. | **Never open or touch.** |
| `artisan` & [`composer.json`](../../composer.json) | `artisan` is Laravel's command-line helper (`php artisan serve`, `php artisan migrate:fresh --seed`); `composer.json` lists PHP packages. | Just know `artisan` runs the server & migrations. |

---

## 3. How Frontend, Backend, Database & Configurations Connect

### 1. Configurations (`.env` -> `config/`)
- `.env` stores local settings (`DB_DATABASE=blood_donation_system`, `DB_USERNAME=root`, `INITIAL_ADMIN_PASSWORD=...`).
- [`config/database.php`](../../config/database.php) connects Laravel to XAMPP MySQL on port `3306`.
- [`config/filesystems.php`](../../config/filesystems.php) defines the `'private'` disk pointing to `storage/app/private` so certificates are never publicly exposed.
- [`config/seeding.php`](../../config/seeding.php) reads `INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD` for [`AdminUserSeeder.php`](../../database/seeders/AdminUserSeeder.php).

### 2. Database (`database/` -> `app/Models/` -> MySQL)
- **Migrations (`database/migrations/`):** Running `php artisan migrate:fresh --seed` creates the 7 tables in foreign-key order: `roles` -> `cities` -> `users` -> `blood_bank_centers` -> `donation_types` -> `reservations` -> `certificates`. All foreign keys use `restrictOnDelete()` to protect historical records.
- **Seeders (`database/seeders/`):** Inserts the 3 roles (`admin`, `donor`, `bbc`), 5 cities, 3 donation types (`Whole Blood` 56 days, `Platelets` 14 days, `Plasma` 28 days), and the hashed initial Admin account.
- **Eloquent Models (`app/Models/`):** Each table has a PHP class (`Role`, `City`, `User`, `BloodBankCenter`, `DonationType`, `Reservation`, `Certificate`) so PHP reads/writes rows using clean methods like `$reservation->donor->name` instead of raw SQL strings.

### 3. Frontend (`resources/views/` + Bootstrap 5)
- **Master Layout ([`resources/views/layouts/app.blade.php`](../../resources/views/layouts/app.blade.php)):** Loads Bootstrap 5.3 CSS/JS via CDN + `public/css/app.css` + `public/js/app.js`, renders the role-aware navbar ([`navbar.blade.php`](../../resources/views/layouts/partials/navbar.blade.php)) and green/red flash alerts ([`alerts.blade.php`](../../resources/views/layouts/partials/alerts.blade.php)), and leaves `@yield('content')` in the center.
- **Child Pages:** Every screen starts with `@extends('layouts.app')` and `@section('content')`, prints variables safely via `{{ $var }}`, adds `@csrf` inside every `<form method="POST">`, and submits to named routes like `{{ route('donor.reservations.store') }}`.

### 4. Backend (`routes/web.php` -> `app/Http/` -> `app/Services/` -> `app/Models/`)
Every request passes through the same predictable chain:
1. **`routes/web.php`** matches the URL + HTTP method (`GET` / `POST` / `PUT` / `DELETE`).
2. **`RoleMiddleware`** checks that the logged-in user has the required role (`admin`, `donor`, or `bbc`).
3. **`FormRequest`** (`app/Http/Requests/`) validates form inputs; on error, Laravel redirects back automatically with `$errors`.
4. **`Policy`** (`ReservationPolicy` / `CertificatePolicy`) checks record ownership (`donor_id` or `center_id`); on violation, returns `403 Forbidden`.
5. **`Controller`** (`app/Http/Controllers/`) coordinates the action and calls a **Service** (`EligibilityService`, `ReservationService`, `CertificateService`) or **Model**.

---

## 4. Recommended Study Sequence

1. **You just finished Guide 00** (this map) — open [`interactive-flow-explorer.html`](interactive-flow-explorer.html) in your browser alongside your study session!
2. **[01 — PHP, OOP & Design Patterns](01-php-and-oop-fundamentals.md)** — 5-minute PHP syntax table (`$`, `->`, `::`, `=>`, `.`), the 4 OOP pillars, and the Singleton `DatabaseConnectionManager`.
3. **[02 — Laravel Fundamentals](02-laravel-fundamentals.md)** — Eloquent relationships, migrations, `DB::transaction`, and private storage.
4. **[05 — All 12 System Flows Walked Through Line-by-Line](05-all-system-flows-line-by-line.md)** — Every single feature in the project traced from button click to SQL query with exact file paths and line numbers!
5. **[03 — Complete Project Code Walkthrough](03-project-code-walkthrough.md)** — Quick dictionary of every class and method.
6. **[04 — Viva Questions & Answers](04-viva-questions-and-answers.md)** — 22 examiner questions with short, ready-to-speak answers.
