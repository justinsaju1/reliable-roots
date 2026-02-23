<?php
include 'includes/db.php';
session_start();

$msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $msg = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $password, $role);

        if ($stmt->execute()) {
            // Get the inserted user id using connection object
            $user_id = $conn->insert_id;

            // Set session variables to auto-login
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;

            // Redirect based on role
            if ($role === 'user') {
                header("Location: user/dashboard.php");
                exit;
            } elseif ($role === 'provider') {
                header("Location: provider/setup-services.php");
                exit;
            } else {
                // fallback redirect to login or home
                header("Location: login.php");
                exit;
            }
        } else {
            $msg = "Error during registration.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register - Urban Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
      background-color: #f8f9fa;
      font-family: 'Arial', sans-serif;
    }

    .container {
      max-width: 500px;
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

    footer {
      margin-top: 30px;
      text-align: center;
      color: #6c757d;
    }
  </style>
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">Create an Account</h2>
  <?php if ($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control" required maxlength="10"  pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Register As</label>
      <select name="role" class="form-control" required>
        <option value="user">User</option>
        <option value="provider">Service Provider</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Register</button>
    <div class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></div>
  </form>
</div>
</body>
</html>
