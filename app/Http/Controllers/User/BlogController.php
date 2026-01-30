<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('user.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:1024',
        ]);

        $imagePath = $request->file('image')->store('blogs', 'public');

        Blog::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('user.blogs.index')
            ->with('success', 'Blog submitted successfully!');
    }

    public function edit(Blog $blog)
    {
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($blog->status, ['pending', 'rejected'])) {
            return redirect()->route('user.blogs.index')
                ->with('error', 'You cannot edit this blog.');
        }

        return view('user.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($blog->status, ['pending', 'rejected'])) {
            return redirect()->route('user.blogs.index')
                ->with('error', 'You cannot edit this blog.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:1024',
        ]);

        $data = [
            'title' => $request->title,
            'content' => $request->content,
        ];

        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('user.blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($blog->status, ['pending', 'rejected'])) {
            return redirect()->route('user.blogs.index')
                ->with('error', 'You cannot delete this blog.');
        }

        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('user.blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }
}
