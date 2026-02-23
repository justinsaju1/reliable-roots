<?php
$required_role = 'provider';
include '../includes/session.php';
include '../includes/db.php';

// Fetch admin details
$adminQuery = $conn->query("SELECT name, email, phone FROM users WHERE role = 'admin' LIMIT 1");
$admin = $adminQuery->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Reliable Roots (Provider)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Reliable Roots</a>
        <div class="d-flex">
            <span class="text-white me-3">Welcome, <?= htmlspecialchars($_SESSION['name']) ?> 👋</span>
            <a href="settings.php" class="btn btn-outline-light">Settings</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="card shadow-sm p-4">
        <h2 class="text-primary mb-3">Contact Us</h2>
        <p class="lead">Thank you for partnering with <strong>Reliable Roots</strong>!  
        We’re committed to helping you grow your business, reach more customers, and build trust in your services.</p>
        
        <p>Whether you have a question about your bookings, payments, or how to improve your profile,  
        our admin team is here to help you every step of the way.</p>

        <h5 class="mt-4">Admin Contact Details</h5>
        <ul class="list-group">
            <li class="list-group-item"><strong>Name:</strong> <?= htmlspecialchars($admin['name']) ?></li>
            <li class="list-group-item"><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($admin['email']) ?>"><?= htmlspecialchars($admin['email']) ?></a></li>
            
        </ul>

        <div class="mt-4">
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
