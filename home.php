<?php 
    include 'components/connect.php';

    if (isset($_COOKIE['user_id'])) {
        $user_id = $_COOKIE['user_id'];
    }else{
        $user_id = '';
    }


?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Home Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="slider-container">
            <div class="slider">
                <div class="sliderBox active">
                    <div class="textBox">
                        <h1>Step Into Style, <br> One Step at a Time</h1>
                        <a href="menu.php" class="btn">Shop Now</a>
                    </div>
                    <div class="imgBox">
                        <img src="images/Untitled design (2).png">
                    </div>
                </div>
                <div class="sliderBox">
                    <div class="textBox">
                        <h1>Where Quality <br> Meets Your Soul</h1>
                        <a href="menu.php" class="btn">Shop Now</a>
                    </div>
                    <div class="imgBox">
                        <img src="images/loging_bg.png">
                    </div>
                </div>
            </div>
            <ul class="controls">
                <li onclick="prevSlide();" class="prev">
                    <i class="bx bxs-left-arrow-alt"></i>
                </li>
                <li onclick="nextSlide();" class="next">
                    <i class="bx bxs-right-arrow-alt"></i>
                </li>
            </ul>
        </div>


        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/script.js"></script>
        <script src="js/adminscript.js"></script>
        
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



