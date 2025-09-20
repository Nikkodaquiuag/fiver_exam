<?php
require_once 'classloader.php';
session_start();

// Only allow admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: admin_login.php");
    exit();
}

// Initialize objects
$categoryObj = new Category();
$subcategoryObj = new Subcategory();

// Handle add category
if (isset($_POST['addCategory'])) {
    $name = htmlspecialchars($_POST['category_name']);
    if ($categoryObj->createCategory($name)) {
        $message = "Category added successfully!";
    } else {
        $error = "Failed to add category.";
    }
}

// Handle add subcategory
if (isset($_POST['addSubcategory'])) {
    $category_id = $_POST['category_id'];
    $name = htmlspecialchars($_POST['subcategory_name']);
    if ($subcategoryObj->createSubcategory($category_id, $name)) {
        $message = "Subcategory added successfully!";
    } else {
        $error = "Failed to add subcategory.";
    }
}

// Fetch existing categories and subcategories
$categories = $categoryObj->getCategories();
$subcategories = $subcategoryObj->getAllSubcategories(); // ✅ Updated method name
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fiverr Admin Panel</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<style>
    body {
        font-family: "Arial";
        background-image: url("https://img.freepik.com/premium-photo/pastel-tone-purple-pink-blue-gradient-defocused-abstract-photo-smooth-lines_49683-4702.jpg?w=1380");
        background-size: cover;
        background-position: center;
        min-height: 100vh;
        padding-top: 50px;
    }
    .card {
        background: rgba(255,255,255,0.95);
        border-radius: 1rem;
        padding: 2rem;
        margin-bottom: 30px;
    }
</style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Welcome, Fiverr Administrator</h1>
        <a href="core/handleForms.php?logoutUserBtn=1" class="btn btn-danger">Logout</a>
    </div>

    <?php if(isset($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message); ?></div>
    <?php elseif(isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Add Category -->
        <div class="col-md-6">
            <div class="card">
                <h3>Add Category</h3>
                <form method="POST">
                    <input type="text" name="category_name" class="form-control mb-2" placeholder="Category Name" required>
                    <button type="submit" name="addCategory" class="btn btn-primary">Add Category</button>
                </form>

                <h5 class="mt-4">Existing Categories</h5>
                <ul class="list-group">
                    <?php foreach($categories as $cat): ?>
                        <li class="list-group-item"><?= htmlspecialchars($cat['category_name']); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Add Subcategory -->
        <div class="col-md-6">
            <div class="card">
                <h3>Add Subcategory</h3>
                <form method="POST">
                    <select name="category_id" class="form-control mb-2" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['category_id']; ?>"><?= htmlspecialchars($cat['category_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="subcategory_name" class="form-control mb-2" placeholder="Subcategory Name" required>
                    <button type="submit" name="addSubcategory" class="btn btn-success">Add Subcategory</button>
                </form>

                <h5 class="mt-4">Existing Subcategories</h5>
                <ul class="list-group">
                    <?php foreach($subcategories as $sub): ?>
                        <li class="list-group-item">
                            <?= htmlspecialchars($sub['subcategory_name']); ?> (Category: <?= htmlspecialchars($categoryObj->getCategory($sub['category_id'])['category_name']); ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>
