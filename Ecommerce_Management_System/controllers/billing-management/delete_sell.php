<?php
// Include the database connection file
include '../../includes/db.php';

// Check if the 'id' parameter is provided in the URL
if (isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $sale_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Verify if the sale_id exists in the database
    $check_query = "SELECT * FROM sales_and_billing WHERE sale_id = '$sale_id'";
    $result = mysqli_query($conn, $check_query);

    // Check if the sale ID exists in the database
    if (mysqli_num_rows($result) > 0) {
        // Delete the record from the database
        $delete_query = "DELETE FROM sales_and_billing WHERE sale_id = '$sale_id'";

        if (mysqli_query($conn, $delete_query)) {
            // Redirect back to the previous page after deletion
            header("Location: " . $_SERVER['HTTP_REFERER']); // This will redirect to the previous page
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    } else {
        echo "Sale ID not found!";
    }
} else {
    // If 'id' is not set, redirect back to the sales dashboard or another appropriate page
    header("Location: index.php");
    exit();
}
?>
