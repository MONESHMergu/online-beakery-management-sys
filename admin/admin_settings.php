<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    // Add validation as needed
    $update_sql = "UPDATE admin SET username = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssi", $username, $email, $admin_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Profile updated successfully!";
        // Update session username if it's changed
        if(isset($_SESSION['admin_username']) && $_SESSION['admin_username'] !== $username) {
            $_SESSION['admin_username'] = $username;
        }
    } else {
        $_SESSION['error_message'] = "Error updating profile.";
    }
    header("Location: admin_settings.php");
    exit();
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (strlen($new_password) < 8) {
        $_SESSION['error_message'] = "Password must be at least 8 characters long.";
    } elseif ($new_password === $confirm_password) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $update_pass_sql = "UPDATE admin SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($update_pass_sql);
        $stmt->bind_param("si", $hashed_password, $admin_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Password changed successfully!";
        } else {
            $_SESSION['error_message'] = "Error changing password.";
        }
    } else {
        $_SESSION['error_message'] = "New passwords do not match.";
    }
    header("Location: admin_settings.php");
    exit();
}

// Fetch current admin data
$admin_sql = "SELECT * FROM admin WHERE id = ?";
$stmt = $conn->prepare($admin_sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

// Set a default avatar if none is set
$admin_avatar = $admin['avatar'] ?? 'default-avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Settings</h1>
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

            <div class="settings-grid">
                <div class="settings-card profile-card">
                    <img src="../images/avatars/<?php echo htmlspecialchars($admin_avatar); ?>" alt="Admin Avatar" class="profile-avatar">
                    <h3><?php echo htmlspecialchars($admin['username'] ?? 'Admin'); ?></h3>
                    <p><?php echo htmlspecialchars($admin['email'] ?? 'admin@example.com'); ?></p>
                </div>

                <div class="settings-card">
                    <form action="admin_settings.php" method="POST" class="settings-form">
                        <div class="card-header">
                            <h2>Profile Information</h2>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <i class="fas fa-user"></i>
                                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($admin['username'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="settings-card full-width">
                     <form action="admin_settings.php" method="POST" class="settings-form">
                        <div class="card-header">
                            <h2>Change Password</h2>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <i class="fas fa-lock"></i>
                                <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <i class="fas fa-lock"></i>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                            </div>
                        </div>
                        <div class="card-footer">
                             <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                             <button type="reset" class="btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 