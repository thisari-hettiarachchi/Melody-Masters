<?php
    session_start();

    // Remove all possible session/cookie variables for all roles
    $_SESSION = [];
    session_unset();
    session_destroy();

    // Remove user cookies
    setcookie('user_id', '', time() - 3600, '/');
    setcookie('user_email', '', time() - 3600, '/');
    // Remove admin cookies
    setcookie('admin_id', '', time() - 3600, '/');
    setcookie('admin_email', '', time() - 3600, '/');
    // Remove staff cookies
    setcookie('staff_id', '', time() - 3600, '/');
    setcookie('staff_email', '', time() - 3600, '/');

    header('Location: ../home.php');
    exit();
?>
