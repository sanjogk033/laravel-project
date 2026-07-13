<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

// Home page - redirect to posts
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Posts routes (all 7 CRUD routes in one line)
Route::resource('posts', PostController::class);

// Comments routes
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
     ->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
     ->name('comments.destroy');

// Categories routes
Route::resource('categories', CategoryController::class);
