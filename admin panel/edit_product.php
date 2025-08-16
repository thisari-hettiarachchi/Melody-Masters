<?php 

    include '../components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];

        $stmt = $conn->prepare("SELECT seller_id FROM sellers WHERE email = ?");
        $stmt->execute([$email]);
        $seller = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($seller) {
            $seller_id = $seller['seller_id'];
        } else {
            $seller_id = null;
        }
    } else {
        header("Location: login.php");
        exit();
    }
    
    //update details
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
            "UPDATE `product` SET name = ?, price = ?, category = ?, brand = ?, stock = ?, status = ?, sizes = ?, colors = ? WHERE product_id = ? AND seller_id = ?"
        );        
        $update_product->execute([$name, $price, $category, $brand, $stock, $status, $sizes, $colors, $product_id, $seller_id]);

        
        $old_image = $_POST['old_img'];
        $image = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $image;

        if (!empty($image)) {
            if ($_FILES['image']['size'] > 2000000) {
                $warning_msg[] = 'Image is too large. Please upload an image under 2MB.';
            } else {
                move_uploaded_file($image_tmp_name, $image_folder);

                $update_image = $conn->prepare("UPDATE `product` SET image = ? WHERE product_id = ? AND seller_id = ?");
                $update_image->execute([$image, $product_id, $seller_id]);

                if (!empty($old_image) && file_exists('../uploaded_files/' . $old_image)) {
                    unlink('../uploaded_files/' . $old_image);
                }
            }
        }

        $success_msg[] = 'Product details updated successfully.';
    }

    // delete product
    if (isset($_POST['delete'])) {
        $product_id = $_POST['product_id'];
        $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

        $check_product = $conn->prepare('SELECT * FROM product WHERE product_id = ? AND seller_id = ?');
        $check_product->execute([$product_id, $seller_id]);
        $product = $check_product->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            if (!empty($product['image'])) {
                $image_path = "../uploaded_files/" . $product['image'];
                
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            $delete_product = $conn->prepare('DELETE FROM product WHERE product_id = ? AND seller_id = ?');
            $delete_product->execute([$product_id, $seller_id]);

            $success_msg[] = 'Product deleted successfully.';
        } else {
            $error_msg[] = 'You are not authorized to delete this product.';
        }
    }

    // delete image
    if (isset($_POST['delete_image'])) {
        $product_id = $_POST['product_id'];
        $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

        $select_product = $conn->prepare('SELECT * FROM product WHERE product_id = ? AND seller_id = ?');
        $select_product->execute([$product_id, $seller_id]);
        $product = $select_product->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            if (!empty($product['image'])) {
                $image_path = "../uploaded_files/" . $product['image'];

                if (file_exists($image_path)) {
                    unlink($image_path);
                }

                $update_image = $conn->prepare('UPDATE product SET image = ? WHERE product_id = ? AND seller_id = ?');
                $update_image->execute([NULL, $product_id, $seller_id]);

                $success_msg[] = 'Image deleted successfully.';
            } else {
                $error_msg[] = 'No image to delete.';
            }
        } else {
            $error_msg[] = 'Product not found or unauthorized access.';
        }
    }
?>


<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Edit Products Page</title>

        <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">
        
        <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
            <section class="post-editor">
                <div class="heading">
                    <h1>Edit Products</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="box-container">
                    <?php 
                        $product_id = $_GET['product_id'];
                        $select_products = $conn->prepare("SELECT * FROM `product` WHERE seller_id = ?");
                        $select_products->execute([$seller_id]);

                        if ($select_products->rowCount() > 0) {
                            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {

                    ?>
                    <div class="form-container">
                        <form action="" method="post" enctype="multipart/form-data" class="box">
                            <input type="hidden" name="old_img" value="<?= $fetch_products['image']; ?>">
                            <input type="hidden" name="product_id" value="<?= $fetch_products['product_id']; ?>">
                            <div class="form-box">
                                <div class="input-field">
                                    <p>Product Status<span>*</span></p>
                                    <select name="status" class="box">
                                        <option value="<?= $fetch_products['status']; ?>" selected><?= $fetch_products['status'] ?></option>
                                        <option value="active">Active</option>
                                        <option value="deactive">Deactive</option>
                                    </select>
                                </div>
                                <div class="input-field">
                                    <p>Product Name<span>*</span></p>
                                    <input type="text" name="name" value="<?= $fetch_products['name']; ?>" class="box">
                                </div>
                            </div>
                            <div class="form-box">
                                <div class="input-field">
                                    <p>Product Price <span>*</span></p>
                                    <input type="number" name="price" value="<?= $fetch_products['price']; ?>" maxlength="100" placeholder="Add product price" required class="box">
                                </div>
                                <div class="input-field">
                                    <p>Product Stock <span>*</span></p>
                                    <input type="number" name="stock" value="<?= $fetch_products['stock']; ?>" maxlength="10" min="0" max="999999999" placeholder="Add product stock" required class="box">
                                </div>
                            </div>
                            <div class="form-box">
                                <div class="input-field">
                                    <p>Product Category <span>*</span></p>
                                    <input type="text" name="category" value="<?= $fetch_products['category']; ?>" maxlength="100" placeholder="Add product category" required class="box">
                                </div>
                                <div class="input-field">
                                    <p>Product Brand <span>*</span></p>
                                    <input type="text" name="brand" value="<?= $fetch_products['brand']; ?>" maxlength="100" placeholder="Add product brand" required class="box">
                                </div>
                            </div>
                            <div class="form-box">
                                <div class="input-field">
                                    <p>Available Sizes <span>*</span></p>
                                    <input type="text" name="sizes" maxlength="100" placeholder="Add available sizes" required class="box" value="<?= htmlspecialchars($fetch_products['sizes'] ?? ''); ?>">
                                </div>
                                <div class="input-field">
                                    <p>Available Colors <span>*</span></p>
                                    <input type="text" name="colors" maxlength="100" placeholder="Add available colors" required class="box" value="<?= htmlspecialchars($fetch_products['colors'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="input-field product-image-box">
                                <p>Product Image<span>*</span></p>
                                <div class="image-row">
                                    <input type="file" name="image" accept="image/*" class="box">
                                    <?php if ($fetch_products['image'] != '') { ?>
                                        <img src="../uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                                    <?php } ?>
                                </div>
                                <?php if ($fetch_products['image'] != '') { ?>
                                    <div class="flex-btn">
                                        <input type="submit" name="delete_image" class="btn" value="delete image">
                                        <input type="button" class="btn" value="Go Back" onclick="window.location.href='view_product.php'">
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="flex-btn">
                                <input type="submit" name="update" value="update product" class="btn">
                                <input type="submit" name="delete_post" value="delete product" class="btn">
                            </div>
                        </form>
                    </div>

                    </div>

                    <?php 
                        }
                    } else {
                        echo '
                        <div class="empty">
                            <p>No products added yet! <br> <a href="add_product.php" class="btn" style="margin-top: 1.5rem">Add Products</a></p>
                        </div>';
                    }
                    ?>
                </div>
            </section>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../js/admin.js"></script>

        <?php include('../components/alert.php'); ?>

    </body>
    
</html>
