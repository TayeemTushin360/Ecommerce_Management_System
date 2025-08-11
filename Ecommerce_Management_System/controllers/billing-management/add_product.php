<?php
// Include the database connection file
include '../../includes/db.php';

// Initialize variables to store form data
$customer_name = $customer_email = $sale_date = $total_amount = $payment_status = $payment_method = $billing_address = $shipping_address = $product_details = $quantity = $sale_status = $payment_date = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the values from the form
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
    $sale_date = mysqli_real_escape_string($conn, $_POST['sale_date']);
    $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $payment_status = mysqli_real_escape_string($conn, $_POST['payment_status']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $billing_address = mysqli_real_escape_string($conn, $_POST['billing_address']);
    $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
    $product_details = mysqli_real_escape_string($conn, $_POST['product_details']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $sale_status = mysqli_real_escape_string($conn, $_POST['sale_status']);
    $payment_date = mysqli_real_escape_string($conn, $_POST['payment_date']);

    // Insert the data into the database
    $query = "INSERT INTO sales_and_billing (customer_name, customer_email, sale_date, total_amount, payment_status, payment_method, billing_address, shipping_address, product_details, quantity, sale_status, payment_date) 
              VALUES ('$customer_name', '$customer_email', '$sale_date', '$total_amount', '$payment_status', '$payment_method', '$billing_address', '$shipping_address', '$product_details', '$quantity', '$sale_status', '$payment_date')";
    
    if (mysqli_query($conn, $query)) {
        // Absolute redirection to index.php after successful insertion
        header("Location: index.php");  // Adjust path to match your project folder structure
        exit();
    } else {
        $error_message = "Error: " . mysqli_error($conn);
    }
}
?>

<!-- HTML form code remains the same -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Sale</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 70%;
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
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
            border: none;
        }
        .form-group input[type="submit"]:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Add New Sale</h1>

        <!-- Display Error Message if any -->
        <?php if (isset($error_message)) { echo "<div class='error'>$error_message</div>"; } ?>

        <!-- Form to Add New Sale -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="customer_name">Customer Name</label>
                <input type="text" name="customer_name" id="customer_name" value="<?php echo $customer_name; ?>" required>
            </div>
            <div class="form-group">
                <label for="customer_email">Customer Email</label>
                <input type="email" name="customer_email" id="customer_email" value="<?php echo $customer_email; ?>" required>
            </div>
            <div class="form-group">
                <label for="sale_date">Sale Date</label>
                <input type="date" name="sale_date" id="sale_date" value="<?php echo $sale_date; ?>" required>
            </div>
            <div class="form-group">
                <label for="total_amount">Total Amount</label>
                <input type="number" name="total_amount" id="total_amount" value="<?php echo $total_amount; ?>" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="payment_status">Payment Status</label>
                <select name="payment_status" id="payment_status" required>
                    <option value="Paid" <?php if($payment_status == 'Paid') echo 'selected'; ?>>Paid</option>
                    <option value="Pending" <?php if($payment_status == 'Pending') echo 'selected'; ?>>Pending</option>
                </select>
            </div>
            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="Credit Card" <?php if($payment_method == 'Credit Card') echo 'selected'; ?>>Credit Card</option>
                    <option value="Cash" <?php if($payment_method == 'Cash') echo 'selected'; ?>>Cash</option>
                    <option value="Bank Transfer" <?php if($payment_method == 'Bank Transfer') echo 'selected'; ?>>Bank Transfer</option>
                    <option value="Paypal" <?php if($payment_method == 'Paypal') echo 'selected'; ?>>Paypal</option>
                </select>
            </div>
            <div class="form-group">
                <label for="billing_address">Billing Address</label>
                <textarea name="billing_address" id="billing_address" rows="3" required><?php echo $billing_address; ?></textarea>
            </div>
            <div class="form-group">
                <label for="shipping_address">Shipping Address</label>
                <textarea name="shipping_address" id="shipping_address" rows="3" required><?php echo $shipping_address; ?></textarea>
            </div>
            <div class="form-group">
                <label for="product_details">Product Details</label>
                <textarea name="product_details" id="product_details" rows="3" required><?php echo $product_details; ?></textarea>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" value="<?php echo $quantity; ?>" required>
            </div>
            <div class="form-group">
                <label for="sale_status">Sale Status</label>
                <select name="sale_status" id="sale_status" required>
                    <option value="Completed" <?php if($sale_status == 'Completed') echo 'selected'; ?>>Completed</option>
                    <option value="Pending" <?php if($sale_status == 'Pending') echo 'selected'; ?>>Pending</option>
                </select>
            </div>
            <div class="form-group">
                <label for="payment_date">Payment Date</label>
                <input type="date" name="payment_date" id="payment_date" value="<?php echo $payment_date; ?>" required>
            </div>

            <div class="form-group">
                <input type="submit" value="Add Sale">
            </div>
        </form>
    </div>

</body>
</html>
