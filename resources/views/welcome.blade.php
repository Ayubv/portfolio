<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Ptofolio</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap Icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

        <!-- SimpleLightbox plugin CSS-->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{asset('frontend/css/styles.css')}}" rel="stylesheet" />
        <link href="{{asset('frontend/css/custom.css')}}" rel="stylesheet" />

        <!-- Custom hover effect -->

    </head>
    <body id="page-top">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#page-top">Ayub Ali</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto my-2 my-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                        <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
                        <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
<header class="masthead bg-primary text-white py-5">
  <div class="container px-4 px-lg-5">
    <div class="row align-items-center justify-content-between" style="min-height: 80vh;">

      <!-- Left Column -->
      <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
       <h3 style="font-size: 2.5rem; color: rgba(255,255,255,0.8);" class="type">
  I'm <strong class="text-primary">Ayub Ali</strong>, <span id="typed" class="text-primary"></span>
</h3>
        <p class="small text-white-75 mb-4  px-2 px-lg-0">
          I’m a <strong>Full-Stack Web Developer</strong> specializing in building modern, scalable, and high-performing
          web applications using <strong>Laravel</strong>, <strong>React</strong>, and <strong>Bootstrap</strong>.
          Let’s turn your idea into a digital reality!
        </p>
        <a
          class="btn btn-primary btn-xl rounded-pill shadow align-self-lg-start mx-auto mx-lg-0"
          href="#about"
        >
          <i class="bi bi-file-earmark-person me-2"></i> View My Resume
        </a>
      </div>

      <!-- Right Column (Author Bio) -->
      <div class="col-lg-5 d-flex justify-content-center">
        <div
          class="bg-white text-dark shadow-lg rounded-4 p-4 text-center"
          style="max-width: 350px; width: 100%;"
        >
          <img
            src="{{asset('frontend/img/ayubxxxx.jpg')}}"
            alt="Author Photo"
            class="rounded-circle shadow mb-3"
            style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #0d6efd;"
          />
          <h5 class="fw-bold mb-1">Ayub Ali</h5>
          <p class="text-muted small mb-3">Full-Stack Developer</p>
          <p class="small text-secondary mb-3">
            Passionate about building clean, responsive web apps and crafting user-friendly digital experiences.
          </p>
          <div class="d-flex justify-content-center gap-3">
            <a href="#" class="text-primary fs-5"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-info fs-5"><i class="bi bi-twitter"></i></a>
            <a href="#" class="text-danger fs-5"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-dark fs-5"><i class="bi bi-github"></i></a>
          </div>
        </div>
      </div>

    </div>
  </div>
</header>



        <!-- About-->
       <section class="page-section bg-primary text-white" id="about">
  <div class="container px-4 px-lg-5">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <h2 class="display-5 fw-bold mt-0">About Me</h2>
        <hr class="divider divider-light mx-auto my-4" />
        <p class="lead mb-4">
          Hi, I'm <strong>Ayub Ali</strong>, a Full‑Stack Web Developer who loves transforming ideas into high-quality, scalable web applications. I specialize in building user-friendly interfaces and solid backends using modern frameworks and best practices.
        </p>
        <a class="btn btn-light btn-lg px-4" href="#services">Get Started!</a>
      </div>
    </div>
  </div>
</section>


       <!-- Services Section -->
