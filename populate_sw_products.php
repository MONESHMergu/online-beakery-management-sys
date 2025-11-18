<?php
require_once 'config/db_connect.php';

echo "<h2>Populating `sw_products` and `sw_product_variants` tables</h2>";

// First, ensure the `image_url` column exists in `sw_products`
$alter_sql = "ALTER TABLE sw_products ADD COLUMN image_url VARCHAR(255) NULL AFTER description";
if ($conn->query($alter_sql) === TRUE) {
    echo "Column `image_url` added to `sw_products` successfully.<br>";
} else {
    // Error 1060 is "Duplicate column name", which is fine.
    if ($conn->errno == 1060) {
        echo "Column `image_url` already exists.<br>";
    } else {
        echo "Error adding `image_url` column: " . $conn->error . "<br>";
    }
}

$products_to_add = [
    // Cakes
    ['name' => 'Chocolate Truffle Cake', 'description' => 'A rich and decadent chocolate truffle cake, perfect for birthdays and special occasions.', 'price' => 599.00, 'image_url' => 'images/Chocolate Truffle Cake.jpg', 'category' => 'Cakes'],
    ['name' => 'Red Velvet Cake', 'description' => 'A classic red velvet cake with a smooth cream cheese frosting, ideal for celebrations.', 'price' => 649.00, 'image_url' => 'images/Red Velvet Cake.jpg', 'category' => 'Cakes'],
    ['name' => 'Classic Vanilla Cake', 'description' => 'A light and fluffy vanilla cake with a delicate buttercream frosting.', 'price' => 499.00, 'image_url' => 'images/Classic Vanilla Cake.jpg', 'category' => 'Cakes'],
    ['name' => 'Delicious Butterscotch Cake', 'description' => 'A sweet and crunchy butterscotch cake with layers of caramel and nuts.', 'price' => 549.00, 'image_url' => 'images/Delicious Butterscotch Cake.avif', 'category' => 'Cakes'],
    ['name' => 'Birthday Special Cake', 'description' => 'A festive and colorful cake designed to make any birthday celebration memorable.', 'price' => 799.00, 'image_url' => 'images/Birthday Special Cake.jpg', 'category' => 'Cakes'],
    ['name' => 'Demo Cake', 'description' => 'A delicious sample cake to showcase our quality and style. Perfect for any celebration!', 'price' => 399.00, 'image_url' => 'images/cake1.jpg', 'category' => 'Cakes'],

    // Donuts
    ['name' => 'Chocolate Donut', 'description' => 'A soft and fluffy donut with a rich chocolate glaze, a perfect treat for any time.', 'price' => 89.00, 'image_url' => 'images/Chocolate Donut.jpg', 'category' => 'Donuts'],
    ['name' => 'Strawberry Donut', 'description' => 'A sweet and fruity donut with a delicious strawberry glaze and colorful sprinkles.', 'price' => 99.00, 'image_url' => 'images/Strawberry Donut.jpg', 'category' => 'Donuts'],

    // Cupcakes
    ['name' => 'Chocolate Cupcake', 'description' => 'A rich and moist chocolate cupcake with a creamy chocolate frosting.', 'price' => 79.00, 'image_url' => 'images/Chocolate Cupcake.jpg', 'category' => 'Cupcakes'],
    ['name' => 'Vanilla Cupcake', 'description' => 'A classic vanilla cupcake with a light and fluffy vanilla bean frosting.', 'price' => 69.00, 'image_url' => 'images/Vanilla Cupcake.JPG', 'category' => 'Cupcakes']
];

$stmt_product = $conn->prepare("INSERT INTO sw_products (name, description, image_url, category) VALUES (?, ?, ?, ?)");
$stmt_variant = $conn->prepare("INSERT INTO sw_product_variants (product_id, name, price, quantity) VALUES (?, ?, ?, ?)");
$check_stmt = $conn->prepare("SELECT id FROM sw_products WHERE name = ?");

foreach ($products_to_add as $p) {
    $check_stmt->bind_param("s", $p['name']);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows == 0) {
        $stmt_product->bind_param("ssss", $p['name'], $p['description'], $p['image_url'], $p['category']);
        if ($stmt_product->execute()) {
            $product_id = $stmt_product->insert_id;
            echo "Successfully added product: " . htmlspecialchars($p['name']) . "<br>";

            $variant_name = "Standard";
            $quantity = 100; // Default stock
            $stmt_variant->bind_param("isdi", $product_id, $variant_name, $p['price'], $quantity);
            if ($stmt_variant->execute()) {
                echo "--- Added default variant for " . htmlspecialchars($p['name']) . "<br>";
            } else {
                echo "--- Error adding variant for " . htmlspecialchars($p['name']) . ": " . $stmt_variant->error . "<br>";
            }
        } else {
            echo "Error adding product " . htmlspecialchars($p['name']) . ": " . $stmt_product->error . "<br>";
        }
    } else {
        echo "Product '" . htmlspecialchars($p['name']) . "' already exists. Skipping.<br>";
    }
}

echo "<h4>Product population complete.</h4>";
$check_stmt->close();
$stmt_product->close();
$stmt_variant->close();
$conn->close();
?> 