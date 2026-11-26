# 03 — Complete Project Code Walkthrough (Class & Method Reference)

Use this reference before your viva so you can explain **any file, class, or method** your examiner opens.

---

## 1. Business Logic Services (`app/Services/`)

### 1.1 `EligibilityService` (`app/Services/EligibilityService.php`)
- **Purpose:** Calculates whether a donor satisfies the minimum waiting interval (`minimum_gap_days`) for a chosen donation type.
- **Dependencies:** `App\Models\Reservation`, `App\Models\DonationType`, `App\Models\User`, `Carbon\Carbon`.
- **Methods:**
  1. **`getNextEligibleDate(User $donor, DonationType $donationType): ?Carbon`**
     - **Inputs:** Authenticated/selected `$donor`, selected `$donationType`.
     - **Output:** `Carbon` date of the earliest allowed appointment, or `null` if no prior completed donation exists.
     - **Business Rules:** Queries only `status = 'completed'` with `completed_at IS NOT NULL` (`FR-08.1`, `BR-06`, `BR-07`). Ignores `pending` and `cancelled` reservations (`FR-08.2`). Adds `minimum_gap_days` to `completed_at` (`FR-08.3`).
     - **Failure Cases:** None (returns `null` safely when no completed history exists).
  2. **`checkEligibility(User $donor, DonationType $donationType, $scheduledDate): array`**
     - **Inputs:** `$donor`, `$donationType`, and proposed `$scheduledDate`.
     - **Output:** Associative array `['eligible' => bool, 'next_eligible_date' => ?string, 'last_completed_at' => ?string, 'message' => string]`.
     - **Business Rules:** Rejects past dates (`< Carbon::today()`) and rejects any date earlier than `next_eligible_date` (`FR-08.4`). Accepts booking on or after `next_eligible_date`.
     - **Failure Cases:** Returns `'eligible' => false` with an explanatory message containing the exact `next_eligible_date`.

---

### 1.2 `ReservationService` (`app/Services/ReservationService.php`)
- **Purpose:** Centralizes creating, cancelling, and completing donation reservations and enforces valid state transitions (`pending -> completed` or `pending -> cancelled`).
- **Dependencies:** `EligibilityService` (injected via constructor), `BloodBankCenter`, `DonationType`, `Reservation`, `DB` facade, `Str` helper.
- **Methods:**
  1. **`createReservation(User $donor, array $data): Reservation`**
     - **Inputs:** Authenticated `$donor` and validated array `['center_id', 'donation_type_id', 'scheduled_date']`.
     - **Output:** Newly created `Reservation` model (`status = 'pending'`).
     - **Business Rules:** Runs inside `DB::transaction(...)` (`NFR-03`); rechecks `EligibilityService::checkEligibility` server-side; generates a unique reservation number (`BD-YYYYMMDD-XXXXXXXX`) using a `do ... while` uniqueness check; enforces unlimited daily capacity (`BR-02`).
     - **Failure Cases:** Throws `AuthorizationException` if user is not a donor; throws `ValidationException` if date is in the past or violates the minimum gap.
  2. **`cancelReservation(Reservation $reservation, User $donor): Reservation`**
     - **Inputs:** Target `$reservation` and requesting `$donor`.
     - **Output:** Updated `Reservation` (`status = 'cancelled'`).
     - **Business Rules:** Verifies `$reservation->donor_id === $donor->id` (`BR-11`) and `$reservation->status === 'pending'` (`BR-08`). Retains record in database history.
     - **Failure Cases:** Throws `AuthorizationException` if another donor tries to cancel; throws `ValidationException` if reservation is already `completed` or `cancelled`.
  3. **`completeReservation(Reservation $reservation, User $bbcUser): Reservation`**
     - **Inputs:** Target `$reservation` and authenticated `$bbcUser`.
     - **Output:** Updated `Reservation` (`status = 'completed'`, `completed_at = now()`).
     - **Business Rules:** Verifies `$bbcUser` belongs to `$reservation->center_id` (`BR-09`), verifies `$reservation->status === 'pending'` (`BR-08`), and re-verifies `EligibilityService::checkEligibility` at completion time so a donor with multiple pending reservations cannot complete two donations inside the minimum gap.
     - **Failure Cases:** Throws `AuthorizationException` for wrong BBC center; throws `ValidationException` if not `pending` or if donor violates the minimum gap rule.

