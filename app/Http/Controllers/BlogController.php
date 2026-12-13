<?php

namespace App\Http\Controllers;

use App\Models\NewBlog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function blogIndex()
    {
        $authors = DB::table('blog_users')->get();

        return view('blog.create', compact('authors'));
    }

    public function createBlog(Request $request)
    {
        DB::table('create_blogs')->insert([
            'author_id' => $request->input('author'),
            'title' => $request->input('title'),
            'desc' => $request->input('description'),
            'body' => $request->input('body'),
            'created_at' => now()
        ]);

        DB::table('blog_users')
            ->where('id', $request->input('author'))
            ->increment('blogs');

        return redirect()->route('show');
    }

    public function showAllBlogs()
    {
        $blogs = NewBlog::with('author')->get();

        return view('blog.list', compact('blogs'));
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
