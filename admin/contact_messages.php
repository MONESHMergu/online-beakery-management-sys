<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $message_id = $_GET['id'];
    $delete_sql = "DELETE FROM sw_contact_messages WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $message_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Message deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting message.";
    }
    header("Location: contact_messages.php");
    exit();
}

// Fetch messages
$messages_sql = "
    SELECT m.*, u.username 
    FROM sw_contact_messages m
    LEFT JOIN sw_users u ON m.user_id = u.id
    ORDER BY m.created_at DESC
";
$messages_result = $conn->query($messages_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Contact Form Messages</h1>
            </div>

            <?php
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
                unset($_SESSION['success_message']);
            }
            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                unset($_SESSION['error_message']);
            }
            ?>

            <div class="card">
                <div class="card-header">
                    <h2>Inbox</h2>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>From</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Received</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($messages_result && $messages_result->num_rows > 0): ?>
                                <?php while ($message = $messages_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($message['name']); ?></strong><br>
                                        <small><?php echo $message['username'] ? 'User: ' . htmlspecialchars($message['username']) : 'Guest'; ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                                    <td>
                                        <details>
                                            <summary><?php echo htmlspecialchars($message['subject']); ?></summary>
                                            <p style="margin-top: 10px;"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                                        </details>
                                    </td>
                                    <td><?php echo date("M d, Y, g:i A", strtotime($message['created_at'])); ?></td>
                                    <td>
                                        <a href="contact_messages.php?action=delete&id=<?php echo $message['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this message?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No messages found.</td>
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