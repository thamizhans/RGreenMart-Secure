<?php
// ISO 27001 Concurrent Session & Access Guard

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/session_manager.php';
}
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/dbconf.php';

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT session_token FROM users WHERE id = ?");
    $stmt->execute([$uid]);
    $db_token = $stmt->fetchColumn();
    
    // If the database token doesn't match the current session token, they logged in somewhere else!
    if (!empty($db_token) && isset($_SESSION['session_token']) && $db_token !== $_SESSION['session_token']) {
        session_unset();
        session_destroy();
        header("Location: /RGreenMart-Security/login.php?error=concurrent_login");
        exit();
    }
}
?>
