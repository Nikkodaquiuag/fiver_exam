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

  <title>Client Registration</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url("https://img.freepik.com/premium-photo/pastel-tone-purple-pink-blue-gradient-defocused-abstract-photo-smooth-lines_49683-4702.jpg?w=1380");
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
            <h2>Register as Client</h2>
            <a href="login.php" class="btn btn-outline-secondary">
              <i class="fas fa-arrow-left"></i> Back to Login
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
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <div class="form-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" class="form-control" id="contact_number" name="contact_number">
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
              </div>

              <button type="submit" class="btn btn-primary float-right mt-3" name="insertNewUserBtn">Register</button>

              <div class="form-group mt-4">
                <p>Already have an account? <a href="login.php">Login here!</a></p>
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
