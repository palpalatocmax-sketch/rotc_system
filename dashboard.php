<?php
session_start();
// Security Check: If not logged in, kick back to login page
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ROTC System Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #2c3e50; color: white; text-align: center; margin: 0; padding: 20px; }
        .header { margin-bottom: 40px; border-bottom: 1px solid #34495e; padding-bottom: 20px; }
        .menu-container { display: flex; justify-content: center; gap: 20px; margin-top: 20px; flex-wrap: wrap; max-width: 1200px; margin-left: auto; margin-right: auto; }
        
        .card { 
            background: white; 
            color: #2c3e50; 
            padding: 25px; 
            width: 185px; 
            border-radius: 12px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: all 0.3s ease; 
            box-sizing: border-box; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .card:hover { transform: translateY(-10px); background: #ecf0f1; box-shadow: 0 8px 25px rgba(0,0,0,0.5); }
        .card h3 { font-size: 40px; margin: 0 0 10px 0; }
        .card span { font-size: 14px; letter-spacing: 0.5px; }
        
        /* Card Colors */
        .card.blue { border-bottom: 8px solid #2980b9; }
        .card.green { border-bottom: 8px solid #27ae60; }
        .card.orange { border-bottom: 8px solid #f39c12; }
        .card.gold { border-bottom: 8px solid #d4af37; } /* New Color for Summary */
        .card.red { border-bottom: 8px solid #c0392b; }
        .card.purple { border-bottom: 8px solid #8e44ad; }

        .logout-btn { 
            margin-top: 50px; 
            display: inline-block;
            color: #e74c3c; 
            text-decoration: none; 
            font-size: 16px; 
            font-weight: bold;
            border: 1px solid #e74c3c;
            padding: 10px 25px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #e74c3c; color: white; }
    </style>
</head>
<body>

    <div class="header">
        <h1>ROTC MANAGEMENT SYSTEM</h1>
        <p>User Authenticated: <strong><?php echo $_SESSION['admin_user']; ?></strong> | Date: <?php echo date("F d, Y"); ?></p>
    </div>

    <div class="menu-container">
        <a href="registration.php" class="card blue">
            <h3>📝</h3>
            <span>CADET REGISTRATION</span>
        </a>

        <a href="scanner.php" class="card green">
            <h3>📷</h3>
            <span>ATTENDANCE SCANNER</span>
        </a>

        <a href="roster.php" class="card orange">
            <h3>📊</h3>
            <span>VIEW RECORDS</span>
        </a>

        <a href="summary.php" class="card gold">
            <h3>📈</h3>
            <span>UNIT SUMMARY</span>
        </a>

        <a href="conduct.php" class="card red">
            <h3>⚖️</h3>
            <span>MERITS / DEMERITS</span>
        </a>

        <a href="grading.php" class="card purple">
            <h3>📜</h3>
            <span>FINAL GRADING</span>
        </a>
    </div>

    <a href="logout.php" class="logout-btn">LOGOUT SYSTEM</a>

</body>
</html>