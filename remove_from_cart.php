<?php
session_start();

if (isset($_GET['id'])) {
    $variant_id_to_remove = $_GET['id'];

    if (isset($_SESSION['cart'][$variant_id_to_remove])) {
        unset($_SESSION['cart'][$variant_id_to_remove]);
    }
}

// Redirect back to the cart page
header('Location: cart1.php');
exit();
?> 