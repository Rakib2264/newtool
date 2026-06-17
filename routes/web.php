<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ToolController;

// Home route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Blog routes
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/category/{category}', [BlogController::class, 'category'])->name('category');
    Route::get('/{post:slug}', [BlogController::class, 'show'])->name('show');
});

// Tools routes
Route::prefix('tools')->name('tools.')->group(function () {
    Route::get('/category/{category}', [ToolController::class, 'category'])->name('category');
    Route::get('/{tool:slug}', [ToolController::class, 'show'])->name('show');
});

// Static pages
Route::view('/about', 'pages.placeholder')->name('about');
Route::view('/privacy', 'pages.placeholder')->name('privacy');
Route::view('/terms', 'pages.placeholder')->name('terms');
Route::view('/cookies', 'pages.placeholder')->name('cookies');

// Newsletter
Route::post('/newsletter/subscribe', function () {
    return back()->with('status', 'Subscribed!');
})->name('newsletter.subscribe');

// Dashboard (auth required)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';