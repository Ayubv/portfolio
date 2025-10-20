<section id="blog" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">Latest Blog Posts</h2>
      <p class="text-muted">Explore tutorials, insights, and stories from my web development journey.</p>
    </div>

    <div class="row g-4">
      @forelse($posts as $post)
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-lg h-100 blog-card">
            <img
              src="{{ $post->thumbnail ? asset('storage/'.$post->thumbnail) : asset('frontend/assets/img/default.jpg') }}"
              class="card-img-top"
              alt="{{ $post->title }}"
              style="height: 220px; object-fit: cover;"
            >
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <small class="text-muted">
                  <i class="bi bi-calendar"></i>
                  {{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}
                </small>
                <small class="text-muted">
                  <i class="bi bi-person"></i>
                  {{ $post->author ?? 'Admin' }}
                </small>
              </div>
              <h5 class="card-title fw-bold">{{ Str::limit($post->title, 60) }}</h5>
              <p class="card-text text-muted">{{ Str::limit($post->content, 100) }}</p>
              <a href="{{ route('blogs.show', $post->slug) }}" class="btn btn-outline-primary btn-sm">
                Read More <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <i class="bi bi-emoji-frown fs-3 d-block mb-2"></i>
          <p class="text-muted mb-0">No blog posts available.</p>
        </div>
      @endforelse
    </div>
  </div>

 
</section>
