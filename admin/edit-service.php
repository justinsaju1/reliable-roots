<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage-services.php");
    exit;
}

$service_id = intval($_GET['id']);
$msg = "";
$error = "";

// Fetch service + provider's service_locations (join users)
$stmt = $conn->prepare("
    SELECT s.*, u.service_locations, u.id AS provider_id
    FROM services s
    JOIN users u ON s.provider_id = u.id
    WHERE s.id = ?
");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    header("Location: manage-services.php");
    exit;
}

// Figure out which image column your services table uses
// prefer 'service_image' then 'image' then other possible keys
$image_col = null;
if (array_key_exists('service_image', $service)) {
    $image_col = 'service_image';
} elseif (array_key_exists('image', $service)) {
    $image_col = 'image';
} elseif (array_key_exists('img', $service)) {
    $image_col = 'img';
}

// helper to get image filename from row safely
$imgFile = '';
if ($image_col && !empty($service[$image_col])) {
    $imgFile = $service[$image_col];
}

// build paths for display
$projectServiceDir = __DIR__ . '/../assets/services/'; // absolute path to assets/services
$imgRelPath = '../assets/services/default.png'; // default path shown in <img>
if (!empty($imgFile)) {
    $abs = $projectServiceDir . $imgFile;
    if (file_exists($abs) && is_file($abs)) {
        $imgRelPath = '../assets/services/' . $imgFile;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $locations   = trim($_POST['service_locations'] ?? '');

    // image upload (optional)
    $newImageName = $imgFile; // default preserve current
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $original = basename($_FILES['image']['name']);
        $newImageName = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $original);
        $targetAbs = $projectServiceDir . $newImageName;

        if (!is_dir($projectServiceDir)) {
            mkdir($projectServiceDir, 0755, true);
        }

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetAbs)) {
            $error .= "Failed to move uploaded image file. ";
            // keep old image if move fails
            $newImageName = $imgFile;
        } else {
            // optional: you may delete old file here if you want
            $imgRelPath = '../assets/services/' . $newImageName;
        }
    }

    // Build update for services table dynamically depending on image_col presence
    // Always update name, price, description. Update image column only if it exists in DB.
    if ($image_col) {
        $sql = "UPDATE services SET name = ?, price = ?, description = ?, $image_col = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdssi", $name, $price, $description, $newImageName, $service_id);
    } else {
        // image column unknown — update only other fields
        $stmt = $conn->prepare("UPDATE services SET name = ?, price = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sdsi", $name, $price, $description, $service_id);
    }

    if ($stmt->execute()) {
        // update users.service_locations (provider's locations)
        if (isset($service['provider_id'])) {
            $upd = $conn->prepare("UPDATE users SET service_locations = ? WHERE id = ?");
            $upd->bind_param("si", $locations, $service['provider_id']);
            $upd->execute();
        }
        $msg = "<div class='alert alert-success'>Service updated successfully.</div>";
    } else {
        $error .= "Database update failed: " . $conn->error;
    }

    // Refresh service row after update
    $stmt = $conn->prepare("
        SELECT s.*, u.service_locations, u.id AS provider_id
        FROM services s
        JOIN users u ON s.provider_id = u.id
        WHERE s.id = ?
    ");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $service = $stmt->get_result()->fetch_assoc();

    // recompute image values
    $imgFile = ($image_col && !empty($service[$image_col])) ? $service[$image_col] : '';
    $imgRelPath = '../assets/services/default.png';
    if (!empty($imgFile) && file_exists($projectServiceDir . $imgFile)) {
        $imgRelPath = '../assets/services/' . $imgFile;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Edit Service - Admin</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    .service-img { width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #ddd; }
  </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a href="manage-services.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
</nav>

<div class="container mt-4">
  <h2>Edit Service</h2>

  <?= $msg ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3 text-center">
      <img src="<?= htmlspecialchars($imgRelPath) ?>" alt="Service Image" class="service-img mb-2">
      <div>
        <input type="file" name="image" class="form-control mt-2">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Service Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($service['name'] ?? '') ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Price (₹)</label>
      <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($service['price'] ?? '0.00') ?>" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Service Locations (from provider profile)</label>
      <input type="text" name="service_locations"
             value="<?= htmlspecialchars($service['service_locations'] ?? '') ?>"
             class="form-control" placeholder="Comma separated locations">
      <div class="form-text">Editing this will update the provider's locations (users.service_locations).</div>
    </div>

    <div class="d-grid">
      <button class="btn btn-primary">Update Service</button>
    </div>
  </form>
</div>

</body>
</html>
