# Blood Donation Scheduling and Management System

A university web application built with **PHP 8, Laravel 9, MySQL, Eloquent ORM, and Bootstrap 5** following an **MVC + Service Layer** architecture.

It centralizes government and private blood bank center directories, automates donor registration, enforces minimum donation-gap eligibility rules during appointment booking and completion confirmation, manages daily Blood Bank Center (BBC) schedules, and delivers completion certificates securely from private storage.

---

## Technology & Architecture

- **Backend:** PHP 8.0 (`XAMPP`), Laravel 9.52, Composer
- **Database:** MySQL / MariaDB (`blood_donation_system`) with Eloquent ORM, migrations, seeders, and `RESTRICT` foreign keys
- **Frontend:** Laravel Blade templates, Bootstrap 5.3, Vanilla JavaScript
- **Architecture:** MVC + Service Layer ([`EligibilityService`](app/Services/EligibilityService.php), [`ReservationService`](app/Services/ReservationService.php), [`CertificateService`](app/Services/CertificateService.php), [`DatabaseConnectionManager`](app/Services/DatabaseConnectionManager.php))
- **Roles:** `admin`, `donor`, `bbc` (shared `users` table + `RoleMiddleware` + `ReservationPolicy` & `CertificatePolicy`)

---

## Quick Start (Windows + XAMPP)

1. **Start MySQL** in the **XAMPP Control Panel** (port `3306`) and ensure a database named `blood_donation_system` exists in http://localhost/phpmyadmin.
2. **Check `.env`:** Copy `.env.example` to `.env` if needed, set `DB_DATABASE=blood_donation_system`, and set `INITIAL_ADMIN_PASSWORD` for local seeding.
3. **Run Migrations & Seeders** (creates the 7 tables, 3 roles, default cities, donation types, and initial Admin account):
   ```powershell
   & "C:\xampp\php\php.exe" artisan migrate:fresh --seed
   ```
4. **Start the Development Server:**
   ```powershell
   & "C:\xampp\php\php.exe" artisan serve
   ```
5. **Open in Browser:** http://127.0.0.1:8000

### Default Local Seeder Admin Account
- **Email:** `admin@blooddonation.local`
- **Password:** value of `INITIAL_ADMIN_PASSWORD` in your local `.env` (`AdminPassword123!` in local setup)

---

## Repository Documentation Map

- **`docs/01-srs/`** — [Software Requirements Specification](docs/01-srs/software-requirements-specification.md)
- **`docs/02-system-design/`** — [System Design](docs/02-system-design/system-design.md) & Mermaid Diagrams (Use Case, Class, Booking Activity, Completion Activity, Sequence, Reservation State)
- **`docs/03-database/`** — [Database Architecture & Schema](docs/03-database/database-architecture-and-schema.md) & [ERD](docs/03-database/diagrams/database-erd.mmd)
- **`docs/04-architecture/`** — [MVC & Code Conventions](docs/04-architecture/mvc-and-code-conventions.md)
- **`docs/05-study-guide/`** — Complete Student Study & Viva Guides:
  - [Study Guide Master Index](docs/05-study-guide/php-laravel-oop-study-guide.md)
  - [Interactive Flow Explorer (Open in Browser)](docs/05-study-guide/interactive-flow-explorer.html)
  - [00 — Project Map, Folders & How to Study](docs/05-study-guide/00-project-map-and-how-to-study.md)
  - [01 — PHP, OOP & Design Patterns](docs/05-study-guide/01-php-and-oop-fundamentals.md)
  - [02 — Laravel Fundamentals](docs/05-study-guide/02-laravel-fundamentals.md)
  - [03 — Complete Project Code Walkthrough](docs/05-study-guide/03-project-code-walkthrough.md)
  - [04 — Viva Questions & Answers](docs/05-study-guide/04-viva-questions-and-answers.md)
  - [05 — All 12 System Flows Walked Through Line-by-Line](docs/05-study-guide/05-all-system-flows-line-by-line.md)
- **`docs/06-setup-and-verification/`** — [Setup, Run & Manual Verification Guide](docs/06-setup-and-verification/setup-and-verification-guide.md)
