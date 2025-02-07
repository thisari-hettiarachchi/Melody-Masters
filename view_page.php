<?php 
    include 'components/connect.php';

    $user_id = ''; 

    if (isset($_COOKIE['email'])) {
        $email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['id'];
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

        <title>StepUpShoes - Shop Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        <link rel="stylesheet" type="text/css" href="css/cssstyle.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Product Detail</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footware is deisgned to support your active lifestyle, offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Product Detail</span>
            </div>
        </div>
        <div class="view_page">
            <div class="heading">
                <h1>Product Detail</h1>
                <img src="images/seperator-img.png">
            </div>

            <?php
                if (isset($_GET['product_id'])){
                    $product_id = $_GET['product_id'];
                    $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                    $select_products->execute([$product_id]);

                    if ($select_products->rowCount() > 0) {
                        while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){

            ?>

            <form action="" method="post" class="box">
                <div class="img-box">
                    <img src="uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                </div>
                <div class="detail">
                    <?php  
                        if ($fetch_products['stock'] > 9) { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                    <?php } elseif ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                    <?php } else { ?>
                            <span class="stock" style="color: red;">Only Few Left</span>
                    <?php } ?>
                    <p class="price">Rs.<?=$fetch_products['price']; ?></p>
                    <div class="name"><?= $fetch_products['name']; ?></div>
                    <p class="product-detail"><?=$fetch_products['product-details']; ?></p>
                    <input type="hidden" name="product_id" value="<?= $fetch_products['product_id']; ?>">
                    <div class="button">
                        <button type="submit" name="add_to_wishlst" class="btn">Add to Wishlist<i class="bx bx-heart"></i></button>
                        <input type="hidden" name="qty" value="1" min="0" class="quantity">
                        <button type="submit" name="add_to_cart" class="btn">Add to Cart<i class="bx bx-heart"></i></button>
                    </div>
                </div>

                <?php 
                            }
                        }
                    }
                ?>
            </form>
        </div>
        <div class="products">
            <div class="heading">
                <h1>Similar Products</h1>
                <img src="images/seperator-img.png">
            </div>
            <?php include('shop_similar.php'); ?>
        </div>


        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/adminscript.js"></script>
        <script src="js/user-script.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



