# Security Policy & Legacy Hardening Guide

## Reporting a Vulnerability
Please do not disclose security vulnerabilities in public issues. Contact the repository maintainer directly via GitHub.

## Security Architecture (`includes/bootstrap.php`)
- **Parameterized queries:** All login, registration, profile, password, and CRUD endpoints use `mysqli_prepare()` with bound parameters.
- **Role-separated sessions:** Student logins set `$_SESSION['role'] = 'user'` (`lms_require_user()`); administrator logins set `$_SESSION['role'] = 'admin'` (`lms_require_admin()`). Session IDs rotate on login (`session_regenerate_id(true)`), cookies set `HttpOnly` and `SameSite=Lax` (plus `Secure` over HTTPS), and idle sessions expire after `LMS_SESSION_IDLE_SECONDS` (default `1800`).
- **CSRF & HTTP method enforcement:** All state-changing forms include `lms_csrf_field()`. Destructive delete endpoints (`admin/delete_book.php`, `admin/delete_author.php`, `admin/delete_cat.php`) accept `POST` only and verify CSRF tokens.
- **Centralized DB configuration:** Connections read `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, and `DB_NAME` environment variables (defaulting to local XAMPP values `localhost:3306`, `root`, empty password, `lms`). Connection errors are logged server-side via `error_log()` without leaking credentials to clients.

## Password Hashing & Backward-Compatible Migration Procedure
New registrations and password updates store hashes created with `password_hash($plain, PASSWORD_DEFAULT)`.

### Step 1: Back up the database
Before altering any schema or running live logins against an existing database, take a full SQL backup (`mysqldump lms > lms_backup.sql`).

### Step 2: Widen password columns (required for automatic lazy upgrades)
Legacy schemas sometimes define `password` as `VARCHAR(20)`–`VARCHAR(50)`, which cannot hold a 60+ character bcrypt/argon2 hash. Widen both columns first:
```sql
ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE admins MODIFY password VARCHAR(255) NOT NULL;
```
> **Safety guard:** If either column is narrower than 60 characters, `lms_password_column_supports_hash()` automatically skips writing the hash and logs a warning to the PHP error log so existing accounts are never truncated or locked out.

### Step 3: Transparent migration on login
Once columns are widened to `VARCHAR(255)`:
- Existing plaintext accounts continue to sign in seamlessly (`hash_equals()` fallback).
- Upon successful login, that account's password is transparently re-hashed with `password_hash()` via a prepared `UPDATE`.
- No bulk migration script is executed automatically against production databases.

### Recovery Notes
If you must roll back to a pre-hardening build after accounts have been re-hashed, restore from the pre-migration SQL backup (legacy code compares plaintext only and cannot verify bcrypt hashes).
