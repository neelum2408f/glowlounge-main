<?php
include('db.php');

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if (!$name || !$email || !$message) {
  echo "<div class='alert alert-warning'>Please fill all fields.</div>";
  exit();
}

// Step 1: Find client
$stmt = $conn->prepare("SELECT client_id FROM clients WHERE client_name = ? AND email = ?");
$stmt->bind_param("ss", $name, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  $client_id = $row['client_id'];
} else {
  // Step 2: Insert new client
  $insertClient = $conn->prepare("INSERT INTO clients (client_name, email) VALUES (?, ?)");
  $insertClient->bind_param("ss", $name, $email);
  $insertClient->execute();
  $client_id = $insertClient->insert_id;
}

// Step 3: Insert feedback
$insertFeedback = $conn->prepare("INSERT INTO feedback (client_id, message) VALUES (?, ?)");
$insertFeedback->bind_param("is", $client_id, $message);

if ($insertFeedback->execute()) {
  echo "<div class='alert alert-success'>Thank you for your feedback! 💚</div>";
} else {
  echo "<div class='alert alert-danger'>Something went wrong. Please try again later.</div>";
}
?>
