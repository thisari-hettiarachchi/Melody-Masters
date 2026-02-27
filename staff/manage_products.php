<?php
include '../config/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['staff_email']) || !isset($_SESSION['staff_role']) || $_SESSION['staff_role'] !== 'staff') {
    header("Location: ../auth/staff_login.php");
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
    header("Location: ../auth/staff_login.php");
    exit();
}

$staff_id = $staff['staff_id'];

// Handle delete product
if (isset($_GET['delete'])) {
    $delete_id = filter_var($_GET['delete'], FILTER_SANITIZE_NUMBER_INT);
    $delete_stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $delete_stmt->execute([$delete_id]);
    header("Location: manage_products.php");
    exit();
}

// Fetch all products
$select_products = $conn->prepare("SELECT p.*, c.category_name 
                                    FROM products p 
                                    LEFT JOIN categories c ON p.category_id = c.category_id 
                                    ORDER BY p.created_at DESC");
$select_products->execute();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Manage Products</title>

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
                <h1>Manage Products</h1>
                <img src="../assets/images/seperator-img.png">
            </div>

            <div class="box-container">
                <?php
                if ($select_products->rowCount() > 0) {
                    while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="box">
                    <div class="status" style="color: <?= $fetch_product['status'] == 'active' ? 'green' : 'red'; ?>">
                        <?= htmlspecialchars($fetch_product['status']); ?>
                    </div>
                    
                    <?php if ($fetch_product['image_url']): ?>
                        <img src="../uploaded_files/<?= htmlspecialchars($fetch_product['image_url']); ?>" class="image">
                    <?php else: ?>
                        <img src="../assets/images/default-product.png" class="image">
                    <?php endif; ?>
                    
                    <div class="detail">
                        <div class="price">£<?= number_format($fetch_product['price'], 2); ?></div>
                        <div class="name"><?= htmlspecialchars($fetch_product['product_name']); ?></div>
                        <p class="cat">Category: <span><?= htmlspecialchars($fetch_product['category_name'] ?? 'N/A'); ?></span></p>
                        <p class="cat">Brand: <span><?= htmlspecialchars($fetch_product['brand'] ?? 'N/A'); ?></span></p>
                        <p class="cat">Stock: <span><?= $fetch_product['stock_quantity']; ?></span></p>
                        <p class="cat">Type: <span><?= htmlspecialchars($fetch_product['product_type']); ?></span></p>
                        <?php if ($fetch_product['description']): ?>
                            <p class="content"><?= htmlspecialchars(substr($fetch_product['description'], 0, 100)); ?>...</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex-btn">
                        <a href="edit_product.php?id=<?= $fetch_product['product_id']; ?>" class="btn">Edit</a>
                        <a href="manage_products.php?delete=<?= $fetch_product['product_id']; ?>" 
                           class="btn" 
                           onclick="return confirm('Delete this product?');">Delete</a>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo '<div class="empty"><p>No products found!</p></div>';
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
