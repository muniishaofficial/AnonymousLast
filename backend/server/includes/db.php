<?php
// Database credentials
$host = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "anonymousapp";
// Create a new MySQLi connection
$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set the character set to utf8mb4 for better compatibility
$conn->set_charset("utf8mb4");

?>