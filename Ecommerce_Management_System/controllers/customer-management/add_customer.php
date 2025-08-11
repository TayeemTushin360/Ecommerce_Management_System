<?php
// Include the database connection
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    // SQL to insert new customer
    $sql = "INSERT INTO Customer (first_name, last_name, email, mobile)
            VALUES ('$first_name', '$last_name', '$email', '$mobile')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New customer added successfully!";
        header('Location: index.php'); // Redirect back to the customer management page
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer</title>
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
    <h1>Add New Customer</h1>
    <p>Fill the form below to add a new customer to the system.</p>
</div>

<!-- Add customer form -->
<div class="form-container">
    <form method="POST" action="add_customer.php">
        <div class="form-group">
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" required>
        </div>

        <div class="form-group">
            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="mobile">Mobile:</label>
            <input type="text" name="mobile" required>
        </div>

        <button type="submit">Add Customer</button>
    </form>
</div>

</body>
</html>
