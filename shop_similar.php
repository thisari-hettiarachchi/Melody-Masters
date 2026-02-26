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
?>

<div class="products">
    <div class="products-grid">
        <?php
            $select_products = $conn->prepare("SELECT p.*, c.category_name FROM `products` p 
                JOIN categories c ON p.category_id = c.category_id 
                WHERE p.status = ? ORDER BY RAND() LIMIT 6");
            $select_products->execute(['active']);

            if ($select_products->rowCount() > 0) {
                while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
        ?>

        <form action="" method="post" class="product-card <?php if($fetch_products['stock_quantity'] == 0){echo "disabled";} ?>">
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
                    <input type="number" name="qty" required min="1" value="1" max="99" class="qty-input" id="qty_similar_<?= $fetch_products['product_id'] ?>">
                    <button type="button" class="btn buy-btn" onclick="buyNowSimilar(<?= $fetch_products['product_id'] ?>)">Buy Now</button>
                </div>
            </div>
        </form>

        <?php
                }
            } else {
                echo '<div class="no-products">
                    <i class="bx bx-search-alt"></i>
                    <p>No musical instruments added yet!</p>
                </div>';
            }
        ?>
    </div>
</div>

<script>
function buyNowSimilar(productId) {
    const qty = document.getElementById('qty_similar_' + productId).value;
    window.location.href = 'checkout.php?get_id=' + productId + '&qty=' + qty;
}
</script>
