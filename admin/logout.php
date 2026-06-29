<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/RGreenMart-Security/includes/session_manager.php';
session_destroy();
header('Location: admin_login.php');
exit;
?>