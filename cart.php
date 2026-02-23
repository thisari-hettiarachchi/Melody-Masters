<?php 
    include 'config/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    $user_id = null; 

    if (isset($_COOKIE['email'])) {
        $email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);

        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    if (isset($_POST['update_cart'])) {
        $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_NUMBER_INT);
        $qty = filter_var($_POST['qty'], FILTER_SANITIZE_NUMBER_INT);

        $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE cart_id = ?");
        $update_qty->execute([$qty, $cart_id]);

        $success_msg[] = 'Cart Quantity Updated Successfully';
    }

    // Delete cart item
    if (isset($_POST['delete_item'])) {
        $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_NUMBER_INT);

        $verify_delete_item = $conn->prepare("SELECT * FROM `cart` WHERE cart_id = ?");
        $verify_delete_item->execute([$cart_id]);

        if ($verify_delete_item->rowCount() > 0) {
            $delete_cart_id = $conn->prepare("DELETE FROM `cart` WHERE cart_id = ?");
            $delete_cart_id->execute([$cart_id]);

            $success_msg[] = 'Item Removed Successfully';
        } else {
            $warning_msg[] = 'Item Already Removed or Not Found';
        }
    }

?>


<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Cart Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Cart</h1>
                <p>At Melody Master, we're passionate about delivering the finest <br> musical instruments and accessories.<br>
                Our carefully curated collection is designed to inspire your musical journey,<br> offering quality without compromising on craftsmanship.
                </p>
                <span><a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>Cart</span>
            </div>
        </div>

        <div class="products">
            <div class="heading">
                <h1>My Cart</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $grand_total = 0;

                    $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                    $select_cart->execute([$user_id]);

                    if ($select_cart->rowCount() > 0) {
                        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                            $select_products = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
                            $select_products->execute([$fetch_cart['product_id']]);

                            if ($select_products->rowCount() > 0) {
                                $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                ?>
                <form action="" method="post" class="box <?php if ($fetch_products['stock_quantity'] == 0) { echo "disabled"; } ?>">
                    <img src="uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                    
                    <?php  
                        if ($fetch_products['stock_quantity'] > 9) { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                        <?php } elseif ($fetch_products['stock_quantity'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                        <?php } else { ?>
                            <span class="stock" style="color: red;">Only Few Left</span>
                        <?php } ?>

                    <div class="content">
                        <img src="assets/images/shape-19.png" alt="" class="shape">
                        <h3 class="name"><?= $fetch_products['product_name']; ?></h3>
                        <div class="flex-btn">
                            <h3 class="price">£<?= number_format($fetch_products['price'], 2); ?></h3>
                            <input type="number" name="qty" required min="1" value="<?= $fetch_cart['quantity']; ?>" max="99" class="box qty"></input>
                            <button type="submit" class="bx bxs-edit fa-edit box" name="update_cart"></button>
                        </div>
                        <div class="flex-btn">
                            <p class="sub-total">Sub Total : <span>£<?= number_format($sub_total = (int)$fetch_cart['quantity'] * (float)$fetch_products['price'], 2); ?></span></p>
                            <button type="submit" name="delete_item" class="btn" onclick="return confirm('Remove from cart?');">Delete</button>
                        </div>
                        <input type="hidden" name="cart_id" value="<?= $fetch_cart['cart_id']; ?>">
                    </div>
                </form>

                <?php
                    $grand_total += $sub_total;
                    }
                } 
            } else {
                echo '
                <div class="empty">
                    <p>No products added yet!</p>
                </div>';
            }
            ?>
            </div>

            <?php if ($grand_total != 0) { ?>
                <div class="cart-total">
                    <p>Total Amount Payable : <span> £<?= number_format($grand_total, 2); ?></span></p>
                    <div class="button">
                        <a href="checkout.php" class="btn">Proceed to Checkout</a>
                    </div>
                </div>
            <?php } ?>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="assets/js/user.js"></script>
        <script src="assets/js/admin.js"></script>
        
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>
