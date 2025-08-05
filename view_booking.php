<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized access. Please <a href='login.html'>Login</a> first.");
}

$user_id = $_SESSION["user_id"];
$sql = "SELECT * FROM bookings WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 20px;
    text-align: center;
}

h2 {
    color: #333;
}

/* Table Styling */
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background-color: #007bff;
    color: white;
}

/* Links & Buttons */
a {
    text-decoration: none;
    color: white;
    background: #28a745;
    padding: 8px 12px;
    border-radius: 5px;
}

a:hover {
    background: #218838;
}

.cancel-btn {
    background: #dc3545;
}

.cancel-btn:hover {
    background: #c82333;
}

/* Responsive Design */
@media (max-width: 768px) {
    table {
        width: 100%;
    }

    th, td {
        padding: 8px;
    }
}
</style>
</head>
<body>
    <h2>Your Bookings</h2>
    
    <?php if ($result->num_rows > 0) { ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Pickup Location</th>
                <th>Drop Location</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Cancel</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["pickup_location"]; ?></td>
                    <td><?php echo $row["drop_location"]; ?></td>
                    <td><?php echo $row["booking_date"]; ?></td>
                    <td><?php echo $row["status"]; ?></td>
                    <td>
                        <?php if ($row["payment_status"] == "Pending") { ?>
                            <a href="payment.html?booking_id=<?php echo $row["id"]; ?>&amount=20">Pay</a>
                        <?php } else { ?>
                            Paid
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($row["status"] != "Cancelled") { ?>
                            <a href="cancel_booking.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Are you sure?')">Cancel</a>
                        <?php } else { ?>
                            Cancelled
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <a href="index.html">Logout</a>
    <?php } else { ?>
        <p>No bookings found.</p>
    <?php } ?>
</body>
</html>