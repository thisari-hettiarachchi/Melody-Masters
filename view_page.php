<?php
ob_start();
include 'config/connect.php';

$user_id = '';

// Initialize message arrays for alerts
$success_msg = [];
$warning_msg = [];
$error_msg = [];
$info_msg = [];

// Check for user_id cookie first (like home.php)
if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    // Fallback to session/cookie email lookup
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    } elseif (isset($_COOKIE['email'])) {
        $email = $_COOKIE['email'];
        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }
}

$GLOBALS['user_id'] = $user_id;
include 'actions/add_to_wishlist.php';
include 'actions/add_to_cart.php';

// --- Review submission logic moved here ---
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    // Check if current user has purchased this product (for review eligibility)
    $can_review = false;
    $has_reviewed = false;
    if (!empty($user_id)) {
        $check_purchase = $conn->prepare("
            SELECT o.order_id FROM orders o
            JOIN order_items oi ON o.order_id = oi.order_id
            WHERE o.user_id = ? AND oi.product_id = ? AND o.payment_status = 'completed'
            LIMIT 1
        ");
        $check_purchase->execute([$user_id, $product_id]);
        $can_review = $check_purchase->rowCount() > 0;

        $check_reviewed = $conn->prepare("SELECT review_id FROM reviews WHERE user_id = ? AND product_id = ?");
        $check_reviewed->execute([$user_id, $product_id]);
        $has_reviewed = $check_reviewed->rowCount() > 0;
    }
    // Handle review submission BEFORE any output
    if (isset($_POST['submit_review']) && $can_review && !$has_reviewed) {
        $rating = filter_var($_POST['rating'], FILTER_VALIDATE_INT);
        $review_text = htmlspecialchars(trim($_POST['review_text']), ENT_QUOTES, 'UTF-8');
        if ($rating >= 1 && $rating <= 5) {
            $insert_review = $conn->prepare("
                INSERT INTO reviews (product_id, user_id, rating, review_text)
                VALUES (?, ?, ?, ?)
            ");
            $insert_review->execute([$product_id, $user_id, $rating, $review_text]);
            $success_msg[] = "Thank you for your review!";
            // Redirect to avoid resubmission and show review
            header("Location: view_page.php?product_id=" . $product_id . "&review_success=1");
            exit();
        } else {
            $error_msg[] = "Please select a valid rating.";
        }
    }
}
// --- End review submission logic ---
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Master - Product Detail</title>

    <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">
        
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

</head>

<body>

<?php include('components/user_header.php'); ?>

<div class="banner">
    <div class="detail">
        <h1>Instrument Detail</h1>
        <p>
            At Melody Master, explore a curated range of musical instruments<br>
            and accessories to elevate your musical journey.<br>
            From guitars and keyboards to recording gear, every product is crafted for quality<br>
            and designed to inspire your creativity.
        </p>
        <span>
            <a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>
            Instrument Detail
        </span>
    </div>
</div>

<div class="view_page">
    <div class="heading">
        <h1>Instrument Detail</h1>
        <img src="assets/images/seperator-img.png">
    </div>

<?php
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // ✅ FIXED TABLE NAME
    $select_products = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
    $select_products->execute([$product_id]);

    if ($select_products->rowCount() > 0) {
        while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
?>

<form action="" method="post" class="box">  

    <div class="img-box">
        <?php if ($fetch_products['stock_quantity'] > 9) { ?>
            <span class="stock in">In Stock</span>
        <?php } elseif ($fetch_products['stock_quantity'] == 0) { ?>
            <span class="stock out">Out Of Stock</span>
        <?php } else { ?>
            <span class="stock few">Only Few Left</span>
        <?php } ?>

        <img src="uploaded_files/<?= htmlspecialchars($fetch_products['image_url']); ?>" class="image">
    </div>

    <div class="detail">
        <p class="price">£<?= htmlspecialchars($fetch_products['price']); ?></p>

        <div class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></div>

        <div class="description-block">
            <strong>Description:</strong><br>
            <p><?= nl2br(htmlspecialchars($fetch_products['description'] ?? 'No description available.')); ?></p>
        </div>
        <div class="specifications-block" style="margin-top:1em;">
            <strong>Specifications:</strong><br>
            <p><?= nl2br(htmlspecialchars($fetch_products['specifications'] ?? 'No specifications available.')); ?></p>
        </div>
        <div class="product-meta" style="margin-top:1em;">
            <strong>Brand:</strong> <?= htmlspecialchars($fetch_products['brand'] ?? 'N/A'); ?><br>
            <strong>Type:</strong> <?= htmlspecialchars($fetch_products['product_type'] ?? 'N/A'); ?><br>
            <strong>Category ID:</strong> <?= htmlspecialchars($fetch_products['category_id'] ?? 'N/A'); ?>
        </div>
    </div>

    <div class="button">
        <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_products['product_id']); ?>">
        <input type="hidden" name="qty" value="1">

        <button type="submit" name="add_to_wishlist" class="btn">
            Add to Wishlist <i class="bx bx-heart"></i>
        </button>

        <button type="submit" name="add_to_cart" class="btn">
            Add to Cart <i class="bx bx-cart"></i>
        </button>
    </div>

</form>

<?php
        // Store product_id for reviews section
        $current_product_id = $fetch_products['product_id'];
        }
    } else {
        echo "<p class='error'>Instrument not found.</p>";
        $current_product_id = null;
    }
}
?>
</div>

