<section
    class="page-section text-white py-5"
    id="contact"
    style="
        background:
            linear-gradient(135deg, rgba(10, 25, 75, 0.85), rgba(0, 80, 150, 0.85)),
            url('{{ asset('frontend/assets/img/contact-bg.jpg') }}') center/cover no-repeat fixed;
        position: relative;
    "
>
    <div class="container px-4 px-lg-5">
        <div class="text-center mb-5 animate__animated animate__fadeInDown">
            <h2 class="fw-bold display-6">Let's Get In Touch!</h2>
            <hr class="divider bg-light mx-auto" style="width: 80px; height: 3px;" />
            <p class="text-light-50 fs-5">
                Ready to start your next project with us? Send a message, and we'll get back to you soon!
            </p>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-lg-6">
                <form method="POST" action="{{ route('contact.store') }}" class="bg-white bg-opacity-10 p-4 rounded-4 shadow-lg backdrop-blur-sm">
                    @csrf

                    <div class="form-floating mb-3">
                        <input class="form-control bg-transparent text-white border-light" id="name" name="name" type="text" placeholder="Enter your name..." required>
                        <label for="name" class="text-light">Full name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control bg-transparent text-white border-light" id="email" name="email" type="email" placeholder="name@example.com" required>
                        <label for="email" class="text-light">Email address</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control bg-transparent text-white border-light" id="phone" name="phone" type="tel" placeholder="(123) 456-7890" required>
                        <label for="phone" class="text-light">Phone number</label>
                    </div>

                    <div class="form-floating mb-3">
                        <textarea class="form-control bg-transparent text-white border-light" id="message" name="message" placeholder="Enter your message here..." style="height: 10rem" required></textarea>
                        <label for="message" class="text-light">Message</label>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-light text-primary fw-bold btn-xl rounded-pill" id="submitButton" type="submit">
                            <i class="bi bi-send"></i> Submit Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Toast Notification -->
@if (session('success'))
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                ✅ {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if (session('success'))
            const toastEl = document.getElementById('successToast');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        @endif
    });
</script>
