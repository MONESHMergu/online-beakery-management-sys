<?php
require_once 'db_connect.php';

// Add quantity column to products table if it doesn't exist
$sql = "ALTER TABLE products ADD COLUMN IF NOT EXISTS quantity INT NOT NULL DEFAULT 0";
if ($conn->query($sql)) {
    echo "Quantity column added successfully to products table.";
} else {
    echo "Error adding quantity column: " . $conn->error;
}

$conn->close();
?> 