# MVC and Code Conventions

## 1. Naming
- Models: singular PascalCase (`DonationType`).
- Controllers: descriptive PascalCase ending in `Controller`.
- Services: descriptive PascalCase ending in `Service`.
- Database tables: plural snake_case.
- Columns and methods: snake_case for database columns; camelCase for PHP methods/properties following Laravel conventions.
- Routes: named routes using clear resource/action names.

## 2. Thin controllers
Controllers should:
- Receive HTTP requests.
- Invoke Form Request validation.
- Call the appropriate service for multi-step business logic.
- Return views, redirects, or responses.

Controllers should not contain large eligibility algorithms, file-storage workflows, or complex multi-query transactions.

## 3. Models
Models should define:
- Fillable/guarded attributes carefully.
- Relationships.
- Casts.
- Small model-level query scopes where appropriate.

Do not put the whole application workflow inside Eloquent model methods.

## 4. Services
Use services for reusable business workflows:
- EligibilityService
- ReservationService
- CertificateService

Services should remain reusable and should not depend on HTTP request objects.

## 5. Validation
Use Laravel Form Request classes for non-trivial validation. Validate:
- Existence of selected city, center, and donation type.
- Future appointment date.
- Unique donor email and national ID.
- Allowed center type and reservation status.
- Certificate MIME type and size.
- Ownership and role separately from simple field validation.

## 6. Authorization
Use role middleware for role-level route access and policies/gates for record-level authorization.
A role check alone is not enough: BBC users must be restricted to their own center's records, and donors to their own records.

## 7. Database operations
- Use Eloquent for standard CRUD.
- Use DB transactions for multi-step writes.
- Use foreign keys and unique indexes as final integrity enforcement.
- Avoid raw SQL unless there is a clear reason and it is parameterized.
- Do not delete historical records with cascading foreign keys.
