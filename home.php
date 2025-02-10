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

        <link rel="stylesheet" type="text/css" href="css/userstyle.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <section class="slider-container">
            <div class="slider">
                <div class="sliderBox active">
                    <div class="textBox">
                        <h1>Step Into Style, <br> One Step at a Time</h1>
                        <a href="shop.php" class="btn">Shop Now</a>
                    </div>
                    <div class="imgBox">
                        <img src="images/Untitled design.png" alt="Slide 1">
                    </div>
                </div>
                <div class="sliderBox">
                    <div class="textBox">
                        <h1>Where Quality <br> Meets Your Soul</h1>
                        <a href="shop.php" class="btn">Shop Now</a>
                    </div>
                    <div class="imgBox">
                        <img src="images/Untitled design (2).png" alt="Slide 2">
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
        </section>


        <div class="categories">
            <div class="heading">
                <h1>Categories Features</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <a href="shop.php" class="category-content">
                        <img src="images/jodan 4.webp">
                        <h3 class="btn">Men</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="category-content">
                        <img src="images/120mm Women's  Heels.jpg">
                        <h3 class="btn">Women</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="category-content">
                        <img src="images/kids.png">
                        <h3 class="btn">Kids</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="category-content">
                        <img src="images/spikes.png">
                        <h3 class="btn">Sports</h3>
                    </a>
                </div>
            </div>
        </div>


        
        <div class="shoe-container">
            <div class="overlay">
                <div class="detail">
                    <h1>From Casual to Classy, <br> We've Got You Covered </h1>
                    <p>Step into style with out versatile shoe collection, designed for every occasion. <br>
                    Find the perfect pair for any occation, from everyday casuals to elegand formals. <br>  At StepUp,
                    we blend style, comfort, and quality to keep you looking and feeling your best with every step.</p>
                    <a href="shop.php" class="btn">Shop Now</a>
                </div>
            </div>
        </div>



        <div class="brands">
            <div class="heading">
                <h1>Shop By Brands</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/NIKE+AIR+MAX+270+(GS).png">
                        <h3 class="btn">Nike</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/adidas.jpg">
                        <h3 class="btn">Adidas</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/jordan.webp">
                        <h3 class="btn">Jordan</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/timberland.png">
                        <h3 class="btn">Timberland</h3>
                    </a>
                </div>
            </div>
        </div>



        <div class="service">
            <div class="heading">
                <h1>Our Services</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="images/services (5).png" class="img">
                        </div>
                    </div>
                    <div class="detail">
                        <h4>Payment</h4>
                        <span>100% secure</span>
                    </div>
                </div>
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="images/services.png" class="img">
                        </div>
                    </div>
                    <div class="detail">
                        <h4>Delivery</h4>
                        <span>100% secure</span>
                    </div>
                </div>
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="images/services (2).png" class="img">
                        </div>
                    </div>
                    <div class="detail">
                        <h4>Support</h4>
                        <span>24*7 hours</span>
                    </div>
                </div>
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="images/service.png" class="img">
                        </div>
                    </div>
                    <div class="detail">
                        <h4>Returns</h4>
                        <span>24*7 free return</span>
                    </div>
                </div>
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="images/services (7).png" class="img">
                        </div>
                    </div>
                    <div class="detail">
                        <h4>Gift Service</h4>
                        <span>Support Gift Service</span>
                    </div>
                </div>
                <div class="box">
                    <div class="icon">
                        <div class="icon-box">
                            <img src="images/discount.png" class="img">
                        </div>
                    </div>
                    <div class="detail">
                        <h4>Discounts</h4>
                        <span>Promo codes & discounts</span>
                    </div>
                </div>
            </div>
        </div>

        

        <img src="images/new.jpg" class="menu-banner">
        
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/user-script.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



