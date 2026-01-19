<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AdminProductController;
use App\Models\Product;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;

Route::get('/', function () {
    return view('static.home');
})->name('home');

Route::get('/about', function () {
    return view('static.about');
})->name('about');

Route::get('/contact', function () {
    return view('static.contact');
})->name('contact');
Route::get('/profile', function () {
    if (!Auth::check()) {
        return redirect()->route('register.form');
    }
    return view('profile.profile');
})->name('profile');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
// корзинка
Route::get('/cart', [CartController::class, 'index'])->name('cart');

Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::middleware('auth')->group(function () {
    Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');

    // редактирование товара
    Route::get('/admin/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');

    // удаление товара
    Route::delete('/admin/products/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

    // редактор карточки товара
    Route::get('/admin/products/{product}/card', [AdminProductController::class, 'editCard'])
        ->name('admin.products.card.edit');

    Route::put('/admin/products/{product}/card', [AdminProductController::class, 'updateCard'])
        ->name('admin.products.card.update');
});

Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');