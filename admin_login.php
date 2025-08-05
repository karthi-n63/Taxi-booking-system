<?php
include 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($password==$row['password'])
        {
            $_SESSION["admin_id"] = $row["id"];
            header("Location: admin_dashboard.html");
        } 
        else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "Admin not found.";
    }
}
?>
