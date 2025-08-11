<?php
// Include the database connection file
include '../../includes/db.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $rack_number = mysqli_real_escape_string($conn, $_POST['rack_number']);
    $shelf_position = mysqli_real_escape_string($conn, $_POST['shelf_position']);
    $entry_date = mysqli_real_escape_string($conn, $_POST['entry_date']);

    // Insert the new product into the database
    $query = "INSERT INTO rack_management (product_name, category, quantity, rack_number, shelf_position, entry_date)
              VALUES ('$product_name', '$category', $quantity, '$rack_number', '$shelf_position', '$entry_date')";

    if (mysqli_query($conn, $query)) {
        // Redirect to the dashboard page after successful insertion
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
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
        }
        .form-group label {
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #45a049;
        }
        .back-btn {
            display: block;
            margin: 20px auto;
            text-align: center;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Add New Product</h1>
        <form action="add_product.php" method="POST">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" id="product_name" name="product_name" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" required>
            </div>
            <div class="form-group">
                <label for="rack_number">Rack Number</label>
                <input type="text" id="rack_number" name="rack_number" required>
            </div>
            <div class="form-group">
                <label for="shelf_position">Shelf Position</label>
                <input type="text" id="shelf_position" name="shelf_position" required>
            </div>
            <div class="form-group">
                <label for="entry_date">Entry Date</label>
                <input type="date" id="entry_date" name="entry_date" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Add Product">
            </div>
        </form>
        <a href="index.php" class="back-btn">Back to Dashboard</a>
    </div>

</body>
</html>
