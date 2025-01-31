<?php 
    include 'components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (isset($_SESSION['email'])) {
        $seller_email = $_SESSION['email'];
    } else {
        header('location:login.php'); 
        exit;
    }

    $fetch_seller = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
    $fetch_seller->execute([$seller_email]);

    if ($fetch_seller->rowCount() > 0) {
        $fetch_profile = $fetch_seller->fetch(PDO::FETCH_ASSOC);
        $seller_id = $fetch_profile['id']; 
    } else {
        header('location:login.php'); 
        exit;
    }

    $select_products = $conn->prepare("SELECT * FROM `product` WHERE seller_id = ?");
    $select_products->execute([$seller_id]);
    $total_products = $select_products->rowCount();

    $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ?");
    $select_orders->execute([$seller_id]);
    $total_orders = $select_orders->rowCount();
?>



<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - User Login Page</title>

        <link rel="stylesheet" type="text/css" href="css/styles.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>


            <div class="user-profile">
                <div class="heading">
                    <h1>Profile Details</h1>
                    <img src="images/seperator-img.png">
                </div>
                <div class="details">
                    <div class="user">
                        <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" class="logo-img" width="100">
                        <h3 class="name"><?= htmlspecialchars($fetch_profile['name']); ?></h3>
                        <span>User</span>
                        <a href="update.php" class="btn">Update Profile</a>
                    </div>
                    <div class="flex">
                        <div class="box">
                                <i class="bx bxs-folder-minus"></i>
                                <span><?= $total_orders; ?></span>
                                <p>Total Orders</p>
                                <a href="order.php" class="btn">View Orders</a>
                        </div>
                        <div class="box">
                            <i class="bx bxs-chat"></i>
                            <span><?= $total_message; ?></span>
                            <p>Total Messages</p>
                            <a href="message.php" class="btn">View Messages</a>
                        </div>
                    </div>
                </div>
            </div>


        <script src="js/scripts.js"></script>
        <script src="js/adminscript.js"></script>

        <?php include('components/alert.php'); ?>

        </body>

</html>