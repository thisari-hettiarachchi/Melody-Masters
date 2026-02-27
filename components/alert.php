<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Helper to show and clear session messages
    function show_flash($key, $type) {
        if (!empty($_SESSION[$key]) && is_array($_SESSION[$key])) {
            foreach ($_SESSION[$key] as $msg) {
                echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'", "", "'.$type.'");</script>';
            }
            unset($_SESSION[$key]);
        }
    }

    show_flash('success_msg', 'success');
    show_flash('warning_msg', 'warning');
    show_flash('info_msg', 'info');
    show_flash('error_msg', 'error');

    // Fallback to local variables if session not used
    if (isset($success_msg) && is_array($success_msg)) {
        foreach ($success_msg as $msg) {
            echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'", "", "success");</script>';
        }
    }
    if (isset($warning_msg) && is_array($warning_msg)) {
        foreach ($warning_msg as $msg) {
            echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'", "", "warning");</script>';
        }
    }
    if (isset($info_msg) && is_array($info_msg)) {
        foreach ($info_msg as $msg) {
            echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'", "", "info");</script>';
        }
    }
    if (isset($error_msg) && is_array($error_msg)) {
        foreach ($error_msg as $msg) {
            echo '<script>swal("'.htmlspecialchars($msg, ENT_QUOTES).'", "", "error");</script>';
        }
    }
?>