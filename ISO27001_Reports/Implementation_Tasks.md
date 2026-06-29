# ISO 27001 Implementation Tasks

## 1. Access Control & Secure Sessions
- `[x]` Centralize session wrapper with secure parameters (`session.cookie_httponly`, `session.use_strict_mode`, SameSite).
- `[x]` Implement session ID regeneration upon login.

## 2. System Architecture & Secure Engineering (CSRF)
- `[x]` Create `includes/csrf_helper.php`.
- `[x]` Inject CSRF tokens into POST forms (Login, Register).
- `[x]` Validate CSRF tokens on server side.

## 3. Cryptography & Data Protection
- `[x]` Update `.htaccess` for HTTPS redirection (HSTS).
- `[x]` Audit and update `dbconf.php` or queries for PDO prepared statements (Audited, all dynamic inputs use prepare()).

## 4. Operations Security & Auditing
- `[x]` Create `audit_log` migration script (SQL table).
- `[x]` Create `includes/AuditLogger.php`.
- `[x]` Log successful/failed logins and password resets.
- `[x]` Suppress raw PHP errors and log them securely.

## 5. Advanced Access Control (Brute-Force & Lockouts)
- `[x]` Implement login attempt tracking and 15-minute lockouts in `login.php`.
- `[x]` Enforce password complexity in `register.php`.

## 6. Network Security & HTTP Headers
- `[x]` Add CSP, X-Frame-Options, and X-Content-Type-Options headers.

## 7. File Upload Security
- `[x]` Implement strict execution prevention in upload directories via `.htaccess`.

## 8. API Rate Limiting
- `[x]` Create `includes/RateLimiter.php`.
- `[x]` Apply rate limiting to login and reset endpoints.

## 9. Multi-Factor Authentication (MFA)
- `[x]` Create `includes/otp_service.php` for Admin OTP logic.

## 10. Session Inactivity & Concurrent Limits
- `[x]` Implement 15-minute inactivity timeout.
- `[x]` Implement concurrent session control (one active session per admin).

## 11. Data Privacy, PII Masking & Retention
- `[x]` Obfuscate PII (emails/phones) in Audit logs.
- `[x]` Add "Right to be Forgotten" (account erasure) to `delete_account.php`.

## 12. Secure Secret Management
- `[x]` Deny web access to `.env`, `.git`, `.log` via `.htaccess`.

## 13. Vulnerability & Dependency Scanning
- `[x]` Configure `composer audit` script.
