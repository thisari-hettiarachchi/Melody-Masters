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
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Order Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>My orders</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect <br> blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footware is deisgned to support your active lifestyle,<br> offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>My Orders</span>
            </div>
        </div>

        <div class="orders">
            <div class="heading">
                <h1>My Orders</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY dates DESC");
                    $select_orders->execute([$user_id]);

                    if ($select_orders->rowCount() > 0) {
                        while ($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                            $product_id = $fetch_order['product_id'];

                            $select_products = $conn->prepare("SELECT * FROM `product` WHERE product_id = ?");
                            $select_products->execute([$product_id]);
                
                            if ($select_products->rowCount() > 0) {
                                while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                                    $product_image = 'uploaded_files/' . $fetch_products['image'];
                                    $border_style = ($fetch_order['status'] == 'Canceled') ?  : '';
                ?>
                
                <div class="box" <?= $border_style; ?>>
                    <a href="view_order.php?get_id=<?= $fetch_order['order_id']; ?>">
                        <img src="<?= file_exists($product_image) ? $product_image : 'images/placeholder.png'; ?>" class="image">
                        <div class="content">
                            <p class="date"><i class="bx bxs-calendar-alt"></i> <?= $fetch_order['dates']; ?></p>
                            <img src="images/shape-19.png" alt="" class="shape">
                            <div class="row">
                                <h3 class="name"><?= htmlspecialchars($fetch_products['name']); ?></h3>
                                <p class="price">Rs. <?= number_format($fetch_products['price'], 2); ?></p>
                                <p class="status" style="color:
                                    <?php 
                                        if ($fetch_order['status'] == 'Delivered') echo "green";
                                        elseif ($fetch_order['status'] == 'Canceled') echo "red";
                                        else echo "orange";
                                    ?>"><?= $fetch_order['status']; ?></p>
                            </div>
                        </div>
                    </a>
                </div>
                <?php
                                }
                            }
                        }
                    } else {
                        echo '<p class="empty">No Orders Placed Yet!</p>';
                    }
                ?>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="js/user.js"></script>

        <?php include('components/alert.php'); ?>

    </body>
</html>
