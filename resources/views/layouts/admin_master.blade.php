<!DOCTYPE html>
<html lang="en">
    <head>

        @include('layouts.admin.style')
    </head>
    <body class="sb-nav-fixed">
  @include('layouts.admin.nav')






        <div id="layoutSidenav">
            @include('layouts.admin.leftside-nav')

            <div id="layoutSidenav_content">
                <main>
                   @yield('content')
                </main>



@include('layouts.admin.footer')

            </div>
        </div>
       @include('layouts.admin.script')

    </body>
</html>
