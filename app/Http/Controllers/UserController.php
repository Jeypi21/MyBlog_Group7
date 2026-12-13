<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = BlogUser::withCount('blogs')
            ->when($search, fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($request->input('status_id'), fn($query, $status) => $query->where('status_id', $status))
            ->get();

        $statuses = $this->statuses();

        return view('blog.user', compact('users', 'statuses'));
    }

    public function create()
    {
        return $this->userForm(new BlogUser);
    }

    public function store(Request $request)
    {
        DB::table('blog_users')->insert($this->userData($request) + ['blogs' => 0]);

        return redirect()->route('user.show')->with('success', 'User added.');
    }

    public function edit($id)
    {
        return $this->userForm(BlogUser::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        DB::table('blog_users')->where('id', $id)->update($this->userData($request, $id));

        return redirect()->route('user.show')->with('success', 'User updated.');
    }

    public function destroy($id)
    {
        BlogUser::findOrFail($id)->delete();

        return redirect()->route('user.show')->with('success', 'User moved to Trash.');
    }

    private function userForm(BlogUser $formUser)
    {
        $statuses = $this->statuses();

        return view('blog.user', compact('formUser', 'statuses'));
    }

    private function statuses()
    {
        return DB::table('statuses')->pluck('name', 'id');
    }

    private function userData(Request $request, $id = null)
    {
        $input = $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => ['required', 'email', 'max:255', Rule::unique('blog_users', 'email')->ignore($id)],
            'status_id' => 'nullable|exists:statuses,id',
        ], [
            'user_email.unique' => 'That email is already used.',
        ]);

        return [
            'name' => $input['user_name'],
            'email' => $input['user_email'],
            'status_id' => $input['status_id'] ?? null,
        ];
    }
}
