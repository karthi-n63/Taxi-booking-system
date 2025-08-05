<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];

    // Update payment status to "Paid"
    $sql = " UPDATE bookings b
    JOIN payments p ON b.id = p.booking_id
    SET b.payment_status = 'Paid'
    WHERE p.payment_status = 'Paid' AND b.payment_status = 'Pending'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Payment confirmed successfully!');
                window.location.href = 'view_booking.php'; // Redirect user after confirmation
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>