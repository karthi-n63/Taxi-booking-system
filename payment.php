<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = "paid";
    $payment_date = date("Y-m-d H:i:s");

    // Insert payment details into the database
    $sql = "INSERT INTO payments (booking_id, amount, payment_method, payment_status, payment_date)
            VALUES ('$booking_id', '$amount', '$payment_method', '$payment_status', '$payment_date')";

    if (!mysqli_query($conn, $sql)) {
        die("Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment</title>
<style>
    /* General Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Payment Container */
.payment-container {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    width: 350px;
    text-align: center;
}

/* Page Heading */
.payment-container h2 {
    color: #333;
    margin-bottom: 20px;
}

/* Payment Details */
.payment-container p {
    font-size: 16px;
    color: #555;
    margin: 5px 0;
}

/* Highlighted Text */
.payment-container b {
    color: #000;
}

/* QR Code */
.payment-container img {
    width: 100%;
    max-width: 250px;
    border-radius: 5px;
    margin-top: 10px;
}

/* Confirm Button */
.payment-container button {
    width: 100%;
    padding: 10px;
    background-color: #28a745;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 15px;
}

.payment-container button:hover {
    background-color: #218838;
}

/* Responsive Design */
@media (max-width: 400px) {
    .payment-container {
        width: 90%;
    }
}
    </style>

</head>
<body>
    <div class="payment-container">
        <h2>Complete Your Payment</h2>
        
        <p><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
        <p><strong>Amount:</strong> ₹<?php echo $amount; ?></p>
        <p><strong>Payment Method:</strong> <?php echo $payment_method; ?></p>

        <?php if ($payment_method == "UPI") { ?>
            <p><strong>Pay via UPI:</strong> <b>upi_id@bank</b></p>
        <?php } else { ?>
            <p><strong>Scan & Pay:</strong></p>
            <img src="upi_qr.png" alt="QR Code">
        <?php } ?>

        <form action="confirm_payment.php" method="POST">
            <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
            <button type="submit">Confirm Payment</button>
        </form>
    </div>
</body>
</html>