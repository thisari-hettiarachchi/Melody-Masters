<?php
include '../config/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    $stmt = $conn->prepare("SELECT user_id, first_name, last_name FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $admin_id = $admin['user_id'];
        $admin_name = trim(($admin['first_name'] ?? '') . ' ' . ($admin['last_name'] ?? ''));
        $admin_image = '../assets/images/default-avatar.png';
    } else {
        $admin_id = null;
        $admin_name = null;
        $admin_image = null;
    }
} else {
    header("Location: login.php");
    exit();
}

// Fetch counts
$number_of_msg = $conn->query("SELECT COUNT(*) FROM `message`")->fetchColumn();
$number_of_products = $conn->query("SELECT COUNT(*) FROM `products`")->fetchColumn();
$number_of_active_products = $conn->query("SELECT COUNT(*) FROM `products` WHERE status = 'active'")->fetchColumn();
$number_of_deactive_products = $conn->query("SELECT COUNT(*) FROM `products` WHERE status = 'inactive'")->fetchColumn();
$number_of_users = $conn->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
$number_of_orders = $conn->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();
$number_of_confirm_orders = $conn->query("SELECT COUNT(*) FROM `orders` WHERE order_status = 'processing'")->fetchColumn();
$number_of_canceled_orders = $conn->query("SELECT COUNT(*) FROM `orders` WHERE order_status = 'cancelled'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>StepUpShoes - Admin Dashboard</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="dashboard">
            <div class="heading">
                <h1>Dashboard</h1>
                <img src="../assets/images/seperator-img.png">
            </div>

            <!-- Logged-in Admin Info -->
            <div class="box_container">
                <div class="box">
                    <h3>Welcome!</h3>
                    <p><?= htmlspecialchars($admin_name); ?></p>
                    <a href="update.php" class="btn">Update Profile</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_msg; ?></h3>
                    <p>Unread Messages</p>
                    <a href="admin_message.php" class="btn">See Messages</a>
                </div>
            </div>

            <div class="box_container">
                <div class="box">
                    <h3><?= $number_of_products; ?></h3>
                    <p>Products Added</p>
                    <a href="add_product.php" class="btn">Add Product</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_active_products; ?></h3>
                    <p>Total Active Products</p>
                    <a href="view_product.php" class="btn">Active Products</a>
                </div>
            </div>

            <div class="box_container">
                <div class="box">
                    <h3><?= $number_of_deactive_products; ?></h3>
                    <p>Total Inactive Products</p>
                    <a href="view_product.php?status=inactive" class="btn">View Inactive Products</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_users; ?></h3>
                    <p>User Accounts</p>
                    <a href="user_account.php" class="btn">See Users</a>
                </div>
            </div>

            <div class="box_container">
                <div class="box">
                    <h3><?= $number_of_orders; ?></h3>
                    <p>Total Orders Placed</p>
                    <a href="admin_order.php" class="btn">Total Orders</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_confirm_orders; ?></h3>
                    <p>Processing Orders</p>
                    <a href="admin_order.php?status=processing" class="btn">Confirm Orders</a>
                </div>
            </div>

            <div class="box_container">
                <div class="box">
                    <h3><?= $number_of_canceled_orders; ?></h3>
                    <p>Total Canceled Orders</p>
                    <a href="admin_order.php?status=cancelled" class="btn">View Canceled Orders</a>
                </div>
            </div>

        </section>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../assets/js/admin.js"></script>
<?php include('../components/alert.php'); ?>

</body>
</html>
