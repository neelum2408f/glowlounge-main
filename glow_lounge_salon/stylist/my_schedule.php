<?php
session_start();
include('../db.php');

// ✅ Sirf stylist hi allowed:
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'stylist') {
  header("Location: ../login.php");
  exit();
}

$stylist_id = $_SESSION['user_id'];

// ✅ Stylist ka apna schedule:
$sql = "SELECT shift_date, start_time, end_time, assigned_task 
        FROM staff_schedule 
        WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $stylist_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Schedule - Stylist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include('header.php'); ?>

<div class=" main-content" id="main-content">
  <h2>My Schedule</h2>

  <div class="table-responsive mt-4">
    <table class="table table-striped table-hover table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Shift Date</th>
          <th>Start Time</th>
          <th>End Time</th>
          <th>Assigned Task</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= htmlspecialchars($row['shift_date']) ?></td>
              <td><?= htmlspecialchars($row['start_time']) ?></td>
              <td><?= htmlspecialchars($row['end_time']) ?></td>
              <td><?= htmlspecialchars($row['assigned_task']) ?></td>
            </tr>
        <?php } } else { ?>
          <tr>
            <td colspan="4" class="text-center">No schedule found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
