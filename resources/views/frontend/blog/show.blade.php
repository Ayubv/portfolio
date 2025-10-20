@extends('layouts.app') {{-- Use your frontend master layout if you have one --}}

@section('title', $blog->title . ' | Ayub Ali')

@section('content')

<!-- Header -->
@include('layouts.partials.header')
<!-- Blog Section with Sidebar -->
<section class="container my-5">
  <div class="row g-5">
    <!-- Main Blog -->
    <div class="col-lg-8">
      <div class="blog-content">

        <h4 class="text-primary">{{$blog->title}}</h4>
        @if($blog->thumbnail)
          <img src="{{ asset('storage/'.$blog->thumbnail) }}" class="img-fluid mb-4 shadow" alt="{{ $blog->title }}" />
        @endif

        <div class="blog-body">
          {!! $blog->content !!}
        </div>

        <a href="{{ url('/') }}" class="btn btn-outline-primary mt-4">
          <i class="bi bi-arrow-left"></i> Back to Blog
        </a>
      </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
      <aside class="sidebar">

       <!-- Search -->
<div class="mb-4">
  <h5>Search</h5>
  <form action="{{ route('home') }}" method="GET">
    <div class="input-group">
      <input type="text" class="form-control" name="search" placeholder="Search blog..." value="{{ request('search') }}" />
      <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
    </div>
  </form>
</div>

        <!-- Categories -->
        <div class="mb-4">
          <h5>Categories</h5>
         <ul class="list-group list-group-flush">
    @foreach(\App\Models\Category::all() as $category)
        <li class="list-group-item">
            <a href="{{ route('blogs.category', $category->id) }}">{{ $category->name }}</a>
        </li>
    @endforeach
</ul>
        </div>

        <!-- Recent Posts -->
        <div>
          <h5>Recent Posts</h5>
          <ul class="list-group list-group-flush">
            @foreach($recentBlogs as $recent)
              <li class="list-group-item">
                <a href="{{ route('blogs.show', $recent->slug) }}">{{ $recent->title }}</a>
              </li>
            @endforeach
          </ul>
        </div>

      </aside>
    </div>
  </div>
</section>
<script>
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
@endsection
