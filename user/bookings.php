<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';
$user_id = $_SESSION['id'];
$today = date('Y-m-d');

// Cancel booking
if (isset($_GET['cancel'])) {
    $cancel_id = intval($_GET['cancel']);
    $conn->query("UPDATE bookings SET status = 'cancelled' WHERE id = $cancel_id AND user_id = $user_id");
    echo "<script>location.href='bookings.php?section=bookings';</script>";
    exit;
}

// Edit booking
if (isset($_POST['edit_booking'])) {
    $edit_id = intval($_POST['booking_id']);
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];

    $stmt = $conn->prepare("UPDATE bookings SET booking_date = ?, booking_time = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssii", $new_date, $new_time, $edit_id, $user_id);
    $stmt->execute();

    echo "<script>location.href='bookings.php?section=bookings';</script>";
    exit;
}

// Upcoming bookings
$upcoming = $conn->query("SELECT b.*, s.name AS service_name, u.name AS provider_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON s.provider_id = u.id
    WHERE b.user_id = $user_id AND b.booking_date >= '$today' AND b.status != 'cancelled'
    ORDER BY b.booking_date ASC");

// Past bookings
$past = $conn->query("SELECT b.*, s.name AS service_name, s.id AS service_id, u.name AS provider_name, u.id AS provider_id
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON s.provider_id = u.id
    WHERE b.user_id = $user_id AND b.booking_date < '$today'
    ORDER BY b.booking_date DESC");
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
  </div>
</nav>

<div class="container py-4">
  <h3 class="mb-4">My Bookings</h3>

  <!-- Upcoming -->
  <div class="mb-5">
    <h5>Upcoming Appointments</h5>
    <?php if ($upcoming->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-dark">
            <tr>
              <th>Service</th>
              <th>Provider</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $upcoming->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['service_name']) ?></td>
              <td><?= htmlspecialchars($row['provider_name']) ?></td>
              <td><?= $row['booking_date'] ?></td>
              <td><?= $row['booking_time'] ?></td>
              <td><span class="badge bg-info"><?= $row['status'] ?></span></td>
              <td>
                <!-- Edit -->
                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>

                <!-- Cancel -->
                <a href="bookings.php?section=bookings&cancel=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this booking?')">Cancel</a>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <form method="POST" class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Reschedule Booking</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                        <div class="mb-3">
                          <label class="form-label">New Date</label>
                          <input type="date" name="new_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">New Time</label>
                          <input type="time" name="new_time" class="form-control" required>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="edit_booking" class="btn btn-success">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      </div>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted">No upcoming appointments.</p>
    <?php endif; ?>
  </div>

  <!-- Past -->
  <h5>Past Appointments</h5>
  <?php if ($past->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>Service</th>
            <th>Provider</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Review</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = $past->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['service_name']) ?></td>
            <td><?= htmlspecialchars($row['provider_name']) ?></td>
            <td><?= $row['booking_date'] ?></td>
            <td><?= $row['booking_time'] ?></td>
            <td><span class="badge bg-secondary"><?= $row['status'] ?></span></td>
            <td>
              <?php if ($row['status'] === 'completed' && $row['reviewed'] == 0): ?>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?= $row['id'] ?>">⭐ Review</button>
              <?php elseif ($row['status'] === 'completed' && $row['reviewed'] == 1): ?>
                <span class="text-success">✅ Reviewed</span>
              <?php else: ?>
                <span class="text-muted">N/A</span>
              <?php endif; ?>
            </td>
          </tr>

          <?php if ($row['status'] === 'completed' && $row['reviewed'] == 0): ?>
          <!-- Review Modal -->
          <div class="modal fade" id="reviewModal<?= $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <form method="POST" action="review.php" class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Review for <?= htmlspecialchars($row['service_name']) ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="service_id" value="<?= $row['service_id'] ?>">
                  <input type="hidden" name="provider_id" value="<?= $row['provider_id'] ?>">

                  <label class="form-label">Rating</label>
                  <div class="star-rating mb-3" data-selected="0">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <i class="fa-regular fa-star fa-xl star" data-value="<?= $i ?>"></i>
                    <?php endfor; ?>
                    <input type="hidden" name="rating" class="rating-input" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Comment</label>
                    <textarea name="comment" rows="4" class="form-control" required placeholder="Share your experience..."></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button name="submit_review" class="btn btn-success">Submit Review</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
          <?php endif; ?>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-muted">No past appointments yet.</p>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.star-rating').forEach(ratingEl => {
  const stars = ratingEl.querySelectorAll('.star');
  const input = ratingEl.querySelector('.rating-input');

  stars.forEach(star => {
    star.addEventListener('click', () => {
      const value = parseInt(star.getAttribute('data-value'));
      input.value = value;
      ratingEl.setAttribute('data-selected', value);

      stars.forEach(s => {
        s.classList.remove('fa-solid');
        s.classList.add('fa-regular');
        if (parseInt(s.getAttribute('data-value')) <= value) {
          s.classList.remove('fa-regular');
          s.classList.add('fa-solid');
        }
      });
    });
  });
});
</script>
