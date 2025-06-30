<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - About Us Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>About Us</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect <br> blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footware is deisgned to support your active lifestyle,<br> offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>About Us</span>
            </div>
        </div>

        <div class="story">
            <div class="heading">
                <h1>Our Story</h1>
                <img src="images/seperator-img.png">
            </div>

            <div class="story-content">
                <img src="images/story.png" alt="Story Image" class="story-image">
                
                <div class="story-container">
                    <div class="box">
                        <p>StepUp Shoes is your go-to destination for premium, authentic footwear from globally trusted brands like <br> 
                        Nike, Adidas, Jordan, Timberland, Puma, Reebok, AVI, and Fila. <br> 
                        Whether you’re an athlete, fashion enthusiast, or casual sneaker lover, we’re here to elevate your step — one pair at a time.</p>

                        <p>Founded with a passion for sneakers and street culture, StepUp Shoes began as a small retail store and quickly grew into a recognized online destination for quality footwear.<br>
                        We've since partnered with trusted suppliers and brand distributors to serve customers across Sri Lanka.</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="testimonial">
            <div class="heading">
                <h1>Testimonial</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="testimonial_container">
                <div class="slide-row" id="slide">
                    <div class="slide-col">
                        <div class="user-text">
                            <p>If you are looking for comfort and style, I highly recommend StepUp shoes! You won't regret it!</p>
                            <h2>Olivia</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial1.jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>I've been recommending StepUp to all my friends. The fit is perfect, and they're great for both everyday wear and active lifestyles.</p>
                            <h2>Deniel</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial2.jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>If you are looking for comfort and style, I highly recommend StepUp shoes! You won't regret it!</p>
                            <h2>Sophia</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial3.jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>I've been recommending StepUp to all my friends. The fit is perfect, and they're great for both everyday wear and active lifestyles.</p>
                            <h2>Alexa</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="images/testimonial4.jpg">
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
            <div class="heading">
                <h1>Our Mission</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/abmen.png">
                        </div>
                        <div>
                            <h2>Men's Shoes</h2>
                            <p>Combining modern design with lasting comfort, our men's 
                            collection is made to suit both casual and active lifesyles, ensuring support and style with every step.</p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/abwomen.png">
                        </div>
                        <div>
                            <h2>Women's Shoes</h2>
                            <p>Blending elegance with everyday ease, our women’s collection is crafted for confident style 
                            and all-day comfort, wherever life takes you.</p>
                        </div>
                    </div>
                    
                </div>
                <div class="box">
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/abkid.png">
                        </div>
                        <div>
                            <h2>Kids's Shoes</h2>
                            <p>Designed for growing feet and endless adventures, our kids’ collection offers 
                            playful designs, reliable support, and durability parents can trust.</p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="images/absport.png">
                        </div>
                        <div>
                            <h2>Sport's Shoes</h2>
                            <p>Engineered for performance and built for movement, our sports collection 
                            delivers the perfect balance of agility, support, and next-level comfort.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/testimonial.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



