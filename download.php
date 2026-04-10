<?php
include 'config/connect.php';
session_start();

$user_id = '';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} elseif (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
}

if (!isset($_GET['product_id']) || empty($user_id)) {
    header('Location: order.php');
    exit();
}

$product_id = $_GET['product_id'];

// Check if user has purchased this product and payment is completed
$check_order = $conn->prepare("
    SELECT o.order_id, oi.product_id, p.image_url, p.product_type, p.product_name, dp.file_path
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    LEFT JOIN digital_products dp ON dp.product_id = p.product_id
    WHERE o.user_id = ? AND oi.product_id = ? AND o.payment_status = 'completed' AND p.product_type = 'digital'
    LIMIT 1
");
$check_order->execute([$user_id, $product_id]);

if ($check_order->rowCount() === 0) {
    header('Location: order.php?download_error=file_not_configured');
    exit();
}

$row = $check_order->fetch(PDO::FETCH_ASSOC);
$download_path = !empty($row['file_path']) ? $row['file_path'] : 'uploaded_files/' . $row['image_url'];
$product_name = !empty($row['product_name']) ? $row['product_name'] : 'product';
$safe_name = preg_replace('/[^a-zA-Z0-9-_]/', '_', $product_name);
$download_extension = pathinfo($download_path, PATHINFO_EXTENSION);

if (!empty($row['file_path']) && !is_file($download_path)) {
    $download_path = 'uploaded_files/' . $row['image_url'];
    $download_extension = pathinfo($download_path, PATHINFO_EXTENSION);
}

if (!file_exists($download_path)) {
    header('Location: order.php?download_error=file_not_configured');
    exit();
}

// Serve the digital file as a download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $safe_name . ($download_extension !== '' ? '.' . $download_extension : '') . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($download_path));

readfile($download_path);
exit();
?>
