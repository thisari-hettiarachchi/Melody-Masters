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

        <title>Melody Master - Product Detail</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Instrument Detail</h1>
                <p>At Melody Master, explore a curated range of musical instruments<br>
                and accessories to elevate your musical journey.<br>
                From guitars and keyboards to recording gear, every product is crafted for quality<br>
                and designed to inspire your creativity.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Instrument Detail</span>
            </div>
        </div>
        
        <div class="view_page">
            <div class="heading">
                <h1>Instrument Detail</h1>
                <img src="images/seperator-img.png">
            </div>

            <?php
                if (isset($_GET['product_id'])) {
                    $product_id = $_GET['product_id'];
                    $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                    $select_products->execute([$product_id]);

                    if ($select_products->rowCount() > 0) {
                        while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
            ?>

             <form action="" method="post" class="box">  
                <div class="img-box">
                    <?php if ($fetch_products['stock'] > 9) { ?>
                        <span class="stock in">In Stock</span>
                    <?php } elseif ($fetch_products['stock'] == 0) { ?>
                        <span class="stock out">Out Of Stock</span>
                    <?php } else { ?>
                        <span class="stock few">Only Few Left</span>
                    <?php } ?>
                    <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image']); ?>" class="image">
                </div>

                <div class="detail">
                    <p class="price">Rs. <?= htmlspecialchars($fetch_products['price']); ?></p>
                    <div class="name"><?= htmlspecialchars($fetch_products['name']); ?></div>
                    <p class="description"><?= nl2br(htmlspecialchars($fetch_products['description'] ?? 'No description available.')); ?></p>

                    <div class="options-group">
                        <div class="size-group">
                            <label>Variant:</label>
                            <div class="size-options">
                                <?php
                                    $size_list = !empty($fetch_products['sizes']) ? explode(",", $fetch_products['sizes']) : [];
                                    if (!empty($size_list)) {
                                        foreach ($size_list as $index => $size) {
                                            $size = trim($size);
                                            if ($size !== '') {
                                                echo '
                                                    <input type="radio" name="size" id="size' . $index . '" value="' . $size . '" required>
                                                    <label for="size' . $index . '" class="size-box">' . $size . '</label>
                                                ';
                                            }
                                        }
                                    } else {
                                        echo '<p>No variants available</p>';
                                    }
                                ?>
                            </div>
                        </div>

                        <div class="color-group">
                            <label>Color:</label>
                            <div class="color-options">
                                <?php
                                    $color_list = !empty($fetch_products['colors']) ? explode(",", $fetch_products['colors']) : [];
                                    if (!empty($color_list)) {
                                        foreach ($color_list as $i => $color) {
                                            $hex = trim($color);
                                            if ($hex !== '') {
                                                echo '
                                                    <input type="radio" name="color" id="color' . $i . '" value="' . $hex . '" required>
                                                    <label for="color' . $i . '" class="color-circle" style="background-color: ' . $hex . ';"></label>
                                                ';
                                            }
                                        }
                                    } else {
                                        echo '<p>No color options available</p>';
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                 <div class="button">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_products['product_id']); ?>">
                    <input type="hidden" name="qty" value="1">
                    <button type="submit" name="add_to_wishlst" class="btn">Add to Wishlist <i class="bx bx-heart"></i></button>
                    <button type="submit" name="add_to_cart" class="btn">Add to Cart <i class="bx bx-cart"></i></button>
                </div>
            </form>

            <?php 
                        }
                    } else {
                        echo "<p class='error'>Instrument not found.</p>";
                    }
                }
            ?>
        </div>

        <div class="products">
            <div class="heading">
                <h1>Similar Instruments</h1>
                <img src="images/seperator-img.png">
            </div>
            <?php include('shop_similar.php'); ?>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="js/admin.js"></script>
        <script src="js/user.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>
