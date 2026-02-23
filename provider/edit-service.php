<?php
include '../includes/db.php';
session_start();


// Ensure provider is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header("Location: ../login.php");
    exit();
}

$provider_id = $_SESSION['user_id'];
$service_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch service details
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ? AND provider_id = ?");
$stmt->bind_param("ii", $service_id, $provider_id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    echo "<div class='alert alert-danger'>Service not found.</div>";
    exit();
}

// Update service
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);

    // Handle image update if uploaded
    $image = $service['image']; // keep old image if not updated
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/services/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image = "uploads/services/" . basename($_FILES["image"]["name"]);
    }

    $update = $conn->prepare("UPDATE services SET name=?, category=?, description=?, price=?, image=? WHERE id=? AND provider_id=?");
    $update->bind_param("sssdsii", $name, $category, $description, $price, $image, $service_id, $provider_id);
    if ($update->execute()) {
        header("Location: manage-services.php?msg=Service updated successfully");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error updating service. Please try again.</div>";
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content p-4">
    <div class="container">
        <h2 class="mb-4">Edit Service</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($service['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($service['category']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($service['description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" name="price" step="0.01" class="form-control" value="<?= htmlspecialchars($service['price']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Service Image</label><br>
                        <?php if (!empty($service['image'])): ?>
                            <img src="../<?= htmlspecialchars($service['image']); ?>" width="100" class="mb-2 rounded"><br>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Leave blank to keep existing image.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Service</button>
                    <a href="manage-services.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
