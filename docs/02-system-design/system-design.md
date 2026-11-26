# System Design
## Blood Donation Scheduling and Management System

## 1. Approved architecture

The application uses Laravel with MVC and a Service Layer.

### Request flow

1. Browser sends an HTTP request.
2. Laravel route resolves the endpoint.
3. Authentication and role middleware authorize the request.
4. Controller validates/coordinates the request.
5. A Service class performs multi-step business logic.
6. Eloquent Models interact with MySQL.
7. Controller returns a Blade view or redirect/response.

### Layer responsibilities

| Layer | Responsibility |
|---|---|
| Blade / frontend | Render forms, tables, navigation, and feedback |
| Routes | Map URLs and HTTP methods to controllers |
| Middleware / Policies | Authentication and authorization |
| Controllers | Handle HTTP requests and responses |
| Form Requests | Validate incoming request data |
| Services | Implement business workflows and domain rules |
| Eloquent Models | Represent records and relationships |
| Migrations | Define database schema |
| MySQL | Persist application data |

## 2. Roles and permissions

### Guest
- View public center directory.
- Search centers by city.
- Register as donor.
- Access login.

### Admin
- Manage cities.
- Manage blood bank centers and their BBC accounts.
- Manage donation types.
- List and search donors.
- View permitted administrative records.

### Donor
- Manage own profile.
- Browse centers and donation types.
- Create reservations.
- View own reservation history.
- Cancel eligible pending reservations.
- Download own certificates.

### BBC
- View today's reservations for its linked center.
- Search reservation numbers belonging to its center.
- View relevant donor details.
- Confirm pending donations.
- Upload certificates for completed reservations.

## 3. Suggested Laravel implementation structure

```text
app/
  Http/
    Controllers/
      Admin/
      Auth/
      BBC/
      Donor/
      Public/
    Middleware/
    Requests/
  Models/
    User.php
    Role.php
    City.php
    BloodBankCenter.php
    DonationType.php
    Reservation.php
    Certificate.php
  Policies/
  Services/
    EligibilityService.php
    ReservationService.php
    CertificateService.php
  Providers/

database/
  migrations/
  seeders/

resources/
  views/
    layouts/
    auth/
    admin/
    bbc/
    donor/
    public/

routes/
  web.php

storage/
  app/
    private/
      certificates/

tests/
  Feature/
  Unit/
```

## 4. Services

### EligibilityService
Responsibilities:
- Find the latest completed reservation for a donor and donation type.
- Read the configured minimum gap.
- Calculate the next eligible date.
- Determine whether the proposed scheduled date is valid.
- Return a structured result that the controller can display.

### ReservationService
Responsibilities:
- Recheck eligibility at the point of booking.
- Validate the appointment date.
- Generate a unique reservation number.
- Create the reservation in a database transaction.
- Cancel eligible pending reservations.
- Enforce allowed state transitions.

### CertificateService
Responsibilities:
- Verify reservation completion.
- Verify that the requesting BBC belongs to the reservation's center.
- Validate the uploaded file.
- Store the file using Laravel Storage.
- Save certificate metadata.
- Provide authorized download behavior.

## 5. Database connection and Singleton requirement

Laravel's database connection management is provided by its database manager and service container. The framework registers and resolves shared services through its container.

The project shall use Laravel's standard database configuration, Eloquent, and DB facade. Do not create a second raw PDO connection manager or bypass Laravel.

For the academic Singleton requirement:
- Explain the Singleton pattern in the study guide.
- Explain Laravel's shared DatabaseManager/service-container registration.
- If the course examiner explicitly requires a student-written Singleton class, implement a small, documented adapter/facade around Laravel's database manager and register it as a singleton in the service container. It must delegate to Laravel and must not independently open or manage PDO connections.
- Document why this preserves Laravel's connection lifecycle.

## 6. Security boundaries

- Every protected route must require authentication.
- Admin routes must require the admin role.
- Donor routes must require the donor role and ownership checks.
- BBC routes must require the BBC role and center ownership checks.
- A BBC must never search or act on a reservation belonging to another center.
- A donor must never access another donor's reservation or certificate.
- File downloads must pass through an authorized controller/service.

## 7. Transaction and concurrency handling

Reservation creation must:
1. Validate the request.
2. Start a database transaction.
3. Recheck eligibility using current committed data.
4. Generate a unique reservation number.
5. Insert the reservation.
6. Commit the transaction.
7. Return the reservation number.

The unique database constraint is the final protection against duplicate reservation numbers. Eligibility must be rechecked at submission time rather than trusted from an earlier page render.

## 8. Documentation convention

Each non-trivial class should have a class-level description. Public methods implementing business rules should have PHPDoc describing:
- Purpose.
- Parameters.
- Return value.
- Exceptions or failure cases.
- Related business rule.

Avoid comments that merely repeat the code.
