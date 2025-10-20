@extends('layouts.app')

@section('title', $category->name . ' Blogs | Ayub Ali')

@section('content')

<section class="py-5 bg-light">
  <div class="container">
    <!-- Header -->
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">{{ $category->name }} Blogs</h2>
      <p class="text-muted">All posts under the <strong>{{ $category->name }}</strong> category.</p>
    </div>

    <!-- Blogs Grid -->
    <div class="row g-4 justify-content-center">
      @forelse($blogs as $blog)
        <div class="col-sm-12 col-md-6 col-lg-4 d-flex align-items-stretch">
          <div class="card border-0 shadow-lg h-100 blog-card">
            <div class="d-flex justify-content-center mt-3">
              <img
                src="{{ $blog->thumbnail ? asset('storage/'.$blog->thumbnail) : asset('frontend/assets/img/default.jpg') }}"
                class="card-img-top rounded"
                alt="{{ $blog->title }}"
                style="height: 200px; width: auto; max-width: 100%; object-fit: cover;"
              >
            </div>
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">
                  <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') }}
                </small>
                <small class="text-muted">
                  <i class="bi bi-person"></i> {{ $blog->author ?? 'Admin' }}
                </small>
              </div>
              <h5 class="card-title fw-bold">{{ Str::limit($blog->title, 60) }}</h5>
              <p class="card-text text-muted mb-4">{{ Str::limit($blog->content, 100) }}</p>
              <a href="{{ route('blogs.show', $blog->slug) }}" class="btn btn-outline-primary btn-sm mt-auto">
                Read More <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <i class="bi bi-emoji-frown fs-3 d-block mb-2"></i>
          <p class="text-muted mb-0">No blog posts available in this category.</p>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
      {{ $blogs->links() }}
    </div>
  </div>
</section>

@endsection
