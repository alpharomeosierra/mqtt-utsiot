<?php
require 'vendor/autoload.php';
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\Exceptions\MqttClientException;

$server = 'broker.hivemq.com';
$port = 1883;
$topic = 'iots/relay';

$action = isset($_GET['action']) ? strtoupper($_GET['action']) : null;

if (!$action || !in_array($action, ['ON', 'OFF'])) {
    echo "No valid action specified. Use ?action=on or ?action=off";
    exit;
}

try {
    $clientId = 'PHP_Publisher_' . rand();
    $mqtt = new MqttClient($server, $port, $clientId);
    $mqtt->connect();

    $mqtt->publish($topic, $action, 0);
    echo "Published command '$action' to topic '$topic'.";

    $mqtt->disconnect();

} catch (MqttClientException $e) {
    echo "MQTT publish failed: " . $e->getMessage();
}
