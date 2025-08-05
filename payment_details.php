<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.html");
    exit();
}

$sql = "SELECT * FROM payments ORDER BY payment_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
}

/* Container for the page content */
.container {
    width: 80%;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

/* Page Title */
h2 {
    text-align: center;
    color: #333;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #4CAF50;
    color: white;
}

tr:hover {
    background-color: #f2f2f2;
}

table td {
    font-size: 14px;
    color: #333;
}

/* Buttons and Actions */
button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #45a049;
}

/* Error or No Records Message */
.no-records {
    text-align: center;
    color: #888;
    font-size: 16px;
    padding: 20px;
}

/* Footer and Page Bottom */
footer {
    text-align: center;
    padding: 10px;
    margin-top: 40px;
    background-color: #333;
    color: white;
}
    </style>
</head>
<body>
    <h2>Payment Details</h2>
    <table>
        <tr>
            <th>Booking ID</th>
            <th>Amount</th>
            <th>Payment Method</th>
            <th>Payment Date</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row["booking_id"]; ?></td>
            <td><?php echo $row["amount"]; ?></td>
            <td><?php echo $row["payment_method"]; ?></td>
            <td><?php echo $row["payment_date"]; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>