<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'showAllBlogs'])->name('home');

//Users
Route::resource('users', UserController::class)
    ->except('show')
    ->names([
        'index'   => 'user.show',
        'create'  => 'user.create',
        'store'   => 'user.add',
        'edit'    => 'user.edit',
        'update'  => 'user.update',
        'destroy' => 'user.delete',
    ]);

//Create Blog
Route::get('create', [BlogController::class, 'blogIndex'])->name('create.blog');
Route::post('create', [BlogController::class, 'createBlog'])->name('post.blog');

//Show Blogs
Route::get('blogs', [BlogController::class, 'showAllBlogs'])->name('show');
Route::resource('blogs', BlogController::class)
    ->only('destroy')
    ->names(['destroy' => 'blog.delete']);

// NEW: blog detail + comments 
Route::get('blogs/{id}', [BlogController::class, 'showBlog'])->whereNumber('id')->name('blog.detail');
Route::post('blogs/{id}/comments', [BlogController::class, 'storeComment'])->whereNumber('id')->name('comment.store');
Route::delete('comments/{id}', [BlogController::class, 'destroyComment'])->whereNumber('id')->name('comment.delete');    

//Trash
Route::resource('trash', TrashController::class)
    ->only('index')
    ->names(['index' => 'show_trash']);

Route::resource('trash/{type}', TrashController::class)
    ->only(['update', 'destroy'])
    ->parameters(['{type}' => 'id'])
    ->names(['update' => 'trash.restore', 'destroy' => 'trash.destroy'])
    ->whereIn('type', ['users', 'blogs']);

Route::fallback(function () {
    return redirect('/');
});
