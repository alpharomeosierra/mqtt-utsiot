<?php
$conn = new mysqli('localhost', 'root', '', 'utsiot');
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM data_sensor ORDER BY id DESC LIMIT 10");

while ($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>{$row['id']}</td>
          <td>{$row['suhu']}</td>
          <td>{$row['humidity']}</td>
          <td>{$row['lux']}</td>
          <td>{$row['timestamp']}</td>
        </tr>";
}

$conn->close();
?>
