<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display all published blogs (optionally filtered by category)
     */
    public function index(Request $request)
    {
        $categories = Category::with('blogs')->get();

        $selectedCategory = $request->query('category');

        if ($selectedCategory) {
            $blogs = Blog::whereHas('category', function ($query) use ($selectedCategory) {
                $query->where('slug', $selectedCategory);
            })->where('status', 'published')
              ->orderBy('published_at', 'desc')
              ->paginate(9);
        } else {
            $blogs = Blog::where('status', 'published')
              ->orderBy('published_at', 'desc')
              ->paginate(9);
        }

        return view('admin.blogs.index', compact('categories', 'blogs', 'selectedCategory'));
    }

    /**
     * Show single blog
     */
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $recentBlogs = Blog::where('id', '!=', $blog->id)
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('frontend.blog.show', compact('blog', 'recentBlogs'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.blogs.create', compact('categories'));
    }

    /**
     * Store new blog
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'required|string|max:500',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title) . '-' . time();
        $blog->category_id = $request->category_id;
        $blog->author = auth()->check() ? auth()->user()->name : 'Ayub Ali';
        $blog->short_description = $request->short_description;
        $blog->content = $request->content;
        $blog->published_at = $request->published_at ?: now();
        $blog->status = $request->input('status', 'published');

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('uploads/blogs', 'public');
            $blog->thumbnail = $path;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully!');
    }



public function storeCategory(Request $request)
{
    $request->validate([
    'title' => 'required|string|max:255|unique:blogs,title',
    'slug' => 'nullable|string|max:255|unique:blogs,slug',
]);

    $category = Blog::create([
        'title' => $request->title,
        'slug' => \Str::slug($request->name),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Category created successfully!',
        'category' => $category
    ]);
}







    /**
     * Show edit form
     */
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::all();
        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    /**
     * Update existing blog
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'required|string|max:500',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $blog = Blog::findOrFail($id);
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title) . '-' . time();
        $blog->category_id = $request->category_id;
        $blog->short_description = $request->short_description;
        $blog->content = $request->content;
        $blog->published_at = $request->published_at ?: now();
        $blog->status = $request->input('status', 'published');

        if ($request->hasFile('thumbnail')) {
            if ($blog->thumbnail && Storage::disk('public')->exists($blog->thumbnail)) {
                Storage::disk('public')->delete($blog->thumbnail);
            }
            $path = $request->file('thumbnail')->store('uploads/blogs', 'public');
            $blog->thumbnail = $path;
        }

        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
    }

    /**
     * Delete blog
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->thumbnail && Storage::disk('public')->exists($blog->thumbnail)) {
            Storage::disk('public')->delete($blog->thumbnail);
        }

        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully!');
    }



public function category($id)
{
    $category = \App\Models\Category::findOrFail($id);

    $blogs = \App\Models\Blog::where('category_id', $id)
        ->where('status', 'published')
        ->orderBy('published_at', 'desc')
        ->paginate(6);

    return view('frontend.blog.category', compact('blogs', 'category'));
}





}
