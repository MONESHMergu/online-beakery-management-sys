<?php
require_once 'config/db_connect.php';

echo "<h2>Updating `sw_orders` table schema</h2>";

// Function to check if a column exists in a table
function columnExists($conn, $table, $column) {
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    if($result === false) {
        return false;
    }
    return $result->num_rows > 0;
}

// Add `payment_method` column if it doesn't exist
if (!columnExists($conn, 'sw_orders', 'payment_method')) {
    echo "Attempting to add `payment_method` column...<br>";
    $sql_payment = "ALTER TABLE `sw_orders` ADD COLUMN `payment_method` VARCHAR(50) NOT NULL DEFAULT 'N/A' AFTER `total_amount`;";
    if ($conn->query($sql_payment) === TRUE) {
        echo "`payment_method` column added successfully.<br>";
    } else {
        echo "Error adding `payment_method` column: " . $conn->error . "<br>";
    }
} else {
    echo "`payment_method` column already exists.<br>";
}

// Add `order_status` column if it doesn't exist
if (!columnExists($conn, 'sw_orders', 'order_status')) {
    echo "Attempting to add `order_status` column...<br>";
    // We need to make sure payment_method exists before adding a column after it
    if(columnExists($conn, 'sw_orders', 'payment_method')) {
        $sql_status = "ALTER TABLE `sw_orders` ADD COLUMN `order_status` VARCHAR(50) NOT NULL DEFAULT 'Processing' AFTER `payment_method`;";
        if ($conn->query($sql_status) === TRUE) {
            echo "`order_status` column added successfully.<br>";
        } else {
            echo "Error adding `order_status` column: " . $conn->error . "<br>";
        }
    } else {
         echo "Could not add `order_status` because `payment_method` column is missing.<br>";
    }
} else {
    echo "`order_status` column already exists.<br>";
}

echo "<h4>Schema update process finished. You can now try placing an order again.</h4>";

$conn->close();
?> 