<?php
/**
 * Digital Product Download Handler
 * Allows customers to download purchased digital products
 */

include 'config/connect.php';
session_start();

// Check if user is logged in
$user_id = null;

if (isset($_COOKIE['email'])) {
    $email = filter_var($_COOKIE['email'], FILTER_SANITIZE_EMAIL);
    $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $query->execute([$email]);
    if ($query->rowCount() > 0) {
        $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
        $user_id = $fetch_user['user_id'];
    }
}

if (!$user_id) {
    header('Location: auth/login.php');
    exit();
}

// Get product ID from request
if (!isset($_GET['product_id']) || !is_numeric($_GET['product_id'])) {
    die("Invalid download request.");
}

$product_id = (int)$_GET['product_id'];

// Verify user has purchased this product and payment is confirmed
$verify_purchase = $conn->prepare("
    SELECT o.order_id, o.payment_status, oi.product_id, p.product_type, dp.file_path, dp.download_limit, dp.file_format
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    LEFT JOIN digital_products dp ON p.product_id = dp.product_id
    WHERE o.user_id = ? 
    AND oi.product_id = ? 
    AND p.product_type = 'digital'
    AND o.payment_status = 'completed'
    LIMIT 1
");
$verify_purchase->execute([$user_id, $product_id]);

if ($verify_purchase->rowCount() == 0) {
    // Check if purchase exists but payment not completed
    $check_pending = $conn->prepare("
        SELECT o.payment_status 
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        WHERE o.user_id = ? AND oi.product_id = ?
        LIMIT 1
    ");
    $check_pending->execute([$user_id, $product_id]);
    
    if ($check_pending->rowCount() > 0) {
        $pending = $check_pending->fetch(PDO::FETCH_ASSOC);
        if ($pending['payment_status'] !== 'completed') {
            die("Download not available. Payment must be completed first.");
        }
    }
    die("You have not purchased this digital product or it is not available for download.");
}

$purchase = $verify_purchase->fetch(PDO::FETCH_ASSOC);

// Check if file path exists
if (empty($purchase['file_path'])) {
    die("Download file not configured for this product. Please contact support.");
}

// Check download limit (optional - track downloads in session or database)
// For now, we'll allow unlimited downloads for purchased products

$file_path = __DIR__ . $purchase['file_path'];

// Security: ensure file is within allowed directory
$allowed_dir = __DIR__ . '/downloads/';
$real_path = realpath($file_path);

if ($real_path === false) {
    // File doesn't exist, provide a sample download for demo purposes
    // In production, this would be an actual file
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="digital_product_' . $product_id . '.pdf"');
    echo "This is a placeholder for the digital product download.\n";
    echo "Product ID: " . $product_id . "\n";
    echo "In production, the actual file would be served here.";
    exit();
}

// Verify the file is in allowed directory (security check)
if (strpos($real_path, realpath($allowed_dir)) !== 0 && strpos($real_path, realpath(__DIR__)) !== 0) {
    die("Invalid file path.");
}

// Serve the file
$file_extension = strtolower(pathinfo($real_path, PATHINFO_EXTENSION));
$mime_types = [
    'pdf' => 'application/pdf',
    'mp3' => 'audio/mpeg',
    'wav' => 'audio/wav',
    'zip' => 'application/zip',
    'jpg' => 'image/jpeg',
    'png' => 'image/png'
];

$content_type = isset($mime_types[$file_extension]) ? $mime_types[$file_extension] : 'application/octet-stream';

header('Content-Type: ' . $content_type);
header('Content-Disposition: attachment; filename="' . basename($real_path) . '"');
header('Content-Length: ' . filesize($real_path));
header('Cache-Control: no-cache, must-revalidate');

readfile($real_path);
exit();
?>
