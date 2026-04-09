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
$admin_id = $admin['user_id'] ?? null;

// Get product details
if (isset($_GET['post_id'])) {
    $product_id = filter_var($_GET['post_id'], FILTER_SANITIZE_NUMBER_INT);

    $select_product = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
    $select_product->execute([$product_id]);

    if ($select_product->rowCount() > 0) {
        $product = $select_product->fetch(PDO::FETCH_ASSOC);
    } else {
        $error_msg[] = 'No product found.';
    }
} else {
    header("Location: view_product.php");
    exit();
}

// Delete product
if (isset($_POST['delete'])) {
    $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);

    $check_product = $conn->prepare('SELECT * FROM products WHERE product_id = ?');
    $check_product->execute([$product_id]);
    $product_check = $check_product->fetch(PDO::FETCH_ASSOC);

    if ($product_check) {
        if (!empty($product_check['image_url'])) {
            $image_path = "../uploaded_files/" . $product_check['image_url'];
            if (file_exists($image_path)) unlink($image_path);
        }

        $delete_product = $conn->prepare('DELETE FROM products WHERE product_id = ?');
        $delete_product->execute([$product_id]);

        $success_msg[] = 'Product and its image deleted successfully.';
    } else {
        $error_msg[] = 'Product not found.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Masters - View Product</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
<div class="main-container">
    <?php include '../components/admin_header.php'; ?>
    <section class="read-post">
        <div class="heading">
            <h1>Product Details</h1>
            <img src="../assets/images/seperator-img.png">
        </div>
        <div class="box-container">
            <?php if (isset($product)) { ?>
            <form action="" method="post" class="box">
                <input type="hidden" name="product_id" value="<?= $product['product_id']; ?>">

                <div class="image-wrapper">
                    <?php if (!empty($product['image_url'])) { ?>
                        <img src="../uploaded_files/<?= $product['image_url']; ?>" class="image" alt="Product Image">
                    <?php } ?>
                    <div class="status" style="color: <?= $product['status'] == 'active' ? 'limegreen' : 'coral'; ?>">
                        <?= $product['status']; ?>
                    </div>
                </div>

                <div class="details-buttons-wrapper">
                    <div class="price">£<?= $product['price']; ?></div>
                    <div class="title"><?= $product['product_name']; ?></div>
                    <div class="product-more-info">
                        Category ID: <?= htmlspecialchars($product['category_id']); ?> |
                        Brand: <?= htmlspecialchars($product['brand']); ?>
                    </div>

                    <div class="product-description">
                        <strong>Description:</strong><br>
                        <?= nl2br(htmlspecialchars($product['description'] ?? 'No description.')); ?>
                    </div>
                    <div class="product-specifications" style="margin-top:1em;">
                        <strong>Specifications:</strong><br>
                        <?= nl2br(htmlspecialchars($product['specifications'] ?? 'No specifications.')); ?>
                    </div>

                    <div class="flex-btn">
                        <a href="edit_product.php?id=<?= $product['product_id']; ?>" class="btn">Edit</a>
                        <button type="submit" name="delete" class="btn" onclick="return confirm('Delete this product?');">Delete</button>
                        <a href="view_product.php" class="btn">Go back</a>
                    </div>
                </div>
            </form>
            <?php } else { ?>
            <div class="empty">
                <p>No products found! <br> <a href="add_product.php" class="btn" style="margin-top:1.5rem">Add Products</a></p>
            </div>
            <?php } ?>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../assets/js/admin.js"></script>
<?php include('../components/alert.php'); ?>
</body>
</html>
