<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = trim($_POST['user_name']);
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $role = trim($_POST['role']);
  $contact = trim($_POST['contact_number']);
  $salary = trim($_POST['salary']);
  $commission = trim($_POST['commission_rate']);
  $joining_date = trim($_POST['joining_date']);

  // Check duplicate email
  $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check_result = $check->get_result();

  if ($check_result->num_rows > 0) {
    $message = "Email already exists!";
  } else {
    // 1. Insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (user_name, email, password, role, contact_number) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $hashed_password, $role, $contact);
    $stmt->execute();
    $user_id = $stmt->insert_id;

    // 2. Insert staff details
    $stmt2 = $conn->prepare("INSERT INTO staff (user_id, salary, commission_rate, joining_date) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("idds", $user_id, $salary, $commission, $joining_date);
    $stmt2->execute();

    $message = "New $role added successfully!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include('dashboard_header.php'); ?>

<div id="main-content" class="mt-5 pt-4  main-content ">
  <div class="container">
    <h2 class="mb-4">Add Staff / Stylist / Receptionist</h2>

    <?php if ($message) { ?>
      <div class="alert alert-info"><?= $message ?></div>
    <?php } ?>

    <form method="POST" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="user_name" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Contact Number</label>
        <input type="text" name="contact_number" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
          <option value="stylist">Stylist</option>
          <option value="receptionist">Receptionist</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Salary</label>
        <input type="number" step="0.01" name="salary" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Commission Rate</label>
        <input type="number" step="0.01" name="commission_rate" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Joining Date</label>
        <input type="date" name="joining_date" class="form-control">
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">Add Staff</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
