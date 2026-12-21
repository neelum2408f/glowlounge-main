<?php
session_start();
include('../db.php');

// Only receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
  header("Location: ../login.php");
  exit();
}

// Fetch only rejected
$result = $conn->query("
  SELECT a.*, c.client_name, s.service_name 
  FROM appointments a 
  JOIN clients c ON a.client_id = c.client_id 
  JOIN services s ON a.service_id = s.service_id
  WHERE a.status = 'rejected'
  ORDER BY a.appointment_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Rejected Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div id="main-content" class="p-5 main-content">
  <h2>Rejected Appointments</h2>

  <div class="table-responsive mt-4">
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Client</th>
          <th>Service</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= htmlspecialchars($row['appointment_id']) ?></td>
              <td><?= htmlspecialchars($row['client_name']) ?></td>
              <td><?= htmlspecialchars($row['service_name']) ?></td>
              <td><?= htmlspecialchars($row['appointment_date']) ?></td>
              <td class="text-danger fw-bold"><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
            </tr>
        <?php } } else { ?>
          <tr><td colspan="5" class="text-center">No rejected appointments found.</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
