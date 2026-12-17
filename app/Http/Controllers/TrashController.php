<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\NewBlog;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    public function index()
    {
        $trashedUsers = BlogUser::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        $trashedBlogs = NewBlog::onlyTrashed()
            ->with(['author' => fn ($query) => $query->withTrashed()])
            ->latest('deleted_at')
            ->get();

        return view('blog.trash_section.trash', compact('trashedUsers', 'trashedBlogs'));
    }

    public function restoreUser($id)
    {
        $user = BlogUser::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('trash.index')
            ->with('success', 'User restored');
    }

    public function deleteUser($id)
    {
        $user = BlogUser::onlyTrashed()->findOrFail($id);
        
        // Permanently remove the user's blogs and comments (per SRS 1.6 #2)
        $user->blogs()->withTrashed()->each(function ($blog) {
            if (method_exists($blog, 'comments')) {
                $blog->comments()->forceDelete();
            }
            $blog->forceDelete();
        });

        if (method_exists($user, 'comments')) {
            $user->comments()->forceDelete();
        }

        $user->forceDelete();

        return redirect()->route('trash.index')
            ->with('success', 'User permanently deleted');
    }

    public function restoreBlog($id)
    {
        $blog = NewBlog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        return redirect()->route('trash.index')
            ->with('success', 'Blog restored');
    }

    public function deleteBlog($id)
    {
        $blog = NewBlog::onlyTrashed()->findOrFail($id);

        if (method_exists($blog, 'comments')) {
            $blog->comments()->forceDelete();
        }

        $blog->forceDelete();

        return redirect()->route('trash.index')
            ->with('success', 'Blog permanently deleted');
    }
}
