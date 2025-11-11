<?php
$conn = new mysqli('localhost', 'root', '', 'utsiot');
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>IoT Monitoring</title>
  <style>
    body { font-family: Arial; text-align: center; background: #f8f9fa; }
    table { border-collapse: collapse; width: 80%; margin: 20px auto; background: white; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background: #428fff; color: white; }
    button { padding: 10px 20px; margin: 10px; border: none; border-radius: 5px; cursor: pointer; }
    button.on { background: #28a745; color: white; }
    button.off { background: #dc3545; color: white; }
  </style>
  <script>
    function sendCommand(cmd) {
      fetch('mqtt_publish_web.php?action=' + cmd)
        .then(res => res.text())
        .then(data => alert(data))
        .catch(err => alert("Error: " + err));
    }

    function loadTable() {
      fetch('get_table_data.php')
        .then(res => res.text())
        .then(html => {
          document.getElementById('table-body').innerHTML = html;
        })
        .catch(err => console.error("Error:", err));
    }

    // Refresh every 5 seconds
    setInterval(loadTable, 5000);
    window.onload = loadTable;
  </script>
</head>
<body>
  <h2>Monitoring Sensor IoT</h2>

  <button class="on" onclick="sendCommand('on')">Turn Relay ON</button>
  <button class="off" onclick="sendCommand('off')">Turn Relay OFF</button>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Suhu</th>
        <th>Kelembapan</th>
        <th>Lux</th>
        <th>Timestamp</th>
      </tr>
    </thead>
    <tbody id="table-body">
    </tbody>
  </table>
</body>
</html>
