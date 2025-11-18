<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db_connect.php';

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Redirect to shop if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: Products1.php");
    exit();
}

// Calculate cart totals
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$discount = 0;
if ($subtotal > 800) {
    $discount = $subtotal * 0.10; // 10% discount
}
$total = $subtotal - $discount;
$free_cupcake_eligible = $subtotal > 1500;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required_fields = ['full_name', 'email', 'phone', 'address', 'city', 'state', 'pincode'];
    foreach ($required_fields as $field) {
        if (empty(trim($_POST[$field]))) {
            $error = "Please fill in all required fields.";
            break;
        }
    }

    if (!$error) {
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phone = trim($_POST['phone']);
        $pincode = trim($_POST['pincode']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
            $error = "Phone number must be 10 digits.";
        } elseif (!preg_match("/^[0-9]{6}$/", $pincode)) {
            $error = "Pincode must be 6 digits.";
        }
    }

    if (!$error) {
        // Store shipping info in session
        $_SESSION['shipping_info'] = [
            'full_name' => htmlspecialchars(trim($_POST['full_name'])),
            'email' => $email,
            'phone' => $phone,
            'address' => htmlspecialchars(trim($_POST['address'])),
            'city' => htmlspecialchars(trim($_POST['city'])),
            'state' => htmlspecialchars(trim($_POST['state'])),
            'pincode' => $pincode,
            'total_amount' => $total
        ];
        
        header("Location: payment.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Information - SweetWhisk</title>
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

        .shipping-container {
            max-width: 1200px;
            margin: 2rem auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            padding: 0 2rem;
        }

        .shipping-form, .order-summary {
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 3px rgba(255, 214, 10, 0.2);
            outline: none;
        }

        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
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

        .submit-btn {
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
        .submit-btn:hover {
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 214, 10, 0.4);
        }

        @media (max-width: 992px) {
            .shipping-container {
                grid-template-columns: 1fr;
            }
            .order-summary {
                order: -1;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <div class="shipping-container">
            <div class="shipping-form">
                <h1>Shipping Details</h1>
                <?php if ($error): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="shipping_info.php" method="POST">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Full Address</label>
                        <input type="text" id="address" name="address" value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" value="<?php echo isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pincode">Pincode</label>
                        <input type="text" id="pincode" name="pincode" value="<?php echo isset($_POST['pincode']) ? htmlspecialchars($_POST['pincode']) : ''; ?>" required>
                    </div>
                    <button type="submit" class="submit-btn">Proceed to Payment</button>
                </form>
            </div>
            <div class="order-summary">
                <h2>Order Summary</h2>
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
                        <span>₹<?php echo number_format($subtotal, 2); ?></span>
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
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html> 