<?php
session_start();
require_once 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    $allowed_statuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE orders SET order_status=? WHERE id=?");
        $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
        $stmt->close();
    }
}

// Fetch orders
$result = $conn->query("SELECT *, order_number FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3ecfa 0%, #f5f7fa 100%);
        }
        .sidebar {
            width: 250px;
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
            font-weight: 500;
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
            margin-left: 250px;
            min-height: 100vh;
            padding: 2.5rem 2rem;
            background: none;
        }
        .orders-container {
            background: linear-gradient(135deg, #fff 80%, #e3ecfa 100%);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(74,144,226,0.08);
            padding: 32px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .page-title {
            font-size: 2rem;
            font-weight: 600;
            color: #357abd;
            margin-bottom: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(74,144,226,0.06);
        }
        th, td {
            padding: 16px 12px;
            text-align: left;
        }
        th {
            background: #f5f7fa;
            font-weight: 700;
            color: #357abd;
            font-size: 1.05rem;
        }
        tr:not(:last-child) { border-bottom: 1px solid #eee; }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        tbody tr:hover { background: #e3ecfa; transition: background 0.2s; }
        .status-select { padding: 6px 10px; border-radius: 6px; border: 1px solid #ccc; }
        .btn-details {
            background: #8e44ad;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }
        .btn-details:hover {
            background: #6c3483;
            transform: translateY(-2px) scale(1.04);
        }
        .order-id { font-weight: 600; }
        @media (max-width: 900px) {
            .main-content { padding: 1.5rem 0.5rem; }
            .orders-container { padding: 16px; }
        }
        @media (max-width: 700px) {
            .sidebar { width: 100vw; position: static; height: auto;}
            .main-content { margin-left: 0; }
            th, td { padding: 8px 6px; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-leaf sidebar-logo"></i>
            <span class="sidebar-logo-text">Vigges</span>
        </div>
        <nav class="nav-menu">
            <a href="admin_dashboard.php" class="nav-item">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
            <a href="orders.php" class="nav-item active">
                <i class="fas fa-shopping-cart"></i>
                Orders
            </a>
            <a href="admin_products.php" class="nav-item">
                <i class="fas fa-box"></i>
                Products
            </a>
            <a href="customers.php" class="nav-item">
                <i class="fas fa-users"></i>
                Customers
            </a>
            <a href="admin_contact.php" class="nav-item">
                <i class="fas fa-address-book"></i>
                Contact
            </a>
            <a href="settings.php" class="nav-item">
                <i class="fas fa-cog"></i>
                Settings
            </a>
            <a href="logout.php" class="nav-item">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </nav>
    </div>
    <!-- Main Content -->
    <div class="main-content">
        <div class="orders-container">
            <div class="page-title">Manage Orders</div>
            <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                            <th>Date</th>
                        <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                        <td class="order-id">#<?php echo htmlspecialchars($row['order_number'] ?? $row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name'] ?? 'Guest'); ?></td>
                        <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                            <td>
                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <?php
                                    $statuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
                                    foreach ($statuses as $status) {
                                        $selected = ($row['order_status'] === $status) ? 'selected' : '';
                                        echo "<option value=\"$status\" $selected>$status</option>";
                                    }
                                    ?>
                                </select>
                            </form>
                            </td>
                        <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                            <td>
                            <button class="btn-details" onclick="showOrderModal(<?php echo $row['id']; ?>)">View</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this order?');">
                                <input type="hidden" name="delete_order_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn-details" style="background:#dc3545; margin-left:6px;">Delete</button>
                            </form>
                            </td>
                        </tr>
                <?php endwhile; ?>
                    </tbody>
                </table>
        </div>
    </div>

    <!-- Modal for Order Details -->
    <div id="orderModal" class="modal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.4); align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:12px; max-width:500px; width:90vw; padding:2rem; position:relative; box-shadow:0 8px 32px rgba(0,0,0,0.15);">
            <button onclick="closeOrderModal()" style="position:absolute; top:1rem; right:1rem; background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
            <h2 style="margin-bottom:1.5rem; color:#2196f3;">Order Details</h2>
            <div id="modalContent"></div>
        </div>
    </div>

    <script>
    function showOrderModal(orderId) {
        const modal = document.getElementById('orderModal');
        const content = document.getElementById('modalContent');
        content.innerHTML = '<div style="text-align:center; padding:20px;"><i class="fas fa-spinner fa-spin" style="font-size:24px; color:#2196f3;"></i><p style="margin-top:10px;">Loading order details...</p></div>';
        modal.style.display = 'flex';

        // Fetch order details via AJAX
        fetch('get_order_details.php?order_id=' + orderId)
            .then(response => response.json())
            .then(data => {
                if (data.error) throw new Error(data.error);
                let products = data.products.map(p => `<li>${p.name} (x${p.quantity})</li>`).join('');
                content.innerHTML = `
                    <table style="width:100%; border-collapse:collapse;">
                        <tr><th style="text-align:left;">Order ID</th><td>#${data.order.order_number || data.order.id}</td></tr>
                        <tr><th style="text-align:left;">Customer</th><td>${data.order.customer_name || 'Guest'}</td></tr>
                        <tr><th style="text-align:left;">Email</th><td>${data.order.customer_email || 'N/A'}</td></tr>
                        <tr><th style="text-align:left;">Phone</th><td>${data.order.customer_phone || 'N/A'}</td></tr>
                        <tr><th style="text-align:left;">Address</th><td>${data.order.shipping_address || 'N/A'}</td></tr>
                        <tr><th style="text-align:left;">City</th><td>${data.order.shipping_city || 'N/A'}</td></tr>
                        <tr><th style="text-align:left;">State</th><td>${data.order.shipping_state || 'N/A'}</td></tr>
                        <tr><th style="text-align:left;">ZIP</th><td>${data.order.shipping_zip || 'N/A'}</td></tr>
                        <tr><th style="text-align:left;">Amount</th><td>₹${parseFloat(data.order.total_amount).toFixed(2)}</td></tr>
                        <tr><th style="text-align:left;">Status</th><td>${data.order.order_status}</td></tr>
                        <tr><th style="text-align:left;">Date</th><td>${data.order.created_at}</td></tr>
                        <tr><th style="text-align:left;">Products</th><td><ul>${products}</ul></td></tr>
                    </table>
                `;
            })
            .catch(error => {
                content.innerHTML = `<div style="color:#dc3545;">${error.message}</div>`;
            });
    }
    function closeOrderModal() {
        document.getElementById('orderModal').style.display = 'none';
    }
    window.onclick = function(event) {
        const modal = document.getElementById('orderModal');
        if (event.target == modal) {
            closeOrderModal();
        }
    }
    </script>
</body>
</html> 