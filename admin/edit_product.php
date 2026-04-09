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
$admin_name = trim(($admin['first_name'] ?? '') . ' ' . ($admin['last_name'] ?? ''));

// Require a product id to edit
$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($product_id <= 0) {
    header("Location: view_product.php");
    exit();
}

// Fetch the selected product once
$product_stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ? LIMIT 1");
$product_stmt->execute([$product_id]);
$product = $product_stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: view_product.php");
    exit();
}

$categories = $conn->query("SELECT category_id, category_name, parent_category_id FROM categories ORDER BY category_id ASC")->fetchAll(PDO::FETCH_ASSOC);
$brands = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand ASC")->fetchAll(PDO::FETCH_ASSOC);

$category_lookup = [];
foreach ($categories as $cat_row) {
    $category_lookup[$cat_row['category_id']] = $cat_row['category_name'];
}

// Update product
if (isset($_POST['update'])) {
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');

    $category = isset($_POST['category']) ? (int)$_POST['category'] : $product['category_id'];
    $brand = isset($_POST['brand']) ? $_POST['brand'] : $product['brand'];
    $stock = htmlspecialchars($_POST['stock'], ENT_QUOTES, 'UTF-8');
    $details = htmlspecialchars($_POST['details'], ENT_QUOTES, 'UTF-8');
    $specifications = htmlspecialchars($_POST['specifications'], ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars($_POST['status'], ENT_QUOTES, 'UTF-8');
    $product_type = isset($_POST['product_type']) ? $_POST['product_type'] : $product['product_type'];
    $product_type = in_array($product_type, ['physical', 'digital'], true) ? $product_type : 'physical';

    $update_product = $conn->prepare(
        "UPDATE `products` SET product_name = ?, price = ?, category_id = ?, brand = ?, stock_quantity = ?, status = ?, description = ?, specifications = ?, product_type = ? WHERE product_id = ?"
    );
    $update_product->execute([$name, $price, $category, $brand, $stock, $status, $details, $specifications, $product_type, $product_id]);

    $product_stmt->execute([$product_id]);
    $product = $product_stmt->fetch(PDO::FETCH_ASSOC);

    $old_image = $_POST['old_img'];
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' . $image;

    if (!empty($image)) {
        if ($_FILES['image']['size'] > 2000000) {
            $warning_msg[] = 'Image is too large. Please upload an image under 2MB.';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);

            $update_image = $conn->prepare("UPDATE `products` SET image_url = ? WHERE product_id = ?");
            $update_image->execute([$image, $product_id]);

            if (!empty($old_image) && file_exists('../uploaded_files/' . $old_image)) {
                unlink('../uploaded_files/' . $old_image);
            }
        }
    }

    $success_msg[] = 'Product details updated successfully.';
}

// Delete product
if (isset($_POST['delete'])) {
    $delete_id = $product_id;

    $check_product = $conn->prepare('SELECT * FROM products WHERE product_id = ?');
    $check_product->execute([$delete_id]);
    $product = $check_product->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (!empty($product['image_url']) && file_exists('../uploaded_files/' . $product['image_url'])) {
            unlink('../uploaded_files/' . $product['image_url']);
        }

        $delete_product = $conn->prepare('DELETE FROM products WHERE product_id = ?');
        $delete_product->execute([$delete_id]);

        $success_msg[] = 'Product deleted successfully.';
    } else {
        $error_msg[] = 'Product not found.';
    }
}

