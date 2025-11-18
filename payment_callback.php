<?php
session_start();
require_once 'config/db_connect.php';
require_once 'config/razorpay_config.php';

// Get parameters from URL
$payment_id = $_GET['payment_id'] ?? '';
$razorpay_order_id = $_GET['order_id'] ?? '';
$signature = $_GET['signature'] ?? '';

if (empty($payment_id) || empty($razorpay_order_id) || empty($signature)) {
    header('Location: cart.php');
    exit();
}

// Verify the signature
$generated_signature = hash_hmac('sha256', $razorpay_order_id . "|" . $payment_id, $razorpay_key_secret);

if ($generated_signature === $signature) {
    // Payment is successful, now create the order in the database
    $shipping_info = $_SESSION['shipping_info'];
    $email = $shipping_info['email'];
    $phone = $shipping_info['phone'];
    $address = $shipping_info['address'];
    $pincode = $shipping_info['pincode'];
    $full_name = $shipping_info['full_name'];
    $city = $shipping_info['city'];
    $state = $shipping_info['state'];
    
    // Calculate total from cart
    $total_amount = 0;
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_amount += $item['price'] * $item['quantity'];
        }
    }

    try {
        $conn->begin_transaction();

        // Use the correct column names that match our actual database structure
        $sql = "INSERT INTO orders (name, email, phone, address, city, state, zip, total_amount)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            die("Error preparing statement: " . $conn->error);
        }
        $stmt->bind_param("sssssssd", $full_name, $email, $phone, $address, $city, $state, $pincode, $total_amount);
        $stmt->execute();
        
        $order_id = $conn->insert_id;

        // Check if order_items table has the required columns
        $check_order_items = $conn->query("DESCRIBE order_items");
        $order_items_columns = [];
        while ($row = $check_order_items->fetch_assoc()) {
            $order_items_columns[] = $row['Field'];
        }

        if (in_array('order_id', $order_items_columns) && in_array('product_name', $order_items_columns) && 
            in_array('quantity', $order_items_columns) && in_array('price', $order_items_columns)) {
            
            $sql_items = "INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_items = $conn->prepare($sql_items);
            
            foreach ($_SESSION['cart'] as $item) {
                $stmt_items->bind_param("isid", $order_id, $item['name'], $item['quantity'], $item['price']);
                $stmt_items->execute();
            }
        } else {
            // If order_items table doesn't have the required columns, we'll skip inserting items for now
            error_log("Order items table doesn't have required columns. Order ID: " . $order_id);
        }

        $conn->commit();

        // Set the correct session variable that order_success.php expects
        $_SESSION['last_order_id'] = $order_id;
        $_SESSION['order_success'] = true;

        // Clear the cart
        unset($_SESSION['cart']);

        header('Location: order_success.php');
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        error_log("Order creation error after payment: " . $e->getMessage());
        $_SESSION['error'] = "An error occurred while creating your order. Please contact support.";
        header('Location: payment.php');
        exit();
    }
} else {
    // Payment verification failed
    $_SESSION['error'] = "Payment verification failed. Please try again.";
    header('Location: payment.php');
    exit();
}
?>