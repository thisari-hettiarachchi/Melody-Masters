<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - About Us Page</title>

        <link rel="stylesheet" type="text/css" href="css/user-style.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>About Us</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footware is deisgned to support your active lifestyle, offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>About Us</span>
            </div>
        </div>

        <div class="story">
            <div class="heading">
                <h1>Our Story</h1>
                <img src="images/seperator-img.png">
            </div>
            <p>StepUp Shoes was born from a simple idea to create footware that doesn't just look good but feels great too.<br>
            What started as a passion for high-quality, comfortable shoes has grown into a brand dedicated to bringing you the best 
            design, durablity and comfort.<br> Every pair we create is crafted with care, ensuring that yur feet feel supported every sep of the way.
            </p>
            <a href="menu.php" class="btn">Our Services</a>
        </div>

        <div class="standard">
            <div class="heading">
                <h1>Our Standards</h1>
                <img src="images/seperator-img.png">
            </div>
            <p>At StepUp Shoes, we upload the highest standrad of quality, craftmanship, and comfort.<br>
            Each pair is made with careflly selected materials and undergoes rigorous testing to ensure durablity and style.
            </p>
        </div>

        <div class="testimonial">
            <div class="heading">
                <h1>Testimonial</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="testimonial-container">
                <div class="slide-row" id="slide">
                    <div class="slide-col">
                        <div class="user-text">
                            <p>If you are looking for comfort and style, I highly recommend StepUp shoes! You won't regret it!</p>
                            <h2>Olivia</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial (1).jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>I've been recommending StepUp to all my friends. The fit is perfect, and they're great for both everyday wear and active lifestyles.</p>
                            <h2>Deniel</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial (2).jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>If you are looking for comfort and style, I highly recommend StepUp shoes! You won't regret it!</p>
                            <h2>Sophia</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial (3).jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>I've been recommending StepUp to all my friends. The fit is perfect, and they're great for both everyday wear and active lifestyles.</p>
                            <h2>Alexa</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial (4).jpg">
                        </div>
                    </div>
                </div>
            </div>
            <div class="indicator">
                <span class="btn1 active"></span>
                <span class="btn1"></span>
                <span class="btn1"></span>
                <span class="btn1"></span>
            </div>
        </div>


        <div class="mission">
            <div class="box-container">
                <div class="box">
                    <div class="heading">
                        <h1>Our Mission</h1>
                        <img src="images/seperator-img.png">
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/">
                        </div>
                        <div>
                            <h2>Men's Shoes</h2>
                            <p>Combining modern design with lasting comfort, our men's 
                            collection is made to suit both casual and active lifesyles, ensuring support and style with every step.</p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/">
                        </div>
                        <div>
                            <h2>Women's Shoes</h2>
                            <p></p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/">
                        </div>
                        <div>
                            <h2>Kids's Shoes</h2>
                            <p></p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/">
                        </div>
                        <div>
                            <h2>Sport's Shoes</h2>
                            <p></p>
                        </div>
                    </div>
                </div>
                <div class="box">
                    <img src="images/">
                </div>
            </div>
        </div>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/adminscript.js"></script>
        <script src="js/user-script.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



