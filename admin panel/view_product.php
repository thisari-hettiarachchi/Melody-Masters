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

    // delete product
    if (isset($_POST['delete'])) {
        $product_id = $_POST['product_id'];
        $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

        // Check if the product belongs to the seller
        $check_product = $conn->prepare('SELECT * FROM product WHERE product_id = ? AND seller_id = ?');
        $check_product->execute([$product_id, $seller_id]);
        $product = $check_product->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            // Check if the product has an associated image
            if (!empty($product['image'])) {
                $image_path = "../uploaded_files/" . $product['image'];
                
                // Delete the image file from the server
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            // Delete the product from the database
            $delete_product = $conn->prepare('DELETE FROM product WHERE product_id = ? AND seller_id = ?');
            $delete_product->execute([$product_id, $seller_id]);

            $success_msg[] = 'Product deleted successfully.';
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

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>

            <section class="show-post">
                <div class="heading">
                    <h1>Your Products</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="box-container">
                    <?php 
                    $select_products = $conn->prepare("SELECT * FROM `product` WHERE seller_id = ?");
                    $select_products->execute([$seller_id]);

                    if ($select_products->rowCount() > 0) {
                        while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <form action="" method="post" class="box">
                        <input type="hidden" name="product_id" value="<?= $fetch_products['product_id']; ?>">
                        <?php if ($fetch_products['image'] != '') { ?>
                            <img src="../uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                        <?php } ?>
                        <div class="status" style="color: <?= $fetch_products['status'] == 'active' ? 'limegreen' : 'coral'; ?>">
                            <?= $fetch_products['status']; ?>
                        </div>
                        <div class="price">Rs.<?= $fetch_products['price']; ?>/-</div>
                        <div class="content">
                            <img src="../images/shape-19.png" class="shape">
                            <div class="title"><?= $fetch_products['name']; ?></div>
                            <div class="flex-btn">
                                <a href="edit_product.php?id=<?= $fetch_products['product_id']; ?>" class="btn">Edit</a>
                                <button type="submit" name="delete" class="btn" onclick="return confirm('Delete this product?');">Delete</button>
                                <a href="read_product.php?post_id=<?= $fetch_products['product_id']; ?>" class="btn">Read</a>
                            </div>
                        </div>
                    </form>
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

        <script src="../js/admin_script.js"></script>
        
        <?php include('../components/alert.php'); ?>
    
    </body>
    
</html>
