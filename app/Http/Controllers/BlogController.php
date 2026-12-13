<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\NewBlog;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BlogController extends Controller
{
    public function blogIndex()
    {
        $authors = DB::table('blog_users')->get();
        $categories = Category::orderBy('name')->get();
        return view('blog.create', compact('authors', 'categories'));
    }

    public function createBlog(Request $request)
    {
        $categoryId = null;
        $name = trim($request->input('category', ''));

         if ($name !== '') {
        $categoryId = Category::firstOrCreate(['name' => $name])->id;
        }       

        DB::table('create_blogs')->insert([
            'author_id' => $request->input('author'),
            'category_id' => $categoryId,  
            'title' => $request->input('title'),
            'desc' => $request->input('description'),
            'body' => $request->input('body'),
            'created_at' => now()
        ]);

        return redirect()->route('show');
    }

    public function showAllBlogs(Request $request)
    {
        $hasCategoryColumn = Schema::hasColumn('create_blogs', 'category');

        $blogs = NewBlog::query()
            ->with('author')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('author'), function ($query) use ($request) {
                $query->where('author_id', $request->author);
            })
            ->when($hasCategoryColumn && $request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->tag, fn ($query, $tag) =>
                 $query->whereHas('tags', fn ($t) => $t->where('name', $tag)))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $authors = DB::table('blog_users')->orderBy('name')->get();

        $categories = $hasCategoryColumn
            ? DB::table('create_blogs')
                ->whereNull('deleted_at')
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->map(fn ($name) => (object) ['id' => $name, 'name' => $name])
            : collect();

        return view('blog.list', compact('blogs', 'authors', 'categories'));
    }
    public function showBlog($id)
    {
    $blog = NewBlog::with(['author', 'category', 'tags'])->findOrFail($id);

    return view('blog.show', [
        'blog'     => $blog,
        'comments' => $blog->comments()->with('user')->orderByDesc('id')->get(),
        'users'    => BlogUser::all(),
    ]);
    }

    public function storeComment(Request $request, $id)
    {
    $blog = NewBlog::findOrFail($id);

    $data = $request->validate([
        'user_id' => 'required|exists:blog_users,id',
        'body'    => 'required|string|max:1000',
    ]);

    $blog->comments()->create($data);

    return redirect()->route('blog.detail', $id)->with('success', 'Comment posted.');
    }

    public function destroyComment($id)
    {
    $comment = Comment::findOrFail($id);
    $blogId = $comment->blog_id;
    $comment->delete();

    return redirect()->route('blog.detail', $blogId)->with('success', 'Comment deleted.');
    }

    public function destroy($id)
    {
        NewBlog::findOrFail($id)->delete();

        return redirect()->route('show')->with('success', 'Blog moved to Trash.');
    }

    public function destroyIndex()
    {
        return view('blog.trash');
    }
}
