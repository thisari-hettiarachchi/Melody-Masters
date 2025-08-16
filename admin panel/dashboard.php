<?php
include '../components/connect.php';
    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];

        $stmt = $conn->prepare("SELECT seller_id, name FROM sellers WHERE email = ?");
        $stmt->execute([$email]);
        $seller = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($seller) {
            $seller_id = $seller['seller_id'];
            $seller_name = $seller['name'];
        } else {
            $seller_id = null;
            $seller_name = null;
        }
    } else {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Admin Dashboard</title>

        <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">

        <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>

            <section class="dashboard">
                <div class="heading">
                    <h1>Dashboard</h1>
                    <img src="../images/seperator-img.png">
                </div>

                <!-- Logged-in Seller Info -->
                <div class="box_container">
                    <div class="box">
                        <h3>Welcome!</h3>
                        <p><?= htmlspecialchars($seller_name); ?></p>
                        <a href="update.php" class="btn">Update Profile</a>
                    </div>
                    <div class="box">
                        <?php 
                            $number_of_msg = $conn->query("SELECT COUNT(*) FROM `message`")->fetchColumn();
                        ?>
                        <h3><?= $number_of_msg; ?></h3>
                        <p>Unread Messages</p>
                        <a href="admin_message.php" class="btn">See Messages</a>
                    </div>
                </div>

                <div class="box_container">
                    <div class="box">
                        <?php 
                            $number_of_products = $conn->query("SELECT COUNT(*) FROM `product`")->fetchColumn();
                        ?>
                        <h3><?= $number_of_products; ?></h3>
                        <p>Products Added</p>
                        <a href="add_product.php" class="btn">Add Product</a>
                    </div>
                    <div class="box">
                        <?php 
                            $number_of_active_products = $conn->query("SELECT COUNT(*) FROM `product` WHERE status = 'active'")->fetchColumn();
                        ?>
                        <h3><?= $number_of_active_products; ?></h3>
                        <p>Total Active Products</p>
                        <a href="view_product.php" class="btn">Active Products</a>
                    </div>
                </div>

                <div class="box_container">
                    <div class="box">
                        <?php 
                            $number_of_deactive_products = $conn->query("SELECT COUNT(*) FROM `product` WHERE status = 'deactive'")->fetchColumn();
                        ?>
                        <h3><?= $number_of_deactive_products; ?></h3>
                        <p>Total Deactive Products</p>
                        <a href="view_product.php?status=deactive" class="btn">View Deactive Products</a>
                    </div>
                    <div class="box">
                        <?php 
                            $number_of_users = $conn->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
                        ?>
                        <h3><?= $number_of_users; ?></h3>
                        <p>User Accounts</p>
                        <a href="user_account.php" class="btn">See Users</a>
                    </div>
                </div>

                <div class="box_container">
                    <div class="box">
                        <?php 
                            $number_of_sellers = $conn->query("SELECT COUNT(*) FROM `sellers`")->fetchColumn();
                        ?>
                        <h3><?= $number_of_sellers; ?></h3>
                        <p>Seller Accounts</p>
                        <a href="seller_account.php" class="btn">See Sellers</a>
                    </div>
                    <div class="box">
                        <?php 
                            $number_of_orders = $conn->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();
                        ?>
                        <h3><?= $number_of_orders; ?></h3>
                        <p>Total Orders Placed</p>
                        <a href="admin_order.php" class="btn">Total Orders</a>
                    </div>
                </div>

                <div class="box_container">
                    <div class="box">
                        <?php 
                            $number_of_confirm_orders = $conn->query("SELECT COUNT(*) FROM `orders` WHERE status = 'in progress'")->fetchColumn();
                        ?>
                        <h3><?= $number_of_confirm_orders; ?></h3>
                        <p>Total Confirm Orders</p>
                        <a href="admin_order.php" class="btn">Confirm Orders</a>
                    </div>
                    <div class="box">
                        <?php 
                            $number_of_canceled_orders = $conn->query("SELECT COUNT(*) FROM `orders` WHERE status = 'canceled'")->fetchColumn();
                        ?>
                        <h3><?= $number_of_canceled_orders; ?></h3>
                        <p>Total Canceled Orders</p>
                        <a href="admin_order.php?status=canceled" class="btn">View Canceled Orders</a>
                    </div>
                </div>

            </section>
        </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../js/admin.js"></script>
    <?php include('../components/alert.php'); ?>

    </body>
</html>
