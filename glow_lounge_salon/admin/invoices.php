<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM payments WHERE payment_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: invoices.php");
  exit();
}

// Fetch joined data
$sql = "
SELECT 
  p.payment_id, 
  p.amount, 
  p.payment_date, 
  a.appointment_id, 
  c.client_name AS client_name
FROM payments p
JOIN appointments a ON p.appointment_id = a.appointment_id
JOIN clients c ON a.client_id = c.client_id
ORDER BY p.payment_id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Invoice List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div class="main-content "  id="main-content">
  <h2 class="mb-4">Invoice List</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Invoice ID</th>
        <th>Client Name</th>
        <th>Amount </th>
        <th>Payment Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
          <td>" . $i++ . "</td>
          <td>" . htmlspecialchars($row['payment_id']) . "</td>
          <td>" . htmlspecialchars($row['client_name']) . "</td>
          <td>₨ " . number_format($row['amount']) . "</td>
          <td>" . htmlspecialchars($row['payment_date']) . "</td>
          <td>
            <a href='view_invoice.php?id={$row['payment_id']}' class='btn btn-sm btn-primary'>View</a>
            <a href='invoices.php?delete={$row['payment_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
          </td>
        </tr>";
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
