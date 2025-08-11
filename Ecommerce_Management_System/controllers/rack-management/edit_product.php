<?php
// Include the database connection file
include '../../includes/db.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Fetch the current product details
    $query = "SELECT * FROM rack_management WHERE product_id = '$product_id'";
    $result = mysqli_query($conn, $query);

    // Check if the product exists
    if (mysqli_num_rows($result) == 1) {
        $product = mysqli_fetch_assoc($result);
    } else {
        // Redirect to dashboard if the product is not found
        header("Location: index.php");
        exit();
    }

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get form data
        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $quantity = (int)$_POST['quantity'];
        $rack_number = mysqli_real_escape_string($conn, $_POST['rack_number']);
        $shelf_position = mysqli_real_escape_string($conn, $_POST['shelf_position']);
        $entry_date = mysqli_real_escape_string($conn, $_POST['entry_date']);

        // Update the product details in the database
        $update_query = "UPDATE rack_management SET
                            product_name = '$product_name',
                            category = '$category',
                            quantity = $quantity,
                            rack_number = '$rack_number',
                            shelf_position = '$shelf_position',
                            entry_date = '$entry_date'
                          WHERE product_id = '$product_id'";

        if (mysqli_query($conn, $update_query)) {
            // Redirect to the dashboard after successful update
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    // Redirect to dashboard if no product ID is passed
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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
        <h1>Edit Product</h1>
        <form action="edit_product.php?id=<?php echo $product_id; ?>" method="POST">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" id="product_name" name="product_name" value="<?php echo $product['product_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" value="<?php echo $product['category']; ?>" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="<?php echo $product['quantity']; ?>" required>
            </div>
            <div class="form-group">
                <label for="rack_number">Rack Number</label>
                <input type="text" id="rack_number" name="rack_number" value="<?php echo $product['rack_number']; ?>" required>
            </div>
            <div class="form-group">
                <label for="shelf_position">Shelf Position</label>
                <input type="text" id="shelf_position" name="shelf_position" value="<?php echo $product['shelf_position']; ?>" required>
            </div>
            <div class="form-group">
                <label for="entry_date">Entry Date</label>
                <input type="date" id="entry_date" name="entry_date" value="<?php echo $product['entry_date']; ?>" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Update Product">
            </div>
        </form>
        <a href="index.php" class="back-btn">Back to Dashboard</a>
    </div>

</body>
</html>
