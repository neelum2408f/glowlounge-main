<?php
include('links.php');



?>
  <header>
    <div id="menu-btn" class="fas fa-bars"></div>

    <a href="#" class="logo">
      <img src="assets/imgs/salonlogo.png" alt="Salon Logo">
    </a>

    <nav class="navbar">
      <a href="index.php">HOME</a>
      <a href="about.php">ABOUT US</a>
      <a href="service.php">SERVICES</a>
      <a href="contact.php">CONTACT US</a>
      <a href="feedback.php">FEEDBACK</a>
    </nav>

     <div id="login-btn">
            <a href="login.php" class="button">Login</a>
            <a href="login.php">  <i class="far fa-user"></i></a>

        </div>
  </header>

  <div class="sidebar" id="sidebar">
    <span class="close-btn" onclick="toggleSidebar()">&times;</span>
    <a href="index.php">HOME</a>
    <a href="about.php">ABOUT</a>
    <a href="service.php">SERVICES</a>
    <a href="contact.php">CONTACT</a>
    <a href="feedback.php">FEEDBACK</a>
  </div>