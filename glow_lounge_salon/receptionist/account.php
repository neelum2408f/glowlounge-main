<?php
session_start();
include('../db.php');

// ✅ Sirf receptionist login ho
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'receptionist') {
  header("Location: ../login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// ✅ User data fetch
$stmt = $conn->prepare("SELECT user_name, email, contact_number FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// ✅ Form handle
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['user_name'];
  $email = $_POST['email'];
  $contact = $_POST['contact_number'];
  $password = $_POST['password'];

  if (!empty($password)) {
    // Password diya gaya ho toh update karna hai (plain text as per your logic)
    $stmt = $conn->prepare("UPDATE users SET user_name=?, email=?, contact_number=?, password=? WHERE user_id=?");
    $stmt->bind_param("ssssi", $name, $email, $contact, $password, $user_id);
  } else {
    // Password blank ho toh update nahi karna
    $stmt = $conn->prepare("UPDATE users SET user_name=?, email=?, contact_number=? WHERE user_id=?");
    $stmt->bind_param("sssi", $name, $email, $contact, $user_id);
  }
  $stmt->execute();

  header("Location: account.php?success=1");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Account - Receptionist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<div class="d-flex justify-content-center align-items-center main-content" id="main-content" style="min-height: 80vh;">
  <div class="card shadow" style="max-width: 600px; width: 100%;">
    <div class="card-body">
      <h2 class="mb-4">My Account</h2>

      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success">Profile updated successfully!</div>
      <?php } ?>

      <table class="table table-striped">
        <tbody>
          <form method="POST">
            <tr>
              <td><label class="form-label">Name</label></td>
              <td><input type="text" name="user_name" value="<?= htmlspecialchars($user['user_name']) ?>" class="form-control" required></td>
            </tr>

            <tr>
              <td><label class="form-label">Email</label></td>
              <td><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required></td>
            </tr>

            <tr>
              <td><label class="form-label">Contact Number</label></td>
              <td><input type="text" name="contact_number" value="<?= htmlspecialchars($user['contact_number']) ?>" class="form-control" required></td>
            </tr>

            <tr>
              <td><label class="form-label">New Password</label></td>
              <td><input type="text" name="password" placeholder="Leave blank to keep current password" class="form-control"></td>
            </tr>

            <tr>
              <td colspan="2" class="text-center">
                <button type="submit" class="btn btn-primary">Update</button>
              </td>
            </tr>
          </form>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
