<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get schedule ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get current schedule
$stmt = $conn->prepare("SELECT s.*, u.user_name FROM staff_schedule s JOIN users u ON s.user_id = u.user_id WHERE s.schedule_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
  die("Schedule not found.");
}
$schedule = $result->fetch_assoc();

// Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $shift_date = $_POST['shift_date'];
  $start_time = $_POST['start_time'];
  $end_time = $_POST['end_time'];
  $assigned_task = $_POST['assigned_task'];

  $stmt = $conn->prepare("UPDATE staff_schedule SET shift_date=?, start_time=?, end_time=?, assigned_task=? WHERE schedule_id=?");
  $stmt->bind_param("ssssi", $shift_date, $start_time, $end_time, $assigned_task, $id);
  $stmt->execute();

  header("Location: staff_schedule.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Staff Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div id="main-content" class="mt-5 pt-5 main-content">
  <div class="container mt-5">
    <h2>Edit Staff Schedule</h2>

    <form method="POST" class="mt-4">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th style="width: 30%;">Field</th>
            <th>Value</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Staff</td>
            <td>
              <input type="text" class="form-control" value="<?= htmlspecialchars($schedule['user_name']) ?>" disabled>
            </td>
          </tr>
          <tr>
            <td>Shift Date</td>
            <td>
              <input type="date" name="shift_date" value="<?= htmlspecialchars($schedule['shift_date']) ?>" class="form-control" required>
            </td>
          </tr>
          <tr>
            <td>Start Time</td>
            <td>
              <input type="time" name="start_time" value="<?= htmlspecialchars($schedule['start_time']) ?>" class="form-control" required>
            </td>
          </tr>
          <tr>
            <td>End Time</td>
            <td>
              <input type="time" name="end_time" value="<?= htmlspecialchars($schedule['end_time']) ?>" class="form-control" required>
            </td>
          </tr>
          <tr>
            <td>Assigned Task</td>
            <td>
              <input type="text" name="assigned_task" value="<?= htmlspecialchars($schedule['assigned_task']) ?>" class="form-control" required>
            </td>
          </tr>
        </tbody>
      </table>

      <button type="submit" class="btn btn-success">Update Schedule</button>
      <a href="staff_schedule.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</div>

</body>
</html>
