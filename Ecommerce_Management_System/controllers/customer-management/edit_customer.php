<?php
// Include the database connection
include '../../includes/db.php'; // Correct relative path to db.php

// Check if the customer ID is provided
if (isset($_GET['Cid'])) {
    $Cid = $_GET['Cid'];

    // Fetch the customer data based on the provided Cid
    $sql = "SELECT * FROM Customer WHERE Cid = '$Cid'";
    $result = $conn->query($sql);

    // Check if the customer exists
    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();
    } else {
        echo "Customer not found!";
        exit;
    }
}

// Handle form submission to update customer details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    // Update the customer details in the database
    $update_sql = "UPDATE Customer SET 
                   first_name = '$first_name',
                   last_name = '$last_name',
                   email = '$email',
                   mobile = '$mobile' 
                   WHERE Cid = '$Cid'";

    if ($conn->query($update_sql) === TRUE) {
        echo "Customer updated successfully!";
        header('Location: index.php'); // Redirect back to the customer management page
    } else {
        echo "Error updating customer: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your custom CSS -->
    <style>
        .form-container {
            width: 60%;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 5px;
            background-color: #f9f9f9;
        }

        .form-group input:focus {
            border-color: #3498db;
            outline: none;
        }

        /* Button Styles */
        button {
            background-color: #3498db;
            color: white;
            font-size: 16px;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        button:hover {
            background-color: #2980b9;
        }

        a {
            text-decoration: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-container {
                width: 90%;
                padding: 20px;
            }
            h1 {
                font-size: 28px;
            }
            p {
                font-size: 14px;
            }
            button {
                font-size: 14px;
            }
        }

    </style>
</head>
<body>

<!-- Container for the header -->
<div class="header">
    <h1>Edit Customer</h1>
    <p>Update the details of the customer. Please fill out the form below.</p>
</div>

<!-- Edit Customer Form -->
<form action="edit_customer.php?Cid=<?php echo $Cid; ?>" method="POST" class="form-container">
    <div class="form-group">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo $customer['first_name']; ?>" required>
    </div>
    <div class="form-group">
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo $customer['last_name']; ?>" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo $customer['email']; ?>" required>
    </div>
    <div class="form-group">
        <label for="mobile">Mobile</label>
        <input type="text" id="mobile" name="mobile" value="<?php echo $customer['mobile']; ?>" required>
    </div>

    <button type="submit">Update Customer</button>
</form>

</body>
</html>
