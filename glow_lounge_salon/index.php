
<?php
session_start();
error_reporting(0);
include('db.php');
include('links.php');
  ?>

<?php include_once('navbar.php');?>
<!-- HOME SECTION -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GLOW-LOUNGE SALON</title>
</head>
<body>
  <div class="slider">
    <img src="https://images.unsplash.com/photo-1633681926035-ec1ac984418a?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Slide 1" class="slide">
    <img src="https://images.unsplash.com/photo-1633681138600-295fcd688876?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Slide 2" class="slide">
     <img src="https://images.unsplash.com/photo-1650725737108-63718b7e8977?q=80&w=1113&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Slide 3" class="slide">
    <img src="https://images.unsplash.com/photo-1629397685944-7073f5589754?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Slide 4" class="slide">
    <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Slide 5" class="slide">

  </div>

<!-- ABOUT SECTION -->
<section class="about-salon container-fluid py-5">
  <div class="container">
    <div class="row align-items-stretch">
      
      <!-- Left Icon -->
      <div class="col-md-3 text-center mb-4 mb-md-0 d-flex align-items-center justify-content-center">
        <img src="assets/imgs/comb.png" alt="Comb Icon" class="img-fluid comb" style="height: 36rem;">
      </div>

      <!-- Middle Content -->
      <div class="col-md-6 d-flex flex-column justify-content-center">
        <h5 style="color: var(--primary); font-size: 4rem; padding: 1.7rem 0;">Hey, we’re Glow Lounge</h5>
        <h2 class="fw-200" style="padding-bottom: 1rem;">Pakistan's Trusted Beauty Hub for Appointments, Services & Scheduling</h2>
        <p style="padding-bottom: 1.5rem;">Glow Beauty is your go-to portal for discovering top beauty salons, spa professionals, and skincare experts near you. Whether it's bridal makeup or routine care, we make booking and finding services super smooth!</p>

        <div class="row mt-2">
          <div class="col-6 mb-3">
            <i class="fas fa-cube me-2 " style="color: var(--primary);"></i> Holistic approach
          </div>
          <div class="col-6 mb-3">
            <i class="fas fa-palette me-2 " style="color: var(--primary);"></i> Versatile beauty services
          </div>
          <div class="col-6 mb-3">
            <i class="fas fa-hand-holding-heart me-2 " style="color: var(--primary);"></i> Handy source
          </div>
          <div class="col-6 mb-3">
            <i class="fas fa-clipboard-list me-2 " style="color: var(--primary);"></i> Factual portal
          </div>
        </div>
      </div>

      <!-- Right Collage Images -->
      <div class="col-md-3 d-flex gap-3 align-items-start collage-images">
        <div class="flex-shrink-0">
          <img src="https://plus.unsplash.com/premium_photo-1669675936121-6d3d42244ab5?q=80&w=688" class="img-fluid rounded shadow collage-main" alt="">
        </div>
        <div class="d-flex flex-column gap-3">
          <img src="https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?q=80&w=1170" class="img-fluid rounded shadow collage-small" alt="">
          <img src="https://plus.unsplash.com/premium_photo-1677525230141-4add8b87f59a?q=80&w=687" class="img-fluid rounded shadow collage-small" alt="">
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- GOLD INFO BAR -->
<section class="gold-bar py-4" style="background:rgb(236, 236, 236); color: rgb(0, 0, 0); margin-top: 4rem;">
  <div class="container">
    <div class="row text-center justify-content-center">
      <div class="col-6 col-md-3 mb-3 gold-box">
        <i class="fas fa-calendar-check fa-2x mb-2"></i>
        <div><strong>5000+</strong><br>Total Appointments</div>
      </div>
      <div class="col-6 col-md-3 mb-3 gold-box">
        <i class="fas fa-cut fa-2x mb-2"></i>
        <div><strong>16000+</strong><br>Total Salons</div>
      </div>
      <div class="col-6 col-md-3 mb-3 gold-box">
        <i class="fas fa-headset fa-2x mb-2"></i>
        <div><strong>24/7</strong><br>Support</div>
      </div>
      <div class="col-6 col-md-3 mb-3 gold-box">
        <i class="fas fa-smile-beam fa-2x mb-2"></i>
        <div><strong>5000+</strong><br>Happy Clients</div>
      </div>
    </div>
  </div>
