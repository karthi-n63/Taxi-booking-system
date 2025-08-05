<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);
    $phone = $_POST["phone"];

    $sql = "INSERT INTO users (name, email, password, phone) VALUES ('$name', '$email', '$password', '$phone')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registeration successful');</script>";
        header("Location: login.html");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>