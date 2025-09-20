<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure category and subcategory objects exist
if (!isset($categoryObj) || !isset($subcategoryObj)) {
    throw new Exception("Category and Subcategory objects are not initialized.");
}

// Fetch all categories and all subcategories
$categories = $categoryObj->getCategories();
$subcategories = $subcategoryObj->getAllSubcategories();
?>

<nav class="navbar navbar-expand-lg navbar-dark p-3" style="background-color: #023E8A;">
    <a class="navbar-brand" href="index.php">Client Panel</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <!-- Single Dropdown for All Categories -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownCategories" role="button" 
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Categories
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdownCategories">
                    <?php foreach ($categories as $category): ?>
                        <h6 class="dropdown-header"><?= htmlspecialchars($category['category_name']); ?></h6>
                        <?php foreach ($subcategories as $subcat): ?>
                            <?php if ($subcat['category_id'] == $category['category_id']): ?>
                                <a class="dropdown-item" href="index.php?subcategory_id=<?= $subcat['subcategory_id']; ?>">
                                    <?= htmlspecialchars($subcat['subcategory_name']); ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <div class="dropdown-divider"></div>
                    <?php endforeach; ?>
                </div>
            </li>

            <!-- Other static links -->
            <li class="nav-item">
                <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">Profile</a>
            </li>

            <!-- Admin link -->
            <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'fiverr_administrator'): ?>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="manage_categories.php">Fiverr Admin Panel</a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Logout -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
            </li>
        </ul>
    </div>
</nav>
