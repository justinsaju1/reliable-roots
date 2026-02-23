<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

$msg = "";

// Update booking status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'];

    // Restrict 'completed' if booking time hasn't passed
    $stmt = $conn->prepare("SELECT booking_date, booking_time FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();

    if ($booking) {
        $bookingDateTime = strtotime($booking['booking_date'] . ' ' . $booking['booking_time']);
        $oneHourAfter = $bookingDateTime + 3600;

        if ($status === 'completed' && time() < $oneHourAfter) {
            $msg = "<div class='alert alert-warning'>Cannot mark as completed until 1 hour after the booking time.</div>";
        } else {
            $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $booking_id);
            $stmt->execute();
            $msg = "<div class='alert alert-success'>Booking status updated successfully.</div>";
        }
    }
}

// Fetch all bookings
$query = "SELECT b.id, b.booking_date, b.booking_time, b.status,
                 u.id AS user_id, u.name AS user_name,
                 p.id AS provider_id, p.name AS provider_name,
                 s.name AS service_name
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN users p ON b.provider_id = p.id
          JOIN services s ON b.service_id = s.id
          ORDER BY b.booking_date DESC, b.booking_time DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .search-box {
            max-width: 300px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Manage Bookings</h2>
    <?= $msg ?>

    <!-- Search Bar -->
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control search-box" placeholder="Search bookings...">
    </div>

    <table class="table table-bordered table-striped" id="bookingsTable">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Provider</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th width="200px">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0):
                $i = 1;
                while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                   <td>
                    <a href="view-user.php?id=<?= $row['user_id'] ?>" 
                      class="text-decoration-none fw-bold text-primary" target="_blank">
                      <?= htmlspecialchars($row['user_name']) ?>
                    </a>
                   </td>
                   <td>
                      <a href="view-provider.php?id=<?= $row['provider_id'] ?>" 
                        class="text-decoration-none fw-bold text-primary" target="_blank">
                        <?= htmlspecialchars($row['provider_name']) ?>
                      </a>
                    </td>

                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td><?= $row['booking_date'] ?></td>
                    <td><?= $row['booking_time'] ?></td>
                    <td>
                        <span class="badge 
                            <?= $row['status'] === 'pending' ? 'bg-warning' : 
                               ($row['status'] === 'accepted' ? 'bg-success' :
                               ($row['status'] === 'completed' ? 'bg-primary' : 'bg-danger')) ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" class="d-flex gap-2">
                            <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="accepted" <?= $row['status'] === 'accepted' ? 'selected' : '' ?>>Accepted</option>
                                <option value="completed" <?= $row['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $row['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile;
            else: ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">No bookings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Search Script -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#bookingsTable tbody tr');
    rows.forEach(function (row) {
        var text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? '' : 'none';
    });
});
</script>

</body>
</html>
