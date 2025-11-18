<?php
require_once 'db_connect.php';

// Drop existing tables if they exist (to avoid conflicts)
$conn->query("DROP TABLE IF EXISTS order_items");
$conn->query("DROP TABLE IF EXISTS orders");
$conn->query("DROP TABLE IF EXISTS products");
$conn->query("DROP TABLE IF EXISTS customers");

// Create customers table
$sql_customers = "CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    status BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create products table
$sql_products = "CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255),
    category VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create orders table
$sql_orders = "CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    date_ordered TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
)";

// Create order_items table
$sql_order_items = "CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

// Execute the queries
if ($conn->query($sql_customers) === TRUE) {
    echo "Customers table created successfully<br>";
} else {
    echo "Error creating customers table: " . $conn->error . "<br>";
}

if ($conn->query($sql_products) === TRUE) {
    echo "Products table created successfully<br>";
} else {
    echo "Error creating products table: " . $conn->error . "<br>";
}

if ($conn->query($sql_orders) === TRUE) {
    echo "Orders table created successfully<br>";
} else {
    echo "Error creating orders table: " . $conn->error . "<br>";
}

if ($conn->query($sql_order_items) === TRUE) {
    echo "Order items table created successfully<br>";
} else {
    echo "Error creating order items table: " . $conn->error . "<br>";
}

// Insert sample data
$sample_customer = "INSERT INTO customers (username, email, password, phone) VALUES 
    ('John Doe', 'john@example.com', '" . password_hash('password123', PASSWORD_DEFAULT) . "', '1234567890')";
$conn->query($sample_customer);

$sample_product = "INSERT INTO products (name, description, price, stock, image_url, category) VALUES 
    ('Sample Product', 'This is a sample product', 99.99, 100, 'images/sample.jpg', 'Vegetables')";
$conn->query($sample_product);

$sample_order = "INSERT INTO orders (customer_id, total_amount, status) VALUES 
    (1, 99.99, 'pending')";
$conn->query($sample_order);

$sample_order_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES 
    (1, 1, 1, 99.99)";
$conn->query($sample_order_item);

$conn->close();
echo "Sample data inserted successfully";
?> 