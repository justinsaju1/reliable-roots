<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

$msg = "";

// Delete review
if (isset($_GET['delete'])) {
    $review_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->bind_param("i", $review_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Review deleted successfully.</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error deleting review.</div>";
    }
}

// Fetch reviews with related data
$query = "
    SELECT r.id, r.rating, r.comment, r.created_at,
           u.id AS user_id, u.name AS user_name,
           p.id AS provider_id, p.name AS provider_name,
           s.name AS service_name
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN users p ON r.provider_id = p.id
    JOIN services s ON r.service_id = s.id
    ORDER BY r.created_at DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Reviews - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .search-box {
            max-width: 300px;
        }
        .star {
            color: gold;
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
    <h2 class="mb-4">Manage Reviews</h2>
    <?= $msg ?>

    <!-- Search Bar -->
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control search-box" placeholder="Search reviews...">
    </div>

    <table class="table table-bordered table-striped" id="reviewsTable">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Provider</th>
                <th>Service</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
                <th width="100px">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0):
                $i = 1;
                while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <a href="view-user.php?id=<?= $row['user_id'] ?>" target="_blank">
                            <?= htmlspecialchars($row['user_name']) ?>
                        </a>
                    </td>
                    <td>
                        <a href="view-provider.php?id=<?= $row['provider_id'] ?>" target="_blank">
                            <?= htmlspecialchars($row['provider_name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($row['service_name']) ?></td>
                    <td>
                        <?php for ($star = 1; $star <= 5; $star++): ?>
                            <i class="fas fa-star<?= $star <= $row['rating'] ? '' : '-o' ?> star"></i>
                        <?php endfor; ?>
                    </td>
                    <td><?= htmlspecialchars($row['comment']) ?></td>
                    <td><?= date("Y-m-d H:i", strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="manage-reviews.php?delete=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Are you sure you want to delete this review?')">
                           <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile;
            else: ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">No reviews found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Search Script -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#reviewsTable tbody tr');
    rows.forEach(function (row) {
        var text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? '' : 'none';
    });
});
</script>

</body>
</html>
