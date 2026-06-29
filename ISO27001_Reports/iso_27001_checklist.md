# ISO 27001 Implementation Checklist & Demo Guide

This document maps the technical implementations directly to the ISO 27001 ISMS standard. You can use this checklist to demonstrate the practical security of the application to your team.

| ISO 27001 Control | Implementation | Rationale (Why) | How to Demo (Visible Use) |
| :--- | :--- | :--- | :--- |
| **A.9.4.2 Secure Log-on Procedures** | Multi-Factor Authentication (MFA) for Admins | Prevents unauthorized access to the admin dashboard even if passwords are stolen, phished, or cracked. | Login as admin; observe the interception screen requesting a 6-digit OTP before dashboard access is granted. |
| **A.9.2.3 Management of Privileged Access Rights** | Concurrent Session Limits | Ensures an account cannot be used by multiple people simultaneously, mitigating session sharing and hijacking risks. | Login on one browser. Open an Incognito window and login as the same user. The first session will be automatically invalidated. |
| **A.9.4.3 Password Management System** | Strict Password Complexity & 15-Min Lockouts | Stops automated brute-force attacks and ensures users create strong passwords that cannot be easily guessed. | Register a new user to see password rules. Enter a wrong password 5 times on the login page to trigger the 15-minute lockout. |
| **A.12.4.1 Event Logging** | Centralized Audit Logging (`AuditLogger.php`) | Provides a forensic trail of critical security events (logins, lockouts, deletions) for incident response and accountability. | Open the database (phpMyAdmin) and view the `audit_log` table to see the recorded events. |
| **A.13.1.1 Network Controls** | Strict HTTP Security Headers (CSP, HSTS, X-Frame) | Protects against network snooping, Cross-Site Scripting (XSS), and Clickjacking attacks. | Open Browser Developer Tools -> Network Tab -> Click `index.php` and inspect the Response Headers. |
| **A.14.1.2 Securing Application Services** | Cross-Site Request Forgery (CSRF) Tokens | Prevents attackers from tricking users into submitting unwanted actions while authenticated. | Inspect the HTML source code of the login or register form to see the hidden CSRF token input field. |
| **A.14.2.5 Secure System Engineering** | File Upload Execution Prevention (`.htaccess`) | Stops Remote Code Execution (RCE) by preventing the server from running uploaded malicious scripts. | Try navigating directly to `http://localhost/RGreenMart-Security/admin/Uploads/.htaccess` to see the 403 Forbidden block. |
| **A.18.1.4 Privacy and Protection of PII** | Right to be Forgotten & PII Masking | Ensures compliance with data privacy laws by allowing permanent account erasure and masking emails in logs. | Click "Delete Account" in the user profile to erase data, then check `audit_log` to see emails masked as `a****@example.com`. |
| **A.12.1.2 Change Management** | PHP Error Suppression | Prevents the application from leaking sensitive server paths and code structure during crashes. | Check the `php-errors.log` file in the project folder to see errors logged securely instead of being displayed on the public UI. |

> [!TIP]
> **Downloadable Excel File Available**
> A `.csv` file version of this table has been automatically generated in your project root at `C:\xampp\htdocs\RGreenMart-Security\ISO_27001_Implementation_Checklist.csv`. You can double-click this file to open it directly in Excel!
