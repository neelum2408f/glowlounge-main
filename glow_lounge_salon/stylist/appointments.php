<?php
session_start();
include('../db.php');

// ✅ Sirf stylist role allowed:
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'stylist') {
  header("Location: ../login.php");
  exit();
}

$stylist_id = $_SESSION['user_id'];

// ✅ Sirf iss stylist ke appointments:
$sql = "SELECT a.appointment_id, a.appointment_date, a.status,
               c.client_name, s.service_name
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        JOIN services s ON a.service_id = s.service_id
        WHERE a.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $stylist_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Appointments - Stylist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include('header.php'); ?>

<div class=" main-content" id="main-content">
  <h2>My Appointments</h2>

  <div class="table-responsive mt-4">
    <table class="table table-striped table-hover table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Appointment ID</th>
          <th>Client Name</th>
          <th>Service</th>
          <th>Date & Time</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= htmlspecialchars($row['appointment_id']) ?></td>
              <td><?= htmlspecialchars($row['client_name']) ?></td>
              <td><?= htmlspecialchars($row['service_name']) ?></td>
              <td><?= date("d M Y, h:i A", strtotime($row['appointment_date'])) ?></td>
              <td><?= ucfirst($row['status']) ?></td>
            </tr>
        <?php }
        } else { ?>
          <tr>
            <td colspan="5" class="text-center">No appointments found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
