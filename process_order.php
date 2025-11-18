<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db_connect.php';

// Ensure user is logged in and cart is not empty
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    // Sanitize and retrieve POST data
    $full_name = htmlspecialchars(trim($_POST['fullname']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone']));
    $address = htmlspecialchars(trim($_POST['address']));
    $city = htmlspecialchars(trim($_POST['city']));
    $state = htmlspecialchars(trim($_POST['state']));
    $pincode = htmlspecialchars(trim($_POST['zip']));
    $payment_method = htmlspecialchars(trim($_POST['payment_method']));
    
    // Server-side calculation of total
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $discount = ($total > 800) ? ($total * 0.10) : 0;
    $grand_total = $total - $discount;

    $conn->begin_transaction();

    try {
        // Insert into orders table
        $stmt_order = $conn->prepare(
            "INSERT INTO sw_orders (user_id, customer_name, email, phone, address, city, state, pincode, total_amount, payment_method, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if ($stmt_order === false) throw new Exception("Prepare failed (sw_orders): " . $conn->error);
        
        $order_status = 'Processing';
        $stmt_order->bind_param("isssssssdss", $user_id, $full_name, $email, $phone, $address, $city, $state, $pincode, $grand_total, $payment_method, $order_status);
        $stmt_order->execute();
        $order_id = $stmt_order->insert_id;
        $stmt_order->close();

        // Insert into order_items table
        $stmt_items = $conn->prepare(
            "INSERT INTO sw_order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
        );
        if ($stmt_items === false) throw new Exception("Prepare failed (sw_order_items): " . $conn->error);

        foreach ($_SESSION['cart'] as $item) {
            $productId = (int)($item['product_id'] ?? 0);
            $stmt_items->bind_param("iiid", $order_id, $productId, $item['quantity'], $item['price']);
            $stmt_items->execute();
        }
        $stmt_items->close();

        $conn->commit();
        
        $_SESSION['last_order_id'] = $order_id;

        // Clear cart after successful order
        unset($_SESSION['cart']);

        if ($payment_method === 'COD') {
            header("Location: final_sw_order.php");
            exit();
        } else {
            // Redirect to payment gateway for other methods
            header("Location: initiate_payment.php");
            exit();
        }

    } catch (Exception $e) {
        $conn->rollback();
        error_log("Order processing error: " . $e->getMessage());
        $_SESSION['error_message'] = "There was a critical error processing your order. " . $e->getMessage();
        header("Location: checkout.php");
        exit();
    }
} else {
    header('Location: checkout.php');
    exit();
}
?> 