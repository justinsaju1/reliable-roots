<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-providers.php");
    exit;
}

$provider_id = intval($_GET['id']);

// Fetch provider details from users table
$stmt = $conn->prepare("
    SELECT name, profile_pic, email, phone, bio, service_locations 
    FROM users 
    WHERE id = ? AND role = 'provider'
");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$provider = $stmt->get_result()->fetch_assoc();

if (!$provider) {
    header("Location: manage-providers.php");
    exit;
}

// Fetch provider services from services table
$stmt = $conn->prepare("
    SELECT name, price, description, image 
    FROM services 
    WHERE provider_id = ?
");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$services = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Provider - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }
        .service-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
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
    <h2 class="mb-4">Provider Profile</h2>

    <!-- Provider Info -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body text-center">
            <?php
            $profilePicFile = !empty($provider['profile_pic']) ? $provider['profile_pic'] : 'default.png';
            ?>
            <img src="../assets/profile/<?= htmlspecialchars($profilePicFile) ?>" class="profile-img mb-3" alt="Profile Picture">
            <h4><?= htmlspecialchars($provider['name']) ?></h4>
            <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($provider['email']) ?></p>
            <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($provider['phone']) ?></p>
            <p class="mb-1"><strong>Location:</strong> <?= htmlspecialchars($provider['service_locations']) ?></p>
            <?php if (!empty($provider['bio'])): ?>
                <p class="mt-3"><em><?= nl2br(htmlspecialchars($provider['bio'])) ?></em></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Provider Services -->
    <h4>Services Offered</h4>
    <div class="row">
        <?php if ($services->num_rows > 0): ?>
            <?php while ($service = $services->fetch_assoc()): ?>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <?php if (!empty($service['image'])): ?>
                            <img src="../assets/services/<?= htmlspecialchars($service['image']) ?>" class="service-img" alt="Service Image">
                        <?php else: ?>
                            <img src="../assets/services/default.png" class="service-img" alt="Default Service Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($service['name']) ?></h5>
                            <p class="card-text"><strong>Price:</strong> ₹<?= htmlspecialchars($service['price']) ?></p>
                            <?php if (!empty($service['description'])): ?>
                                <p class="card-text"><?= nl2br(htmlspecialchars($service['description'])) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-secondary">No services found for this provider.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
