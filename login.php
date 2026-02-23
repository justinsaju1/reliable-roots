<?php
include 'includes/db.php';
session_start();

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $hashedPassword, $role);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($pass, $hashedPassword)) {
            $_SESSION['id']   = $id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            // Redirect based on role
            if ($role === 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($role === 'provider') {
                header("Location: provider/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            $msg = "Incorrect password!";
        }
    } else {
        $msg = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Reliable Roots</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Arial', sans-serif;
    }
    .container {
      max-width: 400px;
      margin-top: 100px;
    }
    h2 {
      color: #007bff;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    .btn-primary {
      background-color: #007bff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    .alert {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
<div class="container">
  <h2 class="text-center mb-4">Login</h2>
  <?php if ($msg): ?>
    <div class="alert alert-danger"><?= $msg ?></div>
  <?php endif; ?>
  
  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
      <div class="mt-1">
        <a href="forgot-password.php" class="text-decoration-none small text-primary">Forgot Password?</a>
      </div>
    </div>
    <button type="submit" class="btn btn-primary w-100">Login</button>
    <div class="mt-3 text-center">Don't have an account? <a href="register.php">Register</a></div>
  </form>
</div>
</body>
</html>
