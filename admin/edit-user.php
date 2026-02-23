<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-users.php");
    exit;
}

$user_id = intval($_GET['id']);
$msg = "";

// Fetch existing user data
$stmt = $conn->prepare("SELECT id, name, email, phone, profile_pic FROM users WHERE id = ? AND role = 'user'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header("Location: manage-users.php");
    exit;
}

// Update user details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    // Profile picture upload
    $profilePic = $user['profile_pic'];
    if (!empty($_FILES['profile_pic']['name'])) {
        $imgName = time() . "_" . basename($_FILES['profile_pic']['name']);
        $targetPath = "../assets/profile/" . $imgName;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetPath)) {
            $profilePic = $imgName;
        }
    }

    if ($password) {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, password=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $email, $phone, $password, $profilePic, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, profile_pic=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $profilePic, $user_id);
    }

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>User details updated successfully.</div>";
        // Refresh user data
        $stmt = $conn->prepare("SELECT id, name, email, phone, profile_pic FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $msg = "<div class='alert alert-danger'>Error updating user details.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User - Admin</title>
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
    <a href="manage-users.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Edit User</h2>
    <?= $msg ?>

    <form method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
        <div class="mb-3 text-center">
            <?php
$profilePicFile = !empty($user['profile_picture']) ? $user['profile_picture'] : 'default.png';
?>
<img src="../assets/profile/<?= htmlspecialchars($profilePicFile) ?>" 
     class="profile-img mb-2" alt="Profile Picture">

            <div>
                <input type="file" name="profile_picture" class="form-control mt-2">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password <small>(leave blank to keep current)</small></label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Update User</button>
        </div>
    </form>
</div>

</body>
</html>
