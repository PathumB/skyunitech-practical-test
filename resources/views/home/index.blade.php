@extends('layouts.app')

@section('content')
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-3 fw-bold mb-3">
                Discover Amazing Stories
            </h1>
            <p class="lead fs-4">Explore blogs from talented writers around the world</p>
        </div>
    </div>

    <div class="container">
        @if ($blogs->count() > 0)
            <div class="row g-4">
                @foreach ($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            @if ($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" class="blog-card-img"
                                    alt="{{ $blog->title }}">
                            @else
                                <div class="blog-card-img bg-gradient d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-white" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark">{{ Str::limit($blog->title, 50) }}</h5>
                                <p class="card-text text-muted flex-grow-1">
                                    {{ Str::limit(strip_tags($blog->content), 120) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <small class="text-muted">
                                            <i class="bi bi-person-circle"></i> {{ $blog->user->name }}
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-event"></i> {{ $blog->created_at->format('M d, Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0">
                                <a href="{{ route('blogs.show', $blog) }}" class="btn btn-primary w-100">
                                    <i class="bi bi-book-half me-2"></i>Read More
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $blogs->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <div class="content-wrapper mx-auto" style="max-width: 600px;">
                    <i class="bi bi-inbox" style="font-size: 5rem; color: #cbd5e0;"></i>
                    <h3 class="mt-4 text-muted">No Blogs Published Yet</h3>
                    <p class="text-muted">Be the first to share your story!</p>
                    @auth
                        @if (auth()->user()->role === 'user')
                            <a href="{{ route('user.blogs.create') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-plus-circle me-2"></i>Create Your First Blog
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        @endif
    </div>
@endsection
