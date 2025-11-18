<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

// Database connection
require_once 'db_connect.php';

$error = '';
$success = '';

// Check if coming from successful signup
if (isset($_SESSION['signup_success'])) {
    $success = "Registration successful! Please login with your credentials.";
    unset($_SESSION['signup_success']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        try {
            // Check user credentials
            $sql = "SELECT id, username, email, password FROM sw_users WHERE email = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows == 1) {
                    $user = $result->fetch_assoc();
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        // Set session variables
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['logged_in'] = true;
                        
                        // Update last login time
                        $update_login_sql = "UPDATE sw_users SET last_login = NOW() WHERE id = ?";
                        if($update_stmt = $conn->prepare($update_login_sql)) {
                            $update_stmt->bind_param("i", $user['id']);
                            $update_stmt->execute();
                            $update_stmt->close();
                        }
                        
                        // Set remember me cookie if checked
                        if (isset($_POST['remember']) && $_POST['remember'] == 'on') {
                            $token = bin2hex(random_bytes(32));
                            setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                            
                            // Store token in database
                            $update_sql = "UPDATE sw_users SET remember_token = ? WHERE id = ?";
                            if ($update_stmt = $conn->prepare($update_sql)) {
                                $update_stmt->bind_param("si", $token, $user['id']);
                                $update_stmt->execute();
                                $update_stmt->close();
                            }
                        }
                        
                        // Close the statement and connection before redirecting
                        $stmt->close();
                        $conn->close();
                        
                        // Ensure no output before redirect
                        ob_clean();
                        
                        // Redirect to home page
                        header("Location: home.php");
                        exit();
                    } else {
                        $error = "Invalid password";
                    }
                } else {
                    $error = "User not found";
                }
                $stmt->close();
            }
        } catch (Exception $e) {
            $error = "An error occurred. Please try again later.";
            error_log("Login error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SweetWhisk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1976d2;
            --primary-dark: #115293;
            --secondary-color: #263238;
            --accent-color: #00bcd4;
            --error-color: #e53935;
            --success-color: #43a047;
            --background-color: #f4f8fb;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #cfd8dc;
            --gray-300: #b0bec5;
            --gray-400: #90a4ae;
            --gray-500: #78909c;
            --gray-600: #607d8b;
            --shadow-sm: 0 1px 2px rgba(25, 118, 210, 0.05);
            --shadow-md: 0 4px 12px rgba(25, 118, 210, 0.10);
            --shadow-lg: 0 10px 24px rgba(25, 118, 210, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--background-color) 0%, #e4e8eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 450px;
            margin: 2rem auto;
        }

        .form-container {
            background: var(--white);
            backdrop-filter: blur(8px);
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            width: 100%;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header .logo {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: var(--shadow-md);
        }

        .form-header .logo i {
            font-size: 1.8rem;
            color: var(--white);
        }

        .form-header h2 {
            color: var(--secondary-color);
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-header p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem 0.75rem 0.75rem 2.5rem;
            border: 2px solid var(--gray-300);
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: var(--gray-100);
            color: var(--secondary-color);
        }

        .form-group input[type="password"] {
            padding-right: 2.75rem;
        }

        .form-group i:not(.password-toggle i) {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            font-size: 1rem;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-group input:focus {
            border-color: var(--primary-color);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
            outline: none;
        }

        .form-group input:focus + i {
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            z-index: 2;
            background: transparent;
            border: none;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            outline: none;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .password-toggle i {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 1rem;
            height: 1rem;
        }

        .remember-forgot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary-color);
        }

        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: box-shadow 0.2s, transform 0.2s;
            box-shadow: var(--shadow-sm);
        }

        .submit-btn:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px) scale(1.01);
        }

        .signup-link {
            text-align: center;
            margin-top: 1rem;
            color: var(--gray-600);
            font-size: 0.85rem;
        }

        .signup-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
        }

        .alert-error {
            background: #fee2e2;
            color: var(--error-color);
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #dcfce7;
            color: var(--success-color);
            border: 1px solid #bbf7d0;
        }

        @media (max-width: 768px) {
            .login-container {
                width: 90%;
                max-width: 400px;
                margin: 1rem auto;
            }

            .form-container {
                padding: 1.5rem;
            }

            .form-header .logo {
                width: 50px;
                height: 50px;
            }

            .form-header .logo i {
                font-size: 1.5rem;
            }

            .form-header h2 {
                font-size: 1.3rem;
            }
        }

        .background-shapes {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .background-shapes::before,
        .background-shapes::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(8px);
            opacity: 0.7;
        }
        .background-shapes::before {
            width: 400px; height: 400px;
            background: radial-gradient(circle at 30% 30%, #1976d2 80%, #00bcd4 100%);
            top: -120px; left: -120px;
        }
        .background-shapes::after {
            width: 300px; height: 300px;
            background: radial-gradient(circle at 70% 70%, #ffb300 60%, #ff4081 100%);
            bottom: -100px; right: -100px;
        }
        .background-shapes .shape1 {
            position: absolute;
            width: 180px; height: 180px;
            background: radial-gradient(circle at 60% 40%, #43a047 70%, #00e676 100%);
            top: 60%; left: 5%;
            border-radius: 50%;
            opacity: 0.6;
            filter: blur(4px);
        }
        .background-shapes .shape2 {
            position: absolute;
            width: 120px; height: 120px;
            background: radial-gradient(circle at 40% 60%, #7c4dff 60%, #536dfe 100%);
            top: 10%; right: 10%;
            border-radius: 50%;
            opacity: 0.5;
            filter: blur(4px);
        }
    </style>
</head>
<body>
    <div class="background-shapes"></div>
    <div class="login-container">
        <div class="form-container">
            <div class="form-header">
                <div class="logo">
                    <i class="fas fa-birthday-cake"></i>
                </div>
                <h2>Welcome Back</h2>
                <p>Login to your account</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" id="loginForm" onsubmit="return validateForm()">
                <div class="form-group">
                    <input type="email" name="email" id="email" placeholder="Enter your email address" required>
                    <i class="fas fa-envelope"></i>
                </div>

                <div class="form-group">
                    <input type="password" name="password" id="password" placeholder="Enter your password" required>
                    <i class="fas fa-lock"></i>
                    <button type="button" class="password-toggle" onclick="togglePassword('password')" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        Remember me
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>
            </form>

            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign up here</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const toggleButton = input.nextElementSibling.nextElementSibling;
            const icon = toggleButton.querySelector('i');
            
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

        function validateForm() {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                alert('Please fill in all fields');
                return false;
            }
            
            // Basic email validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                alert('Please enter a valid email address');
                return false;
            }
            
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            var bg = document.querySelector('.background-shapes');
            if (bg) {
                var s1 = document.createElement('div');
                s1.className = 'shape1';
                var s2 = document.createElement('div');
                s2.className = 'shape2';
                bg.appendChild(s1);
                bg.appendChild(s2);
            }
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?> 