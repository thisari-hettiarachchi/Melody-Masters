<?php 
include '../config/connect.php';

session_start();
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['admin_email']) || !isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../auth/admin_login.php');
    exit();
}
$admin_email = $_SESSION['admin_email'];
$fetch_admin = $conn->prepare("SELECT * FROM `admins` WHERE email = ?");
$fetch_admin->execute([$admin_email]);

if ($fetch_admin->rowCount() > 0) {
    $fetch_profile = $fetch_admin->fetch(PDO::FETCH_ASSOC);
    $admin_id = $fetch_profile['user_id']; 
} else {
    header('Location: ../auth/admin_login.php');
    exit();
}

// Count total products
$select_products = $conn->prepare("SELECT * FROM `products`");
$select_products->execute(); 
$number_of_products = $select_products->rowCount();

// Count total orders
$select_orders = $conn->prepare("SELECT * FROM `orders`");
$select_orders->execute(); 
$number_of_orders = $select_orders->rowCount();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Masters - Admin Profile</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    
</head>

<body>

    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <div class="seller-profile">
            <div class="heading">
                <h1>Profile Details</h1>
                <img src="../assets/images/seperator-img.png">
            </div>
            <div class="details">
                <div class="seller">
                    <img src="../assets/images/default-avatar.png" class="logo-img" width="100">
                    <h3 class="name"><?= htmlspecialchars(($fetch_profile['first_name'] ?? '') . ' ' . ($fetch_profile['last_name'] ?? '')); ?></h3>
                    <span>Admin</span>
                    <a href="update.php" class="btn">Update Profile</a>
                </div>
                <div class="flex">
                    <div class="box">
                        <span><?= $number_of_products; ?></span>
                        <p>Total Products</p>
                        <a href="view_product.php" class="btn">View Products</a>
                    </div>
                    <div class="box">
                        <span><?= $number_of_orders; ?></span>
                        <p>Total Orders</p>
                        <a href="admin_order.php" class="btn">View Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    
    <script src="../assets/js/admin.js"></script>

    <?php include('../components/alert.php'); ?>

</body>

</html>
