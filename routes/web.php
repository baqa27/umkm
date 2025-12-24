<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UmkmPublicController;
use App\Http\Controllers\Umkm\DashboardController as UmkmDashboardController;
use App\Http\Controllers\Umkm\ProductController as UmkmProductController;
use App\Http\Controllers\Umkm\ProfileController as UmkmProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/umkm/{umkm:slug}', [UmkmPublicController::class, 'show'])->name('umkm.public.show');

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    
    return redirect()->route('umkm.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // UMKM Management
    Route::resource('umkm', AdminUmkmController::class);
    Route::post('umkm/{umkm}/toggle-status', [AdminUmkmController::class, 'toggleStatus'])->name('umkm.toggle-status');
    
    // Product Management
    Route::resource('products', AdminProductController::class);
    Route::delete('products/image/{image}', [AdminProductController::class, 'deleteImage'])->name('products.delete-image');
    Route::post('products/image/{image}/primary', [AdminProductController::class, 'setPrimaryImage'])->name('products.set-primary-image');
    
    // Category Management
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| UMKM Owner Routes
|--------------------------------------------------------------------------
*/

Route::prefix('umkm-panel')->middleware(['auth', 'umkm_owner'])->name('umkm.')->group(function () {
    Route::get('/dashboard', [UmkmDashboardController::class, 'index'])->name('dashboard');
    
    // Profile Management
    Route::get('/profile', [UmkmProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UmkmProfileController::class, 'update'])->name('profile.update');
    
    // Product Management
    Route::resource('products', UmkmProductController::class)->except(['show']);
    Route::delete('products/image/{image}', [UmkmProductController::class, 'deleteImage'])->name('products.delete-image');
    Route::post('products/image/{image}/primary', [UmkmProductController::class, 'setPrimaryImage'])->name('products.set-primary-image');
});

