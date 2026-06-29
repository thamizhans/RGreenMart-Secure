<?php
// ISO 27001 Data Privacy - Right to be Forgotten (Account Erasure)
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/session_manager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/csrf_helper.php';
require_csrf_validation();
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/dbconf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/AuditLogger.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_delete'])) {
    
    // Obfuscate user data before deletion (or soft-delete if preferred)
    // For ISO 27701 compliance, we fully erase the PII from the users table
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        
        AuditLogger::logEvent($conn, 'ACCOUNT_ERASED', $user_id, "User requested account erasure. Data deleted.");
        
        $conn->commit();
        
        session_unset();
        session_destroy();
        header("Location: index.php?msg=account_deleted");
        exit();
        
    } catch (Exception $e) {
        $conn->rollBack();
        die("Error deleting account.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Account</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md text-center">
        <h2 class="text-2xl font-bold text-red-600 mb-4">Delete Account</h2>
        <p class="text-gray-700 mb-6">
            Warning: This action is permanent. All your personal data will be erased from our systems in accordance with data privacy regulations.
        </p>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="confirm_delete" value="1">
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white p-3 rounded-lg font-semibold transition duration-300">
                Yes, Delete My Account
            </button>
            <a href="index.php" class="block mt-4 text-gray-600 hover:underline">Cancel</a>
        </form>
    </div>
</body>
</html>
