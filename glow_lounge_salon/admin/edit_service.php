<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Check if ID provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: manage_service.php");
  exit();
}

$service_id = intval($_GET['id']);
$msg = "";

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $_POST['service_name'];
  $desc = $_POST['description'];
  $price = $_POST['price'];

  $stmt = $conn->prepare("UPDATE services SET service_name=?, description=?, price=? WHERE service_id=?");
  $stmt->bind_param("ssdi", $name, $desc, $price, $service_id);

  if ($stmt->execute()) {
    $msg = "Service updated successfully!";
  } else {
    $msg = "Error updating service!";
  }
  $stmt->close();
}

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM services WHERE service_id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();
$stmt->close();

if (!$service) {
  echo "Service not found!";
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div class="main-content container mt-5"  id="main-content">
  <h2 class="mb-4">Edit Service</h2>

  <?php if ($msg) { ?>
    <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
  <?php } ?>

  <div class="card shadow">
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Service Name</label>
          <input type="text" name="service_name" class="form-control" value="<?= htmlspecialchars($service['service_name']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Service Description</label>
          <textarea name="service_description" class="form-control" rows="4" required><?= htmlspecialchars($service['description']) ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Price </label>
         
            <input type="number" name="price" class="form-control" min="0" step="1" value="<?= htmlspecialchars($service['price']) ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Update Service</button>
        <a href="manage_service.php" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
