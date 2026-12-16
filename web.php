<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserPageController;
use App\Http\Controllers\BlogPageController;

// Home
Route::get('/', function () {
    return redirect('/users');
});

// User Management
Route::get('/users', [UserPageController::class, 'showUsers'])
    ->name('users.index');

Route::get('/users/create', [UserPageController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserPageController::class, 'saveUser'])
    ->name('users.store');

Route::get('/users/{id}/edit', [UserPageController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{id}', [UserPageController::class, 'update'])
    ->name('users.update');

// Blog Management
Route::get('/blogs', [BlogPageController::class, 'showBlogs']);

Route::get('/blogs/create', [BlogPageController::class, 'showBlogForm']);

Route::post('/blogs', [BlogPageController::class, 'saveBlog']);
