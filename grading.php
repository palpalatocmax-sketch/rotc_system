<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit();
}
?>
<?php
include 'db_conn.php';

// This complex query calculates everything in one go
$sql = "SELECT 
            c.cadet_id, 
            c.last_name, 
            c.first_name,
            (SELECT COUNT(*) FROM attendance WHERE cadet_id = c.cadet_id) as att_count,
            (SELECT IFNULL(SUM(points), 0) FROM conduct WHERE cadet_id = c.cadet_id AND type = 'Merit') as total_merits,
            (SELECT IFNULL(SUM(points), 0) FROM conduct WHERE cadet_id = c.cadet_id AND type = 'Demerit') as total_demerits
        FROM cadets c";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Final Grading Report</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .report-table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #2c3e50; color: white; }
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h2 style="text-align: center;">SMIT ROTC UNIT - FINAL GRADING SHEET</h2>

    <table class="report-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Attendance (Pts)</th>
                <th>Merits (+)</th>
                <th>Demerits (-)</th>
                <th>Final Grade</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while($row = $result->fetch_assoc()) {
                // COMPUTATION LOGIC
                $attendance_points = $row['att_count'] * 5; // Example: 5 points per attendance
                $base_grade = 50; 
                $final_grade = $base_grade + $attendance_points + $row['total_merits'] - $row['total_demerits'];
                
                // Cap the grade at 100
                if($final_grade > 100) $final_grade = 100;

                $remarks = ($final_grade >= 75) ? "<span class='pass'>PASSED</span>" : "<span class='fail'>FAILED</span>";

                echo "<tr>";
                echo "<td>".$row['cadet_id']."</td>";
                echo "<td>".$row['last_name'].", ".$row['first_name']."</td>";
                echo "<td>".$attendance_points."</td>";
                echo "<td>".$row['total_merits']."</td>";
                echo "<td>".$row['total_demerits']."</td>";
                echo "<td>".$final_grade."</td>";
                echo "<td>".$remarks."</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <p><button onclick="window.print()">Print Official Report</button></p>

</body>
</html>