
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
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Swiper CSS -->
<link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<link rel="stylesheet" href="assets/style.css">


</head>
<body>

<?php include_once('navbar.php');?>
    
<section class="top-banner">
  <div class="banner-content">
    <h1>SERVICES AND PRICE LIST</h1>
  </div>
</section>



<section class="service-slider">
  <div class="swiper mySwiper">
<div class="swiper-wrapper">
  <!-- Real slides -->
  <div class="swiper-slide"><img src="assets/imgs/salon/1.png" alt="Service 1" /></div>
   <div class="swiper-slide"><img src="assets/imgs/salon 2/1.png" alt="Service 2" /></div>
 
   
 <div class="swiper-slide"><img src="assets/imgs/salon/2.png" alt="Service 3" /></div>
  <div class="swiper-slide"><img src="assets/imgs/salon 2/2.png" alt="Service 4" /></div>
  <div class="swiper-slide"><img src="assets/imgs/salon/3.png" alt="Service 5" /></div>
  <div class="swiper-slide"><img src="assets/imgs/salon 2/3.png" alt="Service 6" /></div>
    <div class="swiper-slide"><img src="assets/imgs/salon/4.png" alt="Service 7" /></div>

  <!-- Ye blank slide -->
  <div class="swiper-slide"></div>
</div>


    <!-- Arrows -->
    <div class="swiper-button-next" style="color: black;"></div>
    <div class="swiper-button-prev" style="color: black;"></div>

    <!-- Dots -->
    <div class="swiper-pagination" ></div>
  </div>
</section>
<!-- Lightbox Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content bg-transparent border-0 text-center">

      <!-- Image Wrapper -->
      <div class="position-relative d-inline-block">

        <!-- IMAGE -->
        <img src="" id="modalImage" class="img-fluid lightbox-image" alt="Large Preview">

        <!-- CLOSE ICON: -->
        <button type="button"
                class="btn-close btn-close-white"
                style=" transform: scale(1.6); "
                data-bs-dismiss="modal" aria-label="Close"></button>

      </div>

    </div>
  </div>
</div>



<?php 
include('footer.php');

?>
<script src="assets/script.js"></script>
<script>
    // Swiper initialization same
const swiper = new Swiper(".mySwiper", {
  slidesPerView: 3,
  slidesPerGroup: 1,
  loop: false,
  spaceBetween: 30,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    576: {
      slidesPerView: 2,
    },
    992: {
      slidesPerView: 3,
    }
  }
});

// ✅ Use event delegation: add ONE listener to swiper container
document.querySelector('.mySwiper').addEventListener('click', function(e) {
  if(e.target.tagName === 'IMG') {
    const modalImage = document.getElementById('modalImage');
    modalImage.src = e.target.src;
    const myModal = new bootstrap.Modal(document.getElementById('imageModal'));
    myModal.show();
  }
});

</script>


</body>
</html>