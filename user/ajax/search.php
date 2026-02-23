<?php
include '../../includes/db.php';

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM services WHERE name LIKE ? OR category LIKE ?";
$stmt = $conn->prepare($sql);
$search = "%$keyword%";
$stmt->bind_param("ss", $search, $search);
$stmt->execute();
$result = $stmt->get_result();

echo '<h3 class="mb-4">Search Results</h3>';
echo '<div class="row">';
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo '<div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
              <img src="../assets/images/'.htmlspecialchars($row['image']).'" class="card-img-top" alt="'.htmlspecialchars($row['name']).'">
              <div class="card-body">
                <h5 class="card-title">'.htmlspecialchars($row['name']).'</h5>
                <p class="card-text">'.htmlspecialchars($row['description']).'</p>
                <p class="text-muted">₹'.number_format($row['price'], 2).'</p>
                <a href="service-details.php?id='.$row['id'].'" class="btn btn-primary">View & Book</a>
              </div>
            </div>
          </div>';
  }
} else {
  echo '<div class="col"><div class="alert alert-warning">No services found.</div></div>';
}
echo '</div>';
