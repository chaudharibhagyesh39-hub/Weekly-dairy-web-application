<?php
// ✅ Connect to database
$conn = mysqli_connect("localhost", "root", "", "registration_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ✅ Get data from login form
$contactOrEmail = $_POST['contactOrEmail'];
$password = $_POST['password'];

// ✅ Check if user exists
$sql = "SELECT * FROM users WHERE (email='$contactOrEmail' OR contact='$contactOrEmail') AND password='$password'";
$result = mysqli_query($conn, $sql);

// ✅ Redirect or show error
if (mysqli_num_rows($result) > 0) {
    header("Location: weeklyhomepage1.html"); // Or any homepage
    exit();
} else {
    echo "<script>alert('Invalid Email/Phone or Password'); window.location.href='ALOGINFORM.html';</script>";
}
?>
