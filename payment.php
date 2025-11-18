<?php
session_start();

// Calculate cart totals for display (if cart exists)
$subtotal = 0;
$total_items = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
        $total_items += $item['quantity'];
    }
}
$shipping_cost = 0;
$total = $subtotal + $shipping_cost;
$total_amount = $total;

// Check if shipping info exists in session
if (!isset($_SESSION['shipping_info'])) {
    header("Location: shipping_info.php");
    exit();
}

$shipping_info = $_SESSION['shipping_info'];
$order_number = $shipping_info['order_number'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    $online_method = $_POST['online_method'] ?? '';
    
    if ($payment_method) {
        $_SESSION['payment_method'] = $payment_method;
        
        // If online payment is selected, also store the online method
        if ($payment_method === 'online') {
            if (empty($online_method)) {
                $_SESSION['error'] = "Please select an online payment method.";
                header("Location: payment.php");
                exit();
            }
            $_SESSION['online_method'] = $online_method;
        }
        
        // Store the order details in session
        $_SESSION['order_details'] = [
            'email' => $shipping_info['email'],
            'phone' => $shipping_info['phone'],
            'address' => $shipping_info['address'],
            'pincode' => $shipping_info['pincode'],
            'payment_method' => $payment_method,
            'total_amount' => $total_amount,
            'order_status' => 'Pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Redirect based on payment method
        if ($payment_method === 'online') {
            header("Location: initiate_payment.php");
        } else {
            header("Location: process_order.php");
        }
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Method - GreenBasket</title>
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
        .payment-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.10), 0 1.5px 4px rgba(44, 62, 80, 0.04);
            padding: 2.5rem 2rem;
            max-width: 500px;
            width: 100%;
        }
        .payment-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .payment-icon {
            font-size: 3rem;
            color: #4a90e2;
            margin-bottom: 1rem;
        }
        .payment-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #357abd;
            margin-bottom: 0.5rem;
        }
        .order-number {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 2rem;
        }
        .total-amount {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        .amount-label {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 0.5rem;
        }
        .amount-value {
            font-size: 2rem;
            font-weight: 700;
            color: #4a90e2;
        }
        .payment-options {
            margin-bottom: 2rem;
        }
        .payment-option {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-option:hover {
            border-color: #4a90e2;
            background: #f8f9fa;
        }
        .payment-option.selected {
            border-color: #4a90e2;
            background: #e3ecfa;
        }
        .payment-option input[type="radio"] {
            margin-right: 1rem;
            width: 20px;
            height: 20px;
            accent-color: #4a90e2;
        }
        .payment-option-icon {
            font-size: 1.5rem;
            color: #4a90e2;
            margin-right: 1rem;
            width: 30px;
            text-align: center;
        }
        .payment-option-label {
            font-size: 1.1rem;
            font-weight: 500;
            color: #2c3e50;
        }
        .continue-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, #4a90e2 0%, #357abd 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .continue-btn:hover {
            background: linear-gradient(90deg, #357abd 0%, #4a90e2 100%);
            transform: translateY(-2px);
        }
        .continue-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        @media (max-width: 600px) {
            .payment-container {
                padding: 1.5rem 1rem;
            }
            .amount-value {
                font-size: 1.8rem;
            }
        }
        .shipping-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .shipping-info h3 {
            font-size: 1.2rem;
            color: #357abd;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .shipping-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .shipping-detail {
            font-size: 0.95rem;
            color: #2c3e50;
        }
        .shipping-detail strong {
            color: #666;
            display: block;
            margin-bottom: 0.2rem;
        }
        @media (max-width: 600px) {
            .shipping-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <div class="payment-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h1 class="payment-title">Select Payment Method</h1>
            <div class="order-number">
                Order #<?php echo $order_number; ?>
            </div>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
        <div style="background: #ffebee; color: #c62828; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #c62828;">
            <?php echo htmlspecialchars($_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="shipping-info">
            <h3><i class="fas fa-shipping-fast"></i> Shipping Information</h3>
            <div class="shipping-details">
                <div class="shipping-detail">
                    <strong>Name</strong>
                    <?php echo htmlspecialchars($shipping_info['full_name']); ?>
                </div>
                <div class="shipping-detail">
                    <strong>Email</strong>
                    <?php echo htmlspecialchars($shipping_info['email']); ?>
                </div>
                <div class="shipping-detail">
                    <strong>Phone</strong>
                    <?php echo htmlspecialchars($shipping_info['phone']); ?>
                </div>
                <div class="shipping-detail">
                    <strong>Address</strong>
                    <?php echo htmlspecialchars($shipping_info['address']); ?>
                </div>
                <div class="shipping-detail">
                    <strong>City</strong>
                    <?php echo isset($shipping_info['city']) ? htmlspecialchars($shipping_info['city']) : '-'; ?>
                </div>
                <div class="shipping-detail">
                    <strong>State</strong>
                    <?php echo isset($shipping_info['state']) ? htmlspecialchars($shipping_info['state']) : '-'; ?>
                </div>
                <div class="shipping-detail">
                    <strong>PIN Code</strong>
                    <?php echo htmlspecialchars($shipping_info['pincode']); ?>
                </div>
            </div>
        </div>

        <div class="total-amount">
            <div class="amount-label">Total Amount to Pay</div>
            <div class="amount-value">₹<?php echo number_format($total_amount, 2); ?></div>
        </div>

        <div style="text-align:center; margin-bottom: 1.5rem;">
            <span style="font-size:1.08rem; color:#357abd; font-weight:500; margin-right:1rem;">Pay Online with:</span>
            <img src="https://upload.wikimedia.org/wikipedia/commons/f/f0/PhonePe_Logo.png" alt="PhonePe" style="height:36px; margin-right:1rem; vertical-align:middle; border-radius:6px; box-shadow:0 1px 4px rgba(44,62,80,0.08);">
            <img src="https://seeklogo.com/images/U/upi-logo-8F4080C5B2-seeklogo.com.png" alt="UPI" style="height:36px; vertical-align:middle; border-radius:6px; box-shadow:0 1px 4px rgba(44,62,80,0.08);">
        </div>
        <form method="POST" action="" id="paymentForm">
            <div class="payment-options">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="cod" required>
                    <i class="fas fa-money-bill-wave payment-option-icon"></i>
                    <span class="payment-option-label">Cash on Delivery</span>
                </label>
                <label class="payment-option" id="payOnlineOption">
                    <input type="radio" name="payment_method" value="online" required>
                    <i class="fas fa-credit-card payment-option-icon"></i>
                    <span class="payment-option-label">Pay Online</span>
                </label>
            </div>
            <!-- Online payment sub-options -->
            <div id="onlineSubOptions" style="display:none; margin-bottom:2rem;">
                <div style="display:flex; flex-direction:column; gap:1.2rem;">
                    <label style="display:flex;align-items:center;gap:0.7rem;cursor:pointer;">
                        <input type="radio" name="online_method" value="phonepe" style="margin-right:0.7rem;">
                        <i class="fas fa-mobile-alt" style="color:#4a90e2;font-size:1.3rem;"></i>
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/f0/PhonePe_Logo.png" alt="PhonePe Logo" style="width:32px;height:32px;border-radius:6px;box-shadow:0 1px 4px rgba(44,62,80,0.08);object-fit:contain;background:#fff;">
                        <span style="font-size:1.08rem;font-weight:500;color:#2c3e50;">PhonePe</span>
                    </label>
                    <label style="display:flex;align-items:center;gap:0.7rem;cursor:pointer;">
                        <input type="radio" name="online_method" value="upi" style="margin-right:0.7rem;">
                        <i class="fas fa-university" style="color:#4a90e2;font-size:1.3rem;"></i>
                        <img src="C:\xampp1\htdocs\vigges (6)\vigges\images\UPI.webp" alt="UPI Logo" style="width:32px;height:32px;border-radius:6px;box-shadow:0 1px 4px rgba(44,62,80,0.08);object-fit:contain;background:#fff;">
                        <span style="font-size:1.08rem;font-weight:500;color:#2c3e50;">UPI</span>
                    </label>
                    <!-- QR Scanner Option -->
                    <div id="qrScannerOption" style="display:none;align-items:center;gap:1rem;flex-direction:column;justify-content:center;text-align:center;">
                        <img src="phonepe-qr.JPG" alt="Scan to Pay UPI" style="width:180px;height:180px;margin:0 auto 0.5rem auto;">
                        <div style="font-size:1rem;color:#357abd;font-weight:500;">Scan this QR with any UPI app</div>
                    </div>
                </div>
            </div>
            <button type="submit" class="continue-btn" id="continueBtn" disabled>
                <i class="fas fa-arrow-right"></i>
                Continue
            </button>
        </form>
    </div>

    <script>
        // Enable/disable continue button based on payment method selection
        const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
        const continueBtn = document.getElementById('continueBtn');

        function updateContinueBtn() {
            const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
            if (!selectedPayment) {
                continueBtn.disabled = true;
                return;
            }
            if (selectedPayment.value === 'online') {
                const selectedOnline = document.querySelector('input[name="online_method"]:checked');
                continueBtn.disabled = !selectedOnline;
            } else {
                continueBtn.disabled = false;
            }
        }

        paymentOptions.forEach(option => {
            option.addEventListener('change', updateContinueBtn);
        });

        document.addEventListener('change', function(e) {
            if (e.target.name === 'online_method') {
                updateContinueBtn();
            }
        });

        // On page load, ensure correct state
        updateContinueBtn();

        // Add selected class to payment option when selected
        paymentOptions.forEach(option => {
            option.addEventListener('change', function() {
                const parent = this.closest('.payment-option');
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                parent.classList.add('selected');
            });
        });

        const payOnlineRadio = document.querySelector('input[name="payment_method"][value="online"]');
        const codRadio = document.querySelector('input[name="payment_method"][value="cod"]');
        const onlineSubOptions = document.getElementById('onlineSubOptions');
        const onlineMethodRadios = () => document.querySelectorAll('input[name="online_method"]');
        const qrScannerOption = document.getElementById('qrScannerOption');

        function updateOnlineOptions() {
            if (payOnlineRadio.checked) {
                onlineSubOptions.style.display = 'block';
                continueBtn.disabled = !document.querySelector('input[name="online_method"]:checked');
            } else {
                onlineSubOptions.style.display = 'none';
                qrScannerOption.style.display = 'none';
            }
        }

        payOnlineRadio.addEventListener('change', updateOnlineOptions);
        codRadio.addEventListener('change', updateOnlineOptions);

        // Listen for changes on online_method radios
        function handleOnlineMethodChange() {
            const selected = document.querySelector('input[name="online_method"]:checked');
            if (selected && payOnlineRadio.checked) {
                continueBtn.disabled = false;
                if (selected.value === 'upi') {
                    qrScannerOption.style.display = 'flex';
                } else {
                    qrScannerOption.style.display = 'none';
                }
            } else {
                continueBtn.disabled = !document.querySelector('input[name="payment_method"]:checked');
                qrScannerOption.style.display = 'none';
            }
        }

        document.addEventListener('change', function(e) {
            if (e.target.name === 'payment_method') {
                updateOnlineOptions();
            }
            if (e.target.name === 'online_method') {
                handleOnlineMethodChange();
            }
        });

        // On page load, ensure correct state
        updateOnlineOptions();
    </script>
</body>
</html> 