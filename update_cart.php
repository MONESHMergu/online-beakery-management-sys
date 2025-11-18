<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['variant_id']) && isset($_POST['quantity'])) {
    $variant_id = $_POST['variant_id'];
    $quantity = (int)$_POST['quantity'];

    if (isset($_SESSION['cart'][$variant_id])) {
        if ($quantity > 0) {
            $_SESSION['cart'][$variant_id]['quantity'] = $quantity;
        } else {
            // If quantity is 0 or less, remove the item
            unset($_SESSION['cart'][$variant_id]);
        }
    }
}

// Redirect back to the cart page
header('Location: cart1.php');
exit();
?> 