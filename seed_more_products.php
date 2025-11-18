<?php
// seed_more_products.php
require_once 'db_connect.php';

echo "Starting to seed more products...<br>";

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Array of new products to add
$new_products = [
    [
        'name' => 'New York Cheesecake',
        'description' => 'Creamy, rich, and dense New York-style cheesecake with a graham cracker crust.',
        'category' => 'Cake',
        'variants' => [
            ['name' => '6-inch (Serves 6-8)', 'price' => 750.00, 'quantity' => 15, 'image_url' => 'images/cake01.avif'],
            ['name' => '9-inch (Serves 12-16)', 'price' => 1400.00, 'quantity' => 10, 'image_url' => 'images/cake01.avif']
        ]
    ],
    [
        'name' => 'Lemon Meringue Tart',
        'description' => 'A zesty lemon filling topped with fluffy toasted meringue in a buttery shortcrust pastry.',
        'category' => 'Tart',
        'variants' => [
            ['name' => 'Individual Tart', 'price' => 250.00, 'quantity' => 30, 'image_url' => 'images/cake02.avif'],
            ['name' => '9-inch Tart (Serves 8)', 'price' => 1200.00, 'quantity' => 8, 'image_url' => 'images/cake02.avif']
        ]
    ],
    [
        'name' => 'Assorted Celebration Cupcakes',
        'description' => 'A delightful box of our most popular cupcakes, perfect for any celebration.',
        'category' => 'Cupcakes',
        'variants' => [
            ['name' => 'Box of 6', 'price' => 600.00, 'quantity' => 25, 'image_url' => 'images/cake03.avif'],
            ['name' => 'Box of 12', 'price' => 1100.00, 'quantity' => 15, 'image_url' => 'images/cake03.avif']
        ]
    ]
];

foreach ($new_products as $product_data) {
    $product_name = $product_data['name'];

    // Check if product already exists
    $check_stmt = $conn->prepare("SELECT id FROM sw_products WHERE name = ?");
    $check_stmt->bind_param("s", $product_name);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Product '{$product_name}' already exists. Skipping.<br>";
        continue;
    }
    $check_stmt->close();

    // Insert into sw_products
    $product_stmt = $conn->prepare("INSERT INTO sw_products (name, description, category) VALUES (?, ?, ?)");
    $product_stmt->bind_param("sss", $product_data['name'], $product_data['description'], $product_data['category']);
    
    if ($product_stmt->execute()) {
        $product_id = $conn->insert_id;
        echo "Added product '{$product_name}' (ID: {$product_id}).<br>";

        // Insert variants
        $variant_stmt = $conn->prepare("INSERT INTO sw_product_variants (product_id, name, price, quantity, image_url) VALUES (?, ?, ?, ?, ?)");
        foreach ($product_data['variants'] as $variant) {
            $variant_stmt->bind_param("isdis", $product_id, $variant['name'], $variant['price'], $variant['quantity'], $variant['image_url']);
            if ($variant_stmt->execute()) {
                echo "---> Added variant '{$variant['name']}'.<br>";
            } else {
                echo "---> Error adding variant '{$variant['name']}': " . $variant_stmt->error . "<br>";
            }
        }
        $variant_stmt->close();
    } else {
        echo "Error adding product '{$product_name}': " . $product_stmt->error . "<br>";
    }
    $product_stmt->close();
}

$conn->close();
echo "Finished seeding more products.<br>";
?> 