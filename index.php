<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reliable Roots - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Header -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand">Reliable Roots</a>
      <div class="d-flex">
        <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
        <a href="register.php" class="btn btn-primary">Register</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="bg-light text-center py-5">
    <div class="container">
      <h1 class="display-5 fw-bold">Book Trusted Home Services Online</h1>
      <p class="lead">From cleaning to plumbing, get everything done at your doorstep.</p>
      <a href="#services" class="btn btn-primary btn-lg mt-3">Explore Services</a>
    </div>
  </section>

  <!-- Featured Services -->
  <section id="services" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Popular Services</h2>
      <div class="row">
        <!-- Service Card 1 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/cleaning.jpg" class="card-img-top" alt="Cleaning">
            <div class="card-body">
              <h5 class="card-title">Home Cleaning</h5>
              <p class="card-text">Professional cleaning service to keep your home sparkling.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 2 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/plumber.jpg" class="card-img-top" alt="Plumber">
            <div class="card-body">
              <h5 class="card-title">Plumbing</h5>
              <p class="card-text">Fix taps, pipes, and bathroom leaks with trusted plumbers.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 3 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/electrician.jpg" class="card-img-top" alt="Electrical">
            <div class="card-body">
              <h5 class="card-title">Electrician</h5>
              <p class="card-text">Quick fixes and new installations by certified electricians.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 4 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/gardening.jpg" class="card-img-top" alt="Gardening">
            <div class="card-body">
              <h5 class="card-title">Gardening</h5>
              <p class="card-text">Professional gardening services to keep your outdoor space beautiful.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 5 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/carpentry.jpg" class="card-img-top" alt="Carpentry">
            <div class="card-body">
              <h5 class="card-title">Carpentry</h5>
              <p class="card-text">Expert carpentry services for all your woodworking needs.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 6 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/painting.jpg" class="card-img-top" alt="Painting">
            <div class="card-body">
              <h5 class="card-title">Home Painting</h5>
              <p class="card-text">Professional painting service to keep your home looking fresh.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 7 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/pest-control.jpg" class="card-img-top" alt="Pest Control">
            <div class="card-body">
              <h5 class="card-title">Pest Control</h5>
              <p class="card-text">Effective pest management solutions for your home.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 8 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/appliances.jpg" class="card-img-top" alt="Appliances">
            <div class="card-body">
              <h5 class="card-title">Appliances Repair</h5>
              <p class="card-text">Expert repair services for all your home appliances.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
        <!-- Service Card 9 -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="assets/images/surveillance.jpg" class="card-img-top" alt="Surveillance">
            <div class="card-body">
              <h5 class="card-title">Surveillance Services</h5>
              <p class="card-text">Professional surveillance services to keep your property safe.</p>
              <a href="login.php" class="btn btn-outline-primary">Book Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">© <?= date("Y") ?> Reliable Roots. All rights reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
