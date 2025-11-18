<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Filters and Search
$search_term = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

$params = [];
$types = '';

$orders_sql = "
    SELECT o.*, u.username 
    FROM sw_orders o
    LEFT JOIN sw_users u ON o.user_id = u.id
";

if (!empty($search_term)) {
    $orders_sql .= " WHERE (o.order_number LIKE ? OR u.username LIKE ?)";
    $search_param = "%" . $search_term . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

if (!empty($status_filter)) {
    $orders_sql .= (strpos($orders_sql, 'WHERE') === false ? ' WHERE' : ' AND') . " o.order_status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

$orders_sql .= " ORDER BY o.created_at DESC";

$stmt = $conn->prepare($orders_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$orders_result = $stmt->get_result();

$order_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Manage Orders</h1>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>All Orders</h2>
                    <div class="filter-container">
                        <form action="orders.php" method="GET">
                            <div class="search-container">
                                <input type="text" name="search" placeholder="Search by ID or Name" value="<?php echo htmlspecialchars($search_term); ?>">
                            </div>
                            <select name="status" onchange="this.form.submit()">
                                <option value="">All Statuses</option>
                                <?php foreach ($order_statuses as $status): ?>
                                    <option value="<?php echo $status; ?>" <?php if ($status === $status_filter) echo 'selected'; ?>>
                                        <?php echo $status; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($orders_result->num_rows > 0): ?>
                                <?php while ($order = $orders_result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['order_number']; ?></td>
                                    <td><?php echo htmlspecialchars($order['username'] ?? 'Guest'); ?></td>
                                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><span class="status <?php echo strtolower(htmlspecialchars($order['order_status'])); ?>"><?php echo htmlspecialchars($order['order_status']); ?></span></td>
                                    <td><?php echo date("M d, Y", strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary btn-sm">View</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">No orders found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>