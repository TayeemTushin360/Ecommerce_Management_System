<?php
include '../../includes/db.php';

// Fetch categories
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
$categories = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Fetch products
$category_filter = isset($_GET['category_id']) ? $_GET['category_id'] : '';
$sql = "SELECT * FROM products";
if ($category_filter) {
    $sql .= " WHERE category_id = " . intval($category_filter);
}
$product_result = $conn->query($sql);
$products = [];
if ($product_result->num_rows > 0) {
    while($row = $product_result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Store Products</h1>

        <!-- Category Dropdown Menu -->
        <div class="filter">
            <label for="category">Filter by Category:</label>
            <select id="category" onchange="filterCategory()">
                <option value="">All Categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id']; ?>" <?= ($category['category_id'] == $category_filter) ? 'selected' : ''; ?>><?= $category['category_name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Add Product Button -->
        <div class="add-product">
            <a href="add_product.php">
                <button class="btn btn-add">Add New Product</button>
            </a>
        </div>

        <!-- Products Display -->
        <div class="products">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product">
                        <h3><?= $product['product_name']; ?></h3>
                        <p>Category: <?= $categories[$product['category_id'] - 1]['category_name']; ?></p>
                        <p>Price: $<?= number_format($product['price'], 2); ?></p>
                        <p>Stock: <?= $product['stock_quantity']; ?> units</p>
                        <p><?= $product['description']; ?></p>

                        <!-- Edit and Delete Buttons -->
                        <div class="product-actions">
                            <a href="edit_product.php?id=<?= $product['product_id']; ?>"><button class="btn btn-edit">Edit</button></a>
                            <a href="delete_product.php?id=<?= $product['product_id']; ?>" onclick="return confirm('Are you sure you want to delete this product?');"><button class="btn btn-delete">Delete</button></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // JavaScript function to handle category filter
        function filterCategory() {
            var categoryId = document.getElementById('category').value;
            window.location.href = "?category_id=" + categoryId;
        }
    </script>
</body>
</html>
