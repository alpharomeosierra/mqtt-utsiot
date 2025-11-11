<?php
require 'vendor/autoload.php';
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\Exceptions\MqttClientException;

$server = 'broker.hivemq.com';
$port = 1883;
$clientId = 'PHP_MQTT_Server_' . rand();
$topic_subscribe = 'iots/data';       
$topic_publish   = 'iots/relay';   

try {
    $mqtt = new MqttClient($server, $port, $clientId);
    $mqtt->connect();
    echo "Connected to MQTT broker at $server:$port\n";
} catch (MqttClientException $e) {
    echo "MQTT connection failed: " . $e->getMessage() . "\n";
    exit(1);
}


function insertToDatabase($data) {
    $conn = new mysqli('localhost', 'root', '', 'utsiot');
    if ($conn->connect_error) {
        echo "DB connection failed: " . $conn->connect_error . "\n";
        return;
    }

    $suhu = $data['suhu'] ?? null;
    $humid = $data['humidity'] ?? null;
    $lux = $data['lux'] ?? null;

    if ($suhu !== null && $humid !== null && $lux !== null) {
        $sql = "INSERT INTO data_sensor (suhu, humidity, lux)
                VALUES ($suhu, $humid, $lux)";
        if ($conn->query($sql) === TRUE) {
            echo "Data inserted: suhu=$suhu, humid=$humid, lux=$lux\n";
        } else {
            echo "DB insert error: " . $conn->error . "\n";
        }
    } else {
        echo "Invalid sensor JSON data received.\n";
    }

    $conn->close();
}

function sendPumpCommand($mqtt, $topic, $command) {
    $command = strtoupper(trim($command));
    if (in_array($command, ['ON', 'OFF'])) {
        $mqtt->publish($topic, $command, 0);
        echo "Published command '$command' to topic '$topic'\n";
    } else {
        echo "Invalid command: '$command'. Use ON or OFF.\n";
    }
}

$mqtt->subscribe($topic_subscribe, function ($topic, $message) {
    echo "Message received on [$topic]: $message\n";
    $data = json_decode($message, true);
    if (is_array($data)) {
        insertToDatabase($data);
    } else {
        echo "Invalid JSON format received.\n";
    }
}, 0);

echo "Listening for sensor data on topic: $topic_subscribe\n";
echo "Type 'ON' or 'OFF' to control the relay, or 'exit' to stop.\n";

while (true) {
    $mqtt->loop(true, true);  
    if (stream_select($r = [STDIN], $w = null, $e = null, 0)) {
        $input = trim(fgets(STDIN));
        if (strtolower($input) === 'exit') {
            echo "Exiting...\n";
            break;
        } elseif ($input !== '') {
            sendPumpCommand($mqtt, $topic_publish, $input);
        }
    }
}

$mqtt->disconnect();
echo "Disconnected from MQTT broker.\n";
