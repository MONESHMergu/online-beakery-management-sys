<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sweetwhisk";

// Establish database connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create the database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");

// Select the database
$conn->select_db($dbname);

// Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");

// --- Table Creation ---

// Define the correct and complete schema for the 'orders' table
$orders_table_sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    order_status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($orders_table_sql)) {
    die("Error creating orders table: " . $conn->error);
}

// Define the schema for the 'order_items' table
$order_items_table_sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT(11) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
)";

if (!$conn->query($order_items_table_sql)) {
    die("Error creating order_items table: " . $conn->error);
}

// You can add other table creation statements here if needed,
// for example, for 'users', 'products', etc.
// For now, the focus is on fixing the orders system.

?>