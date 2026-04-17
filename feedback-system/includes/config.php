<?php
// Database Configuration
// Edit these values to match your XAMPP setup

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default is empty password
define('DB_NAME', 'feedback_system');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:Arial;padding:30px;background:#fff0f0;border:1px solid red;margin:20px;border-radius:8px;'>
        <h3 style='color:red;'>Database Connection Failed</h3>
        <p>" . $conn->connect_error . "</p>
        <p>Make sure XAMPP is running and you have imported <strong>database.sql</strong> in phpMyAdmin.</p>
    </div>");
}

$conn->set_charset("utf8mb4");

// Session helper
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
