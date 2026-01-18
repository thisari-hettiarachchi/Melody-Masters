<?php 
include '../components/connect.php';

session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

// Check if admin is logged in
if (isset($_SESSION['email'])) {
    $admin_email = $_SESSION['email'];
} else {
    header('location:login.php'); 
    exit;
}

// Fetch admin profile
$fetch_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ?");
$fetch_admin->execute([$admin_email]);

if ($fetch_admin->rowCount() > 0) {
    $fetch_profile = $fetch_admin->fetch(PDO::FETCH_ASSOC);
    $admin_id = $fetch_profile['admin_id']; 
} else {
    header('location:login.php'); 
    exit;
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

    <title>StepUpShoes - Admin Profile Page</title>

    <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">
    
    <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    
</head>

<body>

    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <div class="seller-profile">
            <div class="heading">
                <h1>Profile Details</h1>
                <img src="../images/seperator-img.png">
            </div>
            <div class="details">
                <div class="seller">
                    <?php if(!empty($fetch_profile['image'])): ?>
                        <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" class="logo-img" width="100">
                    <?php else: ?>
                        <img src="../images/default-avatar.png" class="logo-img" width="100">
                    <?php endif; ?>
                    <h3 class="name"><?= htmlspecialchars($fetch_profile['name']); ?></h3>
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
    
    <script src="../js/admin.js"></script>

    <?php include('../components/alert.php'); ?>

</body>

</html>
