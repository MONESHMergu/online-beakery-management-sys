<?php
session_start();
// .. we need to get the db_connect file from the parent directory
require_once __DIR__ . '/../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Get admin information
$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admin WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// --- Dashboard Analytics ---

// 1. Key Metrics
$total_revenue_sql = "SELECT SUM(total_amount) as total_revenue FROM sw_orders WHERE order_status NOT IN ('Cancelled', 'Refunded')";
$total_revenue_result = $conn->query($total_revenue_sql);
$total_revenue = $total_revenue_result->fetch_assoc()['total_revenue'] ?? 0;

$total_orders_sql = "SELECT COUNT(id) as total_orders FROM sw_orders";
$total_orders_result = $conn->query($total_orders_sql);
$total_orders = $total_orders_result->fetch_assoc()['total_orders'] ?? 0;

$total_customers_sql = "SELECT COUNT(id) as total_customers FROM sw_users";
$total_customers_result = $conn->query($total_customers_sql);
$total_customers = $total_customers_result->fetch_assoc()['total_customers'] ?? 0;

$total_products_sql = "SELECT COUNT(id) as total_products FROM sw_products";
$total_products_result = $conn->query($total_products_sql);
$total_products = $total_products_result->fetch_assoc()['total_products'] ?? 0;

$total_messages_sql = "SELECT COUNT(id) as total_messages FROM sw_contact_messages";
$total_messages_result = $conn->query($total_messages_sql);
$total_messages = $total_messages_result->fetch_assoc()['total_messages'] ?? 0;

// 2. Recent Orders (Last 5)
$recent_orders_sql = "
    SELECT o.id, o.order_number, u.username as customer_name, o.total_amount, o.order_status, o.created_at
    FROM sw_orders o
    LEFT JOIN sw_users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
    LIMIT 5
";
$recent_orders_result = $conn->query($recent_orders_sql);
$recent_orders = [];
if ($recent_orders_result) {
    while ($row = $recent_orders_result->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}

// 3. Sales Data for Chart (Last 7 Days)
$sales_by_day_sql = "
    SELECT DATE(created_at) as order_date, SUM(total_amount) as daily_sales
    FROM sw_orders
    WHERE created_at >= CURDATE() - INTERVAL 7 DAY
    AND order_status NOT IN ('Cancelled', 'Refunded')
    GROUP BY DATE(created_at)
    ORDER BY order_date ASC
";
$sales_by_day_result = $conn->query($sales_by_day_sql);
$sales_labels = [];
$sales_data = [];
if ($sales_by_day_result) {
    while ($row = $sales_by_day_result->fetch_assoc()) {
        $sales_labels[] = date("M d", strtotime($row['order_date']));
        $sales_data[] = $row['daily_sales'];
    }
}

// 4. Top Selling Products (Top 5)
$top_products_sql = "
    SELECT p.name as product_name, SUM(oi.quantity) as total_sold
    FROM sw_order_items oi
    JOIN sw_products p ON oi.product_id = p.id
    GROUP BY p.name
    ORDER BY total_sold DESC
    LIMIT 5
";
$top_products_result = $conn->query($top_products_sql);
$top_products_labels = [];
$top_products_data = [];
if ($top_products_result) {
    while ($row = $top_products_result->fetch_assoc()) {
        $top_products_labels[] = $row['product_name'];
        $top_products_data[] = $row['total_sold'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Welcome, <?php echo htmlspecialchars($admin['username'] ?? 'Admin'); ?>!</h1>
            </div>

            <!-- Key Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon revenue"><i class="fas fa-dollar-sign"></i></div>
                    <div class="info">
                        <h3>Total Revenue</h3>
                        <p>₹<?php echo number_format($total_revenue, 2); ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon orders"><i class="fas fa-shopping-cart"></i></div>
                    <div class="info">
                        <h3>Total Orders</h3>
                        <p><?php echo $total_orders; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon customers"><i class="fas fa-users"></i></div>
                    <div class="info">
                        <h3>Total Customers</h3>
                        <p><?php echo $total_customers; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon products"><i class="fas fa-box"></i></div>
                    <div class="info">
                        <h3>Total Products</h3>
                        <p><?php echo $total_products; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="icon messages"><i class="fas fa-envelope"></i></div>
                    <div class="info">
                        <h3>Total Messages</h3>
                        <p><?php echo $total_messages; ?></p>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-grid">
                <div class="chart-container">
                    <h2>Sales Overview (Last 7 Days)</h2>
                    <canvas id="salesChart"></canvas>
                </div>
                <div class="chart-container">
                    <h2>Top Selling Products</h2>
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="recent-orders">
                <h2>Recent Orders</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['order_number'] ?? $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></td>
                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><span class="status <?php echo $order['order_status']; ?>"><?php echo $order['order_status']; ?></span></td>
                            <td><?php echo date("M d, Y", strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($sales_labels); ?>,
                datasets: [{
                    label: 'Sales',
                    data: <?php echo json_encode($sales_data); ?>,
                    backgroundColor: 'rgba(255, 105, 180, 0.2)',
                    borderColor: 'rgba(255, 105, 180, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } },
                responsive: true
            }
        });

        // Top Products Chart
        const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(topProductsCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($top_products_labels); ?>,
                datasets: [{
                    label: 'Top Products',
                    data: <?php echo json_encode($top_products_data); ?>,
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } }
            }
        });
    </script>
</body>
</html> 