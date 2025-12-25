<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubsciberController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;

//THEME ROUTE
Route::controller(ThemeController::class)->name('theme.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/category/{id}', 'category')->name('category');
    Route::get('/contact', 'contact')->name('contact');
});
//SUBSCRIBE STORE ROUTE

Route::post('/subscribe/store', [SubsciberController::class, 'store'])->name('subscriber.store');

//CONTACT STORE ROUTE
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

//Blog Route
Route::get('/my-blogs', [BlogController::class, 'myBlogs'])->name('blogs.my-blogs');
Route::resource('blogs', BlogController::class)->except('index');

//COMMENT STORE ROUTE
Route::post('/comments/store', [CommentController::class, 'store'])->name('comments.store');

require __DIR__ . '/auth.php'; 
