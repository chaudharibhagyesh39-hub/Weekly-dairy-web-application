<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "registration_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $contact  = $_POST['contact'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $address  = $_POST['address'];

    $sql = "INSERT INTO users (name, contact, email, password, address)
            VALUES ('$name', '$contact', '$email', '$password', '$address')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ALOGINFORM.html");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
