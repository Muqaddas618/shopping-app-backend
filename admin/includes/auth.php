<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function requireAdmin() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit();
    }
}

function isAdminLoggedIn() {
    return !empty($_SESSION['admin_id']);
}

function adminName() {
    return $_SESSION['admin_name'] ?? 'Admin';
}
?>