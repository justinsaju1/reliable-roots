<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

$msg = "";

// DELETE SERVICE
if (isset($_GET['delete'])) {
    $service_id = intval($_GET['delete']);

    // Delete the service
    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $service_id);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Service deleted successfully.</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error deleting service.</div>";
    }
}

// Fetch all services with provider info
$sql = "SELECT s.id, s.name, s.price, s.created_at,
               u.id AS provider_id, u.name AS provider_name, u.service_locations
        FROM services s
        JOIN users u ON s.provider_id = u.id
        ORDER BY s.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Manage Services</h2>
    <?= $msg ?>

    <div class="mb-3">
        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for services..." class="form-control">
    </div>

    <table class="table table-bordered table-striped" id="servicesTable">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Service Name</th>
                <th>Provider</th>
                <th>Price</th>
                <th>Location</th>
                <th>Added On</th>
                <th width="180px">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0):
                $i = 1;
                while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td>
                        <a href="view-provider.php?id=<?= $row['provider_id'] ?>" class="text-decoration-none fw-bold">
                            <?= htmlspecialchars($row['provider_name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($row['price']) ?></td>
                    <td><?= htmlspecialchars($row['service_locations']) ?></td>
                    <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="edit-service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="manage-services.php?delete=<?= $row['id'] ?>"
                           onclick="return confirm('Are you sure you want to delete this service?');"
                           class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile;
            else: ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">No services found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function searchTable() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toLowerCase();
    let table = document.getElementById("servicesTable");
    let trs = table.getElementsByTagName("tr");

    for (let i = 1; i < trs.length; i++) {
        let tds = trs[i].getElementsByTagName("td");
        let show = false;
        for (let j = 0; j < tds.length; j++) {
            if (tds[j].innerText.toLowerCase().indexOf(filter) > -1) {
                show = true;
                break;
            }
        }
        trs[i].style.display = show ? "" : "none";
    }
}
</script>

</body>
</html>
