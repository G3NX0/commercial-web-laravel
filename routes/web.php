<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = array_slice(config('products.list'), 0, 6);
    return view('home', compact('products'));
})->name('home');

Route::get('/products', function () {
    $products = config('products.list');
    return view('products', compact('products'));
})->name('products');

Route::get('/products/{slug}', function (string $slug) {
    $products = collect(config('products.list'));
    $product = $products->firstWhere('slug', $slug);
    abort_if(!$product, 404);
    return view('product-detail', compact('product'));
})->name('product.detail');

Route::view('/services', 'services')->name('services');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/cart', 'cart')->name('cart');
Route::view('/checkout', 'checkout')->name('checkout');

use App\Http\Controllers\CheckoutController;
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
