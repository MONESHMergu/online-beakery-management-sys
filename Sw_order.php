<?php
session_start();

// Database connection
require_once 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart1.php');
    exit();
}

// --- CALCULATION LOGIC ---
$subtotal = 0;
$total_items = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $total_items += $item['quantity'];
}

$discount = 0;
if ($subtotal >= 1000) {
    $discount = $subtotal * 0.10; // 10% discount
}

$shipping_cost = 0; // Assuming free shipping for now
$total = $subtotal - $discount + $shipping_cost;
// --- END CALCULATION LOGIC ---

// Initialize variables
$error = '';
$success = '';
$order_id = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate required fields
        $required_fields = ['full_name', 'email', 'phone', 'address', 'city', 'state', 'pincode'];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                throw new Exception("Please fill in all required fields.");
            }
        }

        // Get form data
        $user_id = $_SESSION['user_id'];
        $full_name = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        $city = trim($_POST['city']);
        $state = trim($_POST['state']);
        $pincode = trim($_POST['pincode']);

        // Store order data in session
        $_SESSION['order_data'] = [
            'user_id' => $user_id,
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'pincode' => $pincode,
            'cart' => $_SESSION['cart'],
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $total
        ];

        // Redirect to order confirmation page
        header("Location: order_confirmation.php");
        exit();

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Calculate cart totals for display
$total_amount = $total;

// Add the new condition to check the cart total
$cart_total = $total_amount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Details - SweetWhisk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-pink: #ffd6e0;
            --primary-gold: #ffe082;
            --primary-cream: #fff8f0;
            --primary-white: #fff;
            --highlight-gold: #ffd54f;
            --text-dark: #4e2a3a;
            --text-light: #fff;
            --border-radius: 22px;
            --shadow: 0 8px 32px rgba(255, 182, 193, 0.13);
            --shadow-lg: 0 15px 35px rgba(255, 182, 193, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-gold) 100%);
            min-height: 100vh;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            margin-top: 80px;
        }

        .page-header {
            background: linear-gradient(135deg, #c2185b, #e91e63);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            border-radius: var(--border-radius);
            margin-bottom: 3rem;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .page-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 3rem;
            align-items: start;
        }

        .form-container {
            background: var(--primary-white);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(10px);
        }

        .form-container h2 {
            color: #c2185b;
            font-size: 1.8rem;
            margin-bottom: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .form-container h2 i {
            color: var(--highlight-gold);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.8rem;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
        }

        .form-group label::after {
            content: ' *';
            color: #e91e63;
        }

        .form-group input {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid var(--primary-pink);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--primary-cream);
            color: var(--text-dark);
        }

        .form-group input:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, 0.1);
            outline: none;
            background: var(--primary-white);
            transform: translateY(-2px);
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .btn-container {
            margin-top: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            padding: 0.9rem 2.5rem;
            border-radius: 50px; /* Fully rounded corners */
            font-size: 1rem;
            font-weight: 700; /* Bolder text */
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            display: flex; /* Changed to flex for better icon alignment */
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            text-decoration: none;
            width: 100%;
            border: 2px solid transparent; /* Base border */
        }

        .btn i {
            transition: transform 0.3s ease;
        }

        /* Bold, gradient-filled primary button */
        .btn-primary {
            background: linear-gradient(135deg, #c2185b, #e91e63 80%);
            color: white;
            box-shadow: 0 5px 20px rgba(226, 75, 123, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(226, 75, 123, 0.5);
        }

        .btn-primary:hover i {
            transform: translateX(5px);
        }

        /* Subtle, outlined secondary button */
        .btn-secondary {
            background: transparent;
            color: var(--brand-pink);
            border-color: var(--primary-pink);
        }

        .btn-secondary:hover {
            background: var(--primary-cream);
            border-color: var(--brand-pink);
            color: #b71c1c;
        }

        .order-summary {
            background: var(--primary-white);
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 100px;
        }

        .order-summary h3 {
            color: #c2185b;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .cart-items {
            margin-bottom: 2rem;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--primary-pink);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.3rem;
        }

        .item-quantity {
            color: #666;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: 600;
            color: #c2185b;
        }

        .total-section {
            border-top: 2px solid var(--primary-pink);
            padding-top: 1.5rem;
            margin-top: 1.5rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            font-size: 1rem;
        }

        .total-row.final {
            font-size: 1.2rem;
            font-weight: 700;
            color: #c2185b;
            border-top: 1px solid var(--primary-pink);
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #c62828;
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .container {
                padding: 1rem;
                margin-top: 60px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-shipping-fast"></i> Shipping Details</h1>
            <p>Please provide your delivery information to complete your order</p>
        </div>

        <?php if($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="checkout-container">
            <div class="form-container">
                <h2><i class="fas fa-map-marker-alt"></i> Delivery Information</h2>
                
                <form method="POST" action="process_order.php">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" required 
                                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="pincode">Pincode</label>
                            <input type="text" id="pincode" name="pincode" required 
                                   value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Complete Address</label>
                        <input type="text" id="address" name="address" required 
                               value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" required 
                                   value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="state">State</label>
                            <input type="text" id="state" name="state" required 
                                   value="<?php echo isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>">
                        </div>
                    </div>

                    <div class="btn-container">
                        <button type="submit" class="btn btn-primary">
                            Continue to Payment <i class="fas fa-arrow-right"></i>
                        </button>
                        <a href="cart1.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Cart
                        </a>
                    </div>
                </form>
            </div>

            <div class="order-summary">
                <h3><i class="fas fa-shopping-bag"></i> Order Summary</h3>
                
                <div class="cart-items">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="cart-item">
                            <div class="item-info">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-quantity">Qty: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div class="item-price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="total-section">
                    <div class="total-row">
                        <span>Subtotal (<?php echo $total_items; ?> items)</span>
                        <span>₹<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                        <div class="total-row" style="color: #c2185b;">
                            <span>Discount (10%)</span>
                            <span>-₹<?php echo number_format($discount, 2); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="total-row">
                        <span>Shipping</span>
                        <span style="color: #4CAF50;">Free</span>
                    </div>
                    <div class="total-row final">
                        <span>Total</span>
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer_new.php'; ?>
</body>
</html> 