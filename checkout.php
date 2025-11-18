<?php
require_once 'config/db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ensure cart is not empty
if (empty($_SESSION['cart'])) {
    header("Location: Products1.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$discount = 0;
if ($total > 800) {
    $discount = $total * 0.10; // 10% discount
}
$grand_total = $total - $discount;
$free_cupcake_eligible = $total > 1500;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store shipping info in session to pass to the next page
    $_SESSION['shipping_info'] = [
        'fullname' => $_POST['fullname'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address'],
        'city' => $_POST['city'],
        'state' => $_POST['state'],
        'zip' => $_POST['zip'],
        'payment_method' => $_POST['payment_method']
    ];

    if ($_POST['payment_method'] === 'Razorpay') {
        header("Location: razorpay_checkout.php");
    } else {
        header("Location: process_order.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - SweetWhisk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
        }

        body {
            font-family: 'Nunito', 'Quicksand', 'Poppins', sans-serif;
            background: linear-gradient(120deg, var(--primary-pink) 60%, var(--primary-gold) 100%);
            color: var(--text-dark);
            margin: 0;
            padding-top: 6rem;
        }

        .checkout-container {
            max-width: 1200px;
            margin: 2rem auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            padding: 0 2rem;
        }

        .checkout-form, .order-summary {
            background: var(--primary-white);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        h1, h2 {
            color: #c2185b;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-section {
            margin-bottom: 2.5rem;
        }
        
        .form-section h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
            border-bottom: 2px solid var(--primary-pink);
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-group .input-wrapper {
            position: relative;
        }

        .form-group .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #d1c4e9;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            box-sizing: border-box;
        }
        
        .payment-options .option {
            background: var(--primary-cream);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        .payment-options .option input {
           margin-right: 1rem;
        }

        .order-summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .order-summary-item:last-child {
            border-bottom: none;
        }
        .order-summary-item img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            margin-right: 1rem;
        }
        .item-info {
            flex-grow: 1;
        }
        .item-info span {
            display: block;
            font-size: 0.9rem;
            color: #666;
        }

        .summary-total {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #c2185b;
        }
        .summary-total div {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        .summary-total .grand-total {
            font-weight: 700;
            font-size: 1.5rem;
            color: #c2185b;
        }

        .place-order-btn {
            width: 100%;
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            border: none;
            padding: 1rem;
            border-radius: 30px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        .place-order-btn:hover {
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 214, 10, 0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .back-link:hover {
            color: #c2185b;
        }

        @media (max-width: 992px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
            .order-summary {
                order: -1; /* Move summary to top on smaller screens */
            }
        }

    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <div class="checkout-container">
            <div class="checkout-form">
                <h1><i class="fas fa-shopping-cart" style="margin-right: 1rem;"></i>Checkout</h1>
                <form action="checkout.php" method="POST">
                    <div class="form-section">
                        <h3><i class="fas fa-truck"></i>Shipping Information</h3>
                        <div class="form-group">
                            <label for="fullname">Full Name</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="fullname" name="fullname" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <div class="input-wrapper">
                                <i class="fas fa-map-marker-alt input-icon"></i>
                                <input type="text" id="address" name="address" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <div class="input-wrapper">
                                <i class="fas fa-city input-icon"></i>
                                <input type="text" id="city" name="city" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="state">State</label>
                             <div class="input-wrapper">
                                <i class="fas fa-flag-usa input-icon"></i>
                                <input type="text" id="state" name="state" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="zip">ZIP Code</label>
                            <div class="input-wrapper">
                                <i class="fas fa-hashtag input-icon"></i>
                                <input type="text" id="zip" name="zip" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3><i class="fas fa-credit-card"></i>Payment Method</h3>
                        <div class="payment-options">
                            <div class="option">
                                <input type="radio" id="cod" name="payment_method" value="COD" checked>
                                <label for="cod"><i class="fas fa-wallet" style="margin-right: 0.5rem;"></i>Cash on Delivery</label>
                            </div>
                            <div class="option">
                                <input type="radio" id="razorpay" name="payment_method" value="Razorpay">
                                <label for="razorpay"><i class="fas fa-bolt" style="margin-right: 0.5rem;"></i>Pay with Razorpay</label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="place-order-btn"><i class="fas fa-lock" style="margin-right: 0.5rem;"></i>Place Order</button>
                </form>
                <a href="cart1.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Cart</a>
            </div>
            <div class="order-summary">
                <h2><i class="fas fa-receipt" style="margin-right: 1rem;"></i>Your Order</h2>
                <div class="order-summary-items">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="order-summary-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="">
                        <div class="item-info">
                            <?php echo htmlspecialchars($item['name']); ?>
                            <span>Qty: <?php echo htmlspecialchars($item['quantity']); ?></span>
                        </div>
                        <div class="item-price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                    <?php if ($free_cupcake_eligible): ?>
                    <div class="order-summary-item" style="background: #e8f5e9; padding: 0.5rem; border-radius: 8px;">
                        <img src="images/Vanilla Cupcake.JPG" alt="Free Cupcake">
                        <div class="item-info">
                            FREE Vanilla Cupcake
                            <span>Congratulations!</span>
                        </div>
                        <div class="item-price">₹0.00</div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="summary-total">
                    <div>
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                    <div>
                        <span>Discount (10%)</span>
                        <span style="color: #388e3c;">- ₹<?php echo number_format($discount, 2); ?></span>
                    </div>
                    <?php endif; ?>
                    <div>
                        <span>Shipping</span>
                        <span>FREE</span>
                    </div>
                    <div class="grand-total">
                        <span>Total</span>
                        <span>₹<?php echo number_format($grand_total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer_new.php'; ?>
</body>
</html> 