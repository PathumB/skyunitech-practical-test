@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="content-wrapper shadow-lg">
                    @if ($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" class="blog-detail-img" alt="{{ $blog->title }}">
                    @endif

                    <h1 class="display-5 fw-bold mb-4">{{ $blog->title }}</h1>

                    <div class="d-flex align-items-center mb-4 pb-4 border-bottom">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                            style="width: 50px; height: 50px;">
                            <span class="text-white fw-bold fs-4">{{ strtoupper(substr($blog->user->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $blog->user->name }}</h6>
                            <small class="text-muted">
                                <i class="bi bi-calendar-check"></i> Published on {{ $blog->created_at->format('F d, Y') }}
                            </small>
                        </div>
                    </div>

                    <div class="blog-content" style="font-size: 1.1rem; line-height: 1.8; color: #4a5568;">
                        {!! nl2br(e($blog->content)) !!}
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <a href="{{ route('home') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>Back to All Blogs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
