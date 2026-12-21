<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// ✅ Staff + Role
$sql = "SELECT staff.*, users.user_name, users.role 
        FROM staff 
        INNER JOIN users ON staff.user_id = users.user_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Staff - Glow Lounge Salon</title>
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div class="main-content p-4"  id="main-content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Staff</h2>
    <a href="add_staff.php" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> Add Staff
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-hover table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Staff ID</th>
          <th>Name</th>
          <th>Role</th>
          <th>Salary</th>
          <th>Commission Rate</th>
          <th>Joining Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= htmlspecialchars($row['staff_id']) ?></td>
              <td><?= htmlspecialchars($row['user_name']) ?></td>
              <td><?= htmlspecialchars($row['role']) ?></td>
              <td><?= htmlspecialchars($row['salary']) ?></td>
              <td><?= htmlspecialchars($row['commission_rate']) ?></td>
              <td><?= htmlspecialchars($row['joining_date']) ?></td>
            </tr>
        <?php } } else { ?>
          <tr>
            <td colspan="6" class="text-center">No Staff Found</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
