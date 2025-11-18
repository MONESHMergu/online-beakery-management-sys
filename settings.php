<?php
session_start();
require_once 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    try {
        $admin_id = $_SESSION['admin_id'];
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        
        // Validate inputs
        if (empty($username) || empty($email)) {
            throw new Exception("Username and email are required");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }
        
        // Check if email already exists for another admin
        $check_sql = "SELECT id FROM admin WHERE email = ? AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $email, $admin_id);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows > 0) {
            throw new Exception("Email already exists");
        }
        
        // Update profile
        $update_sql = "UPDATE admin SET username = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ssi", $username, $email, $admin_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Profile updated successfully";
        } else {
            throw new Exception("Error updating profile");
        }
        
        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    
    header("Location: settings.php");
    exit();
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    try {
        $admin_id = $_SESSION['admin_id'];
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            throw new Exception("All password fields are required");
        }
        
        if ($new_password !== $confirm_password) {
            throw new Exception("New passwords do not match");
        }
        
        if (strlen($new_password) < 8) {
            throw new Exception("New password must be at least 8 characters long");
        }
        
        // Verify current password
        $check_sql = "SELECT password FROM admin WHERE id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $admin_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if (!password_verify($current_password, $admin['password'])) {
            throw new Exception("Current password is incorrect");
        }
        
        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_sql = "UPDATE admin SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("si", $hashed_password, $admin_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Password changed successfully";
        } else {
            throw new Exception("Error changing password");
        }
        
        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }
    
    header("Location: settings.php");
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - GreenBasket Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-pink: #ffd6e0;
            --primary-gold: #ffe082;
            --primary-cream: #fff8f0;
            --primary-white: #fff;
            --highlight-gold: #ffd54f;
            --text-dark: #4e2a3a;
            --text-light: #fff;
            --border-radius: 22px;
            --shadow: 0 8px 32px rgba(255, 182, 193, 0.13);
        }

        body {
            background: linear-gradient(120deg, var(--primary-pink) 60%, var(--primary-gold) 100%);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--primary-white) 60%, var(--primary-pink) 100%);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 16px rgba(255, 182, 193, 0.1);
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 2rem 1.5rem 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid var(--primary-pink);
            background: var(--primary-white);
        }

        .sidebar-logo {
            font-size: 2rem;
            color: #c2185b;
        }

        .sidebar-logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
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
            color: var(--text-dark);
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 500;
            border-radius: 8px 0 0 8px;
            margin-bottom: 0.2rem;
            transition: background 0.2s, color 0.2s;
        }

        .nav-item.active, .nav-item:hover {
            background: linear-gradient(90deg, var(--primary-pink) 0%, var(--primary-gold) 100%);
            color: #c2185b;
        }

        .nav-item i {
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 250px;
            flex: 1;
            min-height: 100vh;
            background: none;
        }

        .settings-container {
            padding: 2.5rem 2rem;
            max-width: 800px;
            margin: 40px auto;
            background: rgba(255,255,255,0.7);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            backdrop-filter: blur(8px);
            position: relative;
            overflow: hidden;
        }
        .settings-container::before {
            content: '';
            position: absolute;
            top: -40px; left: -40px;
            width: 120px; height: 120px;
            background: linear-gradient(135deg, var(--primary-gold) 60%, var(--primary-pink) 100%);
            opacity: 0.2;
            border-radius: 50%;
            z-index: 0;
        }
        .settings-container::after {
            content: '';
            position: absolute;
            bottom: -40px; right: -40px;
            width: 200px; height: 200px;
            background: linear-gradient(135deg, var(--primary-gold) 60%, var(--primary-pink) 100%);
            opacity: 0.2;
            border-radius: 50%;
            z-index: 0;
        }

        .settings-header {
            position: relative;
            z-index: 1;
            margin-bottom: 2.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-pink);
        }

        .settings-header h1 {
            color: #c2185b;
            font-size: 2rem;
        }

        .card {
            background: var(--primary-white);
            padding: 2.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            box-shadow: 0 4px 16px rgba(255, 182, 193, 0.1);
            position: relative;
            z-index: 1;
        }

        .card-header {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text-dark);
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid var(--primary-pink);
            background: var(--primary-cream);
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 4px rgba(255, 224, 130, 0.4);
        }

        .btn {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 182, 193, 0.5);
        }

        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-leaf sidebar-logo"></i>
            <span class="sidebar-logo-text">GreenBasket</span>
        </div>
        <nav class="nav-menu">
            <a href="admin_dashboard.php" class="nav-item">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
            <a href="orders.php" class="nav-item">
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
            <a href="settings.php" class="nav-item active">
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
        <div class="settings-container">
            <div class="settings-header">
                <h1>Settings</h1>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; ?></div>
            <?php endif; ?>

            <div class="card">
                <h2 class="card-header">Profile Settings</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo isset($admin['username']) ? htmlspecialchars($admin['username']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo isset($admin['email']) ? htmlspecialchars($admin['email']) : ''; ?>" required>
                    </div>

                    <button type="submit" name="update_profile" class="btn">Update Profile</button>
                </form>
            </div>

            <div class="card">
                <h2 class="card-header">Change Password</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>

                    <button type="submit" name="change_password" class="btn">Change Password</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function validateProfileForm(form) {
        const username = form.username.value.trim();
        const email = form.email.value.trim();
        
        if (!username || !email) {
            alert('Username and email are required');
            return false;
        }
        
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert('Please enter a valid email address');
            return false;
        }
        
        return true;
    }

    function validatePasswordForm(form) {
        const currentPassword = form.current_password.value;
        const newPassword = form.new_password.value;
        const confirmPassword = form.confirm_password.value;
        
        if (!currentPassword || !newPassword || !confirmPassword) {
            alert('All password fields are required');
            return false;
        }
        
        if (newPassword !== confirmPassword) {
            alert('New passwords do not match');
            return false;
        }
        
        if (newPassword.length < 8) {
            alert('New password must be at least 8 characters long');
            return false;
        }
        
        return true;
    }

    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.querySelector(`[onclick="togglePassword('${inputId}')"] i`);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    </script>
</body>
</html> 