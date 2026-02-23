<?php
include 'includes/db.php';
session_start();

// Fetch admin details
$admin = $conn->query("SELECT name, email, phone FROM users WHERE role = 'admin' LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Forgot Password - Reliable Roots</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }
    .container {
      max-width: 500px;
      margin-top: 80px;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
<div class="container">
  <div class="card p-4">
    <h3 class="text-center text-primary mb-3">Forgot Password?</h3>
    <p class="text-center">If you forgot your password, please contact our admin to reset it for you.</p>
    <hr>
    <h5 class="text-secondary">Admin Contact</h5>
    <p><strong>Name:</strong> <?= htmlspecialchars($admin['name']) ?></p>
    <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($admin['email']) ?>"><?= htmlspecialchars($admin['email']) ?></a></p>
   
    <div class="text-center mt-4">
      <a href="login.php" class="btn btn-secondary">← Back to Login</a>
    </div>
  </div>
</div>
</body>
</html>
