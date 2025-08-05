<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized access. Please <a href='login.html'>login</a> first.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"];
    $pickup = $_POST["pickup"];
    $drop = $_POST["drop"];
    $booking_date = $_POST["booking_date"];

    $sql = "INSERT INTO bookings (user_id, pickup_location, drop_location, booking_date) 
            VALUES ('$user_id', '$pickup', '$drop', '$booking_date')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Booking successful');</script>";
        header("Location: view_booking.php");

    } else {
        echo "Error: " . $conn->error;
    }
}
?>