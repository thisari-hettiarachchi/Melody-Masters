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

    include 'components/add_to_cart.php';


    if (isset($_POST['delete_item'])) {
        if (isset($_POST['wishlist_id']) && !empty($_POST['wishlist_id'])) {
            $wishlist_id = $_POST['wishlist_id'];
            $wishlist_id = filter_var($wishlist_id, FILTER_SANITIZE_NUMBER_INT);
    
            // Verify if the item exists in the wishlist for this user
            $verify_delete = $conn->prepare("SELECT * FROM `wishlist` WHERE id = ? AND user_id = ?");
            $verify_delete->execute([$wishlist_id, $user_id]);
    
            if ($verify_delete->rowCount() > 0) {
                // Delete the item
                $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE id = ?");
                if ($delete_wishlist->execute([$wishlist_id])) {
                    $success_msg[] = 'Item Removed Successfully';
                } else {
                    $warning_msg[] = 'Failed to remove item. Try again.';
                }
            } else {
                $warning_msg[] = 'Item Already Removed or Not Found';
            }
        } else {
            $warning_msg[] = 'Invalid item ID';
        }
    }
    


       
?>


<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - My Wishlist Page</title>

        <link rel="stylesheet" type="text/css" href="css/styles.css">
        <link rel="stylesheet" type="text/css" href="css/style.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>My Wishlist</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footwear is designed to support your active lifestyle, offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a> My Wishlist</span>
            </div>
        </div>

        <div class="products">
            <div class="heading">
                <h1>My Wishlist</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $grand_total = 0;

                    $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
                    $select_wishlist->execute([$user_id]);

                    if ($select_wishlist->rowCount() > 0) {
                        while ($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)) {
                            $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                            $select_products->execute([$fetch_wishlist['product_id']]);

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
                                <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                                <a href="view_page.php?product_id=<?= $fetch_products['product_id'] ?>" class="bx bxs-show"></a>
                                <button type="submit" name="delete_item" onclick="return confirm('Remove from wishlist?');">Remove</button>
                            </div>
                        </div>
                        <!-- Hidden Input for Wishlist ID -->
                        <input type="hidden" name="wishlist_id" value="<?= $fetch_wishlist['id']; ?>">
                    </div>
                </form>

                <?php

                        $grand_total+= $fetch_wishlist['price'];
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
        <script src="js/adminscript.js"></script>
        <script src="js/user-script.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>
