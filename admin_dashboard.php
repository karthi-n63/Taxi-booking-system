<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION["admin_id"])) {
    die("Unauthorized access. Please <a href='admin_login.html'>login</a> first.");
}

$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

echo "<h2>All Bookings</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>User ID</th><th>Pickup</th><th>Drop</th><th>Date</th><th>Status</th><th>Payment</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["id"]."</td><td>".$row["user_id"]."</td>
              <td>".$row["pickup_location"]."</td><td>".$row["drop_location"]."</td>
              <td>".$row["booking_date"]."</td><td>".$row["status"]."</td>
              <td>".$row["payment_status"]."</td></tr>";

    }
} else {
    echo "No bookings found.";
}
?>