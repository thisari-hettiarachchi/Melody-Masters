<?php
    include '../config/connect.php';
    session_start();
    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (!isset($_SESSION['admin_email']) || !isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
        header('Location: ../auth/admin_login.php');
        exit();
    }

    $stmt = $conn->prepare("SELECT admin_id, first_name, last_name FROM admins WHERE email = ?");
    $stmt->execute([$_SESSION['admin_email']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $admin_id = $admin['admin_id'];
        $admin_name = trim(($admin['first_name'] ?? '') . ' ' . ($admin['last_name'] ?? ''));
        $admin_image = '../assets/images/default-avatar.png';
    } else {
        header('Location: ../auth/admin_login.php');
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

    // Low stock products (stock < 10)
    $low_stock_threshold = 10;
    $low_stock_query = $conn->prepare("SELECT * FROM `products` WHERE stock_quantity < ? AND stock_quantity > 0 AND status = 'active' ORDER BY stock_quantity ASC LIMIT 5");
    $low_stock_query->execute([$low_stock_threshold]);
    $low_stock_products = $low_stock_query->fetchAll(PDO::FETCH_ASSOC);
    $low_stock_count = $conn->query("SELECT COUNT(*) FROM `products` WHERE stock_quantity < 10 AND stock_quantity > 0 AND status = 'active'")->fetchColumn();

    // Out of stock products
    $out_of_stock_count = $conn->query("SELECT COUNT(*) FROM `products` WHERE stock_quantity = 0 AND status = 'active'")->fetchColumn();
    $out_of_stock_query = $conn->query("SELECT * FROM `products` WHERE stock_quantity = 0 AND status = 'active' LIMIT 5");
    $out_of_stock_products = $out_of_stock_query->fetchAll(PDO::FETCH_ASSOC);

    // Total revenue: subtract confirmed orders
    $total_completed = $conn->query("SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE payment_status = 'completed'")->fetchColumn();
    $total_confirmed = $conn->query("SELECT COALESCE(SUM(total_amount), 0) FROM `orders` WHERE order_status = 'confirmed'")->fetchColumn();
    $total_revenue = $total_completed - $total_confirmed;

    // Pending orders
    $pending_orders = $conn->query("SELECT COUNT(*) FROM `orders` WHERE order_status = 'pending'")->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Master - Admin Dashboard</title>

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

            <!-- Stock Alerts Section -->
            <?php if ($low_stock_count > 0 || $out_of_stock_count > 0): ?>
            <div class="alert-section">
                <?php if ($out_of_stock_count > 0): ?>
                <div class="alert alert-danger">
                    <i class="bx bx-error-circle"></i>
                    <div class="alert-content">
                        <strong>Out of Stock Alert!</strong>
                        <p><?= $out_of_stock_count; ?> product(s) are currently out of stock.</p>
                    </div>
                    <a href="view_product.php?stock=out" class="alert-action">View Products</a>
                </div>
                <?php endif; ?>
                
                <?php if ($low_stock_count > 0): ?>
                <div class="alert alert-warning">
                    <i class="bx bx-error"></i>
                    <div class="alert-content">
                        <strong>Low Stock Warning!</strong>
                        <p><?= $low_stock_count; ?> product(s) have low stock (less than 10 items).</p>
                    </div>
                    <a href="view_product.php?stock=low" class="alert-action">View Products</a>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Logged-in Admin Info -->
            <div class="box_container">
                <div class="box">
                    <h3>Welcome!</h3>
                    <p><?= htmlspecialchars($admin_name); ?></p>
                    <a href="update.php" class="btn">Update Profile</a>
                </div>
                <div class="box">
                    <h3>£<?= number_format($total_revenue, 2); ?></h3>
                    <p>Total Revenue</p>
                    <a href="admin_order.php" class="btn">View Orders</a>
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
                    <a href="view_product.php?status=active" class="btn">Active Products</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_users; ?></h3>
                    <p>User Accounts</p>
                    <a href="user_account.php" class="btn">See Users</a>
                </div>
            </div>

            <div class="box_container">
                <div class="box <?= $pending_orders > 0 ? 'pending-alert' : ''; ?>">
                    <h3><?= $pending_orders; ?></h3>
                    <p>Pending Orders</p>
                    <a href="admin_order.php?status=pending" class="btn">View Pending</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_orders; ?></h3>
                    <p>All Orders</p>
                    <a href="admin_order.php" class="btn">View All</a>
                </div>
                <div class="box">
                    <h3><?= $number_of_confirm_orders; ?></h3>
                    <p>Processing Orders</p>
                    <a href="admin_order.php?status=processing" class="btn">View Processing</a>
                </div>
            </div>

            <!-- Low Stock Products Section -->
            <?php if (count($low_stock_products) > 0 || count($out_of_stock_products) > 0): ?>
            <div class="stock-alerts-section">
                <div class="section-heading">
                    <h2><i class="bx bx-package"></i> Stock Alerts</h2>
                </div>
                
                <div class="stock-alerts-grid">
                    <?php foreach ($out_of_stock_products as $product): ?>
                    <div class="stock-alert-card out-of-stock">
                        <div class="stock-badge danger">OUT OF STOCK</div>
                        <img src="../uploaded_files/<?= htmlspecialchars($product['image_url']); ?>" alt="<?= htmlspecialchars($product['product_name']); ?>" class="product-thumb">
                        <div class="stock-alert-info">
                            <h4><?= htmlspecialchars($product['product_name']); ?></h4>
                            <p class="brand"><?= htmlspecialchars($product['brand']); ?></p>
                            <p class="stock-count">Stock: <strong>0</strong></p>
                        </div>
                        <a href="edit_product.php?id=<?= $product['product_id']; ?>" class="btn btn-sm">Restock</a>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php foreach ($low_stock_products as $product): ?>
                    <div class="stock-alert-card low-stock">
                        <div class="stock-badge warning">LOW STOCK</div>
                        <img src="../uploaded_files/<?= htmlspecialchars($product['image_url']); ?>" alt="<?= htmlspecialchars($product['product_name']); ?>" class="product-thumb">
                        <div class="stock-alert-info">
                            <h4><?= htmlspecialchars($product['product_name']); ?></h4>
                            <p class="brand"><?= htmlspecialchars($product['brand']); ?></p>
                            <p class="stock-count">Stock: <strong><?= $product['stock_quantity']; ?></strong></p>
                        </div>
                        <a href="edit_product.php?id=<?= $product['product_id']; ?>" class="btn btn-sm">Update Stock</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </section>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../assets/js/admin.js"></script>
<?php include('../components/alert.php'); ?>

</body>
</html>
