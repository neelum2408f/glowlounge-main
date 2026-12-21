<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Agar form submit ho
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $service_name = $_POST['service_name'];
  $service_description = $_POST['description'];
  $price = $_POST['price'];

  $stmt = $conn->prepare("INSERT INTO services (service_name, description, price ) VALUES (?, ?, ?)");
  $stmt->bind_param("ssd", $service_name, $service_description, $price );

  if ($stmt->execute()) {
    $success = "Service added successfully!";
  } else {
    $error = "Something went wrong!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Service - Glow Lounge Salon</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include('dashboard_header.php'); ?>  



<div class="main-content container" id="main-content"  >
  <h2 class="mb-4">Add Services</h2>

  <?php if (isset($success)) { ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php } ?>

  <?php if (isset($error)) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php } ?>

  <div class="card shadow">
    <div class="card-body">
      <form method="POST" action="">
        <div class="mb-3">
          <label class="form-label">Service Name</label>
          <input type="text" name="service_name" class="form-control" placeholder="Enter Service Name" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Service Description</label>
          <textarea name=" description" class="form-control" rows="4" placeholder="Enter Description" required></textarea>
        </div>
    <div class="mb-3">
          <label class="form-label">Price</label>
          <input type="number" step="0.1" name="price" class="form-control" placeholder="Enter price" required>


        <button type="submit" class="btn btn-primary">Add Service</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
