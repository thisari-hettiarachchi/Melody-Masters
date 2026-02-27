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
$stmt = $conn->prepare("SELECT admin_id, first_name, last_name FROM admins WHERE email = ?");
$stmt->execute([$admin_email]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
$admin_id = $admin['admin_id'] ?? null;
$admin_name = trim(($admin['first_name'] ?? '') . ' ' . ($admin['last_name'] ?? ''));

// Update payment status
if (isset($_POST['update_order'])) {
    $order_id = filter_var($_POST['order_id'], FILTER_SANITIZE_NUMBER_INT);  
    $update_payment = filter_var($_POST['update_payment'], FILTER_SANITIZE_STRING); 

    $update_pay = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE order_id = ?");
    $update_pay->execute([$update_payment, $order_id]);
    
    $success_msg[] = 'Order Payment Status Updated';
}

// Delete order
if (isset($_POST['delete_order'])) {
    $delete_id = filter_var($_POST['order_id'], FILTER_SANITIZE_NUMBER_INT); 

    $verify_delete = $conn->prepare("SELECT * FROM `orders` WHERE order_id = ?");
    $verify_delete->execute([$delete_id]);

    if ($verify_delete->rowCount() > 0) {
        $delete_order = $conn->prepare("DELETE FROM `orders` WHERE order_id = ?");
        $delete_order->execute([$delete_id]);

        $success_msg[] = 'Order Deleted';
    } else {
        $warning_msg[] = 'Order Already Deleted';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Masters - Orders</title>

<link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

</head>
<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <section class="order-container">
            <div class="heading">
                <h1>Orders</h1>
                <img src="../assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                // Filter by order status if provided
                $query = "
                    SELECT o.*, u.first_name, u.last_name, u.username, u.email
                    FROM orders o
                    LEFT JOIN users u ON o.user_id = u.user_id";
                $params = [];
                
                if (isset($_GET['status']) && $_GET['status'] !== '') {
                    $order_status = filter_var($_GET['status'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                    $query .= " WHERE o.order_status = ?";
                    $params[] = $order_status;
                }
                
                $query .= " ORDER BY o.order_id DESC";
                
                // Select orders joined with users to get user info
                $select_orders = $conn->prepare($query);
                $select_orders->execute($params);

                if ($select_orders->rowCount() > 0) {
                    while($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="box">
                    <div class="status" style="color: <?= $fetch_order['order_status'] == 'pending' ? 'coral' : 'limegreen'; ?>">
                        <?= ucfirst($fetch_order['order_status']); ?>
                    </div>
                    <div class="details">
                        <p>User Name: <span><?= $fetch_order['first_name'] . ' ' . $fetch_order['last_name']; ?></span></p>
                        <p>User Id: <span><?= $fetch_order['user_id']; ?></span></p>
                        <p>Placed on: <span><?= $fetch_order['order_date']; ?></span></p>
                        <p>User Email: <span><?= $fetch_order['email']; ?></span></p>
                        <p>Total Price: <span>£<?= $fetch_order['total_amount']; ?></span></p>
                        <p>Payment Method: <span><?= $fetch_order['payment_method']; ?></span></p>
                        <p>Payment Status: <span><?= $fetch_order['payment_status']; ?></span></p>
                        <p>User Address: <span><?= $fetch_order['shipping_address_line1'] . ' ' . $fetch_order['shipping_address_line2'] . ', ' . $fetch_order['shipping_city'] . ', ' . $fetch_order['shipping_postal_code'] . ', ' . $fetch_order['shipping_country']; ?></span></p>
                    </div>
                    <form action="" method="post">
                        <input type="hidden" name="order_id" value="<?= $fetch_order['order_id']; ?>">
                        <select name="update_payment" class="update_payment" style="width:90%;">
                            <option disabled selected><?= $fetch_order['payment_status']; ?></option>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="failed">Failed</option>
                        </select>
                        <div class="flex-btn">
                            <input type="submit" name="update_order" value="Update Payment" class="btn">
                            <input type="submit" name="delete_order" value="Delete Order" class="btn" onclick="return confirm('Delete this order?');">
                        </div>
                    </form>
                </div>
                <?php
                    }
                } else {
                    echo '<div class="empty"><p>No Orders Placed Yet!</p></div>';
                }
                ?>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../assets/js/admin.js"></script>
    <?php include('../components/alert.php'); ?>
</body>
</html>
