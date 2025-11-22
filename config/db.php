<?php
// Update these with your InfinityFree database details
$host = 'sqlXXX.epizy.com';  // Replace with your InfinityFree MySQL host
$db   = 'epiz_12345678_dbname';  // Replace with your database name
$user = 'epiz_12345678';  // Replace with your database username
$pass = 'your_password';  // Replace with your database password

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}