<?php 
    include 'components/connect.php';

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
        $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
        $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
        $address_type = filter_var($_POST['address_type'], FILTER_SANITIZE_STRING);
        $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);

        $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
        $verify_cart->execute([$user_id]);
    
        if (!preg_match('/^[0-9]{10}$/', $number)) {
            die("Error: Invalid mobile number. It should be 10 digits.");
        }
    
        if (isset($_GET['get_id'])) {
            $product_id = $_GET['get_id'];
            $get_product = $conn->prepare("SELECT * FROM `product` WHERE product_id = ? LIMIT 1");
            $get_product->execute([$product_id]);
    
            if ($get_product->rowCount() > 0) {
                while ($fetch_product = $get_product->fetch(PDO::FETCH_ASSOC)) {
                    $seller_id = $fetch_product['seller_id'];
    
                    $insert_order = $conn->prepare("INSERT INTO `orders` (user_id, seller_id, name, number, email, address, address_type, method, product_id, price, qty) 
                    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $insert_order->execute([$user_id, $seller_id, $name, $number, $email, $address, $address_type, $method, $fetch_product['product_id'], $fetch_product['price'], 1]);
                    
                    if ($insert_order) {
                        header('Location: order.php');
                        exit();
                    } else {
                        $warning_msg[] = 'Something Went Wrong';
                    }
                }
            }
        } elseif (!empty($user_id)) {
            $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $select_cart->execute([$user_id]);
        
            if ($verify_cart->rowCount() > 0) {
                while ($fetch_cart = $verify_cart->fetch(PDO::FETCH_ASSOC)) {
                    $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ? LIMIT 1");
                    $select_products->execute([$fetch_cart['product_id']]);
                    $fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);
        
                    $seller_id = $fetch_product['seller_id'];
                    $dates = date('Y-m-d');

                    $insert_order = $conn->prepare("INSERT INTO `orders` (user_id, seller_id, name, number, email, address, address_type, method, product_id, price, qty, dates) 
                    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $insert_order->execute([$user_id, $seller_id, $name, $number, $email, $address, $address_type, $method, $fetch_cart['product_id'], $fetch_product['price'], $fetch_cart['qty'], $dates]);
        
                    if ($insert_order) {
                        $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
                        $delete_cart->execute([$user_id]);
                        header('Location: order.php');
                        exit();
                    } else {
                        $warning_msg[] = 'Something Went Wrong';
                    }
                }
            }
        }        
    }

    include 'components/add_to_wishlist.php';
    include 'components/add_to_cart.php';
?>

<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Checkout Page</title>
        
        <link rel="stylesheet" type="text/css" href="css/user-style.css">

        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Checkout</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footwear is designed to support your active lifestyle, offering durability without compromising on style.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a> Checkout</span>
            </div>
        </div>

        <div class="checkout">
            <div class="heading">
                <h1>Checkout</h1>
                <img src="images/seperator-img.png">
            </div>

            <div class="row">
                <form action="" method="post" class="register">
                    <h3>Billing Details</h3>
                    <div class="flex">
                        <div class="box">
                            <div class="input-field">
                                <p>Your Name<span>*</span></p>
                                <input type="text" name="name" required maxlength="50" placeholder="Enter Your Name" class="input">
                            </div>
                        </div>
                        <div class="box">
                            <div class="input-field">
                                <p>Your Mobile Number<span>*</span></p>
                                <input type="tel" name="number" required pattern="^\d{10}$" placeholder="Enter Your Mobile Number" class="input" title="Please enter a valid 10-digit mobile number">
                            </div>
                        </div>
                        <div class="box">
                            <div class="input-field">
                                <p>Your Email<span>*</span></p>
                                <input type="email" name="email" required maxlength="50" placeholder="Enter Your Email" class="input">
                            </div>
                        </div>
                        <div class="box">
                            <div class="input-field">
                                <p>Address<span>*</span></p>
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

                            if (isset($_GET['get_id'])) {
                                $product_id = $_GET['get_id']; 
                                $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                                $select_products->execute([$product_id]);

                                while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                                    $sub_total = $fetch_products['price'];
                                    $grand_total += $sub_total;
                        ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= htmlspecialchars($fetch_products['name']); ?></h3>
                                <p class="price"><?= number_format($fetch_products['price'], 2); ?></p>
                            </div>
                        </div>
                        <?php
                                }
                            } elseif (!empty($user_id)) {
                                $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                                $select_cart->execute([$user_id]);

                                if ($select_cart->rowCount() > 0) {
                                    while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                                        $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                                        $select_products->execute([$fetch_cart['product_id']]);
                                        $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                                        $sub_total = ($fetch_cart['qty'] * $fetch_products['price']);
                                        $grand_total += $sub_total;
                        ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= htmlspecialchars($fetch_products['name']); ?></h3>
                                <p class="price"><?= number_format($fetch_products['price'], 2); ?> x  <?= $fetch_cart['qty']; ?></p>
                            </div>
                        </div>
                        <?php
                                    }
                                } else {
                                    echo '<p class="empty">Your Cart is Empty</p>';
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

        <script src="js/user-script.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>

    </body>
    
</html>
