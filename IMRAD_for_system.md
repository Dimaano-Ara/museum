# IMRAD: Calapan Heritage — Authentication & Permissions System

Authors: Project Team
Date: 2025-11-24

## Abstract
This report describes the design, implementation, and initial evaluation of an enhanced authentication and role-based permissions system for the Calapan Heritage web application, built on the LavaLust 4 PHP MVC framework. Key additions include database migrations for token storage, 'remember me' persistent login, password reset via time-limited tokens, Google OAuth integration, a Permissions library (Admin/Curator/Viewer roles), and UI updates. We document methods, implementation details, observed behavior, security considerations, and recommended next steps.

## **Introduction**
The Calapan Heritage system is a PHP-based digital archive built with the LavaLust MVC framework. The project required robust, user-friendly authentication features for a capstone-quality web archive: persistent login, secure password reset, optional Google OAuth, and a role-based access control (RBAC) mechanism to support distinct curator and administrator workflows. This work aimed to provide a secure, testable, and extensible authentication stack that improves usability while following security best practices.

Objectives:
- Implement persistent login ('Remember Me') with secure token storage.
- Add token-based password reset with email support.
- Provide optional Google OAuth for streamlined login.
- Implement RBAC supporting Viewer, Curator, and Admin roles via `app/libraries/Permissions.php`.
- Prepare infrastructure for MFA and login auditing.

## **Methods**

System architecture and technologies:
- Framework: LavaLust 4 (PHP, MVC pattern).
- Language: PHP (server-side); MySQL (database).
- Key files: `app/controllers/Auth.php`, `app/models/User_model.php`, `app/libraries/Permissions.php`, migration script `database_migration_auth_features.sql`.

Implementation steps:
1. Database migration: added four new tables — `password_reset_tokens`, `remember_tokens`, `backup_codes`, `login_history` — and three new columns in `users` (`google_id`, `mfa_enabled`, `mfa_secret`). Migration is provided in `database_migration_auth_features.sql`.
2. Persistent login: on successful login with the 'Remember me' option, the system generates a 64-character token (`random_bytes(32)` → hex), stores it in `remember_tokens` with expiry (30 days), and sets an HttpOnly cookie. On subsequent visits, the cookie is validated against the DB to auto-log the user in.
3. Password reset: the `forgot_password()` endpoint generates a secure, time-limited token stored in `password_reset_tokens`; the reset link contains the token and the `reset_password($token)` endpoint verifies and expires tokens after one use or 1 hour.
4. Google OAuth: optional OAuth flow implemented in `Auth::google()` and `Auth::google_callback()`; requires adding client ID/secret and redirect URI configuration.
5. Role-based permissions: `app/libraries/Permissions.php` provides `check()`, `require()`, `can()` methods and a role hierarchy (Viewer < Curator < Admin); controllers should load the library and guard actions accordingly.
6. UI: updated views (`app/views/login.php`, `signup.php`, `forgot_password.php`, `reset_password.php`) to include 'Remember Me', Google buttons, and improved styling.

Security measures:
- Token generation via `random_bytes(32)` and stored hashed/validated in DB.
- HttpOnly cookies and session regeneration on login.
- Password hashing via `password_hash()` (bcrypt).
- Input sanitization and parameterized queries via LavaLust query builder.

Testing procedure:
- Manual tests described in project docs: run DB migration, test Remember Me flow, test forgot/reset password via Mailtrap or configured SMTP, test Google OAuth after registering credentials, and verify role-restricted UI elements.

## **Results**

Functional outcomes after implementation and initial testing (per repository documentation):
- Remember Me: works after running the migration; users stay logged in across browser sessions for 30 days when the checkbox is used.
- Role-based permissions: Permissions library enforces Controller and View restrictions; example checks included in `QUICK_START.md`.
- Password reset UI and token flow: UI and token endpoints functional; email sending requires SMTP configuration (Mailtrap recommended for testing).
- Google OAuth: flow implemented; requires developer to configure OAuth credentials in Google Cloud Console and update `Auth.php` with client ID/secret.
- Database: new tables created by `database_migration_auth_features.sql`; login_history table designed to support auditing.

Observed limitations and metrics:
- Email sending is environment-dependent; without SMTP no email delivery occurs (UI still functional).
- MFA: database columns and `backup_codes` table exist but full MFA user flow implementation is pending.
- No automated unit tests included; evaluation is manual functional testing as described in `QUICK_START.md`.

## **Discussion**

Interpretation:
The implemented features address the project goals: improved user experience (remember-me, Google OAuth) and stronger security practices (hashed tokens, password hashing, HttpOnly cookies). RBAC integration allows safe delegation of curator tasks without exposing management features to viewers.

Security trade-offs and mitigations:
- Persistent login requires careful token lifecycle management; tokens are time-limited, stored server-side, and cleared at logout to limit exposure.
- Email-based password reset relies on robust SMTP configuration for real-world use; recommend enforcing TLS and using an established provider (SendGrid, Mailgun) in production.

Limitations:
- MFA is prepared in schema but not fully implemented — priority next step for high-security deployments.
- Automated tests and CI are absent; adding unit/integration tests will reduce regressions and harden the deployment process.

Future work:
- Implement TOTP-based MFA and backup code consumption flow.
- Add automated tests (PHPUnit) for Auth flows and Permissions checks.
- Implement token cleanup cron job and rate-limiting to protect endpoints from abuse.
- Harden session cookie flags and enforce HTTPS in production.

## **Conclusion**

This implementation modernizes the Calapan Heritage authentication stack by delivering persistent login, password reset, Google OAuth, and role-based access control within the LavaLust MVC application. The migration and library additions provide a secure, extensible foundation; completing MFA and automated testing are recommended next steps to reach production-grade security.

## Keywords
Authentication; Remember Me; Password Reset; Google OAuth; Role-Based Access Control; LavaLust; PHP; MFA; Web Security

## References
- Project repository files: `README.md`, `QUICK_START.md`, `AUTHENTICATION_FEATURES_SUMMARY.md`, `database_migration_auth_features.sql`, `app/controllers/Auth.php`, `app/libraries/Permissions.php`.
- LavaLust documentation: https://lavalust.netlify.app

## Acknowledgements
Thanks to the original LavaLust framework author and the Calapan Heritage project contributors for documentation and migration scripts that guided this work.
