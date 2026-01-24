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
?>

<div class="products">
    <div class="box-container">
        <?php
            // ✅ FIXED TABLE NAME
            $select_products = $conn->prepare("SELECT * FROM `products` WHERE status = ? LIMIT 6");
            $select_products->execute(['active']);

            if ($select_products->rowCount() > 0) {
                while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
        ?>

        <form action="" method="post" class="box <?php if($fetch_products['stock_quantity'] == 0){echo "disabled";} ?>">

            <!-- ✅ FIXED IMAGE COLUMN -->
            <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image_url']); ?>" class="image">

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

                <!-- ✅ FIXED NAME COLUMN -->
                <h3 class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>

                <div class="button">
                    <div class="button-row">
                        <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                        <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>
                        <a href="view_page.php?product_id=<?= $fetch_products['product_id'] ?>" class="bx bxs-show"></a>
                    </div>
                </div>

                <h3 class="price">Rs.<?= number_format($fetch_products['price'], 2); ?></h3>

                <input type="hidden" name="product_id" value="<?= $fetch_products['product_id'] ?>">

                <div class="flex-btn">
                    <a href="checkout.php?get_id=<?= $fetch_products['product_id']?>" class="btn">Buy Now</a>
                    <input type="number" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty btn">
                </div>
            </div>
        </form>

        <?php
                }
            } else {
                echo '
                    <div class="empty">
                        <p>No musical instruments added yet!</p>
                    </div>';
            }
        ?>
    </div>
</div>
