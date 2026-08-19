<?php
require_once 'vendor/autoload.php';

use ApplicationInsights\Telemetry_Client;

$telemetryClient = new Telemetry_Client();

// Set the verification key
$context = $telemetryClient->getContext();
$context->setInstrumentationKey('12ca8d7b-ce0d-4203-84d8-166d7b24dfc4');

$context->getCloudContext()->setRole('PHP-App');
$context->getCloudContext()->setRoleInstance('php-app-instance');

// Tracking a page request
$telemetryClient->trackRequest('GET /', $_SERVER['REQUEST_URI'], time(), time(), 200, true);

// Send all telemetry data
$telemetryClient->flush();

echo "<h1>Hello from PHP 8 on Azure!</h1>";
echo "<p>Student Name: Jiajin Zhang</p>";
echo "<p>Student ID: 105967281</p>";
echo "<p>Deployed at: " . date("Y-m-d H:i:s") . "</p>";
?>