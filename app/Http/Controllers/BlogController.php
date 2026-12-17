<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Category;
use App\Models\NewBlog;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        $query = NewBlog::with(['author', 'category', 'tags'])
            ->withCount('comments');
        
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('desc', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('tag_id')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag_id);
            });
        }

        $blogs = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();
        $tags = Tag::all();

        return view('blog.blog_section.list', compact('blogs', 'categories', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $blog = new NewBlog();
        $authors = BlogUser::whereHas('status', function ($q) {
            $q->where('display_name', 'Active');
        })->get();
        $categories = Category::all();
        $tags = Tag::all();

        return view('blog.blog_section.create', compact('blog', 'authors', 'categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_id'   => ['required', 'exists:blog_users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'desc'        => ['nullable', 'string', 'max:255'],
            'body'        => ['required', 'string'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
        ]);

        $blog = NewBlog::create($validated);
        $blog->tags()->sync($request->input('tags', []));

        return redirect()->route('blogs.show', $blog->id)
            ->with('success', 'Blog published');
    }

    /**
     * Display the specified resource.
     */
    public function show(NewBlog $blog)
    {
        $blog->load(['author', 'category', 'tags', 'comments.author']);
        $authors = BlogUser::whereHas('status', function ($q) {
        $q->where('display_name', 'Active');
    })->get();

    return view('blog.blog_section.show', compact('blog', 'authors'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NewBlog $blog)
    {
        $authors = BlogUser::whereHas('status', function ($q) {
            $q->where('display_name', 'Active');
        })->get();
        $categories = Category::all();
        $tags = Tag::all();

    return view('blog.blog_section.create', compact('blog', 'authors', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewBlog $blog)
    {
        $validated = $request->validate([
            'author_id'   => ['required', 'exists:blog_users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'desc'        => ['nullable', 'string', 'max:255'],
            'body'        => ['required', 'string'],
            'tags'        => ['nullable', 'array'],
            'tags.*'      => ['exists:tags,id'],
        ]);

        $blog->update($validated);
        $blog->tags()->sync($request->input('tags', []));

        return redirect()->route('blogs.show', $blog->id)
            ->with('success', 'Blog updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewBlog $blog)
    {
        $blog->delete();

        return redirect()->route('blogs.index')
            ->with('success', 'Blog moved to Trash');
    }
}
