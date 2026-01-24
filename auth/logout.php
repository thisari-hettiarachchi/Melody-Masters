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

    /* Redirect to home page */
    header('Location: ../home.php');
    exit();
?>
