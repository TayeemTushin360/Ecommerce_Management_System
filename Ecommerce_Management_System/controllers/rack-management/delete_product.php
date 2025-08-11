<?php
// Include the database connection file
include '../../includes/db.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Delete the product from the database
    $delete_query = "DELETE FROM rack_management WHERE product_id = '$product_id'";

    if (mysqli_query($conn, $delete_query)) {
        // Redirect to the dashboard after successful deletion
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Redirect to the dashboard if no product ID is passed
    header("Location: index.php");
    exit();
}
?>
