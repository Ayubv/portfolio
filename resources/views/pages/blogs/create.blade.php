@extends('layouts.admin_master')

@section('content')
<div class="container mt-4">
    <h1 class="h3 mb-3">Add Category</h1>

    <form action="{{ route('blogs.categories.store') }}" method="POST">
        @csrf

        <!-- Category Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Slug -->
        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug') }}" placeholder="Leave empty to auto-generate">
            @error('slug')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Create Category</button>
    </form>
</div>

<!-- Optional: auto-generate slug from name -->
<script>
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    nameInput.addEventListener('input', function() {
        if(!slugInput.value) { // only update if slug is empty
            slugInput.value = this.value.toLowerCase().trim().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');
        }
    });
</script>
@endsection
