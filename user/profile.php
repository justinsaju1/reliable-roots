<?php
$required_role = 'user';
include '../includes/session.php';
include '../includes/db.php';

$user_id = $_SESSION['id'];
$msg = "";

// Fetch current user info
$stmt = $conn->prepare("SELECT name, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle username update
if (isset($_POST['update_name'])) {
    $newName = trim($_POST['name']);
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $newName, $user_id);
    if ($stmt->execute()) {
        $_SESSION['name'] = $newName;
        $msg = "<div class='alert alert-success'>Name updated successfully!</div>";
    }
}

// Handle password update
if (isset($_POST['update_password'])) {
    $currentPass = $_POST['current_password'];
    $newPass = $_POST['new_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hashedPass);
    $stmt->fetch(); $stmt->close();

    if (password_verify($currentPass, $hashedPass)) {
        $newHashed = password_hash($newPass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $newHashed, $user_id);
        $stmt->execute();
        $msg = "<div class='alert alert-success'>Password updated successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Incorrect current password.</div>";
    }
}

// Handle profile picture upload
if (isset($_POST['update_pic']) && isset($_FILES['profile_pic'])) {
    $img = $_FILES['profile_pic']['name'];
    $tmp = $_FILES['profile_pic']['tmp_name'];
    $target = "../assets/images/" . basename($img);

    if (move_uploaded_file($tmp, $target)) {
        $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
        $stmt->bind_param("si", $img, $user_id);
        $stmt->execute();
        $msg = "<div class='alert alert-success'>Profile picture updated!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Failed to upload image.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Profile - Urban Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .profile-pic { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-5">
  <?= $msg ?>
  <div class="row">
    <div class="col-md-4 text-center">
      <img src="../assets/images/<?= htmlspecialchars($user['profile_pic']) ?>" class="profile-pic mb-3" alt="Profile Picture">
      <form method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_pic" class="form-control mb-2" required>
        <button type="submit" name="update_pic" class="btn btn-primary">Update Picture</button>
      </form>
    </div>

    <div class="col-md-8">
      <!-- Update Name -->
      <form method="POST" class="mb-4">
        <h5>Update Name</h5>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="form-control mb-2" required>
        <button type="submit" name="update_name" class="btn btn-success">Update Name</button>
      </form>

      <!-- Update Password -->
      <form method="POST">
        <h5>Change Password</h5>
        <input type="password" name="current_password" placeholder="Current Password" class="form-control mb-2" required>
        <input type="password" name="new_password" placeholder="New Password" class="form-control mb-2" required>
        <button type="submit" name="update_password" class="btn btn-warning">Change Password</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
