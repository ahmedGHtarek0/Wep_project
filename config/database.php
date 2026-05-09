<?php
// Redis Credentials
define('REDIS_HOST', 'redis-13838.c16.us-east-1-3.ec2.cloud.redislabs.com');
define('REDIS_PORT', 13838);
define('REDIS_PASS', 'Dd3Zy1hSKMAImla4IxnoBh3sjBAqSnDA');

// Dynamic BASE_URL Detection
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
define('BASE_URL', $protocol . "://" . $host);

define('APP_ROOT', dirname(__DIR__));
