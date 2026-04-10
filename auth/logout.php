<?php
session_start();

if (isset($_SESSION['admin_email']) && isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin') {
    // Admin logout
    $_SESSION = [];
    session_unset();
    session_destroy();
    setcookie('admin_email', '', time() - 3600, '/');
    header('Location: admin_login.php');
    exit();
} elseif (isset($_SESSION['staff_email']) && isset($_SESSION['staff_role']) && $_SESSION['staff_role'] === 'staff') {
    // Staff logout
    $_SESSION = [];
    session_unset();
    session_destroy();
    setcookie('staff_email', '', time() - 3600, '/');
    header('Location: staff_login.php');
    exit();
} elseif (isset($_SESSION['user_email'])) {
    // User logout
    $_SESSION = [];
    session_unset();
    session_destroy();
    setcookie('user_email', '', time() - 3600, '/');
    setcookie('email', '', time() - 3600, '/');
    header('Location: ../home.php');
    exit();
} else {
    // Fallback: clear all and go home
    $_SESSION = [];
    session_unset();
    session_destroy();
    setcookie('user_email', '', time() - 3600, '/');
    setcookie('email', '', time() - 3600, '/');
    setcookie('admin_email', '', time() - 3600, '/');
    setcookie('staff_email', '', time() - 3600, '/');
    header('Location: ../home.php');
    exit();
}
?>
