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

    if (isset($_POST['place_order'])) {
        $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
        $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
        $address_type = filter_var($_POST['address_type'], FILTER_SANITIZE_STRING);
        $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);

        if (!preg_match('/^[0-9]{10}$/', $number)) {
            die("Error: Invalid mobile number. It should be 10 digits.");
        }

        $order_success = false;

        // Single product Buy Now
        if (isset($_GET['get_id'])) {
            $product_id = $_GET['get_id'];
            $qty = isset($_GET['qty']) && is_numeric($_GET['qty']) ? (int)$_GET['qty'] : 1;

            $get_product = $conn->prepare("SELECT * FROM `products` WHERE product_id = ? LIMIT 1");
            $get_product->execute([$product_id]);

            if ($get_product->rowCount() > 0) {
                $fetch_product = $get_product->fetch(PDO::FETCH_ASSOC);
                $seller_id = 0; // No seller_id in schema, default 0

                $insert_order = $conn->prepare("INSERT INTO `orders` 
                (user_id, total_amount, shipping_address_line1, shipping_city, shipping_country, payment_method, payment_status) 
                VALUES(?, ?, ?, ?, ?, ?, ?)");
                $insert_order->execute([
                    $user_id, $fetch_product['price'] * $qty, $address, '', 'Sri Lanka', $method, 'pending'
                ]);

                if ($insert_order) {
                    $order_success = true;
                }
            }
        } elseif (!empty($user_id)) {
            // Checkout cart
            $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $verify_cart->execute([$user_id]);

            if ($verify_cart->rowCount() > 0) {
                $grand_total = 0;
                while ($fetch_cart = $verify_cart->fetch(PDO::FETCH_ASSOC)) {
                    $select_products = $conn->prepare("SELECT * FROM `products` WHERE product_id = ? LIMIT 1");
                    $select_products->execute([$fetch_cart['product_id']]);
                    $fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);

                    $grand_total += $fetch_product['price'] * $fetch_cart['quantity'];
                }

                $insert_order = $conn->prepare("INSERT INTO `orders` 
                (user_id, total_amount, shipping_address_line1, shipping_city, shipping_country, payment_method, payment_status) 
                VALUES(?, ?, ?, ?, ?, ?, ?)");
                $insert_order->execute([
                    $user_id, $grand_total, $address, '', 'Sri Lanka', $method, 'pending'
                ]);

                // Clear the cart after placing order
                $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
                $delete_cart->execute([$user_id]);

                $order_success = true;
            }
        }

        if ($order_success) {
            header('Location: order.php?success=1');
            exit();
        }
    }

    include 'actions/add_to_wishlist.php';
    include 'actions/add_to_cart.php';
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Checkout Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">

        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
    <?php include('components/user_header.php'); ?>

    <div class="banner">
        <div class="detail">
            <h1>Checkout</h1>
            <p>At Melody Master, we ensure your favorite <br> musical instruments are delivered safely and on time.<br>
            Track your orders and complete your purchase seamlessly,<br> making your music journey smooth and enjoyable.
            </p>
            <span><a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>Checkout</span>
        </div>
    </div>

    <div class="checkout">
        <div class="heading">
            <h1>Checkout</h1>
            <img src="assets/images/seperator-img.png">
        </div>

        <div class="row">
            <form action="" method="post" class="register">
                <h3>Billing Details</h3>
                <div class="flex">
                    <div class="box">
                        <div class="input-field">
                            <p>Your Name</p>
                            <input type="text" name="name" required maxlength="50" placeholder="Enter Your Name" class="input">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Your Mobile Number</p>
                            <input type="tel" name="number" required pattern="^\d{10}$" placeholder="Enter Your Mobile Number" class="input" title="Please enter a valid 10-digit mobile number">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Your Email</p>
                            <input type="email" name="email" required maxlength="50" placeholder="Enter Your Email" class="input" value="<?= htmlspecialchars($email); ?>">
                        </div>
                    </div>

                    <div class="box">
                        <div class="input-field">
                            <p>Address</p>
                            <input type="text" name="address" required maxlength="100" placeholder="Enter Your Address" class="input">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Payment Method<span>*</span></p>
                            <select name="method" class="input">
                                <option value="cash on delivery">Cash On Delivery</option>
                                <option value="credit or debit card">Credit or Debit Card</option>
                            </select>
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Address Type<span>*</span></p>
                            <select name="address_type" class="input">
                                <option value="home">Home</option>
                                <option value="office">Office</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" name="place_order" class="btn">Place Order</button>
            </form>

            <div class="summary">
                <h3>My Bag</h3>
                <div class="box-container">
                    <?php
                    $grand_total = 0;

                    // Single product Buy Now
                    if (isset($_GET['get_id'])) {
                        $product_id = $_GET['get_id']; 
                        $qty = isset($_GET['qty']) && is_numeric($_GET['qty']) ? (int)$_GET['qty'] : 1;

                        $select_products = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
                        $select_products->execute([$product_id]);

                        while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                            $sub_total = $fetch_products['price'] * $qty;
                            $grand_total += $sub_total;
                    ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>
                                <p class="price">
                                    Rs.<?= number_format($fetch_products['price'], 2); ?> x <?= $qty; ?> = Rs.<?= number_format($sub_total, 2); ?>
                                </p>
                            </div>
                        </div>
                    <?php
                        }
                    } elseif (!empty($user_id)) {
                        $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                        $select_cart->execute([$user_id]);

                        if ($select_cart->rowCount() > 0) {
                            while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                                $select_products = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
                                $select_products->execute([$fetch_cart['product_id']]);
                                $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);

                                $qty = $fetch_cart['quantity'];
                                $sub_total = $fetch_products['price'] * $qty;
                                $grand_total += $sub_total;
                    ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>
                                <p class="price">
                                    Rs.<?= number_format($fetch_products['price'], 2); ?> x <?= $qty; ?> = Rs.<?= number_format($sub_total, 2); ?>
                                </p>
                            </div>
                        </div>
                    <?php
                            }
                        } else {
                            echo '<p class="empty">Your Bag is Empty</p>';
                        }
                    }
                    ?>
                </div>
                <div class="grand_total">
                    <span>Total Amount Payable: </span>
                    <p>Rs.<?= number_format($grand_total, 2); ?>/-</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="assets/js/user.js"></script>

    <?php include('components/footer.php'); ?>
    <?php include('components/alert.php'); ?>

    </body>
</html>
