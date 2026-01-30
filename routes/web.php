<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\BlogController as UserBlogController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/blogs/{blog}', [HomeController::class, 'show'])->name('blogs.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::resource('blogs', UserBlogController::class)->except(['show']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
    Route::get('blogs/{blog}', [AdminBlogController::class, 'show'])->name('blogs.show');
    Route::post('blogs/{blog}/status', [AdminBlogController::class, 'updateStatus'])->name('blogs.updateStatus');
});

require __DIR__ . '/auth.php';
