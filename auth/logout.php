<?php
    session_start();

    $_SESSION = [];

    /* Unset and destroy session */
    session_unset();
    session_destroy();

    /* Remove user_id cookie if exists */
    if (isset($_COOKIE['user_id'])) {
        setcookie('user_id', '', time() - 3600, '/');
    }

    // Redirect based on role
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: ../auth/admin_login.php');
            exit();
        } elseif ($_SESSION['role'] === 'staff') {
            header('Location: ../auth/staff_login.php');
            exit();
        }
    }
    // Default: user
    header('Location: ../home.php');
    exit();
?>
