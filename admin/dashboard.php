<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

// Stats
$totalBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->fetch_assoc()['total'];
$totalProviders = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='provider'")->fetch_assoc()['total'];
$totalServices = $conn->query("SELECT COUNT(*) AS total FROM services")->fetch_assoc()['total'];
$totalReviews = $conn->query("SELECT COUNT(*) AS total FROM reviews")->fetch_assoc()['total'];

// Recent Bookings
$recentBookings = $conn->query("
    SELECT b.id, s.name AS service_name, u.name AS user_name, p.name AS provider_name, b.booking_date, b.status
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    JOIN users p ON b.provider_id = p.id
    ORDER BY b.created_at DESC
    LIMIT 5
");

// Recent Users
$recentUsers = $conn->query("SELECT name, email, created_at FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 5");

// Recent Providers
$recentProviders = $conn->query("SELECT name, email, created_at FROM users WHERE role='provider' ORDER BY created_at DESC LIMIT 5");

// Recent Reviews
$recentReviews = $conn->query("
    SELECT r.rating, r.comment, u.name AS user_name, s.name AS service_name, r.review_date
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN services s ON r.service_id = s.id
    ORDER BY r.review_date DESC
    LIMIT 5
");

// Bookings per Month (for chart)
$bookingsPerMonth = $conn->query("
    SELECT DATE_FORMAT(booking_date, '%Y-%m') AS month, COUNT(*) AS count
    FROM bookings
    GROUP BY month
    ORDER BY month ASC
");
$chartMonths = [];
$chartCounts = [];
while ($row = $bookingsPerMonth->fetch_assoc()) {
    $chartMonths[] = $row['month'];
    $chartCounts[] = $row['count'];
}

// Top Services by Bookings (for chart)
$topServices = $conn->query("
    SELECT s.name, COUNT(b.id) AS bookings_count
    FROM services s
    JOIN bookings b ON s.id = b.service_id
    GROUP BY s.name
    ORDER BY bookings_count DESC
    LIMIT 5
");
$topServiceNames = [];
$topServiceCounts = [];
while ($row = $topServices->fetch_assoc()) {
    $topServiceNames[] = $row['name'];
    $topServiceCounts[] = $row['bookings_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Reliable Roots</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>

</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand">Reliable Roots - Admin Panel</a>
    <div class="d-flex">
      <span class="text-white me-3">Welcome, <?= $_SESSION['name'] ?> </span>
      <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
  </div>
</nav>

<!-- Banner -->
<section class="bg-primary text-white text-center py-4">
  <div class="container">
    <h1 class="fw-bold">Admin Dashboard</h1>
    <p class="lead">Complete control at your fingertips</p>
  </div>
</section>

<div class="container my-4">

  <!-- Stats -->
<div class="row gx-4 gy-4 mb-4 justify-content-center">
  <div class="col-lg-2 col-md-3 col-sm-6">
    <a href="manage-users.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm text-center p-3 h-100">
        <i class="fas fa-users fa-2x text-success mb-2"></i>
        <h6>Users</h6>
        <p class="fs-5 fw-bold"><?= $totalUsers ?></p>
      </div>
    </a>
  </div>
  <div class="col-lg-2 col-md-3 col-sm-6">
    <a href="manage-providers.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm text-center p-3 h-100">
        <i class="fas fa-user-tie fa-2x text-warning mb-2"></i>
        <h6>Providers</h6>
        <p class="fs-5 fw-bold"><?= $totalProviders ?></p>
      </div>
    </a>
  </div>
  <div class="col-lg-2 col-md-3 col-sm-6">
    <a href="manage-bookings.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm text-center p-3 h-100">
        <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
        <h6>Bookings</h6>
        <p class="fs-5 fw-bold"><?= $totalBookings ?></p>
      </div>
    </a>
  </div>  
  <div class="col-lg-2 col-md-3 col-sm-6">
    <a href="manage-services.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm text-center p-3 h-100">
        <i class="fas fa-briefcase fa-2x text-info mb-2"></i>
        <h6>Services</h6>
        <p class="fs-5 fw-bold"><?= $totalServices ?></p>
      </div>
    </a>
  </div>
  <div class="col-lg-2 col-md-3 col-sm-6">
    <a href="manage-reviews.php" class="text-decoration-none text-dark">
      <div class="card shadow-sm text-center p-3 h-100">
        <i class="fas fa-star fa-2x text-danger mb-2"></i>
        <h6>Reviews</h6>
        <p class="fs-5 fw-bold"><?= $totalReviews ?></p>
      </div>
    </a>
  </div>
</div>

  <!-- Charts -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm p-3">
        <h6 class="mb-3">Bookings Per Month</h6>
        <canvas id="bookingsChart"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm p-3">
        <h6 class="mb-3">Top Services by Bookings</h6>
        <canvas id="servicesChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm p-3">
        <h6>Recent Bookings</h6>
        <table class="table table-sm">
          <thead><tr><th>Service</th><th>User</th><th>Provider</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
          <?php while($b = $recentBookings->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($b['service_name']) ?></td>
              <td><?= htmlspecialchars($b['user_name']) ?></td>
              <td><?= htmlspecialchars($b['provider_name']) ?></td>
              <td><?= $b['booking_date'] ?></td>
              <td><span class="badge bg-secondary"><?= ucfirst($b['status']) ?></span></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm p-3">
        <h6>Recent Reviews</h6>
        <table class="table table-sm">
          <thead><tr><th>Service</th><th>User</th><th>Rating</th><th>Date</th></tr></thead>
          <tbody>
          <?php while($r = $recentReviews->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($r['service_name']) ?></td>
              <td><?= htmlspecialchars($r['user_name']) ?></td>
              <td><?= $r['rating'] ?> ★</td>
              <td><?= $r['review_date'] ?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script>
const ctx1 = document.getElementById('bookingsChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: <?= json_encode($chartMonths) ?>,
        datasets: [{
            label: 'Bookings',
            data: <?= json_encode($chartCounts) ?>,
            borderColor: 'blue',
            backgroundColor: 'rgba(0, 123, 255, 0.3)',
            fill: true
        }]
    }
});

const ctx2 = document.getElementById('servicesChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: <?= json_encode($topServiceNames) ?>,
        datasets: [{
            label: 'Bookings',
            data: <?= json_encode($topServiceCounts) ?>,
            backgroundColor: 'rgba(40, 167, 69, 0.6)'
        }]
    }
});
</script>

</body>
</html>
