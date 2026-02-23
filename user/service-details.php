<?php
$required_role = 'user';
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$service_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT s.*, u.name AS provider_name 
                        FROM services s
                        JOIN users u ON s.provider_id = u.id
                        WHERE s.id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-danger'>Service not found.</div>";
    exit();
}

$service = $result->fetch_assoc();

// Fetch booked dates for this service
$bookedDatesQuery = $conn->prepare("SELECT booking_date, booking_time FROM bookings WHERE service_id = ? AND status IN ('pending','confirmed')");
$bookedDatesQuery->bind_param("i", $service_id);
$bookedDatesQuery->execute();
$bookedDatesResult = $bookedDatesQuery->get_result();

$bookedData = [];
while ($row = $bookedDatesResult->fetch_assoc()) {
    $bookedData[$row['booking_date']][] = $row['booking_time'];
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['id'];
    $provider_id = $service['provider_id'];
    $date = $_POST['booking_date'];
    $time = $_POST['booking_time'];

    // Prevent double booking
    if (isset($bookedData[$date]) && in_array($time, $bookedData[$date])) {
        $msg = "<div class='alert alert-danger'>This slot is already booked. Please choose another.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, provider_id, booking_date, booking_time, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiiss", $user_id, $service_id, $provider_id, $date, $time);

        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success'>Booking placed successfully!</div>";
            // Refresh booked data
            $bookedData[$date][] = $time;
        } else {
            $msg = "<div class='alert alert-danger'>Error booking service.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= htmlspecialchars($service['name']) ?> - Book Now</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Reliable Roots</a>
    <div class="d-flex">
      <a href="profile.php" class="btn btn-outline-light me-2">Profile</a>
      <a href="settings.php" class="btn btn-outline-danger">Settings</a>
    </div>
  </div>
</nav>


<div class="container mt-4">
  <?= $msg ?>
  <div class="row">
    <div class="col-md-6">
      <img src="../assets/images/<?= htmlspecialchars($service['image']) ?>" class="img-fluid rounded shadow" alt="<?= htmlspecialchars($service['name']) ?>">
    </div>
    <div class="col-md-6">
      <h2><?= htmlspecialchars($service['name']) ?></h2>
      <p><strong>Category:</strong> <?= htmlspecialchars($service['category']) ?></p>
      <p>
         <strong>Provided By:</strong> 
         <a href="view-provider.php?id=<?= $service['provider_id'] ?>" class="text-decoration-none fw-semibold">
            <?= htmlspecialchars($service['provider_name']) ?>
         </a>
      </p>

      <p><?= htmlspecialchars($service['description']) ?></p>
      <h4 class="text-primary">₹<?= number_format($service['price'], 2) ?></h4>

      <hr>
      <h5>Book This Service</h5>
      <form method="POST">
        <div class="mb-3">
          <label>Date</label>
          <input type="date" id="booking_date" name="booking_date" class="form-control" required min="<?= date('Y-m-d') ?>">
        </div>
        <div class="mb-3">
        <label>Time</label>
        <input type="time" name="booking_time" id="booking_time" class="form-control" required>
        <small id="time_warning" class="text-danger d-none">⚠ This time slot is already booked. Please choose another.</small>
        </div>
        <button type="submit" class="btn btn-primary">Confirm Booking</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
      </form>
      <hr>

<h5>User Reviews</h5>
<?php
$revQuery = $conn->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.service_id = ? ORDER BY r.review_date DESC");
$revQuery->bind_param("i", $service_id);
$revQuery->execute();
$reviews = $revQuery->get_result();

if ($reviews->num_rows > 0):
  while ($review = $reviews->fetch_assoc()): ?>
    <div class="mb-3 border p-2 rounded bg-white">
      <strong><?= htmlspecialchars($review['name']) ?></strong>
      <span class="text-warning">⭐ <?= $review['rating'] ?>/5</span><br>
      <p class="mb-1"><?= htmlspecialchars($review['comment']) ?></p>
      <small class="text-muted"><?= $review['review_date'] ?></small>
    </div>
  <?php endwhile;
else:
  echo "<p class='text-muted'>No reviews yet.</p>";
endif;
?>
    </div>
  </div>
</div>

<script>
let bookedData = <?= json_encode($bookedData) ?>;
let dateInput = document.getElementById('booking_date');
let timeInput = document.getElementById('booking_time');
let timeWarning = document.getElementById('time_warning');

// Disable fully booked dates
dateInput.addEventListener('input', function () {
    let selectedDate = this.value;
    if (bookedData[selectedDate] && bookedData[selectedDate].length >= 8) { 
        alert("This date is fully booked. Please choose another date.");
        this.value = '';
    }
});

// Warn if selected time is already booked
timeInput.addEventListener('change', function () {
    let selectedDate = dateInput.value;
    let selectedTime = this.value;
    if (selectedDate && bookedData[selectedDate] && bookedData[selectedDate].includes(selectedTime)) {
        timeWarning.classList.remove('d-none');
    } else {
        timeWarning.classList.add('d-none');
    }
});

</script>

</body>
</html>
