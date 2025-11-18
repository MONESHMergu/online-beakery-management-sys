<?php
require_once 'db_connect.php';

echo "<html><body style='font-family: sans-serif; padding: 20px;'>";
echo "<h1>Updating Products Table Schema</h1>";

$table_name = 'sw_products';
$column_name = 'image_url';

$check_column_sql = "SHOW COLUMNS FROM `{$table_name}` LIKE '{$column_name}'";
$result = $conn->query($check_column_sql);

if ($result->num_rows == 0) {
    echo "<p>The '{$column_name}' column does not exist in `{$table_name}`. Adding it now...</p>";
    $add_column_sql = "ALTER TABLE `{$table_name}` ADD `{$column_name}` VARCHAR(255) NULL DEFAULT NULL AFTER `description`";
    
    if ($conn->query($add_column_sql) === TRUE) {
        echo "<p style='color: green;'>Column '{$column_name}' added successfully.</p>";
    } else {
        echo "<p style='color: red;'>Error adding column '{$column_name}': " . $conn->error . "</p>";
    }
} else {
    echo "<p>The '{$column_name}' column already exists in `{$table_name}`.</p>";
}

echo "<h3>Script finished.</h3>";
echo "<p>You can now close this page. Please delete this file (`update_products_table.php`) from your server for security.</p>";
echo "</body></html>";

$conn->close();
?> 