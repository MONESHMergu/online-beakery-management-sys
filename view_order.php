<?php
session_start();
require_once 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get order number from GET
$order_number = isset($_GET['id']) ? $_GET['id'] : '';
$error_message = '';
$order = null;
$products = [];

if (!$order_number) {
    $error_message = 'Order number is required. Please provide a valid order number in the URL.';
} else {
    // Fetch order details
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_number = ? LIMIT 1");
    $stmt->bind_param("s", $order_number);
    $stmt->execute();
    $order_result = $stmt->get_result();
    $order = $order_result->fetch_assoc();
    $stmt->close();

    if (!$order) {
        $error_message = 'Order not found.';
    } else {
        // Fetch products for this order only if order exists
        $stmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->bind_param("i", $order['id']);
        $stmt->execute();
        $products_result = $stmt->get_result();
        while ($row = $products_result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order_id'])) {
    $delete_id = intval($_POST['delete_order_id']);
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    // Optionally, delete related order_items
    $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    // Redirect to avoid resubmission
    header("Location: orders.php");
    exit();
}

function formatPayment($pm) {
    $pm = strtolower($pm);
    if ($pm === 'cod' || $pm === 'cash on delivery') return 'Cash on Delivery';
    if ($pm === 'phonepe' || $pm === 'phonepe gateway') return 'PhonePe Gateway';
    if ($pm === 'upi') return 'UPI';
    if ($pm === 'card') return 'Card Payment';
    if ($pm === 'netbanking') return 'Net Banking';
    return htmlspecialchars($pm);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order - GreenBasket Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #357abd;
            --text-color: #333;
            --text-light: #666;
            --bg-color: #f5f7fa;
            --sidebar-width: 250px;
            --header-height: 60px;
        }
        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 100% 0%, rgba(74, 144, 226, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 0% 100%, rgba(74, 144, 226, 0.05) 0%, transparent 50%);
        }
        .layout-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #fff 60%, #e3ecfa 100%);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 16px rgba(74,144,226,0.07);
            z-index: 100;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            padding: 2rem 1.5rem 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid #f0f0f0;
            background: #fff;
            color: #222;
        }
        .sidebar-logo {
            font-size: 2rem;
            color: #4a90e2;
        }
        .sidebar-logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #222;
            letter-spacing: 0.5px;
        }
        .nav-menu {
            padding: 1.5rem 0 0 0;
            flex: 1;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.9rem 2rem;
            color: #666;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 8px 0 0 8px;
            margin-bottom: 0.2rem;
            transition: background 0.2s, color 0.2s;
        }
        .nav-item.active, .nav-item:hover {
            background: linear-gradient(90deg, #e3ecfa 0%, #f5faff 100%);
            color: #357abd;
        }
        .nav-item i {
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
            background: none;
        }
        .order-details-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(44,62,80,0.10);
            padding: 2.5rem 2rem;
            max-width: 700px;
            margin: 2.5rem auto;
        }
        .order-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 2rem;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }
        .details-table th, .details-table td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }
        .details-table th {
            background: #f8f9fa;
            font-weight: 700;
            color: #357abd;
            width: 180px;
        }
        .details-table td {
            color: #222;
        }
        .products-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #357abd;
            margin-bottom: 0.7rem;
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
        }
        .products-table th, .products-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #f0f0f0;
        }
        .products-table th {
            background: #e3ecfa;
            font-weight: 600;
            color: #2196f3;
        }
        .products-table td {
            color: #222;
        }
        .orders-container {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 8px 32px rgba(44,62,80,0.13);
            padding: 2.5rem 2rem;
            max-width: 1200px;
            margin: 2.5rem auto;
            transition: box-shadow 0.2s;
            overflow-x: auto;
            box-sizing: border-box;
        }
        .page-title {
            font-size: 2.3rem;
            font-weight: 800;
            color: #1769aa;
            margin-bottom: 2.5rem;
            letter-spacing: 0.5px;
            text-align: left;
            text-shadow: 0 2px 8px rgba(33,150,243,0.07);
        }
        .orders-table {
            width: 100%;
            min-width: 700px;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(74,144,226,0.08);
            margin-bottom: 0;
        }
        .orders-table th, .orders-table td {
            padding: 16px 10px;
            text-align: left;
            font-size: 1.08rem;
        }
        .orders-table th {
            background: #e3ecfa;
            font-weight: 700;
            color: #2196f3;
            border-bottom: 2px solid #e3ecfa;
            position: sticky;
            top: 0;
            z-index: 2;
            box-shadow: 0 2px 8px rgba(33,150,243,0.04);
        }
        .orders-table tbody tr {
            transition: background 0.2s, box-shadow 0.2s;
        }
        .orders-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        .orders-table tbody tr:hover {
            background: #e3ecfa;
            box-shadow: 0 2px 12px rgba(33,150,243,0.07);
        }
        .order-id {
            font-weight: 700;
            color: #1769aa;
            letter-spacing: 0.5px;
        }
        .status-select {
            padding: 8px 14px;
            border-radius: 7px;
            border: 1px solid #b0c4de;
            font-size: 1rem;
            background: #f5f7fa;
            color: #1769aa;
            font-weight: 500;
            outline: none;
            transition: border 0.2s;
        }
        .status-select:focus {
            border: 1.5px solid #2196f3;
        }
        .btn-details {
            background: linear-gradient(90deg, #2196f3 60%, #1769aa 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            font-size: 1.05rem;
            box-shadow: 0 2px 8px rgba(33,150,243,0.08);
            letter-spacing: 0.2px;
        }
        .btn-details:hover {
            background: linear-gradient(90deg, #1769aa 60%, #2196f3 100%);
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 4px 16px rgba(33,150,243,0.13);
        }
        @media (max-width: 900px) {
            .orders-container { padding: 1.2rem 0.5rem; }
            .orders-table th, .orders-table td { padding: 10px 4px; font-size: 0.98rem; }
            .orders-table { min-width: 600px; }
        }
        @media (max-width: 600px) {
            .main-content { margin-left: 0; padding: 1rem 0.2rem; }
            .orders-container { padding: 0.5rem 0.1rem; }
            .page-title { font-size: 1.3rem; }
            .orders-table th, .orders-table td { padding: 7px 2px; font-size: 0.92rem; }
            .btn-details { padding: 7px 12px; font-size: 0.95rem; }
            .orders-table { min-width: 400px; }
        }
    </style>
</head>
<body>
    <div class="layout-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-leaf sidebar-logo"></i>
                <span class="sidebar-logo-text">GreenBasket</span>
            </div>
            <nav class="nav-menu">
                <a href="admin_dashboard.php" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="customers.php" class="nav-item">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
                <a href="orders.php" class="nav-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
                <a href="view_order.php" class="nav-item active">
                    <i class="fas fa-eye"></i>
                    <span>View Orders</span>
                </a>
                <a href="admin_logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>
        <!-- Main Content -->
        <div class="main-content">
            <div class="order-details-container">
                <?php if ($error_message): ?>
                    <div style="color:red;text-align:center;margin-top:2rem;font-size:1.2rem;"><?php echo $error_message; ?></div>
                <?php else: ?>
                    <div class="order-title">Order Details</div>
                    <table class="details-table">
                        <tr><th>Order Number</th><td>#<?php echo htmlspecialchars($order['order_number'] ?? ''); ?></td></tr>
                        <tr><th>Email</th><td><?php echo htmlspecialchars($order['email'] ?? ''); ?></td></tr>
                        <tr><th>Phone</th><td><?php echo htmlspecialchars($order['phone'] ?? ''); ?></td></tr>
                        <tr><th>Address</th><td><?php echo htmlspecialchars($order['address'] ?? ''); ?></td></tr>
                        <tr><th>PIN Code</th><td><?php echo htmlspecialchars($order['zip'] ?? $order['pincode'] ?? ''); ?></td></tr>
                        <tr><th>Payment Method</th><td><?php echo formatPayment($order['payment_type'] ?? $order['payment_method'] ?? ''); ?></td></tr>
                        <tr><th>Amount</th><td>₹<?php echo number_format($order['total_amount'] ?? 0, 2); ?></td></tr>
                        <tr><th>Status</th><td><?php echo htmlspecialchars($order['order_status'] ?? ''); ?></td></tr>
                        <tr><th>Date</th><td><?php echo !empty($order['created_at']) ? date('M d, Y H:i', strtotime($order['created_at'])) : ''; ?></td></tr>
                    </table>
                    <div class="products-title">Purchased Products</div>
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $prod): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($prod['name']); ?></td>
                                <td><?php echo (int)$prod['quantity']; ?></td>
                                <td>₹<?php echo number_format($prod['price'], 2); ?></td>
                                <td>₹<?php echo number_format($prod['price'] * $prod['quantity'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($products)): ?>
                            <tr><td colspan="4" style="text-align:center; color:#888;">No products found for this order.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this order?');">
                        <input type="hidden" name="delete_order_id" value="<?php echo $order['id']; ?>">
                        <button type="submit" class="btn-details" style="background:#dc3545;">Delete</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html> 