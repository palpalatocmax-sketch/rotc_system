<?php
$conn = new mysqli("localhost", "root", "", "smit_rotc_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>