<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit();
}

// Fetch aggregate statistics
$total = $conn->query("SELECT COUNT(*) as count FROM cadets")->fetch_assoc()['count'];
$males = $conn->query("SELECT COUNT(*) as count FROM cadets WHERE gender='Male'")->fetch_assoc()['count'];
$females = $conn->query("SELECT COUNT(*) as count FROM cadets WHERE gender='Female'")->fetch_assoc()['count'];
$officers = $conn->query("SELECT COUNT(*) as count FROM cadets WHERE cadet_type='Officer'")->fetch_assoc()['count'];
$basic = $conn->query("SELECT COUNT(*) as count FROM cadets WHERE cadet_type='Basic Cadet'")->fetch_assoc()['count'];

$list = $conn->query("SELECT * FROM cadets ORDER BY last_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>ROTC Unit Summary</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #2c3e50; color: white; padding: 40px; }
        .stats-row { display: flex; justify-content: center; gap: 20px; margin-bottom: 40px; }
        .stat-box { background: white; color: #2c3e50; padding: 20px; border-radius: 10px; width: 150px; text-align: center; border-bottom: 5px solid #d4af37; }
        table { width: 100%; border-collapse: collapse; background: white; color: black; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #34495e; color: white; }
    </style>
</head>
<body>
    <h1>UNIT STRENGTH SUMMARY</h1>
    
    <div class="stats-row">
        <div class="stat-box"><h3>Total</h3><h2><?php echo $total; ?></h2></div>
        <div class="stat-box"><h3>Male</h3><h2><?php echo $males; ?></h2></div>
        <div class="stat-box"><h3>Female</h3><h2><?php echo $females; ?></h2></div>
        <div class="stat-box"><h3>Officers</h3><h2><?php echo $officers; ?></h2></div>
        <div class="stat-box"><h3>Basic</h3><h2><?php echo $basic; ?></h2></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Gender</th>
                <th>Blood Type</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $list->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['cadet_id']; ?></td>
                <td><?php echo $row['last_name'] . ", " . $row['first_name']; ?></td>
                <td><?php echo $row['cadet_type']; ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['blood_type']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <br>
    <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: bold;">← Back to Dashboard</a>
</body>
</html>