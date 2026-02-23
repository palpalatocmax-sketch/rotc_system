<?php
include 'db_conn.php';

if(isset($_GET['cadet_id'])){
    $cid = $_GET['cadet_id'];
    
    // Determine session type based on current day (Example: Saturday = Training, else Reveille)
    $day = date('l'); 
    $session = ($day == "Saturday") ? "Saturday Training" : "Reveille";

    // Insert the scan into the database
    $sql = "INSERT INTO attendance (cadet_id, session_type) VALUES ('$cid', '$session')";

    if ($conn->query($sql) === TRUE) {
        // After saving, go back to the scanner to wait for the next person
        echo "<script>alert('ID $cid Recorded Successfully!'); window.location.href='scanner.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>