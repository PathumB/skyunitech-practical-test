<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class HomeController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('status', 'published')
            ->with('user')
            ->latest()
            ->paginate(9);

        return view('home.index', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        if ($blog->status !== 'published') {
            abort(404);
        }

        return view('home.show', compact('blog'));
    }
}
