@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2>Admin - All Blogs</h2>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-body">
                @if ($blogs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blogs as $blog)
                                    <tr id="blog-row-{{ $blog->id }}">
                                        <td>{{ $blog->id }}</td>
                                        <td>
                                            @if ($blog->image)
                                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                                    style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($blog->title, 40) }}</td>
                                        <td>{{ $blog->user->name }}</td>
                                        <td>
                                            <select class="form-select form-select-sm status-select"
                                                data-blog-id="{{ $blog->id }}">
                                                <option value="pending" {{ $blog->status === 'pending' ? 'selected' : '' }}>
                                                    Pending</option>
                                                <option value="published"
                                                    {{ $blog->status === 'published' ? 'selected' : '' }}>Published</option>
                                                <option value="rejected"
                                                    {{ $blog->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </td>
                                        <td>{{ $blog->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.blogs.show', $blog) }}"
                                                class="btn btn-sm btn-info text-white">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $blogs->links() }}
                @else
                    <p class="text-center text-muted">No blogs found.</p>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelects = document.querySelectorAll('.status-select');

            statusSelects.forEach(select => {
                select.addEventListener('change', function() {
                    const blogId = this.dataset.blogId;
                    const newStatus = this.value;
                    const originalStatus = this.querySelector(`option[value="${this.value}"]`)
                        .selected;

                    if (confirm(`Are you sure you want to change the status to "${newStatus}"?`)) {
                        fetch(`/admin/blogs/${blogId}/status`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    status: newStatus
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert(data.message);
                                } else {
                                    alert('Error updating status');
                                    this.value = originalStatus;
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Error updating status');
                                this.value = originalStatus;
                            });
                    } else {
                        this.value = originalStatus;
                    }
                });
            });
        });
    </script>
@endpush
