<?php
session_start();

$conn = new mysqli("localhost", "smartintro_db", "smartintro_db", "smartintro_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];

// You should use password hashing in real system!
$sql = "SELECT * FROM admin_users WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['username'] = $username;
    header("Location: index.html"); // or wherever your main admin panel is
    exit();
} else {
    echo "<script>alert('Invalid credentials');window.location.href='login.html';</script>";
}
?>
