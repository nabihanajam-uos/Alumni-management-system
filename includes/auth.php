<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /universal/login.php");
        exit();
    }
}

function require_role($role)
{
    require_login();
    if ($_SESSION['role'] !== $role) {
        // Allow super_admin to access admin pages automatically
        if ($role === 'admin' && $_SESSION['role'] === 'super_admin') {
            return;
        }
        die("Access Denied: You do not have permission to view this page.");
    }
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}
?>