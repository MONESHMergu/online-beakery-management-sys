<?php
require_once 'db_connect.php';

try {
    // Drop existing table if it exists
    $sql = "DROP TABLE IF EXISTS users";
    $conn->query($sql);
    
    // Create table with correct structure
    $sql = "CREATE TABLE users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully with the following structure:<br>";
        echo "1. id (INT, AUTO_INCREMENT, PRIMARY KEY)<br>";
        echo "2. username (VARCHAR(50), NOT NULL)<br>";
        echo "3. email (VARCHAR(255), NOT NULL, UNIQUE)<br>";
        echo "4. password (VARCHAR(255), NOT NULL)<br>";
        echo "5. created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)";
    } else {
        echo "Error creating table: " . $conn->error;
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$conn->close();
?> 