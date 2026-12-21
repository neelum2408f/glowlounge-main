<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Query: Join feedback + clients table
$sql = "SELECT f.*, c.client_name 
        FROM feedback f
        JOIN clients c ON f.client_id = c.client_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Feedback - Glow Lounge Salon</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>

<?php include('dashboard_header.php'); ?>



<!-- Main Content -->
<div id="main-content" class="main-content">
  <h2>Feedback</h2>

  <div class="table-responsive mt-4">
    <table class="table table-striped table-hover table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Feedback ID</th>
          <th>Client Name</th>
          <th>Message</th>
          <th>Submitted At</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?= htmlspecialchars($row['feedback_id']) ?></td>
            <td><?= htmlspecialchars($row['client_name']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td><?= htmlspecialchars($row['submitted_at']) ?></td>
          </tr>
        <?php } } else { ?>
          <tr>
            <td colspan="4" class="text-center">No Feedback Found</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  const toggle = document.getElementById('menu-toggle');
  const sidebar = document.getElementById('sidebar');
  const main = document.getElementById('main-content');

  toggle.onclick = function () {
    if (window.innerWidth > 768) {
      sidebar.classList.toggle('closed');
      main.classList.toggle('full-width');
    } else {
      sidebar.classList.toggle('active');
    }
  };
</script>

</body>
</html>
