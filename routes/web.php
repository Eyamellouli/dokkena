<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DishController as AdminDishController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnsahniController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Connexion, inscription, mot de passe oublié : routes fournies par Fortify
// (login, logout, register, password.request, password.email, password.reset, password.update)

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

// Avis (connexion exigée par #[Middleware('auth')] sur le contrôleur)
Route::post('/dishes/{dish}/reviews', [ReviewController::class, 'store'])->name('review.store');
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('review.destroy');

// Panier en session (visiteurs et clients)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{dish}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{dish}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

// Ansahni : l'assistante IA qui compose un menu (bonus IA)
Route::get('/ansahni', [AnsahniController::class, 'index'])->name('ansahni.index');
Route::post('/ansahni', [AnsahniController::class, 'ask'])->name('ansahni.ask');
Route::post('/ansahni/cart', [AnsahniController::class, 'addToCart'])->name('ansahni.cart');

// Contact : GET pour afficher, POST pour traiter, puis page de remerciement
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

// ---------- Back-office : connexion + une permission par zone ----------

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // tableau de bord : toute l'équipe (au moins une permission d'administration)
    Route::get('/', [DashboardController::class, 'index'])
        ->middleware('permission:category.manage|dish.manage|review.moderate|contact.view|role.manage')
        ->name('dashboard');

    Route::resource('categories', AdminCategoryController::class)->names('category')
        ->middleware('permission:category.manage');

    Route::resource('dishes', AdminDishController::class)->names('dish')
        ->middleware('permission:dish.manage');

    Route::resource('reviews', AdminReviewController::class)->only(['index', 'destroy'])->names('review')
        ->middleware('permission:review.moderate');

    Route::resource('messages', ContactMessageController::class)->only(['index', 'show'])->names('message')
        ->middleware('permission:contact.view');

    Route::resource('roles', RoleController::class)->only(['index', 'edit', 'update'])->names('role')
        ->middleware('permission:role.manage');

    Route::resource('users', UserController::class)->only(['index', 'update'])->names('user')
        ->middleware('permission:role.manage');
});
