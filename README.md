# Student Clearance Management System (Group 8)

A PHP + MySQL backend for student clearance requests, built with plain PHP
(no framework), a custom router, PDO, and phpMyAdmin/MySQL as the database.

## Folder structure

```
clearance-system/
  schema.sql              <- import this in phpMyAdmin first
  config/
    database.php          <- DB host/user/password
    app.php                <- base URL + clearance unit list
  app/
    core/                  <- Database, Router, Auth, Validator
    controllers/           <- AuthController, StudentController, AdminController
    models/                <- User, Student, ClearanceRequest, ClearanceUnit,
                               AdminUser, Approval, ActivityLog
    views/                 <- PHP view templates (auth, student, admin)
  public/
    index.php              <- front controller / router entry point
    .htaccess               <- rewrites everything to index.php
    assets/css/style.css
```

## Setup (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `clearance-system` folder into `htdocs`
   (e.g. `C:\xampp\htdocs\clearance-system` or `/Applications/XAMPP/htdocs/clearance-system`).
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), click **Import**,
   and select `schema.sql`. This creates the `clearance_db` database, all
   7 tables, and seeds one admin account.
4. Check `config/database.php` — the defaults (`host=127.0.0.1`, `user=root`,
   `pass=` empty) match a stock XAMPP install. Edit if your MySQL user/password differ.
5. Check `config/app.php` — `base_url` must match where you placed the project.
   If you copied it to `htdocs/clearance-system`, keep it as
   `/clearance-system/public`.
6. Visit **`http://localhost/clearance-system/public/`** in your browser.

## Demo login

- **Admin:** `admin@clearance.edu` / `Admin@123`
- **Student:** register a new account from the Register page.

## How it works

- **Routing** — `app/core/Router.php` is a tiny front-controller router.
  All requests hit `public/index.php` (via `.htaccess`), which registers
  routes like `/student/requests/{id}` and dispatches to a
  `[ControllerClass, 'method']` pair.
- **Database connector** — `app/core/Database.php` is a PDO singleton read
  from `config/database.php`. All queries use prepared statements.
- **Auth** — `app/core/Auth.php` handles session login/logout, role checks
  (`student` vs `admin`), and CSRF tokens on every form.
- **Validation/sanitization** — `app/core/Validator.php` trims, strips tags,
  HTML-escapes, and validates required/email/length/enum rules before any
  data reaches the database.
- **Clearance workflow**
  - A student registers (`users` + `students` rows created).
  - A student submits a clearance request → a unique `Clearance ID`
    (e.g. `CLR-2026-4F82K1`) is generated and rows are created in
    `clearance_requests` plus one `clearance_units` row per unit
    (Library, Department, Hostel, Laboratory, Bursary/Fees, Faculty Officer —
    editable in `config/app.php`).
  - Students can view their requests, check unit-by-unit status, search by
    Clearance ID, and withdraw a request while it's still Pending.
  - Admins see all requests, open any request, approve/reject/reset each
    unit with a remark, add or remove units, override the overall status,
    delete a request, and search by Clearance ID / matric number / name.
  - The overall request status is automatically recomputed from its units
    (all Approved → Approved, any Rejected → Rejected, otherwise Pending)
    and every approval action is stored in `approvals`.
  - Every login, registration, submission, and admin action is written to
    `activity_logs` for a full audit trail.

## CRUD coverage

- **Create:** register, submit request, add clearance unit
- **Read:** dashboards, request detail, search by Clearance ID/matric/name
- **Update:** update unit status/remark, edit profile, override overall status
- **Delete:** withdraw request (student), delete request/unit (admin)

## Notes for your report

- Take screenshots of: `clearance_db` in phpMyAdmin with rows in each table,
  the registration/login screens, a submitted request with its Clearance ID,
  the admin review screen approving/rejecting units, and the search results.
- All inserts happen through the app forms (register → students table,
  submit request → clearance_requests/clearance_units, admin actions →
  approvals/activity_logs) — nothing needs to be typed manually into
  phpMyAdmin, satisfying the "no manually inserted records" requirement.
