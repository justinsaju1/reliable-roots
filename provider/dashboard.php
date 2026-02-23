<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];
$today = date('Y-m-d');

// Quick stats
$totalBookings = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE provider_id = $provider_id")->fetch_assoc()['total'];
$completed = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE provider_id = $provider_id AND status='completed'")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE provider_id = $provider_id AND status='pending'")->fetch_assoc()['total'];
$cancelled = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE provider_id = $provider_id AND status='cancelled'")->fetch_assoc()['total'];

// Today’s appointments
$stmtToday = $conn->prepare("SELECT b.*, s.name AS service_name, u.name AS user_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.provider_id = ? AND b.booking_date = ?
    ORDER BY b.booking_time ASC");
$stmtToday->bind_param("is", $provider_id, $today);
$stmtToday->execute();
$todayBookings = $stmtToday->get_result();

// New Bookings (pending)
$stmtNew = $conn->prepare("SELECT b.*, s.name AS service_name, u.name AS user_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.provider_id = ? AND b.status = 'pending'");
$stmtNew->bind_param("i", $provider_id);
$stmtNew->execute();
$newBookings = $stmtNew->get_result();

// Total registered providers & users
$totalProviders = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'provider'")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Provider Dashboard - Reliable Roots</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">Reliable Roots</span>
    <div class="d-flex">
      
      <a href="settings.php" class="btn btn-outline-light">Settings</a>
    </div>
  </div>
</nav>
	<nav class="nav nav-pills flex-column flex-sm-row mb-4">
	<a class="flex-sm-fill text-sm-center nav-link" href="profile.php">Profile</a>
	<a class="flex-sm-fill text-sm-center nav-link" href="bookings.php">Bookings</a>
	<a class="flex-sm-fill text-sm-center nav-link" href="reviews.php">Reviews</a>
	<a class="flex-sm-fill text-sm-center nav-link" href="contact-us.php">Contact Us</a>
	</nav>

<div class="container mt-4">
  <!-- Welcome -->
  <div class="bg-primary text-white p-4 rounded mb-4">
    <h2 class="fw-bold">Welcome, <?= $_SESSION['name'] ?> 👋</h2>
    <p>We're glad to have you on board. Reliable Roots is here to help you connect with real customers and grow your service business online.</p>
  </div>

  <!-- Platform Growth Insight -->
  <div class="row text-center mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm p-3">
        <h5>Total Service Providers</h5>
        <p class="fs-3 text-primary fw-bold"><?= $totalProviders ?></p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm p-3">
        <h5>Total Users on Platform</h5>
        <p class="fs-3 text-success fw-bold"><?= $totalUsers ?></p>
      </div>
    </div>
  </div>

  <!-- Quick Stats -->
  <div class="row text-center mb-4">
    <div class="col-md-3">
      <div class="card border-primary p-3 shadow-sm">
        <h6>Total Bookings</h6>
        <p class="fs-4 text-primary"><?= $totalBookings ?></p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-success p-3 shadow-sm">
        <h6>Completed</h6>
        <p class="fs-4 text-success"><?= $completed ?></p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-warning p-3 shadow-sm">
        <h6>Pending</h6>
        <p class="fs-4 text-warning"><?= $pending ?></p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-danger p-3 shadow-sm">
        <h6>Cancelled</h6>
        <p class="fs-4 text-danger"><?= $cancelled ?></p>
      </div>
    </div>
  </div>

  <!-- Today’s Appointments -->
  <h4 class="mb-3">Today’s Appointments</h4>
  <?php if ($todayBookings->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $todayBookings->fetch_assoc()): ?>
        <div class="col-md-6 mb-3">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5><?= htmlspecialchars($row['service_name']) ?></h5>
              <p><strong>Time:</strong> <?= $row['booking_time'] ?></p>
              <p><strong>Booked By:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
              <p>Status: <span class="badge bg-<?= match($row['status']) {
                  'pending' => 'warning',
                  'accepted' => 'primary',
                  'completed' => 'success',
                  'cancelled' => 'danger',
                  default => 'secondary'
              } ?>"><?= ucfirst($row['status']) ?></span></p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info">No appointments scheduled for today.</div>
  <?php endif; ?>

  <!-- New Bookings -->
  <h4 class="mt-5 mb-3">New Booking Requests</h4>
  <?php if ($newBookings->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $newBookings->fetch_assoc()): ?>
        <div class="col-md-6 mb-3">
          <div class="card shadow-sm border-warning">
            <div class="card-body">
              <h5><?= htmlspecialchars($row['service_name']) ?></h5>
              <p><strong>Date:</strong> <?= $row['booking_date'] ?> | <strong>Time:</strong> <?= $row['booking_time'] ?></p>
              <p><strong>Booked By:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
              <p>Status: <span class="badge bg-warning">Pending</span></p>
              <a href="bookings.php" class="btn btn-outline-primary btn-sm">Manage</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-secondary">No new booking requests at the moment.</div>
  <?php endif; ?>
</div>

</body>
</html>
