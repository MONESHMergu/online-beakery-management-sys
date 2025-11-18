<?php
require_once 'db_connect.php';

// Sample products data
$sample_products = [
    [
        'name' => 'Fresh Organic Tomatoes',
        'description' => 'Ripe, juicy organic tomatoes perfect for salads and cooking. Grown without pesticides.',
        'price' => 4.99,
        'quantity' => 50,
        'category' => 'Vegetables',
        'image_url' => 'images/products/tomatoes.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Sweet Bell Peppers Mix',
        'description' => 'Colorful mix of red, yellow, and green bell peppers. Perfect for stir-fries and salads.',
        'price' => 5.99,
        'quantity' => 30,
        'category' => 'Vegetables',
        'image_url' => 'images/products/bell-peppers.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Fresh Spinach',
        'description' => 'Organic baby spinach leaves. Rich in iron and perfect for salads and cooking.',
        'price' => 3.99,
        'quantity' => 40,
        'category' => 'Greens',
        'image_url' => 'images/products/spinach.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Golden Potatoes',
        'description' => 'Fresh golden potatoes perfect for roasting, mashing, or frying.',
        'price' => 4.49,
        'quantity' => 60,
        'category' => 'Root Vegetables',
        'image_url' => 'images/products/potatoes.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Fresh Broccoli',
        'description' => 'Nutritious and fresh broccoli heads. Great for steaming or stir-frying.',
        'price' => 3.49,
        'quantity' => 35,
        'category' => 'Vegetables',
        'image_url' => 'images/products/broccoli.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Organic Carrots',
        'description' => 'Sweet and crunchy organic carrots. Perfect for snacking or cooking.',
        'price' => 3.99,
        'quantity' => 45,
        'category' => 'Root Vegetables',
        'image_url' => 'images/products/carrots.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Fresh Lettuce',
        'description' => 'Crisp, fresh lettuce perfect for salads and sandwiches.',
        'price' => 2.99,
        'quantity' => 25,
        'category' => 'Greens',
        'image_url' => 'images/products/lettuce.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Red Onions',
        'description' => 'Sweet and flavorful red onions. Great for salads and cooking.',
        'price' => 3.99,
        'quantity' => 40,
        'category' => 'Root Vegetables',
        'image_url' => 'images/products/onions.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Fresh Cucumber',
        'description' => 'Crisp and refreshing cucumbers. Perfect for salads and snacking.',
        'price' => 2.49,
        'quantity' => 30,
        'category' => 'Vegetables',
        'image_url' => 'images/products/cucumber.jpg',
        'status' => 'active'
    ],
    [
        'name' => 'Green Beans',
        'description' => 'Fresh green beans. Great for steaming or stir-frying.',
        'price' => 3.99,
        'quantity' => 35,
        'category' => 'Vegetables',
        'image_url' => 'images/products/green-beans.jpg',
        'status' => 'active'
    ]
];

// Insert sample products
$success_count = 0;
$error_count = 0;

foreach ($sample_products as $product) {
    $sql = "INSERT INTO products (name, description, price, quantity, category, image_url, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdiiss", 
        $product['name'],
        $product['description'],
        $product['price'],
        $product['quantity'],
        $product['category'],
        $product['image_url'],
        $product['status']
    );

    if ($stmt->execute()) {
        $success_count++;
    } else {
        $error_count++;
    }
}

echo "Sample products added successfully!<br>";
echo "Successfully added: " . $success_count . " products<br>";
echo "Failed to add: " . $error_count . " products<br>";

$conn->close();
?> 