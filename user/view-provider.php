<?php
session_start(); // No role check here
include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>Provider ID not found.</div>";
    exit;
}

$provider_id = intval($_GET['id']);

// Fetch provider details
$stmt = $conn->prepare("SELECT name, email, phone, profile_pic, bio, service_locations 
                        FROM users 
                        WHERE id = ? AND role = 'provider'");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-warning'>Provider not found.</div>";
    exit;
}

$provider = $result->fetch_assoc();

// Fetch provider's services + ratings
$services = $conn->query("
    SELECT s.id, s.name, s.price,
           ROUND(AVG(r.rating),1) AS avg_rating,
           COUNT(r.id) AS total_reviews
    FROM services s
    LEFT JOIN reviews r ON r.service_id = s.id
    WHERE s.provider_id = $provider_id
    GROUP BY s.id
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Provider Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .profile-pic { 
      width: 150px; 
      height: 150px; 
      object-fit: cover; 
      border-radius: 50%; 
    }
    .list-group-item a { color: inherit; }
    .list-group-item a:hover { text-decoration: underline; }
  </style>
</head>
<body class="bg-light">

<div class="container mt-5">
  <a href="dashboard.php" class="btn btn-secondary mb-4">← Back to Dashboard</a>

  <div class="card p-4 shadow-sm">
    <div class="row">
      <div class="col-md-3 text-center">
        <img src="../assets/images/<?= htmlspecialchars($provider['profile_pic']) ?>" class="profile-pic" alt="Provider Picture">
      </div>
      <div class="col-md-9">
        <h3><?= htmlspecialchars($provider['name']) ?></h3>
        <p><strong>Email:</strong> <?= htmlspecialchars($provider['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($provider['phone']) ?></p>
        <p><?= htmlspecialchars($provider['bio']) ?></p>

        <!-- Service Locations -->
        <?php if (!empty($provider['service_locations'])): ?>
          <p><strong>Service Locations:</strong></p>
          <div>
            <?php 
              $locations = array_map('trim', explode(',', $provider['service_locations']));
              foreach ($locations as $loc): 
            ?>
              <span class="badge bg-primary me-1 mb-1"><?= htmlspecialchars($loc) ?></span>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p><strong>Service Locations:</strong> <span class="text-muted">Not specified</span></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Services Offered -->
  <h5 class="mt-5 mb-3">Services Offered</h5>
  <?php if ($services->num_rows > 0): ?>
    <ul class="list-group">
      <?php while ($s = $services->fetch_assoc()): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <a href="service-details.php?id=<?= $s['id'] ?>" class="text-decoration-none">
              <strong><?= htmlspecialchars($s['name']) ?></strong>
            </a><br>
            <?php if (!is_null($s['avg_rating'])): ?>
              <small class="text-warning">⭐ <?= $s['avg_rating'] ?> / 5 (<?= $s['total_reviews'] ?> reviews)</small>
            <?php else: ?>
              <small class="text-muted">No ratings yet</small>
            <?php endif; ?>
          </div>
          <span class="fw-bold text-primary">₹<?= number_format($s['price'], 2) ?></span>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p class="text-muted">No services listed.</p>
  <?php endif; ?>
</div>

</body>   
</html>
