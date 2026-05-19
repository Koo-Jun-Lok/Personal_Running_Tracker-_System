<?php
// db_connect.php

require_once __DIR__ . '/app_config.php';

date_default_timezone_set(APP_TIMEZONE);

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(" (Connection Failed): " . $conn->connect_error);
}

$conn->query("SET time_zone = '+08:00'");
?>
