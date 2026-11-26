# Database Architecture and Schema

**Database:** MySQL  
**Data access:** Laravel Eloquent ORM  
**Model:** Relational database

## 1. Entity overview

| Table | Purpose |
|---|---|
| roles | Defines admin, donor, and BBC roles |
| users | Shared authentication and user profile records |
| cities | Administrator-managed city list |
| blood_bank_centers | Center information and linked BBC account |
| donation_types | Donation categories, minimum gap, precautions |
| reservations | One scheduled donation session per record |
| certificates | Certificate metadata linked to completed reservation |

## 2. Tables

### roles

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(50) | Unique, not null |
| created_at | TIMESTAMP | Laravel timestamp |
| updated_at | TIMESTAMP | Laravel timestamp |

Seed values: `admin`, `donor`, `bbc`.

### users

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| role_id | BIGINT UNSIGNED | FK → roles.id |
| city_id | BIGINT UNSIGNED | Nullable FK → cities.id |
| name | VARCHAR(255) | Not null |
| email | VARCHAR(255) | Unique, not null |
| password | VARCHAR(255) | Not null, hashed |
| phone | VARCHAR(20) | Not null |
| national_id | VARCHAR(20) | Nullable, unique |
| created_at | TIMESTAMP | Laravel timestamp |
| updated_at | TIMESTAMP | Laravel timestamp |

National ID is required by donor registration but nullable for admin/BBC accounts. MySQL permits multiple NULL values in a unique index.

### cities

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(100) | Unique, not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### blood_bank_centers

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| city_id | BIGINT UNSIGNED | FK → cities.id |
| user_id | BIGINT UNSIGNED | Unique FK → users.id |
| name | VARCHAR(255) | Not null |
| address | TEXT | Not null |
| contact_number | VARCHAR(20) | Not null |
| type | ENUM('government','private') | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

The unique `user_id` means one BBC login account is linked to at most one center. Every center must have one BBC account.

### donation_types

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| name | VARCHAR(100) | Unique, not null |
| minimum_gap_days | INT UNSIGNED | Not null |
| medical_precautions | TEXT | Not null |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### reservations

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| donor_id | BIGINT UNSIGNED | FK → users.id |
| center_id | BIGINT UNSIGNED | FK → blood_bank_centers.id |
| donation_type_id | BIGINT UNSIGNED | FK → donation_types.id |
| reservation_number | VARCHAR(30) | Unique, not null |
| scheduled_date | DATE | Not null |
| status | ENUM('pending','completed','cancelled') | Not null, default pending |
| completed_at | DATETIME | Nullable |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

`completed_at` is set by the BBC when confirming donation completion. Eligibility calculations use this timestamp, not merely the scheduled date.

### certificates

| Column | Type | Rules |
|---|---|---|
| id | BIGINT UNSIGNED | Primary key |
| reservation_id | BIGINT UNSIGNED | Unique FK → reservations.id |
| uploaded_by | BIGINT UNSIGNED | FK → users.id |
| file_path | VARCHAR(255) | Not null |
| original_filename | VARCHAR(255) | Not null |
| uploaded_at | DATETIME | Not null |

The certificate file itself is stored using Laravel Storage. The database stores metadata and the storage path.

## 3. Relationships

- Role has many Users.
- City has many Donor Users.
- City has many BloodBankCenters.
- User may have one BloodBankCenter profile when the user has the BBC role.
- Donor User has many Reservations.
- BloodBankCenter has many Reservations.
- DonationType has many Reservations.
- Reservation has zero or one Certificate.
- User (BBC uploader) has many uploaded Certificates.

## 4. Indexes and constraints

Required:
- Unique index on `roles.name`.
- Unique index on `cities.name`.
- Unique index on `users.email`.
- Unique index on `users.national_id` (nullable for non-donors).
- Unique index on `blood_bank_centers.user_id`.
- Unique index on `donation_types.name`.
- Unique index on `reservations.reservation_number`.
- Unique index on `certificates.reservation_id`.
- Index on `reservations(donor_id, donation_type_id, status, completed_at)`.
- Index on `reservations(center_id, scheduled_date, status)`.
- Index on `blood_bank_centers(city_id)`.

Foreign keys should use restrictive deletion behavior for referenced historical records. Do not cascade-delete donation history or certificates when a user, center, or donation type is removed.

## 5. Eligibility rule

For a donor and selected donation type:

1. Find the most recent reservation where donor matches, donation type matches, status is `completed`, and `completed_at` is not null.
2. If none exists, the gap rule does not block booking.
3. Otherwise calculate:

`next_eligible_date = DATE(completed_at) + minimum_gap_days`

4. The selected `scheduled_date` must be greater than or equal to `next_eligible_date`.
5. The selected `scheduled_date` must also be today or a future date according to the configured application timezone.

Pending and cancelled reservations do not count toward the donation gap.

## 6. Deletion policy

- City: prevent deletion if referenced by a donor or center.
- Donation type: prevent deletion if referenced by a reservation.
- Center: prevent hard deletion if it has reservations.
- Donor: prevent hard deletion if it has reservations.
- Completed reservations: immutable for ordinary users.
- Cancelled reservations: retained for history.
- Certificates: do not expose direct public file paths; serve through authorization.

## 7. Reservation number

Generate a unique, non-sequential or sufficiently unpredictable identifier. Enforce uniqueness in MySQL and handle the extremely unlikely collision by retrying. Do not rely only on a timestamp or a short random number.

## 8. ERD

See `diagrams/database-erd.mmd`.
