<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in and has an order
if (!isset($_SESSION['user_id']) || !isset($_SESSION['order_id'])) {
    header('Location: cart.php');
    exit();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vigges');

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get order details with shipping information
$stmt = $conn->prepare("SELECT o.*, s.*, u.email as user_email 
                       FROM orders o 
                       JOIN shipping_info s ON o.id = s.order_id 
                       JOIN users u ON o.user_id = u.id 
                       WHERE o.id = ? AND o.user_id = ?");
$stmt->bind_param("ii", $_SESSION['order_id'], $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header('Location: cart.php');
    exit();
}

// Get order items
$stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?");
$stmt->bind_param("i", $_SESSION['order_id']);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary - GreenBasket</title>
    <style>
        :root {
            --primary-color: #4CAF50;
            --success-color: #4CAF50;
            --border-color: #ddd;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .order-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .order-header h1 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .order-status {
            background: #f0f9f0;
            color: var(--success-color);
            padding: 10px 20px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .order-details {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .order-details h2 {
            margin-bottom: 15px;
            color: #333;
        }

        .detail-group {
            margin-bottom: 15px;
        }

        .detail-group label {
            font-weight: bold;
            color: #666;
            display: block;
            margin-bottom: 5px;
        }

        .detail-group span {
            color: #333;
        }

        .order-items {
            margin-top: 30px;
        }

        .order-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 15px;
        }

        .item-details {
            flex-grow: 1;
        }

        .item-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .item-price {
            color: #666;
        }

        .item-quantity {
            color: #666;
            margin-left: 20px;
        }

        .order-total {
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--border-color);
        }

        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }

        .continue-shopping {
            text-align: center;
            margin-top: 30px;
        }

        .btn {
            background: var(--primary-color);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #45a049;
        }

        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }

            .order-item {
                flex-direction: column;
                text-align: center;
            }

            .item-image {
                margin: 0 auto 10px;
            }

            .item-quantity {
                margin: 10px 0 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="order-header">
            <h1>Order Confirmed!</h1>
            <div class="order-status">Order #<?php echo htmlspecialchars($order['id']); ?></div>
        </div>

        <div class="order-details">
            <h2>Order Details</h2>
            <div class="detail-group">
                <label>Order Date</label>
                <span><?php echo date('F j, Y', strtotime($order['created_at'])); ?></span>
            </div>
            <div class="detail-group">
                <label>Payment Method</label>
                <span><?php echo htmlspecialchars($order['payment_method']); ?></span>
            </div>
        </div>

        <div class="order-details">
            <h2>Shipping Information</h2>
            <div class="detail-group">
                <label>Name</label>
                <span><?php echo htmlspecialchars($order['full_name']); ?></span>
            </div>
            <div class="detail-group">
                <label>Email</label>
                <span><?php echo htmlspecialchars($order['email']); ?></span>
            </div>
            <div class="detail-group">
                <label>Phone</label>
                <span><?php echo htmlspecialchars($order['phone']); ?></span>
            </div>
            <div class="detail-group">
                <label>Address</label>
                <span>
                    <?php echo htmlspecialchars($order['address']); ?><br>
                    <?php echo htmlspecialchars($order['city']); ?>, 
                    <?php echo htmlspecialchars($order['state']); ?> - 
                    <?php echo htmlspecialchars($order['pincode']); ?>
                </span>
            </div>
        </div>

        <div class="order-details">
            <h2>Order Items</h2>
            <div class="order-items">
                <?php foreach ($items as $item): ?>
                <div class="order-item">
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                    <div class="item-details">
                        <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div class="item-price">₹<?php echo number_format($item['price'], 2); ?></div>
                    </div>
                    <div class="item-quantity">Qty: <?php echo $item['quantity']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="order-total">
                <div class="total-amount">
                    Total: ₹<?php echo number_format($order['total_amount'], 2); ?>
                </div>
            </div>
        </div>

        <div class="continue-shopping">
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>
    </div>
</body>
</html> 