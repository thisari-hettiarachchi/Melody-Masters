<?php 
    include_once 'components/connect.php';

    session_start();

    $fetch_profile = null;

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 

        $select_profile = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
        $select_profile->execute([$email]);

        if ($select_profile->rowCount() > 0) {
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        }
    }
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $user_id = $user['user_id']; 
        } else {
            $user_id = ''; 
        }
    } else {
        $user_id = ''; 
    }
?>