<section id="services" class="page-section py-5 bg-primary mt-3" >
  <div class="container px-4 px-lg-5">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-white">My Services</h2>
      <p class="text-white-50 mb-0">What I can do for your business and brand</p>
    </div>

    <div class="row g-4">
      <!-- Service 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center border-0 shadow-lg rounded-4 p-4 hover-zoom">
          <div class="card-body">
            <div class="mb-3 text-primary fs-1">
              <i class="bi bi-code-slash"></i>
            </div>
            <h5 class="card-title fw-bold">Web Development</h5>
            <p class="card-text text-muted">Building fast, secure, and responsive websites using modern frameworks like Laravel, React, and Bootstrap.</p>
          </div>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center border-0 shadow-lg rounded-4 p-4 hover-zoom">
          <div class="card-body">
            <div class="mb-3 text-primary fs-1">
              <i class="bi bi-laptop"></i>
            </div>
            <h5 class="card-title fw-bold">UI/UX Design</h5>
            <p class="card-text text-muted">Designing clean, user-friendly interfaces that enhance the experience for your customers and users.</p>
          </div>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center border-0 shadow-lg rounded-4 p-4 hover-zoom">
          <div class="card-body">
            <div class="mb-3 text-primary fs-1">
              <i class="bi bi-server"></i>
            </div>
            <h5 class="card-title fw-bold">Backend Solutions</h5>
            <p class="card-text text-muted">Building robust APIs and server-side applications with Laravel, PHP, and MySQL for scalability and performance.</p>
          </div>
        </div>
      </div>

      <!-- Service 4 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center border-0 shadow-lg rounded-4 p-4 hover-zoom">
          <div class="card-body">
            <div class="mb-3 text-primary fs-1">
              <i class="bi bi-cart-check"></i>
            </div>
            <h5 class="card-title fw-bold">E-Commerce Development</h5>
            <p class="card-text text-muted">Creating powerful online stores with secure checkout, user management, and seamless product management.</p>
          </div>
        </div>
      </div>

      <!-- Service 5 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center border-0 shadow-lg rounded-4 p-4 hover-zoom">
          <div class="card-body">
            <div class="mb-3 text-primary fs-1">
              <i class="bi bi-phone"></i>
            </div>
            <h5 class="card-title fw-bold">Responsive Design</h5>
            <p class="card-text text-muted">Optimized layouts for all devices — desktops, tablets, and mobiles — for seamless user experiences.</p>
          </div>
        </div>
      </div>

      <!-- Service 6 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 text-center border-0 shadow-lg rounded-4 p-4 hover-zoom">
          <div class="card-body">
            <div class="mb-3 text-primary fs-1">
              <i class="bi bi-graph-up"></i>
            </div>
            <h5 class="card-title fw-bold">SEO Optimization</h5>
            <p class="card-text text-muted">Helping your site rank higher on search engines and reach your target audience effectively.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Portfolio Section -->
