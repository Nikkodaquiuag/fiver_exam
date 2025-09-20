<?php
require_once 'classloader.php';
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <title>Client Login</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url("https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1074&auto=format&fit=crop");
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }
    .card-header h2 {
      margin-bottom: 0;
    }
    @media (max-width: 768px) {
      .card-header {
        flex-direction: column;
        text-align: center;
      }
      .card-header h2 {
        margin-bottom: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 p-5">
        <div class="card shadow">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h2>Client Login</h2>
            <a href="../index.php" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left"></i> Back to Homepage
            </a>
          </div>
          <div class="card-body">
            <!-- Display session messages -->
            <?php if (!empty($_SESSION['message'])): 
                $alertType = ($_SESSION['status'] ?? '') === '200' ? 'success' : 'danger';
            ?>
              <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['message']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            <?php 
              unset($_SESSION['message'], $_SESSION['status']); 
            endif; 
            ?>

            <form action="core/handleForms.php" method="POST">
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary float-right" name="loginUserBtn">
                  Login
                </button>
              </div>
              <div class="form-group mt-4">
                <p>Don't have an account? <a href="register.php">Register here!</a></p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
