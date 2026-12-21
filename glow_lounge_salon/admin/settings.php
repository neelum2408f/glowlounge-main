<?php
session_start();
include('../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $conn->prepare("SELECT user_name, email FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
if (!empty($password)) {

  $stmt = $conn->prepare("UPDATE users SET user_name = ?, email = ?, password = ? WHERE user_id = ?");
  $stmt->bind_param("sssi", $name, $email, $password, $user_id);
} else {
  $stmt = $conn->prepare("UPDATE users SET user_name = ?, email = ? WHERE user_id = ?");
  $stmt->bind_param("ssi", $name, $email, $user_id);
}

  if ($stmt->execute()) {
    $message = "Settings updated successfully!";
  } else {
    die("Error: " . $conn->error);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Settings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include('dashboard_header.php'); ?>

<div id="main-content"  class="main-content">
  <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="w-50">
      <h2 class="mb-4">Account Settings</h2>

      <?php if (isset($message)) { ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
      <?php } ?>

      <form method="POST">
        <table class="table table-bordered">
          <tbody>
            <tr>
              <th style="width: 30%;">Name</th>
              <td>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['user_name']); ?>" required>
              </td>
            </tr>
            <tr>
              <th>Email</th>
              <td>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
              </td>
            </tr>
            <tr>
              <th>New Password</th>
              <td>
                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
              </td>
            </tr>
          </tbody>
        </table>

        <div class="text-end">
          <button type="submit" class="btn btn-primary">Update Settings</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
