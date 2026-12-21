<?php
session_start();
error_reporting(0);
include('db.php');
include('links.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GLOW-LOUNGE SALON</title>
</head>
<body id="feedback">
  <?php include_once('navbar.php');?>

  <section class="feedback-section">
    <h2>We Value Your Feedback</h2>
 <form id="feedbackForm">
  <div>
    <label for="name">Your Name</label>
    <input type="text" id="name" name="name" required />
  </div>

  <div>
    <label for="email">Your Email</label>
    <input type="email" id="email" name="email" required />
  </div>

  <div>
    <label for="message">Your Comments</label>
    <textarea id="message" name="message" rows="5" required></textarea>
  </div>

  <button type="submit" class="submit-btn">Submit Feedback</button>


  <div id="thankYouText" class="mt-3 text-success fw-bold" style="display: none;">
    Thank you for your feedback! 
  </div>
</form>

  </section>

  <?php include('footer.php'); ?>
<script>
document.getElementById('feedbackForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  fetch('submit_feedback.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('thankYouText').style.display = "block"; 
    form.reset(); 
  })
  .catch(() => {
    document.getElementById('submittedFeedback').innerHTML = "<div class='alert alert-danger'>Error sending feedback.</div>";
  });
});
</script>

<script src="assets/script.js"></script>
</body>
</html>
