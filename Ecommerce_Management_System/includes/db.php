<?php
// Database configuration
$host = "localhost";        // Database host (XAMPP runs MySQL on localhost by default)
$username = "root";         // Database username (default username for XAMPP is "root")
$password = "";             // Database password (default password for XAMPP is empty)
$database = "ecommerce_management"; // Replace with the name of your database

// Create a connection to the MySQL server using mysqli
$conn = new mysqli($host, $username, $password, $database);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
