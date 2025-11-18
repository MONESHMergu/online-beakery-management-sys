<?php
require_once 'db_connect.php';

try {
    // Check if database exists
    $result = $conn->query("SELECT DATABASE()");
    $row = $result->fetch_row();
    echo "Current database: " . $row[0] . "<br>";

    // Check if tables exist
    $tables = ['sw_users', 'sw_products', 'sw_orders', 'sw_order_items'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "Table '$table' exists<br>";
            
            // Show table structure
            $result = $conn->query("DESCRIBE $table");
            echo "Structure of $table:<br>";
            while ($row = $result->fetch_assoc()) {
                echo "- " . $row['Field'] . " (" . $row['Type'] . ")<br>";
            }
        } else {
            echo "Table '$table' does not exist<br>";
        }
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?> 