<?php
session_start();
include '../includes/db.php';

// Auth Check
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Handle Review Submission
if (isset($_POST['submit_review'])) {
    $booking_id = intval($_POST['booking_id']);
    $service_id = intval($_POST['service_id']);
    $provider_id = intval($_POST['provider_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    $stmt = $conn->prepare("INSERT INTO reviews (user_id, service_id, provider_id, rating, comment, created_at)
                            VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiiis", $user_id, $service_id, $provider_id, $rating, $comment);
    $stmt->execute();

    // Mark booking as reviewed
    $conn->query("UPDATE bookings SET reviewed = 1 WHERE id = $booking_id AND user_id = $user_id");
    echo "<script>location.href='review.php';</script>";
    exit;
}

// Fetch completed bookings that aren't reviewed
$toReview = $conn->query("SELECT b.id AS booking_id, s.name AS service_name, u.name AS provider_name,
                          b.booking_date, b.booking_time, s.id AS service_id, u.id AS provider_id
                          FROM bookings b
                          JOIN services s ON b.service_id = s.id
                          JOIN users u ON s.provider_id = u.id
                          WHERE b.user_id = $user_id AND b.status = 'completed' AND b.reviewed = 0");

// Fetch user's past reviews
$pastReviews = $conn->query("SELECT r.*, s.name AS service_name, u.name AS provider_name
                             FROM reviews r
                             JOIN services s ON r.service_id = s.id
                             JOIN users u ON r.provider_id = u.id
                             WHERE r.user_id = $user_id
                             ORDER BY r.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Reviews - Reliable Roots</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
	.star-rating i {
  cursor: pointer;
  color: #f5b50a;
  transition: transform 0.2s;
}
.star-rating i:hover {
  transform: scale(1.2);
}

    .star-rating i { color: gold; }
    .card-review { box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: none; }
  </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fas fa-arrow-left me-2"></i>Dashboard</a>
    
  </div>
</nav>

<div class="container py-5">
  <h2 class="mb-4">My Reviews & Ratings</h2>

  <!-- TO REVIEW -->
  <?php if ($toReview->num_rows > 0): ?>
    <h5 class="text-primary mb-3">Pending Reviews</h5>
    <div class="row mb-5">
      <?php while ($row = $toReview->fetch_assoc()): ?>
        <div class="col-md-6">
          <div class="card card-review mb-4 p-3">
            <h5><?= htmlspecialchars($row['service_name']) ?></h5>
            <p class="mb-1">Provider: <?= htmlspecialchars($row['provider_name']) ?></p>
            <p class="mb-2 text-muted"><?= $row['booking_date'] ?> at <?= $row['booking_time'] ?></p>
            <!-- Button trigger -->
            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal<?= $row['booking_id'] ?>">
              ⭐ Leave a Review
            </button>
          </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="reviewModal<?= $row['booking_id'] ?>" tabindex="-1">
          <div class="modal-dialog">
            <form method="POST" class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Review for <?= htmlspecialchars($row['service_name']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                <input type="hidden" name="service_id" value="<?= $row['service_id'] ?>">
                <input type="hidden" name="provider_id" value="<?= $row['provider_id'] ?>">
                <div class="mb-3">
                  <label for="rating" class="form-label">Rating</label>
                  <!-- JS-based Star Rating -->
<label class="form-label">Rating</label>
<div class="star-rating mb-3" data-selected="0">
  <?php for ($i = 1; $i <= 5; $i++): ?>
    <i class="fa-regular fa-star fa-xl star" data-value="<?= $i ?>"></i>
  <?php endfor; ?>
  <input type="hidden" name="rating" class="rating-input" required>
</div>

                </div>
                <div class="mb-3">
                  <label for="comment" class="form-label">Comment</label>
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
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">No pending reviews right now.</p>
  <?php endif; ?>

  <!-- PAST REVIEWS -->
  <h5 class="text-primary mb-3">Review History</h5>
  <?php if ($pastReviews->num_rows > 0): ?>
    <div class="row">
      <?php while ($r = $pastReviews->fetch_assoc()): ?>
        <div class="col-md-6">
          <div class="card card-review mb-4 p-3">
            <div class="d-flex justify-content-between">
              <h6><?= htmlspecialchars($r['service_name']) ?></h6>
              <div class="star-rating">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="fa<?= $i <= $r['rating'] ? 's' : 'r' ?> fa-star"></i>
                <?php endfor; ?>
              </div>
            </div>
            <p class="text-muted mb-1">Provider: <?= htmlspecialchars($r['provider_name']) ?></p>
            <p class="small text-muted"><?= date('d M Y', strtotime($r['created_at'])) ?></p>
            <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">You haven't submitted any reviews yet.</p>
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
</body>
</html>
