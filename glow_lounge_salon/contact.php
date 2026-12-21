<?php
session_start();
error_reporting(0);
include('db.php');
  ?>






<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>GLOW-LOUNGE SALON</title>
 <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
 
<link rel="stylesheet" href="assets/style.css">
</head>

<body>
<?php include_once('navbar.php');?>
  <!-- Header -->
  <div class="header-banner">
    <h1>Contact Us</h1>
  </div>

  <!-- Contact Section -->
  <div class="container contact-section">
    <div class="row">
      <!-- Contact Form -->
      <div class="col-md-5 mb-4">
       <form id="contact-form">
  <div class="mb-3">
    <input type="text" name="name" class="form-control" placeholder="Name" required />
  </div>
  <div class="mb-3">
    <input type="email" name="email" class="form-control" placeholder="Email" required />
  </div>
  <div class="mb-3">
    <textarea name="message" class="form-control" rows="5" placeholder="Write a message..." required></textarea>
  </div>

  <!-- Message box will appear here -->
<div id="contact-message" class="mt-3"></div>

  <button type="submit" class="btn-black">SEND</button>
</form>



      </div>

      <!-- Spacer -->
      <div class="col-md-1"></div>

      <!-- Contact Info -->
      <div class="col-md-6 contact-info">
        <h2>CONTACT INFO</h2>
        <p><strong>Glow Lounge & Spa — Haircare and Makeup Artist!</strong></p>
        <p><strong>Executive Office:</strong><br>
        Plot 102-C, 2nd Floor,<br>
        Khayaban-e-Ittehad, Phase 2, DHA, Karachi</p>
        <p><strong>Phone:</strong> 021-5392623/24</p>
        <p><strong>Working Hours:</strong><br>
        Monday – Sunday | 10:00am – 7:30pm</p>
      </div>
    </div>
  </div>

<?php include('footer.php'); ?>



<script>
  
document.getElementById('contact-form').addEventListener('submit', function(e) {
  e.preventDefault();
  const form = e.target;
  const formData = new FormData(form);

  fetch('submit_contact.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('contact-message').innerHTML = data;
    form.reset();
  })
  .catch(err => {
    document.getElementById('contact-message').innerHTML = "<div class='alert alert-danger'>Failed to send. Please try again.</div>";
  });
});
</script>

<script src="assets/script.js"></script>
</body>
</html>