---

### 1.3 `CertificateService` (`app/Services/CertificateService.php`)
- **Purpose:** Stores completion certificates privately on disk, saves metadata in MySQL, and streams downloads only to the owning donor.
- **Dependencies:** `Certificate`, `Reservation`, `User`, `Storage` facade.
- **Methods:**
  1. **`uploadCertificate(Reservation $reservation, User $bbcUser, UploadedFile $file): Certificate`**
     - **Inputs:** Completed `$reservation`, `$bbcUser`, and validated `$file`.
     - **Output:** Created `Certificate` model.
     - **Business Rules:** Checks BBC center ownership (`BR-09`), checks `$reservation->status === 'completed'` (`BR-10`), enforces at most one certificate per reservation (`FR-10.1`), stores file in `storage/app/private/certificates` via `$file->store('certificates', 'private')`, and saves `Certificate` metadata (`FR-10.3`).
     - **Failure Cases:** Throws `AuthorizationException` for wrong center; throws `ValidationException` if reservation is still `pending`/`cancelled` or already has a certificate.
  2. **`downloadCertificate(Certificate $certificate, User $user): StreamedResponse`**
     - **Inputs:** `$certificate` and requesting `$user`.
     - **Output:** File download HTTP stream with `original_filename`.
     - **Business Rules:** Verifies `$user->isDonor()` and `$certificate->reservation->donor_id === $user->id` (`FR-10.4`, `FR-10.5`, `BR-11`).
     - **Failure Cases:** Throws `AuthorizationException` if user is not the owning donor; aborts `404` if file is missing on disk.

---

### 1.4 `DatabaseConnectionManager` (`app/Services/DatabaseConnectionManager.php`)
- **Purpose:** Explicit Singleton wrapper registered in `AppServiceProvider` delegating to Laravel's `DatabaseManager` to demonstrate the Singleton pattern for database connections.
- **Dependencies:** `Illuminate\Database\DatabaseManager`.
- **Methods:** `connection(?string $name = null)` returns the shared `ConnectionInterface`; `getManager()` returns the shared `DatabaseManager`.

---

## 2. Middleware & Authorization Policies

| Class | File | Purpose & Failure Case |
|---|---|---|
| `RoleMiddleware` | `app/Http/Middleware/RoleMiddleware.php` | Protects `/admin/*`, `/donor/*`, and `/bbc/*` route groups. Redirects guests to `/login` and returns `403 Forbidden` if user's role does not match. |
| `RedirectIfAuthenticated` | `app/Http/Middleware/RedirectIfAuthenticated.php` | Redirects logged-in users away from `/login` and `/register` to their role dashboard via `RouteServiceProvider::dashboardRouteFor()`. |
| `ReservationPolicy` | `app/Policies/ReservationPolicy.php` | Record-level ownership (`view`, `cancel`, `complete`, `uploadCertificate`). Returns `false` -> `403 Forbidden` when accessing another donor's or center's reservation. |
| `CertificatePolicy` | `app/Policies/CertificatePolicy.php` | `download(User, Certificate)` allows download only when `$certificate->reservation->donor_id === $user->id`. |

---

## 3. Eloquent Models (`app/Models/`)

| Model | Table | Key Relationships & Protections |
|---|---|---|
| `Role` | `roles` | `users()` (`hasMany`). Constants: `admin`, `donor`, `bbc`. |
| `City` | `cities` | `users()` (`hasMany`), `bloodBankCenters()` (`hasMany`). |
| `User` | `users` | `role()`, `city()`, `bloodBankCenter()` (`hasOne`), `reservations()` (`hasMany`), `uploadedCertificates()` (`hasMany`). Excludes `role_id` from `$fillable`; hides `password` in `$hidden`. |
| `BloodBankCenter` | `blood_bank_centers` | `city()`, `user()` (linked BBC login), `reservations()`. Types: `government`, `private`. |
| `DonationType` | `donation_types` | `reservations()`. Casts `minimum_gap_days` to `integer`. |
| `Reservation` | `reservations` | `donor()`, `center()`, `donationType()`, `certificate()` (`hasOne`). Casts `scheduled_date` (`date`) and `completed_at` (`datetime`). |
| `Certificate` | `certificates` | `reservation()`, `uploader()`. `$timestamps = false`; casts `uploaded_at` (`datetime`); hides internal `file_path` in `$hidden`. |

