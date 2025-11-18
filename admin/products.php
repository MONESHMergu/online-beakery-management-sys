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
    // First, get the image filename to delete it from the server
    $product_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT image FROM sw_products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        if ($product['image'] && file_exists(__DIR__ . '/../images/products/' . $product['image'])) {
            unlink(__DIR__ . '/../images/products/' . $product['image']);
        }
    }

    $delete_sql = "DELETE FROM sw_products WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $product_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Product deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error deleting product.";
    }
    header("Location: products.php");
    exit();
}

// Handle form submission for adding a new product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $image_name = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = __DIR__ . "/../images/products/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_extension = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $image_name = uniqid('prod_') . '.' . $image_extension;
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $insert_sql = "INSERT INTO sw_products (name, description, price, category, stock, image) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ssdsis", $name, $description, $price, $category, $stock, $image_name);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Product \"".htmlspecialchars($name)."\" added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding product.";
    }
    // Redirect to clear the POST data and prevent resubmission
    header("Location: products.php");
    exit();
}

// Handle search
$search_term = '';
if (isset($_GET['search'])) {
    $search_term = trim($_GET['search']);
    $products_sql = "SELECT * FROM sw_products WHERE name LIKE ? OR category LIKE ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($products_sql);
    $search_param = "%" . $search_term . "%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $products_result = $stmt->get_result();
} else {
    // Fetch all products if no search
    $products_sql = "SELECT * FROM sw_products ORDER BY created_at DESC";
    $products_result = $conn->query($products_sql);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - SweetWhisk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="container">
        <?php include 'admin_sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1>Manage Products</h1>
                <button id="show-add-form-btn" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Product
                </button>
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

            <div class="card" id="add-product-container" style="display: none;">
                <div class="card-header">
                    <h2>Add New Product</h2>
                </div>
                <div class="card-body">
                    <form action="products.php" method="POST" class="add-product-form" enctype="multipart/form-data">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Product Name</label>
                                <input type="text" id="name" name="name" placeholder="e.g., Chocolate Cake" required>
                            </div>
                            <div class="form-group">
                                <label for="price">Price</label>
                                <input type="number" id="price" step="0.01" name="price" placeholder="e.g., 25.00" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="category">Category</label>
                                <input type="text" id="category" name="category" placeholder="e.g., Cakes" required>
                            </div>
                            <div class="form-group">
                                <label for="stock">Stock</label>
                                <input type="number" id="stock" name="stock" placeholder="e.g., 50" required>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="description">Product Description</label>
                            <textarea id="description" name="description" placeholder="A short description of the product" required></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label for="image">Product Image</label>
                            <input type="file" id="image" name="image" accept="image/*" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Existing Products</h2>
                    <div class="search-container">
                        <form action="products.php" method="GET">
                            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search_term); ?>">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($products_result->num_rows > 0): ?>
                                <?php while ($product = $products_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="../images/products/<?php echo htmlspecialchars($product['image'] ?? 'default.png'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumbnail">
                                    </td>
                                    <td><?php echo $product['id']; ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                    <td><?php echo $product['stock']; ?></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td>
                                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <a href="products.php?action=delete&id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">No products found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('show-add-form-btn').addEventListener('click', function() {
            var formContainer = document.getElementById('add-product-container');
            if (formContainer.style.display === 'none') {
                formContainer.style.display = 'block';
                this.innerHTML = '<i class="fas fa-minus"></i> Hide Form';
            } else {
                formContainer.style.display = 'none';
                this.innerHTML = '<i class="fas fa-plus"></i> Add New Product';
            }
        });
    </script>
</body>
</html>