</section>


<!-- our story -->

<section class="our-story-section py-5">
  <div class="container text-center">
    <p class="small-text">PAKISTAN • SINCE 2004</p>
    <h2 class="story-title">OUR STORY</h2>
    <p class="story-desc mx-auto">
      We aim to provide our customers with utmost beauty experience in a luxurious environment, along with delivering exceptional service to each client, thereby establishing a long-lasting relationship of trust & commitment.
    </p>
    <a href="about.php" class="read-more-btn mt-4">READ MORE</a>
  </div>
</section>


<!-- booking section -->


<!-- WORKING HOURS & APPOINTMENT SECTION -->
<section class="working-hours-booking py-5 mt-5" style="padding-top: 15rem;  font-family: Montserrat, sans-serif; ">
  <div class="container">
    <div class="row g-5 align-items-start">
      
      <!-- Left: Working Hours -->
      <div class="col-md-6"  style="padding-top: 10rem;" >
        <p class="text-uppercase fw-light" style="letter-spacing: 2px;">PAKISTAN • SINCE 2004</p>
        <h2 class="fw-bold mb-4" style=" font-size: 5.7rem; font-family: 'Franklin Gothic Medium',  Arial, sans-serif;">WORKING HOURS</h2>
        <h6 class="fw-semibold" style="font-size: 1.7rem;">WORKING DAYS</h6>
        <hr style="width: 50rem; height: 1px; background-color: black;">
     <div class="d-flex justify-content-between" style="max-width: 400px; padding: 1.6rem; color: rgb(83, 83, 83);">
         <p class="mb-1 fw-medium">MONDAY - SUNDAY</p>
         <p class="mb-1 fw-medium">10:00 AM - 7:30 PM</p>
   
</div>
 <hr style="width: 50rem; height: 1px; background-color: black;">

      </div>

      <!-- Right: Appointment Form -->
      <div class="col-md-4" style="padding-top: 9rem;">
  <div class="p-4 bg-white">
<form id="appointment-form" method="POST" action="appointment_handler.php">

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">First Name</label>
      <input type="text" class="form-control" name="first_name">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" class="form-control" name="last_name">
    </div>
  </div>

<div class="mb-3">
  <label class="form-label"> Preference</label>
  <select class="form-select" name="preferences">
    <option value="">No Preference</option>
    <option>Female Stylist</option>
    <option>Male Stylist</option>
    <option>Prefer USHNA</option>
    <option>Any Available</option>
  </select>
</div>


  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email">
  </div>

  <div class="mb-3">
    <label class="form-label">Cell Number</label>
    <input type="text" class="form-control" name="cell">
  </div>

  <div class="mb-3">
    <label class="form-label">Service</label>
  <select class="form-select" name="service">
  <option value="">Select a Service</option>
<option value="Haircut">Hair Cut</option>
  <option>polish</option>
  <option>Facial</option>
  <option>hair treatment</option>
  <option>enagagement makeup</option>
  <option>simple makeup</option>
  <option>party makeup</option>
</select>

  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Date</label>
      <input type="date" class="form-control" name="date">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Time</label>
      <input type="time" class="form-control" name="time" value="10:00">
    </div>
  </div>

  <p id="form-error" style="color: black; display: none;">
    Please fill all fields
  </p>

  <button type="submit" class="btn w-100 mt-3">
    Book Appointment
  </button>
</form>

  </div>
</div>

    </div>
  </div>
</section>


<?php 
include('footer.php');

?>

  <script>
document.getElementById('appointment-form').addEventListener('submit', function (e) {
  e.preventDefault();
  const form = e.target;
  const formData = new FormData(form);

  // Validation (optional)
  const required = ['first_name', 'last_name', 'email', 'cell', 'service', 'date', 'time'];
  for (const name of required) {
    if (!formData.get(name)) {
      document.getElementById('form-error').style.display = 'block';
      return;
    }
  }

  document.getElementById('form-error').style.display = 'none';

  fetch('appointment_handler.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(response => {
    const messageBox = document.createElement('div');
    messageBox.innerHTML = response;
    form.parentNode.appendChild(messageBox);
    form.reset();
  })
  .catch(err => {
    alert('Error: ' + err);
  });
});
</script>

</script>
<script src="assets/script.js"></script>
</body>
</html>
