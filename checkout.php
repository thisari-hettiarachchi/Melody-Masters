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

        <title>StepUpShoes - Checkout Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Checkout</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footware is deisgned to support your active lifestyle, offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Checkout</span>
            </div>
        </div>
        <div class="checkout">
            <div class="heading">
                <h1>Checkout Summary</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="row">
                <form action="" method="post" class="register">
                    <input type="hidden" name="p_id" value="<?= $get_id; ?>">
                    <h3>Billing Details</h3>
                    <div class="flex">
                </form>
            </div>
        </div>

        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/adminscript.js"></script>
        <script src="js/user-script.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



