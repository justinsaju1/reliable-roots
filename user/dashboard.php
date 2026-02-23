<?php
$required_role = 'user';
include '../includes/session.php';
include '../includes/db.php';

// Fetch services with provider name
$sql = "SELECT s.*, u.name AS provider_name,
        (SELECT ROUND(AVG(r.rating),1) FROM reviews r WHERE r.service_id = s.id) AS avg_rating,
        (SELECT COUNT(*) FROM reviews r WHERE r.service_id = s.id) AS total_reviews
        FROM services s
        JOIN users u ON s.provider_id = u.id
        ORDER BY s.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard - Reliable Roots</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Reliable Roots</a>
    <div class="d-flex">
      <span class="text-white me-3">Welcome, <?= $_SESSION['name'] ?> 👋</span>
      
      <a href="settings.php" class="btn btn-outline-danger">Settings</a>
    </div>
  </div>
</nav>

<!-- Welcome Banner -->
<section class="bg-primary text-white text-center py-5 mb-0">
  <div class="container">
    <h1 class="display-5 fw-bold">Welcome to Reliable Roots</h1>
    <p class="lead">Crafting Comfort. Delivering Trust</p>
  </div>
</section>

<!-- Top Nav for Sections -->
<div class="bg-white shadow-sm border-bottom mb-4">
  <div class="container py-2">
    <ul class="nav nav-pills justify-content-center">
      <li class="flex-sm-fill text-sm-center nav-link">
        <a class="flex-sm-fill text-sm-center nav-link" href="profile.php">Profile</a>
      </li>
      <li class="flex-sm-fill text-sm-center nav-link">
        <a class="flex-sm-fill text-sm-center nav-link" href="bookings.php">Bookings</a>
      </li>
      <li class="flex-sm-fill text-sm-center nav-link">
        <a class="flex-sm-fill text-sm-center nav-link" href="review.php">Reviews</a>
      </li>
      <li class="flex-sm-fill text-sm-center nav-link">
        <a class="flex-sm-fill text-sm-center nav-link" href="contact-us.php">Contact Us</a>
      </li>
    </ul>
  </div>
</div>

<!-- Search -->
<div class="container mb-4">
  <input type="text" id="searchService" class="form-control form-control-lg" placeholder="Search for a service...">
</div>

<!-- Services -->
<div class="container" id="servicesContainer">
  <h3 class="mb-4">Available Services</h3>
  <div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="../assets/images/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
            <p class="text-muted mb-1">₹<?= number_format($row['price'], 2) ?></p>
            <p class="text-muted">By: <strong><?= htmlspecialchars($row['provider_name']) ?></strong></p>
            <?php if ($row['avg_rating'] !== null): ?>
            <p class="text-warning mb-1">⭐ <?= $row['avg_rating'] ?> / 5 (<?= $row['total_reviews'] ?> reviews)</p>
            <?php else: ?>
            <p class="text-muted mb-1">No ratings yet</p>
            <?php endif; ?>
            <a href="service-details.php?id=<?= $row['id'] ?>" class="btn btn-primary">View & Book</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
  $('#searchService').on('keyup', function () {
    var keyword = $(this).val();
    $.ajax({
      url: 'ajax/search.php',
      type: 'POST',
      data: { keyword: keyword },
      success: function (data) {
        $('#servicesContainer').html(data);
      }
    });
  });
</script>

</body>
</html>

