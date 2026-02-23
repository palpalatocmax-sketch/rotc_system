<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ROTC Cadet Registration</title>
    <style>
        body { font-family: sans-serif; background: #2c3e50; padding: 20px; color: white; }
        .form-box { background: white; color: black; max-width: 600px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        label { font-weight: bold; font-size: 14px; color: #34495e; }
        button { background: #27ae60; color: white; width: 100%; padding: 15px; border: none; cursor: pointer; font-size: 16px; font-weight: bold; border-radius: 5px; margin-top: 10px; }
        button:hover { background: #219150; }
        .back-link { display: block; text-align: center; margin-bottom: 20px; color: #bdc3c7; text-decoration: none; }
    </style>
</head>
<body>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    <div class="form-box">
        <h2 style="text-align: center; color: #2c3e50;">CADET REGISTRATION</h2>
        <form action="save_cadet.php" method="POST">
            
            <label>Designation:</label>
            <select name="cadet_type" required>
                <option value="Basic Cadet">Basic Cadet</option>
                <option value="Officer">Officer</option>
            </select>

            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="middle_name" placeholder="Middle Name">
            
            <label>Gender:</label>
            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            
            <label>Birthday:</label>
            <input type="date" name="dob" required>
            
            <input type="text" name="course" placeholder="Course (e.g. BS CRIM)">
            <textarea name="home_address" placeholder="Home Address" rows="2"></textarea>
            <input type="text" name="region" placeholder="Region">
            <input type="text" name="religion" placeholder="Religion">
            <input type="text" name="blood_type" placeholder="Blood Type (N/A if unsure)">
            <input type="number" step="0.01" name="height" placeholder="Height (ft)">
            <input type="text" name="beneficiary" placeholder="Beneficiary Name">
            <input type="text" name="cp_number" placeholder="CP Number">
            
            <button type="submit">REGISTER AND GENERATE 4-DIGIT ID</button>
        </form>
    </div>
</body>
</html>