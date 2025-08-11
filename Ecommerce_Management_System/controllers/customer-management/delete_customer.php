<?php
// Include the database connection
include '../../includes/db.php'; // Correct relative path to db.php

// Check if the customer ID is provided
if (isset($_GET['Cid'])) {
    $Cid = $_GET['Cid'];

    // Delete the customer
    $sql_delete_customer = "DELETE FROM Customer WHERE Cid = '$Cid'";

    if ($conn->query($sql_delete_customer) === TRUE) {
        echo "Customer deleted successfully!";
        header('Location: index.php'); // Redirect back to the customer management page
    } else {
        echo "Error deleting customer: " . $conn->error;
    }
} else {
    echo "Customer ID is missing.";
}
?>
