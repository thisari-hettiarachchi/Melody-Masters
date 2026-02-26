<?php 
    include 'config/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    // Initialize message arrays for alerts
    $success_msg = [];
    $warning_msg = [];
    $error_msg = [];
    $info_msg = [];

    $user_id = null; 

    if (isset($_COOKIE['email'])) {
        $email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);

        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    if (isset($_POST['update_cart'])) {
        $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_NUMBER_INT);
        $qty = filter_var($_POST['qty'], FILTER_SANITIZE_NUMBER_INT);

        $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE cart_id = ?");
        $update_qty->execute([$qty, $cart_id]);

        $success_msg[] = 'Cart Quantity Updated Successfully';
    }

    // Delete cart item
    if (isset($_POST['delete_item'])) {
        $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_NUMBER_INT);

        $verify_delete_item = $conn->prepare("SELECT * FROM `cart` WHERE cart_id = ?");
        $verify_delete_item->execute([$cart_id]);

        if ($verify_delete_item->rowCount() > 0) {
            $delete_cart_id = $conn->prepare("DELETE FROM `cart` WHERE cart_id = ?");
            $delete_cart_id->execute([$cart_id]);

            $success_msg[] = 'Item Removed Successfully';
        } else {
            $warning_msg[] = 'Item Already Removed or Not Found';
        }
    }

?>


<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Cart Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Cart</h1>
                <p>At Melody Master, we're passionate about delivering the finest <br> musical instruments and accessories.<br>
                Our carefully curated collection is designed to inspire your musical journey,<br> offering quality without compromising on craftsmanship.
                </p>
                <span><a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>Cart</span>
            </div>
        </div>

        <div class="products">
            <div class="heading">
                <h1>My Cart</h1>
                <img src="assets/images/seperator-img.png">
            </div>
            <div class="products-grid">
                <?php
                    $grand_total = 0;

                    $select_cart = $conn->prepare("SELECT c.*, p.*, cat.category_name FROM `cart` c 
                        JOIN `products` p ON c.product_id = p.product_id 
                        LEFT JOIN `categories` cat ON p.category_id = cat.category_id 
                        WHERE c.user_id = ?");
                    $select_cart->execute([$user_id]);

                    if ($select_cart->rowCount() > 0) {
                        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                            $sub_total = (int)$fetch_cart['quantity'] * (float)$fetch_cart['price'];
                ?>
                <form action="" method="post" class="product-card <?php if ($fetch_cart['stock_quantity'] == 0) { echo "disabled"; } ?>">
                    <div class="product-image">
                        <img src="uploaded_files/<?= htmlspecialchars($fetch_cart['image_url']); ?>" alt="<?= htmlspecialchars($fetch_cart['product_name']); ?>">
                        
                        <?php if ($fetch_cart['product_type'] === 'digital'): ?>
                            <span class="badge type-digital"><i class="bx bx-download"></i> Digital</span>
                        <?php endif; ?>
                        
                        <?php if ($fetch_cart['stock_quantity'] > 9): ?>
                            <span class="stock in-stock">In Stock</span>
                        <?php elseif ($fetch_cart['stock_quantity'] == 0): ?>
                            <span class="stock out-of-stock">Out Of Stock</span>
                        <?php else: ?>
                            <span class="stock low-stock">Only <?= $fetch_cart['stock_quantity']; ?> Left</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <span class="category-tag"><?= htmlspecialchars($fetch_cart['category_name'] ?? 'Uncategorized'); ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($fetch_cart['product_name']); ?></h3>
                        <?php if (!empty($fetch_cart['brand'])): ?>
                            <span class="brand"><?= htmlspecialchars($fetch_cart['brand']); ?></span>
                        <?php endif; ?>
                        <p class="product-price">£<?= number_format($fetch_cart['price'], 2); ?></p>
                        <p class="sub-total-info">Subtotal: <strong>£<?= number_format($sub_total, 2); ?></strong></p>
                        
                        <input type="hidden" name="cart_id" value="<?= $fetch_cart['cart_id']; ?>">
                    </div>

                    <div class="product-actions">
                        <div class="action-buttons">
                            <a href="view_page.php?product_id=<?= $fetch_cart['product_id'] ?>" class="action-btn view-btn" title="View Details">
                                <i class="bx bx-show"></i>
                            </a>
                            <button type="submit" name="delete_item" class="action-btn" title="Remove from Cart" onclick="return confirm('Remove from cart?');" style="background: #dc3545;">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                        
                        <div class="buy-section">
                            <input type="number" name="qty" required min="1" value="<?= $fetch_cart['quantity']; ?>" max="99" class="qty-input">
                            <button type="submit" name="update_cart" class="btn buy-btn">Update</button>
                        </div>
                    </div>
                </form>

                <?php
                    $grand_total += $sub_total;
                    }
                } else {
                    echo '<div class="no-products">
                        <i class="bx bx-cart"></i>
                        <p>No products added to cart yet!</p>
                        <a href="shop.php" class="btn">Browse Shop</a>
                    </div>';
                }
                ?>
            </div>

            <?php if ($grand_total != 0) { ?>
                <div class="cart-total">
                    <p>Total Amount Payable : <span> £<?= number_format($grand_total, 2); ?></span></p>
                    <div class="button">
                        <a href="checkout.php" class="btn">Proceed to Checkout</a>
                    </div>
                </div>
            <?php } ?>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="assets/js/user.js"></script>
        <script src="assets/js/admin.js"></script>
        
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>
