   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- SimpleLightbox plugin JS-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>

<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    new Typed('#typed', {
      strings: [

        'I am Ayub Ali',
        'I am full-Stack Web Developer',

      ],
      typeSpeed: 50,
      backSpeed: 25,
      backDelay: 2000,
      loop: true
    });
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.getElementById("mainNav");

    function handleScroll() {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    }

    // Run on load and scroll
    handleScroll();
    window.addEventListener("scroll", handleScroll);
  });




// nav

document.querySelectorAll('.nav-link').forEach(link => {
    if(link.hash) {
        link.addEventListener('click', function(e) {
            if(window.location.pathname === '/') {
                e.preventDefault();
                const target = document.querySelector(this.hash);
                if(target) target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
});



</script>
