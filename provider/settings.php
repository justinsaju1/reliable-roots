<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];
$msg = "";

// Handle account deletion
if (isset($_POST['delete_account'])) {
    // Delete provider's services first (if required by foreign key)
    $conn->query("DELETE FROM services WHERE provider_id = $provider_id");

    // Delete user
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $provider_id);
    if ($stmt->execute()) {
        session_destroy();
        header("Location: ../index.php?msg=account_deleted");
        exit;
    } else {
        $msg = "<div class='alert alert-danger'>Failed to delete account.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Account Settings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Dashboard</a>
  </div>
</nav>

<div class="container mt-5">
  <?= $msg ?>
  <h3>Account Settings</h3>
  <hr>

  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Logout</h5>
      <p class="card-text">Click below to securely logout of your account.</p>
      <a href="../logout.php" class="btn btn-outline-secondary">Logout</a>
    </div>
  </div>

  <div class="card border-danger">
    <div class="card-body">
      <h5 class="card-title text-danger">Delete Account</h5>
      <p class="card-text">Once deleted, your profile and services cannot be recovered.</p>
      <form method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete your account? This action cannot be undone.')">
        <button type="submit" name="delete_account" class="btn btn-danger">Delete My Account</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
