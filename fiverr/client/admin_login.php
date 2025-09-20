<?php
require_once 'classloader.php';
session_start();

// If already logged in as admin, redirect to admin panel
if (isset($_SESSION['role']) && $_SESSION['role'] === 'fiverr_administrator') {
    header("Location: admin_panel.php");
    exit();
}

// Handle login
$error = '';
if (isset($_POST['loginBtn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $admin = $userObj->getUserByEmail($email);

    if ($admin && $admin['role'] === 'fiverr_administrator' && password_verify($password, $admin['password'])) {
        $_SESSION['user_id'] = $admin['user_id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = $admin['role'];

        header("Location: admin_panel.php");
        exit();
    } else {
        $error = "Invalid credentials or not an administrator.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fiverr Admin Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<style>
    body {
        font-family: "Arial";
        background-image: url("https://img.freepik.com/premium-photo/pastel-tone-purple-pink-blue-gradient-defocused-abstract-photo-smooth-lines_49683-4702.jpg?w=1380");
        background-size: cover;
        background-position: center;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .card {
        background: rgba(255,255,255,0.95);
        border-radius: 1rem;
        padding: 2rem;
    }
</style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <h3 class="text-center mb-4">Fiverr Administrator Login</h3>

                <?php if($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" name="loginBtn" class="btn btn-primary float-right">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
