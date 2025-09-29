<?php
// debug.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Debug mode enabled<br>";

// Test koneksi database
require_once __DIR__ . '/config/db.php';

if (isset($db) && !$db->connect_error) {
    echo "Database connected successfully!<br>";
} else {
    echo "Database connection failed!<br>";
}

echo "Script executed successfully!";
?>