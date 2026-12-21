<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$payment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT p.*, 
               a.appointment_date, a.client_id, 
               c.client_name AS client_name, c.contact_number, c.email,
               s.service_name
        FROM payments p
        JOIN appointments a ON p.appointment_id = a.appointment_id
        JOIN clients c ON a.client_id = c.client_id
        JOIN services s ON a.service_id = s.service_id
        WHERE p.payment_id = ?";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  die("Payment not found!");
}

$payment = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Invoice</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      overflow-x: hidden;
      background: #f8f9fa;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100%;
      background: #343a40;
      color: #fff;
      padding-top: 70px;
      transition: transform 0.3s ease;
    }
    .sidebar.closed {
      transform: translateX(-250px);
    }
    .sidebar a {
      display: block;
      color: #fff;
      text-decoration: none;
      padding: 15px 20px;
    }
    .sidebar a:hover {
      background: #495057;
    }
    #main-content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 2rem;
      transition: margin-left 0.3s ease;
    }
    #main-content.full-width {
      margin-left: 0;
    }
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-250px);
      }
      .sidebar.active {
        transform: translateX(0);
      }
      #main-content {
        margin-left: 0;
      }
    }
    .invoice-box {
      background: #fff;
      padding: 30px;
      border: 1px solid #ddd;
      box-shadow: 0 0 10px rgba(0,0,0,0.15);
    }
    .invoice-box h2 {
      margin-bottom: 20px;
    }
    .invoice-table th, .invoice-table td {
      padding: 12px;
    }
  </style>
</head>
<body>

<?php include('dashboard_header.php'); ?>


<!-- Main Content -->
<div id="main-content"  class="main-content">
  <div class="container" id="invoiceArea">
    <div class="invoice-box">
      <h2>Invoice #<?php echo $payment['payment_id']; ?></h2>

      <table class="table table-bordered invoice-table">
        <tbody>
          <tr>
            <th>Client Name</th>
            <td><?php echo htmlspecialchars($payment['client_name']); ?></td>
          </tr>
          <tr>
            <th>Contact Number</th>
            <td><?php echo htmlspecialchars($payment['contact_number']); ?></td>
          </tr>
          <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($payment['email']); ?></td>
          </tr>
          <tr>
            <th>Appointment Date</th>
            <td><?php echo htmlspecialchars($payment['appointment_date']); ?></td>
          </tr>
          </tr>
          <tr>
            <th>Service Name</th>
            <td><?php echo htmlspecialchars($payment['service_name']); ?></td>
          </tr>
          <tr>
            <th>Amount</th>
            <td>₨<?php echo number_format($payment['amount'], 2); ?></td>
          </tr>
          <tr>
            <th>Payment Method</th>
            <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
          </tr>
          <tr>
            <th>Paid At</th>
            <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- <div class="text-center my-4">
      <button onclick="printInvoice()" class="btn btn-primary">
        <i class="bi bi-printer"></i> Print Invoice
      </button>
    </div>
  </div>
</div> -->

<script>
// function printInvoice() {
//   var printContents = document.getElementById('invoiceArea').innerHTML;
//   var originalContents = document.body.innerHTML;
//   document.body.innerHTML = printContents;
//   window.print();
//   document.body.innerHTML = originalContents;
// }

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
