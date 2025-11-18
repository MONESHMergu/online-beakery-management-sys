<?php
require_once __DIR__ . '/db_connect.php';

echo "<h3>Adding 'image' column to 'sw_products' table...</h3>";

$sql = "ALTER TABLE `sw_products` ADD `image` VARCHAR(255) NULL DEFAULT NULL AFTER `stock`";

if ($conn->query($sql) === TRUE) {
    echo "Column 'image' added successfully to 'sw_products' table.";
} else {
    echo "Error adding column: " . $conn->error;
}

$conn->close();
?>
