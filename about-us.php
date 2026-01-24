<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - About Us</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>About Us</h1>
                <p>
                    At Melody Master, we are passionate about bringing music to life.<br>
                    We offer a wide range of high-quality musical instruments and accessories<br>
                    designed to inspire musicians of all levels — from beginners to professionals.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>About Us</span>
            </div>
        </div>

        <div class="story">
            <div class="heading">
                <h1>Our Story</h1>
                <img src="assets/images/seperator-img.png">
            </div>

            <div class="story-content">
                <img src="assets/images/story.png" alt="Story Image" class="story-image">
                
                <div class="story-container">
                    <div class="box">
                        <p>
                            Melody Master is your trusted destination for premium musical instruments and audio equipment
                            from globally recognized brands such as Yamaha, Fender, Roland, Gibson, Casio, Pearl, and more.<br>
                            Whether you're a student, performer, producer, or hobbyist, we help you create the perfect sound.
                        </p>

                        <p>
                            Founded by music enthusiasts, Melody Master began as a local instrument store and grew into
                            a full-scale online music shop. Today, we proudly serve musicians across Sri Lanka by offering
                            authentic products, expert guidance, and reliable after-sales support.
                        </p>
                    </div>
                </div>
            </div>
        </div>


        <div class="testimonial">
            <div class="heading">
                <h1>Testimonials</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="testimonial_container">
                <div class="slide-row" id="slide">
                    <div class="slide-col">
                        <div class="user-text">
                            <p>Melody Master has everything I need as a guitarist. The quality and service are outstanding!</p>
                            <h2>Olivia</h2>
                            <p>Music Teacher</p>
                        </div>
                        <div class="user-img">
                            <img src="assets/images/testimonial1.jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>The keyboard I purchased sounds amazing. Highly recommend Melody Master for musicians.</p>
                            <h2>Daniel</h2>
                            <p>Composer</p>
                        </div>
                        <div class="user-img">
                            <img src="assets/images/testimonial2.jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>Fast delivery and excellent product quality. Melody Master never disappoints!</p>
                            <h2>Sophia</h2>
                            <p>Music Student</p>
                        </div>
                        <div class="user-img">
                            <img src="assets/images/testimonial3.jpg">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>Great collection of instruments and accessories. Perfect place for professionals.</p>
                            <h2>Alex</h2>
                            <p>Studio Musician</p>
                        </div>
                        <div class="user-img">
                            <img src="assets/images/testimonial4.jpg">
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
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <div class="detail">
                        <div class="img-box">
                            <img src="assets/images/guitar.jpg">
                        </div>
                        <div>
                            <h2>Guitars</h2>
                            <p>
                                From acoustic to electric guitars, our collection offers exceptional tone,
                                craftsmanship, and playability for musicians of every style.
                            </p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="assets/images/key.jpg">
                        </div>
                        <div>
                            <h2>Keyboards & Pianos</h2>
                            <p>
                                Discover digital pianos and keyboards designed for learning, performance,
                                and professional music production.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="box">
                    <div class="detail">
                        <div class="img-box">
                            <img src="assets/images/drum.jpg">
                        </div>
                        <div>
                            <h2>Drums & Percussion</h2>
                            <p>
                                Explore acoustic and electronic drum kits built for rhythm, durability,
                                and expressive performance.
                            </p>
                        </div>
                    </div>
                    <div class="detail">
                        <div class="img-box">
                            <img src="assets/images/acc.jpg">
                        </div>
                        <div>
                            <h2>Accessories & Audio</h2>
                            <p>
                                Complete your setup with amplifiers, cables, stands, microphones,
                                and essential music accessories.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="assets/js/user.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
</html>
