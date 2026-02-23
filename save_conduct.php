<?php
include 'db_conn.php';

$cid = $_POST['cadet_id'];
$type = $_POST['type'];
$pts = $_POST['points'];
$desc = $_POST['description'];

$sql = "INSERT INTO conduct (cadet_id, type, points, description) VALUES ('$cid', '$type', '$pts', '$desc')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Conduct Record Saved!'); window.location.href='roster.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>