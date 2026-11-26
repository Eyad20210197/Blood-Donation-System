# 02 — Laravel Fundamentals Guide

Every Laravel feature used in the Blood Donation Scheduling and Management System is summarized below in plain English.

---

## 1. Request Lifecycle (What Happens When You Click a Button)

1. **`routes/web.php` (Routing):** Maps a URL + HTTP verb (`GET`, `POST`, `PUT`, `DELETE`) to a Controller method and gives it a route name (like `donor.reservations.store`).
2. **Middleware (`app/Http/Middleware/`):** Runs **before** the controller:
   - `auth`: Redirects unauthenticated visitors to `/login`.
   - `guest`: Redirects already-logged-in users away from `/login` and `/register` to their dashboard.
   - `role:admin` / `role:donor` / `role:bbc` (`RoleMiddleware.php`): Checks `auth()->user()->role->name`. If a Donor visits `/admin/cities`, it stops immediately with **`403 Forbidden`**.
3. **Form Requests (`app/Http/Requests/`):** Validates submitted form fields (`required`, `email`, `unique`, `exists`, `mimes`, `max`). If validation fails, Laravel automatically redirects back to the form with `$errors` and `old()` input values!
4. **Policies (`app/Policies/`):** Checks **record ownership** (`$this->authorize('view', $reservation)`):
   - `ReservationPolicy`: Ensures Donor A cannot view or cancel Donor B's reservation, and BBC Center A cannot view or complete BBC Center B's reservation.
   - `CertificatePolicy`: Ensures only the Donor who owns a reservation can download its certificate.
5. **Controllers (`app/Http/Controllers/`):** Coordinates the request, calls a Service or Eloquent Model, and returns `view(...)` or `redirect()->route(...)->with('success', '...')`.
6. **Blade Views (`resources/views/`):** Combines data with HTML + Bootstrap 5 using `@extends('layouts.app')`, `@foreach`, `@if`, `@csrf`, and auto-escaped `{{ $variable }}`.

---

## 2. Eloquent ORM & Relationships

Instead of writing raw SQL `JOIN` queries, Eloquent defines relationships as methods on Model classes:

| Relationship Method | Meaning | Example in Our Code |
|---|---|---|
| `belongsTo(...)` | This table holds the foreign key (`*_id`) | `Reservation::donor()` (`reservations.donor_id` -> `users.id`) |
| `hasMany(...)` | Many child rows point to this record | `User::reservations()` (`1` Donor -> `0..*` Reservations) |
| `hasOne(...)` | At most one child row points to this record | `Reservation::certificate()` (`1` Reservation -> `0..1` Certificate) |

### Eager Loading (`with(...)` and `withCount(...)`)
When listing reservations, writing `Reservation::with(['center.city', 'donationType'])` fetches the related center, city, and donation type in **a few batch queries** instead of running a separate SQL query on every row of the loop (preventing the `N+1` query problem).

---

## 3. Migrations & Seeders (`database/`)

- **Migrations (`database/migrations/`):** Version-controlled PHP blueprints that build the 7 MySQL tables (`roles`, `cities`, `users`, `blood_bank_centers`, `donation_types`, `reservations`, `certificates`) in exact foreign-key order.
  - All foreign keys use `->restrictOnDelete()` so MySQL blocks deleting historical data.
- **Seeders (`database/seeders/`):** Populate initial required rows when setting up the project:
  - `RoleSeeder`: Inserts `admin`, `donor`, `bbc`.
  - `CitySeeder` & `DonationTypeSeeder`: Inserts sample cities and donation types (`Whole Blood` 56d, `Platelets` 14d, `Plasma` 28d).
  - `AdminUserSeeder`: Reads `INITIAL_ADMIN_EMAIL` and `INITIAL_ADMIN_PASSWORD` from `.env` (via `config/seeding.php`) and hashes the password with `Hash::make()`.

---

## 4. Database Transactions (`DB::transaction`)

Used whenever multiple queries must succeed or fail as a single unit:
- **Creating a Center + BBC User (`Admin\BloodBankCenterController::store`):** Creates the BBC `User` account first, then creates the `BloodBankCenter` linked to `$bbcUser->id`. If creating the center fails, `DB::transaction` rolls back the `User` row automatically.
- **Creating a Reservation (`ReservationService::createReservation`):** Verifies eligibility and inserts the `pending` reservation with its generated unique `reservation_number` atomically.

---

## 5. Private File Storage (`Storage::disk('private')`)

Configured in `config/filesystems.php` pointing to `storage/app/private/`:
- Files inside `storage/app/private/certificates/` are **not** inside Laravel's `public/` web folder, so nobody can open them directly via a browser URL.
- Uploading (`CertificateService::uploadCertificate`):
  `$storedPath = $file->store('certificates', 'private');`
- Downloading (`CertificateService::downloadCertificate`):
  After checking `CertificatePolicy` + donor ownership, `Storage::disk('private')->download($certificate->file_path, $certificate->original_filename)` streams the file safely to the donor's browser.