<section id="portfolio" class="py-5" style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
  <div class="container-fluid px-3 px-md-5">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-white fs-2 fs-md-1">My Recent Portfolio</h2>
      <p class="text-white-50 fs-6 fs-md-5">Some of the creative work I’ve done for clients & personal growth</p>
    </div>

    <div class="row g-3">
      <!-- Item 1 -->
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-lg">
          <img src="{{asset('frontend/assets/img/portfolio/thumbnails/1.jpg')}}" class="img-fluid rounded-4" alt="Project 1">
          <div class="portfolio-overlay d-flex flex-column justify-content-center align-items-center p-3">
            <h5 class="text-white fw-bold mb-1 text-center">E-Commerce Platform</h5>
            <p class="text-white-50 mb-2 text-center small">Laravel / React / MySQL</p>
            <a href="{{asset('frontend/assets/img/1istockphoto-1371339413-612x612.jpg')}}" class="btn btn-outline-light btn-sm" target="_blank">View Project</a>
          </div>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-lg">
          <img src="{{asset('frontend/assets/img/portfolio/thumbnails/2.jpg')}}" class="img-fluid rounded-4" alt="Project 2">
          <div class="portfolio-overlay d-flex flex-column justify-content-center align-items-center p-3">
            <h5 class="text-white fw-bold mb-1 text-center">Portfolio Website</h5>
            <p class="text-white-50 mb-2 text-center small">Bootstrap 5 / JavaScript</p>
            <a href="{{asset('frontend/assets/img/portfolio/fullsize/2.jpg')}}" class="btn btn-outline-light btn-sm" target="_blank">View Project</a>
          </div>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-lg">
          <img src="{{asset('frontend/assets/img/portfolio/thumbnails/3.jpg')}}" class="img-fluid rounded-4" alt="Project 3">
          <div class="portfolio-overlay d-flex flex-column justify-content-center align-items-center p-3">
            <h5 class="text-white fw-bold mb-1 text-center">Inventory System</h5>
            <p class="text-white-50 mb-2 text-center small">PHP / MySQL / AJAX</p>
            <a href="{{asset('frontend/assets/img/portfolio/fullsize/3.jpg')}}" class="btn btn-outline-light btn-sm" target="_blank">View Project</a>
          </div>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-lg">
          <img src="{{asset('frontend/assets/img/portfolio/thumbnails/4.jpg')}}" class="img-fluid rounded-4" alt="Project 4">
          <div class="portfolio-overlay d-flex flex-column justify-content-center align-items-center p-3">
            <h5 class="text-white fw-bold mb-1 text-center">Company Dashboard</h5>
            <p class="text-white-50 mb-2 text-center small">Laravel / Vue.js</p>
            <a href="{{asset('frontend/assets/img/portfolio/fullsize/4.jpg')}}" class="btn btn-outline-light btn-sm" target="_blank">View Project</a>
          </div>
        </div>
      </div>

      <!-- Item 5 -->
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-lg">
          <img src="{{asset('frontend/assets/img/portfolio/thumbnails/5.jpg')}}" class="img-fluid rounded-4" alt="Project 5">
          <div class="portfolio-overlay d-flex flex-column justify-content-center align-items-center p-3">
            <h5 class="text-white fw-bold mb-1 text-center">Travel Booking</h5>
            <p class="text-white-50 mb-2 text-center small">React / Node.js</p>
            <a href="{{asset('frontend/assets/img/portfolio/fullsize/5.jpg')}}" class="btn btn-outline-light btn-sm" target="_blank">View Project</a>
          </div>
        </div>
      </div>

      <!-- Item 6 -->
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-lg">
          <img src="{{asset('frontend/assets/img/portfolio/thumbnails/6.jpg')}}" class="img-fluid rounded-4" alt="Project 6">
          <div class="portfolio-overlay d-flex flex-column justify-content-center align-items-center p-3">
            <h5 class="text-white fw-bold mb-1 text-center">Restaurant App</h5>
            <p class="text-white-50 mb-2 text-center small">Laravel / Bootstrap</p>
            <a href="{{asset('frontend/assets/img/portfolio/fullsize/6.jpg')}}" class="btn btn-outline-light btn-sm" target="_blank">View Project</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Interactive CSS -->


 <!-- Testimonial Section -->
<section class="page-section bg-dark py-5" id="testimonials">
    <div class="container px-4 px-lg-5">
        <div class="text-center">
            <h2 class="fw-bold text-white">What Clients Say</h2>
            <p class="text-white-50">Real feedback from amazing people we've worked with.</p>
        </div>

        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Carousel Item 1 -->
                <div class="carousel-item active">
                    <div class="mx-auto text-center" style="max-width: 700px;">
                        <p class="fs-5 fst-italic text-white">"Ayub Ali delivered an exceptional web app that exceeded our expectations. Highly professional and responsive!"</p>
                        <h5 class="fw-bold mt-3 text-white">Ayub</h5>
                        <small class="text-white-50">CEO, ExampleCorp</small>
                    </div>
                </div>

                <!-- Carousel Item 2 -->
                <div class="carousel-item">
                    <div class="mx-auto text-center" style="max-width: 700px;">
                        <p class="fs-5 fst-italic text-white">"Working with Ayub was a pleasure. He provided clean, maintainable code and fast delivery."</p>
                        <h5 class="fw-bold mt-3 text-white">Ayub</h5>
                        <small class="text-white-50">Product Manager, Startup Inc.</small>
                    </div>
                </div>

                <!-- Carousel Item 3 -->
                <div class="carousel-item">
                    <div class="mx-auto text-center" style="max-width: 700px;">
                        <p class="fs-5 fst-italic text-white">"Professional, skilled, and reliable. I highly recommend Ayub Ali for any web development project."</p>
                        <h5 class="fw-bold mt-3 text-white">Ayub</h5>
                        <small class="text-white-50">Founder, Tech Solutions</small>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>


