@extends('layouts.admin_master')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-primary fw-bold">Your Profile</h2>

    <div class="row g-4">
        @forelse($users as $contact)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100 hover-scale">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3" style="width:50px; height:50px; font-weight:bold; font-size:1.2rem;">
                                {{ strtoupper(substr($contact->name,0,1)) }}
                            </div>
                            <div>
                                <h5 class="card-title mb-0">{{ $contact->name }}</h5>
                                <small class="text-muted">{{ $contact->email }}</small><br>
                                <small class="text-muted">Phone: {{ $contact->phone ?? 'N/A' }}</small>
                            </div>
                        </div>

                        <p class="card-text text-dark">{{ $contact->message }}</p>

                        <div class="d-flex justify-content-between mt-3">
                            <small class="text-muted">ID: {{ $contact->id }}</small>
                            <small class="text-muted">
                                <i class="bi bi-calendar"></i> {{ $contact->created_at->format('d M Y') }}
                            </small>
                        </div>

                        @if($contact->user_id)
                        <div class="mt-2">
                            <small class="text-primary">User ID: {{ $contact->user_id }}</small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-emoji-frown fs-1 text-muted d-block mb-2"></i>
                <p class="text-muted">No contact messages found.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
</div>
@endsection

@section('styles')
<style>
    .hover-scale:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease-in-out;
    }
    .avatar {
        flex-shrink: 0;
    }
</style>
@endsection
