<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];
$msg = "";

// Delete booking
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("ii", $delete_id, $provider_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Booking deleted successfully.</div>";
    }
}

// Update booking date/time
if (isset($_POST['update_booking'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_date = $_POST['booking_date'];
    $new_time = $_POST['booking_time'];

    $stmt = $conn->prepare("UPDATE bookings SET booking_date = ?, booking_time = ? WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("ssii", $new_date, $new_time, $booking_id, $provider_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Booking updated successfully.</div>";
    }
}

// Fetch all bookings for this provider
$stmt = $conn->prepare("
    SELECT b.id, b.booking_date, b.booking_time, s.name AS service_name, u.name AS user_name
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE b.provider_id = ? AND b.status != 'cancelled'
    ORDER BY b.booking_date ASC
");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$bookings = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Blocked Dates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>
    <h3>Manage Blocked Dates</h3>
    <?= $msg ?>

    <?php if ($bookings->num_rows > 0): ?>
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Service</th>
                    <th>Booked By</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $bookings->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td><?= htmlspecialchars($row['user_name']) ?></td>
                    <td><?= htmlspecialchars($row['booking_date']) ?></td>
                    <td><?= htmlspecialchars($row['booking_time']) ?></td>
                    <td>
                        <!-- Edit Form -->
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                            <input type="date" name="booking_date" value="<?= $row['booking_date'] ?>" required>
                            <input type="time" name="booking_time" value="<?= $row['booking_time'] ?>" required>
                            <button type="submit" name="update_booking" class="btn btn-sm btn-warning">Update</button>
                        </form>

                        <!-- Delete Button -->
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-muted">No blocked dates found.</p>
    <?php endif; ?>
</div>

</body>
</html>
