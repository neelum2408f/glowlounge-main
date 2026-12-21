<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
// Add new schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $user_id = $_POST['user_id'];
  $shift_date = $_POST['shift_date'];
  $start_time = $_POST['start_time'];
  $end_time = $_POST['end_time'];
  $assigned_task = $_POST['assigned_task'];

  $stmt = $conn->prepare("INSERT INTO staff_schedule (user_id, shift_date, start_time, end_time, assigned_task) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("issss", $user_id, $shift_date, $start_time, $end_time, $assigned_task);
  $stmt->execute();

  header("Location: staff_schedule.php");
  exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM staff_schedule WHERE schedule_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: staff_schedule.php");
  exit();
}

// Get all staff for dropdown
$staffResult = $conn->query("SELECT user_id, user_name FROM users WHERE role = 'staff' OR role = 'stylist' OR role = 'receptionist'");

// Get all schedules
$sql = "SELECT s.schedule_id, s.shift_date, s.start_time, s.end_time, s.assigned_task,
               u.user_name
        FROM staff_schedule s
        JOIN users u ON s.user_id = u.user_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Staff Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div id="main-content" class="mt-5 pt-5 main-content">
  <div class="container mt-5">
    <h2>Staff Schedule</h2>

    <!-- Add New Schedule Form -->
    <div class="card mb-4">
      <div class="card-header bg-dark text-light">Add New Schedule</div>
      <div class="card-body">
        <form method="POST">
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Select Staff</label>
              <select name="user_id" class="form-select" required>
                <option value="">-- Select Staff --</option>
                <?php while($staff = $staffResult->fetch_assoc()) { ?>
                  <option value="<?= $staff['user_id'] ?>"><?= htmlspecialchars($staff['user_name']) ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Shift Date</label>
              <input type="date" name="shift_date" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Assigned Task</label>
              <input type="text" name="assigned_task" class="form-control" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Start Time</label>
              <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">End Time</label>
              <input type="time" name="end_time" class="form-control" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Add Schedule</button>
        </form>
      </div>
    </div>

    <!-- Schedule Table -->
    <div class="table-responsive">
      <table class="table table-bordered table-hover table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Staff Name</th>
            <th>Shift Date</th>
            <th>Start</th>
            <th>End</th>
            <th>Task</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= $row['schedule_id'] ?></td>
              <td><?= htmlspecialchars($row['user_name']) ?></td>
              <td><?= htmlspecialchars($row['shift_date']) ?></td>
              <td><?= htmlspecialchars($row['start_time']) ?></td>
              <td><?= htmlspecialchars($row['end_time']) ?></td>
              <td><?= htmlspecialchars($row['assigned_task']) ?></td>
              <td>
                <a href="edit_staff_schedule.php?id=<?= $row['schedule_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="?delete=<?= $row['schedule_id'] ?>" onclick="return confirm('Are you sure to delete?')" class="btn btn-sm btn-danger">Delete</a>
              </td>
            </tr>
          <?php } } else { ?>
            <tr><td colspan="7" class="text-center">No schedules found.</td></tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
