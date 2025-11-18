<?php
require_once 'config/db_connect.php';

// Sample vegetable data
$vegetables = [
    [
        'name' => 'Fresh Tomatoes',
        'price' => 2.99,
        'image_url' => 'assets/images/tomatoes.jpg',
        'description' => 'Fresh, ripe tomatoes perfect for salads and cooking.'
    ],
    [
        'name' => 'Carrots',
        'price' => 1.99,
        'image_url' => 'assets/images/carrots.jpg',
        'description' => 'Sweet and crunchy carrots, rich in vitamins.'
    ],
    [
        'name' => 'Broccoli',
        'price' => 3.49,
        'image_url' => 'assets/images/broccoli.jpg',
        'description' => 'Fresh broccoli heads, perfect for steaming or stir-frying.'
    ],
    [
        'name' => 'Bell Peppers',
        'price' => 2.49,
        'image_url' => 'assets/images/bell-peppers.jpg',
        'description' => 'Colorful bell peppers, great for salads and cooking.'
    ],
    [
        'name' => 'Cucumber',
        'price' => 1.49,
        'image_url' => 'assets/images/cucumber.jpg',
        'description' => 'Crisp and refreshing cucumbers, perfect for salads.'
    ],
    [
        'name' => 'Spinach',
        'price' => 2.99,
        'image_url' => 'assets/images/spinach.jpg',
        'description' => 'Fresh spinach leaves, packed with nutrients.'
    ]
];

// Insert sample data
$sql = "INSERT INTO products (name, price, image_url, description) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

foreach ($vegetables as $vegetable) {
    $stmt->bind_param("sdss", 
        $vegetable['name'],
        $vegetable['price'],
        $vegetable['image_url'],
        $vegetable['description']
    );
    
    if ($stmt->execute()) {
        echo "Added " . $vegetable['name'] . " successfully<br>";
    } else {
        echo "Error adding " . $vegetable['name'] . ": " . $stmt->error . "<br>";
    }
}

echo "Sample data insertion completed!";
?> 