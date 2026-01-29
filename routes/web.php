<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FoodController;

// Public Menu Routes
Route::get('/', [MenuController::class, 'index'])->name('menu.index');
Route::get('/api/category/{id}', [MenuController::class, 'getCategory'])->name('api.category');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('admin.auth')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('profile', [DashboardController::class, 'profile'])->name('profile');
        Route::put('profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::put('password', [DashboardController::class, 'updatePassword'])->name('password.update');
        
        Route::resource('categories', CategoryController::class);
        Route::resource('foods', FoodController::class);
        Route::patch('foods/{food}/toggle-availability', [FoodController::class, 'toggleAvailability'])->name('foods.toggle-availability');
    });
});
