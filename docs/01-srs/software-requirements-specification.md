# Software Requirements Specification (SRS)
## Blood Donation Scheduling and Management System

**Version:** 1.0  
**Status:** Approved baseline  
**System type:** Web application

## 1. Introduction

### 1.1 Purpose
The system centralizes blood bank center information and automates donor registration, donation appointment scheduling, donation-gap tracking, donation completion confirmation, and certificate delivery.

### 1.2 Scope
The system has three authenticated roles:
- Administrator
- Donor
- Blood Bank Center (BBC)

Guests can browse public blood bank center information and access registration and login pages.

The system is an appointment coordination and record-management application. It does not make medical diagnoses or independently determine medical suitability beyond the configured minimum-gap rule.

### 1.3 Objectives
- Centralize blood bank center records.
- Allow donors to register and manage their profiles.
- Allow administrators to manage cities, centers, donation types, and donor records.
- Allow donors to schedule appointments.
- Enforce the minimum interval configured for the selected donation type.
- Allow BBC users to view their daily schedules and confirm completed donations.
- Allow BBC users to upload completion certificates for donors to download.

## 2. Actors

| Actor | Description |
|---|---|
| Guest | Unauthenticated visitor who can browse public center information |
| Administrator | Manages cities, centers, donation types, and donor records |
| Donor | Registers, books appointments, views reservations, and downloads certificates |
| BBC user | Authenticated account linked to one blood bank center; manages that center's scheduled donations |

## 3. Functional Requirements

### FR-01 Public access
1. The system shall allow guests to view registered blood bank centers.
2. The system shall display each center's name, city, address, contact number, and type.
3. The system shall allow guests to search centers by city.
4. The system shall provide access to donor registration and login pages.

### FR-02 Authentication and authorization
1. The system shall authenticate donors, administrators, and BBC users.
2. BBC credentials shall be created and assigned by an administrator.
3. The system shall enforce role-based access to protected pages and operations.
4. The system shall allow authenticated users to log out.
5. The system shall prevent users from accessing records outside their authorization scope.

### FR-03 City management
1. The administrator shall be able to add, list, search, and edit cities.
2. The administrator shall be able to delete a city only when it is not referenced by a donor or blood bank center.
3. Center and donor forms shall select a city from the administrator-managed city list.

### FR-04 Blood bank center management
1. The administrator shall be able to create a blood bank center.
2. Each center shall have a name, city, address, contact number, and type.
3. Center type shall be either `government` or `private`.
4. Each center shall be linked to one BBC login account.
5. The administrator shall assign the BBC username/email and initial password.
6. The administrator shall be able to list, search by city, view, and edit centers.
7. A center with historical reservations shall not be hard-deleted; deletion shall be restricted or represented by a controlled deactivation if that feature is implemented within the approved scope.

### FR-05 Donation type management
1. The administrator shall be able to add, list, search, and edit donation types.
2. Each donation type shall have a unique name, minimum gap in days, and medical precautions.
3. The minimum gap shall be a non-negative or positive integer as validated by the implementation; the project should use a positive integer unless the supervisor specifies otherwise.
4. A donation type referenced by reservations shall not be hard-deleted.

### FR-06 Donor management
1. A donor shall be able to register with full name, city, email, password, phone number, and national ID.
2. Email and national ID shall be unique.
3. A donor shall be able to log in and update permitted profile fields.
4. The administrator shall be able to list and search registered donors.
5. Donor records with historical reservations shall not be hard-deleted.

### FR-07 Appointment booking
1. An authenticated donor shall be able to view donation types and blood bank centers.
2. The donor shall select a center, donation type, and future scheduled date.
3. The system shall create a reservation for the authenticated donor.
4. Every reservation shall have a unique, non-guessable reservation number.
5. The donor shall be able to view their reservation history.
6. The donor shall be able to cancel an eligible pending reservation.
7. The system shall not impose a daily booking-capacity limit. Appointment capacity is unlimited.
8. The system shall validate the selected date and donation eligibility before creating a reservation.

### FR-08 Donation eligibility
1. Eligibility shall be calculated using the donor's most recent **completed** reservation for the selected donation type.
2. Cancelled and pending reservations shall not count as completed donations.
3. The next eligible date shall be calculated as the completion date plus the donation type's minimum gap in days.
4. A new appointment shall be rejected if its scheduled date is earlier than the next eligible date.
5. If no prior completed reservation exists for that donor and donation type, the minimum-gap restriction shall not block the booking.
6. The eligibility check shall be enforced on the server, not only in the user interface.

