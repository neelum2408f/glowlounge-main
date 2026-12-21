<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['viewid'])) {
  die("Appointment ID missing.");
}

$appointment_id = intval($_GET['viewid']);

$sql = "SELECT a.appointment_id, a.appointment_date, a.status, 
               c.client_name, c.email, c.contact_number, c.preferences,
               s.service_name, s.price
        FROM appointments a
        JOIN clients c ON a.client_id = c.client_id
        JOIN services s ON a.service_id = s.service_id
        WHERE a.appointment_id = $appointment_id";

$result = $conn->query($sql);
if (!$result || $result->num_rows == 0) {
  die("Appointment not found.");
}
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      overflow-x: hidden;
      background: #f8f9fa;
    }

    .navbar {
      padding: 1rem 2rem;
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

    .sidebar a {
      color: #fff;
      display: block;
      padding: 15px 20px;
      text-decoration: none;
    }

    .sidebar a:hover {
      background: #495057;
    }

    #main-content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 2rem;
    }

    .card {
      box-shadow: 0 0 9px rgba(0,0,0,0.1);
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
  </style>
</head>
<body>
<?php include('dashboard_header.php'); ?>

<!-- Main Content -->
<div id="main-content"  class="main-content">
  <div class="container-fluid">
    <h3 class="mb-4">Appointment Details</h3>
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
<table class="table table-bordered table-striped">
            <tbody>
              <tr>
                <th style="width: 30%;">Appointment ID</th>
                <td><?= $data['appointment_id'] ?></td>
              </tr>
              <tr>
                <th>Client Name</th>
                <td><?= htmlspecialchars($data['client_name']) ?></td>
              </tr>
              <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($data['email']) ?></td>
              </tr>
              <tr>
                <th>Contact Number</th>
                <td><?= htmlspecialchars($data['contact_number']) ?></td>
              </tr>
              <tr>
                <th>Preferences</th>
                <td><?= htmlspecialchars($data['preferences'] ?? 'N/A') ?></td>
              </tr>
              <tr>
                <th>Service</th>
                <td><?= htmlspecialchars($data['service_name']) ?> (Rs. <?= number_format($data['price'], 0) ?>)</td>
              </tr>
              <tr>
                <th>Appointment Date & Time</th>
                <td><?= date("d M Y, h:i A", strtotime($data['appointment_date'])) ?></td>
              </tr>
              <tr>
                <th>Status</th>
                <td><?= ucfirst($data['status']) ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- JS to toggle sidebar -->
<script>
  const toggleBtn = document.getElementById('menu-toggle');
  const sidebar = document.getElementById('sidebar');

  toggleBtn.onclick = () => {
    sidebar.classList.toggle('active');
  };
</script>

</body>
</html>
