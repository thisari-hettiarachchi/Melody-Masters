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
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <section class="slide-container">
            <div class="slider">
                <div class="sliderBox active">
                    <div class="textBox">
                        <h1>Step Into Style, <br> One Step at a Time</h1>
                        <a href="shop.php" class="btn">Shop Now</a>
                    </div>
                    <div class="imgBox">
                        <img src="images/STEPUP2.jpg" alt="Slide 1">
                    </div>
                </div>
                <div class="sliderBox">
                    <div class="textBox">
                        <h1>Where Quality <br> Meets Your Soul</h1>
                        <a href="shop.php" class="btn">Shop Now</a>
                    </div>
                    <div class="imgBox">
                        <img src="images/STEPUP3.jpg" alt="Slide 2">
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


        <div class="products">
            <div class="heading">
                <h1>Our Latest Products</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php
                    $select_products = $conn->prepare("SELECT * FROM `product` WHERE status = ?");
                    $select_products->execute(['active']);

                    if ($select_products->rowCount() > 0) {
                        while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
                ?>

                <form action="" method="post" class="box <?php if($fetch_products['stock'] == 0){echo"disabled";}?>">
                    <img src="uploaded_files/<?= $fetch_products['image']; ?>" class="image">
                    <?php  
                        if ($fetch_products['stock'] > 9) { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                        <?php } elseif ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                        <?php } else { ?>
                            <span class="stock" style="color: red;">Only Few Left</span>
                        <?php } ?>

                    <div class="content">
                        <img src="images/shape-19.png" alt="" class="shape">
                        <h3 class="name"><?= $fetch_products['name']; ?></h3>
                        <div class="button">
                            <div>
                                <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                                <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>
                                <a href="view_page.php?product_id=<?= $fetch_products['product_id'] ?>" class="bx bxs-show"></a>
                            </div>
                        </div>
                        <h3 class="price">Rs.<?=$fetch_products['price']; ?></h3>
                        <input type="hidden" name="product_id" value="<?= $fetch_products['product_id'] ?>">
                    </div>
                </form>

                <?php
                        }
                    }else{
                        echo '
                        <div class="empty">
                            <p>No products added yet!</p>
                        </div>';
                    }
                ?>
            </div>
        </div>

        <div class="categories">
            <div class="heading">
                <h1>Categories Features</h1>
                <img src="images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <a href="shop.php" class="category-content">
                        <img src="images/jordan.jpg">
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
                        <img src="images/kids.jpg">
                        <h3 class="btn">Kids</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="category-content">
                        <img src="images/spikes.jpg">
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
                        <img src="images/nike logo.png">
                        <h3 class="btn">Nike</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/adidas logo.png">
                        <h3 class="btn">Adidas</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/jordan logo.png">
                        <h3 class="btn">Jordan</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/timb logo.png">
                        <h3 class="btn">Timberland</h3>
                    </a>
                </div>
            </div>
            <div class="box-container">
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/puma logo.png">
                        <h3 class="btn">Puma</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/reebok logo.webp">
                        <h3 class="btn">Reebok</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/av logo.png">
                        <h3 class="btn">AVI</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php" class="brand-content">
                        <img src="images/fila logo.webp">
                        <h3 class="btn">Fila</h3>
                    </a>
                </div>
            </div>
        </div>

        <img src="images/new.jpg" class="menu-banner"></div>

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
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/user.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



