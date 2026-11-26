# 05 — All 12 System Flows Walked Through Line-by-Line

This guide traces **every single feature** in the Blood Donation Scheduling and Management System from the moment a user clicks in the browser, through routing, middleware, validation, policies, controllers, services, and Eloquent models, down to MySQL and back to the Blade HTML screen.

> **Tip:** Open **[`interactive-flow-explorer.html`](interactive-flow-explorer.html)** in Chrome/Edge alongside this document to click through any flow interactively!

---

## Table of Contents

- **Part 1 — Public & Authentication Flows**
  - [Flow 1: Public Center Directory & City Filter (`GET /`)](#flow-1-public-center-directory--city-filter-get-)
  - [Flow 2: Donor Self-Registration (`GET /register` & `POST /register`)](#flow-2-donor-self-registration-get-register--post-register)
  - [Flow 3: Unified Login, Role Redirect & Logout (`POST /login` & `POST /logout`)](#flow-3-unified-login-role-redirect--logout-post-login--post-logout)
- **Part 2 — Administrator Flows**
  - [Flow 4: City & Donation Type CRUD + Safe Deletion (`/admin/cities` & `/admin/donation-types`)](#flow-4-city--donation-type-crud--safe-deletion-admincities--admindonation-types)
  - [Flow 5: Create/Update/Delete Blood Bank Center + Linked BBC Login (`/admin/centers`)](#flow-5-createupdatedelete-blood-bank-center--linked-bbc-login-admincenters)
  - [Flow 6: Admin Donor Directory & Multi-Field Search (`GET /admin/donors`)](#flow-6-admin-donor-directory--multi-field-search-get-admindonors)
- **Part 3 — Donor Flows**
  - [Flow 7: Donor Profile Update & Live Eligibility Preview (`/donor/profile` & `/donor/donation-types`)](#flow-7-donor-profile-update--live-eligibility-preview-donorprofile--donordonation-types)
  - [Flow 8: Donor Books Appointment — Gap Rule & Transaction (`POST /donor/reservations`)](#flow-8-donor-books-appointment--gap-rule--transaction-post-donorreservations)
  - [Flow 9: Donor Views Receipt & Cancels Pending Reservation (`POST /donor/reservations/{reservation}/cancel`)](#flow-9-donor-views-receipt--cancels-pending-reservation-post-donorreservationsreservationcancel)
- **Part 4 — Blood Bank Center (BBC) & Certificate Flows**
  - [Flow 10: BBC Daily Schedule, Center-Scoped Search & Gap Inspection (`/bbc/reservations`)](#flow-10-bbc-daily-schedule-center-scoped-search--gap-inspection-bbcreservations)
  - [Flow 11: BBC Confirms Donation Completion (`POST /bbc/reservations/{reservation}/complete`)](#flow-11-bbc-confirms-donation-completion-post-bbcreservationsreservationcomplete)
  - [Flow 12: BBC Uploads Private Certificate & Donor Downloads It (`FR-10`)](#flow-12-bbc-uploads-private-certificate--donor-downloads-it-fr-10)
- **Bonus — Boot Flow: Singleton `DatabaseConnectionManager`**

---

# Part 1 — Public & Authentication Flows

## Flow 1: Public Center Directory & City Filter (`GET /`)

### 1. Frontend Trigger
- Visitor opens `http://127.0.0.1:8000/` or selects a city from the dropdown in [`resources/views/public/home.blade.php`](../../resources/views/public/home.blade.php) (`GET /?city_id=2`).

### 2. Route (`routes/web.php`, line 30)
```php
Route::get('/', [HomeController::class, 'index'])->name('public.home');
```
- **Line-by-line:** No `auth` middleware is attached, so guests and logged-in users alike can view the directory (`FR-01`). Calls `HomeController::index()`.

### 3. Controller (`app/Http/Controllers/Public/HomeController.php`, lines 19–37)
```php
public function index(Request $request): View
{
    $cities = City::orderBy('name')->get();
    $selectedCityId = $request->filled('city_id') ? (int) $request->query('city_id') : null;

    $centersQuery = BloodBankCenter::with('city')->orderBy('name');

    if ($selectedCityId !== null) {
        $centersQuery->where('city_id', $selectedCityId);
    }

    $centers = $centersQuery->paginate(10)->withQueryString();

    return view('public.home', [
        'cities' => $cities,
        'centers' => $centers,
        'selectedCityId' => $selectedCityId,
    ]);
}
```
- **Line 21:** `City::orderBy('name')->get()` runs `SELECT * FROM cities ORDER BY name ASC` to populate the filter dropdown.
- **Line 22:** `$request->filled('city_id')` checks if `?city_id=` was submitted and is non-empty, casting it to `(int)`.
- **Line 24:** `BloodBankCenter::with('city')` **eager-loads** each center's related `City` in a single batch query so Blade can print `$center->city->name` without running 10 extra SQL queries.
- **Lines 26–28:** If a city was chosen, appends `WHERE city_id = ?`.
- **Line 30:** `->paginate(10)->withQueryString()` fetches 10 centers per page and keeps `?city_id=...` attached when clicking Page 2, 3, etc.
- **Lines 32–36:** Renders [`resources/views/public/home.blade.php`](../../resources/views/public/home.blade.php) inside [`layouts/app.blade.php`](../../resources/views/layouts/app.blade.php).

---

## Flow 2: Donor Self-Registration (`GET /register` & `POST /register`)

### 1. Route & Middleware (`routes/web.php`, lines 34–36)
```php
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
```
- **`'guest'` middleware (`RedirectIfAuthenticated.php`):** If a logged-in user visits `/register`, it immediately redirects them to their own role dashboard instead of showing the registration form.
- **`GET /register`:** `RegisterController@create` loads `City::orderBy('name')->get()` and renders [`resources/views/auth/register.blade.php`](../../resources/views/auth/register.blade.php).

### 2. Form Validation (`app/Http/Requests/Auth/DonorRegistrationRequest.php`, lines 20–30)
When the user clicks **Register** (`POST /register`), Laravel runs `DonorRegistrationRequest::rules()` **before** entering the controller:
```php
return [
    'name' => ['required', 'string', 'max:255'],
    'city_id' => ['required', 'integer', 'exists:cities,id'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
    'phone' => ['required', 'string', 'max:20'],
    'national_id' => ['required', 'string', 'max:20', 'unique:users,national_id'],
    'password' => ['required', 'string', 'min:8', 'confirmed'],
];
```
- **`exists:cities,id`:** Verifies the submitted city ID actually exists in the `cities` table.
- **`unique:users,email` & `unique:users,national_id`:** Queries `users` to block duplicate emails or National IDs (`FR-06.2`).
- **`confirmed`:** Checks that `password` matches the `password_confirmation` input field.
- **If any rule fails:** Laravel automatically redirects back to `/register` with `$errors` and `old()` form inputs filled in.

### 3. Controller (`app/Http/Controllers/Auth/RegisterController.php`, lines 36–60)
```php
public function store(DonorRegistrationRequest $request): RedirectResponse
{
    $validated = $request->validated();
    $donorRole = Role::where('name', Role::NAME_DONOR)->firstOrFail();

    $donor = new User([
        'city_id' => $validated['city_id'],
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'phone' => $validated['phone'],
        'national_id' => $validated['national_id'],
    ]);

    // Assign role_id explicitly server-side to prevent privilege escalation
    $donor->role_id = $donorRole->id;
    $donor->save();

    Auth::login($donor);
    $request->session()->regenerate();

    return redirect()
        ->route('donor.dashboard')
        ->with('success', 'Your donor account has been created successfully.');
}
```
- **Line 39:** Looks up the `'donor'` row in the `roles` table.
- **Line 45:** `Hash::make(...)` hashes the plain password using bcrypt (`NFR-01`) — plain-text passwords are never stored.
- **Lines 50–52 (Key Security Point!):** In `app/Models/User.php`, `role_id` is intentionally **excluded** from `$fillable`. Even if a hacker added `role_id=1` (`admin`) to the HTML form, `new User([...])` ignores it, and line 51 forces `$donor->role_id = $donorRole->id` on the server! Then `$donor->save()` runs `INSERT INTO users ...`.
- **Lines 54–55:** Logs the new donor in immediately and calls `$request->session()->regenerate()` to generate a fresh session ID (preventing session-fixation attacks).
- **Lines 57–59:** Redirects to `/donor/dashboard` with a green flash banner.

---

## Flow 3: Unified Login, Role Redirect & Logout (`POST /login` & `POST /logout`)

### 1. Login Validation (`app/Http/Requests/Auth/LoginRequest.php`, lines 20–26)
- Checks `'email' => ['required', 'string', 'email']` and `'password' => ['required', 'string']`.

### 2. Login Controller (`app/Http/Controllers/Auth/LoginController.php`, lines 29–46)
```php
public function store(LoginRequest $request): RedirectResponse
{
    $credentials = $request->only('email', 'password');

    if (! Auth::attempt($credentials)) {
        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    $request->session()->regenerate();

    $dashboardRoute = RouteServiceProvider::dashboardRouteFor($request->user());

    return redirect()
        ->route($dashboardRoute)
        ->with('success', 'Welcome back, ' . $request->user()->name . '.');
}
```
- **Line 33 (`Auth::attempt($credentials)`):** Finds the user by `email` in `users` and compares the submitted password against the bcrypt hash in `users.password`. If wrong, returns to `/login` with a generic error (keeping only `email` filled in, never echoing the password).
- **Line 39:** Regenerates session ID upon login.
- **Line 41 (`RouteServiceProvider::dashboardRouteFor()`, lines 25–33):**
  ```php
  return match ($user?->role?->name) {
      Role::NAME_ADMIN => 'admin.dashboard',
      Role::NAME_DONOR => 'donor.dashboard',
      Role::NAME_BBC   => 'bbc.dashboard',
      default          => 'public.home',
  };
  ```
  Reads `$user->role->name` and sends Admins to `/admin/dashboard`, Donors to `/donor/dashboard`, and BBC staff to `/bbc/dashboard`!

### 3. Logout (`LoginController::destroy()`, lines 51–61)
```php
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect()->route('public.home')->with('status', 'You have been logged out.');
```
- Clears authentication, wipes server session data, rotates the `@csrf` token so old tabs cannot submit stale forms, and sends the user back to `/`.

---

# Part 2 — Administrator Flows

> **Every `/admin/*` route** (`routes/web.php`, lines 48–57) passes through `['auth', 'role:admin']`.
> In [`RoleMiddleware.php`](../../app/Http/Middleware/RoleMiddleware.php) (lines 22–38):
> - If not logged in -> redirects to `/login`.
> - Checks `$user->role?->name` against `'admin'`. If a Donor or BBC user visits `/admin/*`, line 34 executes `abort(403, 'You are not authorized to access this section.')`!

## Flow 4: City & Donation Type CRUD + Safe Deletion (`/admin/cities` & `/admin/donation-types`)

### 1. Listing & Searching (`Admin\CityController@index`, lines 17–33)
```php
$search = trim((string) $request->query('search', ''));
$citiesQuery = City::withCount(['users', 'bloodBankCenters'])->orderBy('name');
if ($search !== '') {
    $citiesQuery->where('name', 'like', '%' . $search . '%');
}
$cities = $citiesQuery->paginate(10)->withQueryString();
```
- **`withCount(['users', 'bloodBankCenters'])`:** Adds `users_count` and `blood_bank_centers_count` via SQL `COUNT(*)` subqueries so the Admin table displays how many donors and centers belong to each city.

### 2. Adding & Editing (`store` & `update`)
- **`CityRequest` (`app/Http/Requests/Admin/CityRequest.php`):** Enforces `Rule::unique('cities', 'name')->ignore($cityId)` so editing a city without changing its name doesn't trigger a duplicate error.
- **`DonationTypeRequest` (`app/Http/Requests/Admin/DonationTypeRequest.php`):** Validates unique `name`, `minimum_gap_days` (`integer`, `min:1`), and `medical_precautions`.

### 3. Restrictive Safe Deletion (`CityController@destroy` & `DonationTypeController@destroy`)
```php
// CityController.php, lines 68–81
public function destroy(City $city): RedirectResponse
{
    if ($city->users()->exists() || $city->bloodBankCenters()->exists()) {
        return redirect()
            ->route('admin.cities.index')
            ->with('error', 'Cannot delete this city because it is referenced by existing donors or blood bank centers.');
    }

    $city->delete();
    return redirect()->route('admin.cities.index')->with('success', 'City deleted successfully.');
}
```
- **Why two layers of protection?** First, PHP checks `exists()` and shows a friendly red Bootstrap alert banner (`FR-03.2`, `FR-05.4`). Second, even if someone bypassed PHP, MySQL's `restrictOnDelete()` foreign key blocks deleting referenced rows!

---

## Flow 5: Create/Update/Delete Blood Bank Center + Linked BBC Login (`/admin/centers`)

### 1. Validation (`StoreBloodBankCenterRequest.php`, lines 22–37)
- Validates center details (`name`, `city_id`, `address`, `contact_number`, `type` in `['government', 'private']`) **plus** the linked BBC login credentials (`bbc_email` unique in `users`, `bbc_password` min 8 chars + `confirmed`).

### 2. Atomic Creation in One Transaction (`Admin\BloodBankCenterController@store`, lines 63–93)
```php
$validated = $request->validated();
$bbcRole = Role::where('name', Role::NAME_BBC)->firstOrFail();

DB::transaction(function () use ($validated, $bbcRole) {
    $bbcUser = new User([
        'city_id' => null,
        'name' => $validated['name'],
        'email' => $validated['bbc_email'],
        'password' => Hash::make($validated['bbc_password']),
        'phone' => $validated['contact_number'],
        'national_id' => null,
    ]);
    $bbcUser->role_id = $bbcRole->id;
    $bbcUser->save();

    BloodBankCenter::create([
        'city_id' => $validated['city_id'],
        'user_id' => $bbcUser->id,
        'name' => $validated['name'],
        'address' => $validated['address'],
        'contact_number' => $validated['contact_number'],
        'type' => $validated['type'],
    ]);
});
```
- **Line 68 (`DB::transaction`):** Starts a MySQL transaction (`START TRANSACTION`).
- **Lines 69–78:** Inserts the BBC login account into `users` with hashed password, `role_id = bbc`, and `national_id = null` (since BBC staff accounts are organizations, not personal donors).
- **Lines 80–87:** Inserts the `blood_bank_centers` row pointing `user_id` to `$bbcUser->id` (enforced 1-to-1 by a `UNIQUE` index on `blood_bank_centers.user_id`).
- **If anything fails** on lines 80–87, MySQL automatically **rolls back** the `users` insert so you never get an orphan BBC user without a center!

### 3. Updating & Deleting (`update` & `destroy`, lines 118–173)
- **`update()`:** Inside `DB::transaction`, updates the center fields and syncs `$bbcUser->email`, `$bbcUser->name`, `$bbcUser->phone`, and hashes a new password **only if** `bbc_password` was typed (`if (! empty($validated['bbc_password']))`).
- **`destroy()`:** Blocks deletion if `$center->reservations()->exists()` (`FR-04.7`); otherwise deletes the center and its BBC user inside a transaction.

---

## Flow 6: Admin Donor Directory & Multi-Field Search (`GET /admin/donors`)

### Controller (`app/Http/Controllers/Admin/DonorController.php`, lines 17–53)
```php
$donorRoleId = Role::where('name', Role::NAME_DONOR)->value('id');

$donorsQuery = User::query()
    ->select(['id', 'role_id', 'city_id', 'name', 'email', 'phone', 'national_id', 'created_at'])
    ->where('role_id', $donorRoleId)
    ->with('city')
    ->withCount('reservations')
    ->orderByDesc('created_at');

if ($selectedCityId !== null) {
    $donorsQuery->where('city_id', $selectedCityId);
}

if ($search !== '') {
    $donorsQuery->where(function ($query) use ($search) {
        $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhere('phone', 'like', '%' . $search . '%')
            ->orWhere('national_id', 'like', '%' . $search . '%');
    });
}
```
- **Line 26 (`select([...])`):** Explicitly selects only display columns and never fetches `password` hashes into memory.
- **Lines 37–42 (Grouped `WHERE (...)` closure):** Wraps the four `LIKE` conditions inside parentheses in SQL:
  `WHERE role_id = 2 AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR national_id LIKE ?)`
  Without that inner `function ($query)` closure, SQL `OR` would accidentally return Admin/BBC accounts whose name matched `$search`!

---

# Part 3 — Donor Flows

> **Every `/donor/*` route** (`routes/web.php`, lines 60–80) is protected by `['auth', 'role:donor']`.

## Flow 7: Donor Profile Update & Live Eligibility Preview (`/donor/profile` & `/donor/donation-types`)

### Part A — Updating Own Profile (`Donor\ProfileController.php`, lines 28–48)
1. **`UpdateDonorProfileRequest`:** Validates `email` and `national_id` using `Rule::unique('users', ...)->ignore($this->user()->id)` so the donor can save changes to their phone or city while keeping their existing email and National ID.
2. **`ProfileController@update`:** Updates `$request->user()` directly (so a donor can only ever edit **their own** row, never passing a user ID in the URL). Only re-hashes `password` when the password field is non-empty.

### Part B — Viewing Donation Types + Next Eligible Date (`Donor\DonationTypeController.php`, lines 17–32)
```php
$donor = $request->user();
$donationTypes = DonationType::orderBy('name')->get();

$nextEligibleDates = [];
foreach ($donationTypes as $type) {
    $nextEligibleDates[$type->id] = $eligibilityService->getNextEligibleDate($donor, $type);
}
```
- Calls `EligibilityService::getNextEligibleDate($donor, $type)` (`app/Services/EligibilityService.php`, lines 20–32):
  1. Queries the donor's most recent `Reservation` where `donation_type_id = $type->id`, `status = 'completed'`, and `completed_at IS NOT NULL`.
  2. If `null` (first-time donor for this type) -> returns `null` -> Blade shows a green **"Eligible Today"** badge.
  3. Otherwise -> takes `completed_at->startOfDay()->addDays($type->minimum_gap_days)` -> Blade shows either **"Eligible Today"** (if `<= today`) or **"Next Eligible: YYYY-MM-DD"**.

---

## Flow 8: Donor Books Appointment — Gap Rule & Transaction (`POST /donor/reservations`)

This is the **#1 most important flow** in your project (`FR-07`, `FR-08`).

### 1. Showing the Booking Form (`Donor\ReservationController@create`, lines 53–72)
- Loads all `BloodBankCenter`s and `DonationType`s, calculates `$nextEligibleDates` per type, sets `$minDate = today`, and pre-selects `?center_id=` or `?donation_type_id=` if the donor clicked "Book Here" from the Centers or Types page.

### 2. Form Validation (`StoreReservationRequest.php`, lines 21–28)
- Checks `'center_id' => ['required', 'integer', 'exists:blood_bank_centers,id']`, `'donation_type_id' => ['required', 'integer', 'exists:donation_types,id']`, and `'scheduled_date' => ['required', 'date_format:Y-m-d']`.

### 3. Controller (`Donor\ReservationController@store`, lines 77–90)
```php
public function store(StoreReservationRequest $request): RedirectResponse
{
    $reservation = $this->reservationService->createReservation(
        $request->user(),
        $request->validated()
    );

    return redirect()
        ->route('donor.reservations.show', $reservation)
        ->with('success', 'Appointment booked successfully. Your reservation number is ' . $reservation->reservation_number . '.');
}
```

### 4. Service Transaction (`ReservationService::createReservation`, lines 34–67)
```php
public function createReservation(User $donor, array $data): Reservation
{
    if (! $donor->isDonor()) {
        throw new AuthorizationException('Only registered donors can book appointments.');
    }

    return DB::transaction(function () use ($donor, $data) {
        $center = BloodBankCenter::findOrFail($data['center_id']);
        $donationType = DonationType::findOrFail($data['donation_type_id']);
        $scheduledDate = Carbon::parse($data['scheduled_date'])->startOfDay();

        $eligibility = $this->eligibilityService->checkEligibility(
            $donor,
            $donationType,
            $scheduledDate
        );

        if (! $eligibility['eligible']) {
            throw ValidationException::withMessages([
                'scheduled_date' => $eligibility['message'],
            ]);
        }

        return Reservation::create([
            'donor_id' => $donor->id,
            'center_id' => $center->id,
            'donation_type_id' => $donationType->id,
            'reservation_number' => $this->generateUniqueReservationNumber(),
            'scheduled_date' => $scheduledDate->toDateString(),
            'status' => Reservation::STATUS_PENDING,
            'completed_at' => null,
        ]);
    });
}
```
- **Line 40 (`DB::transaction`):** Wraps the eligibility recheck, unique number generation, and row insert inside one atomic MySQL transaction (`NFR-03`).
- **Lines 45–55 (`EligibilityService::checkEligibility`, lines 39–87):**
  1. Rejects past dates (`if ($selectedDate->lt(Carbon::today()))`).
  2. Calls `findLatestCompletedReservation()` (`WHERE donor_id = ? AND donation_type_id = ? AND status = 'completed' AND completed_at IS NOT NULL ORDER BY completed_at DESC LIMIT 1`). Notice `pending` and `cancelled` rows are completely ignored (`FR-08.2`)!
  3. If a prior completed donation exists, computes `$nextEligibleDate = $completionDate->copy()->addDays($donationType->minimum_gap_days)`.
  4. If `$selectedDate->lt($nextEligibleDate)`, returns `'eligible' => false` -> `ReservationService` throws `ValidationException::withMessages(...)`, rolling back the transaction and redirecting back to the booking form with the exact date message!
- **Line 61 (`generateUniqueReservationNumber`, lines 139–146):**
  ```php
  do {
      $reservationNumber = 'BD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8));
  } while (Reservation::where('reservation_number', $reservationNumber)->exists());
  ```
  Generates a non-guessable code like `BD-20261127-K9F4M2X8` and loops if a collision ever occurs, backed by MySQL's `UNIQUE` index (`BR-05`).
- **Unlimited Capacity (`BR-02`):** Notice there is intentionally **no** daily slot limit check — any number of eligible donors can book on the same date.

---

## Flow 9: Donor Views Receipt & Cancels Pending Reservation (`POST /donor/reservations/{reservation}/cancel`)

### 1. Ownership Policy Check (`Donor\ReservationController@cancel`, lines 109–118)
```php
public function cancel(Request $request, Reservation $reservation): RedirectResponse
{
    $this->authorize('cancel', $reservation);

    $this->reservationService->cancelReservation($reservation, $request->user());

    return redirect()
        ->route('donor.reservations.show', $reservation)
        ->with('success', 'Your pending reservation has been cancelled.');
}
```
- **Line 111 (`$this->authorize('cancel', $reservation)`):** Calls `ReservationPolicy::cancel()` (`app/Policies/ReservationPolicy.php`, line 37):
  `return $user->isDonor() && (int) $reservation->donor_id === (int) $user->id;`
  If Donor #1 tries posting to `/donor/reservations/99/cancel` (owned by Donor #2), Laravel stops immediately with **`403 Forbidden`**!

### 2. State Transition Check (`ReservationService::cancelReservation`, lines 75–91)
```php
if ($reservation->status !== Reservation::STATUS_PENDING) {
    throw ValidationException::withMessages([
        'status' => 'Only pending reservations can be cancelled.',
    ]);
}

$reservation->status = Reservation::STATUS_CANCELLED;
$reservation->save();
```
- Ensures `completed` or already-`cancelled` reservations can never be cancelled (`BR-08`). Updates `status = 'cancelled'` instead of deleting the row so history is preserved!

---

# Part 4 — Blood Bank Center (BBC) & Certificate Flows

> **Every `/bbc/*` route** (`routes/web.php`, lines 83–93) is protected by `['auth', 'role:bbc']`.

## Flow 10: BBC Daily Schedule, Center-Scoped Search & Gap Inspection (`/bbc/reservations`)

### 1. Today's Schedule & Reservation Search (`BBC\ReservationController@index`, lines 35–67)
```php
$center = $request->user()->bloodBankCenter;
if (! $center) {
    abort(403, 'No Blood Bank Center is linked to your account.');
}

$today = now()->toDateString();
$reservationNumber = trim((string) $request->query('reservation_number', ''));

$query = Reservation::where('center_id', $center->id)
    ->with(['donor.city', 'donationType', 'certificate']);

if ($reservationNumber !== '') {
    $query->where('reservation_number', $reservationNumber);
} else {
    $query->whereDate('scheduled_date', $today);
}
```
- **Line 46 (`where('center_id', $center->id)`):** Always filters by the logged-in BBC's own center first (`FR-09.4`, `BR-09`). Even if Cairo BBC types an Alexandria reservation number into the search bar, `where('center_id', $cairo->id)` guarantees zero rows are leaked!
- **Lines 49–53:** When no search query is entered, shows **today's** appointments (`whereDate('scheduled_date', $today)`). When a `BD-...` number is searched, finds that reservation at this center regardless of date.

### 2. Inspecting a Reservation & Detecting Gap Violations (`BBC\ReservationController@show`, lines 72–92)
```php
$this->authorize('view', $reservation);

$reservation->load(['donor.city', 'donationType', 'certificate', 'center.city']);

$completionEligibility = $this->eligibilityService->checkEligibility(
    $reservation->donor,
    $reservation->donationType,
    now()
);

$isBlockedByGap = $reservation->status === Reservation::STATUS_PENDING
    && ! $completionEligibility['eligible'];
```
- **Line 74 (`ReservationPolicy::view`):** Returns `403 Forbidden` if another center's BBC changes the ID in `/bbc/reservations/{id}`.
- **Lines 78–85 (Double-Booking Gap Detection!):** Suppose a donor pre-booked two `Whole Blood` appointments (one at Cairo BBC, one at Alexandria BBC) while they had zero completed donations. After Cairo BBC marks the first one `completed`, when Alexandria BBC opens the second reservation, `checkEligibility(..., now())` returns `'eligible' => false` -> `$isBlockedByGap` becomes `true` -> [`resources/views/bbc/reservations/show.blade.php`](../../resources/views/bbc/reservations/show.blade.php) displays a red **"Donation Gap Violation — Completion Blocked"** warning and disables the Confirm button!

---

## Flow 11: BBC Confirms Donation Completion (`POST /bbc/reservations/{reservation}/complete`)

### 1. Controller & Policy (`BBC\ReservationController@complete`, lines 97–106)
- `$this->authorize('complete', $reservation)` runs `ReservationPolicy::complete()` (`$reservation->center_id === $user->bloodBankCenter?->id`).
- Calls `$this->reservationService->completeReservation($reservation, $request->user())`.

### 2. Service Enforcement (`ReservationService::completeReservation`, lines 101–134)
```php
if ($reservation->status !== Reservation::STATUS_PENDING) {
    throw ValidationException::withMessages([
        'status' => 'Only pending reservations can be confirmed as completed.',
    ]);
}

$reservation->loadMissing(['donor', 'donationType']);

$eligibility = $this->eligibilityService->checkEligibility(
    $reservation->donor,
    $reservation->donationType,
    now()
);

if (! $eligibility['eligible']) {
    throw ValidationException::withMessages([
        'status' => 'Cannot confirm completion: ' . $eligibility['message'],
    ]);
}

$reservation->status = Reservation::STATUS_COMPLETED;
$reservation->completed_at = now();
$reservation->save();
```
- **Line 109:** Rejects duplicate completion or completing a `cancelled` reservation (`BR-08`).
- **Lines 117–127:** Re-enforces the minimum donation gap **server-side** at the exact moment of completion (never trusting UI button disabling alone!).
- **Lines 129–131:** Sets `status = 'completed'` and records `completed_at = now()` (`BR-07`), which becomes the starting timestamp for all future gap checks of this donation type!

---

## Flow 12: BBC Uploads Private Certificate & Donor Downloads It (`FR-10`)

### Part A — BBC Uploads Certificate (`POST /bbc/reservations/{reservation}/certificate`)
1. **File Validation (`UploadCertificateRequest.php`, line 23):**
   `'certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']`
   - Inspects actual file MIME type (blocking `.exe` or `.php` scripts even if renamed!) and enforces `<= 5120 KB` (`5 MB`).
2. **Ownership Check (`BBC\CertificateController@store`, line 25):**
   `$this->authorize('uploadCertificate', $reservation)` ensures only the reservation's linked BBC can upload.
3. **Private Disk Storage (`CertificateService::uploadCertificate`, lines 25–58):**
   ```php
   if ($reservation->status !== Reservation::STATUS_COMPLETED) {
       throw ValidationException::withMessages([
           'certificate' => 'A certificate can only be uploaded after the reservation is marked as completed.',
       ]);
   }

   if ($reservation->certificate()->exists()) {
       throw ValidationException::withMessages([
           'certificate' => 'A certificate has already been uploaded for this reservation.',
       ]);
   }

   $storedPath = $file->store('certificates', 'private');

   return Certificate::create([
       'reservation_id' => $reservation->id,
       'uploaded_by' => $bbcUser->id,
       'file_path' => $storedPath,
       'original_filename' => $file->getClientOriginalName(),
       'uploaded_at' => now(),
   ]);
   ```
   - Checks `status === 'completed'` (`BR-10`) and 1-certificate-per-reservation (`FR-10.1`).
   - `$file->store('certificates', 'private')` writes the file with a randomized name inside `storage/app/private/certificates/` (outside `public/`, so no direct URL exists!).
   - Saves metadata (`file_path`, `original_filename`, `uploaded_by`, `uploaded_at`) in MySQL's `certificates` table.

### Part B — Donor Lists & Downloads Certificate (`GET /donor/certificates/{certificate}/download`)
1. **Listing (`Donor\CertificateController@index`, lines 32–39):**
   Uses `Certificate::whereHas('reservation', fn ($q) => $q->where('donor_id', $donor->id))` so a donor only sees certificates tied to their own completed reservations.
2. **Authorized Download (`Donor\CertificateController@download` -> `CertificateService::downloadCertificate`):**
   - `$this->authorize('download', $certificate)` runs `CertificatePolicy::download()` (`$certificate->reservation->donor_id === $user->id`). Any other donor receives **`403 Forbidden`** (`FR-10.5`).
   - `Storage::disk('private')->exists($certificate->file_path)` checks the file is on disk (else `404`).
   - `Storage::disk('private')->download($certificate->file_path, $certificate->original_filename)` streams the file to the donor's browser under its friendly original filename!

---

# Bonus — Boot Flow: Singleton `DatabaseConnectionManager`

On every request, before any controller runs, Laravel boots [`app/Providers/AppServiceProvider.php`](../../app/Providers/AppServiceProvider.php) (lines 26–28):
```php
$this->app->singleton(DatabaseConnectionManager::class, function ($app) {
    return new DatabaseConnectionManager($app->make(DatabaseManager::class));
});
```
- **`$this->app->singleton(...)`:** Guarantees that no matter how many times `app(DatabaseConnectionManager::class)` is requested during an HTTP cycle, Laravel builds **one** shared instance and reuses it.
- **Delegation (`app/Services/DatabaseConnectionManager.php`, lines 33–36):** `$this->databaseManager->connection($name)` delegates directly to Laravel's own singleton `DatabaseManager`, so Eloquent models, migrations, and `DB::transaction()` all share the exact same underlying MySQL connection!