<!-- Product Reviews Section -->
<?php if (isset($current_product_id) && $current_product_id): ?>
<div class="reviews-section">
    <div class="heading">
        <h1>Customer Reviews</h1>
        <img src="assets/images/seperator-img.png">
    </div>
    
    <?php
    // Check if current user has purchased this product (for review eligibility)
    $can_review = false;
    $has_reviewed = false;
    
    if (!empty($user_id)) {
        // Check if user has purchased this product with completed payment
        $check_purchase = $conn->prepare("
            SELECT o.order_id FROM orders o
            JOIN order_items oi ON o.order_id = oi.order_id
            WHERE o.user_id = ? AND oi.product_id = ? AND o.payment_status = 'completed'
            LIMIT 1
        ");
        $check_purchase->execute([$user_id, $current_product_id]);
        $can_review = $check_purchase->rowCount() > 0;
        
        // Check if user has already reviewed
        $check_reviewed = $conn->prepare("SELECT review_id FROM reviews WHERE user_id = ? AND product_id = ?");
        $check_reviewed->execute([$user_id, $current_product_id]);
        $has_reviewed = $check_reviewed->rowCount() > 0;
    }
    
    // Handle review submission
    if (isset($_POST['submit_review']) && $can_review && !$has_reviewed) {
        $rating = filter_var($_POST['rating'], FILTER_VALIDATE_INT);
        $review_text = htmlspecialchars(trim($_POST['review_text']), ENT_QUOTES, 'UTF-8');
        
        if ($rating >= 1 && $rating <= 5) {
            $insert_review = $conn->prepare("
                INSERT INTO reviews (product_id, user_id, rating, review_text) 
                VALUES (?, ?, ?, ?)
            ");
            $insert_review->execute([$current_product_id, $user_id, $rating, $review_text]);
            $success_msg[] = "Thank you for your review!";
            $has_reviewed = true;
            
            // Refresh page to show the new review
            header("Location: view_page.php?product_id=" . $current_product_id . "&review_success=1");
            exit();
        } else {
            $error_msg[] = "Please select a valid rating.";
        }
    }
    
    // Get all reviews for this product
    $get_reviews = $conn->prepare("
        SELECT r.*, u.first_name, u.last_name, u.username
        FROM reviews r
        JOIN users u ON r.user_id = u.user_id
        WHERE r.product_id = ?
        ORDER BY r.created_at DESC
    ");
    $get_reviews->execute([$current_product_id]);
    
    // Calculate average rating
    $avg_query = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE product_id = ?");
    $avg_query->execute([$current_product_id]);
    $avg_data = $avg_query->fetch(PDO::FETCH_ASSOC);
    $avg_rating = $avg_data['avg_rating'] !== null ? round($avg_data['avg_rating'], 1) : 0;
    $total_reviews = $avg_data['total_reviews'];
    ?>
    
    <!-- Average Rating Display -->
    <div class="rating-summary">
        <div class="avg-rating">
            <span class="rating-number"><?= $avg_rating ?: '0.0'; ?></span>
            <div class="stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bx <?= $i <= round($avg_rating) ? 'bxs-star' : 'bx-star'; ?>"></i>
                <?php endfor; ?>
            </div>
            <span class="total-reviews">(<?= $total_reviews; ?> reviews)</span>
        </div>
    </div>
    
        <!-- Review Popup Trigger Button -->
            <?php if ($can_review && !$has_reviewed): ?>
                <button id="openReviewPopup" class="btn" style="margin-bottom:1em;">Write a Review</button>
                <!-- Review Popup Modal -->
                <div id="reviewPopup" class="review-popup-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);z-index:9999;justify-content:center;align-items:center;">
                    <div class="review-popup-content" style="background:#fff;padding:2em;border-radius:8px;max-width:400px;width:90%;position:relative;">
                        <span id="closeReviewPopup" style="position:absolute;top:10px;right:15px;font-size:1.5em;cursor:pointer;">&times;</span>
                        <h3 style="margin-top:0;">Write a Review</h3>
                        <form action="" method="post" class="review-form">
                            <div class="rating-input" style="margin-bottom:1em;">
                                <p>Your Rating: <span class="required">*</span></p>
                                <div class="star-rating">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" value="<?= $i; ?>" id="popup-star<?= $i; ?>" required style="display:none;">
                                        <label for="popup-star<?= $i; ?>" style="font-size:1.5em;cursor:pointer;"><i class="bx bxs-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="review-text-input" style="margin-bottom:1em;">
                                <p>Your Review:</p>
                                <textarea name="review_text" rows="4" placeholder="Share your experience with this product..." maxlength="1000" style="width:100%;"></textarea>
                            </div>
                            <button type="submit" name="submit_review" class="btn">Submit Review</button>
                        </form>
                    </div>
                </div>
            <?php elseif ($has_reviewed): ?>
                <p class="review-notice"><i class="bx bx-check-circle"></i> You have already reviewed this product.</p>
            <?php elseif (!empty($user_id) && !$can_review): ?>
                <p class="review-notice"><i class="bx bx-info-circle"></i> Only verified purchasers can leave a review.</p>
            <?php else: ?>
                <p class="review-notice"><i class="bx bx-user"></i> Please log in to leave a review.</p>
            <?php endif; ?>
    
    <!-- Display Reviews -->
    <div class="reviews-list">
        <?php if ($get_reviews->rowCount() > 0): ?>
            <?php while ($review = $get_reviews->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <span class="reviewer-name"><?= htmlspecialchars($review['first_name'] . ' ' . substr($review['last_name'], 0, 1) . '.'); ?></span>
                            <span class="review-date"><?= date('d M Y', strtotime($review['created_at'])); ?></span>
                        </div>
                        <div class="review-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bx <?= $i <= $review['rating'] ? 'bxs-star' : 'bx-star'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php if (!empty($review['review_text'])): ?>
                        <p class="review-text"><?= nl2br(htmlspecialchars($review['review_text'])); ?></p>
                    <?php endif; ?>
                    <span class="verified-badge"><i class="bx bx-check-shield"></i> Verified Purchase</span>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="products">
    <div class="heading">
        <h1>Similar Instruments</h1>
        <img src="assets/images/seperator-img.png">
    </div>
    <?php include('shop_similar.php'); ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="assets/js/user.js"></script>

<script>
// Review Popup Modal JS
document.addEventListener('DOMContentLoaded', function() {
    var openBtn = document.getElementById('openReviewPopup');
    var popup = document.getElementById('reviewPopup');
    var closeBtn = document.getElementById('closeReviewPopup');
    if (openBtn && popup && closeBtn) {
        openBtn.addEventListener('click', function() {
            popup.style.display = 'flex';
        });
        closeBtn.addEventListener('click', function() {
            popup.style.display = 'none';
        });
        // Hide popup when clicking outside content
        popup.addEventListener('click', function(e) {
            if (e.target === popup) {
                popup.style.display = 'none';
            }
        });
    }
});
</script>

<?php include('components/footer.php'); ?>
<?php include('components/alert.php'); ?>

</body>
</html>
