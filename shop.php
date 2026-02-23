<?php 
include __DIR__ . '/config/connect.php';

$user_id = ''; 
$success_msg = [];
$warning_msg = [];
$error_msg = [];

if (isset($_COOKIE['email'])) {
    $email = $_COOKIE['email'];

    $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $query->execute([$email]);
    if ($query->rowCount() > 0) {
        $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
        $user_id = $fetch_user['user_id'];
    }
}

include 'actions/add_to_wishlist.php';
include 'actions/add_to_cart.php';

// Get filter parameters
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : 10000;
$selected_brand = isset($_GET['brand']) ? $_GET['brand'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$product_type = isset($_GET['type']) ? $_GET['type'] : '';

// Get all categories for filter
$get_categories = $conn->query("SELECT * FROM categories WHERE parent_category_id IS NULL ORDER BY category_name");
$all_categories = $get_categories->fetchAll(PDO::FETCH_ASSOC);

// Get all brands for filter
$get_brands = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand");
$all_brands = $get_brands->fetchAll(PDO::FETCH_COLUMN);

// Build the product query with filters
$sql = "SELECT p.*, c.category_name FROM products p 
        JOIN categories c ON p.category_id = c.category_id 
        WHERE p.status = 'active'";
$params = [];

// Category filter
if (!empty($selected_category)) {
    $sql .= " AND (c.category_name = ? OR c.parent_category_id IN (SELECT category_id FROM categories WHERE category_name = ?))";
    $params[] = $selected_category;
    $params[] = $selected_category;
}

// Price filter
$sql .= " AND p.price BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;

// Brand filter
if (!empty($selected_brand)) {
    $sql .= " AND p.brand = ?";
    $params[] = $selected_brand;
}

// Product type filter
if (!empty($product_type)) {
    $sql .= " AND p.product_type = ?";
    $params[] = $product_type;
}

// Sorting
switch ($sort_by) {
    case 'price_low':
        $sql .= " ORDER BY p.price ASC";
        break;
    case 'price_high':
        $sql .= " ORDER BY p.price DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY p.product_name ASC";
        break;
    case 'name_desc':
        $sql .= " ORDER BY p.product_name DESC";
        break;
    case 'newest':
    default:
        $sql .= " ORDER BY p.created_at DESC";
        break;
}

$select_products = $conn->prepare($sql);
$select_products->execute($params);
$products = $select_products->fetchAll(PDO::FETCH_ASSOC);
$total_products = count($products);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Melody Master - Shop Page</title>

    <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">

    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>

<body>

<?php include('components/user_header.php'); ?>

<div class="banner">
    <div class="detail">
        <h1>Our Shop</h1>
        <p>
            At Melody Master, we're passionate about delivering the perfect <br>
            blend of quality, craftsmanship, and value in every instrument.<br>
            Our carefully curated collection is designed to inspire musicians,<br>
            offering excellence without compromising on artistry.
        </p>
        <span>
            <a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>Shop
        </span>
    </div>
</div>

<div class="shop-container">
    <!-- Filter Sidebar -->
    <aside class="filter-sidebar">
        <form action="" method="GET" class="filter-form">
            <div class="filter-header">
                <h3><i class="bx bx-filter-alt"></i> Filters</h3>
                <a href="shop.php" class="clear-filters">Clear All</a>
            </div>
            
            <!-- Category Filter -->
            <div class="filter-group">
                <h4>Category</h4>
                <select name="category" class="filter-select">
                    <option value="">All Categories</option>
                    <?php foreach ($all_categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['category_name']); ?>" 
                            <?= $selected_category === $cat['category_name'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['category_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Price Range Filter -->
            <div class="filter-group">
                <h4>Price Range (£)</h4>
                <div class="price-inputs">
                    <input type="number" name="min_price" placeholder="Min" value="<?= $min_price > 0 ? $min_price : ''; ?>" min="0" step="0.01">
                    <span>-</span>
                    <input type="number" name="max_price" placeholder="Max" value="<?= $max_price < 10000 ? $max_price : ''; ?>" min="0" step="0.01">
                </div>
            </div>
            
            <!-- Brand Filter -->
            <div class="filter-group">
                <h4>Brand</h4>
                <select name="brand" class="filter-select">
                    <option value="">All Brands</option>
                    <?php foreach ($all_brands as $brand): ?>
                        <option value="<?= htmlspecialchars($brand); ?>" 
                            <?= $selected_brand === $brand ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($brand); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Product Type Filter -->
            <div class="filter-group">
                <h4>Product Type</h4>
                <select name="type" class="filter-select">
                    <option value="">All Types</option>
                    <option value="physical" <?= $product_type === 'physical' ? 'selected' : ''; ?>>Physical Products</option>
                    <option value="digital" <?= $product_type === 'digital' ? 'selected' : ''; ?>>Digital Downloads</option>
                </select>
            </div>
            
            <button type="submit" class="btn apply-filters">Apply Filters</button>
        </form>
    </aside>
    
    <!-- Products Grid -->
    <main class="products-main">
        <div class="shop-header">
            <p class="results-count">Showing <?= $total_products; ?> products</p>
            <div class="sort-options">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort" onchange="updateSort(this.value)">
                    <option value="newest" <?= $sort_by === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                    <option value="price_low" <?= $sort_by === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?= $sort_by === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="name_asc" <?= $sort_by === 'name_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                    <option value="name_desc" <?= $sort_by === 'name_desc' ? 'selected' : ''; ?>>Name: Z to A</option>
                </select>
            </div>
        </div>

        <div class="products-grid">
            <?php if ($total_products > 0): ?>
                <?php foreach ($products as $fetch_products): ?>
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
                                <input type="number" name="qty" required min="1" value="1" max="99" class="qty-input" id="qty_<?= $fetch_products['product_id'] ?>">
                                <button type="button" class="btn buy-btn" onclick="buyNow(<?= $fetch_products['product_id'] ?>)">Buy Now</button>
                            </div>
                        </div>

                    </form>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <i class="bx bx-search-alt"></i>
                    <p>No products found matching your criteria.</p>
                    <a href="shop.php" class="btn">View All Products</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script>
function buyNow(productId) {
    const qty = document.getElementById('qty_' + productId).value;
    window.location.href = 'checkout.php?get_id=' + productId + '&qty=' + qty;
}

function updateSort(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', value);
    window.location.href = url.toString();
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="assets/js/user.js"></script>

<?php include('components/footer.php'); ?>
<?php include('components/alert.php'); ?>

</body>
</html>
