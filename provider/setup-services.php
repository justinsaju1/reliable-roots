<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../provider/dashboard.php');
    exit;
}

$provider_id = $_SESSION['user_id'];
$msg = '';

// Upload folder path changed to assets/images
$uploadDir = '../assets/images/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $services = $_POST['service'];        // array of service names
    $descriptions = $_POST['description']; // array of descriptions
    $prices = $_POST['price'];            // array of prices

    $imageFiles = $_FILES['image'];       // multiple uploaded images

    if (!empty($services) && !empty($prices) && count($services) === count($prices) && count($services) === count($descriptions)) {
        $stmt = $conn->prepare("INSERT INTO services (provider_id, name, description, price, image) VALUES (?, ?, ?, ?, ?)");

        for ($i = 0; $i < count($services); $i++) {
            $name = trim($services[$i]);
            $description = trim($descriptions[$i]);
            $price = floatval($prices[$i]);

            // Handle image upload
            $imageName = null;
            if (isset($imageFiles['name'][$i]) && $imageFiles['error'][$i] === UPLOAD_ERR_OK) {
                $tmpName = $imageFiles['tmp_name'][$i];
                $originalName = basename($imageFiles['name'][$i]);
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($ext, $allowed)) {
                    $imageName = uniqid('svc_') . '.' . $ext;
                    move_uploaded_file($tmpName, $uploadDir . $imageName);
                }
            }

            if ($name !== '' && $price > 0) {
                $stmt->bind_param("issds", $provider_id, $name, $description, $price, $imageName);
                $stmt->execute();
            }
        }

        $stmt->close();
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "Please fill in all required fields for services.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Setup Your Services - Provider</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: Arial, sans-serif; }
        .container { max-width: 700px; margin-top: 50px; }
        .service-row { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; }
        .service-row > * { flex: 1 1 100%; }
        .service-row input[type="text"],
        .service-row input[type="number"],
        .service-row textarea {
            width: 100%;
            box-sizing: border-box;
        }
        .service-row input[type="file"] {
            max-width: 200px;
        }
        .remove-btn {
            align-self: start;
            margin-top: 25px;
        }
    </style>
    <script>
        function addServiceRow() {
            const container = document.getElementById('services-container');
            const row = document.createElement('div');
            row.className = 'service-row';
            row.innerHTML = `
                <input type="text" name="service[]" placeholder="Service Name" class="form-control" required>
                <textarea name="description[]" placeholder="Service Description" class="form-control" rows="2" required></textarea>
                <input type="number" name="price[]" placeholder="Price" class="form-control" min="0" step="0.01" required>
                <input type="file" name="image[]" accept="image/*" class="form-control">
                <button type="button" class="btn btn-danger remove-btn" onclick="this.parentNode.remove()">Remove</button>
            `;
            container.appendChild(row);
        }
        window.onload = () => addServiceRow();
    </script>
</head>
<body>
<div class="container">
    <h2>Setup Your Services</h2>
    <?php if ($msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div id="services-container"></div>

        <button type="button" class="btn btn-secondary mb-3" onclick="addServiceRow()">Add Another Service</button>
        <br>
        <button type="submit" class="btn btn-primary">Save Services</button>
    </form>
</div>
</body>
</html>
