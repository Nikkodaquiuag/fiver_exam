<?php 
require_once 'classloader.php';

// Fetch categories
$categories = $categoryObj->getCategories();
?>

<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #0077B6;">
  <a class="navbar-brand" href="index.php">Freelancer Panel</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">

      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
      <li class="nav-item"><a class="nav-link" href="your_proposals.php">Your Proposals</a></li>
      <li class="nav-item"><a class="nav-link" href="offers_from_clients.php">Offers From Clients</a></li>

      <!-- Categories Dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" 
           data-bs-toggle="dropdown" aria-expanded="false">
          Categories
        </a>
        <ul class="dropdown-menu" aria-labelledby="categoriesDropdown">

          <?php foreach ($categories as $cat): ?>
            <?php $subcategories = $subcategoryObj->getSubcategoriesByCategory($cat['category_id']); ?>

            <?php if (!empty($subcategories)): ?>
              <!-- Category with subcategories -->
              <li class="dropdown-submenu">
                <a class="dropdown-item dropdown-toggle" href="#">
                  <?= htmlspecialchars($cat['category_name']); ?>
                </a>
                <ul class="dropdown-menu">
                  <?php foreach ($subcategories as $sub): ?>
                    <li>
                      <a class="dropdown-item" href="category.php?subcategory=<?= $sub['subcategory_id']; ?>">
                        <?= htmlspecialchars($sub['subcategory_name']); ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php else: ?>
              <!-- Category without subcategories -->
              <li>
                <a class="dropdown-item" href="category.php?category=<?= $cat['category_id']; ?>">
                  <?= htmlspecialchars($cat['category_name']); ?>
                </a>
              </li>
            <?php endif; ?>

          <?php endforeach; ?>

        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<!-- CSS for nested dropdowns -->
<style>
  .dropdown-submenu {
    position: relative;
  }
  .dropdown-submenu > .dropdown-menu {
    top: 0;
    left: 100%;
    margin-top: -1px;
  }

  /* Show submenu on hover */
  .dropdown-submenu:hover > .dropdown-menu {
    display: block;
  }

  /* Show main dropdown on hover (desktop only) */
  @media (min-width: 992px) {
    .navbar .dropdown:hover > .dropdown-menu {
      display: block;
      margin-top: 0;
    }
  }
</style>
