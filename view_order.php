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

    if (isset($_GET['get_id'])) {
        $get_id = $_GET['get_id'];
    } else {
        header('location:order.php');
        exit();
    }

    if (isset($_POST['cancel'])) {
        $update_order = $conn->prepare("UPDATE `orders` SET status = 'Canceled' WHERE order_id = ?");
        $update_order->execute([$get_id]);

        header('location:view_order.php?get_id=' . $get_id);
        exit();
    }
?>

<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Order Details</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Order Details</h1>
                <p>At Melody Master, we bring you the finest selection of musical instruments and accessories.<br>
                From guitars and keyboards to studio equipment, every product is carefully curated to ensure quality<br>
                and enhance your musical journey.
                </p>
                <span>Home <i class="bx bxs-right-arrow-alt"></i> Order Details</span>
            </div>
        </div>

        <div class="order-detail">
            <div class="heading">
                <h1>My Order Details</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $grand_total = 0;
                    $select_order = $conn->prepare("SELECT * FROM `orders` WHERE order_id = ? LIMIT 1");
                    $select_order->execute([$get_id]);

                    if ($select_order->rowCount() > 0) {
                        $fetch_order = $select_order->fetch(PDO::FETCH_ASSOC);

                        $select_product = $conn->prepare("SELECT * FROM `product` WHERE product_id = ? LIMIT 1");
                        $select_product->execute([$fetch_order['product_id']]);

                        if ($select_product->rowCount() > 0) {
                            $fetch_product = $select_product->fetch(PDO::FETCH_ASSOC);
                            $sub_total = $fetch_product['price'] * $fetch_order['qty'];
                            $grand_total += $sub_total;
                ?>
                <div class="box">
                    <div class="col">
                        <p class="title"><i class="bx bxs-calendar-alt"></i> <?= htmlspecialchars($fetch_order['dates']); ?></p>
                        <img src="uploaded_files/<?= htmlspecialchars($fetch_product['image']); ?>" class="image">
                        <p class="price">Rs. <?= htmlspecialchars($fetch_product['price']); ?></p>
                        <h3 class="name"><?= htmlspecialchars($fetch_product['name']); ?></h3>
                        <p class="grand-total">Total Amount Payable: <span>Rs. <?= number_format($grand_total, 2); ?></span></p>
                    </div>
                    <div class="col">
                        <p class="title">Billing Address</p>
                        <p class="user"><i class="bx bx-user"></i> <?= htmlspecialchars($fetch_order['name']); ?></p>
                        <p class="user"><i class="bx bx-phone"></i> <?= htmlspecialchars($fetch_order['number']); ?></p>
                        <p class="user"><i class="bx bx-envelope"></i> <?= htmlspecialchars($fetch_order['email']); ?></p>
                        <p class="user"><i class="bx bx-map"></i> <?= htmlspecialchars($fetch_order['address']); ?></p>
                        <p class="status" style="color:<?php 
                            if ($fetch_order['status'] == 'Delivered') {
                                echo "green";
                            } elseif ($fetch_order['status'] == 'Canceled') {
                                echo "red";
                            } else {
                                echo "orange";
                            }
                        ?>"><?= htmlspecialchars($fetch_order['status']); ?></p>

                        <?php if ($fetch_order['status'] == 'Canceled') { ?>
                            <a href="checkout.php?get_id=<?= htmlspecialchars($fetch_product['product_id']); ?>" class="btn" style="line-height: 3">Order Again</a>
                        <?php } else { ?>
                            <form action="" method="post">
                                <button type="submit" name="cancel" class="btn" onclick="return confirm('Do You Want To Cancel This Order?');">Cancel</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo '<p class="empty">No Orders Found!</p>';
                    }
                ?>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="assets/js/scripts.js"></script>
        <script src="assets/js/adminscript.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
</html>
