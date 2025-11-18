<?php
session_start();

// Retrieve shipping info and payment method from session
$shipping_info = isset($_SESSION['shipping_info']) ? $_SESSION['shipping_info'] : [];
$payment_method = isset($_SESSION['payment_method']) ? $_SESSION['payment_method'] : '';

// Map payment method for display
$payment_method_display = '';
if ($payment_method === 'cod') {
    $payment_method_display = 'Cash on Delivery';
} elseif ($payment_method === 'online') {
    // Try to get sub-method if available
    $online_method = isset($_POST['online_method']) ? $_POST['online_method'] : (isset($_SESSION['online_method']) ? $_SESSION['online_method'] : '');
    if ($online_method === 'phonepe') {
        $payment_method_display = 'PhonePe (Online)';
    } elseif ($online_method === 'upi') {
        $payment_method_display = 'UPI (Online)';
    } else {
        $payment_method_display = 'Online Payment';
    }
} else {
    $payment_method_display = 'Not specified';
}

$order_number = isset($shipping_info['order_number']) ? $shipping_info['order_number'] : '';

// Calculate cart totals for display (if cart exists)
$subtotal = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
}
$shipping_cost = 0;
$total = $subtotal + $shipping_cost;
$total_amount = $total;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - GreenBasket</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3ecfa 0%, #f5f7fa 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
        }
        .convey-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.10), 0 1.5px 4px rgba(44, 62, 80, 0.04);
            padding: 2.5rem 2rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .success-icon {
            font-size: 3.5rem;
            color: #43a047;
            margin-bottom: 1.2rem;
        }
        .convey-title {
            font-size: 2rem;
            font-weight: 700;
            color: #357abd;
            margin-bottom: 0.7rem;
        }
        .convey-message {
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 2rem;
        }
        .order-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: left;
        }
        .order-info h3 {
            font-size: 1.15rem;
            color: #357abd;
            margin-bottom: 1rem;
        }
        .order-info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .order-info-list li {
            margin-bottom: 0.7rem;
            font-size: 1rem;
            color: #2c3e50;
        }
        .order-info-list li strong {
            color: #666;
            min-width: 120px;
            display: inline-block;
        }
        .convey-buttons {
            display: flex;
            gap: 1.2rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .convey-btn {
            padding: 1rem 2rem;
            background: linear-gradient(90deg, #43a047 60%, #66bb6a 100%);
            color: #fff;
            border-radius: 30px;
            font-size: 1.08rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(67, 160, 71, 0.08);
            border: none;
            transition: background 0.2s, box-shadow 0.2s, transform 0.2s;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            justify-content: center;
        }
        .convey-btn:hover {
            background: linear-gradient(90deg, #388E3C 60%, #43a047 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.15);
        }
    </style>
</head>
<body>
    <div class="convey-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="convey-title">Order Confirmed!</div>
        <div class="convey-message">
            Thank you for your order.<br>
            Your shipping information and payment method have been saved.<br>
            <strong>Order Number:</strong> <?php echo htmlspecialchars($order_number); ?>
        </div>
        <div class="order-info">
            <h3>Shipping & Payment Details</h3>
            <ul class="order-info-list">
                <li><strong>Name:</strong> <?php echo htmlspecialchars($shipping_info['full_name'] ?? ''); ?></li>
                <li><strong>Email:</strong> <?php echo htmlspecialchars($shipping_info['email'] ?? ''); ?></li>
                <li><strong>Phone:</strong> <?php echo htmlspecialchars($shipping_info['phone'] ?? ''); ?></li>
                <li><strong>Address:</strong> <?php echo htmlspecialchars($shipping_info['address'] ?? ''); ?></li>
                <li><strong>City:</strong> <?php echo htmlspecialchars($shipping_info['city'] ?? ''); ?></li>
                <li><strong>State:</strong> <?php echo htmlspecialchars($shipping_info['state'] ?? ''); ?></li>
                <li><strong>PIN Code:</strong> <?php echo htmlspecialchars($shipping_info['pincode'] ?? ''); ?></li>
                <li><strong>Payment Method:</strong> <?php echo htmlspecialchars($payment_method_display); ?></li>
                <li><strong>Total Amount:</strong> ₹<?php echo htmlspecialchars(number_format($total_amount, 2)); ?></li>
            </ul>
        </div>
        <div class="convey-buttons">
            <a href="order.php" class="convey-btn"><i class="fas fa-file-invoice"></i> View Order Summary</a>
            <a href="Products1.php" class="convey-btn"><i class="fas fa-shopping-basket"></i> Continue Shopping</a>
        </div>
        <div style="text-align: center; margin-top: 1.5rem;">
            <button onclick="window.print()" class="convey-btn"><i class="fas fa-print"></i> Print Receipt</button>
        </div>
    </div>
</body>
</html>
