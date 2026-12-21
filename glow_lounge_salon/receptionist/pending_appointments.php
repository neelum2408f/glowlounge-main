<?php
session_start();
include('../db.php');

// Sirf receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
  header("Location: ../login.php");
  exit();
}

// Approve action
if (isset($_GET['approve_id'])) {
  $approve_id = intval($_GET['approve_id']);
  $stmt = $conn->prepare("UPDATE appointments SET status = 'approved' WHERE appointment_id = ?");
  $stmt->bind_param("i", $approve_id);
  $stmt->execute();
  header("Location: pending_appointments.php?approved=1");
  exit();
}

// Reject action
if (isset($_GET['reject_id'])) {
  $reject_id = intval($_GET['reject_id']);
  $stmt = $conn->prepare("UPDATE appointments SET status = 'rejected' WHERE appointment_id = ?");
  $stmt->bind_param("i", $reject_id);
  $stmt->execute();
  header("Location: pending_appointments.php?rejected=1");
  exit();
}

// Fetch pending appointments
$result = $conn->query("
  SELECT a.*, c.client_name, s.service_name 
  FROM appointments a 
  JOIN clients c ON a.client_id = c.client_id 
  JOIN services s ON a.service_id = s.service_id
  WHERE a.status = 'pending'
  ORDER BY a.appointment_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Pending Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div id="main-content" class=" main-content">
  <h2>Pending Appointments</h2>

  <?php if (isset($_GET['approved'])) { ?>
    <div class="alert alert-success">Appointment approved!</div>
  <?php } elseif (isset($_GET['rejected'])) { ?>
    <div class="alert alert-warning">Appointment rejected!</div>
  <?php } ?>

  <div class="table-responsive mt-4">
    <table class="table table-bordered table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Client</th>
          <th>Service</th>
          <th>Date</th>
          <th>Status</th>
          <th>Actions</th>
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
          <td>
  <?php
    echo ($row['status'] == 'approved') ? 'approved' : ucfirst($row['status']);
  ?>
</td>
              <td>
                <a href="?approve_id=<?= $row['appointment_id'] ?>" class="btn btn-success btn-sm"
                   onclick="return confirm('Approve this appointment?');">
                  <i class="bi bi-check-circle"></i> Approve
                </a>
                <a href="?reject_id=<?= $row['appointment_id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Reject this appointment?');">
                  <i class="bi bi-x-circle"></i> Reject
                </a>
              </td>
            </tr>
        <?php } } else { ?>
          <tr><td colspan="6" class="text-center">No pending appointments found.</td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
