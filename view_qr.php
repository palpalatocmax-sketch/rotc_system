<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <style>
        body { font-family: sans-serif; text-align: center; background: #ecf0f1; padding: 50px; }
        .qr-card { background: white; padding: 30px; display: inline-block; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .id-text { font-size: 40px; font-weight: bold; color: #2c3e50; margin: 10px 0; }
        .btn { padding: 10px 20px; background: #2980b9; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="qr-card">
        <h1>Registration Successful!</h1>
        <p>Welcome, <?php echo $_GET['name']; ?>!</p>
        <p>Your Unique 4-Digit ROTC ID is:</p>
        <div class="id-text"><?php echo $_GET['id']; ?></div>

        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $_GET['id']; ?>" alt="QR Code">
        
        <br>
        <a href="javascript:window.print()" class="btn">Print QR Code</a>
        <br>
        <a href="registration.php" style="color: grey; font-size: 12px; display: block; margin-top: 10px;">Register Another</a>
    </div>

</body>
</html>