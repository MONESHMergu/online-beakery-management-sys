<?php
// DEBUGGING: Enable error reporting for AJAX troubleshooting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all users
$sql = "SELECT id, name, email, created_at FROM sw_users ORDER BY created_at DESC";
$result = $conn->query($sql);

$customers = [];
if ($result) {
    $customers = $result->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_customer_id'])) {
    $delete_id = intval($_POST['delete_customer_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: customers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - SweetWhisk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin/admin_style.css">
</head>
<body>
    <?php include 'admin/admin_sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Manage Customers</h1>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($customers)): ?>
                        <?php foreach($customers as $customer): ?>
                            <tr>
                                <td><?php echo $customer['id']; ?></td>
                                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                <td><?php echo date("M d, Y", strtotime($customer['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem;">No customers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- User Details Modal -->
    <div class="user-modal" id="userModal" style="display:none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">User Details</h2>
                <button class="close-modal" onclick="closeUserModal()">&times;</button>
            </div>
            <div class="user-details">
                <div class="user-field">
                    <span class="field-label">ID</span>
                    <div class="field-value" id="modalUserId"></div>
                </div>
                <div class="user-field">
                    <span class="field-label">Full Name</span>
                    <div class="field-value" id="modalUserName"></div>
                </div>
                <div class="user-field">
                    <span class="field-label">Email</span>
                    <div class="field-value" id="modalUserEmail"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showUserDetails(userId) {
            document.getElementById('userModal').style.display = 'flex';
            document.getElementById('modalUserId').textContent = '';
            document.getElementById('modalUserName').textContent = '';
            document.getElementById('modalUserEmail').textContent = '';
            $.ajax({
                url: 'get_user_details.php',
                type: 'GET',
                data: { id: userId },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        document.getElementById('modalUserId').textContent = 'Not found';
                        document.getElementById('modalUserName').textContent = 'Not found';
                        document.getElementById('modalUserEmail').textContent = 'Not found';
                    } else {
                        document.getElementById('modalUserId').textContent = response.id;
                        document.getElementById('modalUserName').textContent = response.username;
                        document.getElementById('modalUserEmail').textContent = response.email;
                    }
                },
                error: function(xhr, status, error) {
                    document.getElementById('modalUserId').textContent = 'Error';
                    document.getElementById('modalUserName').textContent = 'Error';
                    document.getElementById('modalUserEmail').textContent = 'Error';
                }
            });
        }

        function closeUserModal() {
            document.getElementById('userModal').style.display = 'none';
        }
    </script>
</body>
</html>
<?php $conn->close(); ?> 