<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];
$msg = "";

// Fetch provider info
$stmt = $conn->prepare("SELECT name, email, phone, profile_pic, bio, documents, service_locations FROM users WHERE id = ?");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle profile info update
if (isset($_POST['update_info'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, bio=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $bio, $provider_id);
    if ($stmt->execute()) {
        $_SESSION['name'] = $name;
        $msg .= "<div class='alert alert-success'>Profile updated successfully!</div>";
    }
}

// Handle profile picture upload
if (isset($_POST['update_pic']) && isset($_FILES['profile_pic'])) {
    $img = $_FILES['profile_pic']['name'];
    $tmp = $_FILES['profile_pic']['tmp_name'];
    $target = "../assets/images/" . basename($img);

    if (move_uploaded_file($tmp, $target)) {
        $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
        $stmt->bind_param("si", $img, $provider_id);
        $stmt->execute();
        $msg .= "<div class='alert alert-success'>Profile picture updated!</div>";
    } else {
        $msg .= "<div class='alert alert-danger'>Failed to upload image.</div>";
    }
}

// Handle service locations update
if (isset($_POST['update_extra'])) {
    $locations = trim($_POST['service_locations']);
    $stmt = $conn->prepare("UPDATE users SET service_locations=? WHERE id=?");
    $stmt->bind_param("si", $locations, $provider_id);
    if ($stmt->execute()) {
        $msg .= "<div class='alert alert-success'>Service locations updated!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Provider Profile</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .profile-pic { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
    <a href="settings.php" class="btn btn-outline-light">Settings</a>
  </div>
</nav>

<div class="container mt-5">
  <?= $msg ?>

  <div class="row">
    <!-- Profile Image Section -->
    <div class="col-md-4 text-center">
      <img src="../assets/images/<?= htmlspecialchars($user['profile_pic']) ?>" class="profile-pic mb-3" alt="Profile Picture">
      <form method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_pic" class="form-control mb-2" required>
        <button type="submit" name="update_pic" class="btn btn-primary">Update Picture</button>
      </form>
    </div>

    <!-- Info Form -->
    <div class="col-md-8">
      <form method="POST">
        <h5>Update Personal Info</h5>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="form-control mb-2" placeholder="Full Name" required>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control mb-2" placeholder="Email" required>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="form-control mb-2" placeholder="Phone" required>
        <textarea name="bio" class="form-control mb-3" placeholder="Short Bio"><?= htmlspecialchars($user['bio']) ?></textarea>
        <button type="submit" name="update_info" class="btn btn-success">Save Changes</button>
      </form>

      <!-- Services -->
      <h5 class="mt-5">Services You Offer</h5>
      <?php
      $services = $conn->query("SELECT name, price FROM services WHERE provider_id = $provider_id");
      if ($services->num_rows > 0):
      ?>
        <ul class="list-group mb-4">
          <?php while ($s = $services->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between">
              <?= htmlspecialchars($s['name']) ?>
              <span>₹<?= number_format($s['price'], 2) ?></span>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p class="text-muted">No services listed yet.</p>
      <?php endif; ?>
      <a href="manage-services.php" class="btn btn-outline-primary">Manage Services</a>

      <!-- Service Locations -->
      <hr class="my-4">
      <h5>Service Locations</h5>
      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Service Locations (comma-separated)</label>
          <textarea name="service_locations" class="form-control"><?= htmlspecialchars($user['service_locations']) ?></textarea>
        </div>
        <button type="submit" name="update_extra" class="btn btn-info">Update Locations</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