// Delete image only
if (isset($_POST['delete_image'])) {
    $select_product = $conn->prepare('SELECT * FROM products WHERE product_id = ?');
    $select_product->execute([$product_id]);
    $product = $select_product->fetch(PDO::FETCH_ASSOC);

    if ($product && !empty($product['image_url']) && file_exists('../uploaded_files/' . $product['image_url'])) {
        unlink('../uploaded_files/' . $product['image_url']);

        $update_image = $conn->prepare('UPDATE products SET image_url = NULL WHERE product_id = ?');
        $update_image->execute([$product_id]);

        $success_msg[] = 'Image deleted successfully.';
    } else {
        $error_msg[] = 'No image to delete.';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Masters - Edit Product</title>

<link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    
</head>

<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <section class="post-editor">
            <div class="heading">
                <h1>Edit Product</h1>
                <img src="../assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="form-container">
                    <form action="" method="post" enctype="multipart/form-data" class="box">
                        <input type="hidden" name="old_img" value="<?= $product['image_url']; ?>">
                        <input type="hidden" name="product_id" value="<?= $product['product_id']; ?>">

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Status<span>*</span></p>
                                <select name="status" class="box">
                                    <option value="<?= $product['status']; ?>" selected><?= $product['status'] ?></option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="input-field">
                                <p>Product Name<span>*</span></p>
                                <input type="text" name="name" value="<?= $product['product_name']; ?>" class="box">
                            </div>
                        </div>

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Price <span>*</span></p>
                                <input type="number" name="price" value="<?= $product['price']; ?>" placeholder="Add product price" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Product Stock <span>*</span></p>
                                <input type="number" name="stock" value="<?= $product['stock_quantity']; ?>" min="0" max="999999999" placeholder="Add product stock" required class="box">
                            </div>
                        </div>

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Category <span>*</span></p>
                                <select name="category" required class="box">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <?php
                                            $parent_name = '';
                                            if (!empty($cat['parent_category_id']) && isset($category_lookup[$cat['parent_category_id']])) {
                                                $parent_name = $category_lookup[$cat['parent_category_id']] . ' > ';
                                            }
                                        ?>
                                        <option value="<?= $cat['category_id']; ?>" <?= ($product['category_id'] == $cat['category_id']) ? 'selected' : '' ?>><?= htmlspecialchars($parent_name . $cat['category_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="input-field">
                                <p>Product Brand <span>*</span></p>
                                <select name="brand" required class="box">
                                    <option value="">Select Brand</option>
                                    <?php foreach ($brands as $b): ?>
                                        <option value="<?= htmlspecialchars($b['brand']); ?>" <?= ($product['brand'] == $b['brand']) ? 'selected' : '' ?>><?= htmlspecialchars($b['brand']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Type <span>*</span></p>
                                <select name="product_type" required class="box">
                                    <option value="">Select Product Type</option>
                                    <option value="physical" <?= ($product['product_type'] == 'physical') ? 'selected' : '' ?>>Physical</option>
                                    <option value="digital" <?= ($product['product_type'] == 'digital') ? 'selected' : '' ?>>Digital</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Details <span>*</span></p>
                                <textarea name="details" placeholder="Enter product details" required class="box"><?= htmlspecialchars($product['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="input-field">
                                <p>Specifications <span>*</span></p>
                                <textarea name="specifications" placeholder="Enter product specifications" required class="box"><?= htmlspecialchars($product['specifications'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div class="input-field product-image-box">
                            <p>Product Image<span>*</span></p>
                            <div class="image-row">
                                <input type="file" name="image" accept="image/*" class="box">
                                <?php if ($product['image_url'] != ''): ?>
                                    <img src="../uploaded_files/<?= $product['image_url']; ?>" class="image">
                                <?php endif; ?>
                            </div>
                            <?php if ($product['image_url'] != ''): ?>
                                <div class="flex-btn">
                                    <input type="submit" name="delete_image" class="btn" value="Delete Image">
                                    <input type="button" class="btn" value="Go Back" onclick="window.location.href='view_product.php'">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex-btn">
                            <input type="submit" name="update" value="Update Product" class="btn">
                            <input type="submit" name="delete" value="Delete Product" class="btn" onclick="return confirm('Delete this product?');">
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../assets/js/admin.js"></script>
    <?php include('../components/alert.php'); ?>
</body>
</html>