<!-- Blog Section -->
<section id="blog" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">Latest Blog Posts</h2>
      <p class="text-muted">Explore tutorials, insights, and stories from my web development journey.</p>
    </div>

    <div class="row g-4">
      <!-- Blog Item 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 blog-card">
          <img src="{{asset('frontend/assets/img/1istockphoto-1371339413-612x612.jpg')}}" class="card-img-top" alt="Blog 1">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted"><i class="bi bi-calendar"></i> Oct 15, 2025</small>
              <small class="text-muted"><i class="bi bi-person"></i> Ayub Ali</small>
            </div>
            <h5 class="card-title fw-bold">Building a Responsive Portfolio with Bootstrap 5</h5>
            <p class="card-text text-muted">A complete walkthrough on how to create a stunning, mobile-first portfolio website using Bootstrap 5.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Blog Item 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 blog-card">
          <img src="{{asset('frontend/assets/img/2istockphoto-1503858430-612x612.jpg')}}" class="card-img-top" alt="Blog 2">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted"><i class="bi bi-calendar"></i> Oct 10, 2025</small>
              <small class="text-muted"><i class="bi bi-person"></i> Ayub Ali</small>
            </div>
            <h5 class="card-title fw-bold">Integrating Laravel with React + Inertia.js</h5>
            <p class="card-text text-muted">Learn how to connect Laravel backend and React frontend seamlessly with Inertia.js.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Blog Item 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 blog-card">
          <img src="{{asset('frontend/assets/img/4pexels-fauxels-3182774.jpg')}}" class="card-img-top" alt="Blog 3">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted"><i class="bi bi-calendar"></i> Sep 25, 2025</small>
              <small class="text-muted"><i class="bi bi-person"></i> Ayub Ali</small>
            </div>
            <h5 class="card-title fw-bold">Boost Productivity as a Web Developer</h5>
            <p class="card-text text-muted">Discover tools and habits that can help you code smarter and faster every day.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Blog Item 4 -->
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 blog-card">
          <img src="{{asset('frontend/assets/img/4pexels-fauxels-3182774.jpg')}}" class="card-img-top" alt="Blog 4">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted"><i class="bi bi-calendar"></i> Sep 10, 2025</small>
              <small class="text-muted"><i class="bi bi-person"></i> Ayub Ali</small>
            </div>
            <h5 class="card-title fw-bold">Modern CSS Tricks for Better UI</h5>
            <p class="card-text text-muted">Take your UI to the next level with these underrated CSS3 techniques and animations.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Blog Item 5 -->
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 blog-card">
          <img src="assets/img/6pexels-mikhail-nilov-7988113.jpg" class="card-img-top" alt="Blog 5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted"><i class="bi bi-calendar"></i> Aug 30, 2025</small>
              <small class="text-muted"><i class="bi bi-person"></i> Ayub Ali</small>
            </div>
            <h5 class="card-title fw-bold">Deploy Laravel Projects Like a Pro</h5>
            <p class="card-text text-muted">A practical guide on deploying Laravel apps to production smoothly and securely.</p>
            <a href="#" class="btn btn-outline-primary btn-sm">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Blog Item 6 -->
      <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-lg h-100 blog-card">
          <img src="assets/img/bg-masthead.jpg" class="card-img-top" alt="Blog 6">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <small class="text-muted"><i class="bi bi-calendar"></i> Aug 10, 2025</small>
              <small class="text-muted"><i class="bi bi-person"></i> Ayub Ali</small>
            </div>
            <h5 class="card-title fw-bold">Creating REST APIs with Laravel 12</h5>
            <p class="card-text text-muted">Learn to build efficient, scalable, and RESTful APIs using Laravel 12 step-by-step.</p>
             <a href="single-post.html" class="btn btn-outline-primary btn-sm">
        Read More <i class="bi bi-arrow-right"></i>
      </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



        <!-- Contact-->
        <section class="page-section" id="contact">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8 col-xl-6 text-center">
                        <h2 class="mt-0">Let's Get In Touch!</h2>
                        <hr class="divider" />
                        <p class="text-muted mb-5">Ready to start your next project with us? Send us a messages and we will get back to you as soon as possible!</p>
                    </div>
                </div>
                <div class="row gx-4 gx-lg-5 justify-content-center mb-5">
                    <div class="col-lg-6">
                        <!-- * * * * * * * * * * * * * * *-->
                        <!-- * * SB Forms Contact Form * *-->
                        <!-- * * * * * * * * * * * * * * *-->
                        <!-- This form is pre-integrated with SB Forms.-->
                        <!-- To make this form functional, sign up at-->
                        <!-- https://startbootstrap.com/solution/contact-forms-->
                        <!-- to get an API token!-->
                        <form id="contactForm" data-sb-form-api-token="API_TOKEN">
                            <!-- Name input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="name" type="text" placeholder="Enter your name..." data-sb-validations="required" />
                                <label for="name">Full name</label>
                                <div class="invalid-feedback" data-sb-feedback="name:required">A name is required.</div>
                            </div>
                            <!-- Email address input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="email" type="email" placeholder="name@example.com" data-sb-validations="required,email" />
                                <label for="email">Email address</label>
                                <div class="invalid-feedback" data-sb-feedback="email:required">An email is required.</div>
                                <div class="invalid-feedback" data-sb-feedback="email:email">Email is not valid.</div>
                            </div>
                            <!-- Phone number input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="phone" type="tel" placeholder="(123) 456-7890" data-sb-validations="required" />
                                <label for="phone">Phone number</label>
                                <div class="invalid-feedback" data-sb-feedback="phone:required">A phone number is required.</div>
                            </div>
                            <!-- Message input-->
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="message" type="text" placeholder="Enter your message here..." style="height: 10rem" data-sb-validations="required"></textarea>
                                <label for="message">Message</label>
                                <div class="invalid-feedback" data-sb-feedback="message:required">A message is required.</div>
                            </div>
                            <!-- Submit success message-->
                            <!---->
                            <!-- This is what your users will see when the form-->
                            <!-- has successfully submitted-->
                            <div class="d-none" id="submitSuccessMessage">
                                <div class="text-center mb-3">
                                    <div class="fw-bolder">Form submission successful!</div>
                                    To activate this form, sign up at
                                    <br />
                                    <a href="https://startbootstrap.com/solution/contact-forms">https://startbootstrap.com/solution/contact-forms</a>
                                </div>
                            </div>
                            <!-- Submit error message-->
                            <!---->
                            <!-- This is what your users will see when there is-->
                            <!-- an error submitting the form-->
                            <div class="d-none" id="submitErrorMessage"><div class="text-center text-danger mb-3">Error sending message!</div></div>
                            <!-- Submit Button-->
                            <div class="d-grid"><button class="btn btn-primary btn-xl disabled" id="submitButton" type="submit">Submit</button></div>
                        </form>
                    </div>
                </div>

            </div>
        </section>


<!-- ======= Footer ======= -->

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
          <a href="#" class="social-link rounded-circle"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-twitter"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="social-link rounded-circle"><i class="bi bi-github"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4">
        <h5 class="fw-bold mb-3 text-uppercase">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#about" class="footer-link">About</a></li>
          <li><a href="#services" class="footer-link">Services</a></li>
          <li><a href="#portfolio" class="footer-link">Portfolio</a></li>
          <li><a href="#blog" class="footer-link">Blog</a></li>
          <li><a href="#contact" class="footer-link">Contact</a></li>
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
        <a href="#contact" class="btn btn-outline-light btn-sm rounded-pill">
          <i class="bi bi-send"></i> Message Me
        </a>
      </div>
    </div>
  </div>


</footer>

<!-- ======= Footer Styles ======= -->



        <!-- Bootstrap core JS-->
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

        'I am full-Stack Web Developer',
        'I passionate about building fast applications',
        'I make scalable, and elegant web applications'
      ],
      typeSpeed: 50,
      backSpeed: 25,
      backDelay: 2000,
      loop: true
    });
  });
</script>


    </body>
</html>
