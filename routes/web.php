<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'showAllBlogs'])->name('home');

Route::get('users', [BlogController::class, 'userIndex'])->name('user.show');
Route::post('users', [BlogController::class, 'addUser'])->name('user.add');

//Create Blog
Route::get('create', [BlogController::class, 'blogIndex'])->name('create.blog');
Route::post('create', [BlogController::class, 'createBlog'])->name('post.blog');

//Show Blogs
Route::get('blogs', [BlogController::class, 'showAllBlogs'])->name('show');

//Trash
Route::get('trash', [BlogController::class, 'destroyIndex'])->name('show_trash');

Route::fallback(function(){
    return redirect('/');
});