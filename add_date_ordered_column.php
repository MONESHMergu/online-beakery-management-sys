<?php
require_once 'db_connect.php';

// Add date_ordered column to orders table if it doesn't exist
$sql = "ALTER TABLE orders ADD COLUMN IF NOT EXISTS date_ordered TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
if ($conn->query($sql)) {
    // Update existing records to set date_ordered equal to created_at
    $update_sql = "UPDATE orders SET date_ordered = created_at WHERE date_ordered IS NULL";
    if ($conn->query($update_sql)) {
        echo "Date ordered column added successfully to orders table and existing records updated.";
    } else {
        echo "Error updating existing records: " . $conn->error;
    }
} else {
    echo "Error adding date_ordered column: " . $conn->error;
}

$conn->close();
?> 