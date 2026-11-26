# Setup, Run & Manual Verification Guide

## 1. Prerequisites (Windows + XAMPP)
- **XAMPP** installed at `C:\xampp` (provides **PHP 8.0** at `C:\xampp\php\php.exe` and **MySQL / MariaDB** on port `3306`).
- Open **XAMPP Control Panel** and click **Start** next to **MySQL** (and **Apache** if you want to inspect tables in http://localhost/phpmyadmin).

---

## 2. First-Time Project Setup

1. **Create the MySQL Database:**
   Open http://localhost/phpmyadmin and create an empty database named **`blood_donation_system`** (`utf8mb4_unicode_ci`), or run:
   ```powershell
   & "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS blood_donation_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

2. **Configure `.env`:**
   Ensure `.env` exists in the project root (copied from `.env.example`) with:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blood_donation_system
   DB_USERNAME=root
   DB_PASSWORD=

   INITIAL_ADMIN_NAME="System Administrator"
   INITIAL_ADMIN_EMAIL="admin@blooddonation.local"
   INITIAL_ADMIN_PASSWORD="AdminPassword123!"
   INITIAL_ADMIN_PHONE="01000000000"
   ```

3. **Run Migrations & Seeders:**
   ```powershell
   & "C:\xampp\php\php.exe" artisan migrate:fresh --seed
   ```
   This creates all 7 tables and seeds the 3 roles (`admin`, `donor`, `bbc`), 5 cities, 3 donation types (`Whole Blood` 56 days, `Platelets` 14 days, `Plasma` 28 days), and the initial Admin user.

4. **Start the Web Server:**
   ```powershell
   & "C:\xampp\php\php.exe" artisan serve
   ```
   Open **http://127.0.0.1:8000** in your browser.

---

## 3. Complete Manual Verification Walkthrough (Before Your Viva)

Follow these 7 quick checks in your browser to demonstrate every requirement end-to-end:

### Check 1 — Public Center Directory (`FR-01`)
1. Visit http://127.0.0.1:8000 while logged out.
2. Verify registered Blood Bank Centers are listed with Name, City, Government/Private badge, Address, and Contact Number, and test the **Search Centers by City** filter.

### Check 2 — Admin Portal (`FR-03`, `FR-04`, `FR-05`, `FR-06`)
1. Log in at `/login` with `admin@blooddonation.local` / `AdminPassword123!`.
2. **Cities (`/admin/cities`):** Add a new city, edit it, and try deleting a city linked to a center or donor -> confirm deletion is blocked with a clear error banner.
3. **Centers (`/admin/centers`):** Click **+ Add Blood Bank Center** and create:
   - Center 1: `Cairo Central Blood Bank` (City: `Cairo`, Type: `Government`, BBC Email: `cairo@bbc.local`, Password: `Password123!`)
   - Center 2: `Alexandria Regional Blood Bank` (City: `Alexandria`, Type: `Private`, BBC Email: `alex@bbc.local`, Password: `Password123!`)
4. **Types (`/admin/donation-types`) & Donors (`/admin/donors`):** Verify searching donation types and searching donors (confirming passwords are never shown).

### Check 3 — Donor Registration & Role Boundaries (`FR-02`, `FR-06`)
1. Log out and click **Register as Donor** (`/register`).
2. Register a donor (unique Email and unique National ID).
3. Try visiting http://127.0.0.1:8000/admin/dashboard while logged in as Donor -> confirm **`403 Forbidden`**.

### Check 4 — Booking & Cancellation (`FR-07`)
1. As the Donor, click **Types** (`/donor/donation-types`) to see medical precautions and `Eligible Today`.
2. Click **Book** (`/donor/reservations/create`):
   - Book `Whole Blood` at **Cairo Central Blood Bank** for **today** -> note the generated `BD-...` reservation number.
   - Book a second `Whole Blood` appointment at **Alexandria Regional Blood Bank** for **today**.
   - Book a `Plasma` appointment for next week, then click **Cancel** on it -> confirm its status becomes `Cancelled` and stays in history.

### Check 5 — BBC Daily Schedule, Completion & Double-Booking Gap Block (`FR-08`, `FR-09`)
1. Log out and log in as **Cairo BBC** (`cairo@bbc.local` / `Password123!`).
2. Open **Schedule** (`/bbc/reservations`):
   - Confirm Cairo only sees Cairo's reservation (and searching Alexandria's `BD-...` number returns no match).
   - Click **Manage** -> click **Confirm Donation Completion** -> confirm status becomes `Completed` and `completed_at` is recorded.
3. Log out and log in as **Alexandria BBC** (`alex@bbc.local` / `Password123!`):
   - Open the donor's second `Whole Blood` reservation -> confirm the red **`Donation Gap Violation — Completion Blocked`** banner appears and the **Confirm Donation Completion** button is **disabled**!

### Check 6 — Certificate Upload & Authorized Donor Download (`FR-10`)
1. Log back in as **Cairo BBC** (`cairo@bbc.local` / `Password123!`), open the completed reservation, and upload a `.pdf`, `.jpg`, or `.png` certificate (`<= 5 MB`).
2. Log in as the **Donor**, click **Certificates** (`/donor/certificates`), and click **Download** -> confirm the certificate downloads with its original filename.
3. Register a **second Donor** and visit `/donor/certificates/1/download` -> confirm **`403 Forbidden`** prevents downloading another donor's certificate!
