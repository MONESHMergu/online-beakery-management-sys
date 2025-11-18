<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products - Vigges</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(120deg, #e0e7ff 0%, #f8fafc 100%);
        }
        .main-content {
            padding: 2rem 0;
            min-height: 100vh;
        }
        .products-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .card.product-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            transition: transform 0.15s, box-shadow 0.15s;
            padding: 0.5rem 0.5rem 1rem 0.5rem;
        }
        .card.product-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        }
        .card-img-top {
            border-radius: 0.75rem;
            margin-top: 0.5rem;
        }
        .product-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .product-category {
            font-size: 0.95rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        .product-description {
            font-size: 0.95rem;
            color: #6c757d;
            min-height: 40px;
        }
        .product-price {
            font-size: 1.1rem;
            font-weight: 500;
            color: #2563eb;
        }
        .badge {
            font-size: 0.9em;
        }
        .btn-group .btn {
            min-width: 38px;
        }
        .btn-action {
            transition: background 0.15s, color 0.15s;
        }
        .btn-action:hover {
            filter: brightness(0.95);
        }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        @media (max-width: 767px) {
            .header-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }

        /* New styles for edit modal */
        .modal-content {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .modal-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border-radius: 1rem 1rem 0 0;
            padding: 1.5rem;
        }
        .modal-header .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }
        .modal-body {
            padding: 2rem;
        }
        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .input-group-text {
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #6b7280;
        }
        .img-thumbnail {
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            padding: 0.25rem;
            background-color: #f9fafb;
        }
        .modal-footer {
            border-top: 1px solid #e5e7eb;
            padding: 1.5rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }
        .btn-secondary {
            background-color: #f3f4f6;
            color: #374151;
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            background-color: #e5e7eb;
        }
        .image-upload-container {
            border: 2px dashed #e5e7eb;
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: center;
            background-color: #f9fafb;
            transition: all 0.2s;
        }
        .image-upload-container:hover {
            border-color: #4f46e5;
            background-color: #f3f4f6;
        }
        .image-preview-container {
            margin-top: 1rem;
            text-align: center;
        }
        .image-preview-container img {
            max-height: 200px;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group:last-child {
            margin-bottom: 0;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
        }
        .status-badge.active {
            background-color: #dcfce7;
            color: #166534;
        }
        .status-badge.inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }
        @media (max-width: 767px) {
            .header-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            .modal-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid main-content">
        <div class="products-container">
            <div class="header-bar">
                <h1 class="h3 fw-bold mb-0">Manage Products</h1>
                <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus me-2"></i> Add New Product
                </button>
            </div>
            <!-- Products Grid -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
                <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card product-card h-100">
                        <img src="<?php echo base_url('uploads/products/' . $product->image); ?>" 
                             class="card-img-top" 
                             alt="<?php echo $product->name; ?>"
                             style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="product-title"><?php echo $product->name; ?></div>
                            <div class="product-category mb-1">
                                <?php echo isset($product->category) ? htmlspecialchars($product->category) : '—'; ?>
                            </div>
                            <div class="product-description mb-2">
                                <?php echo isset($product->description) ? htmlspecialchars(substr($product->description, 0, 60)) . (strlen($product->description) > 60 ? '...' : '') : ''; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 mt-auto">
                                <span class="product-price">$<?php echo number_format($product->price, 2); ?></span>
                                <span class="badge bg-<?php echo $product->stock > 0 ? 'success' : 'danger'; ?>">
                                    Stock: <?php echo $product->stock; ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-<?php echo $product->status ? 'success' : 'danger'; ?>">
                                    <?php echo $product->status ? 'Active' : 'Inactive'; ?>
                                </span>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-info btn-action" 
                                            onclick="editProduct(<?php echo $product->id; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-action" 
                                            onclick="deleteProduct(<?php echo $product->id; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addProductForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="productName" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="productName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="productPrice" class="form-label">Price</label>
                            <input type="number" class="form-control" id="productPrice" name="price" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="productStock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="productStock" name="stock" required>
                        </div>
                        <div class="mb-3">
                            <label for="productImage" class="form-label">Product Image</label>
                            <input type="file" class="form-control" id="productImage" name="image" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label for="productDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="productDescription" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="productStatus" name="status" checked>
                            <label class="form-check-label" for="productStatus">Active</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveProduct()">Save Product</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div class="modal fade" id="editProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editProductForm" enctype="multipart/form-data">
                        <input type="hidden" id="editProductId" name="id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="editProductName" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="editProductName" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="editProductPrice" class="form-label">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="editProductPrice" name="price" step="0.01" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="editProductStock" class="form-label">Stock</label>
                                    <input type="number" class="form-control" id="editProductStock" name="stock" required>
                                </div>
                                <div class="form-group">
                                    <label for="editProductCategory" class="form-label">Category</label>
                                    <select class="form-select" id="editProductCategory" name="category">
                                        <option value="">Select Category</option>
                                        <option value="vegetables">Vegetables</option>
                                        <option value="fruits">Fruits</option>
                                        <option value="dairy">Dairy</option>
                                        <option value="meat">Meat</option>
                                        <option value="bakery">Bakery</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="editProductImage" class="form-label">Product Image</label>
                                    <div class="image-upload-container">
                                        <input type="file" class="form-control" id="editProductImage" name="image" accept="image/*">
                                        <div class="image-preview-container mt-3">
                                            <img id="editProductImagePreview" src="" alt="Product Image" style="display: none;">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="editProductDescription" class="form-label">Description</label>
                                    <textarea class="form-control" id="editProductDescription" name="description" rows="4"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="editProductStatus" class="form-label">Status</label>
                                    <select class="form-select" id="editProductStatus" name="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="updateProduct()">Update Product</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script>
        function editProduct(id) {
            // Fetch product details
            fetch(`<?php echo base_url('admin/get_product/'); ?>${id}`)
                .then(response => response.json())
                .then(product => {
                    // Populate form fields
                    document.getElementById('editProductId').value = product.id;
                    document.getElementById('editProductName').value = product.name;
                    document.getElementById('editProductPrice').value = product.price;
                    document.getElementById('editProductStock').value = product.stock;
                    document.getElementById('editProductCategory').value = product.category || '';
                    document.getElementById('editProductDescription').value = product.description || '';
                    document.getElementById('editProductStatus').value = product.status ? '1' : '0';
                    
                    // Show current image
                    const imagePreview = document.getElementById('editProductImagePreview');
                    if (product.image) {
                        imagePreview.src = `<?php echo base_url('uploads/products/'); ?>${product.image}`;
                        imagePreview.style.display = 'block';
                    } else {
                        imagePreview.style.display = 'none';
                    }
                    
                    // Show modal
                    new bootstrap.Modal(document.getElementById('editProductModal')).show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load product details');
                });
        }

        function updateProduct() {
            const form = document.getElementById('editProductForm');
            const formData = new FormData(form);
            
            fetch('<?php echo base_url('admin/update_product'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product updated successfully');
                    location.reload();
                } else {
                    alert(data.error || 'Failed to update product');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the product');
            });
        }

        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                fetch(`<?php echo base_url('admin/delete_product/'); ?>${id}`, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Product deleted successfully');
                        location.reload();
                    } else {
                        alert(data.error || 'Failed to delete product');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the product');
                });
            }
        }

        // Preview image when selected
        document.getElementById('editProductImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imagePreview = document.getElementById('editProductImagePreview');
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html> 