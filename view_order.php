<?php  
    include 'config/connect.php';

    $user_id = ''; 

    if (isset($_COOKIE['email'])) {
        $email = filter_var($_COOKIE['email'], FILTER_SANITIZE_EMAIL);

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    if (isset($_GET['get_id'])) {
        $get_id = $_GET['get_id'];
    } else {
        header('location:order.php');
        exit();
    }

    if (isset($_POST['cancel'])) {
        $update_order = $conn->prepare("UPDATE `orders` SET order_status = 'cancelled' WHERE order_id = ? AND user_id = ?");
        $update_order->execute([$get_id, $user_id]);

        header('location:view_order.php?get_id=' . $get_id);
        exit();
    }
?>

<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Order Details</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Order Details</h1>
                <p>At Melody Master, we bring you the finest selection of musical instruments and accessories.<br>
                From guitars and keyboards to studio equipment, every product is carefully curated to ensure quality<br>
                and enhance your musical journey.
                </p>
                <span><a href="home.php">Home</a> <i class="bx bxs-right-arrow-alt"></i> <a href="order.php">Orders</a> <i class="bx bxs-right-arrow-alt"></i> Order Details</span>
            </div>
        </div>

        <div class="order-detail">
            <div class="heading">
                <h1>Order #<?= htmlspecialchars($get_id); ?></h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $select_order = $conn->prepare("SELECT * FROM `orders` WHERE order_id = ? AND user_id = ? LIMIT 1");
                    $select_order->execute([$get_id, $user_id]);

                    if ($select_order->rowCount() > 0) {
                        $fetch_order = $select_order->fetch(PDO::FETCH_ASSOC);
                        
                        // Get order items
                        $select_items = $conn->prepare("
                            SELECT oi.*, p.product_name, p.price, p.image_url, p.product_type
                            FROM order_items oi
                            JOIN products p ON oi.product_id = p.product_id
                            WHERE oi.order_id = ?
                        ");
                        $select_items->execute([$get_id]);
                        
                        $status_color = 'orange';
                        if ($fetch_order['order_status'] == 'delivered') $status_color = 'green';
                        elseif ($fetch_order['order_status'] == 'cancelled') $status_color = 'red';
                ?>
                <div class="order-details-card">
                    <div class="order-header-info">
                        <div class="order-meta">
                            <p class="order-date"><i class="bx bxs-calendar-alt"></i> <?= date('d M Y, h:i A', strtotime($fetch_order['order_date'])); ?></p>
                            <span class="status-badge" style="background-color: <?= $status_color; ?>;">
                                <?= ucfirst($fetch_order['order_status']); ?>
                            </span>
                        </div>
                        
                        <?php if ($fetch_order['tracking_number']): ?>
                        <p class="tracking-info"><i class="bx bx-package"></i> Tracking: <?= htmlspecialchars($fetch_order['tracking_number']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="order-items-list">
                        <h3>Order Items</h3>
                        <?php while ($item = $select_items->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="order-item-row">
                            <img src="uploaded_files/<?= htmlspecialchars($item['image_url']); ?>" alt="<?= htmlspecialchars($item['product_name']); ?>" class="item-thumb">
                            <div class="item-info">
                                <h4><?= htmlspecialchars($item['product_name']); ?></h4>
                                <p>Qty: <?= $item['quantity']; ?> × £<?= number_format($item['unit_price'], 2); ?></p>
                                <?php if ($item['product_type'] === 'digital'): ?>
                                    <span class="badge digital"><i class="bx bx-download"></i> Digital</span>
                                    <?php if ($fetch_order['payment_status'] === 'completed'): ?>
                                        <a href="download.php?product_id=<?= $item['product_id']; ?>" class="download-btn">
                                            <i class="bx bx-download"></i> Download
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <p class="item-subtotal">£<?= number_format($item['subtotal'], 2); ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="order-summary-section">
                        <div class="shipping-address">
                            <h3><i class="bx bx-map"></i> Shipping Address</h3>
                            <p><?= htmlspecialchars($fetch_order['shipping_address_line1']); ?></p>
                            <?php if ($fetch_order['shipping_address_line2']): ?>
                                <p><?= htmlspecialchars($fetch_order['shipping_address_line2']); ?></p>
                            <?php endif; ?>
                            <p><?= htmlspecialchars($fetch_order['shipping_city'] . ', ' . $fetch_order['shipping_postal_code']); ?></p>
                            <p><?= htmlspecialchars($fetch_order['shipping_country']); ?></p>
                        </div>
                        
                        <div class="order-totals-section">
                            <h3><i class="bx bx-receipt"></i> Order Summary</h3>
                            <div class="total-row">
                                <span>Subtotal:</span>
                                <span>£<?= number_format($fetch_order['total_amount'] - $fetch_order['shipping_cost'], 2); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Shipping:</span>
                                <span><?= $fetch_order['shipping_cost'] > 0 ? '£' . number_format($fetch_order['shipping_cost'], 2) : 'FREE'; ?></span>
                            </div>
                            <div class="total-row grand-total">
                                <span>Total:</span>
                                <span>£<?= number_format($fetch_order['total_amount'], 2); ?></span>
                            </div>
                            <p class="payment-method"><i class="bx bx-credit-card"></i> <?= ucfirst($fetch_order['payment_method']); ?></p>
                            <p class="payment-status">Payment: <?= ucfirst($fetch_order['payment_status']); ?></p>
                        </div>
                    </div>
                    
                    <div class="order-actions">
                        <?php if ($fetch_order['order_status'] == 'cancelled'): ?>
                            <p class="cancelled-notice"><i class="bx bx-x-circle"></i> This order has been cancelled.</p>
                        <?php elseif ($fetch_order['order_status'] == 'pending'): ?>
                            <form action="" method="post" style="display: inline;">
                                <button type="submit" name="cancel" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this order?');">
                                    <i class="bx bx-x"></i> Cancel Order
                                </button>
                            </form>
                        <?php elseif ($fetch_order['order_status'] == 'delivered'): ?>
                            <p class="delivered-notice"><i class="bx bx-check-circle"></i> Order delivered successfully!</p>
                        <?php endif; ?>
                        <a href="order.php" class="btn"><i class="bx bx-arrow-back"></i> Back to Orders</a>
                    </div>
                </div>
                <?php
                    } else {
                        echo '<p class="empty">Order not found or you do not have permission to view it.</p>';
                    }
                ?>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="assets/js/user.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
</html>
