# Library Management System (LMS)

A web-based Library Management System built with **PHP**, **MySQL**, and **Bootstrap 4** for managing books, authors, categories, members, and issued books.

## Project Structure

- `index.php`, `signup.php`, `register.php`, `user_dashboard.php`, `view_issued_book.php`, `view_profile.php`, `edit_profile.php`, `change_password.php` — Member portal
- `admin/` — Admin dashboard, catalog management (books, authors, categories), user listings, and book issuance tracking
- `bootstrap-4.4.1/` — Bundled Bootstrap 4 assets
- `lms.sql` — MySQL database schema and sample dump

## Local Setup

1. Install **PHP 8+** (with `mysqli`) and **MySQL / MariaDB** (or XAMPP/WAMP).
2. Create a database named `lms` and import `lms.sql`:
   ```bash
   mysql -u root -p lms < lms.sql
   ```
3. Serve the project root with PHP's built-in server or Apache:
   ```bash
   php -S 127.0.0.1:8000
   ```
4. Open `http://127.0.0.1:8000/index.php` (member) or `http://127.0.0.1:8000/admin/index.php` (admin).

## Verification

Check PHP syntax across all source files:

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
```

## Security Notice

This legacy PHP project is intended for **local development and learning**. Do not deploy it directly to the public internet without migrating queries to prepared statements, hashing passwords with `password_hash()`/`password_verify()`, enabling CSRF protection, and loading database credentials from environment variables.
