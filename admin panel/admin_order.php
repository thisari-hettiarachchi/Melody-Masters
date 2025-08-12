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


    if (isset($_POST['update_order'])) {
        $order_id = $_POST['order_id'];
        $order_id = filter_var($order_id, FILTER_SANITIZE_NUMBER_INT);  

        $update_payment = $_POST['update_payment'];
        $update_payment = filter_var($update_payment, FILTER_SANITIZE_STRING); 

        $update_pay = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE order_id = ?");
        $update_pay->execute([$update_payment, $order_id]);
        
        $success_msg[] = 'Order Payment Status Updated';
    }


    if (isset($_POST['delete_order'])) {
        $delete_id = $_POST['order_id'];
        $delete_id = filter_var($delete_id, FILTER_SANITIZE_NUMBER_INT); 

        $verify_delete = $conn->prepare("SELECT * FROM `orders` WHERE order_id = ?");
        $verify_delete->execute([$delete_id]);

        if ($verify_delete->rowCount() > 0) {
            $delete_order = $conn->prepare("DELETE FROM `orders` WHERE order_id = ?");
            $delete_order->execute([$delete_id]);

            $success_msg[] = 'Order Deleted';
        } else {
            $warning_msg[] = 'Order Already Deleted';
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Admin orders page</title>

        <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">

        <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    <body>
        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
            <section class="order-container">
                <div class="heading">
                    <h1>Total Orders Placed</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="box-container">
                    <?php
                       $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ?");
                       $select_orders->execute([$seller_id]);

                       if ($select_orders->rowCount() > 0) {
                            while($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <div class="box">
                        <div class="status" style="color: <?php if($fetch_order['status']=='in progress') {echo "limegreen";} else{echo "red";} ?>">
                            <?= $fetch_order['status']; ?>
                        </div>
                        <div class="details">
                            <p>User Name: <span><?= $fetch_order['name']; ?></span></p>
                            <p>User Id: <span><?= $fetch_order['user_id']; ?></span></p>
                            <p>Placed on: <span><?= $fetch_order['dates']; ?></span></p>
                            <p>User Number: <span><?= $fetch_order['number']; ?></span></p>
                            <p>User Email: <span><?= $fetch_order['email']; ?></span></p>
                            <p>Total Price: <span><?= $fetch_order['price']; ?></span></p>
                            <p>Payment Method: <span><?= $fetch_order['method']; ?></span></p>
                            <p>User Address: <span><?= $fetch_order['address']; ?></span></p>
                        </div>
                        <form action="" method="post">
                            <input type="hidden" name="order_id" value="<?= $fetch_order['order_id']; ?>">
                            <select name="update_payment" class="update_payment" style="width:90%;">
                                <option disabled selected><?= $fetch_order['payment_status']; ?></option>
                                <option value="Pending">Pending</option>
                                <option value="Order Delivered">Order Delivered</option>
                            </select>
                            <div class="flex-btn">
                                <input type="submit" name="update_order" value="Update Payment" class="btn">
                                <input type="submit" name="delete_order" value="Delete Order" class="btn">
                            </div>
                        </form>
                    </div>
                    <?php
                            }
                        } else {
                            echo '
                                <div class="empty">
                                    <p>No Orders Placed Yet!</p>
                                </div>
                            ';
                        }
                    ?>
                </div>
            </section>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../js/admin.js"></script>

        <?php include('../components/alert.php'); ?>
        
    </body>
</html>
