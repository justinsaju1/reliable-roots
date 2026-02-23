<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

$msg = "";

// DELETE USER & RELATED DATA
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);

    if ($user_id == $_SESSION['id']) {
        $msg = "<div class='alert alert-warning'>You cannot delete your own account while logged in.</div>";
    } else {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("DELETE FROM bookings WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM reviews WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM services WHERE provider_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $conn->commit();
            $msg = "<div class='alert alert-success'>User deleted successfully.</div>";
        } catch (Exception $e) {
            $conn->rollback();
            $msg = "<div class='alert alert-danger'>Error deleting user: " . $e->getMessage() . "</div>";
        }
    }
}

// Fetch all users
$result = $conn->query("SELECT id, name, email, phone, profile_pic FROM users WHERE role = 'user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    .profile-img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #ddd;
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
  <h2 class="mb-4">Manage Users</h2>
  <?= $msg ?>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <?php
        $profilePic = !empty($row['profile_picture']) ? $row['profile_picture'] : 'default.png';
        $profilePath = "../assets/profile/" . $profilePic;
        if (!file_exists($profilePath)) {
            $profilePath = "../assets/profile/default.png";
        }
      ?>

      <div class="d-flex align-items-center justify-content-between bg-white shadow-sm p-3 mb-3 rounded border">
        <!-- Profile & Info -->
        <div class="d-flex align-items-center">
          <img src="<?= htmlspecialchars($profilePath) ?>" class="profile-img me-3" alt="Profile">
          <div>
            <h5 class="mb-1"><?= htmlspecialchars($row['name']) ?></h5>
            <p class="mb-0 text-muted">
              <i class="fas fa-envelope"></i> <?= htmlspecialchars($row['email']) ?> <br>
              <i class="fas fa-phone"></i> <?= htmlspecialchars($row['phone']) ?>
            </p>
          </div>
        </div>

        <!-- Actions -->
        <div class="btn-group">
          <a href="edit-user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
            <i class="fas fa-edit"></i> Edit
          </a>
          <a href="manage-users.php?delete=<?= $row['id'] ?>" 
             class="btn btn-sm btn-danger"
             onclick="return confirm('Are you sure you want to delete this user and all related data?')">
            <i class="fas fa-trash"></i> Delete
          </a>
        </div>
      </div>

    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-secondary">No users found.</div>
  <?php endif; ?>
</div>

</body>
</html>

