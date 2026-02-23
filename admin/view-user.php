<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-users.php");
    exit;
}

$user_id = intval($_GET['id']);

// Fetch user data
$stmt = $conn->prepare("SELECT id, name, email, phone, profile_pic FROM users WHERE id = ? AND role = 'user'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: manage-users.php");
    exit;
}

$profilePicFile = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View User - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .profile-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a href="manage-bookings.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">View User</h2>

    <div class="bg-white p-4 shadow-sm rounded">
        <div class="mb-3 text-center">
            <img src="../assets/profile/<?= htmlspecialchars($profilePicFile) ?>" 
                 class="profile-img mb-2" alt="Profile Picture">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Full Name</label>
            <p class="form-control-plaintext"><?= htmlspecialchars($user['name']) ?></p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email Address</label>
            <p class="form-control-plaintext"><?= htmlspecialchars($user['email']) ?></p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Phone Number</label>
            <p class="form-control-plaintext"><?= htmlspecialchars($user['phone']) ?></p>
        </div>
    </div>
</div>

</body>
</html>
