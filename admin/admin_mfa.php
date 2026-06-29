<?php
// ISO 27001 Multi-Factor Authentication (Admin)

require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/session_manager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/csrf_helper.php';
require_csrf_validation();
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/AuditLogger.php';

// Check if MFA is actually pending
if (empty($_SESSION['mfa_pending_user'])) {
    header('Location: admin_login.php');
    exit;
}

$error = null;
$username = $_SESSION['mfa_pending_user'];

// Generate OTP if not exists (simulated sending)
if (empty($_SESSION['mfa_otp'])) {
    $_SESSION['mfa_otp'] = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    AuditLogger::logEvent($conn, 'MFA_SENT', null, "MFA code generated for admin: $username");
    // In a real application, email this code to the admin's email.
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted_otp = trim($_POST['otp'] ?? '');
    
    if ($submitted_otp === $_SESSION['mfa_otp']) {
        // Success
        unset($_SESSION['mfa_pending_user']);
        unset($_SESSION['mfa_otp']);
        
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        
        // Concurrent Session Logic
        $_SESSION['session_token'] = bin2hex(random_bytes(32));
        $conn->prepare("UPDATE admin_users SET session_token = ? WHERE username = ?")->execute([$_SESSION['session_token'], $username]);

        AuditLogger::logEvent($conn, 'ADMIN_LOGIN_SUCCESS', null, "Admin logged in successfully: $username");
        
        header('Location: Manageitems.php');
        exit;
    } else {
        $error = "Invalid OTP code.";
        AuditLogger::logEvent($conn, 'MFA_FAILED', null, "Invalid MFA attempt for admin: $username");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin MFA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-green-600 mb-6">Security Verification (MFA)</h2>
        
        <div class="bg-blue-50 text-blue-800 p-4 rounded mb-6 text-sm">
            <strong>DEV MODE:</strong> Your MFA Code is: <span class="font-bold text-lg"><?= $_SESSION['mfa_otp'] ?></span>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?= csrf_field() ?>
            <label class="block text-gray-700 font-medium mb-1">Enter 6-digit OTP</label>
            <input type="text" name="otp" required maxlength="6"
                   class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none mb-4"
                   placeholder="123456">

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg font-semibold transition duration-300">
                Verify & Login
            </button>
        </form>
    </div>
</body>
</html>
