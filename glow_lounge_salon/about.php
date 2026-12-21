<?php  
include('links.php');
include('navbar.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GLOW-LOUNGE SALON</title>

       <style>
        body {
    
      background-color: white;
    }

    .header-banner {
      background: url('https://www.pengsalon.com/wp-content/uploads/2022/11/aboutus.jpg') no-repeat center center ;
      background-size: cover;
      height: 550px;
      color: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      /* filter: blur(1.8px); */
    }
    .header-banner h1 {
        font-family: 'Playfair Display', serif;
      font-size: 7rem;
      font-weight: bold;
      text-transform: uppercase;
      color: white;
    }
    
    .story-section {
      background: #ffffff;      
      max-width: 1000px;        
      margin: 60px auto;        
      padding: 3rem 2rem;       
      /* box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08); */
      /* border-radius: 0.5rem; */
    }

    .story-heading {
      font-weight: 700;
      font-size: 5rem;
      line-height: 1.2;
      margin-left: 25%;
      text-transform: uppercase;
      font-family: 'Playfair Display', serif;
    }

    
    .story-text {
      color: #000000;
      font-size: 1.3rem;
      line-height: 1.6;
    }

    /* Optional: tweak spacing on very small screens */
    @media (max-width: 575.98px) {
      .story-section {
        padding: 1.2rem 2rem;
        font-size: 1rem;
      }
    }
   
    .our-story-section {
      
  background-image: url('https://www.pengsalon.com/wp-content/uploads/2022/11/Picture1.png');
  background-size: cover; /* change from contain to cover */
  background-position: right center;
  background-repeat: no-repeat;
  background-attachment: fixed;

  color: #000;
  display: flex;
  align-items: center;
  justify-content: flex-start; /* keep text on left */
  height: 500px;
  padding: 50px; /* use reasonable padding */
}


    .our-story-content {
     
      max-width: 700px;
      color: black;
    }

    .subtitle {
      font-size: 0.5rem;
      letter-spacing: 1px;
      text-transform: uppercase;
      color:black;
    }

    .title {
        font-family: 'Playfair Display', serif; 
      font-size: clamp(1rem, 3vw, 1.5rem);
      font-weight: bold;
      margin: 10px 0 20px;
      color: black;
    }

    .description {
      font-size: 1rem;
      line-height: 1.7;
      color: black;
    }


    @media (max-width: 768px) {
      .our-story-section {
        background-position: center bottom;
        background-size: cover;
        background-attachment: scroll;
        text-align: center;
       
      }
     
    }
   


    </style>
</head>
<body>
    

     <!-- Header -->
  <div class="header-banner">
    <h1>ABOUT US</h1>
  </div>
   <!-- Our Story Block -->
   <section class="story-section">
    <div class="container-fluid">
      <div class="row g-4 align-items-start">
        <!-- Left Column – Heading -->
        <div class="col-12 col-md-6">
          <h1 class="story-heading  ">
            Our Story
          </h1>
        </div>

        <!-- Right Column – Paragraph -->
        <div class="col-12 col-md-6">
          <p class="story-text mb-0">
             <h4> <strong class="font-weight-bold">GLOW LOUNGE &amp; SPA</strong></h4><br /><br />
            At Glow we believe in <em>“BIG” beauty</em>. It’s a wholesome beauty, an all‑encompassing beauty that flows from within us and grows with us. You can feel that beauty; it’s the good energy that we exude, it’s ease—there’s nothing false or pretentious about it. It’s an effortless confidence, an empowering force, a gift from nature. It’s the naked, real, intimate beauty that we fall asleep with at night and wake up to in the morning. It’s your beauty and mine.
          </p>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Story Section -->
<section class="our-story-section d-flex align-items-center"> 
  <div class="container">
    <div class="row">
      <div class="col-md-4" >
        <div class="our-story-content"  >
          <div class="subtitle" style="font-size: 1rem;">PAKISTAN • SINCE 2004</div>
          <h2 class="title" style="font-size: 3rem;">ABOUT OUR STORY</h2>
          <p class="description" style="font-size: 1.4rem;">
            We aim to provide our customers with utmost beauty experience in a luxurious environment, along with delivering exceptional service to each client, thereby establishing a long-lasting relationship of trust & commitment. Featuring the very best talent, we have set out to redefining the facets of Hair & Beauty with bespoke services with 4 decades worth of experience.
          </p>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<?php 
include('footer.php');

?>
<script src="assets/script.js"></script>
</body>
</html>