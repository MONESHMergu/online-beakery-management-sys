<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'config/razorpay_config.php';

use Razorpay\Api\Api;

if (!isset($_SESSION['order_id']) || !isset($_SESSION['order_data'])) {
    // Redirect if essential data is missing
    header('Location: Sw_order.php');
    exit();
}

$order_data = $_SESSION['order_data'];
$total_amount = $order_data['total_amount'];
$order_id_internal = $_SESSION['order_id'];

// Initialize Razorpay API
$api = new Api($razorpay_key_id, $razorpay_key_secret);

// Create a Razorpay Order
$orderData = [
    'receipt'         => 'rcpt_' . $order_id_internal,
    'amount'          => $total_amount * 100, // Amount in paise
    'currency'        => 'INR',
    'payment_capture' => 1 // Auto capture
];

try {
    $razorpayOrder = $api->order->create($orderData);
    $_SESSION['razorpay_order_id'] = $razorpayOrder['id'];
    
    // Also store our internal order ID to update its status later
    $_SESSION['internal_order_id'] = $order_id_internal;

    // Redirect to the checkout page
    header('Location: razorpay_checkout.php');
    exit();
} catch (Exception $e) {
    // Handle error
    $_SESSION['error_message'] = 'Razorpay Error: ' . $e->getMessage();
    header('Location: order_confirmation.php');
    exit();
}
?>