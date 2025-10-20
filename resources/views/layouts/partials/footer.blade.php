<footer class="footer-section text-white bg-gradient-primary pt-5">
  <div class="container px-4 px-lg-5 pb-4">
    <div class="row gy-4">
      <!-- About -->
      <div class="col-md-4">
        <h5 class="fw-bold mb-3 text-uppercase">About Me</h5>
        <p class="small text-white-50">
          I'm <strong>Ayub Ali</strong>, a Full-Stack Web Developer passionate about building fast, scalable, and elegant web applications.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="https://www.facebook.com/developerayub/" class="social-link rounded-circle"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-twitter"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-linkedin"></i></a>
          <a href="https://github.com/Ayubv" class="social-link rounded-circle"><i class="bi bi-github"></i></a>
        </div>
      </div>

<!-- Quick Links -->
<div class="col-md-4">
  <h5 class="fw-bold mb-3 text-uppercase">Quick Links</h5>
  <ul class="list-unstyled">
    @foreach (config('menu') as $item)
      <li>
        <a
          href="{{ request()->is('/') ? '#'.$item['id'] : url('/#'.$item['id']) }}"
          class="footer-link scroll-link"
          data-target="{{ $item['id'] }}"
        >
          {{ $item['title'] }}
        </a>
      </li>
    @endforeach
  </ul>
</div>

      <!-- Contact Info -->
      <div class="col-md-4">
        <h5 class="fw-bold mb-3 text-uppercase">Get in Touch</h5>
        <ul class="list-unstyled text-white-50 small mb-3">
          <li><i class="bi bi-geo-alt-fill text-white"></i> Dhaka, Bangladesh</li>
          <li><i class="bi bi-envelope-fill text-white"></i> ayubdd99@gmail.com</li>
          <li><i class="bi bi-telephone-fill text-white"></i> +880 1727932008</li>
        </ul>
        <a href="/#contact" class="btn btn-outline-light btn-sm rounded-pill">
          <i class="bi bi-send"></i> Message Me
        </a>
      </div>
    </div>
  </div>


</footer>
