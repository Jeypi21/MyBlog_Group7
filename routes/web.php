<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Group 7
// Cruz, Kenrick
// Magday, John Paul
// Novela, Ronald

// Default
Route::get('/', [BlogController::class, 'index'])->name('home');

// Users
Route::resource('users', UserController::class);

// Blogs
Route::resource('blogs', BlogController::class);

// Trash
Route::group(['prefix' => 'trash'], function(){
    Route::get('/', [TrashController::class, 'index'])->name('trash.index');

    Route::patch('/users/{id}/restore', [TrashController::class, 'restoreUser'])->name('user.restore');
    Route::delete('/users/{id}/permanent-delete',[TrashController::class, 'deleteUser'])->name('user.delete');

    Route::patch('/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])->name('blog.restore');
    Route::delete('/blogs/{id}/permanent-delete',[TrashController::class, 'deleteBlog'])->name('blog.delete');

});

// Comment
Route::post('/blogs/{blog}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.delete');

// Fallback
Route::fallback(function () {
    return redirect('/');
});
