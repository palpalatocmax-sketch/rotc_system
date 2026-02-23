<!DOCTYPE html>
<html>
<head>
    <title>ROTC QR Attendance Scanner</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/instascan/1.0.0/instascan.min.js"></script>
    <style>
        body { font-family: sans-serif; background: #2c3e50; color: white; text-align: center; padding: 20px; }
        #preview { 
            width: 80%; 
            max-width: 400px; 
            border: 5px solid white; 
            border-radius: 10px; 
            margin-top: 20px;
            background: black; /* Shows black until camera starts */
        }
        .log-box { background: white; color: black; width: 80%; max-width: 400px; margin: 20px auto; padding: 10px; border-radius: 5px; }
        .btn-back { 
            text-decoration: none; 
            color: #bdc3c7; 
            display: inline-block; 
            margin-top: 20px; 
            font-size: 14px; 
        }
    </style>
</head>
<body>

    <h1>ROTC ATTENDANCE SCANNER</h1>
    <p>Align the Cadet's QR Code inside the camera view</p>

    <video id="preview"></video>

    <div class="log-box">
        <h3>Status: <span id="status" style="color: blue;">Initializing Camera...</span></h3>
    </div>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

    <script type="text/javascript">
      let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });

      // When a QR is detected
      scanner.addListener('scan', function (content) {
          document.getElementById('status').innerText = "Processing ID: " + content;
          document.getElementById('status').style.color = "green";
          
          // Redirect to the logging script
          window.location.href = "log_attendance.php?cadet_id=" + content;
      });

      // Camera initialization
      Instascan.Camera.getCameras().then(function (cameras) {
        if (cameras.length > 0) {
          // Use cameras[0] for laptop, or cameras[1] for some mobile phones (back camera)
          scanner.start(cameras[0]);
          document.getElementById('status').innerText = "Camera Active: Waiting for scan...";
          document.getElementById('status').style.color = "blue";
        } else {
          document.getElementById('status').innerText = "No cameras found.";
          document.getElementById('status').style.color = "red";
          alert('No cameras found.');
        }
      }).catch(function (e) {
        console.error(e);
        document.getElementById('status').innerText = "Camera Error: " + e;
        document.getElementById('status').style.color = "red";
      });
    </script>

</body>
</html>