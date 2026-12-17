<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $statuses = Status::all();

        $users = BlogUser::with('status')
            ->withCount('blogs')
            ->when($request->filled('s'), function ($query) use ($request) {
                $search = $request->input('s');
                $query->where(function ($s) use ($search) {
                    $s->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status_id'), function ($query) use ($request) {
                $query->where('status_id', $request->input('status_id'));
            })
            ->paginate(10)
            ->withQueryString();

        return view('blog.user_section.user', compact('users', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $statuses = Status::all();
        $user = new BlogUser();

        return view('blog.user_section.add', compact('user', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('blog_users', 'email')],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ], [
            'email.unique' => 'That email is already used.',
        ]);

        BlogUser::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogUser $user)
    {
        $statuses = Status::all();

        return view('blog.user_section.add', compact('user', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogUser $user)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('blog_users', 'email')->ignore($user->id)],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ], [
            'email.unique' => 'That email is already used.',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogUser $user)
    {
        $user->delete();

        return redirect()->route('users.index');
    }

    public function trash()
    {
        $trashed = BlogUser::onlyTrashed()->get();

        return view('blog.trash_section.trash', compact('trashed'));
    }

    public function restoreTrash($id)
    {
        $restore = BlogUser::onlyTrashed()->findOrFail($id);
        $restore->restore();

        return redirect()->route('user.trash');
    }

    public function permaDelete($id)
    {
        $delete = BlogUser::onlyTrashed()->findOrFail($id);
        $delete->forceDelete();

        return redirect()->route('user.trash');
    }
}