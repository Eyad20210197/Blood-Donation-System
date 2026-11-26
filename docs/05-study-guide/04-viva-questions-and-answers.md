# 04 — University Viva Questions & Ready-to-Speak Answers

Practice reading these short, natural answers out loud before your project discussion.

---

### Architecture & OOP

**Q1. What is MVC, and why did you use it?**
> **Answer:** MVC stands for Model–View–Controller. Models (`app/Models`) manage database tables and relationships, Views (`resources/views`) render the Bootstrap HTML pages, and Controllers (`app/Http/Controllers`) handle incoming HTTP requests and return responses. Separating them keeps the code organized so UI changes never break database logic.

**Q2. Why did you add a Service Layer (`app/Services`) on top of MVC?**
> **Answer:** If we put complex business rules—like donation-gap math, reservation number generation, and private certificate storage—inside Controllers, the Controllers become bloated and we would duplicate logic between Donor and BBC pages. Putting those rules inside `EligibilityService`, `ReservationService`, and `CertificateService` keeps Controllers thin and lets multiple controllers share the exact same business logic.

**Q3. Explain Encapsulation, Inheritance, Polymorphism, and Abstraction using examples from your project.**
> **Answer:**
> - **Encapsulation:** In `User.php`, `$fillable` hides `role_id` from mass assignment so users cannot make themselves admins, and `$hidden` hides `password`.
> - **Inheritance:** Models extend Eloquent `Model`, controllers extend `Controller`, and validation classes extend `FormRequest`.
> - **Polymorphism:** Laravel treats all `FormRequest` subclasses through the same validation contract, and `DatabaseConnectionManager::connection()` returns `ConnectionInterface`.
> - **Abstraction:** `ReservationController` calls `$reservationService->createReservation(...)` without needing to know the internal transaction or date-calculation steps.

**Q4. Why did all three roles (`admin`, `donor`, `bbc`) share one `users` table instead of three login tables?**
> **Answer:** All three actors log in with an email and hashed password. Sharing one `users` table linked to a `roles` table avoids duplicating authentication code, lets one unified `/login` page authenticate everyone, and links BBC accounts cleanly to `blood_bank_centers.user_id`.

**Q5. How did you satisfy the Singleton Pattern requirement for database connections?**
> **Answer:** Laravel already registers `DatabaseManager` as a shared singleton inside its Service Container so every Eloquent query shares one MySQL connection per request. We also created `DatabaseConnectionManager` registered with `$this->app->singleton(...)` in `AppServiceProvider` that delegates directly to Laravel's `DatabaseManager` rather than opening a second raw PDO connection.

---

### Database, Migrations & Integrity

**Q6. What is a Laravel Migration, and why use migrations instead of creating tables manually in phpMyAdmin?**
> **Answer:** Migrations are PHP files in `database/migrations/` that define every table, column, index, and foreign key in code. Any teammate or examiner can run `php artisan migrate:fresh --seed` to recreate the exact database structure in seconds.

**Q7. What is Eloquent ORM?**
> **Answer:** ORM stands for Object-Relational Mapping. Eloquent maps each MySQL table (like `reservations`) to a PHP class (`Reservation`) and maps rows to objects, letting us navigate foreign keys cleanly like `$reservation->donor->name` while using parameterized queries that prevent SQL injection.

**Q8. Why did you use `restrictOnDelete()` instead of `cascadeOnDelete()` on foreign keys?**
> **Answer:** Medical appointment and certificate history should never be accidentally wiped out. If someone tries to delete a city, center, or donation type that has existing reservations, `RESTRICT` (plus our controller checks) blocks the deletion and preserves historical records.

**Q9. Why is `national_id` both `nullable` and `unique` on the `users` table?**
> **Answer:** Donors are required to enter a unique National ID during registration, whereas Admin and BBC staff accounts do not have a personal donor National ID (`NULL`). MySQL allows multiple `NULL` rows in a `UNIQUE` index while still guaranteeing no two donors can register the same National ID.

**Q10. What is a Database Transaction (`DB::transaction`), and where did you use it?**
> **Answer:** A transaction groups multiple SQL writes together so either **all** of them succeed (`COMMIT`) or **all** of them roll back (`ROLLBACK`) if an error occurs. We used it when Admin creates a Blood Bank Center + its BBC `User` account together, and inside `ReservationService::createReservation()`.

