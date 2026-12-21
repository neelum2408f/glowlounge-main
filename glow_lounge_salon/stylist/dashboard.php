<?php


session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'stylist') {
    header("Location: ../login.php");
    exit();
}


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



// Example counts
$appointments = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE user_id = $user_id")->fetch_assoc()['total'] ?? 0;
$schedule = $conn->query("SELECT COUNT(*) AS total FROM staff_schedule WHERE user_id = $user_id")->fetch_assoc()['total'] ?? 0;
$feedback = $conn->query("SELECT COUNT(*) AS total FROM feedback WHERE client_id IN (SELECT client_id FROM appointments WHERE user_id = $user_id)")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Stylist Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { overflow-x: hidden; background: #f8f9fa; }
    .navbar { padding: 1rem 2rem; }
    .sidebar { position: fixed; top: 0; left: 0; width: 250px; height: 100%; background: #343a40; color: #fff; padding-top: 70px; transition: transform 0.3s ease; }
    .sidebar a { display: block; color: #fff; text-decoration: none; padding: 15px 20px; }
    .sidebar a:hover { background: #495057; }
    #main-content { margin-left: 250px; margin-top: 70px; padding: 2rem; transition: margin-left 0.3s ease; }
    #main-content.full-width { margin-left: 0; }
    @media (max-width: 768px) { .sidebar { transform: translateX(-250px); } .sidebar.active { transform: translateX(0); } #main-content { margin-left: 0; } }
    .dashboard-card { background: #fff; border-radius: 8px; padding: 2rem; text-align: center; box-shadow: 0 0 10px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
    .dashboard-card:hover { transform: translateY(-5px); }
    .dashboard-card i { font-size: 3rem; }
    .dashboard-card h5 { margin-top: 1rem; font-weight: 600; }
    .dashboard-card h3 { margin-top: 0.5rem; font-weight: bold; }
  </style>
</head>
<body>
<?php include('header.php'); ?>
<div id="main-content" class="main-content">
  <div class="container-fluid">
    <h1>Welcome, Stylist</h1>
    <p>This is your Dashboard.</p>
    <p class="text-muted">Logged in as: <?= htmlspecialchars($name) ?></p>

    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-calendar-check text-success"></i>
          <h5>My Appointments</h5>
          <h3><?= $appointments ?></h3>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-clock text-primary"></i>
          <h5>My Schedule</h5>
          <h3><?= $schedule ?></h3>
        </div>
      </div>
      <div class="col-md-4">
        <div class="dashboard-card">
          <i class="bi bi-chat-left-text text-warning"></i>
          <h5>My Feedback</h5>
          <h3><?= $feedback ?></h3>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const toggle = document.getElementById('menu-toggle');
const sidebar = document.getElementById('sidebar');
const main = document.getElementById('main-content');
toggle.onclick = function () {
  if (window.innerWidth > 768) { sidebar.classList.toggle('closed'); main.classList.toggle('full-width'); }
  else { sidebar.classList.toggle('active'); }
};
</script>

</body>
</html>
