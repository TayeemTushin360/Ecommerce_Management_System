<?php
// Include the database connection
include '../../includes/db.php';

// Fetch the Customer ID from the URL
$Cid = isset($_GET['Cid']) ? $_GET['Cid'] : '';

// Fetch order data for the given Cid
$sql = "SELECT * FROM Orders WHERE Cid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $Cid);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your custom CSS -->
    <style>
        /* Reset some default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 20px;
        }

        /* Header Styles */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 2em;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.2em;
            color: #7f8c8d;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Table Header */
        thead {
            background-color: #34495e;
            color: #fff;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            font-size: 1.1em;
        }

        td {
            background-color: #ecf0f1;
            font-size: 1em;
            color: #2c3e50;
        }

        /* Table Row Hover Effect */
        tbody tr:hover {
            background-color: #bdc3c7;
            cursor: pointer;
        }

        /* Buttons */
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1em;
            cursor: pointer;
            border-radius: 5px;
            margin: 5px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #2980b9;
        }

        button:focus {
            outline: none;
        }

        /* Layout for View Address and View Orders pages */
        table {
            margin-top: 30px;
        }

        table td, table th {
            border: 1px solid #ddd;
        }

        table th {
            background-color: #3498db;
        }

        table td {
            background-color: #ffffff;
        }

        /* Links and Buttons for Page Navigation */
        a {
            text-decoration: none;
        }

        /* Page Navigation Buttons */
        .add-customer a, .filter-buttons a {
            margin: 20px 10px;
        }

        .add-customer button, .filter-buttons button {
            background-color: #2ecc71;
            color: white;
            padding: 10px 15px;
            font-size: 1.1em;
            border-radius: 5px;
            margin: 10px;
            transition: background-color 0.3s;
        }

        .add-customer button:hover, .filter-buttons button:hover {
            background-color: #27ae60;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Customer Orders</h1>
</div>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Shipping Address</th>
            <th>Payment Method</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['OrderId']; ?></td> <!-- Change 'OrderID' if your column name differs -->
                <td><?php echo $row['TotalAmount']; ?></td>
                <td><?php echo $row['Status']; ?></td>
                <td><?php echo $row['ShippingAddress']; ?></td>
                <td><?php echo $row['PaymentMethod']; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
