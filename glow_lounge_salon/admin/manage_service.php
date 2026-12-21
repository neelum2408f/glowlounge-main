<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete service
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM services WHERE service_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: manage_service.php");
  exit();
}

// Fetch all services
$result = $conn->query("SELECT * FROM services ORDER BY service_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div class="main-content "  id="main-content">
  <h2 class="mb-4">Manage Services</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Service Name</th>
        <th>Service Price (PKR)</th>
        <th>Creation Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $i++ . "</td>
                <td>" . htmlspecialchars($row['service_name']) . "</td>
                <td>₨ " . number_format($row['price']) . "</td>
                <td>" . $row['created_at'] . "</td>
                <td>
                  <a href='edit_service.php?id={$row['service_id']}' class='btn btn-sm btn-primary'>Edit</a>
                  <a href='manage_service.php?delete={$row['service_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
              </tr>";
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
