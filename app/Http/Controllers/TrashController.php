<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\NewBlog;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    public function index()
    {
        return view('blog.trash', [
            'users' => BlogUser::onlyTrashed()->latest('deleted_at')->get(),
            'blogs' => NewBlog::onlyTrashed()->with('author')->latest('deleted_at')->get(),
        ]);
    }

    public function update($type, $id)
    {
        $this->find($type, $id)->restore();

        return back()->with('success', 'Item restored.');
    }

    public function destroy($type, $id)
    {
        $item = $this->find($type, $id);

        DB::transaction(function () use ($item) {
            if ($item instanceof BlogUser) {
                NewBlog::withTrashed()->where('author_id', $item->id)->forceDelete();
            }

            $item->forceDelete();
        });

        return back()->with('success', 'Permanently deleted.');
    }

    private function find($type, $id)
    {
        $model = $type === 'users' ? BlogUser::class : NewBlog::class;

        return $model::onlyTrashed()->findOrFail($id);
    }
}
