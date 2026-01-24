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
            At StepUp Shoes, we're passionate about delivering the perfect <br>
            blend of comfort, style, and quality in every pair.<br>
            Our carefully crafted footware is deisgned to support your active lifestyle,<br>
            offering durability without compromising on style.
        </p>
        <span>
            <a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>Shop
        </span>
    </div>
</div>

<?php
$categories = [
    'Guitars',
    'Keyboards',
    'Drums & Percussion',
    'Wind Instruments',
    'String Instruments',
    'Accessories',
    'Digital Sheet Music'
];


foreach ($categories as $category) {
?>
<div class="products">
    <div class="heading">
        <h1><?= $category ?></h1>
        <img src="assets/images/seperator-img.png">
    </div>

    <div class="box-container">
        <?php
        // Join with categories table to filter by category name
        $select_products = $conn->prepare("
            SELECT p.* FROM `products` p 
            INNER JOIN `categories` c ON p.category_id = c.category_id 
            WHERE c.category_name = ? OR c.parent_category_id IN (
                SELECT category_id FROM `categories` WHERE category_name = ?
            )
        ");
        $select_products->execute([$category, $category]);

        if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
        ?>
        <form action="" method="post" class="box <?php if($fetch_products['stock_quantity'] == 0){echo "disabled";} ?>">
            
            <img src="uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">

            <?php  
            if ($fetch_products['stock_quantity'] > 9) { ?>
                <span class="stock" style="color: green;">In Stock</span>
            <?php } elseif ($fetch_products['stock_quantity'] == 0) { ?>
                <span class="stock" style="color: red;">Out Of Stock</span>
            <?php } else { ?>
                <span class="stock" style="color: red;">Only Few Left</span>
            <?php } ?>

            <div class="content">
                <h3 class="name"><?= $fetch_products['product_name']; ?></h3>

                <div class="button">
                    <div class="button-row">
                        <button type="submit" name="add_to_cart"><i class="bx bx-cart"></i></button>
                        <button type="submit" name="add_to_wishlist"><i class="bx bx-heart"></i></button>
                        <a href="view_page.php?product_id=<?= $fetch_products['product_id'] ?>" class="bx bxs-show"></a>
                    </div>
                </div>

                <h3 class="price">Rs.<?= $fetch_products['price']; ?></h3>
                <input type="hidden" name="product_id" value="<?= $fetch_products['product_id'] ?>">
            </div>

            <div class="flex-btn">
                <button type="button" class="btn buy-now-btn" onclick="buyNow(<?= $fetch_products['product_id'] ?>)">Buy Now</button>
                <input 
                    type="number" 
                    name="qty" 
                    required 
                    min="1" 
                    value="1" 
                    max="99" 
                    maxlength="2" 
                    class="qty btn" 
                    id="qty_<?= $fetch_products['product_id'] ?>">
            </div>

        </form>
        <?php
            }
        } else {
            echo '<div class="empty"><p>No products in this category yet!</p></div>';
        }
        ?>
    </div>
</div>
<?php } ?>

<script>
function buyNow(productId) {
    const qty = document.getElementById('qty_' + productId).value;
    window.location.href = 'checkout.php?get_id=' + productId + '&qty=' + qty;
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="assets/js/user.js"></script>

<?php include('components/footer.php'); ?>
<?php include('components/alert.php'); ?>

</body>
</html>
