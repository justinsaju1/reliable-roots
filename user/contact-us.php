<?php
$required_role = 'user';
include '../includes/session.php';
include '../includes/db.php';

// Fetch admin details
$adminQuery = $conn->query("SELECT name, email, phone FROM users WHERE role = 'admin' LIMIT 1");
$admin = $adminQuery->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Reliable Roots</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
    <div class="d-flex">
      
      <a href="settings.php" class="btn btn-outline-danger">Settings</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="card shadow-sm p-4">
    <h2 class="mb-3 text-center text-primary">Thank You for Choosing Reliable Roots! 🌿</h2>
    <p class="lead text-center mb-4">
      At <strong>Reliable Roots</strong>, we believe every home has its own story — and we're here to make yours truly special.  
      From the very first booking to the final service, our mission is to deliver trust, comfort, and excellence at every step.  
    </p>

    <hr>

    <h4 class="mt-4">📞 Contact Our Admin</h4>
    <?php if ($admin): ?>
      <p><strong>Name:</strong> <?= htmlspecialchars($admin['name']) ?></p>
      <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($admin['email']) ?>"><?= htmlspecialchars($admin['email']) ?></a></p>
      <p><strong>Phone:</strong> <a href="tel:<?= htmlspecialchars($admin['phone']) ?>"><?= htmlspecialchars($admin['phone']) ?></a></p>
    <?php else: ?>
      <p class="text-muted">Admin details are currently unavailable.</p>
    <?php endif; ?>

    <hr>

    <p class="mb-0 text-center text-muted">
      We look forward to serving you and making your home shine brighter than ever ✨  
    </p>
  </div>
</div>

</body>
</html>
