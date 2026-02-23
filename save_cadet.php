<?php
include 'db_conn.php';

// 1. Capture Form Data
$type = $_POST['cadet_type']; // New field for Officer/Basic
$ln   = $_POST['last_name'];
$fn   = $_POST['first_name'];
$mn   = $_POST['middle_name'];
$gender = $_POST['gender'];
$dob    = $_POST['dob'];
$course = $_POST['course'];
$addr   = $_POST['home_address']; // Added
$reg    = $_POST['region'];
$rel    = $_POST['religion'];     // Added
$bt     = $_POST['blood_type'];    // Added
$height = $_POST['height'];        // Added
$ben    = $_POST['beneficiary'];   // Added
$cp     = $_POST['cp_number'];

// 2. Generate the 4-Digit Unique ID
$result = $conn->query("SELECT id FROM cadets ORDER BY id DESC LIMIT 1");
$row = $result->fetch_assoc();
$next_number = ($row) ? $row['id'] + 1 : 1;
$unique_id = str_pad($next_number, 4, '0', STR_PAD_LEFT); 

// 3. Insert into Database
// Note: We added cadet_type and other fields here
$sql = "INSERT INTO cadets (cadet_id, last_name, first_name, middle_name, gender, dob, course, home_address, region, religion, blood_type, height, beneficiary, cp_number, cadet_type) 
        VALUES ('$unique_id', '$ln', '$fn', '$mn', '$gender', '$dob', '$course', '$addr', '$reg', '$rel', '$bt', '$height', '$ben', '$cp', '$type')";

if ($conn->query($sql) === TRUE) {
    // 4. Send the user to the Success Page
    header("Location: view_qr.php?id=" . $unique_id . "&name=" . $fn);
} else {
    // If you see an error here, it likely means your Database table is missing a column
    echo "Error: " . $conn->error;
}
?>