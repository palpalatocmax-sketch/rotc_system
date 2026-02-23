<?php
session_start();
include 'db_conn.php';

if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
// SQL to pull ALL the columns you added in phpMyAdmin
$sql = "SELECT * FROM cadets 
        WHERE last_name LIKE '%$search%' 
        OR cadet_id LIKE '%$search%' 
        ORDER BY last_name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Master Roster - Detailed View</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .table-wrapper { overflow-x: auto; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; min-width: 1300px; } /* Ensures it doesn't squash */
        th { background: #2980b9; color: white; padding: 12px; text-align: left; white-space: nowrap; }
        td { padding: 10px; border-bottom: 1px solid #ddd; font-size: 14px; color: #333; }
        tr:hover { background: #f1f1f1; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .officer { background: #f1c40f; color: black; }
        .basic { background: #95a5a6; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" style="text-decoration:none; color:#2980b9;">← Back to Dashboard</a>
        <h1>UNIT MASTER ROSTER</h1>

        <form method="GET">
            <input type="text" name="search" placeholder="Search ID or Last Name..." value="<?php echo $search; ?>" style="padding: 8px; width: 250px;">
            <button type="submit" style="padding: 8px 15px; background: #2c3e50; color: white; border: none; cursor: pointer;">Search</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Blood</th>
                        <th>Course</th>
                        <th>Address</th>
                        <th>Religion</th>
                        <th>Beneficiary</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $row['cadet_id']; ?></strong></td>
                        <td>
                            <span class="badge <?php echo ($row['cadet_type'] == 'Officer') ? 'officer' : 'basic'; ?>">
                                <?php echo strtoupper($row['cadet_type']); ?>
                            </span>
                        </td>
                        <td><?php echo strtoupper($row['last_name'] . ", " . $row['first_name']); ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td style="color: red; font-weight: bold;"><?php echo $row['blood_type']; ?></td>
                        <td><?php echo $row['course']; ?></td>
                        <td><?php echo $row['home_address']; ?></td>
                        <td><?php echo $row['religion']; ?></td>
                        <td><?php echo $row['beneficiary']; ?></td>
                        <td><?php echo $row['cp_number']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>