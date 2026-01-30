@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Blog Details</h4>
                        @if ($blog->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($blog->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </div>

                    @if ($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}"
                            style="max-height: 400px; object-fit: cover;">
                    @endif

                    <div class="card-body">
                        <h2 class="card-title mb-3">{{ $blog->title }}</h2>

                        <div class="mb-3">
                            <p class="text-muted mb-1">
                                <strong>Author:</strong> {{ $blog->user->name }} ({{ $blog->user->email }})
                            </p>
                            <p class="text-muted mb-1">
                                <strong>Created:</strong> {{ $blog->created_at->format('F d, Y h:i A') }}
                            </p>
                            <p class="text-muted mb-1">
                                <strong>Updated:</strong> {{ $blog->updated_at->format('F d, Y h:i A') }}
                            </p>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <h5>Content:</h5>
                            <div class="card-text">
                                {!! nl2br(e($blog->content)) !!}
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white">
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
