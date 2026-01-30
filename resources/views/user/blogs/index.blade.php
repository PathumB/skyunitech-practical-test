@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="content-wrapper">
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="page-title mb-0">
                        <i class="bi bi-file-earmark-text-fill me-2"></i>My Blogs
                    </h2>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('user.blogs.create') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>Create New Blog
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow">
                <div class="card-body p-0">
                    @if ($blogs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4">Image</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($blogs as $blog)
                                        <tr>
                                            <td class="px-4">
                                                @if ($blog->image)
                                                    <img src="{{ asset('storage/' . $blog->image) }}"
                                                        alt="{{ $blog->title }}"
                                                        style="width: 70px; height: 70px; object-fit: cover;"
                                                        class="rounded">
                                                @else
                                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                        style="width: 70px; height: 70px;">
                                                        <i class="bi bi-image text-white"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <strong>{{ Str::limit($blog->title, 40) }}</strong>
                                            </td>
                                            <td class="align-middle">
                                                @if ($blog->status === 'pending')
                                                    <span class="badge status-badge-pending">
                                                        <i class="bi bi-clock-history me-1"></i>Pending
                                                    </span>
                                                @elseif($blog->status === 'published')
                                                    <span class="badge status-badge-published">
                                                        <i class="bi bi-check-circle me-1"></i>Published
                                                    </span>
                                                @else
                                                    <span class="badge status-badge-rejected">
                                                        <i class="bi bi-x-circle me-1"></i>Rejected
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ $blog->created_at->format('M d, Y') }}</td>
                                            <td class="align-middle">
                                                @if (in_array($blog->status, ['pending', 'rejected']))
                                                    <a href="{{ route('user.blogs.edit', $blog) }}"
                                                        class="btn btn-sm btn-warning me-1">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('user.blogs.destroy', $blog) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="badge bg-secondary">No actions</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3">
                            {{ $blogs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 4rem; color: #cbd5e0;"></i>
                            <h4 class="mt-3 text-muted">No blogs found</h4>
                            <p class="text-muted">Create your first blog to get started!</p>
                            <a href="{{ route('user.blogs.create') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-plus-circle me-2"></i>Create Your First Blog
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
