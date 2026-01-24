<?php 
include '../config/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$stmt = $conn->prepare("SELECT user_id, first_name, last_name FROM users WHERE email = ? AND role = 'admin'");
$stmt->execute([$email]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
$admin_id = $admin['admin_id'] ?? null;
$admin_name = $admin['name'] ?? 'Admin';

// Update product
if (isset($_POST['update'])) {
    $product_id = $_POST['product_id'] ?? null;
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');
    $category = htmlspecialchars($_POST['category'], ENT_QUOTES, 'UTF-8');
    $brand = htmlspecialchars($_POST['brand'], ENT_QUOTES, 'UTF-8');
    $stock = htmlspecialchars($_POST['stock'], ENT_QUOTES, 'UTF-8');
    $sizes = htmlspecialchars($_POST['sizes'], ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars($_POST['status'], ENT_QUOTES, 'UTF-8');
    $colors = htmlspecialchars($_POST['colors'], ENT_QUOTES, 'UTF-8');

    $update_product = $conn->prepare(
        "UPDATE `products` SET product_name = ?, price = ?, category_id = ?, brand = ?, stock_quantity = ?, status = ?, specifications = ?, product_type = ? WHERE product_id = ?"
    );        
    $update_product->execute([$name, $price, $category, $brand, $stock, $status, $sizes, $colors, $product_id]);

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
    $product_id = $_POST['product_id'];
    $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

    $check_product = $conn->prepare('SELECT * FROM products WHERE product_id = ?');
    $check_product->execute([$product_id]);
    $product = $check_product->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (!empty($product['image_url']) && file_exists('../uploaded_files/' . $product['image_url'])) {
            unlink('../uploaded_files/' . $product['image_url']);
        }

        $delete_product = $conn->prepare('DELETE FROM products WHERE product_id = ?');
        $delete_product->execute([$product_id]);

        $success_msg[] = 'Product deleted successfully.';
    } else {
        $error_msg[] = 'Product not found.';
    }
}

// Delete image only
if (isset($_POST['delete_image'])) {
    $product_id = $_POST['product_id'];
    $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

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

    <title>StepUpShoes - Edit Products</title>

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
                <h1>Edit Products</h1>
                <img src="../assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php 
                $select_products = $conn->prepare("SELECT * FROM `products` ORDER BY product_id DESC");
                $select_products->execute();

                if ($select_products->rowCount() > 0) {
                    while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <div class="form-container">
                    <form action="" method="post" enctype="multipart/form-data" class="box">
                        <input type="hidden" name="old_img" value="<?= $fetch_products['image_url']; ?>">
                        <input type="hidden" name="product_id" value="<?= $fetch_products['product_id']; ?>">

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Status<span>*</span></p>
                                <select name="status" class="box">
                                    <option value="<?= $fetch_products['status']; ?>" selected><?= $fetch_products['status'] ?></option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="input-field">
                                <p>Product Name<span>*</span></p>
                                <input type="text" name="name" value="<?= $fetch_products['product_name']; ?>" class="box">
                            </div>
                        </div>

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Price <span>*</span></p>
                                <input type="number" name="price" value="<?= $fetch_products['price']; ?>" placeholder="Add product price" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Product Stock <span>*</span></p>
                                <input type="number" name="stock" value="<?= $fetch_products['stock_quantity']; ?>" min="0" max="999999999" placeholder="Add product stock" required class="box">
                            </div>
                        </div>

                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Category <span>*</span></p>
                                <input type="text" name="category" value="<?= $fetch_products['category_id']; ?>" placeholder="Add product category" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Product Brand <span>*</span></p>
                                <input type="text" name="brand" value="<?= $fetch_products['brand']; ?>" placeholder="Add product brand" required class="box">
                            </div>
                        </div>

                        <div class="form-box">
                            <div class="input-field">
                                <p>Available Sizes <span>*</span></p>
                                <input type="text" name="sizes" value="<?= htmlspecialchars($fetch_products['specifications'] ?? ''); ?>" placeholder="Add available sizes" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Available Colors <span>*</span></p>
                                <input type="text" name="colors" value="<?= htmlspecialchars($fetch_products['product_type'] ?? ''); ?>" placeholder="Add available colors" required class="box">
                            </div>
                        </div>

                        <div class="input-field product-image-box">
                            <p>Product Image<span>*</span></p>
                            <div class="image-row">
                                <input type="file" name="image" accept="image/*" class="box">
                                <?php if ($fetch_products['image_url'] != ''): ?>
                                    <img src="../uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                                <?php endif; ?>
                            </div>
                            <?php if ($fetch_products['image_url'] != ''): ?>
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
                <?php 
                    }
                } else {
                    echo '<div class="empty"><p>No products added yet! <br> <a href="add_product.php" class="btn" style="margin-top: 1.5rem">Add Products</a></p></div>';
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
