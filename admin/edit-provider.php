<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: manage-providers.php");
    exit;
}

$provider_id = intval($_GET['id']);

// Fetch provider details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'provider'");
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$provider = $stmt->get_result()->fetch_assoc();

if (!$provider) {
    die("Provider not found.");
}

// Update provider details
if (isset($_POST['update_provider'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $provider['password'];

    // Profile picture upload
    $profile_picture = $provider['profile_picture'];
    if (!empty($_FILES['profile_picture']['name'])) {
        $img_name = time() . "_" . basename($_FILES['profile_picture']['name']);
        $target = "../assets/profile/" . $img_name;
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target)) {
            $profile_picture = $img_name;
        }
    }

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, bio=?, password=?, profile_picture=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $email, $phone, $bio, $password, $profile_picture, $provider_id);
    $stmt->execute();
    header("Location: edit-provider.php?id=$provider_id&msg=Provider+updated+successfully");
    exit;
}

// Fetch provider services
$services = $conn->query("SELECT * FROM services WHERE provider_id = $provider_id ORDER BY id DESC");

// Update service
if (isset($_POST['update_service'])) {
    $service_id = intval($_POST['service_id']);
    $s_name = trim($_POST['service_name']);
    $s_price = floatval($_POST['service_price']);
    $s_location = trim($_POST['service_location']);
    $s_desc = trim($_POST['service_description']);

    // Service image upload
    $service_image = $_POST['current_image'];
    if (!empty($_FILES['service_image']['name'])) {
        $img_name = time() . "_" . basename($_FILES['service_image']['name']);
        $target = "../assets/services/" . $img_name;
        if (move_uploaded_file($_FILES['service_image']['tmp_name'], $target)) {
            $service_image = $img_name;
        }
    }

    $stmt = $conn->prepare("UPDATE services SET name=?, price=?, location=?, description=?, image=? WHERE id=? AND provider_id=?");
    $stmt->bind_param("sdsssii", $s_name, $s_price, $s_location, $s_desc, $service_image, $service_id, $provider_id);
    $stmt->execute();
    header("Location: edit-provider.php?id=$provider_id&msg=Service+updated");
    exit;
}

// Delete service
if (isset($_GET['delete_service'])) {
    $sid = intval($_GET['delete_service']);
    $conn->query("DELETE FROM services WHERE id = $sid AND provider_id = $provider_id");
    header("Location: edit-provider.php?id=$provider_id&msg=Service+deleted");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Provider - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-img { width: 100px; height: 100px; object-fit: cover; border-radius: 50%; }
        .service-img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="manage-providers.php">← Back to Providers</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Edit Provider</h3>
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <!-- Provider Details -->
    <form method="POST" enctype="multipart/form-data" class="mb-5 p-3 bg-white shadow-sm rounded">
        <h5>Provider Details</h5>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($provider['name']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($provider['email']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($provider['phone']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Bio</label>
            <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($provider['bio']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Password (leave blank to keep current)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Profile Picture</label><br>
           <?php
$profilePic = !empty($provider['profile_picture']) && file_exists("../assets/profile/" . $provider['profile_picture'])
    ? $provider['profile_picture']
    : 'default.png';
?>
<img src="../assets/profile/<?= htmlspecialchars($profilePic) ?>" class="profile-img mb-2">

            <input type="file" name="profile_picture" class="form-control">
        </div>
        <button type="submit" name="update_provider" class="btn btn-primary">Update Provider</button>
    </form>

    <!-- Services Section -->
    <h5>Services</h5>
    <?php if ($services->num_rows > 0): ?>
        <?php while ($service = $services->fetch_assoc()): ?>
            <form method="POST" enctype="multipart/form-data" class="mb-3 p-3 bg-white shadow-sm rounded">
                <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                <input type="hidden" name="current_image" value="<?= $service['image'] ?>">
                <div class="row">
                    <div class="col-md-2">
                        <img src="../assets/services/<?= htmlspecialchars($service['image']) ?>" class="service-img mb-2">
                        <input type="file" name="service_image" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-10">
                        <div class="mb-2">
                            <label>Service Name</label>
                            <input type="text" name="service_name" value="<?= htmlspecialchars($service['name']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Price</label>
                            <input type="number" step="0.01" name="service_price" value="<?= $service['price'] ?>" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label>Location</label>
                            <input type="text" name="service_location" value="<?= htmlspecialchars($service['location'] ?? '') ?>" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label>Description</label>
                            <textarea name="service_description" class="form-control" rows="2"><?= htmlspecialchars($service['description']) ?></textarea>
                        </div>
                        <button type="submit" name="update_service" class="btn btn-success btn-sm">Update Service</button>
                        <a href="?id=<?= $provider_id ?>&delete_service=<?= $service['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this service?')">Delete</a>
                    </div>
                </div>
            </form>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No services found for this provider.</div>
    <?php endif; ?>
</div>

</body>
</html>
