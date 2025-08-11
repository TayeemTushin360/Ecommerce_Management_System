<?php
// Include the database connection
include '../../includes/db.php'; // Correct relative path to db.php

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Cid = $_POST['Cid']; // Customer ID
    $membershipDate = $_POST['membershipDate']; // Membership Date
    $membershipLevel = $_POST['membershipLevel']; // Membership Level

    // Check if the customer exists in the Customer table
    $sql = "SELECT * FROM Customer WHERE Cid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $Cid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Customer exists, insert into PremiumCustomer table
        $insertSql = "INSERT INTO PremiumCustomer (Cid, MembershipDate, MembershipLevel) 
                      VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("iss", $Cid, $membershipDate, $membershipLevel);

        if ($insertStmt->execute()) {
            echo "Premium customer added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Customer with Cid $Cid does not exist.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Premium Customer</title>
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
    <h1>Add Premium Customer</h1>
    <p>Fill in the details to add a new premium customer.</p>
</div>

<!-- Add Premium Customer Form -->
<div class="add-premium-customer-form">
    <form action="add_premium_customer.php" class="form-container" method="POST">
        <label for="Cid">Customer ID:</label>
        <input type="number" id="Cid" name="Cid" required><br><br>

        <label for="membershipDate">Membership Date:</label>
        <input type="date" id="membershipDate" name="membershipDate" required><br><br>

        <label for="membershipLevel">Membership Level:</label>
        <select id="membershipLevel" name="membershipLevel" required>
            <option value="Gold">Gold</option>
            <option value="Silver">Silver</option>
            <option value="Platinum">Platinum</option>
        </select><br><br>

        <button type="submit">Add Premium Customer</button>
    </form>
</div>

</body>
</html>
