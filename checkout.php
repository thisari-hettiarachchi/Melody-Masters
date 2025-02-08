<?php 
    include 'components/connect.php';

    $user_id = ''; 

    if (isset($_COOKIE['email'])) {
        $email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    include 'components/add_to_wishlist.php';
    include 'components/add_to_cart.php';
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Checkout Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        <link rel="stylesheet" type="text/css" href="css/new.css">
        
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
                        <!-- Name & Number Fields -->
                        <div class="box">
                            <div class="input-field">
                                <p>Your Name<span>*</span></p>
                                <input type="text" name="name" required maxlength="50" placeholder="Enter Your Name" class="input">
                            </div>
                        </div>
                        <div class="box">
                            <div class="input-field">
                                <p>Your Number<span>*</span></p>
                                <input type="number" name="number" required maxlength="10" placeholder="Enter Your Number" class="input">
                            </div>
                        </div>

                        <!-- Email & Address Fields -->
                        <div class="box">
                            <div class="input-field">
                                <p>Your Email<span>*</span></p>
                                <input type="email" name="email" required maxlength="50" placeholder="Enter Your Email" class="input">
                            </div>
                        </div>
                        <div class="box">
                            <div class="input-field">
                                <p>Address<span>*</span></p>
                                <input type="text" name="address" required maxlength="50" placeholder="Enter Your Address" class="input">
                            </div>
                        </div>

                        <!-- Payment Method & Address Type Fields -->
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
                                $select_get = $conn->prepare("SELECT * FROM `product` WHERE id = ?");
                                $select_get->execute([$_GET['get_id']]);

                                while($fetch_get = $select_get->fetch(PDO::FETCH_ASSOC)) {
                                    $sub_total = $fetch_get['price'];
                                    $grand_total += $sub_total;
                        ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_get['image']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= $fetch_get['name']; ?></h3>
                                <p class="price"><?= number_format($fetch_get['price'], 2); ?></p>
                            </div>
                        </div>
                        <?php
                                }
                            } else {
                                $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                                $select_cart->execute([$user_id]);

                                if ($select_cart->rowCount() > 0) {
                                    while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                                        $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                                        $select_products->execute([$fetch_cart['product_id']]);
                                        $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                                        $sub_total = ($fetch_cart['qty'] * $fetch_products['price']);
                                        $grand_total += $sub_total;
                        ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= $fetch_products['name']; ?></h3>
                                <p class="price"><?= number_format($fetch_products['price'], 2); ?></p>
                            </div>
                        </div>
                        <?php
                                    }
                                }
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="js/adminscript.js"></script>
        <script src="js/user-script.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
</html>
