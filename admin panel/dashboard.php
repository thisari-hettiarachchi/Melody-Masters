<?php 
    include '../components/connect.php';

    if (isset($_COOKIE['seller_id'])) {
        $seller_id = $_COOKIE['seller_id'];
    } else {
        $seller_id = '';
        header('location:login.php');
    }

?>


<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="wdth=device-width, initial-scale=1">
        
        <title>StepUpShoes - Admin dashboard page</title>

        <link rel="stylesheet" type="text/css" href="../css/admin_style.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
        
    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
        </div>








        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../js/admin_script.js"></script>

        <?php include('../components/alert.php'); ?>
    </body>
    
</html>