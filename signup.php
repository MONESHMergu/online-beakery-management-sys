<?php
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $terms = isset($_POST['terms']) ? $_POST['terms'] : '';
    
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (empty($terms)) {
        $error = "Please accept the Terms & Conditions";
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM sw_users WHERE email = ?";
        if ($check_stmt = $conn->prepare($check_sql)) {
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();
            $check_stmt->store_result();
            
            if ($check_stmt->num_rows > 0) {
                $error = "Email already exists";
            } else {
                // Insert new user
                $sql = "INSERT INTO sw_users (username, email, password) VALUES (?, ?, ?)";
                if ($stmt = $conn->prepare($sql)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt->bind_param("sss", $username, $email, $hashed_password);
                    
                    if ($stmt->execute()) {
                        // Set success message in session
                        $_SESSION['signup_success'] = true;
                        header("Location: login.php");
                        exit();
                    } else {
                        $error = "Something went wrong. Please try again later.";
                    }
                    $stmt->close();
                } else {
                    $error = "Database error: " . $conn->error;
                }
            }
            $check_stmt->close();
        } else {
            $error = "Something went wrong. Please try again later.";
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SweetWhisk</title>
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
            --warning-color: #f59e0b;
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
            --border-radius: 14px;
            --glass-bg: rgba(255, 255, 255, 0.98);
            --glass-border: var(--gray-200);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #f5f7fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="%234CAF50" opacity="0.1"/></svg>') repeat;
            opacity: 0.1;
            z-index: -1;
        }

        .signup-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 450px;
            margin: 2rem auto;
        }

        .form-container {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(16px) saturate(1.2);
            padding: 2.5rem 2rem;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(25, 118, 210, 0.08);
            border: none;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header .logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: var(--shadow-md);
        }

        .form-header .logo i {
            font-size: 2rem;
            color: var(--white);
        }

        .form-header h2 {
            font-size: 1.7rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            color: #1976d2;
            background: none;
            letter-spacing: 0.5px;
        }

        .form-header p {
            color: var(--gray-600);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-group.name-field {
            margin-bottom: 1.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem 2.7rem 0.9rem 3rem;
            border: 2px solid var(--gray-200);
            border-radius: var(--border-radius);
            font-size: 0.95rem;
            background: var(--gray-100);
            color: var(--secondary-color);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
        }

        .form-group i:not(.password-toggle i) {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            font-size: 1.1rem;
            pointer-events: none;
            z-index: 2;
        }

        .form-group:focus-within i:not(.password-toggle i) {
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            cursor: pointer;
            font-size: 1.1rem;
            z-index: 3;
            background: transparent;
            border: none;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            outline: none;
            border-radius: 50%;
        }

        .terms-group {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            padding: 0.5rem;
            border-radius: var(--border-radius);
        }

        .terms-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-color);
            cursor: pointer;
        }

        .terms-group label {
            color: var(--gray-600);
            font-size: 0.9rem;
            cursor: pointer;
        }

        .terms-group label a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(90deg, #1976d2, #90caf9);
            color: #fff;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.08);
            transition: box-shadow 0.2s, transform 0.2s, background 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            box-shadow: 0 6px 18px rgba(25, 118, 210, 0.13);
            transform: translateY(-2px) scale(1.01);
            background: linear-gradient(90deg, #1565c0, #90caf9);
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .alert {
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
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
            .signup-container {
                width: 90%;
                max-width: 400px;
                margin: 1rem auto;
            }

            .form-container {
                padding: 1.8rem;
            }

            .form-header .logo {
                width: 60px;
                height: 60px;
            }

            .form-header .logo i {
                font-size: 1.8rem;
            }

            .form-header h2 {
                font-size: 1.5rem;
            }
        }

        .background-shapes {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .background-shapes::before {
            content: '';
            position: absolute;
            width: 420px; height: 420px;
            background: radial-gradient(circle at 20% 30%, #1976d2 60%, #e3f2fd 100%);
            top: -140px; left: -140px;
            border-radius: 50%;
            opacity: 0.18;
            filter: blur(2px);
        }
        .background-shapes::after {
            content: '';
            position: absolute;
            width: 320px; height: 320px;
            background: radial-gradient(circle at 80% 80%, #90caf9 60%, #1976d2 100%);
            bottom: -120px; right: -120px;
            border-radius: 50%;
            opacity: 0.13;
            filter: blur(2px);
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
    <div class="signup-container">
        <div class="form-container">
            <div class="form-header">
                <div class="logo">
                    <i class="fas fa-birthday-cake"></i>
                </div>
                <h2>Create Account</h2>
                <p>Create an account to order delicious cakes</p>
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

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="signup-form" novalidate>
                <div class="form-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                <div class="form-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="form-group password-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Create a password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password')" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
                    <i class="fas fa-lock"></i>
                    <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="terms-group">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the <a href="#">Terms & Conditions</a></label>
                </div>
                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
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