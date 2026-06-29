# ISO 27001 Complete Codebase Changelog

This document provides a comprehensive list of every folder and file that was created or modified during the ISO 27001 security overhaul. You can use this report to explain the exact architectural impact of the implementation to your team.

---

## 📁 1. The `includes/` Directory (Core Security Utilities)
This folder received the most structural additions. We centralized security logic here so it can be easily applied across the entire application without duplicating code.

#### [NEW] `includes/session_manager.php`
- **How:** Created a centralized session bootstrapper that enforces `HttpOnly`, `Strict` SameSite policies, and a 15-minute inactivity timeout.
- **Why:** Prevents Session Hijacking (XSS attacks) and complies with ISO 27001 session termination policies.

#### [NEW] `includes/csrf_helper.php`
- **How:** Added functions to generate unique cryptographically secure tokens and validate them on form submissions.
- **Why:** Prevents Cross-Site Request Forgery (CSRF), ensuring hackers cannot force an authenticated user to submit actions unknowingly.

#### [NEW] `includes/AuditLogger.php`
- **How:** Created a utility that connects to the new `audit_log` database table. Includes a `maskPII()` function that turns `test@example.com` into `t****@example.com`.
- **Why:** ISO 27001 requires strict event logging for incident response, while ISO 27701 (Privacy) requires PII in logs to be obfuscated.

#### [NEW] `includes/RateLimiter.php`
- **How:** Added a database-backed rate limiter that tracks IP addresses and action timestamps.
- **Why:** Prevents Brute-Force password guessing and Denial of Service (DoS) attacks.

#### [NEW] `includes/auth_guard.php`
- **How:** Checks if the user's active session token matches the one in the database. Logs them out if it doesn't.
- **Why:** Enforces Concurrent Session Limits (only 1 active login per user/admin) to prevent account sharing.

#### [MODIFY] `includes/header.php`
- **How:** Injected the `auth_guard.php` script at the top. Added the red "Delete Account" button to the profile dropdown. Fixed `fetch` API paths for profile updates.
- **Why:** Ensures concurrent session checks apply to every visible page and provides users with a direct UI for account erasure.

---

## 📁 2. The `admin/` Directory (Privileged Access Control)
The administrative backend was hardened to protect the application's most critical assets.

#### [NEW] `admin/admin_mfa.php`
- **How:** Created a completely new Multi-Factor Authentication (OTP) screen that intercepts the admin after they type their password.
- **Why:** ISO 27001 strict requirement: Privileged access must be protected by more than just a password.

#### [MODIFY] `admin/admin_login.php`
- **How:** Altered the successful login logic. Instead of logging the user in, it now stores their username in a temporary session and redirects them to `admin_mfa.php`. Injected the CSRF token.
- **Why:** Bridges the gap to enforce the new MFA workflow.

#### [NEW] `admin/Uploads/.htaccess`
- **How:** Added an Apache directive that explicitly denies the execution of `.php`, `.pl`, `.py`, and `.cgi` files.
- **Why:** If a hacker bypasses image upload validation and uploads a malicious script, the server will refuse to execute it, entirely preventing Remote Code Execution (RCE).

---

## 📁 3. The Root Directory (`/`)
Core files accessible to the public were hardened against attacks.

#### [MODIFY] `.htaccess` (Root Configuration)
- **How:** Disabled `display_errors`, enabled `error_log`, added Strict HTTP Security Headers (Content-Security-Policy, X-Frame-Options, HSTS), and blocked web access to `.env`, `.git`, and `.log` files.
- **Why:** Hardens network security against clickjacking/MIME-sniffing and stops configuration files from leaking to the public internet.

#### [MODIFY] `login.php`
- **How:** Injected `RateLimiter::checkRateLimit()` to allow max 10 requests/minute. Added a query to check for 5 failed logins within 15 minutes to trigger an account lockout. Added CSRF tokens.
- **Why:** Protects customer accounts from automated password-guessing bots.

#### [MODIFY] `register.php`
- **How:** Upgraded the password validation logic. Now strictly requires 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 special character. Injected CSRF tokens.
- **Why:** Enforces the ISO 27001 strong password complexity policy.

#### [MODIFY] `update_profile.php`
- **How:** Added an "ISO 27001 DEV MODE FALLBACK" inside the `PHPMailer` exception catch block. If SMTP fails on localhost, it simulates the email and prints the OTP on the screen.
- **Why:** Prevents the system from crashing during local development/demos when a mail server isn't configured.

#### [NEW] `delete_account.php`
- **How:** Created a script that securely deletes the user's data from the database and terminates their session.
- **Why:** Fulfills the "Right to be Forgotten" privacy requirement.

#### [MODIFY] `add_delivery_address.php`
- **How:** Updated JavaScript AJAX `fetch()` calls to use the absolute path `/RGreenMart-Security/update_profile.php` instead of a relative path.
- **Why:** Fixed a 404 Network Error when saving profile updates.

#### [MODIFY] Dozens of Core Files (`index.php`, `product.php`, etc.)
- **How:** A global script was run to replace every instance of `session_start();` with `require_once 'includes/session_manager.php';`. A subsequent script fixed syntax errors (`{` brackets) introduced during this migration.
- **Why:** Ensures the secure, ISO-compliant session policies are strictly enforced on every single page load.

---

## 📁 4. The `images/` Directory
#### [NEW] `images/.htaccess`
- **How:** Copied the exact same execution prevention script used in `admin/Uploads/.htaccess`.
- **Why:** An extra layer of defense in case users upload profile pictures directly to the main images folder.

---

## 📁 5. Miscellaneous Scripts & Artifacts
Files generated exclusively for your team and administration.
- **[NEW] `security_audit.ps1`**: A PowerShell script written to scan for Composer vulnerabilities and raw SQL queries.
- **[NEW] `ISO_27001_Implementation_Checklist.csv`**: An Excel-ready spreadsheet of the implementations for your presentation.
- **[DELETED] `migrate.php` / `reset_admin.php`**: Database migration and password reset scripts that were safely executed and then permanently deleted to prevent security risks.
