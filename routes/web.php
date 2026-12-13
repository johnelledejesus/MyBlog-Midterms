<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserPageController;
use App\Http\Controllers\BlogPageController;

Route::get('/', function () {
    return redirect('/users');
});

Route::get('/users', [UserPageController::class, 'showUsers']);
Route::post('/users', [UserPageController::class, 'saveUser']);

Route::get('/blogs', [BlogPageController::class, 'showBlogs']);
Route::get('/blogs/create', [BlogPageController::class, 'showBlogForm']);
Route::post('/blogs', [BlogPageController::class, 'saveBlog']);
