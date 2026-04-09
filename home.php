<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include 'config/connect.php';

    if (isset($_COOKIE['user_id'])) {
        $user_id = $_COOKIE['user_id'];
    } else {
        $user_id = '';
    }

    include 'actions/add_to_wishlist.php';
    include 'actions/add_to_cart.php';
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Home Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <section class="hero-section">
            <!-- Left Content Panel -->
            <div class="content-panel">
                <div class="floating-icon icon-1">♪</div>
                <div class="floating-icon icon-2">♫</div>
                
                <div class="hero-content">
                    <span class="hero-label">Premium Instruments</span>
                    <h1 class="hero-title">
                        Create <span class="highlight">Harmony</span>,<br>
                        Feel the Music
                    </h1>
                    <p class="hero-description">
                        Discover our curated collection of professional instruments designed to inspire musicians at every level. From classic acoustics to modern electrics.
                    </p>
                    <div class="hero-actions">
                        <a href="shop.php" class="btn btn-primary">Explore Collection</a>
                    </div>
                </div>
            </div>

            <!-- Right Image Panel -->
            <div class="image-panel">
                <div class="image-slider">
                    <div class="slide active">
                        <img src="assets/images/hero.png" alt="Acoustic Guitar">
                    </div>
                    <div class="slide">
                        <img src="assets/images/hero1.png" alt="Electric Guitar">
                    </div>
                </div>

                <!-- Slide Indicators -->
                <div class="slide-indicators">
                    <div class="indicator active" data-slide="0">
                        <img src="assets/images/hero.png" alt="Acoustic">
                    </div>
                    <div class="indicator" data-slide="1">
                        <img src="assets/images/hero1.png" alt="Electric">
                    </div>
                </div>
            </div>
        </section>


        <div class="products">
            <div class="heading">
                <h1>Our Latest Instruments</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="products-grid">
                <?php
                    $select_products = $conn->prepare("SELECT p.*, c.category_name FROM `products` p 
                        JOIN categories c ON p.category_id = c.category_id 
                        WHERE p.status = ? ORDER BY p.created_at DESC LIMIT 8");
                    $select_products->execute(['active']);

                    if ($select_products->rowCount() > 0) {
                        while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
                ?>

                <form action="" method="post" class="product-card <?php if($fetch_products['stock_quantity'] == 0){echo "disabled";}?>">
                    <div class="product-image">
                        <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image_url']); ?>" alt="<?= htmlspecialchars($fetch_products['product_name']); ?>">
                        
                        <?php if ($fetch_products['product_type'] === 'digital'): ?>
                            <span class="badge type-digital"><i class="bx bx-download"></i> Digital</span>
                        <?php endif; ?>
                        
                        <?php if ($fetch_products['stock_quantity'] > 9): ?>
                            <span class="stock in-stock">In Stock</span>
                        <?php elseif ($fetch_products['stock_quantity'] == 0): ?>
                            <span class="stock out-of-stock">Out Of Stock</span>
                        <?php else: ?>
                            <span class="stock low-stock">Only <?= $fetch_products['stock_quantity']; ?> Left</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <span class="category-tag"><?= htmlspecialchars($fetch_products['category_name']); ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>
                        <?php if (!empty($fetch_products['brand'])): ?>
                            <span class="brand"><?= htmlspecialchars($fetch_products['brand']); ?></span>
                        <?php endif; ?>
                        <p class="product-price">£<?= number_format($fetch_products['price'], 2); ?></p>
                        
                        <input type="hidden" name="product_id" value="<?= $fetch_products['product_id'] ?>">
                    </div>

                    <div class="product-actions">
                        <div class="action-buttons">
                            <button type="submit" name="add_to_cart" class="action-btn cart-btn" title="Add to Cart">
                                <i class="bx bx-cart"></i>
                            </button>
                            <button type="submit" name="add_to_wishlist" class="action-btn wishlist-btn" title="Add to Wishlist">
                                <i class="bx bx-heart"></i>
                            </button>
                            <a href="view_page.php?product_id=<?= $fetch_products['product_id'] ?>" class="action-btn view-btn" title="View Details">
                                <i class="bx bx-show"></i>
                            </a>
                        </div>
                        
                        <div class="buy-section">
                            <input type="number" name="qty" required min="1" value="1" max="99" class="qty-input" id="qty_home_<?= $fetch_products['product_id'] ?>">
                            <button type="button" class="btn buy-btn" onclick="buyNow(<?= $fetch_products['product_id'] ?>, 'home')">Buy Now</button>
                        </div>
                    </div>
                </form>

                <?php
                        }
                    } else {
                        echo '<div class="no-products">
                            <i class="bx bx-search-alt"></i>
                            <p>No instruments added yet!</p>
                        </div>';
                    }
                ?>
            </div>
        </div>

        <div class="categories">
            <div class="heading">
                <h1>Shop by Category</h1>
                <img src="assets/images/seperator-img.png" alt="Separator">
            </div>
            <div class="box-container">
                <a href="shop.php?category=Guitars" class="box category-link" aria-label="Shop Guitars">
                    <div class="category-content">
                        <img src="assets/images/guitar.jpg" alt="Acoustic Guitar">
                        <h3 class="btn">Guitars</h3>
                    </div>
                </a>
                <a href="shop.php?category=Keyboards" class="box category-link" aria-label="Shop Pianos">
                    <div class="category-content">
                        <img src="assets/images/key.jpg" alt="Keyboard">
                        <h3 class="btn">Keyboards</h3>
                    </div>
                </a>
                <a href="shop.php?category=Drums%20%26%20Percussion" class="box category-link" aria-label="Shop Drums">
                    <div class="category-content">
                        <img src="assets/images/drum.jpg" alt="Drums">
                        <h3 class="btn">Drums</h3>
                    </div>
                </a>
                <a href="shop.php?category=Accessories" class="box category-link" aria-label="Shop Accessories">
                    <div class="category-content">
                        <img src="assets/images/acc.jpg" alt="Music Accessories">
                        <h3 class="btn">Accessories</h3>
                    </div>
                </a>
                <a href="shop.php?category=Digital%20Sheet%20Music" class="box category-link" aria-label="Shop Sheet Music">
                    <div class="category-content">
                        <img src="assets/images/sheet-music.jpg" alt="Sheet Music">
                        <h3 class="btn">Sheet Music</h3>
                    </div>
                </a>
            </div>
        </div>

        <div class="instrument-highlight">
            <div class="overlay">
                <div class="detail animate-in">
                    <h1>
                        From Beginner to Pro,<br>
                        <span>We Have the Perfect Instrument</span>
                    </h1>
                    <p>
                        Explore our collection of musical instruments designed for every skill level.<br>
                        Find the perfect guitar, keyboard, drum set, or accessory to elevate your music.<br>
                        At Melody Master, we combine quality, style, and performance to bring your music to life.
                    </p>
                    <a href="shop.php" class="btn">Shop Now</a>
                </div>
            </div>
        </div>

        <div class="brands">
            <div class="heading">
                <h1>Shop by Brands</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <div class="box">
                    <a href="shop.php?brand=Yamaha" class="brand-content">
                        <img src="assets/images/yamaha.png" alt="Yamaha">
                        <h3 class="btn">Yamaha</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php?brand=Fender" class="brand-content">
                        <img src="assets/images/fender.png" alt="Fender">
                        <h3 class="btn">Fender</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php?brand=Roland" class="brand-content">
                        <img src="assets/images/roland.png" alt="Roland">
                        <h3 class="btn">Roland</h3>
                    </a>
                </div>
                <div class="box">
                    <a href="shop.php?brand=Gibson" class="brand-content">
                        <img src="assets/images/gibson.png" alt="Gibson">
                        <h3 class="btn">Gibson</h3>
                    </a>
                </div>
            </div>
        </div>

        <img src="assets/images/new.png" class="menu-banner">

        <div class="service">
            <div class="heading">
                <h1>Our Services</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="service-container">
                <div class="service-row">
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <img src="assets/images/services (5).png" class="img">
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
                                <img src="assets/images/services.png" class="img">
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Delivery</h4>
                            <span>Fast & Reliable</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <img src="assets/images/services (2).png" class="img">
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Support</h4>
                            <span>24/7 Assistance</span>
                        </div>
                    </div>
                </div>
                <div class="service-row">
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <img src="assets/images/service.png" class="img">
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Returns</h4>
                            <span>Easy & Free</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <img src="assets/images/services (7).png" class="img">
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Gift Service</h4>
                            <span>Perfect for Musicians</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <img src="assets/images/discount.png" class="img">
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Discounts</h4>
                            <span>Promo codes & deals</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
        
        <script>
        function buyNow(productId, prefix) {
            const qty = document.getElementById('qty_' + prefix + '_' + productId).value;
            window.location.href = 'checkout.php?get_id=' + productId + '&qty=' + qty;
        }
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        <script src="assets/js/user.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
</html>
