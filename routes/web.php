<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\PersonController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Client routes with localization
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function() {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
});

// Admin routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function() {
    Route::resource('movies', AdminMovieController::class);
    Route::resource('people', PersonController::class);
    Route::resource('tags', TagController::class)->only(['index', 'store', 'destroy']);

    // API endpoints for tags (optional)
    Route::get('api/tags', [TagController::class, 'apiIndex']);
    Route::post('api/tags', [TagController::class, 'apiStore']);
});

// Auth routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    return redirect('/admin/movies');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
