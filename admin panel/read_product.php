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

    if (isset($_GET['post_id'])) {
        $product_id = $_GET['post_id'];
        $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

        $select_product = $conn->prepare("SELECT * FROM `product` WHERE product_id = ? AND seller_id = ?");
        $select_product->execute([$product_id, $seller_id]);

        if ($select_product->rowCount() > 0) {
            $product = $select_product->fetch(PDO::FETCH_ASSOC);
        } else {
            $error_msg[] = 'No product found or you do not have access to this product.';
        }
    } else {
        header("Location: view_product.php");
        exit();
    }

    // Delete product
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

            $success_msg[] = 'Product and its image deleted successfully.';
        } else {
            $error_msg[] = 'You are not authorized to delete this product.';
        }
    }

?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Show Products Page</title>

        <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">
        
        <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
            <section class="read-post">
                <div class="heading">
                    <h1>Product Details</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="box-container">
                    <?php if (isset($product)) { ?>
                    <form action="" method="post" class="box">
                        <input type="hidden" name="product_id" value="<?= $product['product_id']; ?>">

                        <div class="image-wrapper">
                            <?php if ($product['image'] != '') { ?>
                                <img src="../uploaded_files/<?= $product['image']; ?>" class="image" alt="Product Image">
                            <?php } ?>
                            <div class="status" style="color: <?= $product['status'] == 'active' ? 'limegreen' : 'coral'; ?>">
                                <?= $product['status']; ?>
                            </div>
                        </div>


                        <div class="details-buttons-wrapper">
                            <div class="price">
                                Rs.<?= $product['price']; ?> /-
                            </div>

                            <div class="title">
                                <?= $product['name']; ?>
                            </div>

                            <div class="category">
                                <?= $product['category']; ?>
                            </div>

                            <div class="brand">
                                <?= $product['brand']; ?>
                            </div>

                            <div class="flex-btn">
                                <a href="edit_product.php?id=<?= $product['product_id']; ?>" class="btn">Edit</a>
                                <button type="submit" name="delete" class="btn" onclick="return confirm('Delete this product?');">Delete</button>
                                <a href="view_product.php?post_id=<?= $product['product_id']; ?>" class="btn">Go back</a>
                            </div>
                        </div>
                    </form>


                    <?php } else { ?>
                    <div class="empty">
                        <p>No products added yet! <br> <a href="add_product.php" class="btn" style="margin-top: 1.5rem">Add Products</a></p>
                    </div>
                    <?php } ?>
                </div>
            </section>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../js/admin.js"></script>

        <?php include('../components/alert.php'); ?>

    </body>
    
</html>
