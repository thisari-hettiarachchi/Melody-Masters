<?php 
    include __DIR__ . '/config/connect.php';


    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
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

    include 'actions/add_to_cart.php';

    if (isset($_POST['delete_item'])) {
        if (isset($_POST['wishlist_id']) && !empty($_POST['wishlist_id'])) {
            $wishlist_id = $_POST['wishlist_id'];
            $wishlist_id = filter_var($wishlist_id, FILTER_SANITIZE_NUMBER_INT);

            $verify_delete = $conn->prepare("SELECT * FROM `wishlist` WHERE wishlist_id = ? AND user_id = ?");
            $verify_delete->execute([$wishlist_id, $user_id]);

            if ($verify_delete->rowCount() > 0) {
                $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE wishlist_id = ?");
                if ($delete_wishlist->execute([$wishlist_id])) {
                    $_SESSION['success_msg'][] = 'Item Removed from Wishlist Successfully';
                } else {
                    $_SESSION['warning_msg'][] = 'Failed to Remove Item. Try again.';
                }
            } else {
                $_SESSION['warning_msg'][] = 'Item Already Removed or Not Found';
            }
        } else {
            $_SESSION['warning_msg'][] = 'Invalid item ID';
        }
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit();
    }
?>
<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - My Wishlist</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>My Wishlist</h1>
                <p>At Melody Master, save your favorite musical instruments and accessories<br>
                for easy access and future purchase.<br>
                Discover guitars, keyboards, drums, and more — all at your fingertips.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a> My Wishlist</span>
            </div>
        </div>

        <div class="products">
            <div class="heading">
                <h1>My Wishlist</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="products-grid">
                <?php
                    $grand_total = 0;

                    $select_wishlist = $conn->prepare("SELECT w.*, p.*, c.category_name FROM `wishlist` w 
                        JOIN `products` p ON w.product_id = p.product_id 
                        LEFT JOIN `categories` c ON p.category_id = c.category_id 
                        WHERE w.user_id = ?");
                    $select_wishlist->execute([$user_id]);

                    if ($select_wishlist->rowCount() > 0) {
                        while ($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <form action="" method="post" class="product-card <?php if($fetch_wishlist['stock_quantity'] == 0){echo "disabled";}?>">
                    <div class="product-image">
                        <img src="uploaded_files/<?= htmlspecialchars($fetch_wishlist['image_url']); ?>" alt="<?= htmlspecialchars($fetch_wishlist['product_name']); ?>">
                        
                        <?php if ($fetch_wishlist['product_type'] === 'digital'): ?>
                            <span class="badge type-digital"><i class="bx bx-download"></i> Digital</span>
                        <?php endif; ?>
                        
                        <?php if ($fetch_wishlist['stock_quantity'] > 9): ?>
                            <span class="stock in-stock">In Stock</span>
                        <?php elseif ($fetch_wishlist['stock_quantity'] == 0): ?>
                            <span class="stock out-of-stock">Out Of Stock</span>
                        <?php else: ?>
                            <span class="stock low-stock">Only <?= $fetch_wishlist['stock_quantity']; ?> Left</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <span class="category-tag"><?= htmlspecialchars($fetch_wishlist['category_name'] ?? 'Uncategorized'); ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($fetch_wishlist['product_name']); ?></h3>
                        <?php if (!empty($fetch_wishlist['brand'])): ?>
                            <span class="brand"><?= htmlspecialchars($fetch_wishlist['brand']); ?></span>
                        <?php endif; ?>
                        <p class="product-price">£<?= number_format($fetch_wishlist['price'], 2); ?></p>
                        
                        <input type="hidden" name="product_id" value="<?= $fetch_wishlist['product_id'] ?>">
                        <input type="hidden" name="wishlist_id" value="<?= $fetch_wishlist['wishlist_id']; ?>">
                    </div>

                    <div class="product-actions">
                        <div class="action-buttons">
                            <button type="submit" name="add_to_cart" class="action-btn cart-btn" title="Add to Cart">
                                <i class="bx bx-cart"></i>
                            </button>
                            <a href="view_page.php?product_id=<?= $fetch_wishlist['product_id'] ?>" class="action-btn view-btn" title="View Details">
                                <i class="bx bx-show"></i>
                            </a>
                            <button type="submit" name="delete_item" class="action-btn" title="Remove from Wishlist" onclick="return confirm('Remove from wishlist?');" style="background: #dc3545;">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                        
                        <div class="buy-section">
                            <input type="number" name="qty" required min="1" value="1" max="99" class="qty-input" id="qty_wish_<?= $fetch_wishlist['product_id'] ?>">
                            <button type="button" class="btn buy-btn" onclick="buyNowWish(<?= $fetch_wishlist['product_id'] ?>)">Buy Now</button>
                        </div>
                    </div>
                </form>

                <?php
                        $grand_total += $fetch_wishlist['price'];
                        }
                    } else {
                        echo '<div class="no-products">
                            <i class="bx bx-heart"></i>
                            <p>No instruments added to your wishlist yet!</p>
                            <a href="shop.php" class="btn">Browse Shop</a>
                        </div>';
                    }
                ?>
            </div>
        </div>

        <script>
        function buyNowWish(productId) {
            const qty = document.getElementById('qty_wish_' + productId).value;
            window.location.href = 'checkout.php?get_id=' + productId + '&qty=' + qty;
        }
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="assets/js/user.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>
