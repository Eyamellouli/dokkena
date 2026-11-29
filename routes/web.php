<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DishController as AdminDishController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ---------- Site public ----------

Route::get('/', [PageController::class, 'home'])->name('page.home');
Route::get('/about', [PageController::class, 'about'])->name('page.about');

// La carte : route fixe avant la route à paramètre
Route::get('/dishes', [DishController::class, 'index'])->name('dish.index');
Route::get('/dishes/{dish}', [DishController::class, 'show'])
    ->whereNumber('dish')
    ->name('dish.show');

Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->whereNumber('category')
    ->name('category.show');

// Contact : même adresse, GET pour afficher, POST pour traiter
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ---------- Back-office (protégé en partie 3) ----------

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class)->names('category');
    Route::resource('dishes', AdminDishController::class)->names('dish');
});
