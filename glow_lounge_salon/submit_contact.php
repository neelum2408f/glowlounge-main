<?php
include('db.php');

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if ($name && $email && $message) {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Thank you for contacting us! We'll get back to you soon.</div>";
    } else {
        echo "<div class='alert alert-danger'>Something went wrong. Try again later.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>Please fill all fields.</div>";
}
?>
