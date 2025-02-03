<?php 
    include 'components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');



?>



<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Cart Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Cart</h1>
                <p></p>
                <span>Home<a href="home.php"></a><i class="bx bxs-right-arrow-alt"></i>Cart</span>
            </div>
        </div>

        <div class="products">
            <div class="heading">
                <h1>My Cart</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $grand_total = 0;

                    $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                    $select_cart->execute([$user_id]);

                    if ($select_cart->rowCount() > 0) {
                        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                            $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                            $select_products->execute([$fetch_cart['product_id']]);

                            if ($select_products->rowCount() > 0) {
                                $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
                ?>
                <form action="" method="post" class="box <?php if($fetch_products['stock'] == 0){echo"disabled";}?>">
                    <img src="uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                    
                    <?php  
                        if ($fetch_products['stock'] > 9) { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                        <?php } elseif ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                        <?php } else { ?>
                            <span class="stock" style="color: red;">Only Few Left</span>
                        <?php } ?>

                    <div class="content">
                        <img src="images/shape-19.png" alt="" class="shape">
                        <div class="button">
                            <div>
                                <h3 class="name"><?= $fetch_products['name']; ?></h3>
                                <h3 class="price">Rs.<?=$fetch_products['price']; ?></h3>
                            </div>
                            <div>
                                <i class="bx bxs-edit fa-edit"> </i>
                                <button type="submit" name="delete_item" onclick="return confirm('Remove from cart?');">Remove</button>
                            </div>
                            <div class="flex-btn">
                                <p class="sub-total">Sub Total : <span>Rs.<?=$sub_total = ((int)$fetch_cart['qty'] * (float)$fetch_cart['price']);?></span></p>
                            </div>
                        </div>
                        <!-- Hidden Input for Wishlist ID -->
                        <input type="hidden" name="cart_id" value="<?= $fetch_cart['cart_id']; ?>">
                    </div>
                </form>

                <?php

                        $grand_total+= $fetch_cart['price'];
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
        </div>

        
                        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/scripts.js"></script>
        <script src="js/adminscript.js"></script>
        
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>