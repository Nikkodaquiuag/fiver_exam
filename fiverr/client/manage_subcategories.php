<?php
require_once 'classloader.php';
session_start();

// Initialize objects
$categoryObj = new Category();

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: index.php");
    exit();
}

// Handle form submission for adding category
if (isset($_POST['addCategory'])) {
    $name = htmlspecialchars(trim($_POST['category_name']));
    if ($name !== '') {
        if ($categoryObj->createCategory($name)) {
            $message = "Category added successfully!";
        } else {
            $error = "Failed to add category.";
        }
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
        <div class="alert alert-success"><?= $message ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="form-inline mb-4">
        <input type="text" name="category_name" class="form-control mr-2" placeholder="Category Name" required>
        <button type="submit" name="addCategory" class="btn btn-primary">Add Category</button>
    </form>

    <h2>Existing Categories</h2>
    <ul class="list-group">
        <?php foreach ($categories as $cat): ?>
            <li class="list-group-item"><?= htmlspecialchars($cat['category_name']); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
</body>
</html>
