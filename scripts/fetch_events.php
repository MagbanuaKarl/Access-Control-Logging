<?php

define('BATCH_SIZE', 10);

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Timer.php';

require_once __DIR__ . '/../Repositories/RetrievalStateRepository.php';
require_once __DIR__ . '/../Repositories/EmployeeRepository.php';
require_once __DIR__ . '/../Repositories/AccessLogRepository.php';

require_once __DIR__ . '/../Services/HikvisionClient.php';
require_once __DIR__ . '/../Services/EventProcessor.php';

$db = Database::getConnection();
$timer = new Timer(60);

$employeeRepo = new EmployeeRepository($db);
$logRepo = new AccessLogRepository($db, $employeeRepo);
$stateRepo = new RetrievalStateRepository($db);

$processor = new EventProcessor($db, $stateRepo, $logRepo, $timer);

$devices = $db->query(
    "SELECT * FROM biometric.access_control_devices
     WHERE brand='HIKVISION' AND status='online'"
)->fetchAll();

foreach ($devices as $device) {
    $processor->processDevice($device);
}
