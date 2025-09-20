<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include classloader
require_once 'classloader.php';

// Only allow Fiverr Administrator
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: index.php");
    exit();
}

// Initialize objects
$categoryObj = new Category();
$subcategoryObj = new Subcategory();

// Handle form submission for adding category
if (isset($_POST['addCategory'])) {
    $category_name = trim($_POST['category_name']);
    if ($category_name !== '') {
        if ($categoryObj->createCategory($category_name)) {
            $message = "Category '$category_name' added successfully!";
        } else {
            $error = "Failed to add category '$category_name'.";
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}

// Fetch all categories
$categories = $categoryObj->getCategories();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
<div class="container">
    <h1>Manage Categories</h1>

    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add Category Form -->
    <form method="POST" class="form-inline mb-4">
        <input type="text" name="category_name" class="form-control mr-2" placeholder="Category Name" required>
        <button type="submit" name="addCategory" class="btn btn-primary">Add Category</button>
    </form>

    <!-- List of Categories -->
    <h2>Existing Categories</h2>
    <?php if (!empty($categories)): ?>
        <ul class="list-group">
            <?php foreach ($categories as $cat): ?>
                <li class="list-group-item">
                    <?= htmlspecialchars($cat['category_name']); ?>
                    <a href="manage_subcategories.php?category_id=<?= $cat['category_id']; ?>" class="btn btn-sm btn-secondary float-right">Manage Subcategories</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No categories added yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
