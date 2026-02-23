<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];
$today = date('Y-m-d H:i:s'); // include time for comparison

// Accept or Decline logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $booking_id = intval($_POST['booking_id']);
    $action = $_POST['action'] === 'accept' ? 'accepted' : 'cancelled';

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("sii", $action, $booking_id, $provider_id);
    $stmt->execute();
}

// Cancel accepted job
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    $cancel_id = intval($_POST['cancel_booking_id']);
    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("ii", $cancel_id, $provider_id);
    $stmt->execute();
}

// Mark job as completed
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_booking_id'])) {
    $complete_id = intval($_POST['complete_booking_id']);
    $stmt = $conn->prepare("UPDATE bookings SET status = 'completed' WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("ii", $complete_id, $provider_id);
    $stmt->execute();
}

// Fetch upcoming jobs
$upcoming = $conn->prepare("SELECT b.*, s.name AS service_name, u.name AS user_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.provider_id = ? AND b.status = 'accepted'
    ORDER BY b.booking_date, b.booking_time");
$upcoming->bind_param("i", $provider_id);
$upcoming->execute();
$upcomingJobs = $upcoming->get_result();

// Fetch pending bookings
$pending = $conn->prepare("SELECT b.*, s.name AS service_name, u.name AS user_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.provider_id = ? AND b.status = 'pending'
    ORDER BY b.booking_date, b.booking_time");
$pending->bind_param("i", $provider_id);
$pending->execute();
$pendingJobs = $pending->get_result();

// Fetch past bookings
$past = $conn->prepare("SELECT b.*, s.name AS service_name, u.name AS user_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.provider_id = ? AND (b.booking_date < CURDATE() OR b.status IN ('completed','cancelled'))
    ORDER BY b.booking_date DESC, b.booking_time DESC");
$past->bind_param("i", $provider_id);
$past->execute();
$pastJobs = $past->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Bookings - Provider</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
    <a href="settings.php" class="btn btn-outline-light">Settings</a>
  </div>
</nav>

<div class="container mt-4">

  <!-- Upcoming Jobs -->
  <h4 class="mb-3">Upcoming Jobs</h4>
  <?php if ($upcomingJobs->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $upcomingJobs->fetch_assoc()): ?>
        <?php
          $bookingDateTime = strtotime($row['booking_date'] . ' ' . $row['booking_time']);
          $oneHourAfter = strtotime('+1 hour', $bookingDateTime);
          $currentTime = time();
        ?>
        <div class="col-md-6 mb-3">
          <div class="card border-success shadow-sm">
            <div class="card-body">
              <h5><?= htmlspecialchars($row['service_name']) ?></h5>
              <p><strong>Customer:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
              <p><strong>Date:</strong> <?= $row['booking_date'] ?> <strong>Time:</strong> <?= $row['booking_time'] ?></p>
              <p><span class="badge bg-success">Accepted</span></p>

              <div class="d-flex gap-2">
                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this job?');">
                  <input type="hidden" name="cancel_booking_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger">Cancel Job</button>
                </form>

                <?php if ($currentTime >= $oneHourAfter): ?>
                  <form method="POST" onsubmit="return confirm('Mark this job as completed?');">
                    <input type="hidden" name="complete_booking_id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-primary">Mark Completed</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-secondary">No upcoming jobs found.</div>
  <?php endif; ?>

  <!-- Pending Approvals -->
  <h4 class="mt-5 mb-3">Pending Approvals</h4>
  <?php if ($pendingJobs->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $pendingJobs->fetch_assoc()): ?>
        <div class="col-md-6 mb-3">
          <div class="card border-warning shadow-sm">
            <div class="card-body">
              <h5><?= htmlspecialchars($row['service_name']) ?></h5>
              <p><strong>Customer:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
              <p><strong>Date:</strong> <?= $row['booking_date'] ?> <strong>Time:</strong> <?= $row['booking_time'] ?></p>
              <p><span class="badge bg-warning">Pending</span></p>
              <form method="POST" class="d-flex gap-2">
                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                <button type="submit" name="action" value="accept" class="btn btn-sm btn-success">Accept</button>
                <button type="submit" name="action" value="decline" class="btn btn-sm btn-danger">Decline</button>
              </form>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-secondary">No new bookings waiting for approval.</div>
  <?php endif; ?>

  <!-- Past Bookings -->
  <h4 class="mt-5 mb-3">Past Bookings</h4>
  <?php if ($pastJobs->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $pastJobs->fetch_assoc()): ?>
        <div class="col-md-6 mb-3">
          <div class="card border-secondary shadow-sm">
            <div class="card-body">
              <h5><?= htmlspecialchars($row['service_name']) ?></h5>
              <p><strong>Customer:</strong> <?= htmlspecialchars($row['user_name']) ?></p>
              <p><strong>Date:</strong> <?= $row['booking_date'] ?> <strong>Time:</strong> <?= $row['booking_time'] ?></p>
              <p>
                <?php if ($row['status'] === 'completed'): ?>
                  <span class="badge bg-primary">Completed</span>
                <?php elseif ($row['status'] === 'cancelled'): ?>
                  <span class="badge bg-danger">Cancelled</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?= ucfirst($row['status']) ?></span>
                <?php endif; ?>
              </p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-secondary">No past bookings found.</div>
  <?php endif; ?>

</div>
</body>
</html>
