<?php
// Database connection parameters
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'SweetWhisk';

// Create connection to MySQL server
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create the database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS $database");

// Now, select the database
$conn->select_db($database);

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?> 