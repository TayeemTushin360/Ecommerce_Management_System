<?php
// Correct relative path to include db.php
include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Management Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/styles.css"> <!-- Link to your CSS file -->
    <style>
        /* Dashboard Layout */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .dashboard-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            padding: 20px;
        }

        .dashboard-card {
            width: 250px;
            margin: 20px;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-10px);
        }

        .dashboard-card h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .dashboard-card p {
            color: #555;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 12px 25px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        /* Navbar Style */
        .navbar {
            background-color: #343a40;
            color: #fff;
            padding: 10px 20px;
            text-align: center;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            font-size: 18px;
        }

        /* Container for Footer */
        .footer {
            text-align: center;
            padding: 20px;
            background-color: #343a40;
            color: #fff;
            margin-top: 50px;
        }

        .footer p {
            font-size: 16px;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <h1>Ecommerce Management Dashboard</h1>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <!-- Customer Profiles Section -->
        <div class="dashboard-card">
            <h3>Customer Profiles</h3>
            <p>Manage customer data, including order history and contact details.</p>
            <a href="controllers\customer-management\index.php" class="btn">Manage Customers</a>
        </div>

        <!-- Store Management Section -->
        <div class="dashboard-card">
            <h3>Store Management</h3>
            <p>Manage product listings, categories, and other store details.</p>
            <a href="controllers\product-management\index.php" class="btn">Manage Store</a>
        </div>

        <!-- Rack Management Section -->
        <div class="dashboard-card">
            <h3>Rack Management</h3>
            <p>Efficient product retrieval and storage management system.</p>
            <a href="controllers\rack-management\index.php" class="btn">Manage Racks</a>
        </div>

        <!-- Sales & Billing Management Section -->
        <div class="dashboard-card">
            <h3>Sales & Billing</h3>
            <p>Handle sales transactions, generate bills, and process payments.</p>
            <a href="controllers\billing-management\index.php" class="btn">Manage Sales</a>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 Ecommerce Management System</p>
    </div>

</body>

</html>
