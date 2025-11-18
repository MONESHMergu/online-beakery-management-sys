<?php
session_start();
require_once 'config/razorpay_config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['razorpay_order_id']) || !isset($_SESSION['order_data'])) {
    error_log("Razorpay checkout: Missing order data in session");
    header('Location: Sw_order.php');
    exit();
}

$razorpay_order_id = $_SESSION['razorpay_order_id'];
$order_data = $_SESSION['order_data'];
$total_amount = $order_data['total_amount'];

// Log the checkout process
error_log("Razorpay checkout: razorpay_order_id=" . $razorpay_order_id . ", amount=" . $total_amount);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - SweetWhisk</title>
    <style>
        :root {
            --primary-pink: #ffd6e0;
            --brand-pink: #c2185b;
        }
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, var(--primary-pink) 0%, #ffe082 100%);
        }
        .checkout-container {
            background: white;
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(255, 182, 193, 0.2);
            text-align: center;
        }
        .loading h2 {
            font-family: 'Lobster', cursive;
            color: var(--brand-pink);
            font-size: 2rem;
        }
        .loading p {
            color: #4e2a3a;
        }
        .error {
            color: #c2185b;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="loading">
            <h2>Processing Payment...</h2>
            <p>Please wait while we redirect you to the payment gateway.</p>
        </div>
        
        <div id="error-message" class="error" style="display: none;"></div>
        
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script>
            var options = {
                "key": "<?php echo $razorpay_key_id; ?>",
                "amount": "<?php echo $total_amount * 100; ?>",
                "currency": "INR",
                "name": "SweetWhisk",
                "description": "Your Delicious Order",
                "image": "https://example.com/your_logo.jpg", // Optional: Add your logo URL here
                "order_id": "<?php echo $razorpay_order_id; ?>",
                "handler": function (response){
                    window.location.href = `payment_callback.php?payment_id=${response.razorpay_payment_id}&order_id=${response.razorpay_order_id}&signature=${response.razorpay_signature}`;
                },
                "prefill": {
                    "name": "<?php echo addslashes($order_data['full_name']); ?>",
                    "email": "<?php echo addslashes($order_data['email']); ?>",
                    "contact": "<?php echo addslashes($order_data['phone']); ?>"
                },
                "notes": {
                    "address": "<?php echo addslashes($order_data['address']); ?>"
                },
                "theme": {
                    "color": "#c2185b"
                },
                "modal": {
                    "ondismiss": function() {
                        document.getElementById('error-message').style.display = 'block';
                        document.getElementById('error-message').innerHTML = 'Payment was cancelled. <a href="order_confirmation.php">Go Back</a>';
                    }
                }
            };
            
            try {
                var rzp1 = new Razorpay(options);
                rzp1.on('payment.failed', function (response){
                    document.getElementById('error-message').style.display = 'block';
                    document.getElementById('error-message').innerHTML = 'Payment failed: ' + response.error.description + '<br><a href="order_confirmation.php">Try again</a>';
                });
                rzp1.open();
            } catch (error) {
                document.getElementById('error-message').style.display = 'block';
                document.getElementById('error-message').innerHTML = 'Error loading payment gateway. <a href="order_confirmation.php">Try again</a>';
            }
        </script>
    </div>
</body>
</html>