### FR-09 BBC operations
1. A BBC user shall be able to view reservations scheduled for the current local day at their own center.
2. A BBC user shall be able to search using a reservation number.
3. The system shall display the donor and reservation details permitted for BBC operations.
4. A BBC user shall only access reservations belonging to their linked center.
5. A BBC user shall be able to confirm a pending donation as completed when the donor satisfies the configured minimum donation gap.
6. A BBC user shall be able to upload a completion certificate after confirming completion.

### FR-10 Certificates
1. Each completed reservation may have at most one certificate.
2. A certificate shall be linked to its reservation and to the BBC user who uploaded it.
3. The system shall store the file in Laravel-managed storage and store its metadata/path in MySQL.
4. A donor shall be able to list and download certificates belonging to their own completed reservations.
5. Certificate access shall be authorized; knowing a file path shall not grant access.
6. The system shall validate permitted file extensions, MIME type, and maximum size.

## 4. Non-Functional Requirements

### NFR-01 Security
- Passwords shall be stored using Laravel's secure password hashing facilities.
- Authorization shall be enforced server-side using middleware, policies, or gates.
- Sensitive donor data shall only be exposed to authorized users.
- Certificate uploads shall be validated and stored outside publicly guessable paths where practical.
- Forms shall use CSRF protection.
- User input shall be validated and safely handled.

### NFR-02 Performance
- Common list and search queries shall use appropriate indexes.
- Database queries shall avoid unnecessary repeated queries.
- The application shall support multiple concurrent users under normal university-project deployment conditions.

### NFR-03 Reliability and consistency
- Reservation creation shall use database transactions where multiple writes are involved.
- Eligibility shall be rechecked on the server at booking time.
- State transitions shall be validated before updating records.
- Failed operations shall not leave partially-created records.

### NFR-04 Usability
- The interface shall provide clear navigation for each role.
- Forms shall show understandable validation errors.
- The interface shall be responsive on desktop and mobile screens.

### NFR-05 Maintainability
- The application shall follow MVC with a Service Layer for business rules.
- Code shall use object-oriented principles and clear naming.
- Controllers shall remain thin.
- Important classes, methods, and workflows shall be documented.
- Database schema changes shall be represented by Laravel migrations.

### NFR-06 Compatibility
- The application shall support current modern versions of major desktop and mobile browsers.

### NFR-07 Data integrity
- Primary keys and foreign keys shall be used.
- Email, national ID, role names, and reservation numbers shall satisfy uniqueness requirements as applicable.
- Historical records shall be protected from destructive deletion.
- Date/time handling shall be consistent and documented.

## 5. Business Rules

| ID | Rule |
|---|---|
| BR-01 | One reservation represents exactly one donation session. |
| BR-02 | Reservation capacity is unlimited; there is no per-day capacity calculation. |
| BR-03 | Only the authenticated donor can create a reservation for themselves. |
| BR-04 | A reservation must reference one center and one donation type. |
| BR-05 | A reservation number must be unique. |
| BR-06 | Eligibility is checked against the most recent completed reservation for the same donor and donation type. |
| BR-07 | `completed_at` records when BBC confirms completion and is the basis for gap calculation. |
| BR-08 | Only pending reservations can be cancelled or completed. |
| BR-09 | Only the BBC linked to the reservation's center can confirm completion or upload its certificate. |
| BR-10 | A certificate can only be uploaded for a completed reservation. |
| BR-11 | A donor can only view their own reservations and certificates. |
| BR-12 | Admin can manage system reference data and view donor records. |

## 6. Reservation States

- `pending`: reservation created; donation has not yet been confirmed.
- `completed`: BBC confirmed the donation.
- `cancelled`: donor cancelled the reservation while it was pending.

Allowed transitions:
- New → Pending
- Pending → Completed
- Pending → Cancelled

Completed and cancelled reservations are terminal states.

## 7. Out of Scope

- Medical diagnosis or clinical donor screening.
- Blood inventory management.
- Blood compatibility matching.
- Payment processing.
- SMS/email notification integrations unless separately approved.
- Daily appointment capacity limits.
- Multiple sessions within one reservation.
- Cross-donation-type medical interval rules.

## 8. Assumptions

- Each BBC account is linked to exactly one center.
- The administrator creates BBC accounts.
- Donors self-register.
- The minimum gap is configured per donation type.
- The application uses one configured application timezone for appointment-day filtering and display.
- The certificate is uploaded by the BBC after completion is confirmed.
