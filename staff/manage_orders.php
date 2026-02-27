<?php
include '../config/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['staff_email']) || !isset($_SESSION['staff_role']) || $_SESSION['staff_role'] !== 'staff') {
    header('Location: ../auth/staff_login.php');
    exit();
}

$email = $_SESSION['staff_email'];
$stmt = $conn->prepare("SELECT * FROM staff WHERE email = ?");
$stmt->execute([$email]);
$staff = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$staff) {
    // Staff not found, force logout
    session_unset();
    session_destroy();
    header('Location: ../auth/staff_login.php');
    exit();
}

$staff_id = $staff['staff_id'];

// Handle order status update
if (isset($_POST['update_order'])) {
    $order_id = filter_var($_POST['order_id'], FILTER_SANITIZE_NUMBER_INT);
    $order_status = filter_var($_POST['order_status'], FILTER_SANITIZE_STRING);
    $tracking_number = filter_var($_POST['tracking_number'], FILTER_SANITIZE_STRING);

    $update_stmt = $conn->prepare("UPDATE orders SET order_status = ?, tracking_number = ? WHERE order_id = ?");
    $update_stmt->execute([$order_status, $tracking_number, $order_id]);
    $success_msg[] = "Order updated successfully!";
}

// Handle delete order
if (isset($_GET['delete'])) {
    $delete_id = filter_var($_GET['delete'], FILTER_SANITIZE_NUMBER_INT);
    $delete_stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
    $delete_stmt->execute([$delete_id]);
    header("Location: manage_orders.php");
    exit();
}

// Fetch all orders
$select_orders = $conn->prepare("SELECT o.*, u.username, u.email, u.first_name, u.last_name 
                                  FROM orders o 
                                  JOIN users u ON o.user_id = u.user_id 
                                  ORDER BY o.order_date DESC");
$select_orders->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Manage Orders</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/staffstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    <div class="main-container">
        <?php include '../components/staff_header.php'; ?>

        <section class="show-post">
            <div class="heading">
                <h1>Manage Orders</h1>
                <img src="../assets/images/seperator-img.png">
            </div>

            <div class="box-container">
                <?php
                if ($select_orders->rowCount() > 0) {
                    while ($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                        $order_id = $fetch_order['order_id'];
                        
                        // Get order items
                        $select_items = $conn->prepare("SELECT oi.*, p.product_name 
                                                         FROM order_items oi 
                                                         JOIN products p ON oi.product_id = p.product_id 
                                                         WHERE oi.order_id = ?");
                        $select_items->execute([$order_id]);
                ?>
                <div class="box">
                    <div class="status" style="color: <?php 
                        echo $fetch_order['order_status'] == 'delivered' ? 'green' : 
                            ($fetch_order['order_status'] == 'cancelled' ? 'red' : 'orange'); 
                    ?>">
                        <?= htmlspecialchars($fetch_order['order_status']); ?>
                    </div>
                    
                    <div class="detail">
                        <p>Order ID: <span><?= $order_id; ?></span></p>
                        <p>Customer: <span><?= htmlspecialchars($fetch_order['first_name'] . ' ' . $fetch_order['last_name']); ?></span></p>
                        <p>Email: <span><?= htmlspecialchars($fetch_order['email']); ?></span></p>
                        <p>Order Date: <span><?= date('d M Y', strtotime($fetch_order['order_date'])); ?></span></p>
                        <p>Total Amount: <span>£<?= number_format($fetch_order['total_amount'], 2); ?></span></p>
                        <p>Tracking Number: <span><?= htmlspecialchars($fetch_order['tracking_number'] ?? 'N/A'); ?></span></p>
                        
                        <h4>Shipping Address:</h4>
                        <p><?= htmlspecialchars($fetch_order['shipping_address_line1']); ?></p>
                        <?php if ($fetch_order['shipping_address_line2']): ?>
                            <p><?= htmlspecialchars($fetch_order['shipping_address_line2']); ?></p>
                        <?php endif; ?>
                        <p><?= htmlspecialchars($fetch_order['shipping_city'] . ', ' . $fetch_order['shipping_postal_code']); ?></p>
                        <p><?= htmlspecialchars($fetch_order['shipping_country']); ?></p>
                        
                        <h4>Order Items:</h4>
                        <?php while ($item = $select_items->fetch(PDO::FETCH_ASSOC)): ?>
                            <p><?= htmlspecialchars($item['product_name']); ?> x <?= $item['quantity']; ?> - £<?= number_format($item['subtotal'], 2); ?></p>
                        <?php endwhile; ?>
                    </div>
                    
                    <form action="" method="post" class="flex-btn">
                        <input type="hidden" name="order_id" value="<?= $order_id; ?>">
                        <input type="text" name="tracking_number" placeholder="Tracking Number" class="box">
                        <select name="order_status" class="box" required>
                            <option value="" disabled>Select Status</option>
                            <option value="pending" <?= $fetch_order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?= $fetch_order['order_status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?= $fetch_order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?= $fetch_order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?= $fetch_order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <input type="submit" name="update_order" value="Update Status" class="btn">
                        <a href="manage_orders.php?delete=<?= $order_id; ?>" 
                           class="btn" 
                           onclick="return confirm('Delete this order?');">Delete</a>
                    </form>
                </div>
                <?php
                    }
                } else {
                    echo '<div class="empty"><p>No orders found!</p></div>';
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
