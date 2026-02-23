<?php include 'db_conn.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Merits & Demerits</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .box { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        .btn-merit { background: #27ae60; color: white; border: none; padding: 10px; cursor: pointer; width: 48%; }
        .btn-demerit { background: #c0392b; color: white; border: none; padding: 10px; cursor: pointer; width: 48%; }
    </style>
</head>
<body>

<div class="box">
    <h2>Record Conduct</h2>
    <form action="save_conduct.php" method="POST">
        <label>Select Cadet:</label>
        <select name="cadet_id" required>
            <?php
            $res = $conn->query("SELECT cadet_id, last_name, first_name FROM cadets");
            while($row = $res->fetch_assoc()) {
                echo "<option value='".$row['cadet_id']."'>".$row['cadet_id']." - ".$row['last_name']."</option>";
            }
            ?>
        </select>

        <label>Action:</label>
        <select name="type">
            <option value="Merit">Merit (+)</option>
            <option value="Demerit">Demerit (-)</option>
        </select>

        <input type="number" name="points" placeholder="Number of Points" required>
        <textarea name="description" placeholder="Reason (e.g., Improper Haircut, Outstanding Drill)"></textarea>
        
        <button type="submit" style="width:100%; background:#2c3e50; color:white; padding:15px; border:none; cursor:pointer;">SAVE RECORD</button>
    </form>
</div>

</body>
</html>