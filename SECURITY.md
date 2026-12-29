# Security Policy

## Reporting a Vulnerability

Please report security issues privately to the repository owner via GitHub Security Advisories rather than opening a public issue.

## Deployment Notice

This repository contains legacy PHP code intended for local learning and incremental hardening. Before any public deployment:

- Migrate remaining login and CRUD queries to prepared statements.
- Replace legacy plaintext password comparisons with `password_hash()` / `password_verify()` and coordinate user migration.
- Add CSRF tokens to all state-changing forms and convert `GET` delete actions to `POST`.
- Load database credentials exclusively from environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
