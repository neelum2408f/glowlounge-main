<?php

session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}




$name = $_SESSION['name'];

// Count Queries
// Count Clients
$clients = $conn->query("SELECT COUNT(*) AS total FROM clients")->fetch_assoc()['total'];

// Count Appointments
$appointments = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];

// Count Staff
$staff = $conn->query("SELECT COUNT(*) AS total FROM staff")->fetch_assoc()['total'];
// Count feedback
$feedback = $conn->query("SELECT COUNT(*) AS total FROM feedback")->fetch_assoc()['total'];

// Get user name
$user_id = $_SESSION['user_id'];

$sql = "SELECT user_name FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();
  $name = $user['user_name'];
} else {
  $name = "Admin"; // fallback
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Glow Admin Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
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

    .dashboard-card {
      background: #fff;
      border-radius: 8px;
      padding: 2rem;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
    }

    .dashboard-card i {
      font-size: 3rem;
    }

    .dashboard-card h5 {
      margin-top: 1rem;
      font-weight: 600;
    }

    .dashboard-card h3 {
      margin-top: 0.5rem;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Top Navbar -->
  <nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div>
        <button class="btn btn-outline-light me-2" id="menu-toggle">
          <i class="bi bi-list"></i>
        </button>
        <span class="navbar-brand">Glow Lounge Salon </span>
      </div>
      <div>
  <a href="/glow_lounge_salon/logout.php" class="btn btn-danger">
  <i class="bi bi-box-arrow-right"></i> Logout
</a>

      </div>
    </div>
  </nav>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <a href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
  <a href="appointments.php"><i class="bi bi-calendar-check me-2"></i> Appointments</a>
  <a href="clients.php"><i class="bi bi-people me-2"></i> Clients</a>

  <!-- Staff Dropdown -->
  <a href="#staffSubmenu" class="dropdown-toggle" data-bs-toggle="collapse" aria-expanded="false">
    <i class="bi bi-person-badge me-2"></i> Staff
  </a>
  <ul class="collapse list-unstyled ps-4" id="staffSubmenu">
    <li><a href="staff.php" class="text-white">Manage Staff</a></li>
    <li><a href="staff_schedule.php" class="text-white">Staff Schedule</a></li>
  </ul>

  <!-- Service Dropdown -->
  <a href="#serviceSubmenu" class="dropdown-toggle" data-bs-toggle="collapse" aria-expanded="false">
    <i class="bi bi-scissors me-2"></i> Service
  </a>
  <ul class="collapse list-unstyled ps-4" id="serviceSubmenu">
    <li><a href="add_service.php" class="text-white">Add Service</a></li>
    <li><a href="manage_service.php" class="text-white">Manage Service</a></li>
  </ul>

  <a href="invoices.php"><i class="bi bi-receipt me-2"></i> Invoices</a>
    <a href="view_messages.php"><i class="bi bi-receipt me-2"></i> Contacts</a>
  <a href="feedback.php"><i class="bi bi-chat-left-text me-2"></i> Feedback</a>
  <a href="settings.php"><i class="bi bi-gear me-2"></i> Settings</a>
</div>


 <!-- Main Content -->
<div id="main-content"  class="main-content">
  <div class="container-fluid">
    <h1>Welcome, Admin</h1>
    <p>This is your Dashboard. </p>
<p class="text-muted">Logged in as: <?php echo htmlspecialchars($name); ?></p>
 <div class="row g-4 mt-4">
     <!-- Card 1 -->
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-calendar-event-fill text-success"></i>
          <h5>Appointments</h5>
          <h3><?php echo $appointments; ?></h3>
        </div>
      </div>


   
      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-people-fill text-primary"></i>
          <h5>Total Clients</h5>
          <h3><?php echo $clients; ?></h3>
        </div>
      </div>

 

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-person-lines-fill text-info"></i>
          <h5>Staff</h5>
          <h3><?php echo $staff; ?></h3>
        </div>
      </div>

      <!-- Card 4 - Next row automatically -->
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-chat-left-text-fill text-warning"></i>
          <h5>Feedback</h5>
          <h3><?php echo $feedback; ?></h3>
        </div>
      </div>
    </div>
  </div>
</div>
  <!-- Toggle Script -->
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
