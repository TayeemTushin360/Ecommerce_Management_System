<?php
// Include the database connection
include '../../includes/db.php'; // Correct relative path to db.php

// Fetch customer data based on filter (All, Premium, Regular)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all'; // Default to 'all' if no filter is set

// SQL to fetch customers based on the filter
if ($filter == 'premium') {
    $sql = "SELECT * FROM Customer WHERE Cid IN (SELECT Cid FROM PremiumCustomer)";
} elseif ($filter == 'regular') {
    $sql = "SELECT * FROM Customer WHERE Cid NOT IN (SELECT Cid FROM PremiumCustomer)";
} else {
    $sql = "SELECT * FROM Customer"; // Default: fetch all customers
}

$result = $conn->query($sql); // Execute the query

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profiles</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your custom CSS -->
</head>
<body>

<!-- Container for the header -->
<div class="header">
    <h1>Customer Management</h1>
    <p>Manage customer profiles, track orders, and view customer types such as Regular and Premium. Here you can add, edit, and delete customer data.</p>
</div>

<!-- Filter buttons -->
<div class="filter-buttons">
    <a href="index.php?filter=all"><button>All Customers</button></a>
    <a href="index.php?filter=premium"><button>Premium Customers</button></a>
    <a href="index.php?filter=regular"><button>Regular Customers</button></a>
</div>

<!-- Add new customer button -->
<div class="add-customer">
    <a href="add_customer.php"><button>Add New Customer</button></a>
    <a href="add_premium_customer.php"><button>Add Premium Customer</button></a>

</div>

<!-- Customer Table -->
<table class="customer-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Profile</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['Cid']; ?></td>
                <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td>
                    <?php 
                    // Check if customer is Premium or Regular
                    $isPremium = $conn->query("SELECT * FROM PremiumCustomer WHERE Cid = " . $row['Cid'])->num_rows > 0;
                    echo $isPremium ? 'Premium' : 'Regular'; 
                    ?>
                </td>
                <td>
                     <!-- Edit and Delete buttons -->
                     <a href="edit_customer.php?Cid=<?php echo $row['Cid']; ?>"><button>Edit</button></a>
                     <a href="delete_customer.php?Cid=<?php echo $row['Cid']; ?>"><button>Delete</button></a>
                     
                     <!-- View Address Button -->
                     <a href="view_address.php?Cid=<?php echo $row['Cid']; ?>"><button>Address</button></a>
                
                     <!-- View Orders Button -->
                     <a href="view_order.php?Cid=<?php echo $row['Cid']; ?>"><button>View Orders</button></a>
                </td>

                
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