---

### Eligibility, Booking & State Transitions

**Q11. How is the minimum donation gap calculated?**
> **Answer:** In `EligibilityService`, we query the donor's most recent `completed` reservation for the **same donation type**, take the date of `completed_at`, and add `donation_types.minimum_gap_days`. The chosen `scheduled_date` must be greater than or equal to that `next_eligible_date`, and must not be in the past.

**Q12. Why do `pending` and `cancelled` reservations NOT count toward the donation gap?**
> **Answer:** Because neither a `pending` appointment nor a `cancelled` appointment means blood was actually drawn. Counting them would falsely lock a donor out for 56 days even if they cancelled or hadn't donated yet.

**Q13. Why do you store `completed_at` separately from `scheduled_date`?**
> **Answer:** `scheduled_date` is only when the appointment was planned, whereas `completed_at` records the exact timestamp when the BBC confirmed the donation actually took place. Medical recovery intervals must be measured from the actual donation date (`completed_at`).

**Q14. What happens if a donor books two `pending` Whole Blood appointments at two different BBCs (e.g., Cairo and Alexandria), completes the first at Cairo, and then visits Alexandria?**
> **Answer:** While both are `pending`, no blood has been drawn yet. As soon as Cairo BBC confirms the first donation (`status = completed`, `completed_at = now()`), Alexandria BBC's reservation page immediately detects the gap violation via `EligibilityService`, shows a red violation banner, disables the **Confirm Completion** button, and `ReservationService::completeReservation()` also blocks completion on the server!

**Q15. How is the reservation number generated and kept unique?**
> **Answer:** `ReservationService` generates a non-sequential code formatted like `BD-YYYYMMDD-XXXXXXXX` using `Str::upper(Str::random(8))` inside a `do ... while` check against existing numbers, backed by a `UNIQUE` index on `reservations.reservation_number` in MySQL.

**Q16. How does the system handle appointment capacity?**
> **Answer:** By business rule `BR-02`, appointment capacity is unlimited—there is no daily slot counter or capacity decrement when creating reservations.

**Q17. What are the allowed reservation state transitions?**
> **Answer:** A new reservation starts as `pending`. From `pending`, it can transition to `completed` (by the linked BBC) or `cancelled` (by the owning donor). Both `completed` and `cancelled` are terminal states—you can never cancel a completed reservation or complete a cancelled one.

---

### Security, Middleware, Policies & Certificates

**Q18. What is the difference between Authentication and Authorization?**
> **Answer:** **Authentication** verifies *who* the user is (`LoginController` checking email + bcrypt password). **Authorization** verifies *what* that logged-in user is allowed to access (`RoleMiddleware` checking their role, and `ReservationPolicy` / `CertificatePolicy` checking record ownership).

**Q19. How do you prevent a Donor from viewing another Donor's reservation or certificate by changing the ID in the URL?**
> **Answer:** Every reservation and certificate controller action calls `$this->authorize(...)`, which runs `ReservationPolicy` or `CertificatePolicy`. Those policies verify `$reservation->donor_id === $user->id`. If Donor A changes the URL ID to Donor B's record, Laravel immediately returns `403 Forbidden`.

**Q20. How do you ensure a BBC user can only access its own center's reservations?**
> **Answer:** Each BBC user is linked to one center via `blood_bank_centers.user_id`. Both the daily schedule and reservation-number search always filter by `where('center_id', $center->id)`, and `ReservationPolicy` blocks direct URL access to any reservation belonging to another center with `403 Forbidden`.

**Q21. Why are certificate files stored in `storage/app/private/certificates` instead of `public/`, and why store metadata in MySQL?**
> **Answer:** Files inside `public/` can be downloaded by anyone with the link without logging in. Storing files on the `private` disk keeps them outside the public web root so downloads must pass through `Donor\CertificateController::download()` and `CertificatePolicy`. Storing metadata (`original_filename`, `file_path`, `uploaded_by`, `uploaded_at`) in MySQL keeps the database fast while keeping binary PDFs/images on disk.

**Q22. How do you validate uploaded certificates?**
> **Answer:** `UploadCertificateRequest` validates `['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']` (allowing only PDF/JPG/PNG up to 5 MB), and `CertificateService` verifies that the reservation is `completed`, belongs to the BBC's center, and does not already have a certificate (`unique` `reservation_id`).
