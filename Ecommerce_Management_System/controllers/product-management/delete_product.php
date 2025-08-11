<?php
include '../../includes/db.php';

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id > 0) {
    // Delete the product from the database
    $sql = "DELETE FROM products WHERE product_id = $product_id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product deleted successfully'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.location.href = 'index.php';</script>";
    }
} else {
    echo "<script>alert('Invalid product ID'); window.location.href = 'index.php';</script>";
}
