<?php
$required_role = 'admin';
include '../includes/session.php';
include '../includes/db.php';

// Fetch all providers
$result = $conn->query("
    SELECT id, name, email, phone, profile_pic
    FROM users 
    WHERE role = 'provider' 
    ORDER BY name ASC
");

// Delete provider
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Delete provider services first (to avoid FK constraint)
    $conn->query("DELETE FROM services WHERE provider_id = $id");
    // Then delete provider
    $conn->query("DELETE FROM users WHERE id = $id AND role = 'provider'");
    header("Location: manage-providers.php?msg=Provider+deleted");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Providers - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-img {
            width: 50px; height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Manage Providers</h3>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if (!empty($row['profile_picture'])): ?>
                                    <img src="../assets/profile/<?= htmlspecialchars($row['profile_picture']) ?>" class="profile-img">
                                <?php else: ?>
                                    <img src="../assets/profile/default.png" class="profile-img">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td>
                                <a href="edit-provider.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit / View</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this provider? All their services will also be deleted!')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No providers found.</div>
    <?php endif; ?>
</div>

</body>
</html>