---

## 4. Form Requests (`app/Http/Requests/`)

- **`Auth\DonorRegistrationRequest`:** Validates `name`, `city_id` (`exists`), `email` (`unique`), `phone`, `national_id` (`unique`), `password` (`min:8`, `confirmed`).
- **`Auth\LoginRequest`:** Validates `email` and `password`.
- **`Admin\CityRequest`:** Validates unique city `name` (ignoring current city ID on edit).
- **`Admin\StoreBloodBankCenterRequest` / `UpdateBloodBankCenterRequest`:** Validates center fields (`type` in `government,private`) + linked BBC `bbc_email` and `bbc_password`.
- **`Admin\DonationTypeRequest`:** Validates unique `name`, `minimum_gap_days` (`integer`, `min:1`), and `medical_precautions`.
- **`Donor\UpdateDonorProfileRequest`:** Validates donor profile updates with `Rule::unique(...)->ignore($donorId)`.
- **`Donor\StoreReservationRequest`:** Validates `center_id`, `donation_type_id`, and `scheduled_date` (`Y-m-d`).
- **`BBC\UploadCertificateRequest`:** Validates `certificate` (`required`, `file`, `mimes:pdf,jpg,jpeg,png`, `max:5120`).

---

## 5. Thin Controllers (`app/Http/Controllers/`)

- **Public:**
  - `Public\HomeController@index`: Lists centers with optional `?city_id=` filter (`FR-01`).
  - `Public\HealthCheckController`: Returns JSON `{"status":"ok"}` on `/health`.
- **Auth:**
  - `Auth\RegisterController`: Shows registration form (`create`), creates donor with hashed password & server-assigned `donor` role (`store`).
  - `Auth\LoginController`: Authenticates credentials & regenerates session (`store`), invalidates session on logout (`destroy`).
- **Admin:**
  - `Admin\DashboardController@index`: Displays summary counts.
  - `Admin\CityController`: City CRUD; `destroy()` blocks deleting cities referenced by donors or centers (`FR-03`).
  - `Admin\BloodBankCenterController`: Center CRUD; `store()` creates BBC `User` + `BloodBankCenter` inside `DB::transaction`; `destroy()` blocks deleting centers with reservations (`FR-04`).
  - `Admin\DonationTypeController`: Donation Type CRUD; `destroy()` blocks deleting types referenced by reservations (`FR-05`).
  - `Admin\DonorController@index`: Searches donors by name/email/phone/national ID/city without selecting passwords (`FR-06`).
- **Donor:**
  - `Donor\DashboardController@index`: Shows donor's pending, completed, and certificate counts.
  - `Donor\ProfileController`: Views/updates authenticated donor's own profile.
  - `Donor\DonationTypeController@index`: Displays donation types, precautions, and donor's next eligible date.
  - `Donor\CenterController@index`: Browses/filters centers with one-click booking links.
  - `Donor\ReservationController`: Books via `ReservationService` (`store`), lists own history (`index`), shows details (`show`), and cancels pending reservations (`cancel`).
  - `Donor\CertificateController`: Lists own certificates (`index`) and streams authorized downloads (`download`).
- **BBC:**
  - `BBC\DashboardController@index`: Displays center info, reservation search box, and today's counts.
  - `BBC\ReservationController`: Shows today's schedule or center-scoped reservation search (`index`), shows donor/appointment details + gap block status (`show`), and confirms completion via `ReservationService` (`complete`).
  - `BBC\CertificateController@store`: Uploads certificate for a completed reservation via `CertificateService`.
