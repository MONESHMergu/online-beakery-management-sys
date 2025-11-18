<?php
session_start();

// Check if order ID exists in session
if (!isset($_SESSION['last_order_id'])) {
    header("Location: cart.php");
    exit();
}

// Database connection
require_once 'config/db_connect.php';

// Get order ID from session
$order_id = $_SESSION['last_order_id'];

// Fetch order details
$order_sql = "SELECT * FROM orders WHERE id = ?";
$order_details = null;

if ($stmt = $conn->prepare($order_sql)) {
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order_details = $result->fetch_assoc();
    $stmt->close();
}

// Clear the order ID from session after displaying
unset($_SESSION['last_order_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Fresh Vegetables</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4CAF50;
            --primary-dark: #45a049;
            --secondary-color: #2c3e50;
            --success-color: #16a34a;
            --background-color: #f5f7fa;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-300: #dee2e6;
            --gray-600: #6c757d;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background-color);
            color: var(--secondary-color);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .order-success {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .success-header {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--success-color);
        }

        .success-header i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .order-details {
            background: var(--gray-100);
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .order-details h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .order-details p {
            margin-bottom: 0.5rem;
            color: var(--gray-600);
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-print {
            background: var(--primary-color);
            color: var(--white);
        }

        .btn-print:hover {
            background: var(--primary-dark);
        }

        .btn-home {
            background: var(--gray-100);
            color: var(--secondary-color);
        }

        .btn-home:hover {
            background: var(--gray-300);
        }

        .order-number {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="order-success">
            <div class="success-header">
                <i class="fas fa-check-circle"></i>
                <h1>Order Placed Successfully!</h1>
                <p>Thank you for your order. We'll process it and deliver it to you soon.</p>
            </div>

            <?php if ($order_details): ?>
            <div class="order-details">
                <h3><i class="fas fa-receipt"></i> Order Details</h3>
                <div class="order-number">Order #<?php echo $order_details['id']; ?></div>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($order_details['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order_details['email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($order_details['phone']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($order_details['address']); ?></p>
                <p><strong>City:</strong> <?php echo htmlspecialchars($order_details['city']); ?></p>
                <p><strong>State:</strong> <?php echo htmlspecialchars($order_details['state']); ?></p>
                <p><strong>ZIP:</strong> <?php echo htmlspecialchars($order_details['zip']); ?></p>
                <p><strong>Total Amount:</strong> ₹<?php echo number_format($order_details['total_amount'], 2); ?></p>
            </div>
            <?php endif; ?>

            <div class="action-buttons">
                <button class="btn btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                <a href="home.php" class="btn btn-home">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html> 