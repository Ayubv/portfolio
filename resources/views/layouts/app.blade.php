<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
       <meta name="description" content="@yield('meta_description', 'My Portfolio Website')" />
        <meta name="author" content="" />
       <title id="pageTitle">@yield('title', config('app.name', 'Portfolio'))</title>
        @include('layouts.partials.style')
        <!-- Custom hover effect -->

    </head>
  <body id="page-top" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="70" tabindex="0">
        <!-- Navigation-->
       @include('layouts.partials.nav')

<!-- Toast Container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                ✅ Your message has been sent successfully!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>



    @yield('content')

<!-- ======= Footer ======= -->

@include('layouts.partials.footer')

<!-- ======= Footer Styles ======= -->



        <!-- Bootstrap core JS-->
     @include('layouts.partials.script')


<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if (session('success'))
            const toastEl = document.getElementById('successToast');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        @endif
    });
</script>




<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.scroll-link').forEach(link => {
    link.addEventListener('click', function (e) {
      const targetId = this.dataset.target;

      // If we’re already on the homepage
      if (window.location.pathname === '/') {
        e.preventDefault();
        const targetEl = document.getElementById(targetId);
        if (targetEl) {
          targetEl.scrollIntoView({ behavior: 'smooth' });
          history.replaceState(null, '', '/'); // Removes # from URL
        }
      } else {
        // If on another page, go to homepage and include hash
        window.location.href = `/#${targetId}`;
      }
    });
  });
});
</script>






    </body>
</html>
