<?php 
    include 'config/connect.php';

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

    include 'actions/add_to_wishlist.php';
    include 'actions/add_to_cart.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Search Items Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">

        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Search Items</h1>
                <p>At Melody Master, we're passionate about delivering the finest musical instruments and accessories.<br>
                Our carefully curated collection is designed to inspire your musical journey, offering quality and craftsmanship.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Search Items</span>
            </div>
        </div>

        <div class="products">
            <div class="heading">
                <h1>Search Results</h1>
                <img src="assets/images/seperator-img.png">
            </div>

            <div class="box-container">
                <?php
                    if (isset($_POST['search_product']) && !empty(trim($_POST['search_product']))) {
                        $search_product = trim($_POST['search_product']);
                        $search_product = "%$search_product%";

                        $select_product = $conn->prepare("SELECT * FROM `products` WHERE LOWER(product_name) LIKE LOWER(?) AND status = ?");
                        $select_product->execute([$search_product, 'active']);

                        if ($select_product->rowCount() > 0) {
                            while ($fetch_products = $select_product->fetch(PDO::FETCH_ASSOC)) {
                                $product_id = $fetch_products['product_id']; 
                ?>
                <form action="" method="post" class="box <?php if($fetch_products['stock_quantity'] == 0){echo "disabled";} ?>">
                    <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image_url']); ?>" class="image">

                    <?php if ($fetch_products['stock_quantity'] > 9) { ?>
                        <span class="stock" style="color: green;">In Stock</span>
                    <?php } elseif ($fetch_products['stock_quantity'] == 0) { ?>
                        <span class="stock" style="color: red;">Out Of Stock</span>
                    <?php } else { ?>
                        <span class="stock" style="color: orange;">Only Few Left</span>
                    <?php } ?>

                    <div class="content">
                        <img src="assets/images/shape-19.png" alt="" class="shape">
                        <h3 class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>

                        <div class="button">
                            <div>
                                <?php 
                                if ($fetch_products['stock_quantity'] == 0) {
                                    echo '<p style="color: red; font-size: 14px;">Out of stock</p>';
                                } elseif ($user_id) { ?>
                                    <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                                    <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>
                                <?php } else { ?>
                                    <p style="color: red; font-size: 14px;">Login to add to cart or wishlist</p>
                                <?php } ?>
                                <a href="view_page.php?product_id=<?= $fetch_products['product_id'] ?>" class="bx bxs-show"></a>
                            </div>
                        </div>

                        <h3 class="price">£<?= number_format($fetch_products['price'], 2); ?></h3>

                        <input type="hidden" name="product_id" value="<?= $fetch_products['product_id']; ?>">

                        <div class="flex-btn">
                            <?php 
                            if ($fetch_products['stock_quantity'] == 0) {
                                echo '<p style="color: red; font-size: 14px;">Out of stock</p>';
                            } elseif ($user_id) { ?>
                                <a href="checkout.php?get_id=<?= $fetch_products['product_id'] ?>" class="btn">Buy Now</a>
                            <?php } else { ?>
                                <p style="color: red; font-size: 14px;">Login to buy</p>
                            <?php } ?>
                            <input type="number" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty btn">
                        </div>
                    </div>
                </form>
                <?php
                            }
                        } else {
                            echo '<div class="empty"><p>No products found matching your search!</p></div>';
                        }
                    } else {
                        echo '<div class="empty"><p>Enter a search term to find products.</p></div>';
                    }
                ?>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="assets/js/admin.js"></script>
        <script src="assets/js/user.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    </body>
</html>
