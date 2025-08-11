<?php
include '../../includes/db.php';

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch the product details
$sql = "SELECT * FROM products WHERE product_id = $product_id";
$result = $conn->query($sql);
$product = $result->fetch_assoc();

if (!$product) {
    echo "<script>alert('Product not found!'); window.location.href = 'index.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect the form data
    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $description = $_POST['description'];

    // Update the product in the database
    $sql = "UPDATE products SET 
            product_name = '$product_name', 
            category_id = '$category_id', 
            price = '$price', 
            stock_quantity = '$stock_quantity', 
            description = '$description' 
            WHERE product_id = $product_id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product updated successfully'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.location.href = 'index.php';</script>";
    }
}

// Fetch categories for dropdown
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
$categories = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
    <style>
           <style>
        /* General Styling */
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #ff7f50, #ff1493); /* Gradient background */
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        /* Form Styling */
        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 1.2rem;
            margin-bottom: 5px;
            color: #34495e;
        }

        input, select, textarea {
            font-size: 1rem;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 2px solid #ccc;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #f39c12;
            box-shadow: 0 0 5px rgba(243, 156, 18, 0.7);
        }

        button {
            background-color: #27ae60;
            color: white;
            font-size: 1.2rem;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        button:hover {
            background-color: #2ecc71;
            transform: translateY(-3px);
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            .container {
                width: 90%;
            }

            h1 {
                font-size: 1.5rem;
            }
        }
    </style>
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>

        <form method="POST" action="">
            <label for="product_name">Product Name</label>
            <input type="text" id="product_name" name="product_name" value="<?= $product['product_name']; ?>" required>

            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id']; ?>" <?= ($category['category_id'] == $product['category_id']) ? 'selected' : ''; ?>>
                        <?= $category['category_name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="price">Price</label>
            <input type="number" step="0.01" id="price" name="price" value="<?= $product['price']; ?>" required>

            <label for="stock_quantity">Stock Quantity</label>
            <input type="number" id="stock_quantity" name="stock_quantity" value="<?= $product['stock_quantity']; ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required><?= $product['description']; ?></textarea>

            <button type="submit" class="btn btn-edit">Update Product</button>
        </form>
    </div>
</body>
</html>
