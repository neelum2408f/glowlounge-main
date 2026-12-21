<?php
session_start();
include('../db.php');

// Sirf receptionist access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
  header("Location: ../login.php");
  exit();
}

// Receptionist name
$name = $_SESSION['name'];

// Count Queries
$total_appointments = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];
$today_appointments = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE DATE(appointment_date) = CURDATE()")->fetch_assoc()['total'];
$total_clients = $conn->query("SELECT COUNT(*) AS total FROM clients")->fetch_assoc()['total'];
$total_invoices = $conn->query("SELECT COUNT(*) AS total FROM payments")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Receptionist Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { overflow-x: hidden; background: #f8f9fa; }
    .navbar { padding: 1rem 2rem; }
    .sidebar {
      position: fixed; top: 0; left: 0; width: 250px; height: 100%;
      background: #343a40; color: #fff; padding-top: 70px;
    }
    .sidebar a { color: #fff; display: block; padding: 15px 20px; text-decoration: none; }
    .sidebar a:hover { background: #495057; }
      #main-content { margin-left: 250px; margin-top: 70px; padding: 2rem; transition: margin-left 0.3s ease; }
    #main-content.full-width { margin-left: 0; }
    .dashboard-card {
      background: #fff; border-radius: 8px; padding: 2rem;
      text-align: center; box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .dashboard-card i { font-size: 3rem; }
    .dashboard-card h5 { margin-top: 1rem; font-weight: 600; }
    .dashboard-card h3 { margin-top: 0.5rem; font-weight: bold; }
  </style>
</head>
<body>
<?php include('header.php'); ?>

<!-- Main Content -->
<div id="main-content" class="main-content">
  <div class="container-fluid">
    <h1>Welcome,Receptionist </h1>
     <p>This is your  Dashboard.</p>
    <p class="text-muted">Logged in as: <?= htmlspecialchars($name) ?></p>
   

    <div class="row g-4 mt-4">
      <!-- 3 cards first row -->
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-calendar-event-fill text-primary"></i>
          <h5>Total Appointments</h5>
          <h3><?= $total_appointments ?></h3>
        </div>
      </div>

      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-calendar-day text-success"></i>
          <h5>Today's Appointments</h5>
          <h3><?= $today_appointments ?></h3>
        </div>
      </div>

      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-people-fill text-warning"></i>
          <h5>Total Clients</h5>
          <h3><?= $total_clients ?></h3>
        </div>
      </div>

      <!-- 4th card second row -->
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-receipt text-info"></i>
          <h5>Total Invoices</h5>
          <h3><?= $total_invoices ?></h3>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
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
  });
</script>

</body>
</html>
