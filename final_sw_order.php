<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db_connect.php';

// Ensure user is logged in and has just placed an order
if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_order_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = $_SESSION['last_order_id'];

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM sw_orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();

// Fetch order items
$stmt_items = $conn->prepare("SELECT * FROM sw_order_items WHERE order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
$items = [];
$subtotal = 0;
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
    if ($row['product_id'] != 0) { // Don't add price of free items to subtotal
        $subtotal += $row['item_total'];
    }
}

// Unset the last order ID to prevent refresh issues
unset($_SESSION['last_order_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - SweetWhisk</title>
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
            --success-green: #4CAF50;
        }
        body {
            font-family: 'Nunito', 'Quicksand', 'Poppins', sans-serif;
            background: linear-gradient(120deg, var(--primary-pink) 60%, var(--primary-gold) 100%);
            color: var(--text-dark);
            margin: 0;
            padding: 8rem 2rem 2rem;
        }
        .confirmation-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--primary-white);
            border-radius: 22px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        .confirmation-header i {
            font-size: 5rem;
            color: var(--success-green);
        }
        .confirmation-header h1 {
            color: var(--success-green);
            margin: 1rem 0;
        }
        .order-details {
            text-align: left;
            margin-top: 2rem;
            border-top: 1px solid #eee;
            padding-top: 2rem;
        }
        .order-details h3 {
            color: #c2185b;
            border-bottom: 2px solid var(--primary-pink);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .order-items table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .order-items th, .order-items td {
            padding: 0.8rem;
            border-bottom: 1px solid #eee;
        }
        .order-items th {
            background-color: var(--primary-cream);
        }
        .order-total {
            margin-top: 2rem;
            text-align: right;
        }
        .btn {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            border: none;
            padding: 1rem 2rem;
            border-radius: 30px;
            font-size: 1.1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 2rem;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <div class="confirmation-container">
            <?php if ($order): ?>
            <div class="confirmation-header">
                <i class="fas fa-check-circle"></i>
                <h1>Thank You For Your Order!</h1>
                <p>Your order #<?php echo htmlspecialchars($order['id']); ?> has been placed successfully.</p>
            </div>

            <div class="order-details">
                <h3>Shipping Information</h3>
                <div class="detail-grid">
                    <div><strong>Name:</strong> <?php echo htmlspecialchars($order['name']); ?></div>
                    <div><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></div>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></div>
                    <div><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?>, <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['state']); ?> - <?php echo htmlspecialchars($order['zip']); ?></div>
                </div>

                <div class="order-items">
                    <h3>Your Items</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>₹<?php echo number_format($item['item_total'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="order-total">
                    <p><strong>Subtotal:</strong> ₹<?php echo number_format($subtotal, 2); ?></p>
                    <?php 
                        $discount = $subtotal > 800 ? $subtotal * 0.10 : 0;
                        if ($discount > 0) {
                            echo '<p style="color: var(--success-green);"><strong>Discount:</strong> - ₹' . number_format($discount, 2) . '</p>';
                        }
                    ?>
                    <h3 style="color:#c2185b"><strong>Grand Total:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></h3>
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                </div>
            </div>
            
            <a href="Products1.php" class="btn">Continue Shopping</a>
            <?php else: ?>
            <div class="confirmation-header">
                <i class="fas fa-exclamation-triangle" style="color: #f44336;"></i>
                <h1 style="color: #f44336;">Order Not Found</h1>
                <p>We're sorry, but we couldn't find the details for your order. Please contact support if you believe this is an error.</p>
                <a href="home.php" class="btn">Back to Home</a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html> 