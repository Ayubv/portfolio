@extends('layouts.admin_master')

@section('content')
<div class="container py-4">

    <!-- Page Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-primary fw-bold">
            <i class="bi bi-journal-text me-2"></i> Manage Blogs
        </h1>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Add New Blog
        </a>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Responsive Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="bg-light text-uppercase small text-secondary">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Thumbnail</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Published</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blogs as $blog)
                        <tr>
                            <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                @if($blog->thumbnail)
                                    <img src="{{ asset('storage/'.$blog->thumbnail) }}" alt="Thumbnail"
                                         class="rounded" style="width:70px; height:50px; object-fit:cover;">
                                @else
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ Str::limit($blog->title, 40) }}</td>
                            <td>{{ $blog->category->name ?? '-' }}</td>
                            <td>{{ $blog->author }}</td>
                            <td>{{ \Carbon\Carbon::parse($blog->published_at)->format('d M, Y') }}</td>
                            <td>
                                <span class="badge
                                    {{ $blog->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($blog->status) }}
                                </span>
                            </td>
                          <td class="text-end">
    <div class="d-flex justify-content-end align-items-center gap-2">
        <a href="{{ route('blogs.edit', $blog->id) }}"
           class="btn btn-sm btn-outline-warning"
           title="Edit">
            <i class="bi bi-pencil-square"></i>
        </a>

        <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this blog?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                <i class="bi bi-trash3"></i>
            </button>
        </form>
    </div>
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-emoji-frown fs-3 d-block mb-2"></i>
                                No blogs found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($blogs->hasPages())
        <div class="card-footer bg-light border-top py-3">
            <div class="d-flex justify-content-center">
                {{ $blogs->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
