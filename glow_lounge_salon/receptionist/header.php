<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest';
?>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$is_appointments = in_array($current_page, [
  'appointments.php',
  'todays_appointments.php',
  'add_appointment.php',
  'rejected_appointments.php'
]);
?>


<!-- Bootstrap CSS -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  body { overflow-x: hidden; }
  .navbar { padding: 1rem 2rem; }
  .sidebar {
    position: fixed; top: 0; left: 0; width: 250px; height: 100%;
    background: #343a40; color: #fff; padding-top: 70px; transition: transform 0.3s ease;
  }
  .sidebar.closed { transform: translateX(-250px); }
  .sidebar a { display: block; color: #fff; text-decoration: none; padding: 15px 20px; }
  .sidebar a:hover { background: #495057; }
  .main-content { margin-left: 250px; margin-top: 70px; padding: 2rem; transition: margin-left 0.3s ease; }
  .main-content.full-width { margin-left: 0; }
  @media (max-width: 768px) {
    .sidebar { transform: translateX(-250px); }
    .sidebar.active { transform: translateX(0); }
    .main-content { margin-left: 0; }
  }
</style>
<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <div>
      <button class="btn btn-outline-light me-2" id="menu-toggle"><i class="bi bi-list"></i></button>
      <span class="navbar-brand">Glow Lounge Salon </span>
    </div>
    <div>
      <a href="../logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>

 <!-- Appointments Dropdown -->
<a href="#appointmentsSubmenu"
   class="dropdown-toggle"
   data-bs-toggle="collapse"
   aria-expanded="<?= $is_appointments ? 'true' : 'false' ?>">
  <i class="bi bi-calendar-check me-2"></i> Appointments
</a>

<ul class="collapse list-unstyled ps-4 <?= $is_appointments ? 'show' : '' ?>" id="appointmentsSubmenu">
  <li><a href="appointments.php" class="text-white">All Appointments</a></li>
  <li><a href="todays_appointments.php" class="text-white">Today's Appointments</a></li>
  <li><a href="pending_appointments.php" class="text-white">Pending Appointments</a></li>
  <li><a href="rejected_appointments.php" class="text-white">Rejected Appointments</a></li>
</ul>


  <a href="clients.php"><i class="bi bi-people me-2"></i> Clients</a>
  <a href="invoices.php"><i class="bi bi-receipt me-2"></i> Invoices</a>
  <a href="feedback.php"><i class="bi bi-chat-left-text me-2"></i> Feedback</a>
  <a href="account.php"><i class="bi bi-person-circle me-2"></i> My Account</a>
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
