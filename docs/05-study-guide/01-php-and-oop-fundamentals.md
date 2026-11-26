# 01 — PHP Fundamentals, OOP Concepts & Design Patterns

This guide is written specifically if you have **never used PHP before** (coming from JavaScript, Python, Java, or C++). Every example below comes directly from this project.

---

## 1. PHP Syntax in 5 Minutes

| Concept | JavaScript / Java | PHP (Used in Our Project) | Meaning |
|---|---|---|---|
| Start of file |*(none)* | `<?php` | Tells the server PHP code starts here. |
| Variables | `let donor = ...` | `$donor = ...;` | Every variable name in PHP starts with `$`. |
| Object property / method | `donor.name` / `donor.save()` | `$donor->name` / `$donor->save()` | Single arrow `->` accesses an object's property or method. |
| Null-safe property | `user?.role?.name` | `$user?->role?->name` | Returns `null` safely instead of crashing if `role` is null. |
| Static method / constant | `Role.NAME_DONOR` | `Role::NAME_DONOR` / `City::orderBy('name')` | Double colon `::` calls a class constant or static method. |
| String concatenation | `"BD-" + date` | `'BD-' . $date` | A dot `.` joins two strings together in PHP! |
| Key-value array (map) | `{ name: "Cairo" }` | `['name' => 'Cairo']` | Double arrow `=>` pairs a key with its value inside `[...]`. |
| Constructor | `constructor(...)` | `public function __construct(...)` | Runs automatically when an object is created. |

---

## 2. The Four Pillars of Object-Oriented Programming (OOP) in Our Project

### 1. Encapsulation
- **Definition:** Protecting an object's internal data and controlling how outside code reads or modifies it using `private` / `protected` visibility and controlled methods.
- **Where we used it:**
  - In `app/Models/User.php`: `protected $fillable` lists safe columns while **excluding `role_id`** so nobody can make themselves an `admin` by submitting `role_id=1` in a form. Also `protected $hidden = ['password']` hides password hashes when converting a `User` to an array/JSON.
  - In `app/Services/EligibilityService.php`: `private function findLatestCompletedReservation(...)` hides the internal SQL query details while exposing clean `public` methods (`checkEligibility` and `getNextEligibleDate`).

### 2. Inheritance
- **Definition:** A child class (`extends`) reuses properties and methods from a parent class without rewriting them.
- **Where we used it:**
  - Every Eloquent model (`City`, `BloodBankCenter`, `DonationType`, `Reservation`, `Certificate`, `Role`) `extends Model`, inheriting database methods like `create()`, `update()`, `delete()`, and `where()`.
  - Every controller (`ReservationController`, `CityController`, etc.) `extends Controller`, inheriting `$this->authorize(...)` for policy checks.
  - Every validation class (`DonorRegistrationRequest`, `UploadCertificateRequest`, etc.) `extends FormRequest`.
  - **Important viva note:** We did **not** create `Admin extends User` or `Donor extends User` subclasses; instead, all users share one `User` model + `roles` table (`role_id`), which is cleaner in relational databases and Laravel authentication.

### 3. Polymorphism
- **Definition:** Different classes share a common parent type or interface (`ConnectionInterface`, `Model`, `FormRequest`) and can be used interchangeably through that contract.
- **Where we used it:**
  - `DatabaseConnectionManager::connection()` returns `Illuminate\Database\ConnectionInterface` regardless of the underlying database driver.
  - Laravel's router invokes any `FormRequest` subclass polymorphically by calling its `authorize()` and `rules()` methods before running the controller.

### 4. Abstraction
- **Definition:** Exposing **what** an operation does while hiding **how** it works internally.
- **Where we used it:**
  - In `Donor\ReservationController::store()`, the controller simply calls:
    `$this->reservationService->createReservation($request->user(), $request->validated());`
    The controller does not need to know how transactions, reservation numbers, or eligibility dates are computed.

---

## 3. Design Patterns Used in This Project

### 1. MVC (Model – View – Controller)
- **Model (`app/Models/`):** Represents MySQL tables and relationships (`User`, `Reservation`, `BloodBankCenter`, etc.).
- **View (`resources/views/`):** Renders HTML + Bootstrap 5 interfaces using Blade templates (`.blade.php`).
- **Controller (`app/Http/Controllers/`):** Receives the HTTP request, validates input, calls a Service or Model, and returns a View or Redirect.

### 2. Service Layer Pattern (`app/Services/`)
- **Problem it solves:** Putting 50 lines of date math, transaction logic, and file storage directly inside Controllers makes Controllers bloated ("fat controllers") and impossible to reuse across Donor and BBC screens.
- **How we used it:**
  - `EligibilityService` is reused in **three** places: Donor's Donation Types page, Donor's Booking submission, and BBC's Completion confirmation!
  - `ReservationService` centralizes creating, cancelling, and completing reservations.
  - `CertificateService` centralizes private file storage and authorized donor downloads.

### 3. Dependency Injection (DI)
- **Definition:** Instead of a class creating its own dependencies using `new`, Laravel's **Service Container** automatically injects needed objects into `__construct(...)`.
- **Example (`app/Services/ReservationService.php`):**
  ```php
  public function __construct(EligibilityService $eligibilityService)
  {
      $this->eligibilityService = $eligibilityService;
  }
  ```

### 4. Singleton Pattern for Database Connection Management (`DatabaseConnectionManager`)
- **Academic Requirement:** Ensure only **one shared database connection manager** exists per request rather than opening a brand-new MySQL connection on every query.
- **How Laravel & Our Project Do This Properly:**
  1. Internally, Laravel registers `Illuminate\Database\DatabaseManager` (`db`) as a **shared singleton** in its Service Container—so every Eloquent model (`User::...`, `Reservation::...`) and `DB::transaction(...)` shares the exact same MySQL connection automatically.
  2. To make this pattern **explicit and visible** for your viva, we also created `app/Services/DatabaseConnectionManager.php` and registered it with `$this->app->singleton(...)` inside `app/Providers/AppServiceProvider.php`.
  3. Crucially, `DatabaseConnectionManager` **delegates** to Laravel's `DatabaseManager` instead of opening a second raw `new PDO(...)` connection—preserving Laravel's migrations, Eloquent ORM, and transactions!
