<?php
include('db.php');

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$preferences = $_POST['preferences'];
$email = $_POST['email'];
$cell = $_POST['cell'];
$service = $_POST['service'];
$date = $_POST['date'];
$time = $_POST['time'];

$datetime = $date . ' ' . $time;
$client_name = $first_name . ' ' . $last_name;

// 1. Insert client
$insertClient = "INSERT INTO clients (client_name, contact_number, email, preferences) 
                 VALUES ('$client_name', '$cell', '$email', '$preferences')";
$conn->query($insertClient);
$client_id = $conn->insert_id;

// 2. Get service_id
$serviceQuery = "SELECT service_id FROM services WHERE LOWER(service_name) = LOWER('$service') LIMIT 1";
$serviceResult = $conn->query($serviceQuery);
$serviceRow = $serviceResult->fetch_assoc();
$service_id = $serviceRow ? $serviceRow['service_id'] : null;

// 3. Assign default stylist (user_id = 3)
$user_id = 3;

if ($service_id) {
  // 4. Insert into appointments
  $insertAppointment = "INSERT INTO appointments (client_id, user_id, service_id, appointment_date)
                        VALUES ('$client_id', '$user_id', '$service_id', '$datetime')";
  if ($conn->query($insertAppointment)) {
    echo "<div class='alert alert-success mt-3'>Dear <b>$client_name</b>, your appointment request has been received. We will contact you for confirmation.</div>";
  } else {
    echo "<div class='alert alert-danger mt-3'>Error booking appointment: " . $conn->error . "</div>";
  }
} else {
  echo "<div class='alert alert-danger mt-3'>Service not found. Please select a valid service.</div>";
}

$conn->close();
?>
