<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

$provider_id = $_SESSION['id'];
$msg = "";

// =============================
// ADD NEW SERVICE
// =============================
if (isset($_POST['add_service'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $path = "../assets/services/" . basename($image);

    if (move_uploaded_file($tmp, $path)) {
        $stmt = $conn->prepare("INSERT INTO services (provider_id, name, description, price, image, category, status) 
                                VALUES (?, ?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("issdss", $provider_id, $name, $description, $price, $image, $category);
        $stmt->execute();
        $msg = "<div class='alert alert-success'>Service added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Failed to upload image.</div>";
    }
}

// =============================
// DELETE SERVICE (CASCADE HANDLED BY DB)
// =============================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM services WHERE id=? AND provider_id=?");
    $stmt->bind_param("ii", $id, $provider_id);
    $stmt->execute();
    $stmt->close();

    $msg = "<div class='alert alert-success'>Service deleted successfully!</div>";
    header("Location: manage-services.php");
    exit;
}

// =============================
// EDIT SERVICE - LOAD DATA
// =============================
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM services WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("ii", $edit_id, $provider_id);
    $stmt->execute();
    $edit_service = $stmt->get_result()->fetch_assoc();
}

// =============================
// UPDATE SERVICE
// =============================
if (isset($_POST['update_service'])) {
    $service_id = intval($_POST['service_id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $path = "../assets/services/" . basename($image);
        if (move_uploaded_file($tmp, $path)) {
            $stmt = $conn->prepare("UPDATE services 
                                    SET name=?, description=?, price=?, category=?, image=? 
                                    WHERE id=? AND provider_id=?");
            $stmt->bind_param("ssdssii", $name, $description, $price, $category, $image, $service_id, $provider_id);
        }
    } else {
        $stmt = $conn->prepare("UPDATE services 
                                SET name=?, description=?, price=?, category=? 
                                WHERE id=? AND provider_id=?");
        $stmt->bind_param("ssd sii", $name, $description, $price, $category, $service_id, $provider_id);
    }
    $stmt->execute();
    $msg = "<div class='alert alert-success'>Service updated successfully!</div>";
}

// =============================
// Get provider services
// =============================
$result = $conn->query("SELECT * FROM services WHERE provider_id = $provider_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">← Dashboard</a>
    <a href="profile.php" class="btn btn-outline-light">Back to Profile</a>
  </div>
</nav>

<div class="container mt-4">
  <?= $msg ?>

  <h4 class="mb-3"><?= isset($edit_service) ? "Edit Service" : "Add New Service" ?></h4>
  <form method="POST" enctype="multipart/form-data" class="row g-3 mb-5">
    <?php if (isset($edit_service)): ?>
      <input type="hidden" name="service_id" value="<?= $edit_service['id'] ?>">
    <?php endif; ?>
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Service Name" value="<?= $edit_service['name'] ?? '' ?>" required>
    </div>
    <div class="col-md-6">
      <input type="text" name="category" class="form-control" placeholder="Category (e.g., Plumbing)" value="<?= $edit_service['category'] ?? '' ?>" required>
    </div>
    <div class="col-md-6">
      <input type="number" name="price" step="0.01" class="form-control" placeholder="Price" value="<?= $edit_service['price'] ?? '' ?>" required>
    </div>
    <div class="col-md-6">
      <input type="file" name="image" class="form-control" <?= isset($edit_service) ? '' : 'required' ?>>
      <?php if (!empty($edit_service['image'])): ?>
        <small class="text-muted">Current: <?= htmlspecialchars($edit_service['image']) ?></small>
      <?php endif; ?>
    </div>
    <div class="col-12">
      <textarea name="description" class="form-control" rows="3" placeholder="Service Description"><?= $edit_service['description'] ?? '' ?></textarea>
    </div>
    <div class="col-12">
      <button type="submit" name="<?= isset($edit_service) ? 'update_service' : 'add_service' ?>" class="btn btn-primary">
        <?= isset($edit_service) ? 'Update Service' : 'Add Service' ?>
      </button>
    </div>
  </form>

  <h4 class="mb-3">My Services</h4>
  <?php if ($result->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
          <div class="card shadow-sm h-100">
            <img src="../assets/services/<?= $row['image'] ?>" class="card-img-top" height="200" style="object-fit: cover;">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
              <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
              <p><strong>₹<?= number_format($row['price'], 2) ?></strong></p>
              <a href="edit-service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info">You have not added any services yet.</div>
  <?php endif; ?>
</div>
</body>
</html>