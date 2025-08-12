<?php 
    include '../components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (isset($_SESSION['email'])) {
        $seller_email = $_SESSION['email'];
    } else {
        header('location:login.php');
        exit;
    }
    
?>

<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>StepUpShoes -Registered Users Page</title>

        <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">
        
        <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
            <section class="user-container">
                <div class="heading">
                    <h1>Registerd Users</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="user">
                    <div class="box-container">
                        <?php 
                            $select_users = $conn->prepare("SELECT * FROM `users`");
                            $select_users->execute(); 

                            if($select_users->rowCount() > 0) {
                                while ($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)){
                                    $user_id = $fetch_users['user_id'];
        
                        ?>
                        <div class="box">
                            <img src="../uploaded_files/<?= $fetch_users['image'];?>">
                            <p>User Id: <span><?= $user_id; ?></span></p>
                            <p>User Name: <span><?= $fetch_users['name']; ?></span></p>
                            <p>User Email: <span><?= $fetch_users['email']; ?></span></p>
                        </div>
                        <?php
                                }
                            }else{
                                echo '
                                    <div class="empty">
                                        <p>No Users Registered Yet!</p>
                                    </div>
                                ';
                            }
                        ?>
                    </div>
                </div>
            </section>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        
        <script src="../js/admin.js"></script>
        
        <?php include('../components/alert.php'); ?>
    </body>

</html>
