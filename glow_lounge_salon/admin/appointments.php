<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// JOIN query: appointments + clients
$sql = "SELECT appointments.*, clients.client_name, services.service_name 
        FROM appointments 
        INNER JOIN clients ON appointments.client_id = clients.client_id
        INNER JOIN services ON appointments.service_id = services.service_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Appointments - Glow Lounge Salon</title>
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div id="main-content"  class="main-content">
  <h2>Appointments</h2>

  <div class="table-responsive mt-4">
    <table class="table table-striped table-hover table-bordered">
    <thead class="table-dark">
  <tr>
    <th>ID</th>
    <th>Client Name</th>
    <th>Service Name</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th> <!-- New -->
  </tr>
</thead>
<tbody>
  <?php if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= htmlspecialchars($row['appointment_id']) ?></td>
      <td><?= htmlspecialchars($row['client_name']) ?></td>
      <td><?= htmlspecialchars($row['service_name']) ?></td>

      <td><?= htmlspecialchars($row['appointment_date']) ?></td>
      <td><?= htmlspecialchars($row['status']) ?></td>
      <td>
        <a href="view-appointment.php?viewid=<?= $row['appointment_id'] ?>" class="btn btn-sm btn-primary">
          <i class="bi bi-eye"></i> View
        </a>
      </td>
    </tr>
  <?php } } else { ?>
    <tr>
      <td colspan="6" class="text-center">No Appointments Found</td>
    </tr>
  <?php } ?>
</tbody>

    </table>
  </div>
</div>

</body>
</html>
