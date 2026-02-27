<?php
    include '../config/connect.php';
    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    // Use correct session variables and staff table
    if (!isset($_SESSION['staff_email']) || !isset($_SESSION['staff_role']) || $_SESSION['staff_role'] !== 'staff') {
        header('Location: ../auth/staff_login.php');
        exit();
    }

    $email = $_SESSION['staff_email'];
    $stmt = $conn->prepare("SELECT * FROM staff WHERE email = ?");
    $stmt->execute([$email]);
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$staff) {
        header('Location: ../auth/staff_login.php');
        exit();
    }

    $staff_id = $staff['staff_id'];
    $staff_name = $staff['first_name'] . ' ' . $staff['last_name'];

    // Get statistics
    $total_products = $conn->query("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn();
    $total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $pending_orders = $conn->query("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'")->fetchColumn();
    $total_revenue = $conn->query("SELECT IFNULL(SUM(total_amount), 0) FROM orders WHERE payment_status = 'completed'")->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Staff Dashboard</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/staffstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    <div class="main-container">
        <?php include '../components/staff_header.php'; ?>

        <section class="dashboard">
            <div class="heading">
                <h1>Staff Dashboard</h1>
                <img src="../assets/images/seperator-img.png">
            </div>

            <div class="box_container">
                <div class="box">
                    <h3><?= $total_products; ?></h3>
                    <p>Total Products</p>
                    <a href="manage_products.php" class="btn">View Products</a>
                </div>

                <div class="box">
                    <h3><?= $total_orders; ?></h3>
                    <p>Total Orders</p>
                    <a href="manage_orders.php" class="btn">View Orders</a>
                </div>

                <div class="box">
                    <h3><?= $pending_orders; ?></h3>
                    <p>Pending Orders</p>
                    <a href="manage_orders.php" class="btn">Manage Orders</a>
                </div>

                <div class="box">
                    <h3>£<?= number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                    <a href="manage_orders.php" class="btn">View Details</a>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../assets/js/admin.js"></script>

    <?php include('../components/alert.php'); ?>
</body>
</html>
