<?php
// ISO 27001 Secure Session Manager

if (session_status() === PHP_SESSION_NONE) {
    // 1. Enforce strict session mode (prevents session fixation)
    ini_set('session.use_strict_mode', 1);

    // 2. Enforce HTTP Only and Secure flags for session cookies
    ini_set('session.cookie_httponly', 1);
    
    // Use Secure flag if HTTPS is active (will be enforced via .htaccess)
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    
    // 3. Prevent cross-site leakage
    ini_set('session.cookie_samesite', 'Strict');
    
    // 4. Set session garbage collection max lifetime (e.g., 2 hours)
    ini_set('session.gc_maxlifetime', 7200);

    session_start();
}

// 5. Session Inactivity Timeout (15 minutes) - ISO 27001 A.9.2.5
$timeout_duration = 900; // 15 minutes in seconds

if (isset($_SESSION['LAST_ACTIVITY'])) {
    if (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration) {
        // Log out the user if idle
        session_unset();
        session_destroy();
        session_start();
        // Redirect to login (optional, but setting a flag is safer for API calls)
        $_SESSION['timeout'] = true;
    }
}
$_SESSION['LAST_ACTIVITY'] = time();

// 6. Session ID Regeneration (Prevents session hijacking)
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} else if (time() - $_SESSION['CREATED'] > 1800) {
    // Regenerate session ID every 30 minutes
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}
?>
