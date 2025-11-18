<?php
require_once 'config/db_connect.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['variant_id'])) {
    $variant_id = (int)$_POST['variant_id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Fetch variant and product info from DB
    $stmt = $conn->prepare(
        "SELECT v.id as variant_id, v.price, v.name as variant_name, p.id as product_id, p.name as product_name, v.image_url 
         FROM sw_product_variants v
         JOIN sw_products p ON v.product_id = p.id
         WHERE v.id = ?"
    );
    $stmt->bind_param("i", $variant_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($product = $result->fetch_assoc()) {
        $cart_item_id = $variant_id; 

        if (isset($_SESSION['cart'][$cart_item_id])) {
            // If item is already in cart, increment quantity
            $_SESSION['cart'][$cart_item_id]['quantity']++;
        } else {
            // Otherwise, add new item to cart
            $_SESSION['cart'][$cart_item_id] = [
                'product_id' => $product['product_id'],
                'variant_id' => $product['variant_id'],
                'name' => $product['product_name'],
                'variant_name' => $product['variant_name'],
                'price' => $product['price'],
                'quantity' => 1,
                'image' => $product['image_url'] ?? 'images/placeholder.png'
            ];
        }
        
    }
    $stmt->close();
}
$conn->close();

// Redirect back to the products page or to the cart
header('Location: cart1.php');
exit();
?> 