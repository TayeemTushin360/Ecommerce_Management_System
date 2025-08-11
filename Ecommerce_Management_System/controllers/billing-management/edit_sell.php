<?php
// Include the database connection file
include '../../includes/db.php';

// Check if the 'id' parameter is provided in the URL
if (isset($_GET['id'])) {
    // Get the product ID from the URL
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch the current product details from the database
    $query = "SELECT * FROM products WHERE product_id = '$product_id'"; // Adjusted column name
    $result = mysqli_query($conn, $query);

    // Check if the product exists
    if (mysqli_num_rows($result) > 0) {
        // Fetch the product details
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "Product not found!";
        exit();
    }
} else {
    // If no product ID is provided, redirect to the product list page
    header("Location: products_list.php");
    exit();
}

// Check if the form is submitted to update the product
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the updated product details from the form
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_stock = mysqli_real_escape_string($conn, $_POST['product_stock']);
    $product_category = mysqli_real_escape_string($conn, $_POST['product_category']);

    // Update the product details in the database
    $update_query = "UPDATE products SET 
                     name = '$product_name', 
                     description = '$product_description', 
                     price = '$product_price', 
                     stock = '$product_stock', 
                     category = '$product_category'
                     WHERE product_id = '$product_id'";

    if (mysqli_query($conn, $update_query)) {
        // Redirect to the products list page after successful update
        header("Location: products_list.php");
        exit();
    } else {
        echo "Error updating product: " . mysqli_error($conn);
    }
}
?>

<!-- HTML Form to edit the product -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../../assets/css/styles.css"> <!-- Link to your CSS file -->
    <style>
        /* CSS for Edit Product Page */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 800px;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    color: #333;
}

.form-group {
    margin-bottom: 20px;
}

label {
    font-size: 14px;
    color: #555;
    display: block;
    margin-bottom: 8px;
}

input, textarea, select {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
}

input[type="number"] {
    -moz-appearance: textfield;
}

input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

button {
    background-color: #5cb85c;
    color: white;
    padding: 10px 15px;
    font-size: 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #4cae4c;
}

.btn-secondary {
    background-color: #f0f0f0;
    color: #333;
    padding: 10px 15px;
    font-size: 16px;
    text-decoration: none;
    border-radius: 4px;
}

.btn-secondary:hover {
    background-color: #ddd;
}

    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Product</h2>

        <!-- Edit Product Form -->
        <form method="POST" action="edit_product.php?id=<?php echo isset($product['product_id']) ? $product['product_id'] : ''; ?>">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" id="product_name" name="product_name" value="<?php echo isset($product['name']) ? $product['name'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="product_description">Product Description</label>
                <textarea id="product_description" name="product_description" required><?php echo isset($product['description']) ? $product['description'] : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="product_price">Product Price</label>
                <input type="number" id="product_price" name="product_price" value="<?php echo isset($product['price']) ? $product['price'] : ''; ?>" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="product_stock">Product Stock</label>
                <input type="number" id="product_stock" name="product_stock" value="<?php echo isset($product['stock']) ? $product['stock'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="product_category">Product Category</label>
                <select id="product_category" name="product_category" required>
                    <option value="Electronics" <?php echo isset($product['category']) && $product['category'] == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                    <option value="Clothing" <?php echo isset($product['category']) && $product['category'] == 'Clothing' ? 'selected' : ''; ?>>Clothing</option>
                    <option value="Home Appliances" <?php echo isset($product['category']) && $product['category'] == 'Home Appliances' ? 'selected' : ''; ?>>Home Appliances</option>
                    <!-- Add more categories as needed -->
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Product</button>
            </div>
        </form>

        <a href="index.php" class="btn btn-secondary">Back to Product List</a>
    </div>
</body>
</html>
