<?php
session_start();
include('../db.php');

// Stylist only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'stylist') {
    header("Location: ../login.php");
    exit();
}

// Get all feedback
$sql = "SELECT f.*, c.client_name 
        FROM feedback f 
        JOIN clients c ON f.client_id = c.client_id 
        ORDER BY f.submitted_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Feedback - Stylist Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div class=" main-content" id="main-content">
  <h2>Client Feedback</h2>

  <div class="table-responsive mt-4">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Feedback ID</th>
          <th>Client Name</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= htmlspecialchars($row['feedback_id']) ?></td>
              <td><?= htmlspecialchars($row['client_name']) ?></td>
              <td><?= htmlspecialchars($row['message']) ?></td>
              <td><?= date("d M Y h:i A", strtotime($row['submitted_at'])) ?></td>
            </tr>
        <?php } } else { ?>
          <tr>
            <td colspan="4" class="text-center">No feedback found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
