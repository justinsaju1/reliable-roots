<?php
$required_role = 'user';
include '../includes/session.php';
include '../includes/db.php';

$user_id = $_SESSION['id'];
$msg = "";

// Handle account deletion
if (isset($_POST['delete_account'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        session_destroy();
        header("Location: ../index.php?deleted=1");
        exit();
    } else {
        $msg = "<div class='alert alert-danger'>Failed to delete account.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Settings - Urban Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-5">
  <?= $msg ?>

  <h3 class="mb-4">Account Settings</h3>

  <!-- Logout -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Logout</h5>
      <p class="card-text">You can log out of your account from here.</p>
      <a href="../logout.php" class="btn btn-outline-primary">Logout</a>
    </div>
  </div>

  <!-- Delete Account -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title text-danger">Delete Account</h5>
      <p class="card-text">Once deleted, your account cannot be recovered.</p>
      <form method="POST" onsubmit="return confirm('Are you sure you want to permanently delete your account?');">
        <button type="submit" name="delete_account" class="btn btn-danger">Delete My Account</button>
      </form>
    </div>
  </div>

</div>

</body>
</html>
