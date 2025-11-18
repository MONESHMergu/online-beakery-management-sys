<?php
session_start();
require_once 'db_connect.php';

// Check if product ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: Products1.php");
    exit();
}

$product_id = (int)$_GET['id'];

// Get product details
try {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ? AND p.status = 'active'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        header("Location: Products1.php");
        exit();
    }
    
    $product = $result->fetch_assoc();
    
    // Sanitize data
    $product['name'] = htmlspecialchars($product['name']);
    $product['description'] = htmlspecialchars($product['description']);
    $product['price'] = floatval($product['price']);
    $product['quantity'] = intval($product['quantity']);
    $product['category_name'] = htmlspecialchars($product['category_name']);
    $product['image_url'] = !empty($product['image_url']) ? htmlspecialchars($product['image_url']) : 'images/default-product.jpg';
    
} catch (Exception $e) {
    header("Location: Products1.php");
    exit();
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Vigges</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-color: #45a049;
            --secondary-color: #357abd;
            --text-color: #333;
            --text-light: #666;
            --bg-color: #f8f9fa;
            --border-color: #e0e0e0;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        body {
            background: var(--bg-color);
            min-height: 100vh;
        }

        .product-section {
            padding: 6rem 8% 4rem;
            min-height: 100vh;
        }

        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px var(--shadow-color);
            overflow: hidden;
        }

        .product-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            padding: 2rem;
        }

        .product-image-container {
            position: relative;
            width: 100%;
            padding-bottom: 100%;
            overflow: hidden;
            border-radius: 12px;
            background: #f8f9fa;
        }

        .product-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-image:hover {
            transform: scale(1.05);
        }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .product-category {
            color: var(--primary-color);
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-color);
            line-height: 1.2;
        }

        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-price::before {
            content: '₹';
            font-size: 0.8em;
            font-weight: 500;
        }

        .product-description {
            color: var(--text-light);
            font-size: 1.1rem;
            line-height: 1.6;
            margin: 1rem 0;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1rem 0;
        }

        .stock-badge {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .stock-in {
            background: #d4edda;
            color: #155724;
        }

        .stock-out {
            background: #f8d7da;
            color: #721c24;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1rem 0;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 50%;
            background: var(--bg-color);
            color: var(--text-color);
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        .quantity-input {
            width: 60px;
            height: 40px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
            font-size: 1rem;
            font-weight: 500;
        }

        .add-to-cart {
            padding: 1rem 2rem;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(69, 160, 73, 0.3);
        }

        .add-to-cart:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .product-meta {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-light);
        }

        .meta-item i {
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .product-content {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 1.5rem;
            }

            .product-title {
                font-size: 2rem;
            }

            .product-price {
                font-size: 1.8rem;
            }

            .product-description {
                font-size: 1rem;
            }

            .product-meta {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <section class="product-section">
            <div class="product-container">
                <div class="product-content">
                    <div class="product-image-container">
                        <img src="<?php echo $product['image_url']; ?>" 
                             alt="<?php echo $product['name']; ?>" 
                             class="product-image"
                             onerror="this.src='images/default-product.jpg'">
                    </div>
                    
                    <div class="product-details">
                        <div class="product-category"><?php echo $product['category_name']; ?></div>
                        <h1 class="product-title"><?php echo $product['name']; ?></h1>
                        <div class="product-price"><?php echo number_format($product['price'], 2); ?></div>
                        
                        <div class="product-stock">
                            <span class="stock-badge <?php echo $product['quantity'] > 0 ? 'stock-in' : 'stock-out'; ?>">
                                <?php echo $product['quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                            </span>
                            <?php if ($product['quantity'] > 0): ?>
                                <span class="stock-quantity">(<?php echo $product['quantity']; ?> available)</span>
                            <?php endif; ?>
                        </div>

                        <p class="product-description"><?php echo $product['description']; ?></p>

                        <?php if ($product['quantity'] > 0): ?>
                            <form action="cart1.php" method="POST" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
                                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                <input type="hidden" name="product_image" value="<?php echo $product['image_url']; ?>">
                                
                                <div class="quantity-selector">
                                    <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                                    <input type="number" name="quantity" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                                    <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                                </div>

                                <button type="submit" name="add_to_cart" class="add-to-cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="add-to-cart" disabled>
                                <i class="fas fa-times"></i>
                                Out of Stock
                            </button>
                        <?php endif; ?>

                        <div class="product-meta">
                            <div class="meta-item">
                                <i class="fas fa-truck"></i>
                                <span>Free Shipping</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-undo"></i>
                                <span>30 Days Return</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure Payment</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script>
        // Quantity selector functionality
        const quantityInput = document.getElementById('quantity');
        const maxQuantity = <?php echo $product['quantity']; ?>;

        function decreaseQuantity() {
            const currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        }

        function increaseQuantity() {
            const currentValue = parseInt(quantityInput.value);
            if (currentValue < maxQuantity) {
                quantityInput.value = currentValue + 1;
            }
        }

        // Validate quantity input
        quantityInput.addEventListener('change', function() {
            let value = parseInt(this.value);
            if (isNaN(value) || value < 1) {
                value = 1;
            } else if (value > maxQuantity) {
                value = maxQuantity;
            }
            this.value = value;
        });

        // Add to cart animation
        document.querySelector('.add-to-cart-form')?.addEventListener('submit', function(e) {
            const button = this.querySelector('.add-to-cart');
            button.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.style.backgroundColor = '#2ecc71';
            
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
                button.style.backgroundColor = '';
            }, 1500);
        });
    </script>
</body>
</html> 