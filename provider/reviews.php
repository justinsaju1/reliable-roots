<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT r.rating, r.comment, r.review_date, u.name AS user_name, s.name AS service_name
    FROM reviews r
    JOIN services s ON r.service_id = s.id
    JOIN users u ON r.user_id = u.id
    WHERE s.provider_id = ?
    ORDER BY r.review_date DESC");

$stmt->bind_param("i", $provider_id);
$stmt->execute();
$reviews = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Reviews - Provider</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .star {
      color: gold;
      font-size: 1.2rem;
    }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Dashboard</a>
    <a href="settings.php" class="btn btn-outline-light">Settings</a>
  </div>
</nav>

<div class="container mt-4">
  <h3 class="mb-4">Customer Reviews</h3>

  <?php if ($reviews->num_rows > 0): ?>
    <?php while ($r = $reviews->fetch_assoc()): ?>
      <div class="card mb-3 shadow-sm">
        <div class="card-body">
          <h5 class="mb-1"><?= htmlspecialchars($r['service_name']) ?> 
            <span class="float-end">
              <?php for ($i = 0; $i < $r['rating']; $i++): ?>
                <span class="star">★</span>
              <?php endfor; ?>
              <?php for ($i = $r['rating']; $i < 5; $i++): ?>
                <span class="text-muted">☆</span>
              <?php endfor; ?>
            </span>
          </h5>
          <p class="mb-1 text-muted"><strong>By:</strong> <?= htmlspecialchars($r['user_name']) ?> | <?= $r['review_date'] ?></p>
          <p><?= htmlspecialchars($r['comment']) ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-secondary">No reviews received yet.</div>
  <?php endif; ?>
</div>

</body>
</html>
