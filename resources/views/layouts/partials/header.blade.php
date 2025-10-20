<header class="masthead bg-primary text-white py-5">
  <div class="container px-4 px-lg-5">
    <div class="row align-items-center justify-content-between" style="min-height: 80vh;">

      <!-- Left Column -->
      <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
       <h3 style="font-size: 1.5rem; color: rgba(255,255,255,0.8);" class="type">
  Hi <strong class="text-primary"></strong>, <span id="typed" class="text-primary"></span>
</h3>
        <p class="small text-white-75 mb-4  px-2 px-lg-0">
          I’m a <strong>Full-Stack Web Developer</strong> specializing in building modern, scalable, and high-performing
          web applications using <strong>Laravel</strong>, <strong>React</strong>, and <strong>Bootstrap</strong>.
          Let’s turn your idea into a digital reality!
        </p>
   <a href="{{ url('/resume/pdf/download') }}" class="btn btn-primary">
    <i class="bi bi-file-earmark-person me-2"></i> Download  Resume
</a>

{{-- <a href="{{ url('/resume/pdf/download') }}" class="btn btn-success">
    <i class="bi bi-download me-2"></i> Download PDF
</a> --}}


      </div>

 <!-- Right Column (Author Bio) -->
<div class="col-lg-5 d-flex justify-content-center right">
    <div
        class="author-card  text-white shadow-lg rounded-10 p-4 text-center"
        style="max-width: 350px; width: 100%;"
    >
        <div class="author-img-wrapper mx-auto mb-3">
            <img
                src="{{ asset('frontend/img/ayubxxxx.jpg') }}"
                alt="Author Photo"
                class="rounded-circle shadow img-fluid floating-img"
                style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #0d6efd;"
            />
        </div>
        <h5 class="fw-bold mb-1">Ayub Ali</h5>
        <p class="text-white small mb-3">Full-Stack Developer</p>
        <p class="small text-white mb-3">
            Passionate about building clean, responsive web apps and crafting user-friendly digital experiences.
        </p>
        <div class="d-flex justify-content-center gap-3 header">
        <a href="https://www.facebook.com/developerayub/" class="social-link rounded-circle"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-twitter"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-linkedin"></i></a>
          <a href="https://github.com/Ayubv" class="social-link rounded-circle"><i class="bi bi-github"></i></a>
        </div>
    </div>
</div>
<style>
.header .social-link {
    background: #f4623a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    color: #fff;
    font-size: 1.2rem;
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;           /* Center icon */

}

 .header .social-link:hover {
    background-color: #fff;
    color: #007bff;
    transform: translateY(-3px);
  }


    /* Card gentle floating animation */
    .author-card {
        animation: floatCard 4s ease-in-out infinite alternate;
    }
    @keyframes floatCard {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-8px) rotateZ(-1deg); }
        100% { transform: translateY(0px) rotateZ(1deg); }
    }

    /* Image gentle floating + tilt */
    .floating-img {
        animation: floatImage 5s ease-in-out infinite alternate;
    }
    @keyframes floatImage {
        0% { transform: translateY(0px) rotateZ(0deg); }
        50% { transform: translateY(-6px) rotateZ(-2deg); }
        100% { transform: translateY(0px) rotateZ(2deg); }
    }

    /* Social icons hover */
    .social-icon {
        transition: transform 0.3s ease, color 0.3s ease;
    }
    .social-icon:hover {
        transform: translateY(-5px) scale(1.2);
        color: #0d6efd !important;
    }
</style>


    </div>
  </div>
</header>
