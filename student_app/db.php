<?php
// Database configuration
$host = 'localhost';
$db_name = 'student_application';
$username = 'root';
$password = '';

// Try to connect to MySQL without database first to create it if needed
try {
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS $db_name";
    $conn->exec($sql);
    $conn->exec("USE $db_name");
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to get database connection
function getDBConnection() {
    global $conn;
    return $conn;
}
?>
