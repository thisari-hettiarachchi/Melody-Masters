<?php 
    include '../components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (isset($_SESSION['email'])) {
        $admin_email = $_SESSION['email'];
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
        
        <title>StepUpShoes - Registered Sellers Page</title>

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
                    <h1>Registered Sellers</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="user">
                    <div class="box-container">
                        <?php 
                            // Fetch all users who are sellers (role = 'admin' or your seller role)
                            $select_sellers = $conn->prepare("SELECT * FROM `users` WHERE role = 'admin'");
                            $select_sellers->execute(); 

                            if ($select_sellers->rowCount() > 0) {
                                while ($fetch_sellers = $select_sellers->fetch(PDO::FETCH_ASSOC)){
                                    $seller_id = $fetch_sellers['user_id'];
                        ?>
                        <div class="box">
                            <?php if(!empty($fetch_sellers['profile_image'] ?? '')): ?>
                                <img src="../uploaded_files/<?= htmlspecialchars($fetch_sellers['profile_image']); ?>" alt="Seller Image">
                            <?php else: ?>
                                <img src="../images/default-user.png" alt="Default Seller Image">
                            <?php endif; ?>
                            <p>Seller Id: <span><?= htmlspecialchars($seller_id); ?></span></p>
                            <p>Seller Name: <span><?= htmlspecialchars($fetch_sellers['first_name'] . ' ' . $fetch_sellers['last_name']); ?></span></p>
                            <p>Seller Email: <span><?= htmlspecialchars($fetch_sellers['email']); ?></span></p>
                        </div>
                        <?php
                                }
                            } else {
                                echo '
                                    <div class="empty">
                                        <p>No Sellers Registered Yet!</p>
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
