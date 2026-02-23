<?php
session_start();
include 'db_conn.php';

$user = $_POST['username'];
$pass = $_POST['password'];

// Search for the user in the database
$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $_SESSION['admin_user'] = $row['username'];
    $_SESSION['role'] = $row['role'];
    header("Location: dashboard.php"); // Correct password
} else {
    echo "<script>alert('Invalid Username or Password'); window.location.href='index.php';</script>";
}
?>