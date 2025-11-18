<?php
session_start();
require_once 'db_connect.php';

// Redirect if user isn't logged in or no order data is in the session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['order_data'])) {
    header('Location: Sw_order.php');
    exit();
}

$order_data = $_SESSION['order_data'];
$user_id = $order_data['user_id'];
$full_name = $order_data['full_name'];
$email = $order_data['email'];
$phone = $order_data['phone'];
$address = $order_data['address'];
$city = $order_data['city'];
$state = $order_data['state'];
$pincode = $order_data['pincode'];
$cart_items = $order_data['cart'];
$subtotal = $order_data['subtotal'];
$discount = $order_data['discount'];
$total_amount = $order_data['total_amount'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Your Order - SweetWhisk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-pink: #ffd6e0;
            --primary-gold: #ffe082;
            --primary-cream: #fff8f0;
            --primary-white: #fff;
            --text-dark: #4e2a3a;
            --brand-pink: #c2185b;
            --border-radius: 18px;
            --shadow: 0 8px 32px rgba(255, 182, 193, 0.15);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-pink) 0%, var(--primary-gold) 100%);
            color: var(--text-dark);
            margin: 0;
            padding: 2rem 1rem;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2.5rem 3rem;
            margin-top: 5rem;
        }
        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .page-header h1 {
            font-family: 'Lobster', cursive;
            font-size: 2.8rem;
            color: var(--brand-pink);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }
        .page-header p {
            font-size: 1.1rem;
            color: #7b5e57;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2.5rem;
        }
        .detail-box {
            background: var(--primary-cream);
            padding: 1.5rem;
            border-radius: 14px;
        }
        .detail-box h3 {
            font-size: 1.2rem;
            color: var(--brand-pink);
            margin-top: 0;
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--primary-pink);
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .detail-box p {
            margin: 0.3rem 0;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        .order-summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }
        .order-summary-table th, .order-summary-table td {
            padding: 0.8rem 1rem;
            text-align: left;
            border-bottom: 1px solid #ffd6e0;
        }
        .order-summary-table th {
            background: #ffe082;
            font-weight: 600;
        }
        .order-summary-table .product-name {
            font-weight: 500;
        }
        .totals-section {
            width: 50%;
            margin-left: auto;
            text-align: right;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            font-size: 1rem;
        }
        .totals-row.grand-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--brand-pink);
            border-top: 2px solid var(--primary-gold);
            margin-top: 0.5rem;
            padding-top: 0.8rem;
        }
        .actions {
            text-align: center;
            margin-top: 3rem;
        }
        .btn {
            padding: 1rem 3rem;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--brand-pink), #e91e63);
            color: var(--primary-white);
            box-shadow: 0 4px 15px rgba(194, 24, 91, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(194, 24, 91, 0.4);
        }
        .btn-secondary {
            background: transparent;
            color: var(--text-dark);
            border: 2px solid var(--primary-pink);
            margin-right: 1rem;
        }
        .btn-secondary:hover {
            background: var(--primary-pink);
        }
        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-check-circle"></i>Confirm Your Order</h1>
            <p>Please review your order details below before placing your order.</p>
        </div>

        <div class="details-grid">
            <div class="detail-box">
                <h3><i class="fas fa-user"></i>Customer Details</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
            </div>
            <div class="detail-box">
                <h3><i class="fas fa-shipping-fast"></i>Shipping Address</h3>
                <p><?php echo htmlspecialchars($address); ?></p>
                <p><?php echo htmlspecialchars($city); ?>, <?php echo htmlspecialchars($state); ?> - <?php echo htmlspecialchars($pincode); ?></p>
            </div>
        </div>

        <h3 style="font-size: 1.5rem; color: var(--brand-pink); margin-bottom: 1rem;">Order Summary</h3>
        <table class="order-summary-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th style="text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td class="product-name"><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td style="text-align: right;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="totals-section">
            <div class="totals-row">
                <span>Subtotal</span>
                <span>₹<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <?php if ($discount > 0): ?>
                <div class="totals-row" style="color: #c2185b;">
                    <span>Discount (10%)</span>
                    <span>-₹<?php echo number_format($discount, 2); ?></span>
                </div>
            <?php endif; ?>
            <div class="totals-row">
                <span>Shipping</span>
                <span style="color: #4CAF50;">Free</span>
            </div>
            <div class="totals-row grand-total">
                <span>Total</span>
                <span>₹<?php echo number_format($total_amount, 2); ?></span>
            </div>
        </div>

        <div class="actions">
            <a href="Sw_order.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <form action="razorpay_checkout.php" method="POST" style="display:inline;">
                <button type="razorpay_checkout.php" class="btn btn-primary">Place Order <i class="fas fa-arrow-right"></i></button>
            </form>
        </div>
    </div>
</body>
</html> 