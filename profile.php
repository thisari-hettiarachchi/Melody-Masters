<?php 
include 'config/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['email'])) {
    header('location:auth/login.php'); 
    exit;
}

$user_email = $_SESSION['email'];

$fetch_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
$fetch_user->execute([$user_email]);

if ($fetch_user->rowCount() === 0) {
    header('location:auth/login.php'); 
    exit;
}

$fetch_profile = $fetch_user->fetch(PDO::FETCH_ASSOC);
$user_id = $fetch_profile['user_id'];
$user_name = trim($fetch_profile['first_name'] . ' ' . $fetch_profile['last_name']);

$select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
$select_orders->execute([$user_id]);
$total_orders = $select_orders->rowCount();

// Count messages (using correct table name)
$select_message = $conn->prepare("SELECT * FROM `message` WHERE user_id = ?");
$select_message->execute([$user_id]);
$total_message = $select_message->rowCount();

// Count wishlist items
$select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
$select_wishlist->execute([$user_id]);
$total_wishlist = $select_wishlist->rowCount();
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - User Profile Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <div class="user-profile">
            <div class="heading">
                <h1>Profile Details</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="details">
                <div class="user">
                    <img src="assets/images/default-avatar.png" class="logo-img" width="100">
                    <h3 class="name"><?= htmlspecialchars($user_name ?: $fetch_profile['username']); ?></h3>
                    <p class="email"><?= htmlspecialchars($fetch_profile['email']); ?></p>
                    <span>Music Enthusiast</span>
                    <a href="update.php" class="btn">Update Profile</a>
                </div>
                <div class="flex">
                    <div class="box">
                        <div class="icon-text">
                            <i class="bx bxs-shopping-bag"></i>
                            <span><?= $total_orders; ?></span>
                        </div>
                        <p>Orders</p>
                        <a href="order.php" class="btn">View Orders</a>
                    </div>
                    <div class="box">
                        <div class="icon-text">
                            <i class="bx bxs-heart"></i>
                            <span><?= $total_wishlist; ?></span>
                        </div>
                        <p>Wishlist</p>
                        <a href="wishlist.php" class="btn">View Wishlist</a>
                    </div>
                    <div class="box">
                        <div class="icon-text">
                            <i class="bx bxs-chat"></i>
                            <span><?= $total_message; ?></span>
                        </div>
                        <p>Messages</p>
                        <a href="contact-us.php" class="btn">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="assets/js/user.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>

    </body>
</html>
