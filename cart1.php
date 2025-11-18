<?php
require_once 'config/db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// **Robustness Fix: Sanitize cart session to remove invalid entries**
$_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) {
    return isset($item['product_id'], $item['name'], $item['price'], $item['quantity']);
});

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_exists = false;

    // Check if product already exists in cart and increment quantity
    foreach ($_SESSION['cart'] as $key => $item) {
        if (isset($item['product_id']) && $item['product_id'] === $product_id) {
            $_SESSION['cart'][$key]['quantity']++;
            $product_exists = true;
            break;
        }
    }

    // If product doesn't exist in cart, add it as a new item
    if (!$product_exists) {
        $product = [
            'product_id' => $product_id,
            'name'       => $_POST['product_name'],
            'price'      => $_POST['product_price'],
            'image'      => $_POST['product_image'],
            'quantity'   => 1
        ];
        $_SESSION['cart'][] = $product;
    }
    
    // Redirect to the cart page to prevent form resubmission
    header("Location: cart1.php");
    exit();
}

// Handle Remove from Cart
if (isset($_POST['remove_from_cart'])) {
    $product_id = $_POST['product_id'];
    foreach ($_SESSION['cart'] as $key => $item) {
        // **Robustness Fix: Check if product_id exists**
        if (isset($item['product_id']) && $item['product_id'] === $product_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
}

// Handle Update Quantity
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = max(1, intval($_POST['quantity'])); // Ensure quantity is at least 1
    
    foreach ($_SESSION['cart'] as $key => $item) {
        // **Robustness Fix: Check if product_id exists**
        if (isset($item['product_id']) && $item['product_id'] === $product_id) {
            $_SESSION['cart'][$key]['quantity'] = $quantity;
            break;
        }
    }
}

$total = 0;

// Calculate total
foreach ($_SESSION['cart'] as $item) {
    // **Robustness Fix: Ensure item is valid before calculation**
    if (isset($item['price'], $item['quantity'])) {
        $total += $item['price'] * $item['quantity'];
    }
}

$discount = 0;
if ($total > 800) {
    $discount = $total * 0.10; // 10% discount
}
$grand_total = $total - $discount;

$free_cupcake_eligible = $total > 1500;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - GreenBasket</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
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
            font-family: 'Nunito', 'Quicksand', 'Poppins', sans-serif;
            background: linear-gradient(120deg, var(--primary-pink) 60%, var(--primary-gold) 100%);
            color: var(--text-dark);
            margin: 0;
            min-height: 100vh;
        }
        .cart-section {
            padding: 8rem 8% 4rem;
            background: transparent;
            min-height: 100vh;
            margin-top: 2rem;
        }

        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .cart-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-top: 1rem;
        }

        .cart-header h1 {
            font-size: 2.5rem;
            color: #c2185b;
            margin-bottom: 1rem;
        }

        .cart-empty {
            text-align: center;
            padding: 3rem;
        }

        .cart-empty i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        .cart-empty p {
            color: #666;
            margin-bottom: 2rem;
        }

        .cart-items {
            display: grid;
            gap: 2rem;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto auto;
            gap: 2rem;
            align-items: center;
            padding: 1.5rem;
            background: var(--primary-cream);
            border-radius: 10px;
        }

        .cart-item img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }

        .item-details h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .item-price {
            font-size: 1.1rem;
            color: #b28704;
            font-weight: 600;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .quantity-input {
            width: 60px;
            padding: 0.5rem;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .remove-btn {
            background: #ff4757;
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            background: #ff6b81;
            transform: translateY(-2px);
        }

        .cart-summary {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #eee;
            text-align: right;
        }

        .cart-total {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .cart-total span {
            color: #c2185b;
            font-weight: 600;
        }

        .checkout-btn {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            border: none;
            padding: 1rem 3rem;
            border-radius: 30px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkout-btn:hover {
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 214, 10, 0.4);
        }

        .btn {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            border: none;
            padding: 1rem 2rem;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 214, 10, 0.4);
        }

        .continue-shopping {
            display: inline-block;
            margin-top: 2rem;
            color: var(--text-dark);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .continue-shopping:hover {
            color: #c2185b;
        }

        @media (max-width: 768px) {
            .cart-section {
                padding: 4rem 5% 2rem;
            }

            .cart-item {
                grid-template-columns: 100px 1fr;
                gap: 1rem;
            }

            .quantity-controls {
                grid-column: 1 / -1;
                justify-content: center;
            }

            .remove-btn {
                grid-column: 1 / -1;
            }
        }
        footer {
            background: var(--primary-white);
            color: #b28704;
            text-align: center;
            padding: 1.5rem 0 1rem 0;
            font-size: 1rem;
            border-top: 1px solid #ffe082;
            margin-top: 2rem;
        }
        footer div {
            margin-bottom: 0.5rem;
        }
        footer a {
            color: #c2185b;
            margin: 0 0.5rem;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
        .back-shopping-btn {
            display: inline-block;
            margin-top: 1.2rem;
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            color: var(--text-dark);
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(255, 182, 193, 0.13);
            transition: all 0.3s;
        }
        .back-shopping-btn:hover {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: #c2185b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px #ffd6e055;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <section class="cart-section">
            <div class="cart-container">
                <div class="cart-header">
                    <h1>Your Shopping Cart</h1>
                </div>
                <?php if (empty($_SESSION['cart'])): ?>
                    <div class="cart-empty">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Your cart is currently empty.</p>
                        <a href="Products1.php" class="btn">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="cart-items">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <?php 
                                // **Robustness Fix: Ensure item has all keys before displaying**
                                if (!isset($item['product_id'], $item['image'], $item['name'], $item['price'], $item['quantity'])) {
                                    continue; // Skip invalid items
                                }
                            ?>
                            <div class="cart-item">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <div class="item-price">₹<?php echo htmlspecialchars($item['price']); ?></div>
                                </div>
                                <form method="post" class="quantity-controls">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($item['product_id']); ?>">
                                    <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" class="quantity-input">
                                    <button type="submit" name="update_quantity" class="update-btn"><i class="fas fa-sync-alt"></i></button>
                                </form>
                                <form method="post">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($item['product_id']); ?>">
                                    <button type="submit" name="remove_from_cart" class="remove-btn"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="cart-summary">
                        <p class="cart-total">Subtotal: <span>₹<?php echo number_format($total, 2); ?></span></p>
                        <?php if ($discount > 0): ?>
                            <p class="cart-total" style="color: #388e3c;">Discount: <span>- ₹<?php echo number_format($discount, 2); ?></span></p>
                            <p class="cart-total">Total: <span>₹<?php echo number_format($grand_total, 2); ?></span></p>
                        <?php else: ?>
                            <p class="cart-total">Total: <span>₹<?php echo number_format($total, 2); ?></span></p>
                            <?php if ($total <= 800): ?>
                                <p style="text-align: right; color: #c2185b; margin-top: 1rem;">Add ₹<?php echo number_format(800.01 - $total, 2); ?> more to your cart to get a 10% discount!</p>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if ($free_cupcake_eligible): ?>
                            <p class="cart-total" style="color: #388e3c; margin-top: 1rem; font-weight: bold;">
                                <i class="fas fa-gift"></i> Congratulations! You get a FREE Vanilla Cupcake with your order!
                            </p>
                        <?php elseif ($total > 800): ?>
                             <p style="text-align: right; color: #c2185b; margin-top: 1rem;">Add ₹<?php echo number_format(1500.01 - $total, 2); ?> more to get a free cupcake!</p>
                        <?php endif; ?>

                        <form action="checkout.php" method="POST" style="display: inline;">
                           <button type="submit" class="checkout-btn">Proceed to Checkout</button>
                        </form>
                        <a href="Products1.php" class="back-shopping-btn">Back to Shopping</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        <div>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
        &copy; <?php echo date('Y'); ?> SweetWhisk. All rights reserved.
    </footer>
</body>
</html> 