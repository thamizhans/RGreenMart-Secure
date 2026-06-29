# ISO 27001 Security Implementation Demo Script

This guide provides a step-by-step script you can use to confidently demonstrate the new enterprise-grade security features to your team. 

Follow these 5 demo stages to showcase the practical impact of the ISO 27001 controls we implemented.

````carousel
## 🛡️ Stage 1: Anti-Brute Force & Rate Limiting (A.14)
**Goal:** Show how the system prevents automated password guessing and DoS attacks.

**How to Demo:**
1. Open the Customer Login page (`http://localhost/RGreenMart-Security/login.php`).
2. Enter any valid email (e.g., `test@example.com`) but type a **wrong password**.
3. Click Login. You will see "Invalid login credentials!".
4. Repeat this **5 times in a row**.
5. On the 5th attempt, the system will trigger the ISO 27001 lockout protocol. 
6. Show your team the error message: *"Too many failed attempts. Please try again in 15 minutes."* 
7. Explain that the attacker's IP address is now completely blocked from authenticating.

<!-- slide -->
## 🔐 Stage 2: Admin Multi-Factor Authentication (MFA) (A.9)
**Goal:** Show how administrative access is protected even if a password is stolen.

**How to Demo:**
1. Go to the Admin Login page (`http://localhost/RGreenMart-Security/admin/admin_login.php`).
2. Enter the **correct** admin username and password.
3. Instead of going straight to the dashboard, you will be intercepted by the new **Security Verification (MFA)** screen.
4. Point out the "DEV MODE" blue box at the top showing the generated 6-digit OTP (in production, this would be sent via Email/SMS).
5. Enter a wrong code first to show the failure logic, then enter the correct code to successfully access the dashboard.
6. **Bonus:** Explain that the system also generated a unique `session_token` to prevent concurrent admin logins!

<!-- slide -->
## 🕵️‍♂️ Stage 3: Data Privacy & Right to be Forgotten (A.18)
**Goal:** Demonstrate GDPR and ISO 27701 compliance for user data privacy.

**How to Demo:**
1. Log in as a normal customer.
2. Navigate directly to `http://localhost/RGreenMart-Security/delete_account.php`.
3. Show the team the Data Privacy warning page.
4. Click **"Yes, Delete My Account"**.
5. You will be immediately logged out and redirected to the home page.
6. Explain that all Personally Identifiable Information (PII) for that user has been permanently erased from the `users` table to comply with data retention laws.

<!-- slide -->
## 📋 Stage 4: Centralized Audit Logging & PII Masking (A.12)
**Goal:** Show how the system tracks security events while protecting privacy.

**How to Demo:**
1. Open your database manager (e.g., phpMyAdmin) and open the `audit_log` table.
2. Show the team the logs that were just generated from your previous demo steps (`LOGIN_FAILED`, `LOCKOUT_TRIGGERED`, `MFA_SENT`, `ACCOUNT_ERASED`).
3. **Crucial Step:** Point out the `details` column. 
4. Show how the user's email address has been automatically masked (e.g., `t****@example.com`) by our `AuditLogger` utility. Explain that this prevents sensitive PII from bleeding into system logs, which is a strict ISO 27001 requirement.

<!-- slide -->
## 🌐 Stage 5: Network Security & Code Execution Prevention (A.13)
**Goal:** Demonstrate protection against network snooping and Remote Code Execution (RCE).

**How to Demo:**
1. Open the browser's **Developer Tools (F12)** and go to the **Network** tab.
2. Refresh the homepage and click on the `index.php` request.
3. Look at the **Response Headers**. Show the team the newly added headers:
   - `Content-Security-Policy` (Prevents XSS attacks)
   - `X-Frame-Options: DENY` (Prevents Clickjacking)
   - `Strict-Transport-Security` (Forces HTTPS)
4. Finally, try to access `http://localhost/RGreenMart-Security/admin/Uploads/.htaccess` in the browser URL bar.
5. The browser will show a **403 Forbidden** error. Explain that we locked down the uploads directory so that even if a hacker uploads a malicious PHP script, the server will categorically refuse to execute it.
````

> [!TIP]
> **Pro-Tip for your Presentation:**
> If you need to reset the 15-minute brute-force lockout during your demo so you can log in again, you can manually delete the entries in the `audit_log` and `rate_limits` tables via phpMyAdmin!
