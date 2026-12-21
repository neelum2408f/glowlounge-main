<?php
session_start();
include('../db.php');

// Only receptionist
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
  header("Location: ../login.php");
  exit();
}

// Reject logic
if (isset($_GET['reject_id'])) {
  $reject_id = intval($_GET['reject_id']);
  $stmt = $conn->prepare("UPDATE appointments SET status = 'rejected' WHERE appointment_id = ?");
  $stmt->bind_param("i", $reject_id);
  $stmt->execute();
  header("Location: appointments.php?rejected=1");
  exit();
}


// ✅ Fetch only NOT rejected
$sql = "
  SELECT a.*, c.client_name, s.service_name 
  FROM appointments a 
  JOIN clients c ON a.client_id = c.client_id 
  JOIN services s ON a.service_id = s.service_id
WHERE a.status != 'rejected' AND a.status != 'pending'

  ORDER BY a.appointment_date DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div id="main-content" class=" main-content">
  <h2>All Appointments</h2>

  <?php if (isset($_GET['rejected'])) { ?>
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
          <th>Action</th>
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
  <?= ($row['status'] == 'approved') ? 'Approved' : ucfirst($row['status']) ?>
</td>

              <td>
                <?php if ($row['status'] !== 'rejected') { ?>
                  <a href="?reject_id=<?= $row['appointment_id'] ?>" class="btn btn-danger btn-sm"
                     onclick="return confirm('Are you sure you want to reject this appointment?');">
                    <i class="bi bi-x-circle"></i> Reject
                  </a>
                <?php } ?>
              </td>
            </tr>
        <?php } } else { ?>
          <tr>
            <td colspan="6" class="text-center">No appointments found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
