<?php
include '../includes/db.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check if ID is passed
if (!isset($_GET['id'])) {
    die("Product ID not provided.");
}

$id = intval($_GET['id']);

// Fetch product to delete image too
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($product) {
    // Delete product record
    $delete = $conn->prepare("DELETE FROM products WHERE id = ?");
    $delete->execute([$id]);

    // Delete image file if it exists
    if (!empty($product['image']) && file_exists("../images/" . $product['image'])) {
        unlink("../images/" . $product['image']);
    }
}

// Redirect back to Manage Products
header("Location: manage_products.php");
exit();
?>
