<?php
session_start();

$cart_total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_total += $item['price'] * $item['quantity'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    if ($payment_method) {
        $_SESSION['payment_method'] = $payment_method;
        header("Location: convey.php");
        exit();
    }
}

require_once __DIR__ . '/db_connect.php';
// Fetch all products
$products_result = $conn->query("SELECT * FROM sw_products WHERE stock > 0 ORDER BY created_at DESC");
// Fetch distinct categories for the filter buttons
$categories_result = $conn->query("SELECT DISTINCT category FROM sw_products WHERE stock > 0 AND category IS NOT NULL AND category != '' ORDER BY category ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - SweetWhisk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Nunito:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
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
        .products-section {
            padding: 7rem 0 4rem 0;
            background: transparent;
        }
        .products-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .products-header h1 {
            font-family: 'Lobster', cursive;
            font-size: 2.8rem;
            color: #c2185b;
            margin-bottom: 1rem;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }
        .products-header h1::after {
            content: '';
            display: block;
            width: 80px;
            height: 6px;
            background: linear-gradient(90deg, var(--highlight-gold), var(--primary-pink));
            border-radius: 3px;
            margin: 0.7rem auto 0 auto;
        }
        .products-header p {
            font-family: 'Nunito', sans-serif;
            font-style: normal;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 1rem auto 0;
            line-height: 1.6;
            font-weight: 400;
            letter-spacing: 0;
            color: #6d4c41;
            text-shadow: none;
        }
        .category-filters {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
        }
        .category-btn {
            padding: 0.7rem 2rem;
            border: none;
            border-radius: 20px;
            background: var(--primary-cream);
            color: #c2185b;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            box-shadow: 0 2px 8px #ffd6e055;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.18s;
            outline: none;
        }
        .category-btn.active, .category-btn:hover {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            box-shadow: 0 6px 18px #ffd6e055;
            transform: translateY(-2px) scale(1.04);
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2.5rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        .product-card {
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 36px var(--primary-pink);
        }
        .product-card img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            display: block;
            border-radius: 50%;
            margin: 1.5rem auto 1rem;
            border: 5px solid var(--primary-pink);
            background: var(--primary-cream);
            box-shadow: 0 2px 12px var(--primary-pink);
            transition: transform 0.3s ease;
        }
        .product-card:hover img {
            transform: scale(1.05);
        }
        .product-card-content {
            padding: 0 1.2rem 1.2rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            text-align: center;
        }
        .product-card h4 {
            font-family: 'Lobster', cursive;
            font-size: 1.3rem;
            margin-top: 0;
            margin-bottom: 0.5rem;
            color: #c2185b;
            font-weight: 700;
        }
        .product-card .desc {
            font-family: 'Nunito', sans-serif;
            color: #6d4c41;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            flex-grow: 1;
            line-height: 1.5;
        }
        .product-card-footer {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--primary-pink);
        }
        .product-card .price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #b28704;
        }
        .add-cart-btn {
            background: var(--text-dark);
            color: var(--primary-white);
            border: none;
            border-radius: 10px;
            padding: 0;
            width: 40px;
            height: 40px;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .add-cart-btn:hover {
            background: #c2185b;
            transform: scale(1.1);
        }
        @media (max-width: 700px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
        <section class="products-section">
                <div class="products-header">
        <h1>Our Cakes</h1>
        <p>Browse our delicious range of cakes, donuts, cupcakes, and desserts. All freshly baked and beautifully decorated for your special moments!</p>
                </div>
                    <div class="category-filters">
        <button class="category-btn active" data-category="all">All</button>
        <?php if ($categories_result && $categories_result->num_rows > 0): ?>
            <?php while ($category_row = $categories_result->fetch_assoc()): ?>
                <button class="category-btn" data-category="<?php echo htmlspecialchars(strtolower($category_row['category'])); ?>">
                    <?php echo htmlspecialchars($category_row['category']); ?>
                </button>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
    <div class="products-grid">
        <?php if ($products_result && $products_result->num_rows > 0): ?>
            <?php while ($product = $products_result->fetch_assoc()): ?>
            <div class="product-card" data-category="<?php echo htmlspecialchars(strtolower($product['category'])); ?>">
                <img src="images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="product-card-content">
                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                    <div class="desc"><?php echo htmlspecialchars($product['description']); ?></div>
                    <div class="product-card-footer">
                        <span class="price">₹<?php echo number_format($product['price'], 2); ?></span>
                        <form action="cart1.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                            <input type="hidden" name="product_image" value="images/products/<?php echo htmlspecialchars($product['image']); ?>">
                            <button type="submit" name="add_to_cart" class="add-cart-btn"><i class="fas fa-cart-plus"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products available at the moment. Please check back later!</p>
        <?php endif; ?>
    </div>
</section>

    <?php include 'includes/footer_new.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterButtons = document.querySelectorAll('.category-btn');
            const productCards = document.querySelectorAll('.product-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', function () {
                    // Manage active state for buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');

                    const selectedCategory = this.getAttribute('data-category');

                    productCards.forEach(card => {
                        const cardCategory = card.getAttribute('data-category');
                        // Show card if 'All' is selected or if the card's category matches the selected category
                        if (selectedCategory === 'all' || cardCategory === selectedCategory) {
                            card.style.display = ''; // Revert to stylesheet's display property
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>