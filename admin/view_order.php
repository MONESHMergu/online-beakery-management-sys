<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid order ID.";
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];

// Fetch order details along with user info
$order_sql = "
    SELECT o.*, u.username 
    FROM sw_orders o 
    LEFT JOIN sw_users u ON o.user_id = u.id 
    WHERE o.id = ?
";
$stmt = $conn->prepare($order_sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    $_SESSION['error_message'] = "Order not found.";
    header("Location: orders.php");
    exit();
}

// Fetch order items
$items_sql = "
    SELECT oi.*, p.name as product_name, p.image as product_image
    FROM sw_order_items oi
    JOIN sw_products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
";
$stmt_items = $conn->prepare($items_sql);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Order Details: #<?php echo htmlspecialchars($order['order_number']); ?></h1>
                <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Order Summary</h2>
                </div>
                <div class="card-body">
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></p>
                    <p><strong>Shipping Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address'] . ', ' . $order['city'] . ', ' . $order['state'] . ' - ' . $order['pincode']); ?></p>
                    <hr>
                    <p><strong>Order Date:</strong> <?php echo date("M d, Y, g:i A", strtotime($order['created_at'])); ?></p>
                    <p><strong>Total Amount:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                    <p><strong>Status:</strong> <span class="status <?php echo strtolower(htmlspecialchars($order['order_status'])); ?>"><?php echo htmlspecialchars($order['order_status']); ?></span></p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Products Ordered</h2>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $items_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <img src="../images/products/<?php echo htmlspecialchars($item['product_image'] ?? 'default.png'); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-thumbnail" style="vertical-align: middle; margin-right: 10px;">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 