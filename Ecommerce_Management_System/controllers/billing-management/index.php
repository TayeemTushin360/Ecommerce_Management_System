<?php
// Include the database connection file
include '../../includes/db.php';

// Initialize sales_data as an empty array
$sales_data = [];

// Check if the search form is submitted
if (isset($_POST['search'])) {
    // Get the search term from the form and escape it to prevent SQL injection
    $search_term = mysqli_real_escape_string($conn, $_POST['search_term']);
    
    // Create the query to search for customer name or product details
    $query = "SELECT * FROM sales_and_billing WHERE customer_name LIKE '%$search_term%' OR product_details LIKE '%$search_term%' ORDER BY sale_date DESC";
} else {
    // Default query to fetch all sales if no search is performed
    $query = "SELECT * FROM sales_and_billing ORDER BY sale_date DESC";
}

// Execute the query
$result = mysqli_query($conn, $query);

// Check if any records exist
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $sales_data[] = $row;  // Store each row in the sales_data array
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales and Billing Dashboard</title>
    <style>
        /* CSS from previous example */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: center;
        }
        .form-group input {
            padding: 10px;
            font-size: 14px;
            width: 60%;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #45a049;
        }
        .table-container {
            margin-top: 30px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        td {
            background-color: #f9f9f9;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .edit, .delete {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }
        .edit {
            background-color: #4CAF50;
        }
        .edit:hover {
            background-color: #45a049;
        }
        .delete {
            background-color: #f44336;
        }
        .delete:hover {
            background-color: #d32f2f;
        }
        .add-btn {
            display: block;
            text-align: center;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .add-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Sales and Billing Dashboard</h1>
        
        <!-- Search Form -->
        <form method="POST" class="form-group">
            <input type="text" name="search_term" placeholder="Search by customer or product" required>
            <input type="submit" name="search" value="Search">
        </form>

        <!-- Add New Sale Button -->
        <a href="add_product.php" class="add-btn">Add New Sale</a>

        <!-- Sales Data Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Sale Date</th>
                        <th>Total Amount</th>
                        <th>Payment Status</th>
                        <th>Payment Method</th>
                        <th>Sale Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($sales_data)) {
                        echo "<tr><td colspan='9' style='text-align: center;'>No sales found.</td></tr>";
                    } else {
                        foreach ($sales_data as $sale) {
                            echo "<tr>
                                    <td>{$sale['sale_id']}</td>
                                    <td>{$sale['customer_name']}</td>
                                    <td>{$sale['customer_email']}</td>
                                    <td>{$sale['sale_date']}</td>
                                    <td>\${$sale['total_amount']}</td>
                                    <td>{$sale['payment_status']}</td>
                                    <td>{$sale['payment_method']}</td>
                                    <td>{$sale['sale_status']}</td>
                                    <td class='action-buttons'>
                                        <a href='edit_sell.php?id={$sale['sale_id']}' class='edit'>Edit</a>
                                        <a href='delete_sell.php?id={$sale['sale_id']}' class='delete' onclick='return confirm(\"Are you sure you want to delete?\")'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
