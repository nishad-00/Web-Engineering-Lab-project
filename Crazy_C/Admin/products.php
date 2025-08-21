<?php
include("init.php");

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_product'])) {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $status = $_POST['status'];
        
        // Handle image upload
        $image_path = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $upload_dir = "../includes/assets/images/products/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $file_name = uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = 'includes/assets/images/products/' . $file_name;
                } else {
                    $error = "Failed to upload image!";
                }
            } else {
                $error = "Invalid image format! Please use JPG, PNG, GIF, or WebP.";
            }
        }
        
        if (empty($error)) {
            // Handle empty category_id properly
            $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
            
            $insert = $connect->prepare("INSERT INTO products (title, description, price, image, category_id, status, user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            
            if ($insert->execute([$title, $description, $price, $image_path, $category_id, $status, $admin['id']])) {
                $message = "Product added successfully!";
                $action = 'list';
            } else {
                $error = "Failed to add product!";
            }
        }
    }
    
    if (isset($_POST['edit_product'])) {
        $product_id = $_POST['product_id'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $status = $_POST['status'];
        
        // Handle image upload for edit
        $image_path = $_POST['current_image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $upload_dir = "../includes/assets/images/products/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $file_name = uniqid() . '.' . $file_extension;
                $upload_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    // Delete old image if exists
                    if (!empty($_POST['current_image']) && file_exists("../" . $_POST['current_image'])) {
                        unlink("../" . $_POST['current_image']);
                    }
                    $image_path = 'includes/assets/images/products/' . $file_name;
                } else {
                    $error = "Failed to upload image!";
                }
            } else {
                $error = "Invalid image format! Please use JPG, PNG, GIF, or WebP.";
            }
        }
        
        if (empty($error)) {
            // Handle empty category_id properly for updates
            $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
            
            $update = $connect->prepare("UPDATE products SET title = ?, description = ?, price = ?, image = ?, category_id = ?, status = ? WHERE id = ?");
            
            if ($update->execute([$title, $description, $price, $image_path, $category_id, $status, $product_id])) {
                $message = "Product updated successfully!";
                $action = 'list';
            } else {
                $error = "Failed to update product!";
            }
        }
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // Get product image to delete
    $stmt = $connect->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    $delete = $connect->prepare("DELETE FROM products WHERE id = ?");
    if ($delete->execute([$product_id])) {
        // Delete image file if exists
        if (!empty($product['image']) && file_exists("../" . $product['image'])) {
            unlink("../" . $product['image']);
        }
        $message = "Product deleted successfully!";
    } else {
        $error = "Failed to delete product!";
    }
}

// Get all products for listing
$products = $connect->query("SELECT p.*, c.title as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();

// Get categories for dropdown
$categories = $connect->query("SELECT * FROM categories WHERE status = '1' ORDER BY title")->fetchAll();

// Get product for editing
$edit_product = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $stmt = $connect->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $edit_product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - Admin Dashboard</title>
    <link href="/Crazy_C/includes/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Crazy_C/includes/assets/css/fontawesome.css">
    <link rel="stylesheet" href="/Crazy_C/includes/assets/css/templatemo-sixteen.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 15px 20px;
        }
        .sidebar .nav-link:hover {
            background: #495057;
        }
        .sidebar .nav-link.active {
            background: #007bff;
        }
        .product-image {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar">
            <div class="sidebar-sticky">
                <div class="text-center py-4">
                    <img src="/Crazy_C/includes/assets/images/crazy.png" alt="Logo" height="40" class="mb-2">
                    <h5 class="text-white">Admin Panel</h5>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fa fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="fa fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php">
                            <i class="fa fa-users"></i> User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">
                            <i class="fa fa-box"></i> Product Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">
                            <i class="fa fa-tags"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">
                            <i class="fa fa-shopping-cart"></i> Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="messages.php">
                            <i class="fa fa-envelope"></i> Messages
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">
                            <i class="fa fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main role="main" class="col-md-10 ml-sm-auto px-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Product Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="?action=add" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add New Product
                    </a>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($action == 'list'): ?>
                <!-- Product List -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fa fa-box"></i> All Products</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($product['image'])): ?>
                                                <img src="/Crazy_C/<?php echo htmlspecialchars($product['image']); ?>" alt="Product" class="product-image">
                                            <?php else: ?>
                                                <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="fa fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['title']); ?></td>
                                        <td><?php echo htmlspecialchars($product['category_name'] ?? 'No Category'); ?></td>
                                        <td>$<?php echo number_format($product['price'], 2); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $product['status'] == '1' ? 'success' : 'warning'; ?>">
                                                <?php echo $product['status'] == '1' ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($product['created_at'])); ?></td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="?action=delete&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($action == 'add'): ?>
                <!-- Add Product Form -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fa fa-plus"></i> Add New Product</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Product Title</label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="category_id" class="form-control">
                                            <option value="">Select Category (Optional)</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>">
                                                    <?php echo htmlspecialchars($category['title']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Product Image</label>
                                <input type="file" name="image" class="form-control-file" accept="image/*" onchange="previewImage(this)">
                                <small class="form-text text-muted">Supported formats: JPG, PNG, GIF, WebP</small>
                                <div id="imagePreview" class="mt-2"></div>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="add_product" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Add Product
                                </button>
                                <a href="products.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            <?php elseif ($action == 'edit' && $edit_product): ?>
                <!-- Edit Product Form -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fa fa-edit"></i> Edit Product</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($edit_product['image']); ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Product Title</label>
                                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit_product['title']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?php echo $edit_product['price']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="category_id" class="form-control">
                                            <option value="">Select Category (Optional)</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>" <?php echo $edit_product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($category['title']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" <?php echo $edit_product['status'] == '1' ? 'selected' : ''; ?>>Active</option>
                                            <option value="0" <?php echo $edit_product['status'] == '0' ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($edit_product['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Current Image</label>
                                <?php if (!empty($edit_product['image'])): ?>
                                    <div class="mb-2">
                                        <img src="/Crazy_C/<?php echo htmlspecialchars($edit_product['image']); ?>" alt="Current Image" class="preview-image">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control-file" accept="image/*" onchange="previewImage(this)">
                                <small class="form-text text-muted">Leave empty to keep current image. Supported formats: JPG, PNG, GIF, WebP</small>
                                <div id="imagePreview" class="mt-2"></div>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="edit_product" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update Product
                                </button>
                                <a href="products.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script src="/Crazy_C/includes/vendor/jquery/jquery.js"></script>
<script src="/Crazy_C/includes/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'preview-image';
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html> 