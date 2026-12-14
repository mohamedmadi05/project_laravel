
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\AdminAuthController;

// Public routes (visitors do not need to log in)
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/restaurants', [RestaurantController::class, 'index'])
    ->name('restaurants.index');

Route::get('/restaurants/{id}', [RestaurantController::class, 'show'])
    ->whereNumber('id')
    ->name('restaurants.show');

// Admin login routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// Admin-only routes
Route::middleware(['auth', 'admin'])->group(function () {

    // Add restaurant
    Route::get('/restaurants/create', [RestaurantController::class, 'create'])
        ->name('restaurants.create');

    Route::post('/restaurants', [RestaurantController::class, 'store'])
        ->name('restaurants.store');

    // Edit restaurant
    Route::get('/restaurants/{id}/edit', [RestaurantController::class, 'edit'])
        ->name('restaurants.edit');

    // Update restaurant
    Route::put('/restaurants/{id}', [RestaurantController::class, 'update'])
        ->name('restaurants.update');

    // Delete restaurant
    Route::delete('/restaurants/{id}', [RestaurantController::class, 'destroy'])
        ->name('restaurants.destroy');

    // Admin logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');
});
