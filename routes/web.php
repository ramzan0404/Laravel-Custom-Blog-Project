<?php

use App\Http\Controllers\Auth\PostController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DashboardController;
use App\Http\Controllers\WebsiteController;

Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/post/{post}', [WebsiteController::class, 'show'])->name('post.show');
Route::view('contact-us', 'website.blog.contactus')->name('contact.us');
Route::view('about', 'website.blog.about')->name('about');

// Authentication Routes
Auth::routes();

// Protected Routes
Route::middleware('auth')->group(function () {

    Route::get('/auth/dashboard', [DashboardController::class, 'dashboard'])
        ->name('auth.dashboard');
    Route::post('/auth/logout', [DashboardController::class, 'logout'])
        ->name('auth.logout');
    Route::resource('/auth/posts',PostController::class);

    Route::delete('/auth/posts/{post}/delete', [PostController::class, 'destroy'])
    ->name('auth.posts.delete');
});