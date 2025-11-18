<?php
require_once 'db_connect.php';

try {
    // Disable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=0");

    // Drop existing tables in correct order
    $conn->query("DROP TABLE IF EXISTS sw_order_items");
    $conn->query("DROP TABLE IF EXISTS sw_orders");
    $conn->query("DROP TABLE IF EXISTS sw_products");
    $conn->query("DROP TABLE IF EXISTS sw_users");

    // Create sw_users table
    $create_users = "CREATE TABLE sw_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($create_users)) {
        throw new Exception("Error creating sw_users table: " . $conn->error);
    }

    // Create sw_products table
    $create_products = "CREATE TABLE sw_products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category VARCHAR(100) NOT NULL,
        image_url VARCHAR(255),
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($create_products)) {
        throw new Exception("Error creating sw_products table: " . $conn->error);
    }

    // Create sw_orders table
    $create_orders = "CREATE TABLE IF NOT EXISTS sw_orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        order_number VARCHAR(255) NOT NULL UNIQUE,
        shipping_name VARCHAR(255) NOT NULL,
        shipping_email VARCHAR(255) NOT NULL,
        shipping_phone VARCHAR(20) NOT NULL,
        shipping_address TEXT NOT NULL,
        shipping_city VARCHAR(100) NOT NULL,
        shipping_state VARCHAR(100) NOT NULL,
        shipping_zip VARCHAR(20) NOT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        shipping_cost DECIMAL(10,2) NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        payment_method VARCHAR(50) NOT NULL DEFAULT 'Cash on Delivery',
        order_status VARCHAR(50) NOT NULL DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES sw_users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($create_orders)) {
        throw new Exception("Error creating sw_orders table: " . $conn->error);
    }

    // Create sw_order_items table
    $create_order_items = "CREATE TABLE IF NOT EXISTS sw_order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES sw_orders(id),
        FOREIGN KEY (product_id) REFERENCES sw_products(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($create_order_items)) {
        throw new Exception("Error creating sw_order_items table: " . $conn->error);
    }

    // Enable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=1");

    // Insert sample products
    $sample_products = [
        ['Fresh Carrots', 'Organic fresh carrots', 2.99, 'Vegetables', 'images/products/carrots.jpg', 100],
        ['Tomatoes', 'Fresh red tomatoes', 1.99, 'Vegetables', 'images/products/tomatoes.jpg', 150],
        ['Spinach', 'Fresh green spinach', 3.49, 'Leafy Greens', 'images/products/spinach.jpg', 75],
        ['Potatoes', 'Golden potatoes', 4.49, 'Root Vegetables', 'images/products/potatoes.jpg', 200],
        ['Onions', 'Fresh onions', 1.99, 'Vegetables', 'images/products/onions.jpg', 150],
        ['Broccoli', 'Fresh broccoli', 2.99, 'Vegetables', 'images/products/broccoli.jpg', 100],
        ['Cauliflower', 'Fresh cauliflower', 3.49, 'Vegetables', 'images/products/cauliflower.jpg', 80],
        ['Bell Peppers', 'Mixed bell peppers', 1.99, 'Vegetables', 'images/products/peppers.jpg', 120]
    ];

    $insert_product = "INSERT INTO sw_products (name, description, price, category, image_url, stock) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_product);

    if ($stmt === false) {
        throw new Exception("Error preparing product insert statement: " . $conn->error);
    }

    foreach ($sample_products as $product) {
        if (!$stmt->bind_param("ssdssi", $product[0], $product[1], $product[2], $product[3], $product[4], $product[5])) {
            throw new Exception("Error binding product parameters: " . $stmt->error);
        }
        if (!$stmt->execute()) {
            throw new Exception("Error inserting product: " . $stmt->error);
        }
    }

    echo "Database setup completed successfully!";

} catch (Exception $e) {
    // Make sure to re-enable foreign key checks in case of an error
    $conn->query("SET FOREIGN_KEY_CHECKS=1");
    echo "Error: " . $e->getMessage();
}

$conn->close();
?> 