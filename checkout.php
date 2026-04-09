<?php 
    include 'config/connect.php';


    session_start();
    $user_id = '';
    // Initialize message arrays for alerts
    $success_msg = [];
    $warning_msg = [];
    $error_msg = [];
    $info_msg = [];

    // Check session first for user_id
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        // Optionally fetch email for form autofill
        $query = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
        $query->execute([$user_id]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $email = $fetch_user['email'];
        }
    } elseif (isset($_COOKIE['email'])) {
        $email = filter_var($_COOKIE['email'], FILTER_SANITIZE_EMAIL);
        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    // Shipping cost constant - Free shipping for orders over £100
    define('FREE_SHIPPING_THRESHOLD', 100.00);
    define('STANDARD_SHIPPING_COST', 10.00);
    if (isset($_POST['place_order'])) {
        // Check if user is logged in
        if (empty($user_id)) {
            header('Location: auth/login.php?message=Please login to place an order');
            exit();
        }

        $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
        $number = htmlspecialchars(trim($_POST['number']), ENT_QUOTES, 'UTF-8');
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $address = htmlspecialchars(trim($_POST['address']), ENT_QUOTES, 'UTF-8');
        $city = htmlspecialchars(trim($_POST['city'] ?? ''), ENT_QUOTES, 'UTF-8');
        $postal_code = htmlspecialchars(trim($_POST['postal_code'] ?? ''), ENT_QUOTES, 'UTF-8');
        $country = htmlspecialchars(trim($_POST['country'] ?? 'United Kingdom'), ENT_QUOTES, 'UTF-8');
        $address_type = htmlspecialchars(trim($_POST['address_type']), ENT_QUOTES, 'UTF-8');
        $method = htmlspecialchars(trim($_POST['method']), ENT_QUOTES, 'UTF-8');

        if (!preg_match('/^[0-9]{10}$/', $number)) {
            $error_msg[] = 'Invalid mobile number. It should be 10 digits.';
        }

        $order_success = false;
        $order_id = null;
        $error_message = '';
        $cart_items = [];
        $contains_digital_product = false;
        $has_physical_product = false;
        $subtotal = 0.00;

        try {
            // Single product Buy Now
            if (isset($_GET['get_id'])) {
                $product_id = $_GET['get_id'];
                $qty = isset($_GET['qty']) && is_numeric($_GET['qty']) ? (int)$_GET['qty'] : 1;

                $get_product = $conn->prepare("SELECT * FROM `products` WHERE product_id = ? LIMIT 1");
                $get_product->execute([$product_id]);

                if ($get_product->rowCount() > 0) {
                    $fetch_product = $get_product->fetch(PDO::FETCH_ASSOC);
                    $item_subtotal = $fetch_product['price'] * $qty;
                    $subtotal += $item_subtotal;
                    $contains_digital_product = ($fetch_product['product_type'] === 'digital');
                    $has_physical_product = ($fetch_product['product_type'] === 'physical');

                    $cart_items[] = [
                        'product_id' => $product_id,
                        'quantity' => $qty,
                        'unit_price' => $fetch_product['price'],
                        'subtotal' => $item_subtotal
                    ];
                } else {
                    $error_message = 'Product not found.';
                }
            } else {
                // Checkout cart
                $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                $verify_cart->execute([$user_id]);

                if ($verify_cart->rowCount() > 0) {
                    // First pass: calculate totals and store cart items
                    $cart_data = $conn->prepare("SELECT c.*, p.* FROM `cart` c 
                        JOIN `products` p ON c.product_id = p.product_id
                        WHERE c.user_id = ?");
                    $cart_data->execute([$user_id]);
                    
                    while ($item = $cart_data->fetch(PDO::FETCH_ASSOC)) {
                        $item_subtotal = $item['price'] * $item['quantity'];
                        $subtotal += $item_subtotal;
                        $cart_items[] = [
                            'product_id' => $item['product_id'],
                            'quantity' => $item['quantity'],
                            'unit_price' => $item['price'],
                            'subtotal' => $item_subtotal
                        ];
                        if ($item['product_type'] === 'physical') {
                            $has_physical_product = true;
                        } elseif ($item['product_type'] === 'digital') {
                            $contains_digital_product = true;
                        }
                    }
                } else {
                    $error_message = 'Your cart is empty.';
                }
            }

            if (empty($error_message)) {
                if ($contains_digital_product && strtolower($method) !== 'credit or debit card') {
                    $error_msg[] = 'Digital products require Credit or Debit Card payment.';
                }

                $payment_success = true;
                if (strtolower($method) === 'credit or debit card') {
                    $card_number = isset($_POST['card_number']) ? trim($_POST['card_number']) : '';
                    $card_expiry_month = isset($_POST['card_expiry_month']) ? trim($_POST['card_expiry_month']) : '';
                    $card_expiry_year = isset($_POST['card_expiry_year']) ? trim($_POST['card_expiry_year']) : '';
                    $card_cvv = isset($_POST['card_cvv']) ? trim($_POST['card_cvv']) : '';
                    $card_name = isset($_POST['card_name']) ? trim($_POST['card_name']) : '';

                    if (!preg_match('/^[0-9]{10}$/', $card_number)) {
                        $error_msg[] = 'Invalid card number.';
                        $payment_success = false;
                    }
                    if (!preg_match('/^[0-9]{2}$/', $card_expiry_month) || !preg_match('/^[0-9]{2}$/', $card_expiry_year)) {
                        $error_msg[] = 'Invalid expiry date.';
                        $payment_success = false;
                    }
                    if (!preg_match('/^[0-9]{3,4}$/', $card_cvv)) {
                        $error_msg[] = 'Invalid CVV.';
                        $payment_success = false;
                    }
                    if (empty($card_name)) {
                        $error_msg[] = 'Cardholder name required.';
                        $payment_success = false;
                    }
                }

                if (empty($error_msg)) {
                    $shipping_cost = 0.00;
                    if ($has_physical_product) {
                        $shipping_cost = ($subtotal >= FREE_SHIPPING_THRESHOLD) ? 0.00 : STANDARD_SHIPPING_COST;
                    }

                    $total_amount = $subtotal + $shipping_cost;
                    $payment_status = (strtolower($method) === 'credit or debit card') ? 'completed' : 'pending';
                    if ($contains_digital_product && $payment_success) {
                        $payment_status = 'completed';
                    }

                    // Digital-only orders are fulfilled instantly after payment.
                    $order_status = ($contains_digital_product && !$has_physical_product) ? 'delivered' : 'pending';
                    $insert_order = $conn->prepare("INSERT INTO `orders`
                    (user_id, total_amount, shipping_cost, shipping_address_line1, shipping_city, shipping_postal_code, shipping_country, payment_method, payment_status, order_status)
                    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $insert_order->execute([
                        $user_id, $total_amount, $shipping_cost, $address, $city, $postal_code, $country, $method, $payment_status, $order_status
                    ]);

                    $order_id = $conn->lastInsertId();

                    $insert_item = $conn->prepare("INSERT INTO `order_items`
                    (order_id, product_id, quantity, unit_price, subtotal)
                    VALUES(?, ?, ?, ?, ?)");

                    foreach ($cart_items as $item) {
                        $insert_item->execute([
                            $order_id,
                            $item['product_id'],
                            $item['quantity'],
                            $item['unit_price'],
                            $item['subtotal']
                        ]);
                    }

                    if (!isset($_GET['get_id'])) {
                        $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
                        $delete_cart->execute([$user_id]);
                    }

                    $order_success = true;
                }
            }
        } catch (PDOException $e) {
            $error_message = 'Database error: ' . $e->getMessage();
        }

        if ($order_success) {
            header('Location: order.php?success=1&order_id=' . $order_id);
            exit();
        } elseif (!empty($error_message)) {
            $error_msg[] = $error_message;
        }
    }

    $contains_digital_checkout = false;
    if (!empty($user_id)) {
        if (isset($_GET['get_id'])) {
            $preview_product = $conn->prepare("SELECT product_type FROM `products` WHERE product_id = ? LIMIT 1");
            $preview_product->execute([$_GET['get_id']]);
            if ($preview_product->rowCount() > 0) {
                $preview_item = $preview_product->fetch(PDO::FETCH_ASSOC);
                $contains_digital_checkout = ($preview_item['product_type'] === 'digital');
            }
        } else {
            $preview_cart = $conn->prepare("SELECT COUNT(*) FROM `cart` c JOIN `products` p ON c.product_id = p.product_id WHERE c.user_id = ? AND p.product_type = 'digital'");
            $preview_cart->execute([$user_id]);
            $contains_digital_checkout = ((int)$preview_cart->fetchColumn() > 0);
        }
    }

    include 'actions/add_to_wishlist.php';
    include 'actions/add_to_cart.php';
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Checkout Page</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">

        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
    <?php include('components/user_header.php'); ?>

    <div class="banner">
        <div class="detail">
            <h1>Checkout</h1>
            <p>At Melody Master, we ensure your favorite <br> musical instruments are delivered safely and on time.<br>
            Track your orders and complete your purchase seamlessly,<br> making your music journey smooth and enjoyable.
            </p>
            <span><a href="home.php">Home<i class="bx bx-right-arrow-alt"></i></a>Checkout</span>
        </div>
    </div>

    <div class="checkout">
        <div class="heading">
            <h1>Checkout</h1>
            <img src="assets/images/seperator-img.png">
        </div>

        <div class="row">
            <form action="" method="post" class="billing">
                <h3>Billing Details</h3>
                <div class="flex">
                    <div class="box">
                        <div class="input-field">
                            <p>Your Name</p>
                            <input type="text" name="name" required maxlength="50" placeholder="Enter Your Name" class="input">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Your Mobile Number</p>
                            <input type="tel" name="number" required pattern="^\d{10}$" placeholder="Enter Your Mobile Number" class="input" title="Please enter a valid 10-digit mobile number">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Your Email</p>
                            <input type="email" name="email" required maxlength="50" placeholder="Enter Your Email" class="input" value="<?= htmlspecialchars($email ?? ''); ?>">
                        </div>
                    </div>

                    <div class="box">
                        <div class="input-field">
                            <p>Address</p>
                            <input type="text" name="address" required maxlength="100" placeholder="Enter Your Address" class="input">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>City</p>
                            <input type="text" name="city" required maxlength="50" placeholder="Enter Your City" class="input">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Postal Code</p>
                            <input type="text" name="postal_code" required maxlength="20" placeholder="Enter Postal Code" class="input">
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Country</p>
                            <select name="country" class="input">
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="Sri Lanka">Sri Lanka</option>
                                <option value="United States">United States</option>
                                <option value="India">India</option>
                            </select>
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Payment Method<span>*</span></p>
                            <select name="method" class="input" id="payment-method-select" onchange="toggleCardFields()">
                                <?php if ($contains_digital_checkout): ?>
                                    <option value="credit or debit card" selected>Credit or Debit Card </option>
                                <?php else: ?>
                                    <option value="cash on delivery">Cash On Delivery</option>
                                    <option value="credit or debit card">Credit or Debit Card</option>
                                <?php endif; ?>
                            </select>
                            <?php if ($contains_digital_checkout): ?>
                                <small style="color: #666; display: block; margin-top: 6px;">Digital products are available instantly after completed card payment.</small>
                            <?php endif; ?>
                                            <!-- Credit Card Fields (hidden by default) -->
                                            <div class="box" id="card-fields" style="display: none;">
                                                <div style="display: flex; gap: 16px;">
                                                    <div class="input-field" style="flex: 1;">
                                                        <p>Card Number</p>
                                                        <input type="text" name="card_number" id="card_number" maxlength="10" pattern="[0-9]{10}" placeholder="1234567890" class="input" inputmode="numeric">
                                                    </div>
                                                    <div class="input-field" style="flex: 1;">
                                                        <p>Expiry Date</p>
                                                        <div style="display: flex; gap: 8px;">
                                                            <select name="card_expiry_month" id="card_expiry_month" class="input" required>
                                                                <option value="">MM</option>
                                                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                                                    <option value="<?= sprintf('%02d', $m); ?>"><?= sprintf('%02d', $m); ?></option>
                                                                <?php endfor; ?>
                                                            </select>
                                                            <select name="card_expiry_year" id="card_expiry_year" class="input" required>
                                                                <option value="">YY</option>
                                                                <?php $year = (int)date('y'); for ($y = $year; $y <= $year + 15; $y++): ?>
                                                                    <option value="<?= sprintf('%02d', $y); ?>"><?= sprintf('%02d', $y); ?></option>
                                                                <?php endfor; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div style="display: flex; gap: 16px; margin-top: 8px;">
                                                    <div class="input-field" style="flex: 1;">
                                                        <p>CVV</p>
                                                        <input type="password" name="card_cvv" id="card_cvv" maxlength="4" pattern="[0-9]{3,4}" placeholder="CVV" class="input">
                                                    </div>
                                                    <div class="input-field" style="flex: 1;">
                                                        <p>Name on Card</p>
                                                        <input type="text" name="card_name" id="card_name" maxlength="50" placeholder="Name as on Card" class="input">
                                                    </div>
                                                </div>
                                            </div>
                        </div>
                    </div>
                    <div class="box">
                        <div class="input-field">
                            <p>Address Type<span>*</span></p>
                            <select name="address_type" class="input">
                                <option value="home">Home</option>
                                <option value="office">Office</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" name="place_order" class="btn">Place Order</button>
            </form>

            <div class="summary">
                <h3>Review Your Order</h3>
                <div class="box-container">
                    <?php
                    $subtotal = 0;
                    $has_physical = false;

                    // Single product Buy Now
                    if (isset($_GET['get_id'])) {
                        $product_id = $_GET['get_id']; 
                        $qty = isset($_GET['qty']) && is_numeric($_GET['qty']) ? (int)$_GET['qty'] : 1;

                        $select_products = $conn->prepare("SELECT * FROM `products` WHERE product_id = ?");
                        $select_products->execute([$product_id]);

                        while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                            $sub_total = $fetch_products['price'] * $qty;
                            $subtotal += $sub_total;
                            if ($fetch_products['product_type'] === 'physical') {
                                $has_physical = true;
                            }
                    ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>
                                <p class="price">
                                    £<?= number_format($fetch_products['price'], 2); ?> x <?= $qty; ?> = £<?= number_format($sub_total, 2); ?>
                                </p>
                                <?php if ($fetch_products['product_type'] === 'digital'): ?>
                                    <span class="badge digital">Digital Download</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php
                        }
                    } elseif (!empty($user_id)) {
                        $select_cart = $conn->prepare("SELECT c.*, p.* FROM `cart` c JOIN `products` p ON c.product_id = p.product_id WHERE c.user_id = ?");
                        $select_cart->execute([$user_id]);

                        if ($select_cart->rowCount() > 0) {
                            while ($fetch_products = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                                $qty = $fetch_products['quantity'];
                                $sub_total = $fetch_products['price'] * $qty;
                                $subtotal += $sub_total;
                                if ($fetch_products['product_type'] === 'physical') {
                                    $has_physical = true;
                                }
                    ?>
                        <div class="flex">
                            <img src="uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                            <div>
                                <h3 class="name"><?= htmlspecialchars($fetch_products['product_name']); ?></h3>
                                <p class="price">
                                    £<?= number_format($fetch_products['price'], 2); ?> x <?= $qty; ?> = £<?= number_format($sub_total, 2); ?>
                                </p>
                                <?php if ($fetch_products['product_type'] === 'digital'): ?>
                                    <span class="badge digital">Digital Download</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php
                            }
                        } else {
                            echo '<p class="empty">Your Bag is Empty</p>';
                        }
                    }
                    
                    // Calculate shipping - £10 for orders under £100, FREE for orders over £100
                    $shipping = 0.00;
                    if ($has_physical && $subtotal < FREE_SHIPPING_THRESHOLD) {
                        $shipping = STANDARD_SHIPPING_COST;
                    }
                    $grand_total = $subtotal + $shipping;
                    ?>
                </div>
                <div class="grand_total">
                    <div class="subtotal-row">
                        <span>Subtotal:</span>
                        <p>£<?= number_format($subtotal, 2); ?></p>
                    </div>
                    <div class="shipping-row">
                        <span>Shipping:</span>
                        <?php if (!$has_physical): ?>
                            <p>N/A (Digital Only)</p>
                        <?php elseif ($shipping == 0): ?>
                            <p style="color: green;">FREE</p>
                        <?php else: ?>
                            <p>£<?= number_format($shipping, 2); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if ($has_physical && $subtotal < 100.00): ?>
                        <p class="shipping-notice"><i class='bx bx-info-circle'></i> Add £<?= number_format(100 - $subtotal, 2); ?> more for FREE shipping!</p>
                    <?php endif; ?>
                    <div class="total-row">
                        <span>Total Amount Payable:</span>
                        <p>£<?= number_format($grand_total, 2); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
    var digitalOnlyCheckout = <?= $contains_digital_checkout ? 'true' : 'false'; ?>;

    function toggleCardFields() {
        var method = document.getElementById('payment-method-select').value;
        var cardFields = document.getElementById('card-fields');

        if (digitalOnlyCheckout && method !== 'credit or debit card') {
            document.getElementById('payment-method-select').value = 'credit or debit card';
            method = 'credit or debit card';
        }

        if (method === 'credit or debit card') {
            cardFields.style.display = 'block';
            document.getElementById('card_number').required = true;
            document.getElementById('card_expiry_month').required = true;
            document.getElementById('card_expiry_year').required = true;
            document.getElementById('card_cvv').required = true;
            document.getElementById('card_name').required = true;
        } else {
            cardFields.style.display = 'none';
            document.getElementById('card_number').required = false;
            document.getElementById('card_expiry_month').required = false;
            document.getElementById('card_expiry_year').required = false;
            document.getElementById('card_cvv').required = false;
            document.getElementById('card_name').required = false;
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        toggleCardFields();
    });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="assets/js/user.js"></script>

    <?php include('components/footer.php'); ?>
    <?php include('components/alert.php'); ?>

    </body>
</html>
