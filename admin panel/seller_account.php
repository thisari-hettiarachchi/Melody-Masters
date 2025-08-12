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
                            $select_sellers = $conn->prepare("SELECT * FROM `sellers`");
                            $select_sellers->execute(); 

                            if ($select_sellers->rowCount() > 0) {
                                while ($fetch_sellers = $select_sellers->fetch(PDO::FETCH_ASSOC)){
                                    $seller_id = $fetch_sellers['seller_id'];
                        ?>
                        <div class="box">
                            <img src="../uploaded_files/<?= htmlspecialchars($fetch_sellers['image']); ?>" alt="Seller Image">
                            <p>Seller Id: <span><?= htmlspecialchars($seller_id); ?></span></p>
                            <p>Seller Name: <span><?= htmlspecialchars($fetch_sellers['name']); ?></span></p>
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
