<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
    header("Location: ../login.php");
    exit();
}

// Fetch appointments
$sql = "
SELECT 
    a.appointment_id, 
    c.client_name, 
    s.service_name, 
    s.price 
FROM appointments a
JOIN clients c ON a.client_id = c.client_id
JOIN services s ON a.service_id = s.service_id
WHERE a.status IN ('booked','approved')
ORDER BY a.appointment_id DESC
";

$appointments = $conn->query($sql);

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointment_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];

    $stmt = $conn->prepare("INSERT INTO payments (appointment_id, amount, payment_method) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $appointment_id, $amount, $payment_method);
    if ($stmt->execute()) {
        header("Location: invoices.php");
        exit();
    } else {
        $error = "Failed to add invoice.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Invoice</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .invoice-card {
      max-width: 700px;
      margin: auto;
      margin-top: 40px;
      border: 1px solid #ddd;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
    }
    .invoice-card .card-header {
      background-color: #343a40;
      color: white;
      padding: 1rem 1.5rem;
    }
    .invoice-card .card-body {
      padding: 2rem;
    }
    .form-label {
      font-weight: 500;
    }
    .btn-submit {
      padding: 0.5rem 1.5rem;
      font-size: 0.95rem;
    }
  </style>
</head>
<body>

<?php include('header.php'); ?>

<div id="main-content"  class="main-content">
  <div class="card invoice-card">
    <div class="card-header">
      <h5 class="mb-0">Add New Invoice</h5>
    </div>
    <div class="card-body">
      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label for="appointment_id" class="form-label">Select Appointment</label>
          <select name="appointment_id" id="appointment_id" class="form-select" required onchange="fillDetails(this)">
            <option value="">-- Select Appointment --</option>
            <?php while($row = $appointments->fetch_assoc()): ?>
              <option value="<?= $row['appointment_id'] ?>"
                      data-client="<?= $row['client_name'] ?>"
                      data-service="<?= $row['service_name'] ?>"
                      data-amount="<?= $row['price'] ?>">
                <?= "ID #" . $row['appointment_id'] . " - " . $row['client_name'] . " - " . $row['service_name'] ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Client Name</label>
          <input type="text" class="form-control" id="client_name" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Service</label>
          <input type="text" class="form-control" id="service_name" disabled>
        </div>

        <div class="mb-3">
          <label class="form-label">Amount (₨)</label>
          <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Payment Method</label>
          <select name="payment_method" class="form-select" required>
            <option value="">Select Method</option>
            <option>Cash</option>
            <option>Credit Card</option>
            <option>Online Transfer</option>
            <option>JazzCash</option>
            <option>EasyPaisa</option>
          </select>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-primary btn-submit">Save Invoice</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function fillDetails(select) {
  const selected = select.options[select.selectedIndex];
  document.getElementById('client_name').value = selected.dataset.client || '';
  document.getElementById('service_name').value = selected.dataset.service || '';
  document.getElementById('amount').value = selected.dataset.amount || '';
}
</script>

</body>
</html>
