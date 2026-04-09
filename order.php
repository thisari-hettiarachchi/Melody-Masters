<?php 
include 'config/connect.php';

// Initialize message arrays for alerts
$success_msg = [];
$warning_msg = [];
$error_msg = [];
$info_msg = [];


$user_id = '';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prefer user_id from session or cookie
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} elseif (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    // Fallback: get user_id by email
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
    } elseif (isset($_COOKIE['email'])) {
        $email = filter_var($_COOKIE['email'], FILTER_SANITIZE_EMAIL);
    } else {
        $email = '';
    }
    if (!empty($email)) {
        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }
}

// Check for order success message from checkout
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $order_id = isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : '';
    $success_msg[] = 'Order placed successfully! Order #' . $order_id;
}
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Master - My Orders</title>

    <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

</head>
<body>


<?php include('components/user_header.php'); ?>

<?php if (isset($_GET['download_error']) && $_GET['download_error'] === 'file_not_configured'): ?>
    <div class="alert alert-danger" style="background:#ffeaea;color:#d8000c;padding:15px;margin:20px auto;max-width:600px;border-radius:6px;text-align:center;">
        <i class="fa fa-exclamation-triangle"></i> Download file not configured for this product. Please contact support.
    </div>
<?php endif; ?>

<div class="banner">
    <div class="detail">
        <h1>My Orders</h1>
        <p>
            At Melody Master, we’re committed to delivering your favorite <br>
            musical instruments safely and on time.<br>
            Track your orders and stay updated with the status of each instrument,<br>
            ensuring your music journey continues without interruption.
        </p>
        <span>
            <a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>
            My Orders
        </span>
    </div>
</div>

<div class="orders">
    <div class="heading">
        <h1>My Orders</h1>
        <img src="assets/images/seperator-img.png">
    </div>

    <div class="box-container">
    <?php
        // User not logged in
        if (empty($user_id)) {
            echo '<p class="empty">Please login to view your orders.</p>';
        } else {

            $select_orders = $conn->prepare("
                SELECT o.*,
                (
                    SELECT COUNT(*)
                    FROM `order_items` oi
                    JOIN `products` p ON oi.product_id = p.product_id
                    WHERE oi.order_id = o.order_id AND p.product_type = 'physical'
                ) AS physical_item_count
                FROM `orders` o
                WHERE o.user_id = ?
                ORDER BY o.order_date DESC
            ");
            $select_orders->execute([$user_id]);

            // Logged in but no orders
            if ($select_orders->rowCount() == 0) {
                echo '<p class="empty">No orders placed yet!</p>';
            } else {

                // Orders exist
                while ($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                    $order_id = $fetch_order['order_id'];
                    $is_digital_only = ((int)$fetch_order['physical_item_count'] === 0);
                    
                    // Get order items with product details
                    $select_items = $conn->prepare("
                        SELECT oi.*, p.product_name, p.price, p.image_url, p.product_type
                        FROM `order_items` oi
                        JOIN `products` p ON oi.product_id = p.product_id
                        WHERE oi.order_id = ?
                    ");
                    $select_items->execute([$order_id]);
                    
                    $status_color = '#f59f00';
                    $status_text = ucfirst($fetch_order['order_status']);
                    if ($is_digital_only) {
                        $status_color = '#1e88e5';
                        $status_text = 'Available to Download';
                    } elseif ($fetch_order['order_status'] == 'delivered') {
                        $status_color = 'green';
                    } elseif ($fetch_order['order_status'] == 'cancelled') {
                        $status_color = 'red';
                    }
                    
                    $border_style = ($fetch_order['order_status'] == 'cancelled') ? 'border: 2px solid red;' : '';
    ?>
        <div class="box order-card" style="<?= $border_style; ?>">
            <div class="order-header">
                <div class="order-info">
                    <p class="order-id"><i class="bx bx-receipt"></i> Order #<?= $order_id; ?></p>
                    <p class="date"><i class="bx bxs-calendar-alt"></i> <?= date('d M Y, h:i A', strtotime($fetch_order['order_date'])); ?></p>
                </div>
                <div class="order-status">
                    <span class="status-badge" style="background-color: <?= $status_color; ?>;">
                        <?= $status_text; ?>
                    </span>
                </div>
            </div>
            
            <div class="order-items">
                <?php while ($item = $select_items->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="order-item">
                        <img src="uploaded_files/<?= htmlspecialchars($item['image_url']); ?>" class="item-image" alt="<?= htmlspecialchars($item['product_name']); ?>">
                        <div class="item-details">
                            <h4><?= htmlspecialchars($item['product_name']); ?></h4>
                            <p class="quantity">Qty: <?= $item['quantity']; ?></p>
                            <p class="item-price">£<?= number_format($item['subtotal'], 2); ?></p>
                            
                            <?php if ($item['product_type'] === 'digital'): ?>
                                <span class="badge digital"><i class="bx bx-download"></i> Digital</span>
                                <?php if ($fetch_order['payment_status'] === 'completed'): ?>
                                    <a href="download.php?product_id=<?= $item['product_id']; ?>" class="download-btn">
                                        <i class="bx bx-download"></i> Download
                                    </a>
                                <?php else: ?>
                                    <span class="download-pending">Available after payment</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div class="order-footer">
                <div class="order-totals">
                    <?php if ($fetch_order['shipping_cost'] > 0): ?>
                        <p class="shipping">Shipping: £<?= number_format($fetch_order['shipping_cost'], 2); ?></p>
                    <?php elseif ($fetch_order['shipping_cost'] == 0): ?>
                        <p class="shipping free">Shipping: FREE</p>
                    <?php endif; ?>
                    <p class="total">Total: £<?= number_format($fetch_order['total_amount'], 2); ?></p>
                </div>
                <div class="order-actions">
                    <a href="view_order.php?get_id=<?= $order_id; ?>" class="btn btn-sm">View Details</a>
                    <?php if ($fetch_order['tracking_number']): ?>
                        <p class="tracking"><i class="bx bx-package"></i> Tracking: <?= htmlspecialchars($fetch_order['tracking_number']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php
                }
            }
        }
    ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="assets/js/user.js"></script>

<?php include('components/alert.php'); ?>

</body>
</html>
