<?php
// Include the database connection file
include '../../includes/db.php';

// Fetch data from the rack_management table
$query = "SELECT * FROM rack_management";
$result = mysqli_query($conn, $query);

// Check for errors in the query
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rack Management Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .btn {
            padding: 10px 15px;
            margin: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .action-btns {
            display: flex;
            justify-content: space-around;
        }
        .action-btns button {
            background-color: #f0ad4e;
        }
        .action-btns .delete {
            background-color: #d9534f;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Rack Management Dashboard</h1>
        <div style="text-align: center;">
            <button class="btn" onclick="window.location.href='add_product.php'">Add New Product</button>
        </div>
        <table id="rackTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">Product ID</th>
                    <th onclick="sortTable(1)">Product Name</th>
                    <th onclick="sortTable(2)">Category</th>
                    <th onclick="sortTable(3)">Quantity</th>
                    <th onclick="sortTable(4)">Rack Number</th>
                    <th onclick="sortTable(5)">Shelf Position</th>
                    <th onclick="sortTable(6)">Entry Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through the results and output the rows
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>" . $row['product_id'] . "</td>
                            <td>" . $row['product_name'] . "</td>
                            <td>" . $row['category'] . "</td>
                            <td>" . $row['quantity'] . "</td>
                            <td>" . $row['rack_number'] . "</td>
                            <td>" . $row['shelf_position'] . "</td>
                            <td>" . $row['entry_date'] . "</td>
                            <td class='action-btns'>
                                <button onclick=\"window.location.href='edit_product.php?id=" . $row['product_id'] . "'\">Edit</button>
                                <button class='delete' onclick=\"window.location.href='delete_product.php?id=" . $row['product_id'] . "'\">Delete</button>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Function to sort table by column
        function sortTable(n) {
            var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
            table = document.getElementById("rackTable");
            switching = true;
            dir = "asc"; // Set the sorting direction to ascending
            while (switching) {
                switching = false;
                rows = table.rows;
                for (i = 1; i < (rows.length - 1); i++) {
                    shouldSwitch = false;
                    x = rows[i].getElementsByTagName("TD")[n];
                    y = rows[i + 1].getElementsByTagName("TD")[n];
                    if (dir == "asc") {
                        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
                            shouldSwitch = true;
                            break;
                        }
                    } else if (dir == "desc") {
                        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
                            shouldSwitch = true;
                            break;
                        }
                    }
                }
                if (shouldSwitch) {
                    rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                    switching = true;
                    switchcount++;
                } else {
                    if (switchcount == 0 && dir == "asc") {
                        dir = "desc";
                        switching = true;
                    }
                }
            }
        }
    </script>

</body>
</html>
