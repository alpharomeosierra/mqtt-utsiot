<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'utsiot');
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

$sql = "SELECT * FROM data_sensor ORDER BY id DESC LIMIT 10";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$stats = [
    'suhumin' => null,
    'suhumax' => null,
    'suhurata' => null,
    'month_year_max' => null
];

$sql_stats = "
    SELECT 
        MIN(suhu) AS suhumin,
        MAX(suhu) AS suhumax,
        AVG(suhu) AS suhurata
    FROM data_sensor
";
$stats_result = $conn->query($sql_stats);
if ($stats_result && $stats_result->num_rows > 0) {
    $row = $stats_result->fetch_assoc();
    $stats['suhumin'] = round($row['suhumin'], 2);
    $stats['suhumax'] = round($row['suhumax'], 2);
    $stats['suhurata'] = round($row['suhurata'], 2);
}

$sql_month = "
    SELECT DATE_FORMAT(timestamp, '%M %Y') AS month_year_max 
    FROM data_sensor 
    WHERE suhu = (SELECT MAX(suhu) FROM data_sensor)
    LIMIT 1
";
$month_result = $conn->query($sql_month);
if ($month_result && $month_result->num_rows > 0) {
    $stats['month_year_max'] = $month_result->fetch_assoc()['month_year_max'];
}

$response = [
    'data' => $data,
    'statistics' => $stats
];

echo json_encode($response, JSON_PRETTY_PRINT);

$conn->close();
?>
