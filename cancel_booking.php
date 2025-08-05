<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized access.!");
}

if (isset($_GET["id"])) {
    $booking_id = $_GET["id"];
    $sql = "UPDATE bookings SET status='Cancelled' WHERE id='$booking_id' AND user_id=".$_SESSION["user_id"];

    if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking cancelled succesfully..');</script>";
    header("Location: view_booking.php");

    } else {
        echo "<script>alert('Error in Cancel');</script>";
        header("Location: view_booking.php");

    }

} else {
    echo "<script>alert('INVALID REQUEST');</script>";
    header("Location: view_booking.php");
}
?>