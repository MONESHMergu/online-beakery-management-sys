<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle search
$search_term = '';
if (isset($_GET['search'])) {
    $search_term = trim($_GET['search']);
    $customers_sql = "SELECT * FROM sw_users WHERE username LIKE ? OR email LIKE ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($customers_sql);
    $search_param = "%" . $search_term . "%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $customers_result = $stmt->get_result();
} else {
    $customers_sql = "SELECT * FROM sw_users ORDER BY created_at DESC";
    $customers_result = $conn->query($customers_sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Manage Customers</h1>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>All Customers</h2>
                    <div class="search-container">
                        <form action="customers.php" method="GET">
                            <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search_term); ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($customers_result->num_rows > 0): ?>
                                <?php while ($customer = $customers_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $customer['id']; ?></td>
                                    <td><?php echo htmlspecialchars($customer['username']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                    <td><?php echo $customer['last_login'] ? date("M d, Y, g:i A", strtotime($customer['last_login'])) : 'N/A'; ?></td>
                                    <td>
                                        <a href="#" class="btn btn-secondary btn-sm">View</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No customers found.</td>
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