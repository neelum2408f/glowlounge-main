
    const sidebar = document.getElementById('sidebar');
    const menuBtn = document.getElementById('menu-btn');

    function toggleSidebar() {
      sidebar.classList.toggle('active');
    }

    menuBtn.addEventListener('click', toggleSidebar);

    window.addEventListener('resize', function(){
      if(window.innerWidth > 992){
        sidebar.classList.remove('active'); 
      }
    });



    // booking
 
    
 document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("appointment-form");
  const errorMessage = document.getElementById("form-error");

  if (!form) {
    console.warn("Form not found!");
    return;
  }

  form.addEventListener("submit", function (e) {
    const inputs = form.querySelectorAll("input, select");
    let valid = true;

    inputs.forEach((input) => {
      if (!input.value.trim()) {
        valid = false;
      }
    });

    if (!valid) {
      e.preventDefault();
      errorMessage.style.display = "block";
    } else {
      errorMessage.style.display = "none";
    }
  });
});









