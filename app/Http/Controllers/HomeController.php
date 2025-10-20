<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index(Request $request)
    {
        $query = Blog::where('status', 'published');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(6); // paginate 6 per page

        return view('home', compact('posts'));
    }



  // Show single blog by slug
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Optionally, get 3 recent posts excluding current
        $recentBlogs = Blog::where('id', '!=', $blog->id)
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('frontend.blog.show', compact('blog', 'recentBlogs'));
    }





}
