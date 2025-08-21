<?php
include("init.php");

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_category'])) {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $status = $_POST['status'];
        
        // Check if category title already exists
        $check = $connect->prepare("SELECT id FROM categories WHERE title = ?");
        $check->execute([$title]);
        
        if ($check->rowCount() > 0) {
            $error = "Category title already exists!";
        } else {
            $insert = $connect->prepare("INSERT INTO categories (title, description, status, created_at) VALUES (?, ?, ?, NOW())");
            
            if ($insert->execute([$title, $description, $status])) {
                $message = "Category added successfully!";
                $action = 'list';
            } else {
                $error = "Failed to add category!";
            }
        }
    }
    
    if (isset($_POST['edit_category'])) {
        $category_id = $_POST['category_id'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $status = $_POST['status'];
        
        // Check if category title exists for other categories
        $check = $connect->prepare("SELECT id FROM categories WHERE title = ? AND id != ?");
        $check->execute([$title, $category_id]);
        
        if ($check->rowCount() > 0) {
            $error = "Category title already exists!";
        } else {
            $update = $connect->prepare("UPDATE categories SET title = ?, description = ?, status = ? WHERE id = ?");
            
            if ($update->execute([$title, $description, $status, $category_id])) {
                $message = "Category updated successfully!";
                $action = 'list';
            } else {
                $error = "Failed to update category!";
            }
        }
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $category_id = $_GET['id'];
    
    // Check if category has products
    $check_products = $connect->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
    $check_products->execute([$category_id]);
    $product_count = $check_products->fetchColumn();
    
    if ($product_count > 0) {
        $error = "Cannot delete category! It has {$product_count} product(s) associated with it.";
    } else {
        $delete = $connect->prepare("DELETE FROM categories WHERE id = ?");
        if ($delete->execute([$category_id])) {
            $message = "Category deleted successfully!";
        } else {
            $error = "Failed to delete category!";
        }
    }
}

// Get all categories for listing
$categories = $connect->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.created_at DESC")->fetchAll();

// Get category for editing
$edit_category = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $category_id = $_GET['id'];
    $stmt = $connect->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $edit_category = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management - Admin Dashboard</title>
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
                        <a class="nav-link" href="products.php">
                            <i class="fa fa-box"></i> Product Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="categories.php">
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
                <h1 class="h2">Category Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="?action=add" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Add New Category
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
                <!-- Category List -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fa fa-tags"></i> All Categories</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Products</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo $category['id']; ?></td>
                                        <td><?php echo htmlspecialchars($category['title']); ?></td>
                                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                                        <td>
                                            <span class="badge badge-info"><?php echo $category['product_count']; ?> products</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo $category['status'] == '1' ? 'success' : 'warning'; ?>">
                                                <?php echo $category['status'] == '1' ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <?php if ($category['product_count'] == 0): ?>
                                            <a href="?action=delete&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this category?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                            <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled title="Cannot delete category with products">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($action == 'add'): ?>
                <!-- Add Category Form -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fa fa-plus"></i> Add New Category</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Category Title</label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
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
                                <button type="submit" name="add_category" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Add Category
                                </button>
                                <a href="categories.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            <?php elseif ($action == 'edit' && $edit_category): ?>
                <!-- Edit Category Form -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fa fa-edit"></i> Edit Category</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Category Title</label>
                                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($edit_category['title']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" <?php echo $edit_category['status'] == '1' ? 'selected' : ''; ?>>Active</option>
                                            <option value="0" <?php echo $edit_category['status'] == '0' ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($edit_category['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="edit_category" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update Category
                                </button>
                                <a href="categories.php" class="btn btn-secondary">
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
</body>
</html> 